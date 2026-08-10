<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="UTF-8">
  <meta name="language" content="English">
  <meta name="description"
    content="The QEC at Northern University ensures continuous quality improvement in teaching and research.">
  <meta name="keywords"
    content="QEC, Quality Assurance, Higher Education Quality, Quality Enhancement Cell NU, Institutional Development">
  <title>Quality Enhancement Cell (QEC) | Northern University</title>

  <meta property="og:site_name" content="Northern University">
  <meta property="og:title" content="Quality Enhancement Cell | Northern University">
  <meta property="og:description"
    content="Promoting quality in academics and research through QEC at Northern University.">
  <meta property="og:image" content="https://www.northern.edu.pk/assets/img/all-img/logo.webp">
  <!-- <meta property="og:url" content="https://www.northern.edu.pk/qec"> -->
  <meta property="og:type" content="website">



  <link rel=icon href="assets/img/about/Whitelogo.webp" sizes="30x30" type="image/png">
  <link rel=apple-touch-icon href="assets/img/all-img/logo.webp" />


  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/animate.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
  <link rel="stylesheet" href="assets/css/inpage-style.css">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <style>
    body {
      background-color: white !important;
    }

    .list-group-item.active {

      border-color: transparent;
    }

    .department-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      padding: 20px;
    }

    .department-card {
      background-color: #eef7f1;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      padding: 20px;
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .department-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }

    .department-card a {
      text-decoration: none;
      font-size: 1rem;
      color: #3a48a1;
      font-weight: 600;
    }

    .department-card a::after {
      content: "";
      transition: margin-left 0.3s ease;
    }

    .department-card a:hover::after {
      margin-left: 5px;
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

    .department-card {
      display: block;
      padding: 20px;
      background-color: #f8f9fa;
      border: none;
      text-align: center;
      text-decoration: none;
      /* Removes underline */
      color: #3e4095;
      /* Ensures text remains visible */
      border-radius: 8px;
      transition: background-color 0.3s;
    }

    .department-card .font {
      font-weight: bold;
    }

    .department-card:hover {
      background-color: none;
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
      /* padding: 8px;
    border: 1px solid #ccc; */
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

      #basr-img-cont {
        margin-bottom: 20px !important;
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

      .main-head {
        font-size: 22px !important;
      }

      .main-head-2 {
        font-size: 17px !important;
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

      .department-grid {
        margin-left: -10px !important;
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

    @media (max-width: 360px) {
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

      .department-grid {
        margin-left: -21px !important;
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
      color: #666;
      font-family: arial, verdana, tahoma;
      font-size: 14px;
      /* Increase font size */
      display: inline-block;
      border-radius: 5px;
      transition: all 0.5s;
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
        margin-right: -230px;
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

    body {
      font-family: Arial, sans-serif;
      line-height: 1.6;
      margin: 0;
      padding: 0;
      background-color: #f4f4f4;
      color: black;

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

    #carreer {
      list-style-type: disc !important;
      color: #3e4095 !important;
    }

    #carreer-2 {
      list-style-type: disc !important;
      color: #333333 !important;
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

    h2,
    h3 {
      text-align: center;
      color: #3e4095;
      margin-top: 5px;
    }

    p {
      color: black;
      margin-top: 5px;
      text-align: justify;
    }

    .fixed-navbar {
      border-bottom: 2px solid #3e4095;

      position: fixed;
      top: 0;
      left: 0;
      background-color: white;
      margin-top: -30px;
      padding: 10px 20px;
      z-index: 1000;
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

    .standards-container {
      background-color: #f8f9fa;
      border-radius: 8px;
      padding: 20px;
      margin: 20px 0;
    }

    .standards-list {
      columns: 2;
      -webkit-columns: 2;
      -moz-columns: 2;
      column-gap: 30px;
    }

    .standards-list li {
      margin-bottom: 12px;
      break-inside: avoid;
      -webkit-column-break-inside: avoid;
      page-break-inside: avoid;
    }

    ol.standards-list {
      color: #0a0a0a !important;
    }

    @media (max-width: 768px) {
      .standards-list {
        columns: 1;
        -webkit-columns: 1;
        -moz-columns: 1;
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

<body>
  <div class="preloader">
    <div class="loader"></div>
  </div>
  <div class="fixed-navbar">
    <?php include 'navbar.php'; ?>
  </div>

  <div class="section best-deal" style="margin-top: 0px;">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="section-heading" style="text-align: center; margin-top:170px; margin-bottom:20px;">
            <h1 class="main-head blue fs-1">Quality Enhancement Cell (QEC)</h1>
          </div>
        </div>
      </div>


      <div class="tab-pane fade show active" role="tabpanel">
        <div class="row" style="display: flex; align-items: center; justify-content: center;">
          <div class="col-lg-7 mt-1">


            <div class="image-container" style="width: 100%; max-width: 700px;" id="basr-img-cont">
              <img src="assets1/images/QEC2.webp" style="width: 100%; object-fit: cover;"
                alt="Quality Enhancement Cell (QEC) at Northern University - Ensuring academic quality and continuous improvement">
            </div>
            <div class="image-container" style="width: 100%; max-width: 700px;" id="basr-img-cont">
              <img src="assets1/images/QEC 12.webp" style="width: 100%; object-fit: cover;"
                alt="Quality Enhancement Cell (QEC) at Northern University - Ensuring academic quality and continuous improvement">
            </div>
          </div>



          <div class="col-lg-4 mt-4">
            <div class="card"
              style="background-color: white; box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1); min-height:300px;margin-top:-20px;">
              <div class="card-body" style="display: flex; flex-direction: column; min-height: 250px; ">
                <div class="info-table"
                  style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                  <ul
                    style="list-style: none; padding: 0; height: 100%; display: flex; flex-direction: column; justify-content: space-between; margin-top:-5px">
                    <li
                      style="border-bottom: 2px solid #3e4095!important; padding-bottom: 10px; color: black; font-size: 16px; font-weight: 600;"
                      class="list-group-item" data-target="intro">Introduction</li>
                    <li
                      style="border-bottom: 2px solid #3e4095!important; padding-bottom: 10px; color: black; font-size: 16px; font-weight: 600;"
                      class="list-group-item" data-target="mission-vission">Mission and Vision</li>
                    <li
                      style="border-bottom: 2px solid #3e4095!important; padding-bottom: 10px; color: black; font-size: 16px; font-weight: 600;"
                      class="list-group-item" data-target="qec-objectives">QEC Objectives & Key Policies</li>
                    <li
                      style="border-bottom: 2px solid #3e4095!important; padding-bottom: 10px; color: black; font-size: 16px; font-weight: 600;"
                      class="list-group-item" data-target="iqc-members">IQC Members</li>
                    <li
                      style="border-bottom: 2px solid #3e4095!important; padding-bottom: 10px; color: black; font-size: 16px; font-weight: 600;"
                      class="list-group-item" data-target="qec-structure">QEC Structure</li>
                    <li
                      style="border-bottom: 2px solid #3e4095!important; padding-bottom: 10px; color: black; font-size: 16px; font-weight: 600;"
                      class="list-group-item" data-target="qec-functions">QEC Secretariat & Publications</li>
                    <li
                      style="border-bottom: 2px solid #3e4095!important; padding-bottom: 10px; color: black; font-size: 16px; font-weight: 600;"
                      class="list-group-item" data-target="qec-calender">QEC Activities Calendar</li>
                    <!-- <li
                      style="border-bottom: 2px solid #3e4095!important; padding-bottom: 10px; color: black; font-size: 16px; font-weight: 600;"
                      class="list-group-item" data-target="qec-policies">Key Policies</li> -->
                    <!-- <li
                      style="border-bottom: 2px solid #3e4095!important; padding-bottom: 10px; color: black; font-size: 16px; font-weight: 600;"
                      class="list-group-item" data-target="qec-publication">QEC Publications</li> -->
                    <li
                      style="border-bottom: 2px solid #3e4095!important; padding-bottom: 10px; color: black; font-size: 16px; font-weight: 600;"
                      class="list-group-item" data-target="ripe">RIPE & SPGR</li>
                    <li
                      style="border-bottom: 2px solid #3e4095!important; padding-bottom: 10px; color: black; font-size: 16px; font-weight: 600;"
                      class="list-group-item" data-target="self-assessment-process">
                      Self Assessment process
                    </li>
                    <!-- <li style="border-bottom:none !important;" class="selful-container active">
                      <ul class="selful">
                        <li class="list-group-item " data-target="team"><a href="#team"
                            style="text-decoration: none; color: inherit;">Team</a></li>
                         <li class="list-group-item" data-target="staff"><a href="#staff"
                            style="text-decoration: none; color: inherit;">Staff</a></li>
                      </ul>
                    </li>

                    <style>
                      .selful-container {
                        display: none;
                      }

                      .selful-container,
                      .selful-container:active,
                      .selful-container.active {
                        background-color: transparent !important;
                        color: inherit !important;
                        /* Add any other properties you want to reset */
                      }

                      .selful-container:hover {
                        background-color: transparent !important;
                      }

                      .selful {
                        padding-left: 20px;
                        margin-top: 10px;
                      }

                      .selful li {
                        padding: 5px 20px;
                        color: #555;
                        list-style-type: none;
                      }
                    </style>
 -->

                    <!-- <li
                      style="border-bottom: 2px solid #3e4095!important; padding-bottom: 10px; color: black; font-size: 16px; font-weight: 600;"
                      class="list-group-item" data-target="spgr">SPGR</li> -->
                    <li
                      style="border-bottom: 2px solid #3e4095!important; padding-bottom: 10px; color: black; font-size: 16px; font-weight: 600;"
                      class="list-group-item" data-target="industry">Accreditation & Ranking</li>
                    <!-- <li
                      style="border-bottom: 2px solid #3e4095!important; padding-bottom: 10px; color: black; font-size: 16px; font-weight: 600;"
                      class="list-group-item" data-target="ranking">Ranking</li> -->
                    <li
                      style="border-bottom: 2px solid #3e4095!important; padding-bottom: 10px; color: black; font-size: 16px; font-weight: 600;"
                      class="list-group-item" data-target="qec-capacity">QEC Capacity Building</li>
                    <!-- <li
                      style="border-bottom: 2px solid #3e4095!important; padding-bottom: 10px; color: black; font-size: 16px; font-weight: 600;"
                      class="list-group-item" data-target="qec-capacity">HEC Deliberative Session</li> -->
                    <li
                      style="border-bottom: 2px solid #3e4095!important; padding-bottom: 10px; color: black; font-size: 16px; font-weight: 600;"
                      class="list-group-item" data-target="qec-contact">Contact QEC</li>
                    <li
                      style="border-bottom: 2px solid #3e4095!important; padding-bottom: 10px; color: black; font-size: 16px; font-weight: 600;"
                      class="list-group-item" data-target="qec-downloads">QEC Downloads</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div id="qec-capacity-content" class="container-fluid hidden" style="margin-bottom:200px">
        <div id="qec-capacity" class="content col-lg-11">
          <div class="row">
            <div class="col-sm-12" style="text-align: left;">
              <h2 class="blue main-head">
                QEC Capacity Building
              </h2><br>
              <p class="desc">
                The Quality Enhancement Cell (QEC) at Northern University Nowshera strengthens institutional capacity through training, mentorship, and workshops. Please choose a tab below to view PSG Capacity Training or other capacity-building activities.
              </p>

              <div class="container-fluid mt-5 course-container">
                <div class="nav-wrapper">
                  <ul class="nav nav-tabs nav-section" role="tablist" style="list-style: none; padding: 0; display: flex; justify-content: space-between; flex-wrap: wrap; ">
                    <li class="nav-item" role="presentation" style="flex: 1; text-align: center;">
                      <a href="#" class="nav-link" id="faculty-development-tab" data-program="FACULTY-DEVELOPMENT" style="font-weight: 500; text-decoration: none; padding: 12px 16px; display: block; border: 1px solid #3e4095; border-radius: 8px;">Faculty Development</a>
                    </li>
                    <li class="nav-item" role="presentation" style="flex: 1; text-align: center;">
                      <a href="#" class="nav-link" id="bscs-tab" data-program="NAHE-HEC-NUMP" style="font-weight: 500; text-decoration: none; padding: 12px 16px; display: block; border: 1px solid #3e4095; border-radius: 8px;">NAHE-HEC-NUMP</a>
                    </li>
                    <li class="nav-item" role="presentation" style="flex: 1; text-align: center;">
                      <a href="#" class="nav-link" id="software-engineering-tab" data-program="PSG-Capacity" style="font-weight: 500; text-decoration: none; padding: 12px 16px; display: block; border: 1px solid #3e4095; border-radius: 8px;">PSG Capacity Training</a>
                    </li>
                  </ul>
                </div>
              </div>


              <div id="psg-content" class="capacity-tab-content">



                <div class="capacity-building-item mb-5">
                  <div class="capacity-header">
                    <div class="session-details">
                      <p><strong>📅 Date: </strong> April 16, 2026 </p>
                      <p><strong>⏰ Time:</strong> 02:00 PM – 03:30 PM </p>
                      <p><strong>📍 Venue:</strong> Conference Room</p>
                      <p><strong>🏫 Mode:</strong> On-Campus</p>
                    </div>
                  </div>
                  <p><strong>Speaker:</strong> Prof. Dr. Anis Ahmad (SI)</p>
                  <div class="session-description">
                    <p class="desc">
                      Prof. Dr. Anis Ahmad (SI) is a social scientist and Meritorious Professor of Comparative Ethics & Religions. He is founding Vice Chancellor of Riphah International University, Islamabad, Pakistan and has held academic roles in Malaysia, Pakistan, and the United States.
                    </p>
                    <p class="desc">
                      He carries teaching experience in universities in the United States, China, Malaysia and Pakistan, and staff colleges across Pakistan.
                    </p>
                    <p class="desc">
                      Dr. Anis has published more than 100 research papers and contributed to major international encyclopedias and journals.
                    </p>
                  </div>
                </div>

                <div class="capacity-building-item mb-5">
                  <div class="capacity-header">
                    <div class="session-details">
                      <p><strong>📅 Date:</strong> April 16, 2026 (Thursday)</p>
                      <p><strong>⏰ Time:</strong> 02:00 PM</p>
                      <p><strong>📍 Venue:</strong> Conference Room</p>
                    </div>
                  </div>
                  <div class="session-description">
                    <p class="desc">
                      Under the Mentoring Program for Universities (MPU), an online orientation session will guide the effective implementation of the program.
                    </p>
                  </div>
                </div>

                <div class="capacity-building-item mb-5">
                  <div class="capacity-header">
                    <h3 class="blue">🎓 PREE Training Session (On-Campus) 🎓</h3>
                    <div class="session-details">
                      <p><strong>📅 Date:</strong> Friday, 26 December</p>
                      <p><strong>⏰ Time:</strong> 11:00 a.m.</p>
                      <p><strong>📍 Venue:</strong> Board Room, Northern University Nowshera</p>
                      <p><strong>🏫 Mode:</strong> On-Campus</p>
                      <p><strong>👨‍🏫 Trainer:</strong> Dr. Mubashir Ahmad</p>
                    </div>
                  </div>
                  <div class="hec-image-container">
                    <img src="assets1/images/free.webp" alt="PREE Training Session (On-Campus)" class="session-image">
                    <div class="image-caption">
                      Northern University Nowshera's PREE Training Session (On-Campus)
                    </div>
                  </div>
                  <div class="session-description">
                    <p class="desc">
                      The Quality Enhancement Cell (QEC), Northern University Nowshera, is organizing a PREE Training Session for Program Team (PT) Members to strengthen understanding and effective implementation of PREE processes.
                    </p>
                    <h4 class="section-subtitle">📘 Why Attend?</h4>
                    <ul class="engagement-list">
                      <li>Clear understanding of PREE framework</li>
                      <li>Guidance on EOIs & evidence mapping</li>
                      <li>Improved accreditation readiness</li>
                    </ul>
                    <div class="notice-box">
                      <p><strong>🔔 Important Notice:</strong> Attendance is mandatory for all PT Members.</p>
                    </div>
                    <div class="organizer-info">
                      <p><strong>📩 Organized by:</strong> Quality Enhancement Cell (QEC)</p>
                      <p><strong>🏛 Institution:</strong> Northern University Nowshera</p>
                    </div>
                  </div>
                </div>
              </div>

              <div id="faculty-development-content" class="capacity-tab-content">


                <div class="capacity-building-item mb-5">
                  <div class="capacity-header">
                    <h3 class="blue">PREE Review Successfully Conducted at Northern University Nowshera</h3>
                    <div class="session-details">
                      <p><strong>📅 Date:</strong> 18 June 2026</p>
                      <p><strong>🧭 Framework:</strong> HEC-QAA PSG-2023</p>
                      <p><strong>📍 Coordinated by:</strong> Quality Enhancement Cell (QEC)</p>
                    </div>
                  </div>
                  <div class="session-description">
                    <p class="desc">
                      Northern University Nowshera successfully conducted the Program Review for Effectiveness and Enhancement (PREE) on 18 June 2026 under the HEC-QAA PSG-2023 Framework, coordinated by the Quality Enhancement Cell (QEC).
                    </p>
                    <p class="desc"><strong>The review was carried out by the following assessment teams:</strong></p>

                    <h4 class="section-subtitle">Internal Assessment Team (IAT)</h4>
                    <ul class="engagement-list">
                      <li><strong>Dr. Mubashir Ahmad</strong> – Director, Quality Enhancement Cell (Chair)</li>
                      <li><strong>Dr. Khurram Javid</strong> – Director, Advanced Studies &amp; Research</li>
                      <li><strong>Dr. Shoaib Munawar</strong> – Dean, Faculty of Engineering &amp; Information Technology</li>
                      <li><strong>Prof. Dr. Muhammad Naeemullah</strong> – Dean, Faculty of Social Sciences</li>
                      <li><strong>Prof. Dr. Rabia Tabassum</strong> – Professor, Department of Education</li>
                      <li><strong>Dr. Asif</strong> – Associate Professor, Department of English</li>
                    </ul>

                    <h4 class="section-subtitle">External Assessment Team (EAT)</h4>
                    <ul class="engagement-list">
                      <li><strong>Mr. Ijaz Ahmad</strong> – Assistant Manager QEC, Institute of Management Sciences</li>
                      <li><strong>Dr. Arif Hussain</strong> – Associate Professor, Abdul Wali Khan University Mardan</li>
                    </ul>

                    <p class="desc">
                      The assessment covered undergraduate and graduate programs across multiple academic departments. The review team examined program objectives, curriculum design, learning outcomes, teaching and assessment practices, research activities, student support services, and quality assurance mechanisms in accordance with HEC-QAA guidelines.
                    </p>
                    <p class="desc">
                      The visit included interactions with university management, faculty members, students, alumni, and other stakeholders, along with reviews of academic documentation, facilities, laboratories, library resources, and institutional support systems. The exercise focused on identifying strengths, sharing good practices, and recommending enhancement measures for continuous academic improvement.
                    </p>
                    <p class="desc">
                      Northern University remains committed to fostering a culture of quality, innovation, accountability, and excellence in higher education through continuous evaluation and enhancement of its academic programs.
                    </p>
                    <p class="desc">
                      We extend our sincere appreciation to all reviewers, faculty members, students, administrative staff, alumni, employers, and university leadership for their valuable contributions toward the successful completion of this important quality assurance activity.
                    </p>
                  </div>
                </div>



                <div class="capacity-building-item mb-5">
                  <div class="capacity-header">
                    <h3 class="blue">Northern University Faculty Attends HEC Orientation on International University Ranking Framework</h3>
                    <div class="session-details">
                      <p><strong>📍 Organized by:</strong> Higher Education Commission (HEC) Regional Centre Peshawar</p>
                      <p><strong>📝 Focus:</strong> International HEIs Ranking Framework and Strategies for Improving International Ranking of Universities in Khyber Pakhtunkhwa</p>
                    </div>
                  </div>
                  <div class="session-description">
                    <p class="desc">
                      Faculty members and representatives from the Quality Enhancement Cell (QEC) of Northern University participated in an orientation session organized by the Higher Education Commission (HEC) Regional Centre Peshawar on the Overview of the International HEIs Ranking Framework and Strategies for Improving International Ranking of Universities in Khyber Pakhtunkhwa.
                    </p>
                    <p class="desc">
                      The session focused on global university ranking systems, key performance indicators, research impact, academic reputation, international collaboration, innovation, and institutional visibility. Participants gained practical knowledge and strategic insights to support continuous institutional improvement and strengthen Northern University’s global competitiveness.
                    </p>
                    <p class="desc">
                      Northern University remains committed to fostering a culture of excellence by implementing international best practices in teaching, research, innovation, and quality assurance, contributing to its long-term vision of achieving global recognition.
                    </p>
                  </div>
                </div>
              </div>

              <div id="nahe-content" class="capacity-tab-content">
                <div class="capacity-building-item mb-5">
                  <div class="capacity-header">
                    <h3 class="blue">Northern University Faculty Participate in HEC NRPU Orientation Session</h3>
                    <div class="session-details">
                      <p><strong>📍 Venue:</strong> HEC Regional Centre Peshawar</p>
                      <p><strong>📝 Focus:</strong> NRPU Overview, Evaluation Parameters & Strategies for Winning Research Grants</p>
                    </div>
                  </div>
                  <div class="hec-image-container">
                    <img src="assets1/images/QECnahe.webp" alt="HEC NRPU Orientation Session" class="session-image">
                    <div class="image-caption"> Northern University Nowshera's participation in HEC NRPU Orientation Session</div>
                  </div>
                  <div class="session-description">
                    <p class="desc">
                      Faculty members of Northern University, along with the Director, Quality Enhancement Cell (QEC), attended the HEC Regional Centre Peshawar orientation session on "NRPU Overview, Evaluation Parameters and Strategies for Winning Research Grants."
                    </p>
                    <p class="desc">
                      The session provided valuable insights into NRPU funding opportunities, proposal evaluation criteria, common shortcomings, and effective strategies for developing competitive research proposals. This participation reflects Northern University’s commitment to strengthening research excellence, innovation, and successful research grant acquisition.
                    </p>
                  </div>
                </div>

                <div class="capacity-building-item mb-5">
                  <div class="capacity-header">
                    <h3 class="blue">Successful NUMP Physical & Online Session</h3>
                    <div class="session-details">
                      <p><strong>🏫 Mode:</strong> Physical & Online</p>
                      <p><strong>📍 Venue:</strong> Conference Room and Online</p>
                    </div>
                  </div>
                  <div class="session-description">
                    <p class="desc">
                      A successful physical and online session was conducted under the NUMP Program with respected advisors and faculty members. The interactive session provided valuable guidance, professional learning, and collaborative discussion for academic growth and institutional development.
                    </p>
                    <p class="desc">
                      Grateful to all participants for their active involvement in the session.
                    </p>

                  </div>
                </div>

                <div class="capacity-building-item mb-5">
                  <div class="capacity-header">
                    <h3 class="blue">Participation in HEC Deliberative Session on Higher Education Statistics (HES)</h3>
                    <div class="session-details">
                      <p><strong>📅 Date:</strong> 18 November 2025</p>
                      <p><strong>📍 Location:</strong> HEC Regional Center, Hayatabad Peshawar</p>
                    </div>
                  </div>
                  <div class="hec-image-container">
                    <img src="assets1/images/qec123.webp" alt="HEC Deliberative Session on Higher Education Statistics" class="session-image">
                    <div class="image-caption">
                      Northern University Nowshera's participation in HEC Deliberative Session
                    </div>
                  </div>
                  <div class="session-description">
                    <p class="desc">
                      I am pleased to share that Northern University Nowshera has been officially included among the Higher Education Institutions invited to the Deliberative Session on Higher Education Statistics (FY 2023–24 & 2024–25) organized by the Higher Education Commission (HEC).
                    </p>
                    <p class="desc">
                      This session brought together nominated focal persons from universities across Khyber Pakhtunkhwa to discuss, review, and strengthen data management and reporting mechanisms for HES.
                    </p>
                    <p class="desc">
                      Our participation reflects our commitment to quality assurance, institutional transparency, and continuous improvement in higher education.
                    </p>
                    <p class="desc">
                      Looking forward to a productive session and meaningful outcomes for strengthening the quality framework. 🌟📊🎓
                    </p>
                  </div>
                  <div class="signature">
                    <p><strong>Dr. Mubashir Ahmad</strong><br>
                      Director QEC<br>
                      Northern University Nowshera</p>
                  </div>
                </div>
                <div class="capacity-building-item">
                  <div class="capacity-header">
                    <h3 class="blue">Northern University Nowshera Participates in WRAP Consortium Meeting on Climate-Resilient Water Governance</h3>
                    <div class="session-details">
                      <p><strong>📅 Date:</strong> 25 November 2025</p>
                      <p><strong>📍 Venue:</strong> Video Conference Room, Old Academic Block, UET Mardan</p>
                      <p><strong>🏢 Organized by:</strong> International Water Management Institute (IWMI) in collaboration with UK International Development</p>
                    </div>
                  </div>
                  <div class="wrap-image-container">
                    <img src="assets1/images/qec12.webp" alt="Northern University Nowshera participation in WRAP Consortium Meeting on Climate-Resilient Water Governance" class="wrap-meeting-image">
                    <div class="image-caption">
                      Northern University Nowshera's participation in the WRAP Consortium Meeting focusing on climate-resilient water governance solutions
                    </div>
                  </div>
                  <div class="meeting-overview">
                    <h4 class="section-subtitle">Meeting Overview</h4>
                    <p class="desc">
                      The meeting brought together academic leaders, researchers, and policy experts to discuss progress under the WRAP Programme and explore future pathways for enhanced water governance, climate resilience, and research collaboration across Pakistan.
                    </p>
                    <p class="desc"><strong>Participants engaged in:</strong></p>
                    <ul class="engagement-list">
                      <li>Presentations on ongoing institutional research initiatives</li>
                      <li>Discussions on water, environment, and food security challenges</li>
                      <li>Exploration of collaborative research synergies among universities</li>
                      <li>A guided visit to UET Mardan's research facilities</li>
                    </ul>
                  </div>
                  <div class="university-representation">
                    <h4 class="section-subtitle">Representation from Northern University Nowshera</h4>
                    <p class="desc">
                      <strong>Dr. Mubashir Ahmad</strong> represented the University and highlighted its commitment to:
                    </p>
                    <ul class="commitment-list">
                      <li>Advancing research on water governance and sustainable development</li>
                      <li>Strengthening academic and technical collaboration with national and international partners</li>
                      <li>Contributing to evidence-based policy development for climate resilience</li>
                    </ul>
                  </div>
                  <div class="acknowledgment">
                    <h4 class="section-subtitle">Acknowledgment</h4>
                    <p class="desc">
                      Northern University Nowshera extends sincere appreciation to IWMI, UK International Development, and UET Mardan for inviting the University to this important forum and for fostering a collaborative environment that supports impactful research and innovation.
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <style>
        .capacity-tab-content {
          display: none;
        }

        .capacity-tab-content.active-tab {
          display: block;
        }

        .tab-content {
          display: none;
        }

        .tab-content.active-tab {
          display: block;
        }

        .nav-link {
          cursor: pointer;
          display: block;
          padding: 12px 16px !important;
          text-decoration: none !important;
          color: #3e4095 !important;
          background-color: transparent !important;
          border: 1px solid #ccc !important;
          border-right: none !important;
          border-bottom: 4px solid #3e4095 !important;
          border-radius: 8px !important;
        }

        .nav-item:last-child .nav-link {
          border-right: 1px solid #ccc !important;
        }

        .nav-item:first-child .nav-link {
          border-top-right-radius: 0 !important;
          border-bottom-right-radius: 0 !important;
        }

        .nav-item:last-child .nav-link {
          border-top-left-radius: 0 !important;
          border-bottom-left-radius: 0 !important;
        }

        .nav-link.active {
          background-color: transparent !important;
          color: #3e4095 !important;
          border: 1px solid #ccc !important;
          border-right: none !important;
          border-bottom: 4px solid transparent !important;
          font-weight: 600 !important;
        }

        .nav-item:last-child .nav-link.active {
          border-right: 1px solid #ccc !important;
        }

        /* Enhanced Styles for QEC Capacity Building Section */
        .capacity-building-item {
          background: #ffffff;
          border-radius: 12px;
          padding: 2rem;
          margin-bottom: 2rem;
          box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
          border-left: 4px solid #3e4095;
          transition: all 0.3s ease;
        }

        .capacity-building-item:hover {
          transform: translateY(-2px);
          box-shadow: 0 6px 25px rgba(0, 0, 0, 0.12);
        }

        .capacity-header {
          border-bottom: 2px solid #eaeaea;
          padding-bottom: 1rem;
          margin-bottom: 1.5rem;
        }

        .capacity-header h3 {
          color: #3e4095;
          font-weight: 700;
          margin-bottom: 1rem;
          font-size: 1.4rem;
        }

        .session-details {
          background: linear-gradient(135deg, #f8f9ff 0%, #f0f2ff 100%);
          padding: 1rem 1.5rem;
          border-radius: 8px;
          border-left: 3px solid #3e4095;
        }

        .session-details p {
          margin-bottom: 0.5rem;
          color: #555;
          font-size: 0.95rem;
        }

        .session-details strong {
          color: #3e4095;
        }

        .session-description {
          margin-bottom: 1.5rem;
        }

        .section-subtitle {
          color: #3e4095;
          font-weight: 600;
          margin: 1.5rem 0 1rem 0;
          font-size: 1.2rem;
          border-bottom: 1px solid #eaeaea;
          padding-bottom: 0.5rem;
        }

        .engagement-list,
        .commitment-list {
          list-style: none;
          padding-left: 0;
          margin: 1rem 0;
        }

        .engagement-list li,
        .commitment-list li {
          padding: 0.5rem 0;
          padding-left: 1.5rem;
          position: relative;
          color: #555;
        }

        .engagement-list li:before,
        .commitment-list li:before {
          content: "✓";
          position: absolute;
          left: 0;
          color: #28a745;
          font-weight: bold;
        }

        .meeting-overview,
        .university-representation,
        .acknowledgment {
          margin-bottom: 2rem;
        }

        .signature {
          background: linear-gradient(135deg, #fff8e6 0%, #fff0cc 100%);
          padding: 1.5rem;
          border-radius: 8px;
          border-left: 3px solid #ffc107;
          margin-top: 1.5rem;
        }

        .signature p {
          margin-bottom: 0.5rem;
          color: #333;
        }

        .signature strong {
          color: #3e4095;
          font-size: 1.1rem;
        }

        /* HEC Session Image Styles */
        .hec-image-container {
          margin: 2rem 0;
          text-align: center;
          border-radius: 12px;
          overflow: hidden;
          box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .session-image {
          width: 100%;
          max-width: 800px;
          height: auto;
          border-radius: 8px;
          transition: transform 0.3s ease;
        }

        .session-image:hover {
          transform: scale(1.02);
        }

        /* WRAP Meeting Image Styles */
        .wrap-image-container {
          margin: 2rem 0;
          text-align: center;
          border-radius: 12px;
          overflow: hidden;
          box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .wrap-meeting-image {
          width: 100%;
          max-width: 800px;
          height: auto;
          border-radius: 8px;
          transition: transform 0.3s ease;
        }

        .wrap-meeting-image:hover {
          transform: scale(1.02);
        }

        .image-caption {
          background: linear-gradient(135deg, #3e4095 0%, #5a5cb8 100%);
          color: white;
          padding: 1rem;
          font-style: italic;
          font-size: 0.95rem;
          text-align: center;
          margin-top: 4px;
          border-bottom-left-radius: 8px;
          border-bottom-right-radius: 8px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
          .capacity-building-item {
            padding: 1.5rem;
            margin-bottom: 1.5rem;
          }

          .capacity-header h3 {
            font-size: 1.2rem;
          }

          .session-details {
            padding: 1rem;
          }

          .section-subtitle {
            font-size: 1.1rem;
          }

          .hec-image-container,
          .wrap-image-container {
            margin: 1.5rem 0;
          }

          .image-caption {
            padding: 0.8rem;
            font-size: 0.9rem;
          }
        }

        @media (max-width: 480px) {

          .session-image,
          .wrap-meeting-image {
            border-radius: 6px;
          }

          .image-caption {
            font-size: 0.85rem;
            padding: 0.6rem;
          }
        }

        /* Animation for content loading */
        @keyframes fadeInUp {
          from {
            opacity: 0;
            transform: translateY(20px);
          }

          to {
            opacity: 1;
            transform: translateY(0);
          }
        }

        .capacity-building-item {
          animation: fadeInUp 0.6s ease forwards;
        }

        .capacity-building-item:nth-child(2) {
          animation-delay: 0.2s;
        }

        .hec-image-container,
        .wrap-image-container {
          animation: fadeInUp 0.8s ease forwards;
          animation-delay: 0.3s;
        }
      </style>
      <div id="ripe-content" class="container-fluid hidden" style="margin-bottom:200px">
        <div id="ripe" class="content col-lg-11">
          <h2 class="blue main-head">External Review for Institutional Performance Evaluation (RIPE-Self) 2024-25</h2>
          <h3 class="text-center">May 20-22, 2025</h3>

          <div class="row mt-4">
            <div class="col-md-12">
              <p class="desc">
                The <strong>Quality Enhancement Cell (QEC) at Northern University, Nowshera</strong>
                successfully achieved a significant milestone by conducting a
                <strong>three-day external review of the Institutional Performance Evaluation (RIPE-Self)</strong>
                from <strong>May 20 to 22, 2025</strong>. This review marked an important step in assessing and
                advancing the overall quality of the university.
              </p>

              <p class="desc">
                The evaluation was carried out under the supervision of the <strong>RIPE Committee</strong>,
                which included both internal and external members. The external reviewers —
                <strong>Mr. Ijaz Ahmad (Assistant Manager QEC, IM Sciences Peshawar)</strong> and
                <strong>Dr. Arif Hussain (Assistant Professor, Abdul Wali Khan University Mardan)</strong> —
                provided invaluable expertise and constructive feedback. Their professional insights played a key
                role in reviewing the policies, practices, and processes of the QEC and Northern University.
              </p>

              <p class="desc">
                The review brought together <strong>deans, directors, faculty members, administrative staff,
                  and student representatives</strong> for meaningful engagement, offering a valuable platform
                to examine multiple dimensions of institutional performance and the quality of academic and
                postgraduate programs. The detailed analysis focused on ensuring alignment with
                <strong>national and international quality assurance benchmarks</strong>.
              </p>

              <p class="desc">
                The <strong>QEC extends its heartfelt appreciation</strong> to the Honorable Chairman and
                Worthy Rector for their <strong>visionary leadership and unwavering commitment</strong> to
                quality assurance. Their forward-looking approach continues to shape a culture of excellence
                and continuous improvement across the university.
              </p>
            </div>
          </div>
          <div class="row mt-5">
            <div class="col-md-12">
              <h3 class="blue text-center">RIPE Standards (As per HEC Framework)</h3>
              <p class="text-center">
                The RIPE Committee will review and evaluate institutional performance based on the following 16
                standards:
              </p>

              <div class="standards-container mt-4">
                <ol class="standards-list">
                  <li><strong>Vision, mission, goals and strategic planning</strong></li>
                  <li><strong>Governance, leadership and organization</strong></li>
                  <li><strong>Institutional resources and planning</strong></li>
                  <li><strong>Audit and finance</strong></li>
                  <li><strong>Affiliated colleges/institutions</strong></li>
                  <li><strong>Internationalization of higher education and global engagement</strong></li>
                  <li><strong>Faculty recruitment, development and support services</strong></li>
                  <li><strong>Academic programs and curricula</strong></li>
                  <li><strong>Admission, progression, assessment, and certification</strong></li>
                  <li><strong>Student support services</strong></li>
                  <li><strong>Impactful teaching, learning, and community engagement</strong></li>
                  <li><strong>Research, innovation, entrepreneurship, and industrial linkage</strong></li>
                  <li><strong>Fairness and integrity</strong></li>
                  <li><strong>Public information and transparency</strong></li>
                  <li><strong>Institutional effectiveness, quality assurance and enhancement</strong></li>
                  <li><strong>Continuous Quality Improvement (CQI) and cyclical external quality assurance</strong></li>
                </ol>
              </div>
            </div>
          </div>




          <!-- Added GPR Content Here -->
          <div class="row mt-5">
            <div class="col-md-12">
              <h2 class="blue main-head">Self (GPR) -- Northern University Nowshera 2024--2025</h2>
              <h3 class="text-center">May 23--24, 2025</h3>

              <p class="desc">
                Successful <strong>Postgraduate Program Review (PGPR)</strong> at <strong>Northern
                  University, Nowshera</strong>! We were privileged to host esteemed external
                experts, <strong>Mr. Ijaz Ahmad (Assistant Manager QEC, IM Sciences
                  Peshawar)</strong> and <strong>Dr. Arif Hussain (Assistant Professor, Abdul Wali Khan
                  University, Mardan)</strong>.
              </p>

              <p class="desc">
                The review comprehensively evaluated <strong>both M.Phil and PhD programs</strong>,
                where the academic leadership, deans, directors, faculty, and
                administrative teams presented detailed evidence of quality standards,
                reflecting the university's strong commitment to <strong>academic excellence
                  and quality assurance</strong>.
              </p>

              <p class="desc">
                The <strong>Quality Enhancement Cell (QEC) extends its heartfelt
                  appreciation</strong> to the Honorable Chairman and Worthy Rector for their
                <strong>visionary leadership and continuous support</strong>, and to all support
                departments for their invaluable contributions in making this review a
                success.
              </p>
            </div>
          </div>


          <!-- <div class="row mt-5">
            <div class="col-md-12">
                <h3 class="blue text-center">RIPE Standards (As per HEC Framework)</h3>
                <p class="text-center">
                    The RIPE Committee will review and evaluate institutional performance based on the following 16 standards:
                </p>

                <div class="standards-container mt-4">
                    <ol class="standards-list">
                        <li><strong>Vision, mission, goals and strategic planning</strong></li>
                        <li><strong>Governance, leadership and organization</strong></li>
                        <li><strong>Institutional resources and planning</strong></li>
                        <li><strong>Audit and finance</strong></li>
                        <li><strong>Affiliated colleges/institutions</strong></li>
                        <li><strong>Internationalization of higher education and global engagement</strong></li>
                        <li><strong>Faculty recruitment, development and support services</strong></li>
                        <li><strong>Academic programs and curricula</strong></li>
                        <li><strong>Admission, progression, assessment, and certification</strong></li>
                        <li><strong>Student support services</strong></li>
                        <li><strong>Impactful teaching, learning, and community engagement</strong></li>
                        <li><strong>Research, innovation, entrepreneurship, and industrial linkage</strong></li>
                        <li><strong>Fairness and integrity</strong></li>
                        <li><strong>Public information and transparency</strong></li>
                        <li><strong>Institutional effectiveness, quality assurance and enhancement</strong></li>
                        <li><strong>Continuous Quality Improvement (CQI) and cyclical external quality assurance</strong></li>
                    </ol>
                </div>
            </div>
        </div> -->

          <div class="row mt-5">
            <div class="col-md-12 text-center">
              <h3 class="blue">RIPE Visit Photos</h3>
              <p class="text-muted">(Photos will be added here)</p>
              <!-- You can add actual images when available -->
              <!-- <img src="assets1/images/ripe-photo1.webp" class="img-fluid rounded m-2" alt="RIPE Visit Photo 1" style="max-height: 300px;">
                <img src="assets1/images/ripe-photo2.webp" class="img-fluid rounded m-2" alt="RIPE Visit Photo 2" style="max-height: 300px;"> -->
            </div>
          </div>

          <div class="row mt-5">
            <div class="col-md-12 text-center">
              <h3 class="blue">GPR Event Photos</h3>
              <p class="text-muted">(Add photo of the event)</p>
              <!-- Placeholder for GPR event photos -->
            </div>
          </div>
        </div>
      </div>
      <div id="self-assessment-process-content" class="container-fluid hidden" style="margin-bottom:200px">
        <div id="self-assessment-process" class="content col-lg-11">
          <div class="row">


            <div class="container-fluid mt-5 course-container">
              <div class="nav-wrapper">
                <ul class="nav nav-tabs nav-section" role="tablist" style="list-style: none; padding: 0; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 0;">
                  <li class="nav-item" role="presentation" style="flex: 1; text-align: center;">
                    <a href="#" class="nav-link" id="pree-iqa-tab" data-program="IQA" style="font-weight: 500; text-decoration: none; padding: 12px 16px; display: block;">PREE for IQA</a>
                  </li>
                  <li class="nav-item" role="presentation" style="flex: 1; text-align: center;">
                    <a href="#" class="nav-link" id="pree-eqa-tab" data-program="EQA" style="font-weight: 500; text-decoration: none; padding: 12px 16px; display: block;">PREE for EQA</a>
                  </li>
                </ul>
              </div>
            </div>

            <div style="margin-top: 90px;" id="iqa-content" class="tab-content hidden">
              <div class="col-12">
                <h2 class="section-title">Self Assessment Process - Program Team Members</h2>

                <!-- PROGRAM TEAM MEMBERS 2025-2026 (Updated Section) -->
                <h3 class="blue mb-3" style="border-bottom: 2px solid #3e4095; padding-bottom: 10px; color: #3e4095;">
                  Program Team Members (2025-2026)
                </h3>

                <div class="table-container mb-5">
                  <table class="table">
                    <thead>
                      <tr>
                        <th>Name</th>
                        <th>Department</th>
                        <th>Responsible for Writing SAR of the Degree Program</th>
                      </tr>
                    </thead>

                    <tbody>
                      <!-- Allied Health Department -->
                      <!-- BS Aesthetics and Skin Care Technology -->
                      <tr>
                        <td>Mr. Aziz Ur Rehman</td>
                        <td>Allied Health</td>
                        <td>BS Aesthetics and Skin Care Technology</td>
                      </tr>
                      <tr>
                        <td>Ms. Mehik Ikram </td>
                        <td>Allied Health</td>
                        <td>BS Aesthetics and Skin Care Technology</td>
                      </tr>

                      <!-- BS Anesthesia Technology -->
                      <tr>
                        <td>Mr. Muhammad Saqib</td>
                        <td>Allied Health</td>
                        <td>BS Anesthesia Technology</td>
                      </tr>
                      <tr>
                        <td>Ms. Mehik Ikram </td>
                        <td>Allied Health</td>
                        <td>BS Anesthesia Technology</td>
                      </tr>

                      <!-- BS Dental Technology -->
                      <tr>
                        <td>Mr. Shayan Khattak</td>
                        <td>Allied Health</td>
                        <td>BS Dental Technology</td>
                      </tr>
                      <tr>
                        <td>Ms. Mehik Ikram </td>
                        <td>Allied Health</td>
                        <td>BS Dental Technology</td>
                      </tr>

                      <!-- BS MLT -->
                      <tr>
                        <td>Mr. Abdul Majeed</td>
                        <td>Allied Health</td>
                        <td>BS MLT</td>
                      </tr>
                      <tr>
                        <td>Ms. Mehik Ikram </td>
                        <td>Allied Health</td>
                        <td>BS MLT</td>
                      </tr>

                      <!-- BS Radiology -->
                      <tr>
                        <td>Mr. Sharafat</td>
                        <td>Allied Health</td>
                        <td>BS Radiology</td>
                      </tr>
                      <tr>
                        <td>Ms. Mehik Ikram </td>
                        <td>Allied Health</td>
                        <td>BS Radiology</td>
                      </tr>

                      <!-- BS Surgical Technology -->
                      <tr>
                        <td>Mr. Saqib Ullah</td>
                        <td>Allied Health</td>
                        <td>BS Surgical Technology</td>
                      </tr>
                      <tr>
                        <td>Ms. Mehik Ikram </td>
                        <td>Allied Health</td>
                        <td>BS Surgical Technology</td>
                      </tr>

                      <!-- Doctor of Physical Therapy -->
                      <tr>
                        <td>Mr. Abdul Hanan</td>
                        <td>Allied Health</td>
                        <td>Doctor of Physical Therapy</td>
                      </tr>
                      <tr>
                        <td>Ms. Mehik Ikram</td>
                        <td>Allied Health</td>
                        <td>Doctor of Physical Therapy</td>
                      </tr>

                      <!-- Business Department -->
                      <!-- BBA(Hons) -->
                      <tr>
                        <td>Dr. Mubashir Ahmad</td>
                        <td>Business</td>
                        <td>BBA(Hons)</td>
                      </tr>
                      <tr>
                        <td>Mr. Fazal Hussain</td>
                        <td>Business</td>
                        <td>BBA(Hons)</td>
                      </tr>

                      <!-- MBA -->
                      <tr>
                        <td>Dr. Mubashir Ahmad</td>
                        <td>Business</td>
                        <td>MBA</td>
                      </tr>
                      <tr>
                        <td>Mr. Abid Jamil</td>
                        <td>Business</td>
                        <td>MBA</td>
                      </tr>

                      <!-- MS Business Administration -->
                      <tr>
                        <td>Dr. Mubashir Ahmad</td>
                        <td>Business</td>
                        <td>MS Business Administration</td>
                      </tr>

                      <!-- Computer Science Department -->
                      <!-- BS Computer Science -->
                      <tr>
                        <td>Abdul Rehman</td>
                        <td>Computer Science</td>
                        <td>BS Computer Science</td>
                      </tr>
                      <tr>
                        <td>Anees Khan</td>
                        <td>Computer Science</td>
                        <td>BS Computer Science</td>
                      </tr>
                      <tr>
                        <td>Junaid Iqbal</td>
                        <td>Computer Science</td>
                        <td>BS Computer Science</td>
                      </tr>

                      <!-- MS Computer Science -->
                      <tr>
                        <td>Dr. Zeeshan Najam</td>
                        <td>Computer Science</td>
                        <td>MS Computer Science</td>
                      </tr>
                      <tr>
                        <td>Dr. Shoaib Munawar</td>
                        <td>Computer Science</td>
                        <td>MS Computer Science</td>
                      </tr>
                      <tr>
                        <td>Muhammad Athar </td>
                        <td>Computer Science</td>
                        <td>MS Computer Science</td>
                      </tr>

                      <!-- Education Department -->
                      <!-- MS/MPhil Education -->
                      <tr>
                        <td>Prof. Dr. Rabia Tabassum</td>
                        <td>Education</td>
                        <td>MS/MPhil Education</td>
                      </tr>
                      <tr>
                        <td>Dr. Sajid Rehman</td>
                        <td>Education</td>
                        <td>MS/MPhil Education</td>
                      </tr>

                      <!-- PhD Education -->
                      <tr>
                        <td>Prof. Dr. Rabia Tabassum</td>
                        <td>Education</td>
                        <td>PhD Education</td>
                      </tr>
                      <tr>
                        <td>Dr. Sajid Rehman</td>
                        <td>Education</td>
                        <td>PhD Education</td>
                      </tr>

                      <!-- English Department -->
                      <!-- PhD English Linguistics -->
                      <tr>
                        <td>Dr. Iftikhar Alam</td>
                        <td>English</td>
                        <td>PhD English Linguistics</td>
                      </tr>
                      <tr>
                        <td>Dr. Muhammad Nawaz</td>
                        <td>English</td>
                        <td>PhD English Linguistics</td>
                      </tr>

                      <!-- MPhil English -->
                      <tr>
                        <td>Dr. Muhammad Asif Gul</td>
                        <td>English</td>
                        <td>MPhil English</td>
                      </tr>
                      <tr>
                        <td>Maratab Ali</td>
                        <td>English</td>
                        <td>MPhil English</td>
                      </tr>

                      <!-- BS English -->
                      <tr>
                        <td>Saeed Ur Rahman</td>
                        <td>English</td>
                        <td>BS English</td>
                      </tr>
                      <tr>
                        <td>Yusra Mukhtar</td>
                        <td>English</td>
                        <td>BS English</td>
                      </tr>

                      <!-- Environmental Science Department -->
                      <!-- MPhil Environmental Science -->
                      <tr>
                        <td>Dr. Junaid Ali Khattak</td>
                        <td>Environmental Science</td>
                        <td>MPhil Environmental Science</td>
                      </tr>
                      <tr>
                        <td>Mr. Tauseef Ahmad</td>
                        <td>Environmental Science</td>
                        <td>MPhil Environmental Science</td>
                      </tr>

                      <!-- Mathematics Department -->
                      <!-- MPhil Mathematics -->
                      <tr>
                        <td>Dr. Khurram Javid</td>
                        <td>Mathematics</td>
                        <td>MPhil Mathematics</td>
                      </tr>
                      <tr>
                        <td>Dr. Muhammad Sajjad Khan</td>
                        <td>Mathematics</td>
                        <td>MPhil Mathematics</td>
                      </tr>

                      <!-- PhD Mathematics -->
                      <tr>
                        <td>Dr. Khurram Javid</td>
                        <td>Mathematics</td>
                        <td>PhD Mathematics</td>
                      </tr>
                      <tr>
                        <td>Dr. Muhammad Asif Javed</td>
                        <td>Mathematics</td>
                        <td>PhD Mathematics</td>
                      </tr>

                      <!-- Nursing Department -->
                      <!-- BS Nursing -->
                      <tr>
                        <td>Mr. Ateeq Ahmad</td>
                        <td>Nursing</td>
                        <td>BS Nursing</td>
                      </tr>
                      <tr>
                        <td>Mr. Saif Ullah</td>
                        <td>Nursing</td>
                        <td>BS Nursing</td>
                      </tr>
                      <tr>
                        <td>Ms. Kainat</td>
                        <td>Nursing</td>
                        <td>BS Nursing</td>
                      </tr>
                      <tr>
                        <td>Mr. Sana Ullah </td>
                        <td>Nursing</td>
                        <td>BS Nursing</td>
                      </tr>

                      <!-- Urdu Department -->
                      <!-- PhD Urdu -->
                      <tr>
                        <td>Dr. Syed Tahir Ali Shah</td>
                        <td>Urdu</td>
                        <td>PhD Urdu</td>
                      </tr>
                      <tr>
                        <td>Dr. Nazar Abid</td>
                        <td>Urdu</td>
                        <td>PhD Urdu</td>
                      </tr>

                      <!-- MPhil Urdu -->
                      <tr>
                        <td>Dr. Syed Tahir Ali Shah</td>
                        <td>Urdu</td>
                        <td>MPhil Urdu</td>
                      </tr>
                      <tr>
                        <td>Dr. Nazar Abid</td>
                        <td>Urdu</td>
                        <td>MPhil Urdu</td>
                      </tr>
                    </tbody>
                  </table>
                </div>

                <!-- PREVIOUS PROGRAM TEAM MEMBERS (EXISTING TABLE) -->
                <h3 class="blue mb-3" style="border-bottom: 2px solid #3e4095; padding-bottom: 10px; color: #3e4095;">Program Team Members (2024-2025)</h3>
                <div class="table-container mb-5">
                  <table class="table">
                    <thead>
                      <tr>
                        <th>Name</th>
                        <th>Department</th>
                        <th>Responsible for Writing SAR of the Degree Program</th>
                      </tr>
                    </thead>
                    <tbody>
                      <!-- Business Administration Department -->
                      <!-- BBA (Hons) -->
                      <tr>
                        <td>Mr. Mubashir Ahmad</td>
                        <td rowspan="2">Business Administration</td>
                        <td rowspan="2">BBA (Hons)</td>
                      </tr>
                      <tr>
                        <td>Mr. Fazal Hussain</td>
                      </tr>

                      <!-- MS Business Administration -->
                      <tr>
                        <td>Mr. Mubashir Ahmad</td>
                        <td rowspan="2">Business Administration</td>
                        <td rowspan="2">MS Business Administration</td>
                      </tr>
                      <tr>
                        <td>Mr. Fazal Hussain</td>
                      </tr>

                      <!-- Computer Science Department -->
                      <!-- Computer Science BS -->
                      <tr>
                        <td>Mr. Muhammad Athar</td>
                        <td rowspan="3">Computer Science</td>
                        <td rowspan="3">BS Computer Science</td>
                      </tr>
                      <tr>
                        <td>Mr. Tahir Javed</td>
                      </tr>
                      <tr class="coordinator">
                        <td>Mr. Abdul Rehman (Coordinator)</td>
                      </tr>

                      <!-- Mathematics Department -->
                      <!-- M.Phil. Mathematics -->
                      <tr>
                        <td>Dr. Khurram Javed</td>
                        <td rowspan="2">Mathematics</td>
                        <td rowspan="2">M.Phil. Mathematics</td>
                      </tr>
                      <tr>
                        <td>Mr. Fiaz Ur Rehman</td>
                      </tr>

                      <!-- Allied Health Programs (sorted alphabetically by program name) -->
                      <!-- BS Anesthesia Technology -->
                      <tr>
                        <td>Mr. Sana Ullah</td>
                        <td rowspan="3">BS Anesthesia Technology</td>
                        <td rowspan="3">BS Anesthesia Technology</td>
                      </tr>
                      <tr>
                        <td>Ms. Mehik Ikram</td>
                      </tr>
                      <tr>
                        <td>Mr. Abdul Majeed</td>
                      </tr>

                      <!-- BS MLT -->
                      <tr>
                        <td>Mr. Sana Ullah</td>
                        <td rowspan="3">BS MLT</td>
                        <td rowspan="3">BS MLT</td>
                      </tr>
                      <tr>
                        <td>Ms. Mehik Ikram</td>
                      </tr>
                      <tr>
                        <td>Mr. Abdul Majeed</td>
                      </tr>

                      <!-- BS Radiology -->
                      <tr>
                        <td>Mr. Sana Ullah</td>
                        <td rowspan="3">BS Radiology</td>
                        <td rowspan="3">BS Radiology</td>
                      </tr>
                      <tr>
                        <td>Ms. Mehik Ikram</td>
                      </tr>
                      <tr>
                        <td>Mr. Abdul Majeed</td>
                      </tr>

                      <!-- BS Surgical Technology -->
                      <tr>
                        <td>Mr. Sana Ullah</td>
                        <td rowspan="3">BS Surgical Technology</td>
                        <td rowspan="3">BS Surgical Technology</td>
                      </tr>
                      <tr>
                        <td>Ms. Mehik Ikram</td>
                      </tr>
                      <tr>
                        <td>Mr. Abdul Majeed</td>
                      </tr>
                    </tbody>
                  </table>
                </div>

                <!-- AT TEAM MEMBERS SECTION (Now sorted alphabetically) -->
                <h3 class="blue mb-3" style="border-bottom: 2px solid #3e4095; padding-bottom: 10px; color: #3e4095;">AT Team Members</h3>

                <div class="row">
                  <!-- Business Administration Department -->
                  <div class="col-md-6 mb-4">
                    <div class="table-container">
                      <h5 class="mb-3" style="color: #3e4095;">Department of Business Administration</h5>
                      <table class="table">
                        <thead>
                          <tr>
                            <th>Name</th>
                            <th>Role</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>Dr. Mohsin Raza</td>
                            <td>Head, AT</td>
                          </tr>
                          <tr>
                            <td>Dr. Shehzad Hameed</td>
                            <td>Member, AT</td>
                          </tr>
                          <tr>
                            <td>Dr. Syed Tahir Ali Shah</td>
                            <td>Registrar</td>
                          </tr>
                          <tr>
                            <td>Dr. Nazar Muhammad Abid</td>
                            <td>Member, AT</td>
                          </tr>
                          <tr>
                            <td>Mr. Mubashir Ahmad</td>
                            <td>Director QEC</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>

                  <!-- Computer Science Department -->
                  <div class="col-md-6 mb-4">
                    <div class="table-container">
                      <h5 class="mb-3" style="color: #3e4095;">Department of Computer Science</h5>
                      <table class="table">
                        <thead>
                          <tr>
                            <th>Name</th>
                            <th>Role</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>Mr. Muhammad Akhtar</td>
                            <td>Head, AT</td>
                          </tr>
                          <tr>
                            <td>Dr. Mohsin Raza</td>
                            <td>Member, AT</td>
                          </tr>
                          <tr>
                            <td>Dr. Shoaib Munawar</td>
                            <td>Member, AT</td>
                          </tr>
                          <tr>
                            <td>Dr. Syed Tahir Ali Shah</td>
                            <td>Registrar</td>
                          </tr>
                          <tr>
                            <td>Mr. Mubashir Ahmad</td>
                            <td>Director QEC</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>

                  <!-- English Department -->
                  <div class="col-md-6 mb-4">
                    <div class="table-container">
                      <h5 class="mb-3" style="color: #3e4095;">Department of English</h5>
                      <table class="table">
                        <thead>
                          <tr>
                            <th>Name</th>
                            <th>Role</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>Dr. Sadaf Munir</td>
                            <td>Head, AT</td>
                          </tr>
                          <tr>
                            <td>Dr. Nazar Muhammad Abid</td>
                            <td>Member, AT</td>
                          </tr>
                          <tr>
                            <td>Dr. Khurram Javed</td>
                            <td>Member, AT</td>
                          </tr>
                          <tr>
                            <td>Dr. Syed Tahir Ali Shah</td>
                            <td>Registrar</td>
                          </tr>
                          <tr>
                            <td>Mr. Mubashir Ahmad</td>
                            <td>Director QEC</td>
                          </tr>
                          <tr>
                            <td>Mr. Maratab Ali</td>
                            <td>Member, AT</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>

                  <!-- Mathematics Department -->
                  <div class="col-md-6 mb-4">
                    <div class="table-container">
                      <h5 class="mb-3" style="color: #3e4095;">Department of Mathematics</h5>
                      <table class="table">
                        <thead>
                          <tr>
                            <th>Name</th>
                            <th>Role</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>Dr. Mohsin Raza</td>
                            <td>Head, AT</td>
                          </tr>
                          <tr>
                            <td>Mr. Muhammad Akhtar</td>
                            <td>Member, AT</td>
                          </tr>
                          <tr>
                            <td>Dr. Shoaib Munawar</td>
                            <td>Member, AT</td>
                          </tr>
                          <tr>
                            <td>Dr. Syed Tahir Ali Shah</td>
                            <td>Registrar</td>
                          </tr>
                          <tr>
                            <td>Mr. Mubashir Ahmad</td>
                            <td>Director QEC</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div id="eqa-content" class="tab-content hidden">
            </div>

          </div>
        </div>
      </div>

      <!-- <div id="staff-content" class="hidden">


      <div id="staff" >
        <h3>hello</h3>
      </div>
      </div> -->
      <div class="container-fluid" style="margin-bottom:200px">
        <div id="intro-content">
          <div id="intro" class="content col-lg-11">


            <h2 class="blue main-head">Introduction</h2>
            <p class="desc">
              The Quality Enhancement Cell (QEC) at Northern University, Nowshera (NU) is dedicated to advancing
              academic
              excellence through a systematic approach to quality assurance. By fostering a culture of continuous
              improvement, QEC ensures that NU’s academic standards meet both national and international benchmarks,
              en enhancing the learning experience and institutional effectiveness. QEC serves as a critical component
              of
              the university’s academic framework and works collaboratively with stakeholders to strengthen internal
              quality mechanisms, improve educational outcomes, and promote innovative teaching and research
              practices.
            </p>
          </div>
        </div>


        <div id="mission-vission-content" class="container-fluid hidden" style="margin-bottom:200px">
          <div id="mission-vission" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12" style="text-align: left;">
                <h2 class="blue main-head">
                  Vision
                </h2>
                <p class="desc">
                  To achieve academic excellence by adopting best practices for systematic quality enhancement in
                  higher
                  education.
                  <br><br>

                <h2 class="blue main-head">
                  Mission
                </h2>
                <p class="desc">
                  The mission of QEC is to focus on improving academic standards by implementing self-regulatory
                  quality
                  enhancement procedures, ensuring continuous improvement, and aligning with national and
                  international
                  standards.
                  <br><br>

                <h2 class="blue main-head">
                  Aims
                </h2>

                <ul id="carreer">
                  <li>
                    <p class="desc"><strong class="blue">Teacher Empowerment</strong></p>
                    <p>Capacity building for faculty members.</p>
                  </li>
                  <li>
                    <p class="desc"><strong class="blue">Student Centricity</strong></p>
                    <p>Ensuring that student needs are at the heart of educational processes.</p>
                  </li>
                  <li>
                    <p class="desc"><strong class="blue">Programmatic Improvements</strong></p>
                    <p>Enhancing academic programs to meet industry and research standards.</p>
                  </li>
                  <li>
                    <p class="desc"><strong class="blue">Faculty Development & Capacity Building</strong></p>
                    <p>Continuous faculty development programs to ensure high-quality teaching.</p>
                  </li>
                  <li>
                    <p class="desc"><strong class="blue">Student Counseling</strong></p>
                    <p>Providing support services for academic and career growth.</p>
                  </li>
                  <li>
                    <p class="desc"><strong class="blue">PEOs Definition</strong></p>
                    <p>Involving stakeholders in defining Program Educational Objectives (PEOs) for academic programs.
                    </p>
                  </li>
                </ul>
                </p>
              </div>
            </div>
          </div>
        </div>


        <div id="qec-structure-content" class="container-fluid hidden" style="margin-bottom:200px">
          <div id="qec-structure" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12" style="text-align: left;">
                <h2 class="blue main-head">
                  Leadership and Key Members
                </h2><br>

                <ul id="carreer">
                  <li>
                    <p class="desc"><strong class="blue">Dr. Mubashir Ahmad – Director, QEC</strong></p>
                    <p>Dr. Mubashir Ahmad oversees the strategic direction of QEC, ensuring the implementation of
                      quality assurance initiatives
                      and fostering academic excellence at NU.</p>
                  </li>

                  <li>
                    <p class="desc"><strong class="blue">Mr. Muhammad Ihsan – Deputy Director, QEC</strong></p>
                    <p>Mr. Muhammad Ihsan supports the strategic planning and operational execution, ensuring that QEC
                      initiatives align with the
                      university's institutional goals.</p>
                  </li>

                  <!-- <li>
                    <p class="desc"><strong class="blue">Erum Shehzadi - Assistant Director, QEC</strong></p>
                    <p>Ms.Irum plays a pivotal role in supporting the implementation of QEC policies and processes,
                      ensuring the
                      maintenance of quality standards across academic and administrative areas.</p>
                  </li> -->

                  <li>
                    <p class="desc"><strong class="blue">Mr.Anees Khan – Assistant Director, QEC</strong></p>
                    <p>Mr.Anees plays a pivotal role in supporting the implementation of QEC policies and processes,
                      ensuring the
                      maintenance of quality standards across academic and administrative areas.</p>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>








        <div id="qec-functions-content" class="container hidden" style="margin-bottom:200px">
          <div id="qec-functions" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12" style="text-align: left;">
                <h2 class="blue main-head">
                  QEC Secretariat
                </h2>
                <p>
                  The QEC Secretariat manages the operational tasks:
                </p>

                <ul id="carreer-2">
                  <li>
                    <p>Policy implementation</p>
                  </li>
                  <li>
                    <p>Communication within the university</p>
                  </li>
                  <li>
                    <p>External quality assurance bodies</p>
                  </li>
                </ul>
              </div>

              <div class="col-sm-12" style="text-align: left;">
                <h2 class="blue main-head">
                  QEC Publications
                </h2>
                <p>
                  Newsletters
                </p>
                <p>
                  •QEC publishes regular newsletters to highlight its activities, achievements, and updates.
                </p>
                <!-- <p>
                  • Communication within the university
                </p>
                <p>
                  • External quality assurance bodies
                </p> -->
              </div>


            </div>
          </div>
        </div>


        <div id="industry-content" class="container hidden" style="margin-bottom:200px">
          <div id="industry" class="content col-lg-12">
            <!-- <h4 class="title text-center text-success my-4 cso-content-font"><strong> Accreditation & Ranking </strong></h4> -->
            <h2 class="title text-center">Accreditation & Ranking</h2>
            <p>
              Northern University has been granted accreditation by the following institutions, ensuring high academic
              standards and recognition.
            </p>
            <div class="container">
              <div class="row justify-content-center">
                <!-- First row with 4 logos -->

                <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                  <img src="assets/img/PNMC.webp" class="img-thumbnail" alt="CS">
                </div>
                <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                  <img src="assets/img/AHPC.webp" class="img-thumbnail" alt="Cursa">
                </div>

                <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                  <img src="assets/img/KP-Government.webp" class="img-thumbnail" alt="KP-Government">
                </div>
                <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                  <img src="assets/img/HERA.webp" class="img-thumbnail" alt="HERA">
                </div>

              </div>
              <div class="row justify-content-center">
                <!-- Second row with 3 logos -->

                <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                  <img src="assets/img/HEC.webp" class="img-thumbnail" alt="HEC">
                </div>
                <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                  <img src="assets/img/NCEAC.webp" class="img-thumbnail" alt="NCEAC">
                </div>


                <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                  <img src="assets/img/PNQAAHE.webp" class="img-thumbnail" alt="Dev">
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- <p class="text-justify cso-fyp"><strong>Industrial FYP's in progress:</strong></p>

          <ul class="custom-bullets">
            <p> Plagiarism Checker for English & Urdu Documents</p>
            <p>Sarcasm Detection with Aspect Segmentation and Sentiment Analysis</p>
            <p>Learning Management system (LMS)</p>
            <p>A computer vision based trash separating conveyor belt</p>

            <p>Disaster Management with Drone</p>
            <p>Drone Autonomous Flight Control</p>
            <p>Internet of Things (IOT) based Smart Home</p>
            <p>Multi-modal biometric system using Gait</p>

            <p>Face and voice, Vehicle: Motorbike Safety violation System for police</p>
            <p>AR Guidance Support for Visually Impaired</p>
            <p>Letter & Words to Picture association for slow learner</p>
            <p>Chatbot with Customer's whatsapp history</p>

            <p>Social App with Whatsapp New features</p>
            <p>Photo Gallery: Geotagging with Windows Interface</p>
            <p>Deep fake Detection and Authentication Tool</p>


          </ul>
        </div>
      </div> -->



        <div id="iqc-members-content" class="container" style="display: none;margin-bottom:200px">
          <div id="iqc-members" class="content col-lg-11">
            <h2 class="blue main-head">
              Internal Quality Committee (IQC) Members
            </h2>
            <p class="desc">The Internal Quality Committee (IQC) comprises senior faculty and administrative members
              who
              work collaboratively to monitor progress, provide recommendations, and drive continuous improvement in
              quality assurance processes.</p><br>

            <h3 style="color: #3e4095; text-align:center;">
              NU IQC Members List
            </h3>
            <table
              style="width: 90%; border-collapse: collapse; border: 1px solid #ccc; margin: 0 auto; text-align: center;">
              <!-- <thead>
                <tr style="background-color: #3e4095; color:white">
                  <th style="padding: 8px; border: 1px solid #ccc;">SNo#</th>
                  <th style="padding: 8px; border: 1px solid #ccc;">Activities</th>
                  <th style="padding: 8px; border: 1px solid #ccc;">Month</th>
                </tr>
              </thead> -->
              <tbody>
                <tr>
                  <td style="padding: 8px; border: 1px solid #ccc;">1</td>
                  <td style="padding: 8px; border: 1px solid #ccc;">Rector, Northern University (Ex-Officio)
                  </td>
                  <td style="padding: 8px; border: 1px solid #ccc;">Chairperson of IQC</td>
                </tr>
                <tr>
                  <td style="padding: 8px; border: 1px solid #ccc;">2</td>
                  <td style="padding: 8px; border: 1px solid #ccc;">Dean, Faculty of Sciences, Northern University
                  </td>
                  <td style="padding: 8px; border: 1px solid #ccc;">Member/ Facilitator</td>
                </tr>
                <tr>
                  <td style="padding: 8px; border: 1px solid #ccc;">3</td>
                  <td style="padding: 8px; border: 1px solid #ccc;">One Member of board of Trustees </td>
                  <td style="padding: 8px; border: 1px solid #ccc;">Member</td>
                </tr>

                <tr>
                  <td style="padding: 8px; border: 1px solid #ccc;">4</td>
                  <td style="padding: 8px; border: 1px solid #ccc;">Heads of All Departments (Ex-Officio)</td>
                  <td style="padding: 8px; border: 1px solid #ccc;">Member
                  </td>
                </tr>
                <tr>
                  <td style="padding: 8px; border: 1px solid #ccc;">5</td>
                  <td style="padding: 8px; border: 1px solid #ccc;">Two Student Council Representatives (As per
                    notified
                    by the Registrar Office)</td>
                  <td style="padding: 8px; border: 1px solid #ccc;">Member</td>
                </tr>
                <tr>
                  <td style="padding: 8px; border: 1px solid #ccc;">6</td>
                  <td style="padding: 8px; border: 1px solid #ccc;">Director QEC, Northern University (Ex-Officio)
                  </td>
                  <td style="padding: 8px; border: 1px solid #ccc;">Member</td>
                </tr>
                <tr>
                  <td style="padding: 8px; border: 1px solid #ccc;">7</td>
                  <td style="padding: 8px; border: 1px solid #ccc;">Pro- Rector, Northern University</td>
                  <td style="padding: 8px; border: 1px solid #ccc;">Member</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>



        <div id="qec-calender-content" class="container" style="display: none;">
          <div id="qec-calender" class="content col-lg-11">
            <h2 class="blue main-head">
              QEC ACTIVITY CALENDAR 2025-26
            </h2>

            <table style="width: 95%; border-collapse: collapse; border: 1px solid #ccc; margin: 0 auto;">
              <thead>
                <tr style="background-color: #3e4095; color:white">
                  <th style="padding: 12px; border: 1px solid #ccc; text-align: center;">Month</th>
                  <th style="padding: 12px; border: 1px solid #ccc; text-align: center;">Activity</th>
                  <th style="padding: 12px; border: 1px solid #ccc; text-align: center;">Remarks</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td style="padding: 10px; border: 1px solid #ccc; text-align: center; font-weight: bold;">July-2025</td>
                  <td style="padding: 10px; border: 1px solid #ccc;text-align: left">
                    • Implementation Plans and Executive Summaries of SARs (2024-25)<br>
                    • Self-RIPE Activity for 2025-26
                  </td>
                  <td style="padding: 10px; border: 1px solid #ccc;text-align: left">
                    •Implementation Plans and Executive Summaries of all SARs
                  </td>
                </tr>
                <tr>
                  <td style="padding: 10px; border: 1px solid #ccc; text-align: center; font-weight: bold;">August-2025</td>
                  <td style="padding: 10px; border: 1px solid #ccc;text-align: left">
                    • Yearly Progress Report (YPR) 2024-25<br>
                    • Higher Education Statistics (HES) for the years 2023-24 and 2024-25
                  </td>
                  <td style="padding: 10px; border: 1px solid #ccc;text-align: left">
                    • YPR Submitted<br>
                    • HES Submitted
                  </td>
                </tr>
                <tr>
                  <td style="padding: 10px; border: 1px solid #ccc; text-align: center; font-weight: bold;">September-2025</td>
                  <td style="padding: 10px; border: 1px solid #ccc;text-align: left">
                    • 2nd IQC Meeting for the year 2025-26<br>
                    • Initiate Student Council for Academic Learning & Enhancement (SCALE) formation and selection<br>
                    • Initiation of Self Program Review for Effectiveness & Enhancement (PREE 2025-26) of all Programs<br>
                    • Initiation of Self-GPR based on PREE Standards (2025-26) of selected graduate programs
                  </td>
                  <td style="padding: 10px; border: 1px solid #ccc;text-align: left">
                    •Send emails to Heads of Departments (Focal Persons for QEC) to Initiate SCALE
                  </td>
                </tr>
                <tr>
                  <td style="padding: 10px; border: 1px solid #ccc; text-align: center; font-weight: bold;">October-2025</td>
                  <td style="padding: 10px; border: 1px solid #ccc;text-align: left">
                    • Training for Program Teams for Self-PREE<br>
                    • Initiation of preparation of updated Institutional Performance Enhancement Report (IPER) as per PSG-2023<br>
                    • Initiation of Accreditation of all programs those have concile
                  </td>
                  <td style="padding: 10px; border: 1px solid #ccc;text-align: left">
                    • Arrange Trainer for Self-PREE<br>
                    • IPR committees to update and follow-up committee to follow-up the updated IPER
                  </td>
                </tr>
                <tr>
                  <td style="padding: 10px; border: 1px solid #ccc; text-align: center; font-weight: bold;">November-2025</td>
                  <td style="padding: 10px; border: 1px solid #ccc;text-align: left">
                    • Orientation session on HEC Anti-Plagiarism Policy for Faculty Members<br>
                    • Preparation of Accreditation application of BS Programs
                  </td>
                  <td style="padding: 10px; border: 1px solid #ccc;text-align: left">
                    •Arrange trainer for orientation on HEC Anti-Plagiarism Policy
                  </td>
                </tr>
                <tr>
                  <td style="padding: 10px; border: 1px solid #ccc; text-align: center; font-weight: bold;">December-2025</td>
                  <td style="padding: 10px; border: 1px solid #ccc;text-align: left">
                    • 2nd IQC Meeting for the year 2025-26<br>
                    • Submission of Accreditation application of BS programs<br>
                    • Initiation of QEC SET Survey for Fall-2025 Semester<br>
                    • Orientation session of GEP-2023 for Program Directors<br>
                    • PREE-SAR submission<br>
                    • Submission of Self-GPR based on PREE Standards (2025-26) of selected graduate programs
                  </td>
                  <td style="padding: 10px; border: 1px solid #ccc;text-align: left">
                    • Agenda preparation for 2nd IQC Meeting 2025-26<br>
                    • Arrange trainer for orientation on GEP-2023
                  </td>
                </tr>
                <tr>
                  <td style="padding: 10px; border: 1px solid #ccc; text-align: center; font-weight: bold;">January-2026</td>
                  <td style="padding: 10px; border: 1px solid #ccc;text-align: left">
                    • Orientation session on HR Rules for Staff & Faculty Members<br>
                    • Visit for Accreditation of BS Programs<br>
                    • Student Exit Survey for spring graduating batches
                  </td>
                  <td style="padding: 10px; border: 1px solid #ccc;text-align: left">
                    • Arrange trainer for orientation on HR Rules for Staff & Faculty Members<br>
                    • Visit Preparations
                  </td>
                </tr>
                <tr>
                  <td style="padding: 10px; border: 1px solid #ccc; text-align: center; font-weight: bold;">February-2026</td>
                  <td style="padding: 10px; border: 1px solid #ccc;text-align: left">
                    • Assessment Team Visit - PREE-BS programs<br>
                    • Assessment Team Visits of Self-GPR based on PREE Standards (2025-26) of selected graduate programs<br>
                    • Submission of updated IPER by the IPR Committees
                  </td>
                  <td style="padding: 10px; border: 1px solid #ccc;text-align: left">
                    • Desk review of updated IPER<br>
                    • Arrangements for Assessment Team Visits
                  </td>
                </tr>
                <tr>
                  <td style="padding: 10px; border: 1px solid #ccc; text-align: center; font-weight: bold;">March-2026</td>
                  <td style="padding: 10px; border: 1px solid #ccc;text-align: left">
                    • 3rd IQC Meeting for the year 2025-26<br>
                    • Corrective Action Reports of all SARs during 2024-25<br>
                    • Assessment Team Visits of Self-GPR based on PREE Standards (2025-26) of selected graduate programs
                  </td>
                  <td style="padding: 10px; border: 1px solid #ccc;text-align: left">
                    • Agenda preparation for 3rd IQC Meeting 2025-26<br>
                    • Arrangements for Assessment Team Visits
                  </td>
                </tr>
                <tr>
                  <td style="padding: 10px; border: 1px solid #ccc; text-align: center; font-weight: bold;">April-2026</td>
                  <td style="padding: 10px; border: 1px solid #ccc;text-align: left">
                    • Orientation session on PSG-2023 for Departement Heads & Program Directors<br>
                    • Assessment Team Visits of Self-GPR based on PREE Standards (2025-26) of selected graduate programs<br>
                    • Implementation Plan and Executive Summary of PREE BS MS phd programs
                  </td>
                  <td style="padding: 10px; border: 1px solid #ccc;text-align: left">
                    • Arrange trainer for orientation session on PSG-2023<br>
                    • Arrangements for Assessment Team Visits
                  </td>
                </tr>
                <tr>
                  <td style="padding: 10px; border: 1px solid #ccc; text-align: center; font-weight: bold;">May-2026</td>
                  <td style="padding: 10px; border: 1px solid #ccc;text-align: left">
                    • Preparation of Corrective Action Report against Implementation Plan of Self-RIPE (2024-25)<br>
                    • Preparation of Corrective Action Report against Implementation Plan of SARs based on PREE (2024-25)<br>
                    • Preparation of Corrective Action Report against Implementation Plan of Self-GPR (2024-25)
                  </td>
                  <td style="padding: 10px; border: 1px solid #ccc;text-align: left">
                    •Follow-up and meetings with relevant stakeholders
                  </td>
                </tr>
                <tr>
                  <td style="padding: 10px; border: 1px solid #ccc; text-align: center; font-weight: bold;">June-2026</td>
                  <td style="padding: 10px; border: 1px solid #ccc;text-align: left">
                    • 4th IQC Meeting for the year 2025-26<br>
                    • Initiation of QEC SET Survey for Spring-2025 Semester<br>
                    • Student Exit Survey for Fall graduating batches<br>
                    • YPR (2025-26) Preparation
                  </td>
                  <td style="padding: 10px; border: 1px solid #ccc;text-align: left">
                    •Agenda preparation for 4th IQC Meeting 2025-26
                  </td>
                </tr>
                <tr>
                  <td style="padding: 10px; border: 1px solid #ccc; text-align: center; font-weight: bold;">August-2025-2026 to November</td>
                  <td style="padding: 10px; border: 1px solid #ccc;text-align: left">
                    • HES and Ranking Ranking prepraation and<br>
                    • QS Ranking\ Green Metrics\ Reputation Ranking\ WURI Ranking\ Impact Ranking\ (PNQAHE) (Renewal for the year 2026)
                  </td>
                  <td style="padding: 10px; border: 1px solid #ccc;">
                    <!-- Empty cell -->
                  </td>
                </tr>
              </tbody>
            </table>

            <!-- <div style="margin-top: 40px; text-align: left;">
            <p><strong>Prepared by:</strong></p>
            <p style="margin-left: 30px;">_________________________</p>
            <p style="margin-left: 30px;"><strong>Dr Mubashir Ahmad</strong></p>

            <br>

            <p><strong>Approved by:</strong></p>
            <p style="margin-left: 30px;">_________________________</p>
            <p style="margin-left: 30px;"><strong>Pro Rector Northern University</strong></p>

            <br>

            <p style="margin-left: 30px;">_________________________</p>
            <p style="margin-left: 30px;"><strong>Rector Northern University</strong></p>
        </div> -->
          </div>
        </div>




        <div id="qec-downloads-content" class="container-fluid hidden" style="margin-bottom:200px">
          <div id="qec-downloads" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12" style="text-align: left;">
                <h2 class="blue main-head">
                  QEC Download
                </h2><br>

                <h3 style="color: #3e4095" class="text-start">
                  Forms
                </h3>

                <ul id="carreer-2">
                  <li>
                    <p class="desc">
                      Exit Surveys for various disciplines (Engineering, Management Sciences, Computer
                      Science, Software Engineering, Bioinformatics, Biosciences)
                    </p>
                  </li>

                  <li>
                    <p class="desc">
                      Feedback Forms (Alumni, Employer, Faculty Satisfaction, Research Student
                      Feedback)
                    </p>
                  </li>
                </ul>
                <br>


                <div class="department-grid">
                  <a href="assets/Peer Evualtion Surveys-Form.pdf" download class="department-card">
                    <div class="font">Peer Evaluation Surveys</div>
                  </a>
                  <a href="assets/Proforma-2-Faculty Course Review Report.pdf" download class="department-card">
                    <div class="font">Faculty Course Review</div>
                  </a>
                  <a href="assets/Proforma-3-Survey of Graduating Students.pdf" download class="department-card">
                    <div class="font">Students Survey</div>
                  </a>
                  <a href="assets/Proforma-4-RESEARCH STUDENT PROGRESS REVIEW FORM.pdf" download
                    class="department-card">
                    <div class="font">Student Progress Review</div>
                  </a>
                  <a href="assets/Proforma-5-Faculty Survey.pdf" download class="department-card">
                    <div class="font">Faculty Survey</div>
                  </a>
                  <a href="assets/Proforma-7-Alumni Survey.pdf" download class="department-card">
                    <div class="font">Alumni Survey</div>
                  </a>
                  <a href="assets/Proforma-8-Employer Survey.pdf" download class="department-card">
                    <div class="font">Employer Survey</div>
                  </a>
                  <a href="assets/Proforma-9-Faculty Resume.pdf" download class="department-card">
                    <div class="font">Faculty Resume</div>
                  </a>
                  <a href="assets/Proforma-10-Teacher Evaluation Form.pdf" download class="department-card">
                    <div class="font">Teacher Evaluation Form</div>
                  </a>
                  <a href="assets/Proforms-6-SURVEY OF DEPARTMENT OFFERING Ph.D. PROGRAMS.pdf" download
                    class="department-card">
                    <div class="font">PhD Program Survey</div>
                  </a>
                  <a href="assets/Prpforma_1_Student Course Evaluation Questionnaire.pdf" download
                    class="department-card">
                    <div class="font">Student Course Evaluation</div>
                  </a>
                </div>
                <h3 class="text-start blue mt-4">
                  Reports
                </h3>
                <p class="desc">
                  Comprehensive Institutional Performance (CIP) reports
                </p>
              </div>
            </div>

            <!-- <div class="row">
              <div class="col-md-4 mb-4">
                <div class="card shadow">
                  <div class="card-body text-center">
                    <h4 class="admission-form">Peer Evualtion Surveys</h4>
                    <div class="image-button">
                      <a href="assets/Peer Evualtion Surveys-Form.pdf" download>
                        <img src="assets/img/icon/file.png" alt="Peer Evualtion Surveys" />
                      </a>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-md-4 mb-4">
                <div class="card shadow">
                  <div class="card-body text-center">
                    <h4 class="admission-form">Faculty Course Review</h4>
                    <div class="image-button">
                      <a href="assets/Proforma-2-Faculty Course Review Report.pdf" download>
                        <img src="assets/img/icon/file.png" alt="Faculty Course Review" />
                      </a>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-md-4 mb-4">
                <div class="card shadow">
                  <div class="card-body text-center">
                    <h4 class="admission-form">Students Survey</h4>
                    <div class="image-button">
                      <a href="assets/Proforma-3-Survey of Graduating Students.pdf" download>
                        <img src="assets/img/icon/file.png" alt="Students Survey" />
                      </a>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-md-4 mb-4">
                <div class="card shadow">
                  <div class="card-body text-center">
                    <h4 class="admission-form">Student Progress Review</h4>
                    <div class="image-button">
                      <a href="assets/Proforma-4-RESEARCH STUDENT PROGRESS REVIEW FORM.pdf" download>
                        <img src="assets/img/icon/file.png" alt="Student Progress Review" />
                      </a>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-md-4 mb-4">
                <div class="card shadow">
                  <div class="card-body text-center">
                    <h4 class="admission-form">Faculty Survey</h4>
                    <div class="image-button">
                      <a href="assets/Proforma-5-Faculty Survey.pdf" download>
                        <img src="assets/img/icon/file.png" alt="Faculty Survey" />
                      </a>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-md-4 mb-4">
                <div class="card shadow">
                  <div class="card-body text-center">
                    <h4 class="admission-form">Alumni Survey</h4>
                    <div class="image-button">
                      <a href="assets/Proforma-7-Alumni Survey.pdf" download>
                        <img src="assets/img/icon/file.png" alt="Alumni Survey" />
                      </a>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-md-4 mb-4">
                <div class="card shadow">
                  <div class="card-body text-center">
                    <h4 class="admission-form">Employer Survey</h4>
                    <div class="image-button">
                      <a href="assets/Proforma-8-Employer Survey.pdf" download>
                        <img src="assets/img/icon/file.png" alt="Employer Survey" />
                      </a>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-md-4 mb-4">
                <div class="card shadow">
                  <div class="card-body text-center">
                    <h4 class="admission-form">Faculty Resume</h4>
                    <div class="image-button">
                      <a href="assets/Proforma-9-Faculty Resume.pdf" download>
                        <img src="assets/img/icon/file.png" alt="Faculty Resume" />
                      </a>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-md-4 mb-4">
                <div class="card shadow">
                  <div class="card-body text-center">
                    <h4 class="admission-form">Teacher Evaluation Form</h4>
                    <div class="image-button">
                      <a href="assets/Proforma-10-Teacher Evaluation Form.pdf" download>
                        <img src="assets/img/icon/file.png" alt="Teacher Evaluation Form" />
                      </a>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-md-4 mb-4">
                <div class="card shadow">
                  <div class="card-body text-center">
                    <h4 class="admission-form">PhD Program Survey</h4>
                    <div class="image-button">
                      <a href="assets/Proforms-6-SURVEY OF DEPARTMENT OFFERING Ph.D. PROGRAMS.pdf" download>
                        <img src="assets/img/icon/file.png" alt="PhD Program Survey" />
                      </a>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-md-4 mb-4">
                <div class="card shadow">
                  <div class="card-body text-center">
                    <h4 class="admission-form">Student Course Evaluation</h4>
                    <div class="image-button">
                      <a href="assets/Prpforma_1_Student Course Evaluation Questionnaire.pdf" download>
                        <img src="assets/img/icon/file.png" alt="Student Course Evaluation" />
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div> -->
          </div>
        </div>



        <div id="qec-objectives-content" class="container-fluid hidden" style="margin-bottom:200px">
          <div id="qec-objectives" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12" style="text-align: left;">
                <h2 class="blue main-head">
                  QEC Objectives
                </h2><br>

                <h4 class="blue main-head-2">Promoting Academic Excellence</h4>
                <p class="desc">QEC ensures the systematic review and enhancement of programs to improve teaching,
                  learning, and research outcomes.</p><br>


                <h4 class="blue main-head-2">Fostering Stakeholder Confidence</h4>
                <p class="desc">
                  The establishment of transparent and effective quality assurance mechanisms that align with national
                  standards, ensuring trust among all stakeholders.
                </p><br>

                <h4 class="blue main-head-2">Encouraging Continuous Improvement</h4>
                <p class="desc">Regular self-assessment processes, feedback, and corrective actions to enhance
                  academic
                  and administrative functions.</p>
              </div>



              <div class="col-sm-12" style="text-align: left;">
                <h2 class="blue main-head">
                  Key Policies
                </h2><br>
                <p class="desc">
                  <!-- <strong class="blue"> QEC Secretariat</strong> -->
                  QEC adheres to a range of policies designed to uphold academic and administrative quality:
                </p>

                <ul id="carreer-2">
                  <li>
                    <p class="desc">Faculty Handbook (2019)</p>
                  </li>
                  <li>
                    <p class="desc">Quality Assurance Policy</p>
                  </li>
                  <li>
                    <p class="desc">Anti-Harassment Policy at Workplace</p>
                  </li>
                  <li>
                    <p class="desc">Lab Safety Policy</p>
                  </li>
                  <li>
                    <p class="desc">Admission and Fee Refund Policies</p>
                  </li>
                  <li>
                    <p class="desc">Grading Policies for Undergraduate and Graduate Programs</p>
                  </li>
                  <li>
                    <p class="desc">Environment, Health, and Safety (EHS) Policy</p>
                  </li>
                  <li>
                    <p class="desc">Policy on Banning Drug and Tobacco Use on Campus</p>
                  </li>
                </ul>
              </div>

            </div>
          </div>
        </div>




        <!-- <div id="qec-plagiarism-content" class="container-fluid hidden">
          <div id="qec-plagiarism" class="content col-lg-11" style="width: 1150px; margin-left: 28px;">
            <div class="row">
              <div class="col-sm-12" style="text-align: left;">
                <h2 style="color: #3e4095">
                  HEC Plagiarism Policy
                </h2><br>

                <h5 class="blue">Promoting Academic Excellence</h5>
                <p class="desc">NU adheres to the Higher Education Commission
                  (HEC) plagiarism policy, which
                  includes the following: </p>

                <p class="desc">
                  Maximum Similarity Index:
                </p>

                <ul>
                  <li>
                    <p class="desc">• 20% overall</p>
                  </li>
                  <li>
                    <p class="desc">• 5% from a single source</p>
                  </li>
                </ul>

                <p class="desc">A dedicated Plagiarism Committee investigates any claims of plagiarism and submits
                  findings to the Vice Chancellor within 60 days for necessary actions. </p>


              </div>
            </div>
          </div>
        </div> -->



        <div id="qec-contact-content" class="container-fluid hidden" style="margin-bottom:200px">
          <div id="qec-contact" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12" style="text-align: left;">
                <h2 class="blue main-head">
                  Contact QEC
                </h2><br>

                <p class="desc"><strong class="blue">Director QEC:</strong> Dr. Mubashir Ahmad</p>
                <p class="desc"><strong class="blue">Deputy Director QEC:</strong> Mr. Muhammad Ihsan</p>
                <p class="desc"><strong class="blue">Assistant Director QEC:</strong> Anees Khan</p>
                <!-- <p class="desc"><strong class="blue">Assistant Director QEC:</strong> Erum Shehzadi</p> -->



                <p class="desc"><strong class="blue">Email:</strong> <a
                    href="mailto:qec@northern.edu.pk">qec@northern.edu.pk</a></p>
                <p class="desc"><strong class="blue">Phone:</strong> <a href="tel:+9292616000">092-616000</a></p>
                <p class="desc"> For further information or participation in QEC initiatives, please contact the QEC
                  Secretariat via the university's official website or email.</p>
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
      document.getElementById('selfAssessmentItem').addEventListener('click', function() {
        const container = document.querySelector('.selful-container');
        // Toggle based on current computed style
        const isVisible = window.getComputedStyle(container).display !== 'none';
        container.style.display = isVisible ? 'none' : 'block';
      });
    </script>


    <script>
      function hideLoader() {
        $('.preloader').fadeOut(100);
      }

      function initCapacityTabs() {
        $(".capacity-tab-content").hide();
        $("#capacity-tab-placeholder").show();
        $(".nav-link").removeClass('active').css({
          'background-color': 'transparent',
          'color': 'black'
        });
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

        // Initialize capacity tabs inside QEC Capacity Building
        initCapacityTabs();

        // Handle capacity building tab clicks FIRST before general ul li clicks
        $(document).on('click', "#faculty-development-tab, #bscs-tab, #software-engineering-tab, #pree-iqa-tab, #pree-eqa-tab", function(e) {
          e.preventDefault();
          e.stopPropagation();

          $(".capacity-tab-content").hide().removeClass('active-tab');
          $(".tab-content").hide().removeClass('active-tab');
          $(".nav-link").removeClass('active').css({
            'background-color': 'transparent',
            'color': '#3e4095',
            'border': '1px solid #ccc',
            'border-bottom': '4px solid #3e4095'
          });

          $("#capacity-tab-placeholder").hide();
          $(this).addClass('active').css({
            'background-color': 'transparent',
            'color': '#3e4095',
            'border': '1px solid #ccc',
            'border-bottom': '4px solid transparent'
          });

          var program = $(this).data("program");
          if (program === "PSG-Capacity") {
            $("#psg-content").show().addClass('active-tab');
          } else if (program === "FACULTY-DEVELOPMENT") {
            $("#faculty-development-content").show().addClass('active-tab');
          } else if (program === "NAHE-HEC-NUMP") {
            $("#nahe-content").show().addClass('active-tab');
          } else if (program === "IQA") {
            $("#iqa-content").show().addClass('active-tab');
          } else if (program === "EQA") {
            $("#eqa-content").show().addClass('active-tab');
          }
          return false;
        });

        $('#qec-flow-chart ul li a').hover(
          function() {
            $(this).closest('li').find('a').addClass('highlight');
          },
          function() {
            $(this).closest('li').find('a').removeClass('highlight');
          }
        );

        $("ul li.list-group-item").click(function() {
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

          // Re-initialize capacity tabs if this is the capacity building section
          if (targetId === "qec-capacity") {
            initCapacityTabs();
          }

          if (targetId === "self-assessment-process") {
            $(".nav-link").removeClass('active').css({
              'background-color': 'transparent',
              'color': '#3e4095',
              'border': '1px solid #ccc',
              'border-bottom': '4px solid #3e4095'
            });
            $(".tab-content").hide().removeClass('active-tab');
          }

          // Smooth scrolling to the top of the content section
          $('html, body').animate({
            scrollTop: $("#" + targetId + "-content").offset().top - 150
          }, 500);

          return false;
        });
      });
    </script>

</body>

</html>