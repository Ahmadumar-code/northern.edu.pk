<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="UTF-8">
  <meta name="language" content="English">
  <meta name="description"
    content="Meet the experienced faculty and administrative staff driving excellence at Northern University.">
  <meta name="keywords"
    content="Faculty Members, University Staff, NU Team, Professors, Department Heads, Academic Leadership">
  <title>Our Team | Northern University</title>

  <meta property="og:site_name" content="Northern University">
  <meta property="og:title" content="Our Team | Northern University">
  <meta property="og:description" content="Learn more about the dedicated team members at Northern University.">
  <meta property="og:image" content="https://www.northern.edu.pk/assets/img/all-img/logo.webp">
  <!-- <meta property="og:url" content="https://www.northern.edu.pk/team"> -->
  <meta property="og:type" content="website">

  <link rel=icon href="assets/img/about/Whitelogo.webp" sizes="30x30" type="image/png">
  <link rel=apple-touch-icon href="assets/img/all-img/logo.webp" />

  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/animate.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/facultystyle.css">
  <style>
    @keyframes float {
      0% {
        transform: translateY(0);
      }

      50% {
        transform: translateY(-30px);
      }

      100% {
        transform: translateY(0);
      }
    }

    /* Section Navigation Styles */
    .section-nav {
      background: linear-gradient(135deg, #f8f9fa, #ffffff);
      padding: 25px 0;
      margin: 30px 0;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(62, 64, 149, 0.15);
      border: 2px solid #e9ecef;
      position: relative;
      overflow: hidden;
    }

    .section-nav::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(62, 64, 149, 0.05), transparent);
      transition: all 0.6s ease;
    }

    .section-nav:hover::before {
      left: 100%;
    }

    .section-nav h3 {
      text-align: center;
      color: #3e4095;
      margin-bottom: 25px;
      font-size: 2rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 1px;
      position: relative;
      padding-bottom: 15px;
    }

    .section-nav h3::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 3px;
      background: linear-gradient(90deg, #3e4095, #5a5cb8, #3e4095);
      border-radius: 2px;
    }

    .nav-grid {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 12px;
      padding: 0 25px;
    }

    .nav-item {
      background: linear-gradient(135deg, #3e4095, #5a5cb8);
      padding: 14px 28px;
      border-radius: 50px;
      text-decoration: none;
      color: white !important;
      font-weight: 600;
      transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      border: 2px solid transparent;
      box-shadow: 0 4px 15px rgba(62, 64, 149, 0.3);
      position: relative;
      overflow: hidden;
      font-size: 0.95rem;
      text-align: center;
      min-width: 120px;
    }

    .nav-item::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: all 0.6s ease;
    }

    .nav-item:hover::before {
      left: 100%;
    }

    .nav-item:hover {
      background: linear-gradient(135deg, #2a2b7a, #3e4095);
      color: white !important;
      transform: translateY(-5px) scale(1.05);
      box-shadow: 0 8px 25px rgba(62, 64, 149, 0.4);
      border-color: rgba(255, 255, 255, 0.3);
    }

    .nav-item:active {
      transform: translateY(-2px) scale(1.02);
    }

    /* Active state for better visibility */
    .nav-item.active {
      background: linear-gradient(135deg, #ff6b35, #ff8e53);
      color: white !important;
      box-shadow: 0 6px 20px rgba(255, 107, 53, 0.4);
    }

    /* Section highlighting with smooth animation */
    .highlight-section {
      animation: highlight 2s ease;
      background: linear-gradient(135deg, #f0f4ff, #e8f4ff) !important;
      position: relative;
    }

    .highlight-section::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      height: 100%;
      width: 5px;
      background: linear-gradient(180deg, #3e4095, #5a5cb8);
      border-radius: 0 3px 3px 0;
    }

    @keyframes highlight {
      0% {
        background: transparent;
        transform: translateX(-10px);
      }

      50% {
        background: linear-gradient(135deg, #f0f4ff, #e8f4ff);
        transform: translateX(0);
      }

      100% {
        background: linear-gradient(135deg, #f0f4ff, #e8f4ff);
      }
    }

    /* Scroll indicator */
    .scroll-indicator {
      position: fixed;
      right: 30px;
      top: 50%;
      transform: translateY(-50%);
      background: rgba(62, 64, 149, 0.9);
      padding: 15px 8px;
      border-radius: 25px;
      z-index: 1000;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .scroll-indicator a {
      display: block;
      color: white;
      text-decoration: none;
      padding: 10px 8px;
      margin: 5px 0;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.1);
      transition: all 0.3s ease;
      text-align: center;
      font-size: 0.8rem;
      font-weight: 600;
    }

    .scroll-indicator a:hover {
      background: rgba(255, 255, 255, 0.2);
      transform: scale(1.1);
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
      .nav-grid {
        gap: 10px;
      }

      .nav-item {
        padding: 12px 20px;
        font-size: 0.9rem;
        min-width: 110px;
      }
    }

    @media (max-width: 768px) {
      .section-nav {
        padding: 20px 15px;
        margin: 20px 0;
        border-radius: 12px;
      }

      .section-nav h3 {
        font-size: 1.6rem;
        margin-bottom: 20px;
      }

      .nav-grid {
        gap: 8px;
        padding: 0 10px;
      }

      .nav-item {
        padding: 10px 16px;
        font-size: 0.85rem;
        min-width: 100px;
        border-radius: 25px;
      }

      .scroll-indicator {
        right: 15px;
        padding: 12px 6px;
      }

      .scroll-indicator a {
        padding: 8px 6px;
        font-size: 0.7rem;
      }
    }

    @media (max-width: 480px) {
      .section-nav h3 {
        font-size: 1.4rem;
      }

      .nav-item {
        padding: 8px 12px;
        font-size: 0.8rem;
        min-width: 90px;
      }

      .nav-grid {
        gap: 6px;
      }
    }

    .whatsapp-icon {
      position: fixed;
      left: 85%;
      /* Adjusted for right side */
      bottom: 20px;
      /* Keep the same for vertical positioning */

      border-radius: 50%;
      padding: 10px;
      z-index: 1000;
      /* Ensure it is on top of other content */
      transition: transform 0.3s ease, background-color 0.3s ease;
      /* Transition for hover effect */
      animation: float 3s ease-in-out infinite;
      /* Floating animation */
    }

    .whatsapp-icon img {
      width: 60px;
      /* Adjust the icon size as needed */
      height: auto;
      transition: transform 0.3s ease;
      /* Transition for hover effect */
    }

    /* Hover effect */
    .whatsapp-icon:hover {
      transform: scale(1.2);
      /* Scale the icon slightly on hover */
      /* Optional: Change background color on hover */
    }

    .whatsapp-icon:hover img {
      transform: scale(1.2);
      /* Flip horizontally and zoom in to 120% size on hover */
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
      /* Ensure it's above other content */
    }

    .preloader .loader {
      border: 6px solid #f3f3f3;
      /* Light grey */
      border-top: 6px solid #3e4095;
      /* Blue */
      border-radius: 50%;
      width: 50px;
      height: 50px;
      animation: spin 1s linear infinite;
    }

    .team-heading {
      font-size: 1.5rem;
      /* Increase font size */
      font-weight: bold;
      text-align: center;
      text-transform: uppercase;
      color: #fff;
      /* Dark blue shade */
      background: #3e4095;
      /* Gradient effect */
      padding: 10px;
      border-radius: 7px;
      display: inline-block;
      margin: 20px auto;
      margin-top: 60px;
    }


    @keyframes spin {
      0% {
        transform: rotate(0deg);
      }

      100% {
        transform: rotate(360deg);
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

      .main-head {
        font-size: 30px !important;
      }

      .main-head-2 {
        font-size: 30px !important;
      }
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
        padding-left: 10px !important;
        padding-right: 10px !important;
      }

      .custom-container-footer {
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

    .fixed-navbar {
      border-bottom: 2px solid #3e4095;
      position: fixed;
      top: 0;
      left: 0;
      background-color: white;

      padding: 10px 20px;
      z-index: 1000;
    }

    .breadcrumb-area {
      background-image: url('./assets/img/OurFaculty.png');
      background-size: cover;
      /* Ensures the image covers the container */
      background-position: center;
      /* Centers the image */
      background-repeat: no-repeat;
      /* Prevents image repetition */
      width: 100%;
      height: 300px;
      /* Adjust based on your design needs */
      margin-top: 90px;
    }

    /* Media Query for Small Screens */

    @media (max-width: 480px) {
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

      .team-heading {
        width: 280px !important;
        font-size: 18px;
      }
    }

    @media (max-width: 600px) {
      .breadcrumb-area {
        height: 200px;
        /* Adjust the height for smaller screens */
      }
    }

    .image-container {
      margin-top: 50px !important;

    }

    @media (max-width: 768px) {
      .image-container {
        margin-top: -50px !important;
        position: relative;
        width: 100%;
        /* Make the container responsive */
        padding-bottom: 70%;
        /* Maintain a 16:9 aspect ratio (you can adjust this as needed) */
        overflow: hidden;
        /* Hide any overflow */
      }

      /* .text-center {
        margin-top: -100px !important;
      } */

      .image-container img {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 100%;
        /* Ensure the image scales with the container */
        height: auto;
        /* Maintain aspect ratio */
        transform: translate(-50%, -50%);
        /* Center the image within the container */
        object-fit: contain;
        /* Ensure the entire image is visible without cropping */
      }

    }

    @media (max-width: 578px) {
      .image-container {
        margin-top: 20px !important;
        position: relative;
        width: 100%;
        /* Make the container responsive */
        padding-bottom: 70%;
        /* Maintain a 16:9 aspect ratio (you can adjust this as needed) */
        overflow: hidden;
        /* Hide any overflow */
      }
    }

    @media (max-width: 448px) {
      .apply-now-btn {
        font-size: 16px !important;
        padding: 25px 40px !important;
        margin-right: 105px !important;
        margin-top: 30px !important;
      }

      .main-head {
        font-size: 28px !important;
      }

      .main-head-2 {
        font-size: 16px !important;
      }
    }

    @media (max-width: 400px) {
      .apply-now-btn {
        font-size: 16px !important;
        padding: 25px 40px !important;
        margin-right: 90px !important;
        margin-top: 30px !important;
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

    @media (max-width: 100%) {
      .apply-now-btn {
        font-size: 16px !important;
        padding: 25px 40px !important;
        margin-right: 75px !important;
        margin-top: 30px !important;
      }
    }

    #div1 .team-content {
      height: 125px !important;
    }
  </style>
  <!-- Meta Pixel Code -->
  <script>
    ! function(f, b, e, v, n, t, s) {
      if (f.fbq) return;
      n = f.fbq = function() {
        n.callMetHoD ?
          n.callMetHoD.apply(n, arguments) : n.queue.push(arguments)
      };
      if (!f._fbq) f._fbq = n;
      n.push = n;
      n.loaded = !0;
      n.version = '2.0';
      n.queue = [];
      t = b.createElement(e);
      t.async = !0;
      t.src = v;
      s = b.getElementsByTagName(e)[0];
      s.parentNode.insertBefore(t, s)
    }(window, document, 'script',
      'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '2389046301230263');
    fbq('track', 'PageView');
  </script>
  <noscript><img height="1" width="1" style="display:none"
      src="https://www.facebook.com/tr?id=2389046301230263&ev=PageView&noscript=1" /></noscript>
  <!-- End Meta Pixel Code -->

</head>

<body class="container-fluid">
  <div class="preloader">
    <div class="loader"></div>
  </div>

  <div class="fixed-navbar1">
    <?php include 'navbar.php'; ?>
  </div>


  <div class="col-lg-12 mt-2">
    <div class="image-container">
      <img src="assets/img/all-img/team.jpg" style=" width: 100%; height: auto; margin-top:81px;"
        alt="Northern University Team - Dedicated faculty, staff, and leadership working collaboratively">
    </div>
  </div>

  <div style="display: flex; justify-content: center; align-items: center; margin-top:20px; margin-bottom:-40px;">
    <h1 class="text-center main-head" style="color: #3e4095; font-size:40px;">Team Members</h1>
  </div>
  <!-- Quick Navigation Section -->
  <!-- <div class="section-nav">

    <div class="nav-grid">
        <a href="#board-trustees" class="nav-item">Board of Trustees</a>
        <a href="#rector-office" class="nav-item">Rector Office</a>
        <a href="#finance-office" class="nav-item">Finance Office</a>
        <a href="#deans-faculties" class="nav-item">Deans of Faculties</a>
        <a href="#registrar-office" class="nav-item">Registrar Office</a>
        <a href="#exams-office" class="nav-item">Examinations Office</a>
        <a href="#qec-office" class="nav-item">QEC</a>
        <a href="#asr-office" class="nav-item">AS&R</a>
        <a href="#allied-health" class="nav-item">Allied Health</a>
        <a href="#business-admin" class="nav-item">Business Administration</a>
        <a href="#computer-science" class="nav-item">Computer Science</a>
        <a href="#education-dept" class="nav-item">Education Department</a>
        <a href="#english-dept" class="nav-item">English Department</a>
        <a href="#environmental-science" class="nav-item">Environmental Science</a>
        <a href="#mathematics-dept" class="nav-item">Mathematics Department</a>
        <a href="#nursing-dept" class="nav-item">Nursing Department</a>
        <a href="#urdu-dept" class="nav-item">Urdu Department</a>
        <a href="#facilities" class="nav-item">Facilities</a>
    </div>
</div> -->

  <div class="container" style="padding-top:60px; margin-bottom:-100px">

    <div class="row">

      <h2 class="team-heading main-head-2" id="board-trustees">Board of Trustees</h2>


      <div class="col-md-3 col-sm-6">
        <div class="our-team  ">
          <div class="pic">
            <img src="assets/img/faculty/a.webp"
              alt="Northern University Chairman/Managing Trustee - Dr. M Jamil Sawar">
            <div class="hover-text">
              PhD Computer Science, Leeds, UK <br> MSc Artificial Intelligence, Edinburgh, UK <br>
              BSc Computer Engineering, UT Austin, Texas, USA
            </div>
          </div>
          <a href="jamilsawar.html">
            <div class="team-content">
              <h3 class="title">Dr. M Jamil Sawar</h3>
              <span class="post">Chairman / Managing Trustee</span>
            </div>
          </a>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="our-team  ">
          <div class="pic">
            <img src="assets/img/faculty/dummy.jpeg" alt="Vice Chairman - M Naeem Siddiqi">
            <div class="hover-text">

            </div>
          </div>
          <a href="naeemsadiqi.html">
            <div class="team-content">
              <h3 class="title">M Naeem Siddiqi</h3>
              <span class="post">Vice Chairman</span>
            </div>
        </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="our-team  ">
          <div class="pic">
            <img src="assets/img/faculty/dummy.jpeg" alt="General Secretary - Shazia Sawar">
            <div class="hover-text">

            </div>
          </div>

          <div class="team-content">
            <h3 class="title">Shazia Sawar</h3>
            <span class="post">General Secretary</span>
          </div>
        </div>

      </div>

      <div class="col-md-3 col-sm-6">
        <div class="our-team  ">
          <div class="pic">
            <img src="assets/img/faculty/president.webp" alt="President - Ch. Iftikhar Ahmed Khan">
            <div class="hover-text">

            </div>
          </div>
          <a href="ChIftikhar.html">
            <div class="team-content">
              <h3 class="title">Ch. Iftikhar Ahmed Khan</h3>
              <span class="post">Member</span>
            </div>
          </a>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">

        <div class="our-team  ">

          <div class="pic">
            <img src="assets/img/faculty/TahaSb.webp" alt="Fianance Secretry - Taha Jamil Sawar">
            <div class="hover-text">
              BS Computer Engineering, University of Wisconsin-Madison <br>
              BS Computer Science, University of Wisconsin-Madison
            </div>

          </div>
          <div class="team-content">
            <h3 class="title">Taha Jamil Sawar</h3>
            <span class="post">Finance Secretary</span>
          </div>

        </div>
      </div>

      <div class="col-md-3 col-sm-6">

        <div class="our-team  ">
          <div class="pic">
            <img src="assets/img/faculty/dummy.jpeg" alt="Member Northern University - Saad Jamil Sawar">
            <div class="hover-text">

            </div>
          </div>
          <div class="team-content">
            <h3 class="title">Saad Jamil Sawar</h3>
            <span class="post">Member</span>
          </div>

        </div>
      </div>

      <div class="col-md-3 col-sm-6">

        <div class="our-team " id="div4">
          <div class="pic">
            <img src="assets/img/faculty/dummy.jpeg" alt="Member Northern University - Sophia Bokhary">
            <div class="hover-text">

            </div>
          </div>
          <div class="team-content">
            <h3 class="title">Sophia Bokhary</h3>
            <span class="post">Member</span>
          </div>
        </div>

      </div>


      <h2 class="team-heading main-head-2" id="deans-faculties">Deans of Faculties</h2>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=13" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Mohsin Raza.webp" alt="Dean FAS / Dean FS - Dr. Mohsin Raza">
              <div class="hover-text">
                PhD Applied Mathematics, IIUI <br> MS Applied Mathematics, IIUI <br> BS Mathematics, Comsats Institute of Information Technology
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Dr. Mohsin Raza</h3>
              <span class="post">Rector / Dean FAS / Dean FS</span>
            </div>
          </div>
        </a>
      </div>


      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=17" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Dr. M Naeemullah.webp"
                alt="HoD Education/Professor - Dr. Muhammad Naeemullah ">
              <div class="hover-text">
                PhD Education, PMAS-AAUR <br> MA English, University of the Punjab <br> B.Ed, University of the Punjab
                <br>
                BSc, University of the Punjab
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Dr. M Naeemullah </h3>
              <span class="post">Dean FASS</span>
            </div>
          </div>
        </a>
      </div>
      <div class="col-md-3 col-sm-6">
        <a href="Profilenew_Api.php?id=107" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Dr Shoaib Munawar.webp" alt="Dean FEIT - Dr. Shoaib Munawar">
              <div class="hover-text">
                PhD Electrical and Computer Engineering, IIUI <br> MS Electrical Engineering, UET <br> BS Electrical
                Engineering, University of WAH
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Dr. Shoaib Munawar</h3>
              <span class="post">Dean FEIT</span>
            </div>
          </div>
        </a>
      </div>



      <h2 class="team-heading main-head-2" id="registrar-office">Registrar Office</h2>



      <div class="col-md-3 col-sm-6">
        <a href="Profilenew_Api.php?id=4" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Tahir Ali Shah.webp" alt="Registrar - Dr. Syed Tahir Ali Shah">
              <div class="hover-text">
                PhD Urdu, Northern University <br> MPhil Urdu, Northern University <br>
                MA Urdu, University of Peshawar <br> BA Urdu, University of Peshawar
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Dr. Syed Tahir Ali Shah </h3>
              <span class="post">Registrar</span>
            </div>
          </div>
        </a>
      </div>



      <div class="col-md-3 col-sm-6">
        <a href="Profilenew_Api.php?id=187" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/ihsann.webp" alt="Additional Registrar - Muhammad Ihsan">
              <div class="hover-text">
                MS Management Science, Abasyn University, Islamabad <br> MBA Marketing, NUML University, Islamabad
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Muhammad Ihsan</h3>
              <span class="post">Additional Registrar</span>
            </div>
          </div>
        </a>
      </div>
      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=28" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Khurram Shahzad2.webp" class="img-fluid"
                alt="Deputy Registrar-Administration - Khurram Shahzad">
              <div class="hover-text">
                PhD Management Science (In-Progress), Qurtuba University <br> MS Business Administration, Northern
                University <br>
                MBA, Northern University <br> BBA, Northern University
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Khurram Shahzad </h3>
              <span class="post">Deputy Registrar - Administration</span>
            </div>
          </div>
        </a>
      </div>
      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=27" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Abid Jamil2.webp" alt="Deputy Registrar-Admissions - Abid Jami">
              <div class="hover-text">
                PhD Education (In-Progress) Northern University <br> MS Business Administration, Northern University <br>
                MSc Economics and Finance, IIUI <br> MSc HRM, VU
              </div>

            </div>
            <div class="team-content">
              <h3 class="title">Abid Jamil </h3>
              <span class="post">Deputy Registrar – Admissions</span>
            </div>
          </div>
        </a>
      </div>

      <!--<div class="col-md-3 col-sm-6">-->
      <!--  <a href="#" class="team-link" style="text-decoration: none; color: inherit;">-->
      <!--    <div class="our-team clickable">-->
      <!--      <div class="pic">-->
      <!--        <img src="assets/img/faculty/Shandana.jpg" class="img-fluid" alt="Admission Officer - Shandana Mehwish">-->
      <!--        <div class="hover-text">-->
      <!--        </div>-->
      <!--      </div>-->
      <!--      <div class="team-content text-center">-->
      <!--        <h3 class="title">Shandana Mehwish </h3>-->
      <!--        <span class="post">Admission Officer</span>-->
      <!--      </div>-->
      <!--    </div>-->
      <!--  </a>-->
      <!--</div>-->


      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=42" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Muhammad Uzair2.webp" alt="Admission Officer - Muhammad Uzair">
              <div class="hover-text"></div>

            </div>
            <div class="team-content">
              <h3 class="title">Muhammad Uzair </h3>
              <span class="post">Admission Officer</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=128" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Shandana.jpg" class="img-fluid" alt="Admission Officer - Shandana Mehwish">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Shandana Mehwish </h3>
              <span class="post">Admission Officer</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=131" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/sanaullahsir.webp" class="img-fluid" alt="Office Assistant - Sana Ullah">
              <div class="hover-text">
                BSCS, Abbottabad University Of Science and Technology
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Sana Ullah </h3>
              <span class="post">Office Assistant </span>
            </div>
          </div>
        </a>
      </div>

      <h2 class="team-heading main-head-2" id="exams-office">Examinations Office</h2>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=32" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Shumaila Malik2.webp" alt="  Controller of Examinations - Shumaila Malik">
              <div class="hover-text">
                PhD Education, Northern University <br> MPhil Education, Northern University <br> MS
                Business
                Administration, Northern University <br> MBA, Northern University
              </div>

            </div>
            <div class="team-content">
              <h3 class="title"> Dr. Shumaila Malik </h3>
              <span class="post">Controller of Examinations</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="Profilenew_Api.php?id=91" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Fuzail2.webp" class="img-fluid"
                alt="Deputy Controller of Examinations Fuzail ur Rehman">
              <div class="hover-text">
                MPhil Education (In-Progress), Northern University <br> MSc Health and Physical Education, Sarhad
                University
                <br> B.Ed, AIOU
                <br> BA, University of the Punjab
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Fuzail ur Rehman </h3>
              <span class="post">Deputy Controller of Examinations</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=40" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Adnan Amin.webp" alt="Assistant Controller of Examinations - Adnan Amin">
              <div class="hover-text">
                MS Business Administration, Northern University <br> MBA Finance,
                Hazara University, Mansehra
                <br> BA Social Science, University of Peshawar
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Adnan Amin </h3>
              <span class="post">Assistant Controller of Examinations</span>
            </div>
          </div>
        </a>
      </div>


      <div class="col-md-3 col-sm-6">
        <a href="Profilenew_Api.php?id=44" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Sadaqat-Iqbal2.webp" class="img-fluid" alt="Office Assistant - Sadaqat Iqbal">
              <div class="hover-text">
                MPhil Urdu, Northern University <br> MA Urdu, Northern University
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Sadaqat Iqbal</h3>
              <span class="post">Office Assistant</span>
            </div>
          </div>
        </a>
      </div>

      <h2 class="team-heading main-head-2" id="qec-office">QEC</h2>
      <div class="col-md-3 col-sm-6">
        <a href="Profilenew_Api.php?id=25" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Mubsir Ahmad (Assistent Professor)2.webp" class="img-fluid"
                alt="Director QEC - Mubashir Ahmad">
              <div class="hover-text">
                PhD Business Administration, SZABIST <br> MS Management Science, COMSATS Institute of IT <br> MBA
                HRM, IMS, University of Peshawar
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Dr. Mubashir Ahmad </h3>
              <span class="post">Director QEC</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="Profilenew_Api.php?id=187" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/ihsann.webp" alt="Deputy Director QEC - Muhammad Ihsan">
              <div class="hover-text">
                MS Management Science, Abasyn University, Islamabad <br> MBA Marketing, NUML University, Islamabad
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Muhammad Ihsan</h3>
              <span class="post">Deputy Director QEC</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="Profilenew_Api.php?id=23" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/anees.webp" alt="Assistant Director QEC - Anees Khan">
              <div class="hover-text">
                BS Computer Science, Northern University
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Anees Khan </h3>
              <span class="post">Assistant Director QEC</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=46" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Usman yar (security).webp" alt="Office Assistant - Usman Yar Khan">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Usman Yar Khan </h3>
              <span class="post">Office Assistant</span>
            </div>
          </div>
        </a>
      </div>

      <h2 class="team-heading main-head-2" id="asr-office">AS&R</h2>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=14" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/DrKhurramJ.webp" class="img-fluid" alt="Director BASR - Dr. Khurram Javid">
              <div class="hover-text">
                PhD Applied Mathematics, IIUI <br> MS Applied Mathematics, IIUI <br> MSc Mathematics, IIUI <br> BSc
                Mathematics, Asghar Mall Degree College
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Dr. Khurram Javid </h3>
              <span class="post">Director AS&R</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=15" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/FiazzMath.webp" class="img-fluid"
                alt="Assistant Director BASR - Fiaz ur Rehman">
              <div class="hover-text">
                MPhil Applied Mathematics, Northern University <br> MSc Mathematics, IIUI <br> BSc Double Mathematics and
                Physics, Asghar Mall Degree College
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Fiaz ur Rehman </h3>
              <span class="post">Assistant Director AS&R</span>
            </div>
          </div>
        </a>
      </div>

      <h2 class="team-heading main-head-2" id="allied-health">Allied Health Department</h2>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=100" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/mehik.webp" class="img-fluid"
                alt="HoD Allied Health / Lecturer - Mehik Ikram">
              <div class="hover-text">
                MPhil Molecular Biology and Genetics, Khyber Medical University <br> BS Medical Laboratory
                Technology (MLT), Khyber Medical University
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Mehik Ikram </h3>
              <span class="post">Assistant Professor</span>
            </div>
          </div>
        </a>
      </div>

      <!--<div class="col-md-3 col-sm-6">-->
      <!--  <a href="/Profilenew_Api.php?id=147" class="team-link" style="text-decoration: none; color: inherit;">-->
      <!--    <div class="our-team clickable">-->
      <!--      <div class="pic">-->
      <!--        <img src="assets/img/faculty/aziz.webp"-->
      <!--          alt="Coordinator Allied Health / Junior Lecturer - Abdul Majeed">-->
      <!--        <div class="hover-text">-->
      <!--          MPhil Molecular Biology, Islamia College University, <br>-->
      <!--          BS Medical Laboratory Technology, Khyber Medical University Peshawar-->
      <!--        </div>-->
      <!--      </div>-->
      <!--      <div class="team-content">-->
      <!--        <h3 class="title"> Aziz ur Rehman </h3>-->
      <!--        <span class="post"> Lecturer</span>-->
      <!--      </div>-->
      <!--    </div>-->
      <!--  </a>-->
      <!--</div>-->

      <!--<div class="col-md-3 col-sm-6">-->
      <!--  <a href="/Profilenew_Api.php?id=140" class="team-link" style="text-decoration: none; color: inherit;">-->
      <!--    <div class="our-team clickable">-->
      <!--      <div class="pic">-->
      <!--        <img src="assets/img/faculty/abdulhanan.webp"-->
      <!--          alt="Coordinator Allied Health / Junior Lecturer - Abdul Majeed">-->
      <!--        <div class="hover-text">-->
      <!--          MS Medical Laboratory Sciences, Riphah University, <br>-->
      <!--          BS Medical Laboratory Technology, Sarhad University of Information & Technology-->
      <!--        </div>-->
      <!--      </div>-->
      <!--      <div class="team-content">-->
      <!--        <h3 class="title"> Abdul Hanan </h3>-->
      <!--        <span class="post"> Lecturer</span>-->
      <!--      </div>-->
      <!--    </div>-->
      <!--  </a>-->
      <!--</div>-->

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=139" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/sharafatkhan.webp"
                alt="Coordinator Allied Health / Junior Lecturer - Abdul Majeed">
              <div class="hover-text">
                MS Anesthesia, Superior University <br>
                MS Public Health,
                Abbotabad University of Science & Technology, <br>
                BS Anesthesia,
                Khyber Medical University
              </div>
            </div>
            <div class="team-content">
              <h3 class="title"> Sharafat Khan </h3>
              <span class="post"> Lecturer</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=154" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Saqibullah.webp"
                alt="Coordinator Allied Health / Junior Lecturer - Abdul Majeed">
              <div class="hover-text">
                MPhil Biochemistry, Abdul Wali Khan University, Mardan<br>
                BS Medical Laboratory Technology, Khyber Medical University, Peshawar
              </div>
            </div>
            <div class="team-content">
              <h3 class="title"> Saqib Ullah </h3>
              <span class="post"> Lecturer</span>
            </div>
          </div>
        </a>
      </div>
      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Loqman.webp"
                alt="Coordinator Allied Health / Junior Lecturer - Abdul Majeed">
              <div class="hover-text">
                MS Allied Health Sciences, Superior University, Lahore,<br>
                BS Radiology Technology, Iqra National University, Peshawar.

              </div>


            </div>
            <div class="team-content">
              <h3 class="title"> Loqman Shah </h3>
              <span class="post"> Lecturer</span>
            </div>
          </div>
        </a>
      </div>
      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=145" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/shayan1.webp"
                alt="Coordinator Allied Health / Junior Lecturer - Abdul Majeed">
              <div class="hover-text">
                BS Radiology, Khyber Medical University, Peshawar
              </div>
            </div>
            <div class="team-content">
              <h3 class="title"> Shayan Khan Khattak </h3>
              <span class="post"> Junior Lecturer</span>
            </div>
          </div>
        </a>
      </div>

      <!--<div class="col-md-3 col-sm-6">-->
      <!--  <a href="/Profilenew_Api.php?id=92" class="team-link" style="text-decoration: none; color: inherit;">-->
      <!--    <div class="our-team clickable">-->
      <!--      <div class="pic">-->
      <!--        <img src="assets/img/faculty/majeed.webp"-->
      <!--          alt="Coordinator Allied Health / Junior Lecturer - Abdul Majeed">-->
      <!--        <div class="hover-text">-->
      <!--          BS Medical Laboratory Technology (MLT), Khyber Medical University-->
      <!--        </div>-->
      <!--      </div>-->
      <!--      <div class="team-content">-->
      <!--        <h3 class="title">Abdul Majeed </h3>-->
      <!--        <span class="post">Coordinator Allied Health / Junior Lecturer</span>-->
      <!--      </div>-->
      <!--    </div>-->
      <!--  </a>-->
      <!--</div>-->

      <div class="col-md-3 col-sm-6">
        <a href="Profilenew_Api.php?id=111" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/saqibb.webp" alt="Junior Lecturer - Muhammad Saqib">
              <div class="hover-text">
                BS Anesthesia Technology, Khyber Medical University
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Muhammad Saqib</h3>
              <span class="post">Junior Lecturer</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="Profilenew_Api.php?id=117" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/mansoor.webp" alt="Lab Assistant - Muhammad Mansoor">
              <div class="hover-text">
                BSc Botany & Zoology, University of Peshawar<br />
                Diploma Anesthesia, Swabi
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Muhammad Mansoor</h3>
              <span class="post">Lab Assistant</span>
            </div>
          </div>
        </a>
      </div>

      <!--<div class="col-md-3 col-sm-6">-->
      <!--  <a href="/Profilenew_Api.php?id=173" class="team-link" style="text-decoration: none; color: inherit;">-->
      <!--    <div class="our-team clickable">-->
      <!--      <div class="pic">-->
      <!--        <img src="assets/img/faculty/Zulfiqar sahab.webp" class="img-fluid"-->
      <!--          alt="Lab Assistant - Zulfiqar">-->
      <!--        <div class="hover-text">-->
      <!--          BA, University of Peshawar <br> Diploma in Ophthalmic Tech, HMC, Peshawar-->
      <!--        </div>-->
      <!--      </div>-->
      <!--      <div class="team-content text-center">-->
      <!--        <h3 class="title">Zulfiqar Ahmed</h3>-->
      <!--        <span class="post">Lab Assistant</span>-->
      <!--      </div>-->
      <!--    </div>-->
      <!--  </a>-->
      <!--</div>-->

      <h2 class="team-heading main-head-2" id="business-admin">Business Administration Department</h2>

      <div class="col-md-3 col-sm-6">
        <a href="Profilenew_Api.php?id=25" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Mubsir Ahmad (Assistent Professor)2.webp" class="img-fluid"
                alt="HoD BA / Assistant Professor - Mubashir Ahmad">
              <div class="hover-text">
                PhD Business Administration, SZABIST <br> MS Management Science, COMSATS Institute of IT <br> MBA
                HRM, IMS, University of Peshawar
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Dr. Mubashir Ahmad </h3>
              <span class="post">HoD BA / Assistant Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=175" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Dr. M. Ahmed .webp" class="img-fluid"
                alt=" Assistant Professor - Muhammad Ahmad">
              <div class="hover-text">
                PhD Business Administration, Government College University <br> MPhil Finance, COMSATS University <br>
                FCMA, Institute of Ccost and Management Accountant
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Dr. Muhammad Ahmad </h3>
              <span class="post">Assistant Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=176" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Fatiullah.webp" class="img-fluid"
                alt=" Assistant Professor - Dr.Fathullah Jan">
              <div class="hover-text">
                PhD Management Sciences, Abdul Wali Khan University Mardan <br>MBA , University of Peshawar <br>
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Dr.Fateh ullah Jan </h3>
              <span class="post">Assistant Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=28" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Khurram Shahzad2.webp" class="img-fluid"
                alt="Assistant Professor - Khurram Shahzad">
              <div class="hover-text">
                PhD Management Science (In-Progress), Qurtuba University <br> MS Business Administration, Northern
                University <br>
                MBA, Northern University
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Khurram Shahzad </h3>
              <span class="post">Assistant Professor</span>
            </div>
          </div>
        </a>
      </div>
      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=32" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Shumaila Malik2.webp" alt="Assistant Officer - Shumaila Malik">
              <div class="hover-text">
                PhD Education, Northern University <br> MPhil Education, Northern University <br> MS
                Business
                Administration, Northern University <br> MBA, Northern University
              </div>
            </div>
            <div class="team-content">
              <h3 class="title"> Dr. Shumaila Malik </h3>
              <span class="post">Assistant Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=38" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Fazal Hussain-4.webp" alt="Lecturer - Fazal Hussain">
              <div class="hover-text">
                PhD Management Sciences Finance (In-Progress), Abdul Wali Khan University<br>
                MS Management Sciences Finance, Abdul Wali Khan University
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Fazal Hussain </h3>
              <span class="post">Lecturer</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=27" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Abid Jamil2.webp" alt="Lecturer - Abid Jamil">
              <div class="hover-text">
                PhD Education (In-Progress), Northern University <br> MS Business Administration, Northern University <br>
                MSc Economics and Finance, IIUI <br> MSc HRM, VU
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Abid Jamil </h3>
              <span class="post">Lecturer </span>
            </div>
          </div>
        </a>
      </div>

      <h2 class="team-heading main-head-2" id="computer-science">Computer Science Department</h2>

      <div class="col-md-3 col-sm-6">
        <a href="Profilenew_Api.php?id=107" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Dr Shoaib Munawar.webp"
                alt="Dean FEIT / Assistant Professor - Dr. Shoaib Munawar">
              <div class="hover-text">
                PhD Electrical and Computer Engineering, IIUI <br> MS Electrical Engineering, UET <br> BS Electrical
                Engineering, University of WAH
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Dr. Shoaib Munawar</h3>
              <span class="post">Dean FEIT / Assistant Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=169" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/MrAhsan.webp" alt="Dean FAS / Dean FS -Muhammad Ahsan ">
              <div class="hover-text">
                PhD Computer Science (In-Progress), <br>
                MSCS, Nust Islamabad,<br>
                MCS, IIUI,
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Muhammad Ahsan </h3>
              <span class="post">Associate Dean FEIT / Assistant Professor
              </span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=20" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Muhammad-Athar2.webp" alt="HoD CS/Assistant Professor - Muhammad Athar ">
              <div class="hover-text">
                PhD Computer Science (In-Progress), UET <br> MS Computer Science, UMT <br> BS Computer Science, AIOU <br>
              </div>
            </div>
            <div class="team-content">
              <h3 class="title"> Muhammad Athar </h3>
              <span class="post">HoD CS / Assistant Professor</span>
            </div>
          </div>
        </a>
      </div>
      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=180" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/drRizwan.webp" alt="Assistant Professor - Dr. Ramzan ">
              <div class="hover-text" style="font-size: 11.75px;">
                PhD Computer Science, Comsats University Islamabad<br> MS EE Computer Engineering, Comsats University Islamabad<br>MS Computer Science, Northern University Nowshera<br> Bachelor Of Technology, University of Engineering and Technology, Lahore

              </div>
            </div>
            <div class="team-content">
              <h3 class="title"> Dr. Muhammad Ramzan</h3>
              <span class="post">Assistant Professor</span>
            </div>
          </div>
        </a>
      </div>
      
      
      
      <div class="col-md-3 col-sm-6">
        <a href="" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/NaseerSb.webp" alt="Assistant Professor - Dr Naseer Ahmed">
              <div class="hover-text">
                PhD Computer Science, CUST<br />
                MSCS, MAJU<br />
                MCS,  IU
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Dr. Naseer Ahmed </h3>
              <span class="post">Assistant Professor</span>
            </div>
          </div>
        </a>
      </div>
      
      
      
      
      
      
      <!--<div class="col-md-3 col-sm-6">-->
      <!--  <a href="/Profilenew_Api.php?id=144" class="team-link" style="text-decoration: none; color: inherit;">-->
      <!--    <div class="our-team clickable">-->
      <!--      <div class="pic">-->
      <!--        <img src="assets/img/faculty/zeeshan.webp" alt="Assistant Professor - Dr Shehzad Hameed">-->
      <!--        <div class="hover-text">-->
      <!--          PhD Computer Architecture, <br>-->
      <!--          MS Computer Systems Engineering, <br>-->
      <!--          BS Electronics Engineering-->
      <!--        </div>-->
      <!--      </div>-->
      <!--      <div class="team-content">-->
      <!--        <h3 class="title">Dr. Zeeshan Najam </h3>-->
      <!--        <span class="post">Associate Professor</span>-->
      <!--      </div>-->
      <!--    </div>-->
      <!--  </a>-->
      <!--</div>-->

      <!--<div class="col-md-3 col-sm-6">-->
      <!--  <a href="#" class="team-link" style="text-decoration: none; color: inherit;">-->
      <!--    <div class="our-team clickable">-->
      <!--      <div class="pic">-->
      <!--        <img src="assets/img/faculty/NaseerSb.jpg" alt="Dr. Naseer Ahmed Sajid">-->
      <!--        <div class="hover-text">-->
      <!--          PhD Computer Science, CUST <br> MS Computer Science, MAJU <br> MCS Computer Science, IU-->
      <!--        </div>-->
      <!--      </div>-->
      <!--      <div class="team-content">-->
      <!--        <h3 class="title">Dr. Naseer Ahmed Sajid</h3>-->
      <!--        <span class="post">Assistant Professor</span>-->
      <!--      </div>-->
      <!--    </div>-->
      <!--  </a>-->
      <!--</div>-->

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=110" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Dr Shehzad Hameed.webp" alt="Assistant Professor - Dr Shehzad Hameed">
              <div class="hover-text">
                PhD, Quaid-i-Azam University Islamabad<br />MS CS,
                Gandhara University Peshawar <br /> MSc, University of Peshawar
                <br />BSc University of Peshawar
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Dr. Shehzad Hameed </h3>
              <span class="post">Assistant Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=183" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/komal.webp" alt="Lecturer - Komal khan ">
              <div class="hover-text">
                MSSE, Northwestern Polytechnical University Xi'an,<br>
                BSSE, Comsats University Islamabad,<br>
                B.ED, Allama Iqbal Open University Islamabad
              </div>
            </div>
            <div class="team-content">
              <h3 class="title"> Komal Fatima</h3>
              <span class="post">Lecturer</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=22" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Abdul-Rehman2.webp" alt="Lecturer - Abdul Rehman">
              <div class="hover-text">
                MS Computer Science, Iqra University <br> MCS Computer Science, BIIT, PMAS-AAUR
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Abdul Rehman </h3>
              <span class="post">Lecturer</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="Profilenew_Api.php?id=90" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/alisir.webp" alt="Lecturer - Muhammad Ali">
              <div class="hover-text">
                MS Information Technology, Quaid e Azam University <br> BS Information Technology, Quaid-i-Azam
                University
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Muhammad Ali </h3>
              <span class="post">Lecturer</span>
            </div>
          </div>
        </a>
      </div>

      <!--<div class="col-md-3 col-sm-6">-->
      <!--  <a href="Profilenew_Api.php?id=159" class="team-link" style="text-decoration: none; color: inherit;">-->
      <!--    <div class="our-team clickable">-->
      <!--      <div class="pic">-->
      <!--        <img src="assets/img/faculty/ramzan.webp" alt="Lecturer - Muhammad Ali">-->
      <!--        <div class="hover-text">-->
      <!--          MSCS, PMAS <br>-->
      <!--          BSCS, BIIT-->
      <!--        </div>-->
      <!--      </div>-->
      <!--      <div class="team-content">-->
      <!--        <h3 class="title">Muhammad Ramzan </h3>-->
      <!--        <span class="post">Lecturer</span>-->
      <!--      </div>-->
      <!--    </div>-->
      <!--  </a>-->
      <!--</div>-->

      <div class="col-md-3 col-sm-6">
        <a href="Profilenew_Api.php?id=116" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/naveedd1.webp" class="img-fluid" alt="Junior Lecturer - Naveed Ahmed">
              <div class="hover-text">
                MS, University of Chemical Technology Beijing, China <br>BS, Islamia College University
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Naveed Ahmed </h3>
              <span class="post">Lecturer</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="Profilenew_Api.php?id=142" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/junaidiqbal.webp" class="img-fluid" alt="Junior Lecturer - Naveed Ahmed">
              <div class="hover-text">
                MSCS, Kohat University of Science and Technology <br>
                BSCS, Comsats University, Islamabad.
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Junaid Iqbal </h3>
              <span class="post">Lecturer</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=143" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/junaidyousaf.webp" class="img-fluid" alt="Junior Lecturer - Naveed Ahmed">
              <div class="hover-text">
                MS Computer Science, GIKI<br>
                BS Software Engineering,<br> Islamia College
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Junaid Yousaf </h3>
              <span class="post">Lecturer</span>
            </div>
          </div>
        </a>
      </div>
<!--new record-->
  <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=1653" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/dummy.webp" alt="Lecturer - Muhammad Zareen ">
              <div class="hover-text">
                   MSCS, Abasyn University Peshawar,
               <br>
               BSCS, Northern University Nowshera<br>
               
              </div>
            </div> 
            <div class="team-content">
              <h3 class="title">Muhammad Zareen</h3>
              <span class="post">Lecturer</span>
            </div>
          </div>
        </a>
      </div>
<!--new profiles uzair-->

  <!--<div class="col-md-3 col-sm-6">-->
  <!--      <a href="/Profilenew_Api.php?id=" class="team-link" style="text-decoration: none; color: inherit;">-->
  <!--        <div class="our-team clickable">-->
  <!--          <div class="pic">-->
  <!--            <img src="assets/img/faculty/.webp" alt="Lecturer - Ramzan khan ">-->
  <!--            <div class="hover-text">-->
  <!--              MSCS, Arid Agriculture University Rawalpindi,<br>-->
               
  <!--              BSCS, Arid Agriculture University Rawalpindi-->
  <!--            </div>-->
  <!--          </div>-->
  <!--          <div class="team-content">-->
  <!--            <h3 class="title">Hafiz Muhammad Ramzan Aslam</h3>-->
  <!--            <span class="post">Lecturer</span>-->
  <!--          </div>-->
  <!--        </div>-->
  <!--      </a>-->
  <!--    </div>-->
  <div class="col-md-3 col-sm-6">
    <a href="/Profilenew_Api.php?id=" class="team-link" style="text-decoration: none; color: inherit;">
        <div class="our-team clickable">
            <div class="pic">
                <img src="assets/img/faculty/dummy.webp"
                     alt="Lecturer - Ramzan Khan"
                     onerror="this.onerror=null; this.src='assets/img/avatar.png';">

                <div class="hover-text">
                    MSCS, Arid Agriculture University Rawalpindi,<br>
                    BSCS, Arid Agriculture University Rawalpindi
                </div>
            </div>

            <div class="team-content">
                <h3 class="title">Hafiz Muhammad Ramzan Aslam</h3>
                <span class="post">Lecturer</span>
            </div>
        </div>
    </a>
</div>

 <div class="col-md-3 col-sm-6">
    <a class="team-link text-decoration-none text-dark">
        <div class="our-team clickable">

            <div class="pic">
                <img src="./assets/img/faculty/AmirHayat.webp"
                     alt="Amir Hayat"
                     class="img-fluid"
                     style="width:100%; height:300px; object-fit:cover;"
                     onerror="this.src='assets/img/default-user.png';">

                <div class="hover-text">
                    BSCS,
                    Abdul Wali Khan University Mardan
                </div>
            </div>

            <div class="team-content text-center">
                <h3 class="title">Amir Hayat</h3>
                <span class="post">Junior Lecturer</span>
            </div>

        </div>
    </a>
</div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=23" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/anees.webp" alt="Junior Lecturer - Anees Khan">
              <div class="hover-text">
                BSCS , Northern University
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Anees Khan </h3>
              <span class="post">Junior Lecturer</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="Profilenew_Api.php?id=39" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/haseen.webp" class="img-fluid" alt="Junior Lecturer - Haseen Ali">
              <div class="hover-text">
                BSCS , Abbotabad University of Science and Technology
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Haseen Ali </h3>
              <span class="post">Junior Lecturer</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=149" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/hammad1.webp" class="img-fluid" alt="Junior Lecturer - Haseen Ali">
              <div class="hover-text">
                MSCS (In-Progress), Institute of Management Sciences<br>
                BSCS, University of Swabi
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Hammad Ahmad </h3>
              <span class="post">Junior Lecturer</span>
            </div>
          </div>
        </a>
      </div>

    

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=161" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/mubashir1.webp" class="img-fluid" alt="Office Assistant - Sana Ullah">
              <div class="hover-text">
                BSCS, BIIT
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title"> Muhammad Mubashir </h3>
              <span class="post">Junior Lecturer</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="Profilenew_Api.php?id=131" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/sanaullahsir.webp" class="img-fluid" alt="Office Assistant - Sana Ullah">
              <div class="hover-text">
                BSCS, Abbottabad University Of Science and Technology
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Sana Ullah </h3>
              <span class="post">Junior Lecturer</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="Profilenew_Api.php?id=130" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/alyan1.jpg" class="img-fluid" alt="Junior Lecturer - Syed Alyan ud Din">
              <div class="hover-text">
                BS Computer Science, Northern University
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Syed Alyan ud Din </h3>
              <span class="post">Junior Lecturer</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=83" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Haider Ali2.webp" class="img-fluid" alt="Junior Lecturer - Haider Ali">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Haider Ali </h3>
              <span class="post">Lab Assistant</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=106" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Saif ( lab assistant ).jpg" class="img-fluid" alt="Saif ur Rehman">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Saif ur Rehman </h3>
              <span class="post">Lab Assistant</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=170" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/sanad.webp" class="img-fluid" alt="Saif ur Rehman">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Sanaad Ali Shah </h3>
              <span class="post">Lab Assistant</span>
            </div>
          </div>
        </a>
      </div>




      <h2 class="team-heading main-head-2" id="education-dept">Education Department</h2>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=17" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Dr. M Naeemullah.webp"
                alt="HoD Education/Professor - Dr. Muhammad Naeemullah ">
              <div class="hover-text">
                PhD Education, PMAS-AAUR <br> MA English, University of the Punjab <br> B.Ed, University of the Punjab
                <br>
                BSc, University of the Punjab
              </div>
            </div>
            <div class="team-content">
              <h3 class="title"> Prof. Dr. M Naeemullah </h3>
              <span class="post"> Dean FASS / Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=18" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Sajid Rehman-2.webp" alt="Assistant Professor - Dr. Sajid Rehman">
              <div class="hover-text">
                PhD Education, PMAS-AAUR <br> MSc Economics, AIOU <br> B.Ed, University of the Punjab <br> BA,
                University of the Punjab
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Dr. Sajid Rehman </h3>
              <span class="post">HoD Education / Assistant Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=16" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Rabia Tabassum.webp" class="img-fluid" alt="Professor - Dr. Rabia Tabassum">
              <div class="hover-text">
                PhD Education, PMAS-AAUR <br> M.Ed, University of the Punjab <br> B.Ed, Gomal University <br> BSc,
                Peshawar University
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Prof. Dr. Rabia Tabassum </h3>
              <span class="post">Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <!--<a href="/Profilenew_Api.php?id=96" class="team-link" style="text-decoration: none; color: inherit;">-->
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Iqbal Majoka2.webp" alt="Professor - Dr. Iqbal Majoka">
              <div class="hover-text">
                PhD Education, PMAS-AAUR <br> MSc Mathematics, University Of Karachi <br> M.Ed, PMAS-AAUR <br> B.Ed,
                University of the Punjab
                <br> BSc, University of the Punjab
              </div>
            </div>
            <div class="team-content">
              <h3 class="title"> Prof. Dr. Iqbal Majoka </h3>
              <span class="post">Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=77" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Jamil Bajwa2.webp" alt="Professor - Dr. M Jamil Bajwa">
              <div class="hover-text">
                PhD Education, Northern University <br> MA Education, University of the Punjab <br> MA Assessment and
                Evaluation, University of Melbourne <br> BA, University of the Punjab
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Prof. Dr. M Jamil Bajwa </h3>
              <span class="post"> Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <!--<a href="/Profilenew_Api.php?id=171" class="team-link" style="text-decoration: none; color: inherit;">-->
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/drjavid.webp" alt="">
              <div class="hover-text">
                Post-Doctoral Fellowship<br>
                Specialization, Higher Education Management,<br> University of Glasgow, <br>
                PhD Education,<br> NUML, Islamabad<br>
                MIT, PMAS Arid Agriculture University, Rawalpindi<br>
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Prof. Dr. Javid Iqbal </h3>
              <span class="post"> Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <!--<a href="/Profilenew_Api.php?id=152" class="team-link" style="text-decoration: none; color: inherit;">-->
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/drsamia.webp" class="img-fluid" alt="Professor - Dr. Rabia Tabassum">
              <div class="hover-text">
                Doctorate in Education, Northeastern University, Boston, USA <br>
                Master of Education, FCE, H-9, Islamabad, <br>
                Master of Science (Physics), <br> University of the Punjab, Lahore
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Prof. Dr. Samia Dogar </h3>
              <span class="post">Adjunct Faculty</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=78" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Basharat2.webp" alt="Assistant Professor - Dr. M Basharat">
              <div class="hover-text">
                PhD Education, AIOU <br> MPhil Education, AIOU <br> M.Ed, AIOU <br> MA Urdu,
                Balochistan University <br> MA English, Federal Urdu University<br> MA Islamiyat, <br> Baha-Ud-Din
                Zakariya University
              </div>
            </div>
            <div class="team-content">
              <h3 class="title"> Dr. M Basharat</h3>
              <span class="post">Assistant Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=32" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Shumaila Malik2.webp" alt="Assistant Officer - Shumaila Malik">
              <div class="hover-text">
                PhD Education, Northern University <br> MPhil Education, Northern University <br> MS
                Business
                Administration, Northern University <br> MBA, Northern University
              </div>
            </div>
            <div class="team-content">
              <h3 class="title"> Dr. Shumaila Malik </h3>
              <span class="post">Assistant Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <!--<a href="/Profilenew_Api.php?id=31" class="team-link" style="text-decoration: none; color: inherit;">-->
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Noor Muhammad2.webp" class="img-fluid"
                alt="Adjunct Faculty - Dr. Noor Muhammad">
              <div class="hover-text">
                PhD Education, Northern University <br> MS Education, Northern University <br> MA Political Science,
                <br> MSc Economics, University of Peshawar <br> B.Ed, AIOU <br> BSc, University of Peshawar
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Dr. Noor Muhammad </h3>
              <span class="post">Adjunct Faculty</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=114" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Shuaib sb.webp" class="img-fluid" alt="Adjunct Faculty - Dr. Muhammad Shuaib">
              <div class="hover-text">
                PhD Education, Northern University <br> M.Ed Education, Northern University <br> B.Ed, University of
                Peshawar
                <br> MA English, University of Malakand <br> BA, University of Peshawar
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Dr. Muhammad Shuaib</h3>
              <span class="post">Adjunct Faculty</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="Profilenew_Api.php?id=79" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Muhammad Rauf2.webp" class="img-fluid" alt="Office Assistant - Muhammad Rauf">
              <div class="hover-text">
                MPhill Education, Northern University, Nowshera<br> M.A ,AKWU Mardan
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Muhammad Rauf</h3>
              <span class="post">Office Assistant</span>
            </div>
          </div>
        </a>
      </div>

      <h2 class="team-heading main-head-2" id="english-dept">English Department</h2>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=135" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/ifti1.webp" alt="Assistant Professor - Dr. Iftikhar">
              <div class="hover-text" style="font-size:13px">
                PhD English Applied Linguistics, University of Science & Technology, <br>
                Master of TEFL Teaching English as a Foreign Language, Allama Iqbal Open University, <br>
                Master of Education Teacher Education, Allama Iqbal Open University, <br>
              </div>
            </div>
            <div class="team-content">
              <h3 class="title"> Dr. Iftikhar Alam</h3>
              <span class="post"> HoD PhD English / Assistant Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=9" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Maratab ali-4.webp" alt="HoD English / Assistant Professor - Maratab Ali">
              <div class="hover-text">
                MPhil English, LEADS University, Lahore <br> MA English, University of Sarghoda
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Maratab Ali </h3>
              <span class="post"> HoD English / Assistant Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=162" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/englishasif.web" alt="HoD English / Assistant Professor - Dr Muhammad Nawaz">
              <div class="hover-text">
                PhD English,
                Foundation University,<br>
                MS Linguistics & Literature,
                Air University,<br>
                MA English Linguistics & Literature,
                NUML<br>
                BS,
                Punjab University
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Dr. Muhammad Asif Gul </h3>
              <span class="post">Associate Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=129" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/nawazz.jpg" alt="HoD English / Assistant Professor - Dr Muhammad Nawaz">
              <div class="hover-text">
                PhD English, Imperial University<br>MPhil English, Riphah University, Lahore <br> MA English, Numl
                University
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Dr. Muhammad Nawaz </h3>
              <span class="post">Associate Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=102" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Dr. Muhammad Khan2.webp" alt="Assistant Professor - Dr. Muhammad Khan">
              <div class="hover-text">
                PhD English, NUML University <br> MPhil English, NUML University <br> MA English, University of Punjab
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Dr. Muhammad Khan </h3>
              <span class="post">Assistant Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/mehwish.png" class="img-fluid" alt="Assistant Professor - Dr. Mehwish Shamim">
              <div class="hover-text" style="font-size:10.75px">
                PhD English Linguistics, <br>
                Air University, Islamabad <br>
                MPhil English Linguistics, <br>
                NCBA&E, Bahawalpur <br>
                MA English,<br>
                Islamia University, Bahawalpur<br>
                MA TEFL,<br>
                AIOU<br>
                BA,<br>
                Islamia University, Bahawalpur<br>
                B.Ed,<br>
                Islamia University, Bahawalpur
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Dr. Mehwish Shamim </h3>
              <span class="post">Assistant Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="Profilenew_Api.php?id=174" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Dr.NidaMNsoor.webp" alt="Assistant Professor - Dr. Nida Mansoor">
              <div class="hover-text">
                PhD English Literature,Muslim Youth University, <br>
                MPhil English Literature, NCBA&E, Multan, <br>
                MA English, University of Education<br>
              </div>
            </div>
            <div class="team-content">
              <h3 class="title"> Dr. Nida Masroor</h3>
              <span class="post"> Assistant Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <!--<a href="/Profilenew_Api.php?id=138" class="team-link" style="text-decoration: none; color: inherit;">-->
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/qayum.webp" alt="Assistant Professor - Dr. Muhammad Khan">
              <div class="hover-text">
                PhD Linguistics and Literature, Air University, Islamabad, <br>
                MPhil, National University of Modern Languages, Islamabad, <br>
                MA English, University of the Punjab, <br>
                BA, University of the Punjab
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Dr. Abdul Qayyum Sahar </h3>
              <span class="post"> Adjunct Faculty
              </span>
            </div>
          </div>
        </a>
      </div>
      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=85" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Sir Saead ur rehman-3.webp" alt="Lecturer - Saeed ur Rehman">
              <div class="hover-text">
                PhD English, <br> Qurtuba University <br>
                MPhil English Literature, Qurtuba University <br>
                PGD (TEFL), NUML University <br>
                BA English (Advance), University of Peshawar
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Dr. Saeed ur Rehman </h3>
              <span class="post">Assistant Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="Profilenew_Api.php?id=8" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Syed Ikram ul Haq.webp" alt="Assistant Professor - Syed Ikram ul Haq">
              <div class="hover-text">
                PhD (In-Progress), Qurtuba University <br>
                MPhil English, Qurtuba University <br>
                MA English, University of Peshawar <br>
                BA, University of Peshawar
              </div>
            </div>
            <div class="team-content">
              <h3 class="title"> Syed Ikram ul Haq </h3>
              <span class="post">Assistant Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=86" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Dr Khalid Zaman.webp" alt="Assistant Professor - Khalid Mehmood Zaman">
              <div class="hover-text">
                MPhil English, University of Lahore <br> MA English, Islamia University Bahawalpur
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Khalid Mehmood Zaman </h3>
              <span class="post">Assistant Professor</span>
            </div>
          </div>
        </a>
      </div>

      

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=157" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/yusra.webp" alt="Lecturer -Yusra Mukhtar">
              <div class="hover-text">
                MPhil English, Abdul Wali Khan University Mardan <br>
                BS English, Abdul Wali Khan University Mardan
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Yusra Mukhtar </h3>
              <span class="post">Lecturer</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=115" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Omaima.webp" alt="Receptionist - Omaima Salar">
              <div class="hover-text">
                MPhil English (In-Progress), Northern University
                <br>BS, Malakand University
              </div>
            </div>
            <div class="team-content">
              <h3 class="title"> Omaima Salar </h3>
              <span class="post"> Junior Lecturer / Receptionist</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=81" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/ihsan2.webp" class="img-fluid" alt="Office Assistant - Ihsan Ul Mulk">
              <div class="hover-text">
                MA Islamic Studies, Abdul Wali Khan University <br>
                BA in Arts, Abdul Wali Khan University
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Ihsan Ul Mulk</h3>
              <span class="post">Office Assistant</span>
            </div>
          </div>
        </a>
      </div>

      <h2 class="team-heading main-head-2" id="environmental-science"> Environmental Sciences Department</h2>

      <div class="col-md-3 col-sm-6">
        <a href="Profilenew_Api.php?id=155" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/khattak.webp" class="img-fluid"
                alt="HoD Allied Health / Lecturer - Mehik Ikram">
              <div class="hover-text">
                PhD Environmental Sciences, Quaid-i-Azam University Islamabad, <br>
                MPhil Environmental Sciences, Quaid-i-Azam University Islamabad, <br>
                BS Environmental Sciences, University of Peshawar
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Dr Junaid Ali Khattak </h3>
              <span class="post">HoD Envir. Science / Assistant Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">

        <a href="/Profilenew_Api.php?id=163" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/tauseefanwar.webp" class="img-fluid"
                alt="HoD Allied Health / Lecturer - Mehik Ikram">
              <div class="hover-text">
                PhD Environmental Education and Management (In-Progress), Near East International University,<br>
                MPhil Environmental Sciences, Northern University,<br>
                BS Environmental Sciences, University of Peshawar
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Tauseef Anwar </h3>
              <span class="post"> Lecturer</span>
            </div>
          </div>
        </a>
      </div>

      <h2 class="team-heading main-head-2" id="mathematics-dept">Mathematics Department</h2>


      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=13" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Mohsin Raza.webp" alt="Dean FAS / Dean FS - Dr. Mohsin Raza">
              <div class="hover-text">
                PhD Applied Mathematics, IIUI <br> MS Applied Mathematics, IIUI <br> BS Mathematics, Comsats Institute of Information Technology
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Dr. Mohsin Raza</h3>
              <span class="post">Rector / Dean FAS / Dean FS</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=14" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/DrKhurramJ.webp" class="img-fluid"
                alt="HoD Mathemathics/Associate Professor - Dr. Khurram Javid">
              <div class="hover-text">
                PhD Applied Mathematics, IIUI <br> MS Applied Mathematics, IIUI <br> MSc Mathematics, IIUI <br> BSc
                Mathematics,
                Asghar Mall Degree College
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Dr. Khurram Javid </h3>
              <span class="post">HoD Mathematics/ Associate Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=119" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Dr Asif.webp" alt="Associate Professor - Dr. M Asif Javed">
              <div class="hover-text">
                PhD Applied Mathematics,
                IIUI<br>
                MPhil Applied Mathematics, IIUI<br>
                MSc Mathematics, IIUI<br>
                BSc Mathematics, University of the Punjab
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Dr. M Asif Javed
              </h3>
              <span class="post">Associate Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=137" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/sajjadmaths.webp" class="img-fluid" alt="Lecturer - Fiaz ur Rehman">
              <div class="hover-text">
                PhD Mathematics, Hazara University <br> M.Phil Mathematics, Hazara University <br> M.Sc Mathematics, University of Science and Technology <br>B.Sc Mathematics & Physics, University of Science and Technology
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Dr. Muhammad Sajjad </h3>
              <span class="post">Assistant Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=15" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/FiazzMath.webp" class="img-fluid" alt="Lecturer - Fiaz ur Rehman">
              <div class="hover-text">
                MPhil Applied Mathematics, Northern University <br> MSc Mathematics, IIUI <br> BSc Double Mathematics and
                Physics, Asghar Mall Degree College
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Fiaz ur Rehman </h3>
              <span class="post">Lecturer</span>
            </div>
          </div>
        </a>
      </div>

      <h2 class="team-heading main-head-2" id="nursing-dept">Nursing Department</h2>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=88" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/pathan.webp" alt="HoD Nursing/Assistant Professor - Sana Ullah Yousufzai">
              <div class="hover-text">
                PhD (In-Progress), Northern University <br> MS Nursing, Institute of Nursing Sciences Khyber Medical University<br> BS Nursing, Institute of Nursing Sciences Khyber Medical University <br>
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Sana Ullah Yousufzai </h3>
              <span class="post">HoD Nursing / Assistant Professor </span>
            </div>
          </div>
        </a>
      </div>

      <!--<div class="col-md-3 col-sm-6">-->
      <!--  <a href="/Profilenew_Api.php?id=156" class="team-link" style="text-decoration: none; color: inherit;">-->
      <!--    <div class="our-team clickable">-->
      <!--      <div class="pic">-->
      <!--        <img src="assets/img/faculty/bilal.webp" class="img-fluid" alt="Assistant Professor - Hina Munir">-->
      <!--        <div class="hover-text">-->
      <!--          MS Public Health, Green International University, <br>-->
      <!--          BSN, Dow Medical University, Karachi-->
      <!--        </div>-->
      <!--      </div>-->
      <!--      <div class="team-content text-center">-->
      <!--        <h3 class="title">Bilal Rashid </h3>-->
      <!--        <span class="post"> Lecturer-->
      <!--        </span>-->
      <!--      </div>-->
      <!--    </div>-->
      <!--  </a>-->
      <!--</div>-->

      <div class="col-md-3 col-sm-6">
        <a href="Profilenew_Api.php?id=164" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/kainat.webp" class="img-fluid" alt="Assistant Professor - Hina Munir">
              <div class="hover-text">
                MPH (In-Progress), KMU, <br>
                BSN, KMU
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Kainat Khan </h3>
              <span class="post"> Lecturer
              </span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="Profilenew_Api.php?id=151" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/atiq.jpeg" class="img-fluid" alt="Assistant Professor - Hina Munir">
              <div class="hover-text">
                BS Nursing, Khyber Medical University
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Atiq Ahmed </h3>
              <span class="post"> Junior Lecturer
              </span>
            </div>
          </div>
        </a>
      </div>
      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=179" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Iqbal-ud-din.webp" class="img-fluid" alt="junior Lecturer - Iqbal Ud Din  ">
              <div class="hover-text">
                BS Nursing, Northern University, Nowshera
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Iqbal Ud Din </h3>
              <span class="post"> Junior Lecturer
              </span>
            </div>
          </div>
        </a>
      </div>
      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=158" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/saifullah.webp" class="img-fluid" alt="Assistant Professor - Hina Munir">
              <div class="hover-text">
                BS Nursing, KMU
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title"> Saif Ullah </h3>
              <span class="post"> Junior Lecturer
              </span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=173" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Zulfiqar sahab.webp" class="img-fluid"
                alt="Lab Assistant - Zulfiqar">
              <div class="hover-text">
                BA, University of Peshawar <br> Diploma in Ophthalmic Tech, HMC, Peshawar
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Zulfiqar Ahmed</h3>
              <span class="post">Lab Assistant</span>
            </div>
          </div>
        </a>
      </div>

      <h2 class="team-heading main-head-2" id="urdu-dept">Urdu Department</h2>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=4" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Tahir Ali Shah.webp" alt="Associate Professor - Dr. Syed Tahir Ali Shah">
              <div class="hover-text">
                PhD Urdu, Northern University <br> MPhil Urdu, Northern University <br>
                MA Urdu, University of Peshawar <br> BA Urdu, University of Peshawar
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Dr. Syed Tahir Ali Shah </h3>
              <span class="post">HoD Urdu / Asssociate Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=3" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/DrMunawar.webp" alt="Professor -  Dr. Syed Munawar Hussain Shah">
              <div class="hover-text">
                PhD Urdu, Jamshuro University Sindh <br> MA Urdu, Punjab University <br>
                BA Urdu, Punjab University
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Dr. Munawar Hussain</h3>
              <span class="post">Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=5" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Dr. Nazar M Abid.webp" alt="Assistant Professor - Dr. Nazar Abid">
              <div class="hover-text">
                PhD Urdu, Qurtuba University <br> MPhil Urdu, Punjab University <br> MA Urdu, Punjab University <br>
                BA Urdu, Punjab University
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Dr. Nazar Abid </h3>
              <span class="post">Assistant Professor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=166" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/drismail.jpeg" alt="Assistant Professor - Dr. Nazar Abid">
              <div class="hover-text">
                PhD Urdu,
                Hazara University,<br>
                MPhil Urdu, <br>
                Hazara University,<br>
                B.Ed,
                University of Peshawar<br>
                MA Urdu,
                University of Peshawar<br>
                BA <br>
                University of Peshawar
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Dr. Muhammad Ismail </h3>
              <span class="post">Adjunct Faculty</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=112" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/s.webp" alt="Adjunct Faculty - Dr. Subhanullah">
              <div class="hover-text">
                PhD Urdu, University of Peshawar <br> MPhil Urdu, Islamia College University <br> MA Urdu, University of
                Peshawar <br> BA Urdu, University of Peshawar
              </div>
            </div>
            <div class="team-content">
              <h3 class="title">Dr. Subhanullah</h3>
              <span class="post">Adjunct Faculty</span>
            </div>
          </div>
        </a>
      </div>

      <h2 class="team-heading main-head-2" id="facilities">Facilities</h2>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=103" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/sohail_nazir.webp" class="img-fluid" alt="Supervisor - Sohail Khan">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Sohail Nazir </h3>
              <span class="post">Supervisor</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=161" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/mubashir1.webp" alt="">
              <div class="hover-text">

              </div>
            </div>
            <div class="team-content">
              <h3 class="title"> Muhammad Mubashir</h3>
              <span class="post">Office Manager</span>
            </div>
          </div>
        </a>
      </div>

      <!--<div class="col-md-3 col-sm-6">-->
      <!--  <a href="#" class="team-link" style="text-decoration: none; color: inherit;">-->
      <!--    <div class="our-team clickable">-->
      <!--      <div class="pic">-->
      <!--        <img src="assets/img/faculty/bilall.webp" alt="Receptionist - Omaima Salar">-->
      <!--        <div class="hover-text">-->

      <!--        </div>-->
      <!--      </div>-->
      <!--      <div class="team-content">-->
      <!--        <h3 class="title"> Muhammad Bilal</h3>-->
      <!--        <span class="post">Attendant-->
      <!--        </span>-->
      <!--      </div>-->
      <!--    </div>-->
      <!--  </a>-->
      <!--</div>-->

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=115" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Omaima.webp" alt="Receptionist - Omaima Salar">
              <div class="hover-text">

              </div>
            </div>
            <div class="team-content">
              <h3 class="title"> Omaima Salar </h3>
              <span class="post">Receptionist</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="/Profilenew_Api.php?id=117" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Librarain.webp" alt="Librarian - Muhammad Mansoor">
              <div class="hover-text">
                MA LIS, AIOU
              </div>
            </div>
            <div class="team-content">
              <h3 class="title"> Muhammad Mansoor </h3>
              <span class="post">Librarian</span>
            </div>
          </div>
        </a>
      </div>



      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/ajmal.webp" class="img-fluid" alt="Ajmal Shah">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Mian Ajmal Shah </h3>
              <span class="post">Consultant</span>
            </div>
          </div>
        </a>
      </div>
      <!--<div class="col-md-3 col-sm-6">-->
      <!--  <div class="our-team clickable" id="div1">-->
      <!--    <div class="pic">-->
      <!--      <img src="assets/img/faculty/ajmal.webp" class="img-fluid" alt="Supervisor - Sohail Khan">-->
      <!--      <div class="hover-text">-->
      <!--      </div>-->
      <!--    </div>-->
      <!--    <div class="team-content text-center">-->
      <!--      <h3 class="title">Mian Ajmal Shah </h3>-->
      <!--      <span class="post">Consultant</span>-->
      <!--    </div>-->
      <!--  </div>-->
      <!--</div>-->

      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/cook.webp" class="img-fluid" alt="Supervisor - Sohail Khan">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Jamal Khan </h3>
              <span class="post">Cook</span>
            </div>
          </div>
        </a>
      </div>
      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/sab.webp" class="img-fluid" alt="Supervisor - Sohail Khan">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Sajjad Ali</h3>
              <span class="post">Cook</span>
            </div>
          </div>
        </a>
      </div>
      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Fazal Amin.webp" class="img-fluid" alt="Peon - Fazal Amin">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Fazal Amin </h3>
              <span class="post">Peon</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Muhammad Fayaz.webp" class="img-fluid" alt="Peon - Muhammad Fayaz">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Muhammad Fayyaz </h3>
              <span class="post">Peon</span>
            </div>
          </div>
        </a>
      </div>




      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/MUHAMMAD ISMAIL.webp" class="img-fluid" alt="Peon - Muhammad Ismail">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Muhammad Ismail </h3>
              <span class="post">Peon</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/RAJ MUHAMMAD.webp" class="img-fluid" alt="Peon - Raj Muhammad Khan">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Raj Muhammad Khan </h3>
              <span class="post">Peon</span>
            </div>
          </div>
        </a>
      </div>
      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/haris_peon.webp" class="img-fluid" alt="Peon - Haris Nazir">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Haris Nazir </h3>
              <span class="post">Peon</span>
            </div>
          </div>
        </a>
      </div>
      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/abdulwahab (2).webp" class="img-fluid" alt=" Electrician- Abdul-Wahab">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Abdul Wahab </h3>
              <span class="post">Electrician</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Iftikhar ud Din2.webp" class="img-fluid" alt="Gardener - Iftikhar Ud Din">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Iftikhar Ud Din </h3>
              <span class="post">Gardener</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/qabil.webp" class="img-fluid" alt="Gardener - Iftikhar Ud Din">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Qabil Hussain
              </h3>
              <span class="post">Gardener</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Muhammad Saeed2.webp" class="img-fluid" alt="Gardener - Muhammad Saeed">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Muhammad Saeed</h3>
              <span class="post">Gardener</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Raz gul.webp" class="img-fluid" alt="Gardener - Raz Gul">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Raz Gul</h3>
              <span class="post">Gardener</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Said Qayum2.webp" class="img-fluid" alt="Gardener - Said Qayum">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Said Qayum</h3>
              <span class="post">Gardener</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/TAZA GUL2.webp" class="img-fluid" alt="Gardener - Taza Gul">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Taza Gul </h3>
              <span class="post">Gardener</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Maqbool.webp" class="img-fluid" alt="Sanitary Worker - Maqbool Shah">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Maqbool Shah </h3>
              <span class="post">Sanitary Worker</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Parviaz Khan2.webp" class="img-fluid" alt="Sanitary Worker - Parvaiz Khan">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Parvaiz Khan </h3>
              <span class="post">Sanitary Worker</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Mir Faraz.webp" class="img-fluid" alt="Driver - Mir Faraz">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Mir Faraz </h3>
              <span class="post">Driver</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/MUHAMMAD QAYUM.webp" class="img-fluid" alt="Driver - Muhammad Qayum">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Muhammad Qayum </h3>
              <span class="post">Driver</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/said karam shah2.webp" class="img-fluid" alt="Driver - Said Karam Shah">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Said Karam Shah </h3>
              <span class="post">Driver</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/Khan Khaliq1.webp" class="img-fluid" alt="Driver - Khan Khaliq">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Khan Khaliq </h3>
              <span class="post">Driver</span>
            </div>
          </div>
        </a>
      </div>


      <div class="col-md-3 col-sm-6">
        <a href="#" class="team-link" style="text-decoration: none; color: inherit;">
          <div class="our-team clickable">
            <div class="pic">
              <img src="assets/img/faculty/sabir-sweeper.webp" class="img-fluid" alt="Sweeper - Sabbir Sweeper">
              <div class="hover-text">
              </div>
            </div>
            <div class="team-content text-center">
              <h3 class="title">Sabir Ali</h3>
              <span class="post">Sweeper</span>
            </div>
          </div>
        </a>
      </div>
    </div>
  </div> <!-- Fixed Scroll Indicator -->
  <div class="scroll-indicator">
    <div class="indicator-content">
      <a href="#board-trustees" title="Board of Trustees">BT</a>
      <a href="#rector-office" title="Rector Office">RC</a>
      <a href="#finance-office" title="Finance Office">FN</a>
      <a href="#deans-faculties" title="Deans of Faculties">DN</a>
      <a href="#registrar-office" title="Registrar Office">RG</a>
      <a href="#exams-office" title="Examinations Office">EX</a>
      <a href="#qec-office" title="QEC">QEC</a>
      <a href="#asr-office" title="AS&R">AR</a>
      <a href="#allied-health" title="Allied Health">AH</a>
      <a href="#business-admin" title="Business Administration">BB</a>
      <a href="#computer-science" title="Computer Science">CS</a>
      <a href="#education-dept" title="Education Department">ED</a>
      <a href="#english-dept" title="English Department">EN</a>
      <a href="#environmental-science" title="Environmental Sciences">ES</a>
      <a href="#mathematics-dept" title="Mathematics Department">MA</a>
      <a href="#nursing-dept" title="Nursing Department">NR</a>
      <a href="#urdu-dept" title="Urdu Department">UR</a>
      <a href="#facilities" title="Facilities">FC</a>
    </div>
  </div>


  <style>
    /* Fixed Scroll Indicator */
    .scroll-indicator {
      position: fixed;
      right: 20px;
      top: 50%;
      transform: translateY(-50%);
      background: #3e4095;
      border-radius: 12px;
      z-index: 1000;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
      width: 75px;
      height: 340px;
      overflow: hidden;
      border: 1px solid rgba(255, 255, 255, 0.15);
    }

    .indicator-content {
      height: 100%;
      overflow-y: auto;
      padding: 15px 8px;
      scrollbar-width: thin;
      scrollbar-color: rgba(255, 255, 255, 0.3) transparent;
    }

    .indicator-content::-webkit-scrollbar {
      width: 4px;
    }

    .indicator-content::-webkit-scrollbar-track {
      background: transparent;
      border-radius: 10px;
    }

    .indicator-content::-webkit-scrollbar-thumb {
      background: rgba(255, 255, 255, 0.3);
      border-radius: 10px;
    }

    .scroll-indicator a {
      display: block;
      color: white;
      text-decoration: none;
      padding: 8px 6px;
      margin: 5px 0;
      border-radius: 8px;
      background: rgba(255, 255, 255, 0.15);
      transition: all 0.25s ease;
      text-align: center;
      font-size: 0.8rem;
      font-weight: 600;
      line-height: 1.3;
      min-height: 32px;
      display: flex;
      align-items: center;
      justify-content: center;
      word-break: keep-all;
      white-space: nowrap;
      border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .scroll-indicator a:hover {
      background: rgba(255, 255, 255, 0.25);
      transform: scale(1.03);
    }

    .scroll-indicator a.active {
      background: #ff6b35;
      color: white;
      transform: scale(1.05);
      box-shadow: 0 2px 8px rgba(255, 107, 53, 0.4);
      border-color: rgba(255, 255, 255, 0.3);
    }

    /* Mobile Styles - Better Horizontal Layout */
    @media (max-width: 768px) {
      .scroll-indicator {
        position: fixed;
        bottom: 20px;
        top: auto;
        left: 50%;
        transform: translateX(-50%);
        width: 96%;
        max-width: 500px;
        height: 65px;
        border-radius: 35px;
        overflow-x: auto;
        overflow-y: hidden;
        background: #3e4095;
      }

      .indicator-content {
        height: 100%;
        display: flex;
        flex-direction: row;
        padding: 12px 20px;
        overflow-x: auto;
        overflow-y: hidden;
        align-items: center;
        gap: 10px;
        flex-wrap: nowrap;
        scrollbar-width: none;
      }

      .indicator-content::-webkit-scrollbar {
        display: none;
      }

      .scroll-indicator a {
        flex: 0 0 auto;
        padding: 10px 15px;
        margin: 0;
        white-space: nowrap;
        font-size: 0.85rem;
        border-radius: 20px;
        min-height: auto;
        min-width: 70px;
        background: rgba(255, 255, 255, 0.15);
      }

      .scroll-indicator a:hover {
        transform: translateY(-2px);
      }

      .scroll-indicator a.active {
        transform: translateY(-2px);
      }
    }

    @media (max-width: 480px) {
      .scroll-indicator {
        width: 98%;
        height: 60px;
        bottom: 15px;
        border-radius: 30px;
      }

      .indicator-content {
        padding: 10px 15px;
        gap: 8px;
      }

      .scroll-indicator a {
        padding: 8px 12px;
        font-size: 0.8rem;
        min-width: 65px;
      }
    }

    /* Extra Small Screens */
    @media (max-width: 360px) {
      .scroll-indicator {
        height: 55px;
      }

      .indicator-content {
        padding: 8px 12px;
        gap: 6px;
      }

      .scroll-indicator a {
        padding: 7px 10px;
        font-size: 0.75rem;
        min-width: 60px;
      }
    }
  </style>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const indicatorLinks = document.querySelectorAll('.scroll-indicator a');

      function updateActiveLink() {
        const fromTop = window.scrollY + 150;

        let currentActive = null;
        indicatorLinks.forEach(link => {
          const sectionId = link.getAttribute('href');
          const section = document.querySelector(sectionId);
          if (section) {
            const sectionTop = section.offsetTop;
            const sectionBottom = sectionTop + section.offsetHeight;

            if (sectionTop <= fromTop && sectionBottom > fromTop) {
              currentActive = link;
            }
          }
        });

        // Remove all active classes
        indicatorLinks.forEach(link => link.classList.remove('active'));

        // Add active to current section
        if (currentActive) {
          currentActive.classList.add('active');
        }
      }

      function scrollToSection(e) {
        e.preventDefault();
        const targetId = this.getAttribute('href');

        // Find the exact department heading
        let targetElement = document.querySelector(`${targetId} h2.team-heading.main-head-2`);

        // Fallback methods
        if (!targetElement) {
          targetElement = document.querySelector(`${targetId} h2.team-heading`);
        }
        if (!targetElement) {
          const section = document.querySelector(targetId);
          if (section) {
            targetElement = section.querySelector('h2');
          }
        }
        if (!targetElement) {
          targetElement = document.querySelector(targetId);
        }

        if (targetElement) {
          const navbar = document.querySelector('.fixed-navbar');
          const navbarHeight = navbar ? navbar.offsetHeight : 0;

          // Calculate perfect position
          let additionalOffset;
          if (window.innerWidth <= 768) {
            // Mobile offset
            additionalOffset = 30;
          } else {
            // Desktop offset
            additionalOffset = 80;
          }

          const targetPosition = targetElement.offsetTop - navbarHeight - additionalOffset;

          window.scrollTo({
            top: Math.max(0, targetPosition),
            behavior: 'smooth'
          });
        }
      }

      // Add click events
      indicatorLinks.forEach(link => {
        link.addEventListener('click', scrollToSection);
      });

      // Update active link on scroll
      window.addEventListener('scroll', updateActiveLink);

      // Initial update
      updateActiveLink();

      // Handle resize
      window.addEventListener('resize', updateActiveLink);
    });
  </script>




  <a href="https://wa.me/+923115373846" class="whatsapp-icon" target="_blank" title="Chat with us on WhatsApp">
    <img src="assets1/icons/whatsapp1.png" alt="WhatsApp">
  </a>

  <script src="assets/js/jquery.min.js"></script>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="assets/js/main.js"></script>
  <!-- <script>
    $(document).ready(function() {
      $(".clickable").click(function() {
        let divId = $(this).attr("id");


        window.location.href = "next.php?id=" + divId;
      });
    });
  </script> -->
  <script>
    function hideLoader() {
      $('.preloader').fadeOut(100);
    }
    $(document).ready(function() {
      setTimeout(hideLoader, 200);

      $(window).scroll(function() {
        if ($(this).scrollTop() > 100) {
          $('.back-to-top');
        } else {
          $('.back-to-top');
        }
      });


      $('.back-to-top').click(function() {
        $('html, body').animate({
          scrollTop: 0
        }, 150);
        return false;
      });
    });
  </script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {

      const navItems = document.querySelectorAll('.nav-item');

      navItems.forEach(item => {
        item.addEventListener('click', function(e) {
          e.preventDefault();

          const targetId = this.getAttribute('href').substring(1);
          const targetSection = document.getElementById(targetId);

          if (targetSection) {

            navItems.forEach(nav => nav.classList.remove('active'));
            document.querySelectorAll('.team-heading').forEach(heading => {
              heading.classList.remove('highlight-section');
            });

            this.classList.add('active');


            const navbarHeight = document.querySelector('.fixed-navbar')?.offsetHeight || 0;
            const targetPosition = targetSection.offsetTop - navbarHeight - 20;


            window.scrollTo({
              top: targetPosition,
              behavior: 'smooth'
            });


            setTimeout(() => {
              targetSection.classList.add('highlight-section');
            }, 500);


            setTimeout(() => {
              targetSection.classList.remove('highlight-section');
              this.classList.remove('active');
            }, 3000);
          }
        });
      });


      const teamHeadings = document.querySelectorAll('.team-heading');
      teamHeadings.forEach(heading => {
        heading.style.cursor = 'pointer';
        heading.addEventListener('click', function() {
          const targetId = this.id;
          const navbarHeight = document.querySelector('.fixed-navbar')?.offsetHeight || 0;
          const targetPosition = this.offsetTop - navbarHeight - 20;

          window.scrollTo({
            top: targetPosition,
            behavior: 'smooth'
          });
        });
      });

      // Add scroll indicator for better navigation
      createScrollIndicator();
    });

    // Function to create scroll indicator
    // function createScrollIndicator() {
    //     const indicator = document.createElement('div');
    //     indicator.className = 'scroll-indicator';
    //     indicator.innerHTML = `
    //         <a href="#board-trustees" title="Board of Trustees">BOT</a>
    //         <a href="#computer-science" title="Computer Science">CS</a>
    //         <a href="#business-admin" title="Business Admin">BA</a>
    //         <a href="#education-dept" title="Education">EDU</a>
    //         <a href="#facilities" title="Facilities">FAC</a>
    //     `;
    //     document.body.appendChild(indicator);

    //     // Add click events to scroll indicator
    //     indicator.querySelectorAll('a').forEach(link => {
    //         link.addEventListener('click', function(e) {
    //             e.preventDefault();
    //             const targetId = this.getAttribute('href').substring(1);
    //             const targetSection = document.getElementById(targetId);

    //             if (targetSection) {
    //                 const navbarHeight = document.querySelector('.fixed-navbar')?.offsetHeight || 0;
    //                 const targetPosition = targetSection.offsetTop - navbarHeight - 20;

    //                 window.scrollTo({
    //                     top: targetPosition,
    //                     behavior: 'smooth'
    //                 });
    //             }
    //         });
    //     });
    // }
  </script>
  <!-- Popup HTML -->
  <div id="customProfilePopup" class="popup-overlay">
    <div class="popup-box">
      <span class="popup-close">&times;</span>
      <h2>Profile Update Notice</h2>
      <p>This person's profile content has not been updated yet.</p>
    </div>
  </div>

  <style>
    /* Overlay */
    .popup-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.6);
      display: flex;
      justify-content: center;
      align-items: center;
      visibility: hidden;
      opacity: 0;
      transition: all 0.3s ease;
      z-index: 9999;
    }

    /* Show popup */
    .popup-overlay.active {
      visibility: visible;
      opacity: 1;
    }

    /* Popup box */
    .popup-box {
      background: #ffffff;
      width: 400px;
      max-width: 90%;
      padding: 30px;
      border-radius: 12px;
      text-align: center;
      position: relative;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
      animation: popupFade 0.4s ease;
    }

    /* Heading */
    .popup-box h2 {
      color: #3e4095;
      margin-bottom: 15px;
    }

    /* Text */
    .popup-box p {
      color: #000000;
      font-size: 16px;
    }

    /* Close button */
    .popup-close {
      position: absolute;
      top: 12px;
      right: 15px;
      font-size: 22px;
      cursor: pointer;
      color: #000000;
      transition: 0.2s;
    }

    .popup-close:hover {
      color: #3e4095;
    }

    /* Animation */
    @keyframes popupFade {
      from {
        transform: scale(0.8);
        opacity: 0;
      }

      to {
        transform: scale(1);
        opacity: 1;
      }
    }
  </style>

  <script>
    // Select all links with href="#"
    document.querySelectorAll('a[href="#"]').forEach(link => {
      link.addEventListener('click', function(e) {
        e.preventDefault();
        showPopup();
      });
    });

    const popup = document.getElementById("customProfilePopup");
    const closeBtn = document.querySelector(".popup-close");
    let popupTimer;

    function showPopup() {
      popup.classList.add("active");

      // Auto close after 15 seconds
      popupTimer = setTimeout(() => {
        popup.classList.remove("active");
      }, 15000);
    }

    // Close manually
    closeBtn.addEventListener("click", function() {
      popup.classList.remove("active");
      clearTimeout(popupTimer);
    });

    // Close if clicked outside box
    popup.addEventListener("click", function(e) {
      if (e.target === popup) {
        popup.classList.remove("active");
        clearTimeout(popupTimer);
      }
    });
  </script>
  <script>
    function viewProfile(userId) {
      // Redirect to profile page with user ID
      window.location.href = '#' + userId;
    }
  </script> -->

</body>

<?php include 'footer.php'; ?>

</html>