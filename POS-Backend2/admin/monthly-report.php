<?php
include('includes/header.php');
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container-fluid px-4">
    <div class="card mt-4 shadow-sm">
        <div style="background-color:#212529;"  class="card-header text-white">
            <h4 class="mb-0">Monthly Sales Report</h4>
        </div>
        <div class="card-body">

            <div style="width: 100%; max-width: 600px; height: 400px; margin: auto;">
                <canvas id="monthlySalesChart"></canvas>
            </div>

            <?php
            // Fetch Monthly Sales Data
            $query = "SELECT DATE_FORMAT(order_date, '%Y-%m') AS month,
                                    SUM(total_amount) AS total_sales
                                 FROM orders
                                 GROUP BY month
                                 ORDER BY month ASC";

            $result = mysqli_query($conn, $query);

            // Prepare data for Chart.js
            $months = [];
            $sales = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $months[] = $row['month'];
                $sales[] = $row['total_sales'];
            }

            // Alternative colors for each month
            $colors = [
                '#FF5733', '#33FF57', '#3357FF', '#FF33A6', '#A633FF', '#33FFD5',
                '#FF8C33', '#FFD633', '#8C33FF', '#33A6FF', '#57FF33', '#FF3357'
            ];
            ?>

            <script>
                // Get data from PHP
                const months = <?= json_encode($months); ?>;
                const sales = <?= json_encode($sales); ?>;
                const colors = <?= json_encode(array_slice($colors, 0, count($months))); ?>;

                // Create Bar Chart with Alternative Colors
                const ctx = document.getElementById('monthlySalesChart').getContext('2d');
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: months,
                        datasets: [{
                            label: 'Total Sales',
                            data: sales,
                            backgroundColor: colors,
                            borderColor: colors,
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false, // Allow the chart to scale freely
                        plugins: {
                            legend: { display: true, position: 'top' },
                            tooltip: { enabled: true },
                        },
                        scales: {
                            x: {
                                title: { display: true, text: 'Month' }
                            },
                            y: {
                                beginAtZero: true,
                                title: { display: true, text: 'Total Sales' },
                                ticks: {
                                    callback: (value) => `$${value.toLocaleString()}`
                                }
                            }
                        }
                    }
                });
            </script>

            <h5 class="mt-4 card-header">Monthly Sales Data</h5>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="table-white">
                        <tr>
                            <th>Month</th>
                            <th>Total Sales ($)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Reset result set for table display
                        mysqli_data_seek($result, 0);
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr style='font-weight: normal;'>
                                        <td>{$row['month']}</td>
                                        <td>$" . number_format($row['total_sales'], 2) . "</td>
                                    </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include('includes/footer.php'); ?>

