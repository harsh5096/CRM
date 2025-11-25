<?php require 'config/function.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="./img/3.svg">
    <title>Admin & User Login</title>
    <link rel="stylesheet" href="./css/admin-login1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">





</head>

<body>

    <nav class="navbar">
        <div class="logo"><img src="./img/1.svg" alt="Logo"></div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <div class="auth-buttons">
                <button class="login-btn"><a href="admin-login.php">Login</a></button>
                <!-- <button class="signup-btn"><a href="admin-login.php">Admin</a></button> -->
            </div>
        </ul>
        <div class="hamburger" onclick="toggleMenu()">
            <i class="fas fa-bars"></i>
        </div>
    </nav>




    <div class="container">
        <div class="container-left">
            <div id="adminForm" class="form-container active">
                <?php alertMessage(); ?>
                <h2 style="    color: Black;  padding-bottom: 19px;
font-size: 25px;">Admin Login</h2>
                <form action="login-code.php" method="POST">
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit" name="loginBtn" class="submit-btn">Login</button>
                </form>
            </div>

            <div id="userForm" class="form-container">
                <?php alertMessage(); ?>
                <h2 style="margin-bottom: 16px;">Login</h2>
                <form action="login-code.php" method="POST">
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit" name="userloginBtn" class="submit-btn">Login</button>
                </form>
            </div>

            <div class="toggle-btn">
                <button id="adminBtn" class="active" onclick="toggleForm('admin')">Admin</button>
                <button id="userBtn" onclick="toggleForm('user')">User</button>
            </div>
        </div>
        <div class="image-section">
            <img src="./img/1.svg" alt="company-related information">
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
                    <li><a href="./index.php">Home</a></li>
                    <li><a href="./index.php#features">Features</a></li>
                    <li><a href="./index.php#about">About</a></li>
                    <li><a href="admin-login.php">Admin / user</a></li>
                    <!-- <li><a href="#">Pricing</a></li>
                    <li><a href="#">Blog</a></li> -->
                </ul>
            </div>

            <div class="footer-support">
                <h2>Support</h2>
                <ul>
                    <li><a href="./how-work.html#faq">FAQ's</a></li>
                    <li><a href="./how-work.html">How It Works</a></li>
                    <!-- <li><a href="#">Article</a></li> -->
                    <li><a href="./index.php#contact">Contact Support</a></li>
                    <!-- <li><a href="#">Documentation</a></li>
                    <li><a href="#">Tutorials</a></li> -->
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
            <p>&copy; 2025 Bitquark Technologies. All rights reserved.</p>
            <p><a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a></p>
        </div>
    </footer>

    <script src="./landingpagejs/admin-login.js"></script>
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

<?php ?>