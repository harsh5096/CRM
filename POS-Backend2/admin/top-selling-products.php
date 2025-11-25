<?php
include('includes/header.php');
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container-fluid px-4">
    <div class="card mt-4 shadow-sm">
        <div style="background-color:#212529;" class="card-header text-white">
            <h3 class="mb-0">Top Selling Products</h3>
        </div>
        <div class="card-body">
            <!-- Chart container with scrolling enabled -->
            <div style="overflow-x: auto; width: 100%;"> <!-- Wrapping chart for horizontal scroll -->
                <canvas id="topSellingChart"></canvas>
            </div>

            <?php
            // Fetch top selling products dynamically
            $query = "SELECT p.name, SUM(oi.quantity) AS total_sold 
                      FROM order_items oi
                      JOIN products p ON oi.product_id = p.id
                      JOIN orders o ON oi.order_id = o.id
                      WHERE o.order_date BETWEEN DATE_SUB(NOW(), INTERVAL 30 DAY) AND NOW()
                      GROUP BY p.name
                      ORDER BY total_sold DESC
                      LIMIT 50";  // Increased limit for more flexibility

            $result = mysqli_query($conn, $query);

            // Prepare data for Chart.js
            $products = [];
            $sales = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $products[] = $row['name'];
                $sales[] = $row['total_sold'];
            }
            ?>

            <script>
                // Get data from PHP to JavaScript
                const products = <?= json_encode($products); ?>;
                const sales = <?= json_encode($sales); ?>;

                // Fixed height for the chart (e.g., 500px)
                const chartHeight = 500;

                // Create Chart
                const ctx = document.getElementById('topSellingChart').getContext('2d');
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: products,
                        datasets: [{
                            label: 'Total Sold',
                            data: sales,
                            backgroundColor: 'rgba(54, 162, 235, 0.6)',
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { 
                                display: true, 
                                position: 'top',
                                labels: {
                                    color: 'rgb(33, 37, 41)' // Darker font color for the legend
                                }
                            }
                        },
                        scales: {
                            x: {
                                title: {
                                    display: true,
                                    text: 'Product Name',
                                    color: 'rgb(33, 37, 41)' // Darker color for X-axis title
                                },
                                ticks: {
                                    color: 'rgb(33, 37, 41)', // Darker color for X-axis labels
                                    autoSkip: false, // Don't auto-skip labels
                                    maxRotation: 90, // Rotate labels to 90 degrees if too many
                                    minRotation: 45 // Minimum rotation for labels
                                },
                                grid: {
                                    display: false // Remove grid lines for a cleaner appearance
                                }
                            },
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Total Sold',
                                    color: 'rgb(33, 37, 41)' // Darker color for Y-axis title
                                },
                                ticks: {
                                    color: 'rgb(33, 37, 41)' // Darker color for Y-axis labels
                                }
                            }
                        }
                    }
                });

                // Set the fixed height for the chart
                document.getElementById('topSellingChart').style.height = chartHeight + 'px';
            </script>

            <!-- Table for Top Selling Products with scroll -->
            <div class="mt-4" style="max-height: 400px; overflow-y: auto;"> <!-- Max height for table -->
                <h4>Top Selling Products (Table)</h4>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Total Sold</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Re-run the query to fetch data for the table
                        mysqli_data_seek($result, 0); // Reset the result pointer
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<tr>';
                            echo '<td>' . htmlspecialchars($row['name']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['total_sold']) . '</td>';
                            echo '</tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
