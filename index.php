<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home</title>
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
    body {
      font-family: "Josefin Sans", sans-serif;
      font-optical-sizing: auto;
      font-style: normal;
    }



    .btn-pink {
      background-color: #ec8dc7;
      color: white;
      border-radius: 8px;
      font-weight: 600;
      border: none;
      transition: 0.3s ease;
      margin-left: 4.5rem;
    }

    @media(max-width:550px) {
      .btn-pink {
        margin-left: 1rem;
      }
    }

    @media(max-width:550px) {
      .btn-white {
        margin-left: 1rem;
      }
    }

    .btn-pink:hover {
      background-color: #d46fba;
      color: white;
    }

    .btn-white {
      background-color: white;
      color: black;
      border-radius: 8px;
      font-weight: 600;
      border: none;
      transition: 0.3s ease;
    }


    .btn-white:hover {
      background-color: #f1f1f1;
      color: black;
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

    .about-btn:hover {
      color: white;
    }

    .btn-submit {
      background: #ec8dc7;
      border: none;
    }

    .btn-submit:hover {
      background: #ec8dc7;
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
      height: 100%;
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
      margin-left: rem;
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
      display: none;
      /* Hide the button by default */
      z-index: 1000;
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
    

    .scrollToTopBtn:hover {
      background-color: #37b3de;
    }

    .fn
    {
      width: 300px;
    }
    @media(max-width:920px)
    {
      .fn
      {
        width: 190px;
      }
    }
    @media(max-width:550px)
    {
      .fn
      {
        width: 300px;
      }
    }
    @media(max-width:360px)
    {
      .fn
      {
        width: 270px;
    }
    }





    body {
      font-family: "Josefin Sans", sans-serif;
      font-optical-sizing: auto;
      font-style: normal;
    }

    .paratopin {
      font-family: "Josefin Sans", sans-serif;
      font-optical-sizing: auto;
      font-style: normal;
      font-weight: 600;
      margin-top: 1rem;
      text-align: center;

    }

    @keyframes CSSscrollReveal {
      from {
        opacity: 0;
        transform: translate(100px);
      }
    }



    .headtopin {
      font-family: "Josefin Sans", sans-serif;
      font-optical-sizing: auto;
      font-style: normal;
      font-weight: 700;
      text-align: center;
      margin-top: 2rem;

    }



    @media (min-width: 990px) and (max-width: 1200px) {
      .mediaon {
        margin-top: 2rem;
      }
    }

    @media (min-width: 540px) and (max-width: 990px) {
      .aboutbox1 {
        margin-top: 2rem;
      }
    }

    @media (min-width: 544px) and (max-width: 780px) {
      .mediaon {
        margin-top: 2rem;
      }
    }

    @media (max-width:540px) {
      .aboutbox1 {
        margin-top: 3rem;
      }
    }

    .aboutcon {
      color: #37b3de;
      text-shadow: rgb(183, 183, 183) 2px 2px;
      font-size: 50px;

    }

    .aboutcon1 {
      color: #ec8dc7;
      text-shadow: rgb(183, 183, 183) 2px 2px;
      font-size: 50px;

    }

    .aboutpara {
      font-family: "Josefin Sans", sans-serif;
      font-optical-sizing: auto;
      font-style: normal;
      font-weight: 600;
      margin-top: 0.5rem;
      margin-bottom: 2rem;
      text-align: justify;



    }

    .para-2 {
      font-family: "Josefin Sans", sans-serif;
      font-optical-sizing: auto;
      font-style: normal;
      font-weight: 600;
      margin-top: 0.4rem;
      margin-bottom: 2rem;
      text-align: justify;
    }

    .about-img {
      margin-left: 5rem;
      width: 530px;
      height: 521px;

    }

    @media(max-width:550px) {
      .about-img {
        width: 10px;
        height: 10px;
        margin-top: 3rem;
        margin-left: -20px;


      }
    }


    .about-btn {

      text-decoration: none;
      border: #37b3de solid;
      font-weight: 600;
      background-color: #37b3de;
      color: white;
      border-radius: 5px;
      padding: 15px;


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
      background: #f8f8f8;
      padding: 15px;
      border-radius: 10px;
      margin-bottom: 15px;
      margin-top: 1rem;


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


    .line {
      color: #37b3de;
      border-width: 4px;
    }

    .boxes1 {
      display: flex;
      justify-content: space-evenly;
      flex-wrap: wrap;
      margin-top: 2rem;
    }

    .kitchen-box {
      display: flex;
      justify-content: space-around;
      margin-top: 2.5rem;

    }

    .kitchen-collection {
      display: flex;
      justify-content: space-evenly;
      flex-flow: row wrap;

    }

    .box-shape {
      border: 1px solid rgb(214, 214, 214);
      height: 370px;
      margin-bottom: 3rem;
      border-radius: 10px;
    }

    .img-mod {
      width: 320px;
      height: 200px;

    }

    @media(max-width:360) {
      .box-shape {
        margin-right: 10rem;

      }
    }

    .pink-box {
      text-decoration: none;
      color: #ec8dc7;
      border: 1px solid;
      padding: 10px 10px 10px 10px;
      border-radius: 15px;

    }

    .pink-box:hover {
      background-color: #ec8dc7;
      color: white;
    }

    .blue-box {
      text-decoration: none;
      color: white;
      border: 1px solid;
      padding: 10px 10px 10px 10px;
      background-color: #37b3de;
      border-radius: 15px;
    }

    .blue-box:hover {
      background-color: white;
      border: 1px solid #37b3de;
      color: #37b3de;
    }

    .kitchen-form {
      max-width: 1200px;
      background: white;
      border-radius: 10px;
      overflow: hidden;

      margin-top: 50px;
    }

    .kitchens-form {
      max-width: 1200px;
      background: white;
      border-radius: 10px;
      overflow: hidden;
      margin-bottom: 10px;
      margin-top: 10px;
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

    .smart-text:hover {
      color: #37b3de;

      border-bottom: solid black;
    }

    .scroll-wrapper {
      position: relative;
      max-width: 100%;
      overflow: hidden;
      padding: 20px 0;
      display: flex;
      align-items: center;
    }

    .scroll-container {
      display: flex;
      overflow-x: auto;
      scroll-behavior: smooth;
      -webkit-overflow-scrolling: touch;
      gap: 20px;
      padding: 10px;
      scrollbar-width: none;
      white-space: nowrap;
      align-items: center;
    }

    .scroll-container::-webkit-scrollbar {
      display: none;
    }

    .scroll-item {
      flex: 0 0 auto;
      width: 300px;
      border-radius: 10px;
      overflow: hidden;
      text-align: center;
      background: #fff;
      position: relative;
    }

    .scroll-item img {
      width: 100%;
      border-radius: 10px;
      display: block;
      cursor: pointer;
    }

    .btn-scroll {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      z-index: 1;
      background-color: white;
      border: none;
      padding: 10px;
      border-radius: 50%;
      font-size: 24px;
      cursor: pointer;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
    }

    .btn-left {
      left: 0;
      /* Align left side */
    }

    .btn-right {
      right: 0;
      /* Align right side */
    }

    .label {
      position: absolute;
      bottom: 10px;
      left: 50%;
      transform: translateX(-50%);
      background: rgba(255, 255, 255, 0.9);
      padding: 8px 15px;
      border-radius: 20px;
      font-weight: bold;
      color: #ec8dc7;
      font-size: 17px;
      white-space: nowrap;
    }

    .explore-box {
      min-width: 250px;
      height: 390px;
      background: #ec8dc7;
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: flex-start;
      align-items: center;
      text-align: center;
      border-radius: 10px;
      font-weight: bold;
      padding: 20px;
      font-size: 18px;

    }

    @media(max-width:550px) {
      .explore-box {
        min-width: 100px;
        height: 390px;
        background: #ec8dc7;
        color: white;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        align-items: center;
        text-align: center;
        border-radius: 10px;
        font-weight: bold;
        padding: 20px;
        font-size: 18px;

      }
    }

    .explore-box .arrow {
      width: 50px;
      height: 50px;
      background: white;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #37b3de;
      font-size: 20px;
      margin-top: 15px;
      margin-top: 10rem;

    }

    .btn-scroll {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      background: #fff;
      border-radius: 50%;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      z-index: 10;
      border: none;
    }

    .btn-left {
      left: 10px;
    }

    .btn-right {
      right: 10px;
    }

    .btn-scroll:hover {
      background: #37b3de;
      color: white;
    }

    .slider-container {
      display: flex;
      align-items: center;
      justify-content: center;
      flex-wrap: wrap;
      margin-top: 20px;
    }

    /* Image Slider */
    .image-slider {
      position: relative;
      max-width: 800px;
      overflow: hidden;
    }

    @media(max-width:550px) {
      .image-slider img {
        width: 300px;
        height: 300px;
      }
    }

    @media(max-width:0px) {
      .mod-postion2 {
        position: absolute;
        left: 100%;
      }
    }

    .slider {
      display: none;
      width: 100%;
      border-radius: 10px;
    }

    .slider.active {
      display: block;
    }

    /* Prev & Next Buttons */
    .prev,
    .next {
      position: absolute;
      top: 90%;
      transform: translateY(-50%);
      background-color: #ec8dc7;
      color: white;
      border: none;
      padding: 15px 30px;
      font-size: 20px;
      cursor: pointer;
      border-radius: 5px;
    }

    @media(max-width:550px) {

      .prev,
      .next {
        position: absolute;
        top: 90%;
        transform: translateY(-50%);
        background-color: #ec8dc7;
        color: white;
        border: none;
        padding: 10px 20px;
        font-size: 17px;
        cursor: pointer;
        border-radius: 5px;
      }
    }

    @media(max-width:360px) {

      .prev,
      .next {
        position: absolute;
        top: 90%;
        transform: translateY(-50%);
        background-color: #ec8dc7;
        color: white;
        border: none;
        padding: 10px 10px;
        font-size: 17px;
        cursor: pointer;
        border-radius: 5px;
      }
    }

    .prev {
      left: 10px;
    }

    .next {
      right: 10px;
    }

    /* Description Section */
    .text-section {
      max-width: 500px;
      padding: 20px;
    }

    .text-section h2 {
      font-weight: bold;
    }

    .icon-container {
      display: flex;
      gap: 20px;
      margin-top: 6rem;

    }

    @media(max-width:550px) {
      .icon-container {
        margin-top: 2rem;
      }
    }

    .icon-container div {
      text-align: center;
    }

    .icon-container i {
      font-size: 24px;
      margin-bottom: 5px;
    }

    .mod-top {
      font-size: 35px;
      margin-top: -3rem;
    }

    @media(max-width:550px) {
      .mod-top {
        font-size: 30px;
        margin-top: 0.5rem;
      }
    }


    /* Quote Button */
    .btn-quote {
      margin-top: 20px;
      background-color: #37b3de;
      color: white;
      padding: 10px 50px;
      font-size: 16px;
      font-weight: bold;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      margin-left: 10rem;
      margin-top: 6rem;
    }

    @media(max-width:550px) {
      .btn-quote {
        margin-top: 20px;
        background-color: #37b3de;
        color: white;
        padding: 10px 20px;
        font-size: 16px;
        font-weight: bold;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        margin-left: 1rem;
        margin-top: 2rem;
      }
    }

    .btn-quote:hover {
      background-color: #37b3de;
    }

    .mod-para {
      font-size: 19px;
      margin-top: 20px;
    }

    @media(max-width:550px) {
      .mod-para {
        font-size: 14px;

      }
    }


    /* Responsive */
    @media (max-width: 768px) {
      .slider-container {
        flex-direction: column;
        text-align: center;
      }
    }

    @media (max-width:550px) {
      .about-img {
        width: 400px;
        height: 400px;
      }
    }

    body {
      scroll-behavior: smooth;
    }

    .bg-img {

      top: 0;
      left: 0;
      z-index: -1;
      display: block;
    }

    .overlay {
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

    .overlay-content {
      position: relative;
      top: 50%;
      transform: translateY(-50%);
    }

    .overlay a {
      display: block;
      font-size: 24px;
      padding: 15px;
      text-decoration: none;
      color: white;
    }

    .overlay a:hover {
      color: #ec8dc7;
    }

    .close-btn {
      position: absolute;
      top: 20px;
      right: 30px;
      font-size: 45px;
      cursor: pointer;
    }

    /* Navbar */




    .menu-btn {
      background: none;
      border: none;
      color: white;
      font-size: 24px;
      cursor: pointer;

    }



    .left-section {
      padding: 50px 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .emblem-heading {
      display: flex;
      align-items: center;
      gap: 15px;
      margin-bottom: 30px;
    }

    .emblem-heading img {
      width: 150px;
    }

    .highlight-text {
      text-align: center;
      margin-bottom: 30px;
    }

    .feature-columns {
      display: flex;
      justify-content: center;
      align-items: stretch;
      gap: 30px;
      margin-bottom: 30px;
    }

    .feature {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      width: 200px;
    }

    .feature img {
      width: 40px;
      margin-bottom: 10px;
    }

    .divider {
      width: 1px;
      background-color: rgba(255, 255, 255, 0.5);
      height: auto;
      min-height: 170px;
      align-self: center;
    }

    .btn-custom {
      padding: 10px 23px;
      font-size: 1rem;
      border-radius: 6px;
      font-weight: 600;
      margin-top: 15px;
      width: 180px;
    }

    .btn-pink {
      background-color: #ec8dc7;
      border: none;
      color: white;
    }

    .btn-outline {
      background-color: white;
      color: black;
      border: none;
    }

    .right-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    @media (max-width: 768px) {
      .left-section {
        padding: 30px 20px;
        text-align: center;
      }

      .feature-columns {
        flex-direction: column;
        align-items: center;
      }

      .divider {
        display: none;
      }
    }

    .step-card {
      position: relative;
      margin-bottom: 30px;

    }

    .step-box {
      padding: 25px 20px;
      font-size: 14px;
      text-align: left;
      font-weight: 400;
      min-height: 200px;
    }

    .step-title {
      font-size: 18px;
      font-weight: 700;
      margin-bottom: 10px;
      color: white;
    }

    .step-img-container {
      position: relative;
    }

    .step-img {
      width: 100%;
      height: auto;
      object-fit: cover;
    }

    .step-number {
      position: absolute;
      top: 0;
      right: 0;
      padding: 10px 18px;
      font-weight: bold;
      color: #fff;
      font-size: 20px;
    }

    .bg-blue {
      background-color: #37b3de;
    }

    .bg-pink {
      background-color: #ec8dc7;
    }

    .bg-blue-number {
      background-color: #37b3de;
    }

    .bg-pink-number {
      background-color: #ec8dc7;
    }

    .custom-navbar {
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: transparent;
      position: relative;
      z-index: 10;
    }

    .nav-btn {
      background-color: #37b3de;
      color: #fff;
      padding: 8px 20px;
      border-radius: 20px;
      font-weight: 500;
      border: none;
      transition: background 0.3s ease;
    }

    .nav-btn:hover {
      background-color: #37b3de;
    }

    .hamburger {
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      width: 24px;
      height: 18px;
      cursor: pointer;
      margin-left: 15px;
    }

    .hamburger span {
      display: block;
      height: 2px;
      background: white;
      border-radius: 1px;
    }

    /* OVERLAY MENU */
    .overlay {
      height: 100%;
      width: 0;
      position: fixed;
      z-index: 100;
      top: 0;
      left: 0;
      background-color: rgba(0, 0, 0, 0.95);
      overflow-x: hidden;
      transition: 0.4s;
    }

    .overlay-content {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      text-align: center;
      color: white;
    }

    .overlay-content a {
      padding: 15px;
      text-decoration: none;
      font-size: 24px;
      color: white;
      display: block;
      transition: 0.3s;
    }

    .overlay-content a:hover {
      color: #00AEEF;
    }

    .overlay .closebtn {
      position: absolute;
      top: 20px;
      right: 35px;
      font-size: 40px;
      color: white;
      cursor: pointer;
    }

    @media (max-width: 768px) {
      .nav-btn {
        font-size: 14px;
        padding: 6px 16px;
      }
    }

    .hamburger {
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      width: 34px;
      height: 28px;
      cursor: pointer;
      margin-left: 15px;
    }

    .hamburger span {
      display: block;
      height: 2px;
      background: white;
      border-radius: 1px;
      box-shadow: 1px 1px 3px rgba(0, 0, 0, 0.4);
      /* <-- shadow here */
    }



    .overlays {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.8);
      display: none;
      justify-content: center;
      align-items: center;
      z-index: 9999;
    }

    .overlays-content {
      background: #f28cc4;
      width: 90%;
      max-width: 1000px;
      display: flex;
      flex-wrap: wrap;
      border-radius: 10px;
      overflow: hidden;
      position: relative;
    }

    .overlays-content img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .form-section {
      padding: 40px;
      background-color: #f28cc4;
      flex: 1;
      min-width: 300px;
    }

    .form-control,
    .form-select {
      margin-bottom: 20px;
      border-radius: 6px;
    }

    .form-label i {
      margin-right: 10px;
    }

    .close-btn {
      position: absolute;
      top: 15px;
      right: 20px;
      font-size: 24px;
      color: white;
      background: transparent;
      border: none;
    }

    @media(max-width: 768px) {
      .overlay-content {
        flex-direction: column;
      }
    }

    /* Optional: Make sure franchise button wraps nicely on small screens */
    @media (max-width: 576px) {
      .navbar-brand img {
        width: 60px;

      }

      .franchise-btn {
        font-size: 11px;
        padding: 4px 8px;
      }

      .menu-btn i {
        font-size: 1.3rem;
      }
    }




    /* Optional: Style menu button for clarity */



    /* Popup Overlay */
    .popup-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.6);
      display: none;
      justify-content: center;
      align-items: center;
      z-index: 1000;
    }

    /* Popup Content */
    .popup-content {
      background: #ec8dc7;
      /* Pink */
      width: 60%;
      display: flex;
      border-radius: 10px;
      overflow: hidden;
    }

    /* Left Side Image */
    .popup-left {
      flex: 1;
      background: url("images/franchise.png") center/cover no-repeat;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 24px;
      font-weight: bold;
      padding: 30px;
    }

    /* Right Side Form */
    .popup-right {
      flex: 1;
      padding: 60px;
    }

    .popup-right input,
    .popup-right select {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    /* Input Icons */
    .input-group-text {

      border-right: none;
    }

    /* Submit Button */
    .submit-btn {
      background: #37b3de;
      color: white;
      padding: 10px;
      border: none;
      width: 100%;
      font-size: 18px;
      cursor: pointer;
      border-radius: 5px;
    }

    /* Close Button */
    .close-btn {
      position: absolute;
      top: 15px;
      right: 25px;
      font-size: 25px;
      cursor: pointer;
      color: white;
    }

    @media (max-width: 768px) {
      .popup-content {
        flex-direction: column;
        width: 90%;
      }

      .popup-left {
        height: 200px;
      }
    }

    .left-section {
      padding: 50px 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .emblem-heading {
      display: flex;
      align-items: center;
      gap: 15px;
      margin-bottom: 40px;
      margin-left: 10rem;
    }

    .emblem-heading img {
      width: 150px;
    }

    .highlight-text {
      text-align: center;
      margin-bottom: 30px;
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

    .made-in-india-section {
      background: url("images/indiabanner.png") center center/cover no-repeat;
      position: relative;
      padding: 4rem 2rem;
      color: #fff;
    }

    .made-in-india-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(33, 119, 148, 0.8);
      z-index: 0;
    }

    .made-in-india-content {
      position: relative;
      z-index: 1;
    }

    .made-in-india-title img {
      height: 90px;
      margin-bottom: 10px;
    }

    .made-in-india-title h2 {
      font-size: 3rem;
      font-weight: bold;
      line-height: 1;
    }

    .feature-icon {
      font-size: 2.5rem;
      margin-bottom: 10px;
      margin-left: 5rem;
    }

    @media(max-width:550px) {
      .feature-icon {
        font-size: 2.5rem;
        margin-bottom: 10px;
        margin-left: -7rem;

      }
    }

    @media(max-width:550px) {
      .mad-para {
        margin-left: -7.5rem;
      }
    }

    .btn-pink {
      background-color: #ec8dc7;
      color: white;
      border-radius: 8px;
      font-weight: 600;
      margin-top: 2rem;
    }

    @media(max-width:550px) {
      .btn-pink {
        background-color: #ec8dc7;
        color: white;
        border-radius: 8px;
        font-weight: 600;
        margin-top: 2rem;

      }
    }

    .btn-pink:hover {
      background-color: #ec8dc7;
    }

    .btn-white {
      background-color: white;
      color: black;
      border-radius: 8px;
      font-weight: 500;
      margin-left: 5rem;
      margin-top: 2rem;
    }

    @media(max-width:550px) {
      .btn-white {
        margin-left: -0.7rem;
      }
    }

    .btn-white:hover {
      background-color: rgb(240, 239, 239);
    }

    .vr-custom {
      width: 1px;
      height: 60px;
      background-color: white;
      opacity: 0.6;
      margin: auto;
    }

    @media (max-width: 768px) {
      .vr-custom {
        display: none;
      }

      .text-lg-start {
        text-align: center !important;
      }

      .made-in-india-title {
        justify-content: center;
      }
    }

    .overlayses-content a:hover {
      color: #00ffff;
      text-shadow: 0 0 10px #00ffff, 0 0 20px #00ffff;
      transform: scale(1.1);
    }

    .discover {
      animation: CSSscrollReveal ease-in-out both;
      animation-timeline: view();
      animation-range: entry 50% cover 50%;
    }

    .carousel-item {
      transition: transform 0.5s ease-in-out;
    }

    .support-card {
      padding: 15px;
      text-align: center;
    }


    .support-card img {
      height: 250px;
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
    .carousel-caption {
      bottom: 20%;
    }
    .carousel-caption h1 {
      font-size: 3rem;
      font-weight: 700;
    }
    .carousel-caption p {
      font-size: 1.25rem;
    }
    .btn-orange {
      background-color: #ff5500;
      border: none;
      font-weight: 600;
    }
    .btn-orange:hover {
      background-color: #FF5500;
    }
    
    @media (max-width: 768px) {
      .carousel-caption h1 {
        font-size: 2rem;
      }
      .carousel-caption p {
        font-size: 1rem;
      }
    }
    .carousel-caption {
    bottom: 20%;
  }
  .carousel-caption h1 {
    font-size: 3rem;
    font-weight: 700;
  }
  .carousel-caption p {
    font-size: 1.25rem;
  }
  .btn-orange {
    background-color: #ff5500;
    border: none;
    font-weight: 600;
    color: white;
  }
  .btn-orange:hover {
    background-color: #FF5500;
  }
  

  .car {
    object-fit: cover;
    height: 100vh; /* Default desktop height */
  }

  @media (max-width: 768px) {
    .carousel-caption {
      bottom: 15%;
    }
    .carousel-caption h1 {
      font-size: 2rem;
    }
    .carousel-caption p {
      font-size: 1rem;
    }
    .car {
      height: 100vh; /* Taller height for mobile */
    }
  }

    .menu-btn:hover {
      color: white;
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
  </style>


  <!-- Preloader -->
  <div id="preloader">
    <div class="spinner">
      <div class="dot dot1"></div>
      <div class="dot dot2"></div>
    </div>
  </div>




  <!-- Carousel -->


  <div id="hvacCarousel" class="carousel slide" data-bs-ride="carousel">
  

  <div class="carousel-inner">
    <!-- Slide 1 -->
    <div class="carousel-item active"data-bs-interval="2000">
      <img  src="images/kitchenbannerone.jpg" class="d-block w-100 car" alt="HVAC system">
      
    </div>

    <!-- Slide 2 -->
    <div class="carousel-item" data-bs-interval="2000">
      <img src="images/kitchenbannertwo.jpg" class="d-block w-100 car" alt="Energy Efficient">
      
    </div>

    <!-- Slide 3 -->
    <div class="carousel-item" data-bs-interval="2000">
      <img src="images/kitchenbannerthree.jpg" class="d-block w-100 car" alt="Industrial HVAC">
      
    </div>

    <!-- Slide 4 -->
    <div class="carousel-item" data-bs-interval="2000">
      <img src="images/homebantwo.jpg" class="d-block w-100 car" alt="Commercial Ventilation">
    </div>
  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#hvacCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#hvacCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>







  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg" style="position: absolute; top: 0; width: 100%; z-index: 1000;">
    <div class="container-fluid d-flex justify-content-between align-items-center px-3">

      <!-- Logo -->
      <a class="navbar-brand" href="#">
        <img src="images/klogos.jpg" alt="Logo"
          style="width: 100px;border-radius: 10px;">
      </a>

      <!-- Right Side: Franchise Button + Hamburger Menu -->
      <div class="d-flex align-items-center flex-shrink-0">

        <!-- Franchise Button (visible on all screen sizes) -->
        <a href="franchise.php"
          class="btn btn-info text-white fw-bold me-2 franchise-btn"
          style="white-space: nowrap; font-size: 13px; padding: 6px 12px;">
          Own a Franchise Today!
        </a>

        <!-- Hamburger Menu Button -->
        <button class="menu-btn btn p-0 border-0 bg-transparent" onclick="openMenu()">
          <i class="fas fa-bars fa-lg" style="text-shadow: 2px 2px black;font-size: 35px;"></i>
        </button>

      </div>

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

      <!-- Dropdown Section -->

      <a class="open" href="contact.php" style="display: block; margin: 20px; color: white;">Contact Us</a>
    </div>
  </div>




  <!-- JS -->




  <!-- Content-->



  <!-- About -->

  <div class="container">
    <div class="row">
      <h2 class="fw-bold text-center mt-5"> Elite Kitchens in India</h2>
      <p class="text-center mt-3"> Kitchenete is globally recognized for its luxurious kitchens and superior craftsmanship. Our international success is built on excellence in technology,
        innovative design, and impeccable quality, setting new standards in modern kitchen solutions</p>
    </div>
  </div>


  <div class="container" style="margin-top: 1.5rem;" data-aos="fade-down">
    <div class="row">

      <div class="col-lg-6 col-sm-12">
        <h1 class="aboutcon">About</h1>
        <h1 class="aboutcon1">Kitchenete</h1>
        <p class="aboutpara"> Kitchenete is the modular kitchen brand of Creissant BuildPro Pvt. Ltd., Established in 1999, Creissant is a trusted name in the field of construction, interior design, windows, and doors. With over two decades of experience, we provide end-to-end solutions for all types of commercial and residential buildings </p>
        <p class="para-2">We specialise in delivering high-quality, timely, and cost-effective services by combining cutting-edge technology with a commitment to craftsmanship and customer satisfaction.
        
          At Kitchenete, we take pride in understanding our clients' needs and turning their visions into beautifully functional realities. Our collaborative design process ensures that every kitchen is tailored to suit individual preferences, lifestyle demands, and spatial dynamics.  </p>
        <a class="btn about-btn" href="aboutus.php">READ MORE</a>
      </div>

      <div class="col-lg-6 col-sm-12">
        <div class="">
          <img class=" about-img " src="images/about.jpg" alt="">
        </div>
      </div>
    </div>
  </div>


  <!-- modular Kitchen -->

  <div class="container-fluid py-5 mt-5" style="background-image: url(images/kitchenprocessbanner.jpg);">
    <div class="text-center text-white mb-5">
      <h2 class="fw-bold">Our Modular Kitchen Process – Crafted to Perfection</h2>
      <p>At Kitchenete, we follow a streamlined process to bring your dream kitchen to life—seamlessly blending aesthetics, functionality, and efficiency.</p>
    </div>
    <div class="container">
      <div class="row">
        <!-- STEP 1 -->
        <div class="col-12 col-md-6 col-lg-3" data-aos="flip-right">
          <div class="step-card">
            <div class="step-box bg-blue">
              <div class="step-title">Understanding Your Vision & Design Selection</div>
              <div style="color: white;">We start with an in-depth consultation to understand your needs, followed by selecting layouts, premium materials, and stunning finishes.</div>
            </div>
            <div class="step-img-container">
              <img src="images/kitchenprocessone.jpg" alt="Step 1" class="step-img" />
              <div class="step-number bg-blue-number">01</div>
            </div>
          </div>
        </div>

        <!-- STEP 2 -->
        <div class="col-12 col-md-6 col-lg-3" data-aos="flip-right">
          <div class="step-card">
            <div class="step-box bg-pink">
              <div class="step-title">Quotation & 3D Visualization</div>
              <div class="mt-4" style="color: white;">Receive a transparent cost estimate and preview your kitchen through realistic 3D visualization for refinements before finalization.</div>
            </div>
            <div class="step-img-container">
              <img src="images/visu.png"  alt="Step 2" class="step-img" />
              <div class="step-number bg-pink-number">02</div>
            </div>
          </div>
        </div>

        <!-- STEP 3 -->
        <div class="col-12 col-md-6 col-lg-3" data-aos="flip-right">
          <div class="step-card">
            <div class="step-box bg-blue">
              <div class="step-title">Approval & Precision Manufacturing</div>
              <div style="color: white;">Once approved, our experts craft high-quality modular units with precision and durability.</div>
            </div>
            <div class="step-img-container">
              <img src="images/sales.png" alt="Step 3" class="step-img" />
              <div class="step-number bg-blue-number">03</div>
            </div>
          </div>
        </div>

        <!-- STEP 4 -->
        <div class="col-12 col-md-6 col-lg-3" data-aos="flip-right">
          <div class="step-card">
            <div class="step-box bg-pink">
              <div class="step-title">Seamless Installation</div>
              <div class="mt-4" style="color: white;">Our team ensures a quick and hassle-free installation, transforming your kitchen effortlessly.</div>
            </div>
            <div class="step-img-container">
              <img src="images/kitchenprocessthree.jpg" alt="Step 4" class="step-img" />
              <div class="step-number bg-pink-number">04</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>






  <!-- why choose Kitchenate -->





  <!-- modular kitchen process -->

  <div class="container" style="margin-top: 5rem;">
    <div class="row">
      <div class="col-12">
        <h2 class="fw-bold text-center"> OUR KITCHEN STYLE COLLECTIONS</h2>
      </div>
      <div class="col-lg-12" style="margin-top: 3.5rem;">
        <div class="kitchen-collection">
          <div class="box-shape" data-aos="flip-up">
            <img src="images/kitchenstylesone.jpg" class="img-mod" style="display: block; border-radius: 8px;" alt="">
            <h6 style="text-align: center; margin-top: 2rem;"> L-Shaped Modular Kitchen</h6>
            <div class="kitchen-box">
              <a class="pink-box" href="#oncontact"> Book Free Consultation</a>
              <a class="blue-box" href="#oncontact"> Get Quote</a>
            </div>
          </div>
          <div class="box-shape" data-aos="flip-up">
            <img src="images/kitchenstyles.jpg" class="img-mod" style="display: block; border-radius: 8px;" alt="">
            <h6 style="text-align: center; margin-top: 2rem;"> Straight Modular Kitchen</h6>
            <div class="kitchen-box">
              <a class="pink-box" href="#oncontact"> Book Free Consultation</a>
              <a class="blue-box" href="#oncontact"> Get Quote</a>
            </div>
          </div>
          <div class="box-shape" data-aos="flip-up">
            <img src="images/kitchenstylesthree.jpg" class="img-mod" style="display: block; border-radius: 8px;" alt="">
            <h6 style="text-align: center; margin-top: 2rem;"> U or C-Shaped Modular Kitchen</h6>
            <div class="kitchen-box">
              <a class="pink-box" href="#oncontact"> Book Free Consultation</a>
              <a class="blue-box" href="#oncontact"> Get Quote</a>
            </div>
          </div>
          <div class="box-shape" data-aos="flip-up">
            <img src="images/kitchenstylestwo.jpg" class="img-mod" style="display: block; border-radius: 8px;" alt="">
            <h6 style="text-align: center; margin-top: 2rem;"> Parallel Modular Kitchen</h6>
            <div class="kitchen-box">
              <a class="pink-box" href="#oncontact"> Book Free Consultation</a>
              <a class="blue-box" href="#oncontact"> Get Quote</a>
            </div>
          </div>
          <div class="box-shape" data-aos="flip-up">
            <img src="images/kitchenstylesfive.jpg" class="img-mod" style="display: block; border-radius: 8px;" alt="">
            <h6 style="text-align: center; margin-top: 2rem;"> Island Modular Kitchen</h6>
            <div class="kitchen-box">
              <a class="pink-box" href="#oncontact"> Book Free Consultation</a>
              <a class="blue-box" href="#oncontact"> Get Quote</a>
            </div>
          </div>
          <div class="box-shape" data-aos="flip-up">
            <img src="images/kitchenstylesfour.jpg" class="img-mod" style="display: block; border-radius: 8px;" alt="">
            <h6 style="text-align: center; margin-top: 2rem;"> Peninsula Modular Kitchen</h6>
            <div class="kitchen-box">
              <a class="pink-box" href="#oncontact"> Book Free Consultation</a>
              <a class="blue-box" href="#oncontact"> Get Quote</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>


  <!-- Kitchen style -->


  <div class="container-fluid" style="background-image: url(images/discoverbanner.jpg);object-fit: fill;">
    <div class="row">
      <div class="col-12">
        <div class="container">
          <h3 style="color: white; margin-top: 3rem;">DISCOVER YOUR DREAM KITCHEN</h3>
        </div>
      </div>
      <div class="col-12">
        <div class="container">
          <div style="display: flex;flex-flow: row wrap;margin-top: 3rem; justify-content: space-around;">
            <div data-aos="flip-right" style="height: 350px;border:0px #37b3de solid; background-color: #37b3de; color: white;margin-bottom: 3rem;">
              <img src="images/discover.jpg" height="250px" width="300px" alt="">
              <h6 class="fw-bold" style="margin-top: 2rem; text-align: center;"> Minimalist</h6>
              <p style="text-align: center;font-size: 14px;"> Simple, elegant, and clutter-free</p>
            </div>
            <div data-aos="flip-right" style="height: 350px;border:0px #37b3de solid; background-color: #37b3de; color: white;margin-bottom: 3rem;">
              <img src="images/discoverone.jpg" height="250px" width="300px" alt="">
              <h6 class="fw-bold" style="margin-top: 2rem; text-align: center;"> Contemporary</h6>
              <p style="text-align: center;font-size: 14px;"> A blend of modern & classic styles</p>
            </div>
            <div data-aos="flip-right" style="height: 350px;border:0px #37b3de solid; background-color: #37b3de; color: white;margin-bottom: 3rem;">
              <img src="images/discovertwo.jpg" height="250px" width="300px" alt="">
              <h6 class="fw-bold" style="margin-top: 2rem; text-align: center;"> Modern</h6>
              <p style="text-align: center;font-size: 14px;"> Sleek, high-tech, and futuristic</p>
            </div>
            <div data-aos="flip-right" style="height: 350px;border:0px #37b3de solid; background-color: #37b3de; color: white;margin-bottom: 3rem;">
              <img src="images/discoverthree.jpg" height="250px" width="300px" alt="">
              <h6 class="fw-bold" style="margin-top: 2rem; text-align: center;"> Classic</h6>
              <p style="text-align: center;font-size: 14px;"> Timeless craftsmanship</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>



  <!-- explore kitchen finishes -->

  <div class="container mt-4">
    <div class="scroll-wrapper">
      <div class="explore-box">Explore Kitchen Materials & Finishes
        <div class="arrow">&#10145;</div>
      </div>

      <div class="scroll-container" id="scrollContainer">

        <div class="scroll-item"><img src="images/soft.png" alt="Matte Finish Laminates">
          <div class="label"> Soft-close Hinges & Hardware</div>
        </div>
        <div class="scroll-item"><img src="images/red.png" alt="Glossy Acrylic Finishes">
          <div class="label">Glossy Acrylic Finishes</div>
        </div>
        <div class="scroll-item"><img src="images/qut.png" alt="Quartz Stone Tiles">
          <div class="label"> Quartz & Granite Countertops</div>
        </div>
        <div class="scroll-item"><img src="images/kitchenmaterialsthree.jpg" alt="Quartz Stone Tiles">
          <div class="label">PU Polished Cabinetry</div>
        </div>
        <div class="scroll-item"><img src="images/emtwo.jpg" alt="Quartz Stone Tiles">
          <div class="label">PU Painted Cabinetry</div>
        </div>
      </div>
      <button class="btn-scroll btn-right" onclick="scrollRight()">&#9654;</button>
    </div>
  </div>




  <!--  SMART STORAGE -->

  <div class="container py-5">
    <h2 class="text-center fw-bold mb-4">Support We Offer</h2>

    <div id="supportCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <!-- First Slide -->
        <div class="carousel-item active" style="margin-bottom: 2rem;">
          <div class="row">
            <div class="col-md-3 support-card">
              <img src="images/smartstorage.jpg" alt="Setup">
              <h5 class="fw-bold mt-3 smart-text"> pantry unit</h5>
            </div>
            <div class="col-md-3 support-card">
              <img src="images/tandemdrawer.jpg" alt="Training">
              <h5 class="fw-bold mt-3 smart-text"> Tandem drawers</h5>

            </div>
            <div class="col-md-3 support-card">
              <img src="images/pullots.png" alt="Design Center">
              <h5 class="fw-bold mt-3 smart-text">Pullouts</h5>

            </div>
            <div class="col-md-3 support-card">
              <img src="images/caroselunit.png" alt="Design Center">
              <h5 class="fw-bold mt-3 smart-text"> Corner Carousel Units</h5>

            </div>
          </div>
        </div>

        <!-- Second Slide -->
        <div class="carousel-item" style="margin-bottom: 2rem;">
          <div class="row">
            <div class="col-md-3 support-card">
              <img src="images/magic.png" alt="Training">
              <h5 class="fw-bold mt-3 smart-text">Magic Corner</h5>

            </div>
            <div class="col-md-3 support-card">
              <img src="images/liftcupboard.jpg" alt="Design Center">
              <h5 class="fw-bold mt-3 smart-text"> Lift-Up Overhead Cabinets</h5>

            </div>
            <div class="col-md-3 support-card">
              <img src="images/wick.png" alt="Marketing">
              <h5 class="fw-bold mt-3 smart-text"> Wicker Basket</h5>

            </div>
            <div class="col-md-3 support-card">
              <img src="images/wardrobebask.png" alt="Marketing">
              <h5 class="fw-bold mt-3 smart-text"> Wardrobe Basket</h5>

            </div>
          </div>
        </div>

        <!-- Third Slide -->


        <div class="carousel-item" style="margin-bottom: 2rem;">
          <div class="row">
            <div class="col-md-3 support-card">
              <img src="images/caroselunit.png" alt="Design Center">
              <h5 class="fw-bold mt-3 smart-text"> Corner Carousel Units</h5>

            </div>
            <div class="col-md-3 support-card">
              <img src="images/wire.png" alt="Training">
              <h5 class="fw-bold mt-3 smart-text">Wire Basket</h5>

            </div>
            <div class="col-md-3 support-card">
              <img src="images/spring.png" alt="Logistics">
              <h5 class="fw-bold mt-3 smart-text"> Swing corner</h5>

            </div>
            <div class="col-md-3 support-card">
              <img src="images/lift.png" alt="Logistics">
              <h5 class="fw-bold mt-3 smart-text"> Wardrobe Lift Mechanism</h5>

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

      </div>
    </div>
  </div>

  <!-- modular kitchen -->


  <div class="container-fluid mt-5" style="background-image: url(images/kitchensolutionsbanner.jpg); padding: 70px;color: white;object-fit: fill;">
    <div class="slider-container row">
      <!-- Image Slider -->
      <div class="col-md-7">
        <div class="image-slider">
          <img src="images/kitchensolution.jpg" width="550px" height="500px" class="slider active">
          <img src="images/kitchensolutiontwo.jpg" width="550px" height="500px" class="slider">
          <img src="images/kitchensolutionone.jpg" width="550px" height="500px" class="slider">
          <img src="images/modularone.jpg" width="550px" height="500px" class="slider">

          <img src="images/kitchenroof.jpg" width="100%" class="slider">
          <img src="images/lameleven.jpg" width="550px" height="500px" class="slider">
          <img src="images/lameight.jpg" width="550px" height="500px" class="slider">
          <img src="images/lamfive.jpg" width="550px" height="500px" class="slider">
          <img src="images/discoverthree.jpg" width="550px" height="500px" class="slider">
          <img src="images/lamthree.jpg" width="550px" height="500px" class="slider">
          <img src="images/homebantwo.jpg" width="550px" height="500px" class="slider">
          <img src="images/galbannerthree.jpg" width="550px" height="500px" class="slider">
          <img src="images/galbannertwo.jpg" width="550px" height="500px" class="slider">
          <img src="images/image.jpg" width="550px" height="500px" class="slider">
          <img src="images/kitchenbannerthree.jpg" width="550px" height="500px" class="slider">
          <img src="images/galbannerone.jpg" width="550px" height="500px" class="slider">
          <img src="images/accten.jpg" width="550px" height="500px" class="slider">
          <img src="images/carocelone.jpg" width="550px" height="500px" class="slider">
          <img src="images/lamtwo.jpg" width="550px" height="500px" class="slider">
          <img src="images/lamtwel.jpg" width="550px" height="500px" class="slider">
          <button class="prev" onclick="changeSlide(-1)">← Previous</button>
          <button class="next" onclick="changeSlide(1)">Next →</button>
        </div>
      </div>

      <!-- Description -->
      <div class="col-md-5 text-section " style="margin-left: 5;">
        <h2 class="mod-top" style="margin-top: rem;font-size: 35px;">Modular Kitchen Solutions</h2>
        <p style="max-width: 470px;">Explore our stunning range of customizable, smart kitchen designs that blend style, efficiency, and innovation.</p>

        <div class="icon-container">
          <div>
            <i class="fas fa-tools fs-1"></i>
            <p class="mod-para">Easy to Assemble</p>
          </div>
          <div style="border-right: solid;height:80px; padding-right: 20px;border-left:solid;padding-left: 20px;">
            <i class="fas fa-wrench fs-1"></i>
            <p class="mod-para">DIY Friendly</p>
          </div>
          <div>
            <i class="fas fa-truck fs-1"></i>
            <p class="mod-para">Ready in just 10 Days</p>
          </div>
        </div>

        <button class="btn-quote fw-bold"><a style="color: white; text-decoration: none;" href="#oncontact">GET QUOTE</a></button>
      </div>
    </div>
  </div>




  <!-- made in india -->

  <section class="made-in-india-section ">
    <div class="made-in-india-overlay"></div>
    <div class="container-fluid made-in-india-content">
      <div class="row align-items-center">
        <!-- Left Content -->
        <div class="col-lg-6 text-center text-lg-start">

          <div class="made-in-india-title d-flex align-items-center mb-3 " style="justify-content: center;">
            <img src="images/madeinindia.jpg" alt="Made in India">
            <div class="ms-3">
              <div style="margin-top: 10px;font-size: 20px;" class="fw-bold">Made in</div>
              <h2 style="font-size: 60px;margin-top: 10px; font-weight: 400;">INDIA</h2>
            </div>
          </div>
          <p class="mb-2 text-center mt-5">Experience The Kitchenete Collection—Where Style Meets Functionality. With Eight Exquisite Door Styles And Nine Stunning Finishes, Our Modular Kitchens Redefine Elegance.</p>
          <p class="mb-4 text-center mt-4">Proudly Crafted In India, We Deliver Precision, Quality, And Innovation Without Compromise!</p>
          <!-- Feature Section -->
          <div class="row justify-content-center justify-content-lg-start align-items-center mb-4 mt-5" style="margin-left: 7rem;">
            <div class="col-12 col-md-5">
              <i class="bi bi-map-fill feature-icon"></i>
              <h6 class="fw-bold mb-0 text-center mad-para">Customizable Designs to suit every space</h6>
            </div>
            <div class="col-md-1 d-none d-md-block">
              <div class="vr-custom"></div>
            </div>
            <div class="col-12 col-md-4">
              <i class="bi bi-door-open-fill feature-icon"></i>
              <h6 class="fw-bold mb-0 text-center mad-para">Installation in</h6>
              <p class="mb-0 text-center mad-para">10 days</p>
            </div>
          </div>
          <!-- Buttons -->
          <div class="text-center mt-3">
            <div class="d-flex flex-column flex-sm-row justify-content-center align-items-center gap-3">
              <a href="contact.php" class="btn btn-pink px-4 py-2">Explore Now</a>
              <a href="contact.php" class="btn btn-white px-4 py-2 text-dark">Get A Free Consultation</a>
            </div>
          </div>
        </div>


        <!-- Right Image -->
        <div class="col-lg-6 mt-4 mt-lg-0">
          <img src="images/madeinindias.jpg" class="img-fluid rounded shadow" alt="Kitchen Image">
        </div>
      </div>
    </div>
  </section>

  <!-- Modal -->
  <!-- Modal -->
  <div class="modal fade" id="kitchenModal" tabindex="-1" aria-labelledby="kitchenModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">

        <!-- Modal Header with Close Button -->
        <div class="modal-header border-0 p-2" style="padding-top: 0.5rem !important;">

          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <!-- Modal Body -->
        <div class="modal-body p-0 ">
          <div class="container-fluid kitchens-form">
            <div class="row">
              <div class="col-md-6 p-0">
                <img src="images/formhome.jpg" alt="Kitchen Image" class="img-fluid" style="height: 100%; width: 100%; object-fit: cover;">
              </div>
              <div class="col-md-6 form-container p-4">
                <h2>Let's Build Your Dream Kitchen Together!</h2>
                <p>Book a free consultation and get expert guidance today.</p>
               <form id="contactform1" action="config/post.php" style="margin-top: 3rem;" method="post">
          <div class="mb-1 d-flex justify-content-center">
            <input type="text" id="full_name1" class="form-control" name="fullname" placeholder="Full Name *" required style="width: 300px;">
          </div>
          <div class="mb-1 d-flex justify-content-center">
            <input type="tel" id="mobile1" class="form-control" name="mobile" placeholder="Mobile Number *" required style="width: 300px;">
          </div>
          <div class="mb-1 d-flex justify-content-center">
            <textarea type="text" id="address1" class="form-control" name="address" placeholder="Address *" rows="5" required style="width: 300px;"></textarea>
          </div>
          <div class="mb-1 d-flex justify-content-center">
            <select id="service1" class="form-select fn" name="service" required>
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
        </div>

      </div>
    </div>
  </div>




  <!-- form kitchenate -->

  <div class="container kitchen-form " id="oncontact">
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
            <select id="service1" class="form-select fn" name="service" required >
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
  <!-- Bottom Text -->




  
  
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

    function scrollLeft() {
      document.getElementById('scrollContainer').scrollBy({
        left: -320,
        behavior: 'smooth'
      });
    }

    function scrollRight() {
      document.getElementById('scrollContainer').scrollBy({
        left: 320,
        behavior: 'smooth'
      });
    }

    let currentIndex = 0;
    const slides = document.querySelectorAll(".slider");

    function changeSlide(step) {
      slides[currentIndex].classList.remove("active");
      currentIndex = (currentIndex + step + slides.length) % slides.length;
      slides[currentIndex].classList.add("active");
    }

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

  <script>
    function showPopup() {
      document.getElementById("popupForm").style.display = "flex";
    }

    function closePopup() {
      document.getElementById("popupForm").style.display = "none";
    }
  </script>
  <script>
    function openMenu() {
      document.getElementById("overlayMenu").style.display = "block";
    }

    function closeMenu() {
      document.getElementById("overlayMenu").style.display = "none";
    }
  </script>
  
  <!-- AOS JS -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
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

  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    window.addEventListener('load', function() {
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

  <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@3/dist/email.min.js"></script>
  <!-- <script>
    // Initialize EmailJS once
    emailjs.init("Js1PeDZgWTE7Ck-J3");

    // Form 1 handler
    document.getElementById("contactform1").addEventListener("submit", function(e) {
      e.preventDefault();

      const templateParams = {
        full_name: document.getElementById("full_name1").value,
        mobile: document.getElementById("mobile1").value,
        address: document.getElementById("address1").value,
        service: document.getElementById("service1").value,
      };

      emailjs.send("service_vhvdwam", "template_7ig5mwq", templateParams)
        .then(function(response) {
          alert("“Thank you for contacting us. We’ll get back to you shortly.”");
          document.getElementById("contactform1").reset();
        }, function(error) {
          alert("Failed to send email: " + JSON.stringify(error));
        });
    });



    // Form 2 handler
    document.getElementById("contactform2").addEventListener("submit", function(e) {
      e.preventDefault();
      console.log("Form 2 submitted"); // DEBUG

      const templateParams = {
        full_name: document.getElementById("full_name2").value,
        mobile: document.getElementById("mobile2").value,
        address: document.getElementById("address2").value,
        service: document.getElementById("service2").value,
      };

      console.log(templateParams); // DEBUG

      emailjs.send("service_vhvdwam", "template_7ig5mwq", templateParams)
        .then(function(response) {
          alert("Thank you for contacting us. We’ll get back to you shortly.");
          document.getElementById("contactform2").reset();
        }, function(error) {
          alert("Failed to send email: " + JSON.stringify(error));
        });
    });
  </script>  -->
  <script>
    window.addEventListener('load', function() {
      setTimeout(function() {
        var myModal = new bootstrap.Modal(document.getElementById('kitchenModal'));
        myModal.show();
      }, 7000); // 7000 milliseconds = 7 seconds
    });
  </script>



</body>

</html>