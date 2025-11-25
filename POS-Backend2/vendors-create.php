<?php include('user/includes1/header.php'); ?>

<div class="container-fluid px-4">
    <div class="card mt-4"> 
        <div style="background-color:#4153B7; color:white; " class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Add Vendor</h4>
            <a href="vendors.php" class="btn btn-danger">Back</a>
        </div>

        <div class="card-body">
            <?php alertMessage(); ?>

            <form action="code.php" method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" required class="form-control" placeholder="Enter Vendor Name">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="cname" class="form-label">Company Name</label>
                            <input type="text" name="cname" id="cname" class="form-control" placeholder="Enter Company Name">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="cname" class="form-label">City</label>
                            <input type="text" name="city" id="cname" class="form-control" placeholder="Enter Company Name">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" name="email" id="email" class="form-control" placeholder="Enter Email Address">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" name="phone" id="phone" class="form-control" placeholder="Enter Phone Number">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                            <textarea name="address" id="address" required class="form-control" rows="3" placeholder="Enter Address"></textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="status" id="status">
                            <label class="form-check-label" for="status">
                                Status (Hidden)
                            </label>
                            <small class="text-muted">Checked = Hidden, Unchecked = Visible</small>
                        </div>
                    </div>

                    <div class="col-md-12 text-end">
                        <button type="submit" name="saveVendor" class="btn btn-primary">Save Vendor</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include('user/includes1/footer.php'); ?>