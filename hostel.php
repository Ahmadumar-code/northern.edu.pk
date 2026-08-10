<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="UTF-8">
  <meta name="language" content="English">
  <meta name="description" content="Explore Northern University’s on-campus hostel facilities offering safe, comfortable, and well-equipped accommodation for students.">
  <meta name="keywords" content="Northern University Hostel, NU Accommodation, Student Hostel, Boys Hostel, Girls Hostel, On-Campus Living, Nowshera University Housing">

  <title>Hostel | Northern University</title>

  <meta property="og:title" content="Examination | Northern University">
  <meta property="og:description"
    content="Check exam policies, schedules, and resources for students at Northern University.">
  <meta property="og:image" content="https://www.northern.edu.pk/assets/img/about/Whitelogo.webp">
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
  <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
  <link rel="stylesheet" href="assets/css/owl.theme.default.min.css">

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
      bottom: 20px;
      border-radius: 50%;
      padding: 10px;
      z-index: 1000;
      transition: transform 0.3s ease, background-color 0.3s ease;
      animation: float 3s ease-in-out infinite;
    }

    .whatsapp-icon img {
      width: 60px;
      height: auto;
      transition: transform 0.3s ease;
    }

    .whatsapp-icon:hover {
      transform: scale(1.2);
    }

    .whatsapp-icon:hover img {
      transform: scale(1.2);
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
        font-size: 14px !important;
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
      padding-left: 0;
      font-size: 18px;
    }

    .tree li {
      display: inline-block;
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
      text-decoration: none;
      font-family: arial, verdana, tahoma;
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
    }

    .image-button a {
      display: block;
      text-decoration: none;
      position: relative;
    }

    .image-button a:hover::after {
      content: 'Download Form.pdf';
      position: absolute;
      bottom: -20px;
      left: 50%;
      transform: translateX(-50%);
      background-color: rgba(0, 0, 0, 0.8);
      color: white;
      padding: 5px 10px;
      border-radius: 5px;
      font-size: 12px;
      white-space: nowrap;
    }

    .white-icon {
      color: white;
    }

    .info-table li.active {
      background-color: #3e4095;
      color: white;
      border: none;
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

    .fix-margin {
      margin-top: -1px;
    }

    @media (max-width: 768px) {
      .image-container {
        position: relative;
        width: 100%;
        padding-bottom: 56.25%;
        overflow: hidden;
        margin-bottom: -30px !important;
      }

      .image-container img {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 100%;
        height: auto;
        transform: translate(-50%, -50%);
        object-fit: contain;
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
    }

    .preloader .loader {
      border: 6px solid #f3f3f3;
      border-top: 6px solid #3e4095;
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

    /* ===== SLIDER CSS ===== */
    /* ===== SLIDER CSS ===== */
    .hostel-slider {
      position: relative;
      width: 100%;
      /* Width 90% se 100% kardi */
      max-width: 1200px;
      /* Maximum width set kardi */
      margin: -20px auto 0 auto;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .hostel-slider .owl-stage-outer {
      border-radius: 8px;
    }

    .hostel-slider-item {
      width: 100%;
      height: 500px;
      display: block;
    }

    .hostel-slider-item img {
      width: 100%;
      height: 100%;
      display: block;
      object-fit: cover;
      /* Yeh ensure karega ke image poora cover kare */
      object-position: center;
    }

    /* Optional: Agar images aur badi karni hain to height bhi badhao */
    @media (min-width: 1200px) {
      .hostel-slider-item {
        height: 600px;
        /* Bade screens par height bhi badha di */
      }
    }

    /* Navigation Arrows - Hidden */
    .hostel-slider .owl-nav {
      display: none !important;
    }

    /* Dots Styling */
    .hostel-slider .owl-dots {
      text-align: center;
      margin-top: 20px;
      position: relative;
      z-index: 11;
    }

    .hostel-slider .owl-dot {
      display: inline-block;
      margin: 0 5px;
    }

    .hostel-slider .owl-dot button {
      background: #ccc !important;
      border: 2px solid #3e4095 !important;
      width: 12px;
      height: 12px;
      border-radius: 50%;
      padding: 0;
      transition: all 0.3s ease;
      cursor: pointer;
    }

    .hostel-slider .owl-dot.active button {
      background: #3e4095 !important;
      border-color: #3e4095 !important;
      transform: scale(1.3);
    }

    @media (max-width: 768px) {
      .hostel-slider-item {
        height: 300px;
      }

      .hostel-slider .owl-dots {
        margin-top: 15px;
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
            <h1 class="main-head blue fs-1">Hostel</h1>
          </div>
        </div>
      </div>

      <div class="tab-pane fade show active" role="tabpanel">
        <div class="row" id="basr-row">
          <div class="col-lg-7 mt-1">
            <div class="image-container" id="basr-img-cont">
              <img src="assets1/images/hoste111.jpeg"
                alt="Examination Department at Northern University - Conducting and managing academic assessments">
            </div>
          </div>

          <div class="col-lg-4 mt-4">
            <div class="card cards">
              <div class="card-body cards-body">
                <div class="info-table">
                  <ul>
                    <li class="list-group-item" data-target="intro">Introduction</li>
                    <li class="list-group-item" data-target="Contact">Contact Us</li>
                    <li class="list-group-item" data-target="hostel-activities">Hostel Activities</li>
                    <li class="list-group-item" data-target="apply-degree">Facilities</li>
                    <li class="list-group-item" data-target="apply-transcript">Location</li>
                    <li class="list-group-item" data-target="rules">Rules</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="container">
        <!-- Introduction Content -->
        <div id="intro-content" class="container">
          <div id="intro" class="content col-lg-11">
            <h2 class="blue main-head fs-2">Description</h2>
            <p class="desc">At Northern University, our hostel accommodation is thoughtfully designed to offer
              a peaceful, comfortable, and secure environment for male and female students, as well as male and female
              faculty members along with staff members. With separate hostels for male and female residents, we prioritise privacy and
              a sense of community. Whether you're pursuing your education or supporting university
              operations, our facilities ensure a home-like experience while keeping your daily needs in mind.</p>

            <p class="desc">Northern University hostel features spacious rooms with ample bed capacity,
              ensuring a restful stay for every resident. The entire facility is 100% powered by renewable
              solar energy, backed by UPS battery systems to guarantee uninterrupted power.</p>

            <p class="desc">We offer three fully equipped kitchens for self-cooking,
              along with a meal plan at a fixed cost for added convenience.
              High-speed internet is made possible through a dedicated 60-foot PTCL tower,
              providing reliable connectivity across the premises.</p>

            <p class="desc">To ensure safety and peace of mind, the hostel is under 24/7 CCTV monitoring,
              creating a secure environment where all residents can live and work comfortably.</p>
          </div>
        </div>

        <!-- Facilities Content -->
        <div id="apply-degree-content" class="container hidden">
          <div id="apply-degree" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12 text-start">
                <h2 class="blue main-head">Facilities</h2>
                <br>
                <ul id="carreer">
                  <li>
                    <p class="desc"><strong>Daily Meals:</strong> Fresh, hygienic food served regularly, with an optional meal plan at a fixed cost.</p>
                  </li>
                  <li>
                    <p class="desc"><strong>Internet Facility:</strong> Reliable Wi-Fi throughout the premises, powered by a dedicated 60-foot PTCL tower.</p>
                  </li>
                  <li>
                    <p class="desc"><strong>Self-Cooking Kitchens:</strong> Three fully functional kitchens available for residents who prefer to cook.</p>
                  </li>
                  <li>
                    <p class="desc"><strong>24/7 Water Facility:</strong> Geyser-equipped bathrooms for year-round comfort.</p>
                  </li>
                  <li>
                    <p class="desc"><strong>Spacious Rooms:</strong> Comfortable accommodation with ample bed capacity to suit various needs.</p>
                  </li>
                  <li>
                    <p class="desc"><strong>Dedicated Hostel Staff:</strong> Friendly and responsive staff to assist with your stay.</p>
                  </li>
                  <li>
                    <p class="desc"><strong>Secure Environment:</strong> Round-the-clock security and CCTV monitoring for your safety.</p>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>

        <!-- Rules Content -->
        <div id="rules-content" class="container">
          <div id="rules" class="content col-lg-11 hidden">
            <div class="row">
              <div class="col-sm-12 text-start">
                <h2 class="blue main-head">Hostel Rules and Regulations</h2>
                <p class="text-muted"><strong>Effective: September 30th, 2024</strong></p>
                <p class="desc"><em>The university reserves the right to modify the hostel rules as needed. Hostelites will be informed of any changes. These rules must be read in conjunction with all other university rules, including the student code of conduct and the disciplinary rules.</em></p>
                <br>

                <h4>Warden</h4>
                <ul>
                  <li>
                    <p class="desc">The Warden shall directly hold control of the hostel and administer the hostel affairs.</p>
                  </li>
                  <li>
                    <p class="desc">The Warden shall be provided with free accommodation in the hostel.</p>
                  </li>
                  <li>
                    <p class="desc">The Warden shall be responsible for maintaining discipline, law and order in the hostel and shall use his discretion and judgment in all cases requiring immediate attention and action.</p>
                  </li>
                  <li>
                    <p class="desc">All students of the hostel shall be under the direct supervision of the Warden. The Warden shall be responsible for the efficiency of the services of all hostel students.</p>
                  </li>
                  <li>
                    <p class="desc">The Warden shall be responsible for a proper account of the hostel dues.</p>
                  </li>
                  <li>
                    <p class="desc">The Warden shall also be responsible for sanitation in the hostel, including lawn and landscape maintenance.</p>
                  </li>
                  <li>
                    <p class="desc">The Warden shall organize social and cultural activities in the hostel through Hostel Committee Members selected from among the hostel students, with prior permission of the Pro-Rector.</p>
                  </li>
                  <li>
                    <p class="desc">The Warden shall be responsible to appoint / dismiss student wardens.</p>
                  </li>
                  <li>
                    <p class="desc">The hostel warden shall be responsible to allocate any student in any room based on sociocultural, linguistic, and other factors. This ensures a multicultural environment for students from diverse backgrounds to interact and learn.</p>
                  </li>
                </ul>

                <h4>Hostel Rules and Procedure</h4>

                <h5>Eligibility Criterion</h5>
                <ul>
                  <li>
                    <p class="desc">Only regular students enrolled in BS programs offered at Northern University are eligible for admission in the hostel. Students enrolled in MPhil and / or PhD programs offered at the university are not eligible for the hostel facility. However, under exceptional cases, students enrolled in MPhil and / or PhD programs may be permitted to stay in the hostel after due permission from Hostel Warden & Deputy Registrar - Administration.</p>
                  </li>
                  <li>
                    <p class="desc">The student taking admission in the hostel shall submit an application in NORTHERN UNIVERSITY Deputy Registrar - Administration Office prior to admissions. Applications with incomplete/incorrect information will not be considered.</p>
                  </li>
                </ul>

                <h5>Discipline</h5>
                <ul>
                  <li>
                    <p style="text-align:left" class="desc">No weapons are allowed in the premises of the University (including hostel).</p>
                  </li>
                  <li>
                    <p class="desc">As per Northern University AD&T Policy, no drugs, smoking, vaping or alcohol is allowed in the premises of the University (including hostel).</p>
                    <ul>
                      <li>
                        <p class="desc">• Heavy fines are imposed on violators as per Northern University AD&T Policy.</p>
                      </li>
                      <li>
                        <p class="desc">• NU AD&T Policy is available on the Northern University website.</p>
                      </li>
                      <li>
                        <p class="desc">• Any AD&T Cases should be directly reported to AD&T Committee.</p>
                      </li>
                    </ul>
                  </li>
                  <li>
                    <p class="desc">As per Northern University Harassment Policy, harassment is strictly monitored, and the policy is followed in true letter & spirit.</p>
                    <ul>
                      <li>
                        <p class="desc">• NU Harassment Policy is available on the Northern University website.</p>
                      </li>
                      <li>
                        <p class="desc">• Any harassment concern / complaint should be directly reported to Harassment Committee.</p>
                      </li>
                    </ul>
                  </li>
                  <li>
                    <p class="desc">No Heaters or gas cylinders are allowed in the premises of the Northern University Hostel Rooms.</p>
                    <ul>
                      <li>
                        <p class="desc">• Heavy fines are imposed on violators as per discretion of Hostel Warden.</p>
                      </li>
                    </ul>
                  </li>
                  <li>
                    <p class="desc">Cleanliness must be observed at all times in the Northern University Hostel Rooms, Common Areas & Washrooms.</p>
                  </li>
                  <li>
                    <p class="desc">Quiet hours must be observed by hostel occupants by avoiding disturbing other hostel occupants during them.</p>
                    <ul>
                      <li>
                        <p class="desc">• Disturbance includes playing loud music or keeping lights during quiet hours.</p>
                      </li>
                    </ul>
                  </li>
                  <li>
                    <p class="desc">Hostel furniture, electrical appliances and / or other items must be maintained and not damaged.</p>
                    <ul>
                      <li>
                        <p class="desc">• Heavy fines are imposed on violators as per discretion of Hostel Warden.</p>
                      </li>
                      <li>
                        <p class="desc">• Plugging in high voltage items including but not limited to iron(s), heater(s), AC(s), fridge(s), freezer(s) is strictly prohibited.</p>
                      </li>
                    </ul>
                  </li>
                  <li>
                    <p class="desc">Northern University is not responsible for any incidents that may occur with the hostel occupant(s) outside Northern University premises.</p>
                  </li>
                  <li>
                    <p class="desc">Hostel occupant(s) must not engage in any bullying, violence, discussion on religion and / or discussion on politics.</p>
                  </li>
                </ul>

                <h5>Timing</h5>
                <ul>
                  <li>
                    <p class="desc">Arrival & departure at Northern University Hostel is permitted only between 6:00 AM to 8:00 PM.</p>
                    <ul>
                      <li>
                        <p class="desc">• Hostel occupant must inform Hostel Warden if intending to depart for more than 1 day (including vacations and / or breaks).</p>
                      </li>
                    </ul>
                  </li>
                  <li>
                    <p class="desc">Designated quiet hours are between 08:00 PM to 06:00 AM.</p>
                    <ul>
                      <li>
                        <p class="desc">• Discipline for quiet hours are notified above.</p>
                      </li>
                    </ul>
                  </li>
                  <li>
                    <p class="desc">Visitors are only allowed during permitted arrival and departure hours from Monday to Sunday between 10:00 AM to 05:00 PM.</p>
                    <ul>
                      <li>
                        <p class="desc">• Each visitor must be registered at Northern University Gate.</p>
                      </li>
                      <li>
                        <p class="desc">• Visitors must depart before notified timings of Northern University Hostel.</p>
                      </li>
                      <li>
                        <p class="desc">• Only 1 visitor is allowed per Northern University Hostel occupant.</p>
                      </li>
                      <li>
                        <p class="desc">• Heavy fines are imposed on violators as per discretion of Hostel Warden.</p>
                      </li>
                    </ul>
                  </li>
                </ul>

                <h5>Medical Assistance</h5>
                <ul>
                  <li>
                    <p class="desc">Northern University Hostel Administration has arranged an on-call Doctor (General Practitioner) for medical emergencies.</p>
                    <ul>
                      <li>
                        <p class="desc">• In case of any emergency, the hostel occupant(s) must inform the Hostel Warden and / or Hostel Assistant Warden, the said officials will then request the Doctor (General Practitioner) to visit Northern University Hostel based on their availability.</p>
                      </li>
                      <li>
                        <p class="desc">• The Doctor (General Practitioner) may refer the said hostel occupant(s) to another doctor / nearby hospital if needed.</p>
                      </li>
                      <li>
                        <p class="desc">• The hostel occupant(s) will be responsible for the cost of any ambulance, medicine(s), medical test(s) and / or treatment(s) as per the discretion of the Doctor (General Practitioner).</p>
                      </li>
                    </ul>
                  </li>
                </ul>

                <h5>Penalty</h5>
                <ul>
                  <li>
                    <p class="desc">In case of any violation of the above-mentioned rule(s), a fine shall be imposed based on the severity and nature of the offence.</p>
                  </li>
                  <li>
                    <p class="desc">Violations of rules may lead to:</p>
                    <ul>
                      <li>
                        <p class="desc">• Verbal/written warnings.</p>
                      </li>
                      <li>
                        <p class="desc">• Fines.</p>
                      </li>
                      <li>
                        <p class="desc">• Suspension or expulsion from the hostel.</p>
                      </li>
                      <li>
                        <p class="desc">• Intimation to parents or guardians.</p>
                      </li>
                    </ul>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>

        <!-- Location Content -->
        <div id="apply-transcript-content" class="container hidden">
          <div id="apply-transcript" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12 text-start">
                <h2 class="blue main-head">Location</h2>
                <br>
                <p class="desc">The hostel is conveniently located within the premises of Northern University,
                  offering quick access to academic blocks, administrative offices, and transport links, making daily
                  routines smooth and stress-free for all residents.</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Contact Us Content -->
        <div id="Contact-content" class="container hidden">
          <div id="Contact" class="content col-lg-11">
            <div class="row">
              <div class="col-sm-12 text-start">
                <h2 class="blue main-head">Contact Us</h2>
                <br>
                <p class="desc">For admissions, availability, or any further information, please get in touch with our Hostel Administration Office:<br><br></p>

                <p class="desc"><strong>Warden:</strong></p>
                <p class="desc"><strong>Saeed ur Rehman</strong></p>
                <strong><i class="fab fa-whatsapp" style="color:#3e4095;"></i> </strong>
                <a href="https://wa.me/923139949964" target="_blank">+92 313 9949964</a>
                <p><strong><i class="fas fa-envelope" style="color:#3e4095;"></i> </strong>
                  <a href="mailto:Saeed.rehman@northern.edu.pk">Saeed.rehman@northern.edu.pk</a>
                </p><br>

                <p class="desc"><strong>Assistant Warden:</strong></p>
                <p class="desc"><strong>Omaima Khan</strong></p>
                <strong><i class="fab fa-whatsapp" style="color:#3e4095;"></i> </strong>
                <a href="https://wa.me/923330103901" target="_blank">+92 333 0103901</a>
                <p><strong><i class="fas fa-envelope" style="color:#3e4095;"></i> </strong>
                  <a href="mailto:omaima@northern.edu.pk">omaima@northern.edu.pk</a>
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- Hostel Activities Content with Slider - AUTO PLAY 3 SECONDS, NO ARROWS -->
        <div id="hostel-activities-content" class="container hidden">
          <div id="hostel-activities" class="content col-lg-11">
            <div class="row">
              <div id="fix-margin" class="col-sm-12 text-start">
                <h2 class="blue main-head">Hostel Trip</h2>
                <br>

                <!-- Slider inside hostel activities content - AUTO PLAY 3 SECONDS, NO ARROWS -->
                <div class="hostel-slider owl-carousel owl-theme" margin: -20px auto 0 auto;">
                  <div class="hostel-slider-item">
                    <img src="assets1/images/hostel/10.webp" alt="Hostel Room Interior">
                  </div>
                  <div class="hostel-slider-item">
                    <img src="assets1/images/hostel/3.webp" alt="Hostel Common Area">
                  </div>
                  <div class="hostel-slider-item">
                    <img src="assets1/images/hostel/4.webp" alt="Girls Hostel">
                  </div>
                  <div class="hostel-slider-item">
                    <img src="assets1/images/hostel/5.webp" alt="Girls Hostel">
                  </div>
                  <div class="hostel-slider-item">
                    <img src="assets1/images/hostel/7.webp" alt="Girls Hostel">
                  </div>
                  <div class="hostel-slider-item">
                    <img src="assets1/images/hostel/9.webp" alt="Girls Hostel">
                  </div>
                </div>
              </div>
            </div>
            <p class="desc" style="margin-top: 20px; margin-bottom: 15px;">The hostel activities organized by Northern University Nowshera provide students with opportunities for recreation, social interaction, and personal growth. These activities include sports events, cultural programs, educational trips, and community gatherings that help build strong friendships and create memorable experiences for all residents. One such educational trip was held on 11 January 2026 at Takht-i-Bahi Ruins, giving students a chance to explore history while enjoying a valuable learning experience.</p>
            <!--<p class="desc" style="margin-bottom: 15px;">The hostel activities organized by Northern University Nowshera provide students with opportunities for recreation, social interaction, and personal growth. These include sports events, cultural programs, educational trips, and community gatherings that help build strong friendships and create memorable experiences for all residents.</p>-->
          </div>
          <div class="hostel-activities" class="content col-lg-11">
            <!-- Hostel Trip Section (Pehla Section) -->
            <!-- <div class="content col-lg-11 activity-section"> -->
            <div class="row">
              <div class="col-sm-12 text-start">
                <h2 class="blue main-head">Iftar At Hostel</h2>
                <br>
                <!-- Slider -->
                <div class="hostel-slider owl-carousel owl-theme">
                  <div class="hostel-slider-item">
                    <img src="assets1/images/hostel/iftar/2.webp" alt="Hostel ">
                  </div>
                  <!--<div class="hostel-slider-item">-->
                  <!--  <img src="assets1/images/hostel/iftar/3 (1).webp" alt="Hostel ">-->
                  <!--</div>-->
                  <div class="hostel-slider-item">
                    <img src="assets1/images/hostel/iftar/5.webp" alt="Hostel">
                  </div>
                  <div class="hostel-slider-item">
                    <img src="assets1/images/hostel/iftar/7.webp" alt=" Hostel">
                  </div>

                </div>
              </div>
            </div>
            <p class="desc" style="margin-top: 20px; margin-bottom: 15px;">The hostel at Northern University Nowshera organized a special Iftar gathering for hostel residents on Thursday, 6 March 2026. The event gave students an opportunity to break their fast together in a friendly environment, promoting unity, sharing, and a strong sense of community during the holy month of Ramadan. 🌙</p>
            <!-- </div> -->
          </div>
          <div class="hostel-activities" class="content col-lg-11">

            <div class="row">
              <div class="col-sm-12 text-start">
                <h2 class="blue main-head">Iftar At Hostel, 2025</h2>
                <br>
                <!-- Slider -->
                <div class="hostel-slider owl-carousel owl-theme">
                  <div class="hostel-slider-item">
                    <img src="assets1/images/hostel/iftar2025/1.webp" alt="Hostel ">
                  </div>
                  <div class="hostel-slider-item">
                    <img src="assets1/images/hostel/iftar2025/2.webp" alt="Hostel ">
                  </div>

                  <div class="hostel-slider-item">
                    <img src="assets1/images/hostel/iftar2025/4.webp" alt="Hostel ">
                  </div>


                  <div class="hostel-slider-item">
                    <img src="assets1/images/hostel/iftar2025/6.webp" alt="Hostel ">
                  </div>
                  <div class="hostel-slider-item">
                    <img src="assets1/images/hostel/iftar2025/7.webp" alt=" Hostel">
                  </div>

                </div>
              </div>
            </div>
            <p class="desc" style="margin-top: 20px; margin-bottom: 15px;">A special Iftar gathering was arranged for the hostel residents at Northern University Nowshera in 2025. The event brought students together to break their fast in a warm and welcoming atmosphere. It provided a beautiful opportunity for students to share meals, strengthen friendships, and experience the spirit of unity and gratitude during the blessed month of Ramadan. 🌙</p>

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
  <script src="assets/js/main.js"></script>

  <script>
    function hideLoader() {
      $('.preloader').fadeOut(100);
    }

    $(document).ready(function() {
      setTimeout(hideLoader, 200);

      // Initialize Owl Carousel for hostel activities - AUTO PLAY 3 SECONDS, NO ARROWS
      var $hostelSlider = $('.hostel-slider');
      if ($hostelSlider.length) {
        $hostelSlider.owlCarousel({
          items: 1,
          loop: true,
          margin: 0,
          autoplay: true, // Auto-play enabled
          autoplayTimeout: 3000, // 3 seconds
          autoplayHoverPause: true, // Pause on hover
          smartSpeed: 600,
          nav: false, // Arrows hidden
          dots: true, // Dots visible
          responsive: {
            0: {
              items: 1
            },
            768: {
              items: 1
            },
            1200: {
              items: 1
            }
          }
        });
      }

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

        // Handle slider for hostel-activities
        if (targetId === 'hostel-activities') {
          setTimeout(function() {
            // Refresh the slider when its tab is shown
            if ($hostelSlider.length && $hostelSlider.data('owl.carousel')) {
              $hostelSlider.trigger('refresh.owl.carousel');
            }
          }, 100);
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