<?php
session_start();
$page_title = "Swift Express - Contact Us";
$active_page = "contact";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    
    <!-- Meta Tags for SEO -->
    <meta name="description" content="Contact Swift Express for professional moving services. Get free quotes, schedule moves, or ask questions about our moving solutions.">
    <meta name="keywords" content="contact moving company, get moving quote, schedule move, moving inquiries, customer support">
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
        
        .user-dropdown .dropdown-toggle {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: white !important;
            border-radius: 25px;
            padding: 8px 20px;
            border: none;
        }
        
        .user-dropdown .dropdown-menu {
            border: none;
            box-shadow: var(--shadow);
            border-radius: var(--border-radius);
            background: var(--white);
        }
        
        [data-theme="dark"] .user-dropdown .dropdown-menu {
            background: #333;
        }
        
        [data-theme="dark"] .dropdown-item {
            color: var(--dark-text);
        }
        
        /* ===== CONTACT HERO ===== */
        .contact-hero {
            min-height: 70vh;
            background: linear-gradient(rgba(0, 0, 0, 0.85), rgba(0, 0, 0, 0.85)), 
                        url('https://images.unsplash.com/photo-1586880244406-556ebe35f282?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            color: white;
            padding-top: 120px;
            position: relative;
            overflow: hidden;
        }
        
        .contact-hero:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 70% 50%, rgba(9, 65, 186, 0.3), transparent 70%);
            z-index: 1;
        }
        
        .contact-hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }
        
        .contact-hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            opacity: 0;
            transform: translateY(30px);
            background: linear-gradient(to right, white, #a0c8ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .contact-hero-content p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0;
            transform: translateY(30px);
            color: rgba(255, 255, 255, 0.9);
            max-width: 700px;
            margin: 0 auto 30px;
        }
        
        /* ===== CONTACT INFO SECTION ===== */
        .contact-info-section {
            background: var(--light-bg);
        }
        
        .contact-info-card {
            background: var(--white);
            border-radius: var(--border-radius);
            padding: 40px 30px;
            text-align: center;
            box-shadow: var(--shadow);
            transition: var(--transition);
            height: 100%;
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: translateY(30px);
        }
        
        .contact-info-card:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(to right, var(--primary-blue), var(--accent-red));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }
        
        .contact-info-card:hover:before {
            transform: scaleX(1);
        }
        
        .contact-info-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .contact-icon {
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
        
        .contact-info-card:hover .contact-icon {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 10px 20px rgba(9, 65, 186, 0.3);
        }
        
        .contact-icon i {
            font-size: 2.5rem;
            color: white;
        }
        
        .contact-info-card h3 {
            color: var(--primary-blue);
            margin-bottom: 15px;
        }
        
        .contact-info-card p {
            color: var(--light-text);
            margin-bottom: 20px;
        }
        
        .contact-link {
            color: var(--accent-red);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }
        
        .contact-link:hover {
            color: var(--primary-blue);
            text-decoration: underline;
        }
        
        /* ===== CONTACT FORM SECTION ===== */
        .contact-form-section {
            background: var(--white);
        }
        
        .contact-form-wrapper {
            background: var(--white);
            border-radius: var(--border-radius);
            padding: 50px;
            box-shadow: var(--shadow);
            opacity: 0;
            transform: translateY(30px);
        }
        
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark-text);
        }
        
        .form-control {
            width: 100%;
            padding: 12px 20px;
            border: 2px solid rgba(0, 0, 0, 0.1);
            border-radius: var(--border-radius);
            font-family: 'Manrope', sans-serif;
            font-size: 1rem;
            transition: var(--transition);
            background: var(--white);
            color: var(--dark-text);
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(9, 65, 186, 0.1);
        }
        
        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }
        
        .form-control.error {
            border-color: var(--accent-red);
        }
        
        .error-message {
            color: var(--accent-red);
            font-size: 0.875rem;
            margin-top: 5px;
            display: none;
        }
        
        /* ===== LOCATION MAP SECTION ===== */
        .location-map-section {
            background: var(--light-bg);
        }
        
        .location-card {
            background: var(--white);
            border-radius: var(--border-radius);
            padding: 40px;
            box-shadow: var(--shadow);
            height: 100%;
            opacity: 0;
            transform: translateY(30px);
        }
        
        .location-card h3 {
            color: var(--primary-blue);
            margin-bottom: 20px;
        }
        
        .location-info {
            margin-bottom: 30px;
        }
        
        .location-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
        }
        
        .location-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            flex-shrink: 0;
        }
        
        .location-icon i {
            color: white;
            font-size: 1.2rem;
        }
        
        .location-details h5 {
            margin-bottom: 5px;
            color: var(--dark-text);
        }
        
        .location-details p {
            color: var(--light-text);
            margin-bottom: 0;
        }
        
        .map-container {
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            height: 400px;
            opacity: 0;
            transform: translateY(30px);
        }
        
        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }
        
        /* ===== FAQ SECTION ===== */
        .contact-faq-section {
            background: var(--white);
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
        
        .accordion-button:after {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%230941BA'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
        }
        
        /* ===== CTA SECTION ===== */
        .contact-cta {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: white;
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }
        
        .contact-cta:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 70% 30%, rgba(223, 20, 17, 0.2), transparent 70%);
            z-index: 1;
        }
        
        .contact-cta-content {
            position: relative;
            z-index: 2;
            text-align: center;
            opacity: 0;
            transform: translateY(30px);
        }
        
        .contact-cta-content h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }
        
        .contact-cta-content p {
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
            
            .contact-form-wrapper {
                padding: 40px 30px;
            }
            
            .contact-info-card {
                padding: 30px 20px;
            }
        }
        
        @media (max-width: 768px) {
            .contact-hero-content h1 {
                font-size: 2.5rem;
            }
            
            .section-title h2 {
                font-size: 2rem;
            }
            
            .section-padding {
                padding: 60px 0;
            }
            
            .contact-cta-content h2 {
                font-size: 2rem;
            }
            
            .contact-form-wrapper {
                padding: 30px 20px;
            }
            
            .location-card {
                padding: 30px 20px;
            }
        }
        
        @media (max-width: 576px) {
            .contact-hero-content h1 {
                font-size: 2rem;
            }
            
            .contact-hero-content p {
                font-size: 1rem;
            }
            
            .section-title h2 {
                font-size: 1.8rem;
            }
            
            .contact-cta-content h2 {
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
            
            .contact-form-wrapper {
                padding: 25px 15px;
            }
            
            .contact-icon {
                width: 70px;
                height: 70px;
            }
            
            .contact-icon i {
                font-size: 2rem;
            }
        }
        
        /* ===== FORM SUCCESS MESSAGE ===== */
        .form-success {
            background: linear-gradient(135deg, rgba(40, 167, 69, 0.1), rgba(40, 167, 69, 0.05));
            border: 2px solid #28a745;
            border-radius: var(--border-radius);
            padding: 20px;
            margin-bottom: 30px;
            text-align: center;
            display: none;
        }
        
        .form-success.show {
            display: block;
            animation: fadeIn 0.5s ease;
        }
        
        .form-success i {
            color: #28a745;
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        
        .form-success h4 {
            color: #28a745;
            margin-bottom: 10px;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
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
    
    <!-- Contact Hero Section -->
    <section class="contact-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="contact-hero-content">
                        <h1>Get In Touch With Us</h1>
                        <p>Have questions about our moving services? Need a free quote? Our team is here to help you with all your moving needs. Contact us today!</p>
                        <a href="#contact-form" class="btn btn-secondary-custom me-3">
                            <i class="fas fa-envelope me-2"></i>Send Message
                        </a>
                        <a href="tel:+18005551234" class="btn btn-primary-custom">
                            <i class="fas fa-phone-alt me-2"></i>Call Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Contact Info Section -->
    <section class="contact-info-section section-padding">
        <div class="container">
            <div class="section-title">
                <h2>Contact Information</h2>
                <p>Multiple ways to reach out to our moving experts</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="contact-info-card" data-aos="fade-up" data-aos-delay="100">
                        <div class="contact-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <h3>Phone Support</h3>
                        <p>Call us directly for immediate assistance with your moving queries</p>
                        <a href="tel:+18005551234" class="contact-link">+1 (800) 555-1234</a>
                        <p class="mt-2 small">Mon-Fri: 8AM-8PM, Sat: 9AM-6PM</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="contact-info-card" data-aos="fade-up" data-aos-delay="200">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h3>Email Support</h3>
                        <p>Send us an email and we'll respond within 24 hours</p>
                        <a href="mailto:info@swiftexpress.com" class="contact-link">info@swiftexpress.com</a>
                        <p class="mt-2 small">For quotes: quotes@swiftexpress.com</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="contact-info-card" data-aos="fade-up" data-aos-delay="300">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h3>Office Location</h3>
                        <p>Visit our main office during business hours</p>
                        <address class="contact-link">123 Main Street, New York, NY 10001</address>
                        <p class="mt-2 small">Free parking available for visitors</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Contact Form Section -->
    <section id="contact-form" class="contact-form-section section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="section-title">
                        <h2>Send Us a Message</h2>
                        <p>Fill out the form below and we'll get back to you as soon as possible</p>
                    </div>
                    
                    <div class="contact-form-wrapper" data-aos="fade-up">
                        <!-- Success Message (Hidden by default) -->
                        <div id="formSuccess" class="form-success">
                            <i class="fas fa-check-circle"></i>
                            <h4>Message Sent Successfully!</h4>
                            <p>Thank you for contacting Swift Express. We'll get back to you within 24 hours.</p>
                        </div>
                        
                        <form id="contactForm" method="POST">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="firstName">First Name *</label>
                                        <input type="text" id="firstName" name="firstName" class="form-control" required>
                                        <div class="error-message" id="firstNameError">Please enter your first name</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="lastName">Last Name *</label>
                                        <input type="text" id="lastName" name="lastName" class="form-control" required>
                                        <div class="error-message" id="lastNameError">Please enter your last name</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email">Email Address *</label>
                                        <input type="email" id="email" name="email" class="form-control" required>
                                        <div class="error-message" id="emailError">Please enter a valid email address</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phone">Phone Number *</label>
                                        <input type="tel" id="phone" name="phone" class="form-control" required>
                                        <div class="error-message" id="phoneError">Please enter a valid phone number</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="subject">Subject *</label>
                                <select id="subject" name="subject" class="form-control" required>
                                    <option value="">Select a subject</option>
                                    <option value="Moving Quote">Request Moving Quote</option>
                                    <option value="Service Inquiry">Service Inquiry</option>
                                    <option value="Schedule Move">Schedule a Move</option>
                                    <option value="Tracking Help">Tracking Help</option>
                                    <option value="Complaint">Complaint</option>
                                    <option value="Other">Other</option>
                                </select>
                                <div class="error-message" id="subjectError">Please select a subject</div>
                            </div>
                            
                            <div class="form-group">
                                <label for="message">Message *</label>
                                <textarea id="message" name="message" class="form-control" placeholder="Please provide details about your moving needs..." required></textarea>
                                <div class="error-message" id="messageError">Please enter your message</div>
                            </div>
                            
                            <div class="form-group form-check mb-4">
                                <input type="checkbox" id="newsletter" name="newsletter" class="form-check-input">
                                <label for="newsletter" class="form-check-label">
                                    Subscribe to our newsletter for moving tips and special offers
                                </label>
                            </div>
                            
                            <div class="text-center">
                                <button type="submit" class="btn btn-secondary-custom btn-lg">
                                    <i class="fas fa-paper-plane me-2"></i>Send Message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Location & Map Section -->
    <section class="location-map-section section-padding">
        <div class="container">
            <div class="section-title">
                <h2>Our Location</h2>
                <p>Visit our office or find us on the map</p>
            </div>
            
            <div class="row">
                <div class="col-lg-4" data-aos="fade-right">
                    <div class="location-card">
                        <h3>Main Office</h3>
                        <div class="location-info">
                            <div class="location-item">
                                <div class="location-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="location-details">
                                    <h5>Address</h5>
                                    <p>123 Main Street<br>New York, NY 10001<br>United States</p>
                                </div>
                            </div>
                            
                            <div class="location-item">
                                <div class="location-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="location-details">
                                    <h5>Business Hours</h5>
                                    <p>Monday - Friday: 8:00 AM - 8:00 PM<br>Saturday: 9:00 AM - 6:00 PM<br>Sunday: 10:00 AM - 4:00 PM</p>
                                </div>
                            </div>
                            
                            <div class="location-item">
                                <div class="location-icon">
                                    <i class="fas fa-car"></i>
                                </div>
                                <div class="location-details">
                                    <h5>Parking</h5>
                                    <p>Free parking available for visitors in our designated parking lot. Additional street parking available.</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <h5>Getting Here</h5>
                            <p class="small">Our office is conveniently located near public transportation. The nearest subway station is just a 5-minute walk away.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-8" data-aos="fade-left" data-aos-delay="200">
                    <div class="map-container">
                        <!-- Google Maps Embed -->
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.1839486569565!2d-73.98773158459386!3d40.74844097932795!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c259a9b30eac9f%3A0xaca05ca48ab5ac2c!2s350%205th%20Ave%2C%20New%20York%2C%20NY%2010118!5e0!3m2!1sen!2sus!4v1626192589447!5m2!1sen!2sus" 
                                allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- FAQ Section -->
    <section class="contact-faq-section section-padding">
        <div class="container">
            <div class="section-title">
                <h2>Frequently Asked Questions</h2>
                <p>Quick answers to common contact questions</p>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="contactFaqAccordion">
                        <div class="accordion-item" data-aos="fade-up">
                            <h2 class="accordion-header" id="faqHeadingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseOne">
                                    How quickly will I receive a response to my inquiry?
                                </button>
                            </h2>
                            <div id="faqCollapseOne" class="accordion-collapse collapse show" data-bs-parent="#contactFaqAccordion">
                                <div class="accordion-body">
                                    We strive to respond to all inquiries within 24 hours during business days. For urgent matters, please call our hotline at +1 (800) 555-1234 for immediate assistance.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item" data-aos="fade-up" data-aos-delay="100">
                            <h2 class="accordion-header" id="faqHeadingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseTwo">
                                    Do you offer free moving estimates?
                                </button>
                            </h2>
                            <div id="faqCollapseTwo" class="accordion-collapse collapse" data-bs-parent="#contactFaqAccordion">
                                <div class="accordion-body">
                                    Yes, we offer free, no-obligation moving estimates. You can request a quote through our online form, by phone, or by visiting our office. We'll assess your needs and provide a transparent, detailed estimate.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item" data-aos="fade-up" data-aos-delay="200">
                            <h2 class="accordion-header" id="faqHeadingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseThree">
                                    Can I schedule a move outside of regular business hours?
                                </button>
                            </h2>
                            <div id="faqCollapseThree" class="accordion-collapse collapse" data-bs-parent="#contactFaqAccordion">
                                <div class="accordion-body">
                                    Yes, we offer moving services 7 days a week, including evenings and weekends. However, our customer service lines operate during business hours. You can leave a message or use our online scheduling system anytime.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item" data-aos="fade-up" data-aos-delay="300">
                            <h2 class="accordion-header" id="faqHeadingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseFour">
                                    What information should I include when requesting a quote?
                                </button>
                            </h2>
                            <div id="faqCollapseFour" class="accordion-collapse collapse" data-bs-parent="#contactFaqAccordion">
                                <div class="accordion-body">
                                    For accurate quotes, please include: moving dates, current and destination addresses, number of rooms/bedrooms, special items (piano, safe, etc.), access details (stairs, elevator, parking), and any additional services needed (packing, storage).
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section class="contact-cta">
        <div class="container">
            <div class="contact-cta-content" data-aos="fade-up">
                <h2>Ready to Start Your Moving Journey?</h2>
                <p>Don't wait! Contact us today for a free quote and let our professional team handle your move with care and expertise.</p>
                <a href="tel:+18005551234" class="btn btn-light btn-lg me-3">
                    <i class="fas fa-phone-alt me-2"></i>Call Now
                </a>
                <a href="#contact-form" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-envelope me-2"></i>Get Free Quote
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
                            <li><a href="features.php">Features</a></li>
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
                                123 Main Street, New York, NY 10001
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
            const heroContent = document.querySelector('.contact-hero-content');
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

            // ===== ANIMATE CONTACT INFO CARDS =====
            const contactCards = document.querySelectorAll('.contact-info-card');
            contactCards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 150 + 800);
            });

            // ===== ANIMATE CONTACT FORM =====
            const contactForm = document.querySelector('.contact-form-wrapper');
            setTimeout(() => {
                contactForm.style.opacity = '1';
                contactForm.style.transform = 'translateY(0)';
            }, 1000);

            // ===== ANIMATE LOCATION CARD =====
            const locationCard = document.querySelector('.location-card');
            setTimeout(() => {
                locationCard.style.opacity = '1';
                locationCard.style.transform = 'translateY(0)';
            }, 600);

            // ===== ANIMATE MAP CONTAINER =====
            const mapContainer = document.querySelector('.map-container');
            setTimeout(() => {
                mapContainer.style.opacity = '1';
                mapContainer.style.transform = 'translateY(0)';
            }, 800);

            // ===== ANIMATE FAQ ITEMS =====
            const faqItems = document.querySelectorAll('.accordion-item');
            faqItems.forEach((item, index) => {
                setTimeout(() => {
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                }, index * 100 + 500);
            });

            // ===== ANIMATE CTA CONTENT =====
            const ctaContent = document.querySelector('.contact-cta-content');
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

            // ===== CONTACT FORM VALIDATION =====
       // ===== CONTACT FORM VALIDATION =====
const contactFormElement = document.getElementById('contactForm');
const formSuccess = document.getElementById('formSuccess');

// Handle form submission
if (contactFormElement) {
    contactFormElement.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (validateForm()) {
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
            submitBtn.disabled = true;
            
            // AJAX se form submit karna
            const formData = new FormData(this);
            
            fetch('', { // Same page pe submit karega
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json'
                }
            })
            .then(response => response.text())
            .then(data => {
                // Success message show karna
                formSuccess.classList.add('show');
                
                // Scroll to success message
                formSuccess.scrollIntoView({ behavior: 'smooth' });
                
                // Form reset karna
                contactFormElement.reset();
                
                // Button reset karna
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                
                // Success message hide after 5 seconds
                setTimeout(() => {
                    formSuccess.classList.remove('show');
                }, 5000);
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Sorry, there was an error sending your message. Please try again.');
                
                // Button reset karna
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        }
    });
}
            
            // Real-time validation for form fields
            document.querySelectorAll('.form-control').forEach(input => {
                input.addEventListener('blur', function() {
                    const field = this;
                    
                    if (field.id === 'firstName' || field.id === 'lastName') {
                        if (!field.value.trim()) {
                            field.classList.add('error');
                            document.getElementById(field.id + 'Error').style.display = 'block';
                        } else {
                            field.classList.remove('error');
                            document.getElementById(field.id + 'Error').style.display = 'none';
                        }
                    }
                    
                    if (field.id === 'email') {
                        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!field.value.trim() || !emailRegex.test(field.value)) {
                            field.classList.add('error');
                            document.getElementById('emailError').style.display = 'block';
                        } else {
                            field.classList.remove('error');
                            document.getElementById('emailError').style.display = 'none';
                        }
                    }
                    
                    if (field.id === 'phone') {
                        const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
                        if (!field.value.trim() || !phoneRegex.test(field.value.replace(/[^\d+]/g, ''))) {
                            field.classList.add('error');
                            document.getElementById('phoneError').style.display = 'block';
                        } else {
                            field.classList.remove('error');
                            document.getElementById('phoneError').style.display = 'none';
                        }
                    }
                    
                    if (field.id === 'subject') {
                        if (!field.value) {
                            field.classList.add('error');
                            document.getElementById('subjectError').style.display = 'block';
                        } else {
                            field.classList.remove('error');
                            document.getElementById('subjectError').style.display = 'none';
                        }
                    }
                    
                    if (field.id === 'message') {
                        if (!field.value.trim()) {
                            field.classList.add('error');
                            document.getElementById('messageError').style.display = 'block';
                        } else {
                            field.classList.remove('error');
                            document.getElementById('messageError').style.display = 'none';
                        }
                    }
                });
            });
            
            // DROPDOWN MENU HOVER EFFECT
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

        <?php
// ===== CONTACT FORM PROCESSING =====
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Form data collect karna
    $firstName = htmlspecialchars(trim($_POST['firstName']));
    $lastName = htmlspecialchars(trim($_POST['lastName']));
    $email = htmlspecialchars(trim($_POST['email']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));
    $newsletter = isset($_POST['newsletter']) ? "Yes" : "No";
    
    // Aapka Gmail address (yahi pe form data aayega)
    $to = "anasmajid938@gmail.com";
    
    // Email ka subject
    $email_subject = "Swift Express - New Contact Form: " . $subject;
    
    // Email ka body (message)
    $email_body = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: #0941BA; color: white; padding: 20px; text-align: center; }
            .content { padding: 20px; border: 1px solid #ddd; }
            .field { margin-bottom: 15px; }
            .label { font-weight: bold; color: #0941BA; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>Swift Express - New Contact Form Submission</h2>
            </div>
            <div class='content'>
                <div class='field'>
                    <span class='label'>Name:</span> $firstName $lastName
                </div>
                <div class='field'>
                    <span class='label'>Email:</span> $email
                </div>
                <div class='field'>
                    <span class='label'>Phone:</span> $phone
                </div>
                <div class='field'>
                    <span class='label'>Subject:</span> $subject
                </div>
                <div class='field'>
                    <span class='label'>Message:</span><br>
                    $message
                </div>
                <div class='field'>
                    <span class='label'>Newsletter Subscription:</span> $newsletter
                </div>
                <div class='field'>
                    <span class='label'>Submission Time:</span> " . date('Y-m-d H:i:s') . "
                </div>
            </div>
        </div>
    </body>
    </html>
    ";
    
    // Email headers
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: Swift Express <noreply@swiftexpress.com>" . "\r\n";
    $headers .= "Reply-To: $email" . "\r\n";
    
    // Email send karna
    if (mail($to, $email_subject, $email_body, $headers)) {
        // Success message ke liye JavaScript variable set karna
        echo '<script>const formSubmitted = true;</script>';
    } else {
        echo '<script>const formSubmitted = false; alert("Sorry, there was an error sending your message. Please try again later.");</script>';
    }
}
?>
    </script>
</body>
</html>