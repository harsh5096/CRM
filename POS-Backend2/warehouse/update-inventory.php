<?php include('./includes1/header.php'); ?>

<div class="container mt-5">
    <h3 class="text-center" style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">Scan Product To Add Inventory</h3>

    <form style ="padding: 23px" action="orders-code.php" method="POST" id="scan-form" class="text-center mt-4">
        <input type="text" name="barcode" id="barcode" class="form-control form-control-lg text-center"
            placeholder="Scan Barcode Here" autofocus required autocomplete="off" />
        <input type="hidden" name="quantity" value="1" />
    </form>

    <?php if (isset($_GET['message'])): ?>
        <div style="margin:23px;" class="alert alert-info text-center mt-4"><?= htmlspecialchars($_GET['message']) ?></div>
    <?php endif; ?>
</div>

<div class="container-fluid px-4">
    <div class="card mt-4 shadow-sm">
        <div style="background-color: #4153B7;  color:white;" class="card-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold text-white">Products</h6>
            </div>

        <div class="card-body">
            <?php alertMessage(); ?>
            <?php
            $products = getAll('products');
            if (!$products) {
                echo '<h6 class="text-center mb-0">Something Went Wrong!</h6>';
            } elseif (mysqli_num_rows($products) > 0) {
            ?>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle" style="font-size: 0.9rem;">
                        <thead>
                            <tr>
                                <th class="text-center">ID</th>
                                <th class="text-center">Image</th>
                                <th>Name</th>
                                <th class="text-center">Quantity</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($item = mysqli_fetch_assoc($products)) : ?>
                                <tr>
                                    <td class="text-center"><?= $item['id'] ?></td>
                                    <td class="text-center">
                                        <img src="../<?= $item['image']; ?>" style="width: 50px; height: 50px;" alt="Img" />
                                    </td>
                                    <td class="fw-normal"><?= $item['name'] ?></td>
                                    <td class="text-center"><?= $item['quantity'] ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php
            } else {
                echo '<h6 class="text-center mb-0">No Record Found</h6>';
            }
            ?>
        </div>
    </div>
</div>

<?php include('./includes1/footer.php') ?>

<style>
    .styled-alert {
        background-color: #d4edda; /* Light green background */
        color: #155724; /* Dark green text */
        border-color: #c3e6cb; /* Light green border */
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 5px;
        opacity: 1;
        transition: opacity 0.6s ease-in-out;
    }
</style>

<script>
    // Barcode form auto-submit
    document.getElementById('barcode').addEventListener('input', function () {
        setTimeout(() => {
            document.getElementById('scan-form').submit();
        }, 200); // wait a bit to capture full scan
    });

    // Auto-hide alert after 2 seconds
    const alertBox = document.querySelector('.alert');
    if (alertBox) {
        setTimeout(() => {
            alertBox.style.transition = "opacity 0.5s ease";
            alertBox.style.opacity = "0";
            setTimeout(() => alertBox.remove(), 500); // Remove from DOM after fade out
        }, 2000); // 2 seconds
    }
</script>