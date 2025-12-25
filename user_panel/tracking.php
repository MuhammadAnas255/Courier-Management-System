<?php
session_start();
require_once 'db_config.php';
$page_title = "Swift Express - Track Your Shipment";
$active_page = "tracking";

// Initialize variables
$tracking_result = null;
$error_message = '';
$show_results = false;

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['tracking_number'])) {
    $tracking_number = trim($_POST['tracking_number']);
    
    if (!empty($tracking_number)) {
        // Prepare and execute query
        $stmt = $conn->prepare("SELECT 
            c.*,
            b1.branch_name as from_branch_name,
            b1.city as from_city,
            b2.branch_name as to_branch_name,
            b2.city as to_city,
            u1.full_name as agent_name
        FROM couriers c
        LEFT JOIN branches b1 ON c.from_branch_id = b1.id
        LEFT JOIN branches b2 ON c.to_branch_id = b2.id
        LEFT JOIN users u1 ON c.assigned_agent_id = u1.id
        WHERE c.tracking_number = ?");
        
        $stmt->bind_param("s", $tracking_number);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $tracking_result = $result->fetch_assoc();
            $show_results = true;
            
            // Get status history
            $history_stmt = $conn->prepare("SELECT * FROM status_history 
                                           WHERE courier_id = ? 
                                           ORDER BY created_at DESC");
            $history_stmt->bind_param("i", $tracking_result['id']);
            $history_stmt->execute();
            $history_result = $history_stmt->get_result();
            $status_history = [];
            while ($row = $history_result->fetch_assoc()) {
                $status_history[] = $row;
            }
            $tracking_result['history'] = $status_history;
            
        } else {
            $error_message = "Tracking number not found. Please check and try again.";
        }
        $stmt->close();
    } else {
        $error_message = "Please enter a tracking number.";
    }
}
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    
    <!-- Meta Tags for SEO -->
    <meta name="description" content="Track your Swift Express shipment in real-time. Get live updates on your package location and delivery status.">
    <meta name="keywords" content="package tracking, shipment tracking, delivery status, courier tracking, Swift Express tracking">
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
            padding-top: 80px;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Roboto Slab', serif;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 1rem;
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
        
        .btn-secondary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(223, 20, 17, 0.3);
        }
        
        /* ===== TRACKING HERO SECTION ===== */
        .tracking-hero {
            background: linear-gradient(135deg, rgba(9, 65, 186, 0.9), rgba(27, 88, 134, 0.9));
            color: white;
            padding: 80px 0 60px;
            margin-bottom: 60px;
            position: relative;
            overflow: hidden;
        }
        
        .tracking-hero:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
            opacity: 0.2;
            z-index: 1;
        }
        
        .tracking-hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }
        
        .tracking-hero h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            color: white;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .tracking-hero p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0.9;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        
        /* ===== TRACKING FORM ===== */
        .tracking-form-container {
            background: var(--white);
            border-radius: var(--border-radius);
            padding: 40px;
            box-shadow: var(--shadow);
            margin-bottom: 50px;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .tracking-form-container h2 {
            color: var(--primary-blue);
            margin-bottom: 25px;
            text-align: center;
            position: relative;
            padding-bottom: 15px;
        }
        
        .tracking-form-container h2:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(to right, var(--primary-blue), var(--accent-red));
        }
        
        .tracking-input-group {
            display: flex;
            gap: 15px;
            margin-bottom: 0;
        }
        
        .tracking-input {
            flex: 1;
            padding: 15px 20px;
            border: 2px solid #e0e0e0;
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
            background: var(--white);
            color: var(--dark-text);
        }
        
        [data-theme="dark"] .tracking-input {
            border-color: #444;
            background: #333;
            color: var(--dark-text);
        }
        
        .tracking-input:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(9, 65, 186, 0.1);
        }
        
        .track-btn {
            background: linear-gradient(135deg, var(--accent-red), var(--accent-orange));
            color: white;
            border: none;
            border-radius: var(--border-radius);
            padding: 15px 40px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .track-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(223, 20, 17, 0.3);
        }
        
        /* ===== LOADING SPINNER ===== */
        .loading-spinner {
            display: none;
            text-align: center;
            padding: 30px;
        }
        
        .loading-spinner .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid rgba(9, 65, 186, 0.2);
            border-radius: 50%;
            border-top-color: var(--primary-blue);
            animation: spin 1s ease-in-out infinite;
            margin: 0 auto 20px;
        }
        
        /* ===== ERROR MESSAGE ===== */
        .error-message {
            background: rgba(223, 20, 17, 0.1);
            border: 1px solid rgba(223, 20, 17, 0.3);
            border-radius: var(--border-radius);
            padding: 20px;
            text-align: center;
            margin-top: 20px;
            color: var(--accent-red);
        }
        
        .error-message i {
            font-size: 2rem;
            margin-bottom: 15px;
        }
        
        /* ===== TRACKING RESULTS ===== */
        .tracking-results {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 0;
            overflow: hidden;
            margin-bottom: 60px;
        }
        
        .tracking-header {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: white;
            padding: 25px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .tracking-info h3 {
            color: white;
            margin-bottom: 5px;
            font-size: 1.5rem;
        }
        
        .tracking-status {
            display: inline-block;
            padding: 8px 20px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .tracking-details {
            padding: 30px;
        }
        
        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .tracking-hero h1 {
                font-size: 2.2rem;
            }
            
            .tracking-form-container {
                padding: 25px;
            }
            
            .tracking-input-group {
                flex-direction: column;
            }
            
            .track-btn {
                width: 100%;
                padding: 15px;
            }
            
            .tracking-header {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
        }
        
        @media (max-width: 576px) {
            .tracking-hero {
                padding: 60px 0 40px;
            }
            
            .tracking-hero h1 {
                font-size: 1.8rem;
            }
            
            .tracking-hero p {
                font-size: 1rem;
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
        
        /* ===== TRACKING PROGRESS STYLES ===== */
        .tracking-progress {
            margin-bottom: 40px;
        }
        
        .progress-steps {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin: 40px 0;
        }
        
        .progress-steps:before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 4px;
            background: #e0e0e0;
            z-index: 1;
        }
        
        [data-theme="dark"] .progress-steps:before {
            background: #444;
        }
        
        .progress-bar {
            position: absolute;
            top: 20px;
            left: 0;
            height: 4px;
            background: var(--accent-orange);
            z-index: 2;
            transition: width 0.5s ease;
        }
        
        .step {
            position: relative;
            z-index: 3;
            text-align: center;
            width: 25%;
        }
        
        .step-icon {
            width: 44px;
            height: 44px;
            background: #e0e0e0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            color: var(--light-text);
            font-size: 1.2rem;
            transition: var(--transition);
        }
        
        [data-theme="dark"] .step-icon {
            background: #444;
            color: #888;
        }
        
        .step.active .step-icon {
            background: var(--accent-orange);
            color: white;
            transform: scale(1.1);
            box-shadow: 0 5px 15px rgba(248, 92, 0, 0.4);
        }
        
        .step.completed .step-icon {
            background: var(--primary-blue);
            color: white;
        }
        
        .step-label {
            font-weight: 600;
            color: var(--dark-text);
            font-size: 0.9rem;
            margin-bottom: 5px;
        }
        
        .step-date {
            color: var(--light-text);
            font-size: 0.8rem;
        }
        
        /* ===== PACKAGE DETAILS ===== */
        .package-details {
            background: rgba(9, 65, 186, 0.05);
            border-radius: var(--border-radius);
            padding: 25px;
            margin-top: 30px;
        }
        
        [data-theme="dark"] .package-details {
            background: rgba(9, 65, 186, 0.1);
        }
        
        .details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .detail-item h6 {
            color: var(--primary-blue);
            margin-bottom: 8px;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .detail-item p {
            color: var(--dark-text);
            font-weight: 600;
            font-size: 1rem;
        }
        
        /* ===== DELIVERY ESTIMATE ===== */
        .delivery-estimate {
            background: linear-gradient(135deg, var(--accent-red), var(--accent-orange));
            color: white;
            border-radius: var(--border-radius);
            padding: 25px;
            text-align: center;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(223, 20, 17, 0.2);
        }
        
        .delivery-estimate h4 {
            color: white;
            margin-bottom: 15px;
            font-size: 1.5rem;
        }
        
        .delivery-date {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .delivery-date i {
            font-size: 1.5rem;
        }
        
        .delivery-note {
            opacity: 0.9;
            font-size: 0.9rem;
        }
        
        /* ===== TRACKING TIMELINE ===== */
        .tracking-timeline {
            margin-top: 40px;
        }
        
        .timeline-title {
            color: var(--primary-blue);
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 2px solid rgba(9, 65, 186, 0.1);
        }
        
        .timeline {
            position: relative;
            padding-left: 30px;
        }
        
        .timeline:before {
            content: '';
            position: absolute;
            left: 7px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: var(--primary-blue);
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        [data-theme="dark"] .timeline-item {
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .timeline-item:last-child {
            margin-bottom: 0;
            border-bottom: none;
        }
        
        .timeline-dot {
            position: absolute;
            left: -30px;
            top: 5px;
            width: 16px;
            height: 16px;
            background: var(--primary-blue);
            border-radius: 50%;
            border: 3px solid var(--white);
            box-shadow: 0 0 0 3px var(--primary-blue);
        }
        
        [data-theme="dark"] .timeline-dot {
            border-color: var(--white);
        }
        
        .timeline-content h5 {
            color: var(--primary-blue);
            margin-bottom: 5px;
            font-size: 1rem;
        }
        
        .timeline-content p {
            color: var(--light-text);
            margin-bottom: 5px;
            font-size: 0.9rem;
        }
        
        .timeline-time {
            font-size: 0.8rem;
            color: var(--light-text);
            font-weight: 600;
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
                            <a class="nav-link <?php echo $active_page == 'blog' ? 'active' : ''; ?>" 
                               href="blog.php">Blog</a>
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
    
    <!-- Tracking Hero Section -->
    <section class="tracking-hero">
        <div class="container">
            <div class="tracking-hero-content">
                <h1>Track Your Shipment</h1>
                <p>Enter your tracking number below to get real-time updates on your package location and delivery status. Stay informed every step of the way.</p>
                
                <!-- Tracking Form -->
                <div class="tracking-form-container">
                    <h2>Track & Trace</h2>
                    <form method="POST" action="" id="trackingForm">
                        <div class="tracking-input-group">
                            <input type="text" class="tracking-input" 
                                   placeholder="Enter your tracking number (e.g., CR20251211142302105)" 
                                   id="trackingNumber" name="tracking_number" required
                                   value="<?php echo isset($_POST['tracking_number']) ? htmlspecialchars($_POST['tracking_number']) : ''; ?>">
                            <button type="submit" class="track-btn" id="trackBtn">
                                <i class="fas fa-search"></i> Track Package
                            </button>
                        </div>
                    </form>
                    
                    <!-- Loading Spinner (Will be shown via JavaScript) -->
                    <div class="loading-spinner" id="loadingSpinner">
                        <div class="spinner"></div>
                        <p>Tracking your package...</p>
                    </div>
                    
                    <?php if (!empty($error_message)): ?>
                    <!-- Error Message -->
                    <div class="error-message" id="errorMessage">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h4>Tracking Not Found</h4>
                        <p><?php echo $error_message; ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Tracking Results Section -->
    <?php if ($show_results && $tracking_result): ?>
    <section id="trackingResults" class="tracking-results">
        <div class="container">
            <!-- Tracking Header -->
            <div class="tracking-header">
                <div class="tracking-info">
                    <h3>Tracking #: <span id="displayTrackingNumber"><?php echo $tracking_result['tracking_number']; ?></span></h3>
                    <p>Shipment from <strong><?php echo $tracking_result['sender_city']; ?></strong> to <strong><?php echo $tracking_result['receiver_city']; ?></strong></p>
                </div>
                <div class="tracking-status" id="deliveryStatus">
                    <?php 
                    // Convert status to readable format
                    $status_map = [
                        'pending' => 'Pending',
                        'collected' => 'Collected',
                        'in_transit' => 'In Transit',
                        'at_branch' => 'At Branch',
                        'out_for_delivery' => 'Out for Delivery',
                        'delivered' => 'Delivered',
                        'failed' => 'Failed',
                        'returned' => 'Returned',
                        'cancelled' => 'Cancelled'
                    ];
                    echo isset($status_map[$tracking_result['current_status']]) ? $status_map[$tracking_result['current_status']] : ucfirst($tracking_result['current_status']);
                    ?>
                </div>
            </div>
            
            <div class="tracking-details">
                <!-- Estimated Delivery Card -->
                <div class="delivery-estimate">
                    <h4>Estimated Delivery</h4>
                    <div class="delivery-date">
                        <i class="fas fa-calendar-check"></i>
                        <span id="deliveryDate">
                            <?php echo $tracking_result['estimated_delivery'] ? date('F d, Y', strtotime($tracking_result['estimated_delivery'])) : 'To be confirmed'; ?>
                        </span>
                    </div>
                    <?php if ($tracking_result['actual_delivery']): ?>
                    <p class="delivery-note">Delivered on: <?php echo date('F d, Y - H:i', strtotime($tracking_result['actual_delivery'])); ?></p>
                    <?php else: ?>
                    <p class="delivery-note">Delivery in progress</p>
                    <?php endif; ?>
                </div>
                
                <!-- Progress Steps -->
                <div class="tracking-progress">
                    <h4 class="timeline-title">Delivery Progress</h4>
                    <div class="progress-steps">
                        <?php 
                        // Calculate progress percentage
                        $progress_map = [
                            'pending' => '25%',
                            'collected' => '30%',
                            'in_transit' => '50%',
                            'at_branch' => '75%',
                            'out_for_delivery' => '90%',
                            'delivered' => '100%'
                        ];
                        $progress = isset($progress_map[$tracking_result['current_status']]) ? $progress_map[$tracking_result['current_status']] : '25%';
                        ?>
                        <div class="progress-bar" id="progressBar" style="width: <?php echo $progress; ?>;"></div>
                        
                        <!-- Define steps -->
                        <?php
                        $steps = [
                            ['icon' => 'fa-box', 'label' => 'Order Received', 'status' => 'pending'],
                            ['icon' => 'fa-cube', 'label' => 'Package Processed', 'status' => 'collected'],
                            ['icon' => 'fa-shipping-fast', 'label' => 'In Transit', 'status' => 'in_transit'],
                            ['icon' => 'fa-check-circle', 'label' => 'Delivered', 'status' => 'delivered']
                        ];
                        
                        // Determine current step
                        $current_step = 0;
                        switch($tracking_result['current_status']) {
                            case 'pending': $current_step = 0; break;
                            case 'collected': $current_step = 1; break;
                            case 'in_transit':
                            case 'at_branch': 
                            case 'out_for_delivery': $current_step = 2; break;
                            case 'delivered': $current_step = 3; break;
                            default: $current_step = 0;
                        }
                        
                        foreach ($steps as $index => $step):
                            $step_class = '';
                            if ($index < $current_step) {
                                $step_class = 'completed';
                            } elseif ($index == $current_step) {
                                $step_class = 'active';
                            }
                        ?>
                        <div class="step <?php echo $step_class; ?>">
                            <div class="step-icon"><i class="fas <?php echo $step['icon']; ?>"></i></div>
                            <div class="step-label"><?php echo $step['label']; ?></div>
                            <div class="step-date">
                                <?php 
                                // Find date for this status from history
                                $step_date = '';
                                foreach ($tracking_result['history'] as $history) {
                                    if ($history['status'] == $step['status']) {
                                        $step_date = date('M d', strtotime($history['created_at']));
                                        break;
                                    }
                                }
                                echo $step_date ?: '---';
                                ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Package Details -->
                <div class="package-details">
                    <h4 class="timeline-title">Package Details</h4>
                    <div class="details-grid">
                        <div class="detail-item">
                            <h6>Service Type</h6>
                            <p id="serviceType"><?php echo ucfirst($tracking_result['package_type']); ?></p>
                        </div>
                        <div class="detail-item">
                            <h6>Weight</h6>
                            <p id="packageWeight"><?php echo $tracking_result['weight']; ?> kg</p>
                        </div>
                        <div class="detail-item">
                            <h6>Dimensions</h6>
                            <p id="packageDimensions"><?php echo $tracking_result['dimensions'] ?: 'Not specified'; ?></p>
                        </div>
                        <div class="detail-item">
                            <h6>Charges</h6>
                            <p id="packageItems">PKR <?php echo number_format($tracking_result['charges'], 2); ?></p>
                        </div>
                    </div>
                </div>
                
                <!-- Tracking Timeline -->
                <div class="tracking-timeline">
                    <h4 class="timeline-title">Shipment History</h4>
                    <div class="timeline" id="shipmentTimeline">
                        <?php if (!empty($tracking_result['history'])): ?>
                            <?php foreach ($tracking_result['history'] as $history): ?>
                            <div class="timeline-item">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content">
                                    <h5><?php echo ucfirst(str_replace('_', ' ', $history['status'])); ?></h5>
                                    <p><?php echo $history['description']; ?></p>
                                    <div class="timeline-time">
                                        <?php echo date('F d, Y - H:i', strtotime($history['created_at'])); ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="timeline-item">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content">
                                    <h5>No History Available</h5>
                                    <p>Tracking history will appear here as the package moves</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        // Preloader
        window.addEventListener('load', function() {
            setTimeout(function() {
                const preloader = document.querySelector('.preloader');
                if (preloader) {
                    preloader.classList.add('fade-out');
                    setTimeout(function() {
                        preloader.style.display = 'none';
                    }, 500);
                }
            }, 1000);
        });
        
        // Form submission with loading spinner
        document.getElementById('trackingForm').addEventListener('submit', function(e) {
            const trackingNumber = document.getElementById('trackingNumber').value.trim();
            if (trackingNumber.length === 0) {
                e.preventDefault();
                alert('Please enter a tracking number');
                return;
            }
            
            // Show loading spinner
            const loadingSpinner = document.getElementById('loadingSpinner');
            const errorMessage = document.getElementById('errorMessage');
            
            if (loadingSpinner) loadingSpinner.style.display = 'block';
            if (errorMessage) errorMessage.style.display = 'none';
            
            // Form will submit normally via PHP
        });
        
        // Smooth scroll to results if they exist
        document.addEventListener('DOMContentLoaded', function() {
            const trackingResults = document.getElementById('trackingResults');
            if (trackingResults) {
                setTimeout(() => {
                    trackingResults.scrollIntoView({ behavior: 'smooth' });
                }, 300);
            }
        });
    </script>
</body>
</html>