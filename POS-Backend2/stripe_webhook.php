<?php
// Stripe Webhook Handler for Subscription Events
// This file should be accessible via HTTPS and configured in your Stripe dashboard

require_once('stripe-php/init.php');
include('./config/dbcon.php');

// Set your secret key using environment variable
$stripe = array(
    "SecretKey" => getenv('STRIPE_SECRET_KEY')
);

\Stripe\Stripe::setApiKey($stripe['SecretKey']);

// Get the webhook payload
$payload = @file_get_contents('php://input');
$sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'];
$endpoint_secret = 'whsec_your_webhook_secret_here'; // Replace with your webhook secret

$event = null;

try {
    $event = \Stripe\Webhook::constructEvent(
        $payload, $sig_header, $endpoint_secret
    );
} catch(\UnexpectedValueException $e) {
    // Invalid payload
    http_response_code(400);
    exit();
} catch(\Stripe\Exception\SignatureVerificationException $e) {
    // Invalid signature
    http_response_code(400);
    exit();
}

// Handle the event
switch ($event->type) {
    case 'customer.subscription.created':
        handleSubscriptionCreated($event->data->object);
        break;
    case 'customer.subscription.updated':
        handleSubscriptionUpdated($event->data->object);
        break;
    case 'customer.subscription.deleted':
        handleSubscriptionDeleted($event->data->object);
        break;
    case 'invoice.payment_succeeded':
        handleInvoicePaymentSucceeded($event->data->object);
        break;
    case 'invoice.payment_failed':
        handleInvoicePaymentFailed($event->data->object);
        break;
    case 'customer.subscription.trial_will_end':
        handleTrialWillEnd($event->data->object);
        break;
    default:
        // Unexpected event type
        http_response_code(400);
        exit();
}

// Log the event
logWebhookEvent($event);

http_response_code(200);

function handleSubscriptionCreated($subscription) {
    global $conn;
    
    // Update subscription status in database
    $sql = "UPDATE subscriptions SET 
            status = ?, 
            updated_date = NOW() 
            WHERE subscription_id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $subscription->status, $subscription->id);
    $stmt->execute();
    
    // Log the event
    error_log("Subscription created: " . $subscription->id . " with status: " . $subscription->status);
}

function handleSubscriptionUpdated($subscription) {
    global $conn;
    
    // Update subscription details in database
    $sql = "UPDATE subscriptions SET 
            status = ?, 
            next_billing_date = FROM_UNIXTIME(?), 
            updated_date = NOW() 
            WHERE subscription_id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sis", $subscription->status, $subscription->current_period_end, $subscription->id);
    $stmt->execute();
    
    // Log the event
    error_log("Subscription updated: " . $subscription->id . " with status: " . $subscription->status);
}

function handleSubscriptionDeleted($subscription) {
    global $conn;
    
    // Update subscription status to cancelled
    $sql = "UPDATE subscriptions SET 
            status = 'cancelled', 
            updated_date = NOW() 
            WHERE subscription_id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $subscription->id);
    $stmt->execute();
    
    // Log the event
    error_log("Subscription cancelled: " . $subscription->id);
}

function handleInvoicePaymentSucceeded($invoice) {
    global $conn;
    
    if ($invoice->subscription) {
        // Record successful payment
        $sql = "INSERT INTO subscription_payments 
                (subscription_id, customer_id, invoice_id, payment_intent_id, amount, currency, status, billing_date) 
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
        
        $stmt = $conn->prepare($sql);
        $amount = $invoice->amount_paid / 100; // Convert from cents
        $currency = $invoice->currency;
        $status = 'succeeded';
        
        $stmt->bind_param("ssssds", 
            $invoice->subscription, 
            $invoice->customer, 
            $invoice->id, 
            $invoice->payment_intent, 
            $amount, 
            $currency, 
            $status
        );
        $stmt->execute();
        
        // Update subscription next billing date
        $sql = "UPDATE subscriptions SET 
                next_billing_date = FROM_UNIXTIME(?), 
                updated_date = NOW() 
                WHERE subscription_id = ?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("is", $invoice->period_end, $invoice->subscription);
        $stmt->execute();
        
        // Mark all pending bills for this subscription as paid
        $sql = "UPDATE orders SET 
                order_status = 'paid', 
                subscription_status = 'subscription_paid',
                updated_at = NOW() 
                WHERE subscription_id = ? AND subscription_status = 'subscription_active'";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $invoice->subscription);
        $stmt->execute();
        
        // Log the event
        error_log("Payment succeeded for subscription: " . $invoice->subscription . " - Amount: " . $amount . " " . $currency);
    }
}

function handleInvoicePaymentFailed($invoice) {
    global $conn;
    
    if ($invoice->subscription) {
        // Record failed payment
        $sql = "INSERT INTO subscription_payments 
                (subscription_id, customer_id, invoice_id, payment_intent_id, amount, currency, status, billing_date) 
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
        
        $stmt = $conn->prepare($sql);
        $amount = $invoice->amount_due / 100; // Convert from cents
        $currency = $invoice->currency;
        $status = 'failed';
        
        $stmt->bind_param("ssssds", 
            $invoice->subscription, 
            $invoice->customer, 
            $invoice->id, 
            $invoice->payment_intent, 
            $amount, 
            $currency, 
            $status
        );
        $stmt->execute();
        
        // Log the event
        error_log("Payment failed for subscription: " . $invoice->subscription . " - Amount: " . $amount . " " . $currency);
    }
}

function handleTrialWillEnd($subscription) {
    // Send notification to customer about trial ending
    error_log("Trial will end for subscription: " . $subscription->id);
    
    // You can implement email notification here
    // sendTrialEndingNotification($subscription);
}

function logWebhookEvent($event) {
    global $conn;
    
    // Store webhook event in database
    $sql = "INSERT INTO subscription_events 
            (stripe_event_id, event_type, subscription_id, customer_id, event_data, processed) 
            VALUES (?, ?, ?, ?, ?, 1)";
    
    $stmt = $conn->prepare($sql);
    $event_data = json_encode($event->data->object);
    $subscription_id = isset($event->data->object->subscription) ? $event->data->object->subscription : null;
    $customer_id = isset($event->data->object->customer) ? $event->data->object->customer : null;
    
    $stmt->bind_param("sssss", 
        $event->id, 
        $event->type, 
        $subscription_id, 
        $customer_id, 
        $event_data
    );
    $stmt->execute();
}
?>
