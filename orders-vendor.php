<?php include('user/includes1/header.php'); ?>

<style>
    body {
        font-size: 14px;
    }

    .table th,
    .table td {
        font-size: 13px;
        vertical-align: middle !important;
    }

    .modal-title,
    label {
        font-size: 14px;
        font-weight: normal;
    }
</style>

<div class="container-fluid px-4">
    <div class="card mt-4 shadow-sm">
        <div style="background-color:#4153B7; color:white; " class="card-header">
            <div class="row">
                <div class="col-md-4 d-flex flex-column justify-content-center">
                    <h5 class="mb-0 fw-bold">Vendor Orders</h5>
                </div>
                <div class="col-md-8">
                    <form action="" method="GET">
                        <div class="row g-1">
                            <div class="col-md-4">
                                <input type="date" name="date" class="form-control" value="<?= isset($_GET['date']) ? $_GET['date'] : ''; ?>" />
                            </div>
                            <div class="col-md-4">
                                <select name="payment_status" class="form-select">
                                    <option value="">-- Select Payment Status --</option>
                                    <option value="Cash Payment" <?= (isset($_GET['payment_status']) && $_GET['payment_status'] == 'Cash Payment') ? 'selected' : ''; ?>>Cash Payment</option>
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
            if (isset($_GET['date']) || isset($_GET['payment_status'])) {
                $orderDate = validate($_GET['date']);
                $paymentStatus = validate($_GET['payment_status']);

                if ($orderDate != '' && $paymentStatus == '') {
                    $query = "SELECT o.*, v.* FROM vendor_orders o, vendors v WHERE v.id = o.vendor_id AND o.order_date = '$orderDate' ORDER BY o.id DESC";
                } elseif ($orderDate == '' && $paymentStatus != '') {
                    $query = "SELECT o.*, v.* FROM vendor_orders o, vendors v WHERE v.id = o.vendor_id AND o.payment_mode = '$paymentStatus' ORDER BY o.id DESC";
                } elseif ($orderDate != '' && $paymentStatus != '') {
                    $query = "SELECT o.*, v.* FROM vendor_orders o, vendors v WHERE v.id = o.vendor_id AND o.order_date = '$orderDate' AND o.payment_mode = '$paymentStatus' ORDER BY o.id DESC";
                } else {
                    $query = "SELECT o.*, v.* FROM vendor_orders o, vendors v WHERE v.id = o.vendor_id ORDER BY o.id DESC";
                }
            } else {
                $query = "SELECT o.*, v.* FROM vendor_orders o, vendors v WHERE v.id = o.vendor_id ORDER BY o.id DESC";
            }

            $orders = mysqli_query($conn, $query);
            if ($orders && mysqli_num_rows($orders) > 0) {
            ?>
                <table class="table table-striped table-bordered text-center">
                    <thead class="table-secondary">
                        <tr>
                            <th>Invoice No.</th>
                            <th>Tracking No.</th>
                            <th>Vendor Name</th>
                            <th>Phone</th>
                            <th>Company Name</th>
                            <th>Order Date</th>
                            <th>Order Status</th>
                            <th>Payment Mode</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $orderItem) : ?>
                            <tr style="font-weight: normal;"> <!-- Normal font weight added here -->
                                <td class="fw-bold"><?= $orderItem['invoice_no']; ?></td>
                                <td><?= $orderItem['tracking_no']; ?></td>
                                <td><?= $orderItem['name']; ?></td>
                                <td><?= $orderItem['phone']; ?></td>
                                <td><?= $orderItem['cname']; ?></td>
                                <td><?= date('d M, Y', strtotime($orderItem['order_date'])); ?></td>
                                <td><?= $orderItem['order_sttatus']; ?></td>
                                <td><?= $orderItem['payment_mode']; ?></td>
                                <td>
                                    <a href="vendor-orders-view.php?track=<?= $orderItem['tracking_no']; ?>" class="btn btn-info btn-sm">View</a>
                                    <a href="vendor-orders-view-print.php?track=<?= $orderItem['tracking_no']; ?>" class="btn btn-primary btn-sm">Print</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php
            } else {
                echo "<h5 class='text-center'>No Record Found</h5>";
            }
            ?>
        </div>
    </div>
</div>

<?php include('user/includes1/footer.php'); ?>