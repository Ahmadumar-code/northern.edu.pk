<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Campus Life | Northern University</title>

    <meta charset="UTF-8">
    <meta name="language" content="English">
    <meta name="description"
        content="Access information about examination rules, schedules, and guidelines at Northern University.">
    <meta name="keywords"
        content="Exams, University Examination Office, Exam Schedule, NU Rules, Result Policy, Nowshera University">
    <title>Campus Life | Northern University</title>

    <meta property="og:title" content="Examination | Northern University">
    <meta property="og:description"
        content="Check exam policies, schedules, and resources for students at Northern University.">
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
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            box-sizing: border-box;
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

        .contact-btn {
            background-color: white;
            color: #3e4095;
            font-weight: bold;
            padding: 10px 20px;
            border-radius: 25px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .contact-btn:hover {
            background-color: #3e4095;
            color: white;
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                padding: 20px;
            }

            .nav-links {
                flex-direction: column;
                gap: 15px;
                margin-top: 15px;
                padding-left: 0;
            }

            .dropdown-content {
                position: static;
                width: 100%;
                box-shadow: none;
                border-radius: 0;
            }

            .dropdown-content a {
                padding-left: 30px;
            }

            .curve-container {
                width: 100%;
                border-radius: 0;
                justify-content: center;
                margin-bottom: 10px;
            }
        }

        .banner-image {
            position: relative;
            width: 100%;
            height: 400px;
            overflow: hidden;
            margin-top: 60px;

        }

        .banner-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;

        }

        .banner-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            text-align: center;
            z-index: 2;
        }

        .banner-text h1 {
            font-size: 40px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .banner-text p {
            font-size: 20px;
            line-height: 1.5;
        }

        .banner-fade {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100px;
            background: linear-gradient(to bottom, transparent, rgba(0, 0, 0, 0.6));
            z-index: 1;
        }

        .life-section {
            width: 100%;
            padding: 50px 80px;
            background-color: white;
            border-radius: 0;
            font-size: 18px;
            line-height: 1.8;
            opacity: 0;
            transform: translateX(-50px);
            animation: slideInLeft 1s ease-out forwards;

        }

        .life-section h2 {
            text-align: left;
            margin-bottom: 25px;
            font-size: 32px;
            color: #3e4095;
        }


        @keyframes slideInLeft {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .dual-section {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            padding: 60px 80px;
            background-color: #fff;
        }

        .left-block,
        .right-block {
            flex: 1 1 45%;
            opacity: 0;
            transform: translateX(-60px);
            transition: all 1s ease-out;
        }

        .left-block img {
            width: 100%;
            height: auto;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .right-block {
            transform: translateX(60px);
            transition: all 1s ease-out;
            font-size: 18px;
            line-height: 1.7;
            padding-left: 40px;
        }

        .right-block h2 {
            color: #3e4095;
            margin-top: 20px;
            font-size: 28px;
        }

        /* Show classes when in view */
        .left-block.show {
            opacity: 1;
            transform: translateX(0);
        }

        .right-block.show {
            opacity: 1;
            transform: translateX(0);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .dual-section {
                flex-direction: column;
                padding: 40px 20px;
            }

            .right-block {
                padding-left: 0;
                padding-top: 30px;
            }

            .right-block h2 {
                font-size: 24px;
            }
        }

        .student-care-section {
            width: 100%;
            padding: 60px 80px;
            background-color: white;
            opacity: 0;
            transform: translateY(50px);
            transition: all 1s ease-out;
        }

        .student-care-section.show {
            opacity: 1;
            transform: translateY(0);
        }

        .section-heading {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }

        .vertical-line {
            width: 4px;
            height: 40px;
            background-color: #3e4095;
            margin-right: 15px;
        }

        .section-heading h2 {
            font-size: 32px;
            color: #3e4095;
        }

        .student-care-content p {
            font-size: 18px;
            margin-bottom: 20px;
            line-height: 1.7;
        }

        .student-care-content ul {
            padding-left: 20px;
        }

        .student-care-content ul li {
            margin-bottom: 15px;
            line-height: 1.6;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .student-care-section {
                padding: 40px 20px;
            }

            .section-heading {
                flex-direction: column;
                align-items: flex-start;
            }

            .vertical-line {
                height: 30px;
                margin-bottom: 10px;
            }

            .section-heading h2 {
                font-size: 26px;
            }
        }

        .dual-section {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            padding: 60px 80px;
            background-color: #ffffff;
        }

        .text-section,
        .image-section {
            flex: 1 1 45%;
            opacity: 0;
            transform: translateY(50px);
            transition: all 1s ease-out;
        }

        .animate-left.show {
            opacity: 1;
            transform: translateX(0);
        }

        .animate-right.show {
            opacity: 1;
            transform: translateX(0);
        }

        .text-section {
            transform: translateX(-50px);
        }

        .image-section {
            transform: translateX(50px);
        }

        .text-section h2 {
            color: #3e4095;
            font-size: 28px;
            margin-bottom: 20px;
        }

        .text-section p,
        .text-section ul {
            font-size: 18px;
            line-height: 1.7;
        }

        .text-section ul {
            padding-left: 20px;
            margin-bottom: 20px;
        }

        .text-section ul li {
            margin-bottom: 10px;
        }

        .image-section img {
            width: 100%;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .dual-section {
                flex-direction: column;
                padding: 40px 20px;
            }

            .text-section,
            .image-section {
                transform: translateY(50px);
                opacity: 0;
                width: 100%;
                padding: 0;
            }

            .text-section {
                margin-bottom: 30px;
            }

            .image-section img {
                width: 100%;
                height: auto;
            }
        }

        .vertical-block-section {
            background-color: white;
            padding: 60px 20px;
        }

        .vertical-block {
            display: flex;
            align-items: stretch;
            max-width: 1000px;
            margin: 0 auto;
            opacity: 0;
            transform: translateX(100px);
            transition: all 1s ease-out;
            position: relative;
            /* new */
            min-height: 300px;
        }

        .vertical-block.show {
            opacity: 1;
            transform: translateX(0);
        }

        .vertical-line2 {
            width: 4px;
            background-color: #3e4095;
            position: absolute;
            /* new */
            left: 0;
            top: 0;
            bottom: 0;
            margin-left: 20px;
            /* optional - shifts it from edge */
            border-radius: 2px;
            height: 300px;
        }

        .vertical-content {
            flex: 1;
            padding-left: 60px;
            /* so content doesn't overlap line */
        }

        .vertical-content h2 {
            font-size: 28px;
            color: #3e4095;
            margin-bottom: 15px;
        }

        .vertical-content p,
        .vertical-content ul {
            font-size: 18px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .vertical-content ul {
            padding-left: 20px;
        }

        .vertical-content ul li {
            margin-bottom: 10px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .vertical-block {
                flex-direction: column;
                transform: translateY(50px);
            }

            .vertical-line {
                height: 4px;
                width: 60px;
                margin-bottom: 20px;
            }
        }

        .fitness-section {
            padding: 60px 20px;
            background-color: white;
        }

        .fitness-wrapper {
            display: flex;
            flex-wrap: wrap;
            max-width: 1200px;
            margin: auto;
            gap: 40px;
            align-items: stretch;
        }

        .fitness-text-block {
            flex: 1;
            position: relative;
            display: flex;
        }

        .fitness-text-block.animate-left {
            opacity: 0;
            transform: translateX(-100px);
            transition: all 1s ease-out;
        }

        .fitness-text-block.animate-left.show {
            opacity: 1;
            transform: translateX(0);
        }

        .fitness-vertical-line {
            width: 4px;
            background-color: #3e4095;
            border-radius: 2px;
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
        }

        .fitness-content {
            padding-left: 30px;
        }

        .fitness-content h2 {
            font-size: 28px;
            color: #3e4095;
            margin-bottom: 15px;
        }

        .fitness-content p,
        .fitness-content ul {
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .fitness-content ul {
            padding-left: 20px;
        }

        .fitness-content ul li {
            margin-bottom: 10px;
        }

        .fitness-image-block {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .fitness-image-block img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .fitness-wrapper {
                flex-direction: column;
            }

            .fitness-vertical-line {
                height: 4px;
                width: 60px;
                position: relative;
                top: auto;
                left: 0;
                margin-bottom: 20px;
            }

            .fitness-content {
                padding-left: 0;
            }
        }

        .academics-section {
            padding: 60px 20px;
            background-color: white;
        }

        .academics-wrapper {
            display: flex;
            flex-wrap: wrap;
            max-width: 1200px;
            margin: auto;
            gap: 40px;
            align-items: stretch;
        }

        /* Image Block */
        .academics-image-block {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .academics-image-block img {
            max-width: 100%;
            height: 500px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        /* Paragraph Block with Slide-in */
        .academics-text-block {
            flex: 1;
            display: flex;
            position: relative;
            opacity: 0;
            transform: translateX(100px);
            transition: all 1s ease-out;
        }

        .academics-text-block.show {
            opacity: 1;
            transform: translateX(0);
        }

        .academics-content {
            padding-left: 30px;
        }

        .academics-content h2 {
            font-size: 28px;
            color: #3e4095;
            margin-bottom: 15px;
        }

        .academics-content p,
        .academics-content ul {
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .academics-content ul {
            padding-left: 20px;
        }

        .academics-content ul li {
            margin-bottom: 10px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .academics-wrapper {
                flex-direction: column;
            }

            .academics-content {
                padding-left: 0;
            }
        }

        .security-section {
            padding: 60px 20px;
            background-color: white;
        }

        .security-wrapper {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            max-width: 1200px;
            margin: auto;
        }

        /* First Block - Heading */
        .security-heading {
            font-size: 20px;
            color: #3e4095;
            margin-bottom: 20px;
        }

        /* Second Block - Paragraph with Vertical Line */
        .security-content-wrapper {
            display: flex;
            align-items: flex-start;
            opacity: 0;
            transform: translateX(100px);
            transition: all 1s ease-out;
        }

        .security-content-wrapper.show {
            opacity: 1;
            transform: translateX(0);
        }

        /* Vertical Line */
        .security-vertical-line {
            width: 4px;
            background-color: #3e4095;
            border-radius: 2px;
            height: 100%;
            /* Ensures the line stretches the full height of the content */
            margin-right: 30px;
        }

        /* Paragraph Content */
        .security-content {
            max-width: 100%;
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .security-content-wrapper {
                flex-direction: column;
                align-items: center;
            }

            .security-vertical-line {
                height: 4px;
                width: 60px;
                margin-bottom: 20px;
            }

            .security-content {
                padding-left: 0;
                max-width: 100%;
            }
        }
    </style>
</head>

<body class="container-fluid">

    <div class="preloader">
        <div class="loader"></div>
    </div>
    <div class="fixed-navbar1">
        <?php include 'navbar.php'; ?>
    </div>


    <div class="banner-image">
        <img src="assets1/images/Campus-life2.webp" alt="Northern University Banner">
        <!-- <div class="banner-text">
            <h1>Northern University</h1>
            <p>Join us in driving excellence in education<br>and research for a brighter future</p>
        </div> -->
        <div class="banner-fade"></div>
    </div>
    <div class="life-section">
        <h2>Life at <span style="color: #3e4095;">Northern University</span></h2>
        <p>
            Northern University is a lively and active place where students can enjoy many different activities. It’s a
            fun and exciting place to study.
            There are many chances for students to join in, follow their interests, meet new people, and express
            themselves.

            <br><br>
            Students can take part in sports, attend informative seminars, and join societies to meet others who share
            their interests.
            Northern University supports students who want to express their talents through literary evenings, drama
            shows, talent hunts, and campus festivals.

            <br><br>
            Our on-campus café offers tasty and good-quality meals at prices students can afford. We also have easy
            parking, and reliable transport for students.
            Girls from faraway areas can stay in a safe and comfortable hostel made especially for their needs.

            <br><br>


            Northern University offers helpful services like IT support, health care, a mosque, and many student-led
            clubs and societies.


        </p>
    </div>
    <section class="dual-section" id="dualSection">
        <div class="left-block">
            <img src="assets1/images/Campus-life1.webp" alt="Inspiring Environment Image" />
        </div>
        <div class="right-block">
            <h2>Student Care at Northern University</h2>
            <p>Northern University cares about its students and wants everyone to feel comfortable and supported. We
                offer safe and well-maintained hostels for students, staff, and teachers who live far from the campus.
            </p>


            <p>Our Career Services team helps students plan for the future. With career advice, workshops, job fairs,
                and useful information, students are guided towards the right path for their professional lives.</p>


            <p>There are also many ways to grow personally and socially by joining societies and enjoying fun and
                cultural events. Academic help is available too, through study groups, peer support, and coaching
                sessions.</p>
        </div>
    </section>
    <section class="student-care-section" id="studentCare">
        <div class="section-heading">
            <div class="vertical-line"></div>
            <h2>Student Societies at Northern University</h2>
        </div>
        <div class="student-care-content">
            <p>
                At Northern University, students can join different societies to enjoy campus life, learn new things,
                and meet people with similar interests. These societies help students grow, build confidence, and have
                fun. Here are some of the main societies:
            </p><br>
            <h5>Cultural Society:</h5>

            <p>This society celebrates different cultures and traditions. It organises events like cultural festivals,
                music shows, and different skit performances. Students can enjoy and learn about other cultures while
                sharing their own.</p>
            <h5>Women Empowerment Society:</h5>

            <p> This society supports female students and promotes gender equality. It holds workshops, talks, and
                mentoring sessions to help girls build confidence, become leaders, and plan their careers.</p>

            <h5>Religious Society:</h5>

            <p> This society helps students grow spiritually and learn moral values. It organises study groups, talks
                about religion and ethics, and also takes part in charity and community service work.</p>

            <h5>Drama Society:</h5>
            <p>This society is for students who love acting and theatre. It puts on plays, skits, and storytelling
                events. Students can show their talent, talk about social issues, and build confidence through
                performance.</p>

            <h5>Web Society:</h5>

            <p> Students in this society learn and practise web development and design. They create websites, run
                workshops, and keep up with new tech trends. It’s a great place for students interested in digital work.
            </p>

            <h5>Programming and Database Society:</h5>

            <p>This society is for students who enjoy coding and working with databases. It hosts coding contests, and
                workshops. Students can prepare for jobs in the tech world.
            </p>

        </div>
    </section>
    <section class="dual-section community-section" id="community">
        <div class="text-section animate-left">
            <h2>A Beautiful and Open Campus</h2>
            <p>
                Northern University has an open and wide campus with beautiful natural views.
                The peaceful surroundings and green spaces make it a perfect place for learning and relaxation.
                Students can enjoy fresh air, walk through open areas, and study in a calm and refreshing environment.
                The natural beauty of the campus adds to the overall experience of university life.
            </p>


        </div>
        <div class="image-section animate-right">
            <img src="assets1/images/Campus-life3.webp" alt="Community at Northern University" />
        </div>
    </section>
    <section class="vertical-block-section">
        <div class="vertical-block animate-slide-in">
            <div class="vertical-line2"></div>
            <div class="vertical-content">
                <h2>Library Access After Hours</h2>
                <p>
                    The library at Northern University is a quiet and comfortable space where students can focus on
                    their studies without distractions. It stays open after regular hours, making it easier for
                    those who prefer to study in the evenings or need extra time to prepare for exams.
                    Whether students want to read, revise, or carry out research, the library provides a peaceful
                    environment that supports learning. With a collection of over 16,000 books and access to a
                    wide range of online research articles, it caters to students at all levels, from undergraduate
                    courses to MPhil and PhD programmes. The library is well-equipped to help students succeed in
                    their academic journey.
                </p>

            </div>
        </div>
    </section>

    <section class="fitness-section">
        <div class="fitness-wrapper">

            <!-- Paragraph with Vertical Line -->
            <div class="fitness-text-block animate-left">
                <div class="fitness-vertical-line"></div>
                <div class="fitness-content">
                    <h2>Security and Safety at Northern University
                    </h2>
                    <p>At Northern University, the safety of our students, staff, and visitors is a top priority.
                        To ensure a secure environment, we have a well-trained and responsive security team that
                        actively monitors the campus and surrounding areas. Our team works around the clock to
                        maintain a safe atmosphere where everyone can study and work with peace of mind.
                    </p>

                    <p>All students, faculty, and staff are issued university identity cards, which must be shown to
                        enter the campus.
                        Visitors are only allowed in after presenting their original national identity card at the gate.
                        These procedures help us manage access and ensure that only authorised individuals are on
                        university grounds.
                    </p>
                    <p>By taking these steps, Northern University continues to provide a secure and comfortable space
                        where learning
                        and campus life can thrive without worry.
                    </p>


                </div>
            </div>

            <!-- Image Block -->
            <div class="fitness-image-block">
                <img src="gym.jpg" alt="Fitness Facilities" />
            </div>

        </div>
    </section>

    <section class="academics-section">
        <div class="academics-wrapper">

            <!-- Image Block -->
            <div class="academics-image-block">
                <img src="assets1/images/nurs1.jpg" alt="Academics Image" />
            </div>

            <!-- Paragraph Block with Slide-in -->
            <div class="academics-text-block">
                <div class="academics-content">
                    <h2>Health and Wellness Services at Northern University</h2>
                    <p>Northern University values the health and well-being of its students and staff. We understand
                        that a healthy mind and body are important for success in both studies and daily life. To
                        support this, we offer basic health and wellness services on campus.</p>
                    <p>Our medical room is stocked with first aid supplies and essential medicines to handle common
                        health needs. A qualified medical officer is available during working hours to assist with minor
                        illnesses or injuries. In case of any medical emergency, the university has a response system in
                        place to ensure timely support.</p>

                    <p>We also provide counselling services for students who may need help with stress, mental health,
                        or personal matters. These sessions are private and handled by trained staff to make sure
                        students feel supported.</p>
                    <p>Northern University has also recently introduced a Department of Allied Health and Nursing. To
                        support this new department, basic lab facilities have been set up to help students with
                        practical learning. These labs are designed to give students an introduction to healthcare
                        skills and prepare them for further training.</p>


                </div>
            </div>

        </div>
    </section>
    <section class="security-section">
        <div class="security-wrapper">

            <!-- First Block: Heading -->
            <div class="security-heading">
                <h2>Mosque at Northern University</h2>
            </div>

            <!-- Second Block: Paragraph with Vertical Line -->
            <div class="security-content-wrapper">
                <!-- Vertical Line -->
                <div class="security-vertical-line"></div>

                <!-- Paragraph Content -->
                <div class="security-content">
                    <p>At Northern University, we believe that spiritual well-being is an important part of a
                        student’s overall development. To support this, a mosque is located within the university
                        campus, providing a quiet and peaceful space for students, faculty, and staff to offer their
                        prayers.</p>
                    <p>Daily congregational prayers, including Jumma (Friday) prayers, are held regularly,
                        allowing students to stay connected with their faith during their academic journey.
                        The mosque offers a calm environment where individuals can take a break from their busy
                        schedules, reflect, and find peace.</p>
                </div>
            </div>

        </div>
    </section>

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
        document.addEventListener("DOMContentLoaded", function () {
            const leftBlock = document.querySelector(".left-block");
            const rightBlock = document.querySelector(".right-block");

            const observer = new IntersectionObserver(
                (entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add("show");
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                threshold: 0.2
            }
            );

            observer.observe(leftBlock);
            observer.observe(rightBlock);
        });
        document.addEventListener("DOMContentLoaded", function () {
            const studentCare = document.querySelector(".student-care-section");

            const observer = new IntersectionObserver(
                (entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add("show");
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                threshold: 0.2
            }
            );

            observer.observe(studentCare);
        });
        document.addEventListener("DOMContentLoaded", function () {
            const elements = document.querySelectorAll(".animate-left, .animate-right");

            const observer = new IntersectionObserver(
                (entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add("show");
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                threshold: 0.2
            }
            );

            elements.forEach(el => observer.observe(el));
        });
        document.addEventListener("DOMContentLoaded", function () {
            const verticalBlock = document.querySelector(".vertical-block");

            const observer = new IntersectionObserver(
                (entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add("show");
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                threshold: 0.2
            }
            );

            if (verticalBlock) observer.observe(verticalBlock);
        });
        window.addEventListener('scroll', function () {
            const blocks = document.querySelectorAll('.animate-left');
            blocks.forEach(block => {
                const rect = block.getBoundingClientRect();
                if (rect.top < window.innerHeight - 100) {
                    block.classList.add('show');
                }
            });
        });
        window.addEventListener('scroll', function () {
            const blocks = document.querySelectorAll('.academics-text-block');
            blocks.forEach(block => {
                const rect = block.getBoundingClientRect();
                if (rect.top < window.innerHeight - 100) {
                    block.classList.add('show');
                }
            });
        });
        window.addEventListener('scroll', function () {
            const blocks = document.querySelectorAll('.security-content-wrapper');
            blocks.forEach(block => {
                const rect = block.getBoundingClientRect();
                if (rect.top < window.innerHeight - 100) {
                    block.classList.add('show');
                }
            });
        });
    </script>

    <script>
        // Function to check if element is in viewport
        function isInViewport(el) {
            const rect = el.getBoundingClientRect();
            return (
                rect.top <= (window.innerHeight || document.documentElement.clientHeight) &&
                rect.bottom >= 0
            );
        }

        // Function to add .show class to elements in view
        function handleScroll() {
            const elements = document.querySelectorAll('.left-block, .right-block, .text-section, .image-section, .student-care-section, .vertical-block, .fitness-text-block, .academics-text-block, .security-content-wrapper');
            elements.forEach(el => {
                if (isInViewport(el)) {
                    el.classList.add('show');
                }
            });
        }

        // Event listeners
        window.addEventListener('scroll', handleScroll);
        window.addEventListener('load', handleScroll);
    </script>


</body>

</html>