<?php
include('user/includes1/header.php');
?>

<div class="container-fluid px-4">
    <div class="card mt-4 shadow-sm">
        <div style="background-color:#4153B7; color:white; " class="card-header">
            <h3 class="mb-0">Newly Added Products</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered" style="font-size: 0.9rem;"> 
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
                                    <td class='fw-normal'>{$row['name']}</td> 
                                    <td class='fw-normal'>{$row['created_at']}</td> 
                                </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<?php include('user/includes1/footer.php'); ?>