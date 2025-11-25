<?php include('includes/header.php') ?>
<link rel="stylesheet" href="../css/admindashboard.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container-fluid px-4">
    <div style= "margin-top:-20px"class="row">
        <div class="col-md-12">
            <h2 class="mt-4 mb-5 text-center fw-bold text-dark">Admin Dashboard</h2>
            <?php alertMessage(); ?>
        </div>

        <div  style= "margin-top:-23px" class="col-12 col-md-6 mb-4  ">
            <div class="dashboard-card p-4 rounded shadow-sm" style="  justify-content:center;background-color: rgb(255, 255, 255); transition: transform 0.3s; display: flex; align-items: center;">
                <i class="fas fa-tags fa-3x text-success" style="margin-right: 20px; font-size: 30px;"></i>
                <div style="display: flex; margin-bottom: -8px; justify-content: center;">
                    <h5 style="font-size: 1.5rem; color: #333; margin-left: 15px; margin-bottom: 5px;">Categories</h5>
                    <h4 style="font-size: 1.5rem; margin-left: 25px; color: rgb(25, 25, 25);"><?= getCount('categories'); ?></h4>
                </div>
            </div>
        </div>

        <div style= "margin-top:-23px" class="col-12 col-md-6 mb-4">
            <div class="dashboard-card p-4 rounded shadow-sm" style="  justify-content:center; background-color: white; transition: transform 0.3s; display: flex; align-items: center;">
                <i class="fas fa-box-open fa-3x text-success" style="margin-right: 20px; font-size: 30px;"></i>
                <div style="display: flex; margin-bottom: -8px; justify-content: center;">
                    <h5 style="font-size: 1.5rem; color: #333; margin-left: 15px; margin-bottom: 5px;">Products</h5>
                    <h4 style="font-size: 1.5rem; margin-left: 25px; color: rgb(27, 26, 26);"><?= getCount('products'); ?></h4>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 mb-4">
            <div class="dashboard-card p-4 pb-2 rounded shadow-sm">
                <canvas id="userChart" height="150"></canvas>
                <h6 class="text-center mt-2 text-sm">Users</h6>
            </div>
        </div>

        <div class="col-12 col-md-6 mb-4">
            <div class="dashboard-card p-4 pb-2 rounded shadow-sm">
                <canvas id="orderChart" height="150"></canvas>
                <h6 class="text-center mt-2 text-sm">Orders</h6>
            </div>
        </div>

        <div class="col-md-12 mb-4">
            <hr class="border-primary">
            <h5 class="mt-4 mb-2 text-center fw-bold text-dark">Quick Links</h5>
        </div>

        <div class="col-md-3 mb-4">
            <a href="daily-report.php" class="dashboard-link p-3 rounded shadow-sm d-flex flex-column align-items-center justify-content-center text-center">
                <i class="fas fa-file-alt fa-2x mb-2"></i>
                <span>Daily Report</span>
            </a>
        </div>

        <div class="col-md-3 mb-4">
            <a href="monthly-report.php" class="dashboard-link p-3 rounded shadow-sm d-flex flex-column align-items-center justify-content-center text-center">
                <i class="fas fa-calendar-alt fa-2x mb-2"></i>
                <span>Monthly Report</span>
            </a>
        </div>

        <div class="col-md-3 mb-4">
            <a href="top-selling-products.php" class="dashboard-link p-3 rounded shadow-sm d-flex flex-column align-items-center justify-content-center text-center">
                <i class="fas fa-chart-line fa-2x mb-2"></i>
                <span>Top Selling Products</span>
            </a>
        </div>

        <div class="col-md-3 mb-4">
            <a href="low-stock-products.php" class="dashboard-link p-3 rounded shadow-sm d-flex flex-column align-items-center justify-content-center text-center">
                <i class="fas fa-warehouse fa-2x mb-2"></i>
                <span>Low Stock Products</span>
            </a>
        </div>

        <div class="col-md-3 mb-4">
            <a href="new-products.php" class="dashboard-link p-3 rounded shadow-sm d-flex flex-column align-items-center justify-content-center text-center">
                <i class="fas fa-plus-circle fa-2x mb-2"></i>
                <span>Newly Added Products</span>
            </a>
        </div>

        <div class="col-md-3 mb-4">
            <a href="low-stock-vendor-orders.php" class="dashboard-link p-3 rounded shadow-sm d-flex flex-column align-items-center justify-content-center text-center">
                <i class="fas fa-cart-plus fa-2x mb-2"></i>
                <span>Create Vendor Order</span>
            </a>
        </div>

        <div class="col-md-3 mb-4">
            <a href="vendors.php" class="dashboard-link p-3 rounded shadow-sm d-flex flex-column align-items-center justify-content-center text-center">
                <i class="fas fa-users fa-2x mb-2"></i>
                <span>View Vendor</span>
            </a>
        </div>

        <div class="col-md-3 mb-4">
            <a href="vendors-create.php" class="dashboard-link p-3 rounded shadow-sm d-flex flex-column align-items-center justify-content-center text-center">
                <i class="fas fa-user-plus fa-2x mb-2"></i>
                <span>Add Vendor</span>
            </a>
        </div>
    </div>
</div>

<script>
    // User Chart (Customers, Staff, Admins)
    new Chart(document.getElementById('userChart'), {
    type: 'bar',
    data: {
        labels: ['Customers', 'Staff', 'Admins', 'Warehouse Staff'],  // ADDED LABEL
        datasets: [{
            data: [<?= getCount('customers'); ?>, <?= getCount('staff'); ?>, <?= getCount('admins'); ?>, <?= getCount('warehouse_staff'); ?>],
            backgroundColor: ['#ff9f40', '#4bc0c0', '#9966ff', '#396fff'], // ADD COLOR
        }],
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            },
            plugins: {
                legend: {
                    display: false,
                }
            }
        }
    });

    // Order Chart (Today Orders, Total Orders)
    new Chart(document.getElementById('orderChart'), {
        type: 'bar',
        data: {
            labels: ['Today', 'Total'],
            datasets: [{
                data: [
                    <?php
                    $todayDate = date('Y-m-d');
                    $todayOrders = mysqli_query($conn, "SELECT * FROM orders WHERE order_date = '$todayDate'");
                    echo ($todayOrders && mysqli_num_rows($todayOrders) > 0) ? mysqli_num_rows($todayOrders) : "0";
                    ?>,
                    <?= getCount('orders'); ?>
                ],
                backgroundColor: ['#5c6bc0', '#26a69a'],
            }],
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            },
            plugins: {
                legend: {
                    display: false,
                }
            }
        }
    });
</script>

<?php include('includes/footer.php') ?>