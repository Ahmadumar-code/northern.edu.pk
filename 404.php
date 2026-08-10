<?php
// Tell browser and search engine it's a 404
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="robots" content="noindex">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 Page Not Found | Northern University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="assets/css/animate.min.css">
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/facultystyle.css">
  <link rel="stylesheet" href="assets/css/flowchart.min.css">
  <link rel="stylesheet" href="assets/css/fontawesome.min.css">
  <link rel="stylesheet" href="assets/css/magnific.min.css">
  <link rel="stylesheet" href="assets/css/nice-select.min.css">
  <link rel="stylesheet" href="assets/css/owl.min.css">
  <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
  <link rel="stylesheet" href="assets/css/rtl-style.min.css">
  <link rel="stylesheet" href="assets/css/slick.min.css">
  <link rel="stylesheet" href="assets/css/style1.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
  <link rel="stylesheet" href="assets/css/inpage-style.css">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">


    <style>
        body {
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }        

        .error-container {
            text-align: center;
            max-width: 600px;
        }

        .error-code {
            font-size: 96px;
            font-weight: bold;
            color: #dc3545;
        }

        .error-message {
            font-size: 24px;
            margin-bottom: 20px;
        }

        .btn-hm {
            /* margin: 5px; */
            background-color: #3e4095;
            color: white;
            padding: 10px 20px;
            text-align: center;
            border-radius: 10px;
        }
        .btn-hm:hover {
            
            color: white;
            
        }
        /* .btn-hm:hover {
            background-color: #3e4095;
            color: white;
            padding: 10px 20px;
        } */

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

        /* Mobile Styling */
        @media (max-width: 600px) {
            h1 {
                font-size: 2rem;
            }

            .eyes {
                gap: 15px;
            }

            .eye {
                width: 60px;
                height: 60px;
            }

            .pupil {
                width: 20px;
                height: 20px;
            }

            .message {
                font-size: 1.2rem;
                color: white;
            }

            .funny-lines {
                font-size: 1rem;
                color: white;
            }

            .btn {
                font-size: 1rem;
                padding: 8px 16px;
            }
        }

        @media (min-width: 768px) and (max-width: 991px) {

.fixed-navbar-new {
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

.media-body {
  margin-top: 30px;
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
      #border-radius-10 {
        border-radius: 10px;
        height: 470px !important;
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

      #border-radius-10 {
        border-radius: 10px;
        height: 490px !important;
      }
    }
        
    </style>
</head>
<body class="container-fluid">


    <div class="error-container">
    <div class="preloader">
    <div class="loader"></div>
  </div>

  <div class="fixed-navbar-new">
    <?php include 'navbar.php'; ?>
  </div>
        <div class="error-code">404</div>
        <div class="error-message">Oops! The page you’re looking for isn’t available.</div>
        <p>It might have been moved or deleted.</p>
        <a href="index.php" class="btn-hm">Go to Homepage</a>
        <a href="contact-us.php" class="btn-hm">Contact Support</a>
    </div>

    <a href="https://wa.me/+923115373846" class="whatsapp-icon" target="_blank" title="Chat with us on WhatsApp">
  <img src="assets1/icons/whatsapp1.png" alt="WhatsApp icon for instant chat support">
</a>



    <!-- Loading Effect -->
  <script>
    function hideLoader() {
      $('.preloader').fadeOut(100);
    }

    $(document).ready(function() {
      setTimeout(hideLoader, 200); // Hide the loader after 1 second
    });
    let slides = document.querySelectorAll('.slider img');
    let currentSlide = 0;

    function showSlide(index) {
      slides.forEach((slide, i) => {
        slide.style.opacity = (i === index) ? 1 : 0;
      });
    }

    function nextSlide() {
      currentSlide = (currentSlide + 1) % slides.length;
      showSlide(currentSlide);
    }

    setInterval(nextSlide, 3000); // Change slide every 5 seconds
    showSlide(currentSlide);
  </script>
</body>
</html>
