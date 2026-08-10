<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <!-- Basic Meta Tags -->
    <meta charset="UTF-8">
    <meta name="language" content="English">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- SEO Meta Tags -->
    <meta name="title" content="MPhil Environmental Science | Northern University">
    <meta name="description"
        content="Explore the MPhil Environmental Science program at Northern University—advanced research training in climate change, sustainability, environmental policy, and field-based analysis to prepare future environmental leaders.">
    <meta name="keywords"
        content="MPhil Environmental Science in Nowshera, Environmental Science Northern University, NU Nowshera MPhil, Environmental Policy, Climate Change, Sustainability, Environmental Research, Pakistan">
    <!-- <meta name="keywords" content="MPhil Environmental Science, Northern University Nowshera, Environmental Studies Pakistan, sustainability science, climate change research, environmental management, admissions"> -->


    <!-- Open Graph Meta Tags for Social Sharing -->
    <meta property="og:site_name" content="Northern University Nowshera">
    <meta property="og:type" content="website">
    <!-- <meta property="og:title" content="Department of Nursing | Northern University"> -->
    <meta property="og:title" content="Environmental Science in Nowshera | Northern University">
    <meta property="og:description"
        content="Join Northern University's Department of Environmental Science to shape a sustainable future. Explore our modern laboratories, field research opportunities, and expert faculty committed to environmental stewardship.">
    <meta property="og:image" content="https://www.northern.edu.pk/assets/img/all-img/logo.webp">
    <!-- <meta property="og:url" content="https://www.northern.edu.pk/nursing.php"> -->


    <!-- Title Tag -->
    <title>Department of Environmental Sciences | Northern University</title>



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
            <section class="intro-section eng-intro-section">
                <h1 class="eng-intro-heading fs-1" id="main-head">Department of Environmental Sciences</h1>
                <!--<h1 class="eng-intro-heading">Department of MPhil Environmental Sciences</h1>-->
                <div class="container p-4 rounded-3 shadow h-100" id="eng-container">
                    <div class="green-background bg-white py-3 px-4" id="content">

                        <p>
                            The M.Phil in Environmental Sciences is a dynamic program which focuses on current issues of environment and their solutions. Training of professionals in key environmental issues is pivotal to the sustainable use of natural and environmental resources. With the need to produce qualified experts in the field. The program aims to train and produce Graduates who will have broad appreciation of all aspects of environment and are equipped to deal with increasing environmental and developmental problems. The program facilitates to develop students' knowledge and skills to formulate and implement solutions to problems of sustainable development

                        </p>
                        <p>
                            Students who successfully complete the program can work as Environmental Managers/ consultants, Environmental Impact Analysts, Researchers, Health safety & Environment managers, policy formulators on environmental matters and environmental scientists etc. in various organizations and industries.
                        </p>

                    </div>
                </div>
            </section>
        </div>
    </div>

    <!--Intro area end-->





    <div style="margin-top: -50px;" class="section best-deal">
        <div class="container">
            <!--<div class="row justify-content-center" style="margin-bottom: -20px;">-->

            <!--    <h2 style="color: #3e4095; font-size: 36px;">Empowering Future Environmental Stewards for a Sustainable Tomorrow.</h2>-->

            <!--</div>-->
<div class="row justify-content-center" style="margin-bottom: -20px;">
                <h2 style="color: #3e4095; font-size:30px;" id="main-head">Empowering Future Environmental Stewards for a Sustainable Tomorrow.</h2>
            </div>

            <div class="container-fluid mt-5 course-container">
                <div class="nav-wrapper">
                    <ul class="nav nav-tabs" role="tablist"
                        style="list-style: none; padding: 0; display: flex; justify-content: space-between;">
                        <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
    <a href="#" class="nav-link" id="climate-tab" data-bs-toggle="tab"
        data-bs-target="#climate" type="button" role="tab"
        aria-controls="climate" aria-selected="false"
        style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">BS Climate Change</a>
</li>
<li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
    <a href="#" class="nav-link" id="bsenvir-tab" data-bs-toggle="tab"
        data-bs-target="#bsenvir" type="button" role="tab"
        aria-controls="bsenvir" aria-selected="false"
        style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">BS Environmental Sciences</a>
</li>
<li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
    <a href="#" class="nav-link" id="envir-tab" data-bs-toggle="tab"
        data-bs-target="#envir" type="button" role="tab"
        aria-controls="envir" aria-selected="false"
        style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">MPhil Environmental Sciences</a>
</li>
                        <!-- <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
              <a href="#" class="nav-link" id="artificial-intelligence" data-bs-toggle="tab"
                data-bs-target="#artificial-intelligence" type="button" role="tab"
                aria-controls="artificial-intelligence" aria-selected="false"
                style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">BSCS
                (Artificial
                Intelligence)</a>
            </li> -->
                        <!-- <li class="nav-item" role="presentation" style="flex-grow: 1; text-align: center;">
                            <a href="#" class="nav-link" id="software-engineering" data-bs-toggle="tab" data-bs-target="#software-engineering" type="button" role="tab" aria-controls="software-engineering" aria-selected="false" style="color: black; font-weight: 500; text-decoration: none; padding: 10px; border: 1px solid #ddd;">BS Software
                                Engineering</a>
                        </li> -->
                    </ul>
                </div>
            </div>

            <div id="main-content" class="container mt-3">

            </div>

        </div>

    </div>

    <a href="https://wa.me/+923115373846" class="whatsapp-icon" target="_blank" title="Chat with us on WhatsApp">
        <img src="assets1/icons/whatsapp1.png" alt="WhatsApp">
    </a>
    <?php include "footer.php"; ?>





    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function showLoader() {
        $('.preloader').fadeIn(100);
    }

    function hideLoader() {
        $('.preloader').fadeOut(100);
    }

    $(window).on('load', function() {
        console.log("jQuery version:", $.fn.jquery);

        function showTabContent(program) {
            showLoader();

            $('.nav-link').removeClass('active');
            $('.tab-pane').removeClass('show active');

            if (program === 'envir') {
                $('#envir-tab').addClass('active');
                $('#envir').addClass('show active');
                loadContent('envir.html', function() {
                    setActiveLink('envir-tab'); // Is tab ki line hide hogi
                    hideLoader();
                });
            } else if (program === 'bsenvir') {
                $('#bsenvir-tab').addClass('active');
                $('#bsenvir').addClass('show active');
                loadContent('BSEnvir.html', function() {
                    setActiveLink('bsenvir-tab'); // Is tab ki line hide hogi
                    hideLoader();
                });
            } else if (program === 'climate') {
                $('#climate-tab').addClass('active');
                $('#climate').addClass('show active');
                loadContent('BSClimate.html', function() {
                    setActiveLink('climate-tab'); // Is tab ki line hide hogi
                    hideLoader();
                });
            } else {
                hideLoader();
            }
        }

        function getParameterByName(name, url) {
            if (!url) url = window.location.href;
            name = name.replace(/[\[\]]/g, '\\$&');
            var regex = new RegExp('[?&]' + name + '(=([^&#]*)|&|#|$)'),
                results = regex.exec(url);
            if (!results) return null;
            if (!results[2]) return '';
            return decodeURIComponent(results[2].replace(/\+/g, ' '));
        }

        var programParam = getParameterByName('program');
        var activeTabId = programParam || 'climate';
        showTabContent(activeTabId);

        function loadContent(contentUrl, callback) {
            showLoader();
            $.ajax({
                url: contentUrl,
                method: 'GET',
                success: function(response) {
                    $('#main-content').html(response);
                    if (typeof callback === 'function') {
                        callback();
                    }
                },
                error: function() {
                    $('#main-content').html('<p>Error loading content.</p>');
                    hideLoader();
                }
            });
        }

        // --- ASAL CHANGE YAHAN HAI (OPPOSITE LOGIC) ---
        function setActiveLink(contentId) {
            showLoader();
            
            // 1. Pehle SAARE tabs par blue line apply kar dein
            $('#climate-tab, #bsenvir-tab, #envir-tab').css({
                'border-bottom': '5px #3e4095 solid'
            });

            // 2. Ab jo clicked/active tab ha, uski blue line ko WHITE (hidden) kar dein
            $('#' + contentId).css({
                'border-bottom': '5px white solid'
            });
        }

        // Click Events
        $('#climate-tab').on('click', function(e) {
            e.preventDefault();
            showTabContent('climate');
        });

        $('#bsenvir-tab').on('click', function(e) {
            e.preventDefault();
            showTabContent('bsenvir');
        });

        $('#envir-tab').on('click', function(e) {
            e.preventDefault();
            showTabContent('envir');
        });
    });
    
    $(document).ready(function() {
        $('.apply-now-btn').on('click', function(e) {
            e.preventDefault(); 
            e.stopPropagation(); 
            var url = $(this).attr('href');
            if (url) {
                window.open(url, '_blank'); 
            }
        });
    });
</script>

    <!-- main js  -->
    <script src="assets/js/main.js"></script>
</body>

</html>