<?php include('user/includes1/header.php'); ?>

<div class="container-fluid px-4">
    <div class="card mt-4 shadow-sm">
    <div style="background-color:#4153B7; color:white; " class="card-header d-flex justify-content-between align-items-center">
    <h6 class="mb-0 fw-bold">Products</h6>
    <a href="products-create.php" class="btn btn-light btn-sm">Add Product</a>
</div>

        <div class="card-body">
            <?php alertMessage(); ?>
            <?php
            $products = getAll('products');
            if (!$products) {
                echo '<h6 class="text-center mb-0">Something Went Wrong!</h6>';
                return false;
            }
            if (mysqli_num_rows($products) > 0) {
            ?>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle" style="font-size: 0.9rem;">
                        <thead>
                            <tr>
                                <th class="text-center">ID</th>
                                <th class="text-center">Image</th>
                                <th>Name</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $item) : ?>
                                <tr>
                                    <td class="text-center"><?= $item['id'] ?></td>
                                    <td class="text-center">
                                        <img src="<?= $item['image']; ?>" style="width: 50px; height: 50px;" alt="Img" />
                                    </td>
                                    <td class="fw-normal"><?= $item['name'] ?></td>
                                    <td class="text-center">
                                        <?php
                                        if ($item['status'] == 1) {
                                            echo '<span class="badge bg-danger">Hidden</span>';
                                        } else {
                                            echo '<span class="badge bg-primary">Visible</span>';
                                        }
                                        ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="products-edit.php?id=<?= $item['id']; ?>" class="btn btn-success btn-sm">Edit</a>
                                        <a href="products-delete.php?id=<?= $item['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php
            } else {
            ?>
                <h6 class="text-center mb-0">No Record Found</h6>
            <?php
            }
            ?>
        </div>
    </div>
</div>

<?php include('user/includes1/footer.php') ?>