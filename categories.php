<?php include('user/includes1/header.php'); ?>

<div class="container-fluid px-4">
    <div class="card mt-4 shadow-sm">
        <div class="card-header text-center" style="background-color:#274C8D; color: white; font-size:20px; padding:10px;">
            Category Distribution
        </div>
        <div class="card-body d-flex justify-content-center">
            <div style="width: 80%; max-width: 400px;">
                <canvas id="categoryPieChart"></canvas>
            </div>
        </div>
    </div>

    <div class="card mt-4 shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between" style="color: dark;">
            <h4 class="mb-0">Categories</h4>
            <a href="categories-create.php" class="btn btn-dark">Add Category</a>
        </div>

        <div class="card-body">
            <?php alertMessage(); ?>
            <?php
            $categories = getAll('categories');
            if (!$categories) {
                echo '<h4 class="text-danger">Something Went Wrong!</h4>';
                return false;
            }
            if (mysqli_num_rows($categories) > 0) {
            ?>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead style="background-color: #f8f9fa;">
                            <tr class="text-center">
                                <th>ID</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $item) : ?>
                                <tr class="text-center align-middle fw-normal" style="font-size:15px">
                                    <td><?= $item['id'] ?></td>
                                    <td><?= $item['name'] ?></td>
                                    <td>
                                        <?php
                                        if ($item['status'] == 1) {
                                            echo '<span class="badge bg-danger fw-normal">Hidden</span>';
                                        } else {
                                            echo '<span class="badge bg-success fw-normal">Visible</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center">
                                            <a href="categories-edit.php?id=<?= $item['id']; ?>" class="btn btn-sm btn-success me-1 fw-normal">Edit</a>
                                            <a href="categories-delete.php?id=<?= $item['id']; ?>" class="btn btn-sm btn-danger fw-normal" onclick="return confirm('Are you sure you want to delete this category?')">Delete</a>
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
                <h4 class="mb-0 text-muted">No Record Found</h4>
            <?php
            }
            ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('categoryPieChart').getContext('2d');
        const labels = [];
        const data = [];
        const backgroundColors = [];

        <?php
        $categoryQuery = "SELECT name, COUNT(*) as count FROM categories GROUP BY name";
        $categoryResult = mysqli_query($conn, $categoryQuery);
        if ($categoryResult && mysqli_num_rows($categoryResult) > 0) {
            while ($row = mysqli_fetch_assoc($categoryResult)) {
                echo "labels.push('" . $row['name'] . "');";
                echo "data.push(" . $row['count'] . ");";
                echo "backgroundColors.push('rgba(' + Math.floor(Math.random() * 255) + ', ' + Math.floor(Math.random() * 255) + ', ' + Math.floor(Math.random() * 255) + ', 0.7)');";
            }
        }
        ?>

        const myChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Categories',
                    data: data,
                    backgroundColor: backgroundColors,
                    borderColor: 'rgba(255, 255, 255, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true, // Enable responsiveness
                maintainAspectRatio: false, // Allow the chart to fill the container
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 15,
                            fontSize: 10
                        }
                    },
                    title: {
                        display: true,
                        text: 'Category Distribution'
                    }
                }
            }
        });
    });
</script>

<?php include('user/includes1/footer.php') ?>