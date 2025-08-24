<?php
$phone = $_GET['phone'];  // The phone number of the staff member

// Connect to the database
$conn = new mysqli("localhost", "root", "", "pos_system_php");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to fetch the location data
$sql = "SELECT latitude, longitude FROM staff WHERE phone = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $phone);  // Bind the phone parameter
$stmt->execute();
$stmt->bind_result($lat, $lon);
$stmt->fetch();
$stmt->close();

// Return the location as a JSON response
echo json_encode(['latitude' => $lat, 'longitude' => $lon]);

// Close the database connection
$conn->close();
