<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Northern University's commitment to sustainability includes eco-friendly initiatives, green campus policies, and environmental awareness.">
    <meta name="keywords" content="Sustainability, Green Campus, Eco-Friendly, Environmental Awareness, NU Sustainability">
    <title>Sustainability | Northern University</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel=icon href="assets/img/about/Whitelogo.webp" sizes="30x30" type="image/png">
    <link rel=apple-touch-icon href="assets/img/all-img/logo.webp" />

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/facultystyle.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
            color: #333;
            overflow-x: hidden;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #3e4095 0%, #2a2d6b 100%);
            padding: 120px 20px 80px;
            text-align: center;
            position: relative;
            overflow: hidden;
            margin-top: 150px;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.1)" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,149.3C960,160,1056,160,1152,138.7C1248,117,1344,75,1392,53.3L1440,32L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
            background-size: cover;
            opacity: 0.3;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 900px;
            margin: 0 auto;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 700;
            color: white;
            margin-bottom: 20px;
            animation: fadeInUp 0.8s ease;
        }

        .hero-content p {
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 30px;
            animation: fadeInUp 0.8s ease 0.2s both;
        }

        .sustainability-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            padding: 15px 30px;
            border-radius: 50px;
            color: white;
            font-weight: 600;
            animation: fadeInUp 0.8s ease 0.4s both;
        }

        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Introduction Section */
        .intro-section {
            padding: 80px 20px;
            background: white;
        }

        .intro-content {
            max-width: 900px;
            margin: 0 auto;
            text-align: center;
        }

        .section-title {
            font-size: 2.5rem;
            color: #3e4095;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .section-subtitle {
            font-size: 1.1rem;
            color: #666;
            line-height: 1.8;
            margin-bottom: 40px;
        }

        /* Image Gallery */
        .image-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            padding: 60px 20px;
            background: #f8f9fa;
        }

        .gallery-item {
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .gallery-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .gallery-item img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            display: block;
        }

        /* SDG Section */
        .sdg-section {
            padding: 80px 20px;
            background: white;
        }

        .sdg-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .sdg-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 40px;
        }

        .sdg-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            cursor: pointer;
            border-left: 4px solid #3e4095;
            position: relative;
            overflow: hidden;
            height: 180px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .sdg-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(62, 64, 149, 0.1) 0%, rgba(62, 64, 149, 0.05) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .sdg-card:hover::before {
            opacity: 1;
        }

        .sdg-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(62, 64, 149, 0.2);
        }

        .sdg-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            display: block;
        }

        .sdg-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #3e4095;
            margin-bottom: 5px;
        }

        .sdg-number {
            font-size: 0.85rem;
            color: #666;
            font-weight: 500;
        }

        .sdg-event-count {
            font-size: 0.75rem;
            color: #3e4095;
            background: rgba(62, 64, 149, 0.1);
            padding: 3px 10px;
            border-radius: 20px;
            margin-top: 8px;
            display: inline-block;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 1000;
            animation: fadeIn 0.3s ease;
        }

        .modal-content {
            position: relative;
            background: white;
            max-width: 900px;
            margin: 50px auto;
            padding: 40px;
            border-radius: 15px;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideUp 0.3s ease;
        }

        .close-modal {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 2rem;
            color: #999;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .close-modal:hover {
            color: #3e4095;
        }

        /* Stats Section */
        .stats-section {
            background: linear-gradient(135deg, #3e4095 0%, #2a2d6b 100%);
            padding: 60px 20px;
            color: white;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            text-align: center;
        }

        .stat-item {
            padding: 20px;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 1rem;
            opacity: 0.9;
        }

        /* Event Section in Modal */
        .event-section {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 12px;
            margin: 20px 0;
            border-left: 5px solid #3e4095;
        }

        .event-section h3 {
            color: #3e4095;
            font-size: 1.4rem;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .event-section h3 i {
            font-size: 1.2rem;
        }

        .event-details {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
            margin: 15px 0;
        }

        .event-detail-item {
            background: white;
            padding: 12px 15px;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        }

        .event-detail-item strong {
            color: #3e4095;
            display: block;
            margin-bottom: 5px;
            font-size: 0.9rem;
        }

        .event-detail-item span {
            color: #555;
            font-size: 0.95rem;
        }

        .capacity-building {
            background: #e8f4ff;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
            border-left: 3px solid #3e4095;
        }

        .capacity-building h5 {
            color: #3e4095;
            margin-bottom: 8px;
            font-size: 1rem;
        }

        .capacity-building p {
            color: #555;
            font-size: 0.95rem;
        }

        .pre-student-week-header {
            background: linear-gradient(135deg, #3e4095 0%, #2a2d6b 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin: 25px 0 15px 0;
            text-align: center;
        }

        .pre-student-week-header h4 {
            color: white;
            font-size: 1.3rem;
            margin-bottom: 5px;
        }

        .pre-student-week-header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.95rem;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .sdg-grid {
                grid-template-columns: 1fr;
            }

            .modal-content {
                margin: 20px;
                padding: 30px 20px;
            }

            .sdg-card {
                height: 160px;
            }
        }

        /* Scroll Progress Bar */
        .progress-bar {
            position: fixed;
            top: 0;
            left: 0;
            height: 4px;
            background: linear-gradient(90deg, #3e4095, #00d4ff);
            z-index: 999;
            transition: width 0.1s ease;
        }
    </style>
</head>

<body>
    <div class="fixed-navbar1">
        <?php include 'navbar.php'; ?>
    </div>
    <div class="progress-bar" id="progressBar"></div>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <h1>Sustainability at Northern University</h1>
            <p>Building a greener tomorrow through innovation, education, and community engagement</p>
            <div class="sustainability-badge">
                <i class="fas fa-leaf"></i>
                <span>Committed to UN SDGs</span>
            </div>
        </div>
    </section>

    <!-- Introduction Section -->
    <section class="intro-section">
        <div class="container">
            <div class="intro-content">
                <h2 class="section-title">Our Commitment to Sustainability</h2>
                <p class="section-subtitle">
                    Northern University Nowshera, located in the scenic region of Khyber Pakhtunkhwa, Pakistan, has always been dedicated to providing quality education, fostering academic excellence, and contributing to the personal and professional growth of its students. Our holistic approach to education includes a strong emphasis on sustainability and alignment with the United Nations Sustainable Development Goals (SDGs).
                </p>
            </div>
        </div>
    </section>

    <!-- Image Gallery -->
    <section class="image-gallery container">
        <div class="gallery-item">
            <img src="assets1/images/Sustain1.webp" alt="Northern University Green Campus">
        </div>
        <div class="gallery-item">
            <img src="assets1/images/Sus1.webp" alt="Sustainability Initiatives">
        </div>
        <div class="gallery-item">
            <img src="assets1/images/Sus2.webp" alt="Eco-Friendly Campus">
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number">17</div>
                    <div class="stat-label">UN SDGs Supported</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">100+</div>
                    <div class="stat-label">Green Initiatives</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Sustainability Events</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">5000+</div>
                    <div class="stat-label">Students Engaged</div>
                </div>
            </div>
        </div>
    </section>

    <!-- SDG Section -->
    <section class="sdg-section">
        <div class="container">
            <div class="sdg-header">
                <h2 class="section-title">United Nations Sustainable Development Goals</h2>
                <p class="section-subtitle">Click on any SDG to learn how Northern University contributes to achieving these global goals</p>
            </div>


            <div class="sdg-grid">

                <div class="sdg-card" onclick="openModal('sdg1')">
                    <span class="sdg-icon">🏠</span>
                    <div>
                        <div class="sdg-title">No Poverty</div>
                        <div class="sdg-number">SDG 1</div>
                    </div>
                </div>

                <div class="sdg-card" onclick="openModal('sdg2')">
                    <span class="sdg-icon">🍽️</span>
                    <div>
                        <div class="sdg-title">Zero Hunger</div>
                        <div class="sdg-number">SDG 2</div>
                    </div>
                </div>
                <div class="sdg-card" onclick="openModal('sdg3')">
                    <span class="sdg-icon">🏥</span>
                    <div>
                        <div class="sdg-title">Good Health and Well-being</div>
                        <div class="sdg-number">SDG 3</div>
                    </div>
                </div>

                <div class="sdg-card" onclick="openModal('sdg4')">
                    <span class="sdg-icon">📚</span>
                    <div>
                        <div class="sdg-title">Quality Education</div>
                        <div class="sdg-number">SDG 4</div>
                        <div class="sdg-event-count">24 Events in Pre-Student Week</div>
                    </div>
                </div>

                <div class="sdg-card" onclick="openModal('sdg5')">
                    <span class="sdg-icon">⚖️</span>
                    <div>
                        <div class="sdg-title">Gender Equality</div>
                        <div class="sdg-number">SDG 5</div>
                        <div class="sdg-event-count">3 Events in Pre-Student Week</div>
                    </div>
                </div>

                <div class="sdg-card" onclick="openModal('sdg6')">
                    <span class="sdg-icon">🚰</span>
                    <div>
                        <div class="sdg-title">Clean Water and Sanitation</div>
                        <div class="sdg-number">SDG 6</div>
                    </div>
                </div>

                <div class="sdg-card" onclick="openModal('sdg7')">
                    <span class="sdg-icon">⚡</span>
                    <div>
                        <div class="sdg-title">Affordable and Clean Energy</div>
                        <div class="sdg-number">SDG 7</div>
                    </div>
                </div>

                <div class="sdg-card" onclick="openModal('sdg8')">
                    <span class="sdg-icon">💼</span>
                    <div>
                        <div class="sdg-title">Decent Work and Economic Growth</div>
                        <div class="sdg-number">SDG 8</div>
                        <div class="sdg-event-count">2 Events in Pre-Student Week</div>
                    </div>
                </div>

                <div class="sdg-card" onclick="openModal('sdg9')">
                    <span class="sdg-icon">🏗️</span>
                    <div>
                        <div class="sdg-title">Industry, Innovation, Infrastructure</div>
                        <div class="sdg-number">SDG 9</div>
                        <div class="sdg-event-count">12 Events in Pre-Student Week</div>
                    </div>
                </div>

                <div class="sdg-card" onclick="openModal('sdg10')">
                    <span class="sdg-icon">⚖️</span>
                    <div>
                        <div class="sdg-title">Reduced Inequalities</div>
                        <div class="sdg-number">SDG 10</div>
                        <div class="sdg-event-count">1 Event in Pre-Student Week</div>
                    </div>
                </div>

                <div class="sdg-card" onclick="openModal('sdg11')">
                    <span class="sdg-icon">🌆</span>
                    <div>
                        <div class="sdg-title">Sustainable Cities</div>
                        <div class="sdg-number">SDG 11</div>
                        <div class="sdg-event-count">2 Events in Pre-Student Week</div>
                    </div>
                </div>

                <div class="sdg-card" onclick="openModal('sdg12')">
                    <span class="sdg-icon">🔄</span>
                    <div>
                        <div class="sdg-title">Responsible Consumption</div>
                        <div class="sdg-number">SDG 12</div>
                        <div class="sdg-event-count">2 Events in Pre-Student Week</div>
                    </div>
                </div>

                <div class="sdg-card" onclick="openModal('sdg13')">
                    <span class="sdg-icon">🌍</span>
                    <div>
                        <div class="sdg-title">Climate Action</div>
                        <div class="sdg-number">SDG 13</div>
                        <div class="sdg-event-count">3 Events in Pre-Student Week</div>
                    </div>
                </div>

                <div class="sdg-card" onclick="openModal('sdg14')">
                    <span class="sdg-icon">🌊</span>
                    <div>
                        <div class="sdg-title">Life Below Water</div>
                        <div class="sdg-number">SDG 14</div>
                    </div>
                </div>

                <div class="sdg-card" onclick="openModal('sdg15')">
                    <span class="sdg-icon">🌳</span>
                    <div>
                        <div class="sdg-title">Life on Land</div>
                        <div class="sdg-number">SDG 15</div>
                        <div class="sdg-event-count">1 Event in Pre-Student Week</div>
                    </div>
                </div>
                <div class="sdg-card" onclick="openModal('sdg16')">
                    <span class="sdg-icon">🕊️</span>
                    <div>
                        <div class="sdg-title">Peace, Justice, Strong Institutions</div>
                        <div class="sdg-number">SDG 16</div>
                        <div class="sdg-event-count">6 Events in Pre-Student Week</div>
                    </div>
                </div>

                <div class="sdg-card" onclick="openModal('sdg17')">
                    <span class="sdg-icon">🤝</span>
                    <div>
                        <div class="sdg-title">Partnership for the Goals</div>
                        <div class="sdg-number">SDG 17</div>
                        <div class="sdg-event-count">2 Events in Pre-Student Week</div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Modal -->
    <div class="modal" id="sdgModal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal()">&times;</span>
            <div id="modalBody"></div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script>
        // Progress Bar
        window.addEventListener('scroll', () => {
            const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrolled = (winScroll / height) * 100;
            document.getElementById('progressBar').style.width = scrolled + '%';
        });

        // Complete Pre-Student Week Events Data with ALL events including Exploring the Cyber World
        const preStudentWeekEvents = {
            sdg3: [{
                    name: "PCUF Sports Event",
                    date: "3 December 2025",
                    time: "8:30 AM -- 3:15 PM",
                    society: "Sports Society",
                    description: "The PCUF Sports Event is an inter-university competition designed to promote physical fitness, teamwork, and sports excellence among students. Participants engage in different sports activities that encourage healthy competition, discipline, and collaboration while strengthening relationships with students from other universities.",
                    capacityBuilding: "Physical fitness, teamwork, sports excellence"
                },
                {
                    name: "Physical Games",
                    date: "8 December 2025",
                    time: "All Day",
                    society: "Open Activity",
                    description: "The Physical Games activity provides students with opportunities to participate in indoor and outdoor games such as Table Tennis, Cricket, Badminton, Chess, and Ludo. The event encourages active lifestyles, teamwork, strategic thinking, and recreational engagement for students.",
                    capacityBuilding: "Active lifestyle, teamwork, strategic thinking"
                },
                {
                    name: "Blood Grouping Camp",
                    date: "8 December 2025",
                    time: "All Day",
                    society: "Welfare Society",
                    description: "The Blood Grouping Camp offers free blood group testing and health awareness services to students and staff. The event aims to educate participants about the importance of knowing their blood type and maintaining good health practices for emergency and medical needs.",
                    capacityBuilding: "Health awareness, preventive care"
                },
                {
                    name: "World Thalassemia Day Session",
                    date: "9 December 2025",
                    time: "All Day",
                    society: "Health Society",
                    description: "This awareness session highlights the causes, prevention, and treatment of thalassemia. Health experts and organizers educate students about genetic blood disorders and encourage social responsibility, early diagnosis, and community awareness regarding health-related issues.",
                    capacityBuilding: "Genetic disorder awareness, early diagnosis"
                },
                {
                    name: "Sports Festival",
                    date: "9 December 2025",
                    time: "9:00 AM -- 3:15 PM",
                    society: "Faculty & Students",
                    description: "The Sports Festival is a university-wide celebration of sports and fitness where students and faculty participate in various athletic activities. The event promotes physical well-being, team coordination, leadership, and a spirit of unity among participants.",
                    capacityBuilding: "Leadership, team coordination, unity"
                },
                {
                    name: "Adventure Trip",
                    date: "11 December 2025",
                    time: "Full Day Trip",
                    society: "Adventure Society",
                    description: "The Adventure Trip provides students with outdoor learning experiences through exploration and recreational activities. The trip helps participants build confidence, leadership skills, teamwork, and mental well-being while encouraging appreciation for nature and healthy lifestyles.",
                    capacityBuilding: "Confidence, leadership, teamwork"
                },
                {
                    name: "Sports Finals",
                    date: "12 December 2025",
                    time: "2:00 -- 3:15 PM",
                    society: "Sports Society",
                    description: "The Sports Finals conclude the university sports week with final competitions among the best-performing teams and individuals. The event motivates students to demonstrate sportsmanship, discipline, determination, and competitive excellence.",
                    capacityBuilding: "Sportsmanship, discipline, determination"
                },
                {
                    name: "World Tuberculosis Day",
                    date: "30/03/2026",
                    time: "11:45 AM",
                    society: "Student Welfare Society",
                    description: "This event raises awareness about tuberculosis, its prevention, symptoms, and treatment. Through informative sessions and discussions, students learn about public health challenges and the importance of disease prevention and healthy living practices.",
                    capacityBuilding: "Disease prevention, public health awareness"
                },
                {
                    name: "World Health Day",
                    date: "07/04/2026",
                    time: "10:30 AM",
                    society: "Student Welfare Society",
                    description: "World Health Day activities focus on promoting physical and mental health awareness among students and staff. The event encourages healthy lifestyles, balanced nutrition, stress management, and overall well-being through educational and interactive sessions.",
                    capacityBuilding: "Well-being, nutrition, stress management"
                },
                {
                    name: "Debating Society Sports Week/Speech",
                    date: "07/04/2026",
                    time: "11:00 AM",
                    society: "Debating Society",
                    description: "This activity combines healthy sports initiatives with motivational speeches and constructive discussions. Students are encouraged to adopt healthy habits, improve communication skills, and participate in meaningful dialogue regarding health and wellness.",
                    capacityBuilding: "Communication, healthy habits, constructive dialogue"
                },
                {
                    name: "Games Competition, Female Students",
                    date: "08/04/2026",
                    time: "08:30 AM",
                    society: "Women Empowerment Society",
                    description: "Organized by the Women Empowerment Society, this competition encourages female students to actively participate in sports and recreational activities. The event promotes women’s empowerment, confidence, physical fitness, and equal participation opportunities.",
                    capacityBuilding: "Women empowerment, confidence, fitness"
                },
                {
                    name: "Seminar for Mental Health",
                    date: "09/04/2026",
                    time: "12:00 PM",
                    society: "Women Empowerment Society",
                    description: "The Seminar for Mental Health aims to spread awareness about emotional well-being, stress management, and mental health challenges faced by students. Experts provide guidance on maintaining a healthy mind, self-care, and the importance of seeking support when needed.",
                    capacityBuilding: "Emotional well-being, self-care, mental health awareness"
                },
                {
                    name: "Sports Week",
                    date: "04/08/2026",
                    time: "08:30 AM",
                    society: "Sports Society",
                    description: "Sports Week includes a variety of athletic competitions and fitness activities designed to encourage active and healthy lifestyles. The event fosters teamwork, discipline, leadership, and enthusiasm for physical fitness among students.",
                    capacityBuilding: "Teamwork, discipline, fitness"
                },
                {
                    name: "Global MEDLAB WEEK 2026",
                    date: "22/04/2026",
                    time: "10:00 AM",
                    society: "Student Welfare Society",
                    description: "Global MEDLAB WEEK 2026 promotes awareness about healthcare services, laboratory sciences, and medical diagnostics. The event provides educational opportunities for students to understand the role of laboratory professionals in improving public health and healthcare systems.",
                    capacityBuilding: "Healthcare awareness, laboratory sciences"
                }
            ],
            sdg4: [{
                    name: "Culture Day",
                    date: "3 December 2025",
                    time: "8:30 AM -- 3:15 PM",
                    society: "Culture Society",
                    description: "A celebration of Pakistan's cultural richness featuring traditional dress, food, music, and performances.",
                    capacityBuilding: "Cultural literacy, diversity appreciation"
                },
                {
                    name: "Programming Competition",
                    date: "8 December 2025",
                    time: "9:00 -- 10:00 AM",
                    society: "P&D Society",
                    description: "Coding challenge testing logic and programming skills.",
                    capacityBuilding: "Problem-solving, coding"
                },
                {
                    name: "AI Workshop",
                    date: "8 December 2025",
                    time: "10:15 -- 11:15 AM",
                    society: "AI Society",
                    description: "ML/AI introductory workshop.",
                    capacityBuilding: "Technical digital literacy"
                },
                {
                    name: "Web Development Competition",
                    date: "8 December 2025",
                    time: "11:30 AM -- 12:30 PM",
                    society: "Web Society",
                    description: "Dynamic website design competition.",
                    capacityBuilding: "Web development, creativity"
                },
                {
                    name: "Treasure Hunt",
                    date: "8 December 2025",
                    time: "12:45 -- 1:45 PM",
                    society: "Women Empowerment Society",
                    description: "The Treasure Hunt is a strategy-based activity designed to encourage teamwork, critical thinking, and decision-making skills. Students collaborate to solve clues and challenges while promoting healthy interaction and engagement.",
                    capacityBuilding: "Teamwork, critical thinking, decision-making"
                },
                {
                    name: "Database Competition",
                    date: "9 December 2025",
                    time: "8:30 -- 9:30 AM",
                    society: "P&D Society",
                    description: "The Database Competition focuses on SQL and DBMS concepts, allowing students to demonstrate their analytical and database management skills. The activity enhances technical competence and practical understanding of data systems.",
                    capacityBuilding: "Analytical skills, database management"
                },
                {
                    name: "Drama Performance -- The Merchant of Venice",
                    date: "9 December 2025",
                    time: "1:00 -- 2:00 PM",
                    society: "Drama Society",
                    description: "The Drama Society presents Shakespeare’s The Merchant of Venice to promote creativity, literature appreciation, and cultural understanding. The performance encourages students to develop artistic expression, communication, and confidence.",
                    capacityBuilding: "Creativity, literature appreciation, communication"
                },
                {
                    name: "Mathematics Seminar",
                    date: "12 December 2025",
                    time: "9:45 -- 10:45 AM",
                    society: "Mathematics Society",
                    description: "The Mathematics Seminar provides students with opportunities to explore mathematical research, analytical reasoning, and problem-solving approaches. The session strengthens critical thinking and academic understanding of mathematics.",
                    capacityBuilding: "Analytical reasoning, critical thinking"
                },
                {
                    name: "Debate Competition -- 'AI: Blessing or Curse?'",
                    date: "12 December 2025",
                    time: "11:00 AM -- 1:00 PM",
                    society: "Debate Society",
                    description: "This debate competition encourages students to critically analyze the ethical and social impacts of Artificial Intelligence. Participants develop public speaking, argumentation, and communication skills while engaging in intellectual discussion.",
                    capacityBuilding: "Public speaking, argumentation, communication"
                },
                {
                    name: "Education Seminar",
                    date: "12 December 2025",
                    time: "2:00 PM",
                    society: "Education Society",
                    description: "The Education Seminar focuses on teaching methodologies, pedagogy, and professional growth in the education sector. The session supports academic development and promotes innovative educational practices.",
                    capacityBuilding: "Pedagogy, academic development, innovation"
                },
                {
                    name: "Education Society Final Seminar",
                    date: "14 December 2025",
                    time: "10:30 AM",
                    society: "Education Society",
                    description: "The final seminar organized by the Education Society provides a platform for academic discussion, knowledge-sharing, and reflection on educational practices. It encourages lifelong learning and professional development among students.",
                    capacityBuilding: "Knowledge-sharing, lifelong learning"
                },
                {
                    name: "Hackathon",
                    date: "30/03/2026",
                    time: "10:11 AM",
                    society: "AI Society",
                    description: "The Hackathon brings students together to develop innovative solutions to real-world challenges through teamwork and technology. The event promotes creativity, digital literacy, innovation, and problem-solving abilities.",
                    capacityBuilding: "Innovation, digital literacy, problem-solving"
                },
                {
                    name: "AI Society Workshop",
                    date: "31/03/2026",
                    time: "10:11 AM",
                    society: "AI Society",
                    description: "This workshop provides hands-on learning opportunities in Artificial Intelligence and emerging technologies. Students enhance their technical knowledge, digital learning skills, and understanding of modern technological tools.",
                    capacityBuilding: "Technical knowledge, digital learning"
                },
                {
                    name: "Language and Literature Dialogues",
                    date: "06/04/2026",
                    time: "12:00 PM",
                    society: "Drama Society",
                    description: "The Language and Literature Dialogues event encourages meaningful discussions on literature, language, and culture. Students improve communication skills, critical thinking, and appreciation for cultural diversity.",
                    capacityBuilding: "Communication, critical thinking, cultural appreciation"
                },
                {
                    name: "Exploring the Cyber World",
                    date: "09/04/2026",
                    time: "09:00 AM",
                    society: "Web Society",
                    description: "This session introduces students to cybersecurity concepts, online safety, and digital protection strategies. The event develops technical expertise and awareness about responsible use of technology and cyber practices.",
                    capacityBuilding: "Cybersecurity awareness, technical expertise"
                },
                {
                    name: "Students Views about Problems of Teaching, Curriculum and its Solution",
                    date: "10/04/2026",
                    time: "10:00 AM",
                    society: "Education Society",
                    description: "This discussion session allows students to share perspectives on educational challenges and curriculum improvement. The activity promotes collaborative learning, quality education, and constructive academic dialogue.",
                    capacityBuilding: "Collaborative learning, curriculum improvement"
                },
                {
                    name: "Exhibition of Teaching AV Aids",
                    date: "10/04/2026",
                    time: "11:30 AM",
                    society: "Education Society",
                    description: "The exhibition showcases innovative audio-visual teaching aids and educational tools that support modern learning methods. The event promotes creativity, innovative pedagogy, and effective classroom practices.",
                    capacityBuilding: "Innovative pedagogy, creativity"
                },
                {
                    name: "Tips to Select and Refine Research Problem",
                    date: "10/04/2026",
                    time: "02:00 PM",
                    society: "Education Society",
                    description: "This academic session guides students on identifying, selecting, and refining research topics effectively. Participants gain valuable knowledge about research methodology, analytical thinking, and academic writing.",
                    capacityBuilding: "Research methodology, analytical thinking"
                },
                {
                    name: "Research ka Safar: Confusion sy Conclusion tak",
                    date: "12/04/2026",
                    time: "10:30 AM",
                    society: "Education Society",
                    description: "This interactive session helps students understand the complete research process, from topic selection to final conclusions. The event promotes experiential learning, critical analysis, and research understanding.",
                    capacityBuilding: "Research understanding, critical analysis"
                },
                {
                    name: "Curriculum and its Teaching in the 21st Century",
                    date: "12/04/2026",
                    time: "12:00 PM",
                    society: "Education Society",
                    description: "The seminar discusses modern teaching practices and curriculum development strategies suitable for contemporary education systems. It encourages innovative teaching methods and lifelong learning approaches.",
                    capacityBuilding: "Modern teaching, lifelong learning"
                },
                {
                    name: "AI x Mathematics: Shaping the Future",
                    date: "12/04/2026",
                    time: "11:40 AM",
                    society: "Mathematics Society",
                    description: "This event explores the relationship between Artificial Intelligence and Mathematics in solving modern challenges. Students learn about technological innovation, analytical thinking, and the future role of AI in education and research.",
                    capacityBuilding: "AI, mathematics, innovation"
                },
                {
                    name: "The Role of Educational Research in Society",
                    date: "",
                    time: "",
                    society: "Mathematics Society",
                    description: "This session highlights the significance of educational research in improving teaching methods, learning outcomes, and societal development. The event encourages academic inquiry, critical thinking, and evidence-based education practices.",
                    capacityBuilding: "Academic inquiry, evidence-based education"
                },
                {
                    name: "Chamber of Cipher",
                    date: "19/04/2026",
                    time: "01:30 PM",
                    society: "Programming and Database Society",
                    description: "Organized by the Programming and Database Society, Chamber of Cipher focuses on cybersecurity, programming, and encryption challenges. The event strengthens students’ technical problem-solving and cybersecurity competencies.",
                    capacityBuilding: "Technical problem-solving, cybersecurity"
                },
                {
                    name: "Workshop on Research Proposal Writing",
                    date: "18/04/2026",
                    time: "10:00 AM",
                    society: "Other",
                    description: "This workshop provides guidance on preparing effective research proposals, including topic selection, methodology, and academic structure. Participants develop research writing and proposal development skills.",
                    capacityBuilding: "Research proposal writing, academic skills"
                }
            ],
            sdg5: [{
                    name: "Treasure Hunt",
                    date: "8 December 2025",
                    time: "12:45 -- 1:45 PM",
                    society: "Women Empowerment Society",
                    description: "Organized by the Women Empowerment Society, the Treasure Hunt is a strategy-based activity designed to encourage teamwork, leadership, and decision-making skills among students. The event promotes active participation, collaboration, and confidence-building while creating an inclusive and empowering environment for women.",
                    capacityBuilding: "Teamwork, leadership, decision-making"
                },
                {
                    name: "Games Competition (Female Students)",
                    date: "08/04/2026",
                    time: "08:30 AM",
                    society: "Women Empowerment Society",
                    description: "This competition encourages female students to participate in recreational and sports activities that promote physical fitness, confidence, and teamwork. The event supports gender equality by providing opportunities for women to engage in healthy and empowering activities.",
                    capacityBuilding: "Fitness, confidence, teamwork"
                },
                {
                    name: "Games Competition (Badminton)",
                    date: "09/04/2026",
                    time: "08:30 AM",
                    society: "Women Empowerment Society",
                    description: "The Women’s Badminton Competition provides female students with a platform to demonstrate their athletic abilities and sportsmanship. The activity promotes women’s empowerment, healthy lifestyles, confidence, and equal participation in sports.",
                    capacityBuilding: "Sportsmanship, confidence, empowerment"
                },
                {
                    name: "Seminar for Mental Health",
                    date: "09/04/2026",
                    time: "12:00 PM",
                    society: "Women Empowerment Society",
                    description: "This seminar focuses on mental health awareness, emotional well-being, and the importance of self-care among women. Experts and speakers discuss mental health challenges, stress management, and empowerment strategies to encourage confidence, resilience, and personal growth among participants.",
                    capacityBuilding: "Emotional well-being, resilience, confidence"
                }
            ],
            sdg8: [{
                    name: "Youm Mazdoor Day",
                    date: "30/04/2026",
                    time: "12:00 PM",
                    society: "Other",
                    description: "Youm Mazdoor Day is organized to recognize the contributions, rights, and dignity of workers in society. The event raises awareness about fair labor practices, workers’ welfare, and the importance of safe and respectful working environments. It encourages students to understand the value of labor rights and social justice.",
                    capacityBuilding: "Labor rights, fair practices, social justice"
                },
                {
                    name: "Labour Day",
                    date: "01/05/2026",
                    time: "10:00 AM",
                    society: "Environmental and Health Society",
                    description: "The Labour Day event promotes awareness regarding labor welfare, workplace ethics, and social responsibility. Through discussions and awareness activities, students learn about the significance of workers’ contributions to economic development and the need for equal opportunities and fair treatment in the workplace.",
                    capacityBuilding: "Workplace ethics, equal opportunity, social responsibility"
                },
                {
                    name: "Career Counseling Seminar",
                    date: "11/05/2026",
                    time: "10:00 AM",
                    society: "Web Society",
                    description: "The Career Counseling Seminar provides guidance to students regarding career planning, professional development, and employment opportunities. Experts share insights on skill development, emerging career trends, and strategies for improving employability, helping students prepare for successful and sustainable careers.",
                    capacityBuilding: "Career planning, employability, professional development"
                }
            ],
            sdg9: [{
                    name: "Programming Competition",
                    date: "8 December 2025",
                    time: "9:00 -- 10:00 AM",
                    society: "P&D Society",
                    description: "Coding challenge testing logic and programming skills.",
                    capacityBuilding: "Problem-solving, coding"
                },
                {
                    name: "AI Workshop",
                    date: "8 December 2025",
                    time: "10:15 -- 11:15 AM",
                    society: "AI Society",
                    description: "ML/AI introductory workshop.",
                    capacityBuilding: "Technical digital literacy"
                },
                {
                    name: "Web Development Competition",
                    date: "8 December 2025",
                    time: "11:30 AM -- 12:30 PM",
                    society: "Web Society",
                    description: "Dynamic website design competition.",
                    capacityBuilding: "Web development, creativity"
                },
                {
                    name: "Database Competition",
                    date: "9 December 2025",
                    time: "8:30 -- 9:30 AM",
                    society: "P&D Society",
                    description: "SQL and DBMS skills competition.",
                    capacityBuilding: "Analytical skills"
                },
                {
                    name: "Chamber of Crypto",
                    date: "9 December 2025",
                    time: "9:45 -- 10:45 AM",
                    society: "Crypto Society",
                    description: "Cryptography-based logic competition.",
                    capacityBuilding: "Problem-solving"
                },
                {
                    name: "Web Competition Round 2",
                    date: "9 December 2025",
                    time: "2:15 -- 3:15 PM",
                    society: "Web Society",
                    description: "Advanced web design challenge.",
                    capacityBuilding: "Programming skills"
                },
                {
                    name: "Debate Competition -- 'AI: Blessing or Curse?'",
                    date: "12 December 2025",
                    time: "11:00 AM -- 1:00 PM",
                    society: "Debate Society",
                    description: "Debate on AI ethics and impact.",
                    capacityBuilding: "Public speaking"
                },
                {
                    name: "Hackathon",
                    date: "30/03/2026",
                    time: "10:11 AM",
                    society: "AI Society",
                    description: "Promotes innovation, digital skills, and problem-solving abilities.",
                    capacityBuilding: "Innovation, digital skills, problem-solving"
                },
                {
                    name: "Exploring the Cyber World",
                    date: "09/04/2026",
                    time: "09:00 AM",
                    society: "Web Society",
                    description: "Develops cybersecurity awareness and technical expertise.",
                    capacityBuilding: "Cybersecurity awareness, technical skills"
                },
                {
                    name: "Tips to Select and Refine Research Problem",
                    date: "10/04/2026",
                    time: "02:00 PM",
                    society: "Education Society",
                    description: "Develops research and analytical skills.",
                    capacityBuilding: "Research methodology, analytical skills"
                },
                {
                    name: "AI x Mathematics: Shaping the Future",
                    date: "12/04/2026",
                    time: "11:40 AM",
                    society: "Mathematics Society",
                    description: "Integrates mathematics with AI and innovation.",
                    capacityBuilding: "Mathematical innovation, AI"
                },
                {
                    name: "Chamber of Cipher",
                    date: "19/04/2026",
                    time: "01:30 PM",
                    society: "Programming and Database Society",
                    description: "Enhances programming and cybersecurity competencies.",
                    capacityBuilding: "Cybersecurity skills, programming"
                },
                {
                    name: "Workshop on Research Proposal Writing",
                    date: "18/04/2026",
                    time: "10:00 AM",
                    society: "Other",
                    description: "Strengthens research capabilities.",
                    capacityBuilding: "Research skills"
                }
            ],
            sdg10: [{
                name: "Culture Day",
                date: "3 December 2025",
                time: "8:30 AM -- 3:15 PM",
                society: "Culture Society",
                description: "Culture Day celebrates the cultural diversity and rich heritage of Pakistan through traditional dress, regional food, music, and performances. The event promotes inclusivity, equality, and mutual respect among students from different cultural and social backgrounds. By encouraging diversity appreciation and cultural understanding, the activity supports the reduction of inequalities and fosters a welcoming and inclusive environment.",
                capacityBuilding: "Cultural literacy, diversity appreciation"
            }],
            sdg11: [{
                    name: "Culture Day",
                    date: "3 December 2025",
                    time: "8:30 AM -- 3:15 PM",
                    society: "Culture Society",
                    description: "Culture Day celebrates the rich cultural heritage and diversity of Pakistan through traditional dress, regional food, music, and cultural performances. The event promotes inclusivity, cultural literacy, and appreciation for diversity, helping students understand the importance of preserving cultural traditions and building harmonious communities.",
                    capacityBuilding: "Inclusivity, cultural literacy, community harmony"
                },
                {
                    name: "Drama Performance -- The Merchant of Venice",
                    date: "9 December 2025",
                    time: "1:00 -- 2:00 PM",
                    society: "Drama Society",
                    description: "The Drama Society presents Shakespeare’s The Merchant of Venice to encourage creativity, artistic expression, and cultural understanding among students. The performance promotes community engagement, communication skills, and appreciation of literature and the arts as essential elements of sustainable and inclusive societies.",
                    capacityBuilding: "Creativity, community engagement, cultural understanding"
                },
                {
                    name: "Cultural Day",
                    date: "15 April 2026",
                    time: "08:30 AM",
                    society: "Cultural Society",
                    description: "Cultural Day is organized to celebrate cultural heritage, diversity, and community values through various educational and artistic activities. The event encourages respect for traditions, social inclusion, and collaboration while strengthening awareness about sustainable and connected communities.",
                    capacityBuilding: "Cultural heritage, social inclusion, community collaboration"
                }
            ],
            sdg12: [{
                    name: "Eco-Race Challenge",
                    date: "9 December 2025",
                    time: "11:00 -- 11:50 AM",
                    society: "EHS",
                    description: "The Eco-Race Challenge is an engaging sustainability activity that encourages students to participate in recycling and environmental awareness tasks through teamwork and friendly competition. The event promotes responsible consumption practices, waste reduction, and environmental responsibility among participants.",
                    capacityBuilding: "Responsible consumption, waste reduction, environmental responsibility"
                },
                {
                    name: "Recycled Creativity Contest",
                    date: "12 December 2025",
                    time: "8:30 -- 9:30 AM",
                    society: "EHS",
                    description: "The Recycled Creativity Contest inspires students to create eco-friendly fashion designs and innovative models using recycled materials. The event encourages creativity, sustainability, and awareness about the importance of reusing resources and reducing environmental waste.",
                    capacityBuilding: "Creativity, resource reuse, waste reduction"
                },
                {
                    name: "Green & Clean Initiative",
                    date: "09/04/2026",
                    time: "11:00 AM",
                    society: "Environmental and Health Society",
                    description: "The Green & Clean Initiative is organized to promote environmental sustainability through plantation activities and campus cleanliness drives. The event encourages students to adopt responsible consumption habits, protect natural resources, and contribute toward a cleaner and healthier environment.",
                    capacityBuilding: "Plantation skills, cleanliness habits, resource protection"
                }
            ],
            sdg13: [{
                    name: "Eco-Race Challenge",
                    date: "9 December 2025",
                    time: "11:00 -- 11:50 AM",
                    society: "EHS",
                    description: "The Eco-Race Challenge is a sustainability-focused activity that encourages students to participate in recycling and environmental awareness tasks through teamwork and competition. The event promotes environmental responsibility, climate awareness, and the importance of adopting sustainable practices to reduce environmental impact.",
                    capacityBuilding: "Environmental responsibility, climate awareness, sustainable practices"
                },
                {
                    name: "Recycled Creativity Contest",
                    date: "12 December 2025",
                    time: "8:30 -- 9:30 AM",
                    society: "EHS",
                    description: "The Recycled Creativity Contest encourages students to design eco-friendly fashion items and creative models using recycled materials. The activity promotes innovation, sustainability, and awareness about reducing waste and supporting environmentally responsible lifestyles.",
                    capacityBuilding: "Innovation, sustainability, waste reduction"
                },
                {
                    name: "Green & Clean Initiative",
                    date: "09/04/2026",
                    time: "11:00 AM",
                    society: "Environmental and Health Society",
                    description: "The Green & Clean Initiative focuses on climate action through plantation campaigns and campus clean-up drives. The event motivates students to participate in environmental conservation efforts, promote cleanliness, and contribute toward reducing the effects of climate change through sustainable actions.",
                    capacityBuilding: "Climate action, conservation, cleanliness"
                },
                {
                    name: "International Day for Biological Diversity",
                    date: "20/05/2026",
                    time: "11:00 AM",
                    society: "Environmental and Health Society",
                    description: "This seminar is organized to raise awareness about biodiversity conservation and the importance of protecting ecosystems and natural resources. The event educates students about environmental sustainability, climate action, and the role individuals and communities can play in preserving biological diversity for future generations.",
                    capacityBuilding: "Biodiversity awareness, ecosystem protection, climate action"
                }
            ],
            sdg15: [{
                name: "The Green & Clean Initiative: NU Plantation and Cleanliness Walk",
                date: "09/04/2026",
                time: "11:00 AM",
                society: "Environmental and Health Society",
                description: "The Green & Clean Initiative: NU Plantation and Cleanliness Walk is an environmental activity focused on promoting the protection and restoration of land-based ecosystems. Through plantation drives and cleanliness awareness activities, students actively contribute to improving campus greenery and environmental quality. The event encourages environmental stewardship, sustainability, and responsibility toward preserving natural resources for future generations.",
                capacityBuilding: "Environmental stewardship"
            }],
            sdg16: [{
                    name: "Seerat-un-Nabi Competition",
                    date: "9 December 2025",
                    time: "12:00 -- 12:50 PM",
                    society: "Islamic Society",
                    description: "The Seerat-un-Nabi Competition is organized by the Islamic Society to highlight the life, teachings, and character of Prophet Muhammad (SAW). Through speeches and presentations, students learn moral values, ethical conduct, and principles of peace, compassion, and justice that contribute to a harmonious society.",
                    capacityBuilding: "Moral values, peace, justice"
                },
                {
                    name: "Sports Festival",
                    date: "9 December 2025",
                    time: "9:00 AM -- 3:15 PM",
                    society: "Faculty & Students",
                    description: "The Sports Festival brings together faculty and students in a university-wide celebration of sportsmanship and teamwork. The event promotes unity, fair play, discipline, and mutual respect, contributing to peaceful interactions and strong institutional values within the university.",
                    capacityBuilding: "Unity, fair play, respect"
                },
                {
                    name: "Language and Literature Dialogues",
                    date: "06/04/2026",
                    time: "12:00 PM",
                    society: "Drama Society",
                    description: "This dialogue session encourages open communication, literary discussion, and cultural understanding among students. It fosters peaceful expression of ideas, tolerance, and respect for diverse perspectives, strengthening dialogue-based learning and social harmony.",
                    capacityBuilding: "Communication, tolerance, social harmony"
                },
                {
                    name: "Debating Society Sports Week/Speech",
                    date: "07/04/2026",
                    time: "11:00 AM",
                    society: "Debating Society",
                    description: "This event combines sports and speech activities to encourage constructive dialogue, critical thinking, and healthy engagement. Students develop public speaking skills while promoting peaceful discussion, ethical communication, and positive social interaction.",
                    capacityBuilding: "Critical thinking, public speaking, ethical communication"
                },
                {
                    name: "Qirat and Naat",
                    date: "08/04/2026",
                    time: "11:00 AM",
                    society: "Religious Society",
                    description: "Organized by the Religious Society, this event promotes spiritual values, cultural harmony, and ethical development through recitation of Qirat and Naat. It strengthens social cohesion, respect, and peaceful coexistence among students.",
                    capacityBuilding: "Spiritual values, cultural harmony, peaceful coexistence"
                },
                {
                    name: "Exploring the Cyber World",
                    date: "09/04/2026",
                    time: "09:00 AM",
                    society: "Web Society",
                    description: "This session focuses on cybersecurity awareness and digital safety, helping students understand responsible use of technology. It supports the development of secure and accountable digital practices, contributing to stronger and safer institutional systems.",
                    capacityBuilding: "Cybersecurity awareness, digital responsibility"
                },
                {
                    name: "Cultural Day",
                    date: "15/04/2026",
                    time: "08:30 AM",
                    society: "Cultural Society",
                    description: "Cultural Day celebrates diversity and encourages students to appreciate different traditions and backgrounds. The event promotes inclusivity, mutual respect, and peaceful coexistence, strengthening community engagement within the university.",
                    capacityBuilding: "Inclusivity, mutual respect, community engagement"
                },
                {
                    name: "دیکھی",
                    date: "20/05/2026",
                    time: "11:00 AM",
                    society: "Debating Society",
                    description: "Organized by the Debating Society, this national awareness and peace dialogue session encourages students to discuss social issues, promote unity, and reflect on peaceful solutions. It builds critical thinking, civic awareness, and a culture of dialogue for stronger and more peaceful institutions.",
                    capacityBuilding: "Civic awareness, peace dialogue, unity"
                }
            ],
            sdg17: [{
                    name: "PCUF Sports Event",
                    date: "3 December 2025",
                    time: "8:30 AM -- 3:15 PM",
                    society: "Sports Society",
                    description: "The PCUF Sports Event is an inter-university competition that brings together students from different institutions to participate in sports and athletic activities. The event promotes teamwork, collaboration, and healthy competition, strengthening partnerships between universities and encouraging shared learning experiences through sportsmanship and mutual respect.",
                    capacityBuilding: "Teamwork, collaboration, mutual respect"
                },
                {
                    name: "Student Week Opening Ceremony",
                    date: "15 April 2026",
                    time: "09:00 AM",
                    society: "Other",
                    description: "The Student Week Opening Ceremony marks the beginning of a university-wide celebration that encourages unity, collaboration, and active student engagement. The event brings together students, faculty, and societies to strengthen institutional partnerships and promote collective participation in academic, cultural, and extracurricular activities, supporting the broader goals of sustainable development through cooperation.",
                    capacityBuilding: "Unity, collaboration, institutional partnerships"
                }
            ]
        };

        // All other JavaScript (sdgContent, openModal, closeModal, etc.) remains EXACTLY as in your original code
        const sdgContent = {
            sdg3: `
        <h2 class="section-title">SDG 3: Good Health and Well-Being</h2>
        <p>Northern University is committed to promoting good health and well-being for all through various initiatives, events, and programs.</p>
        <div class="pre-student-week-header">
          <h4>Student Events Calendar 2025-2026</h4>
          <p>${preStudentWeekEvents.sdg3.length} events promoting health and well-being</p>
        </div>
        ${preStudentWeekEvents.sdg3.map(event => `
          <div class="event-section">
            <h3><i class="fas fa-heartbeat"></i> ${event.name}</h3>
            <div class="event-details">
              <div class="event-detail-item"><strong>Date:</strong> <span>${event.date}</span></div>
              <div class="event-detail-item"><strong>Time:</strong> <span>${event.time}</span></div>
              <div class="event-detail-item"><strong>Society:</strong> <span>${event.society}</span></div>
            </div>
            <p>${event.description}</p>
            <div class="capacity-building"><h5>Capacity Building:</h5><p>${event.capacityBuilding}</p></div>
          </div>
        `).join('')}
      `,
            sdg4: `
        <h2 class="section-title">SDG 4: Quality Education</h2>
        <p>Northern University provides inclusive and equitable quality education and promotes lifelong learning opportunities for all.</p>
        <div class="pre-student-week-header">
          <h4>Student Events Calendar 2025-2026</h4>
          <p>${preStudentWeekEvents.sdg4.length} events promoting quality education</p>
        </div>
        ${preStudentWeekEvents.sdg4.map(event => `
          <div class="event-section">
            <h3><i class="fas fa-graduation-cap"></i> ${event.name}</h3>
            <div class="event-details">
              <div class="event-detail-item"><strong>Date:</strong> <span>${event.date}</span></div>
              <div class="event-detail-item"><strong>Time:</strong> <span>${event.time}</span></div>
              <div class="event-detail-item"><strong>Society:</strong> <span>${event.society}</span></div>
            </div>
            <p>${event.description}</p>
            <div class="capacity-building"><h5>Capacity Building:</h5><p>${event.capacityBuilding}</p></div>
          </div>
        `).join('')}
      `,
            sdg5: `
        <h2 class="section-title">SDG 5: Gender Equality</h2>
        <p>Northern University is committed to achieving gender equality and empowering all women and girls.</p>
        <div class="pre-student-week-header">
          <h4>Student Events Calendar 2025-2026</h4>
          <p>${preStudentWeekEvents.sdg5.length} events promoting gender equality</p>
        </div>
        ${preStudentWeekEvents.sdg5.map(event => `
          <div class="event-section">
            <h3><i class="fas fa-female"></i> ${event.name}</h3>
            <div class="event-details">
              <div class="event-detail-item"><strong>Date:</strong> <span>${event.date}</span></div>
              <div class="event-detail-item"><strong>Time:</strong> <span>${event.time}</span></div>
              <div class="event-detail-item"><strong>Society:</strong> <span>${event.society}</span></div>
            </div>
            <p>${event.description}</p>
            <div class="capacity-building"><h5>Capacity Building:</h5><p>${event.capacityBuilding}</p></div>
          </div>
        `).join('')}
      `,
            sdg8: `
        <h2 class="section-title">SDG 8: Decent Work and Economic Growth</h2>
        <p>Northern University supports decent work, labor rights, and inclusive economic growth through student-focused events and awareness programs.</p>
        <div class="pre-student-week-header">
          <h4>Student Events Calendar 2025-2026</h4>
          <p>${preStudentWeekEvents.sdg8.length} events promoting decent work and economic growth</p>
        </div>
        ${preStudentWeekEvents.sdg8.map(event => `
          <div class="event-section">
            <h3><i class="fas fa-briefcase"></i> ${event.name}</h3>
            <div class="event-details">
              <div class="event-detail-item"><strong>Date:</strong> <span>${event.date}</span></div>
              <div class="event-detail-item"><strong>Time:</strong> <span>${event.time}</span></div>
              <div class="event-detail-item"><strong>Society:</strong> <span>${event.society}</span></div>
            </div>
            <p>${event.description}</p>
            <div class="capacity-building"><h5>Capacity Building:</h5><p>${event.capacityBuilding}</p></div>
          </div>
        `).join('')}
      `,
            sdg9: `
        <h2 class="section-title">SDG 9: Industry, Innovation, and Infrastructure</h2>
        <p>Northern University fosters innovation, promotes inclusive and sustainable industrialization, and builds resilient infrastructure.</p>
        <div class="pre-student-week-header">
          <h4>Student Events Calendar 2025-2026</h4>
          <p>${preStudentWeekEvents.sdg9.length} events driving innovation</p>
        </div>
        ${preStudentWeekEvents.sdg9.map(event => `
          <div class="event-section">
            <h3><i class="fas fa-laptop-code"></i> ${event.name}</h3>
            <div class="event-details">
              <div class="event-detail-item"><strong>Date:</strong> <span>${event.date}</span></div>
              <div class="event-detail-item"><strong>Time:</strong> <span>${event.time}</span></div>
              <div class="event-detail-item"><strong>Society:</strong> <span>${event.society}</span></div>
            </div>
            <p>${event.description}</p>
            <div class="capacity-building"><h5>Capacity Building:</h5><p>${event.capacityBuilding}</p></div>
          </div>
        `).join('')}
      `,
            sdg10: `
        <h2 class="section-title">SDG 10: Reduced Inequalities</h2>
        <p>Northern University works to reduce inequality within and among countries through inclusive policies and programs.</p>
        <div class="pre-student-week-header">
          <h4>Student Events Calendar 2025-2026</h4>
          <p>${preStudentWeekEvents.sdg10.length} event promoting inclusivity</p>
        </div>
        ${preStudentWeekEvents.sdg10.map(event => `
          <div class="event-section">
            <h3><i class="fas fa-hands-helping"></i> ${event.name}</h3>
            <div class="event-details">
              <div class="event-detail-item"><strong>Date:</strong> <span>${event.date}</span></div>
              <div class="event-detail-item"><strong>Time:</strong> <span>${event.time}</span></div>
              <div class="event-detail-item"><strong>Society:</strong> <span>${event.society}</span></div>
            </div>
            <p>${event.description}</p>
            <div class="capacity-building"><h5>Capacity Building:</h5><p>${event.capacityBuilding}</p></div>
          </div>
        `).join('')}
      `,
            sdg11: `
        <h2 class="section-title">SDG 11: Sustainable Cities and Communities</h2>
        <p>Northern University contributes to making cities and human settlements inclusive, safe, resilient, and sustainable.</p>
        <div class="pre-student-week-header">
          <h4>Student Events Calendar 2025-2026</h4>
          <p>${preStudentWeekEvents.sdg11.length} events promoting sustainable communities</p>
        </div>
        ${preStudentWeekEvents.sdg11.map(event => `
          <div class="event-section">
            <h3><i class="fas fa-monument"></i> ${event.name}</h3>
            <div class="event-details">
              <div class="event-detail-item"><strong>Date:</strong> <span>${event.date}</span></div>
              <div class="event-detail-item"><strong>Time:</strong> <span>${event.time}</span></div>
              <div class="event-detail-item"><strong>Society:</strong> <span>${event.society}</span></div>
            </div>
            <p>${event.description}</p>
            <div class="capacity-building"><h5>Capacity Building:</h5><p>${event.capacityBuilding}</p></div>
          </div>
        `).join('')}
      `,
            sdg12: `
        <h2 class="section-title">SDG 12: Responsible Consumption and Production</h2>
        <p>Northern University promotes sustainable consumption and production patterns through education and practical initiatives.</p>
        <div class="pre-student-week-header">
          <h4>Student Events Calendar 2025-2026</h4>
          <p>${preStudentWeekEvents.sdg12.length} events promoting responsible consumption</p>
        </div>
        ${preStudentWeekEvents.sdg12.map(event => `
          <div class="event-section">
            <h3><i class="fas fa-recycle"></i> ${event.name}</h3>
            <div class="event-details">
              <div class="event-detail-item"><strong>Date:</strong> <span>${event.date}</span></div>
              <div class="event-detail-item"><strong>Time:</strong> <span>${event.time}</span></div>
              <div class="event-detail-item"><strong>Society:</strong> <span>${event.society}</span></div>
            </div>
            <p>${event.description}</p>
            <div class="capacity-building"><h5>Capacity Building:</h5><p>${event.capacityBuilding}</p></div>
          </div>
        `).join('')}
      `,
            sdg13: `
        <h2 class="section-title">SDG 13: Climate Action</h2>
        <p>Northern University takes urgent action to combat climate change and its impacts through education, research, and campus initiatives.</p>
        <div class="pre-student-week-header">
          <h4>Student Events Calendar 2025-2026</h4>
          <p>${preStudentWeekEvents.sdg13.length} events promoting climate action</p>
        </div>
        ${preStudentWeekEvents.sdg13.map(event => `
          <div class="event-section">
            <h3><i class="fas fa-globe-americas"></i> ${event.name}</h3>
            <div class="event-details">
              <div class="event-detail-item"><strong>Date:</strong> <span>${event.date}</span></div>
              <div class="event-detail-item"><strong>Time:</strong> <span>${event.time}</span></div>
              <div class="event-detail-item"><strong>Society:</strong> <span>${event.society}</span></div>
            </div>
            <p>${event.description}</p>
            <div class="capacity-building"><h5>Capacity Building:</h5><p>${event.capacityBuilding}</p></div>
          </div>
        `).join('')}
      `,
            sdg15: `
        <h2 class="section-title">SDG 15: Life on Land</h2>
        <p>Northern University promotes the protection, restoration, and sustainable management of land-based ecosystems through campus environmental activities.</p>
        <div class="pre-student-week-header">
          <h4>Student Events Calendar 2025-2026</h4>
          <p>${preStudentWeekEvents.sdg15.length} event promoting life on land</p>
        </div>
        ${preStudentWeekEvents.sdg15.map(event => `
          <div class="event-section">
            <h3><i class="fas fa-tree"></i> ${event.name}</h3>
            <div class="event-details">
              <div class="event-detail-item"><strong>Date:</strong> <span>${event.date}</span></div>
              <div class="event-detail-item"><strong>Time:</strong> <span>${event.time}</span></div>
              <div class="event-detail-item"><strong>Society:</strong> <span>${event.society}</span></div>
            </div>
            <p>${event.description}</p>
            <div class="capacity-building"><h5>Capacity Building:</h5><p>${event.capacityBuilding}</p></div>
          </div>
        `).join('')}
      `,
            sdg16: `
        <h2 class="section-title">SDG 16: Peace, Justice, and Strong Institutions</h2>
        <p>Northern University promotes peaceful and inclusive societies, provides access to justice, and builds effective, accountable institutions.</p>
        <div class="pre-student-week-header">
          <h4>Student Events Calendar 2025-2026</h4>
          <p>${preStudentWeekEvents.sdg16.length} events promoting peace and justice</p>
        </div>
        ${preStudentWeekEvents.sdg16.map(event => `
          <div class="event-section">
            <h3><i class="fas fa-peace"></i> ${event.name}</h3>
            <div class="event-details">
              <div class="event-detail-item"><strong>Date:</strong> <span>${event.date}</span></div>
              <div class="event-detail-item"><strong>Time:</strong> <span>${event.time}</span></div>
              <div class="event-detail-item"><strong>Society:</strong> <span>${event.society}</span></div>
            </div>
            <p>${event.description}</p>
            <div class="capacity-building"><h5>Capacity Building:</h5><p>${event.capacityBuilding}</p></div>
          </div>
        `).join('')}
      `,
            sdg17: `
        <h2 class="section-title">SDG 17: Partnership for the Goals</h2>
        <p>Northern University strengthens the means of implementation and revitalizes global partnerships for sustainable development.</p>
        <div class="pre-student-week-header">
          <h4>Student Events Calendar 2025-2026</h4>
          <p>${preStudentWeekEvents.sdg17.length} events promoting partnerships</p>
        </div>
        ${preStudentWeekEvents.sdg17.map(event => `
          <div class="event-section">
            <h3><i class="fas fa-handshake"></i> ${event.name}</h3>
            <div class="event-details">
              <div class="event-detail-item"><strong>Date:</strong> <span>${event.date}</span></div>
              <div class="event-detail-item"><strong>Time:</strong> <span>${event.time}</span></div>
              <div class="event-detail-item"><strong>Society:</strong> <span>${event.society}</span></div>
            </div>
            <p>${event.description}</p>
            <div class="capacity-building"><h5>Capacity Building:</h5><p>${event.capacityBuilding}</p></div>
          </div>
        `).join('')}
      `,
            sdg1: `<h2 class="section-title">SDG 1: No Poverty</h2><p>Northern University initiatives to end poverty in all its forms everywhere. Content coming soon...</p>`,
            sdg2: `<h2 class="section-title">SDG 2: Zero Hunger</h2><p>Northern University initiatives to end hunger, achieve food security and improved nutrition. Content coming soon...</p>`,
            sdg6: `<h2 class="section-title">SDG 6: Clean Water and Sanitation</h2><p>Northern University initiatives to ensure availability and sustainable management of water and sanitation. Content coming soon...</p>`,
            sdg7: `<h2 class="section-title">SDG 7: Affordable and Clean Energy</h2><p>Northern University initiatives to ensure access to affordable, reliable, sustainable and modern energy. Content coming soon...</p>`,
            sdg14: `<h2 class="section-title">SDG 14: Life Below Water</h2><p>Northern University initiatives to conserve and sustainably use the oceans, seas and marine resources. Content coming soon...</p>`
        };

        function openModal(sdgId) {
            const modal = document.getElementById('sdgModal');
            const modalBody = document.getElementById('modalBody');
            modalBody.innerHTML = sdgContent[sdgId] || '<div class="event-section"><h3>Content Coming Soon</h3><p>This SDG section is under development.</p></div>';
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            const modal = document.getElementById('sdgModal');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('sdgModal');
            if (event.target == modal) {
                closeModal();
            }
        }

        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animation = 'fadeInUp 0.6s ease forwards';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.sdg-card, .gallery-item').forEach(el => {
            observer.observe(el);
        });
    </script>

</body>

</html>