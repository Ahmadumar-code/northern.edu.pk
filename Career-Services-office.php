<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="robots" content="index, follow">
    <meta name="language" content="English">

    <meta name="description" content="Career Services at Northern University">
    <title>Career Services | Northern University</title>

    <link rel=icon href="assets/img/about/Whitelogo.webp" sizes="30x30" type="image/png">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="assets/css/inpage-style.css">

    <style>
        .list-group-item.active {
            border-color: transparent;
        }

        .list-group-item {
            cursor: pointer;
        }

        .content {
            margin: 20px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .content h2,
        .content h4 {
            text-align: center;
            color: #3E4095;
        }

        .content p {
            text-align: justify;
            color: black;
            margin-top: 1em;
            font-size: 16px;
        }

        .info-table-list {
            list-style: none;
            padding: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        #program-list {
            border-bottom: 2px solid #3E4095 !important;
            padding: 10px !important;
            margin-bottom: 10px !important;
            font-size: large !important;
            font-weight: 600 !important;
        }

        #program-list.active {
            color: #fff !important;
            background-color: #3E4095 !important;
        }

        .image-container.linkages img {
            width: 100%;
            max-height: 560px;
            height: auto;
            object-fit: contain;
            display: block;
            border-radius: 10px;
        }

        .info-table {
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px 14px;
            /* bottom: #3E4095; */
            /* border-bottom-width: 2px;
            border-bottom-style: solid; */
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
        }

        .preloader .loader {
            border: 6px solid #f3f3f3;
            border-top: 6px solid #3E4095;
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

        #program-list {
            border-bottom: 2px solid #3E4095;
            padding: 10px;
            margin-bottom: 10px;
            font-size: large;

        }

        .activity-images {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 16px;
            align-items: stretch;
            margin-top: 20px;
        }

        .activity-images>div {
            overflow: hidden;
            height: 560px;
            width: 100%;
        }

        .grid-2col {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        #activities .grid-2col img {
            width: 100%;
            height: 576px;
            object-fit: cover;
            display: block;
        }

        .mou-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .mou-card {
            border: 4px solid #3E4095;
            height: auto !important;
            padding: 30px;
            margin-top: 50px;
            border-radius: 5%;
        }

        .activity-images img {
            width: 100%;
            height: 100%;
            display: block;
            border-radius: 10px;
            object-fit: cover;
        }

        .team-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .team-table thead {
            background-color: #3E4095;
            color: white;
        }

        .team-table th {
            padding: 8px;
            text-align: left;
            font-weight: 600;
            border: 1px solid #ccc;
            width: 50px !important;
        }

        .team-table td {
            padding: 8px;
            border: 1px solid #ccc;
            width: 50px !important;
            color: #000;
        }

        .team-table tbody tr:hover {
            background-color: #f9f9f9;
        }

        .black-list li::marker {
        color: #000000 !important;
    }
    /* Yeh rule list ke andar maujood har kism ke text ko black karega */
    .black-list, .black-list li, .black-list li strong {
        color: #000000 !important;
    }
     
    </style>
</head>

<body>
    
    <div class="preloader">
        <div class="loader"></div>
    </div>

    <div class="fixed-navbar1">
        <?php include 'navbar.php'; ?>
    </div>

    <div class="section best-deal career">
        <div class="container">
<div class="row">
    <div class="col-lg-12">
        <div class="section-heading services"><br>
        
            <!-- Yeh container sab kuch page ke center mein rakhega -->
            <div style="display: flex; align-items: center; justify-content: center; gap: 0px;">
                <!-- Logo ab text ke sath left side par show hoga -->
                <div class="logo-new">
                    <img src="assets/img/all-img/career S.webp" alt="img" style="max-height: 124px; width: auto; margin-top: -3px;">
                </div>
                <!-- Text logo ke bilkul sath line mein rahega -->
                <h2 style="color:#3E4095;">Career Services</h2>
            </div>
            
        </div>
    </div>
</div>

            <div class="tab-pane fade show active" role="tabpanel">
                <div class="row">
                    <div class="col-lg-8 mt-4">
                        <div class="image-container linkages">
                            <img src="assets1/images/careerss.webp" alt="img">
                        </div>
                    </div>

                    <div class="col-lg-4 mt-4">
                        <div class="info-table programs-info-table">
                            <ul class="info-table-list">
                                <li class="list-group-item" id="program-list" data-target="intro">Introduction</li>
                                <li class="list-group-item" id="program-list" data-target="mission">Mission</li>
                                <li class="list-group-item" id="program-list" data-target="vision">Vision</li>
                                <li class="list-group-item" id="program-list" data-target="activities">Activities</li>
                                <li class="list-group-item" id="program-list" data-target="moUs">MoUs</li>
                                <li class="list-group-item" id="program-list" data-target="team">Team</li>

                            </ul>
                        </div>
                    </div>
                </div>

                <!-- INTRODUCTION Content -->
                <div id="intro" class="content col-lg-12">
                    <h2>Introduction</h2>
                    <p>The Career Services and Job Placement Office at Northern University is dedicated to empowering students with professional skills, industry exposure, and career guidance necessary to succeed in today's competitive world. The office serves as a bridge between academia and industry by providing career counseling, internship opportunities, job placement support, and professional development programs that enhance students' employability and personal growth. With a strong focus on innovation, leadership, and lifelong learning, the office aims to prepare graduates to become confident professionals and responsible contributors to society. Special emphasis is placed on the empowerment of female students by creating equal opportunities, promoting career confidence, and encouraging their active participation in professional and leadership roles across diverse sectors.</p>
                </div>

                <!-- MISSION Content  -->
                <div id="mission" class="content col-lg-12">
                    <h2><strong>Mission</strong></h2>
                    <p>The mission of the Career Services and Job Placement Office at Northern University is to support and guide students in achieving their academic and professional aspirations through quality career counseling, industry engagement, skill development, internships, and employment opportunities. The office is dedicated to fostering a culture of professionalism, innovation, and continuous learning that enables students to become competent, ethical, and career-ready graduates. It also strives to promote inclusivity and equal career opportunities by empowering female students with the confidence, resources, and professional exposure needed to excel as future leaders and contributors to society.</p>
                </div>

                <!-- VISION Content -->
                <div id="vision" class="content col-lg-12">
                    <h2><strong>Vision</strong></h2>
                    <p>The Career Services and Job Placement Office at Northern University is committed to empowering students with the professional skills, industry exposure, and career guidance necessary to succeed in today's competitive world. The office serves as a bridge between academia and industry by providing career counseling, internship opportunities, job placement support, and professional development programs that enhance students' employability and personal growth. With a strong focus on innovation, leadership, and lifelong learning, the office aims to prepare graduates to become confident professionals and responsible contributors to society. Special emphasis is placed on the empowerment of female students by creating equal opportunities, promoting career confidence, and encouraging their active participation in professional and leadership roles across diverse sectors.</p>
                </div>

                <!-- ACTIVITIES Content  -->
                <div id="activities" class="content col-lg-12">
                    <center>
                        <h2><strong>DLSEI Coursera Event for BS Students</strong></h2>
                    </center>
                     <p style="font-weight: bold">
          Friday, 27th March 2026
        </p>
                    <p>Career Services Office organised a session for BS students on Coursera under DLSEI Cohort 3.0, an initiative by the Higher Education Commission (Pakistan), offering free access to premium courses and internationally recognised certifications.</p>
                    <div class="grid-2col">
                        <div>
                            <img src=" assets1/images/DLSEI/activities.webp" alt="Activities 1">
                        </div>
                        <div>
                            <img src="assets1/images/DLSEI/activities1.webp" alt="Activities 2">
                        </div>
                    </div>

                    <center>
                        <h2 style="margin-top: 90px;"><strong>DLSEI Coursera Event for Graduates Students</strong></h2>
                    </center>
                                <p style="font-weight: bold">
        Thursday, 26th March 2026
        </p>

                    <p>Career Services Office organised a seminar for MPhil & PhD students on Coursera under DLSEI Cohort 3.0, an initiative by the Higher Education Commission (Pakistan). The program offers free access to premium courses and internationally recognised certifications to strengthen academic and professional profiles.</p>
                    <div class="grid-2col">
                        <div>
                            <img src=" assets1/images/DLSEI/DLSEI12.webp" alt="Activities 1">
                        </div>
                        <div>
                            <img src="assets1/images/DLSEI/DLSEI16.webp" alt="Activities 2">
                        </div>
                    </div>
                    <!-- <center>
                        <h2 style="margin-top: 90px;"><strong>WebPro StartUp Event</strong></h2>
                    </center>
                                   <p style="font-weight: bold">
       Wednesday, 26th February 2025
        </p>
                    <p>Career Services Office, in collaboration with 92Startups, organised Nowshera’s largest startup pitching competition for aspiring entrepreneurs. The event provided a platform for participants to present innovative business ideas, connect with investors, industry experts, and mentors, and compete for mentorship, incubation, and investment opportunities. Supported by university leadership and evaluated by a distinguished panel of industry professionals, the competition promoted innovation, entrepreneurship, and startup growth in the region.</p>

                    <div class="grid-2col">
                        <div>
                            <img src=" assets1/images/DLSEI/startup.webp" alt="Activities 1">
                        </div>
                        <div>
                            <img src="assets1/images/DLSEI/startup1.webp" alt="Activities 2">
                        </div>
                    </div> -->

                    <center>
    <h2 style="margin-top: 90px;"><strong>WebPro StartUp Event</strong></h2>
</center>

<p style="font-weight: bold">
    Wednesday, 26th February 2025
</p>

<p>
    Career Services Office, in collaboration with 92Startups, organised Nowshera largest startup pitching competition for aspiring entrepreneurs. The event provided a platform for participants to present innovative business ideas, connect with investors, industry experts, and mentors, and compete for mentorship, incubation, and investment opportunities. Supported by Pro-Rector Northern University, Mr. Taha Sawar, the competition promoted innovation, entrepreneurship, and startup growth in the region.
</p>

<p>
    <strong>Judging Panel & Participating Companies</strong>
</p>

<ul class="black-list" style="padding-left: 20px;">
    <li><strong>Umer Hadeed </strong>CEO, Ali Xeeshan Theatre Studio</li>
    <li><strong>Muhammad Nabeel </strong>Co-founder & CTO, Healthwire</li>
    <li><strong>Imran Cheema </strong>CEO, Zemotify</li>
    <li><strong>Rukhsh Ali </strong>Growth Manager, Cridio Studio</li>
    <li><strong>Ahmad Raza Cheema </strong>Director of Product Innovation, CubeWP</li>
</ul>

<p>
    The competition provided startups with opportunities for mentorship, incubation, and investment while fostering innovation and entrepreneurial leadership across the region. The event marked a significant milestone in strengthening Nowshera’s startup ecosystem and encouraging future-ready business ventures.
</p>

<div class="grid-2col">
    <div>
        <img src="assets1/images/DLSEI/startup.webp" alt="Activities 1">
    </div>
    <div>
        <img src="assets1/images/DLSEI/startup1.webp" alt="Activities 2">
    </div>
</div>
                    <center>
                        <h2 style="margin-top: 90px;"><strong>Resume/CV writing Events</strong></h2>
                    </center>
                                  <p style="font-weight: bold">
       Thursday, 27th June 2024
        </p>
                    <p>Career Services Office organised a seminar titled “Get Hired Faster: Build Winning CVs, Cover Letters & LinkedIn Profiles” for Northern University students. The session, led by Mubashir Ahmed, provided practical guidance on creating effective job application materials, enhancing LinkedIn profiles, and improving employability skills. Through expert insights and career-focused strategies, students gained valuable tools to strengthen their professional presence and increase their chances of success in the job market.</p>
                    <!-- <p>Career Services Office organised a seminar for MPhil & PhD students on Coursera under DLSEI Cohort 3.0, an initiative by the Higher Education Commission (Pakistan). The program offers free access to premium courses and internationally recognised certifications to strengthen academic and professional profiles.</p> -->
                    <div class="grid-2col">
                        <div>
                            <img src=" assets1/images/DLSEI/resume.webp" alt="Activities 1">
                        </div>
                        <div>
                            <img src="assets1/images/DLSEI/resume1.webp" alt="Activities 2">
                        </div>
                    </div>

                </div>

                <!-- MoUs Content  -->


                <div id="moUs" class="content col-lg-12">


<div class="mou-card">

    <h2><strong>MoU Signing with BigBrainWay Inc.</strong></h2>

    <div class="mou-content">
        <p><strong>Wednesday, 24th June 2026</strong></p>

        <p>
            <strong>Strengthening Industry-Academia Collaboration</strong>
        </p>

        <p>
            Northern University signed an MoU with
            <strong>BigBrainWay Inc. (Operating through Que Dot Inc.)</strong>
            to strengthen industry-academia collaboration, enhance learning opportunities,
            and promote professional development for students.
        </p>

        <p>
            The MoU was signed by <strong>Dr. Shoaib Munawar</strong>, Dean FEIT,
            and <strong>Mansoor Qureshi</strong>, Founder,
            <strong>BigBrainWay Inc. (Operating through Que Dot Inc.)</strong>.
        </p>

    </div>

    <div class="activity-images mou-grid">

        <div>
            <img src="assets1/images/DLSEI/bigbrainway (1).webp" alt="MoU Signing with BigBrainWay">
        </div>

        <div>
            <img src="assets1/images/DLSEI/bigbrainway (2).webp" alt="MoU Agreement">
        </div>

    </div>

    <br>

</div>

    <div class="mou-card">
        <h2><strong>MoU Signing with IIA Pakistan</strong></h2>
        <div class="mou-content">
            <p><strong>Tuesday, 16th June 2026</strong></p>

            <p>
                <strong>Big News for Our Students!</strong>
            </p>

            <p> Northern University has signed a Memorandum of Understanding (MoU) with <strong>IIA Pakistan</strong>,
            creating exciting opportunities for students to pursue internationally recognized professional certifications. </p>
            <p> The MoU was officially signed by <strong>Dr. Mohsin Raza</strong>, Rector, Northern University, and <strong>
             Mr. Khalid Rizwan Malik</strong>, Chairman, IIA Pakistan. </p>
            <p> This strategic partnership opens doors to globally recognized <strong>CIA (Certified Internal Auditor)</strong>, 
            <strong>CRMA (Certification in Risk Management Assurance)</strong>, and <strong>IAP (Internal Audit Practitioner)</strong> certifications, providing students with valuable professional development opportunities and a strong competitive edge in the job market. </p>
            <p> Your professional journey just got a powerful boost! </p>
        </div>

    <div class="activity-images 1 mou-grid" style="display: flex; justify-content: center; grid-template-columns: 1fr;">
            <div>
                <img src="assets1/images/DLSEI/iiapak.webp" alt="MoU 1">
            </div>
        </div>
        <br>
    </div>


                                 <div class="mou-card">

    <h2><strong>MoU signing with ScholarBee</strong></h2>

    <div class="mou-content">
        <p><strong>Monday, 19th January 2026</strong></p>

        <p>
            <strong>Empowering Students for Tomorrow!</strong>
        </p>

        <p>
            Northern University signed a MoU with
            <strong>ScholarBee</strong> to strengthen learning, innovation, and
            professional growth opportunities for students.
        </p>

        <p>
            The MoU was signed by <strong>Mr. Taha Sawar</strong>, Pro Rector,
            Northern University, and <strong>Syed Hasnain Ali</strong>,
            representing ScholarBee.
        </p>

        <p>
            This collaboration aims to create new opportunities for students and
            contribute to building the leaders of tomorrow.
        </p>
    </div>

    <div class="activity-images mou-grid">

                            <div>
                                <img src="assets1/images/DLSEI/Scholar.webp" alt="MoU 1">
                            </div>
                            <div>
                                <img src="assets1/images/DLSEI/Scholar1.webp" alt="MoU 2">
                            </div>

    </div>

    <br>

</div>
   <div class="mou-card">

    <h2><strong>MoU signing with Software Synergy Solution</strong></h2>

    <div class="mou-content">
        <p><strong>
Friday, 2nd January 2026</strong> </p>

        <p>
        <strong>Strengthening Industry-Academia Collaboration</strong>
        </p>

        <p>
            Northern University signed an MoU with <strong>Software Synergy Solution & Club</strong>
            to enhance learning opportunities and professional development for students.
        </p>

        <p>
            The MoU was signed by <strong>Dr. Shoaib Munawar</strong>, Dean FEIT,
            and <strong>Mr. Salman Elahi</strong>, CEO, Software Synergy Solution & Club.
        </p>
    </div>

    <div class="activity-images mou-grid">

        <div>
            <img src="assets1/images/DLSEI/SSS.webp" alt="MoU 1">
        </div>

        <div>
            <img src="assets1/images/DLSEI/SSS1.webp" alt="MoU 2">
        </div>

    </div>

    <br>

</div>

   <div class="mou-card">

    <h2><strong>MoU signing with Guideway Software</strong></h2>

    <div class="mou-content">
        <p><strong>Thursday, 1st January 2026</strong></p>

        <p>
            <strong>Building Future-Ready Collaborations</strong>
        </p>

        <p>
            Northern University partnered with
            <strong>Guideway Software</strong> to empower students through
            innovation, skill development, and industry-aligned professional
            growth opportunities.
        </p>

        <p>
            The MoU was signed by <strong>Dr. Shoaib Munawar</strong>,
            Dean FEIT, Northern University, and
            <strong>Mr. Jawad Ali</strong>, CEO, Guideway Software.
        </p>

        <p>
            This collaboration aims to bridge the gap between academia and
            industry by providing students with practical exposure, emerging
            technology insights, and career-focused learning opportunities.
        </p>
    </div>

    <div class="activity-images mou-grid">

                            <div>
                                <img src="assets1/images/DLSEI/guide.webp" alt="MoU 1">
                            </div>
                            <div>
                                <img src="assets1/images/DLSEI/guide1.webp" alt="MoU 2">
                            </div>

    </div>

    <br>

</div>





<div class="mou-card">

    <h2><strong>MoU signing with Fonzo Technologies</strong></h2>

    <div class="mou-content">
        <p><strong>Monday, 29th December 2025</strong></p>

        <p>
            <strong>Strengthening Industry-Academia Collaboration</strong>
        </p>

        <p>Northern University signed a Memorandum of Understanding (MoU) with <strong>Fonzo Technologies</strong> to promote collaboration in education, research, innovation, internships, and professional development opportunities for students. </p>
        <p> The MoU was signed by <strong>Mr. Muhammad Ihsan</strong>, Additional Registrar, Northern University, and <strong>Mr. Wajee Ul Hassan</strong>, CEO, Fonzo Technologies. </p>

    </div>

    <div class="activity-images mou-grid">

                           
                            <div>
                                <img src="assets1/images/DLSEI/Fonzo.webp" alt="MoU 1">
                            </div>
                            <div>
                                <img src="assets1/images/DLSEI/Fonzo1.webp" alt="MoU 2">
                            </div>

    </div>

    <br>

</div>



      <div class="mou-card">
    <h2><strong>MoU Signing with Skills Sphere</strong></h2>

    <div class="mou-content">
        <p><strong>Thursday, 15th May 2025</strong></p>

        <p>
            <strong>Empowering Students with Industry-Oriented Skills!</strong>
        </p>

        <p>
            Northern University has signed a Memorandum of Understanding (MoU) with
            <strong>Skill Sphere </strong>, creating valuable opportunities for
            students to enhance their practical knowledge, technical expertise, and industry readiness.
        </p>

        <p>
            The MoU was officially signed by
            <strong>Mr. Muhammad Athar</strong>, Assistant Professor, Department of Computer Science (FEIT), Northern University, and
            <strong>Mr. Muhammad Aqib</strong>, Director, Skill Sphere .
        </p>

        <p>
            This strategic partnership aims to promote <strong>industry-academia collaboration</strong>,
            <strong>professional training programs</strong>, <strong>technical workshops</strong>,
            <strong>internship opportunities</strong>, and <strong>skill development initiatives</strong>,
            enabling students to gain practical experience and develop competencies aligned with current
            industry requirements.
        </p>

        <p>
            This collaboration reflects Northern University's commitment to bridging the gap between
            academia and industry by equipping students with practical skills, professional exposure,
            and a competitive advantage in today's evolving job market.
        </p>
    </div>

                        <div class="activity-images mou-grid">
                            <div>
                                <img src="assets1/images/DLSEI/skill.webp" alt="MoU 1">
                            </div>
                            <div>
                                <img src="assets1/images/DLSEI/skills.webp" alt="MoU 2">
                            </div>
                        </div>

    <br>
</div>
                    
                    
               

 <div class="mou-card">

    <h2><strong>MoU signing with WebPro & DawnFest</strong></h2>

    <div class="mou-content">
        <p><strong>Tuesday, 11th February 2025</strong></p>

        <p>
            <strong>Northern University Joins Hands with WebPro & DawnFest!</strong>
        </p>

        <p>
            Northern University has signed a MoU with
            <strong>WebPro & DawnFest</strong> to extend full support for
            DawnFest 2025, the largest technology event in Khyber Pakhtunkhwa.
        </p>

        <p>
            The MoU was signed by <strong>Mr. Taha Sawar</strong>,
            Pro-Rector & Trustee, Northern University, and
            <strong>Mr. Arslan Khan</strong>, CEO, WebPro.
        </p>

        <p>
            This collaboration aims to foster innovation, strengthen industry-academia
            linkages, and provide students with valuable opportunities to engage with
            the technology ecosystem through DawnFest 2025.
        </p>
    </div>

    <div class="activity-images mou-grid">

        <div>
            <img src="assets1/images/DLSEI/webpro.webp" alt="MoU 1">
        </div>

        <div>
            <img src="assets1/images/DLSEI/webpro1.webp" alt="MoU 2">
        </div>

    </div>

    <br>

</div>






<div class="mou-card">

    <h2><strong>MoU signing with Pie Tech</strong></h2>

    <div class="mou-content">
     <p><strong>Tuesday, 20th February 2024</strong></p>
                                <p>
                                    <strong>Strengthening Industry-Academia Collaboration</strong>
                                </p>

        <p>
                                Northern University signed a Memorandum of Understanding (MoU) with
                                <strong>Pie Tech</strong> to strengthen collaboration between academia and
                                industry by providing students with learning opportunities, internships,
                                innovation, and professional development initiatives.
                            </p>

                            <p>
                                The MoU was signed by <strong>Mr. Taha Sawar</strong>, Pro Rector,
                                Northern University, and <strong>Mr. Saqib Subhan</strong>, CEO,
                                Pie Tech.
                            </p>
                            <p>
                                This partnership aims to bridge the gap between academia and industry,
                                fostering innovation, skill development, and career growth opportunities
                                for students through joint initiatives and knowledge sharing.
                            </p>
    </div>

    <div class="activity-images mou-grid">

        <div>
            <img src="assets1/images/DLSEI/pietech.webp" alt="MoU 1">
        </div>

        <div>
            <img src="assets1/images/DLSEI/pietech1.webp" alt="MoU 2">
        </div>

    </div>

    <br>

</div>



                    <!--<div class="mou-card">-->
                    <!--    <h2><strong>MoUs signing with Skills Sphere</strong></h2>-->
                    <!--    <div class="activity-images mou-grid">-->
                    <!--        <div>-->
                    <!--            <img src="assets1/images/DLSEI/skill.webp" alt="MoU 1">-->
                    <!--        </div>-->
                    <!--        <div>-->
                    <!--            <img src="assets1/images/DLSEI/skills.webp" alt="MoU 2">-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--</div>-->
                    
                    
                   
                    
                    
                    
                    <!--<div class="mou-card">-->
                    <!--    <h2><strong>MoUs signing with Fonzo Technologies</strong></h2>-->
                    <!--    <div class="activity-images mou-grid">-->
                    <!--        <div>-->
                    <!--            <img src="assets1/images/DLSEI/Fonzo.webp" alt="MoU 1">-->
                    <!--        </div>-->
                    <!--        <div>-->
                    <!--            <img src="assets1/images/DLSEI/Fonzo1.webp" alt="MoU 2">-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--</div>-->
                    <!-- <div class="mou-card">
                        <h2><strong>MoUs signing with Software Synergy Solution</strong></h2>
                        <div class="activity-images mou-grid">
                            <div>
                                <img src="assets1/images/DLSEI/SSS.webp" alt="MoU 1">
                            </div>
                            <div>
                                <img src="assets1/images/DLSEI/SSS1.webp" alt="MoU 2">
                            </div>
                        </div>
                        <br>
             
                    </div> -->

                 

                    <!-- <div class="mou-card">
                        <h2><strong>MoUs signing with ScholarBee</strong></h2>
                        <div class="activity-images mou-grid">
                            <div>
                                <img src="assets1/images/DLSEI/Scholar.webp" alt="MoU 1">
                            </div>
                            <div>
                                <img src="assets1/images/DLSEI/Scholar1.webp" alt="MoU 2">
                            </div>
                        </div>
                    </div> -->

                   
                    <!-- <div class="mou-card">
                        <h2><strong>MoUs signing with WebPro</strong></h2>
                        <div class="activity-images mou-grid">
                            <div>
                                <img src="assets1/images/DLSEI/webpro.webp" alt="MoU 1">
                            </div>
                            <div>
                                <img src="assets1/images/DLSEI/webpro1.webp" alt="MoU 2">
                            </div>
                        </div>
                    </div> -->

                   
                    <!-- <div class="mou-card">
                        <h2><strong>MoUs signing with Guideway Software</strong></h2>
                        <div class="activity-images mou-grid">
                            <div>
                                <img src="assets1/images/DLSEI/guide.webp" alt="MoU 1">
                            </div>
                            <div>
                                <img src="assets1/images/DLSEI/guide1.webp" alt="MoU 2">
                            </div>
                        </div>
                    </div> -->

                 
                    <!--<div class="mou-card">-->
                    <!--    <h2><strong>MoUs signing with Pie Tech</strong></h2>-->
                    <!--    <div class="activity-images mou-grid">-->
                    <!--        <div>-->
                    <!--            <img src="assets1/images/DLSEI/pietech.webp" alt="MoU 1">-->
                    <!--        </div>-->
                    <!--        <div>-->
                    <!--            <img src="assets1/images/DLSEI/pietech1.webp" alt="MoU 2">-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--</div>-->
                    <!-- <div class="mou-card">
                        <h2><strong>MoUs signing with Capital Club</strong></h2>
                        <div class="activity-images mou-grid">
                            <div> 
                                <img src="assets1/images/DLSEI/Scholar.webp" alt="MoU 1">
                            </div>
                            <div>
                                <img src="assets1/images/DLSEI/Scholar1.webp" alt="MoU 2">
                             </div>
                        </div>
                    </div> -->
                    <!-- <div class="mou-card">
                        <h2><strong>MoUs signing with CodeHawk</strong></h2>
                        <div class="activity-images mou-grid">
                            <div> -->
                                <!-- <img src="assets1/images/DLSEI/Scholar.webp" alt="MoU 1"> -->
                            <!-- </div>
                            <div> -->
                                <!-- <img src="assets1/images/DLSEI/Scholar1.webp" alt="MoU 2"> -->
                            <!-- </div>
                        </div>
                    </div> -->
                    <!-- <div class="mou-card">
                        <h2><strong>MoUs signing with CorTech Solutions</strong></h2>
                        <div class="activity-images mou-grid">
                            <div> -->
                                <!-- <img src="assets1/images/DLSEI/Scholar.webp" alt="MoU 1"> -->
                            <!-- </div>
                            <div> -->
                                <!-- <img src="assets1/images/DLSEI/Scholar1.webp" alt="MoU 2"> -->
                            <!-- </div>
                        </div>
                    </div> -->
                    <!-- <div class="mou-card">
                        <h2><strong>MoUs signing with Gandhara Education Consultants</strong></h2>
                        <div class="activity-images mou-grid">
                            <div> -->
                                <!-- <img src="assets1/images/DLSEI/Scholar.webp" alt="MoU 1"> -->
                            <!-- </div>
                            <div> -->
                                <!-- <img src="assets1/images/DLSEI/Scholar1.webp" alt="MoU 2"> -->
                            <!-- </div>
                        </div>
                    </div> -->
                </div>

                <!-- Team Content -->
                <!-- <div id="team" class="content col-lg-12">
                    <h2><strong>Members</strong></h2>
                    <p class="desc">The Career Services team — names and designations are shown below. Additional details can be pasted into each member's section where indicated.</p>

                    <div class="team-member">
                        <h3 class="mb-2"><strong>1. Dr. Shoaib</strong> — Deputy Director</h3>
                        <p><strong>Designation:</strong> Head of Department, NU</p>
                        <p><strong>Role & Responsibilities:</strong> remaining content will be pasted here.</p>
                        <p><strong>Academic & Professional Background:</strong> remaining content will be pasted here.</p>
                        <p><strong>Key Skills:</strong></p>
                        <ul>
                            <li>Remaining content will be pasted here.</li>
                        </ul>
                    </div>

                    <div class="team-member">
                        <h3 class="mb-2"><strong>2. Muhammad Ali</strong> — Officer</h3>
                        <p><strong>Designation:</strong> Lecturer</p>
                        <p><strong>Role & Responsibilities:</strong> remaining content will be pasted here.</p>
                        <p><strong>Academic & Professional Background:</strong> remaining content will be pasted here.</p>
                        <p><strong>Key Skills:</strong></p>
                        <ul>
                            <li>Remaining content will be pasted here.</li>
                        </ul>
                    </div>

                    <div class="team-member">
                        <h3 class="mb-2"><strong>3. Abdul Rehman</strong> — Coordinator</h3>
                        <p><strong>Designation:</strong> Lecturer</p>
                        <p><strong>Role & Responsibilities:</strong> remaining content will be pasted here.</p>
                        <p><strong>Academic & Professional Background:</strong> remaining content will be pasted here.</p>
                        <p><strong>Key Skills:</strong></p>
                        <ul>
                            <li>Remaining content will be pasted here.</li>
                        </ul>
                    </div>

                    <div class="team-member">
                        <h3 class="mb-2"><strong>4. Mr. Fiaz ur Rehman</strong> — Coordinator</h3>
                        <p><strong>Designation:</strong> Lecturer</p>
                        <p><strong>Role & Responsibilities:</strong> remaining content will be pasted here.</p>
                        <p><strong>Academic & Professional Background:</strong> remaining content will be pasted here.</p>
                        <p><strong>Key Skills:</strong></p>
                        <ul>
                            <li>Remaining content will be pasted here.</li>
                        </ul>
                    </div>

                    <div class="team-member">
                        <h3 class="mb-2"><strong>5. Abdul Majeed</strong> — Coordinator</h3>
                        <p><strong>Designation:</strong> Junior Lecturer</p>
                        <p><strong>Role & Responsibilities:</strong> remaining content will be pasted here.</p>
                        <p><strong>Academic & Professional Background:</strong> remaining content will be pasted here.</p>
                        <p><strong>Key Skills:</strong></p>
                        <ul>
                            <li>Remaining content will be pasted here.</li>
                        </ul>
                    </div>

                    <div class="team-member">
                        <h3 class="mb-2"><strong>6. Mr. Fazal Hussain</strong> — Coordinator</h3>
                        <p><strong>Designation:</strong> Lecturer</p>
                        <p><strong>Role & Responsibilities:</strong> remaining content will be pasted here.</p>
                        <p><strong>Academic & Professional Background:</strong> remaining content will be pasted here.</p>
                        <p><strong>Key Skills:</strong></p>
                        <ul>
                            <li>Remaining content will be pasted here.</li>
                        </ul>
                    </div>

                </div> -->

            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src=" https://code.jquery.com/jquery-3.6.0.min.js">
    </script>
    <script>
        function hideLoader() {
            $('.preloader').fadeOut(100);
        }

        $(document).ready(function() {
            hideLoader();

            // Hide all content initially
            $(".content").hide();

            // Show initial content (intro) by default
            $("#intro").show();

            // Activate the list item corresponding to #intro by default
            $("ul li[data-target='intro']").addClass('active').css({
                'background-color': '#3E4095',
                'color': 'white'
            });

            // Smooth scroll to intro on page load
            setTimeout(function() {
                $('html, body').animate({
                    scrollTop: $("#intro").offset().top - 100
                }, 500);
            }, 300);

            $("ul li").click(function() {
                var targetId = $(this).data("target");

                // Remove active class from all list items
                $("ul li").removeClass('active').css({
                    'background-color': 'transparent',
                    'color': '#3E4095'
                });

                // Activate the clicked list item
                $(this).addClass('active').css({
                    'background-color': '#3E4095',
                    'color': 'white'
                });

                // Hide all content
                $(".content").hide();

                // Show the selected content
                $("#" + targetId).show();

                // Smooth scroll to the selected content
                setTimeout(function() {
                    $('html, body').animate({
                        scrollTop: $("#" + targetId).offset().top - 100
                    }, 500);
                }, 100);

                return false;
            });
        });
    </script>
</body>

</html>