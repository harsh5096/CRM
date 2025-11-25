<?php include('includes/header.php'); ?>

<div class="container-fluid px-4">
    <div class="card mt-4 shadow-sm">
        <div style="background-color:#212529;" class="card-header text-white">
            <h4 class="mb-0">Edit Customer
                <a href="customers.php" class="btn btn-danger float-end">Back</a>
            </h4>
        </div>
        <div class="card-body">

            <?php alertMessage(); ?>

            <form action="code.php" method="POST">

                <?php
                $paramValue = checkParamId('id');
                if (!is_numeric($paramValue)) {
                    echo '<h5>' . $paramValue . '</h5>';
                    return false;
                }

                // Fetching data
                $customer = getById('customers', $paramValue);
                if ($customer['status'] == 200) {

                ?>

                    <!-- id  -->

                    <input type="hidden" name="customerId" value="<?= $customer['data']['id']; ?>" />

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="">Name *</label>
                            <input type="text" name="name" required value="<?= $customer['data']['name']; ?>" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="">Email Id</label>
                            <input type="email" name="email" value="<?= $customer['data']['email']; ?>" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="">Phone </label>
                            <input type="tel" name="phone" value="<?= $customer['data']['phone']; ?>" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="">Address *</label>
                            <input type="text" name="address" value="<?= $customer['data']['address']; ?>" required class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="">City *</label>
                            <input type="text" name="city" value="<?= $customer['data']['city']; ?>" required class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="">State *</label>
                            <input type="text" name="state" value="<?= $customer['data']['state']; ?>" required class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="">Zip Code *</label>
                            <input type="text" name="zip_code" value="<?= $customer['data']['zip_code']; ?>" required class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="">Country *</label>
                            <input type="text" name="country" value="<?= $customer['data']['country']; ?>" required class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label>Status (UnChecked=Visible, Checked=Hidden)</label>
                            <br />
                            <input type="checkbox" name="status" <?= $customer['data']['status'] == true ? 'checked' : ''; ?> style="width:30px;height:30px" ;>
                        </div>

                        <div class="col-md-12 mb-3 text-end">
                            <br />
                            <button type="submit" name="updateCustomer" class="btn btn-primary">Update</button>
                        </div>
                    </div>
                <?php
                } else {
                    echo '<h5>' . $customer['message'] . '</h5>';
                }
                ?>


            </form>
        </div>
    </div>
</div>

<?php include('includes/footer.php') ?>