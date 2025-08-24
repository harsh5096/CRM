<?php include('user/includes1/header.php'); ?>

<div class="container-fluid px-4">
    <div class="card mt-4 shadow-sm">
        <div style="background-color:#4153B7; color:white; " class="card-header d-flex align-items-center">
            <h4 class="mb-0">Vendors</h4>
            <a href="vendors-create.php"  class="btn btn-light btn-sm ms-auto">Add Vendor</a>
        </div>
        <div class="card-body">
            <?php alertMessage(); ?>
            <?php
            $vendors = getAll('vendors');
            if (!$vendors) {
                echo '<h4 class="mb-0">Something Went Wrong!</h4>';
                return false;
            }
            if (mysqli_num_rows($vendors) > 0) {
            ?>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th class="text-center align-middle" style="font-size: 0.9rem;">ID</th>
                                <th class="text-center align-middle" style="font-size: 0.9rem;">Name</th>
                                <th class="text-center align-middle" style="font-size: 0.9rem;">Company Name</th>
                                <th class="text-center align-middle" style="font-size: 0.9rem;">City</th>
                                <th class="text-center align-middle" style="font-size: 0.9rem;">Email</th>
                                <th class="text-center align-middle" style="font-size: 0.9rem;">Phone</th>
                                <th class="text-center align-middle" style="font-size: 0.9rem;">Company Address</th>
                                <th class="text-center align-middle" style="font-size: 0.9rem;">Status</th>
                                <th class="text-center align-middle" style="font-size: 0.9rem;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($vendors as $item) : ?>
                                <tr>
                                    <td class="text-center align-middle" style="font-size: 0.9rem; font-weight: normal;"><?= $item['id'] ?></td>
                                    <td class="text-center align-middle" style="font-size: 0.9rem; font-weight: normal;"><?= $item['name'] ?></td>
                                    <td class="text-center align-middle" style="font-size: 0.9rem; font-weight: normal;"><?= $item['cname'] ?></td>
                                    <td class="text-center align-middle" style="font-size: 0.9rem; font-weight: normal;"><?= $item['city'] ?></td>
                                    <td class="text-center align-middle" style="font-size: 0.9rem; font-weight: normal;"><?= $item['email'] ?></td>
                                    <td class="text-center align-middle" style="font-size: 0.9rem; font-weight: normal;"><?= $item['phone'] ?></td>
                                    <td class="text-center align-middle" style="font-size: 0.9rem; font-weight: normal;"><?= $item['address'] ?></td>
                                    <td class="text-center align-middle" style="font-size: 0.9rem; font-weight: normal;">
                                        <?php
                                        if ($item['status'] == 1) {
                                            echo '<span class="badge bg-danger" style="font-size: 0.8rem; font-weight: normal;">Hidden</span>';
                                        } else {
                                            echo '<span class="badge bg-primary" style="font-size: 0.8rem; font-weight: normal;">Visible</span>';
                                        }
                                        ?>
                                    </td>
                                    <td class="text-center align-middle">
    <div class="d-flex justify-content-center align-items-center">
        <a href="vendors-edit.php?id=<?= $item['id']; ?>" class="btn btn-success btn-sm me-1">Edit</a>
        <a href="vendors-delete.php?id=<?= $item['id']; ?>"
           class="btn btn-danger btn-sm"
           onclick="return confirm('Are you sure you want to delete this data?')">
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
                <h4 class="mb-0">No Record Found</h4>
            <?php
            }
            ?>
        </div>
    </div>
</div>

<?php include('user/includes1/footer.php') ?>