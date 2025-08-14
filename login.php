<?php include('config/connect.php'); ?><?php
                                        session_start();


                                        if (isset($_POST['login'])) {
                                            $email = mysqli_real_escape_string($con, $_POST['email']);
                                            $password = mysqli_real_escape_string($con, $_POST['password']);


                                            $query = "SELECT * FROM admin WHERE email='$email' AND password='$password'";
                                            $query_run = mysqli_query($con, $query);

                                            if (mysqli_num_rows($query_run) > 0) {
                                                $row = mysqli_fetch_assoc($query_run);
                                                $_SESSION['admin_id'] = $row['id'];
                                                $_SESSION['admin_email'] = $row['email'];
                                                header("Location: admin.php");
                                                exit();
                                            } else {
                                                $_SESSION['login_error'] = "Invalid Email or Password";
                                                header("Location:login.php");
                                                exit();
                                            }
                                        }
                                        ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,100..700;1,100..700&family=Outfit:wght@100..900&family=Winky+Sans:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        /* Global Styles */


        /* Form Container */
        .form-container {
            background: #37b3de;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            color: white;
            max-width: 800px;
            margin: auto;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.8);
            border: none;
            border-radius: 5px;
        }

        .form-label {
            font-weight: bold;
        }

        .btn-submit {
            background-color: #ec8dc7;
            border: none;
            padding: 12px 35px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 5px;
            color: white;
            transition: all 0.3s ease-in-out;
        }

        .btn-submit:hover {
            background-color: #ec8dc7;
        }

        /* Map Section */
        .map-container {
            width: 100%;
            height: 400px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .form-container {
                width: 90%;
                padding: 20px;
            }
        }

        .overlayses {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            z-index: 1000;
            text-align: center;
            color: white;
        }

        .overlayses-content {
            position: relative;
            top: 50%;
            transform: translateY(-50%);
        }

        .overlayses a {
            display: block;
            font-size: 24px;
            padding: 15px;
            text-decoration: none;
            color: white;
        }

        .overlayses a:hover {
            color: #ec8dc7;
        }

        .close-btn {
            position: absolute;
            top: 20px;
            right: 30px;
            font-size: 35px;
            cursor: pointer;
        }

        /* Navbar */


        .navbar-brand {

            font-size: 24px;
        }

        .menu-btn {
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;

        }

        .overlayses-content a:hover {
            color: #00ffff;
            text-shadow: 0 0 10px #00ffff, 0 0 20px #00ffff;
            transform: scale(1.1);
        }

        .qr-align {
            margin-top: -5.5rem;
        }

        @media(max-width:550px) {
            .qr-align {
                margin-top: 4rem;
            }
        }

        .cen-foot {
            margin-top: -3rem;
        }

        @media(max-width:550px) {
            .cen-foot {
                margin-top: 5rem;
            }
        }

        .cent-fot {
            margin-left: 4rem;
        }

        @media(max-width:550px) {
            .cent-fot {
                margin-left: -0.5rem;
                margin-top: 1rem;
            }
        }

        @media(max-width:920px) {
            .cent-fot {
                margin-left: -0rem;
                margin-top: 1rem;
            }

        }

        .qrd-fot {
            margin-left: -5rem;
            margin-top: -2rem;
        }

        @media(max-width:550px) {
            .qrd-fot {
                margin-left: -0rem;
                margin-top: 2rem;
            }
        }

        @media(max-width:920px) {
            .qrd-fot {
                margin-left: 1rem;
                margin-top: 2rem;
            }
        }

        .fot-img {
            padding: 5px;
            background-color: white;
            border-radius: 5px;

        }

        @media(max-width:550px) {
            .fot-img {
                padding: 5px;
                background-color: white;
                border-radius: 5px;
                margin-left: 0rem;
            }
        }

        .cls {
            margin-top: 20px;
        }

        @media(max-width:360px) {
            .cls {
                margin-top: rem;
            }
        }

        .copyh {
            margin-left: 5rem;
        }

        @media(max-width:550px) {
            .copyh {
                margin-left: 0px;
            }
        }

        /* Preloader container */
        #preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: white;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Spinner styling */
        .spinner {
            position: relative;
            width: 60px;
            height: 60px;
        }

        .dot {
            position: absolute;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            animation: bounce 1s infinite ease-in-out;
        }

        .dot1 {
            background-color: #ec8dc7;
            /* Pink */
            left: 0;
        }

        .dot2 {
            background-color: #37b3de;
            /* Blue */
            right: 0;
            animation-delay: 0.3s;
        }

        @keyframes bounce {

            0%,
            100% {
                top: 0;
            }

            50% {
                top: 30px;
            }
        }

        .navbar-brand img {
            width: 120px;
            padding: 5px;
            background-color: white;
            border-radius: 10px;
        }

        @media(max-width:360px) {
            .navbar-brand img {
                width: 80px;
            }
        }
    </style>
</head>

<body>

    <!-- Preloader -->
    <div id="preloader">
        <div class="spinner">
            <div class="dot dot1"></div>
            <div class="dot dot2"></div>
        </div>
    </div>



    <!-- Overlay Menu -->
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg" style="position: absolute; top: 0; width: 100%; z-index: 1000;">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img
                    src="images/klogos.jpg" alt="">
            </a>
            <button class="menu-btn" onclick="openMenu()">
                <i style="text-shadow: black 2px 2px;" class="fas fa-bars fa-2x"></i>
            </button>
        </div>
    </nav>

    <!-- Overlay Menu -->
    <div id="overlayMenu" class="overlayses" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
     background: rgba(0,0,0,0.9); z-index: 2000; text-align: center;">

        <!-- Close Button -->
        <span class="close-btn" onclick="closeMenu()" style="position: absolute; top: 20px; right: 40px; font-size: 50px; cursor: pointer;">&times;</span>

        <!-- Menu Content -->
        <div class="overlayses-content" style="position: relative; top: 30%; font-size: 24px; margin-top: 10rem;">
            <a class="open" href="index.php" style="display: block; margin: 20px; color: white;">Home</a>
            <a class="open" href="aboutus.php" style="display: block; margin: 20px; color: white;">About Us</a>
            <a class="open" href="franchise.php" style="display: block; margin: 20px; color: white;">Franchise</a>

            <!-- Dropdown Section -->
            <div style="position: relative; margin: 20px;">
                <a class="open" href="#" style="display: block; color: white;" onclick="toggleDropdown(event)">Design Gallery &#9662;</a>

                <div id="dropdownContent" style="display: none; margin-top: 10px;">
                    <a href="wardroof.php" style="display: block; color: white; margin: 10px 0;">Wardroff Designs</a>
                    <a href="laminates.php" style="display: block; color: white; margin: 10px 0;">Laminates Designs</a>
                    <a href="accessories.php" style="display: block; color: white; margin: 10px 0;">Accessories Designs</a>
                </div>
            </div>

            <a class="open" href="contact.php" style="display: block; margin: 20px; color: white;">Contact Us</a>
        </div>
    </div>

    <div class="container mb-5" style="margin-top: 180px;">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <?php if (isset($_SESSION['login_error'])): ?>
                    <div class="alert alert-danger text-center">
                        <?= $_SESSION['login_error'];
                        unset($_SESSION['login_error']); ?>
                    </div>
                <?php endif; ?>
                <h4 class="text-center text-primary">Admin Login</h4>
                <div class="card">
                    <div class="card-body">
                        <form action="login.php" method="post">
                            <div class="form-group">
                                <label for="email" class="form-label ps-2">Email</label>
                                <input type="email" name="email" class="form-control border bordered-2" placeholder="email" required>
                            </div>
                            <div class="form-group mt-3">
                                <label for="password" class="form-label ps-2">Password</label>
                                <input type="password" id="password" name="password" class="form-control border bordered-2" placeholder="password" required>

                            </div>
                            <div class="form-check mt-2 ps-4">
                                <input class="form-check-input" type="checkbox" id="showPassword">
                                <label class="form-check-label" for="showPassword">
                                    Show Password
                                </label>
                            </div>
                            <div class="d-grid mt-4">
                                <button class="btn btn-primary" name="login">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>




    <footer class="footer-section text-white pt-5 pb-3" style="background-color: #207586;">
        <div class="container">
            <div class="row text-center text-lg-start align-items-center">

                <!-- Left Column -->
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <img src="images/klogos.jpg" class="fot-img" alt="Logo" width="116">
                    <div class="d-flex justify-content-center justify-content-lg-start gap-4 mt-4">
                        <div class="text-center">
                            <i class="bi bi-house-door-fill fs-4"></i>
                            <p class="mb-0 small mt-1"><a style="color: white; text-decoration: none;" href="index.php">HOME</a></p>
                        </div>
                        <div class="text-center">
                            <i class="bi bi-file-earmark-text-fill fs-4"></i>
                            <p class="mb-0 small mt-1"><a style="color: white; text-decoration: none;" href="aboutus.php">ABOUT</a></p>
                        </div>
                        <div class="text-center">
                            <i class="bi bi-person-fill fs-4"></i>
                            <p class="mb-0 small mt-1"><a style="color: white; text-decoration: none;" href="franchise.php">FRANCHISE</a></p>
                        </div>
                        <div class="text-center">
                            <i class="bi bi-telephone-fill fs-4"></i>
                            <p class="mb-0 small mt-1"><a style="color: white; text-decoration: none;" href="contact.php">CONTACT</a></p>
                        </div>
                    </div>
                </div>

                <!-- Center Column -->
                <div class="col-lg-4 mb-6 mb-lg-0 text-center cent-fot">
                    <h6 class="fw-bold">SALES OFFICE / SHOWROOM</h6>
                    <p class="mb-1"><i class="bi bi-geo-alt-fill me-2"></i>108 Uliyalam Village, Bagalur Rd, Hosur, Tamil Nadu 635109</p>
                    <p class="mb-1"><i class="bi bi-telephone-fill me-2"></i>+91 900 3099 880</p>
                    <p><i class="bi bi-envelope-fill me-2"></i>info@Kitchenete.com</p>
                </div>

                <!-- Right Column -->
                <div class="col-lg-4 text-center text-lg-end qrd-fot">
                    <img src="images/qrcode.png" alt="QR Code" width="120">
                    <div class="mt-3 d-flex justify-content-center justify-content-lg-end gap-3">
                        <a href="#" class="text-white"><i class="bi bi-instagram fs-4"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-facebook fs-4"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-youtube fs-4"></i></a>
                    </div>
                </div>

            </div>
            <div class="text-center mt-4 copyh">
                <p class="mb-0 small">©2025 KITCHENETE All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    
        function openMenu() {
            document.getElementById("overlayMenu").style.display = "block";
        }

        function closeMenu() {
            document.getElementById("overlayMenu").style.display = "none";
        }

        function showPopup() {
            document.getElementById("popupForm").style.display = "flex";
        }

        function closePopup() {
            document.getElementById("popupForm").style.display = "none";
        }
    </script>
    <script>
        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');
            preloader.style.opacity = '0';
            setTimeout(() => {
                preloader.style.display = 'none';
            }, 500); // Optional: Delay removal
        });

   
    </script>


    <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@3/dist/email.min.js"></script>


    <script>
        function closeMenu() {
            document.getElementById("overlayMenu").style.display = "none";
        }

        function toggleDropdown(event) {
            event.preventDefault(); // Prevent default link behavior
            const dropdown = document.getElementById("dropdownContent");
            dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
        }
    </script>
    <script>
        function closeMenu() {
            document.getElementById("overlayMenu").style.display = "none";
        }

        function toggleDropdown(event) {
            event.preventDefault(); // Prevent default link behavior
            const dropdown = document.getElementById("dropdownContent");
            dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
        }
    </script>


<script>
             document.getElementById("showPassword").addEventListener("change", function () {
    var passwordInput = document.getElementById("password");
    if (this.checked) {
        passwordInput.type = "text";
    } else {
        passwordInput.type = "password";
    }
});
</script>
</body>

</html>