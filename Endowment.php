<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="description" content="Learn about Northern University’s endowment fund, scholarships, and financial assistance programs supporting students' academic success.">
  <meta name="keywords" content="Northern University Endowment, NU Scholarships, Financial Aid, Student Support, University Funding, Nowshera University Funds, Education Assistance">

  <title>Endowment | Northern University</title>
  <link rel=icon href="assets/img/about/Whitelogo.webp" sizes="30x30" type="image/png">
  <link rel=apple-touch-icon href="assets/img/all-img/logo.webp" />


  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/animate.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
  <link rel="stylesheet" href="assets/css/inpage-style.css">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
      background-color: white !important;
    }

    .list-group-item.active {

      border-color: transparent;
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

    table {
      width: 100%;
      border-collapse: collapse;
      border: 1px solid #ccc;
      margin: 0 auto;
      text-align: center;
    }

    thead {
      background-color: #3e4095;
      color: white;
    }

    th,
    td {
      padding: 8px;
      border: 1px solid #ccc;
      width: 50px !important;
    }

    /* Responsive table */
    .table-container {
      overflow-x: auto;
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

      .content {
        padding: 20px !important;
        background: #fff !important;
        border-radius: 8px !important;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1) !important;
        color: black !important;
        margin-top: 25px !important;
        width: 100% !important;
        margin-left: 0px !important;
      }

      .main-head {
        font-size: 30px !important;
      }

      .tree {
        margin-left: -200px !important;
        margin-top: -10px;
        cursor: pointer;
      }

      #basr-img-cont {
        margin-bottom: 20px !important;
      }
    }

    @media (max-width: 600px) {

      th,
      td {
        padding: 5px !important;
        /* Adjust padding for smaller screens */
        font-size: 14px !important;
        /* Adjust font size for smaller screens */
      }
    }

    @media (max-width: 448px) {
      .apply-now-btn {
        font-size: 16px !important;
        padding: 25px 40px !important;
        margin-right: 105px !important;
        margin-top: 30px !important;
      }

      .content {
        padding: 20px !important;
        background: #fff !important;
        border-radius: 8px !important;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1) !important;
        color: black !important;
        margin-top: 25px !important;
        width: 100% !important;
        margin-left: 0 !important;
      }

      .main-head {
        font-size: 22px !important;
      }

      .tree li a {
        font-size: 14px !important;
        margin-left: 6px !important;
      }
    }

    @media (max-width: 400px) {
      .apply-now-btn {
        font-size: 16px !important;
        padding: 25px 40px !important;
        margin-right: 90px !important;
        margin-top: 30px !important;
      }

      .content {
        padding: 20px !important;
        background: #fff !important;
        border-radius: 8px !important;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1) !important;
        color: black !important;
        margin-top: 25px !important;
        width: 100% !important;
        margin-left: 0 !important;
      }

      .basr-member-table {
        margin-left: -5px;
      }
    }

    @media (max-width: 380px) {
      .apply-now-btn {
        font-size: 16px !important;
        padding: 25px 40px !important;
        margin-right: 80px !important;
        margin-top: 30px !important;
      }

      .content {
        padding: 20px !important;
        background: #fff !important;
        border-radius: 8px !important;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1) !important;
        color: black !important;
        margin-top: 25px !important;
        width: 100% !important;
        margin-left: 0 !important;
      }
    }

    @media (max-width: 100%) {
      .apply-now-btn {
        font-size: 16px !important;
        padding: 25px 40px !important;
        margin-right: 75px !important;
        margin-top: 30px !important;
      }

      .content {
        padding: 20px !important;
        background: #fff !important;
        border-radius: 8px !important;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1) !important;
        color: black !important;
        margin-top: 25px !important;
        width: 100% !important;
        margin-left: 0 !important;
      }

      .basr-member-table {
        margin-left: -16px;
      }
    }

    .tree ul {
      padding-top: 20px;
      position: relative;
      list-style-type: none;
      /* Remove default list styling */
      padding-left: 0;
      /* Remove default left padding for nested lists */
      font-size: 18px;
      /* Increase font size */
    }

    .tree li {
      display: inline-block;
      /* Display list items inline */
      text-align: center;
      position: relative;
      padding: 20px 5px 0 5px;
      transition: all 0.5s;
    }

    .tree li::before,
    .tree li::after {
      content: '';
      position: absolute;
      top: 0;
      right: 50%;
      border-top: 2px solid #ccc;
      width: 50%;
      height: 20px;
    }

    .tree li::after {
      right: auto;
      left: 50%;
      border-left: 2px solid #ccc;
    }

    .tree li:only-child::after,
    .tree li:only-child::before {
      display: none;
    }

    .tree li:only-child {
      padding-top: 0;
    }

    .tree li:first-child::before,
    .tree li:last-child::after {
      border: 0 none;
    }

    .tree li:last-child::before {
      border-right: 2px solid #ccc;
      border-radius: 0 5px 0 0;
    }

    .tree li:first-child::after {
      border-radius: 5px 0 0 0;
    }

    .tree ul ul::before {
      content: '';
      position: absolute;
      top: 0;
      left: 50%;
      border-left: 2px solid #ccc;
      width: 0;
      height: 20px;
    }

    .tree li a {
      border: 2px solid #ccc;
      padding: 10px 20px;
      /* Adjust padding for links */
      text-decoration: none;
      font-family: arial, verdana, tahoma;
      /* Increase font size */
      display: inline-block;
      border-radius: 5px;
      transition: all 0.5s;
      color: black !important;
      font-size: 18px;
    }

    .tree li a:hover,
    .tree li a:hover+ul li a {
      background: #3e4095;
      color: white !important;
      border: 2px solid #94a0b4;
    }

    .tree li a:hover+ul li::after,
    .tree li a:hover+ul li::before,
    .tree li a:hover+ul::before,
    .tree li a:hover+ul ul::before {
      border-color: #94a0b4;

    }

    .image-button {
      display: inline-block;
      /* Ensures the button respects image size */
    }

    .image-button a {
      display: block;
      /* Makes the entire link clickable */
      text-decoration: none;
      /* Removes underline from the link */
      position: relative;
      /* Allows positioning of pseudo-elements */
    }

    .image-button a:hover::after {
      content: 'Download Form.pdf';
      /* Text to show on hover */
      position: absolute;
      /* Position relative to link */
      bottom: -20px;
      /* Adjust position as needed */
      left: 50%;
      /* Center horizontally */
      transform: translateX(-50%);
      /* Center horizontally */
      background-color: rgba(0, 0, 0, 0.8);
      /* Background color */
      color: white;
      /* Text color */
      padding: 5px 10px;
      /* Padding around text */
      border-radius: 5px;
      /* Rounded corners */
      font-size: 12px;
      /* Font size */
      white-space: nowrap;
      /* Prevents text from wrapping */
    }

    .white-icon {
      color: white;
    }

    .info-table li.active {
      background-color: #3e4095;
      /* Change background color */
      color: white;
      /* Change text color */
      border: none;
    }


    .enhanced-logo img {
      width: 150px;
      height: auto;
    }

    .apply-now-btn {
      display: inline-flex;
      /* Ensures the button is an inline flex container */
      align-items: center;
      /* Vertically centers the text */
      justify-content: center;
      /* Horizontally centers the text */
      padding: 10px 20px;
      /* Add some padding for better appearance */
      font-size: 16px;
      /* Adjust font size if needed */
      white-space: nowrap;
      /* Ensure the text doesn't wrap */
      min-width: 120px;
      /* Ensures the button retains a minimum width */
      height: 40px;
      /* Set a consistent height */
      line-height: 1;
      /* Ensure the text doesn't wrap */
    }

    @media (max-width: 768px) {
      .image-container {
        position: relative;
        width: 100%;
        /* Make the container responsive */
        padding-bottom: 56.25%;
        /* Maintain a 16:9 aspect ratio (you can adjust this as needed) */
        overflow: hidden;
        /* Hide any overflow */
        margin-bottom: -30px !important;
      }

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

      .tree {
        margin-right: -180px;
        margin-top: -10px;
        cursor: pointer;
      }

      .apply-now-btn {
        font-size: 16px !important;
        padding: 25px 40px !important;
        margin-right: 105px !important;
        margin-top: 50px !important;
      }


      /* .navbar-collapse {
        display: none; 
        position: absolute;
        top: 60px; 
        left: 0;
        right: 0;
        background-color: #fff;
        box-shadow: 0 0 10px rgba(0,0,0,0.1); 
        z-index: 1000;
        width: auto; 
    }

    
    .navbar-collapse.show {
        display: block;
    } */

      .toggle-btn {
        background: transparent;
        border: none;
        cursor: pointer;
        outline: none;
      }
    }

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
    }

    @media (max-width: 448px) {
      #tree-1 {
        margin-left: 60px !important;
      }

      #tree-2 {
        margin-left: 24px !important;
      }
    }

    #tree-1 {
      margin-left: 80px;
    }

    #tree-2 {
      margin-left: 34px;
    }


    body {
      font-family: Arial, sans-serif;
      line-height: 1.6;
      margin: 0;
      padding: 0;
      background-color: #f4f4f4;
      color: black;

    }

    #carreer {
      list-style-type: disc !important;
      color: #333333 !important;
    }

    .content {
      padding: 20px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      color: black;
      margin-top: 25px;
      width: 100%;
      margin-left: 0px;
    }

    .info-table ul {
      list-style: none;
      padding: 0;
      display: flex;
      flex-direction: column;
      justify-content: space-around;

    }

    .info-table li {
      border-bottom: 2px solid #3e4095 !important;
      padding-bottom: 10px;
      padding-top: 10px;
      cursor: pointer;
      text-align: left;
      margin-bottom: 10px;
      color: black;
    }

    .info-table li:hover {
      background-color: #f1f1f1;
    }

    .image-container img {
      width: 100%;
      height: auto;

    }

    .hidden {
      display: none;
    }

    h2 {
      text-align: center;
      color: green;
      margin-top: 5px;
    }

    p {
      color: black;
      margin-top: 5px;
      text-align: justify;
    }

    .fixed-navbar {
      border-bottom: 2px solid #3e4095;
      margin-top: -30px;
      position: fixed;
      top: 0;
      left: 0;
      background-color: white;
      width: 109%;
      padding: 10px 20px;
      z-index: 1000;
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

  <!-- <div class="section best-deal mt-5">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="section-heading maain-heading">
            <h3 class="main-head">Endowment</h3>
          </div>
        </div>
      </div> -->

  <div class="section best-deal mt-5">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="section-heading maain-heading">
            <h1 class="main-head blue fs-1">Endowment</h1>
          </div>
        </div>
      </div>


      <div class="tab-pane fade show active" role="tabpanel">
        <!-- previous code -->
        <!-- <div class="row" id="basr-row">
          <div class="col-lg-8 mt-4">
            <div class="image-container" id="basr-img-cont">
              <img src="assets1/images/exam.webp.webp" alt="img">
            </div>
          </div>
          <div class="col-lg-4 mt-4">
            <div class="card cards">
              <div class="card-body cards-body">
                <div class="info-table">
                  <ul>
                    <li class="list-group-item" data-target="intro">Endowment Philosophy</li>
                    <li class="list-group-item" data-target="Contact">Giving</li>
                    <li class="list-group-item" data-target="Success">Success Stories</li>
                    <li class="list-group-item" data-target="">Tracking</li>

                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div> -->
        <!-- previous code -->

        <!-- <div class="row" id="bs-eng-row">
          <div class="col-lg-8 mt-8">
            <img src="assets1/images/exam.webp.webp" alt="Students engaging in academic activities - ADP English program at Northern University">
          </div>
          <div class="col-lg-4 mt-3">
            <div class="card cards">
              <div class="card-body cards-body">
                <div class="info-table programs-info-table">
                  <ul class="info-table-list">
                    <li class="list-group-item" data-target="intro">Endowment Philosophy</li>
                    <li class="list-group-item" data-target="Contact">Giving</li>
                    <li class="list-group-item" data-target="Success">Success Stories</li>
                    <li class="list-group-item" data-target="">Tracking</li>

                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div> -->
        <!--  code with proper width-->
        <div class="row" id="bs-eng-row">
          <div class="col-lg-7 mt-8"> <!--Reduced from col-lg-8 -->
            <img src="assets/img/about/About.webp" alt="Students engaging in academic activities - ADP English program at Northern University" class="img-fluid">
          </div>
          <div class="col-lg-5 mt-3"> <!-- Increased from col-lg-4  -->
            <div class="card cards">
              <div class="card-body cards-body">
                <div class="info-table programs-info-table">
                  <ul class="info-table-list">
                    <li class="list-group-item" data-target="intro">Endowment Philosophy</li>
                    <li class="list-group-item" data-target="Contact">Giving</li>
                    <li class="list-group-item" data-target="Success">Success Stories</li>
                    <li class="list-group-item" data-target="">Tracking</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!--  code with proper width-->
      <!-- <div class="row align-items-stretch" id="bs-eng-row">  Added align-items-stretch -->
      <!-- <div class="col-lg-8">
            <div class="h-100"> Wrapper div with h-100 -->
      <!-- <img src="assets1/images/exam.webp.webp" alt="Students engaging in academic activities" class="img-fluid h-100 w-100" style="object-fit: cover;">
            </div>
          </div>
          <div class="col-lg-4">
            <div class="card cards h-100">  Added h-100 to card -->
      <!-- <div class="card-body cards-body">
                <div class="info-table programs-info-table">
                  <ul class="info-table-list">
                    <li class="list-group-item" data-target="intro">Endowment Philosophy</li>
                    <li class="list-group-item" data-target="Contact">Giving</li>
                    <li class="list-group-item" data-target="Success">Success Stories</li>
                    <li class="list-group-item" data-target="">Tracking</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>  -->

      <!-- height of the above code -->
      <div class="container">
        <div id="intro-content" class="container">
          <div id="intro" class="content col-lg-11">

            <h2 class="blue main-head">Endowment Philosophy</h2>
            <p class="desc">Northern University was founded with a noble vision, to make quality higher education
              accessible to the underprivileged youth of Nowshera and its surrounding areas. From the very beginning,
              Northern University has remained committed to empowering students through affordable education, guided by the belief that
              financial limitations should never be a barrier to knowledge and personal growth.<br><br>

              Since its establishment in 2002, the university has disbursed approximately in Zakat and
              other merit and need-based scholarships. This generous financial support has enabled hundreds of students
              to pursue their academic goals without the burden of tuition costs, paving the way for brighter futures.<br>
              <br>
              The impact of these scholarships extends far beyond the individual student. Northern University’s
              endowment philosophy is not just about funding education; it is about
              transforming lives and communities, one student at a time.

            </p>

          </div>
        </div>


        <div id="qec-flow-chart-content" class="container-fluid hidden">
          <div id="qec-flow-chart" class="content col-lg-11">
            <div class="card" style="background-color: white; padding: 10px; border: none;">
              <h2 style="text-align: center;" class="main-head blue">Flow Chart</h2>
              <div class="container d-flex justify-content-center" style="margin-left:200px">
                <div class="col-md-8">
                  <div class="tree">
                    <ul>
                      <li>
                        <a>Examination Branch
                        </a>
                        <ul>
                          <li>
                            <a>Controller of Examinations
                            </a>
                            <ul>
                              <li>
                                <a>Deputy Controller of Examinations
                                </a>
                                <ul>
                                  <li>
                                    <a>Assistant Controller of Examinations
                                    </a>
                                    <ul>
                                      <li id="tree-1">
                                        <a>Office Asistant
                                        </a>
                                        <ul>
                                          <li id="tree-2">
                                            <a>Peon
                                            </a>
                                          </li>
                                        </ul>
                                      </li>
                                    </ul>
                                  </li>
                                </ul>
                              </li>
                            </ul>
                          </li>
                        </ul>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>


        <div id="qec-functions-content" class="container hidden">
          <div id="qec-functions" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12 text-start">
                <h2 class="blue main-head">
                  Functions of Data Cell
                </h2>
                <br>

                <ul id="carreer">
                  <li>
                    <p class="desc">Collect and maintain accurate data from various departments, including admissions,
                      academic records, faculty, and administrative sections.</p>
                  </li>
                  <li>
                    <p class="desc">Analyze data to support decision-making processes in academic, administrative, and
                      financial areas.</p>
                  </li>
                  <li>
                    <p class="desc">Ensure the security, integrity, and confidentiality of sensitive university data.
                    </p>
                  </li>
                  <li>
                    <p class="desc">Ensure compliance with governmental and institutional data regulations and prepare
                      reports for higher education commissions and other regulatory authorities through QEC.</p>
                  </li>
                  <li>
                    <p class="desc">Collaborate with the IT department to maintain and upgrade data management systems
                      and tools.
                    </p>
                  </li>
                  <li>
                    <p class="desc">Act as a central point for data-related queries and coordinate with academic and
                      administrative departments.</p>
                  </li>
                  <li>
                    <p class="desc">Gather, organize, and manage data related to examinations, including student
                      enrollment,
                      attendance, and grades.</p>
                  </li>
                  <li>
                    <p class="desc">Ensure the accuracy and integrity of examination-related data, including verifying
                      student
                      details and course registration.</p>
                  </li>
                  <li>
                    <p class="desc">Compile examination results, process grade sheets, and prepare mark sheets or
                      transcripts.
                    </p>
                  </li>
                  <li>
                    <p class="desc">Facilitate the verification of degrees and transcripts for students and external
                      entities.</p>
                  </li>
                  <li>
                    <p class="desc">Monitor and maintain the integrity of financial data.</p>
                  </li>
                  <li>
                    <p class="desc">Manage the collection of student fees, including tuition, hostel, and other
                      miscellaneous
                      charges.</p>
                  </li>
                  <li>
                    <p class="desc">Provide data-driven insights to support strategic financial decisions.</p>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>


        <div id="apply-degree-content" class="container hidden">
          <div id="apply-degree" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12 text-start">
                <h2 class="blue main-head">
                  How to Apply for Degree
                </h2>
                <br>

                <ul id="carreer">
                  <li>
                    <p class="desc"><strong>Degree Application Form:</strong> Visit the Examination Branch and receive the Degree Application Form.
                    </p>
                  </li>
                  <li>
                    <p class="desc">Fill the form and complete it with all the details
                    </p>
                  </li>
                  <li>
                    <p class="desc">Attach the following documents:<br>
                      a. Attested Photocopy of Metric Certificate<br>
                      b. Attested Photocopy of Transcript (front and back both side) for which the degree is applied<br>
                      c. Attested Photocopy of your CNIC<br>
                      d. Paid Fee Slip(fee for normal apply Rs. 6000/- , fee for urgent apply Rs. 11,000/-)




                    </p>
                  </li>
                  <li>
                    <p class="desc">Submit the Degree Application Form with all the documents mentioned above in the Examination Branch.
                    </p>
                  </li>
                  <li>
                    <p class="desc">Degree will be provided to the applicant for normal apply after 90 days and for urgent apply after 45 days.


                    </p>
                  </li>
                  <p class="desc"><strong>Note: </strong>And degree will be provided to the student only.
                    In case if the student will failed to collect the degree, the student will provide the affidavit on legal
                    stamp paper with Oath Commissioner sign and authorize the person who will receive the degree on his/her behalf
                    along with signatures of both and photocopy of CNIC of both.

                  </p>

                </ul>
              </div>
            </div>
          </div>
        </div>

        <div id="apply-transcript-content" class="container hidden">
          <div id="apply-transcript" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12 text-start">
                <h2 class="blue main-head">
                  How to Apply for Transcript
                </h2>
                <br>

                <ul id="carreer">
                  <li>
                    <p class="desc"><strong>Clearance Form:</strong> Visit the Examination Branch and receive the Clearance Form.
                    </p>
                  </li>
                  <li>
                    <p class="desc">Fill the clearance form and complete it with all the required details.
                    </p>
                  </li>
                  <li>
                    <p class="desc">Attach the following documents:<br>
                      a. Attested Photocopy of Metric Certificate<br>
                      b. Attested Photocopy of your CNIC<br>
                      c. NU student ID Card<br>
                      d. Latest passport size photograph.</p>
                  </li>
                  <li>
                    <p class="desc">Submit to Account session for clearance.
                    </p>
                  </li>
                  <li>
                    <p class="desc">Once clear from the Account session is done, then the Examination Branch will process the transcript.

                    </p>
                  </li>
                  <li>
                    <p class="desc">Transcript will be provided to the student within 40 days.

                    </p>
                  </li>
                  <p class="desc"><strong>Note: </strong>Accounts clearance period is not included in these 40 days.
                    And the transcript will be provided to the student only. In case if the student fails to collect the
                    transcript, the student will provide the affidavit on legal stamp paper with Oath Commissioner sign
                    and authorize the person who will receive the transcript on his/her behalf along with signatures of
                    both and photocopy of CNIC of both.

                  </p>

                </ul>
              </div>
            </div>
          </div>
        </div>

        <div id="Contact-content" class="container hidden">
          <div id="Contact" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12 text-start">
                <h2 class="blue main-head">
                  Giving
                </h2>
                <br>



                <p class="desc">At Northern University, we believe that every contribution, big or small has the power to
                  change lives. We welcome donations in the form of Zakat, Sadaqah, or general contributions, all of which are
                  channeled transparently and responsibly to support students in need.<br><br>
                  Your Zakat or Sadaqah can:<br>
                  <strong>.</strong> Cover the tuition fees of deserving students who would otherwise be unable to pursue higher education.<br>
                  <strong>.</strong> Provide food and basic necessities for hostel residents coming from remote and economically challenged areas.<br>
                  <strong>.</strong> Fund essential academic resources such as books, uniforms, and learning materials.<br><br>

                  Whether you are an individual, a family, or an organization looking to make a meaningful impact,
                  your donation helps shape a future where education is not a privilege but a right.<br><br>
                <h4 style="text-align: center;">How to Give:</h4><br>
                Donations can be made via bank transfer, cheque, or in person at our designated donation office.
                We ensure complete transparency and provide official receipts for all contributions.
                Donors are also welcome to visit and see firsthand how their generosity is making a difference.
                <br><br>
                By giving to Northern University, you’re not just supporting a student, you’re investing in a ripple effect that uplifts families and strengthens communities.













                <p>




              </div>
            </div>
          </div>
        </div>


        <div id="Success-content" class="container hidden">
          <div id="Success" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12 text-start">
                <h2 class="blue main-head">
                  Success Stories
                </h2>
                <br>



                <p class="desc">Northern University has many inspiring success stories of students who received zakat
                  support during their studies. Some of these students, like one who received help in 2008, have gone
                  on to work at respected places such as the US Embassy and UNESCO. Today, he wishes to give back by
                  donating his own zakat to help others, just like he was once helped. These stories show the real
                  impact of supporting education and how it can change lives.</p>


              </div>
            </div>
          </div>
        </div>





        <!-- <div id="qec-events-content" class="container hidden">
          <div id="qec-events" class="content col-lg-11" style="width: 1150px; margin-left: 28px;">
            <h2 class="blue">
              Members of BASR
            </h2><br>
            <table class="basr-member-table">
              <thead>
                <tr>
                  <th>Sr.#</th>
                  <th>NAME OF MEMBERS</th>
                  <th>DESIGNATION</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>1</td>
                  <td>Dr. Munawar Hashmi</td>
                  <td>Chairman (Rector)</td>
                </tr>
                <tr>
                  <td>2</td>
                  <td>Prof. Dr. Muhammad Jamil Sawar</td>
                  <td>Member (Nominee of the Board of Trustee)</td>
                </tr>
                <tr>
                  <td>3</td>
                  <td>Mr. Taha Jamil Sawar</td>
                  <td>Member (Pro-Rector)</td>
                </tr>

                <tr>
                  <td>4</td>
                  <td>Dr. Mohsin Raza</td>
                  <td>Member (Dean Faculty of Arts and Social Sciences)
                  </td>
                </tr>
                <tr>
                  <td>5</td>
                  <td>Dr. Mohsin Raza</td>
                  <td>Member (Dean Faculty of Sciences)</td>
                </tr>
                <tr>
                  <td>6</td>
                  <td>Dr. Naseer Ahmed Sajid</td>
                  <td>Member (Dean Faculty of Engineering and Information
                    Technology)</td>
                </tr>
                <tr>
                  <td>7</td>
                  <td>Dr. Rabia Tabassum</td>
                  <td>Member (Professor Education Department)</td>
                </tr>
                <tr>
                  <td>8</td>
                  <td>Dr. Syed Tahir Ali Shah</td>
                  <td>Member (Director QEC)</td>
                </tr>

                <tr>
                  <td>9</td>
                  <td>Dr. Munir Ahmad</td>
                  <td>Member (Associate Professor BIIT, Rawalpindi)</td>
                </tr>
                <tr>
                  <td>10</td>
                  <td>Dr. Pervaiz Ahsan Khan</td>
                  <td>Member (Consultant)</td>
                </tr>
                <tr>
                  <td>11</td>
                  <td>Dr. Muhammad Nasir</td>
                  <td>Member (Principal, Govt Higher Secondary School
                    Risalpur Cantt)</td>
                </tr>

                <tr>
                  <td>12</td>
                  <td>Dr. Syed Tahir Ali Shah</td>
                  <td>Member (Registrar-NU)</td>
                </tr>
                <tr>
                  <td>13</td>
                  <td>Dr. Khurram Javid</td>
                  <td>Member/Secretary (Director Advanced Studies and
                    Research/HOD Mathematics)</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div> -->



        <!-- <div id="rules-content" class="container" style="display: none;">
          <div id="rules" class="content col-lg-11" style="width: 1150px; margin-left: 28px;">
            <div class="row">
              <div class="col-sm-12" style="text-align: left;">
                <h2 class="blue">
                  Rules and procedures for BASR-Meetings
                </h2>
                <br>
                <p class="desc">
                  The rules and procedures for meetings of the Board of Advanced Studies and Research (BASR) according
                  to the Higher Education Commission (HEC) of Pakistan at Northern University typically include several
                  key elements to ensure effective governance and oversight. Here’s an outline based on standard
                  practices that HEC promotes:
                </p>

                <p class="desc">• BASR should meet at least once every semester or as required to address ongoing
                  research and academic matters.</p>

                <p class="desc">• The agenda must be prepared by the chairperson and distributed to members in advance,
                  typically at least one week before the meeting.</p>

                <p class="desc">• Members can suggest additional items to be included in the agenda before its
                  finalization.</p>

                <p class="desc">• A specific number of members must be present for the meeting to be valid, usually
                  defined as a simple majority.</p>

                <p class="desc">• The chairperson leads the meeting, facilitating discussions and ensuring all members
                  have an opportunity to contribute.</p>

                <p class="desc">• Accurate minutes must be recorded, detailing discussions, decisions, and any action
                  items assigned.</p>

                <p class="desc">• Decisions may be made by consensus or through a formal vote, depending on the nature
                  of the issue.
                </p>

                <p class="desc">• Voting outcomes and decisions must be documented in the minutes.</p>

                <p class="desc">• Members are expected to maintain confidentiality regarding discussions that involve
                  sensitive information or proprietary research.</p>

                <p class="desc">• At the end of each meeting, specific responsibilities for action items should be
                  assigned to members to ensure follow-up.</p>

                <p class="desc">• The board's effectiveness and adherence to its mission and responsibilities may be
                  reviewed periodically to enhance governance practices.</p>

                <p class="desc">• BASR is often required to submit regular reports to the university's administration
                  and HEC regarding its activities, decisions, and research oversight.</p>

                <p class="desc">• The record of proceedings of meetings of the BASR will be maintained by the Secretary
                  and confirmed by the Rector/Chairperson. The proceedings after authentication by the Rector will be
                  circulated among the members. An advance copy of a paragraph of the proceedings may, with the
                  permission of the Rector, be issued for necessary action.
                </p>

                <p class="desc">• The BASR is authorised for a change of supervisor.</p>

                <p class="desc">• The approval of subjects for research and appointment of supervisors in the case of MS
                  examination will be accorded by the Chairperson on behalf of the BASR on the recommendations of the
                  Board of Studies concerned.</p>

                <p class="desc">• The approval of the research proposal and appointment of supervisor/s in the case of
                  Ph.D. examination will be accorded by the BASR when the candidate has satisfied the members of BASR
                  through the presentation.</p>

                <p class="desc">• A previous decision of the BASR shall not ordinarily be reconsidered within one year
                  of the date of the decision in a subsequent meeting of the BASR unless the Vice-Chancellor recommends
                  so.</p>

                <p class="desc">• The rules may be added to, changed, or modified from time to time at the discretion of
                  the BASR.</p>
              </div>
            </div>
          </div>
        </div> -->









      </div>
    </div>
    <a href="https://wa.me/+923115373846" class="whatsapp-icon" target="_blank" title="Chat with us on WhatsApp">
      <img src="assets1/icons/whatsapp1.png" alt="WhatsApp">
    </a>
    <?php include 'footer.php'; ?>



    <!-- main js  -->

    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/fontawesome.min.js"></script>
    <script src="assets/js/magnific.min.js"></script>
    <script src="assets/js/nice-select.min.js"></script>
    <script src="assets/js/slick.min.js"></script>
    <script src="assets/js/owl.min.js"></script>
    <script src="assets/js/counter-up.min.js"></script>
    <script src="assets/js/circle-progress.js"></script>
    <script src="assets/js/waypoint.min.js"></script>
    <script src="assets/js/wow.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="assets/js/main.js"></script>


    <script>
      function hideLoader() {
        $('.preloader').fadeOut(100);
      }

      $(document).ready(function() {
        setTimeout(hideLoader, 200);

        // Activate the 'intro' list item and show its content by default
        const introListItem = $("ul li[data-target='intro']");
        introListItem.addClass('active').css({
          'background-color': '#3e4095',
          'color': 'white',

        });

        // Show the intro content by default
        $("#intro-content").show();

        // Smooth scroll to the intro content on page load
        $('html, body').animate({
          scrollTop: $("#intro-content").offset().top - 150
        }, 500);

        $('#qec-flow-chart ul li a').hover(
          function() {
            $(this).closest('li').find('a').addClass('highlight');
          },
          function() {
            $(this).closest('li').find('a').removeClass('highlight');
          }
        );

        $("ul li").click(function() {
          var targetId = $(this).data("target");

          // Remove 'active' class from all list items within the same ul
          $(this).siblings().removeClass('active');
          $(this).siblings().css({
            'background-color': 'transparent',
            'color': '#3e4095'
          });

          $(this).addClass('active');
          $(this).css({
            'background-color': '#3e4095',
            'color': 'white',

          });

          $(".content").hide();
          $(".info-table").show();
          $("#" + targetId).show().attr('aria-current', 'true');
          $("#" + targetId + "-content").show();

          // Smooth scrolling to the top of the content section
          $('html, body').animate({
            scrollTop: $("#" + targetId + "-content").offset().top - 150
          }, 500);

          return false;
        });
      });
    </script>
</body>

</body>

</html>