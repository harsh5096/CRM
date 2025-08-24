<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/Posss.css">
    <link rel="stylesheet" href="./css/get-in-touchs.css">
    <link rel="icon" type="image/png" href="./img/3.svg">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>OUR POS System</title>
</head>


<body>

    <nav class="navbar">
        <div class="logo"><img src="./img/1.svg" alt="Logo"></div>

        <ul class="nav-links">



            <li><a class="active" href="./index.php">Home</a></li>
            <li><a href="#features">Features</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#contact">Contact</a></li>



            <div class="auth-buttons">

                <button class="login-btn"><a href="admin-login.php"> Login </a></button>



            </div>
        </ul>


        <!-- 3-bar Hamburger Icon -->
        <div class="hamburger" onclick="toggleMenu()">
            <i class="fas fa-bars"></i>
        </div>
    </nav>







    <div class="hero-section">
<!-- <span class="italic">Smart, Secure, and Scalable</span> -->
        <div class="left">
         <h1>
Maximizing <span>Sales</span> Success<br>
with Our <span>CRM</span> Solution<br>
<span>— Secure and Scalable</span>

</h1>


            <p>
  Simplify sales, track inventory, and enhance customer experience with our smart POS solution. Fast, secure, and built for businesses of all sizes—upgrade now and take control with ease.
</p>

            <!-- <p>A Point of Sale (POS) system is an essential tool for businesses to streamline sales, manage inventory, and enhance customer experience. Our user-friendly POS software ensures fast transactions, secure payments, and real-time reporting. Designed for retail stores, restaurants, and businesses of all sizes, it simplifies operations and boosts efficiency. Upgrade to our smart POS solution and take control of your business with ease.</p> -->
            <button class="Explore-button"><a href="./how-work.html">Explore More</a></button>
            <button style="margin-left:3px;" class="Explore-button"><a href=" ./chat-app/login.php">Chat-Box</a></button>

        </div>

        <div class="right">
            <img src="./img/main (1).svg" alt="IMAGE">
        </div>

    </div>




    <div class="container1">
        <span class="small-container">
            <!-- <span style="--i:1;">B</span>
    <span style="--i:2;">l</span>
    <span style="--i:3;">o</span>
    <span style="--i:4;">s</span>
    <span style="--i:5;">s</span>
    <span style="--i:6;">o</span>
    <span style="--i:7;">m</span> -->
            <span style="--i:1;">E</span>
            <span style="--i:2;">m</span>
            <span style="--i:3;">p</span>
            <span style="--i:4;">o</span>
            <span style="--i:5;">w</span>
            <span style="--i:6;">e</span>
            <span style="--i:7;">r</span>
            <span style="--i:8;">&nbsp;&nbsp;&nbsp;</span><span style="--i:9;">Y</span>
            <span style="--i:10;">o</span>
            <span style="--i:11;">u</span>
            <span style="--i:12;">r</span>
            <span style="--i:13;">&nbsp;&nbsp;&nbsp;</span><span style="--i:14;">B</span>
            <span style="--i:15;">u</span>
            <span style="--i:16;">s</span>
            <span style="--i:17;">i</span>
            <span style="--i:18;">n</span>
            <span style="--i:19;">e</span>
            <span style="--i:20;">s</span>
            <span style="--i:21;">s</span>
        </span>
        <!-- <span style="--i:1;">B</span>
<span style="--i:2;">o</span>
<span style="--i:3;">o</span>
<span style="--i:4;">s</span>
<span style="--i:5;">t</span>
<span style="--i:6;">s</span>
<span style="--i:7;">&nbsp;</span>
<span style="--i:8;">Y</span>
<span style="--i:9;">o</span>
<span style="--i:10;">u</span>
<span style="--i:11;">r</span>
<span style="--i:12;">&nbsp;</span>
<span style="--i:13;">S</span>
<span style="--i:14;">a</span>
<span style="--i:15;">l</span>
<span style="--i:16;">e</span>
<span style="--i:17;">s</span>
<span style="--i:18;">&nbsp;</span>
<span style="--i:19;">a</span>
<span style="--i:20;">n</span>
<span style="--i:21;">d</span>
<span style="--i:22;">&nbsp;</span>
<span style="--i:23;">P</span>
<span style="--i:24;">r</span>
<span style="--i:25;">o</span>
<span style="--i:26;">f</span>
<span style="--i:27;">i</span>
<span style="--i:28;">t</span>
<span style="--i:29;">s</span>
<span style="--i:30;">.</span> -->

    </div>

    <style>
        .container1 {
            height: 100px;
            background-color: #4353B7;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .small-container {
            font-size: 34px;
            font-weight: bold;
            letter-spacing: 0px;
            color: white;
            animation: waviy 1s infinite;

        }

        @import url('https://fonts.googleapis.com/css2?family=Alfa+Slab+One&display=swap');

        .waviy span {
            font-family: 'Alfa Slab One', cursive;
            position: relative;
            display: inline-block;
            text-transform: uppercase;
            animation: waviy 1s infinite;
            animation-delay: calc(.1s * var(--i));
        }

        @keyframes waviy {

            0%,
            40%,
            100% {
                transform: translateY(0);
            }

            20% {
                transform: translateY(-20px);
            }
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {

            /* Adjust font size for smaller screens */
            .waviy span {
                font-size: 23px;
                /* Reduce font size on smaller screens */
            }

            .small-container {
                font-size: 25px;
                font-weight: bold;
                letter-spacing: 1px;
                color: white;
                animation: waviy 1s infinite;
            }


        }

        @media (max-width: 544px) {

            /* Further font size reduction for very small screens */
            .waviy span {
                font-size: 18px;
                /* Corrected to reduce font size */
            }

            .waviy {
                font-size: 18px;
                /* Also corrected to reduce font size */
            }

            .small-container {
                font-size: 22px;
                font-weight: bold;
                letter-spacing: -2px;
                color: white;
                animation: waviy 1s infinite;
            }
        }

        @media (max-width: 399px) {

            /* Further font size reduction for very small screens */
            .waviy span {
                font-size: 18px;
                /* Corrected to reduce font size */
            }

            .waviy {
                font-size: 18px;
                /* Also corrected to reduce font size */
            }

            .container1 {
                height: 70px;
                background-color: #4353B7;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .small-container {
                font-size: 14px;
                font-weight: bold;
                letter-spacing: -1px;
                color: white;
                animation: waviy 1s infinite;
            }
        }
    </style>






    <div id="features">

        <div class="left-feature">
            <img src="./img/illustration.svg" alt="IMAGE">
        </div>

        <div class="right-feature">

            <div class="right-feature-heading">
                <h4>Software Key Features</h4>
                <h1>Powerful Features with Incredible Design</h1>
            </div>

            <div class="right-feature1">

                <div class="inventory">
                    <div class="circle1">
                        <h2>01</h2>
                    </div>
                    <h2 class="sales-h2">Sales & payments process</h2>
                    <h4 class="inventory-h4">Pos can analyze large volumes of data <br> quickly and accurate, valuable.</h4>

                </div>

                <div class="sales-payment">
                    <div class="circle2">
                        <h2>02</h2>
                    </div>
                    <h2 class="inventory-h2">Secure fast transactions</h2>
                    <h4 class="inventory-h4">Pos can analyze large volumes of data <br> quickly and accurate, valuable.</h4>

                </div>


            </div>
            <div class="right-feature2">

                <div class="inventory">
                    <div class="circle1">
                        <h2>03</h2>
                    </div>
                    <h2 class="inventory-h2">Inventory Management</h2>
                    <h4 class="inventory-h4">Pos can analyze large volumes of data <br> quickly and accurate, valuable.</h4>

                </div>

                <div class="sales-payment">
                    <div class="circle1">
                        <h2>04</h2>
                    </div>
                    <h2 class="inventory-h2">Report & Analysis</h2>
                    <h4 class="inventory-h4">Pos can analyze large volumes of data <br> quickly and accurate, valuable.</h4>

                </div>

            </div>
        </div>
    </div>









    <div id="about">
        <div class="left-about">
            <div class="left-about-heading">
                <h4>Software Key Features</h4>
                <h1>Our Software Capable for Wide <br> Range of Business <br> and Industries</h1>
            </div>

            <div class="left-about-text">

                <div class="left-about-text1">
                    <ul>
                        <li>Retail Store</li>
                        <li>Restaurants & Cafes</li>
                        <li>E-commerce Business</li>
                        <!-- <li>Salon & Spas</li> -->
                    </ul>
                </div>

                <div class="left-about-text2">
                    <ul>
                        <li>Grocery Store</li>
                        <li>Convenience Stores</li>
                        <!-- <li>Hospitality & Hotels</li> -->
                        <li>And many more</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="right-about">
            <img src="./img/immg.svg" alt="">
        </div>
    </div>




    <div id="contact">
        <div class="container">
            <div class="contact-info">
                <h2>Address</h2>
                <p>
                    Suite 240 N - 3015 5 <br> Avenue NE Calgary AB T2A 6C9</p>

                <h2>Let's Talk</h2>
                <p>Phone: +1 (587) 969-1888</p>

                <h2>General Support</h2>
                <p><a href="mailto:contact@example.com">info@bitquarktechnologies.com</a></p>
            </div>

            <div class="contact-form">
                <h2>Get In Touch</h2>

                <form id="contactForm" action="https://formspree.io/f/myzekjyp" method="POST">
                    <input type="text" name="name" placeholder="Enter Your Name" required>
                    <input type="email" name="email" placeholder="Enter Your Email" required>
                    <textarea name="message" rows="6" placeholder="Enter Your Message" required></textarea>
                    <button type="submit" class="hero-btn">Submit Now</button>
                    <div id="alertMessage" class="alert" style="display: none; color: green;">Your message has been sent successfully! 🎉</div>
                </form>

                <script>
                    document.addEventListener("DOMContentLoaded", function() {
                        document.getElementById("contactForm").addEventListener("submit", function(event) {
                            event.preventDefault(); // Prevent default form submission

                            let form = this;
                            let formData = new FormData(form);

                            fetch(form.action, {
                                method: "POST",
                                body: formData,
                                headers: {
                                    "Accept": "application/json"
                                }
                            }).then(response => {
                                if (response.ok) {
                                    document.getElementById("alertMessage").style.display = "block"; // Show success message
                                    form.reset(); // Reset form fields
                                    setTimeout(() => {
                                        document.getElementById("alertMessage").style.display = "none"; // Hide after 3 seconds
                                    }, 3000);
                                } else {
                                    alert("Error sending message. Please try again.");
                                }
                            }).catch(error => {
                                alert("Something went wrong. Check console for details.");
                                console.error(error);
                            });
                        });
                    });
                </script>


            </div>
        </div>

    </div>













    <!-- <footer>
        <div class="footer-container">
            <div class="footer-pos">
                <h2>POS</h2>
                <p>Ours Pos Software is the ultimate solution designed to transform your business operations into a streamlined and efficient powerhouse. With a focus on simplicity, versatility, and cutting-edge technology.</p>
            </div>

            <div class="footer-quick">
                <h2>Quick Links</h2>
                <ul>
                    <li>Home</li>
                    <li>Features</li>
                    <li>About</li>
                    <li>User</li>
                    <li>Admin</li>
                </ul>
            </div>
            
            <div class="footer-support">
                <h2 >Support</h2>
                <ul>
                    <li>FAQ's</li>
                    <li>How It Works</li>
                    <li>Article</li>
                </ul>
            </div>

            <div class="footer-contact">
                <h2>Contact</h2>
                <i class="fa-brands fa-instagram"></i>
                <i class="fa-brands fa-facebook"></i>
                <i class="fa-brands fa-linkedin"></i>
                <i class="fa-brands fa-twitter"></i>
            </div>

        </div>

    </footer> -->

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
                    <li><a href="#features">Features</a></li>
                    <li><a href="#about">About</a></li>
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
                    <li><a href="#contact">Contact Support</a></li>
                    <!-- <li><a href="#">Documentation</a></li> -->
                    <!-- <li><a href="#">Tutorials</a></li> -->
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
            <p>&copy; 2025 Bitquark Technologis. All rights reserved.</p>
            <p><a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a></p>
        </div>
    </footer>

    <script src="./landingpagejs/Pos.js"></script>
    <script src="./landingpagejs/admin.js"></script>
    <script src="./landingpagejs/get-in-touch.js"></script>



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