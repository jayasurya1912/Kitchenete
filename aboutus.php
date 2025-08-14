<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <title>About us</title>
  <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,100..700;1,100..700&family=Outfit:wght@100..900&family=Winky+Sans:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>

<body>
  <style>
    body {
      font-family: "Josefin Sans", sans-serif;
      font-optical-sizing: auto;
      font-style: normal;
    }

    @keyframes CSSscrollReveal {
      from {
        opacity: 0;
        transform: translate(100px);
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
    .copyh {
      margin-left: 5rem;
    }

    @media(max-width:550px) {
      .copyh {
        margin-left: 0px;
      }
    }
    @media(max-width:920px) {
      .copyh {
        margin-left: -10px;
      }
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

    .icon-box {
      width: 60px;
      height: 60px;
      background-color: #ec8dc7;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 10px;
    }

    .feature-box {
      display: flex;
      align-items: center;
      background: #f2f0f0;
      padding: 15px;
      border-radius: 10px;
      margin-bottom: 15px;
      margin-top: 1rem;
      margin-bottom: 2rem;


    }

    .feature-text {
      margin-left: 15px;
    }

    .feature-title {
      font-weight: bold;
      font-family: "Josefin Sans", sans-serif;
      font-optical-sizing: auto;
      font-style: normal;
      font-weight: 900;
      font-size: 18px;
    }

    .features-sections {
      display: flex;
      justify-content: center;
      align-items: center;
      justify-content: space-evenly;
      flex-wrap: wrap;
      gap: 20px;
      padding: 40px 0;
    }

    .features-boxs {
      position: relative;
      width: 200px;
      height: 200px;
      background-size: cover;
      background-position: center;
      border-radius: 10px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: black;
      font-weight: bold;
      padding: 20px;
      font-size: 18px;
      overflow: hidden;

    }

    .features-boxs::after {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(255, 255, 255, 0.7);
    }

    .hexagon {
      position: relative;
      width: 70px;
      height: 80px;
      background-color: #ec8dc7;
      clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 1;
    }

    .hexagon i {
      color: white;
      font-size: 24px;
    }

    .features-texts {
      position: relative;
      z-index: 2;
      margin-top: 10px;
    }

    .kitchen-form {
      max-width: 1200px;
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
      margin-top: 50px;
    }

    .form-container {
      background: #37b3de;
      padding: 40px;
      color: white;

    }

    .form-container h2 {
      font-weight: bold;
    }

    .btn-submit {
      background: #ec8dc7;
      border: none;
    }

    .btn-submit:hover {
      background: #ec8dc7;
    }

    .aboutcon {
      color: #37b3de;
      text-shadow: rgb(183, 183, 183) 2px 2px;
      font-size: 50px;
    }

    .mission-section {
      display: flex;
      flex-wrap: wrap;
      width: 100%;
      min-height: 400px;
      /* Reduced from 100vh */

    }

    .vision-section {
      display: flex;
      flex-wrap: wrap;
      width: 100%;
      min-height: 400px;
      /* Reduced from 100vh */

    }


    .left-image,
    .right-image {
      flex: 1 1 50%;
      background-size: cover;
      background-position: center;
      min-height: 400px;
      position: relative;
    }

    .lefts-image,
    .rights-image {
      flex: 1 1 50%;
      background-size: cover;
      background-position: center;
      min-height: 400px;
      position: relative;
    }

    .left-image {
      flex: 0 0 40%;
      /* Reduced from 50% */
      background-image: url("images/aboutmission.jpg");
    }

    .right-image {
      flex: 0 0 60%;
      /* Increased to fill remaining space */
      background-image: url("images/aboutmissione.jpg");
    }

    .lefts-image {
      flex: 0 0 40%;
      /* Reduced from 50% */
      background-image: url("images/aboutvision.jpg");
    }

    .rights-image {
      flex: 0 0 60%;
      /* Increased to fill remaining space */
      background-image: url("images/aboutvisione.jpg");
    }

    .overlay {
      background-color: rgba(0, 100, 130, 0.7);
      /* Blue overlay */
      position: absolute;
      top: 0;
      left: 0;
      height: 100%;
      width: 100%;
      color: white;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px;
      text-align: center;
    }

    .overlays {
      background-color: rgba(207, 127, 193, 0.7);
      /* Blue overlay */
      position: absolute;
      top: 0;
      left: 0;
      height: 100%;
      width: 100%;
      color: white;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px;
      text-align: center;
    }

    .overlay h2 {
      font-weight: bold;
      font-size: 2.5rem;
      margin-bottom: 20px;
    }

    .overlays h2 {
      font-weight: bold;
      font-size: 2.5rem;
      margin-bottom: 20px;
    }

    .overlay p {
      font-size: 1.1rem;
      line-height: 1.8;
      font-weight: 500;
    }

    .overlays p {
      font-size: 1.1rem;
      line-height: 1.8;
      font-weight: 500;
    }

    @media (max-width: 768px) {

      .left-image,
      .right-image {
        flex: 1 1 100%;
        /* Stack vertically on small screens */
      }

      .lefts-image,
      .rights-image {
        flex: 1 1 100%;
        /* Stack vertically on small screens */
      }

      .overlay h2 {
        font-size: 2rem;
      }

      .overlay p {
        font-size: 1rem;
      }

      .overlays h2 {
        font-size: 2rem;
      }

      .overlays p {
        font-size: 1rem;
      }
    }

    .img-abt {
      margin-left: 8rem;
      width: 500px;
      height: 500px;
    }

    @media(max-width:550px) {
      .img-abt {
        width: 320px;
        height: 300px;
        margin-top: 2rem;
        margin-left: -0.4rem;

      }
    }

    .ban1 {
      position: absolute;
      top: 0;
      left: 0;
      display: block;
      z-index: -1;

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
    @media(max-width:360px) {
      .qrd-fot {
        margin-left: 0rem;
        margin-top: 2rem;
      }
    }

    @media(max-width:920px) {
      .qrd-fot {
        margin-left: 0.2rem;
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

    html,
    body {
      overflow-x: hidden;
      width: 100%;
      margin: 0;
      padding: 0;
    }

    #topBtn {
      display: none;
      /* Hidden by default */
      position: fixed;
      bottom: 20px;
      right: 20px;
      z-index: 999;
      background-color: #ec8dc7;
      color: white;
      border: none;
      outline: none;
      padding: 12px 16px;
      border-radius: 50%;
      font-size: 18px;
      cursor: pointer;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
      transition: all 0.3s ease;
    }

    #topBtn:hover {
      background-color: #37b3de;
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

  <!-- Preloader -->
  <div id="preloader">
    <div class="spinner">
      <div class="dot dot1"></div>
      <div class="dot dot2"></div>
    </div>
  </div>



  <img src="images/aboutbanner.jpg" width="100%" alt="">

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
      

      <a class="open" href="contact.php" style="display: block; margin: 20px; color: white;">Contact Us</a>
    </div>
  </div>




  <div class="container mt-5 discover" style="margin-top: 40rem;" data-aos="fade-down">
    <div class="row">
      <div class="col-md-12 col-lg-6">
        <h2 class="aboutcon" style="margin-top: 1rem;">WHO WE ARE</h2>
        <p style="margin-top: 4rem;text-align: justify;font-size: 19px;"> At Kitchenete, every kitchen we craft is a reflection of
          precision, passion, and personalized elegance. We believe
          that a kitchen is more than just a cooking space—it’s the
          heart of the home, where design meets efficiency, comfort,
          and creativity. Our approach combines premium materials,
          cutting-edge technology, and bespoke designs to create
          kitchens that enhance daily living while complementing
          your unique style.
        </p>

        <p style="margin-top: 3rem;text-align: justify;font-size: 19px;"> With an unwavering focus on quality and innovation,
          Kitchenete ensures that every modular kitchen is a perfect
          blend of practicality and sophistication. From space-saving
          layouts to ergonomic designs, we bring together
          functionality and beauty to deliver kitchens that are highly
          efficient, durable, and timeless.
        </p>
      </div>

      <div class="col-md-12 col-lg-6">
        <img src="images/about.jpg" width="100%" alt="">
      </div>
    </div>
  </div>




  <div class="container mt-5">
    <div class="row">
      <div class="col-12">
        <h2 class="fw-bold" style="text-align: center;margin-top: 2rem;margin-bottom: 2rem;">Our Core Values</h2>
      </div>
      <div class="col-md-6">
        <div class="feature-box" data-aos="flip-right">
          <div class="icon-box">
            <i class="fa-solid fa-lightbulb" style="color: white;"></i>
          </div>
          <div class="feature-text">
            <div class="feature-title">Innovation</div>
            <div style="font-size: 14px;">Breaking barriers with pioneering designs and intelligent solutions.</div>
          </div>
        </div>
        <div class="feature-box" data-aos="flip-right">
          <div class="icon-box">
            <i class="fa-solid fa-gear" style="color: white;"></i>
          </div>
          <div class="feature-text">
            <div class="feature-title">Ingenuity</div>
            <div style="font-size: 14px;">Merging creativity with practicality to redefine modern kitchens.</div>
          </div>
        </div>
        <div class="feature-box" data-aos="flip-right">
          <div class="icon-box">
            <i class="fa-solid fa-cloud" style="color: white;"></i>
          </div>
          <div class="feature-text">
            <div class="feature-title">Aesthetics</div>
            <div style="font-size: 14px;">Striking the perfect balance between sophistication and efficiency.</div>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="feature-box" data-aos="flip-right">
          <div class="icon-box">
            <i class="fa-brands fa-react" style="color: white;"></i>
          </div>
          <div class="feature-text">
            <div class="feature-title">Adaptability</div>
            <div style="font-size: 14px;">Transforming evolving lifestyles into seamless, functional spaces.</div>
          </div>
        </div>
        <div class="feature-box" data-aos="flip-right">
          <div class="icon-box">
            <i class="fa-solid fa-users" style="color: white;"></i>
          </div>
          <div class="feature-text">
            <div class="feature-title">Passion</div>
            <div style="font-size: 13px;">Infusing heart and soul into every design, making kitchens the true heart of the home.</div>
          </div>
        </div>
        <div class="feature-box" data-aos="flip-right">
          <div class="icon-box">
            <i class="fa-solid fa-shield-halved" style="color: white;"></i>
          </div>
          <div class="feature-text">
            <div class="feature-title">Integrity</div>
            <div style="font-size: 14px;">Committed to excellence, sustainability, and a customer-first approach.</div>
          </div>
        </div>
      </div>
    </div>
  </div>



  <div class="container">
    <section class="mission-section" data-aos="flip-up">
      <div class="left-image"></div>
      <div class="right-image">
        <div class="overlay">
          <div>
            <h2>Our Mission</h2>
            <p>
              To be more than just a modular kitchen provider—we are curators of refined, enduring, and intelligently crafted kitchen experiences. Our promise? Flawless artistry and a stress-free journey that transforms kitchen dreams into breathtaking realities.
            </p>
          </div>
        </div>
      </div>
    </section>


    <section class="vision-section mt-5" data-aos="flip-up">
      <div class="lefts-image"></div>
      <div class="rights-image">
        <div class="overlays">
          <div>
            <h2> Our Vision</h2>
            <p>
              To transform the modular kitchen landscape by pioneering cutting-edge design, innovation, and craftsmanship—becoming the ultimate choice for sophisticated, future-ready kitchen solutions that redefine everyday living.
            </p>
          </div>
        </div>
      </div>
    </section>
  </div>





  <div class="container mt-5">
    <div class="row">
      <div class="col-12">
        <h3 class="fw-bold mt-4"> Why Choose Kitchenete ?</h3>
        <p style="margin-left: 2rem;"> The Kitchenete Promise</p>
        <hr class="line thick-hr">
      </div>
    </div>
  </div>
  <div class="container">
    <div class="row features-sections">
      <div class="col-md-3 features-boxs" style="background-image: url('images/discover.jpg');" data-aos="flip-right">
        <div class="hexagon"><i class="fas fa-gem"></i></div>
        <div class="features-texts">Stringent Quality Checks</div>
      </div>
      <div class="col-md-3 features-boxs" style="background-image: url('images/discoverone.jpg');" data-aos="flip-right">
        <div class="hexagon"><i class="fas fa-feather"></i></div>
        <div class="features-texts">Flat 15-Years Warranty</div>
      </div>
      <div class="col-md-3 features-boxs" style="background-image: url('images/discovertwo.jpg');" data-aos="flip-right">
        <div class="hexagon"><i class="fas fa-hard-hat"></i></div>
        <div class="features-texts">10-Days Installation</div>
      </div>
      <div class="col-md-3 features-boxs" style="background-image: url('images/discoverthree.jpg');" data-aos="flip-right">
        <div class="hexagon"><i class="fas fa-wallet"></i></div>
        <div class="features-texts">Flexible Financing Options</div>
      </div>
    </div>
  </div>
  <!-- form kitchenate -->

  <div class="container kitchen-form discover">
    <div class="row">
      <div class="col-md-6 p-0">
        <img src="images/formhome.jpg" alt="Kitchen Image" class="img-fluid" style="height: 100%; width: 100%; object-fit: cover;">
      </div>
      <div class="col-md-6 form-container">
        <h2>Let's Build Your Dream Kitchen Together!</h2>
        <p>Book a free consultation and get expert guidance today. Select the service that best fits your needs!</p>
        <form id="contactform1" action="config/post.php" style="margin-top: 3rem;" method="post">
          <div class="mb-4 d-flex justify-content-center">
            <input type="text" id="full_name1" class="form-control" name="fullname" placeholder="Full Name *" required style="width: 300px;">
          </div>
          <div class="mb-4 d-flex justify-content-center">
            <input type="tel" id="mobile1" class="form-control" name="mobile" placeholder="Mobile Number *" required style="width: 300px;">
          </div>
          <div class="mb-4 d-flex justify-content-center">
            <textarea type="text" id="address1" class="form-control" name="address" placeholder="Address *" rows="5" required style="width: 300px;"></textarea>
          </div>
          <div class="mb-4 d-flex justify-content-center">
            <select id="service1" class="form-select" name="service" required style="width: 300px;">
              <option value="" disabled selected>Select a Service *</option>
              <option value="New Modular Kitchen Setup">New Modular Kitchen Setup</option>
              <option value="Kitchen Renovation & Remodeling">Kitchen Renovation & Remodeling</option>
              <option value="Customized Kitchen Design Consultation">Customized Kitchen Design Consultation</option>
              <option value="Smart Storage Solutions">Smart Storage Solutions</option>
            </select>
          </div>
          <div class="d-flex justify-content-center">
            <button type="submit" name="serviesubmit" class="btn btn-primary text-white btn-submit">Submit</button>
          </div>
        </form>
      </div>
    </div>
  </div>


  <!-- footer -->


  <footer class="footer-section text-white pt-5 pb-3 mt-5" style="background-color: #207586;">
    <button onclick="scrollToTop()" id="topBtn" title="Go to top">
      <i class="fas fa-chevron-up"></i>
    </button>

    <div class="container">
      <div class="row text-center text-lg-start align-items-center">

        <!-- Left Column -->
        <div class="col-lg-4 md-4 mb-4 mb-lg-0">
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
        <div class="col-lg-4 md-4 mb-6 mb-lg-0 text-center cent-fot">
          <h6 class="fw-bold">SALES OFFICE / SHOWROOM</h6>
          <p class="mb-1"><i class="bi bi-geo-alt-fill me-2"></i>108 Uliyalam Village, Bagalur Rd, Hosur, Tamil Nadu 635109</p>
          <p class="mb-1"><i class="bi bi-telephone-fill me-2"></i>+91 9364311991</p>
          <p class="mb-1"><i class="bi bi-telephone-fill me-2"></i>+91 9003099880</p>
          <p><i class="bi bi-envelope-fill me-2"></i>info.Kitchenete@gmail.com</p>
          <p><i class="bi bi-envelope-fill me-2"></i>info@kitchenete.com</p>
        </div>

        <!-- Right Column -->
        <div class="col-lg-4 md-4 text-center text-lg-end qrd-fot">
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
    document.getElementById('submitBtn').addEventListener('click', function(event) {
      event.preventDefault(); // prevent actual form submission if needed
      alert('Thank you for contacting us. We will get back to you shortly');
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
  <!-- AOS JS -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    var text = "<?= $_SESSION['status'] ?? '' ?>"
    if (text != "") {


      Swal.fire({
        title: "Thank you",
        text: text,
        icon: "success"
      });
      <?php unset($_SESSION['status']); ?>
    }


    AOS.init();
  </script>

  <script>
    // Show button after scrolling 100px
    window.onscroll = function() {
      const topBtn = document.getElementById("topBtn");
      if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
        topBtn.style.display = "block";
      } else {
        topBtn.style.display = "none";
      }
    };

    // Scroll to top smoothly
    function scrollToTop() {
      window.scrollTo({
        top: 0,
        behavior: "smooth"
      });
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

  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
</body>

</html>