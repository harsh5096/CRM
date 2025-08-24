<?php
// Database Configuration Template
// Copy this file to dbcon.php and fill in your database credentials

$host = "localhost";           // Database host (usually localhost)
$username = "your_username";   // Database username
$password = "your_password";   // Database password
$database = "your_database";   // Database name

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to utf8
mysqli_set_charset($conn, "utf8");

echo "Database connected successfully";
?>
