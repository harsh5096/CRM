<?php include('includes/header.php'); ?>

<div class="container-fluid px-4">
    <div class="card mt-4 shadow-sm">
        <div style="background-color:#212529;" class="card-header text-white">
            <h4 class="mb-0">Add Vendor
                <a href="vendors.php" class="btn btn-danger float-end">Back</a>
            </h4>
        </div>
        <div class="card-body">

            <?php alertMessage(); ?>

            <form action="code.php" method="POST">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="">Name *</label>
                        <input type="text" name="name" required class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="">Company Name</label>
                        <input type="text" name="cname" required class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="">City</label>
                        <input type="text" name="city" required class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="">Email Id</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="">Phone </label>
                        <input type="tel" name="phone" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="">Address *</label>
                        <input type="text" name="address" required class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label>Status (UnChecked=Visible, Checked=Hidden)</label>
                        <br />
                        <input type="checkbox" name="status" style="width:30px;height:30px" ;>
                    </div>

                    <div class="col-md-12 mb-3 text-end">
                        <br />
                        <button type="submit" name="saveVendor" class="btn btn-primary">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include('includes/footer.php') ?>