<?php
session_start();
$page_title = "Swift Express - Our Features & Capabilities";
$active_page = "features";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    
    <!-- Meta Tags for SEO -->
    <meta name="description" content="Discover the advanced features and capabilities of Swift Express - Real-time tracking, secure storage, professional packing, and more.">
    <meta name="keywords" content="moving features, real-time tracking, secure storage, packing services, logistics solutions, moving technology">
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
        
        /* ===== FEATURES HERO ===== */
        .features-hero {
            min-height: 70vh;
            background: linear-gradient(rgba(0, 0, 0, 0.85), rgba(0, 0, 0, 0.85)), 
                        url('https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            color: white;
            padding-top: 120px;
            position: relative;
            overflow: hidden;
        }
        
        .features-hero:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 70% 50%, rgba(9, 65, 186, 0.3), transparent 70%);
            z-index: 1;
        }
        
        .features-hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }
        
        .features-hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            opacity: 0;
            transform: translateY(30px);
            background: linear-gradient(to right, white, #a0c8ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .features-hero-content p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0;
            transform: translateY(30px);
            color: rgba(255, 255, 255, 0.9);
            max-width: 700px;
            margin: 0 auto 30px;
        }
        
        /* ===== MAIN FEATURES SECTION ===== */
        .main-features-section {
            background: var(--light-bg);
        }
        
        .feature-card {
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
        
        .feature-card:before {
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
        
        .feature-card:hover:before {
            transform: scaleX(1);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .feature-icon {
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
        
        .feature-card:hover .feature-icon {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 10px 20px rgba(9, 65, 186, 0.3);
        }
        
        .feature-icon i {
            font-size: 2.5rem;
            color: white;
        }
        
        .feature-card h3 {
            color: var(--primary-blue);
            margin-bottom: 15px;
        }
        
        .feature-card p {
            color: var(--light-text);
            margin-bottom: 20px;
        }
        
        /* ===== TRACKING SYSTEM SECTION ===== */
        .tracking-system-section {
            background: var(--white);
        }
        
        .tracking-demo {
            background: linear-gradient(135deg, rgba(9, 65, 186, 0.05), rgba(27, 88, 134, 0.05));
            border-radius: var(--border-radius);
            padding: 40px;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow);
            opacity: 0;
            transform: translateY(30px);
        }
        
        .tracking-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(9, 65, 186, 0.1);
        }
        
        .tracking-id {
            font-family: 'Roboto Slab', serif;
            font-weight: 700;
            color: var(--primary-blue);
            font-size: 1.3rem;
        }
        
        .tracking-status {
            background: linear-gradient(135deg, var(--accent-red), var(--accent-orange));
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .tracking-progress {
            margin: 40px 0;
        }
        
        .progress-steps {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin-bottom: 20px;
        }
        
        .progress-steps:before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 3px;
            background: rgba(0, 0, 0, 0.1);
            transform: translateY(-50%);
            z-index: 1;
        }
        
        .progress-bar {
            position: absolute;
            top: 50%;
            left: 0;
            height: 3px;
            background: linear-gradient(to right, var(--primary-blue), var(--accent-red));
            transform: translateY(-50%);
            z-index: 2;
            transition: width 0.5s ease;
        }
        
        .step {
            position: relative;
            z-index: 3;
            text-align: center;
            width: 25%;
        }
        
        .step-circle {
            width: 40px;
            height: 40px;
            background: var(--white);
            border: 3px solid rgba(0, 0, 0, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            transition: var(--transition);
        }
        
        .step.active .step-circle {
            background: var(--primary-blue);
            border-color: var(--primary-blue);
            color: white;
        }
        
        .step.completed .step-circle {
            background: var(--primary-blue);
            border-color: var(--primary-blue);
            color: white;
        }
        
        .step-text {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--dark-text);
        }
        
        .step.active .step-text {
            color: var(--primary-blue);
        }
        
        /* ===== TECHNOLOGY SECTION ===== */
        .technology-section {
            background: linear-gradient(135deg, rgba(9, 65, 186, 0.03), rgba(27, 88, 134, 0.03));
        }
        
        .tech-card {
            background: var(--white);
            border-radius: var(--border-radius);
            padding: 30px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            height: 100%;
            opacity: 0;
            transform: translateY(30px);
            display: flex;
            align-items: flex-start;
            gap: 20px;
        }
        
        .tech-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .tech-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--accent-red), var(--accent-orange));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: var(--transition);
        }
        
        .tech-card:hover .tech-icon {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 10px 20px rgba(223, 20, 17, 0.3);
        }
        
        .tech-icon i {
            font-size: 1.8rem;
            color: white;
        }
        
        .tech-content h4 {
            color: var(--primary-blue);
            margin-bottom: 10px;
        }
        
        /* ===== SECURITY FEATURES ===== */
        .security-section {
            background: var(--light-bg);
        }
        
        .security-badge {
            display: inline-flex;
            align-items: center;
            background: rgba(9, 65, 186, 0.1);
            padding: 10px 20px;
            border-radius: 25px;
            margin-bottom: 20px;
        }
        
        .security-badge i {
            color: var(--primary-blue);
            margin-right: 10px;
            font-size: 1.2rem;
        }
        
        /* ===== MOBILE APP SECTION ===== */
        .mobile-app-section {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .mobile-app-section:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 30% 70%, rgba(223, 20, 17, 0.2), transparent 70%);
            z-index: 1;
        }
        
        .mobile-app-content {
            position: relative;
            z-index: 2;
        }
        
        .mobile-screenshot {
            position: relative;
            opacity: 0;
            transform: translateX(-50px);
        }
        
        .mobile-frame {
            width: 280px;
            height: 550px;
            background: #222;
            border-radius: 40px;
            padding: 15px;
            margin: 0 auto;
            position: relative;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            border: 5px solid #333;
        }
        
        .screen {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #1a1a1a, #333);
            border-radius: 25px;
            overflow: hidden;
            position: relative;
        }
        
        .app-store-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            justify-content: center;
        }
        
        .app-store-btn {
            display: inline-flex;
            align-items: center;
            background: white;
            color: #333;
            padding: 12px 25px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }
        
        .app-store-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            color: #333;
        }
        
        .app-store-btn i {
            font-size: 1.5rem;
            margin-right: 10px;
        }
        
        /* ===== BENEFITS SECTION ===== */
        .benefits-section {
            background: var(--white);
        }
        
        .benefit-item {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 30px;
            opacity: 0;
            transform: translateY(30px);
        }
        
        .benefit-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: var(--transition);
        }
        
        .benefit-item:hover .benefit-icon {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 10px 20px rgba(9, 65, 186, 0.3);
        }
        
        .benefit-icon i {
            font-size: 1.5rem;
            color: white;
        }
        
        .benefit-content h4 {
            color: var(--primary-blue);
            margin-bottom: 10px;
        }
        
        /* ===== COMPARISON SECTION ===== */
        .comparison-section {
            background: var(--light-bg);
        }
        
        .comparison-table {
            background: var(--white);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            opacity: 0;
            transform: translateY(30px);
        }
        
        .table-header {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .table-header h4 {
            margin-bottom: 0;
            color: white;
        }
        
        .table-row {
            display: flex;
            padding: 15px 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .table-row:last-child {
            border-bottom: none;
        }
        
        .feature-name {
            flex: 1;
            font-weight: 600;
            color: var(--dark-text);
        }
        
        .feature-status {
            width: 200px;
            text-align: center;
            display: flex;
            justify-content: center;
            gap: 40px;
        }
        
        .check-mark {
            color: #28a745;
            font-size: 1.2rem;
        }
        
        .cross-mark {
            color: var(--accent-red);
            font-size: 1.2rem;
        }
        
        /* ===== CTA SECTION ===== */
        .features-cta {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: white;
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }
        
        .features-cta:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 70% 30%, rgba(223, 20, 17, 0.2), transparent 70%);
            z-index: 1;
        }
        
        .features-cta-content {
            position: relative;
            z-index: 2;
            text-align: center;
            opacity: 0;
            transform: translateY(30px);
        }
        
        .features-cta-content h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }
        
        .features-cta-content p {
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
            
            .feature-card {
                padding: 30px 20px;
            }
            
            .feature-status {
                width: 150px;
                gap: 20px;
            }
            
            .mobile-frame {
                width: 250px;
                height: 500px;
            }
        }
        
        @media (max-width: 768px) {
            .features-hero-content h1 {
                font-size: 2.5rem;
            }
            
            .section-title h2 {
                font-size: 2rem;
            }
            
            .section-padding {
                padding: 60px 0;
            }
            
            .features-cta-content h2 {
                font-size: 2rem;
            }
            
            .progress-steps {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }
            
            .step {
                width: 100%;
                display: flex;
                align-items: center;
                gap: 15px;
            }
            
            .step-circle {
                margin: 0;
            }
            
            .progress-steps:before {
                display: none;
            }
            
            .progress-bar {
                display: none;
            }
            
            .feature-status {
                width: 120px;
                gap: 15px;
            }
        }
        
        @media (max-width: 576px) {
            .features-hero-content h1 {
                font-size: 2rem;
            }
            
            .features-hero-content p {
                font-size: 1rem;
            }
            
            .section-title h2 {
                font-size: 1.8rem;
            }
            
            .features-cta-content h2 {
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
            
            .tracking-demo {
                padding: 25px;
            }
            
            .app-store-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .app-store-btn {
                width: 200px;
                justify-content: center;
            }
            
            .mobile-frame {
                width: 220px;
                height: 450px;
            }
            
            .table-row {
                flex-direction: column;
                gap: 10px;
            }
            
            .feature-status {
                width: 100%;
                justify-content: flex-start;
                gap: 30px;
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
    
    <!-- Features Hero Section -->
    <section class="features-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="features-hero-content">
                        <h1>Advanced Features for Seamless Moving</h1>
                        <p>Experience the future of moving with our innovative features designed to make your relocation journey smooth, transparent, and stress-free.</p>
                        <a href="#main-features" class="btn btn-secondary-custom me-3">
                            <i class="fas fa-star me-2"></i>Explore Features
                        </a>
                        <a href="#tracking" class="btn btn-primary-custom">
                            <i class="fas fa-map-marker-alt me-2"></i>Live Tracking Demo
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Main Features Section -->
    <section id="main-features" class="main-features-section section-padding">
        <div class="container">
            <div class="section-title">
                <h2>Our Core Features</h2>
                <p>Powerful tools and services that set us apart in the moving industry</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card" data-aos="fade-up" data-aos-delay="100">
                        <div class="feature-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h3>Real-Time Tracking</h3>
                        <p>Track your shipment in real-time with GPS technology. Get live updates on location, estimated arrival, and delivery status.</p>
                        <a href="#tracking" class="btn btn-primary-custom">See Demo</a>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3>Secure Storage</h3>
                        <p>Climate-controlled storage facilities with 24/7 security monitoring and insurance coverage for your peace of mind.</p>
                        <a href="#security" class="btn btn-primary-custom">Learn More</a>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card" data-aos="fade-up" data-aos-delay="300">
                        <div class="feature-icon">
                            <i class="fas fa-box-open"></i>
                        </div>
                        <h3>Professional Packing</h3>
                        <p>Expert packing services using high-quality materials and techniques to ensure maximum protection for your belongings.</p>
                        <a href="#technology" class="btn btn-primary-custom">View Details</a>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card" data-aos="fade-up" data-aos-delay="100">
                        <div class="feature-icon">
                            <i class="fas fa-robot"></i>
                        </div>
                        <h3>AI-Powered Logistics</h3>
                        <p>Advanced AI algorithms optimize routes and schedules for maximum efficiency and timely deliveries.</p>
                        <a href="#technology" class="btn btn-primary-custom">Explore Tech</a>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
                        <div class="feature-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h3>Mobile App Access</h3>
                        <p>Manage your entire move from your smartphone with our intuitive mobile app available on iOS and Android.</p>
                        <a href="#mobile-app" class="btn btn-primary-custom">Get App</a>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card" data-aos="fade-up" data-aos-delay="300">
                        <div class="feature-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h3>24/7 Support</h3>
                        <p>Round-the-clock customer support via phone, chat, and email to assist you at every step of your move.</p>
                        <a href="#benefits" class="btn btn-primary-custom">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Tracking System Demo -->
    <section id="tracking" class="tracking-system-section section-padding">
        <div class="container">
            <div class="section-title">
                <h2>Real-Time Tracking System</h2>
                <p>Experience our advanced tracking technology that keeps you informed every step of the way</p>
            </div>
            
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="tracking-demo" data-aos="fade-right">
                        <div class="tracking-header">
                            <div class="tracking-id">TRACKING ID: #SE789456123</div>
                            <div class="tracking-status">IN TRANSIT</div>
                        </div>
                        
                        <div class="tracking-progress">
                            <div class="progress-steps">
                                <div class="progress-bar" style="width: 60%;"></div>
                                
                                <div class="step completed">
                                    <div class="step-circle">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div class="step-text">Pickup</div>
                                </div>
                                
                                <div class="step completed">
                                    <div class="step-circle">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div class="step-text">Processing</div>
                                </div>
                                
                                <div class="step active">
                                    <div class="step-circle">
                                        <i class="fas fa-truck"></i>
                                    </div>
                                    <div class="step-text">In Transit</div>
                                </div>
                                
                                <div class="step">
                                    <div class="step-circle">
                                        <i class="fas fa-home"></i>
                                    </div>
                                    <div class="step-text">Delivery</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="tracking-info">
                            <div class="row">
                                <div class="col-6">
                                    <div class="info-item mb-3">
                                        <div class="info-label">Current Location</div>
                                        <div class="info-value">Springfield, IL</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="info-item mb-3">
                                        <div class="info-label">Estimated Delivery</div>
                                        <div class="info-value">Tomorrow, 2:00 PM</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="info-item mb-3">
                                        <div class="info-label">Driver</div>
                                        <div class="info-value">Michael Rodriguez</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="info-item mb-3">
                                        <div class="info-label">Vehicle</div>
                                        <div class="info-value">Truck #SWE-789</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                    <h3 class="mb-4">Advanced Tracking Technology</h3>
                    <p class="mb-4">Our real-time tracking system uses state-of-the-art GPS technology to provide you with accurate, up-to-the-minute information about your shipment.</p>
                    
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-bell"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Live Notifications</h4>
                            <p>Get instant updates via SMS, email, or app notifications for every milestone in your shipment's journey.</p>
                        </div>
                    </div>
                    
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-map"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Interactive Maps</h4>
                            <p>View your shipment's exact location on detailed, interactive maps with route optimization.</p>
                        </div>
                    </div>
                    
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-history"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Journey History</h4>
                            <p>Access complete history and timeline of your shipment from pickup to delivery.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Technology Features -->
    <section id="technology" class="technology-section section-padding">
        <div class="container">
            <div class="section-title">
                <h2>Advanced Technology</h2>
                <p>Cutting-edge technology that powers our moving services</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="tech-card" data-aos="fade-right">
                        <div class="tech-icon">
                            <i class="fas fa-brain"></i>
                        </div>
                        <div class="tech-content">
                            <h4>AI Route Optimization</h4>
                            <p>Our artificial intelligence algorithms analyze traffic patterns, weather conditions, and road closures to determine the most efficient routes, saving time and fuel costs.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="tech-card" data-aos="fade-left">
                        <div class="tech-icon">
                            <i class="fas fa-database"></i>
                        </div>
                        <div class="tech-content">
                            <h4>Smart Inventory Management</h4>
                            <p>Automated inventory tracking system with barcode scanning and digital cataloging for complete visibility of your items throughout the moving process.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="tech-card" data-aos="fade-right" data-aos-delay="100">
                        <div class="tech-icon">
                            <i class="fas fa-cloud"></i>
                        </div>
                        <div class="tech-content">
                            <h4>Cloud-Based Platform</h4>
                            <p>Access your moving documents, contracts, and information from anywhere with our secure cloud platform. All data is encrypted and backed up for security.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="tech-card" data-aos="fade-left" data-aos-delay="100">
                        <div class="tech-icon">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <div class="tech-content">
                            <h4>Real-Time Analytics</h4>
                            <p>Comprehensive dashboard with real-time analytics and reporting for both customers and our operations team to monitor performance and efficiency.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Security Features -->
    <section id="security" class="security-section section-padding">
        <div class="container">
            <div class="section-title">
                <h2>Security & Safety</h2>
                <p>Your belongings are protected with multiple layers of security</p>
            </div>
            
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="security-badge">
                        <i class="fas fa-shield-alt"></i>
                        <span>Enterprise-Grade Security</span>
                    </div>
                    <h3 class="mb-4">Protection at Every Level</h3>
                    <p class="mb-4">We understand that your belongings are precious. That's why we've implemented comprehensive security measures at every stage of the moving process.</p>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <h5><i class="fas fa-lock text-primary me-2"></i>Secure Facilities</h5>
                                <p class="small">24/7 monitored warehouses with biometric access control</p>
                            </div>
                            <div class="mb-4">
                                <h5><i class="fas fa-camera text-primary me-2"></i>Surveillance</h5>
                                <p class="small">CCTV coverage throughout all our facilities and vehicles</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <h5><i class="fas fa-user-shield text-primary me-2"></i>Vetted Staff</h5>
                                <p class="small">All employees undergo comprehensive background checks</p>
                            </div>
                            <div class="mb-4">
                                <h5><i class="fas fa-file-contract text-primary me-2"></i>Insurance</h5>
                                <p class="small">Full insurance coverage for all transported items</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-fingerprint"></i>
                        </div>
                        <h3>Secure Access Control</h3>
                        <p>Our storage facilities use biometric authentication and multi-factor access control to ensure only authorized personnel can access your belongings.</p>
                        
                        <div class="mt-4">
                            <h5>Security Features Include:</h5>
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Biometric fingerprint scanners</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>24/7 security personnel</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Motion detection systems</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Fire suppression systems</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Climate-controlled environments</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Mobile App Section -->
    <section id="mobile-app" class="mobile-app-section section-padding">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="mobile-app-content">
                        <div class="section-title text-start">
                            <h2 class="text-white">Swift Express Mobile App</h2>
                            <p class="text-white-75">Everything you need for your move, right in your pocket</p>
                        </div>
                        
                        <div class="mb-4">
                            <p class="text-white-75">Download our mobile app to manage your entire moving experience from your smartphone. Available for both iOS and Android devices.</p>
                        </div>
                        
                        <div class="app-features mb-4">
                            <div class="row">
                                <div class="col-6">
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="fas fa-check-circle text-white me-2"></i>
                                        <span class="text-white">Track Shipments</span>
                                    </div>
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="fas fa-check-circle text-white me-2"></i>
                                        <span class="text-white">Book Services</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="fas fa-check-circle text-white me-2"></i>
                                        <span class="text-white">Get Quotes</span>
                                    </div>
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="fas fa-check-circle text-white me-2"></i>
                                        <span class="text-white">Contact Support</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="app-store-buttons">
                            <a href="#" class="app-store-btn">
                                <i class="fab fa-apple"></i>
                                <div>
                                    <div style="font-size: 0.8rem;">Download on the</div>
                                    <div style="font-size: 1.2rem;">App Store</div>
                                </div>
                            </a>
                            <a href="#" class="app-store-btn">
                                <i class="fab fa-google-play"></i>
                                <div>
                                    <div style="font-size: 0.8rem;">Get it on</div>
                                    <div style="font-size: 1.2rem;">Google Play</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                    <div class="mobile-screenshot">
                        <div class="mobile-frame">
                            <div class="screen">
                                <!-- App screen content could be an image or animation -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Benefits Section -->
    <section id="benefits" class="benefits-section section-padding">
        <div class="container">
            <div class="section-title">
                <h2>Customer Benefits</h2>
                <p>How our features translate into real benefits for you</p>
            </div>
            
            <div class="row">
                <div class="col-lg-6">
                    <div class="benefit-item" data-aos="fade-right">
                        <div class="benefit-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Time Savings</h4>
                            <p>Our automated systems and optimized processes save you valuable time throughout your moving journey.</p>
                        </div>
                    </div>
                    
                    <div class="benefit-item" data-aos="fade-right" data-aos-delay="100">
                        <div class="benefit-icon">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Cost Efficiency</h4>
                            <p>Transparent pricing with no hidden fees. Our optimized routes and processes help reduce overall moving costs.</p>
                        </div>
                    </div>
                    
                    <div class="benefit-item" data-aos="fade-right" data-aos-delay="200">
                        <div class="benefit-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Peace of Mind</h4>
                            <p>Knowing your belongings are tracked, secured, and professionally handled gives you complete peace of mind.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="benefit-item" data-aos="fade-left">
                        <div class="benefit-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Real-Time Visibility</h4>
                            <p>Stay informed with real-time updates on your shipment's location, status, and estimated delivery times.</p>
                        </div>
                    </div>
                    
                    <div class="benefit-item" data-aos="fade-left" data-aos-delay="100">
                        <div class="benefit-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Professional Handling</h4>
                            <p>Expert movers trained in proper handling techniques ensure your belongings arrive in perfect condition.</p>
                        </div>
                    </div>
                    
                    <div class="benefit-item" data-aos="fade-left" data-aos-delay="200">
                        <div class="benefit-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Better Communication</h4>
                            <p>Multiple communication channels and regular updates keep you informed at every stage of the process.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Comparison Section -->
    <section class="comparison-section section-padding">
        <div class="container">
            <div class="section-title">
                <h2>Why Choose Swift Express</h2>
                <p>See how we compare to traditional moving companies</p>
            </div>
            
            <div class="comparison-table" data-aos="fade-up">
                <div class="table-header">
                    <h4>Feature Comparison</h4>
                </div>
                
                <div class="table-row">
                    <div class="feature-name">Real-Time Tracking</div>
                    <div class="feature-status">
                        <span class="check-mark"><i class="fas fa-check-circle"></i></span>
                        <span class="cross-mark"><i class="fas fa-times-circle"></i></span>
                    </div>
                </div>
                
                <div class="table-row">
                    <div class="feature-name">Mobile App Access</div>
                    <div class="feature-status">
                        <span class="check-mark"><i class="fas fa-check-circle"></i></span>
                        <span class="cross-mark"><i class="fas fa-times-circle"></i></span>
                    </div>
                </div>
                
                <div class="table-row">
                    <div class="feature-name">24/7 Customer Support</div>
                    <div class="feature-status">
                        <span class="check-mark"><i class="fas fa-check-circle"></i></span>
                        <span class="cross-mark"><i class="fas fa-times-circle"></i></span>
                    </div>
                </div>
                
                <div class="table-row">
                    <div class="feature-name">GPS Vehicle Tracking</div>
                    <div class="feature-status">
                        <span class="check-mark"><i class="fas fa-check-circle"></i></span>
                        <span class="cross-mark"><i class="fas fa-times-circle"></i></span>
                    </div>
                </div>
                
                <div class="table-row">
                    <div class="feature-name">Online Booking & Payment</div>
                    <div class="feature-status">
                        <span class="check-mark"><i class="fas fa-check-circle"></i></span>
                        <span class="cross-mark"><i class="fas fa-times-circle"></i></span>
                    </div>
                </div>
                
                <div class="table-row">
                    <div class="feature-name">Climate-Controlled Storage</div>
                    <div class="feature-status">
                        <span class="check-mark"><i class="fas fa-check-circle"></i></span>
                        <span class="cross-mark"><i class="fas fa-times-circle"></i></span>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-5">
                <div class="row justify-content-center">
                    <div class="col-md-3">
                        <h4>Swift Express</h4>
                        <p class="text-success">All Features Included</p>
                    </div>
                    <div class="col-md-3">
                        <h4>Traditional Movers</h4>
                        <p class="text-danger">Limited Features</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section class="features-cta">
        <div class="container">
            <div class="features-cta-content" data-aos="fade-up">
                <h2>Ready to Experience Advanced Moving?</h2>
                <p>Join thousands of satisfied customers who have trusted Swift Express for their moving needs. Experience the difference of advanced features and professional service.</p>
                <a href="contact.php" class="btn btn-secondary-custom me-3">
                    <i class="fas fa-calendar-alt me-2"></i>Schedule Your Move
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
            const heroContent = document.querySelector('.features-hero-content');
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

            // ===== ANIMATE FEATURE CARDS =====
            const featureCards = document.querySelectorAll('.feature-card');
            featureCards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 150 + 800);
            });

            // ===== ANIMATE TECH CARDS =====
            const techCards = document.querySelectorAll('.tech-card');
            techCards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 150 + 600);
            });

            // ===== ANIMATE BENEFIT ITEMS =====
            const benefitItems = document.querySelectorAll('.benefit-item');
            benefitItems.forEach((item, index) => {
                setTimeout(() => {
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                }, index * 100 + 500);
            });

            // ===== ANIMATE TRACKING DEMO =====
            const trackingDemo = document.querySelector('.tracking-demo');
            setTimeout(() => {
                trackingDemo.style.opacity = '1';
                trackingDemo.style.transform = 'translateY(0)';
            }, 1000);

            // ===== ANIMATE MOBILE SCREENSHOT =====
            const mobileScreenshot = document.querySelector('.mobile-screenshot');
            setTimeout(() => {
                mobileScreenshot.style.opacity = '1';
                mobileScreenshot.style.transform = 'translateX(0)';
            }, 1200);

            // ===== ANIMATE COMPARISON TABLE =====
            const comparisonTable = document.querySelector('.comparison-table');
            setTimeout(() => {
                comparisonTable.style.opacity = '1';
                comparisonTable.style.transform = 'translateY(0)';
            }, 800);

            // ===== ANIMATE CTA CONTENT =====
            const ctaContent = document.querySelector('.features-cta-content');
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

            // ===== TRACKING PROGRESS ANIMATION =====
            const progressBar = document.querySelector('.progress-bar');
            setTimeout(() => {
                progressBar.style.width = '60%';
            }, 1500);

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