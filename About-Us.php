<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Basic Meta Tags -->
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="robots" content="index, follow">
  <meta name="language" content="English">

  <!-- SEO Description -->
  <meta name="description" content="Learn about the vision, mission, history, and academic excellence of Northern University, Nowshera. Discover why students choose us for a brighter future.">

  <!-- SEO Keywords (optional) -->
  <meta name="keywords" content="About Northern University, NU Nowshera, University Vision and Mission, History of Northern University, Northern University Pakistan">

  <!-- Title Tag -->
  <title>About Us | Northern University</title>

  <!-- Open Graph Meta Tags (Social Sharing) -->
  <meta property="og:title" content="About Northern University, Nowshera">
  <meta property="og:description" content="Explore the vision, mission, and values that make Northern University a leading institution in Pakistan.">
  <!-- <meta property="og:url" content="https://www.northern.edu.pk/about-us"> -->
  <meta property="og:image" content="https://www.northern.edu.pk/assets/img/all-img/logo.webp">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Northern University">


  <link rel=icon href="assets/img/about/Whitelogo.webp" sizes="30x30" type="image/png">
  <link rel=apple-touch-icon href="assets/img/all-img/logo.webp">

  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/animate.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
  <link rel="stylesheet" href="assets/css/inpage-style.css">
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-DM0WFBF03L"></script>
  <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
      dataLayer.push(arguments);
    }
    gtag('js', new Date());

    gtag('config', 'G-DM0WFBF03L');
  </script>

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

    #intro-head {
      font-size: 48px;
      color: #3e4095;
      text-align: center;
      margin-top: -170px;
      margin-bottom: 60px;
    }

    .content p {
      font-size: 17px;
    }

    .mission-section {
      background-color: #3e4095;
      height: 310px !important;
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

    .fixed-navbar {
      border-bottom: 2px solid #3e4095;

      position: fixed;
      top: 0;
      left: 0;
      background-color: white;

      padding: 10px 20px;
      z-index: 1000;
    }

    @media (max-width: 768px) {

      .centered-content p {
        font-size: 14px;
        /* Adjust the font size as needed for smaller screens */
      }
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

    .breadcrumb-area {
      background-size: cover;
      /* Ensure the background image covers the area */
      background-position: center;
      /* Center the background image */
      height: 700px;
      /* Default height */
      background-repeat: no-repeat;
      /* Prevent image repetition */
    }


    @media only screen and (min-width: 768px) and (max-width: 991px) {
      #mission-vision {
        font-size: 36px;
      }
    }

    /* Adjust height for smaller screens */
    @media (max-width: 768px) {
      .img {
        height: auto !important;
        width: auto !important;
      }

      .breadcrumb-area {
        height: 370px !important;
        /* Reduce height for tablets and smaller screens */

        margin-bottom: -130px;
      }

      .content {
        margin-top: 10px !important;
      }

      .content p {
        text-align: justify;
        word-spacing: 2px;
        font-size: 15px;
      }

      .msg-president {
        margin-top: 30px;
      }

      .msg-president h3 {
        font-size: 24px;
        margin-bottom: 30px;
      }

      #intro-head {
        margin-top: -50px;
        margin-bottom: 40px;
      }

      #vision-head {
        font-size: 28px;
      }

      #mision-head {
        font-size: 28px;
      }

      #mission-vision {
        margin-bottom: -10px;
      }

      .mission-section {
        background-color: #3e4095;
        height: 250px;
      }


      /* .fas {
      margin-bottom: 10px;
    } */
    }

    @media (max-width: 480px) {
      .breadcrumb-area {
        height: 370px !important;
        /* Further reduce height for mobile screens */

        margin-bottom: -130px;
      }

      .content {
        margin-top: -10px;
      }

      .content p {
        text-align: justify;
        word-spacing: 2px;
        font-size: 15px;
      }

      .msg-president {
        margin-top: 30px;
      }

      .msg-president h3 {
        font-size: 24px;
        margin-bottom: 30px;
      }

      #intro-head {
        margin-top: -50px;
        margin-bottom: 40px;
      }

      #vision-head {
        font-size: 28px;
      }

      #mision-head {
        font-size: 28px;
      }

      #mission-vision {
        margin-bottom: -30px;
      }

      .mission-section {
        background-color: #3e4095;
        height: 250px;
      }

      #mission-img {
        height: 180px !important;
        object-fit: cover;
      }

      #vision-img {
        height: 180px !important;
        object-fit: cover;
      }

      /* .fas {
      margin-bottom: 10px;
    } */
    }

    /* Extra small screens like Galaxy Z Fold 5 folded */
    @media (max-width: 400px) {
      .breadcrumb-area {
        height: 250px !important;
        margin-top: 60px !important;
      }

      .intro-section {
        padding: 30px 0 !important;
      }

      .content {
        font-size: 14px !important;
        margin-top: -20px !important;
      }

      #intro-head {
        font-size: 24px !important;
        margin-top: -30px !important;
      }

      .msg-president h3 {
        font-size: 20px !important;
      }

      #vision-head,
      #mision-head {
        font-size: 24px !important;
      }
    }

    #mission-img {
      height: 310px;
      object-fit: cover;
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

  <div id="content-wrapper">
    <div class="breadcrumb-area bg-cover"
      style="background-image: url('./assets/img/about/About.webp'); height:700px; margin-top:120px;">
    </div>
  </div>


  <!--Intro area start-->
  <section class="intro-section" style="background-color: white; padding: 100px 0; text-align: center; color: #000; ">
    <h1 id="intro-head">Introduction</h1>
    <div class="container"
      style="max-width: 1440px; margin: 0 auto; padding: 30px; border-radius: 10px; background-color:white;">
      <div class="content" style="font-size: 18px; line-height: 1.6; text-align: left; margin-top:-50px;">
        <div class="green-background bg-white p-4 rounded-3 shadow h-100">

          <p>
            The EDR Trust and the NWFP Government Charted the Northern University in the private sector, in accordance
            with NWFP Ordinance No. XLVIII of 2002, which was published in Extraordinary Gazette No. P.111 on November
            2, 2002. The Higher Education Commission(HEC) recognizes it as a private University that confers degrees.
            The foundation stone was laid by the Governor, KP, in April 2005, and the inauguration of the campus was
            done by General Sawar Khan, President Northern University on 14th November 2008. Northern University was
            upgraded to the "W" level (formerly the "A" category) in March 2009. The university has one main campus located on Wattar Walai Ziarat Kaka Sahib Road, Nowshera, providing a convenient location for visitors from all across the country.
          </p>
          <p>
            The University offers uniform and comprehensive programs that focus on subjects like Business
            Administration, Education, Computer Science, Basic Sciences, Social Sciences, Allied Health, Nursing, Humanities, and other related
            fields. These programs help students gain the necessary skills and knowledge to tackle the challenges of the
            new era. Currently, the University is comprised of four faculties, each equipped with sufficient resources
            to excel in their respective areas:
          </p>

          <p>Faculty of Administrative Sciences (FAS)</p>
          <p>Faculty of Arts and Social Sciences (FASS)</p>
          <p>Faculty of Engineering & Information Technology (FEIT)</p>
          <p>Faculty of Sciences (FS)</p>

          <p>
            Each of these faculties has the potential to become a center of excellence in its own domain.

          </p>
          <p>
            Northern University provides top-notch facilities and state-of-the-art laboratories to its students. These
            facilities have been carefully designed to provide an enriching and dynamic learning environment, enabling
            students to excel in their chosen fields.
          </p>
          <p>
            Northern University boasts cutting-edge labs that are equipped with the latest technology and
            equipment.These labs serve as hubs of innovation and practical learning. Whether it's the Faculty of
            Engineering & Information Technology, where students have access to computer labs and specialized
            equipment, or the Faculty of Sciences, with its research facilities, students can engage in hands-on
            experimentation and exploration.
          </p>
          <p>
            Our university takes great strides to provide not only high-quality education but also a nurturing
            environment for practical learning and personal growth. The state-of-the-art labs, well-equipped facilities,
            and advanced resources collectively contribute to an educational journey that prepares our
            students to meet the challenges of the future with confidence and competence.
          </p>
        </div>
      </div>
    </div>
  </section>
  <!--Intro area end-->

  <!-- about area start -->
  <div class="about-area pd-top-120" style="margin-top: -200px;">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-xl-7 col-lg-10 pe-xl-5">
          <div class="about-thumb-inner mb-4 text-center">
            <img src="assets/img/banner-2/president.png" alt="Ch. Iftikhar Ahmed Khan, President of Northern University" style="height: 500px; width:480px;" class="img">
            <div style="text-align: center; margin-top: 20px;">
              <h3 style="color: #3e4095; font-size: 24px;">Ch. Iftikhar Ahmed Khan</h3>
            </div>
          </div>
        </div>
        <div class="col-xl-5">
          <div class="card bg-white rounded-4 shadow h-100  msg-president">
            <div class="card-body d-flex flex-column" style="border-radius: 20px;">
              <h2 class="text-center fs-3 mb-sm-5" style="color: #3e4095;">Message from President</h2>
              <div class="content flex-grow-1">
                <p class="content mb-2">
                  Welcome to Northern University, where a "New Beginning" awaits, offering the best services and
                  learning opportunities.
                </p>
                <p class="content mb-2">
                  We provide personalized attention and lead in teaching, learning, and innovation in an ideal
                  environment.
                </p>
                <p class="content mb-2">
                  Our dedicated team focuses on excellence in higher education and research to meet 21st-century
                  challenges.
                </p>
                <p class="content mb-2">
                  We are committed to delivering high-quality education and setting standards that others will follow.
                </p>
                <p class="content mb-2">
                  Our programs build leadership, professional skills, and character,
                  preparing students with a strong foundation for success.
                </p>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- about area end -->

  <!-- Test Mission and vision Area 2 -->
  <div class="service-course-area pd-top-90 pd-bottom-120" style="margin-top: -50px;">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-10 text-center">
          <div class="section-title mb-0 mb-lg-5 pb-2">
            <h2 style="color: #3e4095;" class="title mt-5" id="mission-vision">Vision and Mission</h2>
          </div>
        </div>
      </div>
      <div class="row mt-5 mt-lg-0 align-items-center">
        <div class="col-xl-5 mb-4 mb-xl-0">
          <div class="bg-yellow p-4 border-radius-10" style="background-color: #3e4095; height: 310px;">
            <div class="centered-content">
              <h3 style="color:#fff; text-align: center; margin-bottom:20px; font-size: 40px;" id="vision-head">Our Vision</h3>
              <p style="color: #fff;  text-align: justify; text-align-last: center;">
                To become an internationally recognized University that contributes towards the development of Remote
                Areas through Excellence in Education and Research by establishing its campuses in Nowshera and areas
                where Higher Education Institutions are not established.
              </p>
            </div>
          </div>
        </div>
        <div class="col-xl-7">
          <div class="bg-relative service-course-thumb">
            <img class="border-radius-10 w-100" src="assets/img/about/Vision.webp" alt="Northern University's Vision Statement Illustration" id="vision-img">
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- vision area end -->

  <!--Mission area start-->

  <div class="container" style="margin-top: -40px;">
    <div class="row">
      <div class="col-lg-7 mb-4 mb-lg-0">
        <img class="border-radius-10 w-100" src="assets/img/about/Vision2.webp" alt="Northern University's Mission Statement Illustration" id="mission-img">
      </div>
      <div class="col-lg-5">
        <div class="bg-yellow p-4 border-radius-10 mission-section">
          <div class="centered-content">
            <h3 style="color: #fff; text-align:center; margin-bottom:20px; font-size: 40px;" id="mision-head">Our Mission</h3>
            <p style="color: #fff; text-align: justify; text-align-last: center;">
              To remain Committed to the attainment of Higher Standards in Teaching, Learning, Character building and
              Research, as par with the International Standards, with Zero Tolerance for Unfair Means.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--Mission area end-->


  <a href="https://wa.me/+923115373846" class="whatsapp-icon" target="_blank" title="Chat with us on WhatsApp">
    <img src="assets1/icons/whatsapp1.png" alt="WhatsApp icon for instant chat support">
  </a>

  <!-- back to top area end -->


  <?php include 'footer.php'; ?>

  <!-- all plugins here -->
  <script src="assets/js/jquery.min.js"></script>


  <!-- main js  -->
  <script src="assets/js/main.js"></script>

  <script>
    function hideLoader() {
      $('.preloader').fadeOut(100);
    }
    $(document).ready(function() {
      setTimeout(hideLoader, 200);
    });
  </script>

</body>

</html>