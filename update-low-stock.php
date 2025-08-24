<?php
// session_start();
// ob_start();
include('user/includes1/header.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $orderId = $_POST['id'];
    $newStatus = $_POST['status'];

    // Validate status
    if (!in_array($newStatus, ['Pending', 'Ordered', 'Received'])) {
        echo "Invalid Status";
        exit;
    }

    // Update order status
    $updateQuery = "UPDATE low_stock_orders SET status='$newStatus' WHERE id='$orderId'";

    if (mysqli_query($conn, $updateQuery)) {
        echo "Order status updated successfully!";
    } else {
        echo "Error updating status";
    }
}
?>


<?php include('user/includes1/footer.php') ?>