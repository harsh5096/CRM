<?php
require 'vendor/autoload.php';

// Load .env variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Set Stripe secret key from .env
\Stripe\Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY']);

// Get amount from POST (in cents)
$amount = intval($_POST['amount'] ?? 0);
if ($amount <= 0) {
    echo json_encode(['error' => 'Invalid amount']);
    exit;
}

try {
    // Create PaymentIntent
    $paymentIntent = \Stripe\PaymentIntent::create([
        'amount' => $amount,
        'currency' => 'cad',
        'capture_method' => 'automatic'
    ]);

    echo json_encode(['client_secret' => $paymentIntent->client_secret]);

} catch (\Stripe\Exception\ApiErrorException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
