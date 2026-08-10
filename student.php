<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="UTF-8">
    <meta name="language" content="English">
    <meta name="description"
        content="Explore Northern University's Student Affairs Office supporting student development, well-being, and success.">
    <meta name="keywords"
        content="Student Affairs, University Support Services, Student Development, Campus Life, NU Student Services">
    <title>Student Affairs Office | Northern University</title>

    <meta property="og:site_name" content="Northern University">
    <meta property="og:title" content="Student Affairs Office | Northern University">
    <meta property="og:description"
        content="Supporting student development and well-being through comprehensive services at NU.">
    <meta property="og:image" content="https://www.northern.edu.pk/assets/img/all-img/logo.webp">
    <!-- <meta property="og:url" content="https://www.northern.edu.pk/student-affairs"> -->
    <meta property="og:type" content="website">

    <link rel=icon href="assets/img/about/Whitelogo.webp" sizes="30x30" type="image/png">
    <link rel=apple-touch-icon href="assets/img/all-img/logo.webp" />

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="assets/css/inpage-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- Societies Page CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

    <style>
        .event-description-list {
            list-style-type: decimal;
            padding-left: 1.5rem;
        }

        .event-description-list li {
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px dashed #eee;
        }

        .event-description-list li:last-child {
            margin-bottom: 0;
            border-bottom: none;
        }

        .event-description-list strong {
            display: block;
            color: #3e4095;
            font-size: 1.1rem;
            margin-bottom: 0.3rem;
        }

        .event-description-list p {
            margin: 0;
            color: #555;
            line-height: 1.6;
            font-size: 0.95rem;
        }

        .cp-section {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #3e4095;
            text-align: center;
        }

        .cp-name {
            font-size: 18px;
            color: #3e4095;
            font-weight: 600;
            padding: 10px 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
            display: inline-block;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .cp-name strong {
            color: #2c2f80;
        }

        .cp-section {
            margin-top: 30px;
            padding: 20px;
            background: linear-gradient(135deg, #f8f9ff 0%, #f0f2ff 100%);
            border-radius: 12px;
            border-left: 4px solid #3e4095;
            text-align: center;
        }

        .cp-name {
            font-size: 20px;
            color: #3e4095;
            font-weight: 700;
            padding: 12px 25px;
            background-color: white;
            border-radius: 10px;
            display: inline-block;
            box-shadow: 0 4px 8px rgba(62, 64, 149, 0.2);
            border: 2px solid #3e4095;
        }

        .cp-name strong {
            color: #2c2f80;
            margin-right: 10px;
        }


        element.style {
            color: black;
        }

        body {
            background-color: white !important;
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: #2c3e50;
        }

        .list-group-item.active {
            border-color: transparent;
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
            bottom: 20px;
            border-radius: 50%;
            padding: 10px;
            z-index: 1000;
            transition: transform 0.3s ease, background-color 0.3s ease;
            animation: float 3s ease-in-out infinite;
        }

        .whatsapp-icon img {
            width: 60px;
            height: auto;
            transition: transform 0.3s ease;
        }

        .whatsapp-icon:hover {
            transform: scale(1.2);
        }

        .whatsapp-icon:hover img {
            transform: scale(1.2);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #ccc;
            margin: 0 auto;
            text-align: center;
        }

        thead {
            background-color: #3e4095;
            color: white;
        }

        th,
        td {
            padding: 8px;
            border: 1px solid #ccc;
            width: 50px !important;
        }

        /* Responsive table */
        .table-container {
            overflow-x: auto;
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

            #basr-img-cont {
                margin-bottom: 20px !important;
            }

            .content {
                padding: 20px !important;
                background: #fff !important;
                border-radius: 8px !important;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1) !important;
                color: black !important;
                margin-top: 25px !important;
                width: 100% !important;
                margin-left: 0 !important;
            }

            .main-head {
                font-size: 30px !important;
            }
        }

        @media (max-width: 600px) {

            th,
            td {
                padding: 5px !important;
                font-size: 14px !important;
            }
        }

        .info-table li.active {
            background-color: #3e4095;
            color: white;
            border: none;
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

        @media (max-width: 768px) {
            .image-container {
                position: relative;
                width: 100%;
                padding-bottom: 56.25%;
                overflow: hidden;
                margin-bottom: -30px !important;
            }

            .image-container img {
                position: absolute;
                top: 50%;
                left: 50%;
                width: 100%;
                height: auto;
                transform: translate(-50%, -50%);
                object-fit: contain;
            }

            .apply-now-btn {
                font-size: 16px !important;
                padding: 25px 40px !important;
                margin-right: 105px !important;
                margin-top: 50px !important;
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

            .apply-now-btn {
                font-size: 16px !important;
                padding: 25px 40px !important;
                margin-right: 105px !important;
                margin-top: 30px !important;
            }

            .main-head {
                font-size: 22px !important;
            }

            .content {
                padding: 20px !important;
                background: #fff !important;
                border-radius: 8px !important;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1) !important;
                color: black !important;
                margin-top: 25px !important;
                width: 100% !important;
                margin-left: 0 !important;
            }
        }

        #carreer {
            list-style-type: disc !important;
            color: #333333 !important;
        }

        .content {
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            color: black;
            margin-top: 25px;
            width: 100%;
            margin-left: 0px;
        }

        .info-table ul {
            list-style: none;
            padding: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-around;
        }

        .info-table li {
            border-bottom: 2px solid #3e4095 !important;
            padding-bottom: 10px;
            padding-top: 10px;
            cursor: pointer;
            text-align: left;
            margin-bottom: 10px;
            color: black;
        }

        .info-table li:hover {
            background-color: #f1f1f1;
        }

        .image-container img {
            width: 100%;
            height: auto;
        }

        .hidden {
            display: none;
        }

        h2 {
            text-align: center;
            color: #ffff;
            margin-top: 5px;
        }

        p {
            color: black;
            margin-top: 5px;
            text-align: justify;
        }

        .fixed-navbar {
            border-bottom: 2px solid #3e4095;
            margin-top: -30px;
            position: fixed;
            top: 0;
            left: 0;
            background-color: white;
            width: 109%;
            padding: 10px 20px;
            z-index: 1000;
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
            border-top: 6px solid #3e4095;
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

        /* Societies Section Styles - Integrated from societies page */
        :root {
            --primary-color: #3e4095;
            --primary-dark: #2d2f6b;
            --primary-light: #5558b8;
            --secondary-color: #00c853;
            --text-dark: #2c3e50;
            --text-light: #6c757d;
            --bg-light: #f8f9fa;
            --white: #ffffff;
            --shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 15px 50px rgba(0, 0, 0, 0.15);
            --gradient: linear-gradient(135deg, #3e4095 0%, #5558b8 100%);
        }

        /* Society Cards Grid */
        .societies-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .society-card {
            background: var(--white);
            border-radius: 20px;
            overflow: hidden;
            /* box-shadow: var(--shadow); */
            transition: all 0.4s ease;
            cursor: pointer;
            position: relative;
            padding: 20px;
        }

        .society-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--gradient);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .society-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }

        .society-card:hover::before {
            transform: scaleX(1);
        }

        .society-card-icon {
            height: 120px;
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: var(--white);
            position: relative;
            overflow: hidden;
        }

        .society-card-icon::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: rgba(255, 255, 255, 0.1);
            transform: rotate(45deg);
            transition: all 0.5s ease;
        }

        .society-card:hover .society-card-icon::after {
            right: -100%;
        }

        .society-card-content {
            padding: 30px;
        }

        .society-card-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 15px;
            font-family: 'Playfair Display', serif;
        }

        .society-card-description {
            color: var(--text-light);
            font-size: 0.95rem;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .society-card-link {
            color: var(--primary-color);
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: gap 0.3s ease;
        }

        .society-card-link:hover {
            gap: 15px;
        }

        /* Content Modal */
        .content-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 1000;
            overflow-y: auto;
            animation: fadeIn 0.3s ease;
        }

        .content-modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .modal-content {
            background: var(--white);
            border-radius: 20px;
            max-width: 1200px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            animation: slideUp 0.4s ease;
        }

        .modal-header {
            position: sticky;
            top: 0;
            background: var(--gradient);
            color: var(--white);
            padding: 30px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 10;
        }

        .modal-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            margin: 0;
        }

        .modal-close {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: var(--white);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-size: 1.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-close:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: rotate(90deg);
        }

        .modal-body {
            padding: 50px 40px;
        }

        .modal-image-container {
            margin-bottom: 40px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .modal-image-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .modal-image {
            width: 100%;
            height: auto;
            display: block;
            transition: transform 0.3s ease;
        }

        .modal-image:hover {
            transform: scale(1.05);
        }

        .modal-section {
            margin-bottom: 40px;
        }

        .modelsection li .active {
            color: white !important;
        }

        .modal-section-title {
            font-size: 1.8rem;
            color: var(--primary-color);
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 3px solid var(--primary-color);
        }

        .modal-text {
            font-size: 1rem;
            line-height: 1.8;
            color: var(--text-dark);
            text-align: justify;
            margin-bottom: 20px;
        }

        .modal-list {
            list-style: none;
            padding-left: 0;
        }

        .modal-list li {
            padding: 12px 0 12px 35px;
            position: relative;
            line-height: 1.7;
            color: black;
        }

        .modal-list li::before {
            content: '\f00c';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            left: 0;
            color: var(--secondary-color);
            font-size: 1.1rem;
        }

        .modal-table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
            box-shadow: var(--shadow);
            border-radius: 10px;
            overflow: hidden;
        }

        .modal-table thead {
            background: var(--gradient);
            color: var(--white);
        }

        .modal-table th,
        .modal-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        .modal-table tbody tr:hover {
            background: var(--bg-light);
        }

        .highlight-box {
            background: linear-gradient(135deg, rgba(62, 64, 149, 0.05) 0%, rgba(85, 88, 184, 0.05) 100%);
            border-left: 4px solid var(--primary-color);
            padding: 25px;
            border-radius: 10px;
            margin: 25px 0;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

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

        /* Responsive Design for Societies */
        @media (max-width: 1024px) {
            .societies-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 25px;
            }
        }

        @media (max-width: 768px) {
            .modal-header {
                padding: 20px;
            }

            .modal-title {
                font-size: 1.5rem;
            }

            .modal-body {
                padding: 30px 20px;
            }

            .modal-section-title {
                font-size: 1.5rem;
            }

            .societies-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }

        @media (max-width: 480px) {
            .society-card-content {
                padding: 20px;
            }

            .modal-table {
                font-size: 0.85rem;
            }

            .modal-table th,
            .modal-table td {
                padding: 10px;
            }
        }

        /* Students Week Table */
        .event-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .event-table th {
            background: #3e4095;
            color: white;
            padding: 12px;
            text-align: left;
        }

        .event-table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        .event-table tr:hover {
            background: #f5f5f5;
        }

        /* Rules List */
        .rules-list {
            list-style-type: none;
            padding: 0;
        }

        .rules-list li {
            padding: 10px 0 10px 30px;
            position: relative;
            margin-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .rules-list li:before {
            content: "✓";
            color: #3e4095;
            position: absolute;
            left: 0;
            font-weight: bold;
        }

        /* Fade-in animation for societies */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Section header for societies */
        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--gradient);
            border-radius: 2px;
        }

        .section-subtitle {
            font-size: 1.1rem;
            color: var(--text-light);
            max-width: 700px;
            margin: 20px auto 0;
        }

        /* Scroll Animations */
        .observer-options {
            threshold: 0.1;
            root-margin: '0px 0px -50px 0px';
        }

        /* WhatsApp Float Button */
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            background: #25D366;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 5px 20px rgba(37, 211, 102, 0.4);
            z-index: 999;
            transition: all 0.3s ease;
            animation: pulse 2s infinite;
        }

        .whatsapp-float:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 30px rgba(37, 211, 102, 0.6);
        }

        .whatsapp-float i {
            color: var(--white);
            font-size: 2rem;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        ul {
            color: black;
        }

        /* Team Profile Styles */
        .team-profile {
            background: linear-gradient(135deg, rgba(62, 64, 149, 0.05) 0%, rgba(85, 88, 184, 0.05) 100%);
            border-radius: 15px;
            padding: 30px;
            margin: 30px 0;
            border-left: 5px solid #3e4095;
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 30px;
            margin-bottom: 30px;
        }

        .profile-image {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid white;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .profile-info h3 {
            color: #3e4095;
            margin-bottom: 10px;
            font-size: 1.8rem;
        }

        .profile-info .designation {
            color: #666;
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        .profile-info .email {
            color: #3e4095;
            font-weight: 500;
        }

        .profile-intro {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .profile-intro h4 {
            color: #3e4095;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }

        /* Contact Information Styles */
        .contact-info-box {
            background: linear-gradient(135deg, #3e4095 0%, #5558b8 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .contact-info-box h3 {
            color: white;
            margin-bottom: 20px;
            font-size: 1.5rem;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .contact-item i {
            font-size: 1.2rem;
            width: 30px;
            height: 30px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .contact-details {
            font-size: 1rem;
            line-height: 1.6;
        }

        .location-map {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-top: 20px;
        }

        .location-map h4 {
            color: #3e4095;
            margin-bottom: 15px;
        }

        .location-address {
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        /* Students Week Schedule Styles */
        .schedule-section {
            margin: 40px 0;
            padding: 30px;
            background: linear-gradient(135deg, rgba(62, 64, 149, 0.05) 0%, rgba(85, 88, 184, 0.05) 100%);
            border-radius: 15px;
            border-left: 5px solid #3e4095;
        }

        .schedule-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .schedule-title {
            color: #3e4095;
            font-size: 2.2rem;
            margin-bottom: 10px;
            font-family: 'Playfair Display', serif;
        }

        .schedule-subtitle {
            color: #666;
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        .day-schedule {
            margin-bottom: 40px;
            padding: 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .day-title {
            color: #3e4095;
            font-size: 1.6rem;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
            font-weight: 600;
        }

        .society-events {
            margin-bottom: 20px;
        }

        .society-name {
            color: #2c2f80;
            font-size: 1.3rem;
            margin-bottom: 15px;
            font-weight: 600;
            background: #f8f9fa;
            padding: 10px 15px;
            border-radius: 8px;
            border-left: 4px solid #3e4095;
        }

        .event-list {
            list-style: none;
            padding-left: 20px;
        }

        .event-item {
            padding: 8px 0;
            color: #333;
            line-height: 1.6;
            position: relative;
        }

        .event-item::before {
            content: "•";
            color: #3e4095;
            font-weight: bold;
            position: absolute;
            left: -15px;
        }

        .event-time {
            background: #eef2ff;
            color: #3e4095;
            padding: 3px 8px;
            border-radius: 4px;
            font-weight: 500;
            margin-right: 10px;
            font-size: 0.9rem;
        }

        .event-location {
            background: #f0f8ff;
            color: #0066cc;
            padding: 3px 8px;
            border-radius: 4px;
            font-weight: 500;
            margin-left: 10px;
            font-size: 0.9rem;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .profile-header {
                flex-direction: column;
                text-align: center;
                gap: 20px;
            }

            .profile-image {
                width: 120px;
                height: 120px;
            }

            .contact-info-box {
                padding: 20px;
            }

            .schedule-section {
                padding: 20px;
            }

            .day-schedule {
                padding: 20px;
            }

            .schedule-title {
                font-size: 1.8rem;
            }

            .day-title {
                font-size: 1.4rem;
            }

            .society-name {
                font-size: 1.2rem;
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

    <div class="section best-deal mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 offset-lg-1">
                    <div class="section-heading maain-heading">
                        <h1 class="main-head blue fs-1">Student Affairs Office</h1>
                    </div>
                </div>
            </div>


            <div class="tab-pane fade show active" role="tabpanel">
                <div class="row" id="basr-row">
                    <div class="col-lg-7 mt-1">
                        <div class="image-container" id="basr-img-cont">
                            <img src="assets1/images/students.webp"
                                alt="Student Affairs at Northern University - Supporting student development and well-being">
                        </div>
                    </div>

                    <div class="col-lg-4 mt-4">
                        <div class="card cards">
                            <div class="card-body cards-body">
                                <div class="info-table">
                                    <ul>
                                        <li class="list-group-item" data-target="intro">Introduction</li>
                                        <li class="list-group-item" data-target="mission-vision">Mission & Vision</li>
                                        <li class="list-group-item" data-target="societies">Societies</li>
                                        <li class="list-group-item" data-target="students-week">Students Week</li>
                                        <li class="list-group-item" data-target="societies-rules">Societies Rules</li>
                                        <li class="list-group-item" data-target="team">Our Team</li>
                                        <!-- <li class="list-group-item" data-target="contact">Contact Us</li> -->
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container">
                <!-- Introduction Content -->
                <div id="intro-content" class="container">
                    <div id="intro" class="content col-lg-11">
                        <h2 class="blue main-head">Introduction</h2>
                        <p class="desc">
                            The Student Affairs Office at Northern University is dedicated to enhancing student development,
                            well-being, and success through comprehensive support services and enriching campus experiences.
                            Our office serves as a central hub for student support, providing guidance, resources, and programs
                            that complement academic learning and foster personal growth. We are committed to creating a vibrant
                            campus community where every student can thrive academically, socially, and personally.
                        </p>
                    </div>
                </div>

                <!-- Mission & Vision Content -->
                <div id="mission-vision-content" class="container-fluid hidden">
                    <div id="mission-vision" class="content col-lg-11">
                        <div class="row">
                            <div class="col-sm-12 text-start">
                                <h2 class="blue main-head">
                                    Mission & Vision
                                </h2><br>

                                <h3 class="blue">Mission</h3>
                                <p class="desc">
                                    The mission of the Student Affairs Office is to:
                                </p>
                                <ol id="carreer">
                                    <li>
                                        <p class="desc">Provide comprehensive support services that address the holistic development of students</p>
                                    </li>
                                    <li>
                                        <p class="desc">Foster an inclusive campus environment that promotes student engagement and success</p>
                                    </li>
                                    <li>
                                        <p class="desc">Deliver high-quality counseling, health services, and accommodation support</p>
                                    </li>
                                    <li>
                                        <p class="desc">Empower students to become responsible citizens and future leaders</p>
                                    </li>
                                    <li>
                                        <p class="desc">Create meaningful co-curricular experiences that complement academic learning</p>
                                    </li>
                                </ol>

                                <h3 class="blue mt-4">Vision</h3>
                                <p class="desc">
                                    To be recognized as a leading office of student affairs that sets the standard for excellence in
                                    student support services and campus life experiences. We envision a transformative university
                                    experience where every student discovers their potential, develops their talents, and achieves
                                    their aspirations, becoming globally-minded citizens who contribute positively to society.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Societies Content -->
                <div id="societies-content" class="container hidden">
                    <div id="societies" class="content col-lg-11">
                        <div class="section-header fade-in">
                            <h2 class="section-title">Our Vibrant Societies</h2>
                            <p class="section-subtitle">Join a community of passionate students dedicated to excellence, creativity, and making a positive impact on campus and beyond.</p>
                        </div>

                        <div class="societies-grid">
                            <!-- Adventure Society -->
                            <div class="society-card fade-in">
                                <div class="society-card-icon">
                                    <i class="fas fa-mountain"></i>
                                </div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">Adventure Society</h3>
                                    <p class="society-card-description">Encouraging outdoor activities, exploration, and adventure through hiking, trekking, and exciting expeditions.</p>
                                    <a href="javascript:void(0)" class="society-card-link" onclick="openModal('adventureModal'); event.stopPropagation();">Learn More <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>

                            <!-- AI Society -->
                            <div class="society-card fade-in">
                                <div class="society-card-icon">
                                    <i class="fas fa-robot"></i>
                                </div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">AI Society</h3>
                                    <p class="society-card-description">Exploring artificial intelligence, machine learning, and cutting-edge technologies through research projects and innovation labs.</p>
                                    <a href="javascript:void(0)" class="society-card-link" onclick="openModal('aiModal'); event.stopPropagation();">Learn More <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>

                            <!-- Cultural Society -->
                            <div class="society-card fade-in">
                                <div class="society-card-icon">
                                    <i class="fas fa-globe"></i>
                                </div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">Cultural Society</h3>
                                    <p class="society-card-description">Celebrating diversity, heritage, and artistic expression through cultural activities and events.</p>
                                    <a href="javascript:void(0)" class="society-card-link" onclick="openModal('culturalModal'); event.stopPropagation();">Learn More <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>

                            <!-- Debating Society -->
                            <div class="society-card fade-in">
                                <div class="society-card-icon">
                                    <i class="fas fa-comments"></i>
                                </div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">Debating Society</h3>
                                    <p class="society-card-description">Enhancing public speaking, critical thinking, and argumentation skills through competitive debates.</p>
                                    <a href="javascript:void(0)" class="society-card-link" onclick="openModal('debateModal'); event.stopPropagation();">Learn More <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>

                            <!-- Drama Society -->
                            <div class="society-card fade-in">
                                <div class="society-card-icon">
                                    <i class="fas fa-theater-masks"></i>
                                </div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">Drama Society</h3>
                                    <p class="society-card-description">Encouraging artistic creativity, self-expression, and dramatic performances for passionate actors and storytellers.</p>
                                    <a href="javascript:void(0)" class="society-card-link" onclick="openModal('dramaModal'); event.stopPropagation();">Learn More <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>

                            <!-- Environmental & Health Society -->
                            <div class="society-card fade-in">
                                <div class="society-card-icon">
                                    <i class="fas fa-leaf"></i>
                                </div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">Environmental & Health Society</h3>
                                    <p class="society-card-description">Promoting environmental sustainability and health awareness through initiatives and campaigns.</p>
                                    <a href="javascript:void(0)" class="society-card-link" onclick="openModal('environmentModal'); event.stopPropagation();">Learn More <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                            <!-- Education Society -->
                            <div class="society-card fade-in">
                                <div class="society-card-icon">
                                    <i class="fas fa-graduation-cap"></i>
                                </div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">Education Society</h3>
                                    <p class="society-card-description">Fostering academic excellence, leadership skills, and personal development through educational programs, seminars, and workshops.</p>
                                    <a href="javascript:void(0)" class="society-card-link" onclick="openModal('educationalModal'); event.stopPropagation();">Learn More <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>

                            <!-- Education society -->
                            <div id="educationalModal" class="content-modal">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h2 class="modal-title">Education Society</h2>
                                        <button class="modal-close" onclick="closeModal('educationalModal')">&times;</button>
                                    </div>
                                    <div class="modal-body">

                                        <div class="modal-image-container">
                                            <img src="assets/img/all-img/educationsociety.webp" alt="Environmental Society" class="modal-image">
                                        </div>
                                        <!--<div class="modal-image-container">-->
                                        <!-- <img src="assets/img/all-img/ES.webp" alt="Educational Society" class="modal-image"> -->
                                        <!--</div>-->

                                        <div class="modal-section">
                                            <h3 class="modal-section-title">Introduction</h3>
                                            <p class="modal-text">The Education Society is a dynamic student platform dedicated to promoting academic
                                                excellence, leadership, and personal development. We organize seminars, workshops,
                                                competitions, and educational events to enhance students’ skills beyond the classroom.</p>
                                        </div>

                                        <div class="modal-section">
                                            <h3 class="modal-section-title">Vision</h3>
                                            <div class="highlight-box">
                                                <p class="modal-text">To become a leading student platform that inspires academic excellence, nurtures leadership
                                                    qualities, and empowers students to achieve their full potential while making a positive impact
                                                    on society.</p>
                                            </div>
                                        </div>

                                        <div class="modal-section">
                                            <h3 class="modal-section-title">Mission</h3>
                                            <p class="modal-text">To organize quality educational programs, workshops, and events that enhance students’
                                                academic growth, leadership abilities, and personal development beyond the classroom.</p>
                                        </div>

                                        <!-- New Recent Events Section -->
                                        <div class="modal-section">
                                            <h3 class="modal-section-title">Recent Events</h3>
                                            <div class="events-highlight">
                                                <div class="main-event">
                                                    <h4><i class="fas fa-graduation-cap"></i> Importance of Co-Curricular Activities</h4>
                                                    <p>An engaging session on “Importance of Co-Curricular Activities” was held at Northern University Nowshera , emphasizing the role of extracurricular involvement in building confidence, creativity, and a well-rounded personality among students.</p>
                                                </div>


                                            </div>
                                        </div>
                                        <div class="modal-section">
                                            <h3 class="modal-section-title">Message from the Chairperson</h3>
                                            <div class="highlight-box">
                                                <p class="modal-text">As Chairperson of the Educational Society, I am honored to lead a platform that promotes learning, creativity, and academic excellence among students. Our society is committed to providing opportunities where students can exchange ideas, expand their knowledge, and develop important leadership and communication skills. Through seminars, workshops, discussions, and various academic activities, we aim to inspire critical thinking, innovation, and a passion for lifelong learning.

                                                    We believe that education extends beyond the classroom and plays a vital role in shaping confident, responsible, and capable individuals. I encourage all students to actively participate in our initiatives, share their ideas, and make the most of the opportunities provided by the society. Together, we can build a vibrant, supportive, and inspiring learning community within our university.</p>
                                                <p class="modal-text"><strong>–Dr. Sajid Rehman</strong></p>
                                            </div>
                                        </div>
                                        <div class="modal-section">
                                            <h3 class="modal-section-title">Executive Body</h3>
                                            <ol class="modal-list">
                                                <li><strong>Society CP:</strong> Dr. Sajid Rehman</li>
                                                <li><strong>Mentors:</strong> Prof. Dr. Rabia Tabassum,Dr. Noor Muhammad </li>
                                                <li><strong>President:</strong> Dr. Shumaila Malik</li>
                                                <li><strong>Co-President:</strong>Asma Batool</li>
                                                <li><strong>General Secretary:</strong> Ehsan Ellahi</li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Mathematical Society -->
                            <div class="society-card fade-in">
                                <div class="society-card-icon">
                                    <i class="fas fa-square-root-alt"></i>
                                </div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">Mathematical Society</h3>
                                    <p class="society-card-description">Fostering appreciation for mathematics through seminars, workshops, and exploring real-world applications.</p>
                                    <a href="javascript:void(0)" class="society-card-link" onclick="openModal('mathModal'); event.stopPropagation();">Learn More <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>

                            <!-- Programming & Database Society -->
                            <div class="society-card fade-in">
                                <div class="society-card-icon">
                                    <i class="fas fa-code"></i>
                                </div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">Programming & Database Society</h3>
                                    <p class="society-card-description">Fostering excellence in programming, coding practices, and database management through workshops and collaborative projects.</p>
                                    <a href="javascript:void(0)" class="society-card-link" onclick="openModal('programModal'); event.stopPropagation();">Learn More <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                            <!-- religious Society -->
                            <div class="society-card fade-in">
                                <div class="society-card-icon">
                                    <i class="fas fa-mosque"></i>
                                </div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">Religious Society</h3>
                                    <p class="society-card-description">Promoting Islamic values, spiritual growth, and ethical awareness among students through Quran study circles, religious lectures, and meaningful campus events.</p>
                                    <a href="javascript:void(0)" class="society-card-link" onclick="openModal('religiousModal'); event.stopPropagation();">Learn More <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                            <!-- Research Society -->
                            <div class="society-card fade-in">
                                <div class="society-card-icon">
                                    <i class="fas fa-microscope"></i>
                                </div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">Research Society</h3>
                                    <p class="society-card-description">Encouraging research activities, critical thinking, and academic excellence among students through workshops, seminars, and collaborative projects.</p>
                                    <a href="javascript:void(0)" class="society-card-link" onclick="openModal('researchModal'); event.stopPropagation();">Learn More <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                            <!-- Student Welfare Society -->
                            <div class="society-card fade-in">
                                <div class="society-card-icon">
                                    <i class="fas fa-hands-helping"></i>
                                </div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">Student Welfare Society</h3>
                                    <p class="society-card-description">Supporting student well-being, mental health, and academic success through peer support programs and campus initiatives.</p>
                                    <a href="javascript:void(0)" class="society-card-link" onclick="openModal('welfareModal'); event.stopPropagation();">Learn More <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>

                            <!-- Web Society -->
                            <div class="society-card fade-in">
                                <div class="society-card-icon">
                                    <i class="fas fa-laptop-code"></i>
                                </div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">Web Society</h3>
                                    <p class="society-card-description">Fostering expertise in web development, UI/UX design, and modern web technologies through hands-on projects.</p>
                                    <a href="javascript:void(0)" class="society-card-link" onclick="openModal('webModal'); event.stopPropagation();">Learn More <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>

                            <!-- Women Empowerment Society -->
                            <div class="society-card fade-in">
                                <div class="society-card-icon">
                                    <i class="fas fa-venus"></i>
                                </div>
                                <div class="society-card-content">
                                    <h3 class="society-card-title">Women Empowerment Society</h3>
                                    <p class="society-card-description">Creating an inclusive environment fostering gender equality and empowering women to realize their full potential.</p>
                                    <a href="javascript:void(0)" class="society-card-link" onclick="openModal('womenModal'); event.stopPropagation();">Learn More <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <style>
                    /* Fix for Learn More links */
                    .society-card-link {
                        color: #3e4095;
                        font-weight: 600;
                        text-decoration: none;
                        display: inline-flex;
                        align-items: center;
                        gap: 8px;
                        transition: gap 0.3s ease;
                        margin-top: auto;
                        padding: 10px 0;
                        cursor: pointer;
                        pointer-events: auto !important;
                        z-index: 10;
                        position: relative;
                    }

                    .society-card-link:hover {
                        gap: 15px;
                        color: #2d2f6b;
                    }

                    /* Make sure the whole card doesn't have pointer-events on the link */
                    .society-card {
                        position: relative;
                        cursor: pointer;
                    }

                    .society-card-content *:not(.society-card-link) {
                        pointer-events: none;
                    }

                    .society-card-link * {
                        pointer-events: auto;
                    }

                    /* Remove onclick from card div since we have it on the link */
                    .society-card {
                        cursor: default;
                    }

                    /* Add hover effect for the card */
                    .society-card:hover {
                        transform: translateY(-10px);
                        box-shadow: var(--shadow-hover);
                    }

                    .society-card:hover::before {
                        transform: scaleX(1);
                    }
                </style>

                <script>
                    // Make sure the openModal function exists
                    function openModal(modalId) {
                        const modal = document.getElementById(modalId);
                        if (modal) {
                            modal.classList.add('active');
                            document.body.style.overflow = 'hidden';
                        }
                    }

                    function closeModal(modalId) {
                        const modal = document.getElementById(modalId);
                        if (modal) {
                            modal.classList.remove('active');
                            document.body.style.overflow = 'auto';
                        }
                    }

                    // Add card click functionality back
                    document.addEventListener('DOMContentLoaded', function() {
                        const cards = document.querySelectorAll('.society-card');
                        cards.forEach(card => {
                            card.addEventListener('click', function(e) {
                                // Don't trigger if clicking on Learn More link
                                if (e.target.closest('.society-card-link')) {
                                    return;
                                }

                                // Get the modal ID from the link inside this card
                                const link = this.querySelector('.society-card-link');
                                if (link && link.onclick) {
                                    // Extract modal ID from onclick attribute
                                    const onclickAttr = link.getAttribute('onclick');
                                    const match = onclickAttr.match(/openModal\('([^']+)'\)/);
                                    if (match && match[1]) {
                                        openModal(match[1]);
                                    }
                                }
                            });
                        });
                    });
                </script>

                <!-- Content Modals -->
                <div id="adventureModal" class="content-modal">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title">Adventure Society</h2>
                            <button class="modal-close" onclick="closeModal('adventureModal')">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="modal-image-container">
                                <img src="assets/img/adventure society.webp" alt="Adventure Society" class="modal-image">
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Introduction</h3>
                                <p class="modal-text">The Adventure Society at Northern University, Nowshera, was established with the aim of encouraging students to engage in outdoor activities, discovery, and adventure. The society serves as a platform for individuals with a passion for adventure and nature to come together, engage in thrilling expeditions, and make lifelong memories.</p>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Vision</h3>
                                <div class="highlight-box">
                                    <p class="modal-text">To develop an active community of adventure explorers who seek to explore the boundaries of their physical and mental limits, creating a positive impact on personal development, environmental awareness, and teamwork among students.</p>
                                </div>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Mission</h3>
                                <p class="modal-text">Our mission is to promote outdoor and indoor adventure activities that improve students' physical well-being, build confidence, and promote teamwork through collaborative adventure and events.</p>
                            </div>

                            <!-- <div class="modal-section">
                <h3 class="modal-section-title">Events</h3>
                <ol class="modal-list">
                    <li>Islamabad Trip Spring-2023</li>
                    <li>Bonfire Fall-2023</li>
                    <li>Kalam Trip Fall-2023</li>
                    <li>Nathiagali Trip Spring-2024</li>
                    <li>Bonfire Fall-2024</li>
                    <li>Mushkpuri Top Fall-2024</li>
                     <li>Siran Valley
 Spring-2025</li>
  <li>Murree
 Fall-2025</li> -->


                            <!-- </ol>
            </div> -->
                            <div class="modal-section">
                                <h3 class="modal-section-title">Events & Adventures</h3>
                                <ol class="modal-list event-description-list">
                                    <li>
                                        <strong>Islamabad Trip Spring-2023</strong>
                                        <p>An unforgettable cultural and recreational excursion to Pakistan's capital, exploring iconic landmarks like Faisal Mosque and Daman-e-Koh.</p>
                                    </li>
                                    <li>
                                        <strong>Bonfire Fall-2023</strong>
                                        <p>A magical evening of warmth, music, and storytelling around the fire, fostering camaraderie among society members.</p>
                                    </li>
                                    <li>
                                        <strong>Kalam Trip Fall-2023</strong>
                                        <p>An immersive adventure to the heavenly valley of Kalam, surrounded by breathtaking waterfalls and lush meadows.</p>
                                    </li>
                                    <li>
                                        <strong>Nathiagali Trip Spring-2024</strong>
                                        <p>A refreshing spring getaway to the picturesque hill station, featuring invigorating hikes through pine forests and mountain trails.</p>
                                    </li>
                                    <li>
                                        <strong>Bonfire Fall-2024</strong>
                                        <p>Another cherished evening of bonfire delights, continuing our tradition of creating lasting memories under the stars.</p>
                                    </li>
                                    <li>
                                        <strong>Mushkpuri Top Fall-2024</strong>
                                        <p>A challenging yet rewarding trek to one of the highest peaks in Galyat, offering panoramic views of the surrounding hills.</p>
                                    </li>
                                    <li>
                                        <strong>Siran Valley Spring-2025</strong>
                                        <p>An expedition to the serene Siran Valley, exploring its lush landscapes and experiencing the tranquility of nature.</p>
                                    </li>
                                    <li>
                                        <strong>Murree Fall-2025</strong>
                                        <p>A delightful autumn adventure to Pakistan's beloved hill station, enjoying the cool climate and vibrant fall foliage.</p>
                                    </li>
                                </ol>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Executive Body</h3>
                                <ol class="modal-list">
                                    <li><strong>Society CP:</strong> Muhammad Athar</li>
                                    <li><strong>Mentors:</strong> Maratab Ali, Abdul Majeed</li>
                                    <li><strong>President:</strong> Hamzullah</li>
                                    <li><strong>Co-President:</strong> Ayesha</li>
                                    <li><strong>General Secretary:</strong> Muhammad Zahid</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="aiModal" class="content-modal">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title">AI Society</h2>
                            <button class="modal-close" onclick="closeModal('aiModal')">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="modal-image-container">
                                <img src="assets/img/all-img/WebSociety.webp" alt="AI Society" class="modal-image">
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Introduction</h3>
                                <p class="modal-text">The Artificial Intelligence Society is a student-led community dedicated to exploring the rapidly evolving world of AI and its transformative impact on society. Our society brings together students from diverse academic backgrounds who share a passion for machine learning, data science, robotics, and emerging intelligent technologies.</p>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Vision</h3>
                                <div class="highlight-box">
                                    <p class="modal-text">To cultivate a dynamic, forward-thinking community that empowers students to become leaders, innovators, and responsible contributors in the global AI ecosystem driving advancements that positively impact academia, industry, and society at large.</p>
                                </div>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Mission</h3>
                                <ol class="modal-list">
                                    <li>To foster interdisciplinary learning and provide accessible education in artificial intelligence and related fields</li>
                                    <li>To encourage innovation through collaborative projects, research initiatives, competitions, and creative problem-solving</li>
                                    <li>To promote ethical awareness and responsible AI development through dialogue, training, and engagement with global standards</li>
                                    <li>To build a strong network between students, faculty, and industry professionals, enabling mentorship, career development, and real-world exposure</li>
                                    <li>To create an inclusive community where all students regardless of experience level can explore AI, develop skills, and contribute meaningfully</li>
                                </ol>
                            </div>

                            <!-- New AI Events Section -->
                            <div class="modal-section">
                                <h3 class="modal-section-title">Technical Initiatives & Events</h3>
                                <div class="tech-events-container">

                                    <!-- AI Orientation Event -->
                                    <div class="tech-event-card featured">
                                        <div class="tech-event-header">
                                            <div class="event-tech-icon">
                                                <i class="fas fa-robot"></i>
                                            </div>
                                            <div class="event-tech-meta">
                                                <!-- <span class="event-tech-tag"><i class="fas fa-calendar-check"></i> Launch Event</span> -->
                                                <!-- <span class="event-tech-tag"><i class="fas fa-user-graduate"></i> 120+ Participants</span> -->
                                            </div>
                                        </div>
                                        <div class="tech-event-body">
                                            <h4 class="tech-event-title">AI Society Orientation & Future Frontiers</h4>
                                            <p class="tech-event-desc">A comprehensive introductory session that unveiled the AI Society's roadmap, connecting students with cutting-edge AI domains and establishing foundational knowledge for their technological journey.</p>

                                            <div class="tech-event-highlights">
                                                <div class="highlight-item">
                                                    <i class="fas fa-brain"></i>
                                                    <div>
                                                        <h5>Core Learning Modules</h5>
                                                        <p>Introduction to Neural Networks, Computer Vision fundamentals, Natural Language Processing applications, and Ethical AI frameworks</p>
                                                    </div>
                                                </div>
                                                <div class="highlight-item">
                                                    <i class="fas fa-network-wired"></i>
                                                    <div>
                                                        <h5>Industry Integration</h5>
                                                        <p>Insights on AI career pathways, emerging industry trends, and skill development strategies aligned with market demands</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Machine Learning Workshop -->
                                    <div class="tech-event-card advanced">
                                        <div class="tech-event-header">
                                            <div class="event-tech-icon">
                                                <i class="fas fa-chart-line"></i>
                                            </div>
                                            <div class="event-tech-meta">
                                                <span class="event-tech-tag"><i class="fas fa-laptop-code"></i> Hands-on Workshop</span>
                                                <span class="event-tech-tag"><i class="fas fa-certificate"></i> Project-Based</span>
                                            </div>
                                        </div>
                                        <div class="tech-event-body">
                                            <h4 class="tech-event-title">Machine Learning & AI Fundamentals Workshop</h4>
                                            <p class="tech-event-desc">An intensive practical workshop designed to bridge theoretical knowledge with real-world implementation, equipping participants with essential ML skills through hands-on coding sessions.</p>

                                            <div class="tech-event-content">
                                                <div class="tech-workshop-grid">
                                                    <div class="workshop-module">
                                                        <h5><i class="fas fa-code"></i> Technical Curriculum</h5>
                                                        <ul>
                                                            <li>Python for Data Science & ML algorithms</li>
                                                            <li>Supervised vs. Unsupervised Learning implementation</li>
                                                            <li>Data preprocessing and feature engineering techniques</li>
                                                            <li>Model evaluation and hyperparameter optimization</li>
                                                        </ul>
                                                    </div>
                                                    <div class="workshop-module">
                                                        <h5><i class="fas fa-project-diagram"></i> Practical Projects</h5>
                                                        <ul>
                                                            <li>Predictive analytics using regression models</li>
                                                            <li>Classification algorithms with real datasets</li>
                                                            <li>Introduction to deep learning frameworks</li>
                                                            <li>GitHub repositories for collaborative coding</li>
                                                        </ul>
                                                    </div>
                                                </div>

                                                <div class="tech-outcomes">
                                                    <h5><i class="fas fa-trophy"></i> Learning Outcomes</h5>
                                                    <div class="outcome-badges">
                                                        <span class="outcome-badge"><i class="fas fa-check-circle"></i> ML Model Development</span>
                                                        <span class="outcome-badge"><i class="fas fa-check-circle"></i> Data Analysis Skills</span>
                                                        <span class="outcome-badge"><i class="fas fa-check-circle"></i> Algorithm Implementation</span>
                                                        <span class="outcome-badge"><i class="fas fa-check-circle"></i> Technical Portfolio Building</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Executive Body</h3>
                                <ol class="modal-list">
                                    <li><strong>Society CP:</strong> Dr. Shoaib Munawar</li>
                                    <li><strong>Mentors:</strong> <span class=> Mr. Hammad, Mr. Ramzan, Mr. Naveed</span></li>
                                    <li><strong>President:</strong> Umar</li>
                                    <li><strong>Co-President:</strong> Abdullah Zahid</li>
                                    <li><strong>General Secretary:</strong> </li>
                                    <li><strong>Members:</strong> Zohad, Abdul Salam, Hafsa, Ilham, Malaika</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <style>
                    /* Tech Events Styling */
                    .tech-events-container {
                        display: flex;
                        flex-direction: column;
                        gap: 30px;
                    }

                    .tech-event-card {
                        background: white;
                        border-radius: 16px;
                        overflow: hidden;
                        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
                        border: 1px solid #eef2ff;
                        transition: transform 0.3s ease, box-shadow 0.3s ease;
                    }

                    .tech-event-card:hover {
                        transform: translateY(-5px);
                        box-shadow: 0 15px 40px rgba(94, 108, 216, 0.12);
                    }

                    .tech-event-card.featured {
                        border-top: 4px solid #5d6cd8;
                    }

                    .tech-event-card.advanced {
                        border-top: 4px solid #4ecdc4;
                    }

                    .tech-event-header {
                        background: linear-gradient(135deg, #f8f9ff 0%, #eef2ff 100%);
                        padding: 25px;
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        border-bottom: 1px solid #eef2ff;
                    }

                    .event-tech-icon {
                        width: 70px;
                        height: 70px;
                        background: linear-gradient(135deg, #5d6cd8 0%, #3e4095 100%);
                        border-radius: 16px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        color: white;
                        font-size: 2rem;
                        box-shadow: 0 4px 15px rgba(94, 108, 216, 0.3);
                    }

                    .tech-event-card.advanced .event-tech-icon {
                        background: linear-gradient(135deg, #4ecdc4 0%, #26a69a 100%);
                    }

                    .event-tech-meta {
                        display: flex;
                        gap: 12px;
                        flex-wrap: wrap;
                    }

                    .event-tech-tag {
                        background: rgba(255, 255, 255, 0.9);
                        padding: 8px 16px;
                        border-radius: 20px;
                        font-size: 0.85rem;
                        font-weight: 600;
                        color: #3e4095;
                        display: flex;
                        align-items: center;
                        gap: 6px;
                        border: 1px solid #e0e6ff;
                    }

                    .tech-event-card.advanced .event-tech-tag {
                        color: #26a69a;
                        border-color: #b2f0eb;
                    }

                    .tech-event-body {
                        padding: 30px;
                    }

                    .tech-event-title {
                        color: #2c3e50;
                        font-size: 1.5rem;
                        margin-bottom: 15px;
                        font-weight: 700;
                    }

                    .tech-event-desc {
                        color: #555;
                        line-height: 1.8;
                        font-size: 1.05rem;
                        margin-bottom: 25px;
                        padding-bottom: 20px;
                        border-bottom: 1px solid #f0f0f0;
                    }

                    .tech-event-highlights {
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                        gap: 20px;
                        margin-top: 20px;
                    }

                    .highlight-item {
                        background: #f8f9ff;
                        padding: 20px;
                        border-radius: 12px;
                        display: flex;
                        gap: 15px;
                        align-items: flex-start;
                        transition: background 0.3s ease;
                    }

                    .highlight-item:hover {
                        background: #eef2ff;
                    }

                    .highlight-item i {
                        font-size: 1.8rem;
                        color: #5d6cd8;
                        margin-top: 5px;
                        flex-shrink: 0;
                    }

                    .highlight-item h5 {
                        color: #3e4095;
                        margin-bottom: 8px;
                        font-size: 1.1rem;
                    }

                    .highlight-item p {
                        color: #666;
                        font-size: 0.95rem;
                        line-height: 1.6;
                        margin: 0;
                    }

                    .tech-workshop-grid {
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                        gap: 25px;
                        margin: 25px 0;
                    }

                    .workshop-module {
                        background: #f8f9ff;
                        padding: 20px;
                        border-radius: 12px;
                    }

                    .workshop-module h5 {
                        color: #3e4095;
                        margin-bottom: 15px;
                        font-size: 1.1rem;
                        display: flex;
                        align-items: center;
                        gap: 10px;
                    }

                    .workshop-module ul {
                        padding-left: 20px;
                        color: #555;
                    }

                    .workshop-module li {
                        margin-bottom: 10px;
                        line-height: 1.5;
                        position: relative;
                    }

                    .workshop-module li:before {
                        content: "▸";
                        color: #5d6cd8;
                        position: absolute;
                        left: -15px;
                    }

                    .tech-outcomes {
                        margin-top: 25px;
                        padding-top: 20px;
                        border-top: 1px solid #f0f0f0;
                    }

                    .tech-outcomes h5 {
                        color: #3e4095;
                        margin-bottom: 15px;
                        font-size: 1.1rem;
                        display: flex;
                        align-items: center;
                        gap: 10px;
                    }

                    .outcome-badges {
                        display: flex;
                        flex-wrap: wrap;
                        gap: 10px;
                    }

                    .outcome-badge {
                        background: linear-gradient(135deg, #4ecdc4 0%, #26a69a 100%);
                        color: white;
                        padding: 8px 16px;
                        border-radius: 20px;
                        font-size: 0.85rem;
                        font-weight: 600;
                        display: flex;
                        align-items: center;
                        gap: 6px;
                        box-shadow: 0 3px 10px rgba(78, 205, 196, 0.2);
                    }

                    /* Faculty Highlight (from previous CSS) */
                    .highlight-faculty {
                        background-color: #e8f4fd;
                        color: #004085;
                        font-weight: bold;
                        padding: 2px 8px;
                        border-radius: 4px;
                        border: 1px solid #b8daff;
                    }

                    /* Responsive Design */
                    @media (max-width: 768px) {
                        .tech-event-header {
                            flex-direction: column;
                            align-items: flex-start;
                            gap: 15px;
                        }

                        .event-tech-meta {
                            width: 100%;
                            justify-content: flex-start;
                        }

                        .tech-event-highlights,
                        .tech-workshop-grid {
                            grid-template-columns: 1fr;
                        }

                        .tech-event-body {
                            padding: 20px;
                        }
                    }
                </style>

                <div id="culturalModal" class="content-modal">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title">Cultural Society</h2>
                            <button class="modal-close" onclick="closeModal('culturalModal')">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="modal-image-container">
                                <img src="assets/img/all-img/culture.webp" alt="Cultural Society" class="modal-image">
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Introduction</h3>
                                <p class="modal-text">The Culture Society of Northern University serves as a vibrant platform for students to celebrate diversity, heritage, and artistic expression. It fosters an environment where students can explore and showcase their cultural traditions through various activities and discussions.</p>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Vision</h3>
                                <div class="highlight-box">
                                    <p class="modal-text">To create a culturally enriched university environment where students from diverse backgrounds come together to appreciate, preserve, and promote global and local traditions through artistic and intellectual engagement.</p>
                                </div>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Mission</h3>
                                <p class="modal-text">To promote cultural diversity, artistic expression, and social harmony by engaging students in activities that celebrate traditions, creativity, and heritage.</p>
                            </div>

                            <!-- Events Section -->
                            <div class="modal-section">
                                <h3 class="modal-section-title">Recent Events</h3>
                                <div class="events-highlight">
                                    <div class="main-event">
                                        <h4><i class="fas fa-walking"></i> Cultural Walk (Fall-2025)</h4>
                                        <p>A vibrant celebration of diversity where students showcased traditional attire, music, and dance from various regions, promoting cross-cultural understanding and unity on campus.</p>
                                    </div>

                                    <!-- <div class="sports-events">
                                        <h4><i class="fas fa-trophy"></i> Sports Competitions</h4>
                                        <div class="sports-grid">
                                            <div class="sport-item">
                                                <i class="fas fa-volleyball-ball"></i>
                                                <h5>PCUF Volleyball Tournament</h5>
                                                <p>Competitive volleyball matches fostering teamwork and sportsmanship among students.</p>
                                            </div>
                                            <div class="sport-item">
                                                <i class="fas fa-futbol"></i>
                                                <h5>Football Championship</h5>
                                                <p>Exciting football matches promoting physical fitness and healthy competition.</p>
                                            </div>
                                        </div>
                                    </div> -->
                                </div>
                            </div>

                            <!-- Updated Executive Body -->
                            <div class="modal-section">
                                <h3 class="modal-section-title">Executive Body</h3>
                                <ol class="modal-list">
                                    <li><strong>Chairperson:</strong> Mr. Abid Jamil</li>
                                    <li><strong>Mentor:</strong> Mr. Khurram Shahzad, Dr. Mubashir, Mr. Maratab, Mr. Sanaullah (Admin), Mr. Ahmad, Mr. Fazal Hussain</li>
                                    <li><strong>President:</strong> Mr. Hamzullah</li>
                                    <li><strong>Co-President:</strong> Zahid Khan</li>
                                    <li><strong>General Secretary:</strong> Aziz Ahmad</li>
                                    <!-- <li><strong>Members:</strong> Dr. Mubashir, Mr. Maratab, Mr. Sanaullah (Admin), Mr. Ahmad, Mr. Fazal Hussain</li> -->
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <style>
                    /* Executive Body Special Styling */
                    .modal-list li {
                        margin-bottom: 12px;
                        padding-bottom: 10px;
                        border-bottom: 1px dashed #eee;
                    }

                    .modal-list li:last-child {
                        border-bottom: none;
                        margin-bottom: 0;
                    }

                    .modal-list li strong {
                        color: #3e4095;
                        min-width: 150px;
                        display: inline-block;
                    }

                    /* Events Section Styling */
                    .events-highlight {
                        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                        border-radius: 12px;
                        padding: 25px;
                        border-left: 5px solid #3e4095;
                        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
                    }

                    .main-event {
                        background: white;
                        padding: 20px;
                        border-radius: 10px;
                        margin-bottom: 25px;
                        border: 1px solid #e0e0e0;
                    }

                    .main-event h4 {
                        color: #3e4095;
                        margin-bottom: 12px;
                        font-size: 1.3rem;
                        display: flex;
                        align-items: center;
                        gap: 10px;
                    }

                    .main-event h4 i {
                        color: #ff6b6b;
                    }

                    .main-event p {
                        color: #555;
                        line-height: 1.7;
                        margin-bottom: 0;
                    }

                    .sports-events h4 {
                        color: #3e4095;
                        margin-bottom: 20px;
                        font-size: 1.3rem;
                        display: flex;
                        align-items: center;
                        gap: 10px;
                    }

                    .sports-events h4 i {
                        color: #4ecdc4;
                    }

                    .sports-grid {
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                        gap: 20px;
                    }

                    .sport-item {
                        background: white;
                        padding: 20px;
                        border-radius: 10px;
                        text-align: center;
                        transition: transform 0.3s ease, box-shadow 0.3s ease;
                        border: 1px solid #e0e0e0;
                    }

                    .sport-item:hover {
                        transform: translateY(-5px);
                        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
                    }

                    .sport-item i {
                        font-size: 2.5rem;
                        color: #3e4095;
                        margin-bottom: 15px;
                    }

                    .sport-item h5 {
                        color: #2c3e50;
                        margin-bottom: 10px;
                        font-size: 1.2rem;
                    }

                    .sport-item p {
                        color: #666;
                        font-size: 0.95rem;
                        line-height: 1.5;
                        margin-bottom: 0;
                    }

                    /* Responsive design */
                    @media (max-width: 768px) {
                        .sports-grid {
                            grid-template-columns: 1fr;
                        }

                        .events-highlight {
                            padding: 15px;
                        }

                        .modal-list li strong {
                            min-width: 120px;
                        }
                    }
                </style>

                <style>
                    /* Events Section Styling */
                    .events-highlight {
                        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                        border-radius: 12px;
                        padding: 25px;
                        border-left: 5px solid #3e4095;
                        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
                    }

                    .main-event {
                        background: white;
                        padding: 20px;
                        border-radius: 10px;
                        margin-bottom: 25px;
                        border: 1px solid #e0e0e0;
                    }

                    .main-event h4 {
                        color: #3e4095;
                        margin-bottom: 12px;
                        font-size: 1.3rem;
                        display: flex;
                        align-items: center;
                        gap: 10px;
                    }

                    .main-event h4 i {
                        color: #ff6b6b;
                    }

                    .main-event p {
                        color: #555;
                        line-height: 1.7;
                        margin-bottom: 0;
                    }

                    .sports-events h4 {
                        color: #3e4095;
                        margin-bottom: 20px;
                        font-size: 1.3rem;
                        display: flex;
                        align-items: center;
                        gap: 10px;
                    }

                    .sports-events h4 i {
                        color: #4ecdc4;
                    }

                    .sports-grid {
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                        gap: 20px;
                    }

                    .sport-item {
                        background: white;
                        padding: 20px;
                        border-radius: 10px;
                        text-align: center;
                        transition: transform 0.3s ease, box-shadow 0.3s ease;
                        border: 1px solid #e0e0e0;
                    }

                    .sport-item:hover {
                        transform: translateY(-5px);
                        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
                    }

                    .sport-item i {
                        font-size: 2.5rem;
                        color: #3e4095;
                        margin-bottom: 15px;
                    }

                    .sport-item h5 {
                        color: #2c3e50;
                        margin-bottom: 10px;
                        font-size: 1.2rem;
                    }

                    .sport-item p {
                        color: #666;
                        font-size: 0.95rem;
                        line-height: 1.5;
                        margin-bottom: 0;
                    }

                    /* Responsive design */
                    @media (max-width: 768px) {
                        .sports-grid {
                            grid-template-columns: 1fr;
                        }

                        .events-highlight {
                            padding: 15px;
                        }
                    }
                </style>

                <div id="debateModal" class="content-modal">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title">Debating Society</h2>
                            <button class="modal-close" onclick="closeModal('debateModal')">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="modal-image-container">
                                <img src="assets/img/debating.webp" alt="Debating Society" class="modal-image">
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Introduction</h3>
                                <p class="modal-text">The Debating Society of Northern University is a student-led platform dedicated to enhancing public speaking, critical thinking, and argumentation skills. It provides students with opportunities to engage in intellectual discussions, participate in competitive debates, and refine their ability to articulate ideas effectively.</p>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Vision</h3>
                                <div class="highlight-box">
                                    <p class="modal-text">To be a leading platform for intellectual dialogue, empowering students with confidence, critical thinking, and advocacy skills to inspire change.</p>
                                </div>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Mission</h3>
                                <p class="modal-text">To foster a culture of debate, analytical reasoning, and effective communication through competitions, workshops, and discussions, preparing students to engage with global challenges.</p>
                            </div>

                            <!-- New Events Section -->
                            <div class="modal-section">
                                <h3 class="modal-section-title">Recent Events</h3>
                                <div class="event-showcase">
                                    <div class="featured-event">
                                        <div class="event-banner">
                                            <div class="event-date">
                                                <i class="fas fa-calendar-alt"></i>
                                                <span>November 2025</span>
                                            </div>
                                            <h4><i class="fas fa-microphone"></i> Iqbal Day Celebration at Northern University</h4>
                                        </div>

                                        <div class="event-details">
                                            <div class="event-image">
                                                <img src="assets/img/faculty/iqbal.jpg" class="img-fluid" alt="Gardener - Iftikhar Ud Din">
                                            </div>
                                            <div class="event-description">
                                                <p>A profound tribute to Pakistan's national poet and philosopher, Allama Muhammad Iqbal, organized by the Debating Society. The event brought together students, faculty, and staff to celebrate Iqbal's revolutionary ideas and poetic genius that inspired the creation of Pakistan.</p>

                                                <div class="event-highlights">
                                                    <h5><i class="fas fa-star"></i> Event Highlights:</h5>
                                                    <ul>
                                                        <li><strong>Poetry Recitation:</strong> Students passionately recited Iqbal's famous poems including "Lab Pe Aati Hai Dua", "Khudi Ka Sirr-e-Nihan", and "Shikwa Jawab-e-Shikwa", bringing his words to life.</li>
                                                        <li><strong>Speech Competition:</strong> Inspiring speeches on Iqbal's philosophy of "Khudi" (Selfhood) and his vision for Muslim youth, showcasing students' oratory skills.</li>
                                                        <li><strong>Group Naat & Hamd:</strong> Heartfelt collective recitations of Naat and Hamd in honor of the poet's spiritual legacy.</li>
                                                        <li><strong>Debate Session:</strong> Intellectual discussions on "Iqbal's Vision for Modern Youth" and its relevance in today's world.</li>
                                                        <li><strong>Cultural Performances:</strong> Traditional music and performances that reflected Iqbal's message of self-discovery and empowerment.</li>
                                                    </ul>
                                                </div>

                                                <div class="event-impact">
                                                    <h5><i class="fas fa-bullseye"></i> Impact:</h5>
                                                    <p>The celebration successfully connected students with Iqbal's intellectual heritage, fostering national pride and encouraging critical thinking about his philosophical concepts. The event served as both an educational experience and a platform for students to showcase their talents in public speaking, poetry, and cultural expression.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Executive Body</h3>
                                <ol class="modal-list">
                                    <li><strong>Society CP:</strong> Dr. Syed Tahir Ali Shah</li>
                                    <li><strong>Mentors:</strong> Dr. Nazar Abid, Dr. Muhammad Khan, Mr. Maratab, Dr. Zeeshan Najam, Mr. Saqib Marwat, Mr. Fazal Hussain</li>
                                    <li><strong>President:</strong> Khair Ullah</li>
                                    <li><strong>Co-President:</strong> Abdul Salam</li>
                                    <li><strong>General Secretary:</strong> Faisal Nawaz Khan</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <style>
                    /* Events Section Styling */
                    .event-showcase {
                        background: linear-gradient(135deg, #f0f7ff 0%, #e6f0ff 100%);
                        border-radius: 15px;
                        padding: 30px;
                        border: 1px solid #d1e3ff;
                        box-shadow: 0 5px 20px rgba(0, 82, 204, 0.08);
                    }

                    .featured-event {
                        background: white;
                        border-radius: 12px;
                        overflow: hidden;
                        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
                    }

                    .event-banner {
                        background: linear-gradient(135deg, #3e4095 0%, #5d6cd8 100%);
                        color: white;
                        padding: 20px 30px;
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        flex-wrap: wrap;
                        gap: 15px;
                    }

                    .event-banner h4 {
                        margin: 0;
                        font-size: 1.5rem;
                        display: flex;
                        align-items: center;
                        gap: 10px;
                        color: white;
                    }

                    .event-banner h4 i {
                        color: #ffd166;
                    }

                    .event-date {
                        display: flex;
                        align-items: center;
                        gap: 8px;
                        background: rgba(255, 255, 255, 0.2);
                        padding: 8px 15px;
                        border-radius: 20px;
                        font-weight: 500;
                    }

                    .event-date i {
                        color: #ffd166;
                    }

                    .event-details {
                        display: flex;
                        gap: 30px;
                        padding: 30px;
                        align-items: flex-start;
                    }

                    .event-image {
                        flex-shrink: 0;
                        width: 300px;
                        height: 220px;
                        border-radius: 10px;
                        overflow: hidden;
                        border: 3px solid #f0f7ff;
                        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                    }

                    .event-image img {
                        width: 100%;
                        height: 100%;
                        object-fit: cover;
                        transition: transform 0.3s ease;
                    }

                    .event-image:hover img {
                        transform: scale(1.05);
                    }

                    .event-description {
                        flex: 1;
                    }

                    .event-description p {
                        color: #444;
                        line-height: 1.8;
                        margin-bottom: 20px;
                        font-size: 1.05rem;
                    }

                    .event-highlights,
                    .event-impact {
                        margin-top: 25px;
                        padding-top: 20px;
                        border-top: 1px solid #eee;
                    }

                    .event-highlights h5,
                    .event-impact h5 {
                        color: #3e4095;
                        margin-bottom: 15px;
                        font-size: 1.2rem;
                        display: flex;
                        align-items: center;
                        gap: 10px;
                    }

                    .event-highlights h5 i {
                        color: #ff6b6b;
                    }

                    .event-impact h5 i {
                        color: #4ecdc4;
                    }

                    .event-highlights ul {
                        padding-left: 20px;
                        color: #555;
                    }

                    .event-highlights li {
                        margin-bottom: 12px;
                        line-height: 1.6;
                        position: relative;
                    }

                    .event-highlights li:before {
                        content: "•";
                        color: #3e4095;
                        font-weight: bold;
                        display: inline-block;
                        width: 1em;
                        margin-left: -1em;
                    }

                    .event-highlights strong {
                        color: #2c3e50;
                    }

                    .event-impact p {
                        background: #f8f9fa;
                        padding: 15px;
                        border-radius: 8px;
                        border-left: 4px solid #4ecdc4;
                        color: #555;
                        line-height: 1.7;
                    }

                    /* Responsive design */
                    @media (max-width: 992px) {
                        .event-details {
                            flex-direction: column;
                            gap: 20px;
                        }

                        .event-image {
                            width: 100%;
                            height: 250px;
                        }

                        .event-banner {
                            flex-direction: column;
                            align-items: flex-start;
                        }
                    }

                    @media (max-width: 768px) {
                        .event-showcase {
                            padding: 15px;
                        }

                        .event-banner,
                        .event-details {
                            padding: 15px;
                        }

                        .event-banner h4 {
                            font-size: 1.2rem;
                        }
                    }
                </style>

                <div id="dramaModal" class="content-modal">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title">Drama Society</h2>
                            <button class="modal-close" onclick="closeModal('dramaModal')">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="modal-image-container">
                                <img src="assets/img/all-img/drama.webp" alt="Drama Society" class="modal-image">
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Introduction</h3>
                                <p class="modal-text">The Drama Society at Northern University is an active society that encourages students for their artistic creativity, self-expression, and dramatic performances. It provides a space for those passionate about acting and storytelling to share their ideas, connect with audiences, and experience the dramatic art.</p>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Vision</h3>
                                <div class="highlight-box">
                                    <p class="modal-text">To become a top stage for promoting artistic arts, building confidence, and creating a community of talented individuals who add value to the university's culture and beyond.</p>
                                </div>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Mission</h3>
                                <p class="modal-text">The basic mission of the drama society is to develop talent, encourage creativity, and promote storytelling and self-expression through drama and performing arts.</p>
                            </div>

                            <!-- Events Section in Same Short Format -->
                            <div class="modal-section">
                                <h3 class="modal-section-title">Events & Performances</h3>
                                <div class="events-highlight">
                                    <div class="main-event">
                                        <h4><i class="fas fa-theater-masks"></i> Welcome Party Stage Performance - 16 December 2025</h4>
                                        <p>A spectacular debut by new society members featuring an original short drama about friendship and campus life, receiving standing ovations for authentic acting.</p>
                                    </div>

                                    <div class="sports-events">
                                        <h4><i class="fas fa-star"></i> Stage Productions</h4>
                                        <div class="sports-grid">
                                            <div class="sport-item">
                                                <i class="fas fa-crown"></i>
                                                <h5>Annual Drama Fest: Damon & Pythias</h5>
                                                <p>Flagship production showcasing the timeless Greek tale of friendship with period costumes and elaborate stage design.</p>
                                            </div>
                                            <div class="sport-item">
                                                <i class="fas fa-flag"></i>
                                                <h5>Quaid-e-Azam Day with Drama Society</h5>
                                                <p>Patriotic tribute featuring dramatic readings and historical reenactments about Pakistan's founding father.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Executive Body</h3>
                                <ol class="modal-list">
                                    <li><strong>Society CP:</strong> Maratab Ali</li>
                                    <li><strong>Mentors:</strong> Dr. Iftikhar, Saeed sb, Ms. Yusra, Dr. Asif Gul, Dr. Iftikhar, Khalid sb, Ms. Yusra</li>
                                    <li><strong>President:</strong> Warisha</li>
                                    <li><strong>Co-President:</strong> Kashif</li>
                                    <li><strong>General Secretary:</strong> Wasood</li>
                                    <li><strong>Members:</strong> Saif, Aiza Khan, Naseem</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <style>
                    /* Events Section Styling - EXACTLY same as other societies */
                    .events-highlight {
                        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                        border-radius: 12px;
                        padding: 25px;
                        border-left: 5px solid #3e4095;
                        /* Same blue color as other societies */
                        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
                    }

                    .main-event {
                        background: white;
                        padding: 20px;
                        border-radius: 10px;
                        margin-bottom: 25px;
                        border: 1px solid #e0e0e0;
                    }

                    .main-event h4 {
                        color: #3e4095;
                        /* Same blue color as other societies */
                        margin-bottom: 12px;
                        font-size: 1.3rem;
                        display: flex;
                        align-items: center;
                        gap: 10px;
                    }

                    .main-event h4 i {
                        color: #ff6b6b;
                        /* Only icon has drama color */
                    }

                    .main-event p {
                        color: #555;
                        line-height: 1.7;
                        margin-bottom: 0;
                    }

                    .sports-events h4 {
                        color: #3e4095;
                        /* Same blue color as other societies */
                        margin-bottom: 20px;
                        font-size: 1.3rem;
                        display: flex;
                        align-items: center;
                        gap: 10px;
                    }

                    .sports-events h4 i {
                        color: #4ecdc4;
                        /* Icon color same as other societies */
                    }

                    .sports-grid {
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                        gap: 20px;
                    }

                    .sport-item {
                        background: white;
                        padding: 20px;
                        border-radius: 10px;
                        text-align: center;
                        transition: transform 0.3s ease, box-shadow 0.3s ease;
                        border: 1px solid #e0e0e0;
                    }

                    .sport-item:hover {
                        transform: translateY(-5px);
                        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
                    }

                    .sport-item i {
                        font-size: 2.5rem;
                        color: #3e4095;
                        /* Same blue color as other societies */
                        margin-bottom: 15px;
                    }

                    .sport-item h5 {
                        color: #2c3e50;
                        margin-bottom: 10px;
                        font-size: 1.2rem;
                    }

                    .sport-item p {
                        color: #666;
                        font-size: 0.95rem;
                        line-height: 1.5;
                        margin-bottom: 0;
                    }

                    /* Responsive design - Same as other societies */
                    @media (max-width: 768px) {
                        .sports-grid {
                            grid-template-columns: 1fr;
                        }

                        .events-highlight {
                            padding: 15px;
                        }
                    }
                </style>

                <div id="environmentModal" class="content-modal">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title">Environmental & Health Society</h2>
                            <button class="modal-close" onclick="closeModal('environmentModal')">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="modal-image-container">
                                <img src="assets/img/all-img/ES.webp" alt="Environmental Society" class="modal-image">
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Introduction</h3>
                                <p class="modal-text">The Environmental and Health Society (EHS) at Northern University is a dynamic initiative aimed at promoting awareness and action on critical environmental and health issues. Under the leadership of Dr. Mubashir Ahmad, EHS serves as a platform for students and faculty to collaborate and drive meaningful change.</p>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Vision</h3>
                                <div class="highlight-box">
                                    <p class="modal-text">To be a leading society in Northern University, championing environmental sustainability and health advocacy while inspiring the next generation of changemakers.</p>
                                </div>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Mission</h3>
                                <p class="modal-text">To educate, engage, and empower the university community in adopting sustainable practices and prioritizing health and wellness for a brighter future.</p>
                            </div>

                            <!-- New Recent Events Section -->
                            <div class="modal-section">
                                <h3 class="modal-section-title">Recent Events</h3>
                                <div class="events-highlight">
                                    <div class="main-event">
                                        <h4><i class="fas fa-tree"></i> Tree Plantation - Northern University Campus</h4>
                                        <p>Our largest environmental initiative where students and faculty planted over 200 native trees across campus, contributing to local biodiversity and creating green spaces for future generations.</p>
                                    </div>

                                    <div class="sports-events">
                                        <h4><i class="fas fa-leaf"></i> Health & Environment Programs</h4>
                                        <div class="sports-grid">
                                            <div class="sport-item">
                                                <i class="fas fa-handshake"></i>
                                                <h5>WRAP Consortium Meeting at Northern University, Nowshera</h5>
                                                <p>Hosted a significant consortium meeting focusing on waste reduction and sustainable practices, bringing together environmental experts and stakeholders.</p>
                                            </div>
                                            <div class="sport-item">
                                                <i class="fas fa-heartbeat"></i>
                                                <h5>World Anesthesia Day 2025</h5>
                                                <p>Commemorated World Anesthesia Day with awareness sessions on the importance of anesthesia in modern healthcare and patient safety protocols.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Events and Initiatives</h3>
                                <ol class="modal-list">
                                    <li>Tree Plantation Drives: Encouraging reforestation to combat climate change</li>
                                    <li>Campus Cleanliness Campaigns: Regular clean-up drives for an eco-friendly environment</li>
                                    <li>Health Awareness Workshops: Sessions on mental health, stress management, and nutrition</li>
                                    <li>Recycling and Waste Management Projects: Promoting sustainable waste disposal</li>
                                    <li>World Health Day and Environment Day Activities: Celebrating with seminars and competitions</li>
                                    <li>Free Medical Camps: Partnering with healthcare professionals for check-ups</li>
                                    <li>Eco-Friendly Campaigns: Promoting reusable materials and reducing plastic waste</li>
                                </ol>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Why Join EHS?</h3>
                                <ol class="modal-list">
                                    <li>Be part of impactful environmental and health initiatives</li>
                                    <li>Collaborate with experienced professionals and passionate peers</li>
                                    <li>Enhance your leadership, event management, and advocacy skills</li>
                                    <li>Contribute to creating a cleaner, healthier, and more sustainable future</li>
                                </ol>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Message from the Chairperson</h3>
                                <div class="highlight-box">
                                    <p class="modal-text">Environmental and health challenges are among the most pressing issues of our time. Together, through education, action, and collaboration, we can make a lasting impact. Join us at EHS to become a part of this transformative journey.</p>
                                    <p class="modal-text"><strong>–Dr. Mubashir Ahmad</strong></p>
                                </div>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Executive Body</h3>
                                <ol class="modal-list">
                                    <li><strong>Society CP:</strong> Dr. Mubashir Ahmad</li>
                                    <li><strong>Mentors:</strong> Ms. Mehik Ikram, Ms. Yusra Mukhtar, Ms. Kainat, Mr. Haseen Ali, Mr. Fazal Hussain, Mr. Anees</li>
                                    <li><strong>President:</strong> Kainat</li>
                                    <li><strong>Co-President:</strong> Khair Ullah</li>
                                    <li><strong>General Secretary:</strong> Gul Wareena</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <style>
                    /* Events Section Styling - Same as other societies */
                    .events-highlight {
                        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                        border-radius: 12px;
                        padding: 25px;
                        border-left: 5px solid #3e4095;
                        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
                    }

                    .main-event {
                        background: white;
                        padding: 20px;
                        border-radius: 10px;
                        margin-bottom: 25px;
                        border: 1px solid #e0e0e0;
                    }

                    .main-event h4 {
                        color: #3e4095;
                        margin-bottom: 12px;
                        font-size: 1.3rem;
                        display: flex;
                        align-items: center;
                        gap: 10px;
                    }

                    .main-event h4 i {
                        color: #28a745;
                        /* Green color for environment */
                    }

                    .main-event p {
                        color: #555;
                        line-height: 1.7;
                        margin-bottom: 0;
                    }

                    .sports-events h4 {
                        color: #3e4095;
                        margin-bottom: 20px;
                        font-size: 1.3rem;
                        display: flex;
                        align-items: center;
                        gap: 10px;
                    }

                    .sports-events h4 i {
                        color: #4ecdc4;
                    }

                    .sports-grid {
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                        gap: 20px;
                    }

                    .sport-item {
                        background: white;
                        padding: 20px;
                        border-radius: 10px;
                        text-align: center;
                        transition: transform 0.3s ease, box-shadow 0.3s ease;
                        border: 1px solid #e0e0e0;
                    }

                    .sport-item:hover {
                        transform: translateY(-5px);
                        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
                    }

                    .sport-item i {
                        font-size: 2.5rem;
                        color: #3e4095;
                        margin-bottom: 15px;
                    }

                    .sport-item h5 {
                        color: #2c3e50;
                        margin-bottom: 10px;
                        font-size: 1.2rem;
                    }

                    .sport-item p {
                        color: #666;
                        font-size: 0.95rem;
                        line-height: 1.5;
                        margin-bottom: 0;
                    }

                    /* Responsive design */
                    @media (max-width: 768px) {
                        .sports-grid {
                            grid-template-columns: 1fr;
                        }

                        .events-highlight {
                            padding: 15px;
                        }
                    }
                </style>

                <div id="mathModal" class="content-modal">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title">Mathematical Society</h2>
                            <button class="modal-close" onclick="closeModal('mathModal')">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="modal-image-container">
                                <div class="modal-image-grid">
                                    <img src="assets/img/all-img/Math1.webp" alt="Mathematical Society" class="modal-image">
                                    <img src="assets/img/all-img/Math3.webp" alt="Math Workshop" class="modal-image">
                                </div>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Introduction</h3>
                                <p class="modal-text">The Mathematical Society of Northern University, Nowshera is a dynamic platform dedicated to fostering a deep appreciation for mathematics among students. By bridging the gap between theoretical concepts and real-world applications, the society aims to highlight the significance of mathematics in various scientific and technological fields.</p>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Vision</h3>
                                <div class="highlight-box">
                                    <p class="modal-text">We envision a community where students recognize and appreciate the power of mathematics beyond textbooks. We aspire to cultivate a generation of critical thinkers, innovators, and problem-solvers who apply mathematical knowledge to drive advancements in science, engineering, technology, and beyond.</p>
                                </div>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Mission</h3>
                                <ol class="modal-list">
                                    <li>Organize seminars and workshops that connect mathematics with other scientific disciplines</li>
                                    <li>Encourage analytical thinking, problem-solving skills, and research-oriented learning</li>
                                    <li>Provide a collaborative platform for students to engage with experts and peers</li>
                                    <li>Highlight the real-world applications of mathematics in various professional fields</li>
                                </ol>
                            </div>

                            <!-- New Recent Seminars Section -->
                            <div class="modal-section">
                                <h3 class="modal-section-title">Recent Seminars</h3>
                                <div class="events-highlight">
                                    <div class="main-event">
                                        <h4><i class="fas fa-chart-line"></i> Latest: Intelligence Decision Making through Fuzzy Theory & AI Integration</h4>
                                        <p>Presented by Dr. Muhammad Sajjad Ali Khan, this cutting-edge seminar explored how fuzzy logic systems combined with artificial intelligence can enhance decision-making processes in complex real-world scenarios.</p>
                                    </div>

                                    <div class="sports-events">
                                        <h4><i class="fas fa-brain"></i> Mathematical Innovations</h4>
                                        <div class="sports-grid">
                                            <div class="sport-item">
                                                <i class="fas fa-robot"></i>
                                                <h5>Mathematics & Machine Learning Applications - Spring 2025</h5>
                                                <p>Dr. Muhammad Asif Javed presented on the mathematical foundations of machine learning algorithms and their practical applications in data science and AI.</p>
                                            </div>
                                            <div class="sport-item">
                                                <i class="fas fa-graduation-cap"></i>
                                                <h5>Writing Thesis & Research Article - Oct 2024</h5>
                                                <p>Dr. Khurram Javid guided students on academic writing, research methodology, and effective thesis preparation techniques.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Events Organized</h3>
                                <p class="modal-text"><strong>Seminars on Research and Academic Writing</strong></p>
                                <ol class="modal-list">
                                    <li><strong>Title:</strong> Writing Thesis and Research Article<br><strong>Speaker:</strong> Dr. Khurram Javid | Date: 09-10-2024</li>
                                </ol>

                                <p class="modal-text"><strong>Seminars on Mathematical Applications</strong></p>
                                <ol class="modal-list">
                                    <li><strong>Title:</strong> Applications of Mathematics in Our Daily Life<br><strong>Speaker:</strong> Dr. Khurram Javid | Date: 03-06-2022</li>
                                    <li><strong>Title:</strong> Applications of Fluid Mechanics<br><strong>Speaker:</strong> Dr. Khurram Javid | Date: 17-04-2019</li>
                                </ol>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Executive Body</h3>
                                <ol class="modal-list">
                                    <li><strong>Society CP:</strong> Dr. Muhammad Sajjad Ali Khan</li>
                                    <li><strong>Mentors:</strong> Dr. Khurram Javid, Dr. Muhammad Asif Javed, Mr. Fiaz ur Rehman</li>
                                    <li><strong>President:</strong> Alem Zeb</li>
                                    <li><strong>Co-President:</strong> Muhammad Waseem</li>
                                    <li><strong>General Secretary:</strong> Mr. Said ur Rehman</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <style>
                    /* Mathematical Society Specific Styling */
                    .modal-image-grid {
                        display: grid;
                        grid-template-columns: repeat(2, 1fr);
                        gap: 15px;
                        margin-bottom: 20px;
                    }

                    .modal-image-grid .modal-image {
                        width: 100%;
                        height: 200px;
                        object-fit: cover;
                        border-radius: 10px;
                        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
                    }

                    /* Events Section Styling - Same as other societies */
                    .events-highlight {
                        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                        border-radius: 12px;
                        padding: 25px;
                        border-left: 5px solid #3e4095;
                        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
                    }

                    .main-event {
                        background: white;
                        padding: 20px;
                        border-radius: 10px;
                        margin-bottom: 25px;
                        border: 1px solid #e0e0e0;
                    }

                    .main-event h4 {
                        color: #3e4095;
                        margin-bottom: 12px;
                        font-size: 1.3rem;
                        display: flex;
                        align-items: center;
                        gap: 10px;
                    }

                    .main-event h4 i {
                        color: #ff6b6b;
                        /* Red color for latest event */
                    }

                    .main-event p {
                        color: #555;
                        line-height: 1.7;
                        margin-bottom: 0;
                    }

                    .sports-events h4 {
                        color: #3e4095;
                        margin-bottom: 20px;
                        font-size: 1.3rem;
                        display: flex;
                        align-items: center;
                        gap: 10px;
                    }

                    .sports-events h4 i {
                        color: #4ecdc4;
                    }

                    .sports-grid {
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                        gap: 20px;
                    }

                    .sport-item {
                        background: white;
                        padding: 20px;
                        border-radius: 10px;
                        text-align: center;
                        transition: transform 0.3s ease, box-shadow 0.3s ease;
                        border: 1px solid #e0e0e0;
                    }

                    .sport-item:hover {
                        transform: translateY(-5px);
                        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
                    }

                    .sport-item i {
                        font-size: 2.5rem;
                        color: #3e4095;
                        margin-bottom: 15px;
                    }

                    .sport-item h5 {
                        color: #2c3e50;
                        margin-bottom: 10px;
                        font-size: 1.2rem;
                    }

                    .sport-item p {
                        color: #666;
                        font-size: 0.95rem;
                        line-height: 1.5;
                        margin-bottom: 0;
                    }

                    /* Responsive design */
                    @media (max-width: 768px) {
                        .modal-image-grid {
                            grid-template-columns: 1fr;
                        }

                        .sports-grid {
                            grid-template-columns: 1fr;
                        }

                        .events-highlight {
                            padding: 15px;
                        }
                    }
                </style>
                <div id="religiousModal" class="content-modal">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title">Religious Society</h2>
                            <button class="modal-close" onclick="closeModal('religiousModal')">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="modal-image-container">
                                <img src="assets/img/all-img/religious.webp" alt="Student Welfare Society" class="modal-image">
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Introduction</h3>
                                <p class="modal-text">The Religious Society is a student platform dedicated to promoting Islamic values, spiritual
                                    development, and ethical awareness among students. The society organizes Quran study
                                    sessions, religious lectures, seminars, and various events that help students deepen their
                                    understanding of Islam and apply its teachings in their daily lives.
                                </p>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Vision</h3>
                                <div class="highlight-box">
                                    <p class="modal-text">To become a leading student platform that promotes Islamic knowledge, strengthens
                                        spiritual growth, and develops individuals who contribute positively to society with strong
                                        moral and ethical values.
                                    </p>
                                </div>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Mission</h3>
                                <div class="highlight-box">
                                    <p class="modal-text">To organize meaningful religious programs, Quran study circles, lectures, and events that
                                        help students strengthen their faith, increase their knowledge of Islam, and develop strong
                                        moral character</p>
                                </div>
                            </div>
                            <div class="modal-section">
                                <div class="events-highlight">

                                    <div class="sports-events">
                                        <h4><i>Events (Spring 2026):</i></h4>
                                        <div class="sports-grid">

                                            <div class="sport-item">
                                                <i class="fas fa-microphone"></i>
                                                <h5>Qirat & Naat Competition</h5>
                                                <p>
                                                    This competition was organized on 9th April 2026 during Student Week to encourage students
                                                    to showcase their talent in Qirat and Naat and to promote Islamic values and love for the
                                                    Holy Quran and Naat.
                                                </p>
                                            </div>

                                            <div class="sport-item">
                                                <i class="fas fa-book"></i>
                                                <h5>Seerat-un-Nabi Conference</h5>
                                                <p>
                                                    A conference/seminar was organized on 9th April 2026 to highlight the life, teachings, and
                                                    character of Prophet Muhammad (SAW). The event included speeches and discussions to inspire
                                                    students to follow the Seerah in their daily lives.
                                                </p>
                                            </div>

                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Message from the Chairperson</h3>
                                <div class="highlight-box">
                                    <p class="modal-text">As Chairperson of the Religious Society, I am honoured to lead a platform that promotes
                                        spiritual growth, moral values, and religious awareness among students. Our society is
                                        committed to creating opportunities where students can strengthen their understanding of
                                        faith, reflect on religious teachings, and develop strong ethical character.
                                        Through Quran study circles, religious lectures, seminars, and discussions, we aim to
                                        encourage deeper understanding of Islamic teachings and their practical application in daily
                                        life. These activities help students build strong moral foundations, respect for others, and a
                                        sense of responsibility toward society.
                                        We believe that spiritual education plays a vital role in shaping individuals who are honest,
                                        compassionate, and responsible. I encourage all students to participate in our activities,
                                        share their thoughts, and benefit from the guidance and knowledge provided through the
                                        society.
                                        Together, we can create a supportive and inspiring environment that strengthens faith,
                                        promotes good character, and contributes positively to our university community.
                                    </p>
                                    <p class="modal-text"><strong>–Mr. Fazal Hussain</strong></p>
                                </div>
                            </div>
                            <div class="modal-section">
                                <h3 class="modal-section-title">Executive Body</h3>
                                <ol class="modal-list">
                                    <li><strong>Society CP:</strong> Mr. Fazal Hussain</li>
                                    <li><strong>Mentors:</strong> Mr. Muhammad Ahmed </li>
                                    <li><strong>President:</strong>Abdul Salam</li>
                                    <li><strong>Co-President:</strong>Haseeb Ullah </li>
                                    <li><strong>General Secretary:</strong> Muhammad Jalil Uddin </li>

                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                
                
                <!-- Research society -->
                <div id="researchModal" class="content-modal">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title">Research Society</h2>
                            <button class="modal-close" onclick="closeModal('researchModal')">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="modal-image-container">
                                <!-- <img src="assets/img/all-img/research.webp" alt="Northern Research Forum" class="modal-image"> -->
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Introduction</h3>
                                <p class="modal-text">Northern Research Forum (NRF) is a student-led academic initiative at Northern University designed to promote a strong research culture across all departments. It aims to bridge the gap between classroom learning and real-world research by engaging BS, MS, and PhD students in structured research activities. NRF serves as a unified platform for research development at Northern University, empowering students from all academic levels to think critically, innovate, and contribute to academic excellence.</p>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Purpose</h3>
                                <div class="highlight-box">
                                    <p class="modal-text">The main purpose of NRF is to develop research skills, encourage innovation, and create a collaborative environment where students and faculty work together on academic and industry-relevant problems.</p>
                                </div>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Key Activities</h3>
                                <ol class="modal-list">
                                    <li><strong>Research Seminars:</strong> Basic to advanced topics across all disciplines</li>
                                    <li><strong>Workshops:</strong> Research writing, tools, and methodology training</li>
                                    <li><strong>Idea Development Sessions:</strong> Problem-solving and innovation sessions</li>
                                    <li><strong>Paper Writing & Publication Guidance:</strong> Support for academic publication</li>
                                    <li><strong>Faculty-Student Research Collaboration:</strong> Structured mentorship and joint projects</li>
                                </ol>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Benefits for All Departments</h3>
                                <div class="row" style="margin-top: 20px;">
                                    <div class="col-md-6 mb-3">
                                        <!-- <div class="highlight-box" style="background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);"> -->
                                        <div class="highlight-box">
                                            <h5 style="color: #3E4095; margin-bottom: 10px;"><i class="fas fa-graduation-cap"></i> For BS Students</h5>
                                            <ul style="list-style-type: none; padding-left: 0; margin: 0;">
                                                <li style="margin-bottom: 8px;"><i class="fas fa-check" style="color: #3E4095; margin-right: 8px;"></i>Understanding basics of research</li>
                                                <li style="margin-bottom: 8px;"><i class="fas fa-check" style="color: #3E4095; margin-right: 8px;"></i>FYP guidance and idea development</li>
                                                <li style="margin-bottom: 8px;"><i class="fas fa-check" style="color: #3E4095; margin-right: 8px;"></i>Academic writing skills</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <!-- <div class="highlight-box" style="background: linear-gradient(135deg, #f3e5f5 0%, #e1bee7 100%);"> -->
                                        <div class="highlight-box">

                                            <h5 style="color: #3E4095;; margin-bottom: 10px;"><i class="fas fa-book"></i> For MS Students</h5>
                                            <ul style="list-style-type: none; padding-left: 0; margin: 0;">
                                                <li style="margin-bottom: 8px;"><i class="fas fa-check" style="color: #3E4095; margin-right: 8px;"></i>Research methodology training</li>
                                                <li style="margin-bottom: 8px;"><i class="fas fa-check" style="color: #3E4095; margin-right: 8px;"></i>Paper writing and publication support</li>
                                                <li style="margin-bottom: 8px;"><i class="fas fa-check" style="color: #3E4095; margin-right: 8px;"></i>Data analysis exposure</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <!-- <div class="highlight-box" style="background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);"> -->
                                        <div class="highlight-box">
                                            <h5 style="color: #3E4095; margin-bottom: 10px;"><i class="fas fa-university"></i> For PhD Students</h5>
                                            <ul style="list-style-type: none; padding-left: 0; margin: 0;">
                                                <li style="margin-bottom: 8px;"><i class="fas fa-check" style="color: #3E4095; margin-right: 8px;"></i>Advanced research discussions</li>
                                                <li style="margin-bottom: 8px;"><i class="fas fa-check" style="color: #3E4095; margin-right: 8px;"></i>Journal publication assistance</li>
                                                <li style="margin-bottom: 8px;"><i class="fas fa-check" style="color: #3E4095; margin-right: 8px;"></i>Research networking opportunities</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Impact on University</h3>
                                <ul class="modal-list">
                                    <li>Strengthens research culture across all departments</li>
                                    <li>Increases quality research output and publications</li>
                                    <li>Improves student skills and employability</li>
                                    <li>Enhances university academic reputation</li>
                                    <li>Encourages interdisciplinary innovation</li>
                                </ul>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Implementation Plan (NRF)</h3>
                                <div class="implementation-timeline">
                                    <div class="timeline-item">
                                        <div class="timeline-marker"><strong>Phase 1</strong></div>
                                        <div class="timeline-content">
                                            <h5>Formation of NRF Committee</h5>
                                            <p>Formation of NRF committee with faculty advisor and student representatives from all departments.</p>
                                        </div>
                                    </div>
                                    <div class="timeline-item">
                                        <div class="timeline-marker"><strong>Phase 2</strong></div>
                                        <div class="timeline-content">
                                            <h5>Official Launch</h5>
                                            <p>Official launch through an introductory seminar and student registration drive.</p>
                                        </div>
                                    </div>
                                    <div class="timeline-item">
                                        <div class="timeline-marker"><strong>Phase 3</strong></div>
                                        <div class="timeline-content">
                                            <h5>Regular Execution</h5>
                                            <p>Regular execution of monthly seminars, workshops, and research guidance sessions for BS, MS, and PhD students.</p>
                                        </div>
                                    </div>
                                    <div class="timeline-item">
                                        <div class="timeline-marker"><strong>Phase 4</strong></div>
                                        <div class="timeline-content">
                                            <h5>Continuous Monitoring & Evaluation</h5>
                                            <p>Continuous monitoring, semester-wise evaluation, and annual research symposium for showcasing student work.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Expected Outcome</h3>
                                <div class="highlight-box">
                                    <p class="modal-text">A structured and sustainable research culture across all departments of Northern University that empowers students to engage in meaningful research, develops their academic competencies, and contributes to institutional excellence and innovation.</p>
                                </div>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Conclusion</h3>
                                <p class="modal-text">Northern Research Forum (NRF) will serve as a unified platform for research development at Northern University, empowering students from BS to PhD level to think critically, innovate, and contribute to academic excellence. By fostering collaboration between students, faculty, and external partners, NRF will help create a vibrant research ecosystem that drives discovery, knowledge creation, and positive impact on society.</p>
                            </div>

                            <div class="modal-section">
                                
                                <ol class="modal-list">
                                    <li><strong>Proposed By:</strong> Northern Research Forum (NRF) Initiative</li>
                                    <li><strong>Support:</strong> Northern University Administration & Faculty</li>
                                    <li><strong>Contact:</strong> For more information about NRF, please reach out to the Student Affairs Office</li>
                                </ol>
                            </div>
                        </div>
                        <h3 class="modal-section-title">Executive Body</h3>
                            <ol class="modal-list">
                                <li><strong>Society CP:</strong> Mr. Junaid Iqbal</li>

                            </ol>
                    </div>
                </div>
                <div id="programModal" class="content-modal">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title">Programming & Database Society</h2>
                            <button class="modal-close" onclick="closeModal('programModal')">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="modal-image-container">
                                <img src="assets/img/all-img/PS.webp" alt="Programming Society" class="modal-image">
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Introduction</h3>
                                <p class="modal-text">The Programming and Database Society (PDS) at Northern University is a student-led society dedicated to fostering a passion for programming, database management, and technology. Our community is committed to providing a collaborative environment where students can enhance their skills, share knowledge, and explore new advancements in the fields of software development and database systems.</p>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Vision</h3>
                                <div class="highlight-box">
                                    <p class="modal-text">To become a leading student society that empowers Northern University students to excel in programming and database technologies, driving innovation and excellence in the digital world.</p>
                                </div>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Mission</h3>
                                <ol class="modal-list">
                                    <li>Promote and cultivate a deep understanding of programming, coding practices, and database management among students</li>
                                    <li>Provide a platform for students to enhance their technical skills through workshops, competitions, and collaborative projects</li>
                                    <li>Foster a community of innovation and creativity, encouraging members to stay up-to-date with industry trends</li>
                                    <li>Support career development by offering networking opportunities, mentorship, and professional resources</li>
                                </ol>
                            </div>

                            <!-- New Technical Competitions Section -->
                            <div class="modal-section">
                                <h3 class="modal-section-title">Technical Competitions</h3>
                                <div class="events-highlight">
                                    <div class="main-event">
                                        <h4><i class="fas fa-laptop-code"></i> Triple Coding Challenge Week - December 2025</h4>
                                        <p>An intensive week of competitive programming events where students showcased their technical expertise in three distinct domains: algorithmic problem-solving, database management, and cryptographic security.</p>
                                    </div>

                                    <div class="sports-events">
                                        <h4><i class="fas fa-trophy"></i> Competition Highlights</h4>
                                        <div class="sports-grid">
                                            <div class="sport-item">
                                                <i class="fas fa-code"></i>
                                                <h5>Programming Competition<br><small>8 Dec 2025 | 9:00-10:00 AM | Lab 4</small></h5>
                                                <p>Algorithmic problem-solving contest covering data structures, logic building, and efficient coding practices. Conducted by Mr. Abdul Rehman.</p>
                                            </div>
                                            <div class="sport-item">
                                                <i class="fas fa-database"></i>
                                                <h5>Database Competition<br><small>9 Dec 2025 | 9:00-10:00 AM | Lab 4</small></h5>
                                                <p>SQL query optimization and database design challenge testing normalization, indexing, and complex query writing skills. Conducted by Mr. Abdul Rehman.</p>
                                            </div>
                                            <div class="sport-item">
                                                <i class="fas fa-lock"></i>
                                                <h5>Cryptography Competition<br><small>9 Dec 2025 | 10:15-11:30 AM | Lab 4</small></h5>
                                                <p>Security-focused competition involving encryption/decryption challenges, cryptographic algorithms, and secure coding principles. Conducted by Mr. Muhammad Ahsan.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Executive Body</h3>
                                <ol class="modal-list">
                                    <li><strong>Society CP:</strong> Mr. Abdul Rehman</li>
                                    <li><strong>Mentors:</strong> Mr. Anees Khan, Dr. Zeeshan Najam, Mr. Junaid Iqbal, Mr. Junaid Yousaf, Mr. Muhammad Ahmed</li>
                                    <li><strong>President:</strong> Rayyan Ali Shah</li>
                                    <li><strong>Co-President:</strong> Muhammad Anees</li>
                                    <li><strong>General Secretary:</strong> Umer Zaib</li>
                                    <!-- <li><strong>Members:</strong> Dr. Zeeshan Najam, Mr. Junaid Iqbal, Mr. Junaid Yousaf, Mr. Muhammad Ahmed</li> -->
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <style>
                    /* Events Section Styling - Same as other societies */
                    .events-highlight {
                        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                        border-radius: 12px;
                        padding: 25px;
                        border-left: 5px solid #3e4095;
                        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
                    }

                    .main-event {
                        background: white;
                        padding: 20px;
                        border-radius: 10px;
                        margin-bottom: 25px;
                        border: 1px solid #e0e0e0;
                    }

                    .main-event h4 {
                        color: #3e4095;
                        margin-bottom: 12px;
                        font-size: 1.3rem;
                        display: flex;
                        align-items: center;
                        gap: 10px;
                    }

                    .main-event h4 i {
                        color: #4ecdc4;
                    }

                    .main-event p {
                        color: #555;
                        line-height: 1.7;
                        margin-bottom: 0;
                    }

                    .sports-events h4 {
                        color: #3e4095;
                        margin-bottom: 20px;
                        font-size: 1.3rem;
                        display: flex;
                        align-items: center;
                        gap: 10px;
                    }

                    .sports-events h4 i {
                        color: #ffd166;
                    }

                    .sports-grid {
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                        gap: 20px;
                    }

                    .sport-item {
                        background: white;
                        padding: 20px;
                        border-radius: 10px;
                        text-align: center;
                        transition: transform 0.3s ease, box-shadow 0.3s ease;
                        border: 1px solid #e0e0e0;
                    }

                    .sport-item:hover {
                        transform: translateY(-5px);
                        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
                    }

                    .sport-item i {
                        font-size: 2.5rem;
                        color: #3e4095;
                        margin-bottom: 15px;
                    }

                    .sport-item h5 {
                        color: #2c3e50;
                        margin-bottom: 10px;
                        font-size: 1.2rem;
                        line-height: 1.4;
                    }

                    .sport-item h5 small {
                        display: block;
                        font-size: 0.8rem;
                        color: #666;
                        margin-top: 5px;
                        font-weight: normal;
                    }

                    .sport-item p {
                        color: #666;
                        font-size: 0.95rem;
                        line-height: 1.5;
                        margin-bottom: 0;
                    }

                    /* Responsive design */
                    @media (max-width: 768px) {
                        .sports-grid {
                            grid-template-columns: 1fr;
                        }

                        .events-highlight {
                            padding: 15px;
                        }
                    }
                </style>

                <div id="welfareModal" class="content-modal">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title">Student Welfare Society</h2>
                            <button class="modal-close" onclick="closeModal('welfareModal')">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="modal-image-container">
                                <img src="assets/img/women empowerment-2.webp" alt="Student Welfare Society" class="modal-image">
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Introduction</h3>
                                <p class="modal-text">The Student Welfare Society at Northern University is dedicated to supporting the holistic well-being of students, addressing their academic, mental, and social needs. We strive to create a supportive and inclusive campus environment where every student can thrive and achieve their full potential.</p>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Vision</h3>
                                <div class="highlight-box">
                                    <p class="modal-text">To foster a nurturing campus environment where every student feels supported, valued, and empowered to achieve personal and academic success while maintaining optimal mental and physical well-being.</p>
                                </div>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Mission</h3>
                                <ol class="modal-list">
                                    <li>Provide comprehensive support services addressing academic, mental health, and personal development needs</li>
                                    <li>Create a safe and inclusive environment where students feel comfortable seeking help and guidance</li>
                                    <li>Organize workshops, counseling sessions, and peer support programs to enhance student well-being</li>
                                    <li>Promote awareness about mental health issues and reduce stigma through educational campaigns</li>
                                    <li>Facilitate access to resources and services that support student success and personal growth</li>
                                </ol>
                            </div>

                            <!-- New Recent Event Section -->
                            <div class="modal-section">
                                <h3 class="modal-section-title">Recent Health Initiative</h3>
                                <div class="events-highlight">
                                    <div class="main-event">
                                        <h4><i class="fas fa-tint"></i> Blood Grouping Camp - Gala Week 2025</h4>
                                        <p>A vital health awareness campaign organized during Northern University's Gala Week, providing free blood group testing services to students and staff while educating them about blood donation importance and health monitoring.</p>
                                    </div>

                                    <div class="sports-events">
                                        <h4><i class="fas fa-heartbeat"></i> Camp Highlights</h4>
                                        <div class="sports-grid">
                                            <div class="sport-item">
                                                <i class="fas fa-flask"></i>
                                                <h5>Free Blood Testing</h5>
                                                <p>Professional blood grouping tests conducted by trained medical staff, helping students discover their blood types and understand blood compatibility.</p>
                                            </div>
                                            <div class="sport-item">
                                                <i class="fas fa-hand-holding-heart"></i>
                                                <h5>Donor Awareness</h5>
                                                <p>Educational sessions on blood donation benefits, eligibility criteria, and how regular donations save lives in emergency situations.</p>
                                            </div>
                                            <div class="sport-item">
                                                <i class="fas fa-user-md"></i>
                                                <h5>Health Consultation</h5>
                                                <p>Medical professionals provided personalized health advice and answered queries about blood-related health concerns and preventive care.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Key Initiatives</h3>
                                <ol class="modal-list">
                                    <li><strong>Peer Counseling Program:</strong> Trained student volunteers providing confidential support</li>
                                    <li><strong>Mental Health Awareness Campaigns:</strong> Regular workshops and seminars on stress management</li>
                                    <li><strong>Academic Support Services:</strong> Tutoring, study groups, and time management workshops</li>
                                    <li><strong>Wellness Activities:</strong> Yoga sessions, meditation workshops, and recreational events</li>
                                    <li><strong>Crisis Support:</strong> Immediate assistance for students facing emergencies</li>
                                </ol>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Executive Body</h3>
                                <ol class="modal-list">
                                    <li><strong>Society CP:</strong> Abdul Majeed</li>
                                    <li><strong>Mentors:</strong> Mehik Ikram, Saqib Ullah, Sana Ullah, Naveed Ahmad, Yusra Mukhtiar, Fazal Hussain, Fayaz ur Rehman</li>
                                    <li><strong>President:</strong> Usman Alam</li>
                                    <li><strong>Co-President:</strong> </li>
                                    <li><strong>General Secretary:</strong> Hamzullah</li>
                                    <li><strong>Finance Secretary:</strong> Habib Ullah</li>
                                    <li><strong>Media and Communication Secretary:</strong> Abdullah</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <style>
                    /* Events Section Styling - Same as other societies */
                    .events-highlight {
                        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                        border-radius: 12px;
                        padding: 25px;
                        border-left: 5px solid #3e4095;
                        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
                    }

                    .main-event {
                        background: white;
                        padding: 20px;
                        border-radius: 10px;
                        margin-bottom: 25px;
                        border: 1px solid #e0e0e0;
                    }

                    .main-event h4 {
                        color: #3e4095;
                        margin-bottom: 12px;
                        font-size: 1.3rem;
                        display: flex;
                        align-items: center;
                        gap: 10px;
                    }

                    .main-event h4 i {
                        color: #ff6b6b;
                        /* Red color for blood */
                    }

                    .main-event p {
                        color: #555;
                        line-height: 1.7;
                        margin-bottom: 0;
                    }

                    .sports-events h4 {
                        color: #3e4095;
                        margin-bottom: 20px;
                        font-size: 1.3rem;
                        display: flex;
                        align-items: center;
                        gap: 10px;
                    }

                    .sports-events h4 i {
                        color: #4ecdc4;
                    }

                    .sports-grid {
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                        gap: 20px;
                    }

                    .sport-item {
                        background: white;
                        padding: 20px;
                        border-radius: 10px;
                        text-align: center;
                        transition: transform 0.3s ease, box-shadow 0.3s ease;
                        border: 1px solid #e0e0e0;
                    }

                    .sport-item:hover {
                        transform: translateY(-5px);
                        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
                    }

                    .sport-item i {
                        font-size: 2.5rem;
                        color: #3e4095;
                        margin-bottom: 15px;
                    }

                    .sport-item h5 {
                        color: #2c3e50;
                        margin-bottom: 10px;
                        font-size: 1.2rem;
                    }

                    .sport-item p {
                        color: #666;
                        font-size: 0.95rem;
                        line-height: 1.5;
                        margin-bottom: 0;
                    }

                    /* Responsive design */
                    @media (max-width: 768px) {
                        .sports-grid {
                            grid-template-columns: 1fr;
                        }

                        .events-highlight {
                            padding: 15px;
                        }
                    }
                </style>
                <div id="webModal" class="content-modal">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title">Web Society</h2>
                            <button class="modal-close" onclick="closeModal('webModal')">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="modal-image-container">
                                <img src="assets/img/all-img/Math3.webp" alt="Web Society" class="modal-image">
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Introduction</h3>
                                <p class="modal-text">The Web Society at Northern University is a student-led organization dedicated to fostering interest and expertise in web development, UI/UX design, and modern web technologies. Our goal is to create a collaborative environment where students can explore the latest trends in web design and development.</p>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Vision</h3>
                                <div class="highlight-box">
                                    <p class="modal-text">To become a leading student organization that empowers Northern University students to excel in web development and design, driving creativity and technological advancement.</p>
                                </div>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Mission</h3>
                                <ol class="modal-list">
                                    <li>Promote and enhance understanding of web development, UI/UX design, and related technologies</li>
                                    <li>Provide a platform for students to improve their skills through hands-on workshops and competitions</li>
                                    <li>Foster a community of innovation and continuous learning</li>
                                    <li>Support career growth by offering networking opportunities and professional resources</li>
                                </ol>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Activity List</h3>
                                <table class="modal-table">
                                    <thead>
                                        <tr>
                                            <th>Sr.</th>
                                            <th>Activity</th>
                                            <th>Venue / Date</th>
                                            <th>Resource Person</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1.</td>
                                            <td>Workshop on Front End Technologies</td>
                                            <td>Lab 1 / 12-12-2024</td>
                                            <td>Muhammad Ali</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Executive Body</h3>
                                <ol class="modal-list">
                                    <li><strong>Society CP:</strong> Muhammad Ali</li>
                                    <li><strong>
                                            Mentor:
                                        </strong>Abdul Rehman, Muhammad Athar</li>
                                    <li><strong>President:</strong>Muhammad Fareed</li>
                                    <li><strong>Co-President:</strong>Momina Imtiaz</li>
                                    <li><strong>General secretary:</strong>Muhammad Arshan</li>
                                </ol>

                            </div>
                        </div>
                    </div>
                </div>

                <div id="womenModal" class="content-modal">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title">Women Empowerment Society</h2>
                            <button class="modal-close" onclick="closeModal('womenModal')">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="modal-image-container">
                                <div class="modal-image-grid">
                                    <img src="assets/img/students.webp" alt="Women Empowerment" class="modal-image">
                                    <img src="assets/img/women empowerment-2.webp" alt="Women Empowerment Event" class="modal-image">
                                </div>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Introduction</h3>
                                <p class="modal-text">The Women Empowerment Society at Northern University is dedicated to creating an inclusive, supportive, and empowering environment for all individuals who seek to foster gender equality and women's rights. Through various events, workshops, and initiatives, our society aims to engage and inspire students to be active advocates for positive change.</p>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Vision</h3>
                                <div class="highlight-box">
                                    <p class="modal-text">Our vision is to create a world where all women have the freedom, opportunities, and resources to realize their full potential. We strive for a society where gender equality is the norm, not the exception.</p>
                                </div>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Mission</h3>
                                <ol class="modal-list">
                                    <li>Provide a safe and supportive space for women and allies to share experiences, learn, and grow</li>
                                    <li>Organize educational, social, and cultural activities that challenge stereotypes</li>
                                    <li>Collaborate with other student societies and external groups to create a broader network of support</li>
                                    <li>Empower female students to take leadership roles in all areas of life</li>
                                </ol>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Events for Students Week</h3>
                                <table class="modal-table">
                                    <thead>
                                        <tr>
                                            <th>Sr.</th>
                                            <th>Event</th>
                                            <th>Description</th>
                                            <th>Date/Time/Venue</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1.</td>
                                            <td>Artistic Expression and Creativity Exhibition</td>
                                            <td>Display of creative work by students</td>
                                            <td>10-12-2024/Tuesday/9am to 1pm/Omer Sawar Block</td>
                                        </tr>
                                        <tr>
                                            <td>2.</td>
                                            <td>Overcoming Imposter Syndrome Workshop</td>
                                            <td>Talkshow, seminar and students' performance (skit)</td>
                                            <td>11-12-2024/Wednesday/11am to 1pm/Auditorium</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="modal-section">
                                <h3 class="modal-section-title">Executive Body</h3>
                                <ol class="modal-list">
                                    <li><strong>Society CP:</strong> Dr. Shumaila Malik</li>
                                    <li><strong>Mentors:</strong> Ms. Mehik Ikram, Ms. Yusra Mukhtar, Ms. Kainat Khan, Ms. Ayla Usman, Ms. Umaima, Ms. Shandana</li>
                                    <li><strong>President:</strong> Ms. Ayesha Aftab</li>
                                    <li><strong>Co-President:</strong> Ms. Aqsa</li>
                                    <li><strong>General Secretary:</strong> Ms. Saima</li>
                                    <!-- <li><strong>Members:</strong> Ms. Kianat Khan, Ms. Ayla Usman, Ms. Umaima, Ms. Shandana</li> -->
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Students Week Content -->
                <div id="students-week-content" class="container hidden">
                    <div id="students-week" class="content col-lg-11">
                        <div class="schedule-section">
                            <div class="schedule-header">
                                <h2 class="schedule-title">Students Week Schedule</h2>
                                <!-- <p class="schedule-subtitle">Pre-Student Week Fall 2025</p> -->
                                <p class="schedule-subtitle">December 3rd to December 14th, 2025</p>
                                <p class="schedule-subtitle"><strong>Timing:</strong> 8:30 AM to 3:15 PM Daily</p>
                            </div>

                            <!-- Wednesday, December 3rd, 2025 -->
                            <div class="day-schedule">
                                <h3 class="day-title">Wednesday, December 3rd, 2025</h3>

                                <div class="society-events">
                                    <h4 class="society-name">CULTURAL SOCIETY</h4>
                                    <ol class="event-list">
                                        <li class="event-item">
                                            <span class="event-time">Full Day</span>
                                            Cultural Day Celebration
                                        </li>
                                    </ol>
                                </div>

                                <div class="society-events">
                                    <h4 class="society-name">SPORTS SOCIETY</h4>
                                    <ol class="event-list">
                                        <li class="event-item">
                                            <span class="event-time">Full Day</span>
                                            PCUF Sports Event
                                        </li>
                                    </ol>
                                </div>
                            </div>

                            <!-- Monday, December 8th, 2025 -->
                            <div class="day-schedule">
                                <h3 class="day-title">Monday, December 8th, 2025</h3>

                                <div class="society-events">
                                    <h4 class="society-name">PROGRAMMING & DATABASE SOCIETY</h4>
                                    <ol class="event-list">
                                        <li class="event-item">
                                            <span class="event-time">9:00 AM - 10:00 AM</span>
                                            Programming Competition
                                            <span class="event-location">Computer Lab</span>
                                        </li>
                                    </ol>
                                </div>

                                <div class="society-events">
                                    <h4 class="society-name">AI SOCIETY</h4>
                                    <ol class="event-list">
                                        <li class="event-item">
                                            <span class="event-time">10:15 AM - 11:15 AM</span>
                                            AI Workshop
                                            <span class="event-location">Lab 1</span>
                                        </li>
                                    </ol>
                                </div>

                                <div class="society-events">
                                    <h4 class="society-name">WEB SOCIETY</h4>
                                    <ol class="event-list">
                                        <li class="event-item">
                                            <span class="event-time">11:30 AM - 12:30 PM</span>
                                            Web Development Competition
                                            <span class="event-location">Lab 4</span>
                                        </li>
                                    </ol>
                                </div>

                                <div class="society-events">
                                    <h4 class="society-name">WOMEN EMPOWERMENT SOCIETY</h4>
                                    <ol class="event-list">
                                        <li class="event-item">
                                            <span class="event-time">12:45 PM - 1:45 PM</span>
                                            Treasure Hunt Event
                                        </li>
                                        <li class="event-item">
                                            <span class="event-time">Throughout the Day</span>
                                            Physical Games: Table Tennis, Badminton, Cricket, Tug of War
                                        </li>
                                    </ol>
                                </div>

                                <div class="society-events">
                                    <h4 class="society-name">STUDENT WELFARE SOCIETY</h4>
                                    <ol class="event-list">
                                        <li class="event-item">
                                            <span class="event-time">Throughout the Day</span>
                                            Blood Group Testing Camp
                                        </li>
                                    </ol>
                                </div>

                                <div class="society-events">
                                    <h4 class="society-name">SPORTS SOCIETY</h4>
                                    <ol class="event-list">
                                        <li class="event-item">
                                            <span class="event-time">9:00 AM - 3:15 PM</span>
                                            All Day Sports Activities:
                                        </li>
                                        <li class="event-item event-sublist"> Cricket (First Round)</li>
                                        <li class="event-item event-sublist"> Volleyball</li>
                                        <li class="event-item event-sublist"> Badminton</li>
                                        <li class="event-item event-sublist"> Table Tennis</li>
                                        <li class="event-item event-sublist"> Ludo Tournament</li>
                                        <li class="event-item event-sublist"> Chess Competition</li>
                                        <li class="event-item event-sublist"> Spoon Racing</li>
                                    </ol>
                                </div>
                            </div>

                            <!-- Tuesday, December 9th, 2025 -->
                            <div class="day-schedule">
                                <h3 class="day-title">Tuesday, December 9th, 2025</h3>

                                <div class="society-events">
                                    <h4 class="society-name">PROGRAMMING & DATABASE SOCIETY</h4>
                                    <ol class="event-list">
                                        <li class="event-item">
                                            <span class="event-time">8:30 AM - 9:30 AM</span>
                                            Database Competition
                                            <span class="event-location">Lab 1</span>
                                        </li>
                                        <li class="event-item">
                                            <span class="event-time">9:45 AM - 10:45 AM</span>
                                            Cryptography Challenge
                                            <span class="event-location">Lab 4</span>
                                        </li>
                                    </ol>
                                </div>

                                <div class="society-events">
                                    <h4 class="society-name">ENVIRONMENTAL & HEALTH SOCIETY</h4>
                                    <ol class="event-list">
                                        <li class="event-item">
                                            <span class="event-time">11:00 AM - 11:50 AM</span>
                                            Eco-Race Challenge
                                        </li>
                                        <li class="event-item">
                                            <span class="event-time">To be Announced</span>
                                            World Thalassemia Day Awareness Program
                                        </li>
                                    </ol>
                                </div>

                                <div class="society-events">
                                    <h4 class="society-name">RELIGIOUS SOCIETY</h4>
                                    <ol class="event-list">
                                        <li class="event-item">
                                            <span class="event-time">12:00 PM - 12:50 PM</span>
                                            Seerat-un-Nabi Competition
                                        </li>
                                    </ol>
                                </div>

                                <div class="society-events">
                                    <h4 class="society-name">DRAMA SOCIETY</h4>
                                    <ol class="event-list">
                                        <li class="event-item">
                                            <span class="event-time">1:00 PM - 2:00 PM</span>
                                            Shakespeare Play: "The Merchant of Venice"
                                            <span class="event-location">Auditorium</span>
                                        </li>
                                    </ol>
                                </div>

                                <div class="society-events">
                                    <h4 class="society-name">WEB SOCIETY</h4>
                                    <ol class="event-list">
                                        <li class="event-item">
                                            <span class="event-time">2:15 PM - 3:15 PM</span>
                                            Web Design Competition
                                        </li>
                                    </ol>
                                </div>

                                <div class="society-events">
                                    <h4 class="society-name">SPORTS SOCIETY</h4>
                                    <ol class="event-list">
                                        <li class="event-item">
                                            <span class="event-time">9:00 AM - 3:15 PM</span>
                                            Faculty, Students, and Administration Sports Games
                                        </li>
                                    </ol>
                                </div>
                            </div>

                            <!-- Wednesday, December 10th, 2025 -->
                            <div class="day-schedule">
                                <h3 class="day-title">Wednesday, December 10th, 2025</h3>
                                <div class="society-events">
                                    <p class="event-item notice">Regular Academic Classes as per Schedule</p>
                                </div>
                            </div>

                            <!-- Thursday, December 11th, 2025 -->
                            <div class="day-schedule">
                                <h3 class="day-title">Thursday, December 11th, 2025</h3>

                                <div class="society-events">
                                    <h4 class="society-name">ADVENTURE SOCIETY</h4>
                                    <ol class="event-list">
                                        <li class="event-item">
                                            <span class="event-time">Full Day</span>
                                            Adventure Trip
                                        </li>
                                    </ol>
                                </div>
                            </div>

                            <!-- Friday, December 12th, 2025 -->
                            <div class="day-schedule">
                                <h3 class="day-title">Friday, December 12th, 2025</h3>

                                <div class="society-events">
                                    <h4 class="society-name">ENVIRONMENTAL & HEALTH SOCIETY</h4>
                                    <ol class="event-list">
                                        <li class="event-item">
                                            <span class="event-time">8:30 AM - 9:30 AM</span>
                                            Recycled Creativity Contest: Fashion Show & Sports Gear Display
                                        </li>
                                    </ol>
                                </div>

                                <div class="society-events">
                                    <h4 class="society-name">MATHEMATICAL SOCIETY</h4>
                                    <ol class="event-list">
                                        <li class="event-item">
                                            <span class="event-time">9:45 AM - 10:45 AM</span>
                                            Mathematics Seminar
                                            <span class="event-location">Seminar Hall</span>
                                        </li>
                                    </ol>
                                </div>

                                <div class="society-events">
                                    <h4 class="society-name">DEBATING SOCIETY</h4>
                                    <ol class="event-list">
                                        <li class="event-item">
                                            <span class="event-time">11:00 AM - 1:00 PM</span>
                                            Debate Competition: "Artificial Intelligence: Blessing or Curse?"
                                        </li>
                                        <li class="event-item">
                                            <span class="event-time">11:00 AM - 1:00 PM</span>
                                            English and Urdu Debate Sessions
                                        </li>
                                        <li class="event-item">
                                            <span class="event-location" style="font-style: italic; color: #555;">
                                                موضوع: مصنوعی ذہانت: رحمت یا زحمت؟
                                            </span>
                                        </li>
                                    </ol>
                                </div>

                                <div class="society-events">
                                    <h4 class="society-name">EDUCATION SOCIETY</h4>
                                    <ol class="event-list">
                                        <li class="event-item">
                                            <span class="event-time">2:00 PM</span>
                                            Educational Seminar
                                            <span class="event-location">Auditorium</span>
                                        </li>
                                    </ol>
                                </div>

                                <div class="society-events">
                                    <h4 class="society-name">SPORTS SOCIETY</h4>
                                    <ol class="event-list">
                                        <li class="event-item">
                                            <span class="event-time">Throughout the Day</span>
                                            Sports Championship Finals
                                        </li>
                                    </ol>
                                </div>
                            </div>

                            <!-- Sunday, December 14th, 2025 -->
                            <div class="day-schedule">
                                <h3 class="day-title">Sunday, December 14th, 2025</h3>

                                <div class="society-events">
                                    <h4 class="society-name">EDUCATION SOCIETY</h4>
                                    <ol class="event-list">
                                        <li class="event-item">
                                            <span class="event-time">10:30 AM</span>
                                            Educational Seminar
                                            <span class="event-location">Seminar Hall</span>
                                        </li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- Societies Rules Content -->
                <div id="societies-rules-content" class="container hidden">
                    <div id="societies-rules" class="content col-lg-11">
                        <h2 class="blue main-head">Societies Rules & Regulations</h2>

                        <div class="team-profile">
                            <div class="profile-intro">
                                <style>
                                    /* PREVENT ALL TEXT SELECTION AND HIGHLIGHTING */
                                    .profile-intro,
                                    .rule-section,
                                    .rule-section-title,
                                    .sub-points,
                                    .rules-list {
                                        -webkit-user-select: none !important;
                                        -moz-user-select: none !important;
                                        -ms-user-select: none !important;
                                        user-select: none !important;
                                        cursor: default !important;
                                    }

                                    /* PREVENT BLUE TAP HIGHLIGHT ON MOBILE */
                                    .profile-intro * {
                                        -webkit-tap-highlight-color: transparent !important;
                                        tap-highlight-color: transparent !important;
                                    }

                                    /* ALLOW TEXT SELECTION ONLY IN PARAGRAPHS */
                                    .rule-section p,
                                    .sub-points li,
                                    .rules-list li {
                                        -webkit-user-select: text !important;
                                        -moz-user-select: text !important;
                                        -ms-user-select: text !important;
                                        user-select: text !important;
                                        cursor: text !important;
                                    }

                                    /* PREVENT BLUE BACKGROUND ON CLICK */
                                    .rule-section-title:active,
                                    .rule-section-title:focus,
                                    .sub-points li:active,
                                    .sub-points li:focus,
                                    .rules-list li:active,
                                    .rules-list li:focus {
                                        background-color: transparent !important;
                                        outline: none !important;
                                    }

                                    .rule-section-title {
                                        font-size: 1.4rem;
                                        color: #3e4095;
                                        margin-bottom: 15px;
                                        padding-bottom: 8px;
                                        border-bottom: 2px solid #3e4095;
                                        font-weight: 600;
                                        font-family: 'Poppins', sans-serif;
                                        cursor: default !important;
                                    }

                                    .rule-section-title.mt-4 {
                                        margin-top: 2rem !important;
                                    }

                                    /* Make sure sub-points are properly styled */
                                    .sub-points {
                                        list-style-type: none;
                                        padding-left: 20px;
                                        margin-top: 10px;
                                        margin-bottom: 15px;
                                        cursor: default !important;
                                    }

                                    .sub-points li {
                                        position: relative;
                                        padding-left: 25px;
                                        margin-bottom: 8px;
                                        line-height: 1.6;
                                        color: #333;
                                        cursor: text !important;
                                    }

                                    .sub-points li:before {
                                        content: "•";
                                        color: #3e4095;
                                        font-weight: bold;
                                        position: absolute;
                                        left: 0;
                                        font-size: 1.2rem;
                                    }

                                    .rule-section p {
                                        margin-bottom: 10px;
                                        line-height: 1.6;
                                        color: #333;
                                        cursor: text !important;
                                    }

                                    .rule-section p strong {
                                        color: #3e4095;
                                    }

                                    /* Rules list styling */
                                    .rules-list {
                                        list-style-type: none;
                                        padding-left: 20px;
                                        cursor: default !important;
                                    }

                                    .rules-list li {
                                        position: relative;
                                        padding-left: 25px;
                                        margin-bottom: 10px;
                                        line-height: 1.6;
                                        color: #333;
                                        cursor: text !important;
                                    }

                                    .rules-list li:before {
                                        content: "✓";
                                        color: #3e4095;
                                        font-weight: bold;
                                        position: absolute;
                                        left: 0;
                                        font-size: 1.1rem;
                                    }
                                </style>

                                <!-- 1. Chairperson of a Society -->
                                <h4 class="rule-section-title" onclick="return false;">1. Chairperson of a Society</h4>

                                <div class="rule-section">
                                    <p><strong>a.</strong> The Chairperson serves as the team leader of a Society and its associated mentors.</p>

                                    <p><strong>b.</strong> The Chairperson acts as the primary point of contact with Student Affairs.</p>

                                    <p><strong>c.</strong> The Chairperson is responsible for all activities and events of their respective society.</p>

                                    <ol class="sub-points">
                                        <li>The Chairperson must submit a finalized list of their Society's event dates to Student Affairs 20 days before the start of the Fall Semester.</li>
                                    </ol>

                                    <p><strong>d.</strong> Upon finalization of an event plan, the Chairperson must submit the Event Requisition to Student Affairs via email.</p>

                                    <ol class="sub-points">
                                        <li>Student Affairs must receive the email at least 3 working days before the proposed event date.</li>
                                        <li>Student Affairs will respond to the requisition via email within 3 working days.</li>
                                        <li>Student Affairs will forward the email to the Registrar Office for approval or disapproval.</li>
                                        <li>If an event is disapproved, the Chairperson may contact the Registrar Office, then the Pro-Rector for reconsideration.</li>
                                        <li>Funds for approved events will be released only after official approval.</li>
                                        <li>Each Chairperson must ensure their attendance in all Society meetings, activities, and events.</li>
                                        <li>Manual entry fees or participation fees are strictly prohibited.</li>
                                        <li>Entry or participation fees must be collected using official entry pass receipt books provided by Student Affairs.</li>
                                        <li>Expense records without proper bills are strongly discouraged. In such cases, the Chairperson must provide detailed explanations to the Finance Committee.</li>
                                        <li>Maintaining accurate records of entry pass receipt books is mandatory, and these must be submitted to the Northern University Finance Committee Chairperson along with closing sheets.</li>
                                    </ol>

                                    <p><strong>e.</strong> An individual may serve as Chairperson for only one society at any given time.</p>

                                    <p><strong>f.</strong> The Chairperson must compile a detailed report on each mentor's contributions to society events by the end of the academic year and submit it to Student Affairs via email.</p>

                                    <ol class="sub-points">
                                        <li>Student Affairs will compile a KPI-based report identifying the top three societies.</li>
                                        <li>Student Affairs, along with two additional observers and the Registrar Office, will present this report to the Pro-Rector at year-end for final determination of top societies.</li>
                                    </ol>

                                    <p><strong>g.</strong> Procedure for Changing Society Chairperson:</p>

                                    <ol class="sub-points">
                                        <li>If two-thirds of society mentors vote for a change in Chairperson, voting may be conducted among society mentors.</li>
                                        <li>A new Chairperson may be appointed if supported by a two-thirds majority of society mentors.</li>
                                        <li>A representative from Student Affairs must be present during meetings concerning Chairperson appointment.</li>
                                        <li>Society Chairperson changes are limited to once per year unless otherwise directed by Student Affairs, Registrar Office, or Pro-Rector Office.</li>
                                    </ol>
                                </div>

                                <!-- 2. Event Logistics and Procedures -->
                                <h4 class="rule-section-title mt-4" onclick="return false;">2. Event Logistics and Procedures</h4>

                                <div class="rule-section">
                                    <p><strong>a.</strong> Society Registration:</p>

                                    <ol class="sub-points">
                                        <li>Chairpersons must ensure their Society's registration desk is operational during the first week of classes in both Fall and Spring semesters.</li>
                                        <li>Chairpersons must document member details (NUN #, Name, Phone #, Semester #, Section) in an Excel sheet and submit it to Student Affairs via email by the end of the sixth week of each semester.</li>
                                    </ol>

                                    <p><strong>b.</strong> The Social Media Manager will distribute Northern University's Brand Guidelines to Society Chairpersons via email.</p>

                                    <p><strong>c.</strong> Societies requiring design assistance should contact the Social Media Manager.</p>

                                    <ol class="sub-points">
                                        <li>Design requests must be submitted at least 4 working days before the required deadline.</li>
                                    </ol>

                                    <p><strong>d.</strong> Banner Design:</p>

                                    <ol class="sub-points">
                                        <li>Finalized banner designs must be submitted to Student Affairs at least 4 working days before the event for printing.</li>
                                        <li>Student Affairs will forward designs to printers after Social Media Manager approval.</li>
                                        <li>If design modifications are required, Student Affairs will contact the Society Chairperson.</li>
                                        </uo>

                                        <p><strong>e.</strong> Photography and Videography:</p>

                                        <ol class="sub-points">
                                            <li>Student Affairs will designate personnel for event photography and videography.</li>
                                            <li>Designated personnel will submit all media to Student Affairs for archiving in Google Drive.</li>
                                            <li>Chairpersons may request event media from Student Affairs.</li>
                                            <li>Media content will not be distributed directly to students.</li>
                                            <li>Chairpersons should not request media directly from photography personnel.</li>
                                        </ol>
                                </div>

                                <!-- 3. Student Involvement in Societies -->
                                <h4 class="rule-section-title mt-4" onclick="return false;">3. Student Involvement in Societies</h4>

                                <div class="rule-section">
                                    <p><strong>a.</strong> Students may join multiple societies starting from their first semester.</p>

                                    <ol class="sub-points">
                                        <li>Membership forms are available at Reception or from the respective Society Chairperson.</li>
                                    </ol>

                                    <p><strong>b.</strong> Students may participate in events organized by any society.</p>

                                    <p><strong>c.</strong> Students may serve on the Executive Committee of only one society at a time.</p>

                                    <ol class="sub-points">
                                        <li>Executive Committee positions include: President, Vice President, and Secretary.</li>
                                        <li>The Society Chairperson may redefine Executive Committee roles as needed.</li>
                                        <li>Society Chairpersons must ensure event organizer cards are available in the Administration Office during events.</li>
                                    </ol>
                                </div>

                                <!-- 4. Prohibited and Banned Activities -->
                                <h4 class="rule-section-title mt-4" onclick="return false;">4. Prohibited and Banned Activities</h4>

                                <div class="rule-section">
                                    <ol class="sub-points">
                                        <li>The Pro-Rector or Registrar Office may cancel or ban any event without justification.</li>
                                        <li>Events with political themes or extremist religious content are strictly prohibited.</li>
                                        <li>Activities promoting negative sentiments toward any religion, culture, or creating conflict are strictly banned.</li>
                                        <li>Elections or voting for "Mr. Northern University" and "Mrs. Northern University" are temporarily suspended.</li>
                                    </ol>
                                </div>
                            </div>
                        </div>

                        <!-- General Guidelines Section -->
                        <div class="mt-5">
                            <h3 class="rule-section-title" onclick="return false;">General Guidelines</h3>
                            <ol class="rules-list" style="margin-top: 15px;">
                                <li>All societies must be registered with the Student Affairs Office.</li>
                                <li>Each society must have a faculty advisor approved by the university administration.</li>
                                <li>Society activities must not conflict with academic schedules and priorities.</li>
                                <li>All events require Student Affairs Office approval at least two weeks in advance.</li>
                                <li>Societies must maintain accurate financial records and submit annual reports.</li>
                                <li>Membership is open to all registered Northern University students.</li>
                                <li>Societies must promote inclusivity, diversity, and respect for all members.</li>
                                <li>Fundraising activities require prior approval from Student Affairs.</li>
                                <li>Societies must adhere to Northern University's code of conduct and ethical standards.</li>
                                <li>Regular meetings and activity records must be maintained and submitted as required.</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <script>
                    // ADD THIS JAVASCRIPT TO PREVENT ALL CLICK ISSUES
                    document.addEventListener('DOMContentLoaded', function() {
                        // Prevent all text selection on headings and section titles
                        const preventSelectionElements = document.querySelectorAll('.rule-section-title, h3.rule-section-title, h4.rule-section-title');

                        preventSelectionElements.forEach(element => {
                            // Prevent default behavior on click
                            element.addEventListener('mousedown', function(e) {
                                e.preventDefault();
                                e.stopPropagation();
                                return false;
                            });

                            element.addEventListener('click', function(e) {
                                e.preventDefault();
                                e.stopPropagation();
                                return false;
                            });

                            // Prevent touch events on mobile
                            element.addEventListener('touchstart', function(e) {
                                e.preventDefault();
                                e.stopPropagation();
                                return false;
                            });

                            element.addEventListener('touchend', function(e) {
                                e.preventDefault();
                                e.stopPropagation();
                                return false;
                            });
                        });

                        // Prevent text selection on entire section
                        document.querySelector('#societies-rules-content').addEventListener('mousedown', function(e) {
                            // Only prevent if clicking on background elements
                            if (e.target.classList.contains('profile-intro') ||
                                e.target.classList.contains('rule-section') ||
                                e.target.closest('.rule-section-title')) {
                                e.preventDefault();
                                e.stopPropagation();
                            }
                        });

                        // Disable selection completely
                        document.addEventListener('selectstart', function(e) {
                            if (e.target.closest('#societies-rules-content')) {
                                e.preventDefault();
                                return false;
                            }
                        });

                        // Prevent context menu
                        document.querySelector('#societies-rules-content').addEventListener('contextmenu', function(e) {
                            e.preventDefault();
                            return false;
                        });
                    });
                </script>
                <!-- Team Content -->
                <div id="team-content" class="container hidden">
                    <div id="team" class="content col-lg-11">
                        <h2 class="blue main-head">Our Team</h2>

                        <h3 class="blue mt-4">Student Affairs Leadership</h3>

                        <!-- Responsive Table Container -->
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" border="1">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Position</th>
                                        <th>Responsibilities</th>
                                        <th>Contact</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Mr. Naveed Ahmed</td>
                                        <td>Assistant Director, Student Affairs</td>
                                        <td>Overseeing all student services and activities, leadership development, student engagement</td>
                                        <td>naveed@northern.edu.pk</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Team Member Profile -->
                        <div class="team-profile">
                            <div class="profile-header">
                                <!-- <img src="assets/img/team/naveed-ahmed.jpg" alt="Mr. Naveed Ahmed" class="profile-image"> -->
                                <div class="profile-info">
                                    <h3>Mr. Naveed Ahmed</h3>
                                    <p class="designation">Assistant Director, Student Affairs</p>
                                    <p class="email"><i class="fas fa-envelope"></i> naveed@northern.edu.pk</p>
                                    <p><i class="fas fa-phone"></i>0314-9998392</p>
                                </div>
                            </div>

                            <div class="profile-intro">
                                <h4>Introduction</h4>
                                <p>As the Assistant Director of Student Affairs at Northern University, I am committed to supporting the academic, personal, and professional growth of our students. My role focuses on creating a vibrant and inclusive campus environment by coordinating student activities, facilitating communication between students and university departments, and ensuring that students receive the guidance they need throughout their academic journey.</p>

                                <p>I work closely with student societies, faculty mentors, and administrative teams to organize events, encourage student engagement, and promote leadership development. My goal is to provide every student with opportunities to explore their potential, participate in meaningful campus experiences, and feel supported throughout their time at Northern University.</p>

                                <p>With a passion for student development and community building, I strive to create a campus atmosphere where every student feels valued, heard, and empowered to achieve their full potential. Whether it's through academic support, extracurricular activities, or personal guidance, I am dedicated to making Northern University a home away from home for all our students.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <style>
                    /* Mobile Responsive Styles for Team Section */
                    @media (max-width: 768px) {
                        #team-content .content {
                            padding: 15px !important;
                        }

                        #team-content .main-head {
                            font-size: 1.8rem !important;
                            text-align: center;
                            margin-bottom: 20px;
                        }

                        #team-content h3.blue {
                            font-size: 1.4rem !important;
                            text-align: center;
                            margin-bottom: 20px;
                        }

                        /* Responsive Table */
                        .table-responsive {
                            margin: 0 -15px;
                            padding: 0 15px;
                            overflow-x: auto;
                            -webkit-overflow-scrolling: touch;
                        }

                        #team-content table {
                            min-width: 650px;
                            margin-bottom: 20px;
                        }

                        #team-content th,
                        #team-content td {
                            padding: 10px 8px !important;
                            font-size: 0.85rem !important;
                            white-space: nowrap;
                        }

                        #team-content th:nth-child(3),
                        #team-content td:nth-child(3) {
                            min-width: 180px;
                            white-space: normal;
                        }

                        /* Profile Header */
                        .profile-header {
                            flex-direction: column;
                            text-align: center;
                            gap: 20px;
                            margin-bottom: 25px;
                        }

                        .profile-image {
                            width: 120px;
                            height: 120px;
                            margin: 0 auto;
                        }

                        .profile-info h3 {
                            font-size: 1.5rem;
                            margin-bottom: 8px;
                            color: #3e4095;
                        }

                        .profile-info .designation {
                            font-size: 1rem;
                            color: #666;
                            margin-bottom: 10px;
                            font-weight: 500;
                        }

                        .profile-info .email,
                        .profile-info p {
                            font-size: 0.9rem;
                            margin-bottom: 8px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            gap: 8px;
                        }

                        .profile-info i {
                            font-size: 0.9rem;
                        }

                        /* Profile Intro */
                        .profile-intro {
                            padding: 20px;
                            margin-top: 20px;
                        }

                        .profile-intro h4 {
                            font-size: 1.3rem;
                            color: #3e4095;
                            margin-bottom: 15px;
                            padding-bottom: 10px;
                            border-bottom: 2px solid #f0f0f0;
                        }

                        .profile-intro p {
                            font-size: 0.95rem;
                            line-height: 1.7;
                            margin-bottom: 15px;
                            text-align: justify;
                        }

                        /* Team Profile Box */
                        .team-profile {
                            padding: 20px;
                            margin: 25px 0;
                        }
                    }

                    @media (max-width: 576px) {
                        #team-content .content {
                            padding: 12px !important;
                        }

                        #team-content .main-head {
                            font-size: 1.6rem !important;
                        }

                        #team-content h3.blue {
                            font-size: 1.3rem !important;
                        }

                        #team-content table {
                            min-width: 600px;
                        }

                        #team-content th,
                        #team-content td {
                            padding: 8px 6px !important;
                            font-size: 0.8rem !important;
                        }

                        .profile-info h3 {
                            font-size: 1.3rem;
                        }

                        .profile-info .designation {
                            font-size: 0.95rem;
                        }

                        .profile-info .email,
                        .profile-info p {
                            font-size: 0.85rem;
                        }

                        .profile-intro {
                            padding: 15px;
                        }

                        .profile-intro h4 {
                            font-size: 1.2rem;
                        }

                        .profile-intro p {
                            font-size: 0.9rem;
                            line-height: 1.6;
                        }

                        .team-profile {
                            padding: 15px;
                        }
                    }

                    @media (max-width: 480px) {
                        #team-content table {
                            min-width: 550px;
                        }

                        .profile-header {
                            gap: 15px;
                        }

                        .profile-image {
                            width: 100px;
                            height: 100px;
                        }

                        .profile-info h3 {
                            font-size: 1.2rem;
                        }

                        .profile-info .designation {
                            font-size: 0.9rem;
                        }

                        .profile-info .email,
                        .profile-info p {
                            font-size: 0.8rem;
                        }
                    }

                    /* For very small screens */
                    @media (max-width: 360px) {
                        #team-content .main-head {
                            font-size: 1.5rem !important;
                        }

                        #team-content h3.blue {
                            font-size: 1.2rem !important;
                        }

                        .profile-info h3 {
                            font-size: 1.1rem;
                        }

                        .profile-info .designation {
                            font-size: 0.85rem;
                        }

                        .profile-info .email,
                        .profile-info p {
                            font-size: 0.78rem;
                        }

                        .profile-intro h4 {
                            font-size: 1.1rem;
                        }

                        .profile-intro p {
                            font-size: 0.85rem;
                        }
                    }
                </style>

                <!-- Contact Content -->
                <div id="contact-content" class="container hidden">
                    <div id="contact" class="content col-lg-11">
                        <h2 class="blue main-head">Contact Us</h2>

                        <div class="contact-info-box">
                            <h3><i class="fas fa-info-circle"></i> Contact Information</h3>

                            <div class="contact-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <div class="contact-details">
                                    <strong>Office Location:</strong><br>
                                    Student Affairs Building, Ground Floor<br>
                                    Northern University Campus<br>
                                    Wattar Wali, Ziarat Kaka Sahib Road<br>
                                    Nowshera, Khyber Pakhtunkhwa
                                </div>
                            </div>

                            <div class="contact-item">
                                <i class="fas fa-phone"></i>
                                <div class="contact-details">
                                    <strong>Phone:</strong><br>
                                    0314-9998392, 616001, 616002, 616003
                                </div>
                            </div>

                            <div class="contact-item">
                                <i class="fas fa-envelope"></i>
                                <div class="contact-details">
                                    <strong>Email:</strong><br>
                                    studentaffairs@northern.edu.pk
                                </div>
                            </div>

                            <div class="contact-item">
                                <i class="fas fa-clock"></i>
                                <div class="contact-details">
                                    <strong>Office Hours:</strong><br>
                                    Monday-Friday: 8:00 AM - 6:00 PM<br>
                                    Saturday: 9:00 AM - 1:00 PM
                                </div>
                            </div>
                        </div>

                        <div class="location-map">
                            <h4><i class="fas fa-university"></i> Find Us On Campus</h4>
                            <div class="location-address">
                                <p>The Student Affairs Office is conveniently located in the Student Affairs Building on the ground floor, easily accessible from the main university entrance. Our office serves as a central hub for all student-related services and support.</p>
                            </div>

                            <h5>How to Reach Us:</h5>
                            <ul>
                                <li>From Main Gate: Enter through the main gate and proceed straight to the Student Affairs Building</li>
                                <li>From Academic Blocks: Take the central walkway towards the administration area</li>
                                <li>Public Transport: Accessible via local transport routes serving the Nowshera area</li>
                            </ul>
                        </div>

                        <div class="team-profile mt-4">
                            <div class="profile-intro">
                                <h4><i class="fas fa-headset"></i> Need Immediate Assistance?</h4>
                                <p>For urgent matters or immediate assistance, students can visit our office during regular hours or contact us via phone or email. We are committed to responding to all inquiries within 24 hours during weekdays.</p>

                                <p><strong>Emergency Contact:</strong> For after-hours emergencies related to student welfare, please contact the university security office at +92-923-616010.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- WhatsApp Icon -->
    <a href="https://wa.me/+923115373846" class="whatsapp-icon" target="_blank" title="Chat with us on WhatsApp">
        <img src="assets1/icons/whatsapp1.png" alt="WhatsApp">
    </a>

    <!-- WhatsApp Float Button -->
    <a href="https://wa.me/+923115373846" class="whatsapp-float" target="_blank" title="Chat with us on WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>

    <?php include 'footer.php'; ?>

    <!-- JavaScript Files-->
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
    <script src="assets/js/main.js"></script>

    <script>
        function hideLoader() {
            $('.preloader').fadeOut(100);
        }

        $(document).ready(function() {
            setTimeout(hideLoader, 200);

            // Activate the 'intro' list item and show its content by default
            const introListItem = $("ul li[data-target='intro']");
            introListItem.addClass('active').css({
                'background-color': '#3e4095',
                'color': 'white',
            });

            // Show the intro content by default
            $("#intro-content").show();

            // Smooth scroll to the intro content on page load
            $('html, body').animate({
                scrollTop: $("#intro-content").offset().top - 150
            }, 500);

            $("ul li").click(function() {
                var targetId = $(this).data("target");

                // Remove 'active' class from all list items within the same ul
                $(this).siblings().removeClass('active');
                $(this).siblings().css({
                    'background-color': 'transparent',
                    'color': '#3e4095'
                });

                $(this).addClass('active');
                $(this).css({
                    'background-color': '#3e4095',
                    'color': 'white',
                });

                $(".content").hide();
                $(".info-table").show();
                $("#" + targetId).show().attr('aria-current', 'true');
                $("#" + targetId + "-content").show();

                // Smooth scrolling to the top of the content section
                $('html, body').animate({
                    scrollTop: $("#" + targetId + "-content").offset().top - 150
                }, 500);

                // Initialize fade-in animations when societies section is shown
                if (targetId === 'societies') {
                    setTimeout(() => {
                        const observerOptions = {
                            threshold: 0.1,
                            rootMargin: '0px 0px -50px 0px'
                        };

                        const observer = new IntersectionObserver(function(entries) {
                            entries.forEach(entry => {
                                if (entry.isIntersecting) {
                                    entry.target.classList.add('visible');
                                }
                            });
                        }, observerOptions);

                        document.querySelectorAll('.fade-in').forEach(el => {
                            observer.observe(el);
                        });
                    }, 300);
                }

                return false;
            });
        });

        // Modal Functions
        function openModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        }

        // Close modal on outside click
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.content-modal').forEach(modal => {
                modal.addEventListener('click', function(e) {
                    if (e.target === this) {
                        closeModal(this.id);
                    }
                });
            });
        });

        // Close modal on ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.content-modal.active').forEach(modal => {
                    closeModal(modal.id);
                });
            }
        });

        // Prevent card click from opening modal when clicking on links
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.society-card-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.stopPropagation();
                });
            });
        });

        // Preloader
        window.addEventListener('load', function() {
            setTimeout(function() {
                document.querySelector('.preloader').classList.add('fade-out');
            }, 500);
        });

        // Scroll Animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-in').forEach(el => {
            observer.observe(el);
        });
    </script>
    <script>
        // Update the existing closeModal function
        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.remove('active');
                document.body.style.overflow = 'auto';

                // Check if we came from index.php with a society parameter
                const urlParams = new URLSearchParams(window.location.search);
                const cameFromIndex = urlParams.get('society');

                // If modal was opened from index.php, redirect back to index.php
                if (cameFromIndex) {
                    // Delay redirect to allow modal animation to complete
                    setTimeout(() => {
                        window.location.href = 'index.php';
                    }, 300);
                }
            }
        }

        // Update the ESC key handler
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.content-modal.active').forEach(modal => {
                    closeModal(modal.id);
                });
            }
        });

        // Update outside click handler
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.content-modal').forEach(modal => {
                modal.addEventListener('click', function(e) {
                    if (e.target === this) {
                        closeModal(this.id);
                    }
                });
            });
        });

        // Keep the existing URL parameter handling (from previous code)
        function handleURLParameters() {
            const urlParams = new URLSearchParams(window.location.search);
            const societyParam = urlParams.get('society');

            if (!societyParam) return;

            const validSocieties = [
                'adventureModal', 'aiModal', 'culturalModal', 'debateModal',
                'dramaModal', 'environmentModal', 'mathModal', 'programModal',
                'welfareModal', 'webModal', 'womenModal'
            ];

            if (!validSocieties.includes(societyParam)) return;

            function activateSocietiesTab() {
                const societiesTab = document.querySelector('li[data-target="societies"]');
                const introTab = document.querySelector('li[data-target="intro"]');

                if (societiesTab && introTab) {
                    introTab.classList.remove('active');
                    introTab.style.backgroundColor = 'transparent';
                    introTab.style.color = '#3e4095';

                    societiesTab.classList.add('active');
                    societiesTab.style.backgroundColor = '#3e4095';
                    societiesTab.style.color = 'white';

                    const introContent = document.getElementById('intro-content');
                    if (introContent) {
                        introContent.style.display = 'none';
                    }

                    const societiesContent = document.getElementById('societies-content');
                    if (societiesContent) {
                        societiesContent.style.display = 'block';
                        societiesContent.classList.remove('hidden');

                        setTimeout(() => {
                            societiesContent.scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                        }, 300);
                    }
                }
            }

            function openSocietyModal(modalId) {
                setTimeout(() => {
                    const modal = document.getElementById(modalId);
                    if (modal) {
                        modal.classList.add('active');
                        document.body.style.overflow = 'hidden';
                    }
                }, 1000);
            }

            activateSocietiesTab();
            openSocietyModal(societyParam);
        }

        document.addEventListener('DOMContentLoaded', handleURLParameters);
    </script>
</body>

</html>