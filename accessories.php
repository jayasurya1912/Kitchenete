<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <title>Home</title>
    
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,100..700;1,100..700&family=Outfit:wght@100..900&family=Winky+Sans:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<!-- Bootstrap Icons CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">

</head>
<body>
    <style>
      body
    {
        font-family: "Josefin Sans", sans-serif;
        font-optical-sizing: auto;
        font-style: normal; 
    }
    .menu-btn {
    background: none;
    border: none;
    color: white;
    font-size: 24px;
    cursor: pointer;
    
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
    color:#ec8dc7;
}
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
    .qr-align
    {
        margin-top: -5.5rem;
    }
    
    @media(max-width:550px)
    {
        .qr-align
        {
            margin-top: 4rem;
        }
    }
    .cen-foot
    {
        margin-top: -3rem;
    }
    @media(max-width:550px)
    {
        .cen-foot
        {
            margin-top: 5rem;
        }
    }
    .cent-fot
{
  margin-left: 4rem;
}
@media(max-width:550px)
{
  .cent-fot
{
  margin-left: -0.5rem;
  margin-top: 1rem;
}
}
@media(max-width:920px)
    {
      .cent-fot
    {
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

.fot-img
{
  padding: 5px;
  background-color: white;
  border-radius: 5px; 
  
}
@media(max-width:550px)
{
  .fot-img
{
  padding: 5px;
  background-color: white;
  border-radius: 5px; 
  margin-left: 0rem;
}
}
.cls{
  margin-top: 20px;
}
@media(max-width:360px)
{
  .cls
  {
    margin-top: rem;
  }
}
.copyh
    {
      margin-left: 5rem;
    }
    @media(max-width:550px)
    {
      .copyh
      {
        margin-left: 0px;
      }
    }
    @media(max-width:920px) {
      .copyh {
        margin-left: -10px;
      }
    }
    .image-wrapper {
  position: relative;
  width: 100%;
  overflow: hidden;
  transition: transform 0.5s ease-in-out; /* Smooth wrapper transition */
}
.image-wrapper img {
  width: 100%;
  height: 800px;
  display: block;
  object-fit: cover;
  transition: transform 0.5s ease-in-out; /* Smooth zoom effect */
}
.overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.3);
  transition: background-color 0.5s ease-in-out;
}
.text-overlay {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  color: white;
  font-weight: bold;
  text-align: center;
  padding: 10px;
  font-size: 1.5rem;
  z-index: 2;
  transition: transform 0.5s ease-in-out, color 0.5s ease-in-out;
}

@media (max-width: 767px) {
  .text-overlay {
    font-size: 1.2rem;
  }
}

/* Hover Effects */
.image-wrapper:hover img {
  transform: scale(1.05); /* Image zooms in slightly */
}
.image-wrapper:hover .overlay {
  background-color: rgba(0, 0, 0, 0.6); /* Darker black overlay on hover */
}
.image-wrapper:hover .text-overlay {
  transform: translate(-50%, -50%) scale(1.05); /* Text scales up slightly */
  color: #37b3de; /* Optional: Change text color on hover */
}

    .grid-container {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  grid-auto-rows: 200px;
  gap: 1rem;
}
.grid-item {
  position: relative;
  overflow: hidden;
  background: #ddd;
  transition: transform 0.5s ease-in-out; /* Smooth transform on hover */
}
.grid-item img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  transition: transform 0.5s ease-in-out; /* Smooth zoom effect */
}
.overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.3); /* Light black overlay */
  display: flex;
  align-items: center;
  justify-content: center;
  transition: background 0.5s ease-in-out; /* Smooth overlay color transition */
}
.overlay-text {
  color: white;
  font-size: 1.5rem;
  font-weight: bold;
  text-align: center;
  text-shadow: 1px 1px 5px rgba(0,0,0,0.7);
  padding: 0 5px;
  transition: color 0.5s ease-in-out;
}

/* Hover Effects */
.grid-item:hover {
  transform: scale(1.03); /* Slight zoom out effect */
}
.grid-item:hover img {
  transform: scale(1.1); /* Zoom in image slightly */
}
.grid-item:hover .overlay {
  background: rgba(0, 0, 0, 0.6); /* Darker overlay on hover */
}
.grid-item:hover .overlay-text {
  color: #37b3de; /* Blue text on hover */
}

    /* Specific Spanning */
    .one {
      grid-column: span 2;
      grid-row: span 3;
    }
    .two {
      grid-column: span 2;
      grid-row: span 2;
    }
    .three {
      grid-row: span 2;
    }
    .four {
      grid-row: span 2;
    }
    .five {
      grid-row: span 2;
      grid-column: span 2;
    }
    .six {
      grid-row: span 2;
    }
    .sixs {
      grid-row: span 3;
    }

    /* Responsive breakpoints */
    @media (max-width: 992px) {
      .grid-container {
        grid-template-columns: repeat(2, 1fr);
        grid-auto-rows: 180px;
      }
    }
    @media (max-width: 576px) {
      .grid-container {
        grid-template-columns: 1fr 1fr;
        grid-auto-rows: 160px;
      }
    }
    .showroom-section {
      position: relative;
      background: url("images/joincofee.jpeg") no-repeat center center/cover;
      min-height: 100vh;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 3rem 1rem;
    }
    .showroom-section::before {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0, 0, 0, 0.4); /* Dark overlay */
      z-index: 1;
    }
    .showroom-content {
      position: relative;
      z-index: 2;
      max-width: 800px;
    }
    .showroom-content h5 {
      font-weight: 600;
      letter-spacing: 2px;
      text-transform: uppercase;
      margin-bottom: 1rem;
    }
    .showroom-content h1 {
      font-weight: 700;
      font-size: 2.5rem;
      margin-bottom: 1.5rem;
    }
    .showroom-content p {
      font-size: 1rem;
      line-height: 1.8;
      margin-bottom: 2rem;
    }
    .btn-location {
      padding: 0.75rem 2rem;
      font-size: 1.1rem;
      font-weight: 600;
      background-color: #fff;
      color: #37b3de;
      border: 2px solid #0d6efd;
      border-radius: 10px;
      transition: all 0.3s ease;
    }
    .btn-location:hover {
      background-color: #37b3de;
      color: #fff;
    }
    .scrollToTopBtn {
  position: fixed;
  bottom: 20px;
  right: 20px;
  background-color: #ec8dc7;
  color: white;
  font-size: 24px;
  padding: 10px;
  text-align: center;
  cursor: pointer;
  display: none; /* Hide the button by default */
  z-index: 1000;
}
.scrollToTopBtn:hover {
  background-color:#37b3de;
}

    @media (max-width: 768px) {
      .showroom-content h1 {
        font-size: 2rem;
      }
      .showroom-content p {
        font-size: 0.95rem;
      }
    }
    @media (max-width: 576px) {
      .showroom-section {
        padding: 2rem 1rem;
      }
      .showroom-content h1 {
        font-size: 1.8rem;
      }
    }
    #topBtn {
  display: none; /* Hidden by default */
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
  background-color: #ec8dc7; /* Pink */
  left: 0;
}

.dot2 {
  background-color: #37b3de; /* Blue */
  right: 0;
  animation-delay: 0.3s;
}

@keyframes bounce {
  0%, 100% {
    top: 0;
  }
  50% {
    top: 30px;
  }
}

.navbar-brand img
{
  width: 120px;  padding: 5px; background-color: white; border-radius: 10px;
}
@media(max-width:360px)
{
  .navbar-brand img
  {
    width: 80px;
  }
}
.grid-item:hover {
  transform: scale(1.03); /* Slight zoom out effect */
}
.grid-item:hover img {
  transform: scale(1.1); /* Zoom in image slightly */
}
.grid-item:hover .overlay {
  background: rgba(0, 0, 0, 0.6); /* Darker overlay on hover */
}
.grid-item:hover .overlay-text {
  color: #37b3de; /* Blue text on hover */
}

    /* Specific Spanning */
    .one {
      grid-column: span 2;
      grid-row: span 3;
    }
    .two {
      grid-column: span 2;
      grid-row: span 2;
    }
    .three {
      grid-row: span 2;
    }
    .four {
      grid-row: span 2;
    }
    .five {
      grid-row: span 2;
      grid-column: span 2;
    }
    .six {
      grid-row: span 2;
    }
    .sixs {
      grid-row: span 3;
    }

    /* Responsive breakpoints */
    @media (max-width: 992px) {
      .grid-container {
        grid-template-columns: repeat(2, 1fr);
        grid-auto-rows: 180px;
      }
    }
    @media (max-width: 576px) {
      .grid-container {
        grid-template-columns: 1fr 1fr;
        grid-auto-rows: 160px;
      }
    }
        .aboutcon1
    {
    color: #37b3de;
    text-shadow: rgb(183, 183, 183) 2px 2px; 
    font-size: 50px;
    margin-top: 3rem;
    
    }
        .aboutcon2
    {
    color: #ec8dc7;
    text-shadow: rgb(183, 183, 183) 2px 2px; 
    font-size: 50px;
    
    }
     .showroom-section {
      position: relative;
      background: url("images/joincofee.jpg") no-repeat center center/cover;
      min-height: 100vh;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 3rem 1rem;
    }
    .showroom-section::before {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0, 0, 0, 0.4); /* Dark overlay */
      z-index: 1;
    }
    .showroom-content {
      position: relative;
      z-index: 2;
      max-width: 800px;
    }
    .showroom-content h5 {
      font-weight: 600;
      letter-spacing: 2px;
      text-transform: uppercase;
      margin-bottom: 1rem;
    }
    .showroom-content h1 {
      font-weight: 700;
      font-size: 2.5rem;
      margin-bottom: 1.5rem;
    }
    .showroom-content p {
      font-size: 1rem;
      line-height: 1.8;
      margin-bottom: 2rem;
    }
    .btn-location {
      padding: 0.75rem 2rem;
      font-size: 1.1rem;
      font-weight: 600;
      background-color: #fff;
      color: #37b3de;
      border: 2px solid #0d6efd;
      border-radius: 10px;
      transition: all 0.3s ease;
    }
    .btn-location:hover {
      background-color: #37b3de;
      color: #fff;
    }


    
 
    
    



    </style>

    <!-- Preloader -->
<div id="preloader">
  <div class="spinner">
    <div class="dot dot1"></div>
    <div class="dot dot2"></div>
  </div>
</div>

    <!-- Carousel -->
<div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="images/carocelthree.jpg" class="d-block w-100" height="830px" alt="...">
    </div>
    <div class="carousel-item">
      <img src="images/galbannertwo.jpg" class="d-block w-100" height="830px" alt="...">
    </div>
    <div class="carousel-item">
      <img src="images/galbannerthree.jpg" class="d-block w-100" height="830px" alt="...">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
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
        <a href="wardroof.php" style="display: block; color: white; margin: 10px 0;">Wardrobe Designs</a>
        <a href="laminates.php" style="display: block; color: white; margin: 10px 0;">Laminates Designs</a>
        <a href="accessories.php" style="display: block; color: white; margin: 10px 0;">Accessories Designs</a>
      </div>
    </div>

    <a class="open" href="contact.php" style="display: block; margin: 20px; color: white;">Contact Us</a>
  </div>
</div>

    

    <div class="container">
        <div class="col-md-12">
            <h2 class="text-center aboutcon1">Accessories</h2>
            <h2 class="text-center aboutcon2">Modular Kitchen</h2>
            <p class="text-center fw-bold">At Kitchenete, we believe that a great kitchen is all about the right accessories. Our modular kitchen accessories are thoughtfully designed to add functionality, enhance organization, and create a seamless cooking experience. From tandem drawers, cutlery trays, and bottle pull-outs to corner units, carousel trays, lift-up cabinets, and soft-close baskets, every detail is crafted to maximize your space and simplify your daily routine. Built with premium-quality materials and smart engineering, our accessories not only offer convenience but also complement the overall design of your kitchen. With Kitchenete, you get a kitchen that’s not just beautiful, but brilliantly efficient.</p>
        </div>
    </div>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-4" data-aos="flip-right">
                <img src="images/accone.jpg" style="background-color: #37b3de;padding: 10px;" height="350px" width="100%" alt="">
            </div>
            <div class="col-md-4" data-aos="flip-right">
                <img src="images/accfour.jpg" style="background-color: #ec8dc7;padding: 10px;" height="350px" width="100%" alt="">
            </div>
            <div class="col-md-4" data-aos="flip-right">
                <img src="images/accthree.jpg" style="background-color: #37b3de;padding: 10px;" height="350px" width="100%" alt="">
            </div>
        </div>
        <div class="row mt-5">
            <div class="col-md-4" data-aos="flip-right">
                <img src="images/accfive.jpg" style="background-color: #37b3de;padding: 10px;" height="350px" width="100%" alt="">
            </div>
            <div class="col-md-4" data-aos="flip-right">
                <img src="images/accsix.jpg" style="background-color: #ec8dc7;padding: 10px;" height="350px" width="100%" alt="">
            </div>
            <div class="col-md-4" data-aos="flip-right">
                <img src="images/accseven.jpg" style="background-color: #37b3de;padding: 10px;" height="350px" width="100%" alt="">
            </div>
        </div>
    </div>

    <div class="container-fluid my-5">
        <div id="kitchenCarousel" class="carousel slide">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="images/carocelone.jpg" class="d-block w-100" alt="Kitchen 1">
            </div>
            <div class="carousel-item">
              <img src="images/caroceltwo.jpg" class="d-block w-100" alt="Kitchen 2">
            </div>
            <div class="carousel-item">
              <img src="images/carocelthree.jpg" class="d-block w-100" alt="Kitchen 3">
            </div>
          </div>
      
          <!-- Controls -->
          <button class="carousel-control-prev" type="button" data-bs-target="#kitchenCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#kitchenCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>
      
          <!-- Indicators -->
          <div class="carousel-indicators">
            <button type="button" data-bs-target="#kitchenCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#kitchenCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#kitchenCarousel" data-bs-slide-to="2"></button>
          </div>
        </div>
      </div>

        <div class="container">
        <div class="col-md-12">
            <h2 class="text-center aboutcon1">Our Service</h2>
            <h2 class="text-center aboutcon2"> Accessories Modular Kitchen</h2>
            <p class="text-center fw-bold mt-4"> At Kitchenete, we enhance functionality with a curated range of modular kitchen accessories designed for modern living. From tandem drawers, cutlery trays, and corner carousels to pull-out baskets, bottle pull-outs, and under-sink organizers, our accessories help you maximize space and maintain a clutter-free kitchen. Each piece is crafted for convenience, smooth operation, and long-term durability. Whether you're a home chef or someone who values tidy aesthetics, our intelligent storage solutions make cooking, cleaning, and organizing effortless. Elevate your modular kitchen experience with accessories that blend innovation with everyday practicality.</p>
        </div>
    </div>

      <div class="container-fluid mt-5">
        <div class="grid-container">
      
          <div class="grid-item one" data-aos="flip-right">
            <img src="images/acceight.jpg" alt="">
            <div class="overlay">
              
            </div>
          </div>
      
          <div class="grid-item two" data-aos="flip-right">
            <img src="images/accnine.jpg" alt="">
            <div class="overlay">
    
            </div>
          </div>
      
          <div class="grid-item three" data-aos="flip-right">
            <img src="images/accten.jpg" alt="">
            <div class="overlay">
            
            </div>
          </div>
      
          <div class="grid-item four" data-aos="flip-right">
            <img src="images/acceleven.png" alt="">
            <div class="overlay">
              
            </div>
          </div>
       
          <div class="grid-item five" data-aos="flip-right">
            <img src="images/acctewl.jpg" alt="">
            <div class="overlay">
            
            </div>
          </div>
      
          <div class="grid-item sixs" data-aos="flip-right">
            <img src="images/acctwo.jpg" alt="">
            <div class="overlay">
              
            </div>
          </div>
      
          <div class="grid-item sixs" data-aos="flip-right">
            <img src="images/storagetwo.jpg" alt="">
            <div class="overlay">
            
            </div>
          </div>
      
          <div class="grid-item six" data-aos="flip-right">
            <img src="images/accfour.jpg" alt="">
            <div class="overlay">
            
            </div>
          </div>
      
          <div class="grid-item six" data-aos="flip-right">
            <img src="images/accfive.jpg" alt="">
            <div class="overlay">
              
            </div>
          </div>
      
        </div>
      </div>

    <!-- style images -->

    <section class="showroom-section mt-5">
        <div class="showroom-content">
          <h5>Visit Our Showroom</h5>
          <h1>Join Us for a Coffee</h1>
          <p>
            Come visit. Our showroom in Hosur is conveniently located at 108 Uliyalam Village, Bagalur Road, Tamil Nadu 635109. Explore our beautifully crafted modular kitchens, smart storage solutions, and lifestyle essentials in a calm and welcoming environment. Get a feel for our premium finishes and compact luxury while enjoying a cup of coffee or a refreshing beverage. Whether you're planning your dream space or just gathering ideas, bring your family or interior designer along—there’s plenty to discover at our Hosur showroom.
          </p>
          <a href="contact.php" class="btn btn-location">View Location</a>
        </div>
      </section>

    
      <footer class="footer-section text-white pt-5 pb-3" style="background-color: #207586;">
        <button onclick="scrollToTop()" id="topBtn" title="Go to top">
        <i class="fas fa-chevron-up"></i>
        </button>

        <div class="container">
          <div class="row text-center text-lg-start align-items-center">
      
            <div class="col-lg-4 mb-4 mb-lg-0">
              <a href="#" id="scrollToTopBtn" style="color: white;" class="scrollToTopBtn">&#8593;</a>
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
      
            
            <div class="col-lg-4 mb-6 mb-lg-0 text-center cent-fot">
              <h6 class="fw-bold">SALES OFFICE / SHOWROOM</h6>
              <p class="mb-1"><i class="bi bi-geo-alt-fill me-2"></i>108 Uliyalam Village, Bagalur Rd, Hosur, Tamil Nadu 635109</p>
              <p class="mb-1"><i class="bi bi-telephone-fill me-2"></i>+91 9364311991</p>
              <p class="mb-1"><i class="bi bi-telephone-fill me-2"></i>+91 9003099880</p>
              <p><i class="bi bi-envelope-fill me-2"></i>info.Kitchenete@gmail.com</p>
              <p><i class="bi bi-envelope-fill me-2"></i>Info@kitchenete.com</p>
            </div>
      
            
            <div class="col-lg-4 text-center text-lg-end qrd-fot">
              <img src="images/qrcode.png" alt="QR Code" width="120">
              <div class="mt-3 d-flex justify-content-center justify-content-lg-end gap-3">
                <a href="#" class="text-white"><i class="bi bi-instagram fs-4"></i></a>
                <a href="#" class="text-white"><i class="bi bi-facebook fs-4"></i></a>
                <a href="#" class="text-white"><i class="bi bi-youtube fs-4"></i></a>
              </div>
            </div>
      
          </div>
          <div class="text-center mt-4 copyh"  >
            <p class="mb-0 small">©2025 KITCHENETE All rights reserved.</p>
          </div>
          </div>
          </footer>
      
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
      
      <script>
        // Initialize carousel using JavaScript
        var myCarousels = document.querySelector('#kitchenCarousel');
        var carousel = new bootstrap.Carousel(myCarousels, {
          interval: 3000, // 3000 milliseconds = 3 seconds
          ride: 'carousel',
          pause: false, // keeps sliding even when hover
          wrap: true    // loops to first slide after last
        });
      </script>
            

                
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/jquery.min.js"></script>
    <script>
        
    function openNav() {
      document.getElementById("myNav").style.width = "100%";
    }

    function closeNav() {
      document.getElementById("myNav").style.width = "0%";
    }
    function openOverlay() {
      document.getElementById('franchiseOverlay').style.display = 'flex';
    }

    function closeOverlay() {
      document.getElementById('franchiseOverlay').style.display = 'none';
    }
    function openMenu() {
        document.getElementById("overlayMenu").style.display = "block";
    }

    function closeMenu() {
        document.getElementById("overlayMenu").style.display = "none";
    }
    
    </script>

    
    <!-- AOS JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
  // Show button after scrolling 100px
  window.onscroll = function () {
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


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
crossorigin="anonymous"></script>
<!-- AOS JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
AOS.init();
</script>
<script>
  window.addEventListener('load', function () {
    const preloader = document.getElementById('preloader');
    preloader.style.opacity = '0';
    setTimeout(() => {
      preloader.style.display = 'none';
    }, 500); // Optional: Delay removal
  });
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

    
</body>
</html>