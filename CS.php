<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="robots" content="index, follow">
  <meta name="language" content="English">

  <meta name="description"
    content="Join the Department of Computer Science at Northern University Nowshera. Offering BSCS, Software Engineering, AI, Cyber Security, Data Science & IT programs.">
  <meta name="keywords"
    content="Department of Computer Science, BSCS, Software Engineering, IT, Northern University Nowshera, BS Computer Science, MSCS, NU Pakistan, AI, Programming, Web Development, Cyber Security, Data Science">
  <title>Department of Computer Science | Northern University</title>

  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Northern University">
  <meta property="og:title" content="Department of Computer Science | Northern University Nowshera">
  <meta property="og:description"
    content="Study Computer Science, Software Engineering, AI, Cyber Security and Data Science at Northern University's Department of Computer Science.">
  <meta property="og:image" content="https://www.northern.edu.pk/assets/img/all-img/logo.webp">

  <link rel=icon href="assets/img/about/Whitelogo.webp" sizes="30x30" type="image/png">
  <link rel=apple-touch-icon href="assets/img/all-img/logo.webp">

  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/animate.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

  <style>
    /* ---------- preloader & animations (unchanged) ---------- */
    @keyframes float {
      0% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
      100% { transform: translateY(0); }
    }

    .whatsapp-icon {
      position: fixed;
      right: 20px;
      bottom: 20px;
      border-radius: 50%;
      padding: 10px;
      z-index: 1000;
      transition: transform 0.3s ease;
      animation: float 3s ease-in-out infinite;
    }
    .whatsapp-icon img { width: 60px; height: auto; transition: transform 0.3s ease; }
    .whatsapp-icon:hover { transform: scale(1.2); }
    .whatsapp-icon:hover img { transform: scale(1.2); }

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
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    .white-icon { color: white; }
    .enhanced-logo img { width: 150px; height: auto; }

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

    #eng-container {
      line-height: 1.6;
      max-width: 1180px;
      margin: 0 auto;
      padding: 30px;
      background-color: white;
    }

    .best-deal { background-color: transparent !important; padding: 100px 0px; }

    /* responsive styles (unchanged) */
    @media (min-width: 768px) and (max-width: 991px) {
      #eng-container { padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); margin-top: 25px; width: 730px; }
      #eng-container p { font-size: 18px !important; }
      .fixed-navbar { border-bottom: 2px solid #3e4095; position: fixed; top: 0; left: 0; background-color: white; padding: 10px 20px; z-index: 1000; margin-top: -30px; margin-left: -30px; width: 115% !important; }
    }
    @media (max-width: 768px) {
      .apply-now-btn { font-size: 16px !important; padding: 25px 40px !important; margin-right: 105px !important; margin-top: 50px !important; }
      .footer-area, .custom-container-footer { padding-left: 10px !important; padding-right: 10px !important; }
      .widget_about .details, .widget_nav_menu, .widget_contact { text-align: center !important; }
      #eng-container { padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); margin-top: 25px; width: 100%; }
      #eng-container p { font-size: 16px !important; }
    }
    @media (max-width: 480px) {
      .fixed-navbar { border-bottom: 2px solid #3e4095; position: fixed; top: 0; left: 0; background-color: white; padding: 10px 20px; z-index: 1000; margin-top: -30px; margin-left: -30px; width: 115% !important; }
      #main-head { font-size: 24px !important; }
      #eng-container { padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); margin-top: 25px; width: 100%; }
      #eng-container p { font-size: 16px !important; }
    }
    @media (max-width: 400px) {
      #main-head { font-size: 24px !important; }
      #eng-container { padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); margin-top: 25px; width: 100%; }
    }
    @media (max-width: 380px) {
      #eng-container { padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); margin-top: 25px; margin-left: 25px; width: 325px; }
    }
    .fixed-navbar { border-bottom: 2px solid #3e4095; position: fixed; top: 0; left: 0; background-color: white; padding: 10px 20px; z-index: 1000; }

    /* ========== CRITICAL FIX: TABS - ACTIVE TAB HAS NO BLUE LINE ========== */
    .nav-tabs .nav-link {
      border: 1px solid #ddd !important;
      border-bottom: 5px solid #3e4095 !important;   /* BLUE LINE FOR INACTIVE TABS */
      color: #333;
      font-weight: 500;
      padding: 10px;
      background: transparent;
      transition: all 0.2s ease;
    }

    /* Active tab: NO blue line (transparent) and white border bottom to match background */
    .nav-tabs .nav-link.active {
      border-bottom: 5px solid transparent !important;   /* BLUE LINE HIDDEN */
      border-top: 1px solid #ddd !important;
      border-left: 1px solid #ddd !important;
      border-right: 1px solid #ddd !important;
      background: transparent;
      color: #3e4095;
    }

    /* Hover effect (optional) */
    .nav-tabs .nav-link:hover:not(.active) {
      border-bottom: 5px solid #2c2e6e !important;
    }
  </style>

  <!-- Meta Pixel Code -->
  <script>
    !function(f,b,e,v,n,t,s){
      if(f.fbq)return; n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};
      if(!f._fbq)f._fbq=n; n.push=n; n.loaded=!0; n.version='2.0';
      n.queue=[]; t=b.createElement(e); t.async=!0; t.src=v;
      s=b.getElementsByTagName(e)[0]; s.parentNode.insertBefore(t,s)
    }(window, document,'script','https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '2389046301230263');
    fbq('track', 'PageView');
  </script>
  <noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=2389046301230263&ev=PageView&noscript=1" /></noscript>
</head>

<body style="background-color: white;">
  <div class="preloader">
    <div class="loader"></div>
  </div>
  <div class="fixed-navbar1">
    <?php include 'navbar.php'; ?>
  </div>

  <!--Intro area start-->
  <div style="margin-top: -50px;" class="section best-deal">
    <div class="container">
      <section class="intro-section eng-intro-section">
        <h1 class="eng-intro-heading fs-1" id="main-head">Department of Computer Science</h1>
        <div class="container rounded-3 shadow h-100" id="eng-container">
          <div class="green-background bg-white py-3 px-4" id="content">
            <p>The Department of Computer Science was established in 2003, initially offering a degree-level program. In 2009, the department expanded, launching multiple programs.</p>
            <p>Department of Computer Science is currently offering program:<br /></p>
            <p class="ps-3">
              I. BSCS <br />
             
              II. BSCS (Artificial Intelligence) <br />
              III. BSCS (Cyber Security) <br />
              IV. BSCS (Data Science) <br />
              V. BSCS (IT) <br />
               VI. BSCS (Software Engineering) <br />
              VII. MSCS
            </p>
            <p>The above mentioned programs have been approved by the Higher Education Commission.</p>
          </div>
        </div>
      </section>
    </div>
  </div>

  <!--Programs section-->
  <div style="margin-top: -50px;" class="section best-deal">
    <div class="container">
      <div class="row justify-content-center" style="margin-bottom: -20px;">
        <h2 style="color: #3e4095; font-size:30px;" id="main-head">Building Tomorrow's Tech Solutions – Join Our Computer Science Department</h2>
      </div>

      <div class="container-fluid mt-5 course-container">
        <div class="nav-wrapper">
          <ul class="nav nav-tabs nav-section" role="tablist" style="list-style: none; padding: 0; display: flex; justify-content: space-between; flex-wrap: wrap;">
            <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
              <a href="#" class="nav-link" id="bscs-tab" data-program="bscs" style="font-weight: 500; text-decoration: none; padding: 10px; display: block;">BSCS</a>
            </li>
           
            <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
              <a href="#" class="nav-link" id="artificial-intelligence-tab" data-program="bscsai" style="font-weight: 500; text-decoration: none; padding: 10px; display: block;">BSCS (AI)</a>
            </li>
            <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
              <a href="#" class="nav-link" id="cyber-security-tab" data-program="bscscyber" style="font-weight: 500; text-decoration: none; padding: 10px; display: block;">BSCS (Cyber Security)</a>
            </li>
            <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
              <a href="#" class="nav-link" id="data-science-tab" data-program="bscsdata" style="font-weight: 500; text-decoration: none; padding: 10px; display: block;">BSCS (Data Science)</a>
            </li>
            <!-- Fixed duplicate ID: changed to bscs-it-tab -->
            <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
              <a href="#" class="nav-link" id="bscs-it-tab" data-program="bsIT" style="font-weight: 500; text-decoration: none; padding: 10px; display: block;">BSCS (IT)</a>
            </li>
             <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
              <a href="#" class="nav-link" id="software-engineering-tab" data-program="bscsse" style="font-weight: 500; text-decoration: none; padding: 10px; display: block;">BSCS (Software Engineering)</a>
            </li>
            <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
              <a href="#" class="nav-link" id="mscs-tab" data-program="mscs" style="font-weight: 500; text-decoration: none; padding: 10px; display: block;">MSCS</a>
            </li>
          </ul>
        </div>
      </div>

      <div id="main-content" class="container mt-3">
        <div class="tab-content">
          <div id="dynamic-content" class="p-4" style="background: #f8f9fc; border-radius: 16px;">
            <!-- Dynamic content loads here -->
          </div>
        </div>
      </div>
    </div>
  </div>

  <a href="https://wa.me/+923115373846" class="whatsapp-icon" target="_blank" title="Chat with us on WhatsApp">
    <img src="assets1/icons/whatsapp1.webp" alt="WhatsApp icon">
  </a>

  <?php include "footer.php"; ?>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    function showLoader() { $('.preloader').fadeIn(100); }
    function hideLoader() { $('.preloader').fadeOut(100); }

    // Helper: remove 'active' class from all nav-links, then add to the selected one
    function setActiveTab(selectedTabElement) {
      $('.nav-link').removeClass('active');
      $(selectedTabElement).addClass('active');
    }

    // Load content via AJAX and update active tab styling & URL
    function loadContent(contentUrl, clickedTabElement, programKey) {
      showLoader();
      $.ajax({
        url: contentUrl,
        method: 'GET',
        success: function(response) {
          $('#dynamic-content').html(response);
          // Update active tab class (CSS will hide blue line for .active)
          setActiveTab(clickedTabElement);
          hideLoader();
        },
        error: function() {
          $('#dynamic-content').html('<p class="text-center text-danger">Error loading content. Please refresh.</p>');
          hideLoader();
        }
      });
    }

    function getParameterByName(name, url) {
      if (!url) url = window.location.href;
      name = name.replace(/[\[\]]/g, '\\$&');
      var regex = new RegExp('[?&]' + name + '(=([^&#]*)|&|#|$)');
      var results = regex.exec(url);
      if (!results) return null;
      if (!results[2]) return '';
      return decodeURIComponent(results[2].replace(/\+/g, ' '));
    }

    $(document).ready(function() {
      // Mapping program identifiers -> HTML file path & corresponding tab jQuery object/selector
      var contentMap = {
        'bscs':   { url: 'ComputerScience.html',  tabSelector: '#bscs-tab' },
        'bscsse': { url: 'BSSE.html',             tabSelector: '#software-engineering-tab' },
        'bscsai': { url: 'BSCSAI.html',           tabSelector: '#artificial-intelligence-tab' },
        'bscscyber': { url: 'BSCyber.html',       tabSelector: '#cyber-security-tab' },
        'bscsdata': { url: 'BscsData.html',       tabSelector: '#data-science-tab' },
        'bsIT':   { url: 'bsIT.html',             tabSelector: '#bscs-it-tab' },
        'mscs':   { url: 'MSCS.html',             tabSelector: '#mscs-tab' }
      };
      var defaultProgram = 'bscs';

      // Read URL parameter ?program=
      var programParam = getParameterByName('program');
      var selectedProgram = (programParam && contentMap[programParam]) ? programParam : defaultProgram;
      var initialTabSelector = contentMap[selectedProgram].tabSelector;
      var initialTabElement = $(initialTabSelector);
      var initialContentUrl = contentMap[selectedProgram].url;

      // On page load: set active class (so blue line is hidden on active tab)
      setActiveTab(initialTabElement);
      // Load content for initial program
      showLoader();
      $.ajax({
        url: initialContentUrl,
        method: 'GET',
        success: function(response) {
          $('#dynamic-content').html(response);
          hideLoader();
        },
        error: function() {
          $('#dynamic-content').html('<p class="text-center text-danger">Error loading default content.</p>');
          hideLoader();
        }
      });

      // Handle clicks on tabs
      $('.nav-link').on('click', function(e) {
        e.preventDefault();
        var program = $(this).data('program');
        if (!program || !contentMap[program]) return;

        var targetUrl = contentMap[program].url;
        var targetTabElement = $(contentMap[program].tabSelector);

        // Load content and update active tab (which removes blue line from active)
        loadContent(targetUrl, targetTabElement, program);

        // Update browser URL without reload
        var newUrl = window.location.pathname + '?program=' + program;
        window.history.pushState({ path: newUrl }, '', newUrl);
      });

      // Handle browser back/forward (popstate)
      window.addEventListener('popstate', function(event) {
        var currentProgram = getParameterByName('program');
        var prog = (currentProgram && contentMap[currentProgram]) ? currentProgram : defaultProgram;
        var tabElement = $(contentMap[prog].tabSelector);
        var contentUrl = contentMap[prog].url;
        setActiveTab(tabElement);
        showLoader();
        $.ajax({
          url: contentUrl,
          method: 'GET',
          success: function(response) {
            $('#dynamic-content').html(response);
            hideLoader();
          },
          error: function() {
            $('#dynamic-content').html('<p class="text-center text-danger">Error loading content.</p>');
            hideLoader();
          }
        });
      });
    });
    
    
    
    
    
    $(document).ready(function() {
      // Force Apply Now button to work
      $('.apply-now-btn').on('click', function(e) {
        e.preventDefault(); // Kisi bhi pehle se lage huye listener ko rokta hai
        e.stopPropagation(); // Event ko aage bhadne se rokta hai

        var url = $(this).attr('href');
        if (url) {
          window.open(url, '_blank'); // Naye tab mein kholega
        }
      });
    });
    
    
    
    
    
    
  </script>
  <script src="assets/js/main.js"></script>
</body>

</html>