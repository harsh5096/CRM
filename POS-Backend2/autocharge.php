<?php
require 'vendor/autoload.php';

use Dotenv\Dotenv;

// Load .env file
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Stripe setup
\Stripe\Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY0']);

// DB connection
$conn = new mysqli($_ENV['DB_HOST'], $_ENV['DB_USER'], $_ENV['DB_PASS'], $_ENV['DB_NAME']);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all customers
$res = $conn->query("SELECT id, stripe_customer_id FROM customers");

while ($row = $res->fetch_assoc()) {
    $customerId = $row['id'];
    $stripeCustomerId = $row['stripe_customer_id'];

    // Get pending amount
    $pendingRes = $conn->query("SELECT SUM(amount) as total FROM bills WHERE customer_id='$customerId' AND status='pending'");
    $pendingRow = $pendingRes->fetch_assoc();
    $amount = $pendingRow['total'];

    if ($amount > 0) {
        // Create invoice item
        \Stripe\InvoiceItem::create([
            'customer' => $stripeCustomerId,
            'amount'   => $amount * 100, // cents
            'currency' => 'usd',
            'description' => 'Pending bills auto deduction',
        ]);

        // Create invoice & auto charge
        $invoice = \Stripe\Invoice::create([
            'customer' => $stripeCustomerId,
            'collection_method' => 'charge_automatically',
            'auto_advance' => true,
        ]);

        // Update DB bills
        $conn->query("UPDATE bills SET status='paid' WHERE customer_id='$customerId' AND status='pending'");

        echo "Charged $amount USD for customer $customerId\n";
    }
}
