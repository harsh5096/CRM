<?php
header('Content-Type: application/json');

require 'vendor/autoload.php';
include('./config/dbcon.php');

// Load .env
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Set Stripe secret key
\Stripe\Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY1']);

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (empty($input['subscription_id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Subscription ID is required']);
    exit;
}

$subscription_id = $input['subscription_id'];

try {
    // Cancel subscription in Stripe
    $subscription = \Stripe\Subscription::retrieve($subscription_id);
    $subscription->cancel();

    // Update database
    $stmt = $conn->prepare("
        UPDATE subscriptions 
        SET status = 'cancelled', updated_date = NOW() 
        WHERE subscription_id = ?
    ");
    $stmt->bind_param("s", $subscription_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true, 'message' => 'Subscription cancelled successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Cancelled in Stripe but DB update failed']);
    }

} catch (\Stripe\Exception\ApiErrorException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Stripe API error: ' . $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
