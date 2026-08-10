<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
    }

    nav {
        position: fixed;
        z-index: 1000;
        width: 100%;
        background-color: #F3F6FB;
        color: #fff;
        padding: 25px 50px;
        display: flex !important;
        font-size: 20px;
        font-weight: 600;
        align-items: center;
        justify-content: space-evenly;
        border-bottom: 2px solid #3e4095;
        min-height: 120px;
    }

    nav h2 {
        font-size: 28px;
    }

    .nav-toggle-new {
        display: none;
        font-size: 24px;
        background-color: transparent;
        color: #3e4095;
        border: none;
        border-radius: 5px;
        padding: 8px 12px;
        cursor: pointer;
        position: relative;
        z-index: 100;
    }

    .nav-links-new {
        list-style: none;
        display: flex;
        gap: 35px;
        flex-wrap: wrap;
        align-items: center;
        position: relative;
        z-index: 1000;
        color: #3e4095;
    }

    .nav-links-new li {
        position: relative;
        cursor: pointer;
    }

    .nav-links-new li a {
        color: #3e4095 !important;
        font-weight: 700 !important;
        font-size: 20px !important;
        text-decoration: none;
    }

    .nav-links-new li {
        font-size: 20px !important;
    }

    .btn {
        color: #000 !important;
    }

    li a:hover {
        background: transparent !important;
    }

    .nav-links-new li:hover {
        background-color: #d0d0e079;
        padding: 12px 12px;
        border-radius: 10px;
    }

    .nav-links-new li ul {
        position: absolute;
        top: 100%;
        left: 0;
        background-color: #fdffffff;
        display: none;
        list-style: none;
        padding: 0 !important;
        /* <--- CHANGE: Padding 0 kar diya */
        margin-top: 0 !important;
        /* <--- CHANGE: Gap remove karne ke liye */
        color: #3e4095;
        font-weight: 600;
        border-radius: 4px;
        min-width: 280px;
        z-index: 99;
        border: 1px solid #00000070;
        box-shadow: 0px 0px 10px #000000a7;
        max-width: 95vw;
    }
    .dropdown-toggle ~ ul {
        display: none !important;
    }

    .has-sub.open > ul {
        display: block !important;
    }
    /* ====================================================================================================================== */
    /* Only show submenu on hover for large screens */
    @media (min-width: 769px) {
        

        .nav-links-new li:hover>ul,
        .nav-links-new li ul:hover {
            display: block;
        }

        .nav-links-new li ul li:hover>ul {
            display: block;
        }

        /* Make top-level li not the containing block so dropdown can center relative to the nav list */
        .nav-links-new {
            position: relative; /* ensure positioned ancestor if needed */
        }

        /* Make the top-level li positioned so dropdowns align to their parent */
        .nav-links-new > li {
            position: relative !important;
        }

        /* Left-align top-level dropdowns under their parent (desktop) */
        .nav-links-new > li > ul,
        .nav-links-new > li:hover>ul,
        .nav-links-new > li:focus-within>ul,
        .nav-links-new > li.open>ul {
            left: 0 !important;
            right: auto !important;
            transform: none !important;
            box-sizing: border-box;
            text-align: left !important;
            min-width: 280px;
            margin: 0 !important;
        }

        /* Override submenu text alignment for desktop to left */
        .nav-links-new li ul li a {
            text-align: left !important;
            padding-left: 18px !important;
        }
    }

    /* Show submenu when open (mobile) */
    .nav-links-new li.open>ul {
        display: block;
    }

    .nav-links-new li ul li {
        
        white-space: nowrap !important;
        position: relative;
        border: none !important;
        padding: 12px 15px;
        /* <--- CHANGE: Yahan padding add ki taake text na chipke */
        max-width: auto;
        box-sizing: border-box;
    }

    li ul li a {
        font-size: 17px !important;
        display: block;
        white-space: nowrap !important;
        line-height: 1.3;
        text-decoration: none !important;
        border-bottom: none !important;
    }

    li ul li a:hover,
    li ul li a:focus,
    li ul li a:active {
        text-decoration: none !important;
        border-bottom: none !important;
    }

    .nav-links-new li ul li ul {
        top: -20px;
        left: 100%;
        margin-left: 5px;
    }

    .opennav {
        position: fixed;
        overflow-Y: scroll;
        height: 100vh;
        overflow-x: hidden;
    }

    .nav-links-new li ul li:hover {
        background-color: #dddee0;
    }

    .apply-now-btn {
        font-size: 18px !important;
        padding: 28px 45px !important;
    }
    

    @media (max-width: 1300px) {
        .logo-new {
            height: 90px;
            width: 90px;
        }

        .logo-new img {
            height: 90px;
            width: 90px;
        }

        nav {
            padding: 20px 30px;
            font-size: 18px;
            min-height: 110px;
        }

        .nav-links-new {
            gap: 25px;
        }

        .nav-links-new li a {
            font-size: 18px !important;
        }

        .nav-links-new li {
            font-size: 18px !important;
        }
    }

    @media (max-width: 1150px) {
        .logo-new {
            height: 85px;
            width: 85px;
        }

        .logo-new img {
            height: 85px;
            width: 85px;
        }

        nav {
            padding: 18px 25px;
            font-size: 17px;
            min-height: 105px;
        }

        .nav-links-new {
            gap: 10px;
        }

        .nav-links-new li ul {
            position: absolute;
            top: 100%;
            left: -135px;
        }

        .nav-links-new li a {
            font-size: 17px !important;
        }

        .nav-links-new li {
            font-size: 17px !important;
        }

        .apply-now-btn {
            font-size: 17px !important;
            padding: 25px 40px !important;
        }
    }

    .nav-links-new li:hover {
        background: #d0d0e079 !important;
        padding: 8px 8px !important;
    }



    /* =================================================================================================================== */
    /* START: Mobile Styles - MODIFIED SECTION */
    /* =================================================================================================================== */
    @media (max-width: 768px) {
        .nav-toggle-new {
            display: block;
        }

        nav {
            justify-content: space-between;
            padding: 15px 20px;
            min-height: auto;
        }

        .nav-links-new {
            display: none;
            flex-direction: column;
            gap: 15px;
            width: 100%;
            text-align: center;
            margin-top: 15px;
        }

        .nav-links-new.activeNav {
            display: flex;
        }

        /* --- MODIFICATION STARTS HERE --- */

        /* Removed padding from li to fix dropdown positioning gap */
        .nav-links-new li {
            padding: 0px;
        }

        /* Moved the padding to the 'a' tag so the text still has spacing */
        .nav-links-new li a {
            padding: 12px 0px;
            display: block;
            margin: 0 auto;
            /* Ensures the padding creates the clickable height */
            width: 100% !important;
            text-align: center !important;
        }

        /* --- MODIFICATION ENDS HERE --- */

        /* Fix long program names on mobile */
        .nav-links-new li ul li a {
            word-wrap: break-word;
            overflow-wrap: break-word;
            white-space: normal !important;
            word-break: break-word;
            line-height: 1.4;
            padding: 12px 10px !important;
            max-width: 100%;
            display: block;
            text-align: center !important;
        }

        .nav-links-new li ul {
            position: static;
            margin-top: 10px;
            padding-left: 0;
            width: 100% !important;
            min-width: 100% !important;
            max-width: 100% !important;
        }

        .nav-links-new li ul li {
            padding: 8px 10px !important;
            white-space: normal !important;
            word-break: break-word !important;
            overflow-wrap: break-word !important;
        }

        .nav-links-new li ul li ul {
            margin-left: 0;
            overflow-Y: scroll;
            
        }

        .apply-btn {
            display: none;
        }

        .div-new {
            display: none;
        }

        .apply-now-btn {
            font-size: 16px !important;
            padding: 22px 35px !important;
            margin: 0px 0px !important;
        }

        .nav-links-new li a {
            font-size: 17px !important;
        }

        .apply-now-btn {
            font-size: 14px !important;
        }

        .nav-links-new li ul {
            box-shadow: 0px 0px 7px #00000042;
            border: none;
            padding: 0px !important;
            width: 100% !important;
        }

        /* Ensure dropdown items don't overflow on mobile */
        .ulclass {
            width: 100% !important;
            max-width: 100% !important;
            overflow-x: hidden !important;
        }

        .nav-links-new li {
            background: transparent !important;
            width: 100%;
        }
    }

    /* =================================================================================================================== */
    /* END: Mobile Styles */
    /* =================================================================================================================== */

    /* Extra small screens like Galaxy Z Fold 5 folded */
    @media (max-width: 400px) {
        .nav-links-new li a {
            font-size: 16px !important;
        }

        .nav-links-new li ul li a {
            font-size: 13px !important;
            padding: 10px 8px !important;
            line-height: 1.3;
            white-space: normal !important;
            word-break: break-word !important;
            overflow-wrap: break-word !important;
            
        }

        .nav-links-new li ul {
            padding: 0px !important;
            width: 100% !important;
        }

        .nav-links-new li ul li {
            padding: 8px 6px !important;
            white-space: normal !important;
            word-break: break-word !important;
        }
    }

    .logo-new {
        height: 110px;
        width: 110px;
        position: relative;
        z-index: 100;
    }

    .logo-new img {
        height: 110px;
        width: 110px;
    }

    .div-new {
        position: absolute;
        top: 0px;
        left: 0px;
        z-index: 0;
        height: 140px;
        width: 450px;
    }

    .div-new img {
        height: 140px;
        width: 450px;
    }

    .fa-solid {
        font-size: 16px;
    }

    ul {
        margin-bottom: 0px !important;
    }

    /* Highlight activeNav li with red background */
    .nav-links-new li.activeNav {
        background: transparent !important;
    }

    .nav-links-new > li.activeNav > a {
        border-radius: 10px 10px 0px 0px;
        border-bottom: 2px solid #3e4095;
        padding-bottom: 5px;
        /* width: fit-content !important;
    display: inline-block !important;
    margin: 0 auto !important; */
        width: fit-content !important;
        display: inline-block !important;
       
    }

    /* Hide both by default */
    #bars,
    #cross {
        display: none;
        font-size: 30px;
        background: none;
        border: none;
        cursor: pointer;
        color: #3e4095;
        z-index: 1001;
        padding: 10px 14px;
        transition: color 0.3s ease, transform 0.3s ease;
    }

    #bars:hover,
    #cross:hover {
        color: #2c2f80;
        transform: scale(1.1);
    }

    .main-nav {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: fit-content;
    }

    /* Show hamburger menu on mobile */
    @media (max-width: 768px) {
        #bars {
            display: block;
        }

        .ulclass {
            width: 340px !important;
            /* overflow-X: scroll; */
        }

        nav {
            justify-content: start;
            flex-direction: column;
        }

        /* When menu is open, show cross instead */
        .nav-links-new.activeNav~#bars {
            display: none;
        }

        .main-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }

        .nav-links-new.activeNav~#cross {
            display: block;
        }
    }

    .nav-listitem {
        background-color: transparent !important;
        color: #3e4095 !important;
    }

    .nav-listitem a {
        cursor: pointer !important;
    }

    .active {
        color: #3e4095 !important;
    }

    .apply-btn-li:hover {
        background-color: transparent !important;
    }

    .has-sub.active {
        background-color: transparent !important;
        color: #3e4095 !important;
    }
</style>


<nav id="nav">
    <div class="main-nav">
        <div class="div-new"> <img class="navbar-shape" src="assets/img/about/0.png" alt="img"></div>
        <h2 class="logo-new"><img src="assets/img/all-img/logo.webp" alt="img"></h2>
        <button class="nav-toggle-new" id="bars" onclick="toggleMenu(this)">☰</button>
        <button class="nav-toggle-new" id="cross" onclick="toggleMenu(this)">✖</button>
    </div>
    <ul class="nav-links-new" id="navLinks">
        <li class="nav-listitem"><a href="index.php" class="text-sm">Home</a></li>
        <li class="nav-listitem"><a href="About-Us.php" class="text-sm">About Us</a></li>

        <li class="has-sub">
            Admissions <i class="fa-solid fa-caret-down"></i>
            <ul class="list-ul"style="overflow-Y:auto; max-height: 60vh;">
                <li class="nav-listitem"> <a href="admission.php?content=admission-form" class="dropdown-item"
                        style="font-size: 17px;" data-target="admission-form">Admission Form</a></li>
                <li class="nav-listitem"><a href="admission.php?content=apply" class="dropdown-item" style="font-size: 17px;"
                        data-target="apply">How to Apply</a></li>
                <li class="nav-listitem"><a href="admission.php?content=fee-structure" class="dropdown-item"
                        style="font-size: 17px;" data-target="fee-structure">Fee Structure</a></li>
                <li class="nav-listitem"> <a href="admission.php?content=fee-refund" class="dropdown-item"
                        style="font-size: 17px;" data-target="fee-refund">Fee Refund Policy</a></li>
                <li class="nav-listitem"> <a href="admission.php?content=migration" class="dropdown-item"
                        style="font-size: 17px;" data-target="migration">Migration / Transfer of Students</a></li>
                <li class="nav-listitem"><a href="admission.php?content=scholarship" class="dropdown-item"
                        style="font-size: 17px;" data-target="scholarship">Financial Aid / Scholarships</a></li>
                <li class="nav-listitem"> <a href="admission.php?content=foreign-applicants" class="dropdown-item"
                        style="font-size: 17px;" data-target="foreign-applicants">Foreign Applicants</a></li>
                <li class="nav-listitem"> <a href="admission.php?content=faqs" class="dropdown-item" style="font-size: 17px;"
                        data-target="faqs">Admission FAQ's</a></li>
            </ul>
        </li>

        <li class="has-sub">
            Faculties <i class="fa-solid fa-caret-down"></i>
            <ul>
                <li class="nav-listitem"> <a href="FASS.php" class="dropdown-item" style="font-size: 17px;">FASS</a></li>
                <li class="nav-listitem"> <a href="FEIT.php" class="dropdown-item" style="font-size: 17px;">FEIT</a>
                </li>
                <li class="nav-listitem"> <a href="FAS.php" class="dropdown-item" style="font-size: 17px;">FAS</a>
                </li>
                <li class="nav-listitem"> <a href="FS.php" class="dropdown-item" style="font-size: 17px;">FS</a>
                </li>
            </ul>
        </li>
        <li class="has-sub">
            Programs <i class="fa-solid fa-caret-down"></i>
            <ul class="ulclass" style="overflow-Y:scroll; overflow-x:hidden; overflow-wrap: normal; height: 500px;">
                <li class="nav-listitem"> <a href="English.php?program=adp-eng" class="dropdown-item" style="font-size: 17px;">ADP
                        English</a></li>
                <li class="nav-listitem"><a href="Mathematics.php?program=adp-math" class="dropdown-item" style="font-size: 17px;">ADP
                        Mathematics</a></li>
                <li class="nav-listitem"> <a href="Business.php?program=bba" class="dropdown-item" style="font-size: 17px;">BBA</a>
                </li>
                 <li class="nav-listitem"> <a href="Business.php?program=accounting" class="dropdown-item" style="font-size: 17px;">BS Accounting & Finance</a>
                </li>
                <li class="nav-listitem"><a href="alliedHealth.php?program=Aesthetics" class="dropdown-item" style="font-size: 17px; ">BS
                        Aesthetics & Skin Care Technology
                    </a></li>
                <li class="nav-listitem"><a href="alliedHealth.php?program=anesthesia" class="dropdown-item" style="font-size: 17px;">BS
                        Anesthesia Technology</a></li>

                <li class="nav-listitem"> <a href="CS.php?program=bscs" class="dropdown-item" style="font-size: 17px;">BSCS</a></li>
                <li class="nav-listitem"> <a href="CS.php?program=bscsai" class="dropdown-item" style="font-size: 17px;">BSCS (AI)</a>
                </li>

                <li class="nav-listitem"> <a href="CS.php?program=bscscyber" class="dropdown-item" style="font-size: 17px;">BSCS (Cyber)</a>
                </li>
                <li class="nav-listitem"> <a href="CS.php?program=bscsdata" class="dropdown-item" style="font-size: 17px;">BSCS (Data Sciences)</a>
                </li>
                <li class="nav-listitem"><a href="CS.php?program=bsIT" class="dropdown-item" style="font-size: 17px;">BSCS (IT)
                    </a></li>
                <li class="nav-listitem"> <a href="CS.php?program=bscsse" class="dropdown-item" style="font-size: 17px;">BSCS (Software Engineering)</a></li>
               <li class="nav-listitem"><a href="alliedHealth.php?program=Cardiology" class="dropdown-item" style="font-size: 17px;"> BS Cardiology Technology </a></li>
               <li class="nav-listitem"> <a href="Environmental.php?program=climate" class="dropdown-item" style="font-size: 17px;">BS Climate Change</a></li>
                <li class="nav-listitem"><a href="alliedHealth.php?program=Clinical" class="dropdown-item" style="font-size: 17px;">
                        BS Clinical Psychology
                    </a></li>
                <li class="nav-listitem"><a href="alliedHealth.php?program=Dental" class="dropdown-item" style="font-size: 17px;">BS
                        Dental Technology
                    </a></li>
                <li class="nav-listitem"><a href="alliedHealth.php?program=Emergency" class="dropdown-item" style="font-size: 17px;">
                        BS Emergency Care Technology 
                    </a></li>
                <li class="nav-listitem"> <a href="English.php?program=bs-eng" class="dropdown-item" style="font-size: 17px;">BS
                        English</a> </li>
                <li class="nav-listitem"> <a href="Environmental.php?program=bsenvir" class="dropdown-item" style="font-size: 17px;">BS Environmental Sciences</a></li>
                <li class="nav-listitem"> <a href="Business.php?program=fin" class="dropdown-item" style="font-size: 17px;">BS
                        FinTech</a> </li>
                <li class="nav-listitem"> <a href="Mathematics.php?program=bs-math-cyberSecurity" class="dropdown-item"
                        style="font-size: 17px;">BS Maths (Cyber Security)</a></li>
                <li class="nav-listitem"> <a href="alliedHealth.php?program=bs-mlt" class="dropdown-item" style="font-size: 17px;">BS
                        MLT</a></li>
                <li class="nav-listitem"> <a href="Nursing.php?program=nursing" class="dropdown-item" style="font-size: 17px;">BS
                        Nursing</a></li>
                <li class="nav-listitem"><a href="alliedHealth.php?program=Optometry" class="dropdown-item" style="font-size: 17px;">
                        BS Optometry Technology 
                    </a></li>
                <li class="nav-listitem"> <a href="alliedHealth.php?program=bsradio" class="dropdown-item" style="font-size: 17px;">BS
                        Radiology</a></li>
                <li class="nav-listitem"><a href="alliedHealth.php?program=Audiology" class="dropdown-item" style="font-size: 17px;">
                        BS Speech & Language Pathology Technology
                    </a></li>       
                <li class="nav-listitem"><a href="alliedHealth.php?program=surgical" class="dropdown-item" style="font-size: 17px;">BS
                        Surgical Technology</a></li>
                <li class="nav-listitem"><a href="alliedHealth.php?program=Doctor" class="dropdown-item" style="font-size: 17px;">Doctor
                        of Physical Therapy</a></li>

                <li class="nav-listitem"> <a href="Education.php?program=mphil-edu" class="dropdown-item" style="font-size: 17px;">MPhil
                        Education</a> </li>
                <li class="nav-listitem"> <a href="Environmental.php?program=envir" class="dropdown-item" style="font-size: 17px;">MPhil
                        Environmental Sciences</a></li>
                <li class="nav-listitem"> <a href="English.php?program=mphil-eng" class="dropdown-item" style="font-size: 17px;">MPhil
                        English</a></li>
                <li class="nav-listitem"><a href="Mathematics.php?program=mphil-math" class="dropdown-item" style="font-size: 17px;">MPhil
                        Mathematics</a></li>
                <li class="nav-listitem"> <a href="Urdu.php?program=mphil-urdu" class="dropdown-item" style="font-size: 17px;">MPhil
                        Urdu</a></li>
                <li class="nav-listitem"> <a href="Business.php?program=ms-business" class="dropdown-item" style="font-size: 17px;">MS
                        Business Administration</a></li>
                <li class="nav-listitem"> <a href="CS.php?program=mscs" class="dropdown-item" style="font-size: 17px;">MS Computer
                        Science</a> </li>
                <li class="nav-listitem"> <a href="Business.php?program=mba" class="dropdown-item" style="font-size: 17px;">MBA</a>
                </li>
                <li class="nav-listitem"> <a href="Business.php?program=non" class="dropdown-item" style="font-size: 17px;"> MBA
                        (Non-Business)</a> </li>
                <li class="nav-listitem"> <a href="Education.php?program=b.Ed" class="dropdown-item" style="font-size: 17px;">B.Ed (1.5
                        Years)</a></li>
                <!-- <li class="nav-listitem"> <a href="CS.php?program=phd" class="dropdown-item" style="font-size: 17px;">PhD Computer Science</a></li> -->

                <li class="nav-listitem"> <a href="Education.php?program=phd-edu" class="dropdown-item" style="font-size: 17px;">PhD
                        Education</a> </li>
                <li class="nav-listitem"> <a href="English.php?program=phd-eng" class="dropdown-item" style="font-size: 17px;">PhD
                        English Linguistics</a></li>
                <!-- <li class="nav-listitem"> <a href="English.php?program=phd-eng-liter" class="dropdown-item" style="font-size: 17px;">PhD
                        English Literature</a></li> -->
                <li class="nav-listitem"> <a href="Mathematics.php?program=phd-math" class="dropdown-item" style="font-size: 17px;">PhD
                        Mathematics</a> </li>
                <li class="nav-listitem"> <a href="Urdu.php?program=phd-urdu" class="dropdown-item" style="font-size: 17px;">PhD
                        Urdu</a>
                </li>
            </ul>
        </li>
        <li class="nav-listitem"> <a href="Contact-Us.php" class="text-sm" id="not-show">Contact Us</a></li>
        <!-- <li class="nav-listitem">Contact Us</li> -->
        <li class="has-sub">
            More <i class="fa-solid fa-caret-down"></i>
            <ul class="ulclass" style="overflow-y: auto; overflow-x: hidden; max-height: 60vh;" >
                <li class="nav-listitem">
                <li class="nav-listitem">
                    <a href="https://ai.northern.edu.pk" class="dropdown-item" style="font-size: 17px;" target="_blank" rel="noopener noreferrer">
                        AI Conference
                    </a>
                </li>
                <li class="nav-listitem"><a href="Endowment.php" class="dropdown-item" style="font-size: 17px;">Endowment</a></li>
                <li class="nav-listitem"> <a href="News.php" class="dropdown-item" style="font-size: 17px;">News</a></li>
                <li class="nav-listitem"> <a href="student.php" class="dropdown-item" style="font-size: 17px;">Students Affairs</a>

                    
                <li class="nav-listitem"> <a href="Sustainability.php" class="dropdown-item" style="font-size: 17px;">Sustainability</a>
                </li>
                <li class="nav-listitem"> <a href="Team.php" class="dropdown-item" style="font-size: 17px;">Team</a></li>

                <li class="has-sub">
                    <a href="#" class="dropdown-toggle dropdown-item" id="facilitiesDropdown" style="font-size: 17px;" role="button"
                        aria-expanded="false">Facilities</a>
                    <ul style="position: static; left: 100px; ">
                        <li class="nav-listitem"><a href="hostel.php" class="dropdown-item" style="font-size: 17px;">Hostel</a></li>
                        <li class="nav-listitem"><a href="Library.php" class="dropdown-item" style="font-size: 17px;">Library</a></li>
                        <li class="nav-listitem"> <a href="mosque.php" class="dropdown-item" style="font-size: 17px;">Mosque</a></li>
                        <li class="nav-listitem"><a href="transport.php" class="dropdown-item" style="font-size: 17px;">Transport</a></li>
                        
                    </ul>
                </li>
                <li class="has-sub">
                    <a href="#" class="dropdown-toggle dropdown-item" id="officesDropdown" style="font-size: 17px;" role="button"
                        aria-expanded="false">Offices</a>
                    <ul style="position: static; left: 100px;">
                        <li class="nav-listitem"> <a href="Basr.php" class="dropdown-item" style="font-size: 17px;">AS&R</a>
                        </li>
                        <li class="nav-listitem"><a href="Career-Services-office.php" class="dropdown-item" style="font-size: 17px;">Career Services</a></li>

                        <li class="nav-listitem"> <a href="Commitee.php" class="dropdown-item" style="font-size: 17px;">Committees</a>
                        </li>
                        <li class="nav-listitem"> <a href="Examination.php" class="dropdown-item" style="font-size: 17px;">Examination</a>
                        </li>
                        <li class="nav-listitem"> <a href="GoverningBodies.php" class="dropdown-item" style="font-size: 17px;">Governing
                                Bodies</a>
                        </li>
                        <li class="nav-listitem"> <a href="International-Office.php" class="dropdown-item" style="font-size: 17px;">International
                                Office</a></li>
                        <li class="nav-listitem"> <a href="QEC.php" class="dropdown-item" style="font-size: 17px;">QEC</a>
                        </li>
                        <li class="nav-listitem"> <a href="SportsOffice.php" class="dropdown-item" style="font-size: 17px;">Sports Office</a>
                        </li>
                        <li class="nav-listitem"> <a href="student.php" class="dropdown-item" style="font-size: 17px;">Students Affairs</a>
                        </li>
                    </ul>
                </li>
            </ul>
            <!-- <ul >
                <li class="nav-listitem">
                <li class="nav-listitem">
                    <a href="https://ai.northern.edu.pk" class="dropdown-item" style="font-size: 17px;" target="_blank" rel="noopener noreferrer">
                        AI Conference
                    </a>
                </li>
                <li class="nav-listitem"><a href="Endowment.php" class="dropdown-item" style="font-size: 17px;">Endowment</a></li>
                <li class="nav-listitem"> <a href="News.php" class="dropdown-item" style="font-size: 17px;">News</a></li>
                <li class="nav-listitem"> <a href="student.php" class="dropdown-item" style="font-size: 17px;">Students Affairs</a>

                    
                <li class="nav-listitem"> <a href="Sustainability.php" class="dropdown-item" style="font-size: 17px;">Sustainability</a>
                </li>
                <li class="nav-listitem"> <a href="Team.php" class="dropdown-item" style="font-size: 17px;">Team</a></li>

                <li class="has-sub">
                    <a href="#" class="dropdown-toggle dropdown-item" id="facilitiesDropdown" style="font-size: 17px;" role="button"
                        aria-expanded="false">Facilities</a>
                    <ul style="position: absolute;top: -150px; left:18%;">
                        <li class="nav-listitem"><a href="hostel.php" class="dropdown-item" style="font-size: 17px;">Hostel</a></li>
                        <li class="nav-listitem"><a href="Library.php" class="dropdown-item" style="font-size: 17px;">Library</a></li>
                        <li class="nav-listitem"> <a href="mosque.php" class="dropdown-item" style="font-size: 17px;">Mosque</a></li>
                        <li class="nav-listitem"><a href="transport.php" class="dropdown-item" style="font-size: 17px;">Transport</a></li>
                    </ul>
                </li>
                <li class="has-sub">
                    <a href="#" class="dropdown-toggle dropdown-item" id="officesDropdown" style="font-size: 17px;" role="button"
                        aria-expanded="false">Offices</a>
                    <ul style="position: absolute;top: -350px; left:18%;">
                        <li class="nav-listitem"> <a href="Basr.php" class="dropdown-item" style="font-size: 17px;">AS&R</a>
                        </li>
                        <li class="nav-listitem"><a href="Career-Services-office.php" class="dropdown-item" style="font-size: 17px;">Career Services</a></li>

                        <li class="nav-listitem"> <a href="Commitee.php" class="dropdown-item" style="font-size: 17px;">Committees</a>
                        </li>
                        <li class="nav-listitem"> <a href="Examination.php" class="dropdown-item" style="font-size: 17px;">Examination</a>
                        </li>
                        <li class="nav-listitem"> <a href="GoverningBodies.php" class="dropdown-item" style="font-size: 17px;">Governing
                                Bodies</a>
                        </li>
                        <li class="nav-listitem"> <a href="International-Office.php" class="dropdown-item" style="font-size: 17px;">International
                                Office</a></li>
                        <li class="nav-listitem"> <a href="QEC.php" class="dropdown-item" style="font-size: 17px;">QEC</a>
                        </li>
                        <li class="nav-listitem"> <a href="SportsOffice.php" class="dropdown-item" style="font-size: 17px;">Sports Office</a>
                        </li>
                        <li class="nav-listitem"> <a href="student.php" class="dropdown-item" style="font-size: 17px;">Students Affairs</a>
                        </li>
                    </ul>
                </li>
            </ul> -->
        </li>
        <li style="background-color:transparent;" class="apply-btn-li">
            <div class="right-align" style="margin-right: 0px !important;">
                <a class="btn btn-base mt-0 border-radius-10 apply-now-btn" style="color: #fff !important;margin: 0px !important;" target="_blank" rel="noopener noreferrer" href="https://forms.gle/dFNEHSPhTbrQgkEY8">Apply Now</a>
            </div>
        </li>
    </ul>

</nav>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const links = document.querySelectorAll(".nav-listitem a");

        links.forEach(function(link) {
            link.addEventListener("click", function(e) {
                // Check if the link is external or has target="_blank"
                var target = this.getAttribute("target");
                var href = this.getAttribute("href");

                // If it's an external link or meant for a new tab, let the browser handle it naturally
                if (target === "_blank" || href.indexOf("http") === 0) {
                    return;
                }

                // Otherwise, handle internal navigation
                e.preventDefault();
                if (href) {
                    window.location.href = href;
                }
            });
        });
    });
</script>

<script>
    function toggleMenu() {
        const navLinks = document.getElementById("navLinks");
        const nav = document.getElementById("nav");
        const bars = document.getElementById("bars");
        const cross = document.getElementById("cross");

        navLinks.classList.toggle("activeNav");
        nav.classList.toggle("opennav");

        if (navLinks.classList.contains("activeNav")) {
            bars.style.display = "none";
            cross.style.display = "block";
        } else {
            bars.style.display = "block";
            cross.style.display = "none";
        }
    }

    // Highlight activeNav nav link on page load
    document.addEventListener("DOMContentLoaded", function() {
        const currentPath = window.location.pathname.split("/").pop();
        document.querySelectorAll(".nav-links-new li a").forEach(link => {
            const href = link.getAttribute("href").split("?")[0];
            if (href === currentPath || (href === "index.php" && currentPath === "")) {
                link.classList.add("activeNav");
                link.closest("li").classList.add("activeNav");
            }
        });
    });

    // Handle mobile submenu toggle
    function handleClick(e) {
        const isMobile = window.innerWidth <= 768;
        if (!isMobile) return;

        const clickedItem = e.currentTarget;

        if (e.target.tagName === "A" && !clickedItem.querySelector("ul")) return;

        e.preventDefault();
        e.stopPropagation();

        const parentUL = clickedItem.parentElement;
        const siblings = Array.from(parentUL.children).filter(sibling => sibling !== clickedItem);

        siblings.forEach(sibling => {
            sibling.classList.remove("open");
            sibling.querySelectorAll("li.open").forEach(child => child.classList.remove("open"));
        });

        clickedItem.classList.toggle("open");
    }

    // Attach submenu toggle to items with children
    document.querySelectorAll(".nav-links-new li").forEach(li => {
        if (li.querySelector("ul")) {
            li.addEventListener("click", handleClick);
        }
    });

    // Close open submenus when clicking outside nav
    document.addEventListener("click", function(e) {
        const nav = document.querySelector("nav");
        if (!nav.contains(e.target)) {
            document.querySelectorAll(".nav-links-new li.open").forEach(el => el.classList.remove("open"));
        }
    });

    // Close open submenus on link click (mobile only)
    document.querySelectorAll(".nav-links-new a").forEach(link => {
        link.addEventListener("click", () => {
            if (window.innerWidth <= 768) {
                const parentLi = link.parentElement;
                if (!parentLi.classList.contains("has-sub")) {
                    document.querySelectorAll(".nav-links-new li.open").forEach(el => el.classList.remove("open"));
                }
            }
        });
    });

    // Reset nav state on window resize
    window.addEventListener("resize", () => {
        const nav = document.getElementById("nav");
        const navLinks = document.getElementById("navLinks");
        const bars = document.getElementById("bars");
        const cross = document.getElementById("cross");

        if (window.innerWidth > 768) {
            nav.classList.remove("opennav");
            navLinks.classList.remove("activeNav");
            bars.style.display = "none";
            cross.style.display = "none";
            document.querySelectorAll(".nav-links-new li.open").forEach(el => el.classList.remove("open"));
        } else {
            bars.style.display = "block";
            cross.style.display = "none";
        }
    });
        document.querySelectorAll(".dropdown-toggle").forEach(toggle => {
        toggle.addEventListener("click", function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const parentLi = this.closest(".has-sub");
            const submenu = parentLi.querySelector("ul");
            const isOpen = parentLi.classList.contains("open");
            
            // Close all other dropdowns
            document.querySelectorAll(".has-sub.open").forEach(el => {
                if (el !== parentLi && !el.contains(parentLi)) {
                    el.classList.remove("open");
                }
            });
            
            // Toggle current dropdown
            parentLi.classList.toggle("open");
        });
    });

    // Close dropdowns when clicking outside
    document.addEventListener("click", function(e) {
        if (!e.target.closest(".has-sub")) {
            document.querySelectorAll(".has-sub.open").forEach(el => {
                el.classList.remove("open");
            });
        }
    });
</script>
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/main.js"></script>