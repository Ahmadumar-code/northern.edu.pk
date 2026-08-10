<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="UTF-8">
  <meta name="language" content="English">
  <meta name="description"
    content="Explore Northern University's Sports Office promoting fitness, competitions, and team spirit.">
  <meta name="keywords"
    content="Sports, University Sports Office, Student Fitness, Athletics, NU Competitions, Campus Life">
  <title>Sports Office | Northern University</title>

  <meta property="og:site_name" content="Northern University">
  <meta property="og:title" content="Sports Office | Northern University">
  <meta property="og:description"
    content="Encouraging physical wellness and sports culture through the Sports Office at NU.">
  <meta property="og:image" content="https://www.northern.edu.pk/assets/img/all-img/logo.webp">
  <!-- <meta property="og:url" content="https://www.northern.edu.pk/sports-office"> -->
  <meta property="og:type" content="website">


  <link rel=icon href="assets/img/about/Whitelogo.webp" sizes="30x30" type="image/png">
  <link rel=apple-touch-icon href="assets/img/all-img/logo.webp" />


  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/animate.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
  <link rel="stylesheet" href="assets/css/inpage-style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <style>
    .content-modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5);
      z-index: 9999;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .modal-content {
      background: white;
      border-radius: 10px;
      max-width: 800px;
      width: 100%;
      max-height: 90vh;
      overflow-y: auto;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
    }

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

      #eng-container {
        line-height: 1.6;
        width: 695px !important;
        margin: 0 auto;
        margin-left: 0 !important;
        padding: 30px;
        background-color: white;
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

      .main-head {
        font-size: 22px !important;
      }

      #eng-container {
        line-height: 1.6;
        width: 388px !important;
        margin: 0 auto;
        margin-left: 0 !important;
        padding: 30px;
        background-color: white;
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

      #eng-container {
        line-height: 1.6;
        width: 100% !important;
        margin: 0 auto;
        margin-left: 0 !important;
        padding: 30px;
        background-color: white;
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

    @media (max-width: 380px) {
      .apply-now-btn {
        font-size: 16px !important;
        padding: 25px 40px !important;
        margin-right: 80px !important;
        margin-top: 30px !important;
      }

      .main-head {
        font-size: 22px !important;
      }

      #eng-container {
        line-height: 1.6;
        width: 350px !important;
        margin: 0 auto;
        margin-left: 0 !important;
        padding: 30px;
        background-color: white;
      }

      #eng-container p {
        font-size: 16px !important;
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

      #eng-container {
        line-height: 1.6;
        width: 336px !important;
        margin: 0 auto;
        margin-left: 0 !important;
        padding: 30px;
        background-color: white;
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

    #eng-container {
      line-height: 1.6;
      width: 1150px;
      margin: 0 auto;
      margin-left: -55px;
      padding: 30px;
      background-color: white;
    }

    #eng-container p {
      font-size: 18px;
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
        <div class="col-lg-10 offset-lg-1">
          <div class="section-heading maain-heading">
            <h1 class="main-head blue fs-1">Sports Office</h1>
          </div>
        </div>
      </div>


      <div class="tab-pane fade show active" role="tabpanel">
        <div class="row" id="basr-row">
          <div class="col-lg-7 mt-1">


            <div class="image-container" id="basr-img-cont">
              <img src="assets1/images/sports.webp"
                alt="Sports at Northern University - Promoting athletic activities and student well-being">
            </div>
          </div>

          <div class="col-lg-4 mt-4">
            <div class="card cards">
              <div class="card-body cards-body">
                <div class="info-table">
                  <ul>
                    <li class="list-group-item" data-target="intro">Introduction</li>
                    <li class="list-group-item" data-target="mission">Mission</li>
                    <li class="list-group-item" data-target="vision">Vision</li>
                    <li class="list-group-item" data-target="team-roaster">Team Roster</li>
                    <li class="list-group-item" data-target="practice">Practice Schedule</li>
                    <li class="list-group-item" data-target="facilities">Facilities</li>
                    <li class="list-group-item" data-target="sports-overview">Sports Overview</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>


        </div>
      </div>

      <!-- Sports Modal -->


      <div class="container">
        <div id="intro-content" class="container">
          <div id="intro" class="content col-lg-11">

            <h2 class="blue main-head">Introduction</h2>
            <p class="desc">
              The Sport Office at Northern University is a student-led society dedicated to promoting physical
              fitness, teamwork, and sportsmanship among students. Our community aims to create a vibrant and healthy
              environment by encouraging participation in various sports and recreational activities. Through
              tournaments, practice sessions, and interdepartmental matches, the Sport Office strives to foster a
              spirit of camaraderie and healthy competition. We believe in the importance of balancing academics with
              physical well-being, enabling students to lead a holistic and active university life.</p>

          </div>
        </div>


        <div id="mission-content" class="container-fluid hidden">
          <div id="mission" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12 text-start">
                <h2 class="blue main-head">
                  Mission
                </h2><br>
                <p class="desc">
                  The mission of the Sport Office is to:
                  <br>

                <ul id="carreer">
                  <li>
                    <p class="desc">Encourage students to adopt an active lifestyle by participating in sports and
                      physical
                      activities.</p>
                  </li>

                  <li>
                    <p class="desc">Organize and facilitate sports events and competitions to enhance students' skills,
                      teamwork, and sportsmanship.</p>
                  </li>

                  <li>
                    <p class="desc">Create opportunities for students to represent the university in inter-university
                      sports
                      events and competitions.</p>
                  </li>

                  <li>
                    <p class="desc">Promote the value of discipline, leadership, and collaboration through team-based
                      activities.</p>
                  </li>
                </ul>
                </p>
              </div>
            </div>
          </div>
        </div>


        <div id="vision-content" class="container hidden">
          <div id="vision" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12 text-start">
                <h2 class="blue main-head">
                  Vision
                </h2>
                <br>
                <p class="desc">
                  Our Vision is to become a premier student society at Northern University that promotes a
                  healthy and active lifestyle. We strive to inspire a culture of athletic excellence and inclusivity,
                  encouraging students to participate in sports regardless of their skill level. By fostering a
                  supportive
                  community, we aim to empower students to achieve both personal and team goals, building a legacy of
                  physical
                  and mental well-being.
                </p>
              </div>
            </div>
          </div>
        </div>


        <div id="team-roaster-content" class="container hidden">
          <div id="team-roaster" class="content col-lg-11">
            <h2 class="blue main-head">
              <i class="fas fa-baseball-ball"></i> Hardball Cricket Team (Male)
            </h2>
            <table class="basr-member-table">
              <thead>
                <tr>
                  <th>Name</th>

                  <th>Position</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>M. Azan</td>

                  <td>All-Rounder</td>
                </tr>
                <tr>
                  <td>Farhan</td>

                  <td>Batter</td>
                </tr>
                <tr>
                  <td>Noor Ali Shah</td>

                  <td>Keeper Batter</td>
                </tr>
                <tr>
                  <td>Danish</td>

                  <td>All-Rounder</td>
                </tr>
                <tr>
                  <td>Afaq Ahmad</td>

                  <td>Batter</td>
                </tr>
                <tr>
                  <td>Irfan Ullah</td>

                  <td>Batter</td>
                </tr>
                <tr>
                  <td>Usama Jan</td>

                  <td>All-Rounder</td>
                </tr>
                <tr>
                  <td>Kabir</td>

                  <td>Batter</td>
                </tr>
                <tr>
                  <td>M. Nadeem</td>

                  <td>Bowler</td>
                </tr>
                <tr>
                  <td>Yaseen Khan</td>

                  <td>Bowler</td>
                </tr>
                <tr>
                  <td>Ahmad Raza</td>

                  <td>Bowler</td>
                </tr>
                <tr>
                  <td>Aziz Ahmad</td>

                  <td>All-Rounder</td>
                </tr>
                <tr>
                  <td>Wasi-Ullah</td>

                  <td>Bowler</td>
                </tr>
                <tr>
                  <td>Bashir Khan</td>

                  <td>Bowler</td>
                </tr>
                <tr>
                  <td>M. Shayan KTK</td>

                  <td>Left Arm Spin</td>
                </tr>
                <tr>
                  <td>Hasam</td>

                  <td>All-Rounder</td>
                </tr>
              </tbody>
            </table>

            <h2 class="blue main-head mt-5">
              <i class="fas fa-baseball-ball"></i> Tennis Ball Cricket Team (Male)
            </h2><br>

            <table class="basr-member-table">
              <thead>
                <tr>
                  <th>Name</th>

                  <th>Position</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Nadeem</td>

                  <td>Bowler</td>
                </tr>
                <tr>
                  <td>Sami</td>

                  <td>Batter</td>
                </tr>
                <tr>
                  <td>Osama Jan</td>

                  <td>All-Rounder</td>
                </tr>
                <tr>
                  <td>Kabir</td>

                  <td>Batter</td>
                </tr>
                <tr>
                  <td>M. Azan</td>

                  <td>All-Rounder</td>
                </tr>
                <tr>
                  <td>Farhan</td>

                  <td>Keeper Batter</td>
                </tr>
                <tr>
                  <td>Yaseen Khan</td>

                  <td>Bowler</td>
                </tr>
                <tr>
                  <td>Ahmad Raza</td>

                  <td>Bowler</td>
                </tr>
                <tr>
                  <td>Aziz Ahmad</td>

                  <td>All-Rounder</td>
                </tr>
                <tr>
                  <td>Danish</td>

                  <td>All-Rounder</td>
                </tr>
                <tr>
                  <td>Afaq Ahmad</td>

                  <td>Batter</td>
                </tr>
                <tr>
                  <td>Wasi-Ullah</td>

                  <td>Bowler</td>
                </tr>
                <tr>
                  <td>Bashir Khan</td>

                  <td>Bowler</td>
                </tr>
                <tr>
                  <td>Irfan Ullah</td>

                  <td>Batter</td>
                </tr>
                <tr>
                  <td>Noor Ali Shah</td>

                  <td>Keeper Batter</td>
                </tr>
              </tbody>
            </table>


            <h2 class="blue main-head mt-5">
              <i class="fas fa-futbol"></i> Football Team (Male)
            </h2><br>

            <table class="basr-member-table">
              <thead>
                <tr>
                  <th>Name</th>

                  <th>Position</th>
                </tr>
              </thead>
              <tbody>
                <tr class="table-row">
                  <td>Sameer Khan</td>

                  <td>Forward (Striker)</td>
                </tr>
                <tr>
                  <td>Shah Fahad</td>

                  <td>Midfielder (Attacking Midfield)</td>
                </tr>
                <tr class="table-row">
                  <td>Asad Jan</td>

                  <td>Defender (Center Back)</td>
                </tr>
                <tr class="table-row">
                  <td>Umer Zaib</td>

                  <td>Defender (Right Back)</td>
                </tr>
                <tr class="table-row">
                  <td>Hashim Khan</td>

                  <td>Midfielder (Defensive Midfield)</td>
                </tr>
                <tr class="table-row">
                  <td>Hamas</td>

                  <td>Goalkeeper</td>
                </tr>
                <tr class="table-row">
                  <td>Adnan</td>

                  <td>Midfielder (Central Midfield)</td>
                </tr>
                <tr class="table-row">
                  <td>Subtain</td>

                  <td>Defender (Left Back)</td>
                </tr>
                <tr class="table-row">
                  <td>Kashif</td>

                  <td>Winger (Right Wing)</td>
                </tr>
                <tr class="table-row">
                  <td>Fahad</td>

                  <td>Forward (Second Striker)</td>
                </tr>
                <tr class="table-row">
                  <td>Umar Khayam</td>

                  <td>Midfielder (Playmaker)</td>
                </tr>
                <tr class="table-row">
                  <td>Sami</td>

                  <td>(Center Forward)</td>
                </tr>
                <tr class="table-row">
                  <td>Abdullah</td>

                  <td>Defender (Center Back)</td>
                </tr>
                <tr class="table-row">
                  <td>Yaseen</td>

                  <td>Winger (Left Wing)</td>
                </tr>
                <tr class="table-row">
                  <td>Sajad Khan</td>

                  <td>Midfielder (Central Midfield)</td>
                </tr>
              </tbody>
            </table>

            <h2 class="blue main-head mt-5">
              <img src="assets/icons/Badminton.png" alt="Badminton"
                style="width:50px; height:50px; vertical-align:middle; margin-right:8px; background: transparent; border: none; padding: 0;">
              Badminton Team (Female)
            </h2>

            <!-- <h2 class="blue main-head mt-5">
              Badminton Team (Female)
            </h2><br> -->

            <table class="basr-member-table">
              <thead>
                <tr>
                  <th>Name</th>

                  <th>Category</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Momna</td>

                  <td>Single</td>
                </tr>
                <tr>
                  <td>Muskan</td>

                  <td>Single</td>
                </tr>
                <tr>
                  <td>Ajar</td>

                  <td>Double</td>
                </tr>
                <tr>
                  <td>Habiba</td>

                  <td>Double</td>
                </tr>
                <tr>
                  <td>Hafsa Gul</td>

                  <td>Double</td>
                </tr>
                <tr>
                  <td>Habiba Arif</td>

                  <td>Double</td>
                </tr>
                <tr>
                  <td>Kausar</td>

                  <td>Single</td>
                </tr>
                <tr>
                  <td>Tayyaba</td>

                  <td>Single</td>
                </tr>
                <tr>
                  <td>Malaika</td>

                  <td>Single</td>
                </tr>
                <tr>
                  <td>Sidra Latif</td>

                  <td>Single</td>
                </tr>
                <tr>
                  <td>Nida Wahid</td>

                  <td>Single</td>
                </tr>
                <tr>
                  <td>Ruqayya Begum</td>

                  <td>Double</td>
                </tr>
                <tr>
                  <td>Gulwarina</td>

                  <td>Double</td>
                </tr>
                <tr>
                  <td>Noor Bibi</td>

                  <td>Single</td>
                </tr>
              </tbody>
            </table>



            <h2 class="blue main-head mt-5">
              <img src="assets1/images/cricket.jpeg" alt="Cricket" style="width:60px; height:60px; vertical-align:middle; margin-right:8px;">
              Cricket Team (Female)
            </h2>

            <table class="basr-member-table">
              <thead>
                <tr>
                  <th>Name</th>

                  <th>Category</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Momna Imtiaz</td>

                  <td>Bowler</td>
                </tr>
                <tr>
                  <td>Muskan Ayaz</td>

                  <td>Batter</td>
                </tr>
                <tr>
                  <td>Shaiza</td>

                  <td>All-Rounder</td>
                </tr>
                <tr>
                  <td>Habiba</td>

                  <td>Batter</td>
                </tr>
                <tr>
                  <td>Hafsa gul</td>

                  <td>All-Rounder</td>
                </tr>
                <tr>
                  <td>Habiba Arif</td>

                  <td>Keeper Batter</td>
                </tr>
                <tr>
                  <td>Kausar Izhar</td>

                  <td>Bowler</td>
                </tr>
                <tr>
                  <td>Tayyaba</td>

                  <td>Bowler</td>
                </tr>
                <tr>
                  <td>Malaika</td>

                  <td>All-Rounder</td>
                </tr>
                <tr>
                  <td>Urooj</td>

                  <td>All-Rounder</td>
                </tr>
                <tr>
                  <td>Iqra</td>

                  <td>Batter</td>
                </tr>
                <tr>
                  <td>Fareeda</td>

                  <td>Bowler</td>
                </tr>
                <tr>
                  <td>Uzma</td>

                  <td>Bowler</td>
                </tr>
                <tr>
                  <td>Ilham Jannat</td>

                  <td>Batter</td>
                </tr>
                <tr>
                  <td>Naveera Yousaf</td>

                  <td>Keeper Batter</td>
                </tr>
                <tr>
                  <td>Kainat</td>

                  <td>Bowler</td>
                </tr>
                <tr>
                  <td>Zainab Gul</td>

                  <td>Batter </td>
                </tr>
                <tr>
                  <td>Sidra Shabir</td>

                  <td>All-Rounder</td>
                </tr>
                <tr>
                  <td>Sania</td>

                  <td>Batter</td>
                </tr>
                <tr>
                  <td>Asma</td>

                  <td>Bowler</td>
                </tr>
                <tr>
                  <td>Khadija Jan</td>

                  <td>Batter</td>
                </tr>
              </tbody>
            </table>



            <h2 class="blue main-head mt-5">
              <i class="fas fa-futbol"></i> Football Team (Female)
            </h2><br>

            <table class="basr-member-table">
              <thead>
                <tr>
                  <th>Name</th>

                  <th>Position</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Malaika</td>

                  <td>Forward (Striker)</td>
                </tr>
                <tr>
                  <td>Momna Imtiaz</td>

                  <td>Midfielder (Attacking Midfield)</td>
                </tr>
                <tr>
                  <td>Sania</td>

                  <td>Defender (Center Back)</td>
                </tr>
                <tr>
                  <td>Ilham</td>

                  <td>Defender (Right Back)</td>
                </tr>
                <tr>
                  <td>Tayyaba</td>

                  <td>Midfielder (Defensive Midfield)</td>
                </tr>
                <tr>
                  <td>Habiba Arif</td>

                  <td>Goalkeeper</td>
                </tr>
                <tr>
                  <td>Hafsa Gul</td>

                  <td>Midfielder (Central Midfield)</td>
                </tr>
                <tr>
                  <td>Kausar Izhar</td>

                  <td>Defender (Left Back)</td>
                </tr>
                <tr>
                  <td>Muskan Ayaz</td>

                  <td>Winger (Right Wing)</td>
                </tr>
              </tbody>
            </table>



            <h2 class="blue main-head mt-5">
              <i class="fas fa-table-tennis"></i> Table Tennis Team (Female)
            </h2><br>

            <table class="basr-member-table">
              <thead>
                <tr>
                  <th>Name</th>

                  <th>Category</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Malaika</td>

                  <td>Single</td>
                </tr>
                <tr>
                  <td>Iqra</td>

                  <td>Single</td>
                </tr>
              </tbody>
            </table>



            <h2 class="blue main-head mt-5">
              <img src="assets/icons/Badminton.png" alt="Badminton" style="width:50px; height:50px; vertical-align:middle; margin-right:8px;">
              Badminton Team (Male)
            </h2><br>
            <table class="basr-member-table">
              <thead>
                <tr>
                  <th>Name</th>

                  <th>Category</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Asim Ali Khan</td>

                  <td>Single</td>
                </tr>
                <tr>
                  <td>M.Hamid Ali</td>

                  <td>Single</td>
                </tr>
                <tr>
                  <td>M.Haseen Khan</td>

                  <td>Double</td>
                </tr>
                <tr>
                  <td>Osama Jan</td>

                  <td>Double</td>
                </tr>
                <tr>
                  <td>Muhammad Yaseen</td>

                  <td>Double</td>
                </tr>
                <tr>
                  <td>Uzair Khan</td>

                  <td>Double</td>
                </tr>
                <tr>
                  <td>Hamza</td>

                  <td>Single</td>
                </tr>
              </tbody>
            </table>



            <h2 class="blue main-head mt-5">
              <i class="fas fa-volleyball-ball"></i> Volleyball Team (Male)
            </h2><br>

            <table class="basr-member-table">
              <thead>
                <tr>
                  <th>Name</th>

                  <th>Category</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Sudais</td>

                  <td>Middle blocker(Middle Hitter)</td>
                </tr>
                <tr>
                  <td>Jabir Ali Shah</td>

                  <td>Opposite Hitter (Right-side hitter)</td>
                </tr>
                <tr>
                  <td>Hamas</td>

                  <td>Libero</td>
                </tr>
                <tr>
                  <td>Shoaib</td>

                  <td>Setter</td>
                </tr>
                <tr>
                  <td>Hasan</td>

                  <td>Defensive Specialist</td>
                </tr>
                <tr>
                  <td>Shaheer</td>

                  <td>Middle Blocker</td>
                </tr>
                <tr>
                  <td>Zaka</td>

                  <td>Opposite Hitter</td>
                </tr>
                <tr>
                  <td>Asad jan</td>

                  <td>Outside Hitter</td>
                </tr>
              </tbody>
            </table>


          </div>
        </div>

        <div id="facilities-content" class="container hidden">
          <div id="facilities" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12 text-start">
                <h2 class="blue main-head">
                  Facilities
                </h2>
                <br>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">Specialised areas have been designated for
                  different sports within the campus.</p>
                <h3 class="fs-5">Northern University Sports Ground (Cricket & Football):</h3>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">There is a big sports ground where
                  students can play cricket and football. It is used for matches and daily practice. Around 500 people
                  can sit and enjoy the games.
                </p><br>
                <h3 class="fs-5">Northern University Volleyball Court:</h3>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">A dedicated court is provided for
                  volleyball matches and practice.
                </p><br>
                <h3 class="fs-5">Northern University Badminton Court:</h3>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">A specific area is set aside for badminton
                  games.
                </p><br>
              </div>
            </div>
          </div>
        </div>
        <!-- Sports Overview Content -->
        <div id="sports-overview-content" class="container hidden">
          <div id="sports-overview" class="content col-lg-11">
            <!-- Hero Header -->
            <div class="sports-header-section text-center mb-5">
              <h1 class="sports-main-title blue">Sports Overview</h1>
              <div class="title-divider mx-auto"></div>
            </div>

            <!-- Introduction -->
            <div class="sports-section-card mb-5">
              <div class="section-header mb-4">
                <h3 class="section-subtitle">Introduction</h3>
              </div>
              <div class="sports-intro-content">
                <!-- Optimized Image Container -->
                <div class="sports-image-container mb-4">
                  <div class="image-frame">
                    <img src="assets/img/all-img/sports.webp"
                      alt="Sport Office - Northern University"
                      class="sports-main-img"
                      onerror="this.onerror=null; this.src='assets1/images/sports.webp';">
                  </div>
                </div>
                <p class="sports-text fs-5" style="line-height: 1.8;">
                  The Sport Office of Northern University serves as a vibrant platform for students to celebrate fitness, teamwork, and healthy competition. It fosters an environment where students can explore and showcase their athletic talents through various sports activities and tournaments.
                </p>
              </div>
            </div>



            <!-- Recent Events -->
            <div class="sports-section-card">
              <div class="section-header mb-4">
                <h3 class="section-subtitle">Recent Events</h3>
              </div>

              <!-- Main Event -->
              <div class="card border-0 shadow-sm mb-4" style="border-left: 5px solid #ff6b6b;">
                <div class="card-body p-4">
                  <div class="d-flex align-items-start">
                    <div class="event-icon me-3">
                      <i class="fas fa-walking fa-2x text-primary"></i>
                    </div>
                    <div class="event-details flex-grow-1">
                      <h5 class="event-title mb-2" style="color: #3e4095;">Sports Gala (Fall-2025)</h5>
                      <p class="event-text mb-0" style="color: #555; line-height: 1.7;">
                        A vibrant celebration of sportsmanship where students showcased their athletic skills in various sports, promoting physical fitness and team spirit on campus.
                      </p>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Sports Competitions Grid -->
              <div class="row g-4">
                <!-- Volleyball -->
                <div class="col-lg-6">
                  <div class="card h-100 border-0 shadow-sm hover-lift">
                    <div class="card-body p-4">
                      <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="sport-icon">
                          <i class="fas fa-volleyball-ball fa-2x" style="color: #3e4095;"></i>
                        </div>
                        <span class="badge bg-primary">Completed</span>
                      </div>
                      <h6 class="sport-title mb-2" style="color: #2c3e50;">PCUF Volleyball Tournament</h6>
                      <p class="sport-desc mb-0" style="color: #666; font-size: 0.95rem; line-height: 1.6;">
                        Competitive volleyball matches fostering teamwork and sportsmanship among students.
                      </p>
                    </div>
                  </div>
                </div>

                <!-- Football -->
                <div class="col-lg-6">
                  <div class="card h-100 border-0 shadow-sm hover-lift">
                    <div class="card-body p-4">
                      <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="sport-icon">
                          <i class="fas fa-futbol fa-2x" style="color: #3e4095;"></i>
                        </div>
                        <span class="badge bg-primary">Completed</span>
                      </div>
                      <h6 class="sport-title mb-2" style="color: #2c3e50;">Football Championship</h6>
                      <p class="sport-desc mb-0" style="color: #666; font-size: 0.95rem; line-height: 1.6;">
                        Exciting football matches promoting physical fitness and healthy competition.
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <style>
          /* Custom Styles */
          .sports-header-section {
            padding: 30px 0;
          }

          .sports-main-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: #3e4095 !important;
          }

          .title-divider {
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, #3e4095, #5558b8);
            border-radius: 2px;
          }

          .sports-section-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
          }

          .section-header {
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
            margin-bottom: 25px;
          }

          .section-subtitle {
            color: #3e4095;
            font-size: 1.8rem;
            font-weight: 600;
            margin: 0;
          }

          .icon-box {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
          }

          .bg-primary {
            background: linear-gradient(135deg, #3e4095, #5558b8) !important;
          }

          .bg-success {
            background: linear-gradient(135deg, #28a745, #20c997) !important;
          }

          .card-title {
            color: #3e4095;
            font-weight: 600;
          }

          .sports-text {
            color: #555;
            line-height: 1.8;
            text-align: justify;
          }

          /* Optimized Image Styles */
          .sports-image-container {
            width: 100%;
            margin: 0 auto 30px;
            text-align: center;
          }

          .image-frame {
            display: inline-block;
            max-width: 100%;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            background: #f8f9fa;
            padding: 10px;
          }

          .sports-main-img {
            width: auto;
            max-width: 100%;
            height: auto;
            max-height: 400px;
            display: block;
            border-radius: 8px;
            object-fit: contain;
            margin: 0 auto;
          }

          .event-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #eef2ff, #f8f9ff);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
          }

          .event-title {
            color: #3e4095;
            font-size: 1.3rem;
            font-weight: 600;
          }

          .sport-icon {
            width: 60px;
            height: 60px;
            background: #f8f9fa;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
          }

          .sport-title {
            font-size: 1.2rem;
            font-weight: 600;
          }

          .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
          }

          .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
          }

          /* Responsive adjustments */
          @media (max-width: 768px) {
            .sports-main-title {
              font-size: 2rem;
            }

            .section-subtitle {
              font-size: 1.5rem;
            }

            .sports-section-card {
              padding: 20px;
            }

            .icon-box {
              width: 40px;
              height: 40px;
            }

            .event-icon,
            .sport-icon {
              width: 50px;
              height: 50px;
            }

            .sports-main-img {
              max-height: 300px;
            }
          }

          @media (max-width: 576px) {
            .sports-main-img {
              max-height: 250px;
            }
          }
        </style>



        <script>
          // Backup image solution
          document.addEventListener('DOMContentLoaded', function() {
            const sportsImg = document.querySelector('.sports-main-img');
            if (sportsImg) {
              // Check if image loads properly
              sportsImg.addEventListener('error', function() {
                // Try alternative paths
                const altPaths = [
                  'assets1/images/sports.webp',
                  'assets/img/sports.webp',
                  'assets/images/sports.jpg',
                  'assets1/images/sports.jpg'
                ];

                for (let path of altPaths) {
                  const testImg = new Image();
                  testImg.onload = function() {
                    sportsImg.src = path;
                  };
                  testImg.src = path;
                }
              });
            }
          });
        </script>


        <div id="practice-content" class="container" style="display: none;">
          <div id="practice" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12" style="text-align: left;">
                <h2 class="blue main-head ">
                  Sports Practice Schedule
                </h2>
                <br>

                <!-- <h3 class="fs-5">Facility Details:</h3> -->



                <h3 class="fs-5">Hardball Cricket Team (Male) Practice Sessions:</h3>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">Venue: Northern University Ground</p>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">Day: Friday</p>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">Time: 11:00- 1:00</p><br>


                <h3 class="fs-5">Tennis Ball Cricket Team (Male) Practice Sessions:</h3>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">Venue: Northern University Ground</p>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">Day: Monday</p>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">Time: 01:45 – 3:00</p><br>


                <h3 class="fs-5">Football Team (Male) Practice Sessions:</h3>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">Venue: Northern University Ground</p>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">Day: Tuesday</p>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">Time: 09:00 – 11:00</p><br>


                <h3 class="fs-5">Badminton Team (Female) Practice Sessions:</h3>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">Venue: Badminton Court</p>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">Day: Wednesday</p>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">Time: 10:30- 12:30</p>



                <h3 class="fs-5">Cricket Team (Female) Practice Sessions:</h3>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">Venue: Northern University Ground</p>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">Day: Thursday</p>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">Time: 11:30- 01:00</p><br>


                <h3 class="fs-5">Football Team (Female) Practice Sessions:</h3>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">Venue: Northern University Ground</p>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">Day: Thursday</p>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">Time: 01:30- 03:00</p><br>


                <h3 class="fs-5">Badminton Team (Male) Practice Sessions:</h3>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">Venue: Badminton Court</p>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">Day: Friday</p>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">Time: 10:00 – 11:00</p><br>


                <h3 class="fs-5">Volleyball Team (Male) Practice Sessions:</h3>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">Venue: Volleyball Court</p>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">Day: Monday</p>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6;">Time: 01:00- 02:30</p><br>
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