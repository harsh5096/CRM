<?php include('user/includes1/header.php'); ?>

<div class="container-fluid px-4">
    <div class="card mt-4 shadow-sm">
    <div style="background-color:#4153B7; color:white; " class="card-header d-flex align-items-center justify-content-between">
    <h4 class="mb-0 fw-bold">Add Staffs</h4>
    <a href="staffs.php" class="btn btn-sm btn-danger">Back</a>
</div>

        <div class="card-body">
            <?php alertMessage(); ?>
            <form action="code.php" method="POST">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="name" class="form-label small">Name *</label>
                        <input type="text" name="name" id="name" required class="form-control form-control-sm">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label small">Email *</label>
                        <input type="email" name="email" id="email" required class="form-control form-control-sm">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label small">Password *</label>
                        <input type="password" name="password" id="password" required class="form-control form-control-sm">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label small">Phone Number *</label>
                        <input type="text" name="phone" id="phone" required pattern="\d{10}" title="Enter a valid 10-digit phone number" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-12 mb-3 text-end">
                        <button type="submit" name="saveStaff" class="btn btn-sm btn-primary">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include('user/includes1/footer.php') ?>