<?php include('includes/header.php'); ?>

<div class="container-fluid px-4">
    <div class="card mt-4 shadow-sm">
        <div style="background-color:#212529;" class="card-header text-white">
            <div class="row">
                <div class="col-md-4">
                    <h4 class="mb-0">Vender Orders</h4>
                </div>
                <!-- Filter order by it's date and payment mode -->
                <div class="col-md-8">
                    <form action="" method="GET">
                        <div class="row g-1">
                            <div class="col-md-4">
                                <input type="date"
                                    name="date"
                                    class="form-control"
                                    value="<?= isset($_GET['date']) == true ? $_GET['date'] : ''; ?>" />
                            </div>
                            <div class="col-md-4">
                                <select name="payment_status" class="form-select">
                                    <option value="">-- Select Payment Status --</option>
                                    <option
                                        value="Cash Payment"
                                        <?= isset($_GET['payment_status']) == true
                                            ?
                                            ($_GET['payment_status'] == 'Cash Payment' ? 'selected' : '')
                                            :
                                            '';
                                        ?>>
                                        Cash Payment
                                    </option>
                                    <option
                                        value="Card Payment - Credit Card"
                                        <?= isset($_GET['payment_status']) == true
                                            ?
                                            ($_GET['payment_status'] == 'Card Payment - Credit Card' ? 'selected' : '')
                                            :
                                            '';
                                        ?>>
                                        Credit Card
                                    </option>
                                    <option
                                        value="Card Payment - Debit Card"
                                        <?= isset($_GET['payment_status']) == true
                                            ?
                                            ($_GET['payment_status'] == 'Card Payment - Debit Card' ? 'selected' : '')
                                            :
                                            '';
                                        ?>>
                                        Debit Card
                                    </option>
                                    <option
                                        value="E-Transfer"
                                        <?= isset($_GET['payment_status']) == true
                                            ?
                                            ($_GET['payment_status'] == 'E-Transfer' ? 'selected' : '')
                                            :
                                            '';
                                        ?>>
                                        E-Transfer
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-4 text-end">
                                <button type="submit" class="btn btn-primary">Filter</button>
                                <a href="orders-vendor.php" class="btn btn-danger">Reset</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="card-body">
            <?php

            // Filter orders by date of order and payment status query code

            if (isset($_GET['date']) || isset($_GET['payment_status'])) {

                // Validating the input 
                $orderDate = validate($_GET['date']);
                $paymentStatus = validate($_GET['payment_status']);

                // conditions of filter
                if ($orderDate != '' && $paymentStatus == '') {
                    $query = "SELECT o.*, v.* FROM vendor_orders o, vendors v 
                        WHERE v.id = o.vendor_id AND o.order_date = '$orderDate' ORDER BY o.id DESC";
                } elseif ($orderDate == '' && $paymentStatus != '') {
                    $query = "SELECT o.*, v.* FROM vendor_orders o, vendors v 
                        WHERE v.id = o.vendor_id AND o.payment_mode = '$paymentStatus' ORDER BY o.id DESC";
                } elseif ($orderDate != '' && $paymentStatus != '') {
                    $query = "SELECT o.*, v.* FROM vendor_orders o, vendors v 
                        WHERE v.id = o.vendor_id 
                        AND o.order_date = '$orderDate' 
                        AND o.payment_mode = '$paymentStatus' ORDER BY o.id DESC";
                } else {
                    $query = "SELECT o.*, v.* FROM vendor_orders o, vendors v 
                    WHERE v.id = o.vendor_id ORDER BY o.id DESC";
                }
            } else {
                $query = "SELECT o.*, v.* FROM vendor_orders o, vendors v
                    WHERE v.id = o.vendor_id ORDER BY o.id DESC";
            }

            $orders = mysqli_query($conn, $query);
            if ($orders) {

                if (mysqli_num_rows($orders) > 0) {
            ?>
                    <table class="table table-striped table-bordered align-items-center justify-content-center">
                        <thead>
                            <tr>
                                <th>Invoice No.</th>
                                <th>Tracking No.</th>
                                <th>V Name</th>
                                <th>V Phone</th>
                                <th>V Company Name</th>
                                <th>Order Date</th>
                                <th>Order Status</th>
                                <th>Payment Mode</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $orderItem) : ?>

                                <tr>
                                    <td class="fw-bold"><?= $orderItem['invoice_no']; ?></td>
                                    <td class="fw-bold"><?= $orderItem['tracking_no']; ?></td>
                                    <td><?= $orderItem['name']; ?></td>
                                    <td><?= $orderItem['phone']; ?></td>
                                    <td><?= $orderItem['cname']; ?></td>
                                    <td><?= date('d M, Y', strtotime($orderItem['order_date'])); ?></td>
                                    <td><?= $orderItem['order_sttatus']; ?></td>
                                    <td><?= $orderItem['payment_mode']; ?></td>
                                    <td>
                                        <div style="display: flex; justify-content: center;">
                                            <a href="vendor-orders-view.php?track=<?= $orderItem['tracking_no']; ?>" class="btn btn-info mb-0 px-2 btn-sm" style="margin-right: 5px;">View</a>
                                            <a href="vendor-orders-view-print.php?track=<?= $orderItem['tracking_no']; ?>" class="btn btn-primary mb-0 px-2 btn-sm">Print</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
            <?php
                } else {
                    echo "<h5>No Record Found</h5>";
                }
            } else {
                echo "<h5>Something Went Wrong</h5>";
            }
            ?>

        </div>
    </div>
</div>

<?php include('includes/footer.php') ?>