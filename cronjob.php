<?php
// Set timezone to IST (or change as needed)
date_default_timezone_set('Asia/Kolkata');

// Log the current time of execution
file_put_contents("log.txt", date("Y-m-d H:i:s") . " - Cron job executed\n", FILE_APPEND);

// Your PHP logic goes here (e.g., update inventory, clear orders, etc.)
echo "Cron job executed successfully\n";
