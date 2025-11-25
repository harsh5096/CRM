<?php include('includes/header.php'); ?>

<div class="container-fluid px-4">
    <div class="card mt-4 shadow-sm">
        <div style="background-color:#212529;" class="card-header text-white">
            <h4 class="mb-0">Edit vendor
                <a href="vendors.php" class="btn btn-danger float-end">Back</a>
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
                $vendor = getById('vendors', $paramValue);
                if ($vendor['status'] == 200) {

                ?>

                    <!-- id  -->

                    <input type="hidden" name="vendorId" value="<?= $vendor['data']['id']; ?>" />

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="">Name *</label>
                            <input type="text" name="name" required value="<?= $vendor['data']['name']; ?>" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="">Company Name </label>
                            <input type="text" name="cname" required value="<?= $vendor['data']['cname']; ?>" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="">City </label>
                            <input type="text" name="city" required value="<?= $vendor['data']['city']; ?>" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="">Email Id</label>
                            <input type="email" name="email" value="<?= $vendor['data']['email']; ?>" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="">Phone </label>
                            <input type="tel" name="phone" value="<?= $vendor['data']['phone']; ?>" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="">Address *</label>
                            <input type="text" name="address" value="<?= $vendor['data']['address']; ?>" required class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label>Status (UnChecked=Visible, Checked=Hidden)</label>
                            <br />
                            <input type="checkbox" name="status" <?= $vendor['data']['status'] == true ? 'checked' : ''; ?> style="width:15px;height:15px" ;>
                        </div>

                        <div class="col-md-12 mb-3 text-end">
                            <br />
                            <button type="submit" name="updatevendor" class="btn btn-primary">Update</button>
                        </div>
                    </div>
                <?php
                } else {
                    echo '<h5>' . $vendor['message'] . '</h5>';
                }
                ?>


            </form>
        </div>
    </div>
</div>

<?php include('includes/footer.php') ?>