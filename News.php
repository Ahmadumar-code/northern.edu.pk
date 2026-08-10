<!DOCTYPE html>
<html lang="en">

<head>

  <!-- Required meta tags -->
  <meta charset="UTF-8">
  <meta name="language" content="English">
  <meta name="description" content="Stay updated with the latest announcements, academic news, and campus events at Northern University.">
  <meta name="keywords" content="NU News, University Announcements, Campus Events, Latest Updates, Northern University Newsroom">
  <title>News & Updates | Northern University</title>

  <meta property="og:site_name" content="Northern University">
  <meta property="og:title" content="News & Events | Northern University">
  <meta property="og:description" content="Get the latest news and important updates from Northern University.">
  <meta property="og:image" content="https://www.northern.edu.pk/assets/img/all-img/logo.webp">
  <!-- <meta property="og:url" content="https://www.northern.edu.pk/news"> -->
  <meta property="og:type" content="website">


  <link rel=icon href="assets/img/about/Whitelogo.webp" sizes="30x30" type="image/png">
  <link rel=apple-touch-icon href="assets/img/all-img/logo.webp" />

  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/animate.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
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

    .news-item {
      margin-bottom: 20px;
      flex: 1 1 calc(33.33% - 20px);
      /* Three items per row */
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .news-item .card {
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      height: 100%;
    }

    .card-img-top {
      width: auto;
      height: 400px !important;
      /* Fixed height for images */
      object-fit: cover;
      /* Ensure images cover the area */
    }

    .card-img-top3 {
      width: auto;
      height: 550px !important;
      object-fit: cover;
    }

    .card-img-top4 {
      width: auto;
      height: 630px !important;
      object-fit: cover;
    }


    .card-body {
      flex: 1;
      /* Allow the card body to fill the available space */
      display: flex;
      flex-direction: column;
    }

    .card-text.summary {
      flex: 1;
      /* Allow summary text to take up available space */
    }

    .card-text.details {
      display: none;
      /* Hide the details text initially */
    }

    .card-text.details.expanded {
      display: block;
      /* Show the details text when expanded */
    }

    .btn-style {
      display: inline-block;
      margin-top: 10px;
    }

    .btn-style:hover {
      text-decoration: none;
      /* Remove underline on hover */
      color: white;
      /* Change text color to white */
    }

    /* Responsive adjustments */
    @media (max-width: 992px) {
      .card-img-top {
        width: auto;
        height: auto !important;
        /* Fixed height for images */
        object-fit: cover;
        /* Ensure images cover the area */
      }

      .card-img-top3 {
        width: auto;
        height: auto !important;
        /* Fixed height for images */
        object-fit: cover;
        /* Ensure images cover the area */
      }

      .card-img-top4 {
        width: auto;
        height: auto !important;
        /* Fixed height for images */
        object-fit: cover;
        /* Ensure images cover the area */
      }



      .news-item {
        flex: 1 1 calc(50% - 20px);
        /* Two items per row on medium screens */
      }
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
      .news-item {
        flex: 1 1 100%;
        /* One item per row on small screens */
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

    @media (max-width: 100%) {
      .apply-now-btn {
        font-size: 16px !important;
        padding: 25px 40px !important;
        margin-right: 75px !important;
        margin-top: 30px !important;
      }
    }

    .row {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      /* Center the last news item */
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

    @keyframes spin {
      0% {
        transform: rotate(0deg);
      }

      100% {
        transform: rotate(360deg);
      }
    }
  </style>
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      // Function to get URL parameters
      function getUrlParameter(name) {
        name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
        var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
        var results = regex.exec(location.search);
        return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
      }

      // Get the 'Article' parameter from the URL
      var articleNumber = getUrlParameter('Article');

      // If articleNumber is found and is a valid number
      if (articleNumber && !isNaN(articleNumber)) {
        var articleIndex = parseInt(articleNumber, 10);

        // Construct the ID for the corresponding div
        var targetDiv = document.getElementById('content-' + articleIndex);

        // If the target div exists, scroll to it
        if (targetDiv) {
          // Calculate the exact position to scroll to, considering any offset
          var offsetTop = targetDiv.getBoundingClientRect().top + window.pageYOffset - 100; // Adjust -100 as needed

          // Scroll to the exact position
          window.scrollTo({
            top: offsetTop,
            behavior: 'smooth'
          });
        }
      }
    });
  </script>
</head>

<body class="container-fluid">

  <div class="preloader">
    <div class="loader"></div>
  </div>
  <div class="fixed-navbar1">
    <?php include 'navbar.php'; ?>
  </div>

  <div class="breadcrumb-area bg-cover" style="background-image: url('./assets/img/bg/9.png'); margin-top:10px;">
    <div class="container">
      <div class="breadcrumb-inner text-center" style="margin-top: -50px;">
        <h1 class="page-title fs-1 blue">News</h1>
        <ul class="page-list">
          <li><a href="index.php">Home</a></li>
          <li><a href="news.php">News</a> </li>
        </ul>
      </div>
    </div>
  </div>

  <main style="margin-top: 50px; margin-bottom:-100px">
    <div class="container">
      <div style="display: flex; align-items: center; justify-content: center; margin-bottom: 20px; margin-top: -20px;">
        <h2 style="color: #3e4095; font-size: 2rem;">Latest News</h2>
      </div>

      <!-- ---------------AID-------------- -->


      <!-- <div class="row mb-4">
        <div class="news-item col-md-12" id="content-4">
          <div class="card news-card-body" style="padding: 10px;">
            <img src="assets/img/all-img/addmissionadd.webp" class="img-fluid" alt="img" />
            <div class="card-body" style="padding: 15px;">
              <div class="date-style" style="font-size: 1.0rem;">
                <h3 class="text-center">Open House For Self Nominations</h3>
              </div>


            </div>
          </div>
        </div>
      </div> -->
      
      


<div class="row mb-4">
  <div class="news-item col-md-12" id="content-6">
    <div class="card news-card-body" style="padding: 10px;">
      <img src="assets/img/all-img/jobfair.webp" class="card-img-top4" alt="Northern University Job Fair 2026"
        style="height: 200px; object-fit: cover;" />

      <div class="card-body" style="padding: 15px;">
        <div class="date-style" style="font-size: 1.0rem;">
          <h3 class="text-center">Career Services Office Job Fair</h3>
        </div>

        <p class="card-text summary" style="font-size: 1.3rem;">
          <strong>Northern University Hosts Successful Job Fair, Connecting Students with Leading Employers</strong><br>
        </p>

        <p style="font-weight: bold">
          Wednesday, 24th June 2026
        </p>

        <p>
          Northern University's Career Services Office successfully organized a Job Fair, bringing together more than 20 renowned employers from the IT, technology, and healthcare sectors. The event provided students with a valuable opportunity to interact directly with industry professionals and explore exciting career opportunities.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Leading Employers Under One Roof</strong><br>
          More than 20 reputable organizations from Peshawar, Mardan, and Nowshera participated in the event. Representatives from these companies engaged with students, discussed career prospects, and identified talented graduates for internships and full-time employment opportunities.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>On-the-Spot Recruitment and Shortlisting</strong><br>
          Employers conducted interviews, reviewed resumes, and interacted with students from various academic disciplines. A significant number of Northern University students were shortlisted for further recruitment processes, reflecting their academic excellence, technical competence, and professional readiness.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Strengthening Industry-Academia Collaboration</strong><br>
          The Job Fair served as an effective platform to strengthen collaboration between the University and industry. Students gained valuable insights into employer expectations, current recruitment trends, and workplace requirements while expanding their professional networks.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Commitment to Graduate Employability</strong><br>
          Northern University remains committed to enhancing graduate employability by creating meaningful connections with industry partners. Through initiatives like this Job Fair, the University continues to prepare students for successful careers while promoting innovation, professional development, and lifelong learning.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          The University extends its sincere appreciation to all participating organizations, recruiters, faculty members, Career Services Office staff, and students whose contributions made the event a remarkable success. Their collective efforts continue to strengthen Northern University's vision of building careers and creating opportunities.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Posted Under:</strong> Career Services | Job Fair | Graduate Employability | Industry Linkages | Student Success
        </p>

        <div class="d-flex justify-content-end">
          <a class="right-arrow-text fw-600 read-more" style="cursor: pointer; font-size: 0.9rem;" id="6">
            Read More <i class="fa fa-arrow-right ms-2"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

      <div class="row mb-4">
  <div class="news-item col-md-12" id="content-7">
    <div class="card news-card-body" style="padding: 10px;">
      <img src="assets/img/all-img/AcademicCouncil.webp" class="card-img-top4" alt="14th Academic Council Meeting"
        style="height: 200px; object-fit: cover;" />

      <div class="card-body" style="padding: 15px;">
        <div class="date-style" style="font-size: 1.0rem;">
          <h3 class="text-center">14th Academic Council Meeting</h3>
        </div>

        <p class="card-text summary" style="font-size: 1.3rem;">
          <strong>Northern University Successfully Holds 14th Academic Council Meeting to Advance Academic Excellence and Innovation</strong><br>
        </p>

        <p style="font-weight: bold">
          Tuesday, 23rd June 2026
        </p>

        <p>
          Northern University successfully held its 14th Academic Council Meeting on 23rd June 2026 under the supervision of Chairman, Northern University, Prof. Dr. Jamil Sawar, and Rector, Dr. Mohsin Raza. The meeting reaffirmed the University's commitment to academic excellence, innovation, quality enhancement, and sustainable institutional growth.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Approval of New Academic Programs</strong><br>
          The Academic Council approved the introduction of several new undergraduate, graduate, and doctoral degree programs across multiple disciplines. These initiatives are designed to broaden educational opportunities and prepare graduates with the knowledge and skills required to meet emerging national and global challenges.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Curriculum Revision and Academic Policies</strong><br>
          Members approved revised schemes of studies and updated academic policies aligned with national and international quality standards. The revised curricula will strengthen academic delivery, enhance student learning outcomes, and ensure that programs remain relevant to industry and societal needs.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Strengthening Research Excellence</strong><br>
          The Council endorsed enhanced postgraduate research regulations and standardized research practices aimed at promoting high-quality, ethical, and impactful research. These measures will further strengthen Northern University's research culture and academic integrity.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Expansion of Academic Disciplines</strong><br>
          The meeting approved the expansion of Nursing and Allied Health programs to address evolving healthcare demands. In addition, innovative academic programs were introduced in Environmental Sciences, Climate Change, Business, Education, Computer Science, Nursing, and the Humanities to support future-focused education and interdisciplinary learning.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Commitment to Institutional Growth</strong><br>
          The approved initiatives reflect Northern University's ongoing pursuit of academic distinction and its vision of preparing future-ready graduates equipped to lead, innovate, and contribute meaningfully to society. The Academic Council reaffirmed its dedication to continuous quality improvement, research excellence, and institutional development.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          Northern University extends its sincere appreciation to all Academic Council members, faculty, and university leadership for their valuable contributions toward the successful conduct of the 14th Academic Council Meeting and for their continued commitment to academic excellence.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Posted Under:</strong> Academic Council | Higher Education | Academic Excellence | Quality Assurance | Institutional Development
        </p>

        <div class="d-flex justify-content-end">
          <a class="right-arrow-text fw-600 read-more" style="cursor: pointer; font-size: 0.9rem;" id="7">
            Read More <i class="fa fa-arrow-right ms-2"></i>
          </a>
        </div>

      </div>
    </div>
  </div>
</div>

<div class="row mb-4">
  <div class="news-item col-md-12" id="content-6">
    <div class="card news-card-body" style="padding: 10px;">
      <img src="assets/img/all-img/pree1.webp" class="card-img-top4" alt="PREE 2026"
        style="height: 200px; object-fit: cover;" />
      <div class="card-body" style="padding: 15px;">
        <div class="date-style" style="font-size: 1.0rem;">
          <h3 class="text-center">PREE External Visit</h3>
        </div>

        <p class="card-text summary" style="font-size: 1.3rem;">
          <strong>Northern University Nowshera Successfully Conducts Program Review for Effectiveness and Enhancement (PREE) 2026</strong><br>
        </p>

        <p style="font-weight: bold">
          Thursday, 18th June 2026
        </p>

        <p>
          Northern University Nowshera successfully conducted the Program Review for Effectiveness and Enhancement (PREE) on 18 June 2026 under the HEC-QAA PSG-2023 Framework, coordinated by the Quality Enhancement Cell (QEC).
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          The review was carried out by the Internal Assessment Team (IAT) and External Assessment Team (EAT) comprising experienced academic leaders and quality assurance professionals. The Internal Assessment Team was chaired by Dr. Mubashir Ahmad, Director QEC, along with Dr. Khurram Javid, Dr. Shoaib Munawar, Prof. Dr. Muhammad Naeemullah, Prof. Dr. Rabia Tabassum, and Dr. Asif.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          The External Assessment Team included Mr. Ijaz Ahmad, Assistant Manager QEC at the Institute of Management Sciences, and Dr. Arif Hussain, Associate Professor at Abdul Wali Khan University Mardan. Their participation ensured an objective and comprehensive evaluation of the university's academic programs.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Comprehensive Program Evaluation</strong><br>
          The assessment covered undergraduate and graduate programs across multiple academic departments. Reviewers examined program objectives, curriculum design, learning outcomes, teaching methodologies, assessment practices, research activities, student support services, and quality assurance mechanisms in accordance with HEC-QAA PSG-2023 guidelines.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Stakeholder Engagement and Institutional Review</strong><br>
          The visit included meetings with university management, faculty members, students, alumni, employers, and other stakeholders. The teams also reviewed academic documentation, laboratories, library resources, learning facilities, and institutional support systems to assess the overall effectiveness of academic and administrative processes.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Promoting Continuous Improvement</strong><br>
          The review focused on identifying institutional strengths, sharing best practices, and recommending enhancement measures for continuous academic improvement. The exercise reinforced the university’s commitment to maintaining high standards of quality, accountability, innovation, and excellence in higher education.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          Northern University Nowshera extends sincere appreciation to all reviewers, faculty members, students, administrative staff, alumni, employers, and university leadership for their valuable contributions toward the successful completion of this important quality assurance activity.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
           <strong>Posted Under:</strong> Quality Assurance | PREE External Visit | Academic Excellence | QEC | HEC-QAA PSG-2023
        </p>

        <div class="d-flex justify-content-end">
          <a class="right-arrow-text fw-600 read-more" style="cursor: pointer; font-size: 0.9rem;" id="6">
            Read More <i class="fa fa-arrow-right ms-2"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>


<div class="row mb-4">
  <div class="news-item col-md-12" id="content-6">
    <div class="card news-card-body" style="padding: 10px;">
      <img src="assets/img/all-img/vcf1.webp" 
        alt="Vice Chancellors Forum Islamabad Rawalpindi"
        style="height: 1040px; width: 1237px;" />

      <div class="card-body" style="padding: 15px;">
        <div class="date-style" style="font-size: 1.0rem;">
          <h3 class="text-center">Vice Chancellors Forum of Islamabad–Rawalpindi Twin Cities</h3>
        </div>

        <p class="card-text summary" style="font-size: 1.3rem;">
          <strong>Northern University Participates in the Inaugural Vice Chancellors Forum</strong><br>
        </p>

        <p style="font-weight: bold">
          Wednesday, 10th June 2026
        </p>

        <p>
          Northern University proudly participated in the inauguration of the Vice Chancellors Forum of the Islamabad–Rawalpindi Twin Cities, inaugurated by HEC Chairman Dr. Niaz Ahmad Akhtar.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          Representing Northern University, Trustee Mr. Taha Jamil Sawar joined distinguished academic leaders from more than 25 universities to discuss key issues shaping the future of higher education in Pakistan.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Strengthening Academic Collaboration</strong><br>
          The forum provided a valuable platform for university leaders to exchange ideas, build partnerships, and explore opportunities for greater collaboration across the higher education sector. Discussions focused on strengthening institutional cooperation, sharing best practices, and enhancing the quality of education and research.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Research Excellence and Institutional Quality</strong><br>
          Participants highlighted the importance of advancing research excellence, improving institutional quality, and promoting innovation to meet the evolving demands of modern education. The forum emphasized the collective responsibility of universities in preparing future leaders and contributing to national development.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>A Shared Vision for the Future</strong><br>
          The inauguration of the Vice Chancellors Forum marks a significant milestone in fostering stronger academic partnerships among universities in the Islamabad–Rawalpindi region. Through continuous engagement and collaboration, the forum aims to support sustainable growth and excellence within the higher education landscape.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          Northern University's participation reflects its ongoing commitment to academic excellence, innovation, and meaningful collaboration. The university remains dedicated to contributing to initiatives that strengthen higher education and create opportunities for shared success.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Posted Under:</strong> Higher Education | Academic Partnerships | Research Excellence | University Leadership
        </p>

        <div class="d-flex justify-content-end">
          <a class="right-arrow-text fw-600 read-more" style="cursor: pointer; font-size: 0.9rem;" id="6">
            Read More <i class="fa fa-arrow-right ms-2"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>


<div class="row mb-4">
  <div class="news-item col-md-12" id="content-6">
    <div class="card news-card-body" style="padding: 10px;">
      <img src="assets/img/all-img/phdimage.webp" class="card-img-top4"
        alt="PhD English Linguistics & PhD Mathematics NOC"
        style="height: 200px; object-fit: cover;" />

      <div class="card-body" style="padding: 15px;">
        <div class="date-style" style="font-size: 1.0rem;">
          <h3 class="text-center">PhD English Linguistics & PhD Mathematics NOC</h3>
        </div>

        <p class="card-text summary" style="font-size: 1.3rem;">
          <strong>Northern University Reaches a New Academic Milestone with HEC-Approved PhD Programs</strong><br>
        </p>

        <p style="font-weight: bold">
          Thursday 14th August 2025
        </p>

        <p>
          Northern University has achieved a historic academic milestone with the approval of
          PhD English Linguistics and PhD Mathematics programs, marking a significant step
          forward in the institution’s commitment to advanced education and research excellence.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          Admissions are now open for both doctoral programs, which are the only
          HEC-approved PhD programs currently available in Nowshera, Mardan,
          Swabi, and Attock districts. This achievement further strengthens Northern
          University’s position as a leading center of higher education and research
          in the region.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          Under the visionary leadership of Trustee & Pro-Rector, <strong>Taha Sawar</strong>,
          the University continues to expand academic opportunities and promote a
          culture of innovation, scholarship, and research. The approval of these
          doctoral programs reflects the institution’s dedication to meeting the highest
          standards established by the Higher Education Commission (HEC).
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>PhD English Linguistics</strong><br>
          The PhD English Linguistics program is designed to develop advanced
          researchers and scholars in language studies, linguistics, communication,
          and applied language research. The program will provide students with
          opportunities to contribute to academic knowledge and address contemporary
          challenges in language education and research.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>PhD Mathematics</strong><br>
          The PhD Mathematics program aims to foster high-level research in pure
          and applied mathematics. Students will engage in innovative research,
          critical analysis, and problem-solving that can contribute to scientific
          advancement and national development.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Collective Efforts Behind the Achievement</strong><br>
          Northern University extends its sincere appreciation to the Additional
          Registrar, Director AS&R, Dean Faculty of Sciences, and Head of Department –
          English for their dedicated efforts, commitment, and professional expertise
          in making these prestigious doctoral programs a reality.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          This landmark achievement demonstrates Northern University’s growing
          commitment to academic excellence, research innovation, and the development
          of future scholars and leaders. The University welcomes aspiring researchers
          to become part of this exciting new chapter in higher education.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Posted Under:</strong> Academic Excellence | Research | Admissions | Higher Education
        </p>

        <div class="d-flex justify-content-end">
          <a class="right-arrow-text fw-600 read-more"
            style="cursor: pointer; font-size: 0.9rem;" id="6">
            Read More <i class="fa fa-arrow-right ms-2"></i>
          </a>
        </div>

      </div>
    </div>
  </div>
</div>

            <!-- PCUF GAME -->

<div class="row mb-4">
  <div class="news-item col-md-12" id="content-5">
    <div class="card news-card-body" style="padding: 10px;">
      <img src="assets/img/all-img/PCUF GAME.webp" class="card-img-top4" alt="PCUF Games 2025"
        style="height: 200px; object-fit: cover;" />
      <div class="card-body" style="padding: 15px;">
        <div class="date-style" style="font-size: 1.0rem;">
          <h3 class="text-center">PCUF Games 2025</h3>
        </div>
        <p class="card-text summary" style="font-size: 1.3rem;">
          <strong>PCUF Games 2025: Northern University Shines Through Excellence and Sportsmanship</strong><br>
        </p>

        <p style="font-weight: bold">
          Wednesday, 14th May 2025
        </p>

        <p>PCUF Games 2025 proved to be a remarkable celebration of talent, teamwork, and competitive spirit, bringing together universities from across the region.</p>
        
        <p class="card-text details" style="font-size: 1.0rem;">
        Northern University, Nowshera proudly participated in a wide range of sporting and gaming events, showcasing outstanding performances and representing the institution with immense pride.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          The event began with a grand opening ceremony hosted by Northern University, Nowshera. Universities from different regions gathered to mark the beginning of this exciting sporting festival. The ceremony was honored by Chief Guest MPA Mian Umar, alongside the Assistant Commissioner Nowshera, District Sports Officer, District Youth Officer, and respected principals from various institutions. In his inspiring address, MPA Mian Umar highlighted the importance of youth development through sports and education, expressing his commitment to long-term collaboration with Northern University to make it a leading center of excellence in both academics and athletics.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Championships and Field Sports</strong><br>
          One of the biggest achievements for Northern University came in volleyball, where the <strong>Northern Knights emerged as Volleyball Champions</strong>. Through determination, unity, and exceptional teamwork, the players demonstrated remarkable skill throughout the tournament, bringing great honor to the university community. Northern University also participated enthusiastically in football and cricket competitions, where students displayed confidence, discipline, and strong sportsmanship during every match.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Racket and Table Sports</strong><br>
          The badminton competitions brought excitement and energy to the courts, featuring fast-paced rallies and powerful smashes as Northern University competed in both Men's Doubles and Women's Doubles matches against strong opponents from Qurtuba University and Abasyn University. Table Tennis competitions further showcased the talent of Northern University's athletes in Men's Singles, Men's Doubles, and Women's Doubles categories against competitive teams from Iqra University and Sarhad University.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Mind Games, Strategy, and Esports</strong><br>
          The intellectual side of the competition was equally represented through the Chess Tournament, where Northern University faced CECOS University in a battle of strategy, patience, and concentration. The Carrom Tournament added another layer of precision and quick decision-making against CECOS University, while the Ludo competition brought a unique combination of luck and strategy. A modern touch was added to the games through PUBG competitions, where students showcased their digital gaming, communication, and strategic planning skills in the rapidly growing arena of esports.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Commitment to Well-Rounded Education</strong><br>
          Throughout PCUF Games 2025, Northern University students consistently displayed dedication, resilience, and professionalism. The success of the Northern Knights, combined with strong performances across multiple disciplines, highlighted the university's commitment to nurturing well-rounded students by emphasizing leadership, teamwork, and personal growth. PCUF Games 2025 served as an excellent platform for building lifelong friendships, strengthening inter-university relationships, and empowering youth across the region.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;"><strong>Posted Under:</strong> Sports | Campus Life | Student Affairs | Youth Empowerment</p>
        <div class="d-flex justify-content-end">
          <a class="right-arrow-text fw-600 read-more" style="cursor: pointer; font-size: 0.9rem;" id="5">
            Read More <i class="fa fa-arrow-right ms-2"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
      <!-- News Item New-->

      <div class="row mb-4">
        <div class="news-item col-md-12" id="content-4">
          <div class="card news-card-body" style="padding: 10px;">
            <img src="assets/img/all-img/AHPC.jpeg" class="card-img-top4" alt="img"
              style="height: 200px; object-fit: cover;" />
            <div class="card-body" style="padding: 15px;">
              <div class="date-style" style="font-size: 1.0rem;">
                <h3 class="text-center">AHPC Visit</h3>
              </div>
              <p class="card-text summary" style="font-size: 1.3rem;">
                <strong>AHPC Delegation Visits Northern University for Allied Health Accreditation</strong><br>
              </p>

              <p style="font-weight: bold">
                Tuesday, 6th May 2025
              </p>
              <p class="card-text details" style="font-size: 1.0rem;">
                Northern University, Nowshera, proudly hosted a distinguished delegation from the <strong>Allied Health Professionals Council (AHPC)</strong> for a
                <strong>“zero visit”</strong>, a critical preliminary stage in the accreditation process for Allied Health degree programs. The visit marked a
                significant milestone in the university’s ongoing commitment to aligning its academic offerings with <strong>national standards of quality and professional
                  excellence</strong>.
              </p>
              <p>The purpose of the visit was to evaluate four undergraduate programs offered by the Department of Allied Health :</p>
              <p class="card-text details" style="font-size: 1.0rem;">
                <strong>
                  • BS Medical Laboratory Technology (MLT)<br>
                  • BS Radiology<br>
                  • BS Surgical Technology<br>
                  • BS Anesthesia Technology<br>
                </strong>

              </p>
              <p class="card-text details"><Strong>Distinguished Delegation and University Leadership</Strong></p>
              <p class="card-text details" style="font-size: 1.0rem;">
                The AHPC delegation included <strong>Dr. Aman Ullah (Principal, RCAHS), Mr. Hilal Jan,</strong> and <strong>Mr. Nazir Taj</strong> from the <strong>Health
                  Department, Government of Khyber Pakhtunkhwa</strong>. The visiting team was warmly received by Northern University’s senior management, including:

              </p>
              <p class="card-text details" style="font-size: 1.0rem;">

                <strong>• Mr. Taha Sawar,</strong> Pro-Rector and Member, Board of Trustees<br>
                <strong>• Ms. Mehik Ikram,</strong> Head of Department, Allied Health <br>
                <strong>• Dr. Syed Tahir Ali Shah, </strong><br>
                <strong>• Mr. Khurram Shahzad, </strong> Registrar<br>
                <strong>• Mr. Muhammad Ihsan,</strong> Additional Registrar<br>
              </p>
              <p class="card-text details"><strong>Institutional Overview and Academic Vision</strong></p>


              <p class="card-text details" style="font-size: 1.0rem;">
                During the visit, the delegation was provided with a comprehensive briefing on <strong>Northern University’s mission, vision, and academic contributions

                </strong> since its establishment in <strong>2002</strong>. Special emphasis was placed on the <strong>Department of Allied Health ,</strong> which
                holds the distinction of being the <strong>first university-level allied health department</strong> in the districts of <strong>Nowshera, Mardan, Swabi, and
                  Attock</strong>, reflecting the university’s leadership role in healthcare education in the region.
              </p>
              <p class="card-text details" style="font-size: 1.3rem;"><strong>AHPC Evaluation and Feedback</strong></p>
              <p class=" card-text details" style="font-size: 1.0rem;">
                Addressing the session,<strong> Dr. Aman Ullah</strong> highlighted AHPC’s commitment to maintaining <strong>high academic and professional standards</strong>
                in allied health education across Pakistan. He emphasized the importance of <strong>institutional readiness, modern laboratory facilities, qualified faculty,
                  and student protection policies</strong> as essential components of the accreditation process. He also appreciated Northern University’s efforts in
                strengthening its academic infrastructure.
              </p>
              <p class="card-text details" style="font-size: 1.0rem;">
                The delegation conducted a detailed tour of the university’s <strong>classrooms, laboratories, and student support facilities,</strong> carefully reviewing
                teaching resources, equipment, and learning environments. Constructive feedback and practical recommendations were shared to further enhance program readiness
                and quality assurance.
              </p>
              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Key Outcomes of the Visit</strong>
              </p>
              <p class="card-text details">
                Major highlights of the AHPC zero visit included:<br>
                • Evaluation of four undergraduate Allied Health programs<br>
                • Review of academic infrastructure and laboratory facilities<br>
                • Positive feedback on institutional preparedness<br>
                • Practical recommendations for strengthening accreditation readiness<br>
                • Reinforcement of quality assurance and student protection standards<br>

              </p>
              <p class="card-text details" style="font-size: 1.3rem">
                <strong> Commitment to Quality and Accreditation</strong>
              </p>
              <p class="card-text details" style="font-size: 1.0rem;">
                Northern University views the AHPC visit as a collaborative step toward achieving <strong> recognized accreditation and academic excellence</strong> in
                Allied Health . The university remains committed to continuous improvement, ensuring that its graduates benefit from <strong>quality education,
                  professional recognition, and enhanced employability</strong> at national and international levels.
              </p>
              <p class="card-text details" style="font-size: 1.0rem;">
                Northern University extends its sincere appreciation to the AHPC delegation for their valuable time, guidance, and support. The visit represents an important
                step forward in the university’s mission to serve as a <strong>center of excellence in allied health education</strong> for the region and beyond.
              </p>
              <p class="card-text details" style="font-size: 1.0rem;"><strong>Posted Under:</strong> Accreditation | Allied Health | Academic Affairs</p>
              <div class="d-flex justify-content-end">
                <a class="right-arrow-text fw-600 read-more" style="cursor: pointer; font-size: 0.9rem;" id="2">
                  Read More <i class="fa fa-arrow-right ms-2"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>


      <!-- News Item 1 NU UK Pak Synergy Project -->
      <div class="row mb-4">
        <div class="news-item col-md-12" id="content-4">
          <div class="card news-card-body" style="padding: 10px;">
            <!-- <img src="assets/img/all-img/HECVisit.webp" class="card-img-top4" alt="img"
              style="height: 200px; object-fit: cover;" /> -->
            <div class="card-body" style="padding: 15px;">
              <div class="date-style" style="font-size: 1.0rem;">
                <h3 class="text-center">Northern University UK-Pak Synergy Project</h3>
              </div>
              <p class="card-text summary" style="font-size: 1.3rem;">
                <strong>Northern University Forges Academic Alliance Through UK-Pak Synergy Project</strong><br>

              </p>
              <p><strong>Friday, 18th April 2025</strong></p>
              <p class="card-text details" style="font-size: 1.0rem;">

                Northern University proudly announced its participation in the <strong>UK–Pakistan Synergy Project,</strong> marking a historic achievement as the <strong>first
                  university in Khyber Pakhtunkhwa</strong> to establish a strategic international academic partnership under this prestigious initiative. Led by the <strong>
                  British Council,</strong> the UK–Pakistan Synergy Project aims to strengthen institutional collaboration between higher education institutions in the
                <strong>United Kingdom and Pakistan</strong>, with Northern University emerging as a prominent and proactive partner.
              </p>
              <p style="font-size: 1.0rem;">
                The partnership represents a significant step toward global academic engagement and focuses on <strong>three key strategic areas</strong> designed to enhance research
                capacity, academic development, and inclusivity.
              </p>
              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Key Areas of Collaboration</strong>

              </p>
              <p class="card-text details" style="font-size: 1.0rem;">
                The UK–Pakistan Synergy Project at Northern University is structured around the following core components:
              </p>
              <p class="card-text details" style="font-size: 1.0rem;">
                •<strong> Research Collaboration:</strong> Faculty members will engage in joint research initiatives with UK-based universities, with a strong emphasis on
                <strong> science, technology, and social sciences,</strong> promoting innovation and high-impact scholarly output.
                • <strong>Remote PhD Supervision Opportunities:</strong> The project introduces <strong>remote PhD supervision models,</strong> allowing research scholars
                to benefit from British academic expertise while remaining in Pakistan. This initiative enhances access to global mentorship and strengthens doctoral research
                standards.
                •<strong> Women’s Empowerment Initiatives:</strong> A central pillar of the partnership is the promotion of <strong>women’s participation and leadership in academia</strong>
                through targeted scholarships, research opportunities, and professional development programs for female researchers.

              </p>
              <p class="card-text details" style="font-size: 1.0rem;">
                <strong>Leadership Perspective</strong>Leadership Perspective
              </p>
              <p class="card-text details" style="font-size: 1.0rem;">
                Commenting on the achievement,<strong> Mr. Taha Sawar, Pro-Rector of Northern University,</strong> stated:</p>
              <p class="card-text details" style="font-size: 1.0rem;">
                “It gives me immense pleasure to collaborate on this important initiative. Northern University is
                committed to building meaningful international academic linkages that create long-term value for our faculty, researchers, and students.
                This partnership reflects our vision for academic excellence and global connectivity.”</p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Project Coordination and Implementation</strong>
              </p>
              <p class="card-text details" style="font-size: 1.0rem;">
                To ensure effective coordination and successful execution of project activities, the university has
                appointed <strong>Mr. Khalid Mehmood Zaman, Assistant Professor,</strong> as the <strong>official focal person</strong> for the UK–Pakistan Synergy Project.
                He will serve as the primary liaison between participating institutions and oversee the implementation of agreed initiatives.</p>
              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Key Outcomes and Impact</strong>
              </p>
              <p class="card-text details" style="font-size: 1.0rem;">
                highlights of Northern University’s participation in the UK–Pakistan Synergy Project include:</p>
              <p class="card-text details" style="font-size: 1.0rem;">
                • First university in Khyber Pakhtunkhwa to join the initiative
                • Establishment of formal academic linkages with UK institutions
                • Expanded access to international research collaboration
                • Introduction of innovative remote PhD supervision models
                • Dedicated focus on women’s empowerment in higher education

              </p>
              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Advancing Global Academic Engagement</strong>
              </p>
              <p class="card-text details" style="font-size: 1.0rem;">
                The UK–Pakistan Synergy Project brings together selected universities from both countries with the shared goal of <strong>knowledge exchange, teaching innovation, and
                  impactful research collaboration.</strong> Northern University’s inclusion in this initiative underscores its growing reputation as a forward-looking institution
                committed to internationalization, academic quality, and inclusive development.
              </p>
              <p class="card-text details" style="font-size: 1.0rem;">
                Northern University remains dedicated to strengthening its global partnerships and creating transformative opportunities that benefit its academic community
                and contribute to national and international knowledge advancement.
              </p>
              <p class="card-text details" style="font-size: 1.0rem;"><strong>Posted Under:</strong> International Collaboration | Research | Academia</p>

              <div class="d-flex justify-content-end">
                <a class="right-arrow-text fw-600 read-more" style="cursor: pointer; font-size: 0.9rem;" id="2">
                  Read More <i class="fa fa-arrow-right ms-2"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- BSN Launch -->

 <div class="row mb-4">
  <div class="news-item col-md-12" id="content-6">
    <div class="card news-card-body" style="padding: 10px;">
      <img src="assets/img/all-img/Bsn.webp" class="card-img-top4" alt="BSN Launch"
        style="height: 200px; object-fit: cover;" />
      <div class="card-body" style="padding: 15px;">
        <div class="date-style" style="font-size: 1.0rem;">
          <h3 class="text-center">BSN Launch</h3>
        </div>

        <p class="card-text summary" style="font-size: 1.3rem;">
          <strong>Shape Your Future in Healthcare with Northern University's Newly Launched BSN Program</strong><br>
        </p>

         <p style="font-weight: bold">
          Thursday, 13th March 2025
        </p>

        <p>
          Northern University proudly announces the launch of its Bachelor of Science in Nursing (BSN) program, offering students an exceptional opportunity to pursue a rewarding career in healthcare.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          As the only university in the districts of Mardan, Nowshera, and Swabi offering nursing education, Northern University is committed to providing high-quality academic and clinical training for future healthcare professionals.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          The BSN program is designed to equip students with the knowledge, practical skills, and professional values required to excel in modern healthcare environments. Through a combination of classroom learning and hands-on clinical experience, students will be prepared to meet the growing demand for qualified nurses both nationally and internationally.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Why Choose BS Nursing at Northern University?</strong><br>
          • Only nursing program offered by a university in Mardan, Nowshera, and Swabi districts.<br>
          • Experienced faculty and modern learning facilities.<br>
          • Comprehensive clinical and practical training.<br>
          • Excellent career opportunities in hospitals, clinics, and healthcare organizations.<br>
          • A pathway to advanced studies and professional growth in nursing.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Admission Test Information</strong><br>
          Admission Test for BS Nursing will be held on <strong>Sunday, 16th March 2025</strong>. Prospective students are encouraged to prepare well and arrive on time.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          Seats are limited, and interested candidates are advised to apply as early as possible to secure their place in this highly anticipated program.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          Join Northern University and begin your journey toward becoming a compassionate healthcare professional dedicated to serving communities and making a meaningful impact on lives.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Posted Under:</strong> Admissions | BS Nursing | Healthcare Education | Academic Programs
        </p>

        <div class="d-flex justify-content-end">
          <a class="right-arrow-text fw-600 read-more" style="cursor: pointer; font-size: 0.9rem;" id="6">
            Read More <i class="fa fa-arrow-right ms-2"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</div> 

      <!-- News Item: Northern University Hosts 92Startups & DawnFest Startup Competition in Nowshera -->
      <div class="row mb-4">
        <div class="news-item col-md-12" id="content-4">
          <div class="card news-card-body" style="padding: 10px;">
            <img src="assets/img/all-img/Startup.webp" class="card-img-top4" alt="img"
              style="height: 200px; object-fit: cover;" />
            <div class="card-body" style="padding: 15px;">

              <div class="date-style" style="font-size: 1.0rem;">
                <h3 class="text-center">92Startups & DawnFest Startup Competition</h3>
              </div>

              <p class="card-text summary" style="font-size: 1.3rem;">
                <strong>Northern University Hosts 92Startups & DawnFest Startup Competition in Nowshera</strong>
              </p>
              <p><strong>Tuesday, 18th February 2025</strong></p>

              <p style="font-size: 1.0rem;">
                Northern University, in collaboration with <strong>92Startups</strong>, successfully hosted the
                <strong>92Startups & DawnFest Startup Competition</strong>, the <strong>largest startup pitching event ever held in Nowshera</strong>.
              </p>
              <p class="card-text details">The event provided a dynamic platform for aspiring entrepreneurs to present innovative business ideas
                while engaging with <strong>investors, industry leaders, and startup mentors</strong>.
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                With strong support from <strong>Mr. Taha Sawar, Trustee and Pro-Rector of Northern University</strong>,
                the competition aimed to foster entrepreneurial talent by offering startups opportunities for
                <strong>mentorship, incubation, and investment</strong>. Participants demonstrated exceptional creativity
                and business acumen, setting a new benchmark for startup growth in the region.
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Distinguished Panel of Judges</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                The competition was evaluated by a renowned panel of judges with extensive industry experience:
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                • <strong>Umer Hadeed</strong> – CEO, The Collective / Ali Xeeshan Theatre Studio<br>
                • <strong>Muhammad Nabeel</strong> – Co-founder & CTO, Healthwire<br>
                • <strong>Imran Cheema</strong> – Serial Entrepreneur & CEO, Zemotify<br>
                • <strong>Rukhsh Ali</strong> – Product Lifecycle & Growth Manager, Cridio Studio<br>
                • <strong>Ahmad Raza Cheema</strong> – Director of Product Innovation & Strategy, CubeWP
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Impact on the Startup Ecosystem</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                This landmark competition represents a significant milestone in strengthening the
                <strong>startup ecosystem of Nowshera</strong>. By connecting emerging entrepreneurs with industry experts
                and investors, Northern University continues to position itself as a
                <strong>hub for innovation, leadership, and entrepreneurial development</strong>.
              </p>
              <p class="card-text details" style="font-size: 1.0rem;"><strong>Posted Under:</strong>Entrepreneurship | Innovation | Industry Linkages</p>

              <div class="d-flex justify-content-end">
                <a class="right-arrow-text fw-600 read-more" style="cursor: pointer; font-size: 0.9rem;">
                  Read More <i class="fa fa-arrow-right ms-2"></i>
                </a>
              </div>

            </div>
          </div>
        </div>
      </div>

      <!-- News Item: 13th Academic Council Meeting -->
      <div class="row mb-4">
        <div class="news-item col-md-12" id="content-7">
          <div class="card news-card-body" style="padding: 10px;">
            <div class="card-body" style="padding: 15px;">
              <img src="assets/img/all-img/AC meeting.webp" class="card-img-top4" alt="13th Academic Council Meeting at Northern University discussing academic developments"
                style="height: 200px; object-fit: cover;" />
              <div class="date-style" style="font-size: 1.0rem;">
                <h3 class="text-center">13th Academic Council Meeting</h3>
              </div>
              <p class="card-text summary" style="font-size: 1.3rem;">
                <strong>Northern University Expands Academic Offerings at 13th Academic Council Meeting</strong>
              </p>
              <p><strong>Monday, 27th January 2025</strong></p>

              <p class="card-text details" style="font-size: 1.0rem;">
                Northern University, Nowshera, convened its <strong>13th Meeting of the Academic Council</strong>,
                focusing on strategic academic growth, curriculum enhancement, and policy alignment with the
                <strong>Higher Education Commission (HEC)</strong>.
              </p>
              <p>The meeting was chaired by
                <strong>Prof. Dr. Syed Munawar Hussain Shah, Rector</strong>, and attended by representatives from the
                Board of Trustees, Board of Governors, Higher Education Department (HED), Pro-Rector, Registrar,
                Controller of Examinations, Deans, Heads of Departments, and other council members.
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Curriculum Advancements Aligned with HEC Standards</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                The Academic Council reviewed and approved curriculum advancements in accordance with
                <strong>HEC Graduate and Undergraduate Policies</strong>. These updates ensure the delivery of
                contemporary, high-quality education aligned with national academic standards.
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Approval of New Degree Programs</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                A major outcome of the meeting was the approval of several new undergraduate and graduate degree programs,
                expanding academic opportunities across health, technology, and science disciplines.
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                <strong>Graduate-Level Programs:</strong><br>
                • <strong>Master of Science in Computer Science (MSCS)</strong><br>
                • <strong>Doctor of Philosophy (PhD) in English</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                <strong>Undergraduate-Level Programs:</strong><br>
                • <strong>Bachelor of Science in Nursing</strong><br>
                • <strong>Bachelor of Science in Medical Laboratory Technology (MLT)</strong><br>
                • <strong>Bachelor of Science in Radiology</strong><br>
                • <strong>Bachelor of Science in Anesthesia Technology</strong><br>
                • <strong>Bachelor of Science in Surgical Technology</strong><br>
                • <strong>Associate Degree Program (ADP) in Mathematics</strong><br>
                • <strong>Bachelor of Science in Mathematics with Machine Learning</strong><br>
                • <strong>Bachelor of Science in Mathematics with Cyber Security</strong>
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Adoption of HEC Policies and Academic Reforms</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                To further enhance academic governance and student services, the Academic Council approved the adoption of key
                <strong>HEC policies</strong>, including the <strong>Fee Refund Policy</strong>,
                <strong>Postgraduate Admission Criteria</strong>, and <strong>Rules for the Award of Degrees</strong>.
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Expansion into the Health Sector</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                A landmark decision of the meeting was Northern University’s formal entry into the
                <strong>health sector</strong> with the launch of multiple healthcare-related degree programs.
                These initiatives aim to produce skilled professionals capable of meeting industry and societal needs.
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Commitment to Academic Excellence</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                The Academic Council reaffirmed Northern University’s commitment to
                <strong>academic excellence, policy-driven governance, and student-centered development</strong>.
                The strategic decisions taken during the meeting will play a vital role in strengthening the
                university’s academic framework and reputation.
              </p>
              <p class="card-text details" style="font-size: 1.0rem;"><strong>Posted Under:</strong>Academic Affairs | Policy & Governance | Curriculum Development</p>

              <div class="d-flex justify-content-end">
                <a class="right-arrow-text fw-600 read-more" style="cursor: pointer; font-size: 0.9rem;">
                  Read More <i class="fa fa-arrow-right ms-2"></i>
                </a>
              </div>

            </div>
          </div>
        </div>
      </div>

      <!-- HEAR VISIT -->

       <div class="row mb-4">
  <div class="news-item col-md-12" id="content-6">
    <div class="card news-card-body" style="padding: 10px;">
      <img src="assets/img/all-img/HEAR Visit.webp" class="card-img-top4"
        alt="HERA KP Delegation Visit"
        style="height: 200px; object-fit: cover;" />

      <div class="card-body" style="padding: 15px;">
        <div class="date-style" style="font-size: 1.0rem;">
          <h3 class="text-center">HERA KP Delegation Visit</h3>
        </div>

        <p class="card-text summary" style="font-size: 1.3rem;">
          <strong>Northern University Hosts HERA KP Delegation for Inspection of Nursing & Allied Health Departments</strong><br>
        </p>

        <p style="font-weight: bold">
          Tuesday, 26th November 2024
        </p>

        <p>
          Northern University proudly welcomed a distinguished delegation from the Higher Education Regulatory Authority (HERA) Khyber Pakhtunkhwa for a comprehensive inspection visit focused on the newly established Departments of Nursing and Allied Health Sciences.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          The visit marked an important milestone in the university’s continuous pursuit of academic excellence and institutional development. The delegation was warmly received by university leadership, faculty members, and administrative staff, who provided a detailed overview of the university’s vision, academic programs, and future growth plans.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          During the inspection, members of the HERA KP delegation conducted a thorough assessment of the infrastructure, academic facilities, laboratories, classrooms, and clinical training resources established for the Nursing and Allied Health departments. The team also reviewed the university’s compliance with regulatory standards and quality assurance requirements.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Commitment to Quality Healthcare Education</strong><br>
          Northern University showcased its commitment to producing competent healthcare professionals by presenting modern teaching facilities, qualified faculty members, and industry-relevant curricula designed to meet national and international educational standards.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Academic Excellence and Institutional Growth</strong><br>
          Discussions during the visit focused on academic quality assurance, student support services, faculty development, governance structures, and future opportunities for program enhancement. The delegation appreciated the university’s dedication to fostering an environment that promotes learning, innovation, and professional growth.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Empowering Nowshera and Pakistan</strong><br>
          The establishment of the Nursing and Allied Health Departments reflects Northern University’s mission to empower Nowshera and Pakistan through accessible, high-quality education. These programs aim to prepare graduates who can effectively contribute to the healthcare sector and serve their communities with professionalism and compassion.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          The successful inspection reinforced Northern University’s commitment to maintaining excellence in academics and operations. The university extends its sincere gratitude to the HERA KP delegation for their valuable guidance and continued support in strengthening higher education across the region.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Posted Under:</strong> Academic Excellence | HERA KP | Nursing Department | Allied Health Sciences | University News
        </p>

        <div class="d-flex justify-content-end">
          <a class="right-arrow-text fw-600 read-more"
            style="cursor: pointer; font-size: 0.9rem;" id="6">
            Read More <i class="fa fa-arrow-right ms-2"></i>
          </a>
        </div>

      </div>
    </div>
  </div>
</div> 

<!-- Spring Plantation drive -->
      <!-- <div class="row mb-4">
  <div class="news-item col-md-12" id="content-6">
    <div class="card news-card-body" style="padding: 10px;">
      <img src="assets/img/all-img/gm.webp" class="card-img-top4"
        alt="Spring 2023 Plantation Drive"
        style="height: auto; object-fit: cover;" />

      <div class="card-body" style="padding: 15px;">
        <div class="date-style" style="font-size: 1.0rem;">
          <h3 class="text-center">Spring 2023 Plantation Drive</h3>
        </div>

        <p class="card-text summary" style="font-size: 1.3rem;">
          <strong>Northern University Leads the Way in Sustainability with Spring 2023 Plantation Drive</strong><br>
        </p>

        <p style="font-weight: bold">
          25 june 2023
        </p>

        <p>
          Rooted in sustainability, KPK’s highest-ranked UI Green Metric university,
          Northern University took a significant step towards a greener future through
          its Spring 2023 Plantation Drive.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          Northern University continues to demonstrate its commitment to environmental
          sustainability by actively promoting green initiatives across campus.
          The Spring 2023 Plantation Drive brought together students, faculty,
          and staff members in a collective effort to enhance the university’s
          green landscape and contribute to environmental conservation.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Promoting Environmental Responsibility</strong><br>
          The plantation campaign was organized to create awareness about the
          importance of trees and their role in combating climate change.
          Participants enthusiastically planted a variety of trees and plants,
          helping improve air quality, support biodiversity, and beautify the campus environment.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>A Culture of Sustainability</strong><br>
          Sustainability remains at the heart of Northern University’s mission.
          Through initiatives such as plantation drives, the university encourages
          students to become responsible environmental stewards and take active roles
          in preserving natural resources for future generations.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Building a Greener Future</strong><br>
          Every tree planted during the campaign symbolizes Northern University’s
          commitment to creating a healthier and more sustainable future.
          The drive reflects the institution’s dedication to environmental leadership,
          which has earned it recognition as KPK’s top-ranked university in the
          UI Green Metric rankings.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Leading by Example</strong><br>
          By integrating sustainability into both academic and campus activities,
          Northern University continues to inspire its community and set a benchmark
          for other institutions. The Spring 2023 Plantation Drive stands as a testament
          to the university’s vision of fostering a greener, cleaner, and more sustainable world.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Posted Under:</strong> Sustainability | Environment | Campus Life | Green Initiatives
        </p>

        <div class="d-flex justify-content-end">
          <a class="right-arrow-text fw-600 read-more"
            style="cursor: pointer; font-size: 0.9rem;" id="6">
            Read More <i class="fa fa-arrow-right ms-2"></i>
          </a>
        </div>

      </div>
    </div>
  </div>
</div> -->

<div class="row mb-4">
  <div class="news-item col-md-12" id="content-6">
    <div class="card news-card-body" style="padding: 10px;">
      <img src="assets/img/all-img/gm.webp" class="card-img-top4"
        alt="Spring 2023 Plantation Drive"
        style="height: auto; object-fit: cover;" />

      <div class="card-body" style="padding: 15px;">
        <div class="date-style" style="font-size: 1.0rem;">
          <h3 class="text-center">Plantation Drive & Sustainability</h3>
        </div>

      <p class="card-text summary" style="font-size: 1.3rem;">
        <strong>Northern University: Pioneering Sustainability, Strides Towards a Greener Future with its Plantation Drive</strong><br>
      </p>

      <p style="font-weight: bold">
         Sunday, 25th June 2023
      </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          Northern University took a step towards a greener future with its plantation drive.
          Northern University continues to demonstrate its commitment to environmental
          sustainability by actively promoting green initiatives across campus.
          The Plantation Drive brought together students, faculty,
          and staff members in a collective effort to enhance the university’s
          green landscape and contribute to environmental conservation.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Promoting Environmental Responsibility</strong><br>
          The plantation campaign was organized to create awareness about the
          importance of trees and their role in combating climate change.
          Participants enthusiastically planted a variety of trees and plants,
          helping improve air quality, support biodiversity, and beautify the campus environment.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>A Culture of Sustainability</strong><br>
          Sustainability remains at the heart of Northern University’s mission.
          Through initiatives such as plantation drives, the university encourages
          students to become responsible environmental stewards and take active roles
          in preserving natural resources for future generations.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Building a Greener Future</strong><br>
          Every tree planted during the campaign symbolizes Northern University’s
          commitment to creating a healthier and more sustainable future.
          The drive reflects the institution’s dedication to environmental leadership
          and its continuous efforts to integrate sustainability across the campus.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Leading by Example</strong><br>
          By integrating sustainability into both academic and campus activities,
          Northern University continues to inspire its community and set a benchmark
          for other institutions. The Plantation Drive stands as a testament
          to the university’s vision of fostering a greener, cleaner, and more sustainable world.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Posted Under:</strong> Sustainability | Environment | Campus Life | Green Initiatives
        </p>

        <div class="d-flex justify-content-end">
          <a class="right-arrow-text fw-600 read-more"
            style="cursor: pointer; font-size: 0.9rem;" id="6">
            Read More <i class="fa fa-arrow-right ms-2"></i>
          </a>
        </div>

      </div>
    </div>
  </div>
</div>

      <!-- ---------------------------------------------------- -->
      <!-- News Item: HEC Delegation Visit -->
      <div class="row mb-4">
        <div class="news-item col-md-12" id="content-10">
          <div class="card news-card-body" style="padding: 10px;">
            <div class="card-body" style="padding: 15px;">
              <img src="assets/img/all-img/HECVisit.webp" class="card-img-top4" alt="HEC officials visiting Northern University for quality assurance and collaboration"
                style="height: 200px; object-fit: cover;" />
              <div class="date-style" style="font-size: 1.0rem;">
                <h3 class="text-center">HEC Delegation Visit</h3>
              </div>
              <p class="card-text summary" style="font-size: 1.3rem;">
                <strong>Higher Education Commission (HEC) Delegation Visits Northern University</strong>
              </p>

              <p><strong>3rd to 5th January 2018</strong></p>

              <p style="font-size: 1.0rem;">
                An exclusive delegation from the <strong>Higher Education Commission (HEC)</strong> undertook a
                formal visit to <strong>Northern University</strong> from <strong>3rd to 5th January 2018</strong>.</p>
              <p class="card-text summary">
                The visit focused on a comprehensive review of the university’s
                <strong>academic, administrative, and research activities</strong>.
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Purpose of the Visit</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                The HEC delegation conducted an in-depth assessment aimed at evaluating institutional practices,
                academic quality, governance mechanisms, and research infrastructure. The visit served as an
                important step toward strengthening alignment with <strong>national higher education standards</strong>.
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Strengthening Institutional Collaboration</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                This engagement highlighted a shared commitment between the <strong>HEC</strong> and
                <strong>Northern University</strong> to enhance collaboration, mutual understanding, and continuous
                improvement in higher education practices across Pakistan.
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Commitment to Quality and Standards</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                Northern University views the HEC visit as a significant milestone in its journey toward
                <strong>academic excellence, institutional transparency, and quality assurance</strong>.
                The university remains committed to adopting best practices that support sustainable growth
                and high academic standards.
              </p>
              <p class="card-text details" style="font-size: 1.0rem;"><strong>Posted Under:</strong>Regulatory Affairs | Academic Quality | Institutional Development</p>

              <div class="d-flex justify-content-end">
                <a class="right-arrow-text fw-600 read-more" style="cursor: pointer; font-size: 0.9rem;">
                  Read More <i class="fa fa-arrow-right ms-2"></i>
                </a>
              </div>

            </div>
          </div>
        </div>
      </div>
      <!-- ------------------------------------------------------------------- -->
      <!-- News Item: New Bachelor’s Degree Programs -->
      <div class="row mb-4">
        <div class="news-item col-md-12" id="content-9">
          <div class="card news-card-body" style="padding: 10px;">
            <img src="assets/img/all-img/convo2.webp" class="card-img-top" alt="Announcement of new degree programs at Northern University for academic session"
              style="height: 200px; object-fit: cover;" />
            <div class="card-body" style="padding: 15px;">

              <div class="date-style" style="font-size: 1.0rem;">
                <h3 class="text-center">New Bachelor’s Degree Programs</h3>
              </div>

              <p class="card-text summary" style="font-size: 1.3rem;">
                <strong>Northern University Introduces New Bachelor’s Degree Programs</strong>
              </p>

              <p><strong>Academic Year 2018–2019</strong></p>

              <p style="font-size: 1.0rem;">
                In the <strong>Academic Year 2018–2019</strong>, Northern University introduced a new range of
                <strong>Bachelor of Science (BS)</strong> degree programs, reaffirming its commitment to providing
                diverse, high-quality educational opportunities that meet evolving academic and professional demands.
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Newly Introduced BS Programs</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                The newly launched programs were thoughtfully designed to cater to a wide range of academic interests
                and career aspirations across humanities, social sciences, and natural sciences.
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                • <strong>BS Urdu</strong><br>
                • <strong>BS Mathematics</strong><br>
                • <strong>BS Environmental Sciences</strong><br>
                • <strong>BS Pakistan Studies</strong><br>
                • <strong>BS Political Science</strong><br>
                • <strong>BS Psychology</strong>
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Expanding Academic Horizons</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                The introduction of these programs reflects Northern University’s strategic focus on
                <strong>academic diversity, interdisciplinary learning, and student-centered education</strong>.
                These degree offerings aim to equip students with critical thinking, analytical skills, and
                subject-specific expertise required for successful careers and higher studies.
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Commitment to Quality Education</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                Northern University remains dedicated to continuously enhancing its academic portfolio in line with
                national standards and global best practices. The launch of new Bachelor’s degree programs marks
                another step toward strengthening the university’s role in shaping future leaders and professionals.
              </p>
              <p class="card-text details" style="font-size: 1.0rem;"><strong>Posted Under:</strong>Academic Affairs | Program Development | Undergraduate Studies</p>

              <div class="d-flex justify-content-end">
                <a class="right-arrow-text fw-600 read-more" style="cursor: pointer; font-size: 0.9rem;">
                  Read More <i class="fa fa-arrow-right ms-2"></i>
                </a>
              </div>

            </div>
          </div>
        </div>
      </div>
      <!-- ------------------------------------------ -->
      <!-- News Item: Board of Governors Meeting -->
      <div class="row mb-4">
        <div class="news-item col-md-12" id="content-11">
          <div class="card news-card-body" style="padding: 10px;">
            <img src="assets/img/all-img/BOG.webp" class="card-img-top3" alt="Board of Governors Meeting held at Northern University to discuss strategic plans" />
            <div class="card-body" style="padding: 15px;">

              <div class="date-style" style="font-size: 1.0rem;">
                <h3 class="text-center">Board of Governors Meeting</h3>
              </div>

              <p class="card-text summary" style="font-size: 1.3rem;">
                <strong>Northern University Holds Board of Governors Meeting</strong>
              </p>

              <p style="font-size: 1.0rem;">
                Northern University convened a meeting of its <strong>Board of Governors</strong>,
                bringing together senior leadership and key stakeholders to deliberate on
                strategic, academic, and administrative matters essential to the institution’s continued growth.
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Key Agenda Items</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                The Board reviewed a wide range of agenda items, including
                <strong>academic program development, infrastructure planning, and financial oversight</strong>,
                with a focus on strengthening governance and institutional sustainability.
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Review of Institutional Progress</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                Members examined progress reports from various departments, acknowledging
                achievements and identifying areas for improvement to ensure the delivery of
                <strong>quality education and effective administrative support</strong>.
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Strategic Direction and Governance</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                The meeting served as an important platform for
                <strong>strategic decision-making, policy guidance, and long-term planning</strong>,
                enabling the university to address current challenges and explore future opportunities.
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Commitment to Excellence</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                Northern University remains committed to excellence in governance and academic delivery.
                The Board of Governors continues to play a vital role in supporting the university’s
                <strong>mission, vision, and institutional development</strong>.
              </p>
              <p class="card-text details" style="font-size: 1.0rem;"><strong>Posted Under:</strong>Governance | Strategic Planning | Institutional Development
              </p>
              <div class="d-flex justify-content-end">
                <a class="right-arrow-text fw-600 read-more" style="cursor: pointer; font-size: 0.9rem;">
                  Read More <i class="fa fa-arrow-right ms-2"></i>
                </a>
              </div>

            </div>
          </div>
        </div>
      </div>




      <!-- News Item: Green Metrics Result -->
      <!-- <div class="row mb-4">
        <div class="news-item col-md-12" id="content-green-metrics">
          <div class="card news-card-body" style="padding: 10px;"> -->
      <!-- <img src="assets/img/all-img/GreenMetrics.jpeg" class="card-img-top4" alt="Green Metrics Result"
              style="height: 200px; object-fit: cover;" /> -->

      <!-- <div class="card-body" style="padding: 15px;">
              <div class="date-style" style="font-size: 1.0rem;">
                <h3 class="text-center">Green Metrics Result</h3>
              </div>

              <p class="card-text summary" style="font-size: 1.3rem;">
                <strong>Northern University Ranked #1 Private University in Khyber Pakhtunkhwa in Green Metrics</strong>
              </p> -->

      <!-- <p style="font-weight: bold;">2024</p> -->

      <!-- <p class="card-text summary" style="font-size: 1.0rem;">
                Northern University, Nowshera has achieved a significant milestone by securing the
                <strong>#1 ranking among private universities in Khyber Pakhtunkhwa</strong> in the
                <strong>Green Metrics ranking</strong>. The result reflects the university’s continued
                efforts toward environmental sustainability and eco-friendly campus development.
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Commitment to Sustainability</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                The Green Metrics evaluation assesses institutions based on indicators such as
                <strong>energy efficiency, waste management, water conservation, green spaces, and
                  sustainability policies</strong>. Northern University’s performance across these areas
                highlights its institutional commitment to responsible environmental practices.
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Institutional Support and Planning</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                The achievement reflects coordinated efforts by the university administration, faculty,
                and students. Under the guidance of
                <strong>Mr. Taha Sawar, Pro-Rector and Member, Board of Trustees</strong>, Northern University
                continues to integrate sustainability initiatives into campus planning and operations.
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Key Highlights of the Ranking</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                • Ranked #1 private university in Khyber Pakhtunkhwa<br>
                • Recognition for environmental sustainability initiatives<br>
                • Strong performance in green infrastructure and campus management<br>
                • Promotion of eco-friendly policies and practices<br>
                • Active student and faculty participation in sustainability programs
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Moving Forward</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                Northern University views this recognition as encouragement to further strengthen its
                sustainability goals. The university remains committed to adopting innovative solutions
                that promote environmental responsibility and contribute to a greener future.
              </p>
              <p class="card-text details" style="font-size: 0.95rem; margin-bottom: 8px;">
                <strong>Posted Under:</strong> Rankings | Sustainability | Institutional Achievements
              </p>


              <div class="d-flex justify-content-end">
                <a class="right-arrow-text fw-600 read-more" style="cursor: pointer; font-size: 0.9rem;">
                  Read More <i class="fa fa-arrow-right ms-2"></i>
                </a>
              </div>

            </div>
          </div>
        </div>
      </div>
 -->

     

      <!-- News Item: MSCS NOC -->
      <!-- <div class="row mb-4">
        <div class="news-item col-md-12" id="content-mscs">
          <div class="card news-card-body" style="padding: 10px;"> -->
      <!-- <img src="assets/img/all-img/MSCS.jpg" class="card-img-top4" alt="img"
              style="height: 200px; object-fit: cover;" /> -->
      <!-- <div class="card-body">

              <h3 class="text-center">MSCS NOC</h3>

              <p class="card-text summary" style="font-size: 1.3rem;">
                <strong>Northern University Receives NOC for MS Computer Science Program</strong>
              </p>
 -->
      <!-- <p style="font-weight: bold;">Thursday, 20 March 2025</p> -->
      <!-- 
              <p class="card-text summary">
                Northern University received the <strong>No Objection Certificate (NOC)</strong>
                for its <strong>MS Computer Science (MSCS)</strong> program, confirming compliance
                with <strong>HEC standards</strong>.
              </p>

              <p class="card-text details">
                The approval was granted under the academic leadership of
                <strong>Mr. Taha Sawar, Pro-Rector</strong>.
              </p>
              <p class="card-text details" style="font-size: 0.95rem; margin-bottom: 8px;">
                <strong>Posted Under:</strong> Academics | NOC Approval | Graduate Programs
              </p>


              <div class="d-flex justify-content-end">
                <a class="right-arrow-text fw-600 read-more">Read More <i class="fa fa-arrow-right ms-2"></i></a>
              </div>

            </div>
          </div>
        </div>
      </div> -->

      <!-- News Item: PhD NOC -->
      <!-- <div class="row mb-4">
        <div class="news-item col-md-12" id="content-phd-noc">
          <div class="card news-card-body" style="padding: 10px;"> -->
      <!-- <img src="assets/img/all-img/PhDNOC.jpeg" class="card-img-top4" alt="PhD NOC"
              style="height: 200px; object-fit: cover;" /> -->
      <!-- 
            <div class="card-body" style="padding: 15px;">
              <div class="date-style" style="font-size: 1.0rem;">
                <h3 class="text-center">PhD NOC Approval</h3>
              </div>

              <p class="card-text summary" style="font-size: 1.3rem;">
                <strong>Higher Education Commission Grants NOC for PhD Programs at Northern University</strong>
              </p> -->
      <!-- 
              <p style="font-weight: bold;">Wednesday, 22 May 2025</p> -->
      <!-- 
              <p class="card-text summary" style="font-size: 1.0rem;">
                Northern University, Nowshera has achieved a significant academic milestone with the
                approval of <strong>No Objection Certificates (NOCs)</strong> from the
                <strong>Higher Education Commission (HEC)</strong> for the launch of two doctoral programs.
                This approval reflects the university’s growing research capacity and commitment to
                <strong>advanced academic excellence</strong>.
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Approved PhD Programs</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                The following PhD programs have been granted NOC approval:
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                <strong>
                  • PhD English Linguistics<br>
                  • PhD Mathematics
                </strong>
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Academic Readiness and Evaluation</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                The approval process involved a detailed assessment of <strong>faculty qualifications,
                  research facilities, curriculum framework, governance structure, and quality assurance
                  mechanisms</strong>. Northern University successfully met all criteria set by HEC for
                doctoral-level education.
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Institutional Leadership and Vision</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                Under the academic leadership of <strong>Mr. Taha Sawar, Pro-Rector and Member Board of Trustees</strong>,
                Northern University continues to expand its postgraduate and doctoral offerings in line
                with national higher education priorities.
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Key Outcomes</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                • Approval of two PhD programs by HEC<br>
                • Strengthening of research culture at Northern University<br>
                • Expansion of doctoral-level academic opportunities<br>
                • Alignment with national research and development goals
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Commitment to Research Excellence</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                The granting of these NOCs marks another step forward in Northern University’s mission to
                become a <strong>research-driven institution</strong>. The university remains committed to
                producing high-quality research, fostering scholarly innovation, and contributing
                meaningfully to national and global academic communities.
              </p>
              <p class="card-text details" style="font-size: 0.95rem; margin-bottom: 8px;">
                <strong>Posted Under:</strong> Academics | NOC Approval | Doctoral Programs
              </p>


              <div class="d-flex justify-content-end">
                <a class="right-arrow-text fw-600 read-more" style="cursor: pointer; font-size: 0.9rem;">
                  Read More <i class="fa fa-arrow-right ms-2"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div> -->


      <!-- <div class="row mb-4">
  <div class="news-item col-md-12" id="content-6">
    <div class="card news-card-body" style="padding: 10px;">
      <img src="assets/img/all-img/gm.webp" class="card-img-top4"
        alt="Spring 2023 Plantation Drive"
        style="height: auto; object-fit: cover;" />

      <div class="card-body" style="padding: 15px;">
        <div class="date-style" style="font-size: 1.0rem;">
          <h3 class="text-center">Spring 2023 Plantation Drive</h3>
        </div>

        <p class="card-text summary" style="font-size: 1.3rem;">
          <strong>Northern University Leads the Way in Sustainability with Spring 2023 Plantation Drive</strong><br>
        </p>

        <p style="font-weight: bold">
          25 june 2023
        </p>

        <p>
          Rooted in sustainability, KPK’s highest-ranked UI Green Metric university,
          Northern University took a significant step towards a greener future through
          its Spring 2023 Plantation Drive.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          Northern University continues to demonstrate its commitment to environmental
          sustainability by actively promoting green initiatives across campus.
          The Spring 2023 Plantation Drive brought together students, faculty,
          and staff members in a collective effort to enhance the university’s
          green landscape and contribute to environmental conservation.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Promoting Environmental Responsibility</strong><br>
          The plantation campaign was organized to create awareness about the
          importance of trees and their role in combating climate change.
          Participants enthusiastically planted a variety of trees and plants,
          helping improve air quality, support biodiversity, and beautify the campus environment.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>A Culture of Sustainability</strong><br>
          Sustainability remains at the heart of Northern University’s mission.
          Through initiatives such as plantation drives, the university encourages
          students to become responsible environmental stewards and take active roles
          in preserving natural resources for future generations.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Building a Greener Future</strong><br>
          Every tree planted during the campaign symbolizes Northern University’s
          commitment to creating a healthier and more sustainable future.
          The drive reflects the institution’s dedication to environmental leadership,
          which has earned it recognition as KPK’s top-ranked university in the
          UI Green Metric rankings.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Leading by Example</strong><br>
          By integrating sustainability into both academic and campus activities,
          Northern University continues to inspire its community and set a benchmark
          for other institutions. The Spring 2023 Plantation Drive stands as a testament
          to the university’s vision of fostering a greener, cleaner, and more sustainable world.
        </p>

        <p class="card-text details" style="font-size: 1.0rem;">
          <strong>Posted Under:</strong> Sustainability | Environment | Campus Life | Green Initiatives
        </p>

        <div class="d-flex justify-content-end">
          <a class="right-arrow-text fw-600 read-more"
            style="cursor: pointer; font-size: 0.9rem;" id="6">
            Read More <i class="fa fa-arrow-right ms-2"></i>
          </a>
        </div>

      </div>
    </div>
  </div>
</div> -->

      <!-- News Item: PNMC Visit -->
      <!-- <div class="row mb-4">
        <div class="news-item col-md-12" id="content-pnmc">
          <div class="card news-card-body" style="padding: 10px;"> 
      <img src="assets/img/all-img/PNMC.jpeg" class="card-img-top4" alt="PNMC Visit"
              style="height: 200px; object-fit: cover;" />
      
            <div class="card-body" style="padding: 15px;">
              <div class="date-style" style="font-size: 1.0rem;">
                <h3 class="text-center">PNMC Visit</h3>
              </div>

              <p class="card-text summary" style="font-size: 1.3rem;">
                <strong>PNMC Delegation Visits Northern University for BS Nursing Program Review</strong>
              </p>

      <p style="font-weight: bold;">Monday, 20 May 2025</p>

       <p class="card-text summary" style="font-size: 1.0rem;">
                Northern University, Nowshera hosted a delegation from the
                <strong>Pakistan Nursing and Midwifery Council (PNMC)</strong> as part of the official
                inspection and evaluation process for the <strong>Bachelor of Science in Nursing (BSN)</strong>
                program. The visit reflects the university’s commitment to ensuring compliance with
                <strong>national nursing education standards</strong>.
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Purpose of the Visit</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                The PNMC delegation conducted a comprehensive review of academic, clinical, and
                infrastructural arrangements required for the successful launch and operation of the
                BS Nursing program.
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Delegation and University Representation</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                The visiting team interacted with Northern University’s academic and administrative
                leadership, including <strong>Mr. Taha Sawar, Pro-Rector and Member, Board of Trustees</strong>,
                along with senior faculty members and administrative officials associated with the
                Nursing program.
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Facilities Review and Academic Assessment</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                During the visit, the delegation inspected <strong>classrooms, nursing laboratories,
                  skills labs, clinical arrangements, faculty credentials, and student support facilities</strong>.
                The evaluation focused on institutional readiness, curriculum alignment, and compliance
                with PNMC regulations.
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Key Outcomes of the Visit</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                • Review of BS Nursing academic framework<br>
                • Assessment of laboratory and clinical facilities<br>
                • Evaluation of faculty qualifications<br>
                • Feedback on institutional preparedness<br>
                • Guidance for meeting PNMC accreditation requirements
              </p>

              <p class="card-text details" style="font-size: 1.3rem;">
                <strong>Commitment to Nursing Education</strong>
              </p>

              <p class="card-text details" style="font-size: 1.0rem;">
                Northern University considers the PNMC visit an important step toward strengthening
                healthcare education. The university remains committed to offering
                <strong>quality nursing education, professional training, and accredited academic programs</strong>
                that meet national healthcare needs.
              </p>
              <p class="card-text details" style="font-size: 0.95rem; margin-bottom: 8px;">
                <strong>Posted Under:</strong> Accreditation | Nursing | Academic Affairs
              </p>
              <div class="d-flex justify-content-end">
                <a class="right-arrow-text fw-600 read-more" style="cursor: pointer; font-size: 0.9rem;">
                  Read More <i class="fa fa-arrow-right ms-2"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div> -->

    </div>
  </main>
  <a href="https://wa.me/+923115373846" class="whatsapp-icon" target="_blank" title="Chat with us on WhatsApp">
    <img src="assets1/icons/whatsapp1.png" alt="WhatsApp">
  </a>


  <?php include 'footer.php'; ?>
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
      $('.preloader').fadeOut('fast');
    }

    function scrollToContent(articleNumber) {
      var contentId = '#content-' + articleNumber;
      var $content = $(contentId);

      // Check if the content element exists
      if ($content.length) {
        // Adjust scrollTop to account for overshooting (e.g., subtracting 50 pixels)
        var scrollOffset = $content.offset().top - 100; // Adjust the 50px as needed

        $('html, body').animate({
          scrollTop: scrollOffset
        }, 500); // Adjust duration for smooth scroll
      } else {
        console.error("Content section " + contentId + " not found.");
      }
    }

    $(document).ready(function() {
      setTimeout(hideLoader, 200);

      // Get the Article parameter from the URL
      var urlParams = new URLSearchParams(window.location.search);
      var articleParam = urlParams.get('Article'); // Correct the typo here

      // If the Article parameter is present, scroll to the respective content section
      if (articleParam) {
        scrollToContent(articleParam);
      }

      $('.read-more').click(function(e) {
        e.preventDefault();

        var $this = $(this);
        var $details = $this.closest('.news-item').find('.details');

        // Slide up all other details sections
        $('.news-item').not($this.closest('.news-item')).find('.details').removeClass('expanded').slideUp({
          duration: 300,
          complete: function() {
            $(this).css('max-height', 'auto'); // Reset max-height after sliding up
          }
        });
        $('.news-item').not($this.closest('.news-item')).find('.read-more').text('Read More');

        // Toggle the clicked details section
        if ($details.hasClass('expanded')) {
          $details.removeClass('expanded').slideUp({
            duration: 300,
            complete: function() {
              $(this).css('max-height', 'auto'); // Reset max-height after sliding up
            }
          });
          $this.html('Read More <i class="fa fa-arrow-right ms-2"></i>');
        } else {
          $details.addClass('expanded').slideDown({
            duration: 300,
            complete: function() {
              $(this).css('max-height', 'auto'); // Set a large value to ensure full expansion
            }
          });
          $this.html('Read Less <i class="fa fa-arrow-left ms-2"></i>');
        }
      });
    });
  </script>



</body>

</html>