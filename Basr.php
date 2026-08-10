<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="robots" content="index, follow">
<meta name="language" content="English">

<meta name="description" content="Explore the Advanced Studies and Research (AS&R) at Northern University, guiding academic and research excellence.">
<meta name="keywords" content="AS&R, Research, Advanced Studies, Northern University, Academic Committee, Postgraduate Research">
<title>Advanced Studies and Research (AS&R) | Northern University</title>

<meta property="og:site_name" content="Northern University">
<meta property="og:type" content="website">
<meta property="og:title" content="Advanced Studies and Research | Northern University">
<meta property="og:description" content="Northern University's AS&R oversees and promotes high-quality academic and research activities.">
<meta property="og:image" content="https://www.northern.edu.pk/assets/img/all-img/logo.webp">
<!-- <meta property="og:url" content="https://www.northern.edu.pk/AS&R"> -->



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

      #AS&R-img-cont {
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
        margin-left: 43px !important;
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
        width:  100% !important;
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

    @media (max-width:  100%) {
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

    h1, h2 {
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
    <!--<div class="container">
      <div class="row">
        <div class="col-lg-10 offset-lg-1">
          <div class="section-heading maain-heading">
            <h3 class="main-head">Leadership and Key Members of AS&R Office</h3>

            <div class="container p-4 rounded-3 shadow h-100" id="eng-container">
              <p class="desc">Meet Dr. Khurram Javid, Director, and Mr. Fiaz Ur Rehman, Assistant Director, of the office
                of Advanced Studies and Research (AS&R) at Northern University, Nowshera, Pakistan. As key stakeholders
                in
                promoting academic excellence, they play a pivotal role in fostering a culture of quality research
                across
                the university. Their portfolio encompasses a range of critical functions, including ensuring research
                integrity, formatting and plagiarism checks, conducting AS&R meetings, and providing expert support to
                departments in their research endeavours. Under their leadership, the AS&R continues to drive
                innovation,
                scholarship, and intellectual growth within the Northern University community.</p>
            </div>


          </div>
        </div>-->
      </div> 

      <div class="section best-deal" style="margin-top: 0px;">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="section-heading" style="text-align: center; margin-top:170px; margin-bottom:20px;">
            <h1 class="main-head fs-1 blue"> Advanced Studies and Research (AS&R)</h1>
          </div>
        </div>
      </div>


      <div class="tab-pane fade show active" role="tabpanel">
        <div class="row dflex justify-content-center"  id="AS&R-row">
          <div class="col-lg-7 mt-1">


            <div class="image-container" id="AS&R-img-cont">
              <img src="assets1/images/BSAR.webp" alt="Advanced Studies and Research at Northern University - Academic planning and research supervision body">
            </div>
          </div>

          <div class="col-lg-4 mt-4">
            <div class="card cards">
              <div class="card-body cards-body">
                <div class="info-table">
                  <ul>
                    <li class="list-group-item" data-target="intro">Introduction</li>
                    <li class="list-group-item" data-target="leadership">Leadership and Key Members</li>
                    <li class="list-group-item" data-target="qec-flow-chart">Mission</li>
                    <li class="list-group-item" data-target="qec-functions">Vision</li>
                    <li class="list-group-item" data-target="function">Functions of AS&R</li>
                    <li class="list-group-item" data-target="qec-events">Members of AS&R</li>
                    <li class="list-group-item" data-target="rules">Rules and procedures</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>


        </div>
      </div>

      <div class="container" style="margin-bottom:200px">
        <div id="intro-content" class="container">
          <div id="intro" class="content col-lg-11">

            <h2 class="blue main-head fs-1">Introduction </h2>
            <p class="desc">
              The Advanced Studies and Research (AS&R) at Northern University serves a pivotal role in
              advancing the institution’s academic and research objectives. Established to enhance the quality and
              rigour of graduate education, AS&R is responsible for overseeing advanced studies, including the
              formulation and approval of curricula for master's and doctoral programs.
            </p>
            <p class="desc">This office functions as a crucial governance body, ensuring that research activities align
              with both institutional standards and the ethical guidelines established by the Higher Education
              Commission (HEC) of Pakistan. AS&R is tasked with evaluating research proposals, facilitating funding
              opportunities, and monitoring the progress and outcomes of research projects to maintain a high standard
              of academic excellence.</p>

            <p class="desc">Furthermore, AS&R fosters an environment conducive to interdisciplinary collaboration,
              encouraging partnerships that enrich the academic community and enhance the relevance of research
              initiatives. By organising workshops and training sessions, the office aims to equip faculty and students
              with the necessary skills and knowledge to excel in their research endeavours.</p>

            <p class="desc">In essence, the AS&R plays a significant role in shaping the research landscape of Northern
              University, promoting a culture of inquiry, innovation, and academic integrity that aligns with national
              and global educational standards.</p>

              

          </div>
        </div>
      </div>

        <div id="leadership-content" class="container-fluid hidden" style="margin-bottom:200px">
          <div id="leadership" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12 text-start">
                <h2 class="blue main-head">
                  Leadership and Key Members
                </h2>
                <span></span>

                <p class="desc">Meet Dr. Khurram Javid, Director, and Mr. Fiaz Ur Rehman, Assistant Director, of the Advanced Studies and Research (AS&R) at Northern University, Nowshera, Pakistan. As key stakeholders
                in
                promoting academic excellence, they play a pivotal role in fostering a culture of quality research
                across
                the university. Their portfolio encompasses a range of critical functions, including ensuring research
                integrity, formatting and plagiarism checks, conducting AS&R meetings, and providing expert support to
                departments in their research endeavours. Under their leadership, the AS&R continues to drive
                innovation,
                scholarship, and intellectual growth within the Northern University community.
            </p>
            <br/>
                <p class="desc">
                  The comprehensive detail about the leadership and key members of the AS&R office, focusing on
                  Dr Khurram Javid (Director-AS&R) and Mr Fiaz ur Rehman (Assistant Director-AS&R).
                </p><br>

                <h3 class="mb-3 blue fs-4"><strong>1. Dr. Khurram Javid – Director, AS&R</strong></h3>

                <p><strong class="blue">Role & Responsibilities:</strong></p>
                <p class="desc">As the Director of AS&R, Dr. Khurram Javid plays a crucial leadership role in guiding
                  the office's direction and policies. His responsibilities include overseeing research initiatives,
                  promoting advanced studies, and fostering a productive academic environment. He is responsible for
                  formulating strategies to enhance the institution's research and postgraduate education quality. Dr.
                  Javid collaborates with faculty, students, and research scholars to develop research agendas, monitor
                  progress, and ensure that research complies with academic and ethical standards. He leads the
                  development of new academic programs, reviews research proposals, and evaluates the effectiveness of
                  ongoing projects. As the Director, he serves as a liaison between the Advanced Studies and
                  Research and other academic or administrative bodies within the institution, ensuring smooth
                  communication and alignment with institutional goals.</p><br>


                <p><strong class="blue">Academic & Professional Background: </strong></p>
                <p class="desc">Dr. Khurram Javid is highly qualified and expert in his field, likely in a specialized
                  area of research. His experience spans both teaching and research, making him well-equipped to lead
                  AS&R in shaping academic policies and research strategies. He may also have a background in publishing
                  research, mentoring research students, and contributing to national or international academic
                  collaborations.</p><br>


                <p><strong class="blue">Key Skills:</strong></p>

                <ul id="carreer">
                  <li>
                    <p class="desc">Strong leadership and organizational abilities</p>
                  </li>

                  <li>
                    <p class="desc">Expertise in research management and academic administration</p>
                  </li>

                  <li>
                    <p class="desc">Deep knowledge of higher education policies and trends in research</p>
                  </li>

                  <li>
                    <p class="desc">Effective communication and stakeholder management skills</p>
                  </li>
                </ul>

                <br><br>



                <h3 class="mb-3 blue fs-4"><strong>2. Mr. Fiaz ur Rehman – Assistant Director, AS&R</strong></h3>

                <p><strong class="blue">Role & Responsibilities: </strong></p>
                <p class="desc">As Assistant Director, Mr. Fiaz ur Rehman plays a vital supporting role to the Director,
                  focusing on the day-to-day operations and administration of the AS&R office. His duties include
                  assisting in the preparation of research proposals, conducting evaluations of academic programs, and
                  supporting the development of research strategies and policies. Mr. Rehman ensures the smooth
                  operation of academic and administrative processes related to research and postgraduate studies. He
                  may be involved in organizing meetings, workshops, and conferences that promote advanced studies. He
                  manages communication between the office and various stakeholders, including faculty members,
                  researchers, and students. His role also involves assisting with the review and approval of research
                  projects, maintaining records of academic programs, and ensuring that the institution meets regulatory
                  and accreditation requirements.</p><br>


                <p><strong class="blue">Academic & Professional Background: </strong></p>
                <p class="desc">Mr. Fiaz ur Rehman likely has a background in research administration, project
                  management, or a related academic field, giving him the skills required to perform his role
                  effectively. His professional experience may include supporting research initiatives, managing
                  academic affairs, or coordinating between different departments within the institution.</p><br>


                <p><strong class="blue">Key Skills:</strong></p>

                <ul id="carreer">
                  <li>
                    <p class="desc">Administrative proficiency, including scheduling, document management, and reporting
                    </p>
                  </li>

                  <li>
                    <p class="desc">Organizational skills in managing multiple tasks related to research and academic
                      programs</p>
                  </li>

                  <li>
                    <p class="desc">Knowledge of research funding processes and grants management</p>
                  </li>

                  <li>
                    <p class="desc">Strong communication and interpersonal skills for interacting with faculty and
                      students</p>
                  </li>
                </ul>
                <br><br>


                <h3 class="mb-3 blue fs-4"><strong>3. Overall Leadership Team</strong></h3>

                <!-- <p><strong class="blue">Role & Responsibilities: </strong></p> -->
                <p class="desc">The leadership team at AS&R, led by Dr. Khurram Javid and supported by Mr. Fiaz ur
                  Rehman, works collaboratively to foster a conducive environment for advanced research and academic
                  development. Their combined efforts ensure that the institution maintains high academic standards,
                  encourages innovation, and upholds ethical research practices.</p><br>


                <p><strong class="blue">Key Responsibilities of the Team:</strong></p>

                <ul id="carreer">
                  <li>
                    <p class="desc">Developing and reviewing policies related to research, postgraduate studies, and
                      academic integrity
                    </p>
                  </li>

                  <li>
                    <p class="desc">Ensuring that research funding, grants, and resources are allocated efficiently and
                      in alignment with institutional goals</p>
                  </li>

                  <li>
                    <p class="desc">Monitoring and assessing the progress of research projects, academic programs, and
                      the overall research output of the institution</p>
                  </li>

                  <li>
                    <p class="desc">Engaging with faculty, students, and external stakeholders to encourage
                      collaborations, both nationally and internationally</p>
                  </li>

                  <li>
                    <p class="desc">Organizing workshops, seminars, and conferences to enhance the institution’s
                      research
                      profile</p>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>


        <div id="qec-flow-chart-content" class="container-fluid hidden" style="margin-bottom:200px">
          <div id="qec-flow-chart" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12 text-start">
                <h2 class="blue main-head">
                  Mission
                </h2><br>
                <p class="desc">
                  The mission of the AS&R typically focuses on fostering a vibrant research culture and promoting
                  advanced studies. This may include:
                  <br>

                <ul id="carreer">
                  <li>
                    <p class="desc">Supporting innovative research and advanced studies that contribute to knowledge
                      creation and
                      dissemination.</p>
                  </li>

                  <li>
                    <p class="desc">Ensuring high standards in academic programs and research training.</p>
                  </li>

                  <li>
                    <p class="desc">Upholding ethical standards and integrity in all research activities.</p>
                  </li>

                  <li>
                    <p class="desc">Encouraging interdisciplinary collaboration and partnerships to enhance research
                      impact.</p>
                  </li>

                  <li>
                    <p class="desc">To promote high-quality research and advanced studies that meet national and
                      international
                      standards.</p>
                  </li>

                  <li>
                    <p class="desc">To provide a platform for faculty and students to engage in meaningful research
                      activities.</p>
                  </li>

                  <li>
                    <p class="desc">To ensure adherence to ethical guidelines and integrity in research practices.</p>
                  </li>
                </ul>
                </p>
              </div>
            </div>
          </div>
        </div>


        <div id="qec-functions-content" class="container hidden" style="margin-bottom:200px">
          <div id="qec-functions" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12 text-start">
                <h2 class="blue main-head">
                  Vision
                </h2>
                <br>
                <p class="desc">
                  The Vision of the AS&R often reflects its aspirations for the future, such as:
                </p>

                <ul id="carreer">
                  <li>
                    <p class="desc">Positioning the institution as a leader in research and advanced studies on a
                      national
                      and international scale.</p>
                  </li>

                  <li>
                    <p class="desc">Fostering research that addresses societal challenges and contributes to community
                      development.</p>
                  </li>

                  <li>
                    <p class="desc">Cultivating an environment of innovation, creativity, and academic excellence that
                      attracts top
                      talent.</p>
                  </li>

                  <li>
                    <p class="desc">To be a leading institution in research and higher education, recognized for its
                      contributions to knowledge and innovation.</p>
                  </li>

                  <li>
                    <p class="desc">To engage with societal issues through research that benefits the community and
                      informs
                      policy.</p>
                  </li>

                  <li>
                    <p class="desc">To foster collaborations and partnerships that enhance the university’s global
                      presence and research impact.</p>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>

        <div id="function-content" class="container hidden" style="margin-bottom:200px">
          <div id="function" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12 text-start">
                <h2 class="blue main-head">
                  Responsibilities and Functions of AS&R
                </h2>
                <br>
                <p class="desc">
                  The Advanced Studies and Research (AS&R) at the Northern University, Nowshera since its
                  establishment has been dealing with <br> monitoring all the research activities and enlightening the
                  standard of Advanced Studies and Research (ASR) at the university and performing functions such as:
                </p>

                <ul id="carreer">
                  <li>
                    <p class="desc">The Director will serve as the AS&R secretary. In this role, he or she will draft
                      and
                      distribute the Advanced Studies and Research agenda and minutes.</p>
                  </li>

                  <li>
                    <p class="desc">It offers ample opportunities to departments, graduates, and undergraduate students
                      interested in undertaking research.</p>
                  </li>

                  <li>
                    <p class="desc">Advise an authority on all matters connected with promoting advanced studies and
                      research publication in the University.</p>
                  </li>

                  <li>
                    <p class="desc">Consider and report to an authority about a research degree from the University.</p>
                  </li>

                  <li>
                    <p class="desc">Propose regulations regarding the award of a research degree.</p>
                  </li>

                  <li>
                    <p class="desc">Appoint supervisors for a postgraduate research student and approve the title and
                      synopsis of a thesis or dissertation.</p>
                  </li>

                  <li>
                    <p class="desc">Recommend panels of names of examiners for evaluation of a research examination and
                      perform such other functions as may be prescribed by the statutes.
                    </p>
                  </li>

                  <li>
                    <p class="desc">To assist all postgraduate students with their approval of supervisory committees,
                      approval of synopsis, approval, and organisation of thesis viva voce.</p>
                  </li>

                  <li>
                    <p class="desc">To ensure authenticity, transparency, competitiveness, and the timely completion of
                      all degree programs within the allotted time.</p>
                  </li>

                  <li>
                    <p class="desc">Reviewing and approving curricula for advanced degree programs, ensuring they align
                      with academic standards and market needs.</p>
                  </li>

                  <li>
                    <p class="desc">Evaluating and approving research proposals, ensuring compliance with ethical
                      standards and institutional policies.</p>
                  </li>

                  <li>
                    <p class="desc">Tracking the progress of ongoing research projects and academic programs, providing
                      feedback and support as needed.</p>
                  </li>

                  <li>
                    <p class="desc">Establishing and maintaining standards for research output and academic excellence.
                    </p>
                  </li>

                  <li>
                    <p class="desc">Identifying and allocating funding for research initiatives, including grants for
                      faculty and student research.</p>
                  </li>

                  <li>
                    <p class="desc">Promoting collaboration across departments and faculties to enhance research
                      initiatives and interdisciplinary studies.</p>
                  </li>

                  <li>
                    <p class="desc">Organising workshops, seminars, and training programs to enhance research skills
                      among
                      faculty and students.</p>
                  </li>

                  <li>
                    <p class="desc">Formulating policies related to research ethics, intellectual property, and
                      publication practices.</p>
                  </li>

                  <li>
                    <p class="desc">Encouraging community involvement and partnerships that enhance research relevance
                      and
                      application.</p>
                  </li>

                  <li>
                    <p class="desc">Preparing reports on research activities, outcomes, and impact for university
                      leadership and external stakeholders.</p>
                  </li>
                </ul>

              </div>
            </div>
          </div>
        </div>



        <div id="qec-events-content" class="container hidden" style="margin-bottom:200px">
          <div id="qec-events" class="content col-lg-11">
            <h2 class="blue main-head">
              Members of AS&R
            </h2><br>
            <table class="AS&R-member-table">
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
                  <td>Dr. Mohsin Raza</td>
                  <td> Rector</td>
                </tr>
                <tr>
                  <td>2</td>
                  <td>Dr. Shoaib Munawar</td>
                  <td>Member (Dean FEIT)</td>
                </tr>
                <tr>
                  <td>3</td>
                  <td>Dr.  Muhammad Naeemullah</td>
                  <td>Member (Dean FASS)</td>
                </tr>
                <tr>
                  <td>4</td>
                  <td>Dr. Mohsin Raza</td>
                  <td>Member (Dean FAS / Dean FS)
                  </td>
                </tr>
                <tr>
                  <td>5</td>
                  <td>Dr. Khurram Javid</td>
                  <td>Member (Secretary)</td>
                </tr>
                <tr>
                  <td>6</td>
                  <td>Dr. Syed Tahir Ali Shah</td>
                  <td>Member (Registrar)</td>
                </tr>
                <tr>
                  <td>7</td>
                  <td>Mr. Mubashir Ahmed</td>
                  <td>Director (QEC)</td>
                </tr>
                <!-- <tr>
                  <td>8</td>
                  <td>Dr. Munir Ahmed</td>
                  <td>Nominee (BOG)</td>
                </tr> -->
                <tr>
                  <td>9</td>
                  <td>Dr. Pervaiz Ahsan Khan</td>
                  <td>Nominee (BOG)</td>
                </tr>
                <tr>
                  <td>10</td>
                  <td>Dr. Muhammad Nasir</td>
                  <td>Nominee (BOG)</td>
                </tr>
                <tr>
                  <td>11</td>
                  <td>Dr. Muhammad Naeemullah</td>
                  <td>Nominee (BOG Assoc-Prof FASS)</td>
                </tr>
                <tr>
                  <td>12</td>
                  <td>Prof. Dr. Jamil Sawar</td>
                  <td>Member (BOT)</td>
                </tr>
                <tr>
                  <td>13</td>
                  <td>Mr. Taha Jamil Sawar</td>
                  <td>Nominee/Rector</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>



        <div id="rules-content" class="container" style="display: none;margin-bottom:200px">
          <div id="rules" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12" style="text-align: left;">
                <h2 class="blue main-head ">
                  Rules and procedures for AS&R-Meetings
                </h2>
                <br>
                <p class="desc">
                  The rules and procedures for meetings of the Advanced Studies and Research (AS&R) according
                  to the Higher Education Commission (HEC) of Pakistan at Northern University typically include several
                  key elements to ensure effective governance and oversight. Here’s an outline based on standard
                  practices that HEC promotes:
                </p>

                <ul id="carreer">
                  <li>
                    <p class="desc">AS&R should meet at least once every semester or as required to address ongoing
                      research and academic matters.</p>
                  </li>

                  <li>
                    <p class="desc">The agenda must be prepared by the chairperson and distributed to members in
                      advance,
                      typically at least one week before the meeting.</p>
                  </li>
                  <li>
                    <p class="desc">Members can suggest additional items to be included in the agenda before its
                      finalization.</p>
                  </li>
                  <li>
                    <p class="desc">A specific number of members must be present for the meeting to be valid, usually
                      defined as a simple majority.</p>
                  </li>
                  <li>
                    <p class="desc">The chairperson leads the meeting, facilitating discussions and ensuring all members
                      have an opportunity to contribute.</p>
                  </li>
                  <li>
                    <p class="desc">Accurate minutes must be recorded, detailing discussions, decisions, and any action
                      items assigned.</p>
                  </li>
                  <li>
                    <p class="desc">Decisions may be made by consensus or through a formal vote, depending on the nature
                      of the issue.
                    </p>
                  </li>
                  <li>
                    <p class="desc">Voting outcomes and decisions must be documented in the minutes.</p>
                  </li>
                  <li>
                    <p class="desc">Members are expected to maintain confidentiality regarding discussions that involve
                      sensitive information or proprietary research.</p>
                  </li>
                  <li>
                    <p class="desc">At the end of each meeting, specific responsibilities for action items should be
                      assigned to members to ensure follow-up.</p>
                  </li>
                  <li>
                    <p class="desc">The office's effectiveness and adherence to its mission and responsibilities may be
                      reviewed periodically to enhance governance practices.</p>
                  </li>
                  <li>
                    <p class="desc">AS&R is often required to submit regular reports to the university's administration
                      and HEC regarding its activities, decisions, and research oversight.</p>
                  </li>
                  <li>
                    <p class="desc">The record of proceedings of meetings of the AS&R will be maintained by the
                      Secretary
                      and confirmed by the Rector/Chairperson. The proceedings after authentication by the Rector will
                      be
                      circulated among the members. An advance copy of a paragraph of the proceedings may, with the
                      permission of the Rector, be issued for necessary action.
                    </p>
                  </li>
                  <li>
                    <p class="desc">The AS&R is authorised for a change of supervisor.</p>
                  </li>
                  <li>
                    <p class="desc">The approval of subjects for research and appointment of supervisors in the case of
                      MS
                      examination will be accorded by the Chairperson on behalf of the AS&R on the recommendations of
                      the
                      office of Studies concerned.</p>
                  </li>
                  <li>
                    <p class="desc">The approval of the research proposal and appointment of supervisor/s in the case of
                      PhD examination will be accorded by the AS&R when the candidate has satisfied the members of AS&R
                      through the presentation.</p>
                  </li>
                  <li>
                    <p class="desc">A previous decision of the AS&R shall not ordinarily be reconsidered within one year
                      of the date of the decision in a subsequent meeting of the AS&R unless the Vice-Chancellor/Rector
                      recommends
                      so.</p>
                  </li>
                  <li>
                    <p class="desc">The rules may be added to, changed, or modified from time to time at the discretion
                      of
                      the AS&R.</p>
                  </li>
                </ul>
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