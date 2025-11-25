<?php include('includes/header.php'); ?>

<!-- Add Customer Modal -->

<div class="modal fade" id="addCustomerModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Add Customer</h1>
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
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary saveCustomer">Save</button>
            </div>
        </div>
    </div>
</div>




<div class="container-fluid px-4">
    <div class="card mt-4 shadow-sm">
        <div style="background-color:#212529;" class="card-header text-white">
            <h4 class="mb-0">Create Order
                <a href="orders.php" class="btn btn-danger float-end">Back</a>
            </h4>
        </div>
        <div class="card-body">

            <?php alertMessage(); ?>

            <form action="orders-code.php" method="POST">

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="">Scan Barcode</label>
                        <input type="text" name="barcode" id="barcodeInput" class="form-control" placeholder="Scan barcode here..." autofocus>

                    </div>
                    <div class="col-md-2 mb-3">
                        <label for="">Quantity</label>
                        <input type="number" name="quantity" value="1" class="form-control" />
                    </div>

                    <div class="col-md-3 mb-3 text-end">
                        <br />
                        <button type="submit" name="addItem" class="btn btn-primary">Add Item</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Displaying Products -->

    <div class="card mt-3">
        <div class="card-header">
            <h4 class="mb-0">Products</h4>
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
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Product Name</th>
                                <th>Barcode</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total Price</th>
                                <th>Remove</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            foreach ($sessionProducts as $key => $item) :
                            ?>
                                <tr>
                                    <td><?= $i++; ?></td>
                                    <td><?= $item['name']; ?></td>
                                    <td><?= $item['barcode']; ?></td>

                                    <td><?= $item['price']; ?></td>
                                    <td>
                                        <!-- <div class="input-group qtyBox">
                                            <input type="hidden" value="<?= $item['product_id'] ?>" class="prodId" />
                                            <button class="input-group-text decrement">-</button>
                                            <input type="number" value="<?= $item['quantity']; ?>" class="qty quantityInput" />
                                            <button class="input-group-text increment">+</button>
                                        </div> -->
                                        <?= $item['quantity']; ?>
                                    </td>
                                    <td><?= number_format($item['price'] * $item['quantity'], 0); ?></td>
                                    <td>
                                        <a href="orders-item-delete.php?index=<?= $key; ?>" class="btn btn-danger">Remove</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Payment Button  -->

                <div class="mt-2">
                    <hr>
                    <div class="row">
                        <!-- <div class="col-md-4">
                            <label>Select Payment Mode</label>
                            <select id="payment_mode" class="form-select">
                                <option value="">-- Select Payment --</option>
                                <option value="Cash Payment">Cash Payment</option>
                                <option value="Online Payment">Online Payment</option>
                            </select>
                        </div> -->
                        <div class="col-md-4">
                            <label>Select Payment Mode</label>
                            <!-- <select id="payment_mode" class="form-select">
                                <option value="">-- Select Payment --</option>
                                <option value="Cash Payment">Cash Payment</option>
                                <option value="Online Payment">Online Payment</option>
                            </select> -->

                            <select id="payment_mode" class="form-select">
                                <option value="">-- Select Payment --</option>
                                <option value="Cash Payment">Cash Payment</option>
                                <option value="Card Payment - Credit Card">Card Payment-Credit Card</option>
                                <option value="Card Payment - Debit Card">Card Payment-Debit Card</option>
                                <option value="E-Transfer">E-Transfer</option>
                            </select>

                            <!-- Hidden dropdown for credit/debit card options -->

                        </div>
                        <div class="col-md-4">
                            <label>Enter Customer Phone Number</label>
                            <input type="text" id="cphone" class="form-control" value="" />
                        </div>
                        <div class="col-md-4">
                            <br />
                            <button type="button" class="btn btn-warning w-100 proceedToPlace">Proceed to place order</button>
                        </div>
                    </div>
                </div>
            <?php
            } else {
                echo '<h5> No Items Added </h5>';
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


<script>
    function showCardOptions() {
        const paymentMode = document.getElementById("payment_mode").value;
        const cardOptions = document.getElementById("cardOptions");

        console.log("Selected Payment Mode:", paymentMode); // Debugging line

        // Show card options only if "Card Payment" is selected
        if (paymentMode === "Card Payment") {
            cardOptions.style.display = "block";
        } else {
            cardOptions.style.display = "none";
        }
    }

    function handleCardTypeSelection() {
        const cardType = document.getElementById("card_type").value;
        console.log("Selected Card Type:", cardType); // Debugging line

        // You can add any additional logic here based on the selected card type
        // For example, you might want to validate the card type or display additional options
    }
</script>