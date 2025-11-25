<?php
require 'vendor/autoload.php';

// Load .env variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Set Stripe secret key from .env
\Stripe\Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY']);

try {
    // Create a Terminal ConnectionToken
    $connectionToken = \Stripe\Terminal\ConnectionToken::create();

    echo json_encode([
        'secret' => $connectionToken->secret
    ]);

} catch (\Stripe\Exception\ApiErrorException $e) {
    echo json_encode([
        'error' => $e->getMessage()
    ]);
}
