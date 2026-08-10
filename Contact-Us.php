<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Updated meta tags -->
    <!-- Basic Meta Tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="robots" content="index, follow">
    <meta name="language" content="English">

    <!-- SEO Description -->
    <meta name="description"
        content="Contact Northern University, Nowshera for inquiries about admissions, programs, or campus services. Get in touch with us today!">

    <!-- SEO Keywords (optional) -->
    <meta name="keywords"
        content="Contact Northern University, NU Nowshera, Admissions inquiries, University contact information, Northern University Pakistan">

    <!-- Title Tag -->
    <title>Contact Us | Northern University</title>

    <!-- Open Graph Meta Tags (Social Sharing) -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Northern University">
    <meta property="og:title" content="Contact Northern University, Nowshera">
    <meta property="og:description"
        content="Reach out to Northern University for any queries related to admissions, academic programs, or campus services. We are here to help!">
    <meta property="og:image" content="https://www.northern.edu.pk/assets/img/all-img/logo.webp">
    <!-- <meta property="og:url" content="https://www.northern.edu.pk/contact-us"> -->



    <link rel=icon href="assets/img/all-img/logo.webp" sizes="30x30" type="image/png">
    <link rel=apple-touch-icon href="assets/img/all-img/logo.webp">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.1.0/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap JS bundle (include Popper.js and Bootstrap JS) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.0/js/bootstrap.bundle.min.js"></script>

    <!-- Stylesheet -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/css/nice-select.min.css">
    <link rel="stylesheet" href="assets/css/magnific.min.css">
    <link rel="stylesheet" href="assets/css/slick.min.css">
    <link rel="stylesheet" href="assets/css/owl.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/inpage-style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style1.css">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>


    <style>
        body {
            background: #fff !important;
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

        .contact-page-list {
            padding-top: 120px;
        }

        .contact-card {
            border-radius: 10px;
            border: 2px solid #3e4095;
            padding: 15px;
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .contact-icon img {
            height: 100px;
            width: 100px;
            margin-top: -30px;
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

        @media (min-width: 768px) and (max-width: 991px) {

            .fixed-navbar1 {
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

            #marggin-left {
                margin-left: -555px !important;
            }

            #marggin-left-2 {
                margin-left: -250px !important;
                /* color: black; */
            }

            #marggin-left-3 {
                margin-left: 18px !important;
            }

            #marggin-left-4 {
                margin-left: 20px !important;
            }
        }

        @media (max-width: 768px) {
            .apply-now-btn {
                font-size: 16px !important;
                padding: 25px 40px !important;
                margin-right: 105px !important;
                margin-top: 50px !important;
            }

            #marggin-left {
                margin-left: -250px !important;
            }

            #marggin-left-3 {
                margin-left: 18px !important;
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

        @media (max-width: 400px) {

            #marggin-left {
                margin-left: -220px !important;
            }

            #marggin-left-2 {
                margin-left: -60px !important;
            }

            #marggin-left-3 {
                margin-left: 18px !important;
            }
        }

        @media (max-width: 380px) {

            #marggin-left {
                margin-left: -210px !important;
            }

            #marggin-left-2 {
                margin-left: -50px !important;
            }

            #marggin-left-3 {
                margin-left: 18px !important;
            }
        }

        @media (max-width: 100%) {

            #marggin-left {
                margin-left: -195px !important;
            }

            #marggin-left-2 {
                margin-left: -35px !important;
            }

            #marggin-left-3 {
                margin-left: 18px !important;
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

        #marggin-left {
            margin-left: -300px;
        }

        #marggin-left-2 {
            margin-left: -90px;
        }

        .fixed-navbar1 {
            border-bottom: 2px solid #3e4095;
            position: fixed;
            top: 0;
            left: 0;
            background-color: white;

            padding: 10px 20px;
            z-index: 1000;
        }

        .social-media {
            list-style: none;
            padding: 15px ;
            display: flex;
            gap: 10px;
            /* Adjust the spacing between icons as needed */
        }

        .social-media li {
            display: inline;
        }

        .social-media a {
            display: inline-block;
            width: 40px;
            /* Adjust the size of the icons */
            height: 40px;
            line-height: 40px;
            text-align: center;
            border-radius: 50%;
            /* Makes the background circular */
            color: white;
            font-size: 20px;
            /* Adjust the font size of the icons */
            transition: background-color 0.3s, transform 0.3s;
            text-decoration: none;
        }

        .social-media a:hover {
            transform: scale(1.1);
            /* Slightly enlarges the icon on hover */
        }

        /* Ensure social icon images don't show dark/blurred backgrounds */
        .social-media a {
            background: transparent !important;
        }

        .social-media img {
            background: transparent !important;
            -webkit-box-shadow: none !important;
            box-shadow: none !important;
            -webkit-filter: none !important;
            filter: none !important;
            border-radius: 50% !important;
            width: 40px !important;
            height: 40px !important;
            object-fit: cover !important;
            display: inline-block !important;
        }

        .facebook {
            background-color: #3b5998;
            /* Facebook color */
        }

        .instagram {
            background: linear-gradient(45deg, #f58529, #dd2a7b, #8134af, #515bd4);
            /* Instagram gradient */
        }

        .youtube {
            background-color: #ff0000;
            /* YouTube color */
        }

        .d-flex {
            display: flex;
        }

        .justify-content-between {
            justify-content: space-between;
        }

        .align-items-center {
            align-items: center;
        }

        .flex-nowrap {
            flex-wrap: nowrap;
            /* Prevent wrapping */
        }

        .recaptcha-container {
            width: 70%;
            /* Ensure it takes up full width of its container */
            max-width: 100px !important;
            /* Adjust as needed based on the default size of reCAPTCHA */

        }

        .g-recaptcha {
            transform: scale(0.77);
            /* Scale down the widget */
            transform-origin: 0 0;
            /* Scale from the top-left corner */
        }

        .responsive-btn {
            width: 100%;
            /* Make the button take up the full width of its container */
            max-width: 150px;
            /* Adjust to fit your design */
        }


        .alert-danger {
            position: absolute;
            top: 50px;
            /* Adjust based on input position */
            left: 50%;
            transform: translateX(-50%);
            background-color: #fff;
            border: 1px solid #808080;
            border-radius: 5px;
            color: #000;
            padding: 10px;
            font-size: 14px;
            font-weight: bold;
            width: 300px;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
            text-align: center;
            z-index: 1000;
            opacity: 0;
            /* Hidden by default */
            visibility: hidden;
            /* Prevents taking up space */
            transition: opacity 0.3s ease-in-out, visibility 0.3s ease-in-out;
        }

        /* When alert should be visible */
        .alert-danger.show {
            opacity: 1;
            visibility: visible;
        }




        .alert-success {
            background-color: #d4edda;
            /* border-left: 5px solid #28a745; */
            color: black;
        }

        /* .alert-danger {
      background-color: #fff;
      border: 1px solid #808080;
      border-radius: 3px;
      color: #000000;
      padding: 8px;
      margin-top: 10px;
      font-size: 13px;
      font-weight: bold;
      width: 275px;
      box-shadow: 1px 1px 5px rgb(156, 156, 156);
      display: none;
    } */

        .alert-dangers {
            position: absolute;
            /* Float above the input field */
            top: 50px;
            /* Adjust position */
            left: 50%;
            /* Center horizontally */
            transform: translateX(-50%);
            /* Keep it centered */
            background-color: #fff;
            border: 1px solid #808080;
            border-radius: 3px;
            color: #000000;
            padding: 8px;
            font-size: 13px;
            font-weight: bold;
            width: 275px;
            box-shadow: 2px 2px 8px rgb(156, 156, 156);
            z-index: 1000;
            display: none;
            /* Initially hidden */
            animation: fadeIn 0.3s ease-in-out;
        }

        /* Animation for smooth fade-in effect */
        /* @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translate(-50%, 40px);
      }

      to {
        opacity: 1;
        transform: translate(-50%, 0);
      }
    } */

        /* Show alert when input field is focused with an invalid email */
        /* input:invalid:focus+.alert-danger {
      display: block;
    } */

        .alert-danger img {
            height: 30px;
            width: 30px;
            margin-right: 6px;
        }

        @media (max-width: 576px) {
            .responsive-btn {
                max-width: 100px;
                /* Adjust for smaller screens */
            }
        }

        @media (max-width: 448px) {
            .fixed-navbar1 {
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

        .social-media a:hover,
    .social-media a:focus {
        opacity: 1 !important;
        visibility: visible !important;
        display: inline-block !important;
        transform: scale(1.1);
        transition: all 0.3s ease;
    }

    .social-media a:hover i,
    .social-media a:focus i {
        opacity: 1 !important;
        color: white !important;   /* or inherit if you prefer */
    }

    .fb-bg:hover,
    .insta-bg:hover,
    .tiktok-bg:hover {
        background: inherit !important; /* keep original background */
    }

    /* Force visible colours on hover (optional) */
    .fb-bg:hover { background: #4267B2 !important; }
    .insta-bg:hover { background: #E1306C !important; }
    .tiktok-bg:hover { background: black !important; }

    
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

    <div class="fixed-navbar new-navbar">
        <?php include 'navbar.php'; ?>
    </div>





    <!-- page title start -->
    <div class="breadcrumb-area bg-cover contact-bg">
        <div class="container">
            <div class="breadcrumb-inner text-center contact-marg">
                <h1 class="page-title">Contact</h1>
                <ul class="page-list">
                    <li><a href="index">Home</a></li>
                    <li><a href="Contact-Us">Contact</a></li>
                </ul>
            </div>
        </div>
    </div>
    <!-- page title end -->

    <!-- contact list start -->
    <div class="contact-page-list pd-top-120">
        <div class="container">
            <div class="row justify-content-center contact-marg-top">
                <div class="col-lg-3 col-md-4">
                    <div class="single-contact-list text-center contact-style">
                        <div class="contact-icons">
                            <img src="assets/img/icon/phone.png" alt="Contact phone number for Northern University">
                        </div>
                        <div class="details contact-img-top">
                            <h3 class="contact-phone">Phone Number</h3>
                            <p class="contact-number blue"><a href="tel:+923115373846">+92 311 5373846</a></p>
                            <p class="mb-0 offc-num blue"><a href="tel:0923616000">0923 616000</a></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4">
                    <div class="single-contact-list text-center contact-style">
                        <div class="contact-icons">
                            <img src="assets/img/icon/email.png" alt="Email address for customer support at Northern University">
                        </div>
                        <div class="details contact-img-top">
                            <h3 class="contact-email">Email</h3>
                            <p class="contact-biit blue"><a href="mailto:admissions@northern.edu.pk">admissions@northern.edu.pk</a>
                            </p>
                            <p class="mb-0 biit-mail blue"><a href="mailto:registrar@northern.edu.pk">registrar@northern.edu.pk</a>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4">
                    <div class="single-contact-list text-center contact-style">
                        <div class="contact-icons">
                            <img src="assets/img/icon/location.png" alt="Business address of Northern University, Nowshera">
                        </div>
                        <div class="details contact-img-top">
                            <h3 class="contact-location">Location</h3>
                            <p class="contact-loca-link blue"><a href="https://maps.app.goo.gl/Rbpm1FNwJTe3C8fH8" target="_blank">
                                    Wattar Walai, Ziarat Kaka Sahib<br /> Road, Nowshera, KP, Pakistan
                                </a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>




    <!-- contact list start -->

    <!-- map start -->
    <div class="contact-g-map map-styling">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3308.5393367341017!2d72.06322867448044!3d33.978678021613206!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x38ded14f57734ab7%3A0xe3db8f44d12a0ade!2sNorthern%20University!5e0!3m2!1sen!2s!4v1725710321089!5m2!1sen!2s"
            width="300" height="225" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>


    <!-- map end -->

    <!-- contact area start -->
    <!--<div class="contact-area pd-top-120 pb-4 contact-area-bottom">-->
    <!--    <div class="container">-->
    <!--        <div class="row">-->
    <!--            <div class="col-lg-4 text-start">-->
    <!--                <div class="section-title" style="text-align: left !important; padding-left: 15px;">-->

    <!--                    <h2 class="sub-title" style="color: #3f51b5; margin-left: 0 !important; text-align: left;">-->
    <!--                        Contact us-->
    <!--                    </h2>-->
    <!--                    <br>-->
    <!--                    <h3 class="sub-title" style="color: #000000; margin-left: 0 !important; margin-top: 10px; text-align: left;">-->
    <!--                        Need assistance?-->
    <!--                    </h3>-->

    <!--                    <p class="content" style="margin-left: 0 !important; text-align: left; margin-top: 15px;">-->
    <!--                        We're here to support your academic and administrative journey.-->
    <!--                        Whatever you need, we're just a message away!-->
    <!--                    </p>-->

    <!--                    <ul class="social-media d-flex justify-content-start list-unstyled p-0 mt-3" style="margin-left: 0 !important;">-->
    <!--                        <li class="me-3">-->
    <!--                            <a class="text-white fb-bg" href="#" style="background: #4267B2; padding: 8px 12px; border-radius: 4px; display: inline-block;">-->
    <!--                                <i class="fab fa-facebook-f"></i>-->
    <!--                            </a>-->
    <!--                        </li>-->
    <!--                        <li class="me-3">-->
    <!--                            <a class="text-white insta-bg" href="#" style="background: #E1306C; padding: 8px 10px; border-radius: 4px; display: inline-block;">-->
    <!--                                <i class="fab fa-instagram"></i>-->
    <!--                            </a>-->
    <!--                        </li>-->
    <!--                        <li>-->
    <!--                            <a class="text-white youtube-bg" href="#" style="background: #FF0000; padding: 8px 10px; border-radius: 4px; display: inline-block;">-->
    <!--                                <i class="fab fa-youtube"></i>-->
    <!--                            </a>-->
    <!--                        </li>-->
    <!--                    </ul>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="col-lg-8">-->
    <!--                <div class="contact-page-inner ps-xl-5">-->
                        <!-- <form id="commentForm" action="Save-Comments.php" method="post">
    <!--          <div class="row">-->
    <!--            <div class="col-md-6">-->
    <!--              <div class="single-input-inner style-bg">-->
    <!--                <input class="input-border" type="text" name="name" placeholder="Your Name" required maxlength="100"-->
    <!--                  oninput="validateText(this)">-->
    <!--              </div>-->
    <!--            </div>-->
    <!--            <div class="col-md-6">-->
    <!--              <div class="single-input-inner style-bg">-->
    <!--                <input class="input-border" type="email" name="email" placeholder="Your Email" required-->
    <!--                  maxlength="100" oninput="validateEmail(this)">-->
    <!--                 <div class="alert-danger"><img src="assets/img/icon/alert.png" alt="">Please Enter a valid Email-->
    <!--                  Address</div>-->

    <!--                <div class="alert-danger" id="emailAlert">-->
    <!--                  <img src="assets/img/icon/alert.png" alt=""> Please Enter a valid Email Address-->
    <!--                </div>-->
    <!--              </div>-->
    <!--            </div>-->
    <!--            <div class="col-md-6">-->
    <!--              <div class="single-input-inner style-bg">-->
    <!--                <input class="input-border" type="text" name="phone" placeholder="Phone" required maxlength="100"-->
    <!--                  oninput="validatePhone(this)">-->
    <!--              </div>-->
    <!--            </div>-->
    <!--            <div class="col-md-6">-->
    <!--              <div class="single-input-inner style-bg">-->
    <!--                <input class="input-border" type="text" name="subject" placeholder="Subject" required-->
    <!--                  maxlength="100" oninput="validateText(this)">-->
    <!--              </div>-->
    <!--            </div>-->
    <!--            <div class="col-12">-->
    <!--              <div class="single-input-inner style-bg">-->
    <!--                <textarea class="input-border" name="message" placeholder="Message" required-->
    <!--                  maxlength="1000"></textarea>-->
    <!--              </div>-->
    <!--            </div>-->

    <!--            <div class="d-flex justify-content-between align-items-center flex-wrap">-->
    <!--              <div class="recaptcha-container">-->
    <!--                <div class="g-recaptcha" data-sitekey="6LebkMcqAAAAAOvA7umi2HMQf9gtMnP11Rvh-L2f"-->
    <!--                  data-callback="enableSubmit"></div>-->
    <!--              </div>-->

    <!--              <div class="col-auto d-flex justify-content-end align-items-center message-button">-->
    <!--                <button id="submitButton" class="btn btn-base border-radius-5 responsive-btn" type="submit"-->
    <!--                  disabled>Send Message</button>-->
    <!--              </div>-->

    <!--            </div>-->

    <!--          </div>-->
    <!--          <div id="messageBox" class="message-box">-->
    <!--            <div class="message-content message-sub">-->
    <!--              <div>-->
    <!--                <h4 class="fs-5">Your message has been sent successfully!</h4>-->
    <!--                 <span class="message-close message-close-style">&times;</span> -->
    <!--              </div>-->
    <!--            </div>-->
    <!--          </div>-->
    <!--        </form> -->

                        <!-- <form id="commentForm" action="Save-Comments.php" method="post" onsubmit="return validateForm(event)">
    <!--          <div class="row">-->
    <!--            <div class="col-md-6">-->
    <!--              <div class="single-input-inner style-bg">-->
    <!--                <input class="input-border" type="text" name="name" placeholder="Your Name" maxlength="100">-->
    <!--                <div class="error-message"></div>-->
    <!--              </div>-->
    <!--            </div>-->
    <!--            <div class="col-md-6">-->
    <!--              <div class="single-input-inner style-bg">-->
    <!--                <input class="input-border" type="email" name="email" placeholder="Your Email" maxlength="100">-->
    <!--                <div class="error-message"></div>-->
    <!--              </div>-->
    <!--            </div>-->
    <!--            <div class="col-md-6">-->
    <!--              <div class="single-input-inner style-bg">-->
    <!--                <input class="input-border" type="text" name="phone" placeholder="Phone" maxlength="100">-->
    <!--                <div class="error-message"></div>-->
    <!--              </div>-->
    <!--            </div>-->
    <!--            <div class="col-md-6">-->
    <!--              <div class="single-input-inner style-bg">-->
    <!--                <input class="input-border" type="text" name="subject" placeholder="Subject" maxlength="100">-->
    <!--                <div class="error-message"></div>-->
    <!--              </div>-->
    <!--            </div>-->
    <!--            <div class="col-12">-->
    <!--              <div class="single-input-inner style-bg">-->
    <!--                <textarea class="input-border" name="message" placeholder="Message" maxlength="1000"></textarea>-->
    <!--                <div class="error-message"></div>-->
    <!--              </div>-->
    <!--            </div>-->
    <!--            <div class="d-flex justify-content-between align-items-center flex-wrap">-->
    <!--              <div class="recaptcha-container">-->
    <!--                <div class="g-recaptcha" data-sitekey="6LebkMcqAAAAAOvA7umi2HMQf9gtMnP11Rvh-L2f"-->
    <!--                  data-callback="enableSubmit"></div>-->
    <!--              </div>-->
    <!--              <div class="col-auto d-flex justify-content-end align-items-center message-button">-->
    <!--                <button id="submitButton" class="btn btn-base border-radius-5 responsive-btn" type="submit"-->
    <!--                  disabled>Send Message</button>-->
    <!--              </div>-->
    <!--            </div>-->
    <!--          </div>-->
    <!--        </form>-->
    <!--        <script>-->
    <!--          function validateForm(event) {-->
    <!--            let valid = true;-->
    <!--            document.querySelectorAll(".error-message").forEach(el => el.innerText = "");-->
    <!--            document.querySelectorAll(".input-border").forEach(input => {-->
    <!--              if (!input.value.trim()) {-->
    <!--                input.nextElementSibling.innerText = "This field is required.";-->
    <!--                valid = false;-->
    <!--              }-->
    <!--            });-->
    <!--            return valid;-->
    <!--          }-->
    <!--        </script> -->

    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->
    
    
    <!-- contact area start -->
    <div class="contact-area pd-top-120 pb-4 contact-area-bottom">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 text-start">
                    <div class="section-title" style="text-align: left !important; padding-left: 15px;">

                        <h2 class="sub-title" style="color: #3f51b5; margin-left: 0 !important; text-align: left;">
                            Contact us
                        </h2>
                        <br>
                        <h3 class="sub-title" style="color: #000000; margin-left: 0 !important; margin-top: 10px; text-align: left;">
                            Need assistance?
                        </h3>

                        <p class="content" style="margin-left: 0 !important; text-align: left; margin-top: 15px;">
                            We're here to support your academic and administrative journey.
                            Whatever you need, we're just a message away!
                        </p>

                        <!-- <ul class="social-media d-flex justify-content-start list-unstyled p-0 mt-3" style="margin-left: 0 !important;">
                            <li class="me-3">
                                <a class="text-white fb-bg" href="https://www.facebook.com/share/18a3ag61ZW/?mibextid=wwXIfr" style="background: #4267B2; padding: 8px 12px; border-radius: 4px; display: inline-block;">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                            </li>
                            <li class="me-3">
                                <a class="text-white insta-bg" href="https://www.instagram.com/northernuniversity?igsh=MWQ0cWFtMWJ5dHVmYQ==" style="background: #E1306C; padding: 8px 10px; border-radius: 4px; display: inline-block;">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            </li>
                            <li>
                                <a class="text-white tiktok-bg" href="https://www.tiktok.com/@northernuniversity?_r=1&_t=ZS-96H05z5wYQS" style="background: black; padding: 8px 10px; border-radius: 4px; display: inline-block;">
                                    <i class="fab fa-tiktok"></i>
                                </a>
                            </li>
                        </ul> -->

              <ul class="social-media d-flex justify-content-start list-unstyled p-0 mt-3" style="margin-left: 0 !important;">
              <li class="me-3">
                <a href="https://www.facebook.com/NorthernUniversityOfficial/" target="_blank">
                  <!-- <i class="fa-brands fa-facebook-f"></i> -->
                  <img src="assets/img/icon/facebook_icon.png" alt="facebook">
                </a>
              </li>

              <li class="me-3">
                <a href="https://www.instagram.com/northernuniversity/" target="_blank">
                  <!-- <i class="fa-brands fa-square-instagram"></i> -->
                  <img src="assets/img/icon/instagram_icon.png" alt="instagram">
                </a>
              </li>

              <li>
               <a href="https://www.tiktok.com/@northernuniversity?_r=1&_t=ZS-96H05z5wYQS" target="_blank">
                  <!-- <i class="fa-brands fa-square-instagram"></i> -->
                  <img src="assets/img/icon/tiktok-icon.webp" alt="Tiktok">
                </a>
                 
              </li>
            </ul>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="contact-page-inner ps-xl-5">
                        <!-- <form id="commentForm" action="Save-Comments.php" method="post">
              <div class="row">
                <div class="col-md-6">
                  <div class="single-input-inner style-bg">
                    <input class="input-border" type="text" name="name" placeholder="Your Name" required maxlength="100"
                      oninput="validateText(this)">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="single-input-inner style-bg">
                    <input class="input-border" type="email" name="email" placeholder="Your Email" required
                      maxlength="100" oninput="validateEmail(this)">
                     <div class="alert-danger"><img src="assets/img/icon/alert.png" alt="">Please Enter a valid Email
                      Address</div>

                    <div class="alert-danger" id="emailAlert">
                      <img src="assets/img/icon/alert.png" alt=""> Please Enter a valid Email Address
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="single-input-inner style-bg">
                    <input class="input-border" type="text" name="phone" placeholder="Phone" required maxlength="100"
                      oninput="validatePhone(this)">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="single-input-inner style-bg">
                    <input class="input-border" type="text" name="subject" placeholder="Subject" required
                      maxlength="100" oninput="validateText(this)">
                  </div>
                </div>
                <div class="col-12">
                  <div class="single-input-inner style-bg">
                    <textarea class="input-border" name="message" placeholder="Message" required
                      maxlength="1000"></textarea>
                  </div>
                </div>

                <div class="d-flex justify-content-between align-items-center flex-wrap">
                  <div class="recaptcha-container">
                    <div class="g-recaptcha" data-sitekey="6LebkMcqAAAAAOvA7umi2HMQf9gtMnP11Rvh-L2f"
                      data-callback="enableSubmit"></div>
                  </div>

                  <div class="col-auto d-flex justify-content-end align-items-center message-button">
                    <button id="submitButton" class="btn btn-base border-radius-5 responsive-btn" type="submit"
                      disabled>Send Message</button>
                  </div>

                </div>

              </div>
              <div id="messageBox" class="message-box">
                <div class="message-content message-sub">
                  <div>
                    <h4 class="fs-5">Your message has been sent successfully!</h4>
                     <span class="message-close message-close-style">&times;</span> 
                  </div>
                </div>
              </div>
            </form> -->

                        <!-- <form id="commentForm" action="Save-Comments.php" method="post" onsubmit="return validateForm(event)">
              <div class="row">
                <div class="col-md-6">
                  <div class="single-input-inner style-bg">
                    <input class="input-border" type="text" name="name" placeholder="Your Name" maxlength="100">
                    <div class="error-message"></div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="single-input-inner style-bg">
                    <input class="input-border" type="email" name="email" placeholder="Your Email" maxlength="100">
                    <div class="error-message"></div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="single-input-inner style-bg">
                    <input class="input-border" type="text" name="phone" placeholder="Phone" maxlength="100">
                    <div class="error-message"></div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="single-input-inner style-bg">
                    <input class="input-border" type="text" name="subject" placeholder="Subject" maxlength="100">
                    <div class="error-message"></div>
                  </div>
                </div>
                <div class="col-12">
                  <div class="single-input-inner style-bg">
                    <textarea class="input-border" name="message" placeholder="Message" maxlength="1000"></textarea>
                    <div class="error-message"></div>
                  </div>
                </div>
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                  <div class="recaptcha-container">
                    <div class="g-recaptcha" data-sitekey="6LebkMcqAAAAAOvA7umi2HMQf9gtMnP11Rvh-L2f"
                      data-callback="enableSubmit"></div>
                  </div>
                  <div class="col-auto d-flex justify-content-end align-items-center message-button">
                    <button id="submitButton" class="btn btn-base border-radius-5 responsive-btn" type="submit"
                      disabled>Send Message</button>
                  </div>
                </div>
              </div>
            </form>
            <script>
              function validateForm(event) {
                let valid = true;
                document.querySelectorAll(".error-message").forEach(el => el.innerText = "");
                document.querySelectorAll(".input-border").forEach(input => {
                  if (!input.value.trim()) {
                    input.nextElementSibling.innerText = "This field is required.";
                    valid = false;
                  }
                });
                return valid;
              }
            </script> -->

                    </div>
                </div>
            </div>
        </div>
    </div>


    <a href="https://wa.me/+923115373846" class="whatsapp-icon" target="_blank" title="Chat with us on WhatsApp">
        <img src="assets1/icons/whatsapp1.png" alt="WhatsApp icon for instant chat support">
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


    <script>
        function validateText(input) {
            const value = input.value;
            // Allow only alphabets, and spaces but not as the first character or multiple spaces in a row
            const sanitizedValue = value.replace(/[^A-Za-z\s]/g, '') // Remove non-alphabetic characters except spaces
                .replace(/^\s+/g, '') // Remove leading spaces
                .replace(/\s{2,}/g, ' '); // Replace multiple spaces with a single space

            if (value !== sanitizedValue) {
                input.value = sanitizedValue; // Update the input value
            }
        }

        function validateText(input) {
            const value = input.value;
            // Allow only alphabets, and spaces but not as the first character or multiple spaces in a row
            const sanitizedValue = value.replace(/[^A-Za-z\s]/g, '') // Remove non-alphabetic characters except spaces
                .replace(/^\s+/g, '') // Remove leading spaces
                .replace(/\s{2,}/g, ' '); // Replace multiple spaces with a single space

            if (value !== sanitizedValue) {
                input.value = sanitizedValue; // Update the input value
            }
        }

        function validatePhone(input) {
            const value = input.value;
            const pattern = /^\+?[0-9]{0,14}$/;

            if (!pattern.test(value)) {
                input.value = value.slice(0, -1); // Remove the last character if it doesn't match the pattern
            }

            // Limit to max 15 characters
            if (value.length > 15) {
                input.value = value.slice(0, 15);
            }
        }


        // function validateEmail(input) {
        //   const value = input.value;
        //   const pattern = /^[A-Za-z].*$/;
        //   if (value && !pattern.test(value)) {
        //     input.value = '';
        //   }
        // }

        // function validateEmail(input) {
        //   const value = input.value;
        //   const pattern = /^[0-9][A-Za-z0-9._%+-]*@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;
        //   if (value && !pattern.test(value)) {
        //     input.value = '';
        //   }
        // }

        function enableSubmit() {
            document.getElementById('submitButton').disabled = false;
        }

        document.querySelector('.message-close').addEventListener('click', function() {
            document.querySelector('#messageBox').style.display = 'none';
        });
    </script>


    <!-- main js  -->
    <script src="assets/js/main.js"></script>

    <script>
        function hideLoader() {
            $('.preloader').fadeOut(100);
        }

        $(document).ready(function() {
            setTimeout(hideLoader, 200);

            // Show the back-to-top button when scrolling down 100px from the top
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






            // Handle form submission with AJAX
            $('#commentForm').on('submit', function(e) {
                e.preventDefault();
                const emailInput = $(this).find('input[name="email"]');
                const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

                if (!emailPattern.test(emailInput.val()) && emailInput.val() !== '') {
                    let alertBox = document.getElementsByClassName("alert-danger")[0];
                    alertBox.style.display = "block";

                    // Hide the message after 3 seconds (3000 milliseconds)
                    setTimeout(function() {
                        alertBox.style.display = "none";
                    }, 5000);

                    return;
                }


                //Trigger validation
                //emailInput[0].reportValidity();


                var formData = $(this).serialize();
                $('#submitButton').text('Sending...').prop('disabled', true);

                $.ajax({
                    type: 'POST',
                    url: $(this).attr('action'),
                    data: formData,
                    success: function(response) {
                        console.log('Response:', response); // Debugging response

                        const messageBox = document.getElementById('messageBox');

                        // Show the message box
                        messageBox.style.display = 'flex';
                        messageBox.style.alignItems = 'center';
                        messageBox.style.justifyContent = 'center';
                        $('.message-content').fadeIn(); // Optional: Fade in the message content

                        // Reset the form
                        $('#commentForm')[0].reset();

                        $('#submitButton').text('Send Message').prop('disabled', false);
                    },
                    error: function(xhr, status, error) {
                        console.log('Error:', error); // Debugging error
                        alert('Error, please try again2.');
                        $('#submitButton').text('Send Message').prop('disabled', false);
                    }
                });
            });

            // Close message box
            $(document).on('click', '.message-close', function() {
                document.getElementById('messageBox').style.display = 'none';
            });
        });
    </script>


    <script>
        function enableSubmit() {
            document.getElementById('submitButton').disabled = false;

            // Uncheck reCAPTCHA after 20 seconds and disable the submit button
            setTimeout(() => {
                grecaptcha.reset();
                document.getElementById('submitButton').disabled = true;
                messageBox.style.opacity = "0";
            }, 20000);
        }

        // function showSuccessMessage() {
        //   const messageBox = document.createElement("div");
        //   messageBox.classList.add("alert", "alert-success");
        //   messageBox.innerText = "Your message has been sent successfully!";
        //   document.getElementById("commentForm").appendChild(messageBox);

        //   setTimeout(() => {
        //     messageBox.style.opacity = "0";
        //     setTimeout(() => messageBox.remove(), 1000);
        //   }, 5000);
        // }

        // Optionally, you can add additional logic to reset reCAPTCHA and disable the button
        // if the form is reset or if the user interacts with the form in certain ways.
    </script>

</body>

</html>