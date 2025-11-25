<?php include('includes/header.php'); ?>


<!-- Add Vendor Modal -->

<div class="modal fade" id="addVendorModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modat-title fs-5" id="exampleModalLabel">Add Vendor</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>Enter Vendor Name</label>
                    <input type="text" class="form-control" id="v_name" />
                </div>
                <div class="mb-3">
                    <label>Enter Vendor Company Name</label>
                    <input type="text" class="form-control" id="vc_name" />
                </div>
                <div class="mb-3">
                    <label for="">Enter Vendor Phone</label>
                    <input type="text" class="form-control" id="v_phone">
                </div>
                <div class="mb-3">
                    <label for="">Enter Vendor Email</label>
                    <input type="email" class="form-control" id="v_email">
                </div>
                <div class="mb-3">
                    <label for="">Enter Company Address</label>
                    <input type="text" class="form-control" id="v_address">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary saveVendor">Save</button>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-4">
    <div class="card mt-4 shadow-lg border-0">
        <div style="background-color:#212529;" class="card-header  text-white">
            <h4  class="mb-0">Low Stock Create Order
                <a href="vendors.php" class="btn btn-light float-end">Back</a>
            </h4>
        </div>
        <div class="card-body">

            <?php alertMessage(); ?>

            <form action="orders-code.php" method="POST" class="p-3 bg-light rounded">

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="">Select Vendor</label>
                        <select name="vendor_id" class="form-select mySelect2">
                            <option value="">-- Select Vendor --</option>
                            <?php
                            $vendors = getAll('vendors');
                            if ($vendors) {
                                if (mysqli_num_rows($vendors) > 0) {
                                    foreach ($vendors as $vendItem) {
                            ?>
                                        <option value="<?= $vendItem['id']; ?>"><?= $vendItem['name']; ?></option>
                            <?php
                                    }
                                } else {
                                    echo '<option value="">No vendor found</option>';
                                }
                            } else {
                                echo '<option value="">Something Went Wrong</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="">Select Product</label>
                        <!-- <select name="product_id" class="form-select mySelect2">
                            <option value="">-- Select Product --</option>
                            <?php
                            $query = "SELECT name, quantity 
                                    FROM products 
                                    WHERE quantity < 10 
                                    ORDER BY quantity ASC";

                            $result = mysqli_query($conn, $query);
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<option value='" . htmlspecialchars($row['name']) . "'>" . htmlspecialchars($row['name']) . ")</option>";
                            }
                            ?>
                        </select> -->

                        <select name="product_id" class="form-select mySelect2">
                            <option value="">-- Select Product --</option>
                            <?php
                            $products = getAll('products');
                            if ($products) {
                                if (mysqli_num_rows($products) > 0) {
                                    foreach ($products as $prodItem) {
                            ?>
                                        <option value="<?= $prodItem['id']; ?>"><?= $prodItem['name']; ?></option>
                            <?php
                                    }
                                } else {
                                    echo '<option value="">No product found</option>';
                                }
                            } else {
                                echo '<option value="">Something Went Wrong</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label for="">Quantity</label>
                        <input type="number" name="quantity" value="1" class="form-control text-center" />
                    </div>

                    <div class="col-md-2 mb-3 d-flex align-items-end">
                        <br />
                        <button type="submit" name="addLowStockItem" class="btn btn-success w-100">Add Item</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Displaying Products -->
    <div class="card mt-4 shadow-lg bordered-0">
        <div class="card-header bg-danger text-white">
            <h4 class="mb-0">Low Stock Orders
                <a href="vendors.php" class="btn btn-light float-end">Back</a>
            </h4>
        </div>
        <div class="card-body" id="productArea">

            <?php alertMessage(); ?>
            <?php
            if (isset($_SESSION['productItems'])) {
                $sessionProducts = $_SESSION['productItems'];
                if (empty($sessionProducts)) {
                    unset($_SESSION['productItemIds']);
                    unset($_SESSION['productItems']);
                }
            ?>
                <div class="table-responsive mb-3">
                    <table class="table table-hover table-bordered text-center" id="productContent">
                        <thead class="table-white">
                            <tr>
                                <th>ID</th>
                                <th>Product</th>
                                <th>Barcode</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total Price</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT low_stock_orders.id, vendors.name AS vendor_name, products.price AS product_price,products.id AS product_id, products.barcode AS product_barcode,
                                products.name AS product_name, low_stock_orders.quantity, low_stock_orders.status 
                                FROM low_stock_orders
                                JOIN vendors ON low_stock_orders.vendor_id = vendors.id
                                JOIN products ON low_stock_orders.product_id = products.id
                                ORDER BY low_stock_orders.created_at DESC";

                            $result = mysqli_query($conn, $query);

                            if ($result && mysqli_num_rows($result) > 0) {
                                $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
                                foreach ($rows as $row) {
                            ?>
                                    <tr>
                                        <td><?= $row['id'] ?></td>
                                        <!-- <td><?= $row['vendor_name'] ?></td> -->
                                        <td><?= $row['product_name'] ?></td>
                                        <td><?= $row['product_barcode'] ?></td>
                                        <td><?= $row['product_price']; ?></td>
                                        <td>
                                            <!-- <div class="input-group qtyBox">
                                        <input type="hidden" value="<?= $row['product_id'] ?>" class="prodId" />
                                        <button class="input-group-text decrement">-</button>
                                        <input type="text" value="<?= $row['quantity']; ?>" class="qty quantityInput" />
                                        <button class="input-group-text increment">+</button>
                                    </div> -->
                                            <?= $row['quantity']; ?>
                                        </td>

                                        <td><?= number_format($row['product_price'] * $row['quantity'], 0); ?></td>
                                        <td><?= $row['status'] ?></td>

                                        <td>
                                            <button type="button" class="btn btn-warning updateBtn btn-sm" data-id="<?= $row['id'] ?>" data-bs-toggle="modal" data-bs-target="#updateModal">
                                                Update
                                            </button>
                                            <button type="button" class="btn btn-danger removeBtn btn-sm" data-id="<?= $row['id'] ?>">
                                                Remove
                                            </button>
                                        </td>
                                    </tr>
                                <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="6" class="text-center">No low-stock orders found</td>
                                </tr>
                            <?php
                            }
                            ?>


                        </tbody>
                    </table>
                </div>

                <!-- Payment Mode -->
                <div class="mt-3 p-3 bg-light rounded shadow-sm">
                    <div class="row">
                        <div class="col-md-4">
                            <label>Select Payment Mode</label>
                            <!-- <select id="vpayment_mode" class="form-select">
                                <option value="">-- Select Payment --</option>
                                <option value="Cash Payment">Cash Payment</option>
                                <option value="Online Payment">Online Payment</option>
                               
                            </select> -->
                            <select id="vpayment_mode" class="form-select">
                                <option value="">-- Select Payment --</option>
                                <option value="Cash Payment">Cash Payment</option>
                                <!-- <option value="Card Payment">Credit/Debit Card</option> -->
                                <option value="Card Payment - Credit Card">Card Payment-Credit Card</option>
                                <option value="Card Payment - Debit Card">Card Payment-Debit Card</option>
                                <option value="E-Transfer">E-Transfer</option>
 
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>Enter Vendor Phone Number</label>
                            <input type="text" id="vphone" class="form-control" value="" />
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <br />
                            <!-- <button type="button" class="btn btn-warning w-100 proceedToPlace">Proceed To Place Vendor Order</button> -->
                            <button type="button" class="btn btn-warning w-100 createInvoice">Place Vender Order</button>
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

<!-- Bootstrap Modal -->
<div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateModalLabel">Update Order Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="updateForm">
                    <input type="hidden" id="orderId" name="id">

                    <div class="mb-3">
                        <label for="status" class="form-label fw-bold">Select Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="Pending">Pending</option>
                            <option value="Ordered">Ordered</option>
                            <option value="Received">Received</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Update Status</button>
                </form>
            </div>
        </div>
    </div>
</div>


<?php include('includes/footer.php') ?>