<?php include('user/includes1/header.php') ?>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
    $orderId = $_POST['id'];

    // Delete query
    $deleteQuery = "DELETE FROM low_stock_orders WHERE id='$orderId'";

    if (mysqli_query($conn, $deleteQuery)) {
        echo "Order removed successfully!";
    } else {
        echo "Error deleting order.";
    }
}

?>

<?php include('user/includes1/footer.php') ?>