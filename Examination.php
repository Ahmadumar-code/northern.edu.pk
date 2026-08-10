<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
<meta charset="UTF-8">
<meta name="language" content="English">
<meta name="description" content="Access academic resources, textbooks, journals, and study support services at the Northern University Library, Nowshera.">
<meta name="keywords" content="Northern University Library, NU Library, Textbooks, Journals, Academic Resources, Study Support, Nowshera University Library">
<title>Examination | Northern University</title>

<meta property="og:title" content="Examination | Northern University">
<meta property="og:description" content="Check exam policies, schedules, and resources for students at Northern University.">
<!-- <meta property="og:url" content="https://www.northern.edu.pk/examination"> -->
<meta property="og:image" content="https://www.northern.edu.pk/assets/img/all-img/logo.webp">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Northern University">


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
        margin-left: 0 !important;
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

    @media (max-width:  100%) {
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

  <div class="section best-deal mt-5">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="section-heading maain-heading">
            <h1 class="main-head blue fs-1">Examination</h1>
          </div>
        </div>
      </div>


      <div class="tab-pane fade show active" role="tabpanel">
        <div class="row" id="basr-row">
          <div class="col-lg-7 mt-1">


            <div class="image-container" id="basr-img-cont">
              <img src="assets1/images/Examination.webp" alt="Examination Department at Northern University - Conducting and managing academic assessments">
            </div>
          </div>

          <div class="col-lg-4 mt-4">
            <div class="card cards">
              <div class="card-body cards-body">
                <div class="info-table">
                  <ul>
                    <li class="list-group-item" data-target="intro">Academic Calendar</li>
                    <li class="list-group-item" data-target="Contact">Contact Us</li>
                    <li class="list-group-item" data-target="CoE-functions">Function of Controller of Examination</li>
                    <li class="list-group-item" data-target="qec-functions">Functions of Data Cell</li>
                    <li class="list-group-item" data-target="qec-flow-chart">Hierarchy</li>
                    <li class="list-group-item" data-target="apply-degree">How to apply for Degree</li>
                    <li class="list-group-item" data-target="apply-transcript">How to apply for Transcript</li>
                    <li class="list-group-item" data-target="Examination-Policy">Examination Policy</li>

                  <li class="list-group-item" data-target="degree-verification">Degree Verification</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="container">
        <div id="intro-content" class="container" style="margin-bottom:200px">
          <div id="intro" class="content col-lg-11">

            <h2 class="blue main-head fs-2">Academic Calendar</h2>
            <table class="basr-member-table">
              <thead>
                <tr>
                  <th colspan="3" class="text-center">Spring Semester-2026
                  </th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Registration of Courses of New Students</td>
                  <td>20-02-2026 <br> (Friday)</td>
                  <td>22-02-2026</td>
                </tr>
                <tr>
                  <td>Registration of Courses of Continuing Students</td>
                  <td>20-02-2026
                  <br> (Friday)</td>
                  <td>22-02-2026</td>
                </tr>
                <tr>
                  <td>Orientation of New Students</td>
                  <td>20-02-2026 <br> (Friday)</td>
                  <td></td>
                </tr>

                <tr>
                  <td>Commencement of  Classes </td>
                  <td>23-02-2026 <br> (Monday)</td>
                  <td>06-07-2026</td>
                </tr>
                <!-- <tr>
                  <td>Commencement of Undergraduate Classes </td>
                  <td>24-02-2025 <br> (Monday)</td>
                  <td>08-07-2025</td>
                </tr> -->
                <tr>
                  <td>Mid Semester Examinations</td>
                  <td>27-04-2026 <br> (Tuesday)</td>
                  <td>03-05-2026</td>
                </tr>
                <tr>
                  <td>Co-Curricular Activities (Students’ week)</td>
                  <td>06-04-2026 <br> (Monday)<br> </td>
                  <td>10-04-2026 <br> </td>
                </tr>
                <tr>
                  <td>Reserve Days </td>
                  <td>06-07-2026 (Monday)   </td>
                  <!--<br> and <br> 02-02-2026 (Monday) -->
                  <td></td>
                </tr>

                <tr>
                  <td>End Semester Examinations
                  </td>
                  <td>07-07-2026 <br> (Tuesday)</td>
                  <td>14-07-2026</td>
                </tr>
                <tr>
                  <td>Result Declaration/ Notification Date</td>
                  <td>24-07-2026 <br> (Friday)</td>
                  <td></td>
                </tr>

                <tr>
                  <td>Semester End Break</td>
                  <td>15-07-2026</td>
                  <td>23-07-2026</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Degree Verification Section -->
<section id="degree-verification-content" class="container" style="margin-bottom:200px">
  <div id="degree-verification" class="content col-lg-11">
    <div class="row">
      <div class="col-sm-12 text-start">
        <h2 class="blue main-head">Verify Your Degree Online</h2>
        <p class="desc">
          Instantly check your degree status with Northern University's official records. Click the button below to access our secure verification system and view authenticated results.
        </p>

        <div class="text-center my-4">
          <a id="degree-verification-btn" 
             href="https://northern.edu.pk/Degree-Verificationlist.php" 
             class="btn btn-primary"
             style="background-color: #3e4095; color: white !important; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 16px; transition: background-color 0.3s; box-shadow: 0 2px 5px rgba(0,0,0,0.2);"
             aria-label="Click to verify your degree from Northern University">
            Start Degree Verification
          </a>
        </div>

      </div>
    </div>
  </div>
</section>
<!-- End Degree Verification Section -->


        <div id="qec-flow-chart-content" class="container-fluid hidden" style="margin-bottom:200px">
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
        <!-- Examibnation-Policy-->

        <div id="Examination-Policy-content" class="container hidden" style="margin-bottom:200px">
  <div id="Examination-Policy" class="content col-lg-11">
    <div class="row">
      <div class="col-sm-12 text-start">
        <h2 class="blue main-head">
        Regulations for the Examinations
        </h2>
        <br>

      
        <p class="desc">These regulations shall apply to all students on the rolls of the University.</p>

        <p class="desc"><strong>1. Dates for Examinations:</strong><br>The dates of the commencement of the final examinations shall be notified by the Controller of Examinations.</p>
        <p class="desc"><strong>2. Center of Examinations:</strong><br>All examinations of the University shall be held according to the date-sheet and venue notified by the Controller of Examinations.</p>
        <p class="desc"><strong>3. Conduct of Examinations:</strong><br>
          (a) The examinations will be conducted by respective teachers. The Head of Department will, however, make necessary arrangements for invigilation in case of a general course.<br>
          (b) If a candidate's paper is lost (in part or whole) after having been received by the teacher/examiner and if the candidate passes in all other courses of the examination, he/she may be required to appear in the lost paper on a date fixed by the Controller of Examinations.<br>
          (c) In case of dispute as to whether a candidate's paper was duly received or not, the finding of the Controller of Examinations shall be final.<br>
          (d) No make-up examination shall be allowed (mid-semester exam or final exam), due to any reason.
        </p>
        <p class="desc"><strong>4. Breach of Examination Rules (Unfair Means):</strong><br>
          (a) If any candidate is detected giving or receiving assistance in connection with the examination, he/she shall be expelled from the examination room.<br>
          (b) For closed book papers: If it is found that a candidate has access to, or is in possession of papers, books or notes, which might possibly be of assistance to him/her:<br>
          (i) but that his/her access to, or possession of such books, notes or papers was inadvertent (may be decided by the Superintendent of Exams), his/her answer-book shall be cancelled, as a disciplinary measure without any implication of moral turpitude; and<br>
          (ii) in other cases of possession he/she will be disqualified from passing any examination in that semester.<br>
          (c) Any candidate detected giving or receiving assistance, or found guilty of copying from any other candidate's answer-book or allowing any other candidate to copy his/her answer-book, or using or attempting to use these or any other unfair means, shall be punished, ranging from cancellation of paper to disqualification from passing any examination for a period not exceeding two academic years. The extent of the punishment shall be decided by the Superintendent of Exams on duty in consultation with the Controller of Examinations.<br>
          (d) Notwithstanding any other law for the time being in force and without prejudice to any remedy upon the University under such law:<br>
          (i) Any candidate found guilty of deliberate previous arrangements to cheat in the examination such as smuggling in another answer-book, impersonation or misconduct of a serious nature if he/she is on the rolls of the University, shall be disqualified for a period of not less than one academic year and not more than three academic years.<br>
          (ii) If the impersonator is not on the rolls of the University, the Controller of Examinations will forward his/her name to the Registrar, who shall report the matter to the police with the permission of the Rector.<br>
          (iii) Provided that in a case covered by clause (a) above, a candidate or the impersonator, on the expiry of three years including the examination in connection with which he/she was declared to be not fit and proper person to be admitted to any future examination, as a special case, be exempted by the BOG from further application of this Regulation with the sanction of the Rector.<br>
          (e) Any candidate using abusive or obscene language in the answer-book, shall be disqualified from passing any examination that semester.<br>
          (f) Any candidate forging another person's signatures on the attendance sheet shall be disqualified from passing any examination in that semester.<br>
          (g) Candidates guilty of communicating, or attempting to communicate, with Examiners with the objective of influencing them in the award of their marks, shall be deemed to have used, or attempted to use, unfair means and shall be punished accordingly. Communication of this nature addressed to the Controller of Examinations or other officers of the University shall be treated as falling in the same category and the candidate concerned shall be disqualified from passing any examination in that semester.<br>
          (h) Any candidate who refuses to obey the teacher/examiner conducting the examination in the Examination Hall, or changes his seat with another candidate, creates disturbance of any kind during the examination, or otherwise misbehaves in or around any Examination Hall, shall be liable to expulsion by the teacher/examiner as well as to any of the following punishments according to the seriousness of the offence:<br>
          (i) Cancellation of the particular answer-book concerned.<br>
          (ii) Disqualification for up to two academic years.<br>
          (i) The Examiner concerned shall report, without delay, each case in detail with evidence and explanation of the candidate concerned for final orders of the University Authorities through the Controller of Examinations.<br>
          (j) Any candidate found in possession of fire-arms or anything capable of being used as a weapon of offence in or around any Examination Hall, shall be liable to expulsion by the examiner as mentioned above and to disqualification for up to two years.
        </p>
        <p class="desc"><strong>5. Grading of Answer Books:</strong><br>
          (a) The answer-books will be graded and signed by the respective teachers, as may be determined by Head of Department and/or Deans.<br>
          (b) The graded answer-books of mid-semester exam shall be shown to the students before submission to the Examination Branch.
        </p>
        <p class="desc"><strong>6. Submission of Results:</strong><br>
          (a) The results of all the examinations shall be completed and sent to the Examination Branch within seven days, in case of general classes and/or a class with more than 20 students, and four days in case of a class with less than 20 students, of the day of examination of the course under sealed cover along with the attendance of the students.<br>
          (b) In each Faculty the respective Board of Faculty will examine all problems regarding uniformity/standards in tests, examinations, assignments etc. before the declaration of results for the Semester, or any appeal from the student or teacher of any other related matter. The decision of the Board shall be final.
        </p>
        <p class="desc"><strong>7. Checking of Answer Books:</strong><br>
          (a) All answer-books received from the Examiners after marking, shall be checked in the Examination Branch for the purpose listed in the duties of answer-book checkers. These checking officers shall be appointed by the Rector from among the Faculty members of the University.<br>
          (b) The tabulation of the result shall also be carried out in the Examination Branch by these checking officers and the result sheets signed by them shall be submitted to the Examination Branch.<br>
          (c) If a mistake or discrepancy of a serious nature in the marking of the scripts comes to the notice of the Controller of Examinations, he/she shall take action to get it rectified after obtaining proper orders from the Rector.
        </p>
        <p class="desc"><strong>8. Publication of Result:</strong><br>
          (a) The result of a particular examination will be notified by the Controller of Examinations.<br>
          (b) In case the result of a particular candidate or candidates is wrongly declared, the Rector shall issue orders that the mistake be rectified in a manner which appears to him/her to be just and proper.<br>
          (c) An approach made by a relative, guardian or a friend of a candidate will, as a rule, be considered to be on behalf of the candidate, who shall be punished as laid down in the Regulation. The making of an appeal to the Examiner through an answer-book by a candidate is prohibited. The answer-paper in which such an appeal is made shall be liable to be canceled.<br>
          (d) The Rector may order with-holding of the result of a particular candidate or candidates, if it is considered necessary in the interest of the University.<br>
          (e) Each successful candidate at a degree examination shall be conferred the degree at the subsequent convocation held for the purpose. The Dean shall present candidates for admission to degree (except honorary Degrees) in the courses falling within the preview of the concerned Faculty.<br>
          (f) The candidates, who are not able to present themselves at the convocation, shall be granted the degree in absentia on request and on payment of the prescribed fees.<br>
          (g) After the notification of the result, each successful candidate shall receive a certificate/diploma of passing the examination in the prescribed form signed by the Controller of Examinations.<br>
          (h) The Controller of Examinations shall issue provisional certificate and detailed marks certificates (transcripts) on prescribed forms to the successful candidates, on request and payment of prescribed fee.
        </p>
        <p class="desc"><strong>9. Re-checking and Storage of Answer Books:</strong><br>
          (a) Re-checking of the answer-books shall be allowed only on payment of prescribed fee per course not later than one month after the result notification.<br>
          (b) Re-checking of the answer-books will be done to ensure that:<br>
          (i) totals have been rightly brought forward.<br>
          (ii) there is no mistake in the grand total on the cover of the title page of the answer-book.<br>
          (iii) no portion of the answer-book has been left unmarked and/or<br>
          (iv) the answer-book has not been changed.<br>
          (c) Reassessment/evaluation of the answer-book shall not be permissible in any case.<br>
          (d) Answer-books of examinations shall be stored for five years from the date of commencement of the examination and after that period these shall be destroyed (shredded or burnt), after getting approval from the Rector. The Controller of Examinations shall ensure that the stored answer-books, after the lapse of the fixed period are properly disposed off, only by burning or shredding.<br>
          (e) Award lists will be stored permanently in electronic and hard form.
        </p>
      </div>
    </div>
  </div>
</div>




        <div id="CoE-functions-content" class="container hidden" style="margin-bottom:200px">
          <div id="CoE-functions" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12 text-start">
                <h2 class="blue main-head">
                  Functions of Controller of Examinations
                </h2>
                <br>

                <ul id="carreer">
                  <li>
                    <p class="desc">Organize and schedule examinations as per the academic calendar.</p>
                  </li>
                  <li>
                    <p class="desc">Communicate examination schedules, rules, and guidelines to students and faculty.</p>
                  </li>
                  <li>
                    <p class="desc">Coordinate with faculty for the preparation, moderation, and confidentiality of question 
                    papers. 
                    </p>
                  </li>
                  <li>
                    <p class="desc">Set up examination venues and ensure proper seating arrangements and infrastructure.</p>
                  </li>
                  <li>
                    <p class="desc">Oversee the smooth conduct of examinations and resolve issues in real-time.
                    </p>
                  </li>
                  <li>
                    <p class="desc">Investigate and take appropriate actions against unfair means during exams.</p>
                  </li>
                  <li>
                    <p class="desc">Compile, verify, and announce results in a timely and accurate manner.</p>
                  </li>
                  <li>
                    <p class="desc">Manage the issuance of mark sheets, transcripts, and degrees to students.</p>
                  </li>
                  <li>
                    <p class="desc">Keep secure and organized records of examinations, results, and related correspondence.
                    </p>
                  </li>
                  <li>
                    <p class="desc">Collaborate with academic departments to align examination practices with curriculum 
                    requirements.</p>
                  </li>
                  <li>
                    <p class="desc">Ensure compliance with institutional and regulatory examination policies.</p>
                  </li>
                  <li>
                    <p class="desc">Utilize examination management software for efficiency and accuracy.</p>
                  </li>
                  <li>
                    <p class="desc">Address and resolve student grievances related to examinations and results.</p>
                  </li>
                  <li>
                    <p class="desc">Recommend and implement changes to improve the examination process.</p>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>


        <div id="apply-degree-content" class="container hidden" style="margin-bottom:200px">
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
                    a.  Attested Photocopy of Matric Certificate<br>
                    b.  Attested Photocopy of Transcript (front and back both side) for which the degree is applied<br>
                    c.  Attested Photocopy of your CNIC<br>
                    d.  Paid Fee Slip(fee for normal apply Rs. 8600/- , fee for urgent apply Rs. 15,000/-)

                    </p>
                  </li>
                  <li>
                    <p class="desc">Submit the Degree Application Form with all the documents mentioned above in  the Examination Branch.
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

        <div id="apply-transcript-content" class="container hidden" style="margin-bottom:200px">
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
                    a.  Attested Photocopy of Metric Certificate<br>
                    b.  Attested Photocopy of your CNIC<br>
                    c.  NU student ID Card<br>
                    d.  Latest passport size photograph.</p>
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

        <div id="Contact-content" class="container hidden" style="margin-bottom:200px">
          <div id="Contact" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12 text-start">
                <h2 class="blue main-head">
                  Contact Us
                </h2>
                <br>

              
                 
                    <p class="desc">For any queries, assistance, or official correspondence, 
                      it is encouraged to reach out to the Data Cell / Controller of Examinations. 
                      The Data Cell is committed to providing timely support and guidance.<br><br> 
                       Please feel free to contact us at the following:<br><br>

                       <!-- <strong>WhatsApp:</strong> <a href="https://wa.me/923330100967" target="_blank">+92 333 0100967</a><br>
                       <strong>Mobile: </strong><a href="tel:+923330100967">+92 333 0100967</a><br>
                       <strong>Email: </strong><a href="mailto:controller.exams@northern.edu.pk">controller.exams@northern.edu.pk</a> -->


                       <p>
  <strong><i class="fab fa-whatsapp" style="color:#3e4095;"></i> </strong>
  <a href="https://wa.me/923330100967" target="_blank" >+92 333 0100967</a>
</p>
<p>
  <strong><i class="fas fa-phone" style="color:#3e4095;"></i> </strong>
  <a href="tel:+923330100967" >+92 333 0100967</a>
</p>
<p>
  <strong><i class="fas fa-fax" style="color:#3e4095;"></i> </strong>
  <a href="tel:+92923616018" >092 3616018</a>
</p>
<p>
  <strong><i class="fas fa-envelope" style="color:#3e4095;"></i> </strong>
  <a href="mailto:controller.exams@northern.edu.pk" >controller.exams@northern.edu.pk</a>
</p>
               
                  
                
              </div>
            </div>
          </div>
        </div>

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
            'color': 'black'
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