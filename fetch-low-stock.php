
<?php include('user/includes1/header.php')

?>

<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT status FROM low_stock_orders WHERE id='$id'";
    $result = mysqli_query($conn, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        echo json_encode($row);
    }
}
?>

<?php include('user/includes1/footer.php') ?>