<?php
// Check if constants are already defined to prevent redefinition warnings
if (!defined('DB_SERVER')) {
    define('DB_SERVER', "localhost");
}
if (!defined('DB_USERNAME')) {
    define('DB_USERNAME', "root");
}
if (!defined('DB_PASSWORD')) {
    define('DB_PASSWORD', "");
}
if (!defined('DB_DATABASE')) {
    define('DB_DATABASE', "pos_system_php");
}

// Only create connection if it doesn't exist
if (!isset($conn) || !$conn) {
    $conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
    
    if (!$conn) {
        die("Connection Failed: " . mysqli_connect_error());
    }
}
