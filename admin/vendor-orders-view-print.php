<?php include('includes/header.php'); ?>

<style>
    /* Print-specific styles - only apply when printing */
    @media print {
        /* Hide elements that shouldn't be printed */
        .card-header, .btn, .no-print {
            display: none !important;
        }
        
        /* Reset body and container for clean print */
        body {
            background: white !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        
        .container-fluid {
            padding: 0 !important;
        }
        
        .card {
            box-shadow: none !important;
            border: none !important;
            margin: 0 !important;
        }
        
        .card-body {
            padding: 0 !important;
        }
        
        /* 77mm Thermal Receipt Print Styling */
        #myBillingArea {
            font-family: 'Courier New', monospace !important;
            width: 77mm !important;
            max-width: 77mm !important;
            margin: 0 auto !important;
            padding: 0 !important;
            font-size: 8px !important;
            line-height: 1.1 !important;
            background: white !important;
            border: none !important;
            box-shadow: none !important;
            overflow: hidden !important;
        }
        
        /* Company header styling for print */
        #myBillingArea table:first-child {
            width: 100% !important;
            margin-bottom: 10px !important;
            border-collapse: collapse !important;
        }
        
        #myBillingArea table:first-child td {
            padding: 2px 0 !important;
            border: none !important;
        }
        
        #myBillingArea table:first-child h4 {
            font-size: 12px !important;
            font-weight: bold !important;
            margin: 0 0 2px 0 !important;
            color: #000 !important;
            text-align: center !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
        }
        
        #myBillingArea table:first-child p {
            font-size: 7px !important;
            margin: 1px 0 !important;
            color: #000 !important;
            text-align: center !important;
        }
        
        /* Customer and Invoice details styling for print */
        #myBillingArea table:first-child h5 {
            font-size: 8px !important;
            font-weight: bold !important;
            margin: 0 0 3px 0 !important;
            color: #000 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.3px !important;
        }
        
        #myBillingArea table:first-child p {
            font-size: 6px !important;
            margin: 1px 0 !important;
            color: #000 !important;
            line-height: 1.0 !important;
        }
        
        /* Products table styling for print */
        .table-responsive {
            margin-bottom: 10px !important;
            overflow: hidden !important;
        }
        
        .table-responsive table {
            width: 100% !important;
            border-collapse: collapse !important;
            margin-bottom: 8px !important;
            font-size: 6px !important;
        }
        
        .table-responsive th {
            background: none !important;
            color: #000 !important;
            font-weight: bold !important;
            text-align: left !important;
            padding: 2px 1px !important;
            border-bottom: 1px dotted #000 !important;
            font-size: 6px !important;
            text-transform: uppercase !important;
        }
        
        .table-responsive td {
            padding: 1px 1px !important;
            border: none !important;
            font-size: 6px !important;
            color: #000 !important;
            line-height: 1.0 !important;
        }
        
        /* Column width optimization for 77mm print */
        .table-responsive th:nth-child(1),
        .table-responsive td:nth-child(1) {
            width: 8% !important;
        }
        
        .table-responsive th:nth-child(2),
        .table-responsive td:nth-child(2) {
            width: 45% !important;
        }
        
        .table-responsive th:nth-child(3),
        .table-responsive td:nth-child(3) {
            width: 25% !important;
            font-size: 5px !important;
        }
        
        /* Combined Price/Quantity/Total column */
        .table-responsive th:nth-child(4),
        .table-responsive td:nth-child(4) {
            width: 22% !important;
            text-align: right !important;
        }
        
        /* Ensure table fits within 77mm */
        .table-responsive {
            width: 100% !important;
            max-width: 77mm !important;
            overflow: hidden !important;
        }
        
        .table-responsive table {
            width: 100% !important;
            max-width: 77mm !important;
            table-layout: fixed !important;
        }
        
        /* Totals styling for print */
        .table-responsive tr:nth-last-child(-n+4) td {
            font-weight: bold !important;
            font-size: 7px !important;
            border-top: 1px dotted #000 !important;
            padding-top: 2px !important;
            padding-right: 20px !important;
        }
        
        .table-responsive tr:nth-last-child(1) td {
            font-size: 8px !important;
            color: #000 !important;
            border-top: 2px dotted #000 !important;
            padding-top: 3px !important;
            padding-right: 20px !important;
        }
        
        /* Payment mode styling for print */
        .table-responsive tr:last-child td {
            font-size: 7px !important;
            text-align: center !important;
            border-top: 1px dotted #000 !important;
            padding-top: 3px !important;
        }
        
        /* Barcode styling for print */
        .table-responsive img {
            max-width: 50mm !important;
            height: auto !important;
            margin: 8px auto !important;
            display: block !important;
        }
        
        /* Add dotted lines for thermal receipt effect in print */
        #myBillingArea::before {
            content: "" !important;
            display: block !important;
            height: 1px !important;
            background: repeating-linear-gradient(to right, #000 0, #000 2px, transparent 2px, transparent 4px) !important;
            margin: 8px 0 !important;
        }
        
        #myBillingArea::after {
            content: "THANK YOU!" !important;
            display: block !important;
            text-align: center !important;
            font-weight: bold !important;
            font-size: 8px !important;
            margin-top: 10px !important;
            color: #000 !important;
        }
        
        /* Page break control */
        .table-responsive {
            page-break-inside: avoid !important;
        }
        
        /* Ensure clean print margins for 77mm width */
        @page {
            margin: 0 !important;
            size: 77mm auto !important;
        }
    }
</style>

<div class="container-fluid px-4">
    <div class="card mt-4 shadow-sm">
        <div style="background-color:#212529;" class="card-header text-white">
            <h4 class="mb-0">Print Order
                <a href="orders-vendor.php" class="btn btn-danger btn-sm float-end">Back</a>
            </h4>
        </div>
        <div class="card-body">

            <div id="myBillingArea">
                <?php
                if (isset($_GET['track'])) {
                    $trackingNo = validate($_GET['track']);
                    if ($trackingNo == '') {
                ?>
                        <div class="text-center py-5">
                            <h5>Please Provide Tracking Number</h5>
                            <div>
                                <a href="orders-vendor.php" class="btn btn-primary mt-4 w-25">Go Back To Orders</a>
                            </div>
                        </div>
                    <?php
                    }

                    $orderQuery = "SELECT o.*, v.* FROM vendor_orders o, vendors v
                    WHERE v.id=o.vendor_id AND tracking_no='$trackingNo' LIMIT 1";
                    $orderQueryRes = mysqli_query($conn, $orderQuery);
                    if (!$orderQueryRes) {
                        echo "<h5>Something Went Wrong</h5>";
                        return false;
                    }

                    if (mysqli_num_rows($orderQueryRes) > 0) {
                        $orderDataRow = mysqli_fetch_assoc($orderQueryRes);
                    ?>
                        <table style="width: 100%; margin-bottom: 20px;">
                            <tbody>
                                <tr>
                                    <td style="text-align: center;" colspan="2">
                                        <h4 style="font-size: 23px; line-height: 30px; margin: 2px; padding: 0;">Bitquark Technologies</h4>
                                        <p style="font-size: 16px; line-height: 24px; margin: 2px; padding: 0;">3015 5 Avenue NE Calgary AB T2A 6C9</p>
                                        <p style="font-size: 16px; line-height: 24px; margin: 2px; padding: 0;">Bitquark Technologies Pvt. Ltd.</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <h5 style="font-size: 20px; line-height: 30px; margin: 0px; padding: 0;">Customer Details</h5>
                                        <p style="font-size: 14px; line-height: 20px; margin: 0; padding: 0;">Customer Name: <?= $orderDataRow['name'] ?> </p>
                                        <p style="font-size: 14px; line-height: 20px; margin: 0; padding: 0;">Customer Phone No.: <?= $orderDataRow['phone'] ?> </p>
                                        <p style="font-size: 14px; line-height: 20px; margin: 0; padding: 0;">Customer Email Id: <?= $orderDataRow['email'] ?> </p>
                                    </td>
                                    <td style="text-align: right;">
                                        <h5 style="font-size: 20px; line-height: 30px; margin: 0px; padding: 0;">Invoice Details</h5>
                                        <p style="font-size: 14px; line-height: 20px; margin: 0; padding: 0;">Invoice No: <?= $orderDataRow['invoice_no']; ?> </p>
                                        <p style="font-size: 14px; line-height: 20px; margin: 0; padding: 0;">Tracking No: <?= $orderDataRow['tracking_no']; ?> </p>
                                        <p style="font-size: 14px; line-height: 20px; margin: 0; padding: 0;">Invoice Date: <?= date('d M Y'); ?> </p>
                                        <p style="font-size: 14px; line-height: 20px; margin: 0; padding: 0;">Address: 3015 5 Ave NE, Calgary, AB T2A 6K4, Canada </p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <?php
                    } else {
                        echo "<h5>No Data Found</h5>";
                        return false;
                    }

                    $orderItemQuery = "SELECT oi.quantity as orderItemQuantity, oi.price as orderItemPrice, o.*, oi.*, p.* 
                    FROM vendor_orders o, vendor_order_items oi, products p 
                    WHERE oi.order_id = o.id AND p.id = oi.product_id AND o.tracking_no = '$trackingNo'";

                    $orderItemQueryRes = mysqli_query($conn, $orderItemQuery);
                    if ($orderItemQueryRes) {

                        if (mysqli_num_rows($orderItemQueryRes) > 0) {

                        ?>
                            <div class="table-responsive mb-3">
                                <table style="width: 100%;" cellpadding="5">
                                    <thead>
                                        <tr>
                                            <th align="start" style="border-bottom: 1px solid #ccc;" width="8%">ID</th>
                                            <th align="start" style="border-bottom: 1px solid #ccc;" width="45%">Product Name</th>
                                            <th align="start" style="border-bottom: 1px solid #ccc;" width="25%">Barcode</th>
                                            <th align="start" style="border-bottom: 1px solid #ccc;" width="22%">Price/Qty/Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 1;

                                        foreach ($orderItemQueryRes as $key => $row) :

                                        ?>
                                            <tr>
                                                <td style="border-bottom: 1px solid #ccc"><?= $i++; ?></td>
                                                <td style="border-bottom: 1px solid #ccc"><?= $row['name']; ?></td>
                                                <td style="border-bottom: 1px solid #ccc"><?= $row['barcode']; ?></td>
                                                <td style="border-bottom: 1px solid #ccc; text-align: right;">
                                                    $<?= number_format($row['orderItemPrice'], 0) ?><br>
                                                    Qty: <?= $row['orderItemQuantity'] ?><br>
                                                    <strong>$<?= number_format($row['orderItemPrice'] * $row['orderItemQuantity'], 0) ?></strong>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                        <tr>
                                            <td colspan="3" style="font-weight: bold; text-align:right;">Total Amount</td>
                                            <td style="font-weight: bold; text-align:right; padding-right: 20px;">$<?= number_format($row['total_amount'], 0) ?></td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" style="font-weight: bold; text-align:right;">Total Tax</td>
                                            <td style="font-weight: bold; text-align:right; padding-right: 20px;">$<?= number_format($row['gst_amount'], 0) ?></td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" style="font-weight: bold; text-align:right;">Grand Total</td>
                                            <td style="font-weight: bold; text-align:right; padding-right: 20px;">$<?= number_format($row['grand_total'], 0) ?></td>
                                        </tr>
                                        <tr>
                                            <td colspan="4" style="text-align: center;">Payment Mode: <?= $row['payment_mode']; ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <?php
                                $order_id = $orderDataRow['invoice_no'];
                                echo "<img src='https://barcode.tec-it.com/barcode.ashx?data=$order_id&code=Code128' style='margin-right: 50px;' /> ";
                                $tracking_id = $orderDataRow['tracking_no'];
                                echo "<img src='https://barcode.tec-it.com/barcode.ashx?data=$tracking_id&code=Code128' />";
            ?>
                            </div>
                    <?php

                        } else {
                            echo "<h5>No Data Found</h5>";
                            return false;
                        }
                    } else {
                        echo "<h5>Something Went Wrong</h5>";
                        return false;
                    }
                } else {
                    ?>
                    <div class="text-center py-5">
                        <h5>No Tracking Number Parameter Found</h5>
                        <div>
                            <a href="orders.php" class="btn btn-primary mt-4 w-25">Go Back To Orders</a>
                        </div>
                    </div>
                <?php
                }

                ?>
            </div>

            <div class="mt-4 text-end">
                <button class="btn btn-info px-4 mx-1" onclick="printMyBillingArea()">Print</button>
                <button class="btn btn-primary px-4 mx-1" onclick="downloadPDF('<?= $orderDataRow['invoice_no']; ?>')">Download Pdf</button>
            </div>

<script>
function printMyBillingArea() {
    // Hide all elements except the receipt
    const originalDisplay = {};
    const elementsToHide = document.querySelectorAll('.card-header, .btn, .no-print, .container-fluid > *:not(.card)');
    
    // Store original display values and hide elements
    elementsToHide.forEach(el => {
        originalDisplay[el] = el.style.display;
        el.style.display = 'none';
    });
    
    // Print the page
    window.print();
    
    // Restore original display values after printing
    setTimeout(() => {
        elementsToHide.forEach(el => {
            if (originalDisplay[el] !== undefined) {
                el.style.display = originalDisplay[el];
            } else {
                el.style.display = '';
            }
        });
    }, 1000);
}

function downloadPDF(invoiceNo) {
    // Implementation for PDF download
    alert('PDF download functionality will be implemented here for invoice: ' + invoiceNo);
}
</script>


        </div>
    </div>
</div>

<?php include('includes/footer.php') ?>