<?php
require 'vendor/autoload.php';
\Stripe\Stripe::setApiKey(getenv('STRIPE_SECRET_KEY')); // Your secret key

$connectionToken = \Stripe\Terminal\ConnectionToken::create();
echo json_encode(['secret' => $connectionToken->secret]);
