<?php include('includes/header.php');

// Once LoggedIn Should Unable To Go Sign In Page

if (isset($_SESSION['staffLoginBtn'])) {
?>

    <script>
        window.location.href = 'staff-dashboard.php';
    </script>
<?php
}

?>

<div class="py-5 bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow rounded-4">

                    <!-- Alert Message -->
                    <?php alertMessage(); ?>
                    <div class="p-5">
                        <h4 class="text-dark mb-3">Sign into your POS System</h4>
                        <form action="staff-login-code.php" method="POST">

                            <div class="mb-3">
                                <label>Enter Email Id</label>
                                <input type="email" name="email" class="form-control" required />
                            </div>
                            <div class="mb-3">
                                <label>Enter Password</label>
                                <input type="password" name="password" class="form-control" required />
                            </div>
                            <div class="my-3">
                                <button type="submit" name="staffLoginBtn" class="btn btn-primary w-100 mt-2">Login </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>


<?php include('includes/footer.php'); ?>