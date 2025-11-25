<?php include('includes/header.php'); ?>
<style>
    .form-control, .datatable-input {
    display: block;
    width: 100%;
    padding: 0.375rem 0.75rem;
    font-size: 12px;
    font-weight: 400;
    line-height: 1.5;
    color: #212529;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid #ced4da;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    border-radius: 0.375rem;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}
    </style>

<div class="modal fade" id="addCustomerModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel">Add Customer</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Message container for success/error messages -->
                <div id="customerMessage" class="alert d-none"></div>

                <div class="mb-2">
                    <label for="c_name" class="form-label form-label-sm">Enter Customer Name</label>
                    <input type="text" class="form-control form-control-sm" id="c_name" />
                </div>
                <div class="mb-2">
                    <label for="c_email" class="form-label form-label-sm">Enter Email</label>
                    <input type="text" class="form-control form-control-sm" id="c_email" />
                </div>
                <div class="mb-2">
                    <label for="c_phone" class="form-label form-label-sm">Enter Phone Number</label>
                    <input type="text" class="form-control form-control-sm" id="c_phone" />
                </div>
                <div class="mb-2">
                    <label for="c_address" class="form-label form-label-sm">Enter Address</label>
                    <input type="text" class="form-control form-control-sm" id="c_address" />
                </div>
                <div class="mb-2">
                    <label for="c_city" class="form-label form-label-sm">Enter City</label>
                    <input type="text" class="form-control form-control-sm" id="c_city" />
                </div>
                <div class="mb-2">
                    <label for="c_state" class="form-label form-label-sm">Enter State</label>
                    <input type="text" class="form-control form-control-sm" id="c_state" />
                </div>
                <div class="mb-2">
                    <label for="c_zipcode" class="form-label form-label-sm">Enter Zip Code</label>
                    <input type="text" class="form-control form-control-sm" id="c_zipcode" />
                </div>
                <div class="mb-2">
                    <label for="c_country" class="form-label form-label-sm">Enter Country</label>
                    <input type="text" class="form-control form-control-sm" id="c_country" />
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary btn-sm saveCustomer">Save</button>
            </div>
        </div>
    </div>
</div>


<div class="container-fluid px-4">
    <div class="card mt-4 shadow-sm">
        <div style="background-color:#262525; color:white; " class="card-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold">Create Order</h6>
            <a href="orders.php" class="btn btn-danger btn-sm">Back</a>
        </div>
        <div class="card-body">
            <?php alertMessage(); ?>
            <form action="orders-code.php" method="POST">
                <div class="row align-items-end">
                    <div class="col-md-4 mb-2">
                    <label style="display:block; margin-bottom: 7px;">Scan Barcode</label>
                        <input type="text" name="barcode" id="barcodeInput" class="form-control" placeholder="Scan barcode here..." autofocus>
                    </div>
                    <div class="col-md-2 mb-2">
                        <label class="form-label form-label-sm">Quantity</label>
                        <input type="number" name="quantity" value="1" class="form-control form-control-sm" />
                    </div>
                    <div class="col-md-2 mb-2 d-flex">
                        <button type="submit" name="addItem" class="btn btn-primary btn-sm">Add Item</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-header">
            <h6 class="mb-0 fw-bold">Products</h6>
        </div>
        <div class="card-body" id="productArea">
            <?php
            if (isset($_SESSION['productItems'])) {
                $sessionProducts = $_SESSION['productItems'];
                if (empty($sessionProducts)) {
                    unset($_SESSION['productItemIds']);
                    unset($_SESSION['productItems']);
                }
            ?>
                <div class="table-responsive mb-3" id="productContent">
                    <table class="table table-bordered table-striped" style="font-size: 0.9rem;">
                        <thead>
                            <tr>
                                <th class="align-middle">Id</th>
                                <th class="align-middle">Product Name</th>
                                <th class="align-middle">Barcode</th>
                                <th class="align-middle">Price</th>
                                <th class="align-middle">Quantity</th>
                                <th class="text-end align-middle">Total Price</th>
                                <th class="text-center align-middle">Remove</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            foreach ($sessionProducts as $key => $item) :
                            ?>
                                <tr>
                                    <td class="align-middle"><?= $i++; ?></td>
                                    <td class="fw-normal align-middle"><?= $item['name']; ?></td>
                                    <td class="fw-normal align-middle"><?= $item['barcode']; ?></td>
                                    <td class="fw-normal align-middle"><?= $item['price']; ?></td>
                                    <td class="align-middle">
                                        <!-- <div class="d-flex align-items-center">
                                            <div class="input-group qtyBox input-group-sm">
                                                <input type="hidden" value="<?= $item['product_id'] ?>" class="prodId" />
                                                <button class="input-group-text decrement">-</button>
                                                <input type="text" value="<?= $item['quantity']; ?>" class="qty quantityInput form-control form-control-sm text-center" />
                                                <button class="input-group-text increment">+</button>
                                            </div>
                                        </div> -->
                                        <?= $item['quantity']; ?>
                                    </td>
                                    <td class="fw-normal text-end align-middle"><?= number_format($item['price'] * $item['quantity'], 0); ?></td>
                                    <td class="text-center align-middle">
                                        <a href="orders-item-delete.php?index=<?= $key; ?>" class="btn btn-danger btn-sm">Remove</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-2">
                    <hr>
                    <div class="row align-items-center">
                        <div class="col-md-4 mb-2">
                        <label class="form-label fs-6">Select Payment Mode</label>

                            <select id="payment_mode" class="form-select">
                                <option value="">-- Select Payment --</option>
                                <option value="Cash Payment">Cash Payment</option>
                                <option value="Card Payment - Credit Card">Card Payment-Credit Card</option>
                                <option value="Card Payment - Debit Card">Card Payment-Debit Card</option>
                                <option value="E-Transfer">E-Transfer</option>
                                <option value="Credit Customer">Credit Customer (Weekly/Monthly)</option>
                            </select>
                            <!-- <select id="payment_mode" class="form-select form-select-sm">
                                <option value="">-- Select Payment --</option>
                                <option value="Cash Payment">Cash Payment</option>
                                <option value="Online Payment">Online Payment</option>
                            </select> -->
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="form-label fs-6">Enter Customer Phone Number</label>
                            <input type="text" id="cphone" class="form-control form-control-sm" value="" />

                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="form-label fs-6">Enter Type Of Billing</label>
                            <select id="billing_type" class="form-control">
                                <option value="instant">Instant Payment</option>
                                <option value="weekly">Weekly Billing</option>
                                <option value="monthly">Monthly Billing</option>
                            </select>


                        </div>

                        <div class="col-12 mt-4 text-end">
                            <button type="button" class="btn btn-warning btn-sm w-100 proceedToPlace">Proceed to place order</button>
                        </div>
                    </div>
                </div>
            <?php
            } else {
                echo '<h6 class="text-center">No Items Added</h6>';
            }
            ?>
        </div>
    </div>
</div>


<?php include('includes/footer.php') ?>


<!-- <script>
    function showCardOptions() {
        const paymentMode = document.getElementById("payment_mode").value;
        const cardOptions = document.getElementById("cardOptions");
        console.log("Selected Payment Mode:", paymentMode);
        if (paymentMode === "Card Payment") {
            cardOptions.style.display = "block";
        } else {
            cardOptions.style.display = "none";
        }
}


</script> -->

