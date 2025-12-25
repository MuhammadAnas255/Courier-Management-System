<?php
session_start();
 $page_title = "Swift Express - Professional Moving Services";
 $active_page = "home";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    
    <!-- Meta Tags for SEO -->
    <meta name="description" content="Swift Express offers professional moving services for residential and commercial clients. Reliable, efficient, and stress-free moving solutions.">
    <meta name="keywords" content="moving services, professional movers, residential moving, commercial moving, packing services, storage solutions">
    <meta name="author" content="Swift Express">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="Swift Express - Professional Moving Services">
    <meta property="og:description" content="Swift Express delivers reliable, efficient, and stress-free moving solutions for homes and businesses.">
    <meta property="og:image" content="https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80">
    <meta property="og:url" content="https://swiftexpress.com">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    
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
        
        /* ===== HERO SECTION ===== */
        .hero-section {
            min-height: 100vh;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            color: white;
            padding-top: 80px;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 70% 50%, rgba(9, 65, 186, 0.3), transparent 70%);
            z-index: 1;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            opacity: 0;
            transform: translateY(30px);
        }
        
        .hero-content p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0;
            transform: translateY(30px);
        }
        
        .hero-buttons {
            opacity: 0;
            transform: translateY(30px);
        }
        
        .hero-gif {
            position: relative;
            z-index: 2;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            opacity: 0;
            transform: translateX(50px);
            width: 100%;
            height: 400px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .hero-gif img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 10px;
        }
        
        /* ===== SERVICES SECTION ===== */
        .services-section {
            background: var(--light-bg);
        }
        
        .service-card {
            background: var(--white);
            border-radius: var(--border-radius);
            padding: 30px;
            text-align: center;
            box-shadow: var(--shadow);
            transition: var(--transition);
            height: 100%;
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: translateY(30px);
        }
        
        .service-card:before {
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
        
        .service-card:hover:before {
            transform: scaleX(1);
        }
        
        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .service-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            transition: var(--transition);
        }
        
        .service-card:hover .service-icon {
            transform: scale(1.1);
            box-shadow: 0 10px 20px rgba(9, 65, 186, 0.3);
        }
        
        .service-icon i {
            font-size: 2rem;
            color: white;
        }
        
        .service-card h3 {
            color: var(--primary-blue);
        }
        
        /* ===== WHY CHOOSE US ===== */
        .feature-box {
            background: var(--white);
            padding: 30px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            text-align: center;
            transition: var(--transition);
            height: 100%;
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: translateY(30px);
        }
        
        .feature-box:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(9, 65, 186, 0.05), rgba(27, 88, 134, 0.05));
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .feature-box:hover:before {
            opacity: 1;
        }
        
        .feature-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .feature-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--accent-red), var(--accent-orange));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            transition: var(--transition);
        }
        
        .feature-box:hover .feature-icon {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 10px 20px rgba(223, 20, 17, 0.3);
        }
        
        .feature-icon i {
            font-size: 1.5rem;
            color: white;
        }
        
        /* ===== TESTIMONIALS SECTION ===== */
        .testimonials-section {
            background: linear-gradient(135deg, rgba(9, 65, 186, 0.05), rgba(27, 88, 134, 0.05));
        }
        
        .testimonial-card {
            background: var(--white);
            border-radius: var(--border-radius);
            padding: 30px;
            box-shadow: var(--shadow);
            height: 100%;
            position: relative;
            opacity: 0;
            transform: translateY(30px);
        }
        
        .testimonial-card:before {
            content: '\201C';
            font-size: 4rem;
            color: var(--primary-blue);
            opacity: 0.2;
            position: absolute;
            top: 10px;
            left: 20px;
        }
        
        .testimonial-content {
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }
        
        .testimonial-author {
            display: flex;
            align-items: center;
        }
        
        .author-image {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            margin-right: 15px;
            object-fit: cover;
        }
        
        .author-info h5 {
            margin-bottom: 0;
            color: var(--primary-blue);
        }
        
        .author-info p {
            margin-bottom: 0;
            color: var(--light-text);
            font-size: 0.9rem;
        }
        
        .rating {
            color: var(--accent-orange);
            margin-bottom: 15px;
        }
        
        /* ===== PRICING SECTION ===== */
        .pricing-section {
            background: var(--light-bg);
        }
        
        .pricing-card {
            background: var(--white);
            border-radius: var(--border-radius);
            padding: 30px;
            box-shadow: var(--shadow);
            height: 100%;
            transition: var(--transition);
            position: relative;
            opacity: 0;
            transform: translateY(30px);
        }
        
        .pricing-card.featured {
            transform: scale(1.05);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .pricing-card.featured:before {
            content: 'MOST POPULAR';
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--accent-red);
            color: white;
            padding: 5px 20px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .pricing-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .pricing-card.featured:hover {
            transform: scale(1.05) translateY(-10px);
        }
        
        .pricing-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .plan-name {
            font-size: 1.5rem;
            color: var(--primary-blue);
            margin-bottom: 10px;
        }
        
        .plan-price {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--dark-text);
        }
        
        .plan-price span {
            font-size: 1rem;
            color: var(--light-text);
            font-weight: 400;
        }
        
        .pricing-features {
            list-style: none;
            padding: 0;
            margin-bottom: 30px;
        }
        
        .pricing-features li {
            padding: 10px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
        }
        
        .pricing-features li i {
            color: var(--primary-blue);
            margin-right: 10px;
        }
        
        /* ===== STATS SECTION ===== */
        .stats-section {
            background: linear-gradient(rgba(9, 65, 186, 0.9), rgba(27, 88, 134, 0.9)), 
                        url('https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .stats-section:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 30% 70%, rgba(223, 20, 17, 0.2), transparent 70%);
            z-index: 1;
        }
        
        .stat-box {
            text-align: center;
            padding: 30px;
            position: relative;
            z-index: 2;
            opacity: 0;
            transform: translateY(30px);
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 10px;
            color: white;
            display: inline-block;
            position: relative;
        }
        
        .stat-number:after {
            content: '+';
            position: absolute;
            top: 0;
            right: -20px;
            font-size: 1.5rem;
        }
        
        .stat-text {
            font-size: 1.2rem;
            opacity: 0.9;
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
        
        .accordion-button:after {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%230941BA'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
        }
        
        /* ===== CTA SECTION ===== */
        .cta-section {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: white;
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }
        
        .cta-section:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 70% 30%, rgba(223, 20, 17, 0.2), transparent 70%);
            z-index: 1;
        }
        
        .cta-content {
            position: relative;
            z-index: 2;
            text-align: center;
            opacity: 0;
            transform: translateY(30px);
        }
        
        .cta-content h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }
        
        .cta-content p {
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
            position: relative;
            display: inline-block;
        }
        
        .footer-links ul li a:before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--primary-blue);
            transition: width 0.3s ease;
        }
        
        .footer-links ul li a:hover {
            color: white;
        }
        
        .footer-links ul li a:hover:before {
            width: 100%;
        }
        
        .contact-info i {
            color: var(--primary-blue);
            margin-right: 10px;
            width: 20px;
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
        
        /* ===== ANIMATIONS ===== */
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
        
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        
        .animate-on-scroll.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* ===== PROCESS SECTION ===== */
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
        
        /* ===== TEAM SECTION ===== */
        .team-section {
            background: var(--white);
        }
        
        .team-member {
            text-align: center;
            padding: 30px 15px;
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
            background: rgba(9, 65, 186, 0.9);
            padding: 10px 0;
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }
        
        .team-member:hover .member-social {
            transform: translateY(0);
        }
        
        .member-social a {
            color: white;
            margin: 0 5px;
            font-size: 1rem;
        }
        
        .member-info h4 {
            color: var(--primary-blue);
            margin-bottom: 5px;
        }
        
        .member-info p {
            color: var(--light-text);
            margin-bottom: 15px;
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
        }
        
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }
            
            .section-title h2 {
                font-size: 2rem;
            }
            
            .section-padding {
                padding: 60px 0;
            }
            
            .stat-number {
                font-size: 2.5rem;
            }
            
            .cta-content h2 {
                font-size: 2rem;
            }
            
            .pricing-card.featured {
                transform: scale(1);
            }
            
            .hero-gif {
                margin-top: 30px;
                height: 300px;
            }
        }
        
        @media (max-width: 576px) {
            .hero-content h1 {
                font-size: 2rem;
            }
            
            .hero-content p {
                font-size: 1rem;
            }
            
            .section-title h2 {
                font-size: 1.8rem;
            }
            
            .stat-number {
                font-size: 2rem;
            }
            
            .cta-content h2 {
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
            
            .hero-gif {
                height: 250px;
            }
        }

        /* ===== ENHANCED HERO GIF SECTION ===== */
.hero-gif {
    position: relative;
    z-index: 2;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
    opacity: 0;
    transform: translateX(50px);
    width: 100%;
    height: 400px;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, rgba(9, 65, 186, 0.1), rgba(27, 88, 134, 0.1));
    border: 5px solid rgba(255, 255, 255, 0.3);
    animation: floatGif 3s infinite ease-in-out;
}

@keyframes floatGif {
    0%, 100% { transform: translateX(50px) translateY(0); }
    50% { transform: translateX(50px) translateY(-10px); }
}

.hero-gif img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 10px;
    transition: transform 0.5s ease;
}

.hero-gif:hover img {
    transform: scale(1.05);
}
/* ===== COURIER CAROUSEL STYLES ===== */
.hero-gif .carousel {
    height: 100%;
    border-radius: 10px;
    overflow: hidden;
}

.hero-gif .carousel-inner {
    height: 100%;
    border-radius: 10px;
}

.hero-gif .carousel-item {
    height: 100%;
    position: relative;
}

.hero-gif .carousel-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 10px;
}

.hero-gif .carousel-caption {
    background: rgba(0, 0, 0, 0.6);
    padding: 15px 20px;
    border-radius: 10px;
    bottom: 30px;
    left: 20px;
    right: 20px;
    width: auto;
}

.hero-gif .carousel-caption h5 {
    color: var(--primary-blue);
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 5px;
}

.hero-gif .carousel-caption p {
    color: white;
    font-size: 0.9rem;
    margin-bottom: 0;
}

.hero-gif .carousel-indicators {
    bottom: 10px;
    margin-bottom: 0;
}

.hero-gif .carousel-indicators button {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid white;
    background: transparent;
    margin: 0 5px;
}

.hero-gif .carousel-indicators button.active {
    background: var(--accent-red);
    border-color: var(--accent-red);
}

.hero-gif .carousel-control-prev,
.hero-gif .carousel-control-next {
    width: 40px;
    height: 40px;
    background: rgba(0, 0, 0, 0.5);
    border-radius: 50%;
    top: 50%;
    transform: translateY(-50%);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.hero-gif:hover .carousel-control-prev,
.hero-gif:hover .carousel-control-next {
    opacity: 1;
}

.hero-gif .carousel-control-prev {
    left: 15px;
}

.hero-gif .carousel-control-next {
    right: 15px;
}

.hero-gif .carousel-control-prev-icon,
.hero-gif .carousel-control-next-icon {
    width: 20px;
    height: 20px;
}

/* Remove tracking badge styles since we're removing live tracking */
.tracking-badge {
    display: none;
}
.tracking-badge {
    position: absolute;
    top: 20px;
    right: 20px;
    background: rgba(223, 20, 17, 0.9);
    color: white;
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    display: flex;
    align-items: center;
    backdrop-filter: blur(5px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    z-index: 10;
}

.live-pulse {
    width: 10px;
    height: 10px;
    background: #00ff00;
    border-radius: 50%;
    margin-right: 8px;
    animation: pulse 1.5s infinite;
    box-shadow: 0 0 10px #00ff00;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

/* ===== ENHANCED HERO CONTENT ===== */
.hero-content h1 {
    font-size: 3.5rem;
    margin-bottom: 20px;
    opacity: 0;
    transform: translateY(30px);
    background: linear-gradient(to right, white, #a0c8ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
}

.hero-content p {
    font-size: 1.2rem;
    margin-bottom: 30px;
    opacity: 0;
    transform: translateY(30px);
    color: rgba(255, 255, 255, 0.9);
    line-height: 1.8;
    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
}

.hero-buttons {
    opacity: 0;
    transform: translateY(30px);
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

/* ===== ENHANCED BUTTONS ===== */
.btn-secondary-custom {
    background: linear-gradient(135deg, var(--accent-red), var(--accent-orange));
    color: white !important;
    border: none;
    border-radius: 30px;
    padding: 12px 30px;
    font-weight: 600;
    transition: var(--transition);
    position: relative;
    overflow: hidden;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 5px 15px rgba(223, 20, 17, 0.4);
}

.btn-secondary-custom:before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.7s ease;
}

.btn-secondary-custom:hover:before {
    left: 100%;
}

.btn-secondary-custom:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(223, 20, 17, 0.5);
}

.btn-primary-custom {
    background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
    color: white !important;
    border: none;
    border-radius: 30px;
    padding: 12px 30px;
    font-weight: 600;
    transition: var(--transition);
    position: relative;
    overflow: hidden;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 5px 15px rgba(9, 65, 186, 0.4);
}

.btn-primary-custom:before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.7s ease;
}

.btn-primary-custom:hover:before {
    left: 100%;
}

.btn-primary-custom:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(9, 65, 186, 0.5);
}

/* ===== RESPONSIVE ADJUSTMENTS ===== */
@media (max-width: 991px) {
    .hero-content h1 {
        font-size: 2.8rem;
    }
    
    .hero-gif {
        margin-top: 40px;
        height: 350px;
    }
    
    .hero-buttons {
        flex-direction: column;
        gap: 10px;
    }
    
    .btn-secondary-custom,
    .btn-primary-custom {
        width: 100%;
        text-align: center;
    }
}

@media (max-width: 768px) {
    .hero-content h1 {
        font-size: 2.2rem;
        text-align: center;
    }
    
    .hero-content p {
        text-align: center;
        font-size: 1.1rem;
    }
    
    .hero-gif {
        height: 300px;
    }
    
    .tracking-badge {
        top: 15px;
        right: 15px;
        padding: 6px 12px;
        font-size: 11px;
    }
}

@media (max-width: 576px) {
    .hero-content h1 {
        font-size: 1.8rem;
    }
    
    .hero-content p {
        font-size: 1rem;
    }
    
    .hero-gif {
        height: 250px;
    }
    
    .btn-secondary-custom,
    .btn-primary-custom {
        padding: 10px 20px;
        font-size: 14px;
    }
}
/* ===== GIF SLIDER STYLES ===== */
.gif-slider {
    position: relative;
    width: 100%;
    height: 100%;
    border-radius: 10px;
    overflow: hidden;
}

.gif-slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    transition: opacity 0.8s ease;
}

.gif-slide.active {
    opacity: 1;
}

.gif-slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.gif-caption {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    background: linear-gradient(transparent, rgba(0, 0, 0, 0.7));
    color: white;
    padding: 15px;
    font-size: 1.2rem;
    font-weight: 600;
    text-align: center;
}

.slide-dots {
    position: absolute;
    bottom: 60px;
    left: 0;
    width: 100%;
    display: flex;
    justify-content: center;
    gap: 10px;
    z-index: 10;
}

.dot {
    width: 12px;
    height: 12px;
    background: rgba(255, 255, 255, 0.5);
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.3s ease;
}

.dot.active {
    background: var(--accent-red);
    transform: scale(1.2);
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
/* Dark mode logo adjustments */
[data-theme="dark"] .logo-text h2 {
    color: var(--primary-blue);
}

[data-theme="dark"] .logo-text span {
    color: var(--light-text);
}
/* Responsive Logo */
@media (max-width: 768px) {
    .logo-text h2 {
        font-size: 1.3rem;
    }
    
    .logo-text span {
        font-size: 0.6rem;
    }
    
    .logo-icon {
        font-size: 1.8rem;
    }
}

@media (max-width: 576px) {
    .logo-container {
        gap: 8px;
    }
    
    .logo-text h2 {
        font-size: 1.2rem;
    }
    
    .logo-text span {
        font-size: 0.55rem;
    }
    
    .logo-icon {
        font-size: 1.6rem;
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
    <!-- Header End -->
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <h1>Professional Moving Services Made Simple</h1>
                        <p>Swift Express delivers reliable, efficient, and stress-free moving solutions for homes and businesses. Trust our experienced team for your next relocation.</p>
                        <div class="hero-buttons">
                            <a href="services.php" class="btn btn-secondary-custom me-3">
                                <i class="fas fa-truck-moving me-2"></i>Our Services
                            </a>
                            <a href="contact.php" class="btn btn-primary-custom">
                                <i class="fas fa-phone-alt me-2"></i>Get Free Quote
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Animated GIF Slider -->
<div class="col-lg-6">
    <div class="hero-gif">
        <!-- Courier Services Carousel -->
        <div id="courierCarousel" class="carousel slide" data-bs-ride="carousel">
            <!-- Carousel Indicators -->
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#courierCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#courierCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#courierCarousel" data-bs-slide-to="2"></button>
                <button type="button" data-bs-target="#courierCarousel" data-bs-slide-to="3"></button>
                <button type="button" data-bs-target="#courierCarousel" data-bs-slide-to="4"></button>
            </div>
            
            <!-- Carousel Items -->
            <div class="carousel-inner">
                <!-- Item 1: Delivery Truck -->
                <div class="carousel-item active">
                    <img src="https://img.freepik.com/free-photo/storage-room-team-checking-online-orders-laptop-computer_482257-96127.jpg?t=st=1765902591~exp=1765906191~hmac=24fb3e866ec8fee0993a805f87752c435d1b51be0502fe5e793b4a7b53ff7190&w=1480" 
                         class="d-block w-100" alt="Delivery Truck">
                   
                </div>
                
                <!-- Item 2: Package Delivery -->
                <div class="carousel-item">
                    <img src="https://img.freepik.com/free-photo/young-courier-his-colleague-unloading-cardboard-boxes-from-delivery-van_637285-2293.jpg?t=st=1765902809~exp=1765906409~hmac=ae782f633cdf5f013062b83648e05796991b7e3e10964eabced98da6c3ead778&w=1480" 
                         class="d-block w-100" alt="Package Delivery">
                    
                </div>
                
                <!-- Item 3: Courier Service -->
                <div class="carousel-item">
                    <img src="https://img.freepik.com/free-photo/delivery-service-worker-searching-customer-parcel-warehouse-holding-clipboard-diverse-storehouse-employees-wearing-uniform-overalls-supervising-goods-factory-storehouse_482257-63731.jpg?t=st=1765902695~exp=1765906295~hmac=cdc3fe99d69bda738a06d5d2a7060b2068eea8c8d5c2f6d0dfc0e40fe99c6b7b&w=1480" 
                         class="d-block w-100" alt="Courier Service">
                   
                </div>
                
                <!-- Item 4: Logistics Team -->
                <div class="carousel-item">
                    <img src="https://img.freepik.com/free-photo/delivery-men-loading-carboard-boxes-van-while-getting-ready-shipment_637285-2289.jpg?t=st=1765902730~exp=1765906330~hmac=3135b246ee394cf08548e64523efc5451dde75607dffe291628b8dd100c4c598&w=1480" 
                         class="d-block w-100" alt="Logistics Team">
                    
                </div>
                
                <!-- Item 5: Warehouse -->
                <div class="carousel-item">
                    <img src="https://img.freepik.com/free-photo/young-courier-with-packages-looking-street-address-while-making-home-delivery_637285-2313.jpg?t=st=1765903943~exp=1765907543~hmac=fd6ebbf08854b754d6f787262ee78042818d4b71ed30198ed9db0d8bf8014079&w=1480" 
                         class="d-block w-100" alt="Warehouse">
                   
                </div>
            </div>
            
            <!-- Carousel Controls -->
            <button class="carousel-control-prev" type="button" data-bs-target="#courierCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#courierCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section section-padding">
        <div class="container">
            <div class="section-title">
                <h2>Our Moving Services</h2>
                <p>Comprehensive moving solutions tailored to your needs</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-home"></i>
                        </div>
                        <h3>Residential Moving</h3>
                        <p>Professional home relocation with careful handling of all your belongings.</p>
                        <a href="#" class="btn btn-primary-custom mt-3">Learn More</a>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <h3>Commercial Moving</h3>
                        <p>Efficient office relocation with minimal business disruption.</p>
                        <a href="#" class="btn btn-primary-custom mt-3">Learn More</a>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-box"></i>
                        </div>
                        <h3>Packing Services</h3>
                        <p>Expert packing using high-quality materials for maximum protection.</p>
                        <a href="#" class="btn btn-primary-custom mt-3">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section class="process-section section-padding">
        <div class="container">
            <div class="section-title">
                <h2>Our Moving Process</h2>
                <p>Simple steps to a stress-free moving experience</p>
            </div>
            
            <div class="row">
                <div class="col-md-3">
                    <div class="process-step">
                        <div class="step-number">1</div>
                        <h4>Request a Quote</h4>
                        <p>Contact us for a free, no-obligation quote tailored to your specific needs.</p>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="process-step">
                        <div class="step-number">2</div>
                        <h4>Schedule Your Move</h4>
                        <p>Choose a date and time that works best for you. We'll accommodate your schedule.</p>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="process-step">
                        <div class="step-number">3</div>
                        <h4>Packing & Loading</h4>
                        <p>Our professional team will carefully pack and load your belongings with utmost care.</p>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="process-step">
                        <div class="step-number">4</div>
                        <h4>Delivery & Unpacking</h4>
                        <p>We'll deliver your items to new location and help with unpacking if needed.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="section-padding">
        <div class="container">
            <div class="section-title">
                <h2>Why Choose Swift Express</h2>
                <p>We're committed to making your moving experience exceptional</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Fully Insured</h4>
                        <p>Your belongings are protected with comprehensive insurance coverage.</p>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h4>On-Time Delivery</h4>
                        <p>We respect your schedule and guarantee timely delivery.</p>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <h4>Transparent Pricing</h4>
                        <p>No hidden fees. Clear, upfront pricing for all services.</p>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h4>24/7 Support</h4>
                        <p>Round-the-clock customer support for all your queries.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section section-padding">
        <div class="container">
            <div class="section-title">
                <h2>Meet Our Team</h2>
                <p>Experienced professionals dedicated to making your move seamless</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="team-member">
                        <div class="member-image">
                            <img src="https://img.freepik.com/free-photo/high-angle-buisness-man_23-2148479585.jpg?semt=ais_hybrid&w=740&q=80" alt="Team Member">
                            <div class="member-social">
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                        <div class="member-info">
                            <h4>John Smith</h4>
                            <p>CEO & Founder</p>
                            <p>15+ years in logistics and moving industry</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="team-member">
                        <div class="member-image">
                            <img src="https://img.freepik.com/free-photo/confident-young-businessman-suit-standing-with-arms-folded_171337-18599.jpg?t=st=1765904228~exp=1765907828~hmac=0df2edd6ef49d2abe1925d684b53d5a8ee89376adcf86027196e835a845aa528&w=1480" alt="Team Member">
                            <div class="member-social">
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                        <div class="member-info">
                            <h4>Sarah Johnson</h4>
                            <p>Operations Manager</p>
                            <p>Expert in logistics and supply chain management</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="team-member">
                        <div class="member-image">
                            <img src="https://img.freepik.com/free-photo/elegant-man-with-crossed-amrs_23-2147574161.jpg?t=st=1765904303~exp=1765907903~hmac=e9a180844d6949145e7fd011a8230024c4808d098e8fdc11e22bec73b589deee&w=1480" alt="Team Member">
                            <div class="member-social">
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                        <div class="member-info">
                            <h4>Michael Chen</h4>
                            <p>Customer Relations</p>
                            <p>Dedicated to ensuring customer satisfaction</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="team-member">
                        <div class="member-image">
                            <img src="https://img.freepik.com/free-photo/young-executive-with-tie-crossed-arms_1139-283.jpg?t=st=1765904456~exp=1765908056~hmac=da9160a6b912a8cca29d95850c5faddf074de2e263c2812d82bb79a6b1a5db7f&w=1480" alt="Team Member">
                            <div class="member-social">
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                        <div class="member-info">
                            <h4>Emily Rodriguez</h4>
                            <p>Head of Logistics</p>
                            <p>Specializes in complex moving operations</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section section-padding">
        <div class="container">
            <div class="section-title">
                <h2>What Our Clients Say</h2>
                <p>Don't just take our word for it, hear from our satisfied customers</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="testimonial-content">
                            <p>"Swift Express made our move completely stress-free. The team was professional, efficient, and handled our belongings with great care."</p>
                        </div>
                        <div class="testimonial-author">
                            <img src="https://picsum.photos/seed/author1/60/60.jpg" alt="Author" class="author-image">
                            <div class="author-info">
                                <h5>Sarah Johnson</h5>
                                <p>New York</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="testimonial-content">
                            <p>"I've used several moving companies before, but Swift Express is by far the best. They were on time, within budget, and extremely professional."</p>
                        </div>
                        <div class="testimonial-author">
                            <img src="https://picsum.photos/seed/author2/60/60.jpg" alt="Author" class="author-image">
                            <div class="author-info">
                                <h5>Michael Chen</h5>
                                <p>Los Angeles</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="testimonial-content">
                            <p>"Our office relocation was handled perfectly by Swift Express. They worked around our schedule and minimized downtime. Highly recommended!"</p>
                        </div>
                        <div class="testimonial-author">
                            <img src="https://picsum.photos/seed/author3/60/60.jpg" alt="Author" class="author-image">
                            <div class="author-info">
                                <h5>Emily Rodriguez</h5>
                                <p>Chicago</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section section-padding">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3">
                    <div class="stat-box">
                        <div class="stat-number" data-count="15">0</div>
                        <div class="stat-text">Years Experience</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-box">
                        <div class="stat-number" data-count="12500">0</div>
                        <div class="stat-text">Happy Customers</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-box">
                        <div class="stat-number" data-count="45000">0</div>
                        <div class="stat-text">Items Moved</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-box">
                        <div class="stat-number" data-count="60">0</div>
                        <div class="stat-text">Professional Staff</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="pricing-section section-padding">
        <div class="container">
            <div class="section-title">
                <h2>Simple & Transparent Pricing</h2>
                <p>Choose the plan that works best for your moving needs</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="pricing-card">
                        <div class="pricing-header">
                            <h3 class="plan-name">Basic Move</h3>
                            <div class="plan-price">$299<span>/move</span></div>
                        </div>
                        <ul class="pricing-features">
                            <li><i class="fas fa-check"></i> Up to 2 hours of moving</li>
                            <li><i class="fas fa-check"></i> 2 professional movers</li>
                            <li><i class="fas fa-check"></i> Basic moving equipment</li>
                            <li><i class="fas fa-check"></i> Local moves only</li>
                            <li><i class="fas fa-check"></i> Basic insurance coverage</li>
                        </ul>
                        <a href="#" class="btn btn-outline-primary w-100">Choose Plan</a>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="pricing-card featured">
                        <div class="pricing-header">
                            <h3 class="plan-name">Standard Move</h3>
                            <div class="plan-price">$499<span>/move</span></div>
                        </div>
                        <ul class="pricing-features">
                            <li><i class="fas fa-check"></i> Up to 4 hours of moving</li>
                            <li><i class="fas fa-check"></i> 3 professional movers</li>
                            <li><i class="fas fa-check"></i> Complete moving equipment</li>
                            <li><i class="fas fa-check"></i> Local and regional moves</li>
                            <li><i class="fas fa-check"></i> Enhanced insurance coverage</li>
                            <li><i class="fas fa-check"></i> Basic packing services</li>
                        </ul>
                        <a href="#" class="btn btn-primary-custom w-100">Choose Plan</a>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="pricing-card">
                        <div class="pricing-header">
                            <h3 class="plan-name">Premium Move</h3>
                            <div class="plan-price">$799<span>/move</span></div>
                        </div>
                        <ul class="pricing-features">
                            <li><i class="fas fa-check"></i> Up to 6 hours of moving</li>
                            <li><i class="fas fa-check"></i> 4 professional movers</li>
                            <li><i class="fas fa-check"></i> Premium moving equipment</li>
                            <li><i class="fas fa-check"></i> Long-distance moves</li>
                            <li><i class="fas fa-check"></i> Full insurance coverage</li>
                            <li><i class="fas fa-check"></i> Complete packing services</li>
                            <li><i class="fas fa-check"></i> Storage for 1 month</li>
                        </ul>
                        <a href="#" class="btn btn-outline-primary w-100">Choose Plan</a>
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
                <p>Find answers to common questions about our moving services</p>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                    How far in advance should I book my move?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    We recommend booking your move at least 2-4 weeks in advance, especially during peak moving seasons (summer months and weekends). This ensures availability and allows us to properly plan your move.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                    Do you provide packing materials?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes, we provide all necessary packing materials including boxes, tape, bubble wrap, and protective covers. These can be included in your moving package or purchased separately.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                    Are my belongings insured during the move?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    All our moves include basic insurance coverage. We also offer additional comprehensive insurance options for valuable items. Our team takes every precaution to ensure your belongings arrive safely.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                                    How do you calculate the cost of a move?
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Our pricing is based on several factors including the volume of items, distance of the move, complexity (stairs, narrow spaces), and additional services like packing or storage. We provide transparent, no-obligation quotes after assessing your specific needs.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Make Your Move?</h2>
                <p>Get a free, no-obligation quote for your upcoming move. Our team is ready to make your relocation smooth and stress-free.</p>
                <div class="hero-buttons" style="display: flex; justify-content: center; align-items: center; flex-wrap: wrap; gap: 15px; text-align: center;">
    <a href="contact.php" class="btn btn-light btn-lg me-3" style="display: inline-flex; align-items: center; padding: 12px 24px; font-weight: 600; border-radius: 110px; text-decoration: none; color: #333; background-color: #f8f9fa; border: 1px solid #f8f9fa;">
        <i class="fas fa-phone-alt me-2" style="margin-right: 8px;"></i>Call Us Now
    </a>
    <a href="quote.php" class="btn btn-outline-light btn-lg" style="display: inline-flex; align-items: center; padding: 12px 24px; font-weight: 600; border-radius: 110px; text-decoration: none; color: #f8f9fa; background-color: transparent; border: 2px solid #f8f9fa;">
        <i class="fas fa-calculator me-2" style="margin-right: 8px;"></i>Get Quote Online
    </a>
</div>
            </div>
        </div>
    </section>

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
            disable: 'mobile'
        });
        
        // Preloader
        window.addEventListener('load', function() {
            setTimeout(function() {
                document.querySelector('.preloader').classList.add('fade-out');
                setTimeout(function() {
                    document.querySelector('.preloader').style.display = 'none';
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
        
        // GSAP Animations
        gsap.registerPlugin(ScrollTrigger);
        
        // Hero Section Animations
        gsap.timeline()
            .to('.hero-content h1', { duration: 1, opacity: 1, y: 0, ease: 'power3.out' })
            .to('.hero-content p', { duration: 1, opacity: 1, y: 0, ease: 'power3.out' }, '-=0.7')
            .to('.hero-buttons', { duration: 1, opacity: 1, y: 0, ease: 'power3.out' }, '-=0.7')
            .to('.hero-gif', { duration: 1, opacity: 1, x: 0, ease: 'power3.out' }, '-=0.7');
        
        // Service Cards Animation
        gsap.utils.toArray('.service-card').forEach((card, index) => {
            gsap.to(card, {
                scrollTrigger: {
                    trigger: card,
                    start: 'top 80%',
                    end: 'bottom 20%',
                    toggleActions: 'play none none reverse'
                },
                duration: 0.8,
                opacity: 1,
                y: 0,
                delay: index * 0.2,
                ease: 'power3.out'
            });
        });
        
        // Feature Boxes Animation
        gsap.utils.toArray('.feature-box').forEach((box, index) => {
            gsap.to(box, {
                scrollTrigger: {
                    trigger: box,
                    start: 'top 80%',
                    end: 'bottom 20%',
                    toggleActions: 'play none none reverse'
                },
                duration: 0.8,
                opacity: 1,
                y: 0,
                delay: index * 0.1,
                ease: 'power3.out'
            });
        });
        
        // Process Steps Animation
        gsap.utils.toArray('.process-step').forEach((step, index) => {
            gsap.to(step, {
                scrollTrigger: {
                    trigger: step,
                    start: 'top 80%',
                    end: 'bottom 20%',
                    toggleActions: 'play none none reverse'
                },
                duration: 0.8,
                opacity: 1,
                y: 0,
                delay: index * 0.2,
                ease: 'power3.out'
            });
        });
        
        // Team Members Animation
        gsap.utils.toArray('.team-member').forEach((member, index) => {
            gsap.to(member, {
                scrollTrigger: {
                    trigger: member,
                    start: 'top 80%',
                    end: 'bottom 20%',
                    toggleActions: 'play none none reverse'
                },
                duration: 0.8,
                opacity: 1,
                y: 0,
                delay: index * 0.15,
                ease: 'power3.out'
            });
        });
        
        // Testimonial Cards Animation
        gsap.utils.toArray('.testimonial-card').forEach((card, index) => {
            gsap.to(card, {
                scrollTrigger: {
                    trigger: card,
                    start: 'top 80%',
                    end: 'bottom 20%',
                    toggleActions: 'play none none reverse'
                },
                duration: 0.8,
                opacity: 1,
                y: 0,
                delay: index * 0.2,
                ease: 'power3.out'
            });
        });
        
        // Stats Animation
        gsap.utils.toArray('.stat-box').forEach((box, index) => {
            gsap.to(box, {
                scrollTrigger: {
                    trigger: box,
                    start: 'top 80%',
                    end: 'bottom 20%',
                    toggleActions: 'play none none reverse',
                    onEnter: () => animateCounter(box.querySelector('.stat-number'))
                },
                duration: 0.8,
                opacity: 1,
                y: 0,
                delay: index * 0.1,
                ease: 'power3.out'
            });
        });
        
        // Pricing Cards Animation
        gsap.utils.toArray('.pricing-card').forEach((card, index) => {
            gsap.to(card, {
                scrollTrigger: {
                    trigger: card,
                    start: 'top 80%',
                    end: 'bottom 20%',
                    toggleActions: 'play none none reverse'
                },
                duration: 0.8,
                opacity: 1,
                y: 0,
                delay: index * 0.2,
                ease: 'power3.out'
            });
        });
        
        // FAQ Accordion Animation
        gsap.utils.toArray('.accordion-item').forEach((item, index) => {
            gsap.to(item, {
                scrollTrigger: {
                    trigger: item,
                    start: 'top 80%',
                    end: 'bottom 20%',
                    toggleActions: 'play none none reverse'
                },
                duration: 0.8,
                opacity: 1,
                y: 0,
                delay: index * 0.1,
                ease: 'power3.out'
            });
        });
        
        // CTA Section Animation
        gsap.to('.cta-content', {
            scrollTrigger: {
                trigger: '.cta-content',
                start: 'top 80%',
                end: 'bottom 20%',
                toggleActions: 'play none none reverse'
            },
            duration: 1,
            opacity: 1,
            y: 0,
            ease: 'power3.out'
        });
        
        // Counter animation function
        function animateCounter(counter) {
            const target = parseInt(counter.getAttribute('data-count'));
            const duration = 2000;
            const step = target / (duration / 16);
            let current = 0;
            
            const updateCounter = () => {
                current += step;
                if (current < target) {
                    counter.innerText = Math.ceil(current).toLocaleString();
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.innerText = target.toLocaleString();
                }
            };
            
            updateCounter();
        }
        
        // Form validation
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
            validateForm('loginForm');
            validateForm('registerForm');
        });

        // GIF Slider Auto Change
let currentSlide = 0;
const slides = document.querySelectorAll('.gif-slide');
const dots = document.querySelectorAll('.dot');

function changeSlide(n) {
    slides[currentSlide].classList.remove('active');
    dots[currentSlide].classList.remove('active');
    
    currentSlide = (n + slides.length) % slides.length;
    
    slides[currentSlide].classList.add('active');
    dots[currentSlide].classList.add('active');
}

// Auto slide every 4 seconds
setInterval(() => {
    changeSlide(currentSlide + 1);
}, 4000);

// Dot click events
dots.forEach((dot, index) => {
    dot.addEventListener('click', () => {
        changeSlide(index);
    });
});

    </script>
</body>
</html>