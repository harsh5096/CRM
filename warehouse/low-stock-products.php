<?php

include('./includes1/header.php');

$query = "SELECT name, quantity FROM products WHERE quantity < 10 ORDER BY quantity ASC LIMIT 5"; // Limit for a smaller graph
$result = mysqli_query($conn, $query);

$lowStockMessage = "The following products are low in stock:\n\n";
?>

<div class="container-fluid px-4">
    <div class="card mt-4 shadow-sm">
        <div class="card-header" style="background-color:#274C8D; color: white; ">
            <h4 class="mb-0" style="font-size:20px; padding:2px;">Low Stock Visualization</h4>
        </div>
        <div class="card-body d-flex justify-content-center">
            <div style="width: 80%; max-width: 700px;">
                <canvas id="lowStockChart" height="250"></canvas>
            </div>
        </div>
    </div>

    <div class="card mt-4 shadow-sm">
        <div style="background-color:#4153B7; color:white; " class="card-header">
            <h3 class="mb-0">Low Stock Products</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th style="font-size: 14px;">Product Name</th>
                            <th style="font-size: 14px;">Left Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>
                                        <td style='font-size: 14px; font-weight: normal;'>{$row['name']}</td>
                                        <td style='font-size: 14px; font-weight: normal;'>{$row['quantity']}</td>
                                    </tr>";

                                // Append product info to message
                                $lowStockMessage .= "Product: {$row['name']} - Quantity Left: {$row['quantity']}\n";
                            }
                        } else {
                            echo "<tr>
                                    <td colspan='2' class='text-center' style='font-size: 12px; font-weight: normal;'>No low stock products</td>
                                </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<br />


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('lowStockChart').getContext('2d');
        const labels = [];
        const data = [];

        <?php
        mysqli_data_seek($result, 0); // Reset result pointer to the beginning

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "labels.push('" . $row['name'] . "');";
                echo "data.push(" . $row['quantity'] . ");";
            }
        }
        ?>

        const myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Left Stock',
                    data: data,
                    backgroundColor: 'rgba(255, 99, 132, 0.7)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Product Name'
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    title: {
                        display: true,
                        text: 'Low Stock Levels'
                    }
                }
            }
        });
    });
</script>


<?php include('./includes1/footer.php'); ?>