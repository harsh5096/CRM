<?php include('includes/header.php'); ?>

<div class="container-fluid px-4">
    <div class="card mt-4 shadow-sm">
        <div style="background-color:#212529;" class="card-header text-white">
            <h4 class="mb-0">Edit Warehouse Staff
                <a href="warehouse.php" class="btn btn-danger float-end">Back</a>
            </h4>
        </div>
        <div class="card-body">
            <?php alertMessage(); ?>
            <form action="code.php" method="POST">

                <?php
                // Checking id of the admin that needs to update
                if (isset($_GET['id'])) {
                    if ($_GET['id'] != '') {
                        $adminId = $_GET['id'];
                    } else {
                        echo '<h5>No Id Found</h5>';
                        return false;
                    }
                } else {
                    echo '<h5>No id given in params</h5>';
                    return false;
                }

                // After verification executing the updation code

                $adminData = getById('warehouse_staff', $adminId);
                if ($adminData) {
                    if ($adminData['status'] == 200) {
                        $adminInfo = $adminData['data'];
                ?>
                        <input type="hidden" name="warehouseId" value="<?= isset($adminInfo['id']) ? $adminInfo['id'] : ''; ?>">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="">Name *</label>
                                <input type="text" name="name" required value="<?= isset($adminInfo['name']) ? $adminInfo['name'] : ''; ?>" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="">Email *</label>
                                <input type="email" name="email" required value="<?= isset($adminInfo['email']) ? $adminInfo['email'] : ''; ?>" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="">Password </label>
                                <input type="password" name="password" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="">Phone Number </label>
                                <input type="text" name="phone" value="<?= isset($adminInfo['phone']) ? $adminInfo['phone'] : ''; ?>" class="form-control">
                            </div>
                            <!-- <div class="col-md-3 mb-3">
                                <label for="">Is Ban</label>
                                <input type="checkbox" name="is_ban" style="width:30px;height:30px;">
                            </div> -->
                            <div class="col-md-12 mb-3 text-end">
                                <button type="submit" name="updateWarehouse" class="btn btn-primary">Update</button>
                            </div>
                        </div>
                <?php
                    } else {
                        echo '<h5>' . $adminData['message'] . '</h5>';
                    }
                } else {
                    echo 'Something Went Wrong';
                    return false;
                }

                ?>

            </form>
        </div>
    </div>
</div>

<?php include('includes/footer.php') ?>