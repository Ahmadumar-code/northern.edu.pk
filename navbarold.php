<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-CompatiSle" content="IE=edge" />
  <!-- <meta name="robots" content="index, follow"> -->
  <meta name="language" content="English">


  <meta property="og:title" content="Northern University">
  <meta property="og:description"
    content="Northern University is committed to providing quality education and research, fostering development and student success">
  <meta property="og:type" content="website">
  <meta property="og:url" content="https://northern.edu.pk/">
  <!-- <meta property="og:image" content="https://northern.edu.pk/assets/img/all-img/logo.webp"> -->
  <script>
    ! function (f, b, e, v, n, t, s) {
      if (f.fbq) return;
      n = f.fbq = function () {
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
    fbq('init', '2389046301230263');
    fbq('track', 'PageView');
  </script>
  <noscript><img height="1" width="1" style="display:none"
      src="https://www.facebook.com/tr?id=2389046301230263&ev=PageView&noscript=1" /></noscript>
</head>
<style>
  .mobile-menu-item {
    display: block;
    background-color: #F3F6FB;
    /* padding: 10px; */
    /* border: 1px solid #ddd; */
    /* margin: 5px; */
    border-radius: 5px;
    width: 90%;
    max-width: 400px;
    /* margin: 10px auto; */
    /* Centering */
    /* box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); */
  }

  .mobile-menu-item a {
    text-decoration: none;
    color: #3e4095;
    font-size: 18px;
    /* font-weight: 600; */
    /* border: 1px solid rgb(166, 173, 185); */
    display: block;
    padding: 3px 15px;
    border-radius: 5px;
    text-align: center;
    transition: background-color 0.3s ease, color 0.3s ease;
  }

  .mobile-menu-item>a {
    border: none;
    margin-top: 0;
    margin-bottom: 0;
    font-weight: 600;
  }

  .mobile-menu-item a:hover {
    background-color: #3e4095;
    /* Hover color */
    color: #fff;
    /* Hover text color */
  }

  .mobile-dropdown-btn {
    font-weight: bold;
    cursor: pointer;
    color: #3e4095;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .mobile-arrow {
    font-size: 12px;
    margin-left: 5px;
  }

  .mobile-dropdown-menu {
    display: none;
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .mobile-dropdown-menu .mobile-dropdown-item {
    margin: 5px auto;
    text-align: center;
  }

  /* Show Dropdown on Click */
  .mobile-menu-item.open .mobile-dropdown-menu {
    display: block;
  }

  #navv-logo {
    height: auto;
    width: 100px;
    margin-left: -88px;
    margin-top: 10px;
  }

  /* Responsive Behavior */

  @media (max-width: 991px) {
    .apply-now-btn {
      display: none !important;
    }
  }

  @media (max-width: 448px) {
    #not-show {
      display: none;
    }

    #margin-top {
      margin-top: -32px !important;
    }

    #margin-top-2 {
      margin-top: -15px !important;
    }

    #navv-logo {
      height: auto;
      width: 100px;
      margin-left: -68px;
      margin-top: 10px;
    }

    #mobileDropdown::after {
      display: inline-block;
      margin-left: 0.255em;
      vertical-align: 0.255em;
      content: "";
      border-top: 0.3em solid;
      border-right: 0.3em solid transparent;
      border-bottom: 0;
      border-left: 0.3em solid transparent;
    }
  }



  @media (min-width: 768px) {

    .mobile-menu-item {
      display: none;
      /* Hide on larger screens */
    }
  }

  @media (max-width: 991px) {
    .navbar-collapse {
      max-height: 80vh;
      /* Adjust this value as needed */
      overflow-y: auto;
    }
  }

  @media (max-width: 991px) {
    .navbar-area .nav-container .navbar-collapse {
      background-color: #F3F6FB !important;
      padding: 13px;
      padding-left: 0;
    }

    /* Hide 'More' option on small screens */
    .menu-item.more-item {
      display: none;
    }

    /* Show dropdown items as regular menu items */
    .dropdown-menu .dropdown-item {
      display: block;
      width: auto;
      padding: 0;
    }
  }

  @media (min-width: 768px) and (max-width: 991px) {
    #navv-logo {
      height: auto;
      width: 100px;
      margin-left: -112px;
      margin-top: 10px;
    }
  }

  .dropdown-menu {
    display: none;
    position: absolute;
    z-index: 1000;
    background-color: #F3F6FB;
    box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
  }

  .dropdown-menu .dropdown-item:hover {
    margin-left: 5px !important;
    margin-right: 5px !important;
    background-color: silver;
    color: #3e4095;
    width: auto;
    padding: 5px 7px;
    border-width: 1px;
    border-radius: 3px;
  }

  .dropdown-menu .dropdown-item.active,
  .dropdown-menu .dropdown-item.focus {
    margin-left: 15px !important;
    margin-right: 5px !important;
    background-color: #F3F6FB;
    color: #3e4095;
    border-bottom: 2px solid transparent;
    text-align: left;
    width: auto;
    padding: 5px 16px;
    border-width: 2px;
    border-radius: 3px;
  }

  .menu-item:hover .dropdown-menu {
    display: block;
  }

  .menu-item a:hover,
  .menu-item a:focus {
    background-color: silver;
    border-radius: 10px;
    padding: 12px 15px;
    transition: all 0.3s ease;
  }

  .menu-item a.active {
    border-bottom: 2px solid #3e4095;
    /* Adjust the color and width as needed */
    background-color: transparent;
    border-radius: 3px;
    padding: 2px 5px;
    transition: all 0.3s ease;
    display: block;
    text-align: center;
  }



  .right-align {
    text-align: right;
  }

  .navbar.hidden {
    transform: translateY(-100%);
    transition: transform 0.3s ease;
  }

  @media (max-width: 992px) {
    .navbar-area .nav-container .navbar-collapse .navbar-nav a {
      font-size: 18px !important;
      margin-left: -10px;
      gap: 20px !important;
    }

    .dropdown-menu .dropdown-item:hover {
      margin-left: 10px !important;
      margin-right: 10px !important;
      background-color: silver;
      color: #3e4095;
      width: auto !important;
      border-width: 1px;
      border-radius: 3px;
    }

    .dropdown-menu .dropdown-item.active,
    .dropdown-menu .dropdown-item:focus {
      margin-left: 2px !important;
      margin-right: 2px !important;
      background-color: white;
      color: #3e4095;
      width: auto !important;
      border-width: 2px;
      border-radius: 3px;
    }

    .dropdown-menu {
      width: 50px !important;
    }
  }

  @media (max-width: 1300px) {
    .navbar-area .nav-container .navbar-collapse .navbar-nav a {
      font-size: 16px !important;
      margin-left: -10px;
    }

    .logo {
      margin-top: 20px;
      margin-left: 90px;
    }

    .navbar-nav {
      gap: 22px !important;
    }
  }

  .menu-item a {
    font-size: 22px;
    color: #3e4095;
    font-weight: 550;
    margin-left: 15px;
  }

  .menu-item a:last-child {
    margin-right: 0;
  }

  .fixed-top-navbar {
    margin-top: -10px;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    padding: 20px 20px;
    z-index: 1000;
  }
</style>

<body class="container-fluid">

  <div className="collapse navbar-collapse justify-content-center">
    <nav class="navbar navbar-area navbar-expand-lg bg-gray box-shadow-2" style="background-color:#F3F6FB !important;">

      <img class="navbar-shape" src="assets/img/about/0.png" alt="img"
        style="height: 140px; width:420px; margin-left:-80px;">
      <div class="container nav-container custom-container">
        <div class="responsive-mobile-menu">
          <button class="menu toggle-btn d-block d-lg-none" data-target="#navbarSupportedContent" aria-expanded="false"
            aria-label="Toggle navigation" style="margin-right: 30px; margin-top:55px;">
            <span class="icon-left"></span>
            <span class="icon-right"></span>
          </button>
        </div>
        <div class="logo">
          <a href="index.php"><img src="assets/img/all-img/logo.webp" alt="img" class="enhanced-logo" id="navv-logo"></a>
        </div>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav menu-open ps-lg-8 ms-xl-7 d-flex align-items-center justify-content-center mx-auto"
            style="gap: 12px; width: 180px;">
            <div class="menu-item">
              <a id="menu-home" href="index.php" class="text-sm">Home</a>
            </div>
            <div class="menu-item">
              <a id="menu-about" href="About-Us.php" class="text-sm">About Us</a>
            </div>
            <!-- <div class="menu-item">
                <a id="menu-admission" href="admission" class="text-sm">Admissions</a>
              </div> -->

            <div class="menu-item dropdown more-item" style="position: relative;">
              <a href="#" class="text-sm dropdown-toggle" id="infoDropdown" role="button"
                aria-expanded="false">Admissions</a>
              <ul class="dropdown-menu" aria-labelledby="infoDropdown"
                style="position: absolute; left: 50%; transform: translateX(-50%); height: auto;">
                <a href="admission.php?content=admission-form" class="dropdown-item" style="font-size: 18px;"
                  data-target="admission-form">Admission Form</a>

                <a href="admission.php?content=apply" class="dropdown-item" style="font-size: 18px;"
                  data-target="apply">How to Apply</a>
                <a href="admission.php?content=fee-structure" class="dropdown-item" style="font-size: 18px;"
                  data-target="fee-structure">Fee Structure</a>
                <a href="admission.php?content=fee-refund" class="dropdown-item" style="font-size: 18px;"
                  data-target="fee-refund">Fee Refund Policy</a>
                <a href="admission.php?content=migration" class="dropdown-item" style="font-size: 18px;"
                  data-target="migration">Migration / Transfer of Students</a>
                <a href="admission.php?content=scholarship" class="dropdown-item" style="font-size: 18px;"
                  data-target="scholarship">Financial Aid / Scholarships</a>
                <a href="admission.php?content=foreign-applicants" class="dropdown-item" style="font-size: 18px;"
                  data-target="foreign-applicants">Foreign Applicants</a>
                <a href="admission.php?content=faqs" class="dropdown-item" style="font-size: 18px;"
                  data-target="faqs">Admission FAQ's</a>

              </ul>
            </div>

            <div class="menu-item dropdown more-item" style="position: relative;">
              <a href="#" class="text-sm dropdown-toggle" id="infoDropdown" role="button"
                aria-expanded="false">Faculties</a>
              <ul class="dropdown-menu" aria-labelledby="infoDropdown"
                style="position: absolute; left: 50%; transform: translateX(-50%); height: auto;">
                <a href="FASS.php" class="dropdown-item" style="font-size: 18px;">FASS</a>
                <a href="FEIT.php" class="dropdown-item" style="font-size: 18px;">FEIT</a>
                <a href="FAS.php" class="dropdown-item" style="font-size: 18px;">FAS</a>
                <a href="FS.php" class="dropdown-item" style="font-size: 18px;">FS</a>
              </ul>
            </div>



            <div class="menu-item dropdown more-item" style="position: relative;">
              <a href="#" class="text-sm dropdown-toggle" id="infoDropdown" role="button"
                aria-expanded="false">Programs</a>
              <ul class="dropdown-menu" aria-labelledby="infoDropdown"
                style="position: absolute; left: 50%; transform: translateX(-50%); max-height: 90vh; overflow-y: auto;">
                <a href="English.php?program=adp-eng" class="dropdown-item" style="font-size: 18px;">ADP English</a>
                <!-- <a href="programs/adp-eng" class="dropdown-item" style="font-size: 18px;">ADP English</a> -->

                <a href="Mathematics.php?program=adp-math" class="dropdown-item" style="font-size: 18px;">ADP
                  Mathematics</a>
                <!--<a href="alliedHealth?program=ADMLT" class="dropdown-item" style="font-size: 18px;">ADP MLT</a>-->
                <a href="Business.php?program=bba" class="dropdown-item" style="font-size: 18px;">BBA</a>
                <a href="Business.php?program=fin" class="dropdown-item" style="font-size: 18px;">BS FinTech</a>
                <!--<a href="Business?program=mba" class="dropdown-item" style="font-size: 18px;">MBA</a>-->
                <!--<a href="Business?program=non" class="dropdown-item" style="font-size: 18px;"> MBA (Non-Business)</a>-->
                <a href="alliedHealth.php?program=anesthesia" class="dropdown-item" style="font-size: 18px;">BS Anesthesia
                  Technology</a>
                <a href="CS.php?program=bscs" class="dropdown-item" style="font-size: 18px;">BSCS</a>
                <a href="CS.php?program=bscsai" class="dropdown-item" style="font-size: 18px;">BSCS (AI)</a>
                <!--<a href="Education?program=mphil-bed" class="dropdown-item" style="font-size: 18px;">B.Ed (1.5 Years)</a>-->
                <a href="English.php?program=bs-eng" class="dropdown-item" style="font-size: 18px;">BS English</a>
                <a href="Mathematics.php?program=bs-math-cyberSecurity" class="dropdown-item" style="font-size: 18px;">BS
                  Mathematics (Cyber Security)</a>
                <!-- <a href="Mathematics?program=bs-math-MachineLearning" class="dropdown-item" style="font-size: 18px;">BS
                      Maths (Machine Learning)</a> -->
                <a href="alliedHealth.php?program=bs-mlt" class="dropdown-item" style="font-size: 18px;">BS MLT</a>
                <a href="Nursing.php?program=nursing" class="dropdown-item" style="font-size: 18px;">BS Nursing</a>
                <a href="alliedHealth.php?program=bsradio" class="dropdown-item" style="font-size: 18px;">BS Radiology</a>
                <a href="alliedHealth.php?program=surgical" class="dropdown-item" style="font-size: 18px;">BS Surgical
                  Technology</a>
                <a href="Education.php?program=mphil-edu" class="dropdown-item" style="font-size: 18px;">MPhil Education</a>
                <a href="Environmental.php?program=envir" class="dropdown-item" style="font-size: 18px;">MPhil Environmental
                  Science</a>
                <a href="English.php?program=mphil-eng" class="dropdown-item" style="font-size: 18px;">MPhil English</a>
                <a href="Mathematics.php?program=mphil-math" class="dropdown-item" style="font-size: 18px;">MPhil
                  Mathematics</a>
                <a href="Urdu.php?program=mphil-urdu" class="dropdown-item" style="font-size: 18px;">MPhil Urdu</a>
                <a href="Business.php?program=ms-business" class="dropdown-item" style="font-size: 18px;">MS Business
                  Administration</a>
                <a href="CS.php?program=mscs" class="dropdown-item" style="font-size: 18px;">MS Computer Science</a>
                <a href="Business.php?program=mba" class="dropdown-item" style="font-size: 18px;">MBA</a>
                <a href="Business.php?program=non" class="dropdown-item" style="font-size: 18px;"> MBA (Non-Business)</a>
                <a href="Education.php?program=b.Ed" class="dropdown-item" style="font-size: 18px;">B.Ed (1.5 Years)</a>
                
                <a href="English.php?program=phd-eng" class="dropdown-item" style="font-size: 18px;">PhD English Linguistics</a>
                <a href="Education.php?program=phd-edu" class="dropdown-item" style="font-size: 18px;">PhD Education</a>
                <a href="Mathematics.php?program=phd-math" class="dropdown-item" style="font-size: 18px;">PhD Mathematics</a>
                <a href="Urdu.php?program=phd-urdu" class="dropdown-item" style="font-size: 18px;">PhD Urdu</a>
              </ul>
            </div>


            <div class="menu-item">
              <a href="Contact-Us.php" class="text-sm" id="not-show">Contact Us</a>
            </div>
            <!-- 'More' dropdown only for larger screens -->
            <div class="menu-item dropdown more-item" style="position: relative;">
              <a href="#" class="text-sm dropdown-toggle" id="infoDropdown" role="button" aria-expanded="false">More</a>
              <ul class="dropdown-menu" aria-labelledby="infoDropdown"
                style="position: absolute; left: 50%; transform: translateX(-50%); height: auto;">
                <a href="Endowment.php" class="dropdown-item" style="font-size: 18px;">Endowment</a>
                <a href="News.php" class="dropdown-item" style="font-size: 18px;">News</a>
                <a href="society.php" class="dropdown-item" style="font-size: 18px;">Societies</a>
                <a href="Sustainability.php" class="dropdown-item" style="font-size: 18px;">Sustainability</a>
                <a href="Team.php" class="dropdown-item" style="font-size: 18px;">Team</a>

                <div class="dropdown-container d-lg-flex d-none" style="display: flex; flex-direction: column;">
                  <!-- Facilities Dropdown -->
                  <div class="menu-item dropdown more-item" style="position: relative;">
                    <a href="#" class="dropdown-toggle dropdown-item" id="facilitiesDropdown" style="font-size: 18px;"
                      role="button" aria-expanded="false">Facilities</a>
                    <ul class="dropdown-menu" aria-labelledby="facilitiesDropdown"
                      style="position: absolute; left: 100%; top: 0; height: auto; min-width: 200px; margin-left: 0.5rem; display: none;">
                      <a href="hostel.php" class="dropdown-item" style="font-size: 18px;">Hostel</a>
                      <a href="Library.php" class="dropdown-item" style="font-size: 18px;">Library</a>
                      <a href="mosque.php" class="dropdown-item" style="font-size: 18px;">Mosque</a>
                      <a href="transport.php" class="dropdown-item" style="font-size: 18px;">Transport</a>
                    </ul>
                  </div>

                  <!-- Offices Dropdown -->
                  <div class="menu-item dropdown more-item" style="position: relative;">
                    <a href="#" class="dropdown-toggle dropdown-item" id="officesDropdown" style="font-size: 18px;"
                      role="button" aria-expanded="false">Offices</a>
                    <ul class="dropdown-menu" aria-labelledby="officesDropdown"
                      style="position: absolute; left: 100%; top: 0; height: auto; min-width: 200px; margin-left: 0.5rem; display: none;">
                      <a href="Basr.php" class="dropdown-item" style="font-size: 18px;">AS&R</a>
                      <a href="Commitee.php" class="dropdown-item" style="font-size: 18px;">Committees</a>
                      <a href="Examination.php" class="dropdown-item" style="font-size: 18px;">Examination</a>
                      <a href="GoverningBodies.php" class="dropdown-item" style="font-size: 18px;">Governing Bodies</a>
                      <a href="International-Office.php" class="dropdown-item" style="font-size: 18px;">International
                        Office</a>
                      <a href="QEC.php" class="dropdown-item" style="font-size: 18px;">QEC</a>
                      <a href="SportsOffice.php" class="dropdown-item" style="font-size: 18px;">Sports Office</a>
                    </ul>
                  </div>
                </div>
              </ul>
            </div>


            <script>
              // Add hover functionality
              document.querySelectorAll('.more-item').forEach(item => {
                item.addEventListener('mouseenter', function () {
                  this.querySelector('.dropdown-menu').style.display = 'block';
                });
                item.addEventListener('mouseleave', function () {
                  this.querySelector('.dropdown-menu').style.display = 'none';
                });
              });
            </script>


            <!-- 'More' items as regular menu items for smaller screens -->

            <div class="mobile-menu-item dropdown d-lg-none" id="margin-top-2"
              style="margin-top: -20px; margin-bottom: 20px;">
              <a href="#" class="text-sm mobile-dropdown-btn" id="mobileDropdown" role="button" aria-expanded="false">
                Admissions
                <!-- <span class="mobile-arrow">▼</span> -->
              </a>
              <ul class="mobile-dropdown-menu" aria-labelledby="mobileDropdown">

                <a href="admission.php?content=admission-form" class="mobile-dropdown-item">
                  Admission Form</a>
                <a href="admission.php?content=apply" class="mobile-dropdown-item">
                  How to Apply</a>
                <!--<a href="alliedHealth?program=ADMLT" class="mobile-dropdown-item">ADP-->
                <!--MLT</a>-->
                <a href="admission.php?content=fee-structure" class="mobile-dropdown-item">Fee Structure</a>
                <a href="admission.php?content=fee-refund" class="mobile-dropdown-item">Fee Refund Policy
                </a>
                <a href="" class="mobile-dropdown-item"></a>
                <a href="admission.php?content=migration" class="mobile-dropdown-item">Migration / Transfer of
                  Students</a>
                <a href="admission.php?content=scholarship" class="mobile-dropdown-item">Financial Aid /
                  Scholarships</a>
                <a href="admission.php?content=foreign-applicants" class="mobile-dropdown-item">Foreign Applicants</a>
                <a href="admission.php?content=faqs" class="mobile-dropdown-item">Admission FAQ's</a>

              </ul>
            </div>

            <div class="mobile-menu-item dropdown d-lg-none" id="margin-top">
              <a href="#" class="text-sm mobile-dropdown-btn" id="mobileDropdown" role="button" aria-expanded="false">
                Faculties
                <!-- <span class="mobile-arrow">▼</span> -->
              </a>
              <ul class="mobile-dropdown-menu" aria-labelledby="mobileDropdown">
                <a href="FASS" class="mobile-dropdown-item">FASS</a>
                <a href="FEIT" class="mobile-dropdown-item">FEIT</a>
                <a href="FAS" class="mobile-dropdown-item">FAS</a>
                <a href="FS" class="mobile-dropdown-item">FS</a>
              </ul>
            </div>

            <div class="mobile-menu-item dropdown d-lg-none" id="margin-top-2">
              <a href="#" class="text-sm mobile-dropdown-btn" id="mobileDropdown" role="button" aria-expanded="false">
                Programs
                <!-- <span class="mobile-arrow">▼</span> -->
              </a>
              <ul class="mobile-dropdown-menu" aria-labelledby="mobileDropdown">

                <a href="English.php?program=adp-eng" class="mobile-dropdown-item">ADP
                  English</a>
                <a href="Mathematics.php?program=adp-math" class="mobile-dropdown-item">ADP
                  Mathematics</a>
                <!--<a href="alliedHealth?program=ADMLT" class="mobile-dropdown-item">ADP-->
                <!--MLT</a>-->
                <a href="Business.php?program=bba" class="mobile-dropdown-item">BBA</a>
                <a href="Business.php?program=fin" class="dropdown-item" style="font-size: 18px;">BS FinTech</a>
                <a href="alliedHealth.php?program=anesthesia" class="mobile-dropdown-item">BS Anesthesia Technology
                </a>
                <a href="CS.php?program=bscs" class="mobile-dropdown-item">BSCS</a>
                <a href="CS.php?program=bscsai" class="dropdown-item" style="font-size: 18px;">BSCS (AI)</a>
                <a href="English.php?program=bs-eng" class="mobile-dropdown-item">BS English</a>
                <a href="Mathematics.php?program=bs-math-cyberSecurity" class="mobile-dropdown-item">BS
                  Mathematics (Cyber Security)</a>
                <!--<a href="Mathematics.php?program=bs-math-MachineLearning" class="mobile-dropdown-item">BS Maths-->
                <!--  (Machine Learning)</a>-->
                <a href="alliedHealth.php?program=bs-mlt" class="mobile-dropdown-item">BS MLT</a>
                <a href="Nursing.php?program=nursing" class="mobile-dropdown-item">BS Nursing</a>
                <a href="alliedHealth.php?program=bsradio" class="mobile-dropdown-item">BS Radiology</a>
                <a href="alliedHealth.php?program=surgical" class="mobile-dropdown-item">BS Surgical Technology
                </a>
                <a href="Education.php?program=mphil-edu" class="mobile-dropdown-item">MPhil
                  Education</a>
                <a href="Environmental.php?program=envir" class="dropdown-item" style="font-size: 18px;">MPhil <br>Environmental
                  <br>Science</a>
                <a href="English.php?program=mphil-eng" class="mobile-dropdown-item">MPhil English</a>
                <a href="Mathematics.php?program=mphil-math" class="mobile-dropdown-item">MPhil
                  Mathematics</a>
                <a href="Urdu.php?program=mphil-urdu" class="mobile-dropdown-item">MPhil Urdu</a>
                <a href="Business.php?program=ms-business" class="mobile-dropdown-item">MS Business
                  Administration</a>
                <a href="CS.php?program=mscs" class="mobile-dropdown-item">MS Computer Science</a>
                <a href="Business.php?program=mba" class="dropdown-item" style="font-size: 18px;">MBA</a>
                <a href="Business.php?program=non" class="dropdown-item" style="font-size: 18px;"> MBA (Non-Business)</a>
                <a href="Education.php?program=b.Ed" class="dropdown-item" style="font-size: 18px;">B.Ed (1.5 Years)</a>
                <a href="English.php?program=phd-eng" class="dropdown-item" style="font-size: 18px;">PhD English Linguistics</a>
                <a href="Education.php?program=phd-edu" class="mobile-dropdown-item">PhD Education</a>
                <a href="Mathematics.php?program=phd-math" class="dropdown-item" style="font-size: 18px;">PhD Mathematics</a>
                <a href="Urdu.php?program=phd-urdu" class="mobile-dropdown-item">PhD Urdu</a>
              </ul>
            </div>


            <div class="menu-item d-lg-none">
              <a href="Contact-Us" class="text-sm">Contact Us</a>
            </div>

            <div class="mobile-menu-item dropdown d-lg-none">
              <a href="#" class="text-sm mobile-dropdown-btn" id="mobileDropdown" role="button" aria-expanded="false">
                More
                <!-- <span class="mobile-arrow">▼</span> -->
              </a>
              <ul class="mobile-dropdown-menu" aria-labelledby="mobileDropdown">
                <a href="Endowment.php" class="mobile-dropdown-item">Endowment</a>
                <a href="News.php" class="mobile-dropdown-item">News</a>
                <a href="society.php" class="mobile-dropdown-item">Societies</a>
                <a href="Sustainability.php" class="mobile-dropdown-item">Sustainability</a>
                <a href="Team.php" class="mobile-dropdown-item">Team</a>

                <!-- Facilities Dropdown for Mobile -->
                <div class="mobile-submenu">
                  <a href="#" class="mobile-dropdown-item mobile-submenu-btn">Facilities</a>
                  <ul class="mobile-submenu-items">
                    <a href="hostel.php" class="mobile-dropdown-item">Hostel</a>
                    <a href="Library.php" class="mobile-dropdown-item">Library</a>
                    <a href="mosque.php" class="mobile-dropdown-item">Mosque</a>
                    <a href="transport.php" class="mobile-dropdown-item">Transport</a>
                  </ul>
                </div>

                <!-- Offices Dropdown for Mobile -->
                <div class="mobile-submenu">
                  <a href="#" class="mobile-dropdown-item mobile-submenu-btn">Offices</a>
                  <ul class="mobile-submenu-items">
                    <a href="Basr.php" class="mobile-dropdown-item">BASR</a>
                    <a href="Commitee.php" class="mobile-dropdown-item">Committees</a>
                    <a href="Examination.php" class="mobile-dropdown-item">Examination</a>
                    <a href="GoverningBodies.php" class="mobile-dropdown-item">Governing Bodies</a>
                    <a href="International-Office.php" class="mobile-dropdown-item">International Office</a>
                    <a href="QEC.php" class="mobile-dropdown-item">QEC</a>
                    <a href="SportsOffice.php" class="mobile-dropdown-item">Sports Office</a>
                  </ul>
                </div>
              </ul>
            </div>

            <style>
              /* Style for mobile submenus */
              .mobile-submenu-items {
                display: none;
                padding-left: 20px;
              }

              .mobile-submenu.active .mobile-submenu-items {
                display: block;
              }

              .mobile-submenu-btn::after {
                content: '+';
                float: right;
              }

              .mobile-submenu.active .mobile-submenu-btn::after {
                content: '-';
              }
            </style>

            <script>
              // Add click functionality for mobile submenus
              document.querySelectorAll('.mobile-submenu-btn').forEach(btn => {
                btn.addEventListener('click', function (e) {
                  e.preventDefault();
                  const submenu = this.parentElement;
                  submenu.classList.toggle('active');
                });
              });
            </script>

            <div class="right-align" style="margin-right: 20px;">
              <!--<a class="btn btn-base mt-0 border-radius-10 apply-now-btn" target="_blank" href="https://docs.google.com/forms/d/1MHBXbd-3GVAGI5voxg4e3mdMl7YGUpPTGZd9_4oSQoU/edit?usp=drivesdk" onclick="handleClick()">Apply Now</a>-->
              <a class="btn btn-base mt-0 border-radius-10 apply-now-btn"
                href="https://admissions.northern.edu.pk">Apply
                Now</a>
            </div>
        </div>
      </div>
    </nav>
  </div>
  <!-- <div id="popup"
    style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 9999; background-color: #fff; padding: 25px; border-radius: 15px; box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.15); max-width: 400px; width: 100%;">
    <p style="font-size: 18px; line-height: 1.6; font-family: Arial, sans-serif; text-align: center; color: #333;">
      <strong>Admissions at Northern are Closed Now!</strong><br><br>
      Admissions are open at our associated <br />university, Northern University.<br> To apply, please visit:
      <a href="https://admissions.northern.edu.pk" target="_blank"
        style="color: #3e4095; text-decoration: none;">admissions.northern.edu.pk</a>
    </p>
    <button onclick="closePopup()"
      style="margin-top: 20px; padding: 8px 16px; background-color: #3e4095; color: #fff; border: none; border-radius: 5px; display: block; width: 100%; cursor: pointer; font-size: 16px;">Close</button>
  </div> -->

  <script src="assets/js/jquery.min.js"></script>
  <script src="assets/js/bootstrap.min.js"></script>

  <script src="assets/js/main.js"></script>


  <script>
    $(document).ready(function () {
      var currentPath = window.location.pathname.split('/').pop(); // Get the current page

      // Add 'active' class to the current menu item
      $('.menu-item a').each(function () {
        var menuItemPath = $(this).attr('href'); // Get the href attribute of the link

        if (currentPath === menuItemPath || (currentPath === '' && menuItemPath ===
          'index')) { // Handle the home link case
          $(this).addClass('active');

          if ($(this).hasClass('dropdown-item')) {
            $(this).closest('.dropdown').find('.dropdown-toggle').addClass('active');
          }
        }
      });
    });
  </script>
  <script>
    // function showPopup() {
    //   document.getElementById('popup').style.display = 'block';
    // }

    // function closePopup() {
    //   document.getElementById('popup').style.display = 'none';
    // }
  </script>
  <script>
    function handleClick() {
      var xhr = new XMLHttpRequest();
      xhr.open("POST", " increment_clicks", true);
      xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
      xhr.send();
    }

    // Script to toggle dropdown menus
    document.addEventListener("DOMContentLoaded", function () {
      const dropdownButtons = document.querySelectorAll(".mobile-dropdown-btn");

      dropdownButtons.forEach(button => {
        button.addEventListener("click", function () {
          const parent = this.closest(".mobile-menu-item");
          parent.classList.toggle("open");
        });
      });
    });
  </script>
</body>

</html>