<?php
require 'vendor/autoload.php'; // include composer autoload
require './stripe-php/init.php';

// Load .env
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Use Stripe secret key from .env
\Stripe\Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY0']);

// Get customer info from POST
$customerEmail = $_POST['email'];
$customerName  = $_POST['name'];

// STEP 1: Check if customer already exists in DB
include('./config/dbcon.php');
$stmt = $pdo->prepare("SELECT stripe_customer_id FROM customers WHERE email=? LIMIT 1");
$stmt->execute([$customerEmail]);
$cust = $stmt->fetch();

if ($cust && $cust['stripe_customer_id']) {
    $stripeCustomerId = $cust['stripe_customer_id'];
} else {
    // STEP 2: Create Stripe Customer
    $customer = \Stripe\Customer::create([
        'email' => $customerEmail,
        'name'  => $customerName,
    ]);
    $stripeCustomerId = $customer->id;

    // Save in DB
    $stmt = $pdo->prepare("UPDATE customers SET stripe_customer_id=? WHERE email=?");
    $stmt->execute([$stripeCustomerId, $customerEmail]);
}

// STEP 3: Create SetupIntent
$setupIntent = \Stripe\SetupIntent::create([
    'customer' => $stripeCustomerId,
]);

echo json_encode([
    'clientSecret' => $setupIntent->client_secret,
    'customerId'   => $stripeCustomerId
]);
