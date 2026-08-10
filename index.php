<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Updated Tags -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/owl.carousel@2.3.4/dist/assets/owl.carousel.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/owl.carousel@2.3.4/dist/assets/owl.theme.default.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">
  <!-- Basic Meta Tags -->
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="robots" content="index, follow">
  <meta name="language" content="English">

  <!-- SEO Description -->
  <meta name="description"
    content="Northern University, Nowshera – Accredited institution offering top-ranked degree programs in Computer Science, Business, and Social Sciences.">

  <!-- SEO Keywords (optional) -->
  <meta name="keywords"
    content="Northern University, Northern University, Nowshera, NU Pakistan, NU Admissions 2025, Computer Science University Pakistan, Top University KPK">

  <!-- Title Tag -->
  <title>Welcome to Northern University | NU</title>

  <!-- Open Graph Meta Tags (Social Sharing: Facebook, LinkedIn, WhatsApp) -->
  <meta property="og:site_name" content="Northern University">
  <meta property="og:title" content="Northern University, Nowshera">
  <meta property="og:description"
    content="Explore top-rated programs in CS, and Business. Apply now to Northern University, Nowshera for 2025 intake.">
  <meta property="og:image" content="https://www.northern.edu.pk/assets/img/all-img/logo.webp">
  <meta property="og:url" content="https://www.northern.edu.pk/">
  <meta property="og:type" content="website">


  <!--<link rel=icon href="assets/img/about/Whitelogo.png" sizes="30x30" type="image/png">-->
  <link rel="icon" href="/assets/img/about/Whitelogo.webp" type="image/png" sizes="30x30">
  <link rel="shortcut icon" href="Favicon.ico" type="image/x-icon">
  <link rel="canonical" href="https://northern.edu.pk" />
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-DM0WFBF03L"></script>
  <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
      dataLayer.push(arguments);
    }
    gtag('js', new Date());

    gtag('config', 'G-DM0WFBF03L');
  </script>


  <link rel="stylesheet" href="assets/css/animate.min.css">
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/facultystyle.css">
  <link rel="stylesheet" href="assets/css/flowchart.min.css">
  <link rel="stylesheet" href="assets/css/fontawesome.min.css">
  <link rel="stylesheet" href="assets/css/magnific.min.css">
  <link rel="stylesheet" href="assets/css/nice-select.min.css">
  <link rel="stylesheet" href="assets/css/owl.min.css">
  <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
  <link rel="stylesheet" href="assets/css/rtl-style.min.css">
  <link rel="stylesheet" href="assets/css/slick.min.css">
  <link rel="stylesheet" href="assets/css/style1.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
  <link rel="stylesheet" href="assets/css/inpage-style.css">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

  <!-- Societies CSS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

  <style>
    .ct-bg-1,
    .ct-bg-2,
    .ct-bg-3 {
      min-height: 360px;
      border-radius: 16px;
      background-size: cover;
      background-position: center;
      width: 100%;
    }

    .ct-bg-1 {
      background-image: url('/images/about/ug.jpg');
    }

    .ct-bg-2 {
      background-image: url('/images/about/ms.jpg');
    }

    .ct-bg-3 {
      background-image: url('/images/about/phd.jpg');
    }

    /* Slide inner layout */
    .content-items {
      display: flex;
      gap: 24px;
      align-items: center;
    }

    .content {
      max-width: 680px;
    }

    @media (max-width: 991px) {
      .content-items {
        flex-direction: column;
      }

      .content {
        max-width: 100% !important;
        margin-right: 0 !important;
      }

      .about-us-area-2 .content-items .content {
        top: 48% !important;
      }
    }

    .about-us-area-2 .content-items .content {
      max-width: 570px;
      padding: 50px 50px;
      background-color: #f2f8f1;
      position: absolute;
      content: "";
      top: 40%;
      right: 0%;
      border-radius: 5px;
    }

    /* Heading fixed height */
    .about-us-area-2 .content-items .content h2 {
      min-height: 60px;
      /* IDHAR ADD KAREIN */
      display: flex;
      /* IDHAR ADD KAREIN */
      align-items: center;
      /* IDHAR ADD KAREIN */
      margin-bottom: 15px;
      /* IDHAR ADD KAREIN */
    }

    /* Paragraph ko scrollable banane ke liye - FIXED VERSION */
    .about-us-area-2 .content-items .content p {
      flex: 1;
      /* Bachi hui space le lega */
      overflow-y: auto;
      /* Scroll enable */
      padding-right: 47px;
      /* Scrollbar ke liye space */
      max-height: 180px;
      /* Maximum height add karein scrolling ke liye */
    }


    /* Scrollbar styling */
    .about-us-area-2 .content-items .content p::-webkit-scrollbar {
      width: 4px;
    }

    .about-us-area-2 .content-items .content p::-webkit-scrollbar-thumb {
      background: #3e4095;
      border-radius: 2px;
    }

    /* Sirf mobile view ke liye paragraph scrollable */
    @media (max-width: 767px) {
      .about-us-area-2 .content-items .content p {
        max-height: 120px;
        /* Fixed height */
        overflow-y: auto;
        /* Scroll enable */
        padding-right: 5px;
        /* Scrollbar ke liye space */
      }

      /* Scrollbar styling */
      .about-us-area-2 .content-items .content p::-webkit-scrollbar {
        width: 4px;
      }

      .about-us-area-2 .content-items .content p::-webkit-scrollbar-thumb {
        background: #3e4095;
        border-radius: 2px;
      }
    }

    @media (max-width: 991px) {
      .content-items {
        flex-direction: column;
      }

      .content {
        max-width: 100% !important;
        margin-right: 0 !important;
      }

      .about-us-area-2 .content-items .content {
        top: 48% !important;
        min-height: 340px !important;
        /* IDHAR ADD KAREIN */
      }

      .about-us-area-2 .content-items .content h2 {
        min-height: 50px !important;
        /* IDHAR ADD KAREIN */
      }

      .about-us-area-2 .content-items .content p {
        max-height: 160px;
        /* Mobile pe thori kam height */
      }
    }

    /* iPhone SE - sirf positioning fix, baki styling intact */
    @media (max-width: 376px) {
      .about-us-area-2 .content-items .content {
        right: 5px !important;
        /* Positioning only */
        top: 32% !important;
        /* Positioning only */
        /* Padding, width, height wapas rahe */
        padding: 30px 25px !important;
        /* Padding wapas */
        min-height: 280px !important;
        /* Height wapas */
        width: calc(100% - 10px) !important;
        /* Width with padding */
      }

      /* Paragraph styling intact rahe */
      .about-us-area-2 .content-items .content p {
        max-height: 130px !important;
        /* Scrolling height */
        overflow-y: auto !important;
        /* Scroll intact */
        padding-right: 5px !important;
        /* Scrollbar space */
      }

      .about-us-area-2 .content-items .content {
        left: 35px !important;
        /* right side */
        top: 33% !important;
        /* Upar */
        /* Baki sab properties hata do yahan se */
      }
    }

    /* iPhone 12 Pro Max */
    @media (min-width: 377px) and (max-width: 428px) {
      .about-us-area-2 .content-items .content {
        right: -1px !important;
        /* More left shift */
        top: 40% !important;
        /* More up */
        max-width: 500px !important;
        /* Card width kam */
        width: calc(100% - 50px) !important;
        /* Narrower card */
        padding: 40px 35px !important;
        /* Adjusted padding */
      }
    }

    .about-us-area-2 .content-items .image {
      height: 200px !important;
      /* Image height */
    }

    /* Samsung Galaxy S8+ */
    @media (min-width: 360px) and (max-width: 376px) {
      .about-us-area-2 .content-items .content {
        width: 90% !important;
        /* Card width 90% */

      }
    }

    /* iPad Mini */
    @media (min-width: 768px) and (max-width: 1024px) {

      /* Background image size increase */
      .about-us-area-2 .content-items .image {
        min-height: 300px !important;
        /* Increased height */
        margin-left: -21 px;
      }

      /* Card width decrease and right side positioning */
      .about-us-area-2 .content-items .content {
        width: 70% !important;
        /* Width kam */
        right: -23px !important;
        /* Right side */


      }
    }

    /* iPad Pro */
    @media (min-width: 1024px) and (max-width: 1200px) {

      /* Background image */
      .about-us-area-2 .content-items .image {
        width: 70% !important;
        /* Full width */
        min-height: 380px !important;
      }

      /* Card - background ke 70% width */
      .about-us-area-2 .content-items .content {
        width: 70% !important;
        /* Background width ka 70% */
        min-height: 380px !important;


      }

      /* Paragraph scrolling fix */
      .about-us-area-2 .content-items .content p {
        height: 180px !important;
        /* Fixed height */
        overflow-y: scroll !important;
        /* Force scroll */
        display: block !important;
        padding-right: 10px !important;
      }
    }

    /* iPad Pro - carousel arrows fix */
    @media (min-width: 1024px) and (max-width: 1200px) {
      .about-content-courser .owl-nav .owl-prev {
        left: 30% !important;
        /* Left arrow positioning */
        right: auto !important;
        display: block !important;
        visibility: visible !important;
      }

      .about-content-courser .owl-nav .owl-next {
        right: 30% !important;
        /* Right arrow positioning */
        left: auto !important;
      }
    }

    @media (min-width: 1201px) and (max-width: 1280px) {

      /* Swap positions */
      .about-content-courser .owl-nav .owl-prev {
        right: 32% !important;
        /* Right side (previously left) */
        left: auto !important;
      }

      .about-content-courser .owl-nav .owl-next {
        left: 32% !important;
        /* Left side (previously right) */
        right: auto !important;
      }
    }

    /* --------------------------------- */

    .title-h1 {
      font-size: 36px;
      text-align: center;
      margin-top: -70px;
      font-weight: bold;
      line-height: 1.2;
      margin-bottom: 0.67em;
      color: #3e4095;
    }

    .article {
      font-size: 4vw !important;
      color: #3e4095 !important;
    }

    .faculty-img {
      height: 280px;
      object-fit: cover;
    }

    .btn:after {
      content: "";
      background: #3e4095;
      position: absolute;
      -webkit-transition: all 0.3s ease-in;
      transition: all 0.3s ease-in;
      z-index: -1;
      height: 100%;
      left: -35%;
      top: 0;
      -webkit-transform: skew(30deg);
      transform: skew(30deg);
      -webkit-transition-duration: 0.6s;
      transition-duration: 0.6s;
      -webkit-transform-origin: top left;
      transform-origin: top left;
      width: 0;
    }

    .custom-class {
      font-size: 36px;
      text-align: center;
      margin-top: -50px;
      color: #3e4095;
    }

    /* Small screens */

    @media (min-width: 768px) and (max-width: 991px) {
      .fixed-navbar {
        border-bottom: 2px solid #3e4095;
        position: fixed;
        top: 0;
        left: 0;
        background-color: white;
        padding: 10px 20px;
        z-index: 1000;
        margin-top: -30px;
        margin-left: -30px;
        width: 115% !important;
      }

      .media-body {
        margin-top: 30px;
      }

      .my-image {
        margin-top: 150px !important;
      }

      .my-image img {
        height: 500px !important;
      }
    }

    @media (max-width: 480px) {
      .media-body {
        margin-top: 30px;
      }

      .my-image {
        margin-top: 50px;
      }

      #news {
        font-size: 30px !important;
        margin-bottom: 30px !important;
      }

      #about {
        font-size: 30px !important;
      }

      .about-para {
        font-size: 16px !important;
      }

      #join {
        font-size: 16px !important;
        margin-left: 15px;
      }

      #exception {
        font-size: 24px !important;
        text-align: center !important;
      }

      #exception-list {
        text-align: justify !important;
      }

      #sports-img {
        width: 380px !important;
      }

      #border-radius-10 {
        border-radius: 10px;
        height: 450px !important;
      }
    }

    @media (max-width: 400px) {
      .media-body {
        margin-top: 50px;
      }
    }

    @media (max-width: 448px) {
      .apply-now-btn {
        font-size: 16px !important;
        padding: 25px 40px !important;
        margin-right: 105px !important;
        margin-top: 30px !important;
      }
    }

    @media (max-width: 400px) {
      .apply-now-btn {
        font-size: 16px !important;
        padding: 25px 40px !important;
        margin-right: 90px !important;
        margin-top: 30px !important;
      }

      #border-radius-10 {
        border-radius: 10px;
        height: 470px !important;
      }
    }

    @media (max-width: 380px) {
      .apply-now-btn {
        font-size: 16px !important;
        padding: 25px 40px !important;
        margin-right: 80px !important;
        margin-top: 30px !important;
      }
    }

    /* Larger screens */
    @media (min-width: 600px) {
      .article {
        color: #3e4095;
        font-size: 20px !important;
      }
    }

    @media (min-width: 768px) {
      .article {
        color: #3e4095 !important;
        font-size: 22px !important;
      }
    }

    @media (min-width: 1024px) {
      .article {
        color: #3e4095 !important;
        font-size: 24px !important;
      }
    }

    @keyframes float {
      0% {
        transform: translateY(0);
      }

      50% {
        transform: translateY(-10px);
      }

      100% {
        transform: translateY(0);
      }
    }

    .whatsapp-icon {
      position: fixed;
      right: 20px;
      bottom: 20px;
      border-radius: 50%;
      padding: 10px;
      z-index: 1000;
      transition: transform 0.3s ease, background-color 0.3s ease;
      animation: float 3s ease-in-out infinite;
    }

    .whatsapp-icon img {
      width: 60px;
      height: auto;
      transition: transform 0.3s ease;
    }

    .whatsapp-icon:hover {
      transform: scale(1.2);
    }

    .whatsapp-icon:hover img {
      transform: scale(1.2);
    }

    @media (max-width: 768px) {
      .title {
        font-size: 22px !important;
      }

      .bg-yellow {
        margin-top: -50px !important;
      }
    }

    .responsive-img {
      height: 350px;
      width: 230px;
    }

    @media (max-width: 768px) {
      .responsive-img {
        height: 280px;
        width: 184px;
      }
    }

    @media (max-width: 480px) {
      .responsive-img {
        height: 200px;
        width: 131px;
      }
    }

    @media (max-width: 576px) {
      .responsive-div h4 {
        font-size: 1rem;
      }

      .responsive-div ul {
        margin: 0.5rem 0;
        padding: 0.5rem 0;
      }

      .responsive-div ul li {
        margin-bottom: 0.25rem;
      }
    }

    @media (min-width: 577px) and (max-width: 768px) {
      .responsive-div h4 {
        font-size: 1.1rem;
      }

      .responsive-div ul {
        margin: 1rem 0;
        padding: 1rem 0;
      }

      .responsive-div ul li {
        margin-bottom: 0.5rem;
      }
    }

    .white-icon {
      color: white;
    }

    .enhanced-logo img {
      width: 150px;
      height: auto;
    }

    .apply-now-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 10px 20px;
      font-size: 16px;
      white-space: nowrap;
      min-width: 120px;
      height: 40px;
      line-height: 1;
    }

    .banner-area {
      background-image: url('./assets/img/banner-2/artboard4.webp');
      margin-top: 70px;
    }

    .content-items {
      font-size: 30px;
      color: #3e4095;
    }

    .contact {
      background-color: #fff;
      color: #3e4095;
      height: 55px;
      line-height: 55px;
      padding: 18px 30px;
      border-radius: 5px;
      font-weight: 500;
      margin-top: -40px;
    }

    .content-items p {
      text-align: justify;
    }

    .container2 {
      margin-top: -50px !important;
    }

    .container2 h1 {
      font-size: 36px;
      text-align: center;
      margin-top: -50px;
    }

    .container2 h4 {
      color: #ffff;
      font-size: 1.7rem;
    }

    @media (max-width: 768px) {
      .apply-now-btn {
        font-size: 16px !important;
        padding: 25px 40px !important;
        margin-right: 105px !important;
        margin-top: 50px !important;
      }
    }

    @media (max-width: 768px) {
      .footer-area {
        border: none !important;
        padding-left: 10px !important;
        padding-right: 10px !important;
      }

      .custom-container-footer {
        border: none !important;
        padding-left: 10px !important;
        padding-right: 10px !important;
      }

      .widget_about .details {
        text-align: center !important;
      }

      .widget_nav_menu {
        text-align: center !important;
      }

      .widget_contact {
        text-align: center !important;
      }
    }

    @media (max-width: 448px) {
      .fixed-navbar {
        border-bottom: 2px solid #3e4095;
        position: fixed;
        top: 0;
        left: 0;
        background-color: white;
        padding: 10px 20px;
        z-index: 1000;
        margin-top: -30px;
        margin-left: -30px;
        width: 115% !important;
      }

      .contact {
        background-color: #fff;
        color: #3e4095;
        height: 55px;
        line-height: 55px;
        padding: 18px 30px;
        border-radius: 5px;
        font-weight: 500;
        margin-top: -40px;
        margin-left: 15px;
      }
    }

    .fixed-navbar {
      border-bottom: 2px solid #3e4095;
      position: fixed;
      top: 0;
      left: 0;
      background-color: white;
      padding: 10px 20px;
      z-index: 1000;
      margin-top: -30px;
      width: 109%;
    }

    .preloader {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 9999;
    }

    .preloader .loader {
      border: 6px solid #f3f3f3;
      border-top: 6px solid #3e4095;
      border-radius: 50%;
      width: 50px;
      height: 50px;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      0% {
        transform: rotate(0deg);
      }

      100% {
        transform: rotate(360deg);
      }
    }

    @media only screen and (max-width: 767px) {
      .about-para {
        font-size: 14px;
        width: 700px;
      }

      iframe {
        height: 150px;
      }
    }

    @media only screen and (min-width: 768px) and (max-width: 991px) {
      .about-para {
        width: 990px;
      }
    }

    @media only screen and (min-width: 992px) and (max-width: 1199px) {
      .about-para {
        width: 990px;
      }
    }

    @media only screen and (min-width: 1200px) and (max-width: 1399px) {
      .about-para {
        width: 990px;
      }
    }

    @media only screen and (min-width: 1400px) and (max-width: 1599px) {
      .about-para {
        width: 1050px;
      }
    }

    /* Societies Section Styles - Integrated from Student Affairs page */
    :root {
      --primary-color: #3e4095;
      --primary-dark: #2d2f6b;
      --primary-light: #5558b8;
      --secondary-color: #00c853;
      --text-dark: #2c3e50;
      --text-light: #6c757d;
      --bg-light: #f8f9fa;
      --white: #ffffff;
      --shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
      --shadow-hover: 0 15px 50px rgba(0, 0, 0, 0.15);
      --gradient: linear-gradient(135deg, #3e4095 0%, #5558b8 100%);
    }

    /* Society Cards Grid */
    .societies-grid-home {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
      margin-top: 50px;
    }

    .society-card-home {
      background: var(--white);
      border-radius: 20px;
      overflow: hidden;
      box-shadow: var(--shadow);
      transition: all 0.4s ease;
      cursor: pointer;
      position: relative;
      padding: 20px;
      border: 2px solid #f0f0f0;
    }

    .society-card-home::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 5px;
      background: var(--gradient);
      transform: scaleX(0);
      transition: transform 0.4s ease;
    }

    .society-card-home:hover {
      transform: translateY(-10px);
      box-shadow: var(--shadow-hover);
      border-color: var(--primary-color);
    }

    .society-card-home:hover::before {
      transform: scaleX(1);
    }

    .society-card-icon-home {
      height: 120px;
      background: var(--gradient);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 3rem;
      color: var(--white);
      position: relative;
      overflow: hidden;
      border-radius: 15px;
      margin-bottom: 20px;
      padding-top: 94px;
    }

    @media (max-width: 768px) {
      .society-card-icon-home {
        height: 90px;
        font-size: 2rem;
        border-radius: 10px;
        margin-bottom: 12px;
        padding-top: 53px;
      }
    }

    .society-card-icon-home::after {
      content: '';
      position: absolute;
      top: -50%;
      right: -50%;
      width: 200%;
      height: 200%;
      background: rgba(255, 255, 255, 0.1);
      transform: rotate(45deg);
      transition: all 0.5s ease;
    }

    .society-card-home:hover .society-card-icon-home::after {
      right: -100%;
    }

    .society-card-content-home {
      padding: 15px;
    }

    .society-card-title-home {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--primary-color);
      margin-bottom: 15px;
      font-family: 'Playfair Display', serif;
      text-align: center;
    }

    .society-card-description-home {
      color: var(--text-light);
      font-size: 0.95rem;
      line-height: 1.7;
      margin-bottom: 20px;
      text-align: center;
    }

    .society-card-link-home {
      color: var(--primary-color);
      font-weight: 600;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      transition: gap 0.3s ease;
      width: 100%;
      padding: 10px;
      border: 2px solid var(--primary-color);
      border-radius: 8px;
      margin-top: 10px;
    }

    .society-card-link-home:hover {
      gap: 15px;
      background: var(--gradient);
      color: white;
    }

    /* Modal Styles for Home Page */
    .content-modal-home {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.8);
      z-index: 9999;
      overflow-y: auto;
      animation: fadeIn 0.3s ease;
    }

    .content-modal-home.active {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 20px;
    }

    .modal-content-home {
      background: var(--white);
      border-radius: 20px;
      max-width: 1200px;
      width: 90%;
      max-height: 90vh;
      overflow-y: auto;
      position: relative;
      animation: slideUp 0.4s ease;
    }

    .modal-header-home {
      position: sticky;
      top: 0;
      background: var(--gradient);
      color: var(--white);
      padding: 25px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      z-index: 10;
    }

    .modal-title-home {
      font-family: 'Playfair Display', serif;
      font-size: 2rem;
      margin: 0;
    }

    .modal-close-home {
      background: rgba(255, 255, 255, 0.2);
      border: none;
      color: var(--white);
      width: 40px;
      height: 40px;
      border-radius: 50%;
      font-size: 1.5rem;
      cursor: pointer;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .modal-close-home:hover {
      background: rgba(255, 255, 255, 0.3);
      transform: rotate(90deg);
    }

    .modal-body-home {
      padding: 40px;
    }

    .modal-image-container-home {
      margin-bottom: 30px;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: var(--shadow);
    }

    .modal-image-grid-home {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .modal-image-home {
      width: 100%;
      height: auto;
      display: block;
      transition: transform 0.3s ease;
    }

    .modal-section-home {
      margin-bottom: 35px;
    }

    .modal-section-title-home {
      font-size: 1.6rem;
      color: var(--primary-color);
      margin-bottom: 20px;
      padding-bottom: 15px;
      border-bottom: 3px solid var(--primary-color);
    }

    .modal-text-home {
      font-size: 1rem;
      line-height: 1.8;
      color: var(--text-dark);
      text-align: justify;
      margin-bottom: 20px;
    }

    .modal-list-home {
      list-style: none;
      padding-left: 0;
    }

    .modal-list-home li {
      padding: 12px 0 12px 35px;
      position: relative;
      line-height: 1.7;
      color: black;
    }

    .modal-list-home li::before {
      content: '\f00c';
      font-family: 'Font Awesome 6 Free';
      font-weight: 900;
      position: absolute;
      left: 0;
      color: var(--secondary-color);
      font-size: 1.1rem;
    }

    .modal-table-home {
      width: 100%;
      border-collapse: collapse;
      margin: 30px 0;
      box-shadow: var(--shadow);
      border-radius: 10px;
      overflow: hidden;
    }

    .modal-table-home thead {
      background: var(--gradient);
      color: var(--white);
    }

    .modal-table-home th,
    .modal-table-home td {
      padding: 15px;
      text-align: left;
      border-bottom: 1px solid #e0e0e0;
    }

    .modal-table-home tbody tr:hover {
      background: var(--bg-light);
    }

    .highlight-box-home {
      background: linear-gradient(135deg, rgba(62, 64, 149, 0.05) 0%, rgba(85, 88, 184, 0.05) 100%);
      border-left: 4px solid var(--primary-color);
      padding: 25px;
      border-radius: 10px;
      margin: 25px 0;
    }

    /* Animations */
    @keyframes fadeIn {
      from {
        opacity: 0;
      }

      to {
        opacity: 1;
      }
    }

    @keyframes slideUp {
      from {
        opacity: 0;
        transform: translateY(50px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Responsive Design for Societies on Home Page */
    @media (max-width: 1024px) {
      .societies-grid-home {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
      }
    }

    @media (max-width: 768px) {
      .societies-grid-home {
        grid-template-columns: 1fr;
        gap: 20px;
      }

      .modal-content-home {
        width: 95%;
        margin: 10px;
      }

      .modal-header-home {
        padding: 20px;
      }

      .modal-title-home {
        font-size: 1.5rem;
      }

      .modal-body-home {
        padding: 20px;
      }

      .modal-section-title-home {
        font-size: 1.4rem;
      }
    }

    @media (max-width: 480px) {
      .society-card-content-home {
        padding: 10px;
      }

      .modal-table-home {
        font-size: 0.85rem;
      }

      .modal-table-home th,
      .modal-table-home td {
        padding: 10px;
      }
    }

    /* Section header for societies on home page */
    .section-header-home {
      text-align: center;
      margin-bottom: 60px;
    }

    .section-title-home {
      font-family: 'Playfair Display', serif;
      font-size: 2.8rem;
      color: var(--primary-color);
      margin-bottom: 1rem;
      position: relative;
      display: inline-block;
    }

    .section-title-home::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 4px;
      background: var(--gradient);
      border-radius: 2px;
      display: none;
    }

    .section-subtitle-home {
      font-size: 1.1rem;
      color: var(--text-light);
      max-width: 700px;
      margin: 20px auto 0;
    }

    /* Update the future-generations section to use new society cards */
    .future-generations {
      padding: 100px 0;
    }

    .society-h1 {
      margin-bottom: 50px !important;
    }

    /* Hide old society boxes and show new ones */
    .future-generations-inner {
      display: none;
    }

    .future-generations .societies-grid-home {
      display: grid;
    }

    /* CTA Button for Student Affairs */
    .student-affairs-cta {
      text-align: center;
      margin-top: 60px;
      padding: 40px;
      background: linear-gradient(135deg, rgba(62, 64, 149, 0.05) 0%, rgba(85, 88, 184, 0.05) 100%);
      border-radius: 20px;
      border: 2px solid var(--primary-color);
    }

    .student-affairs-cta h3 {
      color: var(--primary-color);
      font-size: 2rem;
      margin-bottom: 20px;
    }

    .student-affairs-cta p {
      font-size: 1.1rem;
      color: var(--text-light);
      margin-bottom: 30px;
      max-width: 700px;
      margin-left: auto;
      margin-right: auto;
    }

    .cta-btn {
      display: inline-block;
      background: var(--gradient);
      color: white;
      padding: 15px 40px;
      border-radius: 50px;
      font-size: 1.1rem;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.3s ease;
      box-shadow: 0 5px 15px rgba(62, 64, 149, 0.3);
    }

    .cta-btn:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(62, 64, 149, 0.4);
      color: white;
    }

    /* MOBILE VIEW SIRF - DESKTOP WAISA HI RAHEGA */
    @media (max-width: 768px) {
      .banner-area {
        min-height: 350px !important;
        background-position: 30% center !important;
        /* Isse adjust karo taake stairs dikhe */
        background-size: cover !important;
      }

      #animated-title {
        font-size: 32px !important;
        line-height: 1.2 !important;
      }

      #join {
        font-size: 16px !important;
        line-height: 1.4 !important;
      }

      .contact {
        padding: 12px 25px !important;
        font-size: 15px !important;
      }
    }

    /* Chhoti mobiles */
    @media (max-width: 375px) {
      .banner-area {
        min-height: 300px !important;
        background-position: 25% center !important;
        /* Aur adjust */
      }

      #animated-title {
        font-size: 28px !important;
      }

      #join {
        font-size: 14px !important;
      }
    }

    /* Bahut chhoti mobiles */
    @media (max-width: 320px) {
      .banner-area {
        min-height: 280px !important;
        background-position: 20% center !important;
        /* Trial and error */
      }

      #animated-title {
        font-size: 24px !important;
      }

      #join {
        font-size: 12px !important;
      }
    }
  </style>
  <!-- Meta Pixel Code -->

  <!-- End Meta Pixel Code -->
</head>

<body class="container-fluid">
  <div class="preloader">
    <div class="loader"></div>
  </div>

  <div class="fixed-navbar1">
    <?php include 'navbar.php'; ?>
  </div>

  <!-- page title start -->
  <div class="banner-area bg-relative banner-area-1 banner-area-2 mb-5" aria-label="Background Image of the NU banner">
    <div class="container">
      <div class="row">
        <div class="col-lg-6">
          <h1 class="mt-3 text-white mb-4" id="animated-title"></h1>
          <p class="text-white mb-4 pb-3 fs-5" id="join">Join us in driving excellence in education <br> and research for a brighter future</p>
          <a class="contact" href="Contact-Us.php">Contact Us</a>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const titleElement = document.getElementById('animated-title');
      const text = "Northern University";
      let index = 0;

      function typeWriter() {
        if (index < text.length) {
          titleElement.innerHTML += text.charAt(index);
          index++;
          setTimeout(typeWriter, 100);
        }
      }

      // Start typing animation
      typeWriter();
    });
  </script>
  <!-- banner end -->

  <!-- Start About Us Area 2 -->
  <div id="about" class="about-us-area-2 ptb-100 mt-5">
    <div class="container">
      <div class="section-title" data-aos="fade-up" data-aos-delay="100">
        <h2 class="blue">About Our University</h2>
        <p class="about-para">
          Creating a Legacy of Knowledge, Innovation, and Leadership for a Brighter Tomorrow.
          Inspiring Academic Excellence and Personal Growth to Transform Lives and Build a Better World.
        </p>
      </div>


      <!-- Owl carousel wrapper -->
      <!--<div class="about-content-courser owl-carousel owl-theme">-->
      <!-- Slide 1 -->
      <!--  <div class="content-items" data-dot="<button>●</button>">-->
      <!--    <div class="image ct-bg-1" data-aos="fade-zoom-in" data-aos-delay="100"></div>-->
      <!--    <div class="content me-5" data-aos="fade-up" data-aos-delay="200">-->
      <!--      <h2 class="blue">Undergraduate Programs</h2>-->
      <!--      <p class="text-justify">-->
      <!--        Begin your academic journey with our diverse undergraduate programs. We offer a supportive environment where you can explore your interests, gain practical experience, and build a strong foundation for your future career. Join us to develop your skills and discover your potential.-->
      <!--      </p>-->
      <!--    </div>-->
      <!--  </div>-->

      <!-- Slide 2 -->
      <!--  <div class="content-items" data-dot="<button>●</button>">-->
      <!--    <div class="image ct-bg-1" data-aos="fade-zoom-in" data-aos-delay="100"></div>-->
      <!--    <div class="content me-5" data-aos="fade-up" data-aos-delay="200">-->
      <!--      <h2 class="blue">MS/MPhil Programs</h2>-->
      <!--      <p class="text-justify">-->
      <!--        Advance your expertise with our MS/MPhil programs. Designed for advanced learners, these programs focus on fostering in-depth knowledge and specialized skills in your chosen field. Engage in meaningful research, benefit from expert mentorship, and prepare to excel in academic, research, and professional domains.-->
      <!--      </p>-->
      <!--    </div>-->
      <!--  </div>-->

      <!-- Slide 3 -->
      <!--  <div class="content-items" data-dot="<button>●</button>">-->
      <!--    <div class="image ct-bg-1" data-aos="fade-zoom-in" data-aos-delay="100"></div>-->
      <!--    <div class="content me-5" data-aos="fade-up" data-aos-delay="200">-->
      <!--      <h2 class="blue">PhD Programs</h2>-->
      <!-- <h2 class="blue">PhD</h2><br> -->
      <!-- <h2 class="blue">Programs</h2> -->
      <!--      <p class="text-justify">-->
      <!--        Pursue excellence with our PhD programs. Conduct original research, collaborate with top scholars, and contribute to your field of study. Our PhD programs provide the resources and mentorship you need to achieve your highest academic and professional aspirations.-->
      <!--      </p>-->
      <!--    </div>-->
      <!--  </div>-->
      <!--</div>-->
      <div class="about-content-courser owl-carousel owl-theme">
        <!-- Slide 1 -->
        <div class="content-items" data-dot="<button>●</button>">
          <div class="image ct-bg-1" data-aos="fade-zoom-in" data-aos-delay="100"></div>
          <div class="content me-5" data-aos="fade-up" data-aos-delay="200">
            <h2 class="blue">Undergraduate Programs</h2>
            <p class="text-justify">
              Begin your academic journey with our diverse undergraduate programs. We offer a supportive environment where you can explore your interests, gain practical experience, and build a strong foundation for your future career. Join us to develop your skills and discover your potential.
            </p>
          </div>
        </div>

        <!-- Slide 2 -->
        <div class="content-items" data-dot="<button>●</button>">
          <div class="image ct-bg-2" data-aos="fade-zoom-in" data-aos-delay="100"></div>
          <div class="content me-5" data-aos="fade-up" data-aos-delay="200">
            <h2 class="blue">MS/MPhil Programs</h2>
            <p class="text-justify">
              Advance your expertise with our MS/MPhil programs. Designed for advanced learners, these programs focus on fostering in-depth knowledge and specialized skills in your chosen field. Engage in meaningful research, benefit from expert mentorship, and prepare to excel in academic, research, and professional domains.
            </p>
          </div>
        </div>

        <!-- Slide 3 -->
        <div class="content-items" data-dot="<button>●</button>">
          <div class="image ct-bg-3" data-aos="fade-zoom-in" data-aos-delay="100"></div>
          <div class="content me-5" data-aos="fade-up" data-aos-delay="200">
            <h2 class="blue">PhD Programs</h2>
            <!-- <h2 class="blue">PhD</h2><br> -->
            <!-- <h2 class="blue">Programs</h2> -->
            <p class="text-justify">
              Pursue excellence with our PhD programs. Conduct original research, collaborate with top scholars, and contribute to your field of study. Our PhD programs provide the resources and mentorship you need to achieve your highest academic and professional aspirations.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- End About Us Area 2 -->

  <!-- service-course-area start -->
  <div class="service-course-area pd-top-120 pd-bottom-90 position-relative mt-5">
    <img class="position_animate_img top_image_bounce position-bottom-left" src="assets/img/shape/4.png" alt="Decorative abstract shape at the bottom left corner">

    <div class="container container2">
      <div class="row">
        <div class="col-lg-12 mb-5 text-center">
          <h2 class="title custom-class">Our Esteemed and Experienced Faculty</h2>
        </div>
      </div>
      <div class="container d-flex justify-content-center align-items-center">
        <div class="row mt-5 mt-lg-0 w-100">
          <div class="col-xl-6 mb-md-0 mb-4">
            <div class="bg-yellow p-2 border-radius-10 mb-xl-0 mb-2" id="border-radius-10">
              <div class="m-1 p-3">
                <h3 style="color: #fff;" id="exception">Our Exceptional Educators</h3>
                <ul class="p-0 m-2 single-check-inner mt-4 pt-2 pb-1" id="exception-list">
                  <li class="mt-n5">Focused on your success with individualised guidance.</li>
                  <li>Receive instruction from accomplished experts in their fields.</li>
                  <li>Benefit from the knowledge of experienced industry.</li>
                  <li class="mb-0">Experience dynamic and customised educational methods.</li>
                </ul>
              </div>
            </div>
          </div>
          <div class="col-xl-6">
            <div class="bg-relative service-course-thumb">
              <img class="border-radius-10 w-100 faculty-img" src="assets/img/all-img/convo2.webp" alt="Northern University faculty attending convocation ceremony">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- service-course-area end -->

  <!-- parse-option-area start -->
  <div class="parse-option-area pd-top-120 position-relative">
    <div class="container">
      <div class="row mergin-110">
        <div class="col-xl-12 col-lg-12 text-center mergin-20">
          <div class="section-title mb-0 mb-lg-5 pb-2">
            <h3 class="sub-title">Choose your first step towards success</h3>
            <h2 class="title title-h1">Why Northern University?</h2>
          </div>
        </div>
      </div>
      <div class="parse-option box-shadow border-radius-40 overflow-hidden bg-white mt-5 mt-lg-0">
        <div class="row">
          <div class="col-lg-6 min-height-350 parse-img"></div>
          <div class="col-lg-6">
            <div class="p-xxl-5 p-4">
              <div class="media pt-lg-4">
                <div class="media-body">
                  <h3 class="fs-5">Inspiring Learning Environments</h3>
                  <p class="mergin-xy">Experience education in our modern classrooms equipped with advanced technology that enhances learning. Our labs and study areas are thoughtfully designed to provide a comfortable and productive atmosphere for students to thrive.</p>
                </div>
              </div>
              <div class="media mt-4 pt-xl-3">
                <div class="media-body">
                  <h3 class="fs-5">Top-Notch Facilities</h3>
                  <p class="mergin-xy">
                    Our campus has advanced computer labs with the latest technology for practical learning. The university also provides dedicated transport for all students, making travel easy and convenient.
                  </p>
                </div>
              </div>
              <div class="media mt-4 pt-xl-3 pb-lg-4">
                <div class="media-body">
                  <h3 class="fs-5">An Engaging Student Life</h3>
                  <p class="mergin-xy mb-2">At Northern University, education goes beyond the classroom. Dive into a variety of extracurricular activities that help you grow personally, develop new skills, and build lasting connections in a dynamic community.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- parse-option-area end -->

  <!-- Northern University's Societies - Updated Section -->
  <div class="future-generations pd-top-115 position-relative">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-10 mergin-30">
          <div class="section-header-home">
            <h2 class="section-title-home">Northern University's Societies</h2>
            <p class="section-subtitle-home">Join our vibrant community of passionate students dedicated to excellence, creativity, and making a positive impact on campus and beyond.</p>
          </div>
        </div>
      </div>

      <!-- Updated Society Cards Grid -->
      <div class="societies-grid-home">
        <!-- Adventure Society Card -->
        <div class="society-card-home">
          <div class="society-card-icon-home">
            <img src="assets/img/adventure society.webp" alt="Adventure Society">
          </div>
          <div class="society-card-content-home">
            <h3 class="society-card-title-home">Adventure Society</h3>
            <p class="society-card-description-home">Encouraging outdoor activities, exploration, and adventure through hiking, trekking, and exciting expeditions.</p>
            <a href="student.php?society=adventureModal" class="society-card-link-home" onclick="return true;">
              Learn More <i class="fas fa-arrow-right"></i>
            </a>
          </div>
        </div>

        <!-- AI Society Card -->
        <div class="society-card-home">
          <div class="society-card-icon-home">
            <img src="assets/img/all-img/WebSociety.webp" alt="AI Society">
          </div>
          <div class="society-card-content-home">
            <h3 class="society-card-title-home">AI Society</h3>
            <p class="society-card-description-home">Exploring artificial intelligence, machine learning, and cutting-edge technologies through research projects and innovation labs.</p>
            <a href="student.php?society=aiModal" class="society-card-link-home" onclick="return true;">
              Learn More <i class="fas fa-arrow-right"></i>
            </a>
          </div>
        </div>

        <!-- Cultural Society Card -->
        <div class="society-card-home">
          <div class="society-card-icon-home">
            <img src="assets/img/all-img/culture.webp" alt="Cultural Society">
          </div>
          <div class="society-card-content-home">
            <h3 class="society-card-title-home">Cultural Society</h3>
            <p class="society-card-description-home">Celebrating diversity, heritage, and artistic expression through cultural activities and events.</p>
            <a href="student.php?society=culturalModal" class="society-card-link-home" onclick="return true;">
              Learn More <i class="fas fa-arrow-right"></i>
            </a>
          </div>
        </div>





        <!-- Environmental & Health Society Card -->
        <!--<div class="society-card-home">-->
        <!--  <div class="society-card-icon-home">-->
        <!--    <img src="assets/img/all-img/ES.webp" alt="Environmental Society">-->
        <!--  </div>-->
        <!--  <div class="society-card-content-home">-->
        <!--    <h3 class="society-card-title-home">Environmental & Health Society</h3>-->
        <!--    <p class="society-card-description-home">Promoting environmental sustainability and health awareness through initiatives and campaigns.</p>-->
        <!--    <a href="student.php?society=environmentModal" class="society-card-link-home" onclick="return true;">-->
        <!--      Learn More <i class="fas fa-arrow-right"></i>-->
        <!--    </a>-->
        <!--  </div>-->
        <!--</div>-->

        <!-- Mathematical Society Card -->
        <!--<div class="society-card-home">-->
        <!--  <div class="society-card-icon-home">-->
        <!--    <img src="assets/img/all-img/Math1.webp" alt="Mathematical Society">-->
        <!--  </div>-->
        <!--  <div class="society-card-content-home">-->
        <!--    <h3 class="society-card-title-home">Mathematical Society</h3>-->
        <!--    <p class="society-card-description-home">Fostering appreciation for mathematics through seminars, workshops, and exploring real-world applications.</p>-->
        <!--    <a href="student.php?society=mathModal" class="society-card-link-home" onclick="return true;">-->
        <!--      Learn More <i class="fas fa-arrow-right"></i>-->
        <!--    </a>-->
        <!--  </div>-->
        <!--</div>-->

        <!-- Programming & Database Society Card -->
        <div class="society-card-home">
          <div class="society-card-icon-home">
            <img src="assets/img/all-img/PS.webp" alt="Programming Society">
          </div>
          <div class="society-card-content-home">
            <h3 class="society-card-title-home">Programming & Database Society</h3>
            <p class="society-card-description-home">Fostering excellence in programming, coding practices, and database management through workshops and collaborative projects.</p>
            <a href="student.php?society=programModal" class="society-card-link-home" onclick="return true;">
              Learn More <i class="fas fa-arrow-right"></i>
            </a>
          </div>
        </div>

        <!-- Environmental & Health Society -->
        <div class="society-card-home">
          <div class="society-card-icon-home" style="padding-top:0;">
            <img id="testimg" src="assets/img/ES1.webp" alt="Women Empowerment Society">
          </div>
          <div class="society-card-content-home">
            <h3 class="society-card-title-home">Environmental & Health Society</h3>

            <p class="society-card-description-home">Promoting environmental sustainability and health awareness through initiatives and campaigns.</p>
            <a href="student.php?society=environmentModal" class="society-card-link-home" onclick="return true;">
              Learn More <i class="fas fa-arrow-right"></i> </a>
          </div>
        </div>

        <!-- Student Welfare Society -->
        <!--<div class="society-card-home" onclick="openHomeModal('welfareModal')">-->
        <!--  <div class="society-card-icon-home">-->
        <!-- <i class="fas fa-hands-helping"></i> -->
        <!--    <img src="assets/img/women empowerment-2.webp" alt="Student Welfare Society" class="modal-image-home">-->


        <!--  </div>-->
        <!--  <div class="society-card-content-home">-->
        <!--    <h3 class="society-card-title-home">Student Welfare Society</h3>-->
        <!--    <p class="society-card-description-home">Supporting student well-being, mental health, and academic success through peer support programs and campus initiatives.</p>-->
        <!--    <a href="#" class="society-card-link-home" onclick="openHomeModal('welfareModal'); return false;">Learn More <i class="fas fa-arrow-right"></i></a>-->
        <!--  </div>-->
        <!--</div>-->

        <!-- Women Empowerment Society Card -->
        <div class="society-card-home">
          <div class="society-card-icon-home">
            <img src="assets/img/women empowerment-2.webp" alt="Women Empowerment Society">
          </div>
          <div class="society-card-content-home">
            <h3 class="society-card-title-home">Women Empowerment Society</h3>
            <p class="society-card-description-home">Creating an inclusive environment fostering gender equality and empowering women to realize their full potential.</p>
            <a href="student.php?society=womenModal" class="society-card-link-home" onclick="return true;">
              Learn More <i class="fas fa-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>


      <!-- Women Empowerment Society -->
      <!--  <div class="society-card-home" onclick="openHomeModal('womenModal')">-->
      <!--    <div class="society-card-icon-home">-->
      <!-- <i class="fas fa-venus"></i> -->
      <!--      <img src="assets/img/women empowerment-2.webp" alt="Women Empowerment Society" class="modal-image-home">-->


      <!--    </div>-->
      <!--    <div class="society-card-content-home">-->
      <!--      <h3 class="society-card-title-home">Women Empowerment Society</h3>-->
      <!--      <p class="society-card-description-home">Creating an inclusive environment fostering gender equality and empowering women to realize their full potential.</p>-->
      <!--      <a href="#" class="society-card-link-home" onclick="openHomeModal('womenModal'); return false;">Learn More <i class="fas fa-arrow-right"></i></a>-->
      <!--    </div>-->
      <!--  </div>-->
      <!--</div>-->

      <!-- CTA Button for Student Affairs -->
      <div class="student-affairs-cta">
        <h3>Explore All Societies</h3>
        <p>Discover more about our vibrant student societies, their activities, leadership teams, and upcoming events at the Student Affairs Office.</p>
        <a href="student.php#societies" class="cta-btn">Visit Student Affairs</a>
      </div>
    </div>
  </div>
  <!-- future generations end -->

  <!--Video Area start-->
  <div class="section" style="padding-top: 80px;">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-9" style="text-align: center; padding-bottom: 70px;">
          <h2 style="font-size: 50px; margin-top:-60px;" class="title title-h1">A Tour of Northern University</h2>
        </div>
      </div>
    </div>
    <div class="video-area bg-cover pd-top-120" style="background-image: url('./assets/img/bg/video bg.webp'); margin-top:-50px;">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-9" style="display: flex; justify-content: center; box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);">
            <div class="thumb video-2-thumb bg-relative border-radius-5 overflow-hidden" style="border-radius: 15px; overflow: hidden;">
              <iframe width="850" height="450" src="https://www.youtube.com/embed/lzIV3z-M5FU?si=trQsZy8K9MtBFMY4" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--Video Area End-->

  <!--Events Section Start-->
  <div class="container py-5" style="background-color: white; margin-top:70px; border:none">
    <h2 class="text-center mt-4 title-h1" style="font-size: 50px; margin-bottom: 80px;" id="news">News and Events</h2>
    <div class="row">
      <!-- Events Column -->
      <div class="col-lg-7 col-md-12" style="margin-bottom:-20px;">

        <!-- Updated Events Column -->
        <div class="events-box mb-4" style="height: auto; width: auto; margin-top:-15px;">
          <div class="events-post" style="border: 2px solid #3e4095; height:115px">
            <div class="event-inner-content" style="margin-top: -20px !important;">
              <div class="top-part d-flex align-items-center">
                <div class="date-holder mr-2" style="height: auto; width:auto">
                  <div class="date">
                    <span class="date-day" style="font-size: 14px;">News</span>
                  </div>
                </div>
                <div class="content">
                  <div class="event-meta mb-1">
                    <span class="event-meta-piece start-time"><i class="material-icons" style="font-size: 14px; margin-top:5px;">access_time</i>April, 2025</span>
                  </div>
                  <h2 class="article"><a style="color: #3e4095;" href="News.php#content-4">NU UK-Pak Synergy Project</a></h2>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="events-box mb-4" style="height: auto; width: auto; margin-top:-15px">
          <div class="events-post" style="border: 2px solid #3e4095;  height:115px">
            <div class="event-inner-content" style="margin-top: -20px;">
              <div class="top-part d-flex align-items-center">
                <div class="date-holder mr-2">
                  <div class="date">
                    <span class="date-day mt-1" style="font-size: 14px;">News</span>
                  </div>
                </div>
                <div class="content">
                  <div class="event-meta mb-1">
                    <span class="event-meta-piece start-time"><i class="material-icons" style="font-size: 14px;margin-top:5px;">access_time</i>February, 2025</span>
                  </div>
                  <h3 class="article"><a style="color: #3e4095;" href="News.php#content-3">92Startups & DawnFest Startup Competition</a></h3>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="events-box mb-4" style="height: auto; width: auto; margin-top:-15px">
          <div class="events-post" style="border: 2px solid #3e4095;  height:115px">
            <div class="event-inner-content" style="margin-top: -20px;">
              <div class="top-part d-flex align-items-center">
                <div class="date-holder mr-2">
                  <div class="date">
                    <span class="date-day" style="font-size: 14px;">News</span>
                  </div>
                </div>
                <div class="content">
                  <div class="event-meta mb-1">
                    <span class="event-meta-piece start-time"><i class="material-icons" style="font-size: 14px;margin-top:5px;">access_time</i>January, 2025</span>
                  </div>
                  <h3 class="article"><a style="color: #3e4095;" href="News.php#content-2">13th Academic Council Meeting</a></h3>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Images Column -->
      <div class="col-lg-5 col-md-12" style="margin-top: 145px; margin-bottom:50px;">
        <div class="slider" style="position: relative;">
          <div class="my-image d-flex align-items-center justify-content-center w-100 h-100">
            <img src="assets/img/all-img/HEC.webp" alt="Northern University HEC recognition event group photo" class="img-fluid position-absolute" style="transition: opacity 1s; ">
            <img src="assets/img/all-img/NDP.webp" alt="Northern University NDP event highlights" class="img-fluid position-absolute" style="transition: opacity 1s; opacity: 0; ">
            <img src="assets/img/all-img/convo2.webp" alt="Northern University convocation ceremony with faculty" class="img-fluid position-absolute" style="transition: opacity 1s; opacity: 0; ">
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- Society Modals for Home Page -->
  <!-- Adventure Society Modal -->

  <!-- AI Society Modal -->



  <a href="https://wa.me/+923115373846" class="whatsapp-icon" target="_blank" title="Chat with us on WhatsApp">
    <img src="assets1/icons/whatsapp1.png" alt="WhatsApp icon for instant chat support">
  </a>

  <?php include 'footer.php' ?>

  <!-- JavaScript Libraries -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/owl.carousel@2.3.4/dist/owl.carousel.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

  <script>
    // Init AOS
    AOS.init({
      once: true
    });

    // Init Owl Carousel
    $(function() {
      var $carousel = $('.about-content-courser');

      $carousel.owlCarousel({
        items: 1,
        loop: true,
        margin: 24,
        autoplay: true,
        autoplayTimeout: 5000,
        autoplayHoverPause: true,
        smartSpeed: 600,
        nav: true,
        navText: [
          '<span class="owl-prev-btn" aria-label="Previous">‹</span>',
          '<span class="owl-next-btn" aria-label="Next">›</span>'
        ],
        dots: true,
        dotsData: true,
        responsive: {
          0: {
            items: 1
          },
          768: {
            items: 1
          },
          1200: {
            items: 1
          }
        },
        onInitialized: function() {
          AOS.refresh();
        }
      });

      $(window).on('load', function() {
        $carousel.trigger('refresh.owl.carousel');
        AOS.refresh();
      });
    });

    // Hide loader
    function hideLoader() {
      $('.preloader').fadeOut(100);
    }

    $(document).ready(function() {
      setTimeout(hideLoader, 200);
    });

    // Image slider
    let slides = document.querySelectorAll('.slider img');
    let currentSlide = 0;

    function showSlide(index) {
      slides.forEach((slide, i) => {
        slide.style.opacity = (i === index) ? 1 : 0;
      });
    }

    function nextSlide() {
      currentSlide = (currentSlide + 1) % slides.length;
      showSlide(currentSlide);
    }

    setInterval(nextSlide, 3000);
    showSlide(currentSlide);

    // Modal Functions for Home Page
    function openHomeModal(modalId) {
      const modal = document.getElementById(modalId);
      if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
      }
    }

    function closeHomeModal(modalId) {
      const modal = document.getElementById(modalId);
      if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
      }
    }

    // Close modal on outside click
    document.addEventListener('DOMContentLoaded', function() {
      document.querySelectorAll('.content-modal-home').forEach(modal => {
        modal.addEventListener('click', function(e) {
          if (e.target === this) {
            closeHomeModal(this.id);
          }
        });
      });
    });

    // Close modal on ESC key
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        document.querySelectorAll('.content-modal-home.active').forEach(modal => {
          closeHomeModal(modal.id);
        });
      }
    });

    // Prevent card click from opening modal when clicking on links
    document.addEventListener('DOMContentLoaded', function() {
      document.querySelectorAll('.society-card-link-home').forEach(link => {
        link.addEventListener('click', function(e) {
          e.stopPropagation();
        });
      });
    });

    // Preloader fade out
    window.addEventListener('load', function() {
      setTimeout(function() {
        document.querySelector('.preloader').classList.add('fade-out');
      }, 500);
    });
  </script>

  <script src="assets/js/jquery.min.js"></script>
  <script src="assets/js/bootstrap.min.js"></script>
  <script src="assets/js/circle-progress.js"></script>
  <script src="assets/js/counter-up.min.js"></script>
  <script src="assets/js/fontawesome.min.js"></script>
  <script src="assets/js/jQuery.rProgressbar.min.js"></script>
  <script src="assets/js/magnific.min.js"></script>
  <script src="assets/js/nice-select.min.js"></script>
  <script src="assets/js/owl.carousel.min.js"></script>
  <script src="assets/js/owl.carousel.min2.js"></script>
  <script src="assets/js/aos.js"></script>
  <script src="assets/js/owl.min.js"></script>
  <script src="assets/js/owl.min2.js"></script>
  <script src="assets/js/main.js"></script>
  <script src="assets/js/slick.min.js"></script>
  <script src="assets/js/slick.min2.js"></script>
  <script src="assets/js/waypoint.min.js"></script>
  <script src="assets/js/wow.min.js"></script>

</body>

</html>