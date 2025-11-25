<?php
// session_start();
include '../config/function.php';

// if (isset($_POST['login'])) {
//     $email = validate($_POST['email']);
//     $pass = validate($_POST['password']);

//     // Checking the fields or not
//     // if($email != '' && $pass != ''){

//     //     $query = "SELECT * FROM user WHERE email='$email' LIMIT 1";
//     //     $result = mysqli_query($conn, $query);

//     //     // email checking
//     //     if($result) {
//     //         if (mysqli_num_rows($result) == 1) {

//     //         }
//     //     }
//     // }

//     $check = mysqli_query($conn, "SELECT * FROM user WHERE email='$email' AND password='$pass'");
//     if ($row = mysqli_fetch_assoc($check)) {
//         $_SESSION['email'] = $row['email'];
//         $_SESSION['name'] = $row['name'];
//         $_SESSION['image'] = $row['image'];
//         header("location: chat.php");
//     } else {
//         echo "<script>alert('Invalid login!');</script>";
//     }
// }

if (isset($_POST['login'])) {
    $email = validate($_POST['email']);
    $password = validate($_POST['password']);

    // Checking the fields are filled or not
    if ($email != '' && $password != '') {
        $query = "SELECT * FROM user WHERE email='$email' LIMIT 1";
        $result = mysqli_query($conn, $query);

        // Email checking
        if ($result) {

            if (mysqli_num_rows($result) == 1) {

                // Password matching
                $row = mysqli_fetch_assoc($result);
                $hashedPassword = $row['password'];

                if (!password_verify($password, $hashedPassword)) {
                    redirect('login.php', 'Invalid Password');
                }

                // Storing Authentication Data

                $_SESSION['email'] = $row['email'];
                $_SESSION['name'] = $row['name'];
                $_SESSION['image'] = $row['image'];

                redirect('chat.php', 'Logged In Successfully');
            } else {
                redirect('login.php', 'Invalid Email Address');
            }
        } else {
            redirect('login.php', 'Something Went Wrong');
        }
    } else {
        redirect('login.php', 'All feilds are mandatory');
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../img/3.svg">
    <title>Login</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="./login.css">
</head>

<body>


    <nav class="navbar">
        <div class="logo"><img src="../img/1.svg" alt="Logo"></div>
        <ul class="nav-links">
            <li><a href="../index.php">Home</a></li>

            <div class="auth-buttons">
                <button class="login-btn"><a href="../admin-login.php">Login</a></button>

            </div>
        </ul>


        <!-- 3-bar Hamburger Icon -->
        <div class="hamburger" onclick="toggleMenu()">
            <i class="fas fa-bars"></i>
        </div>
    </nav>




    <div class="container">
        <div class="container-left">
            <div id="adminForm" class="form-container active">
                <h2 style="     font-weight: 700;   color: Black;  padding-bottom: 19px;
font-size: 25px;"> Login</h2>
                <form action="" method="POST">
                    <input type="email" class="form-control" name="email" id="email" required placeholder="Email">
                    <input style="margin-top:15px;" type="password" class="form-control" name="password" id="password" required placeholder="Password">
                    <button style="margin-top:5px;background-color:#4353B7;" type="submit" name="login" class="btn btn-primary w-100">Login</button>
                </form>
                <div style="margin-top:20px;" class="form-footer">
                    <!-- <p><a href="forgot_password.php">Forgot Password?</a></p> -->
                    <p>No account? <a href="registration.php">Register</a></p>
                </div>
            </div>
        </div>
        <div class="image-section">
            <img src="./image/1.svg" alt="company-related information">
        </div>
    </div>
    <!-- <footer>
        <div class="footer-container">


            <div class="footer-quick">
                <h2>Quick Links</h2>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Features</a></li>
                    <li><a href="#">About</a></li>
                    <li><a href="#">Admin / user</a></li>
                    <li><a href="#">Pricing</a></li>
                    <li><a href="#">Blog</a></li>
                </ul>
            </div>

            <div class="footer-support">
                <h2>Support</h2>
                <ul>
                    <li><a href="#">FAQ's</a></li>
                    <li><a href="#">How It Works</a></li>
                    <li><a href="#">Article</a></li>
                    <li><a href="#">Contact Support</a></li>
                    <li><a href="#">Documentation</a></li>
                    <li><a href="#">Tutorials</a></li>
                </ul>
            </div>

            <div class="footer-services">
                <h2>Services</h2>
                <ul>
                    <li><a href="#">Inventory Management</a></li>
                    <li><a href="#">Sales Reporting</a></li>
                    <li><a href="#">Online Ordering Integration</a></li>
                    <li><a href="#">Payment Processing</a></li>
                </ul>
            </div>

            <div class="footer-contact">
                <h2>Contact</h2>
                <p>info@bitquarktechnologies.com</p>
                <p>Phone: +1 (587) 969-1888</p>
                <p>Suite 240 N - 3015 5 <br> Avenue NE Calgary AB T2A 6C9</p>
                <div class="social-icons">
                    <a href="#" class="fa-brands fa-instagram"></a>
                    <a href="#" class="fa-brands fa-facebook"></a>
                    <a href="#" class="fa-brands fa-linkedin"></a>
                    <a href="#" class="fa-brands fa-twitter"></a>
                </div>
            </div>

        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Your POS. All rights reserved.</p>
            <p><a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a></p>
        </div>
    </footer> -->

    <footer>
        <div class="footer-container">


            <div class="footer-quick">
                <h2>Quick Links</h2>
                <ul>
                    <li><a href="../index.php">Home</a></li>
                    <li><a href="../index.php#features">Features</a></li>
                    <li><a href="../index.php#about">About</a></li>
                    <li><a href="../admin-login.php">Admin / user</a></li>
                </ul>
            </div>

            <div class="footer-support">
                <h2>Support</h2>
                <ul>
                    <li><a href="../how-work.html#faq">FAQ's</a></li>
                    <li><a href="../how-work.html">How It Works</a></li>
                    <li><a href="../index.php#contact">Contact Support</a></li>

                </ul>
            </div>

            <div class="footer-services">
                <h2>Services</h2>
                <ul>
                    <li><a href="#">Inventory Management</a></li>
                    <li><a href="#">Sales Reporting</a></li>
                    <!-- <li><a href="#">Customer Loyalty Programs</a></li> -->
                    <li><a href="#">Online Ordering Integration</a></li>
                    <li><a href="#">Payment Processing</a></li>
                </ul>
            </div>

            <div class="footer-contact">
                <h2>Contact</h2>
                <p>info@bitquarktechnologies.com</p>
                <p>Phone: +1 (587) 969-1888</p>
                <p>Suite 240 N - 3015 5 <br> Avenue NE Calgary AB T2A 6C9</p>
                <div class="social-icons">
                    <a href="#" class="fa-brands fa-instagram"></a>
                    <a href="#" class="fa-brands fa-facebook"></a>
                    <a href="#" class="fa-brands fa-linkedin"></a>
                    <a href="#" class="fa-brands fa-twitter"></a>
                </div>
            </div>

        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Bitquark Technologies. All rights reserved.</p>
            <p><a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a></p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../landingpagejs/admin-login.js"></script>
    <script src="../landingpagejs/get-in-touch.js"></script>
    <script src="../landingpagejs/how-its-work.js"></script>
    <script src="../landingpagejs/Pos.js"></script>
    <script>
        function scrollWithOffset(hash, offset = 108) {
            const el = document.querySelector(hash);
            if (!el) return;
            const y = el.getBoundingClientRect().top + window.pageYOffset - offset;
            window.scrollTo({
                top: y,
                behavior: 'smooth'
            });
        }

        // Handle scroll after redirect (only if there's a hash)
        window.addEventListener('load', () => {
            if (window.location.hash) {
                setTimeout(() => {
                    scrollWithOffset(window.location.hash);
                }, 100); // slight delay ensures DOM/render is ready
            }
        });
    </script>
</body>

</html>