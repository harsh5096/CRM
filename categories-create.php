<?php include('user/includes1/header.php'); ?>

<div class="container-fluid px-4">
    <div class="card mt-4"> 
        <div style="background-color:#4153B7; color:white; " class="card-header d-flex align-items-center justify-content-between">
            <h4 class="mb-0">Add Category</h4>
            <a href="categories.php" class="btn btn-danger">Back</a>
        </div>
        
        <div class="card-body">
            <?php alertMessage(); ?>
            <form action="code.php" method="POST">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="name" class="form-label">Name *</label>
                        <input type="text" name="name" id="name" required class="form-control form-control-lg">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" class="form-control form-control-lg" rows="3"></textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label">Status (UnChecked=Visible, Checked=Hidden)</label>
                        <br />
                        <div class="form-check">
                            <input type="checkbox" name="status" id="status" class="form-check-input" style="width:20px;height:20px;">
                            <label class="form-check-label" for="status"></label>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3 text-end">
                        <br />
                        <button type="submit" name="saveCategory" class="btn btn-success btn-lg">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include('user/includes1/footer.php'); ?>