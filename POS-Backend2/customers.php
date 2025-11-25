<?php include('user/includes1/header.php'); ?>

<div class="container-fluid px-4">
    <div class="card mt-4 shadow-sm">
    <div style="background-color:#4153B7; color:white; " class="card-header d-flex align-items-center justify-content-between">
    <h4 class="mb-0 fw-bold" style="font-size: 1rem;">Customers</h4>
    <a href="customers-create.php" class="btn btn-light" style="font-size: 0.875rem;">Add Customer</a>
</div>

        <div class="card-body">
            <?php alertMessage(); ?>
            <?php
            $customers = getAll('customers');
            if (!$customers) {
                echo '<h4 style="font-size: 1rem; font-weight: 400;">Something Went Wrong!</h4>';
                return false;
            }
            if (mysqli_num_rows($customers) > 0) {
                ?>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered" style="font-size: 0.875rem;">
                        <thead>
                            <tr>
                                <th class="align-middle fw-bold" style="font-weight: 400;">ID</th>
                                <th class="align-middle fw-bold" style="font-weight: 400;">Name</th> 
                                <th class="align-middle fw-bold" style="font-weight: 400;">Email</th>
                                <th class="align-middle fw-bold" style="font-weight: 400;">Phone</th>
                                <th class="align-middle fw-bold" style="font-weight: 400;">Address</th>
                                <th class="align-middle fw-bold" style="font-weight: 400;">City</th>
                                <th class="align-middle fw-bold" style="font-weight: 400;">State</th>
                                <th class="align-middle fw-bold" style="font-weight: 400;">Status</th>
                                <th class="align-middle text-center fw-bold" style="font-weight: 400;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($customers as $item) : ?>
                                <tr>
                                    <td class="align-middle" style="font-weight: 400;"><?= $item['id'] ?></td>
                                    <td class="align-middle" style="font-weight: 400;"><?= $item['name'] ?></td>
                                    <td class="align-middle" style="font-weight: 400;"><?= $item['email'] ?></td>
                                    <td class="align-middle" style="font-weight: 400;"><?= $item['phone'] ?></td>
                                    <td class="align-middle" style="font-weight: 400;"><?= $item['address'] ?></td>
                                    <td class="align-middle" style="font-weight: 400;"><?= $item['city'] ?></td>
                                    <td class="align-middle" style="font-weight: 400;"><?= $item['state'] ?></td>
                                    <td class="align-middle" style="font-weight: 400;">
                                        <?php
                                        if ($item['status'] == 1) {
                                            echo '<span class="badge bg-danger">Hidden</span>';
                                        } else {
                                            echo '<span class="badge bg-primary">Visible</span>';
                                        }
                                        ?>
                                    </td>
                                    <td class="align-middle" style="font-weight: 400;">
                                        <div class="d-flex justify-content-center">
                                            <a href="customers-edit.php?id=<?= $item['id']; ?>" class="btn btn-success btn-sm me-1" style="font-size: 0.875rem;">Edit</a>
                                            <a href="customers-delete.php?id=<?= $item['id']; ?>"
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Are you sure you want to delete this data?')" style="font-size: 0.875rem;">
                                                Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php
            } else {
                ?>
                <h4 class="mb-0" style="font-size: 1rem; font-weight: 400;">No Record Found</h4>
                <?php
            }
            ?>
        </div>
    </div>
</div>

<?php include('user/includes1/footer.php') ?>