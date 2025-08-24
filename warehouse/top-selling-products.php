<?php
include('./includes1/header.php');
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container-fluid px-4">
    <div class="card mt-4 shadow-sm">
        <div style="background-color:#4153B7; color:white; " class="card-header">
            <h3 class="mb-0">Top Selling Products</h3>
        </div>
        <div class="card-body">
            <div style="overflow-x: auto; width: 100%;">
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
                        LIMIT 50";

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
                                    color: 'rgb(33, 37, 41)',
                                    font: {
                                        size: 10, // Small font size for legend
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                title: {
                                    display: true,
                                    text: 'Product Name',
                                    color: 'rgb(33, 37, 41)',
                                    font: {
                                        size: 10, // Small font size for x-axis title
                                    }
                                },
                                ticks: {
                                    color: 'rgb(33, 37, 41)',
                                    autoSkip: false,
                                    maxRotation: 90,
                                    minRotation: 45,
                                    font: {
                                        size: 10, // Small font size for x-axis ticks
                                    }
                                },
                                grid: {
                                    display: false
                                }
                            },
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Total Sold',
                                    color: 'rgb(33, 37, 41)',
                                    font: {
                                        size: 10, // Small font size for y-axis title
                                    }
                                },
                                ticks: {
                                    color: 'rgb(33, 37, 41)',
                                    font: {
                                        size: 10, // Small font size for y-axis ticks
                                    }
                                }
                            }
                        }
                    }
                });

                // Set the fixed height for the chart
                document.getElementById('topSellingChart').style.height = chartHeight + 'px';
            </script>

            <div class="mt-4" style="max-height: 400px; overflow-y: auto;">
                <!-- <table class="table table-striped table-sm">  -->
                    <h4 class="card-header ">Top Selling Products (Table)</h4>
                    <table class="table table-striped table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Total Sold</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Re-run the query to fetch data for the table
                        mysqli_data_seek($result, 0);
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<tr>';
                            echo '<td class="fw-normal small-font">' . htmlspecialchars($row['name']) . '</td>';
                            echo '<td class="fw-normal small-font">' . htmlspecialchars($row['total_sold']) . '</td>';
                            echo '</tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .small-font {
        font-size: 0.8rem; /* Adjust the size as needed */
    }
</style>

<?php include('./includes1/footer.php'); ?>