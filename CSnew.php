<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Required meta tags -->
    <!-- Basic Meta Tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="robots" content="index, follow">
    <meta name="language" content="English">

    <!-- SEO Description -->
    <meta name="description"
        content="Explore the Department of English at Northern University Nowshera. Offering undergraduate and graduate programs in English Literature, Linguistics, and Language Studies.">

    <!-- SEO Keywords -->
    <meta name="keywords"
        content="Department of English, English Literature, English Linguistics, Language Studies, Northern University Nowshera, BS English, MA English, NU Pakistan">

    <!-- Title Tag -->
    <title>Department of Computer Science | Northern University</title>

    <!-- Open Graph Meta Tags -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Northern University">
    <meta property="og:title" content="Department of English | Northern University Nowshera">
    <meta property="og:description"
        content="Study English Literature and Linguistics at Northern University’s Department of English. Enroll in BS and MA programs designed for future scholars.">
    <meta property="og:image" content="https://www.northern.edu.pk/assets/img/all-img/logo.webp">
    <!-- <meta property="og:url" content="https://www.northern.edu.pk/department-english"> -->



    <link rel=icon href="assets/img/about/Whitelogo.webp" sizes="30x30" type="image/png">
    <link rel=apple-touch-icon href="assets/img/all-img/logo.webp">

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

        #eng-container {
            line-height: 1.6;
            max-width: 1180px;
            margin: 0 auto;
            padding: 30px;
            background-color: white;
        }

        .best-deal {
            background-color: transparent !important;
            padding: 100px 0px;
        }

        @media (min-width: 768px) and (max-width: 991px) {
            #eng-container {
                padding: 20px;
                background: #fff;
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                color: black;
                margin-top: 25px;
                width: 730px;
            }

            #eng-container p {
                font-size: 18px !important;
            }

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

        @media (max-width: 768px) {

            #online {
                margin-top: 40px;
                margin-left: 55px;
            }

            #scholar-head {
                font-size: 14px;
            }

            .fee {
                margin-top: 30px !important;
            }

            #main-head {
                font-size: 24px !important;
            }

            #admin-sub-head {
                font-size: 14px !important;
            }

            .admin-require {
                margin-bottom: 30px !important;
            }

            #eng-container {
                padding: 20px;
                background: #fff;
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                color: black;
                margin-top: 25px;
                width: 100%;
            }

            #eng-container p {
                font-size: 16px !important;
            }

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


            #main-head {
                font-size: 24px !important;
            }

            #eng-container {
                padding: 20px;
                background: #fff;
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                color: black;
                margin-top: 25px;
                width: 100%;
            }

            #eng-container p {
                font-size: 16px !important;
            }

        }

        @media (max-width: 400px) {
            #main-head {
                font-size: 24px !important;
            }

            #eng-container {
                padding: 20px;
                background: #fff;
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                color: black;
                margin-top: 25px;
                width: 100%;
            }

            #eng-container p {
                font-size: 16px !important;
            }

        }

        @media (max-width: 380px) {

            #eng-container {
                padding: 20px;
                background: #fff;
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                color: black;
                margin-top: 25px;
                margin-left: 25px;
                width: 325px;
            }

            #eng-container p {
                font-size: 16px !important;
            }

            #admin-head {
                font-size: 24px !important;
            }
        }

        @media (max-width: 100%) {

            #eng-container {
                padding: 20px;
                background: #fff;
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                color: black;
                margin-top: 25px;
                margin-left: 25px;
                width: 308px;
            }

            #eng-container p {
                font-size: 16px !important;
            }

            #admin-head {
                font-size: 24px !important;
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

        .fixed-navbar {
            border-bottom: 2px solid #3e4095;
            position: fixed;
            top: 0;
            left: 0;
            background-color: white;

            padding: 10px 20px;
            z-index: 1000;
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


    <!--Intro area start-->
    <div style="margin-top: -50px;" class="section best-deal">
        <div class="container">
            <!--Intro area start-->
            <section class="intro-section eng-intro-section">
                <h1 class="eng-intro-heading fs-1" id="main-head">Department of English</h1>
                <div class="container rounded-3 shadow h-100" id="eng-container">
                    <div class="green-background bg-white py-3 px-4" id="content"> <!-- py-1 for minimal top/bottom padding -->

                        <p>
                            The Department of English was established in 2003, initially offering a degree-level program, i.e, a Master
                            of Philosophy in English. In 2016, the department launched four programs, ADP English, BS English, MPhil English and PhD English Linguistics.
                        </p>

                        <p>
                            Department of English is currently offering program:<br />
                        </p>

                        <p class="ps-3">
                            <!-- I. Bachelor of Arts in English<br /> -->
                            I. ADP English <br />
                            II. BS English <br />
                            III. MPhil English
                            <br />
                            IV. PhD English Linguistics
                        </p>

                        <p>
                            The above mentioned programs have been approved by the Higher Education Commission.
                        </p>

                    </div>
                </div>
            </section>
        </div>
    </div>

    <!--Intro area end-->

    <div style="margin-top: -50px;" class="section best-deal">
        <div class="container">
            <div class="row justify-content-center" style="margin-bottom: -20px;">
                <h2 style="color: #3e4095; font-size:30px;" id="main-head">Language is the Key, Unlock Endless Possibilities
                    Explore our Academic Programs</h2>
            </div>

            <div class="container-fluid mt-5 course-container">
                <div class="nav-wrapper">
                    <ul class="nav nav-tabs nav-section" role="tablist"
                        style="list-style: none; padding: 0; display: flex; justify-content: space-between;">
                        <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
                            <a href="#" class="nav-link" id="software-engineering" data-bs-toggle="tab"
                                data-bs-target="#software-engineering" type="button" role="tab" aria-controls="software-engineering"
                                aria-selected="false"
                                style=" font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">
                                ADP English
                            </a>
                        </li>

                        <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
                            <a href="#" class="nav-link " id="general-computing" data-bs-toggle="tab"
                                data-bs-target="#general-computing" type="button" role="tab" aria-controls="general-computing"
                                aria-selected="true"
                                style="  font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">BS
                                English</a>
                        </li>

                        <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
                            <a href="#" class="nav-link active" id="artificial-intelligence" data-bs-toggle="tab"
                                data-bs-target="#artificial-intelligence" type="button" role="tab"
                                aria-controls="artificial-intelligence" aria-selected="false"
                                style=" font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">MPhil
                                English</a>
                        </li>

                        <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
                            <a href="#" class="nav-link" id="Machine-Learning" data-bs-toggle="tab" data-bs-target="#Machine-Learning"
                                type="button" role="tab" aria-controls="Machine-Learning" aria-selected="false"
                                style=" font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">PhD
                                English Linguistics </a>
                        </li>


                    </ul>
                </div>
            </div>

            <div id="main-content" class="container mt-3"></div>
        </div>

    </div>

    <a href="https://wa.me/+923115373846" class="whatsapp-icon" target="_blank" title="Chat with us on WhatsApp">
        <img src="assets1/icons/whatsapp1.webp" alt="WhatsApp icon for instant chat support">
    </a>

    <?php include "footer.php"; ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Function to show the loader
        function showLoader() {
            $('.preloader').fadeIn(100);
        }

        // Function to hide the loader
        function hideLoader() {
            $('.preloader').fadeOut(100);
        }

        $(window).on('load', function() {
            // Log jQuery version
            console.log("jQuery version:", $.fn.jquery);

            // Function to show tab content based on program parameter
            function showTabContent(program) {
                // Show the loader before loading content
                showLoader();

                // Show the corresponding tab content
                if (program === 'mphil-eng') {
                    $('#general-computing-tab', '#software-engineering-tab', '#Machine-Learning-tab').removeClass('active');
                    $('#artificial-intelligence-tab').addClass('active');
                    $('#artificial-intelligence').addClass('show active');
                    loadContent('MPhilEnglish.html', function() {
                        setActiveLink('artificial-intelligence');
                        // Hide the loader after content is loaded
                        hideLoader();
                    });
                } else if (program === 'bs-eng') {
                    $('#artificial-intelligence-tab', '#software-engineering-tab', '#Machine-Learning-tab').removeClass('active');
                    $('#general-computing-tab').addClass('active');
                    $('#general-computing').addClass('show active');
                    loadContent('BSEnglish.html', function() {
                        setActiveLink('general-computing');
                        // Hide the loader after content is loaded
                        hideLoader();
                    });

                } else if (program === 'adp-eng') {
                    $('#artificial-intelligence-tab', '#general-computing-tab', '#Machine-Learning-tab').removeClass('active');
                    $('#software-engineering-tab').addClass('active');
                    $('#software-engineering').addClass('show active');
                    loadContent('ADPEnglish.html', function() {
                        setActiveLink('software-engineering');
                        // Hide the loader after content is loaded
                        hideLoader();
                    });
                } else if (program === 'phd-eng') {
                    $('#general-computing-tab, #artificial-intelligence-tab', '#software-engineering-tab').removeClass(
                        'active');
                    $('#Machine Learning-tab').addClass('active');
                    $('#Machine Learning').addClass('show active');
                    loadContent('phdenglish.html', function() {
                        setActiveLink('Machine-Learning');
                        // Hide the loader after content is loaded
                        hideLoader();
                    });
                }
            }

            // Function to get URL parameter by name
            function getParameterByName(name, url) {
                if (!url) url = window.location.href;
                name = name.replace(/[\[\]]/g, '\\$&');
                var regex = new RegExp('[?&]' + name + '(=([^&#]*)|&|#|$)'),
                    results = regex.exec(url);
                if (!results) return null;
                if (!results[2]) return '';
                return decodeURIComponent(results[2].replace(/\+/g, ' '));
            }

            // Fetch program parameter from URL
            var programParam = getParameterByName('program');

            // Initial content based on program parameter from URL (default to 'GC' if not provided)
            var activeTabId = programParam || 'GC';
            console.log('Active Tab ID:', activeTabId); // Check active tab ID in console
            showTabContent(activeTabId);

            // Function to load content dynamically
            function loadContent(contentUrl, callback) {
                showLoader()

                $.ajax({
                    url: contentUrl,
                    method: 'GET',
                    success: function(response) {
                        $('#main-content').html(response);
                        // Execute callback function if provided
                        if (typeof callback === 'function') {
                            callback();
                        }
                    },
                    error: function() {
                        $('#main-content').html('<p>Error loading content.</p>');
                        // Hide loader on error
                        hideLoader();
                    }
                });
            }

            // Function to set active link in navigation
            function setActiveLink(contentId) {
                showLoader()
                $('#general-computing, #artificial-intelligence, #software-engineering , #Machine-Learning').css({
                    'border-bottom': '5px #3e4095 solid'
                });

                $('#' + contentId).css({
                    'border-bottom': '5px white solid'
                });
            }

            // Attach click events for specific tabs
            $('#general-computing').on('click', function(e) {

                e.preventDefault();

                loadContent('BSEnglish.html', function() {
                    setActiveLink('general-computing');

                    // Hide the loader after content is loaded
                    hideLoader();
                });
            });

            $('#artificial-intelligence').on('click', function(e) {

                e.preventDefault();

                loadContent('MPhilEnglish.html', function() {
                    setActiveLink('artificial-intelligence');
                    // Hide the loader after content is loaded
                    hideLoader();
                });
            });

            $('#software-engineering').on('click', function(e) {

                e.preventDefault();

                loadContent('ADPEnglish.html', function() {
                    setActiveLink('software-engineering');
                    // Hide the loader after content is loaded
                    hideLoader();
                });
            });


            $('#Machine-Learning').on('click', function(e) {

                e.preventDefault();

                loadContent('phdenglish.html', function() {
                    setActiveLink('Machine-Learning');
                    // Hide the loader after content is loaded
                    hideLoader();
                });
            });
        });
    </script>

    <!-- main js  -->
    <script src="assets/js/main.js"></script>
</body>

</html>