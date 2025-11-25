<?php
include('includes/header.php');
?>

<div class="container-fluid px-4">
    <div  class="card mt-4 shadow-sm">
        <div style="background-color:#212529;" class="card-header text-white">
            <h3 class="mb-0">Newly Added Products</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Date Added</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT name, created_at 
                                    FROM products 
                                    ORDER BY created_at DESC 
                                    LIMIT 10";

                        $result = mysqli_query($conn, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>
                                    <td>{$row['name']}</td>
                                    <td>{$row['created_at']}</td>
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