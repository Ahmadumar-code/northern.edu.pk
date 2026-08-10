<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="robots" content="index, follow">
  <meta name="language" content="English">

  <meta name="description" content="Explore Allied Health programs at Northern University. Degrees in Medical Lab Technology, Radiology, and more.">
  <meta name="keywords" content="Health Sciences in Nowshera, Allied Health , MLT, Radiology, Anesthesia, Surgical, Healthcare Programs, NU Nowshera, Northern University Health Department">
  <!-- <meta name="keywords" content="Allied Health , MLT, Physiotherapy, Health Programs, NU Nowshera, Northern University Health Department"> -->
  <title>Allied Health | Northern University</title>

  <meta property="og:site_name" content="Northern University">
  <meta property="og:type" content="website">
  <meta property="og:title" content="Allied Health  | Northern University">
  <meta property="og:description" content="Northern University, Nowshera offers top-quality degrees in Allied Health  including MLT, Radiology, Anesthesia, and Surgical. Learn more about health education in Nowshera.">
  <!-- <meta property="og:description" content="Start a healthcare career with Allied Health programs at Northern University, Nowshera."> -->
  <meta property="og:image" content="https://www.northern.edu.pk/assets/img/all-img/logo.webp">
  <!-- <meta property="og:url" content="https://www.northern.edu.pk/allied-health"> -->




  <link rel=icon href="assets/img/about/Whitelogo.webp" sizes="30x30" type="image/png">
  <link rel=apple-touch-icon href="assets/img/all-img/logo.webp">


  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/animate.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">



  <style>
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

    #eng-container {
      line-height: 1.6;
      max-width: 1180px;
      margin: 0 auto;
      padding: 30px;
      background-color: white;
    }

    .best-deal {
      background-color: transparent !important;
      padding: 100px 0px;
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

      .fee {
        margin-top: 30px !important;
      }

      #main-head {
        font-size: 24px !important;
      }

      #admin-sub-head {
        font-size: 14px !important;
      }

      .admin-require {
        margin-bottom: 30px !important;
      }

      #eng-container {
        padding: 20px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        color: black;
        margin-top: 25px;
        width: 100%;
      }

      #eng-container p {
        font-size: 16px !important;
      }
    }

    @media (max-width: 480px) {
      #main-head {
        font-size: 24px !important;
      }

      #eng-container {
        padding: 20px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        color: black;
        margin-top: 25px;
        width: 100%;
      }

      #eng-container p {
        font-size: 16px !important;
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
        margin-left: -30px;
        width: 115% !important;
      }

      .apply-now-btn {
        font-size: 16px !important;
        padding: 25px 40px !important;
        margin-right: 105px !important;
        margin-top: 30px !important;
      }

    }

    @media (max-width: 400px) {
      #main-head {
        font-size: 24px !important;
      }

      #eng-container {
        padding: 20px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        color: black;
        margin-top: 25px;
        width: 100%;
      }

      #eng-container p {
        font-size: 16px !important;
      }

      .apply-now-btn {
        font-size: 16px !important;
        padding: 25px 40px !important;
        margin-right: 90px !important;
        margin-top: 30px !important;
      }

    }

    @media (max-width: 380px) {

      #eng-container {
        padding: 20px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        color: black;
        margin-top: 25px;
        margin-left: 25px;
        width: 325px;
      }

      #eng-container p {
        font-size: 16px !important;
      }

      #admin-head {
        font-size: 24px !important;
      }

      .apply-now-btn {
        font-size: 16px !important;
        padding: 25px 40px !important;
        margin-right: 80px !important;
        margin-top: 30px !important;
      }
    }

    @media (max-width: 100%) {

      #eng-container {
        padding: 20px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        color: black;
        margin-top: 25px;
        margin-left: 25px;
        width: 308px;
      }

      #eng-container p {
        font-size: 16px !important;
      }

      #admin-head {
        font-size: 24px !important;
      }

      .apply-now-btn {
        font-size: 16px !important;
        padding: 25px 40px !important;
        margin-right: 75px !important;
        margin-top: 30px !important;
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
  </style>

  <!-- Meta Pixel Code -->
  <script>
    ! function(f, b, e, v, n, t, s) {
      if (f.fbq) return;
      n = f.fbq = function() {
        n.callMethod ?
          n.callMethod.apply(n, arguments) : n.queue.push(arguments)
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
    fbq('init,2389046301230263');
    fbq('track,PageView');
  </script>
  <noscript><img height="1" width="1" style="display:none"
      src="https://www.facebook.com/tr?id=2389046301230263&ev=PageView&noscript=1" /></noscript>
  <!-- End Meta Pixel Code -->
</head>

<body style="background-color: white;">
  <div class="preloader">
    <div class="loader"></div>
  </div>
  <div class="fixed-navbar1">
    <?php include 'navbar.php'; ?>
  </div>

  <!--Intro area start-->
  <div style="margin-top: -50px;" class="section best-deal">
    <div class="container">
      <!--Intro area start-->
      <section class="intro-section eng-intro-section">
        <h1 class="eng-intro-heading fs-1" id="main-head">Allied Health Department</h1>
        <div class="container rounded-3 shadow h-100" id="eng-container">
          <div class="green-background bg-white py-3 px-4" id="content"> <!-- py-1 for minimal top/bottom padding -->

            <p>
              The Allied Health Department at Northern University is dedicated to cultivating healthcare professionals who
              are well-prepared to make substantial contributions to the medical field. Through rigorous programs and
              hands-on experiences, the department ensures students are trained to meet the highest standards in patient
              care, diagnostics, and medical technology. Students in this department gain knowledge and expertise in both
              clinical and laboratory environments, fostering skills that promote personal and professional growth in
              healthcare.
            </p>

          </div>
        </div>
      </section>
    </div>
  </div>

  <!--Intro area end-->

  <div style="margin-top: -50px; background-color:white; margin-bottom:-100px" class="section best-deal">
    <div class="container">
      <div class="row justify-content-center" style="margin-bottom: -20px;">

        <h2 class="blue fs-3" id="main-head">Solving the World’s Challenges with Precision: Explore Our Allied
          Health Programs
        </h2>

      </div>

      <!-- <div class="container-fluid mt-5 course-container">
        <div class="nav-wrapper">
          <ul class="nav navs" role="tablist"
            style="list-style: none; padding: 0; display: flex; justify-content: space-between;">

            <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
              <a href="#" class="nav-link active" id="general-computing" data-bs-toggle="tab"
                data-bs-target="#general-computing" type="button" role="tab" aria-controls="general-computing"
                aria-selected="true"
                style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">BS
                MLT</a>
            </li>
            <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
              <a href="#" class="nav-link" id="artificial-intelligence" data-bs-toggle="tab"
                data-bs-target="#artificial-intelligence" type="button" role="tab"
                aria-controls="artificial-intelligence" aria-selected="false"
                style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">BS
                Radiology</a>
            </li>
            <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
              <a href="#" class="nav-link" id="anesthesia" data-bs-toggle="tab"
                data-bs-target="#anesthesia" type="button" role="tab" aria-controls="anesthesia"
                aria-selected="false"
                style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">BS
                Anesthesia Technology</a>
            </li>
            <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
              <a href="#" class="nav-link" id="Aesthetics" data-bs-toggle="tab"
                data-bs-target="#Aesthetics" type="button" role="tab" aria-controls="Aesthetics"
                aria-selected="false"
                style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">BS Aesthetics & Skin Care Technology</a>
            </li>
            <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
              <a href="#" class="nav-link" id="Dental" data-bs-toggle="tab"
                data-bs-target="#Dental" type="button" role="tab" aria-controls="Dental"
                aria-selected="false"
                style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">BS
                Dental Technology</a>
            </li>
            <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
              <a href="#" class="nav-link" id="surgical" data-bs-toggle="tab" data-bs-target="#surgical" type="button"
                role="tab" aria-controls="surgical" aria-selected="false"
                style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">BS
                Surgical Technology</a>
            </li>
            <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
              <a href="#" class="nav-link" id="Doctor" data-bs-toggle="tab"
                data-bs-target="#Doctor" type="button" role="tab" aria-controls="Doctor"
                aria-selected="false"
                style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">Doctor of Physical Therapy
              </a>
            </li>
          </ul>
        </div>
      </div> -->

      <div class="container-fluid mt-5 course-container">
        <div class="nav-wrapper">
          <ul class="nav navs" role="tablist"
            style="list-style: none; padding: 0; display: flex; justify-content: space-between;">

                                    <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
              <a href="#" class="nav-link" id="Aesthetics" data-bs-toggle="tab"
                data-bs-target="#Aesthetics" type="button" role="tab" aria-controls="Aesthetics"
                aria-selected="false"
                style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">BS Aesthetics & Skin Care Technology</a>
            </li>
            
                        <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
              <a href="#" class="nav-link" id="anesthesia" data-bs-toggle="tab"
                data-bs-target="#anesthesia" type="button" role="tab" aria-controls="anesthesia"
                aria-selected="false"
                style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">BS
                Anesthesia Technology</a>
            </li>
            <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
              <a href="#" class="nav-link" id="Cardiology" data-bs-toggle="tab"
                data-bs-target="#Cardiology" type="button" role="tab" aria-controls="Cardiology"
                aria-selected="false"
                style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">BS Cardiology Technology
              </a>
            </li>
                          <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
              <a href="#" class="nav-link" id="Clinical" data-bs-toggle="tab"
                data-bs-target="#Clinical" type="button" role="tab" aria-controls="Clinical"
                aria-selected="false"
                style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">BS Clinical Psychology
              </a>
            </li>

                        <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
              <a href="#" class="nav-link" id="Dental" data-bs-toggle="tab"
                data-bs-target="#Dental" type="button" role="tab" aria-controls="Dental"
                aria-selected="false"
                style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">BS
                Dental Technology</a>
            </li>
                          <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
              <a href="#" class="nav-link" id="Emergency" data-bs-toggle="tab"
                data-bs-target="#Emergency" type="button" role="tab" aria-controls="Emergency"
                aria-selected="false"
                style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">BS Emergency Care Technology 
              </a>
            </li>

            <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
              <a href="#" class="nav-link active" id="general-computing" data-bs-toggle="tab"
                data-bs-target="#general-computing" type="button" role="tab" aria-controls="general-computing"
                aria-selected="true"
                style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">BS
                MLT</a>
            </li>
              <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
              <!-- <a href="#" class="nav-link" id="Optometry " data-bs-toggle="tab"
                data-bs-target="#Optometry " type="button" role="tab" aria-controls="Optometry "
                aria-selected="false"
                style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">BS Optometry Technology 
              </a> -->
               <a href="#" class="nav-link" id="Optometry"  type="button" 
                style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">BS Optometry Technology 
              </a>
            </li>
            <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
              <a href="#" class="nav-link" id="artificial-intelligence" data-bs-toggle="tab"
                data-bs-target="#artificial-intelligence" type="button" role="tab"
                aria-controls="artificial-intelligence" aria-selected="false"
                style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">BS
                Radiology</a>
            </li>
                                      <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
              <a href="#" class="nav-link" id="Audiology" data-bs-toggle="tab"
                data-bs-target="#Audiology" type="button" role="tab" aria-controls="Audiology"
                aria-selected="false"
                style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">BS Speech & Language Pathology Technology 
              </a>
            </li>

            <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
              <a href="#" class="nav-link" id="surgical" data-bs-toggle="tab" data-bs-target="#surgical" type="button"
                role="tab" aria-controls="surgical" aria-selected="false"
                style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">BS
                Surgical Technology</a>
            </li>
            <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
              <a href="#" class="nav-link" id="Doctor" data-bs-toggle="tab"
                data-bs-target="#Doctor" type="button" role="tab" aria-controls="Doctor"
                aria-selected="false"
                style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">Doctor of Physical Therapy
              </a>
            </li>


          </ul>
        </div>
      </div>
      
      <div id="main-content" class="container mt-3">

      </div>

    </div>

  </div>

  <a href="https://wa.me/+923115373846" class="whatsapp-icon" target="_blank" title="Chat with us on WhatsApp">
    <img src="assets1/icons/whatsapp1.png" alt="WhatsApp icon for instant chat support">
  </a>

  <?php include "footer.php"; ?>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    // Function to show the loader
    function showLoader() {
      $('.preloader').fadeIn(100);
    }

    // Function to hide the loader
    function hideLoader() {
      $('.preloader').fadeOut(100);
    }

    $(window).on('load', function() {

      // Log jQuery version
      console.log("jQuery version:", $.fn.jquery);

      // Function to show tab content based on program parameter
      function showTabContent(program) {
        // Show the loader before loading content
        showLoader();

        // Show the corresponding tab content
        if (program === 'bsradio') {
          $('#general-computing ', '#anesthesia,#Aesthetics', '#Dental,#surgical,#Doctor,#Cardiology,#Audiology,#Optometry,#Emergency,#Clinical').removeClass('active');
          $('#artificial-intelligence').addClass('active');
          $('#artificial-intelligence').addClass('show active');
          loadContent('BSRadiology.html', function() {
            setActiveLink('artificial-intelligence');
            // Hide the loader after content is loaded
            hideLoader();
          });
        } else if (program === 'bs-mlt') {
          $('#artificial-intelligence,#anesthesia,#Aesthetics', '#Dental,#surgical,#Doctor,#Cardiology,#Audiology,#Optometry,#Emergency,#Clinical').removeClass('active');
          $('#general-computing').addClass('active');
          $('#general-computing').addClass('show active');
          loadContent('BSMLT.html', function() {
            setActiveLink('general-computing');
            // Hide the loader after content is loaded
            hideLoader();
          });
        } else if (program === 'anesthesia') {
          $('#general-computing,#artificial-intelligence,#Aesthetics', '#Dental,#surgical,#Doctor,#Cardiology,#Audiology,#Optometry,#Emergency,#Clinical').removeClass('active');
          $('#anesthesia').addClass('active');
          $('#anesthesia').addClass('show active');
          loadContent('BSAnesthesia.html', function() {
            setActiveLink('anesthesia');
            // Hide the loader after content is loaded
            hideLoader();
          });
        } else if (program === 'surgical') {
          $('#general-computing,#artificial-intelligence,#anesthesia,#Aesthetics', '#Dental,#surgical,#Doctor,#Cardiology,#Audiology,#Optometry,#Emergency,#Clinical').removeClass('active');
          $('#surgical').addClass('active');
          $('#surgical').addClass('show active');
          loadContent('BSSurgical2.html', function() {
            setActiveLink('surgical');
            // Hide the loader after content is loaded
            hideLoader();
          });
        } else if (program === 'Doctor') {
          $('#general-computing,#artificial-intelligence,#anesthesia,#Aesthetics', '#Dental,#surgical,#Doctor ,#Cardiology,#Audiology,#Optometry,#Emergency,#Clinical').removeClass('active');
          $('#Doctor').addClass('active');
          $('#Doctor').addClass('show active');
          loadContent('doctor.html', function() {
            setActiveLink('Doctor');
            // Hide the loader after content is loaded
            hideLoader();
          });
        } else if (program === 'Anesthesia') {
          $('#general-computing', ' #artificial-intelligence,#Aesthetics', '#Dental,#surgical,#Doctor,#Cardiology,#Audiology,#Optometry,#Emergency,#Clinical').removeClass('active');
          $('#anesthesia').addClass('active');
          $('#anesthesia').addClass('show active');
          loadContent('BSAnesthesia.html', function() {
            setActiveLink('anesthesia');
            // Hide the loader after content is loaded
            hideLoader();
          });
        } else if (program === 'Aesthetics') {
          $('#general-computing', ' #artificial-intelligence,#Aesthetics', '#Dental,#surgical,#Doctor,#Cardiology,#Audiology,#Optometry,#Emergency,#Clinical').removeClass('active');
          $('#Aesthetics').addClass('active');
          $('#Aesthetics').addClass('show active');
          loadContent('Bsass.html', function() {
            setActiveLink('Aesthetics');
            // Hide the loader after content is loaded
            hideLoader();
          });
        } else if (program === 'Dental') {
          $('#general-computing,#artificial-intelligence,#anesthesia,#Aesthetics', '#surgical,#Doctor,#Cardiology,#Audiology,#Optometry,#Emergency,#Clinical').removeClass('active');
          $('#Dental').addClass('active');
          $('#Dental').addClass('show active');
          loadContent('dental.html', function() {
            setActiveLink('Dental');
            // Hide the loader after content is loaded
            hideLoader();
          });
        }

         else if (program === 'Audiology') {
          $('#general-computing,#artificial-intelligence,#anesthesia,#Aesthetics', '#Dental,#surgical,#Doctor ,#Cardiology,#Audiology,#Optometry,#Emergency,#Clinical').removeClass('active');
          $('#Audiology').addClass('active');
          $('#Audiology').addClass('show active');
          loadContent('BSspeech.html', function() {
            setActiveLink('Audiology');
            // Hide the loader after content is loaded
            hideLoader();
          });
        }


 else if (program === 'Cardiology') {
          $('#general-computing,#artificial-intelligence,#anesthesia,#Aesthetics', '#Dental,#surgical,#Doctor ,#Cardiology,#Audiology,#Optometry,#Emergency,#Clinical').removeClass('active');
          $('#Cardiology').addClass('active');
          $('#Cardiology').addClass('show active');
          loadContent('BSCardiology.html', function() {
            setActiveLink('Cardiology');
            // Hide the loader after content is loaded
            hideLoader();
          });
        }

 else if (program === 'Clinical') {
          $('#general-computing,#artificial-intelligence,#anesthesia,#Aesthetics', '#Dental,#surgical,#Doctor ,#Cardiology,#Audiology,#Optometry,#Emergency,#Clinical').removeClass('active');
          $('#Clinical').addClass('active');
          $('#Clinical').addClass('show active');
          loadContent('BSClinical.html', function() {
            setActiveLink('Clinical');
            // Hide the loader after content is loaded
            hideLoader();
          });
        }

 else if (program === 'Emergency') {
          $('#general-computing,#artificial-intelligence,#anesthesia,#Aesthetics', '#Dental,#surgical,#Doctor ,#Cardiology,#Audiology,#Optometry,#Emergency,#Clinical').removeClass('active');
          $('#Emergency').addClass('active');
          $('#Emergency').addClass('show active');
          loadContent('BSEmergency.html', function() {
            setActiveLink('Emergency');
            // Hide the loader after content is loaded
            hideLoader();
          });
        }

 else if (program === 'Optometry') {
          $('#general-computing,#artificial-intelligence,#anesthesia,#Aesthetics,#Dental,#surgical,#Doctor ,#Cardiology,#Audiology,#Optometry,#Emergency,#Clinical').removeClass('active');
          $('#Optometry').addClass('active');
          $('#Optometry').addClass('show active');
          loadContent('Optometry.html', function() {
            setActiveLink('Optometry');
            // Hide the loader after content is loaded
            hideLoader();
          });
        }
      }

      // Function to get URL parameter by name
      function getParameterByName(name, url) {
        if (!url) url = window.location.href;
        name = name.replace(/[\[\]]/g, '\\$&');
        var regex = new RegExp('[?&]' + name + '(=([^&#]*)|&|#|$)'),
          results = regex.exec(url);
        if (!results) return null;
        if (!results[2]) return '';
        return decodeURIComponent(results[2].replace(/\+/g, ' '));
      }

      // Fetch program parameter from URL
      var programParam = getParameterByName('program');

      // Initial content based on program parameter from URL (default to 'GC' if not provided)
      var activeTabId = programParam || 'GC';
      console.log('Active Tab ID:', activeTabId); // Check active tab ID in console
      showTabContent(activeTabId);

      // Function to load content dynamically
      function loadContent(contentUrl, callback) {
        showLoader()

        $.ajax({
          url: contentUrl,
          method: 'GET',
          success: function(response) {
            $('#main-content').html(response);
            // Execute callback function if provided
            if (typeof callback === 'function') {
              callback();
            }
          },
          error: function() {
            $('#main-content').html('<p>Error loading content.</p>');
            // Hide loader on error
            hideLoader();
          }
        });
      }

      // Function to set active link in navigation
      function setActiveLink(contentId) {
        showLoader()
        $('#general-computing,#artificial-intelligence,#anesthesia,#Aesthetics,#surgical,#Doctor,#Dental,#Cardiology,#Audiology,#Optometry,#Emergency,#Clinical').css({
          'border-bottom': '5px #3e4095 solid'
        });

        $('#' + contentId).css({
          'border-bottom': '5px white solid'
        });
      }

      // Attach click events for specific tabs
      $('#general-computing').on('click', function(e) {

        e.preventDefault();

        loadContent('BSMLT.html', function() {
          setActiveLink('general-computing');

          // Hide the loader after content is loaded
          hideLoader();
        });
      });

      $('#artificial-intelligence').on('click', function(e) {

        e.preventDefault();

        loadContent('BSRadiology.html', function() {
          setActiveLink('artificial-intelligence');
          // Hide the loader after content is loaded
          hideLoader();
        });
      });

      $('#anesthesia').on('click', function(e) {

        e.preventDefault();

        loadContent('BSAnesthesia.html', function() {
          setActiveLink('anesthesia');
          // Hide the loader after content is loaded
          hideLoader();
        });
      });

      $('#surgical').on('click', function(e) {

        e.preventDefault();

        loadContent('BSSurgical2.html', function() {
          setActiveLink('surgical');
          // Hide the loader after content is loaded
          hideLoader();
        });
      });
      $('#Dental').on('click', function(e) {

        e.preventDefault();

        loadContent('dental.html', function() {
          setActiveLink('Dental');
          // Hide the loader after content is loaded
          hideLoader();
        });
      });
      $('#Doctor').on('click', function(e) {

        e.preventDefault();

        loadContent('doctor.html', function() {
          setActiveLink('Doctor');
          // Hide the loader after content is loaded
          hideLoader();
        });
      });

      $('#Aesthetics').on('click', function(e) {

        e.preventDefault();

        loadContent('Bsass.html', function() {
          setActiveLink('Aesthetics');
          // Hide the loader after content is loaded
          hideLoader();
        });
      });


      $('#Audiology').on('click', function(e) {

        e.preventDefault();

        loadContent('BSspeech.html', function() {
          setActiveLink('Audiology');
          // Hide the loader after content is loaded
          hideLoader();
        });
      });



      $('#Cardiology').on('click', function(e) {

        e.preventDefault();

        loadContent('BSCardiology.html', function() {
          setActiveLink('Cardiology');
          // Hide the loader after content is loaded
          hideLoader();
        });
      });



      $('#Clinical').on('click', function(e) {

        e.preventDefault();

        loadContent('BSClinical.html', function() {
          setActiveLink('Clinical');
          // Hide the loader after content is loaded
          hideLoader();
        });
      });


      $('#Emergency').on('click', function(e) {

        e.preventDefault();

        loadContent('BSEmergency.html', function() {
          setActiveLink('Emergency');
          // Hide the loader after content is loaded
          hideLoader();
        });
      });


      $('#Optometry').on('click', function(e) {

        e.preventDefault();

        loadContent('Optometry.html', function() {
          setActiveLink('Optometry');
          // Hide the loader after content is loaded
          hideLoader();
        });
      });

    });
    
    
    
    
    $(document).ready(function() {
      // Force Apply Now button to work
      $('.apply-now-btn').on('click', function(e) {
        e.preventDefault(); // Kisi bhi pehle se lage huye listener ko rokta hai
        e.stopPropagation(); // Event ko aage bhadne se rokta hai

        var url = $(this).attr('href');
        if (url) {
          window.open(url, '_blank'); // Naye tab mein kholega
        }
      });
    });
  </script>

  <!-- main js  -->
  <script src="assets/js/main.js"></script>
</body>

</html>