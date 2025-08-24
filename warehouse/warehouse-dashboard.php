<?php include('./includes1/header.php'); ?>

<div class="container-fluid px-4">
    <div class="row">
        <div style="margin-top:-15px" class="col-md-12">
            <h2 class="mt-4 mb-5 text-center fw-bold text-dark">Warehouse Dashboard</h2>
            <?php alertMessage(); ?>
        </div>

        <div class="container-fluid px-4">
            <div style="margin-top:-50px" class="row">
                
                <!-- Categories Card (unchanged) -->
                <div class="col-12 col-md-6 mb-3">
                    <div class="dashboard-card p-4 rounded shadow-sm" style="background-color: rgb(255, 255, 255); transition: transform 0.3s; justify-content:center; display: flex; align-items: center;">
                        <i class="fas fa-tags fa-3x text-success" style="margin-right: 20px; font-size:30px"></i>
                        <div style="display:flex; margin-bottom: -8px; justify-content:center;">
                            <h5 style="font-size: 1.5rem; color: #333; margin-left: 25px margin-bottom: 5px;">Categories</h5>
                            <h4 style="font-size: 1.5rem;     margin-left: 25px; color: rgb(25, 25, 25);"><?= getCount('categories'); ?></h4>
                        </div>
                    </div>
                </div>

                <!-- Products Card (unchanged) -->
                <div class="col-12 col-md-6 mb-3">
                    <div class="dashboard-card p-4 rounded shadow-sm" style="background-color: white; transition: transform 0.3s; justify-content:center; display: flex; align-items: center;">
                        <i class="fas fa-box-open fa-3x text-success" style="margin-right: 20px; font-size: 30px;"></i>
                        <div style="display: flex; margin-bottom: -8px; justify-content:center;">
                            <h5 style="font-size: 1.5rem; color: #333; margin-left: 25px margin-bottom: 5px;">Products</h5>
                            <h4 style="font-size: 1.5rem; margin-left: 25px; color: rgb(27, 26, 26);"><?= getCount('products'); ?></h4>
                        </div>
                    </div>
                </div>

                <!-- Vendor Orders Chart -->
                <div class="col-12 col-md-6 mb-0">  
                    <div class="dashboard-card p-4 pb-2 rounded shadow-sm">
                        <canvas id="vendorOrderChart" height="150"></canvas>
                        <h6 class="text-center mt-2 text-sm">Vendors Order</h6>
                    </div>
                </div>

                <!-- Orders Chart -->
                <div class="col-12 col-md-6 mb-0">  
                    <div class="dashboard-card p-4 pb-2 rounded shadow-sm">
                        <canvas id="orderChart" height="150"></canvas>
                        <h6 class="text-center mt-2 text-sm">Orders</h6>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Links Section -->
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

<?php
    $today = date('Y-m-d');
    $todayOrdersQuery = mysqli_query($conn, "SELECT COUNT(*) AS count FROM vendor_orders WHERE order_date = '$today'");
    $totalOrdersQuery = mysqli_query($conn, "SELECT COUNT(*) AS count FROM vendor_orders");

    $todayCount = ($todayOrdersQuery && mysqli_num_rows($todayOrdersQuery) > 0) ? mysqli_fetch_assoc($todayOrdersQuery)['count'] : 0;
    $totalCount = ($totalOrdersQuery && mysqli_num_rows($totalOrdersQuery) > 0) ? mysqli_fetch_assoc($totalOrdersQuery)['count'] : 0;
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Vendor Order Chart
    new Chart(document.getElementById('vendorOrderChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: ["Today's Orders", "Total Orders"],
            datasets: [{
                label: 'Vendor Orders',
                data: [<?= $todayCount ?>, <?= $totalCount ?>],
                backgroundColor: ['#42a5f5', '#66bb6a'],
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true, stepSize: 1 }
            }
        }
    });

    // Order Chart
    new Chart(document.getElementById('orderChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: ['Today', 'Total'],
            datasets: [{
                data: [
                    <?php
                        $todayDate = date('Y-m-d');
                        $todayOrders = mysqli_query($conn, "SELECT * FROM orders WHERE order_date = '$todayDate'");
                        echo ($todayOrders && mysqli_num_rows($todayOrders) > 0) ? mysqli_num_rows($todayOrders) : 0;
                    ?>,
                    <?= getCount('orders'); ?>
                ],
                backgroundColor: ['#5c6bc0', '#26a69a']
            }]
        },
        options: {
            scales: {
                y: { beginAtZero: true }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>

<?php include('./includes1/footer.php'); ?>
