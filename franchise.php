<?php session_start(); ?>
<?php include('config/connect.php') ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Kitchenete Franchise</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,100..700;1,100..700&family=Outfit:wght@100..900&family=Winky+Sans:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <!-- Bootstrap Icons CDN -->

  <!-- AOS CSS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">






  <style>
    body {
      font-family: "Josefin Sans", sans-serif;
      font-optical-sizing: auto;
      font-style: normal;
    }

    .hero {
      background: url("images/franchisebanner.jpg") no-repeat center center;
      background-size: cover;
      color: white;
      padding: 120px 50px;
    }

    .check-icon {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-right: 12px;
      font-size: 16px;
    }

    .icon-blue {
      background-color: #37b3de;
      color: white;
    }

    .icon-pink {
      background-color: #ec8dc7;
      color: white;
    }

    .btn-cta {
      background-color: #37b3de;
      color: white;
      font-weight: 600;
      padding: 12px 24px;
      border: none;
      border-radius: 6px;
      font-size: 16px;
    }

    .btn-cta:hover {
      background-color: #37b3de;
    }

    @media (max-width: 768px) {
      .hero {
        text-align: center;
      }

      .features {
        padding-left: 0 !important;
      }
    }

    .franchise-section {
      padding: 60px 20px;
      text-align: center;
    }

    .franchise-section h2 {
      font-weight: 700;
      margin-bottom: 20px;
    }

    .franchise-section p.lead {
      max-width: 700px;
      margin: 0 auto 40px;
    }

    .feature-icon {
      font-size: 48px;
      color: #37b3de;
      margin-bottom: 15px;
    }

    .feature-title {
      font-weight: 600;
      color: #37b3de;
      font-size: 18px;
    }

    .feature-desc {
      color: #222;
      font-size: 18px;
    }


    @media (max-width: 768px) {
      .circle-image {
        margin: 30px auto;
      }
    }

    .partner-section {
      background: url("images/franchisepartner.jpg") no-repeat center center/cover;
      color: #fff;
      padding: 40px 0px;
      text-align: center;
      position: relative;
    }

    .partner-section h2 {
      font-weight: 700;
      margin-bottom: 50px;
    }

    .partner-box {
      position: relative;
      margin-bottom: 30px;
    }

    .icon-circle {
      background: white;
      border-radius: 50%;
      width: 120px;
      height: 120px;
      margin: 0 auto 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }

    .icon-circle i {
      font-size: 46px;
      color: #37b3de;
    }

    @keyframes fadeSlideUp {
      0% {
        opacity: 0;
        transform: translateY(30px);
      }

      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Apply animation when page loads */
    .brand-card {
      animation: fadeSlideUp 0.8s ease-out forwards;
      animation-delay: 0.2s;
      /* adjust if needed */
      opacity: 0;
      /* start hidden before animation */
    }

    */ .step-badge {
      position: absolute;
      bottom: 0;
      right: 0;
      background: #37b3de;
      color: white;
      font-weight: bold;
      font-size: 18px;
      width: 50px;
      height: 50px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 3px solid white;
    }

    .partner-title {
      font-weight: bold;
      margin-top: 10px;
      font-size: 16px;
    }

    .partner-desc {
      font-size: 17px;
      color: #ffffff;
    }

    .try-btn {
      margin-top: 30px;
      background-color: #ec8dc7;
      color: white;
      border: none;
      padding: 12px 30px;
      font-weight: bold;
      border-radius: 8px;
      transition: 0.3s;
    }

    .try-btn:hover {
      background-color: #ec8dc7;
    }

    .brand-card {
      position: relative;
      overflow: hidden;
      border-radius: 8px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .brand-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .brand-card img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
    }

    .brand-card:hover img {
      transform: scale(1.08);
    }

    .brand-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(0, 0, 0, 0.4);
      transition: background 0.3s ease;
    }

    .brand-card:hover .brand-overlay {
      background: rgba(147, 146, 146, 0.5);
    }

    .brand-text {
      color: #fff;
      font-weight: 700;
      font-size: 1.5rem;
      text-align: center;
      text-transform: uppercase;
      transition: color 0.3s ease;
    }

    .brand-card:hover .brand-text {
      color: #37b3de;
    }

    .carousel-item {
      transition: transform 0.5s ease-in-out;
    }

    .support-card {
      padding: 15px;
      text-align: center;
    }


    .support-card img {
      height: 350px;
      object-fit: cover;
      width: 100%;
      border-radius: 12px;
    }


    .carousel-indicators [data-bs-target] {
      background-color: #37b3de;
      width: 10px;
      height: 10px;
      border-radius: 50%;

    }

    @media (max-width: 768px) {
      .carousel-inner .carousel-item>div {
        display: flex;
        justify-content: center;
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

    @media(max-width:550px) {
      .cop {
        padding: 100px;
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

    .form-container {
      max-width: 1200px;
      margin: 40px auto;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
      display: flex;
      flex-wrap: wrap;
    }

    .image-side {
      background-image: url('images/franchisform.jpg');
      background-size: cover;
      background-position: center;
      flex: 1;
      min-height: 500px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      padding: 2rem;
    }

    .image-side h2 {
      font-size: 2.5rem;
      font-weight: 600;
      line-height: 1.3;
      text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.5);
    }

    .form-side {
      background-color: #ec8dc7;
      flex: 1;
      padding: 2.5rem;
    }

    .form-label {
      font-weight: 600;
      margin-bottom: 0.3rem;
      font-size: 0.95rem;
    }

    .form-group {
      margin-bottom: 1.2rem;
    }

    .input-with-icon {
      position: relative;
    }

    .input-with-icon i {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #666;
    }

    .input-with-icon input,
    .input-with-icon select {
      padding-left: 40px;
      height: 45px;
      border-radius: 8px;
      border: none;
      width: 100%;
    }

    .submit-btn {
      background-color: #28b6e3;
      color: white;
      font-weight: 600;
      border: none;
      width: 100%;
      border-radius: 8px;
      padding: 10px;
      font-size: 1rem;
    }

    @media (max-width: 768px) {
      .form-container {
        flex-direction: column;
      }

      .image-side {
        min-height: 300px;
      }
    }

    .modal-content {
      border-radius: 15px;
      overflow: hidden;
    }

    .forms-section {
      background-color: #ec8dc7;
      padding: 2rem 2.5rem;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .forms-control:focus,
    .forms-select:focus {
      box-shadow: none;
    }

    .forms-group {
      position: relative;
      margin-bottom: 0.5rem;
    }

    .forms-group i {
      position: absolute;
      left: 10px;
      top: 50%;
      transform: translateY(-50%);
      color: #888;
    }

    .forms-group input,
    .forms-group select {
      padding-left: 2rem;
    }

    .images-section {
      position: relative;
      width: 100%;
      height: 500px;
    }

    .images-section img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .images-text {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      text-align: center;
      color: white;
    }

    .images-text h4 {
      font-size: 1.6rem;
    }

    .images-text h2 {
      font-size: 2.5rem;
      font-weight: bold;
    }

    .forms-section .row>div {
      padding: 0 5px;
    }

    @media (max-width: 767px) {
      .modal-body {
        flex-direction: column;
      }

      .images-text h2 {
        font-size: 1.8rem;
      }

      .images-text h4 {
        font-size: 1.2rem;
      }

      .forms-section {
        padding: 1.5rem;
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

  <section class="hero d-flex align-items-center">
    <div class="container" style="margin-top: 10rem;">
      <h2 class="fw-bold mb-4">Start Your Own Kitchenete Franchise<br> with Just ₹10 Lakhs!</h2>

      <ul class="list-unstyled features ps-3">
        <li class="d-flex align-items-start mb-3">
          <div class="check-icon icon-blue">
            <i class="fas fa-check"></i>
          </div>
          <span class="fw-semibold">Affordable Investment – Start at just ₹10 lakhs</span>
        </li>
        <li class="d-flex align-items-start mb-3">
          <div class="check-icon icon-pink">
            <i class="fas fa-check"></i>
          </div>
          <span class="fw-semibold">Profitable & Scalable – High ROI with a proven business model</span>
        </li>
        <li class="d-flex align-items-start mb-3">
          <div class="check-icon icon-blue">
            <i class="fas fa-check"></i>
          </div>
          <span class="fw-semibold">Complete Support – End-to-end setup, training & marketing assistance</span>
        </li>
        <li class="d-flex align-items-start mb-4">
          <div class="check-icon icon-pink">
            <i class="fas fa-check"></i>
          </div>
          <span class="fw-semibold">Prime Locations – Flexible space options for quick setup</span>
        </li>
      </ul>

      <button class="btn btn-cta"><a href="#oncontact" style="text-decoration: none;color: white;">START YOUR OWN BUSINESS</a></button>
    </div>
  </section>




  <div class="modal fade" id="franchiseModal" tabindex="-1" aria-labelledby="franchiseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-body d-flex flex-column flex-md-row p-0">
          <!-- Left Image Section -->
          <div class="images-section w-100 w-md-50">
            <img src="images/franchisform.jpg" alt="Kitchen Image">
            <div class="images-text">
              <h4>Start Your Own</h4>
              <h4>Kitchenete</h4>
              <h2>Franchise!</h2>
            </div>
          </div>
          
          <div class="forms-section w-100 w-md-50">
      <div class="text-end mb-2">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
          <!-- Right Form Section -->
           <form id="contactform" action="config/mail.php" method="post">
          <div class="row">
            <div class="col-md-6 form-group">
              <label class="form-label">Full Name*</label>
              <div class="input-with-icon">
                <i class="bi bi-person-fill"></i>
                <input type="text" id="full_name" name="fullname" class="form-control" placeholder="Full Name*" required>
              </div>
            </div>
            <div class="col-md-6 form-group">
              <label class="form-label">Email*</label>
              <div class="input-with-icon">
                <i class="bi bi-envelope-fill"></i>
                <input type="email" id="email" name="email" class="form-control" placeholder="Email*" required>
              </div>
            </div>

            <div class="col-md-6 form-group">
              <label class="form-label">Address*</label>
              <div class="input-with-icon">
                
                <textarea type="text" id="address" name="address" class="form-control" placeholder="Address*" required></textarea>
              </div>
            </div>
            <div class="col-md-6 form-group">
              <label class="form-label">Mobile Number*</label>
              <div class="input-with-icon">
                <i class="bi bi-telephone-fill"></i>
                <input type="tel" id="mobile" name="mobile" class="form-control" placeholder="Mobile Number*" required>
              </div>
            </div>

            <div class="col-12 form-group">
              <label class="form-label">Investment Range*</label>
              <div class="input-with-icon">
                <i class="bi bi-wallet-fill"></i>
                <select id="investment" name="investmentrange" class="form-select" required>
                  <option selected disabled>Select Investment Range*</option>
                  <option value="Below 5 Lakhs">Below 5 Lakhs</option>
                  <option value="5 - 10 Lakhs">5 - 10 Lakhs</option>
                  <option value="10 - 20 Lakhs">10 - 20 Lakhs</option>
                  <option value="20+ Lakhs">20+ Lakhs</option>
                </select>
              </div>
            </div>

            <div class="col-12 form-group">
              <button type="submit" name="franshis-submit" class="submit-btn">Submit</button>
            </div>
          </div>
        </form>
        </div>
      </div>
    </div>
  </div>
  </div>




  <section class="franchise-section container-fluid">
    <h2>Why Franchise with Kitchenete?</h2>
    <p class="lead">
      Join hands with Kitchenete, a trusted name in the modular kitchen industry, and build a successful business with a proven model and premium products.
    </p>

    <div class="row align-items-center">
      <!-- Left Features -->
      <div class="col-md-4 text-center mb-4 mb-md-0" data-aos="flip-right">
        <div class="mb-5">
          <div class="feature-icon"><i class="fas fa-award"></i></div>
          <div class="feature-title">25–Year Warranty</div>
          <div class="feature-desc">Long-lasting quality assurance</div>
        </div>
        <div>
          <div class="feature-icon"><i class="fas fa-pencil-ruler"></i></div>
          <div class="feature-title">In–House Design Experts</div>
          <div class="feature-desc">Tailored solutions for every space</div>
        </div>
      </div>

      <!-- Center Circle Image -->
      <div class="col-md-4 text-center">
        <img src="images/whyfrannchis.jpg" width="100%" alt="Franchise Image" class="circle-image" data-aos="flip-right">
      </div>

      <!-- Right Features -->
      <div class="col-md-4 text-center mt-4 mt-md-0" data-aos="flip-right">
        <div class="mb-5">
          <div class="feature-icon"><i class="fas fa-kitchen-set"></i></div>
          <div class="feature-title">3000+ Kitchens Installed</div>
          <div class="feature-desc">A track record of excellence across India</div>
        </div>
        <div>
          <div class="feature-icon"><i class="fas fa-network-wired"></i></div>
          <div class="feature-title">Nationwide Dealer Network</div>
          <div class="feature-desc">Ensuring seamless after-sales service</div>
        </div>
      </div>
    </div>
  </section>



  <section class="partner-section">
    <div class="container">
      <h2>Who Can Be a Kitchenete Franchise Partner?</h2>
      <div class="row justify-content-center">

        <!-- Leadership -->
        <div class="col-6 col-md-3 text-center partner-box" data-aos="flip-right">
          <div class="icon-circle">
            <i class="fas fa-user-tie"></i>
            <div class="step-badge">1</div>
          </div>
          <div class="partner-title">LEADERSHIP</div>
          <div class="partner-desc">Drive business growth with vision</div>
        </div>

        <!-- Business Passion -->
        <div class="col-6 col-md-3 text-center partner-box" data-aos="flip-right">
          <div class="icon-circle">
            <i class="fas fa-brain"></i>
            <div class="step-badge">2</div>
          </div>
          <div class="partner-title">BUSINESS PASSION</div>
          <div class="partner-desc">No prior interior experience needed</div>
        </div>

        <!-- Great Location -->
        <div class="col-6 col-md-3 text-center partner-box" data-aos="flip-right">
          <div class="icon-circle">
            <i class="fas fa-map-marker-alt"></i>
            <div class="step-badge">3</div>
          </div>
          <div class="partner-title">GREAT LOCATION</div>
          <div class="partner-desc">High-potential areas for better customer reach</div>
        </div>

        <!-- Adequate Space -->
        <div class="col-6 col-md-3 text-center partner-box" data-aos="flip-right">
          <div class="icon-circle">
            <i class="fas fa-building"></i>
            <div class="step-badge">4</div>
          </div>
          <div class="partner-title">ADEQUATE SPACE</div>
          <div class="partner-desc">To showcase and operate a premium kitchen brand</div>
        </div>
      </div>

      <button class="try-btn mt-4"><a style="text-decoration: none;color: white;" href="contact.php">TRY NOW</a></button>
    </div>
  </section>


  <div class="container text-center mt-5">
    <div class="row">
      <div class="col-md-12">
        <h2> What You’ll Get as a Kitchenete Franchise Partner</h2>
        <h4> Your Benefits as a Franchise Partner</h4>
      </div>
    </div>
  </div>

  <section class="brand-section mt-5">
    <div class="container">
      <div class="row g-4">
        <!-- Row 1 -->
        <div class="col-12 col-md-4">
          <div class="brand-card" data-aos="flip-right">
            <img src="images/benefits.jpg" alt="Brand Recognition">
            <div class="brand-overlay">
              <div class="brand-text">Renowned Brand Recognition</div>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="brand-card" data-aos="flip-right">
            <img src="images/benefitsone.jpg" alt="Premium Range">
            <div class="brand-overlay">
              <div class="brand-text">Premium Product Range</div>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="brand-card" data-aos="flip-right">
            <img src="images/benefitstwo.jpg" alt="Guarantees">
            <div class="brand-overlay">
              <div class="brand-text">Exclusive Guarantees & Warranties</div>
            </div>
          </div>
        </div>
        <div class="col-md-12">
          <p class="brand-description text-center mt-4" style="font-size: 19px;">
            By partnering with Kitchenete, you gain access to an established brand and a highly profitable business model in the modular kitchen industry.
          </p>
        </div>
        <!-- Row 2 -->
        <div class="col-12 col-md-4">
          <div class="brand-card" data-aos="flip-right">
            <img src="images/benefitsthree.jpg" alt="Business Model">
            <div class="brand-overlay">
              <div class="brand-text">Proven Business Model</div>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="brand-card" data-aos="flip-right">
            <img src="images/benefitsfour.jpg" alt="Market Presence">
            <div class="brand-overlay">
              <div class="brand-text">Strong Market Presence</div>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="brand-card" data-aos="flip-right">
            <img src="images/benefitsfive.jpg" alt="Customer Experience">
            <div class="brand-overlay">
              <div class="brand-text">Superior Customer Experience</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>






  <div class="container py-5">
    <h2 class="text-center fw-bold mb-4">Support We Offer</h2>

    <div id="supportCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <!-- First Slide -->
        <div class="carousel-item active" style="margin-bottom: 2rem;">
          <div class="row">
            <div class="col-md-4 support-card">
              <img src="images/supportone.jpg" alt="Setup">
              <h5 class="fw-bold mt-3">Complete Setup Assistance</h5>
              <p>From planning to execution</p>
            </div>
            <div class="col-md-4 support-card">
              <img src="images/supportfive.jpg" alt="Training">
              <h5 class="fw-bold mt-3">Training & Business Guidance</h5>
              <p>Stay ahead with industry insights</p>
            </div>
            <div class="col-md-4 support-card">
              <img src="images/support.jpg" alt="Design Center">
              <h5 class="fw-bold mt-3">State-of-the-Art Design Center</h5>
              <p>Cutting-edge technology for precision</p>
            </div>

          </div>
        </div>

        <!-- Second Slide -->
        <div class="carousel-item" style="margin-bottom: 2rem;">
          <div class="row">
            <div class="col-md-4 support-card">
              <img src="images/supportfive.jpg" alt="Training">
              <h5 class="fw-bold mt-3">Training & Business Guidance</h5>
              <p>Stay ahead with industry insights</p>
            </div>
            <div class="col-md-4 support-card">
              <img src="images/support.jpg" alt="Design Center">
              <h5 class="fw-bold mt-3">State-of-the-Art Design Center</h5>
              <p>Cutting-edge technology for precision</p>
            </div>
            <div class="col-md-4 support-card">
              <img src="images/supporttwo.jpg" alt="Marketing">
              <h5 class="fw-bold mt-3">Marketing Support</h5>
              <p>Grow your brand with expert help</p>
            </div>
          </div>
        </div>

        <!-- Third Slide -->
        <div class="carousel-item" style="margin-bottom: 2rem;">
          <div class="row">
            <div class="col-md-4 support-card">
              <img src="images/support.jpg" alt="Design Center">
              <h5 class="fw-bold mt-3">State-of-the-Art Design Center</h5>
              <p>Cutting-edge technology for precision</p>
            </div>
            <div class="col-md-4 support-card">
              <img src="images/supporttwo.jpg" alt="Marketing">
              <h5 class="fw-bold mt-3">Marketing Support</h5>
              <p>Grow your brand with expert help</p>
            </div>
            <div class="col-md-4 support-card">
              <img src="images/supportfour.jpg" alt="Tech">
              <h5 class="fw-bold mt-3">Tech Support</h5>
              <p>24/7 support for your tools</p>
            </div>
          </div>
        </div>

        <!-- Fourth Slide -->
        <div class="carousel-item" style="margin-bottom: 2rem;">
          <div class="row">
            <div class="col-md-4 support-card">
              <img src="images/supporttwo.jpg" alt="Marketing">
              <h5 class="fw-bold mt-3">Marketing Support</h5>
              <p>Grow your brand with expert help</p>
            </div>
            <div class="col-md-4 support-card">
              <img src="images/supportfour.jpg" alt="Tech">
              <h5 class="fw-bold mt-3">Tech Support</h5>
              <p>24/7 support for your tools</p>
            </div>
            <div class="col-md-4 support-card">
              <img src="images/supportthree.jpg" alt="Logistics">
              <h5 class="fw-bold mt-3">Logistics Assistance</h5>
              <p>Efficient delivery and supply chain</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Controls -->
      <button class="carousel-control-prev" type="button" data-bs-target="#supportCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#supportCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>

      <!-- Dots -->
      <div class="carousel-indicators mt-5 ">
        <button type="button" data-bs-target="#supportCarousel" data-bs-slide-to="0" class="active" aria-current="true"></button>
        <button type="button" data-bs-target="#supportCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#supportCarousel" data-bs-slide-to="2"></button>
        <button type="button" data-bs-target="#supportCarousel" data-bs-slide-to="3"></button>
      </div>
    </div>
  </div>



  <div class="container">
    <div class="form-container" id="oncontact">
      <!-- Left image area -->
      <div class="image-side">
        <h2>Start Your Own Kitchenete<br>Franchise!</h2>
      </div>

      <!-- Right form area -->
      <div class="form-side">
        <form id="contactform" action="config/mail.php" method="post">
          <div class="row">
            <div class="col-md-6 form-group">
              <label class="form-label">Full Name*</label>
              <div class="input-with-icon">
                <i class="bi bi-person-fill"></i>
                <input type="text" id="full_name" name="fullname" class="form-control" placeholder="Full Name*" required>
              </div>
            </div>
            <div class="col-md-6 form-group">
              <label class="form-label">Email*</label>
              <div class="input-with-icon">
                <i class="bi bi-envelope-fill"></i>
                <input type="email" id="email" name="email" class="form-control" placeholder="Email*" required>
              </div>
            </div>

            <div class="col-md-6 form-group">
              <label class="form-label">Address*</label>
              <div class="input-with-icon">
                
                <textarea type="text" id="address" name="address" class="form-control" placeholder="Address*" required></textarea>
              </div>
            </div>
            <div class="col-md-6 form-group">
              <label class="form-label">Mobile Number*</label>
              <div class="input-with-icon">
                <i class="bi bi-telephone-fill"></i>
                <input type="tel" id="mobile" name="mobile" class="form-control" placeholder="Mobile Number*" required>
              </div>
            </div>

            <div class="col-12 form-group">
              <label class="form-label">Investment Range*</label>
              <div class="input-with-icon">
                <i class="bi bi-wallet-fill"></i>
                <select id="investment" name="investmentrange" class="form-select" required>
                  <option selected disabled>Select Investment Range*</option>
                  <option value="Below 5 Lakhs">Below 5 Lakhs</option>
                  <option value="5 - 10 Lakhs">5 - 10 Lakhs</option>
                  <option value="10 - 20 Lakhs">10 - 20 Lakhs</option>
                  <option value="20+ Lakhs">20+ Lakhs</option>
                </select>
              </div>
            </div>

            <div class="col-12 form-group">
              <button type="submit" name="franshis-submit" class="submit-btn">Submit</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>



  <footer class="footer-section text-white pt-5 pb-3 mt-5" style="background-color: #207586;">
    <button onclick="scrollToTop()" id="topBtn" title="Go to top">
      <i class="fas fa-chevron-up"></i>
    </button>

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
          <p class="mb-1"><i class="bi bi-telephone-fill me-2"></i>+91 9364311991</p>
          <p class="mb-1"><i class="bi bi-telephone-fill me-2"></i>+91 9003099880</p>
          <p><i class="bi bi-envelope-fill me-2"></i>info.Kitchenete@gmail.com</p>
          <p><i class="bi bi-envelope-fill me-2"></i>info@kitchenete.com</p>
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

  <script>
    function openMenu() {
      document.getElementById("overlayMenu").style.display = "block";
    }

    function closeMenu() {
      document.getElementById("overlayMenu").style.display = "none";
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

  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script src="assets/js/script.js"></script>
  <script>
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
  <script>
    window.addEventListener('load', function() {
      setTimeout(function() {
        var myModal = new bootstrap.Modal(document.getElementById('franchiseModal'));
        myModal.show();
      }, 1000); // 7000 milliseconds = 7 seconds
    });
  </script>
</body>

</html>