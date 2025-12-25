<?php
session_start();
$page_title = "Swift Express - Our Moving Services";
$active_page = "services";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    
    <!-- Meta Tags for SEO -->
    <meta name="description" content="Explore Swift Express's comprehensive moving services - residential, commercial, packing, storage, and logistics solutions for stress-free relocation.">
    <meta name="keywords" content="moving services, residential moving, commercial relocation, packing services, storage solutions, logistics services">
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
        
        /* ===== SERVICES PAGE HERO ===== */
        .services-hero {
            min-height: 60vh;
            background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.8)), 
                        url('https://images.unsplash.com/photo-1623298317882-8e6a7d21e8b0?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            color: white;
            padding-top: 120px;
            position: relative;
            overflow: hidden;
        }
        
        .services-hero:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 70% 50%, rgba(9, 65, 186, 0.3), transparent 70%);
            z-index: 1;
        }
        
        .services-hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }
        
        .services-hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            opacity: 0;
            transform: translateY(30px);
            background: linear-gradient(to right, white, #a0c8ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .services-hero-content p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0;
            transform: translateY(30px);
            color: rgba(255, 255, 255, 0.9);
            max-width: 700px;
            margin: 0 auto 30px;
        }
        
        /* ===== COMPREHENSIVE SERVICES ===== */
        .service-detail-section {
            background: var(--white);
        }
        
        .service-detail-card {
            background: var(--white);
            border-radius: var(--border-radius);
            padding: 40px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
            transition: var(--transition);
            height: 100%;
            opacity: 0;
            transform: translateY(30px);
            border-left: 5px solid var(--primary-blue);
        }
        
        .service-detail-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .service-detail-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            transition: var(--transition);
        }
        
        .service-detail-card:hover .service-detail-icon {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 10px 20px rgba(9, 65, 186, 0.3);
        }
        
        .service-detail-icon i {
            font-size: 2rem;
            color: white;
        }
        
        .service-detail-card h3 {
            color: var(--primary-blue);
            margin-bottom: 20px;
        }
        
        .service-features {
            list-style: none;
            padding: 0;
            margin: 25px 0;
        }
        
        .service-features li {
            padding: 10px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
        }
        
        .service-features li i {
            color: var(--primary-blue);
            margin-right: 10px;
            font-size: 0.9rem;
        }
        
        .service-pricing {
            background: linear-gradient(135deg, var(--light-bg), var(--white));
            padding: 25px;
            border-radius: var(--border-radius);
            margin-top: 25px;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .service-pricing h5 {
            color: var(--primary-blue);
            margin-bottom: 15px;
        }
        
        .price-range {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--accent-red);
            margin-bottom: 10px;
        }
        
        /* ===== HOW IT WORKS ===== */
        .process-section {
            background: var(--light-bg);
        }
        
        .process-step {
            text-align: center;
            padding: 30px 15px;
            position: relative;
            opacity: 0;
            transform: translateY(30px);
        }
        
        .process-step:not(:last-child):after {
            content: '';
            position: absolute;
            top: 50%;
            right: -15px;
            width: 30px;
            height: 2px;
            background: var(--primary-blue);
            transform: translateY(-50%);
        }
        
        .step-number {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 1.5rem;
            font-weight: 700;
        }
        
        .process-step h4 {
            color: var(--primary-blue);
            margin-bottom: 15px;
        }
        
        /* ===== SERVICE GALLERY ===== */
        .service-gallery-section {
            background: var(--white);
        }
        
        .gallery-item {
            position: relative;
            border-radius: var(--border-radius);
            overflow: hidden;
            margin-bottom: 30px;
            height: 300px;
            box-shadow: var(--shadow);
            opacity: 0;
            transform: translateY(30px);
        }
        
        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            padding: 20px;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
            color: white;
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }
        
        .gallery-item:hover .gallery-overlay {
            transform: translateY(0);
        }
        
        .gallery-item:hover img {
            transform: scale(1.1);
        }
        
        /* ===== CTA SECTION ===== */
        .service-cta {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: white;
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }
        
        .service-cta:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 70% 30%, rgba(223, 20, 17, 0.2), transparent 70%);
            z-index: 1;
        }
        
        .service-cta-content {
            position: relative;
            z-index: 2;
            text-align: center;
            opacity: 0;
            transform: translateY(30px);
        }
        
        .service-cta-content h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }
        
        .service-cta-content p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        
        /* ===== FAQ SECTION ===== */
        .faq-section {
            background: var(--light-bg);
        }
        
        .accordion-item {
            border: none;
            margin-bottom: 15px;
            border-radius: var(--border-radius) !important;
            overflow: hidden;
            box-shadow: var(--shadow);
            background: var(--white);
            opacity: 0;
            transform: translateY(30px);
        }
        
        .accordion-button {
            background: var(--white);
            color: var(--dark-text);
            font-weight: 600;
            padding: 15px 20px;
        }
        
        .accordion-button:not(.collapsed) {
            background: linear-gradient(135deg, rgba(9, 65, 186, 0.1), rgba(27, 88, 134, 0.1));
            color: var(--primary-blue);
        }
        
        .accordion-button:focus {
            box-shadow: none;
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
            
            .process-step:not(:last-child):after {
                display: none;
            }
            
            .service-detail-card {
                padding: 30px;
            }
        }
        
        @media (max-width: 768px) {
            .services-hero-content h1 {
                font-size: 2.5rem;
            }
            
            .section-title h2 {
                font-size: 2rem;
            }
            
            .section-padding {
                padding: 60px 0;
            }
            
            .service-cta-content h2 {
                font-size: 2rem;
            }
            
            .gallery-item {
                height: 250px;
            }
        }
        
        @media (max-width: 576px) {
            .services-hero-content h1 {
                font-size: 2rem;
            }
            
            .services-hero-content p {
                font-size: 1rem;
            }
            
            .section-title h2 {
                font-size: 1.8rem;
            }
            
            .service-cta-content h2 {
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
            
            .service-detail-card {
                padding: 20px;
            }
            
            .gallery-item {
                height: 200px;
            }
        }
                /* ===== IMMEDIATE VISIBILITY ===== */
        /* Remove initial opacity and transform for immediate display */
        .service-detail-card,
        .process-step,
        .gallery-item,
        .accordion-item,
        .service-cta-content {
            opacity: 1 !important;
            transform: translateY(0) !important;
        }
        
        /* Keep only hover effects */
        .service-detail-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .service-detail-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .gallery-item:hover img {
            transform: scale(1.1);
        }
        
        .gallery-item:hover .gallery-overlay {
            transform: translateY(0);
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
    
    <!-- Services Hero Section -->
    <section class="services-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="services-hero-content">
                        <h1>Our Comprehensive Moving Services</h1>
                        <p>From residential relocations to commercial moves, Swift Express offers a full range of professional moving services designed to make your transition smooth, efficient, and stress-free.</p>
                        <a href="#services" class="btn btn-secondary-custom me-3">
                            <i class="fas fa-arrow-down me-2"></i>Explore Services
                        </a>
                        <a href="contact.php" class="btn btn-primary-custom">
                            <i class="fas fa-phone-alt me-2"></i>Get Free Quote
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Comprehensive Services Section -->
    <section id="services" class="service-detail-section section-padding">
        <div class="container">
            <div class="section-title">
                <h2>Our Moving Solutions</h2>
                <p>Professional services tailored to your specific moving needs</p>
            </div>
            
            <div class="row">
                <!-- Residential Moving -->
                <div class="col-lg-6 mb-4">
                    <div class="service-detail-card" data-aos="fade-up" data-aos-delay="100">
                        <div class="service-detail-icon">
                            <i class="fas fa-home"></i>
                        </div>
                        <h3>Residential Moving</h3>
                        <p>We specialize in making your home relocation stress-free. Our experienced team handles everything from packing to unpacking with the utmost care.</p>
                        
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> Complete home moving solutions</li>
                            <li><i class="fas fa-check"></i> Furniture disassembly & reassembly</li>
                            <li><i class="fas fa-check"></i> Specialty item handling (pianos, artwork)</li>
                            <li><i class="fas fa-check"></i> Customized moving plans</li>
                            <li><i class="fas fa-check"></i> Post-move cleanup services</li>
                        </ul>
                        
                        <div class="service-pricing">
                            <h5>Starting From</h5>
                            <div class="price-range">$299 - $1,499</div>
                            <p>Based on home size and distance</p>
                        </div>
                        
                        <a href="contact.php" class="btn btn-primary-custom mt-3">
                            <i class="fas fa-calendar-alt me-2"></i>Schedule Move
                        </a>
                    </div>
                </div>
                
                <!-- Commercial Moving -->
                <div class="col-lg-6 mb-4">
                    <div class="service-detail-card" data-aos="fade-up" data-aos-delay="200">
                        <div class="service-detail-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <h3>Commercial Moving</h3>
                        <p>Minimize business downtime with our efficient commercial moving services. We work around your schedule to ensure seamless office relocation.</p>
                        
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> Office furniture moving</li>
                            <li><i class="fas fa-check"></i> IT equipment relocation</li>
                            <li><i class="fas fa-check"></i> After-hours moving options</li>
                            <li><i class="fas fa-check"></i> Secure document handling</li>
                            <li><i class="fas fa-check"></i> Minimal business disruption</li>
                        </ul>
                        
                        <div class="service-pricing">
                            <h5>Starting From</h5>
                            <div class="price-range">$499 - $2,999</div>
                            <p>Based on office size and complexity</p>
                        </div>
                        
                        <a href="contact.php" class="btn btn-primary-custom mt-3">
                            <i class="fas fa-briefcase me-2"></i>Business Inquiry
                        </a>
                    </div>
                </div>
                
                <!-- Packing Services -->
                <div class="col-lg-6 mb-4">
                    <div class="service-detail-card" data-aos="fade-up" data-aos-delay="300">
                        <div class="service-detail-icon">
                            <i class="fas fa-box"></i>
                        </div>
                        <h3>Professional Packing</h3>
                        <p>Let our packing experts handle your belongings with care using premium materials and techniques designed for maximum protection during transit.</p>
                        
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> Complete packing service</li>
                            <li><i class="fas fa-check"></i> Fragile item special handling</li>
                            <li><i class="fas fa-check"></i> Custom crating for valuables</li>
                            <li><i class="fas fa-check"></i> Labeling & inventory management</li>
                            <li><i class="fas fa-check"></i> Unpacking & setup services</li>
                        </ul>
                        
                        <div class="service-pricing">
                            <h5>Starting From</h5>
                            <div class="price-range">$149 - $699</div>
                            <p>Based on number of rooms and items</p>
                        </div>
                        
                        <a href="contact.php" class="btn btn-primary-custom mt-3">
                            <i class="fas fa-box-open me-2"></i>Get Packing Quote
                        </a>
                    </div>
                </div>
                
                <!-- Storage Solutions -->
                <div class="col-lg-6 mb-4">
                    <div class="service-detail-card" data-aos="fade-up" data-aos-delay="400">
                        <div class="service-detail-icon">
                            <i class="fas fa-warehouse"></i>
                        </div>
                        <h3>Storage Solutions</h3>
                        <p>Secure, climate-controlled storage facilities for short-term or long-term storage needs. Flexible plans to accommodate your storage requirements.</p>
                        
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> Climate-controlled units</li>
                            <li><i class="fas fa-check"></i> 24/7 security monitoring</li>
                            <li><i class="fas fa-check"></i> Easy access with appointment</li>
                            <li><i class="fas fa-check"></i> Insurance options available</li>
                            <li><i class="fas fa-check"></i> Flexible storage durations</li>
                        </ul>
                        
                        <div class="service-pricing">
                            <h5>Starting From</h5>
                            <div class="price-range">$59 - $299/month</div>
                            <p>Based on storage unit size and duration</p>
                        </div>
                        
                        <a href="contact.php" class="btn btn-primary-custom mt-3">
                            <i class="fas fa-key me-2"></i>Reserve Storage
                        </a>
                    </div>
                </div>
                
                <!-- Long Distance Moving -->
                <div class="col-lg-6 mb-4">
                    <div class="service-detail-card" data-aos="fade-up" data-aos-delay="500">
                        <div class="service-detail-icon">
                            <i class="fas fa-truck-moving"></i>
                        </div>
                        <h3>Long Distance Moving</h3>
                        <p>Relocate across states with confidence. Our long-distance moving services ensure your belongings arrive safely and on time, no matter the distance.</p>
                        
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> Cross-country relocations</li>
                            <li><i class="fas fa-check"></i> Interstate moving permits</li>
                            <li><i class="fas fa-check"></i> GPS tracking of shipments</li>
                            <li><i class="fas fa-check"></i> Full-value protection</li>
                            <li><i class="fas fa-check"></i> Timely delivery guarantees</li>
                        </ul>
                        
                        <div class="service-pricing">
                            <h5>Starting From</h5>
                            <div class="price-range">$1,299 - $4,999</div>
                            <p>Based on distance and shipment volume</p>
                        </div>
                        
                        <a href="contact.php" class="btn btn-primary-custom mt-3">
                            <i class="fas fa-map-marked-alt me-2"></i>Plan Long Distance Move
                        </a>
                    </div>
                </div>
                
                <!-- Specialty Moving -->
                <div class="col-lg-6 mb-4">
                    <div class="service-detail-card" data-aos="fade-up" data-aos-delay="600">
                        <div class="service-detail-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <h3>Specialty Item Moving</h3>
                        <p>Trust our experts with your most valuable possessions. We specialize in moving delicate, oversized, and high-value items with extra care and attention.</p>
                        
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> Piano & musical instrument moving</li>
                            <li><i class="fas fa-check"></i> Artwork & antique transportation</li>
                            <li><i class="fas fa-check"></i> Grandfather clock moving</li>
                            <li><i class="fas fa-check"></i> Pool table disassembly & setup</li>
                            <li><i class="fas fa-check"></i> Safe & heavy equipment moving</li>
                        </ul>
                        
                        <div class="service-pricing">
                            <h5>Custom Pricing</h5>
                            <div class="price-range">Contact for Quote</div>
                            <p>Based on item type and specific requirements</p>
                        </div>
                        
                        <a href="contact.php" class="btn btn-primary-custom mt-3">
                            <i class="fas fa-gem me-2"></i>Special Item Inquiry
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- How It Works Section -->
    <section class="process-section section-padding">
        <div class="container">
            <div class="section-title">
                <h2>How Our Moving Process Works</h2>
                <p>Four simple steps to a successful move with Swift Express</p>
            </div>
            
            <div class="row">
                <div class="col-md-3">
                    <div class="process-step" data-aos="fade-up" data-aos-delay="100">
                        <div class="step-number">1</div>
                        <h4>Consultation & Quote</h4>
                        <p>We assess your needs and provide a detailed, transparent quote with no hidden fees.</p>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="process-step" data-aos="fade-up" data-aos-delay="200">
                        <div class="step-number">2</div>
                        <h4>Planning & Preparation</h4>
                        <p>Our team creates a customized moving plan and handles all logistical arrangements.</p>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="process-step" data-aos="fade-up" data-aos-delay="300">
                        <div class="step-number">3</div>
                        <h4>Moving Day Execution</h4>
                        <p>Professional movers handle packing, loading, and transportation with care and efficiency.</p>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="process-step" data-aos="fade-up" data-aos-delay="400">
                        <div class="step-number">4</div>
                        <h4>Delivery & Follow-up</h4>
                        <p>Safe delivery, unpacking, and post-move support to ensure complete satisfaction.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    
    
    <!-- FAQ Section -->
    <section class="faq-section section-padding">
        <div class="container">
            <div class="section-title">
                <h2>Frequently Asked Questions</h2>
                <p>Common questions about our moving services</p>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="servicesFaq">
                        <div class="accordion-item" data-aos="fade-up" data-aos-delay="100">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                    How far in advance should I book my move?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#servicesFaq">
                                <div class="accordion-body">
                                    We recommend booking your move at least 2-4 weeks in advance, especially during peak moving seasons (summer months and weekends). For commercial moves, we suggest planning 4-6 weeks ahead to minimize business disruption.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item" data-aos="fade-up" data-aos-delay="200">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                    What items require special handling?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#servicesFaq">
                                <div class="accordion-body">
                                    Special handling is required for: pianos, artwork, antiques, grandfather clocks, pool tables, aquariums, exercise equipment, and valuable collections. We offer specialized moving services for these items with additional protective measures and insurance options.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item" data-aos="fade-up" data-aos-delay="300">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                    Do you offer packing materials separately?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#servicesFaq">
                                <div class="accordion-body">
                                    Yes, we sell packing materials separately if you prefer to pack yourself. Our packing store offers boxes (various sizes), bubble wrap, packing paper, tape, mattress covers, and specialty containers for dishes and wardrobe. Contact us for current pricing and availability.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item" data-aos="fade-up" data-aos-delay="400">
                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                                    What's included in your moving insurance?
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#servicesFaq">
                                <div class="accordion-body">
                                    All moves include basic released value protection at no extra charge (60¢ per pound per article). We also offer full-value protection options that cover the replacement value of lost or damaged items. Additional insurance is available for high-value items. Our team will explain all options during your consultation.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Service CTA Section -->
    <section class="service-cta">
        <div class="container">
            <div class="service-cta-content">
                <h2>Ready to Plan Your Move?</h2>
                <p>Get a free, no-obligation quote today and experience stress-free moving with Swift Express. Our team is ready to handle your relocation with professionalism and care.</p>
                <div style="display: flex; justify-content: center; align-items: center; flex-wrap: wrap; gap: 15px;">
                    <a href="contact.php" class="btn btn-light btn-lg me-3" style="display: inline-flex; align-items: center; padding: 12px 24px; font-weight: 600; border-radius: 110px; text-decoration: none; color: #333; background-color: #f8f9fa; border: 1px solid #f8f9fa;">
                        <i class="fas fa-phone-alt me-2" style="margin-right: 8px;"></i>Call Now: (929) 333-9296
                    </a>
                    <a href="quote.php" class="btn btn-outline-light btn-lg" style="display: inline-flex; align-items: center; padding: 12px 24px; font-weight: 600; border-radius: 110px; text-decoration: none; color: #f8f9fa; background-color: transparent; border: 2px solid #f8f9fa;">
                        <i class="fas fa-calculator me-2" style="margin-right: 8px;"></i>Get Instant Quote
                    </a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="logo-container mb-3">
                        <i class="fas fa-shipping-fast logo-icon"></i>
                        <div class="logo-text">
                            <h2 style="color: white; font-size: 1.8rem;">Swift Express</h2>
                            <span style="color: rgba(255, 255, 255, 0.8);">LOGISTICS & MOVING</span>
                        </div>
                    </div>
                    <p class="mt-3 mb-4">Professional moving and logistics services with commitment to excellence, reliability, and customer satisfaction.</p>
                    <div class="social-icons">
                        <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" title="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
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
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="footer-links">
                        <h5>Our Services</h5>
                        <ul>
                            <li><a href="#">Residential Moving</a></li>
                            <li><a href="#">Commercial Moving</a></li>
                            <li><a href="#">Packing Services</a></li>
                            <li><a href="#">Storage Solutions</a></li>
                            <li><a href="#">Long Distance Moving</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="footer-links">
                        <h5>Contact Info</h5>
                        <div class="contact-info">
                            <p><i class="fas fa-map-marker-alt"></i> 123 Main Street, New York, NY 10001</p>
                            <p><i class="fas fa-phone"></i> +1 (929) 333-9296</p>
                            <p><i class="fas fa-envelope"></i> info@swiftexpress.com</p>
                            <p><i class="fas fa-clock"></i> Mon-Sat: 8:00 AM - 8:00 PM</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="row">
                    <div class="col-md-6">
                        <p>&copy; 2023 Swift Express. All rights reserved.</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <a href="privacy.php" class="text-white me-3">Privacy Policy</a>
                        <a href="terms.php" class="text-white">Terms of Service</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer End -->
    
    <!-- Back to Top Button -->
    <div class="back-to-top" id="backToTop">
        <i class="fas fa-arrow-up"></i>
    </div>
    
    <!-- Theme Toggle Button -->
    <div class="theme-toggle" id="themeToggle">
        <i class="fas fa-moon" id="themeIcon"></i>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Animation JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- GSAP Animation JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.5/ScrollTrigger.min.js"></script>
    
<!-- Custom JS -->
<script>
    // Initialize AOS
    AOS.init({
        once: true,
        disable: 'mobile',
        duration: 400, // Much faster
        offset: 10
    });
    
    // Preloader
    window.addEventListener('load', function() {
        setTimeout(function() {
            document.querySelector('.preloader').classList.add('fade-out');
            setTimeout(function() {
                document.querySelector('.preloader').style.display = 'none';
                // Start all animations immediately after preloader hides
                startAllAnimations();
            }, 500);
        }, 1000);
    });
    
    // Theme Toggle
    const themeToggle = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');
    const html = document.documentElement;
    
    // Check for saved theme preference or default to light
    const currentTheme = localStorage.getItem('theme') || 'light';
    html.setAttribute('data-theme', currentTheme);
    updateThemeIcon(currentTheme);
    
    themeToggle.addEventListener('click', function() {
        const theme = html.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
        html.setAttribute('data-theme', theme);
        localStorage.setItem('theme', theme);
        updateThemeIcon(theme);
    });
    
    function updateThemeIcon(theme) {
        if (theme === 'dark') {
            themeIcon.classList.remove('fa-moon');
            themeIcon.classList.add('fa-sun');
        } else {
            themeIcon.classList.remove('fa-sun');
            themeIcon.classList.add('fa-moon');
        }
    }
    
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const header = document.querySelector('.main-header');
        if (window.scrollY > 50) {
            header.classList.add('header-scrolled');
        } else {
            header.classList.remove('header-scrolled');
        }
        
        // Back to top button
        const backToTop = document.getElementById('backToTop');
        if (window.scrollY > 300) {
            backToTop.classList.add('show');
        } else {
            backToTop.classList.remove('show');
        }
    });
    
    // Back to top functionality
    document.getElementById('backToTop').addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
    
    // NEW: Fast Animation System - No scroll dependency
    function startAllAnimations() {
        // Immediately show hero content
        gsap.to('.services-hero-content h1', { 
            duration: 0.6, 
            opacity: 1, 
            y: 0, 
            ease: 'power2.out',
            delay: 0.1
        });
        
        gsap.to('.services-hero-content p', { 
            duration: 0.6, 
            opacity: 1, 
            y: 0, 
            ease: 'power2.out',
            delay: 0.2
        });
        
        gsap.to('.services-hero-content .btn', { 
            duration: 0.6, 
            opacity: 1, 
            y: 0, 
            ease: 'power2.out',
            delay: 0.3
        });
        
        // Show service cards immediately with staggered animation
        gsap.to('.service-detail-card', {
            opacity: 1,
            y: 0,
            duration: 0.5,
            stagger: 0.08, // Very fast staggered animation
            ease: 'power2.out',
            delay: 0.4
        });
        
        // Show process steps
        gsap.to('.process-step', {
            opacity: 1,
            y: 0,
            duration: 0.4,
            stagger: 0.05,
            ease: 'power2.out',
            delay: 0.6
        });
        
        // Show gallery items
        gsap.to('.gallery-item', {
            opacity: 1,
            y: 0,
            duration: 0.4,
            stagger: 0.1,
            ease: 'power2.out',
            delay: 0.7
        });
        
        // Show FAQ items
        gsap.to('.accordion-item', {
            opacity: 1,
            y: 0,
            duration: 0.3,
            stagger: 0.04,
            ease: 'power2.out',
            delay: 0.8
        });
        
        // Show CTA
        gsap.to('.service-cta-content', {
            opacity: 1,
            y: 0,
            duration: 0.5,
            ease: 'power2.out',
            delay: 0.9
        });
        
        // Remove the CSS opacity: 0 from all animated elements after animation completes
        setTimeout(() => {
            document.querySelectorAll('.service-detail-card, .process-step, .gallery-item, .accordion-item, .service-cta-content').forEach(el => {
                el.style.opacity = '1';
                el.style.transform = 'translateY(0)';
            });
        }, 1500);
    }
    
    // Alternative: Show animations on DOMContentLoaded if preloader is not used
    document.addEventListener('DOMContentLoaded', function() {
        // If preloader is already hidden, start animations immediately
        if (document.querySelector('.preloader').style.display === 'none' || 
            document.querySelector('.preloader').classList.contains('fade-out')) {
            startAllAnimations();
        }
        
        // Also show content immediately if user scrolls
        window.addEventListener('scroll', function() {
            // Show all content immediately on first scroll
            const animatedElements = document.querySelectorAll('.service-detail-card, .process-step, .gallery-item, .accordion-item, .service-cta-content');
            animatedElements.forEach(el => {
                if (el.getBoundingClientRect().top < window.innerHeight * 0.9) {
                    gsap.to(el, {
                        opacity: 1,
                        y: 0,
                        duration: 0.3,
                        ease: 'power1.out'
                    });
                }
            });
        }, { once: true }); // Only run once
    });
    
    // Even faster: Show content immediately when it enters viewport (no delay)
    function checkVisibility() {
        const elements = document.querySelectorAll('.service-detail-card, .process-step, .gallery-item, .accordion-item');
        
        elements.forEach(el => {
            const rect = el.getBoundingClientRect();
            const isVisible = (
                rect.top <= window.innerHeight * 1.1 && // 110% from top
                rect.bottom >= 0
            );
            
            if (isVisible && el.style.opacity !== '1') {
                // Immediate animation - no delay
                gsap.to(el, {
                    opacity: 1,
                    y: 0,
                    duration: 0.2, // Very fast
                    ease: 'none' // No easing for immediate effect
                });
            }
        });
    }
    
    // Run visibility check on scroll and resize
    window.addEventListener('scroll', checkVisibility);
    window.addEventListener('resize', checkVisibility);
    
    // Initial check
    setTimeout(checkVisibility, 100);
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            if(targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if(targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 100,
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Form validation (if forms exist on page)
    function validateForm(formId) {
        const form = document.getElementById(formId);
        if (form) {
            form.addEventListener('submit', function(e) {
                const requiredFields = form.querySelectorAll('[required]');
                let isValid = true;
                
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.classList.add('is-invalid');
                    } else {
                        field.classList.remove('is-invalid');
                    }
                });
                
                if (!isValid) {
                    e.preventDefault();
                    alert('Please fill all required fields.');
                }
            });
        }
    }
    
    // Initialize form validation
    document.addEventListener('DOMContentLoaded', function() {
        validateForm('contactForm');
        validateForm('quoteForm');
    });
    
    // Force show all content immediately after 1 second (fallback)
    setTimeout(() => {
        const allContent = document.querySelectorAll('[style*="opacity: 0"], [style*="transform: translateY"]');
        allContent.forEach(el => {
            el.style.opacity = '1';
            el.style.transform = 'translateY(0)';
        });
    }, 1000);
</script>
</body>
</html>