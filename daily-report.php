<?php
include('user/includes1/header.php');
?>

<div class="container-fluid px-4">
    <div class="card mt-4 shadow-sm">
        <div style="background-color:#4153B7; color:white; " class="card-header">
            <h4 class="mb-0">Daily Sales Report</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Invoice No.</th>
                            <th>Customer Name</th>
                            <th>Total Amount</th>
                            <th>Grand Amount</th>
                            <th>Mode Of Payment</th>
                            <th>Order Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $todayDate = date('Y-m-d');
                        $query = "SELECT o.*, c.* FROM orders o, customers c 
                                    WHERE c.id = o.customer_id AND order_date='$todayDate'";
                        $result = mysqli_query($conn, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>
                                        <td style='font-size: 13px; font-weight: normal;'>{$row['invoice_no']}</td>
                                        <td style='font-size: 13px; font-weight: normal;'>{$row['name']}</td>
                                        <td style='font-size: 13px; font-weight: normal;'>{$row['total_amount']}</td>
                                        <td style='font-size: 13px; font-weight: normal;'>{$row['grand_total']}</td>
                                        <td style='font-size: 13px; font-weight: normal;'>{$row['payment_mode']}</td>
                                        <td style='font-size: 13px; font-weight: normal;'>{$row['order_date']}</td>
                                    </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <hr />
    <a href="orders-create.php" class="btn btn-info btn-sm md-4 px-4">Place Order</a>
</div>

<?php include('user/includes1/footer.php'); ?>