<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap JS (for Bootstrap 5, no need for jQuery) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Updated Meta Tags -->
   <!-- Primary Meta Tags -->
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="robots" content="index, follow">
<meta name="language" content="English">

<meta name="title" content="Faculty of Administrative Sciences | Northern University Nowshera">
<meta name="description" content="Discover the Faculty of Administrative Sciences (FAS) at Northern University Nowshera. Offering top programs in Business Administration, Management, and related fields.">
<title>Faculty of Administrative Sciences | Northern University</title>

<!-- Open Graph / Facebook -->
<meta property="og:site_name" content="Northern University">
<meta property="og:type" content="website">
<meta property="og:title" content="Faculty of Administrative Sciences | Northern University Nowshera">
<meta property="og:description" content="Explore FAS at Northern University, known for excellence in Business Administration, Management, and leadership development.">
<meta property="og:image" content="https://www.northern.edu.pk/assets/img/all-img/logo.webp">
<!-- <meta property="og:url" content="https://www.northern.edu.pk/fas"> -->


  <link rel=icon href="assets/img/about/Whitelogo.webp" sizes="30x30" type="image/png">
  <link rel=apple-touch-icon href="assets/img/all-img/logo.webp">
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.1.0/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap JS bundle (include Popper.js and Bootstrap JS) -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.0/js/bootstrap.bundle.min.js"></script>
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-DM0WFBF03L"></script>
  <script>
  window.dataLayer = window.dataLayer || [];

  function gtag() {
    dataLayer.push(arguments);
  }
  gtag('js', new Date());

  gtag('config', 'G-DM0WFBF03L');
  </script>
  <!-- Stylesheet -->
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/animate.min.css">
  <link rel="stylesheet" href="assets/css/fontawesome.min.css">
  <link rel="stylesheet" href="assets/css/nice-select.min.css">
  <link rel="stylesheet" href="assets/css/magnific.min.css">
  <link rel="stylesheet" href="assets/css/slick.min.css">
  <link rel="stylesheet" href="assets/css/owl.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
  <style>
  .list-group-item.active {

    border-color: transparent;
  }

  #scholarship li img {
    height: 50px;
    width: 50px;
  }

  #scholarship p {
    font-size: 14pt;
    font-weight: bold;
    color: #3e4095;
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

  #custom-list {
    color: #333333;
    list-style-type: disc !important;
    /* Use disc bullets, using !important to ensure it applies */
    margin-left: 20px;
    /* Adjust margin as needed */
  }

  .bullet-text {
    color: #3e4095;
    font-size: 15pt;
    display: inline-flex;
    align-items: left;
  }

  .bullet-text::before {
    content: '•';
    margin-right: 8px;
    /* Adjust the space between the bullet and the text */
  }

  .position-table {
    width: 100%;
    border-collapse: collapse;
    border: 1px solid #ccc;
  }

  .position-table th,
  .position-table td {
    border: 1px solid #ccc;
    padding: 8px;
    text-align: center;
  }

  .position-table th {
    background-color: #f2f2f2;
    color: #333;
  }

  .position-table td:first-child {
    font-weight: bold;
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

  .apply-now {
    background-color: #3e4095;
    color: #fff;
    padding: 10px 25px;
    font-size: 22px;
    font-weight: lighter;
    border-radius: 5px;
    width: 160px;
  }

  .apply-now a:hover {
    color: #fff !important;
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
    .image-container {
      position: relative;
      width: 100%;
      /* Make the container responsive */
      padding-bottom: 56.25%;
      /* Maintain a 16:9 aspect ratio (you can adjust this as needed) */
      overflow: hidden;
      /* Hide any overflow */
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

    #admin-head {
      font-size: 24px !important;
    }

    .content {
      padding: 20px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      color: black;
      margin-top: 25px;
    }

    .content-1 .content {
      padding: 20px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      color: black;
      margin-top: 25px;
      margin-left: -46px;
      width:  100%;
    }

    #admission-form {
      padding: 20px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      color: black;
      margin-top: 25px;
      margin-left: -46px;
      width:  100%;
      margin-left: -22px;
    }

    .apply-now-btn {
      font-size: 16px !important;
      padding: 25px 40px !important;
      margin-right: 105px !important;
      margin-top: 50px !important;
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

    #main-head {
      font-size: 20px !important;
    }
  }


  @media (max-width: 400px) {
    #main-head {
      font-size: 20px;
    }
  }

  @media (max-width: 390px) {
    #admission-form {
      padding: 20px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      color: black;
      margin-top: 25px;
      margin-left: -46px;
      width: 100%;
      margin-left: 0px;
    }

    .content-1 .content {
      padding: 20px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      color: black;
      margin-top: 25px;
      margin-left: 0px;
      width: 100%;
    }
  }

  @media (max-width: 380px) {
    #admission-form {
      padding: 20px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      color: black;
      margin-top: 25px;
      margin-left: -46px;
      width: 320px;
      margin-left: -22px;
    }

    .content-1 .content {
      padding: 20px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      color: black;
      margin-top: 25px;
      margin-left: -46px;
      width: 325px;
    }

    #main-head {
      font-size: 18px;
    }
  }

  @media (max-width:  100%) {

    #admission-form {
      padding: 20px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      color: black;
      margin-top: 25px;
      margin-left: -46px;
      width: 308px;
      margin-left: -22px;
    }

    .content-1 .content {
      padding: 20px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      color: black;
      margin-top: 25px;
      margin-left: -46px;
      width: 308px;
    }

    #admin-head {
      font-size: 19px !important;
      text-align: center;
    }

    #main-head {
      font-size: 18px;
    }
  }


  @media (max-width: 448px) {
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

  @media (max-width:  100%) {
    .apply-now-btn {
      font-size: 16px !important;
      padding: 25px 40px !important;
      margin-right: 75px !important;
      margin-top: 30px !important;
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
  }

  .info-table ul {
    list-style: none;
    padding: 0;
    display: flex;
    flex-direction: column;
    justify-content: space-around;

  }

  .info-table li {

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

    position: fixed;
    top: 0;
    left: 0;
    background-color: white;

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

  .department-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    padding: 20px;
  }

  .department-card {
    display: block;
      /* padding: 20px;
      background-color: #f8f9fa;
      border: none;
      text-align: center;
      text-decoration: none; */
      /* Removes underline */
      /* color: #3e4095; */
      /* Ensures text remains visible */
      /* border-radius: 8px;
      transition: background-color 0.3s; */




    background-color: #eef7f1;
    border-radius: 12px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    padding: 20px;
    color: #3e4095;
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

  @keyframes spin {
    0% {
      transform: rotate(0deg);
    }

    100% {
      transform: rotate(360deg);
    }
  }

  .title-h1 {
    font-size: 36px;
    text-align: center;
    margin-top: 0;
    /* Adjusted to ensure there's no negative margin causing collapse */
    font-weight: bold;
    line-height: 1.2;
    margin-bottom: 0.67em;
    color: #3e4095;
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

<body style="background-color: white;">
  <div class="preloader">
    <div class="loader"></div>
  </div>
  <div class="fixed-navbar1">
    <?php include 'navbar.php'; ?>
  </div>

  <div class="section best-deal" style="margin-top: 0px; margin-bottom:-70px">
    <div class="container">
      <div class="row">
        <div class="col-lg-13">
          <div class="section-heading" style="text-align: center; margin-top:150px">
            <h1 id="main-head" class="fs-1">Faculty of Administrative Sciences (FAS)</h1>
          </div>
        </div>
      </div>

      <div class="tab-pane fade show active" role="tabpanel">
        <div class="row">
          <div class="col-lg-8 mt-1">
            <div class="image-container">
            <img src="assets1/images/admis.jpg" style="width: auto; height: 500px;" alt="Faculty of Administrative Sciences (FS) image">
            </div>
          </div>

          <div class="col-lg-4 mt-md-2 my-5">
            <div class="card" style="background-color: white; box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);">
              <div class="card-body" style="display: flex; flex-direction: column; height: auto;">
                <div class="info-table"
                  style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                  <ul
                    style="list-style: none; padding: 0; height: 100%; display: flex; flex-direction: column; justify-content: space-between;">

                    <li
                      style="border-bottom: 2px solid #3e4095; padding-bottom: 10px; color: black; font-size: 18px; font-weight: 600;"
                      class="list-group-item" data-target="admission-form">Introduction</li>
                    <li
                      style="border-bottom: 2px solid #3e4095; padding-bottom: 10px; color: black; font-size: 18px; font-weight: 600;"
                      class="list-group-item" data-target="apply">Our Mission</li>
                    <li
                      style="border-bottom: 2px solid #3e4095 !important; padding-bottom: 10px; color: black; font-size: 18px; font-weight: 600;"
                      class="list-group-item" data-target="fee-structure">Our Vision</li>
                    <li
                      style="border-bottom: 2px solid #3e4095 !important; padding-bottom: 10px; color: black; font-size: 18px; font-weight: 600;"
                      class="list-group-item" data-target="migration">Message from Dean</li>
                    <li
                      style="border-bottom: 2px solid #3e4095 !important; padding-bottom: 10px; color: black; font-size: 18px; font-weight: 600;"
                      class="list-group-item" data-target="scholarship">Associated Departments</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="container" id="admission-form-content">
        <div id="admission-form" class="content col-lg-12">
          <h2 id="admin-head" class="title title-h1">Faculty of Administrative Sciences (FAS)</h2>

          <div class="container">
            <div class="row">
              <div class="col-12 col-md-12">
                <p style="font-size: 13pt;">At the Faculty of Administrative Sciences (FAS) at Northern University, we
                  are passionate about shaping future leaders who are ready to excel in the dynamic world of business
                  and administration. FAS is a hub of intellectual growth and professional development, where academic
                  rigor meets practical experience. Through innovative teaching methods and industry-relevant learning
                  opportunities, we aim to equip our students with a deep understanding of business principles,
                  strategic thinking, and decision-making skills that prepare them to tackle challenges in a globalized
                  and competitive environment.</p>

                <p style="font-size: 13pt;">Our faculty takes pride in fostering a culture of learning that encourages
                  critical thinking, ethical leadership, and adaptability. With a team of experienced educators and
                  professionals, we strive to provide a nurturing environment where students can bridge the gap between
                  theoretical knowledge and its practical applications. We believe in empowering our students to embrace
                  innovation, think creatively, and lead responsibly, whether they are managing businesses, solving
                  administrative challenges, or contributing to the economy through entrepreneurial ventures.</p>

                <p style="font-size: 13pt;">The Faculty of Administrative Sciences is also a pioneer in offering
                  programs that cater to the evolving needs of the business world. With an emphasis on global awareness
                  and ethical business practices, our curriculum integrates advanced research, case studies,
                  internships, and real-world problem-solving. This approach ensures that our students are not only
                  academically sound but also ready to contribute effectively to their fields upon graduation.</p>

                <p style="font-size: 13pt;">At FAS, we are committed to cultivating a vibrant academic and professional
                  community that inspires students to achieve their goals and make meaningful contributions to society.
                  Our dedication to excellence, collaboration, and innovation continues to drive us forward as we
                  prepare our students for leadership roles in an ever-changing world.</p>
              </div>
            </div>
          </div>
        </div>

        <div class="container hidden content-1" id="apply-content">
          <div id="apply" class="content">
            <h2 class="title" style="color: #3e4095;">Our Mission</h2>
            <div>
              <div>
                <p style="font-size: 13pt; color: #333333; line-height: 1.6; margin-top:10px;">To deliver high-quality
                  education in business and administration, fostering a culture of innovation, ethical leadership, and global
                  awareness. We aim to empower students with the knowledge, skills, and mindset needed to thrive in
                  competitive industries and contribute positively to their organizations and communities.
                </p>
              </div>
            </div>
          </div>
        </div>

        <div class="container hidden content-1" id="fee-structure-content">
          <div id="fee-structure" class="content">
            <h2 id="admin-head" class="title title-h1">Our Vision</h2>
            <div>
              <p style="font-size: 13pt; color: #333333; line-height: 1.6; margin-top:10px;">To be recognized as a
                leading faculty in business and administrative education, renowned for producing visionary leaders and
                skilled professionals who excel in fostering sustainable growth, innovation, and ethical practices
                globally.
              </p>
            </div>
          </div>
        </div>

        <div class="container hidden content-1" id="foreign-applicants-content">
          <div id="foreign-applicants" class="content col-lg-12">
            <h2 id="admin-head" class="title">Foreign Applicants</h2>
            <p>The credentials of an undergraduate applicant who holds a foreign nationality and who wishes to attend
              the University
              are evaluated in accordance with the general regulations governing admission of foreign nationals as
              approved by the
              Ministry of Foreign Affairs and the Ministry of Education, Government of Pakistan.
              <br> Candidates from foreign countries
              should send their applications through the Embassies of their countries in Islamabad, and these must be
              routed through
              the Ministries of Foreign Affairs and Education, Government of Pakistan.
              <br>No foreign student will be admitted in the
              University unless his/her admission after due scrutiny of his/her application, is confirmed by the
              University.
            </p>
          </div>
        </div>

        <div class="container hidden content-1" id="migration-content">
          <div id="migration" class="content">
            <h2 id="admin-head" class="title title-h1">Dean’s Message</h2>

            <p class="desc mb-3">Welcome to the Faculty of Administrative Sciences at Northern University!</p>

            <p class="desc">It is a privilege to lead a faculty that is dedicated to excellence in education, research,
              and professional development. At FAS, we take pride in offering programs that prepare students to become
              influential leaders and problem-solvers in the ever-evolving business world. Our focus extends beyond
              classroom learning, integrating practical experiences, research opportunities, and a strong ethical
              foundation to nurture well-rounded professionals.</p><br>

            <p class="desc">The business landscape today is fast-paced and ever-changing, requiring innovative solutions
              and strategic thinking. At FAS, we equip our students with the tools to navigate these challenges and
              excel in their careers. Our faculty is composed of experienced educators and industry practitioners who
              are committed to mentoring students, guiding them in applying theoretical concepts to real-world
              situations, and fostering creativity and leadership.</p><br>

            <p class="desc">As the Dean, I am proud to see our students consistently excel in their academic and
              professional journeys. It is our belief that education should inspire, empower, and transform lives, and
              we are dedicated to providing an environment that encourages growth and success. Whether you aspire to
              lead multinational corporations, create entrepreneurial ventures, or contribute to public administration,
              FAS is here to help you achieve your dreams.</p><br>

            <p class="desc">I invite you to explore the opportunities available within our faculty and to join us in
              shaping the future of business and administrative sciences. Together, we can make a positive impact on
              society and the global economy.</p>

          </div>
        </div>

       

        <div class="container hidden content-1" id="scholarship-content">
          <div id="scholarship" class="content">
            <h2 id="admin-head" class="title title-h1">Associated Departments</h2>
            <div class="department-grid">
            <a href="Business.php?program=bba" class="department-card">
                <div class="font"><Strong>Department of Business</Strong></div>
              </a>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <a href="https://wa.me/+923115373846" class="whatsapp-icon" target="_blank" title="Chat with us on WhatsApp">
  <img src="assets1/icons/whatsapp1.png" alt="WhatsApp icon for instant chat support">
</a>

  <?php include 'footer.php'; ?>

  <!-- main js  -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <script>
  function hideLoader() {
    $('.preloader').fadeOut(100);
  }
  $(document).ready(function() {
    setTimeout(hideLoader, 200);
    $(window).scroll(function() {
      if ($(this).scrollTop() > 100) {
        $('.back-to-top');
      } else {
        $('.back-to-top');
      }
    });

    // Scroll to the top quickly when the button is clicked
    $('.back-to-top').click(function() {
      $('html, body').animate({
        scrollTop: 0
      }, 150);
      return false;
    });
    $("ul li").click(function() {
      var targetId = $(this).data("target");

      // Remove 'active' class from all list items within the same ul
      $(this).siblings().removeClass('active');
      $(this).siblings().css({
        'background-color': 'transparent',
         'color': '#3e4095',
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
  <!-- all plugins here -->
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

  <!-- main js  -->
  <script src="assets/js/main.js"></script>

</body>

</html>