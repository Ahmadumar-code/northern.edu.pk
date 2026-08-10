<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
<meta charset="UTF-8">
<meta name="language" content="English">
<meta name="description" content="The library at Northern University is a quiet and comfortable place for students, faculty, and staff to study, read, and do research. It has a large collection of books, journals, and digital resources to support learning in all subjects.">
<meta name="keywords" content="With a peaceful environment and helpful staff, the library is open throughout the day to make sure everyone has enough time to use the facilities.">
<title>Library | Northern University</title>

<meta property="og:title" content="Examination | Northern University">
<meta property="og:description" content="Check exam policies, schedules, and resources for students at Northern University.">
<meta property="og:image" content="https://www.northern.edu.pk/assets/img/about/Whitelogo.png">
<!-- <meta property="og:image" content="https://www.northern.edu.pk/assets/images/exam-og.jpg">
<meta property="og:url" content="https://www.northern.edu.pk/examination"> -->
<meta property="og:type" content="website">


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
        width:100% !important;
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
            <h1 class="main-head blue fs-1">Library</h1>
          </div>
        </div>
      </div>


      <div class="tab-pane fade show active" role="tabpanel">
        <div class="row" id="basr-row">
          <div class="col-lg-7 mt-1">


            <div class="image-container" id="basr-img-cont">
              <img src="assets1/images/LibraryFinal.jpeg" alt="Library at Northern University - Conducting and managing academic assessments">
            </div>
          </div>

          <div class="col-lg-4 mt-4">
            <div class="card cards">
              <div class="card-body cards-body">
                <div class="info-table">
                  <ul>
                    <li class="list-group-item" data-target="intro">Introduction</li>
                    <!-- <li class="list-group-item" data-target="Contact">Contact Us</li> -->
                
                    <li class="list-group-item" data-target="apply-degree">Facilities</li>
                    <li class="list-group-item" data-target="apply-transcript">Location</li>
                    <!-- <li class="list-group-item" data-target="rules">Rules</li> -->
                
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="container">
        <div id="intro-content" class="container">
          <div id="intro" class="content col-lg-11">

            <h2 class="blue main-head fs-2">Description</h2>

            <p class="desc">The library at Northern University is a quiet and comfortable place for students, faculty, and staff to study, read, and do research. It has a large collection of books, journals, and digital resources to support learning in all subjects.
                </p>

                <p class="desc">With a peaceful environment and helpful staff, the library is open throughout the day to make sure everyone has enough time to use the facilities. Computers and internet access are also available to help with assignments and research.
                </p> 
                
                <p class="desc">Whether you want to prepare for exams, complete your projects, or enjoy reading, the Northern University library is the perfect place for learning and growth.
                </p>

               
            
          </div>
        </div>



        <div id="apply-degree-content" class="container hidden">
          <div id="apply-degree" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12 text-start">
                <h2 class="blue main-head">
                Facilities
                </h2>
                <br>

                <ul id="carreer">
                  <li>
                    <p class="desc">The library has over 16,000 books, covering all major subjects to support students at every academic level.
                    </p>
                  </li>
                  <li>
                    <p class="desc">There is internet access inside the library, allowing students to browse, study, and do research online with ease.
 
                    </p>
                  </li>

                  <li>
                    <p class="desc">The library provides study materials for BS, MPhil, and PhD students, making it useful for both basic and advanced academic needs.

 
                    </p>
                  </li>
                  <li>
                    <p class="desc">Students can access a wide range of research articles and academic journals to help with assignments and theses.
 
                    </p>
                  </li>

                  <li>
                    <p class="desc">The library remains open after regular university hours, so students can continue their study or research in a calm and quiet space.

 
                    </p>
                  </li>
                  <li>
                    <p class="desc">The environment is peaceful and quiet, making it perfect for reading, exam preparation, or focused academic work.
                    </p>
                  </li>
            
                  <li>
                    <p class="desc">The library offers comfortable seating and clean study areas, suitable for both group discussions and individual study.

                    </p>
                  </li>
                 
                  
                </ul>
              </div>
            </div>
          </div>
        </div>


        <div id="rules-content" class="container hidden">
          <div id="rules" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12 text-start">
                <h2 class="blue main-head">
                Hostel Rules and Regulations
                </h2>
                <br>

                <ul id="carreer">
                  <li>
                    <p class="desc">Maintain silence during designated quiet hours (08:00 pm to 06:00 am).
                    </p>
                  </li>
                  <li>
                    <p class="desc">Random visits to the rooms to ensure discipline.
 
                    </p>
                  </li>

                  <li>
                    <p class="desc">No weapons are allowed in the premises of the university.

 
                    </p>
                  </li>
                  <li>
                    <p class="desc">The Harassment Committee is responsible for dealing complaints of harassment and
maintaining a safe, respectful environment; students are required to report such
incidents to this committee.
 
                    </p>
                  </li>

                 
           

                  <li>
                    <p class="desc">The Anti-Drug and Tobacco Committee promotes awareness and enforces rules to
prevent drug and tobacco use among students; if any student encourages others to use
such substances, the matter must be reported to the committee.

 
                    </p>
                  </li>
                  <li>
                    <p class="desc"> Check-in and check-out at the hostel are permitted only between 6:00 AM and 8:00
                    PM. 
                    </p>
                  </li>
                  <li>
                    <p class="desc"> Inform the warden before departing for home during vacations.

                    </p>
                  </li>
                  <li>
                    <p class="desc"> Keep rooms, common areas, and washrooms clean.

                    </p>
                  </li>
                  <li>
                    <p class="desc"> Smoking and drugs are strictly prohibited.

                    </p>
                  </li>
                  <li>
                    <p class="desc"> Heaters and gas cylinders are strictly prohibited inside the rooms.

                    </p>
                  </li>
                  <li>
                    <p class="desc"> Avoid disturbing roommates by playing loud music or keeping lights on late at night.

                    </p>
                  </li>
                  <li>
                    <p class="desc"> Follow the instructions of the warden and hostel authorities at all times.

                    </p>
                  </li>
                  <li>
                    <p class="desc"> Visitors are allowed only during permitted hours from Monday to Sunday (10:00 am
                    to 06:00 pm) and must be registered.

                    </p>
                  </li>
                  <li>
                    <p class="desc"> Avoid damaging hostel furniture, electrical appliances, and other property.

                    </p>
                  </li>
                  <li>
                    <p class="desc"> Any form of bullying or violence is strictly prohibited.
                    </p>
                  </li>
                  <li>
                    <p class="desc"> The hostel warden can place any student in any room based on sociocultural,
linguistic, and other factors. This ensures a multicultural environment for students
from diverse backgrounds to interact and learn.

                    </p>
                  </li>
                  <li>
                    <p class="desc"> Avoid discussions on religious sects and politics.

                    </p>
                  </li>
                  <li>
                    <p class="desc"> In case of any violation of the above-mentioned rule(s), a fine will be imposed based
                    on the severity and nature of the offence.

                    </p>
                  </li>
                 
                  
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
                  Location
                </h2>
                <br>

                <p class="desc">The library is centrally located within the Northern University campus, 
                    making it easy to reach from all academic departments, classrooms, and administrative offices. 
                    Its convenient location helps students and faculty save time and easily access study
                     materials whenever needed.
</p>

                
              </div>
            </div>
          </div>
        </div>

        <div id="Contact-content" class="container hidden">
          <div id="Contact" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12 text-start">
                <h2 class="blue main-head">
                  Contact Us
                </h2>
                <br>

              
                 
                    <p class="desc">For admissions, availability, or any further information, please get in touch with our Hostel Administration Office:<br><br>

                       <!-- <strong>WhatsApp:</strong> <a href="https://wa.me/923330100967" target="_blank">+92 333 0100967</a><br>
                       <strong>Mobile: </strong><a href="tel:+923330100967">+92 333 0100967</a><br>
                       <strong>Email: </strong><a href="mailto:controller.exams@northern.edu.pk">controller.exams@northern.edu.pk</a> -->


                       <p><br>

                       <p class="desc"><strong>Warden:</strong></p>
                       <p class="desc"><strong>Saeed ur Rehman</strong></p>
  <strong><i class="fab fa-whatsapp" style="color:#3e4095;"></i> </strong>
  <a href="https://wa.me/923139949964" target="_blank" >+92 313 9949964</a>
</p>
<p>
  <strong><i class="fas fa-envelope" style="color:#3e4095;"></i> </strong>
  <a href="mailto:Saeed.rehman@northern.edu.pk" >Saeed.rehman@northern.edu.pk</a>
</p><br>
<p class="desc"><strong>Assistant Warden:</strong></p>
                       <p class="desc"><strong>Omaima Khan</strong></p>
  <strong><i class="fab fa-whatsapp" style="color:#3e4095;"></i> </strong>
  <a href="https://wa.me/923330103901" target="_blank" >+92 333 0103901</a>
</p>
<p>
  <strong><i class="fas fa-envelope" style="color:#3e4095;"></i> </strong>
  <a href="mailto:omaima@northern.edu.pk" >omaima@northern.edu.pk</a>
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