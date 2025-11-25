<?php
// Stripe Configuration Template
// Copy this file to config.php and fill in your Stripe API keys

// Stripe API Keys
$stripe_publishable_key = "pk_test_your_publishable_key_here";
$stripe_secret_key = "sk_test_your_secret_key_here";

// Stripe Configuration
$stripe_currency = "usd";  // Currency code (usd, eur, gbp, etc.)
$stripe_mode = "test";     // test or live

// Initialize Stripe
require_once('vendor/autoload.php');
\Stripe\Stripe::setApiKey($stripe_secret_key);

// Set API version (optional, but recommended)
\Stripe\Stripe::setApiVersion('2023-10-16');

echo "Stripe configuration loaded successfully";
?>
