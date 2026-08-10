<style>
  @media (max-width: 991px) {
    .row>* {
      justify-content: center;
      flex-shrink: 0;
      width: 100%;
      max-width: 100%;
      padding-right: calc(var(--bs-gutter-x)* .5);
      padding-left: calc(var(--bs-gutter-x)* .5);
      margin-top: var(--bs-gutter-y);
    }

  }

  /* p.footer-text {
    color: white;
    border: none;
    padding: 8px;
    font-size: 17px;
    text-align: justify;
    margin: 0;
    line-height: 1.6;
    max-width: 300px;
    word-spacing: 1px;
    letter-spacing: 0.2px;  
  } */


  .widget-recent-post table tbody tr:hover a {
    color: gold;
  }

  .whatsapp-btn {
    color: green;
    background-color: white;
    border-color: green;
    border-radius: 20px;
    min-height: 70px;
    width: 300px;
    transition: background-color 0.3s, color 0.3s;
  }

  .whatsapp-btn:hover {
    background-color: azure;
    color: white;
  }

  .whatsapp-btn img {
    transition: filter 0.3s;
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

  .btn:hover,
  .btn-base:hover,
  .bg-base-9:hover {
    color: inherit;
    background-color: inherit;
  }

  @media only screen and (min-width: 768px) and (max-width: 991px) {
    #footer-margin {
      margin-top: -80px;
    }

    .widget-about {
      text-align: justify;
      font-size: 24px;
      margin-left: 8px;
    }

    .margin-1 {
      /* margin-left: -50px !important; */
    }
  }

  @media (max-width: 768px) {
    .whatsapp-btn {
      margin-top: -20px;
      color: green;
      background-color: white;
      border-color: green;
      border-radius: 20px;
      min-height: 70px;
      width: 300px;
      transition: background-color 0.3s, color 0.3s;
    }

    /* .footer-subscribe .footer-subscribe-inner h2 {
      color: #fff;
      font-size: 25px;
      margin-bottom: -5px;
    } */

    .apply-now-btn {
      font-size: 14px;
      padding: 8px 16px;
    }

    .footer-area {
      padding-left: 10px;
      padding-right: 10px;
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

    .whatsapp-btn p {
      font-size: 18px;
      /* Adjust font size for smaller screens */
    }

    .widget-about {
      text-align: justify;
      font-size: 24px;
      margin-left: 8px;
    }

    #footer-margin {
      margin-top: -80px;
    }
  }

  @media (max-width: 480px) {
    .widget-about {
      text-align: justify;
      font-size: 24px;
      margin-left: 8px;

    }

    #footer-margin {
      margin-top: -80px;
    }

    .margin {
      margin-left: 24px !important;
    }


  }

  /* Extra small screens like Galaxy Z Fold 5 folded */
  @media (max-width: 400px) {
    .widget-about {
      font-size: 20px;
    }

    #footer-margin {
      margin-top: -40px;
    }

    .widget-title {
      font-size: 20px !important;
    }

    .list-unstyled li a {
      font-size: 18px !important;
    }

    .whatsapp-btn {
      width: 250px;
      min-height: 60px;
    }

    .whatsapp-btn p {
      font-size: 16px;
    }
  }

  .widget-about {
    text-align: left;
    font-size: 24px;
    margin-top: 10px;
    margin-left: 8px;
  }

  .list-unstyled {
    padding: 0;
    list-style: none;
  }

  .list-unstyled li {
    margin-bottom: 10px;
  }

  .list-unstyled li a {
    text-decoration: none;
    color: white;
  }

  .list-unstyled li a:hover {
    color: gold;
  }

  .social-media {
    list-style: none;
    padding: 0;
    display: flex;
    gap: 0px;
  }

  .footer-area .widget_about .details .social-media li a {
    /* border: 1px solid #cdd8f9;
    background: white;
    color: var(--heading-color); */
    height: 40px;
    width: 40px;
    border-radius: 50%;
    font-size: 24px;
    transition: none;
    border: none !important;
  }

  .links a {
    pointer-events: auto !important;
    position: relative;
    z-index: 9999;
  }

  .social-media a {
    pointer-events: auto !important;
    /* لنکس کو کلک ایبل بناتا ہے */
    position: relative;
    z-index: 9999;
    /* دوسرے عناصر کے اوپر لاتا ہے */
  }

  .social-media li {
    cursor: pointer;
    /* کرسر کو pointer بناتا ہے */
  }

  /* /* .footer-area .widget_about .details .social-media li {
    display: flex;
  } */

  /* .footer-area .widget_about .details .social-media li:nth-child(1) a {
  color: #3b5998;
  align-items: center;
  justify-content: center;
  transition: all 0.3s ease;
} */

  */
  /* .footer-area .widget_about .details .social-media li:nth-child(2) a {
    color: #C13584;
    background-color: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
  } */

  /* .footer-area .widget_about .details .social-media li:nth-child(3) a {
    color: #FF0000;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
  } */

  /* .footer-area .widget_about .details .social-media li:nth-child(1) a:hover {
    color: #3b5998 !important;
    background-color: #3b5998;
  }

  .footer-area .widget_about .details .social-media li:nth-child(2) a:hover {
    color: #C13584 !important;
    background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
    border-radius: 50%;
  }

  .footer-area .widget_about .details .social-media li:nth-child(3) a:hover {
    color: #FF0000 !important;
    background-color: #FF0000;
  } */
  .links {
    color: white !important;
  }

  .list-unstyled li:hover {
    color: gold !important;
    background-color: transparent !important;
    padding-left: 0px !important;
    padding-top: 2px !important;
    padding-bottom: 0px !important;

  }
</style>


<footer class="footer-area pt-0 bg-cover" style="background-image: url('./assets/img/bg/footer.png');background-position: center;background: no-repeat;width:auto;ss">
  <!-- <div class="footer-subscribe">

  </div> -->
  <div class="container pt-5 pb-4" id="footer-margin">
    <div class="row g-4">
      <div class="col-lg-3 col-md-6 mt-5">
        <div class="widget widget_about text-center text-md-start">
          <div class="thumb Logo mb-3">
            <!-- <img src="assets/img/about/Whitelogo.webp" alt="img" style="width: 120px; height: auto; margin-left: 20px;"> -->
            <h3 class="widget-title widget-about">About
              Us</h3>
            <table style="border-collapse: collapse; width: 100%; border:none; margin-top:0px">
              <tbody>
                <tr>
                  <td style="border:none; padding:0;">
                    <!-- <a href="https://maps.app.goo.gl/Rbpm1FNwJTe3C8fH8" target="_blank"
                      style="color: white; text-decoration: none;" onmouseover="this.style.color='gold';"
                      onmouseout="this.style.color='white';">
                      Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan
                    </a> -->
                    <p style="color: white; border: none; padding: 8px; font-size: 17px; text-align:justify;">At
                      Northern University, we provide a transformative education with personalized attention,
                      fostering leadership, innovation.</p>

                    <!-- <p class="footer-text">
                      At Northern University, we provide a transformative education with personalized attention,
                      fostering leadership, innovation.
                    </p> -->

                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="details" style="text-align: left;">
            <ul class="social-media d-flex justify-content-center justify-content-md-start">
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
      </div>
      <div class="col-lg-3 col-md-6 mt-5 offset-lg-1 margin">
        <div class="widget widget_nav_menu text-center text-md-start">
          <h3 class="widget-title" style="text-align: left; font-size: 24px; margin-top:10px; margin-left:-15px;">All
            Links</h3>

          <ul class="list-unstyled" style="margin-left:-15px;">
            <li class="mb-2 links"><a href="About-Us.php" style="font-size: 20px;  color: white !important;"><i style="color: white; font-size: 18px;"
                  class="fas fa-arrow-right me-1"></i> About
                us</a></li>
            <li class="mb-2 links"><a href="admission.php" style="font-size: 20px;  color: white !important;"><i
                  style="color: white; font-size: 18px;" class="fas fa-arrow-right me-1"></i>
                Admissions</a></li>
            <li class="mb-2 links"><a href="CS.php?program=bscs" style="font-size: 20px;  color: white !important;"><i
                  style="color: white; font-size: 18px;" class="fas fa-arrow-right me-1" style="font-size: 20px;"></i>
                Academic
                Programs</a></li>
            <li class="links"><a href="Contact-Us.php" style="font-size: 20px;  color: white !important;"><i style="color: white; font-size: 18px;"
                  class="fas fa-arrow-right me-1"></i>
                Contact us</a>
            </li>

          </ul>

          <!-- <table style="border-collapse: collapse; width: 100%; border:none; margin-top:0px">
            <tbody>
              <tr>
                <td style="border: none; padding: 8px;">
                  <i style="color: white; font-size: 18px;" class="fas fa-arrow-right"></i>
                </td>
                <td style="color: white; border: none; padding: 8px; text-align:left">
                  <a href="About-Us.php" target="_blank" style="color: white; text-decoration: none; font-size: 20px;"
                    onmouseover="this.style.color='gold';" onmouseout="this.style.color='white';">
                    About us
                  </a>
                </td>
              </tr>
              <tr>
                <td style="border: none; padding: 8px;">
                  <i style="color: white; font-size: 18px;" class="fas fa-arrow-right"></i>
                </td>
                <td style="color: white; border: none; padding: 8px;text-align:left">
                  <a href="admission.php" style="color: white; text-decoration: none; font-size: 20px;"
                    onmouseover="this.style.color='gold';" onmouseout="this.style.color='white';">
                    Admissions
                  </a>
                </td>
              </tr>
              <tr>
                <td style="border: none; padding: 8px;">
                  <i style="color: white; font-size: 18px;" class="fas fa-arrow-right"></i>
                </td>
                <td style="color: white; border: none; padding: 8px;text-align:left">
                  <a href="CS.php?program=bscs" style="color: white; text-decoration: none; font-size: 20px;"
                    onmouseover="this.style.color='gold';" onmouseout="this.style.color='white';">
                    Academic Programs
                  </a>
                </td>
              </tr>
              <tr>
                <td style="border: none; padding: 8px;">
                  <i style="color: white; font-size: 18px;" class="fas fa-arrow-right"></i>
                </td>
                <td style="color: white; border: none; padding: 8px;text-align:left">
                  <a href="Contact-Us.php" style="color: white; text-decoration: none; font-size: 20px;"
                    onmouseover="this.style.color='gold';" onmouseout="this.style.color='white';">
                    Contact Us
                  </a>
                </td>
              </tr>
            </tbody>
          </table> -->
        </div>
      </div>
      <style>
        td a {
          color: white !important;
        }
      </style>

      <div class="col-lg-4 col-md-6 mt-5 margin">
        <div class="widget widget-recent-post text-center text-md-start">
          <h3 class="widget-title" style="text-align: left; font-size: 24px; margin-top:10px;margin-left:-15px;">Contact
            Info</h3>
          <table style="border-collapse: collapse; width: 100%; border:none; margin-top:0px;margin-left:-20px;">
            <tbody>
              <tr>
                <td style="border: none; padding: 21px;">
                  <i style="color: white;margin-left: -15px;" class="fas fa-map-marker-alt"></i>
                </td>
                <td style="color: white; border: none; padding: 8px; text-align:left">
                  <a href="https://maps.app.goo.gl/Rbpm1FNwJTe3C8fH8" target="_blank"
                    style="color: white; text-decoration: none; font-size: 18px;" onmouseover="this.style.color='gold';"
                    onmouseout="this.style.color='white';">
                    Wattar Walai, Ziarat Kaka Sahib Road, Nowshera, KP, Pakistan
                  </a>
                </td>
              </tr>
              <tr>
                <td style="border: none; padding: 8px;">
                  <i style="color: white; margin-right: 8px;" class="fas fa-phone-alt"></i>
                </td>
                <td style="color: white; border: none; padding: 8px;text-align:left">
                  <a href="tel:0923616000" style="color: white; text-decoration: none; font-size: 18px;"
                    onmouseover="this.style.color='gold';" onmouseout="this.style.color='white';">
                    092 3616000
                  </a>
                </td>
              </tr>
              <tr>
                <td style="border: none; padding: 8px;">
                  <i style="color: white; margin-right: 8px;" class="fas fa-envelope"></i>
                </td>
                <td style="color: white; border: none; padding: 8px;text-align:left">
                  <a href="mailto:admissions@northern.edu.pk"
                    style="color: white; text-decoration: none; font-size: 18px;" onmouseover="this.style.color='gold';"
                    onmouseout="this.style.color='white';">
                    admissions@northern.edu.pk
                  </a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</footer>

<script>
  document.querySelectorAll('.social-media a').forEach(link => {
    link.addEventListener('click', (e) => {
      e.preventDefault(); // Default روکتا ہے
      window.open(link.getAttribute('href'), '_blank'); // ئی ٹیب میں کھولتا ہ
    });
  });
  document.querySelectorAll(".links a").forEach(link => {
    link.addEventListener('click', (e) => {
      e.preventDefault(); // Default روکنا ہے تاکہ ہم اپنا redirect کریں
      window.location.href = link.getAttribute('href'); // اسی ٹیب میں کھولتا ہے
    });
  });
</script>
<!-- Put this before </body> -->

<script>
  document.addEventListener("DOMContentLoaded", function() {
    const imgs = document.querySelectorAll("img");

    imgs.forEach(img => {
      let src = img.getAttribute("src");

      if (src && src.includes(".")) {
        // Replace everything after last dot with .webp
        let newSrc = src.replace(/(\.[^.]+)$/, ".webp");
        img.setAttribute("src", newSrc);
      }

      // Also handle srcset if present
      let srcset = img.getAttribute("srcset");
      if (srcset) {
        let newSrcset = srcset.replace(/(\.[^.]+)(\s|$)/g, ".webp$2");
        img.setAttribute("srcset", newSrcset);
      }
    });
  });
</script>
<script>
  document.addEventListener("DOMContentLoaded", function() {
    const imgs = document.querySelectorAll("img");

    imgs.forEach(img => {
      let src = img.getAttribute("src");

      if (src && src.includes(".svg")) {
        // Replace .svg with .webp
        let newSrc = src.replace(/\.svg$/, ".webp");
        img.setAttribute("src", newSrc);
      }

      // Also handle srcset if present
      let srcset = img.getAttribute("srcset");
      if (srcset) {
        let newSrcset = srcset.replace(/\.svg(\s|$)/g, ".webp$1");
        img.setAttribute("srcset", newSrcset);
      }
    });
  });
</script>

<script src="assets/js/fontawesome.min.js"></script>
<script src="assets/js/all.js"></script>
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>

<script src="assets/js/main.js"></script>