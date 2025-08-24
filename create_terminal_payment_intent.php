<?php
require 'vendor/autoload.php';
\Stripe\Stripe::setApiKey('YOUR_STRIPE_SECRET_KEY_HERE'); // Your secret key

$amount = intval($_POST['amount'] ?? 0); // amount in cents
if ($amount <= 0) {
    echo json_encode(['error' => 'Invalid amount']);
    exit;
}

$paymentIntent = \Stripe\PaymentIntent::create([
    'amount' => $amount,
    'currency' => 'cad',
    'capture_method' => 'automatic'
]);

echo json_encode(['client_secret' => $paymentIntent->client_secret]);
