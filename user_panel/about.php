<?php
session_start();
$page_title = "Swift Express - About Our Moving Company";
$active_page = "about";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    
    <!-- Meta Tags for SEO -->
    <meta name="description" content="Learn about Swift Express - Our history, mission, values, and commitment to providing exceptional moving services since 2008.">
    <meta name="keywords" content="about Swift Express, moving company history, our mission, moving company team, company values">
    <meta name="author" content="Swift Express">
    <meta name="robots" content="index, follow">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&family=Roboto+Slab:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        /* ===== ROOT VARIABLES ===== */
        :root {
            --primary-blue: #0941BA;
            --secondary-blue: #1B5886;
            --accent-red: #DF1411;
            --accent-orange: #f85c00;
            --dark-text: #181d24;
            --light-text: #555555;
            --light-bg: #f8f9fa;
            --white: #ffffff;
            --shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
            --border-radius: 10px;
        }
        
        /* ===== DARK MODE VARIABLES ===== */
        [data-theme="dark"] {
            --primary-blue: #3b6dd1;
            --secondary-blue: #4c7ba0;
            --accent-red: #e03c3a;
            --accent-orange: #ff7026;
            --dark-text: #f0f0f0;
            --light-text: #aaaaaa;
            --light-bg: #1a1a1a;
            --white: #222222;
            --shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
        }
        
        /* ===== GLOBAL STYLES ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html {
            scroll-behavior: smooth;
        }
        
        body {
            font-family: 'Manrope', sans-serif;
            color: var(--dark-text);
            line-height: 1.6;
            overflow-x: hidden;
            background-color: var(--white);
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Roboto Slab', serif;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 1rem;
        }
        
        .section-padding {
            padding: 80px 0;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .section-title h2 {
            font-size: 2.5rem;
            margin-bottom: 15px;
            position: relative;
            display: inline-block;
        }
        
        .section-title h2:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 70px;
            height: 3px;
            background: linear-gradient(to right, var(--primary-blue), var(--accent-red));
        }
        
        .section-title p {
            color: var(--light-text);
            max-width: 600px;
            margin: 0 auto;
        }
        
        /* ===== PRELOADER ===== */
        .preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--white);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.5s ease;
        }
        
        .preloader.fade-out {
            opacity: 0;
        }
        
        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid rgba(9, 65, 186, 0.2);
            border-radius: 50%;
            border-top-color: var(--primary-blue);
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* ===== HEADER STYLES ===== */
        .main-header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            box-shadow: var(--shadow);
            transition: var(--transition);
        }
        
        [data-theme="dark"] .main-header {
            background: rgba(34, 34, 34, 0.98);
        }
        
        .header-scrolled {
            padding: 10px 0;
        }
        
        .navbar-brand img {
            max-height: 50px;
            transition: var(--transition);
        }
        
        .nav-link {
            font-weight: 600;
            padding: 0.5rem 1.2rem !important;
            color: var(--dark-text) !important;
            transition: var(--transition);
            position: relative;
        }
        
        .nav-link:hover {
            color: var(--primary-blue) !important;
        }
        
        .nav-link.active {
            color: var(--primary-blue) !important;
        }
        
        .nav-link.active:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 20%;
            width: 60%;
            height: 3px;
            background: var(--primary-blue);
            border-radius: 3px;
        }
        
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: white !important;
            border: none;
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: 600;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }
        
        .btn-primary-custom:before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            transition: left 0.5s ease;
        }
        
        .btn-primary-custom:hover:before {
            left: 100%;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(9, 65, 186, 0.3);
        }
        
        .btn-secondary-custom {
            background: linear-gradient(135deg, var(--accent-red), var(--accent-orange));
            color: white !important;
            border: none;
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: 600;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }
        
        .btn-secondary-custom:before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            transition: left 0.5s ease;
        }
        
        .btn-secondary-custom:hover:before {
            left: 100%;
        }
        
        .btn-secondary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(223, 20, 17, 0.3);
        }
        
        /* ===== ABOUT PAGE HERO ===== */
        .about-hero {
            min-height: 70vh;
            background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.8)), 
                        url('https://images.unsplash.com/photo-1579532537598-459ecdaf39cc?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            color: white;
            padding-top: 120px;
            position: relative;
            overflow: hidden;
        }
        
        .about-hero:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 70% 50%, rgba(9, 65, 186, 0.3), transparent 70%);
            z-index: 1;
        }
        
        .about-hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }
        
        .about-hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            opacity: 0;
            transform: translateY(30px);
            background: linear-gradient(to right, white, #a0c8ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .about-hero-content p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0;
            transform: translateY(30px);
            color: rgba(255, 255, 255, 0.9);
            max-width: 700px;
            margin: 0 auto 30px;
        }
        
        /* ===== COMPANY HISTORY ===== */
        .history-section {
            background: var(--white);
        }
        
        .history-timeline {
            position: relative;
            padding-left: 30px;
        }
        
        .history-timeline:before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 3px;
            background: linear-gradient(to bottom, var(--primary-blue), var(--accent-red));
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 40px;
            opacity: 0;
            transform: translateY(30px);
        }
        
        .timeline-item:last-child {
            margin-bottom: 0;
        }
        
        .timeline-year {
            position: absolute;
            left: -30px;
            top: 0;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.2rem;
            box-shadow: var(--shadow);
        }
        
        .timeline-content {
            background: var(--white);
            padding: 25px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            margin-left: 40px;
            border-left: 3px solid var(--primary-blue);
        }
        
        .timeline-content h4 {
            color: var(--primary-blue);
            margin-bottom: 10px;
        }
        
        /* ===== MISSION & VALUES ===== */
        .mission-section {
            background: var(--light-bg);
        }
        
        .mission-card {
            background: var(--white);
            padding: 40px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            text-align: center;
            height: 100%;
            transition: var(--transition);
            opacity: 0;
            transform: translateY(30px);
        }
        
        .mission-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .mission-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            transition: var(--transition);
        }
        
        .mission-card:hover .mission-icon {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 10px 20px rgba(9, 65, 186, 0.3);
        }
        
        .mission-icon i {
            font-size: 2rem;
            color: white;
        }
        
        .mission-card h3 {
            color: var(--primary-blue);
            margin-bottom: 15px;
        }
        
        /* ===== TEAM SECTION ===== */
        .team-section {
            background: var(--white);
        }
        
        .team-member {
            text-align: center;
            margin-bottom: 30px;
            opacity: 0;
            transform: translateY(30px);
        }
        
        .member-image {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            margin: 0 auto 20px;
            overflow: hidden;
            position: relative;
            box-shadow: var(--shadow);
        }
        
        .member-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .team-member:hover .member-image img {
            transform: scale(1.1);
        }
        
        .member-social {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            background: linear-gradient(transparent, rgba(9, 65, 186, 0.9));
            padding: 10px 0;
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }
        
        .team-member:hover .member-social {
            transform: translateY(0);
        }
        
        .member-social a {
            color: white;
            margin: 0 8px;
            font-size: 1rem;
            transition: var(--transition);
        }
        
        .member-social a:hover {
            color: var(--accent-orange);
            transform: translateY(-3px);
        }
        
        .member-info h4 {
            color: var(--primary-blue);
            margin-bottom: 5px;
        }
        
        .member-position {
            color: var(--accent-red);
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .member-info p {
            color: var(--light-text);
            font-size: 0.9rem;
            margin-bottom: 0;
        }
        
        /* ===== ACHIEVEMENTS ===== */
        .achievements-section {
            background: linear-gradient(135deg, rgba(9, 65, 186, 0.05), rgba(27, 88, 134, 0.05));
        }
        
        .achievement-box {
            text-align: center;
            padding: 30px;
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            transition: var(--transition);
            height: 100%;
            opacity: 0;
            transform: translateY(30px);
        }
        
        .achievement-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .achievement-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--accent-red), var(--accent-orange));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            transition: var(--transition);
        }
        
        .achievement-box:hover .achievement-icon {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 10px 20px rgba(223, 20, 17, 0.3);
        }
        
        .achievement-icon i {
            font-size: 1.8rem;
            color: white;
        }
        
        .achievement-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 10px;
        }
        
        .achievement-text {
            color: var(--dark-text);
            font-weight: 600;
        }
        
        /* ===== CTA SECTION ===== */
        .about-cta {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: white;
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }
        
        .about-cta:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 70% 30%, rgba(223, 20, 17, 0.2), transparent 70%);
            z-index: 1;
        }
        
        .about-cta-content {
            position: relative;
            z-index: 2;
            text-align: center;
            opacity: 0;
            transform: translateY(30px);
        }
        
        .about-cta-content h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }
        
        .about-cta-content p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        
        /* ===== FOOTER ===== */
        .main-footer {
            background: var(--dark-text);
            color: white;
            padding: 60px 0 20px;
        }
        
        [data-theme="dark"] .main-footer {
            background: #111111;
        }
        
        .footer-logo {
            max-height: 50px;
            margin-bottom: 20px;
        }
        
        .footer-links h5 {
            color: white;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }
        
        .footer-links h5:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background: var(--primary-blue);
        }
        
        .footer-links ul {
            list-style: none;
            padding: 0;
        }
        
        .footer-links ul li {
            margin-bottom: 10px;
        }
        
        .footer-links ul li a {
            color: #aaa;
            text-decoration: none;
            transition: var(--transition);
        }
        
        .footer-links ul li a:hover {
            color: white;
            padding-left: 5px;
        }
        
        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            margin-right: 10px;
            color: white;
            transition: var(--transition);
        }
        
        .social-icons a:hover {
            background: var(--primary-blue);
            transform: translateY(-3px);
        }
        
        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 20px;
            margin-top: 40px;
            text-align: center;
            color: #aaa;
        }
        
        /* ===== BACK TO TOP BUTTON ===== */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
            z-index: 999;
            box-shadow: var(--shadow);
        }
        
        .back-to-top.show {
            opacity: 1;
            visibility: visible;
        }
        
        .back-to-top:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(9, 65, 186, 0.3);
        }
        
        /* ===== THEME TOGGLE BUTTON ===== */
        .theme-toggle {
            position: fixed;
            bottom: 30px;
            left: 30px;
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 999;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }
        
        .theme-toggle:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(9, 65, 186, 0.3);
        }
        
        .theme-toggle i {
            font-size: 1.2rem;
        }
        
        /* ===== LOGO STYLES ===== */
        .navbar-brand {
            display: flex;
            align-items: center;
            text-decoration: none;
            padding: 0;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .logo-icon {
            color: var(--primary-blue);
            font-size: 2rem;
            transition: var(--transition);
        }
        
        .logo-text {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
        }
        
        .logo-text h2 {
            font-family: 'Roboto Slab', serif;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 0;
            font-size: 1.5rem;
        }
        
        .logo-text span {
            font-family: 'Manrope', sans-serif;
            font-size: 0.7rem;
            color: var(--light-text);
            font-weight: 500;
            letter-spacing: 1px;
        }
        
        .navbar-brand:hover .logo-icon {
            transform: rotate(-15deg) scale(1.1);
        }
        
        /* ===== RESPONSIVE ===== */
        @media (max-width: 991px) {
            .navbar-collapse {
                background: var(--white);
                padding: 20px;
                border-radius: var(--border-radius);
                box-shadow: var(--shadow);
                margin-top: 20px;
            }
            
            [data-theme="dark"] .navbar-collapse {
                background: #333;
            }
            
            .nav-link {
                padding: 10px 0 !important;
            }
            
            .nav-link.active:after {
                display: none;
            }
            
            .nav-link.active {
                color: var(--primary-blue) !important;
                font-weight: 700;
            }
            
            .mission-card {
                padding: 30px;
            }
            
            .timeline-content {
                margin-left: 30px;
            }
        }
        
        @media (max-width: 768px) {
            .about-hero-content h1 {
                font-size: 2.5rem;
            }
            
            .section-title h2 {
                font-size: 2rem;
            }
            
            .section-padding {
                padding: 60px 0;
            }
            
            .about-cta-content h2 {
                font-size: 2rem;
            }
            
            .history-timeline {
                padding-left: 20px;
            }
            
            .history-timeline:before {
                left: 10px;
            }
            
            .timeline-year {
                width: 50px;
                height: 50px;
                left: -25px;
                font-size: 1rem;
            }
        }
        
        @media (max-width: 576px) {
            .about-hero-content h1 {
                font-size: 2rem;
            }
            
            .about-hero-content p {
                font-size: 1rem;
            }
            
            .section-title h2 {
                font-size: 1.8rem;
            }
            
            .about-cta-content h2 {
                font-size: 1.8rem;
            }
            
            .back-to-top, .theme-toggle {
                width: 40px;
                height: 40px;
                bottom: 20px;
            }
            
            .back-to-top {
                right: 20px;
            }
            
            .theme-toggle {
                left: 20px;
            }
            
            .mission-card {
                padding: 25px;
            }
            
            .member-image {
                width: 150px;
                height: 150px;
            }
            
            .achievement-number {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Preloader -->
    <div class="preloader">
        <div class="spinner"></div>
    </div>
    
    <!-- Header Start -->
    <header class="main-header">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <!-- Logo -->
                <a class="navbar-brand" href="index.php">
                    <div class="logo-container">
                        <i class="fas fa-shipping-fast logo-icon"></i>
                        <div class="logo-text">
                            <h2>Swift Express</h2>
                            <span>LOGISTICS & MOVING</span>
                        </div>
                    </div>
                </a>
                
                <!-- Mobile Toggle -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                        data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <!-- Navigation Menu -->
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav mx-auto">
                        <li class="nav-item">
                            <a class="nav-link <?php echo $active_page == 'home' ? 'active' : ''; ?>" 
                               href="index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $active_page == 'tracking' ? 'active' : ''; ?>" 
                               href="tracking.php">Tracking</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $active_page == 'services' ? 'active' : ''; ?>" 
                               href="services.php">Services</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $active_page == 'about' ? 'active' : ''; ?>" 
                               href="about.php">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $active_page == 'features' ? 'active' : ''; ?>" 
                               href="features.php">Features</a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link <?php echo $active_page == 'contact' ? 'active' : ''; ?>" 
                               href="contact.php">Contact</a>
                        </li>
                    </ul>
                    
                    <!-- Auth Buttons -->
                    <div class="d-flex align-items-center">
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <!-- User is logged in -->
                            <div class="dropdown user-dropdown">
                                <button class="btn btn-primary-custom dropdown-toggle" type="button" 
                                        data-bs-toggle="dropdown">
                                    <i class="fas fa-user me-2"></i>
                                    <?php echo $_SESSION['username']; ?>
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="dashboard.php">
                                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="logout.php">
                                        <i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                                </ul>
                            </div>
                        <?php else: ?>
                            <!-- User is not logged in -->
                            <a href="login.php" class="btn btn-primary-custom me-2">
                                <i class="fas fa-sign-in-alt me-2"></i>Login
                            </a>
                            <a href="register.php" class="btn btn-secondary-custom">
                                <i class="fas fa-user-plus me-2"></i>Register
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>
    </header>
    <!-- Header End -->
    
    <!-- About Hero Section -->
    <section class="about-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="about-hero-content">
                        <h1>Our Story: Moving Lives, Building Trust</h1>
                        <p>Since 2008, Swift Express has been at the forefront of professional moving services, helping thousands of families and businesses transition smoothly to their new beginnings.</p>
                        <a href="#our-story" class="btn btn-secondary-custom me-3">
                            <i class="fas fa-history me-2"></i>Our History
                        </a>
                        <a href="#team" class="btn btn-primary-custom">
                            <i class="fas fa-users me-2"></i>Meet Our Team
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Company History Section -->
    <section id="our-story" class="history-section section-padding">
        <div class="container">
            <div class="section-title">
                <h2>Our Journey Through Time</h2>
                <p>From humble beginnings to becoming a trusted name in moving services</p>
            </div>
            
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="history-timeline">
                        <!-- Timeline Item 1 -->
                        <div class="timeline-item" data-aos="fade-up" data-aos-delay="100">
                            <div class="timeline-year">2008</div>
                            <div class="timeline-content">
                                <h4>The Beginning</h4>
                                <p>Founded by John Smith with just one moving truck and a vision to provide stress-free moving experiences. Our first office was a small garage in downtown New York.</p>
                            </div>
                        </div>
                        
                        <!-- Timeline Item 2 -->
                        <div class="timeline-item" data-aos="fade-up" data-aos-delay="200">
                            <div class="timeline-year">2012</div>
                            <div class="timeline-content">
                                <h4>Expansion Phase</h4>
                                <p>Expanded our fleet to 5 trucks and opened our first warehouse facility. Started offering packing and storage services, becoming a full-service moving company.</p>
                            </div>
                        </div>
                        
                        <!-- Timeline Item 3 -->
                        <div class="timeline-item" data-aos="fade-up" data-aos-delay="300">
                            <div class="timeline-year">2015</div>
                            <div class="timeline-content">
                                <h4>National Recognition</h4>
                                <p>Awarded "Best Moving Company in New York" by Moving Industry Association. Expanded services to neighboring states and introduced our premium moving packages.</p>
                            </div>
                        </div>
                        
                        <!-- Timeline Item 4 -->
                        <div class="timeline-item" data-aos="fade-up" data-aos-delay="400">
                            <div class="timeline-year">2018</div>
                            <div class="timeline-content">
                                <h4>Technology Integration</h4>
                                <p>Launched our online booking system and real-time tracking. Implemented advanced logistics software to optimize routes and improve efficiency by 40%.</p>
                            </div>
                        </div>
                        
                        <!-- Timeline Item 5 -->
                        <div class="timeline-item" data-aos="fade-up" data-aos-delay="500">
                            <div class="timeline-year">2023</div>
                            <div class="timeline-content">
                                <h4>Industry Leader</h4>
                                <p>Now serving over 12,500 happy customers with a fleet of 25+ vehicles and a team of 60+ professionals. Recognized as one of the top 10 moving companies in the Northeast.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Mission & Values Section -->
    <section class="mission-section section-padding">
        <div class="container">
            <div class="section-title">
                <h2>Our Mission & Values</h2>
                <p>The principles that guide everything we do at Swift Express</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="mission-card" data-aos="fade-up" data-aos-delay="100">
                        <div class="mission-icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h3>Our Mission</h3>
                        <p>To provide exceptional moving experiences through reliable service, transparent communication, and unwavering commitment to customer satisfaction.</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="mission-card" data-aos="fade-up" data-aos-delay="200">
                        <div class="mission-icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h3>Our Vision</h3>
                        <p>To become the most trusted and innovative moving company in America, setting new standards for quality and customer care in the logistics industry.</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="mission-card" data-aos="fade-up" data-aos-delay="300">
                        <div class="mission-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h3>Our Values</h3>
                        <p>Integrity, reliability, innovation, and compassion drive every decision we make and every service we provide to our valued customers.</p>
                    </div>
                                            </div>
            </div>
        </div>
    </section>
    
    <!-- Team Section -->
  
    
    <!-- Achievements Section -->
    <section class="achievements-section section-padding">
        <div class="container">
            <div class="section-title">
                <h2>Our Achievements</h2>
                <p>Numbers that speak about our commitment and success</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-3 col-sm-6">
                    <div class="achievement-box" data-aos="fade-up" data-aos-delay="100">
                        <div class="achievement-icon">
                            <i class="fas fa-smile"></i>
                        </div>
                        <div class="achievement-number">12,500+</div>
                        <div class="achievement-text">Happy Customers</div>
                    </div>
                </div>
                
                <div class="col-md-3 col-sm-6">
                    <div class="achievement-box" data-aos="fade-up" data-aos-delay="200">
                        <div class="achievement-icon">
                            <i class="fas fa-truck"></i>
                        </div>
                        <div class="achievement-number">25+</div>
                        <div class="achievement-text">Moving Vehicles</div>
                    </div>
                </div>
                
                <div class="col-md-3 col-sm-6">
                    <div class="achievement-box" data-aos="fade-up" data-aos-delay="300">
                        <div class="achievement-icon">
                            <i class="fas fa-map-marked-alt"></i>
                        </div>
                        <div class="achievement-number">15</div>
                        <div class="achievement-text">States Covered</div>
                    </div>
                </div>
                
                <div class="col-md-3 col-sm-6">
                    <div class="achievement-box" data-aos="fade-up" data-aos-delay="400">
                        <div class="achievement-icon">
                            <i class="fas fa-award"></i>
                        </div>
                        <div class="achievement-number">8</div>
                        <div class="achievement-text">Industry Awards</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section class="about-cta">
        <div class="container">
            <div class="about-cta-content" data-aos="fade-up">
                <h2>Ready to Move With Confidence?</h2>
                <p>Join thousands of satisfied customers who have trusted Swift Express with their moving needs. Get a free, no-obligation quote today!</p>
                <a href="contact.php" class="btn btn-secondary-custom me-3">
                    <i class="fas fa-calendar-alt me-2"></i>Schedule a Move
                </a>
                <a href="tel:+18005551234" class="btn btn-primary-custom">
                    <i class="fas fa-phone-alt me-2"></i>Call Now: 1-800-555-1234
                </a>
            </div>
        </div>
    </section>
    
    <!-- Footer Start -->
    <footer class="main-footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <a href="index.php" class="d-flex align-items-center mb-3 text-decoration-none">
                        <i class="fas fa-shipping-fast logo-icon me-2"></i>
                        <div class="logo-text">
                            <h2 class="text-white">Swift Express</h2>
                            <span class="text-white-50">LOGISTICS & MOVING</span>
                        </div>
                    </a>
                    <p class="text-white-50">Professional moving and logistics services with over 15 years of experience. Your trusted partner for stress-free relocation.</p>
                    <div class="social-icons mt-4">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4 mb-lg-0">
                    <div class="footer-links">
                        <h5>Quick Links</h5>
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li><a href="about.php">About Us</a></li>
                            <li><a href="services.php">Services</a></li>
                            <li><a href="tracking.php">Tracking</a></li>
                            <li><a href="contact.php">Contact Us</a></li>
                          
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <div class="footer-links">
                        <h5>Our Services</h5>
                        <ul>
                            <li><a href="services.php#residential">Residential Moving</a></li>
                            <li><a href="services.php#commercial">Commercial Moving</a></li>
                            <li><a href="services.php#packing">Packing Services</a></li>
                            <li><a href="services.php#storage">Storage Solutions</a></li>
                            <li><a href="services.php#international">International Moving</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="footer-links">
                        <h5>Contact Info</h5>
                        <ul class="contact-info">
                            <li class="mb-2">
                                <i class="fas fa-map-marker-alt me-2"></i>
                                123 Moving Street, New York, NY 10001
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-phone-alt me-2"></i>
                                <a href="tel:+18005551234">1-800-555-1234</a>
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-envelope me-2"></i>
                                <a href="mailto:info@swiftexpress.com">info@swiftexpress.com</a>
                            </li>
                            <li>
                                <i class="fas fa-clock me-2"></i>
                                Mon-Fri: 8AM-8PM, Sat: 9AM-6PM
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-0">&copy; 2024 Swift Express. All rights reserved.</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-0 text-md-end">
                            <a href="privacy.php" class="text-white-50 me-3">Privacy Policy</a>
                            <a href="terms.php" class="text-white-50">Terms of Service</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer End -->
    
    <!-- Back to Top Button -->
    <div class="back-to-top">
        <i class="fas fa-chevron-up"></i>
    </div>
    
    <!-- Theme Toggle Button -->
    <div class="theme-toggle">
        <i class="fas fa-moon"></i>
    </div>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Animation Library -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        // Wait for DOM to be fully loaded
        document.addEventListener('DOMContentLoaded', function() {
            // ===== PRELOADER =====
            window.addEventListener('load', function() {
                const preloader = document.querySelector('.preloader');
                preloader.classList.add('fade-out');
                setTimeout(() => {
                    preloader.style.display = 'none';
                }, 500);
            });

            // ===== AOS INITIALIZATION =====
            AOS.init({
                duration: 1000,
                once: true,
                offset: 100,
                delay: 100
            });

            // ===== HEADER SCROLL EFFECT =====
            const header = document.querySelector('.main-header');
            window.addEventListener('scroll', function() {
                if (window.scrollY > 50) {
                    header.classList.add('header-scrolled');
                } else {
                    header.classList.remove('header-scrolled');
                }
            });

            // ===== BACK TO TOP BUTTON =====
            const backToTopButton = document.querySelector('.back-to-top');
            window.addEventListener('scroll', function() {
                if (window.scrollY > 300) {
                    backToTopButton.classList.add('show');
                } else {
                    backToTopButton.classList.remove('show');
                }
            });

            backToTopButton.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            // ===== DARK/LIGHT THEME TOGGLE =====
            const themeToggle = document.querySelector('.theme-toggle');
            const themeIcon = themeToggle.querySelector('i');
            
            // Check for saved theme preference
            const currentTheme = localStorage.getItem('theme') || 'light';
            if (currentTheme === 'dark') {
                document.body.setAttribute('data-theme', 'dark');
                themeIcon.classList.remove('fa-moon');
                themeIcon.classList.add('fa-sun');
            }

            themeToggle.addEventListener('click', function() {
                const currentTheme = document.body.getAttribute('data-theme');
                
                if (currentTheme === 'dark') {
                    document.body.removeAttribute('data-theme');
                    localStorage.setItem('theme', 'light');
                    themeIcon.classList.remove('fa-sun');
                    themeIcon.classList.add('fa-moon');
                } else {
                    document.body.setAttribute('data-theme', 'dark');
                    localStorage.setItem('theme', 'dark');
                    themeIcon.classList.remove('fa-moon');
                    themeIcon.classList.add('fa-sun');
                }
            });

            // ===== SMOOTH SCROLLING =====
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    const href = this.getAttribute('href');
                    
                    // Only apply smooth scrolling for internal links starting with #
                    if (href.startsWith('#') && href.length > 1) {
                        e.preventDefault();
                        const targetId = href.substring(1);
                        const targetElement = document.getElementById(targetId);
                        
                        if (targetElement) {
                            const headerHeight = document.querySelector('.main-header').offsetHeight;
                            const targetPosition = targetElement.offsetTop - headerHeight;
                            
                            window.scrollTo({
                                top: targetPosition,
                                behavior: 'smooth'
                            });
                        }
                    }
                });
            });

            // ===== ANIMATE HERO CONTENT =====
            const heroContent = document.querySelector('.about-hero-content');
            const heroTitle = heroContent.querySelector('h1');
            const heroParagraph = heroContent.querySelector('p');
            const heroButtons = heroContent.querySelectorAll('.btn');

            setTimeout(() => {
                heroTitle.style.opacity = '1';
                heroTitle.style.transform = 'translateY(0)';
                
                setTimeout(() => {
                    heroParagraph.style.opacity = '1';
                    heroParagraph.style.transform = 'translateY(0)';
                    
                    setTimeout(() => {
                        heroButtons.forEach((btn, index) => {
                            setTimeout(() => {
                                btn.style.opacity = '1';
                                btn.style.transform = 'translateY(0)';
                            }, index * 100);
                        });
                    }, 200);
                }, 300);
            }, 500);

            // ===== ANIMATE TIMELINE ITEMS =====
            const timelineItems = document.querySelectorAll('.timeline-item');
            timelineItems.forEach((item, index) => {
                setTimeout(() => {
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                }, index * 200 + 1000);
            });

            // ===== ANIMATE MISSION CARDS =====
            const missionCards = document.querySelectorAll('.mission-card');
            missionCards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 150 + 800);
            });

            // ===== ANIMATE TEAM MEMBERS =====
            const teamMembers = document.querySelectorAll('.team-member');
            teamMembers.forEach((member, index) => {
                setTimeout(() => {
                    member.style.opacity = '1';
                    member.style.transform = 'translateY(0)';
                }, index * 150 + 600);
            });

            // ===== ANIMATE ACHIEVEMENT BOXES =====
            const achievementBoxes = document.querySelectorAll('.achievement-box');
            achievementBoxes.forEach((box, index) => {
                setTimeout(() => {
                    box.style.opacity = '1';
                    box.style.transform = 'translateY(0)';
                }, index * 100 + 500);
            });

            // ===== ANIMATE CTA CONTENT =====
            const ctaContent = document.querySelector('.about-cta-content');
            setTimeout(() => {
                ctaContent.style.opacity = '1';
                ctaContent.style.transform = 'translateY(0)';
            }, 1000);

            // ===== NAVBAR COLLAPSE ON CLICK (MOBILE) =====
            const navLinks = document.querySelectorAll('.nav-link');
            const navbarCollapse = document.querySelector('.navbar-collapse');
            
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth < 992) {
                        const bsCollapse = bootstrap.Collapse.getInstance(navbarCollapse);
                        if (bsCollapse) {
                            bsCollapse.hide();
                        }
                    }
                });
            });

            // ===== ADD ACTIVE CLASS TO CURRENT PAGE NAV LINK =====
            const currentPage = window.location.pathname.split('/').pop();
            navLinks.forEach(link => {
                const linkHref = link.getAttribute('href');
                if (linkHref === currentPage) {
                    link.classList.add('active');
                } else {
                    link.classList.remove('active');
                }
            });

            // ===== DROPDOWN MENU HOVER EFFECT =====
            const dropdowns = document.querySelectorAll('.dropdown');
            dropdowns.forEach(dropdown => {
                dropdown.addEventListener('mouseenter', function() {
                    this.querySelector('.dropdown-menu').classList.add('show');
                });
                
                dropdown.addEventListener('mouseleave', function() {
                    this.querySelector('.dropdown-menu').classList.remove('show');
                });
            });
        });
    </script>
</body>
</html>