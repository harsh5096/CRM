<?php
require 'vendor/autoload.php';
\Stripe\Stripe::setApiKey('YOUR_STRIPE_SECRET_KEY_HERE'); // Your secret key

$connectionToken = \Stripe\Terminal\ConnectionToken::create();
echo json_encode(['secret' => $connectionToken->secret]);
