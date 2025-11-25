<?php
include('user/includes1/header.php');
// if (!isset($_SESSION['productItems'])) {
//     echo '<script> window.location.href = "low-stock-vendor-orders.php"; </script>';
// }
if (!isset($_SESSION['vendorProductItems'])) {
    echo '<script> window.location.href = "low-stock-vendor-orders.php"; </script>';
}
?>

<!-- Modals -->
<div class="modal fade" id="venderOrderSuccessModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Order Placed Successfully</h1>
            </div> -->
            <div class="modal-body">

                <div class="mb-3 p-4">
                    <h5 id="venderOrderPlaceSuccessMessage"></h5>
                </div>

                <a href="orders-vendor.php" class="btn btn-secondary">Close</a>
                <a href="payment.php" class="btn btn-info">Payment</a>
                <button type="button" onclick="printVendorBill()" class="btn btn-danger">Print</button>
                <button type="button" onclick="downloadVendorPDF('<?= $_SESSION['invoice_no']; ?>')" class="btn btn-warning">Download PDF</button>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card mt-4">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Order Summary</h4>
                        <a href="low-stock-vendor-orders.php" class="btn btn-danger">Back To Create Order</a>
                    </div>
                </div>

                <div class="card-body">
                    <?php alertMessage(); ?>
                    <!-- Billing Section -->
                    <div id="billingSection">
                        <?php
                        if (isset($_SESSION['vphone'])) {
                            $phone = validate($_SESSION['vphone']);
                            $invoiceNo = validate($_SESSION['invoice_no']);

                            $vendorQuery = mysqli_query($conn, "SELECT * FROM vendors WHERE phone = '$phone' LIMIT 1");
                            if ($vendorQuery) {
                                if (mysqli_num_rows($vendorQuery) > 0) {
                                    $vRowData = mysqli_fetch_assoc($vendorQuery);
                        ?>
                                    <table style="width: 100%; margin-bottom: 20px;">
                                        <tbody>
                                            <tr>
                                                <td style="text-align: center;" colspan="2">
                                                    <h4 style="font-size: 23px;line-height:30px; margin: 2px; padding: 0;">Bitquark Technologies</h4>
                                                    <p style="font-size: 16px; line-height: 24px; margin: 2px; padding: 0;">3015 5 Avenue NE Calgary AB T2A 6C9</p>
                                                    <p style="font-size: 16px; line-height: 24px; margin: 2px; padding: 0;">Bitquark Technologies Pvt. Ltd.</p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <h5 style="font-size: 20px; line-height: 30px; margin: 0px; padding: 0;">Vendor Details</h5>
                                                    <p style="font-size: 14px; line-height: 20px; margin: 0; padding: 0;">Vendor Name: <?= $vRowData['name'] ?> </p>
                                                    <p style="font-size: 14px; line-height: 20px; margin: 0; padding: 0;">Vendor Phone No.: <?= $vRowData['phone'] ?> </p>
                                                    <p style="font-size: 14px; line-height: 20px; margin: 0; padding: 0;">Vendor Email Id: <?= $vRowData['email'] ?> </p>
                                                </td>
                                                <td style="text-align: right;">
                                                    <h5 style="font-size: 20px; line-height: 30px; margin: 0px; padding: 0;">Invoice Details</h5>
                                                    <p style="font-size: 14px; line-height: 20px; margin: 0; padding: 0;">Invoice No: <?= $invoiceNo; ?> </p>
                                                    <p style="font-size: 14px; line-height: 20px; margin: 0; padding: 0;">Invoice Date: <?= date('d M Y'); ?> </p>
                                                    <p style="font-size: 14px; line-height: 20px; margin: 0; padding: 0;">Address: 3015 5 Ave NE, Calgary, AB T2A 6K4, Canada </p>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                        <?php
                                } else {
                                    echo "<h5>No Vendor Found</h5>";
                                    return;
                                }
                            }
                        }
                        ?>

                        <?php
                        if (isset($_SESSION['vendorProductItems'])) {
                            $sessionProducts = $_SESSION['vendorProductItems'];
                        ?>
                            <div class="table-responsive mb-3">
                                <table style="width: 100%;" cellpadding="5">
                                    <thead>
                                        <tr>
                                            <th align="start" style="border-bottom: 1px solid #ccc;" width="5%">ID</th>
                                            <th align="start" style="border-bottom: 1px solid #ccc;">Product Name</th>
                                            <th align="start" style="border-bottom: 1px solid #ccc;">Barcode</th>
                                            <th align="start" style="border-bottom: 1px solid #ccc;" width="10%">Price</th>
                                            <th align="start" style="border-bottom: 1px solid #ccc;" width="10%">Quantity</th>
                                            <th align="start" style="border-bottom: 1px solid #ccc;" width="15%">Total Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 1;
                                        $totalAmount = 0;
                                        foreach ($sessionProducts as $key => $row) :
                                            $totalAmount += $row['price'] * $row['quantity']
                                        ?>
                                            <tr>
                                                <td style="border-bottom: 1px solid #ccc"><?= $i++; ?></td>
                                                <td style="border-bottom: 1px solid #ccc"><?= $row['name']; ?></td>
                                                <td style="border-bottom: 1px solid #ccc"><?= $row['barcode']; ?></td>
                                                <td style="border-bottom: 1px solid #ccc"><?= number_format($row['price'], 0) ?></td>
                                                <td style="border-bottom: 1px solid #ccc"><?= $row['quantity'] ?></td>
                                                <td style="border-bottom: 1px solid #ccc" class="fw-bold">
                                                    <?= number_format($row['price'] * $row['quantity'], 0) ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                        <tr>
                                            <td colspan="4" style="font-weight: bold; text-align:right;">Total Amount</td>
                                            <td colspan="1" style="font-weight: bold;">$<?= number_format($totalAmount, 0) ?></td>
                                        </tr>

                                        <?php
                                        // Calculate GST (18%)
                                        $gstAmount = $totalAmount * 0.18;
                                        $grandTotal = $totalAmount + $gstAmount;
                                        ?>

                                        <tr>
                                            <td colspan="4" style="font-weight: bold; text-align:right;">Total Tax</td>
                                            <td colspan="1" style="font-weight: bold;">$<?= number_format($gstAmount, 0) ?></td>
                                        </tr>

                                        <tr>
                                            <td colspan="4" style="font-weight: bold; text-align:right;">Grand Total</td>
                                            <td colspan="1" style="font-weight: bold;">$<?= number_format($grandTotal, 0) ?></td>
                                        </tr>

                                        <tr>
                                            <td colspan="5">Payment Mode: <?= $_SESSION['vpayment_mode']; ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <?php
                                $order_id = $invoiceNo;;
                                echo "<img src='https://barcode.tec-it.com/barcode.ashx?data=$order_id&code=Code128' style='margin-right: 50px;' /> ";
                                ?>
                            </div>
                        <?php
                        } else {
                            echo '<h5 class="text-center">No Items Added</h5>';
                        }
                        ?>
                    </div>

                    <?php if (isset($_SESSION['vendorProductItems'])) : ?>
                        <div class="mt-4 text-end">
                            <button type="button" class="btn btn-primary px-4 mx-1" id="vendorSaveOrder">Save</button>
                            <button class="btn btn-info px-4 mx-1" onclick="printVendorBill()">Print</button>
                            <button class="btn btn-warning px-4 mx-1" onclick="downloadVendorPDF('<?= $_SESSION['invoice_no']; ?>')">Download Pdf</button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>


<?php include('user/includes1/footer.php') ?>