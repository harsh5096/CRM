<?php
session_start();
// include 'conn.php';
include '../config/dbcon.php';

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$me = $_SESSION['email'];

if (isset($_POST['message_id'])) {
    $msg_id = intval($_POST['message_id']);

    // Ensure this message belongs to the logged-in user
    $check = mysqli_query($conn, "SELECT * FROM message WHERE id = $msg_id AND sender_email = '$me'");

    if (mysqli_num_rows($check) > 0) {
        // Delete message (and maybe also delete image file)
        $msg_data = mysqli_fetch_assoc($check);
        if (!empty($msg_data['image']) && file_exists($msg_data['image'])) {
            unlink($msg_data['image']); // delete the image from server
        }

        mysqli_query($conn, "DELETE FROM message WHERE id = $msg_id");
    }
}

$receiver = $_GET['user'] ?? '';
header("Location: chat.php?user=" . urlencode($receiver));
exit();
