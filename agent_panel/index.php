    <?php
    session_start();
    include('../config.php'); // config.php include karein

    // Database connection
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "courier_db";

    $conn = new mysqli($servername, $username, $password, $database);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Agar user login nahi hai
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type'])) {
        header("Location: login.php");
        exit();
    }

    // Agar user agent nahi hai
    if ($_SESSION['user_type'] != 'agent') {
        header("Location: ../login.php");
        exit();
    }

    // Current user ka data
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT * FROM users WHERE id = '$user_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $user_name = $user['full_name'];
        $user_branch_id = $user['branch_id'];
        
        // Branch details
        if ($user_branch_id) {
            $branch_sql = "SELECT * FROM branches WHERE id = '$user_branch_id'";
            $branch_result = $conn->query($branch_sql);
            if ($branch_result->num_rows > 0) {
                $branch = $branch_result->fetch_assoc();
                $branch_name = $branch['branch_name'];
                $branch_city = $branch['city'];
            }
        }
    } else {
        session_destroy();
        header("Location: login.php");
        exit();
    }

    // YEH IMPORTANT PART HAI - DASHBOARD STATS KE LIYE

    // 1. TOTAL SHIPMENTS - Agent ki branch ke saare couriers
    $total_shipments_sql = "SELECT COUNT(*) as total FROM couriers 
                        WHERE from_branch_id = '$user_branch_id' 
                        OR to_branch_id = '$user_branch_id'";
    $total_result = $conn->query($total_shipments_sql);
    $total_shipments = $total_result->fetch_assoc()['total'];

    // 2. DELIVERED - Agent ki branch ke delivered couriers
    $delivered_sql = "SELECT COUNT(*) as delivered FROM couriers 
                    WHERE (from_branch_id = '$user_branch_id' OR to_branch_id = '$user_branch_id')
                    AND current_status = 'delivered'";
    $delivered_result = $conn->query($delivered_sql);
    $delivered_count = $delivered_result->fetch_assoc()['delivered'];

    // 3. IN TRANSIT - Agent ki branch ke in_transit couriers
    $in_transit_sql = "SELECT COUNT(*) as in_transit FROM couriers 
                    WHERE (from_branch_id = '$user_branch_id' OR to_branch_id = '$user_branch_id')
                    AND current_status = 'in_transit'";
    $in_transit_result = $conn->query($in_transit_sql);
    $in_transit_count = $in_transit_result->fetch_assoc()['in_transit'];

    // 4. PENDING - Agent ki branch ke pending couriers
    $pending_sql = "SELECT COUNT(*) as pending FROM couriers 
                WHERE (from_branch_id = '$user_branch_id' OR to_branch_id = '$user_branch_id')
                AND current_status = 'pending'";
    $pending_result = $conn->query($pending_sql);
    $pending_count = $pending_result->fetch_assoc()['pending'];

    // Recent couriers for dashboard table
    $recent_couriers_sql = "SELECT c.*, b1.branch_name as from_branch_name, 
                        b2.branch_name as to_branch_name 
                        FROM couriers c
                        LEFT JOIN branches b1 ON c.from_branch_id = b1.id
                        LEFT JOIN branches b2 ON c.to_branch_id = b2.id
                        WHERE (c.from_branch_id = '$user_branch_id' OR c.to_branch_id = '$user_branch_id')
                        ORDER BY c.created_at DESC LIMIT 10";
    $recent_result = $conn->query($recent_couriers_sql);
    ?>


    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Courier Management System - Agent Panel</title>
        <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- Animate.css for animations -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
        <style>
            /* CSS Variables for Light Theme */
            :root {
                --primary-color: #4361ee;
                --secondary-color: #3a0ca3;
                --accent-color: #7209b7;
                --success-color: #4cc9f0;
                --danger-color: #f72585;
                --warning-color: #ff9e00;
                --info-color: #4895ef;
                --dark-color: #1a1a2e;
                --light-color: #f8f9fa;
                --sidebar-width: 280px;
                --header-height: 70px;
                --transition-slow: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
                --transition-normal: all 0.3s ease;
                --transition-fast: all 0.2s ease;
                --shadow-light: 0 4px 6px rgba(0, 0, 0, 0.07);
                --shadow-medium: 0 6px 15px rgba(0, 0, 0, 0.1);
                --shadow-heavy: 0 10px 30px rgba(0, 0, 0, 0.15);
                --gradient-primary: linear-gradient(135deg, #4361ee, #3a0ca3);
                --gradient-success: linear-gradient(135deg, #4cc9f0, #4895ef);
                --gradient-warning: linear-gradient(135deg, #ff9e00, #ff5400);
                --gradient-danger: linear-gradient(135deg, #f72585, #b5179e);
                
                /* Light theme specific */
                --bg-color: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                --card-bg: rgba(255, 255, 255, 0.95);
                --sidebar-bg: rgba(26, 26, 46, 0.95);
                --text-color: #333;
                --text-light: #666;
                --text-inverse: white;
                --border-color: rgba(255, 255, 255, 0.2);
                --table-bg: white;
                --table-text: #555;
                --input-bg: rgba(255, 255, 255, 0.9);
                --input-text: var(--dark-color);
                --header-bg: rgba(255, 255, 255, 0.95);
                --header-text: var(--dark-color);
            }

            /* Dark Theme Variables */
            .theme-dark {
                --bg-color: linear-gradient(135deg, #1a1a2e, #16213e);
                --card-bg: rgba(26, 26, 46, 0.95);
                --sidebar-bg: rgba(26, 26, 46, 0.95);
                --text-color: #f8f9fa;
                --text-light: #a0a0a0;
                --text-inverse: #1a1a2e;
                --border-color: rgba(255, 255, 255, 0.1);
                --table-bg: rgba(26, 26, 46, 0.9);
                --table-text: #f8f9fa;
                --input-bg: rgba(255, 255, 255, 0.1);
                --input-text: #f8f9fa;
                --header-bg: rgba(26, 26, 46, 0.95);
                --header-text: #f8f9fa;
            }

            /* Base Styles */
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: 'Poppins', 'Segoe UI', system-ui, -apple-system, sans-serif;
            }

            body {
                background: var(--bg-color);
                min-height: 100vh;
                color: var(--text-color);
                overflow-x: hidden;
                position: relative;
                transition: var(--transition-normal);
            }

            body::before {
                content: '';
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path fill="%23ffffff10" d="M0,0 L100,0 L100,100 Z"/></svg>');
                background-size: cover;
                z-index: -1;
            }

            .theme-dark body::before {
                background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path fill="%2300000010" d="M0,0 L100,0 L100,100 Z"/></svg>');
            }

            /* Dashboard Container */
            .dashboard-container {
                display: block;
                min-height: 100vh;
                background: var(--bg-color);
                position: relative;
                overflow: hidden;
                transition: var(--transition-normal);
            }

            .dashboard-bg {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff05" d="M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,202.7C672,203,768,181,864,170.7C960,160,1056,160,1152,165.3C1248,171,1344,181,1392,186.7L1440,192L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
                background-size: cover;
                z-index: -1;
                opacity: 0.5;
            }

            .theme-dark .dashboard-bg {
                background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%2300000005" d="M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,202.7C672,203,768,181,864,170.7C960,160,1056,160,1152,165.3C1248,171,1344,181,1392,186.7L1440,192L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            }

            /* Sidebar */
            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                width: var(--sidebar-width);
                height: 100vh;
                background: var(--sidebar-bg);
                backdrop-filter: blur(10px);
                color: white;
                padding: 25px 0;
                z-index: 1000;
                transition: var(--transition-slow);
                box-shadow: var(--shadow-heavy);
                overflow-y: auto;
                transform: translateX(0);
            }

            .sidebar.collapsed {
                transform: translateX(-100%);
            }

            .sidebar-header {
                padding: 0 25px 30px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
                margin-bottom: 25px;
                text-align: center;
            }

            .sidebar-logo {
                width: 60px;
                height: 60px;
                background: var(--gradient-primary);
                border-radius: 15px;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 15px;
                font-size: 24px;
                transform: rotate(0deg);
                transition: var(--transition-normal);
            }

            .sidebar-logo:hover {
                transform: rotate(360deg) scale(1.1);
            }

            .sidebar-header h2 {
                font-size: 20px;
                font-weight: 600;
                color: white;
                margin-bottom: 5px;
            }

            .sidebar-header p {
                font-size: 12px;
                opacity: 0.7;
                color: #a0a0a0;
            }

            /* Sidebar Menu */
            .sidebar-menu {
                list-style: none;
                padding: 0 15px;
            }

            .sidebar-item {
                margin-bottom: 8px;
                position: relative;
                overflow: hidden;
            }

            .sidebar-link {
                display: flex;
                align-items: center;
                gap: 15px;
                padding: 15px 20px;
                color: rgba(255, 255, 255, 0.7);
                text-decoration: none;
                border-radius: 12px;
                transition: var(--transition-normal);
                position: relative;
                z-index: 1;
            }

            .sidebar-link::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: var(--gradient-primary);
                transition: var(--transition-normal);
                z-index: -1;
            }

            .sidebar-link:hover {
                color: white;
                transform: translateX(10px);
            }

            .sidebar-link:hover::before {
                left: 0;
            }

            .sidebar-link.active {
                background: var(--gradient-primary);
                color: white;
                transform: translateX(10px);
            }

            .sidebar-link.active::before {
                left: 0;
            }

            .sidebar-icon {
                width: 20px;
                text-align: center;
                font-size: 18px;
            }

            .sidebar-text {
                flex: 1;
                font-size: 15px;
                font-weight: 500;
            }

            .sidebar-badge {
                background: rgba(255, 255, 255, 0.2);
                color: white;
                padding: 3px 8px;
                border-radius: 10px;
                font-size: 11px;
                font-weight: 600;
            }

            /* Main Content */
            .main-content {
                margin-left: var(--sidebar-width);
                padding: 25px;
                min-height: 100vh;
                transition: var(--transition-normal);
                animation: fadeIn 0.5s ease-out;
            }

            .main-content.expanded {
                margin-left: 0;
            }

            /* Top Header */
            .top-header {
                background: var(--header-bg);
                backdrop-filter: blur(10px);
                border-radius: 20px;
                padding: 20px 30px;
                margin-bottom: 30px;
                box-shadow: var(--shadow-light);
                display: flex;
                justify-content: space-between;
                align-items: center;
                animation: slideDown 0.5s ease-out;
                border: 1px solid var(--border-color);
                color: var(--header-text);
            }

            .header-left {
                display: flex;
                align-items: center;
                gap: 20px;
            }

            .menu-toggle {
                background: var(--gradient-primary);
                color: white;
                border: none;
                width: 45px;
                height: 45px;
                border-radius: 12px;
                cursor: pointer;
                font-size: 18px;
                transition: var(--transition-normal);
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .menu-toggle:hover {
                transform: rotate(90deg) scale(1.1);
            }

            .header-title {
                font-size: 24px;
                font-weight: 600;
                color: var(--header-text);
                background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .header-right {
                display: flex;
                align-items: center;
                gap: 25px;
            }

            /* Theme Toggle Button */
            .theme-toggle {
                background: rgba(67, 97, 238, 0.1);
                border: none;
                width: 45px;
                height: 45px;
                border-radius: 12px;
                cursor: pointer;
                font-size: 20px;
                transition: var(--transition-normal);
                display: flex;
                align-items: center;
                justify-content: center;
                color: var(--primary-color);
            }

            .theme-toggle:hover {
                background: var(--primary-color);
                color: white;
                transform: rotate(30deg);
            }

            /* User Info */
            .user-info {
                display: flex;
                align-items: center;
                gap: 15px;
                padding: 10px;
                border-radius: 15px;
                transition: var(--transition-normal);
                cursor: pointer;
            }

            .user-info:hover {
                background: rgba(67, 97, 238, 0.1);
            }

            .user-avatar {
                width: 50px;
                height: 50px;
                background: var(--gradient-primary);
                border-radius: 15px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-weight: 600;
                font-size: 20px;
                transition: var(--transition-normal);
            }

            .user-info:hover .user-avatar {
                transform: scale(1.1) rotate(5deg);
            }

            .user-details h4 {
                font-size: 16px;
                font-weight: 600;
                color: var(--header-text);
                margin-bottom: 3px;
            }

            .user-details p {
                font-size: 13px;
                color: var(--text-light);
                opacity: 0.8;
            }

            /* Notification Bell */
            .notification-bell {
                position: relative;
                width: 45px;
                height: 45px;
                background: rgba(67, 97, 238, 0.1);
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: var(--primary-color);
                font-size: 20px;
                cursor: pointer;
                transition: var(--transition-normal);
            }

            .notification-bell:hover {
                background: var(--primary-color);
                color: white;
                transform: translateY(-3px);
            }

            .notification-badge {
                position: absolute;
                top: -5px;
                right: -5px;
                width: 20px;
                height: 20px;
                background: var(--danger-color);
                color: white;
                border-radius: 50%;
                font-size: 11px;
                font-weight: 600;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            /* Content Sections */
    .content-section {
        display: none;  /* ✅ YEH LINE PAKKA HO */
        opacity: 0;
        transform: translateY(20px);
        animation: slideUpFadeIn 0.5s ease-out forwards;
    }

    .content-section.active {
        display: block; /* ✅ YEH LINE PAKKA HO */
        animation: slideUpFadeIn 0.5s ease-out forwards;
    }

            /* Stats Cards */
            .stats-container {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                gap: 25px;
                margin-bottom: 40px;
            }

            .stat-card {
                background: var(--card-bg);
                backdrop-filter: blur(10px);
                border-radius: 20px;
                padding: 25px;
                box-shadow: var(--shadow-light);
                transition: var(--transition-normal);
                position: relative;
                overflow: hidden;
                border: 1px solid var(--border-color);
                animation: fadeInUp 0.5s ease-out backwards;
                color: var(--text-color);
            }

            .stat-card:nth-child(1) { animation-delay: 0.1s; }
            .stat-card:nth-child(2) { animation-delay: 0.2s; }
            .stat-card:nth-child(3) { animation-delay: 0.3s; }
            .stat-card:nth-child(4) { animation-delay: 0.4s; }

            .stat-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 5px;
                height: 100%;
                background: var(--gradient-primary);
            }

            .stat-card:hover {
                transform: translateY(-10px);
                box-shadow: var(--shadow-heavy);
            }

            .stat-card.success::before {
                background: var(--gradient-success);
            }

            .stat-card.warning::before {
                background: var(--gradient-warning);
            }

            .stat-card.danger::before {
                background: var(--gradient-danger);
            }

            .stat-info {
                flex: 1;
            }

            .stat-value {
                font-size: 42px;
                font-weight: 700;
                margin-bottom: 5px;
                background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .stat-card.success .stat-value {
                background: var(--gradient-success);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }

            .stat-label {
                font-size: 14px;
                color: var(--text-light);
                text-transform: uppercase;
                letter-spacing: 1px;
                margin-bottom: 15px;
            }

            .stat-trend {
                display: flex;
                align-items: center;
                gap: 5px;
                font-size: 13px;
                font-weight: 600;
            }

            .stat-trend.up {
                color: #4caf50;
            }

            .stat-trend.down {
                color: #f44336;
            }

            .stat-icon {
                width: 70px;
                height: 70px;
                border-radius: 20px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 30px;
                color: white;
                position: absolute;
                top: 25px;
                right: 25px;
                opacity: 0.9;
            }

            .stat-icon.primary {
                background: var(--gradient-primary);
            }

            .stat-icon.success {
                background: var(--gradient-success);
            }

            .stat-icon.warning {
                background: var(--gradient-warning);
            }

            .stat-icon.danger {
                background: var(--gradient-danger);
            }

            /* Cards */
            .card {
                background: var(--card-bg);
                backdrop-filter: blur(10px);
                border-radius: 20px;
                padding: 30px;
                box-shadow: var(--shadow-light);
                margin-bottom: 30px;
                transition: var(--transition-normal);
                border: 1px solid var(--border-color);
                animation: fadeIn 0.5s ease-out;
                color: var(--text-color);
            }

            .card:hover {
                box-shadow: var(--shadow-medium);
            }

            .card-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 25px;
                padding-bottom: 20px;
                border-bottom: 2px solid rgba(0, 0, 0, 0.05);
            }

            .theme-dark .card-header {
                border-bottom: 2px solid rgba(255, 255, 255, 0.05);
            }

            .card-title {
                font-size: 20px;
                font-weight: 600;
                color: var(--text-color);
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .card-title i {
                color: var(--primary-color);
            }

            /* Tables */
            .table-container {
                overflow-x: auto;
                border-radius: 15px;
                box-shadow: var(--shadow-light);
            }

            .table {
                width: 100%;
                border-collapse: collapse;
                background: var(--table-bg);
                color: var(--table-text);
            }

            .table thead {
                background: var(--gradient-primary);
            }

            .table th {
                padding: 18px 20px;
                text-align: left;
                font-weight: 600;
                color: white;
                font-size: 14px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .table tbody tr {
                transition: var(--transition-fast);
                border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            }

            .theme-dark .table tbody tr {
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }

            .table tbody tr:hover {
                background: rgba(67, 97, 238, 0.05);
                transform: translateX(5px);
            }

            .table td {
                padding: 18px 20px;
                font-size: 14px;
                color: var(--table-text);
            }

            /* Status Badges */
            .status-badge {
                display: inline-flex;
                align-items: center;
                gap: 5px;
                padding: 8px 15px;
                border-radius: 20px;
                font-size: 12px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .status-badge i {
                font-size: 10px;
            }

            .status-badge.delivered {
                background: rgba(76, 175, 80, 0.15);
                color: #2e7d32;
                border: 1px solid rgba(76, 175, 80, 0.3);
            }

            .status-badge.in-transit {
                background: rgba(33, 150, 243, 0.15);
                color: #1565c0;
                border: 1px solid rgba(33, 150, 243, 0.3);
            }

            .status-badge.pending {
                background: rgba(255, 193, 7, 0.15);
                color: #ff8f00;
                border: 1px solid rgba(255, 193, 7, 0.3);
            }

            .status-badge.cancelled {
                background: rgba(244, 67, 54, 0.15);
                color: #d32f2f;
                border: 1px solid rgba(244, 67, 54, 0.3);
            }

            /* Action Buttons */
            .action-buttons {
                display: flex;
                gap: 8px;
            }

            .action-btn {
                width: 36px;
                height: 36px;
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                border: none;
                cursor: pointer;
                transition: var(--transition-normal);
                font-size: 14px;
            }

            .action-btn.view {
                background: rgba(33, 150, 243, 0.1);
                color: #2196f3;
            }

            .action-btn.edit {
                background: rgba(255, 193, 7, 0.1);
                color: #ffc107;
            }

            .action-btn.delete {
                background: rgba(244, 67, 54, 0.1);
                color: #f44336;
            }

            .action-btn.print {
                background: rgba(76, 175, 80, 0.1);
                color: #4caf50;
            }

            .action-btn:hover {
                transform: scale(1.1);
                box-shadow: var(--shadow-light);
            }

            /* Form Styles */
            .form-group {
                margin-bottom: 25px;
            }

            .form-label {
                display: block;
                margin-bottom: 8px;
                color: var(--text-color);
                font-weight: 500;
                font-size: 14px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .form-control {
                width: 100%;
                padding: 15px 20px;
                border: 2px solid #e1e5e9;
                border-radius: 12px;
                font-size: 16px;
                transition: var(--transition-normal);
                background: var(--input-bg);
                color: var(--input-text);
            }

            .theme-dark .form-control {
                border: 2px solid rgba(255, 255, 255, 0.2);
            }

            .form-control:focus {
                outline: none;
                border-color: var(--primary-color);
                box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
                transform: translateY(-2px);
            }

            .form-control::placeholder {
                color: var(--text-light);
            }

            /* Button Styles */
            .btn {
                padding: 15px 30px;
                border: none;
                border-radius: 12px;
                font-size: 16px;
                font-weight: 600;
                cursor: pointer;
                transition: var(--transition-normal);
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                position: relative;
                overflow: hidden;
            }

            .btn::after {
                content: '';
                position: absolute;
                top: 50%;
                left: 50%;
                width: 5px;
                height: 5px;
                background: rgba(255, 255, 255, 0.5);
                opacity: 0;
                border-radius: 100%;
                transform: scale(1, 1) translate(-50%);
                transform-origin: 50% 50%;
            }

            .btn:hover::after {
                animation: ripple 1s ease-out;
            }

            .btn-primary {
                background: var(--gradient-primary);
                color: white;
            }

            .btn-primary:hover {
                transform: translateY(-3px);
                box-shadow: 0 10px 20px rgba(67, 97, 238, 0.3);
            }

            .btn-secondary {
                background: linear-gradient(135deg, #6c757d, #495057);
                color: white;
            }

            .btn-success {
                background: var(--gradient-success);
                color: white;
            }

            .btn-warning {
                background: var(--gradient-warning);
                color: white;
            }

            .btn-danger {
                background: var(--gradient-danger);
                color: white;
            }

            .btn-info {
                background: linear-gradient(135deg, #17a2b8, #138496);
                color: white;
            }

            .btn-outline {
                background: transparent;
                border: 2px solid var(--primary-color);
                color: var(--primary-color);
            }

            .btn-outline:hover {
                background: var(--primary-color);
                color: white;
            }

            .btn-sm {
                padding: 8px 16px;
                font-size: 14px;
            }

            .btn-lg {
                padding: 18px 35px;
                font-size: 18px;
            }

            /* Form Layouts */
            .form-row {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 25px;
                margin-bottom: 25px;
            }

            /* Notifications */
            .notification {
                position: fixed;
                top: 25px;
                right: 25px;
                padding: 20px 25px;
                border-radius: 15px;
                color: white;
                font-weight: 500;
                box-shadow: var(--shadow-heavy);
                transform: translateX(150%);
                transition: transform 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
                z-index: 2000;
                display: flex;
                align-items: center;
                gap: 15px;
                max-width: 400px;
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.2);
            }

            .notification.show {
                transform: translateX(0);
            }

            .notification.success {
                background: rgba(76, 175, 80, 0.95);
            }

            .notification.error {
                background: rgba(244, 67, 54, 0.95);
            }

            .notification.info {
                background: rgba(33, 150, 243, 0.95);
            }

            .notification.warning {
                background: rgba(255, 193, 7, 0.95);
            }

            .notification i {
                font-size: 24px;
            }

            /* Charts */
            .chart-container {
                height: 350px;
                margin-top: 20px;
                position: relative;
            }

            /* Modals */
            .modal {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.7);
                backdrop-filter: blur(5px);
                z-index: 3000;
                display: none;
                align-items: center;
                justify-content: center;
                padding: 20px;
                opacity: 0;
                transition: opacity 0.3s ease;
            }

            .modal.active {
                display: flex;
                animation: fadeIn 0.3s ease forwards;
            }

            .modal-content {
                background: var(--card-bg);
                backdrop-filter: blur(10px);
                border-radius: 25px;
                width: 100%;
                max-width: 700px;
                max-height: 90vh;
                overflow-y: auto;
                transform: scale(0.8);
                animation: modalZoomIn 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55) forwards;
                box-shadow: var(--shadow-heavy);
                border: 1px solid var(--border-color);
            }

            .modal-header {
                padding: 25px 30px;
                border-bottom: 2px solid rgba(0, 0, 0, 0.05);
                display: flex;
                justify-content: space-between;
                align-items: center;
                background: var(--gradient-primary);
                color: white;
                border-radius: 25px 25px 0 0;
            }

            .theme-dark .modal-header {
                border-bottom: 2px solid rgba(255, 255, 255, 0.05);
            }

            .modal-header h3 {
                font-size: 22px;
                font-weight: 600;
            }

            .close-modal {
                background: rgba(255, 255, 255, 0.2);
                border: none;
                width: 40px;
                height: 40px;
                border-radius: 10px;
                color: white;
                font-size: 24px;
                cursor: pointer;
                transition: var(--transition-normal);
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .close-modal:hover {
                background: rgba(255, 255, 255, 0.3);
                transform: rotate(90deg);
            }

            .modal-body {
                padding: 30px;
                color: var(--text-color);
            }

            .modal-footer {
                padding: 20px 30px;
                border-top: 2px solid rgba(0, 0, 0, 0.05);
                display: flex;
                justify-content: flex-end;
                gap: 15px;
            }

            .theme-dark .modal-footer {
                border-top: 2px solid rgba(255, 255, 255, 0.05);
            }

            /* Loading Spinner */
            .spinner {
                border: 4px solid rgba(0, 0, 0, 0.1);
                border-radius: 50%;
                border-top: 4px solid var(--primary-color);
                width: 40px;
                height: 40px;
                animation: spin 1s linear infinite;
                margin: 20px auto;
            }

            /* Floating Action Button */
            .fab {
                position: fixed;
                bottom: 30px;
                right: 30px;
                width: 60px;
                height: 60px;
                border-radius: 20px;
                background: var(--gradient-primary);
                color: white;
                border: none;
                font-size: 24px;
                cursor: pointer;
                box-shadow: var(--shadow-heavy);
                transition: var(--transition-normal);
                z-index: 999;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .fab:hover {
                transform: scale(1.1) rotate(45deg);
                box-shadow: 0 15px 30px rgba(67, 97, 238, 0.4);
            }

            /* Search Bar */
            .search-bar {
                position: relative;
                width: 300px;
            }

            .search-input {
                width: 100%;
                padding: 15px 50px 15px 20px;
                border: 2px solid #e1e5e9;
                border-radius: 15px;
                font-size: 14px;
                transition: var(--transition-normal);
                background: var(--input-bg);
                color: var(--input-text);
            }

            .theme-dark .search-input {
                border: 2px solid rgba(255, 255, 255, 0.2);
            }

            .search-input:focus {
                outline: none;
                border-color: var(--primary-color);
                box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
            }

            .search-icon {
                position: absolute;
                right: 15px;
                top: 50%;
                transform: translateY(-50%);
                color: var(--text-light);
            }

            /* Pagination */
            .pagination {
                display: flex;
                justify-content: center;
                gap: 10px;
                margin-top: 30px;
            }

            .page-item {
                list-style: none;
            }

            .page-link {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 40px;
                height: 40px;
                border-radius: 10px;
                background: rgba(67, 97, 238, 0.1);
                color: var(--primary-color);
                text-decoration: none;
                font-weight: 600;
                transition: var(--transition-normal);
            }

            .page-link:hover,
            .page-link.active {
                background: var(--gradient-primary);
                color: white;
                transform: translateY(-3px);
            }

            /* Tabs */
            .tab-nav {
                display: flex;
                border-bottom: 2px solid rgba(0, 0, 0, 0.05);
                margin-bottom: 30px;
                gap: 5px;
            }

            .theme-dark .tab-nav {
                border-bottom: 2px solid rgba(255, 255, 255, 0.05);
            }

            .tab-btn {
                padding: 15px 30px;
                background: none;
                border: none;
                border-bottom: 3px solid transparent;
                cursor: pointer;
                font-weight: 500;
                color: var(--text-light);
                transition: var(--transition-normal);
                position: relative;
                font-size: 14px;
            }

            .tab-btn:hover {
                color: var(--primary-color);
            }

            .tab-btn.active {
                color: var(--primary-color);
                border-bottom-color: var(--primary-color);
            }

            .tab-btn.active::after {
                content: '';
                position: absolute;
                bottom: -3px;
                left: 0;
                width: 100%;
                height: 3px;
                background: var(--gradient-primary);
            }

            .tab-content {
                display: none;
                animation: fadeIn 0.5s ease-out;
            }

            .tab-content.active {
                display: block;
            }

            /* Calendar Widget */
            .calendar-widget {
                background: var(--card-bg);
                border-radius: 20px;
                padding: 25px;
                box-shadow: var(--shadow-light);
            }

            .calendar-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 20px;
            }

            .calendar-grid {
                display: grid;
                grid-template-columns: repeat(7, 1fr);
                gap: 10px;
            }

            .calendar-day {
                text-align: center;
                padding: 10px;
                border-radius: 10px;
                font-weight: 600;
                transition: var(--transition-normal);
                color: var(--text-color);
            }

            .calendar-day:hover {
                background: rgba(67, 97, 238, 0.1);
                cursor: pointer;
            }

            .calendar-day.active {
                background: var(--gradient-primary);
                color: white;
            }

            /* Timeline */
            .timeline {
                position: relative;
                padding-left: 30px;
            }

            .timeline::before {
                content: '';
                position: absolute;
                left: 15px;
                top: 0;
                bottom: 0;
                width: 2px;
                background: var(--gradient-primary);
            }

            .timeline-item {
                position: relative;
                margin-bottom: 30px;
            }

            .timeline-dot {
                position: absolute;
                left: -28px;
                top: 0;
                width: 16px;
                height: 16px;
                border-radius: 50%;
                background: var(--gradient-primary);
                border: 3px solid var(--card-bg);
                box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
            }

            .timeline-content {
                background: rgba(67, 97, 238, 0.05);
                padding: 20px;
                border-radius: 15px;
                border-left: 4px solid var(--primary-color);
            }

            /* File Upload */
            .file-upload {
                border: 3px dashed #e1e5e9;
                border-radius: 20px;
                padding: 50px;
                text-align: center;
                cursor: pointer;
                transition: var(--transition-normal);
            }

            .theme-dark .file-upload {
                border: 3px dashed rgba(255, 255, 255, 0.2);
            }

            .file-upload:hover {
                border-color: var(--primary-color);
                background: rgba(67, 97, 238, 0.05);
            }

            .file-upload i {
                font-size: 48px;
                color: var(--primary-color);
                margin-bottom: 20px;
            }

            /* Progress Bars */
            .progress {
                height: 10px;
                background: #e1e5e9;
                border-radius: 5px;
                overflow: hidden;
                margin: 15px 0;
            }

            .theme-dark .progress {
                background: rgba(255, 255, 255, 0.1);
            }

            .progress-bar {
                height: 100%;
                background: var(--gradient-primary);
                border-radius: 5px;
                transition: width 1s ease-out;
            }

            /* Dropdowns */
            .dropdown {
                position: relative;
            }

            .dropdown-menu {
                position: absolute;
                top: 100%;
                right: 0;
                background: var(--card-bg);
                border-radius: 15px;
                box-shadow: var(--shadow-heavy);
                min-width: 200px;
                display: none;
                z-index: 1000;
                animation: slideDownFadeIn 0.3s ease-out;
                border: 1px solid var(--border-color);
            }

            .dropdown-menu.show {
                display: block;
            }

            .dropdown-item {
                padding: 15px 20px;
                display: flex;
                align-items: center;
                gap: 10px;
                text-decoration: none;
                color: var(--text-color);
                transition: var(--transition-fast);
                border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            }

            .theme-dark .dropdown-item {
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }

            .dropdown-item:hover {
                background: rgba(67, 97, 238, 0.1);
                color: var(--primary-color);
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

            @keyframes slideDown {
                from {
                    opacity: 0;
                    transform: translateY(-30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @keyframes slideUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @keyframes slideUpFadeIn {
                0% {
                    opacity: 0;
                    transform: translateY(20px);
                }
                100% {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @keyframes slideDownFadeIn {
                0% {
                    opacity: 0;
                    transform: translateY(-10px);
                }
                100% {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @keyframes fadeInUp {
                0% {
                    opacity: 0;
                    transform: translateY(20px);
                }
                100% {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }

            @keyframes ripple {
                0% {
                    transform: scale(0, 0);
                    opacity: 0.5;
                }
                100% {
                    transform: scale(50, 50);
                    opacity: 0;
                }
            }

            @keyframes bounce {
                0%, 100% {
                    transform: translateY(0);
                }
                50% {
                    transform: translateY(-10px);
                }
            }

            @keyframes pulse {
                0% {
                    transform: scale(1);
                }
                50% {
                    transform: scale(1.05);
                }
                100% {
                    transform: scale(1);
                }
            }

            @keyframes modalZoomIn {
                0% {
                    transform: scale(0.8);
                    opacity: 0;
                }
                100% {
                    transform: scale(1);
                    opacity: 1;
                }
            }

            @keyframes float {
                0%, 100% {
                    transform: translateY(0);
                }
                50% {
                    transform: translateY(-10px);
                }
            }

            @keyframes shimmer {
                0% {
                    background-position: -1000px 0;
                }
                100% {
                    background-position: 1000px 0;
                }
            }

            /* Responsive Design */
            @media (max-width: 1200px) {
                .stats-container {
                    grid-template-columns: repeat(2, 1fr);
                }
            }

            @media (max-width: 992px) {
                .sidebar {
                    transform: translateX(-100%);
                    width: 280px;
                }

                .sidebar.active {
                    transform: translateX(0);
                }

                .main-content {
                    margin-left: 0;
                }

                .header-title {
                    font-size: 20px;
                }
            }

            @media (max-width: 768px) {
                .stats-container {
                    grid-template-columns: 1fr;
                }

                .form-row {
                    grid-template-columns: 1fr;
                }

                .header-right {
                    gap: 15px;
                }

                .search-bar {
                    width: 200px;
                }

                .modal-content {
                    margin: 20px;
                }

                .card {
                    padding: 20px;
                }

                .top-header {
                    padding: 15px 20px;
                }
            }

            @media (max-width: 576px) {
                .header-title {
                    font-size: 18px;
                }

                .user-details {
                    display: none;
                }

                .search-bar {
                    width: 150px;
                }

                .table th,
                .table td {
                    padding: 12px 15px;
                }

                .modal-body {
                    padding: 20px;
                }

                .btn {
                    padding: 12px 20px;
                }

                .fab {
                    bottom: 20px;
                    right: 20px;
                    width: 50px;
                    height: 50px;
                    font-size: 20px;
                }
            }

            /* Utility Classes */
            .text-center { text-align: center; }
            .text-right { text-align: right; }
            .text-left { text-align: left; }
            .mb-0 { margin-bottom: 0; }
            .mb-1 { margin-bottom: 10px; }
            .mb-2 { margin-bottom: 20px; }
            .mb-3 { margin-bottom: 30px; }
            .mb-4 { margin-bottom: 40px; }
            .mt-0 { margin-top: 0; }
            .mt-1 { margin-top: 10px; }
            .mt-2 { margin-top: 20px; }
            .mt-3 { margin-top: 30px; }
            .mt-4 { margin-top: 40px; }
            .p-0 { padding: 0; }
            .p-1 { padding: 10px; }
            .p-2 { padding: 20px; }
            .p-3 { padding: 30px; }
            .p-4 { padding: 40px; }
            .d-flex { display: flex; }
            .d-block { display: block; }
            .d-none { display: none; }
            .justify-between { justify-content: space-between; }
            .align-center { align-items: center; }
            .w-100 { width: 100%; }
            .h-100 { height: 100%; }
            .gap-1 { gap: 10px; }
            .gap-2 { gap: 20px; }
            .gap-3 { gap: 30px; }
            .rounded { border-radius: 10px; }
            .rounded-lg { border-radius: 20px; }
            .shadow { box-shadow: var(--shadow-light); }
            .shadow-lg { box-shadow: var(--shadow-heavy); }
            .animate-bounce { animation: bounce 2s infinite; }
            .animate-pulse { animation: pulse 2s infinite; }
            .animate-float { animation: float 3s ease-in-out infinite; }
            .animate-shimmer {
                background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
                background-size: 1000px 100%;
                animation: shimmer 2s infinite;
            }

            /* Custom Scrollbar */
            ::-webkit-scrollbar {
                width: 8px;
                height: 8px;
            }

            ::-webkit-scrollbar-track {
                background: rgba(0, 0, 0, 0.1);
                border-radius: 10px;
            }

            .theme-dark ::-webkit-scrollbar-track {
                background: rgba(255, 255, 255, 0.1);
            }

            ::-webkit-scrollbar-thumb {
                background: var(--gradient-primary);
                border-radius: 10px;
            }

            ::-webkit-scrollbar-thumb:hover {
                background: var(--secondary-color);
            }

            /* Print Styles */
            @media print {
                .sidebar,
                .top-header,
                .fab,
                .btn {
                    display: none !important;
                }

                .main-content {
                    margin: 0;
                    padding: 0;
                }

                .card {
                    box-shadow: none;
                    border: 1px solid #ddd;
                }
            }

            /* Add these CSS styles in the style section of index.php */
    .modal-footer.justify-center {
        justify-content: center !important;
        gap: 20px;
    }

    .text-center {
        text-align: center;
    }

    .justify-center {
        justify-content: center;
    }

    /* ACTION BUTTONS STYLING - Roman English ma */
    .action-buttons {
        display: flex;
        gap: 6px;
        justify-content: center;
    }

    .action-btn {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .action-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.2);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .action-btn:hover::before {
        opacity: 1;
    }

    /* VIEW BUTTON - Blue color */
    .action-btn.view {
        background: rgba(33, 150, 243, 0.1);
        color: #2196F3;
        border: 1px solid rgba(33, 150, 243, 0.2);
    }

    .action-btn.view:hover {
        background: #2196F3;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(33, 150, 243, 0.3);
    }

    /* EDIT BUTTON - Orange color */
    .action-btn.edit {
        background: rgba(255, 152, 0, 0.1);
        color: #FF9800;
        border: 1px solid rgba(255, 152, 0, 0.2);
    }

    .action-btn.edit:hover {
        background: #FF9800;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 152, 0, 0.3);
    }

    /* DELETE BUTTON - Red color */
    .action-btn.delete {
        background: rgba(244, 67, 54, 0.1);
        color: #F44336;
        border: 1px solid rgba(244, 67, 54, 0.2);
    }

    .action-btn.delete:hover {
        background: #F44336;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(244, 67, 54, 0.3);
    }

    /* PRINT BUTTON - Green color */
    .action-btn.print {
        background: rgba(76, 175, 80, 0.1);
        color: #4CAF50;
        border: 1px solid rgba(76, 175, 80, 0.2);
    }

    .action-btn.print:hover {
        background: #4CAF50;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);
    }

    /* DISABLED STATE */
    .action-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none !important;
        box-shadow: none !important;
    }

    /* LOADING SPINNER */
    .fa-spinner {
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* TABLE ROW ANIMATIONS */
    tr {
        transition: all 0.5s ease;
    }

    tr.deleting {
        opacity: 0;
        height: 0;
        padding: 0;
        margin: 0;
        border: none;
    }



    /* Add these styles to your existing CSS */
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    .status-badge {
        transition: all 0.3s ease;
    }

    /* Edit Modal Animation */
    .modal-content {
        animation: modalSlideIn 0.3s ease-out;
    }

    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: translateY(-50px) scale(0.9);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }


    /* SMS Preview Box */
    .preview-box {
        background: #f0f9ff;
        padding: 15px;
        border-radius: 10px;
        border-left: 4px solid #0ea5e9;
        margin-top: 15px;
    }

    .preview-box strong {
        color: #0ea5e9;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    #previewContent {
        background: white;
        padding: 10px;
        border-radius: 5px;
        margin-top: 10px;
        min-height: 40px;
        color: #555;
        border: 1px solid #e1e5e9;
    }

    /* Add these to your existing CSS */
    .preview-box {
        background: #f0f9ff;
        padding: 15px;
        border-radius: 10px;
        border-left: 4px solid #0ea5e9;
        margin-top: 15px;
    }

    .preview-box strong {
        color: #0ea5e9;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    #previewContent {
        background: white;
        padding: 10px;
        border-radius: 5px;
        margin-top: 10px;
        min-height: 40px;
        color: #555;
        border: 1px solid #e1e5e9;
    }


    /* SMS Stats Animation */
    .stat-card {
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    /* SMS Type Badges */
    .badge {
        padding: 4px 8px;
        font-size: 11px;
        border-radius: 12px;
        font-weight: 600;
    }

    .bg-primary { background: var(--primary-color) !important; }
    .bg-success { background: #10b981 !important; }
    .bg-info { background: #0ea5e9 !important; }
    .bg-warning { background: #f59e0b !important; }
    .bg-danger { background: #ef4444 !important; }
    .bg-secondary { background: #6b7280 !important; }
    .bg-dark { background: #1f2937 !important; }

    /* Message Preview */
    .message-preview {
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* SMS Form Focus */
    #smsMessage:focus {
        border-color: #0ea5e9;
        box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
    }
    .animate-pulse {
        animation: pulse 1s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }

    .stat-value {
        transition: all 0.3s ease;
    }

    .stat-card {
        transition: transform 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    #todayActivity .display-4 {
        transition: all 0.3s ease;
        font-size: 2.5rem;
        font-weight: 700;
    }

    /* ✅ BRANCH REPORT SECTION - IMPROVED CSS */

    /* Chart containers layout */
    .charts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
        gap: 25px;
        margin-bottom: 25px;
    }

    /* Chart container styling */
    .chart-container {
        background: var(--card-bg);
        backdrop-filter: blur(15px);
        border-radius: 22px;
        padding: 25px;
        box-shadow: var(--shadow-light);
        border: 1px solid var(--border-color);
        transition: var(--transition-normal);
        animation: fadeInUp 0.5s ease-out;
    }

    .chart-container:hover {
        box-shadow: var(--shadow-medium);
        transform: translateY(-5px);
    }

    .chart-container h3 {
        font-size: 18px;
        font-weight: 700;
        color: var(--text-color);
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid var(--primary-color);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Stats cards animation */
    .stat-card {
        animation: slideUpFadeIn 0.5s ease-out;
    }

    .stat-card:nth-child(1) { animation-delay: 0.1s; }
    .stat-card:nth-child(2) { animation-delay: 0.2s; }
    .stat-card:nth-child(3) { animation-delay: 0.3s; }
    .stat-card:nth-child(4) { animation-delay: 0.4s; }
    .stat-card:nth-child(5) { animation-delay: 0.5s; }
    .stat-card:nth-child(6) { animation-delay: 0.6s; }

    /* Status badges improvements */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 15px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        transition: all 0.3s ease;
    }

    .status-badge.delivered {
        background: linear-gradient(135deg, rgba(76, 175, 80, 0.2), rgba(76, 175, 80, 0.1));
        color: #2e7d32;
        border: 1px solid rgba(76, 175, 80, 0.3);
    }

    .status-badge.in-transit {
        background: linear-gradient(135deg, rgba(33, 150, 243, 0.2), rgba(33, 150, 243, 0.1));
        color: #1565c0;
        border: 1px solid rgba(33, 150, 243, 0.3);
    }

    .status-badge.pending {
        background: linear-gradient(135deg, rgba(255, 193, 7, 0.2), rgba(255, 193, 7, 0.1));
        color: #ff8f00;
        border: 1px solid rgba(255, 193, 7, 0.3);
    }

    .status-badge.cancelled {
        background: linear-gradient(135deg, rgba(244, 67, 54, 0.2), rgba(244, 67, 54, 0.1));
        color: #d32f2f;
        border: 1px solid rgba(244, 67, 54, 0.3);
    }

    /* Today's activity numbers */
    #todayActivity .display-4 {
        font-size: 2.5rem;
        font-weight: 700;
        background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        transition: all 0.3s ease;
    }

    /* Table improvements */
    .table-responsive {
        overflow-x: auto;
        border-radius: 15px;
        box-shadow: var(--shadow-light);
    }

    .table-hover tbody tr {
        transition: var(--transition-fast);
    }

    .table-hover tbody tr:hover {
        background: rgba(67, 97, 238, 0.05);
        transform: translateX(5px);
    }

    /* Empty state styling */
    .empty-state {
        padding: 40px 20px;
        text-align: center;
        animation: fadeIn 0.5s ease-out;
    }

    .empty-state i {
        font-size: 60px;
        color: rgba(67, 97, 238, 0.2);
        margin-bottom: 15px;
        animation: float 3s ease-in-out infinite;
    }

    .empty-state h5 {
        font-size: 18px;
        font-weight: 600;
        color: var(--text-color);
        margin-bottom: 10px;
    }

    .empty-state p {
        color: var(--text-light);
        font-size: 14px;
        max-width: 300px;
        margin: 0 auto;
    }

    /* Responsive design for branch report */
    @media (max-width: 1200px) {
        .charts-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .chart-container {
            padding: 20px;
        }
        
        .chart-container h3 {
            font-size: 16px;
        }
        
        .stats-container {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 576px) {
        .stats-container {
            grid-template-columns: 1fr;
        }
        
        .chart-container {
            padding: 15px;
        }
    }

/* Recent Shipments Table Styling */
#recentShipments tr {
    transition: all 0.3s ease;
}

#recentShipments tr:hover {
    background: rgba(67, 97, 238, 0.05);
    transform: translateX(5px);
}

#recentShipments .action-buttons {
    display: flex;
    gap: 8px;
    justify-content: center;
}

#recentShipments .action-btn {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

#recentShipments .action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

/* Empty State Styling */
.recent-shipments-empty {
    padding: 50px 20px;
    text-align: center;
    background: var(--card-bg);
    border-radius: 15px;
    margin: 20px 0;
}

.recent-shipments-empty i {
    font-size: 60px;
    color: var(--primary-color);
    opacity: 0.3;
    margin-bottom: 15px;
    display: block;
}

.recent-shipments-empty h4 {
    color: var(--text-color);
    margin-bottom: 10px;
    font-size: 18px;
}

.recent-shipments-empty p {
    color: var(--text-light);
    margin-bottom: 20px;
    font-size: 14px;
}

.recent-shipments-empty .btn {
    padding: 10px 20px;
    font-size: 14px;
}

        </style>
    </head>
    <body>
        <!-- Dashboard Container -->
        <div class="dashboard-container" id="dashboardContainer">
            <div class="dashboard-bg"></div>
            
            <!-- Sidebar -->
            <aside class="sidebar animate__animated animate__slideInLeft">
                <div class="sidebar-header">
                    <div class="sidebar-logo">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h2>Swift Express</h2>
                    <p>Agent Management System</p>
                </div>
                
                <ul class="sidebar-menu">
                    <li class="sidebar-item">
                        <a href="#" class="sidebar-link active" data-section="dashboard">
                            <i class="sidebar-icon fas fa-tachometer-alt"></i>
                            <span class="sidebar-text">Dashboard</span>
                            <span class="sidebar-badge animate-pulse">New</span>
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="#" class="sidebar-link" data-section="new-courier">
                            <i class="sidebar-icon fas fa-plus-circle"></i>
                            <span class="sidebar-text">New Courier</span>
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="#" class="sidebar-link" data-section="courier-list">
                            <i class="sidebar-icon fas fa-list"></i>
                            <span class="sidebar-text">All Couriers</span>
                            <!-- <span class="sidebar-badge">142</span> -->
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="#" class="sidebar-link" data-section="send-sms">
                            <i class="sidebar-icon fas fa-sms"></i>
                            <span class="sidebar-text">Send SMS</span>
                        </a>
                    </li>
                    <!-- <li class="sidebar-item">
                        <a href="#" class="sidebar-link" data-section="delivery-sms">
                            <i class="sidebar-icon fas fa-truck"></i>
                            <span class="sidebar-text">Delivery SMS</span>
                        </a>
                    </li> -->
                    <li class="sidebar-item">
        <a href="#" class="sidebar-link" data-section="branch-status">
            <i class="sidebar-icon fas fa-chart-bar"></i>
            <span class="sidebar-text">Branch Report</span>
            <span class="sidebar-badge animate-pulse">Live</span>
        </a>
    </li>
                    
                    <li class="sidebar-item">
                        <a href="#" class="sidebar-link" id="logoutBtn">
                            <i class="sidebar-icon fas fa-sign-out-alt"></i>
                            <span class="sidebar-text">Logout</span>
                        </a>
                    </li>
                </ul>
                
                <div class="sidebar-footer p-3">
                    
                </div>
            </aside>

            <!-- Main Content -->
            <main class="main-content">
                <!-- Top Header -->
                <!-- Top Header -->
    <div class="top-header animate__animated animate__slideInDown">
        <div class="header-left">
            <button class="menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>
            <h1 class="header-title" id="currentSectionTitle">Dashboard</h1>
        </div>
        
        <div class="header-right">
            <div class="search-bar">
                <input type="text" class="search-input" placeholder="Search shipments...">
                <i class="fas fa-search search-icon"></i>
            </div>
            
            <!-- Theme Toggle Button -->
            <button class="theme-toggle" id="themeToggle" title="Toggle Theme">
                <i class="fas fa-moon"></i>
            </button>
            
            <div class="noification-bell" id="notificationBell">
            </div>
            
            <div class="user-info">
                <div class="user-avatar" id="userAvatar">
                    <?php 
                    // User name ka first letter show karo
                    echo strtoupper(substr($user_name, 0, 1));
                    ?>
                </div>
                <div class="user-details">
                    <h4 id="userName"><?php echo htmlspecialchars($user_name); ?></h4>
                    <p id="userBranch"><?php echo htmlspecialchars($branch_name ?? 'No Branch'); ?></p>
                </div>
            </div>
        </div>
    </div>

                <!-- Dashboard Section -->
    <section class="content-section active" id="dashboard">
        <!-- Dashboard Section Cards -->
    <div class="stats-container">
        <!-- Card 1: Total Shipments -->
        <div class="stat-card">
            <div class="stat-info">
                <div class="stat-value" id="totalShipments">
                    <?php echo $total_shipments; ?>
                </div>
                <div class="stat-label">Total Shipments</div>
            </div>
            <div class="stat-icon primary">
                <i class="fas fa-box"></i>
            </div>
        </div>
        
        <!-- Card 2: Delivered -->
        <div class="stat-card success">
            <div class="stat-info">
                <div class="stat-value" id="deliveredCount">
                    <?php echo $delivered_count; ?>
                </div>
                <div class="stat-label">Delivered</div>
            </div>
            <div class="stat-icon success">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
        
        <!-- Card 3: In Transit -->
        <div class="stat-card warning">
            <div class="stat-info">
                <div class="stat-value" id="inTransitCount">
                    <?php echo $in_transit_count; ?>
                </div>
                <div class="stat-label">In Transit</div>
            </div>
            <div class="stat-icon warning">
                <i class="fas fa-truck"></i>
            </div>
        </div>
        
        <!-- Card 4: Pending -->
        <div class="stat-card danger">
            <div class="stat-info">
                <div class="stat-value" id="pendingCount">
                    <?php echo $pending_count; ?>
                </div>
                <div class="stat-label">Pending</div>
            </div>
            <div class="stat-icon danger">
                <i class="fas fa-clock"></i>
            </div>
        </div>
    </div>

                   

                    <div class="row gap-3">
                        <!-- Recent Shipments ka section - Database code add karo -->
<!-- Recent Shipments ka section -->
<div class="card" style="flex: 2;">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-shipping-fast"></i> Recent Shipments
        </h3>
        <button class="btn btn-primary btn-sm" id="viewAllBtn">
            View All <i class="fas fa-arrow-right"></i>
        </button>
    </div>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Tracking ID</th>
                    <th>Customer</th>
                    <th>Destination</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="recentShipments">
                <?php
                // Recent couriers fetch from database
                $recent_couriers_sql = "SELECT 
                    c.*,
                    b1.branch_name as from_branch_name,
                    b2.branch_name as to_branch_name
                FROM couriers c
                LEFT JOIN branches b1 ON c.from_branch_id = b1.id
                LEFT JOIN branches b2 ON c.to_branch_id = b2.id
                WHERE (c.from_branch_id = '$user_branch_id' OR c.to_branch_id = '$user_branch_id')
                ORDER BY c.created_at DESC 
                LIMIT 10";
                
                $recent_result = $conn->query($recent_couriers_sql);
                
                if ($recent_result && $recent_result->num_rows > 0) {
                    while($row = $recent_result->fetch_assoc()) {
                        $status_class = '';
                        $status_text = '';
                        
                        // Status based styling
                        switch($row['current_status']) {
                            case 'delivered':
                                $status_class = 'delivered';
                                $status_text = 'Delivered';
                                break;
                            case 'in_transit':
                                $status_class = 'in-transit';
                                $status_text = 'In Transit';
                                break;
                            case 'pending':
                                $status_class = 'pending';
                                $status_text = 'Pending';
                                break;
                            default:
                                $status_class = 'pending';
                                $status_text = ucfirst($row['current_status']);
                        }
                        
                        $date = date('d-m-Y', strtotime($row['created_at']));
                        ?>
                        <tr>
                            <td>
                                <strong>#<?php echo htmlspecialchars($row['tracking_number']); ?></strong>
                            </td>
                            <td><?php echo htmlspecialchars($row['sender_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['receiver_name']); ?></td>
                            <td>
                                <span class="status-badge <?php echo $status_class; ?>">
                                    <?php echo $status_text; ?>
                                </span>
                            </td>
                            <td><?php echo $date; ?></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="action-btn view" 
                                            onclick="viewCourier('<?php echo $row['tracking_number']; ?>')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="action-btn edit" 
                                            onclick="editCourier(<?php echo $row['id']; ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    // Empty state - No shipments found
                    ?>
                    <tr>
                        <td colspan="6">
                            <div class="recent-shipments-empty">
                                <i class="fas fa-box-open"></i>
                                <h4>No Recent Shipments</h4>
                                <p>There are no recent shipments in your branch.</p>
                                <button class="btn btn-primary" onclick="showSection('new-courier')">
                                    <i class="fas fa-plus"></i> Create New Shipment
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
                        
                        
                    </div>
                </section>

                <!-- New Courier Section -->
                <section class="content-section" id="new-courier">
                    <h1 class="section-title mb-4">Create New Courier</h1>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-plus-circle"></i> Courier Details
                            </h3>
                        </div>
                        <form id="newCourierForm">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="senderName" class="form-label">Sender Name</label>
                                    <input type="text" id="senderName" class="form-control" placeholder="Enter sender name" required>
                                </div>
                                <div class="form-group">
                                    <label for="senderPhone" class="form-label">Sender Phone</label>
                                    <input type="tel" id="senderPhone" class="form-control" placeholder="Enter sender phone" required>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="senderAddress" class="form-label">Sender Address</label>
                                    <input type="text" id="senderAddress" class="form-control" placeholder="Enter sender address" required>
                                </div>
                                <div class="form-group">
                                    <label for="senderCity" class="form-label">Sender City</label>
                                    <input type="text" id="senderCity" class="form-control" placeholder="Enter sender city" required>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="receiverName" class="form-label">Receiver Name</label>
                                    <input type="text" id="receiverName" class="form-control" placeholder="Enter receiver name" required>
                                </div>
                                <div class="form-group">
                                    <label for="receiverPhone" class="form-label">Receiver Phone</label>
                                    <input type="tel" id="receiverPhone" class="form-control" placeholder="Enter receiver phone" required>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="receiverAddress" class="form-label">Receiver Address</label>
                                    <input type="text" id="receiverAddress" class="form-control" placeholder="Enter receiver address" required>
                                </div>
                                <div class="form-group">
                                    <label for="receiverCity" class="form-label">Receiver City</label>
                                    <input type="text" id="receiverCity" class="form-control" placeholder="Enter receiver city" required>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="courierType" class="form-label">Courier Type</label>
                                    <select id="courierType" class="form-control" required>
                                        <option value="">Select Type</option>
                                        <option value="document">Document</option>
                                        <option value="parcel">Parcel</option>
                                        <option value="express">Express</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="weight" class="form-label">Weight (kg)</label>
                                    <input type="number" id="weight" class="form-control" placeholder="Enter weight" step="0.01" required>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="deliveryDate" class="form-label">Expected Delivery</label>
                                    <input type="date" id="deliveryDate" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="courierCompany" class="form-label">Courier Company</label>
                                    <select id="courierCompany" class="form-control" required>
                                        <option value="">Select Company</option>
                                        <option value="fedex">FedEx</option>
                                        <option value="ups">UPS</option>
                                        <option value="dhl">DHL</option>
                                        <option value="usps">USPS</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="description" class="form-label">Description</label>
                                <textarea id="description" class="form-control" rows="3" placeholder="Enter package description"></textarea>
                            </div>
                            
                            <div class="form-group d-flex gap-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Create Courier
                                </button>
                                <button type="reset" class="btn btn-danger">
                                    <i class="fas fa-times"></i> Reset
                                </button>
                            </div>
                        </form>
                    </div>
                </section>


    <?php
    // Recent couriers fetch karo - sirf agent ke branch ke
    $recent_couriers_sql = "SELECT 
        c.*,
        b1.branch_name as from_branch_name,
        b2.branch_name as to_branch_name,
        u1.full_name as agent_name,
        u2.full_name as customer_name
    FROM couriers c
    LEFT JOIN branches b1 ON c.from_branch_id = b1.id
    LEFT JOIN branches b2 ON c.to_branch_id = b2.id
    LEFT JOIN users u1 ON c.assigned_agent_id = u1.id
    LEFT JOIN users u2 ON c.customer_id = u2.id
    WHERE c.assigned_agent_id = '$user_id'
    ORDER BY c.created_at DESC
    LIMIT 10";

    $recent_result = $conn->query($recent_couriers_sql);
    ?>

                <!-- Courier List Section -->
    <section class="content-section" id="courier-list">
        <h1 class="section-title mb-4">All Couriers</h1>
        
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-list"></i> Courier List
                </h3>
                <div class="d-flex gap-3">
                    <div class="search-bar">
                        <input type="text" id="searchCourier" class="search-input" placeholder="Search couriers...">
                        <i class="fas fa-search search-icon"></i>
                    </div>
                    <button class="btn btn-primary btn-sm" id="searchBtn">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
            </div>
            
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Tracking ID</th>
                            <th>Sender</th>
                            <th>Receiver</th>
                            <th>From Branch</th>
                            <th>To Branch</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="courierListTable">
                        <?php
                        // Agent ki branch ke couriers fetch karo
                        $agent_branch_id = $user_branch_id; // Session se agent ki branch ID
                        
                        // Query: Agent ki branch ke couriers (ya to from_branch mein ya to_branch mein)
                        $all_couriers_sql = "SELECT 
                            c.*,
                            b1.branch_name as from_branch_name,
                            b2.branch_name as to_branch_name
                        FROM couriers c
                        LEFT JOIN branches b1 ON c.from_branch_id = b1.id
                        LEFT JOIN branches b2 ON c.to_branch_id = b2.id
                        WHERE (c.from_branch_id = '$agent_branch_id' OR c.to_branch_id = '$agent_branch_id')
                        ORDER BY c.created_at DESC";
                        
                        $all_couriers_result = $conn->query($all_couriers_sql);
                        
                        if ($all_couriers_result && $all_couriers_result->num_rows > 0) {
                            while($courier = $all_couriers_result->fetch_assoc()) {
                                // Status ke hisaab se class assign karo
                                $status_class = '';
                                $status_text = '';
                                
                                switch($courier['current_status']) {
                                    case 'delivered':
                                        $status_class = 'delivered';
                                        $status_text = 'Delivered';
                                        break;
                                    case 'in_transit':
                                        $status_class = 'in-transit';
                                        $status_text = 'In Transit';
                                        break;
                                    case 'pending':
                                        $status_class = 'pending';
                                        $status_text = 'Pending';
                                        break;
                                    case 'collected':
                                        $status_class = 'in-transit';
                                        $status_text = 'Collected';
                                        break;
                                    case 'out_for_delivery':
                                        $status_class = 'in-transit';
                                        $status_text = 'Out for Delivery';
                                        break;
                                    case 'failed':
                                        $status_class = 'cancelled';
                                        $status_text = 'Failed';
                                        break;
                                    case 'returned':
                                        $status_class = 'cancelled';
                                        $status_text = 'Returned';
                                        break;
                                    case 'cancelled':
                                        $status_class = 'cancelled';
                                        $status_text = 'Cancelled';
                                        break;
                                    default:
                                        $status_class = 'pending';
                                        $status_text = ucfirst(str_replace('_', ' ', $courier['current_status']));
                                }
                                
                                // Date format karo
                                $date = date('d-m-Y', strtotime($courier['created_at']));
                                
                                // Track karne ke liye onclick function
                                $tracking_num = htmlspecialchars($courier['tracking_number']);
                        ?>
                        <tr>
                            <td>#<?php echo $tracking_num; ?></td>
                            <td><?php echo htmlspecialchars($courier['sender_name']); ?></td>
                            <td><?php echo htmlspecialchars($courier['receiver_name']); ?></td>
                            <td><?php echo htmlspecialchars($courier['from_branch_name'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($courier['to_branch_name'] ?? 'N/A'); ?></td>
                            <td><?php echo $date; ?></td>
                            <td>
                                <span class="status-badge <?php echo $status_class; ?>">
                                    <?php echo $status_text; ?>
                                </span>
                            </td>
                        <td>
        <div class="action-buttons">
            <!-- VIEW BUTTON - New page ma open hoga -->
            <button class="action-btn view" 
                    onclick="window.open('view_courier.php?tracking=<?php echo $courier['tracking_number']; ?>', '_blank')">
                <i class="fas fa-eye"></i>
            </button>
            
            <!-- EDIT BUTTON - Edit page ma jayega -->
            <button class="action-btn edit" 
                    onclick="window.location.href='edit_courier.php?id=<?php echo $courier['id']; ?>'">
                <i class="fas fa-edit"></i>
            </button>
            
            
        </div>
    </td>
                        </tr>
                        <?php
                            }
                        } else {
                            // Agar koi courier nahi mila
                        ?>
                        <tr>
                            <td colspan="8" class="text-center">
                                <div style="padding: 30px;">
                                    <i class="fas fa-box-open" style="font-size: 48px; color: #ccc; margin-bottom: 15px;"></i>
                                    <p style="color: var(--text-light);">No couriers found in your branch</p>
                                    <a href="#" class="btn btn-primary btn-sm mt-2" onclick="showSection('new-courier')">
                                        Create First Courier
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            
            <div class="pagination">
                <!-- Simple pagination - agar zyada couriers hain to implement karna hoga -->
                <li class="page-item">
                    <a href="#" class="page-link active">1</a>
                </li>
                <?php
                // Agar zyada couriers hain to yeh dynamic karna hoga
                // Abhi ke liye static rakhte hain
                ?>
            </div>
        </div>
    </section>

            <!-- Send SMS Section -->
    <section class="content-section" id="send-sms">
        <h1 class="section-title mb-4">Send SMS</h1>
        
        <!-- SMS Statistics Cards -->
        <div class="stats-container mb-4">
            <!-- Total SMS -->
            <div class="stat-card">
                <div class="stat-info">
                    <div class="stat-value" id="totalSmsCount">0</div>
                    <div class="stat-label">Total SMS</div>
                    <div class="stat-trend">
                        <i class="fas fa-chart-line"></i>
                        <span id="smsSuccessRate">100%</span>
                    </div>
                </div>
                <div class="stat-icon primary">
                    <i class="fas fa-sms"></i>
                </div>
            </div>
            
            <!-- Sent SMS -->
            <div class="stat-card success">
                <div class="stat-info">
                    <div class="stat-value" id="sentSmsCount">0</div>
                    <div class="stat-label">Sent SMS</div>
                    <div class="stat-trend up">
                        <i class="fas fa-arrow-up"></i>
                        <span>Today: <span id="todaySent">0</span></span>
                    </div>
                </div>
                <div class="stat-icon success">
                    <i class="fas fa-paper-plane"></i>
                </div>
            </div>
            
            <!-- Pending SMS -->
            <div class="stat-card warning">
                <div class="stat-info">
                    <div class="stat-value" id="pendingSmsCount">0</div>
                    <div class="stat-label">Pending SMS</div>
                    <div class="stat-trend">
                        <i class="fas fa-clock"></i>
                        <span>In Queue</span>
                    </div>
                </div>
                <div class="stat-icon warning">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
            
            <!-- Failed SMS -->
            <div class="stat-card danger">
                <div class="stat-info">
                    <div class="stat-value" id="failedSmsCount">0</div>
                    <div class="stat-label">Failed SMS</div>
                    <div class="stat-trend down">
                        <i class="fas fa-arrow-down"></i>
                        <span>Need Attention</span>
                    </div>
                </div>
                <div class="stat-icon danger">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
            </div>
        </div>
        
        <!-- SMS Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-sms"></i> Send SMS Notification
                </h3>
                <div class="d-flex align-items-center">
                    <small class="me-3">Estimated Cost: <span id="estimatedCost">PKR 0.00</span></small>
                    <button class="btn btn-sm btn-info" onclick="loadSmsStats()">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                </div>
            </div>
            
            <form id="sendSmsForm">
                <div class="form-row">
                    <div class="form-group">
                        <label for="smsTo" class="form-label">
                            <i class="fas fa-phone"></i> Phone Number *
                        </label>
                        <input type="tel" id="smsTo" class="form-control" 
                            placeholder="e.g., 03001234567" required>
                        <small class="text-muted">Enter with country code (923001234567)</small>
                    </div>
                    <div class="form-group">
                        <label for="smsFrom" class="form-label">
                            <i class="fas fa-user"></i> Sender Name
                        </label>
                        <input type="text" id="smsFrom" class="form-control" 
                            placeholder="CourierPro" value="CourierPro">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="smsConsignment" class="form-label">
                            <i class="fas fa-barcode"></i> Tracking Number (Optional)
                        </label>
                        <input type="text" id="smsConsignment" class="form-control" 
                            placeholder="Enter tracking number">
                    </div>
                    <div class="form-group">
                        <label for="smsTemplate" class="form-label">
                            <i class="fas fa-file-alt"></i> Template
                        </label>
                        <select id="smsTemplate" class="form-control" onchange="applyTemplate()">
                            <option value="">Custom Message</option>
                            <option value="pickup">📦 Pickup Confirmation</option>
                            <option value="in_transit">🚚 In Transit</option>
                            <option value="out_for_delivery">📦 Out for Delivery</option>
                            <option value="delivered">✅ Delivered</option>
                            <option value="delay">⚠️ Delay</option>
                            <option value="reminder">🔔 Payment Reminder</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="smsMessage" class="form-label">
                        <i class="fas fa-comment-alt"></i> Message *
                    </label>
                    <textarea id="smsMessage" class="form-control" rows="5" 
                            placeholder="Type your SMS message here..." 
                            oninput="updateCharCounter()" required></textarea>
                    <div class="d-flex justify-content-between mt-2">
                        <small class="text-muted">
                            Characters: <span id="charCount">0</span>/160
                        </small>
                        <small class="text-muted">
                            SMS Count: <span id="smsCount">0</span>
                        </small>
                    </div>
                </div>
                
                <!-- Message Preview -->
                <div class="preview-box mb-3">
                    <strong><i class="fas fa-eye"></i> Message Preview:</strong>
                    <div id="previewContent" class="mt-2 p-2 bg-light rounded">
                        Your message will appear here...
                    </div>
                </div>
                
                <div class="form-group d-flex gap-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Send SMS
                    </button>
                    <button type="button" class="btn btn-info" onclick="clearSmsForm()">
                        <i class="fas fa-times"></i> Clear
                    </button>
                    <button type="button" class="btn btn-warning" onclick="loadSmsTemplates()">
                        <i class="fas fa-list"></i> Load Templates
                    </button>
                </div>
            </form>
        </div>
        
        <!-- SMS History -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-history"></i> Recent SMS History
                </h3>
                <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-outline-primary" onclick="loadRecentSms()">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                </div>
            </div>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Phone</th>
                            <th>Message</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody id="smsHistory">
                        <tr>
                            <td colspan="6" class="text-center">
                                <div class="spinner"></div>
                                <p class="mt-2">Loading SMS history...</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

            <!-- Delivery SMS Section -->
    <!-- Delivery SMS Section -->
    <section class="content-section" id="delivery-sms">
        <h1 class="section-title mb-4">Send Delivery SMS</h1>
        
        <!-- Statistics Cards -->
        <div class="stats-container mb-4">
            <!-- Today's Deliveries -->
            <div class="stat-card">
                <div class="stat-info">
                    <div class="stat-value" id="todayDeliveries">0</div>
                    <div class="stat-label">Today's Deliveries</div>
                </div>
                <div class="stat-icon primary">
                    <i class="fas fa-truck"></i>
                </div>
            </div>
            
            <!-- Pending Delivery -->
            <div class="stat-card warning">
                <div class="stat-info">
                    <div class="stat-value" id="pendingDelivery">0</div>
                    <div class="stat-label">Pending Delivery</div>
                </div>
                <div class="stat-icon warning">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
            
            <!-- Out for Delivery -->
            <div class="stat-card success">
                <div class="stat-info">
                    <div class="stat-value" id="outForDelivery">0</div>
                    <div class="stat-label">Out for Delivery</div>
                </div>
                <div class="stat-icon success">
                    <i class="fas fa-shipping-fast"></i>
                </div>
            </div>
            
            <!-- Delivery Success Rate -->
            <div class="stat-card info">
                <div class="stat-info">
                    <div class="stat-value" id="deliverySuccessRate">0%</div>
                    <div class="stat-label">Success Rate</div>
                </div>
                <div class="stat-icon info">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>
        
        <!-- Delivery SMS Form -->
        <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-truck"></i> Delivery Notification
            </h3>
            <button type="button" class="btn btn-sm btn-info" onclick="loadDeliveryCouriersDropdown()">
                <i class="fas fa-sync-alt"></i> Refresh Couriers
            </button>
        </div>
        
        <form id="deliverySmsForm">
            <div class="form-row">
                <div class="form-group">
                    <label for="deliveryTrackingId" class="form-label">
                        <i class="fas fa-barcode"></i> Select Courier *
                    </label>
                    <select id="deliveryTrackingId" class="form-control" required>
                        <option value="">Click Refresh button to load couriers</option>
                    </select>
                    <small class="text-muted">Only your branch couriers will be shown</small>
                </div>
                    <div class="form-group">
                        <label for="deliveryStatus" class="form-label">
                            <i class="fas fa-flag"></i> Delivery Status *
                        </label>
                        <select id="deliveryStatus" class="form-control" required onchange="updateDeliveryTemplate()">
                            <option value="">Select Status</option>
                            <option value="out_for_delivery">📦 Out for Delivery</option>
                            <option value="delivered">✅ Delivered</option>
                            <option value="in_transit">🚚 In Transit</option>
                            <option value="delay">⚠️ Delay</option>
                            <option value="failed">❌ Failed Attempt</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-users"></i> Send To
                        </label>
                        <div class="d-flex gap-3 mt-2">
                            <label class="checkbox-container">
                                <input type="checkbox" id="sendToSender" name="send_to_sender" checked> 
                                <span class="checkmark"></span>
                                Sender
                            </label>
                            <label class="checkbox-container">
                                <input type="checkbox" id="sendToReceiver" name="send_to_receiver" checked>
                                <span class="checkmark"></span>
                                Receiver
                            </label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="smsTemplateSelect" class="form-label">
                            <i class="fas fa-file-alt"></i> Template
                        </label>
                        <select id="smsTemplateSelect" class="form-control" onchange="applyDeliveryTemplate()">
                            <option value="">Custom Message</option>
                            <option value="pickup">📦 Pickup Confirmation</option>
                            <option value="out_for_delivery">🚚 Out for Delivery</option>
                            <option value="in_transit">📦 In Transit</option>
                            <option value="delivered">✅ Delivered</option>
                            <option value="delay">⚠️ Delay Notification</option>
                        </select>
                    </div>
                </div>
                
                <!-- Courier Details Preview -->
                <div class="preview-box mb-3" id="courierPreview" style="display: none;">
                    <strong><i class="fas fa-info-circle"></i> Courier Details:</strong>
                    <div class="mt-2">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Sender:</strong> <span id="previewSender">-</span></p>
                                <p><strong>Phone:</strong> <span id="previewSenderPhone">-</span></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Receiver:</strong> <span id="previewReceiver">-</span></p>
                                <p><strong>Phone:</strong> <span id="previewReceiverPhone">-</span></p>
                            </div>
                        </div>
                        <p><strong>Current Status:</strong> <span id="previewCurrentStatus" class="status-badge pending">Pending</span></p>
                    </div>
                </div>
                
                <!-- Message Preview -->
                <div class="preview-box mb-3">
                    <strong><i class="fas fa-eye"></i> Message Preview:</strong>
                    <div id="messagePreview" class="mt-2 p-2 bg-light rounded">
                        <p class="mb-1"><strong>To Receiver:</strong></p>
                        <div id="receiverPreview" class="p-2 mb-2 bg-white rounded">
                            Your message will appear here...
                        </div>
                        <p class="mb-1"><strong>To Sender:</strong></p>
                        <div id="senderPreview" class="p-2 bg-white rounded">
                            Your message will appear here...
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="deliveryMessage" class="form-label">
                        <i class="fas fa-comment-alt"></i> Custom Message (Optional)
                    </label>
                    <textarea id="deliveryMessage" class="form-control" rows="5" 
                            placeholder="You can customize the message or use the template..."
                            oninput="updateDeliveryPreview()"></textarea>
                    <small class="text-muted">Leave empty to use template</small>
                </div>
                
                <div class="form-group d-flex gap-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Send Delivery SMS
                    </button>
                    <button type="button" class="btn btn-info" onclick="loadDeliveryTemplates()">
                        <i class="fas fa-list"></i> Load Templates
                    </button>
                    <button type="reset" class="btn btn-danger" onclick="resetDeliveryForm()">
                        <i class="fas fa-times"></i> Clear
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Recent Delivery SMS -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-history"></i> Recent Delivery Notifications
                </h3>
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="loadDeliveryHistory()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Recipient</th>
                            <th>Tracking</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody id="deliveryHistory">
                        <tr>
                            <td colspan="6" class="text-center">
                                <div class="spinner"></div>
                                <p class="mt-2">Loading delivery history...</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
            <!-- Branch Status Section -->
    <!-- Dashboard.php ke existing code ke baad, branch-status section ko REPLACE karein yeh se: -->

    <!-- Branch Status Section -->
    <section class="content-section" id="branch-status">
        <?php
        // Database connection
        $host = "localhost";
        $username = "root";
        $password = "";
        $database = "courier_db";
        
        $conn = new mysqli($host, $username, $password, $database);
        
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        
        // Get user's branch if agent
        $user_branch_id = 0;
        if ($_SESSION['user_type'] == 'agent') {
            $sql = "SELECT branch_id FROM users WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $_SESSION['user_id']);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($row = $result->fetch_assoc()) {
                $user_branch_id = $row['branch_id'] ?? 0;
            }
            $stmt->close();
        }
        
        // Get report parameters
        $selected_branch = isset($_GET['branch_id']) ? intval($_GET['branch_id']) : $user_branch_id;
        $start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-7 days'));
        $end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
        $report_type = isset($_GET['report_type']) ? $_GET['report_type'] : 'daily';
        
        // Get all branches for dropdown
        $branches = [];
        $sql = "SELECT id, branch_code, branch_name, city FROM branches WHERE status = 'active' ORDER BY city, branch_name";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
            $branches[] = $row;
        }
        
        // Get branch statistics
        $stats = [
            'total_couriers' => 0,
            'delivered' => 0,
            'in_transit' => 0,
            'pending' => 0,
            'total_revenue' => 0,
            'collected_revenue' => 0,
            'branch_name' => 'All Branches',
            'branch_city' => ''
        ];
        
        // Get branch name if selected
        if ($selected_branch > 0) {
            $sql = "SELECT branch_name, city FROM branches WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $selected_branch);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($row = $result->fetch_assoc()) {
                $stats['branch_name'] = $row['branch_name'];
                $stats['branch_city'] = $row['city'];
            }
            $stmt->close();
        }
        
        // Get statistics from database
        $sql = "SELECT 
            COUNT(*) as total_couriers,
            SUM(CASE WHEN current_status = 'delivered' THEN 1 ELSE 0 END) as delivered,
            SUM(CASE WHEN current_status = 'in_transit' THEN 1 ELSE 0 END) as in_transit,
            SUM(CASE WHEN current_status = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(charges) as total_revenue,
            SUM(CASE WHEN payment_status = 'paid' THEN charges ELSE 0 END) as collected_revenue
        FROM couriers 
        WHERE 1=1";
        
        $params = [];
        $types = "";
        
        // Add branch filter
        if ($selected_branch > 0) {
            $sql .= " AND (from_branch_id = ? OR to_branch_id = ?)";
            $params[] = $selected_branch;
            $params[] = $selected_branch;
            $types .= "ii";
        }
        
        // Add date filter
        if ($start_date && $end_date) {
            $sql .= " AND DATE(created_at) BETWEEN ? AND ?";
            $params[] = $start_date;
            $params[] = $end_date;
            $types .= "ss";
        }
        
        $stmt = $conn->prepare($sql);
        if ($params) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $stats = array_merge($stats, $row);
        }
        $stmt->close();
        
        // Get daily revenue data for chart
        $daily_data = [];
        $sql = "SELECT 
            DATE(created_at) as date,
            COUNT(*) as shipments,
            SUM(charges) as revenue,
            SUM(CASE WHEN payment_status = 'paid' THEN charges ELSE 0 END) as collected
        FROM couriers 
        WHERE 1=1";
        
        if ($selected_branch > 0) {
            $sql .= " AND (from_branch_id = ? OR to_branch_id = ?)";
        }
        
        $sql .= " AND DATE(created_at) BETWEEN ? AND ?
                GROUP BY DATE(created_at)
                ORDER BY DATE(created_at)";
        
        $stmt = $conn->prepare($sql);
        if ($selected_branch > 0) {
            $stmt->bind_param("iiss", $selected_branch, $selected_branch, $start_date, $end_date);
        } else {
            $stmt->bind_param("ss", $start_date, $end_date);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $daily_data[] = $row;
        }
        $stmt->close();
        
        // Get status distribution for pie chart
        $status_data = [];
        $sql = "SELECT 
            current_status,
            COUNT(*) as count
        FROM couriers 
        WHERE 1=1";
        
        if ($selected_branch > 0) {
            $sql .= " AND (from_branch_id = ? OR to_branch_id = ?)";
        }
        
        $sql .= " AND DATE(created_at) BETWEEN ? AND ?
                GROUP BY current_status";
        
        $stmt = $conn->prepare($sql);
        if ($selected_branch > 0) {
            $stmt->bind_param("iiss", $selected_branch, $selected_branch, $start_date, $end_date);
        } else {
            $stmt->bind_param("ss", $start_date, $end_date);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $status_data[] = $row;
        }
        $stmt->close();
        
        // Get recent shipments
        $recent_shipments = [];
        $sql = "SELECT 
            c.tracking_number,
            c.sender_name,
            c.receiver_name,
            c.current_status,
            c.charges,
            c.created_at,
            b1.branch_name as from_branch,
            b2.branch_name as to_branch
        FROM couriers c
        LEFT JOIN branches b1 ON c.from_branch_id = b1.id
        LEFT JOIN branches b2 ON c.to_branch_id = b2.id
        WHERE 1=1";
        
        if ($selected_branch > 0) {
            $sql .= " AND (c.from_branch_id = ? OR c.to_branch_id = ?)";
        }
        
        $sql .= " AND DATE(c.created_at) BETWEEN ? AND ?
                ORDER BY c.created_at DESC
                LIMIT 10";
        
        $stmt = $conn->prepare($sql);
        if ($selected_branch > 0) {
            $stmt->bind_param("iiss", $selected_branch, $selected_branch, $start_date, $end_date);
        } else {
            $stmt->bind_param("ss", $start_date, $end_date);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $recent_shipments[] = $row;
        }
        $stmt->close();
        
        // Get today's activity
        $today = date('Y-m-d');
        $today_pickups = 0;
        $today_deliveries = 0;
        $today_revenue = 0;
        
        $sql = "SELECT 
            COUNT(*) as pickups,
            SUM(CASE WHEN current_status = 'delivered' THEN 1 ELSE 0 END) as deliveries,
            SUM(charges) as revenue
        FROM couriers 
        WHERE 1=1";
        
        if ($selected_branch > 0) {
            $sql .= " AND (from_branch_id = ? OR to_branch_id = ?)";
            $sql .= " AND DATE(created_at) = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iis", $selected_branch, $selected_branch, $today);
        } else {
            $sql .= " AND DATE(created_at) = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $today);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $today_pickups = $row['pickups'] ?? 0;
            $today_deliveries = $row['deliveries'] ?? 0;
            $today_revenue = $row['revenue'] ?? 0;
        }
        $stmt->close();
        ?>
        
        <!-- Header -->
        <div class="header">
            <div class="header-left">
                <h1><i class="fas fa-chart-bar"></i> Branch Performance Report</h1>
                <p><?php echo $stats['branch_name']; ?> • <?php echo $stats['branch_city']; ?> • <?php echo $start_date . ' to ' . $end_date; ?></p>
            </div>
            
            <div class="header-actions no-print">
                <button class="btn btn-primary" onclick="refreshReport()">
                    <i class="fas fa-sync"></i> Refresh
                </button>
                <button class="btn btn-success" onclick="window.print()">
                    <i class="fas fa-print"></i> Print Report
                </button>
                <button class="btn btn-warning" onclick="exportToExcel()">
                    <i class="fas fa-file-excel"></i> Export Excel
                </button>
            </div>
        </div>
        
        <!-- Filters -->
        <div class="filters-card no-print">
            <h3><i class="fas fa-filter"></i> Report Filters</h3>
            
            <form method="GET" action="">
                <input type="hidden" name="section" value="branch-status">
                <div class="filters-grid">
                    <div class="form-group">
                        <label><i class="fas fa-building"></i> Select Branch</label>
                        <select name="branch_id" class="form-control">
                            <option value="0">All Branches</option>
                            <?php foreach ($branches as $branch): ?>
                            <option value="<?php echo $branch['id']; ?>" 
                                <?php echo ($selected_branch == $branch['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($branch['branch_name'] . ' - ' . $branch['city']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-calendar-alt"></i> Report Type</label>
                        <select name="report_type" class="form-control">
                            <option value="daily" <?php echo ($report_type == 'daily') ? 'selected' : ''; ?>>Daily</option>
                            <option value="weekly" <?php echo ($report_type == 'weekly') ? 'selected' : ''; ?>>Weekly</option>
                            <option value="monthly" <?php echo ($report_type == 'monthly') ? 'selected' : ''; ?>>Monthly</option>
                            <option value="custom" <?php echo ($report_type == 'custom') ? 'selected' : ''; ?>>Custom Range</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-calendar"></i> Date Range</label>
                        <div class="date-range">
                            <input type="date" name="start_date" class="form-control" value="<?php echo $start_date; ?>">
                            <input type="date" name="end_date" class="form-control" value="<?php echo $end_date; ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">
                            <i class="fas fa-search"></i> Generate Report
                        </button>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card" style="border-left-color: #4361ee;">
                <h3><i class="fas fa-box"></i> Total Shipments</h3>
                <div class="value"><?php echo number_format($stats['total_couriers']); ?></div>
                <div class="trend up">
                    <i class="fas fa-arrow-up"></i>
                    All shipments in period
                </div>
            </div>
            
            <div class="stat-card" style="border-left-color: #4CAF50;">
                <h3><i class="fas fa-check-circle"></i> Delivered</h3>
                <div class="value"><?php echo number_format($stats['delivered']); ?></div>
                <div class="trend">
                    <?php 
                    $success_rate = $stats['total_couriers'] > 0 ? round(($stats['delivered'] / $stats['total_couriers']) * 100, 1) : 0;
                    echo $success_rate . '% Success Rate';
                    ?>
                </div>
            </div>
            
            <div class="stat-card" style="border-left-color: #2196F3;">
                <h3><i class="fas fa-truck"></i> In Transit</h3>
                <div class="value"><?php echo number_format($stats['in_transit']); ?></div>
                <div class="trend">
                    Active shipments
                </div>
            </div>
            
            <div class="stat-card" style="border-left-color: #FF9800;">
                <h3><i class="fas fa-clock"></i> Pending</h3>
                <div class="value"><?php echo number_format($stats['pending']); ?></div>
                <div class="trend">
                    Awaiting processing
                </div>
            </div>
            
            <div class="stat-card" style="border-left-color: #9C27B0;">
                <h3><i class="fas fa-money-bill-wave"></i> Total Revenue</h3>
                <div class="value">PKR <?php echo number_format($stats['total_revenue'], 2); ?></div>
                <div class="trend up">
                    <i class="fas fa-arrow-up"></i>
                    Gross revenue
                </div>
            </div>
            
            <div class="stat-card" style="border-left-color: #009688;">
                <h3><i class="fas fa-cash-register"></i> Collected Revenue</h3>
                <div class="value">PKR <?php echo number_format($stats['collected_revenue'], 2); ?></div>
                <div class="trend">
                    <?php 
                    $collection_rate = $stats['total_revenue'] > 0 ? round(($stats['collected_revenue'] / $stats['total_revenue']) * 100, 1) : 0;
                    echo $collection_rate . '% Collection Rate';
                    ?>
                </div>
            </div>
        </div>
        
        <!-- Today's Activity -->
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-calendar-day"></i> Today's Activity (<?php echo date('d M Y'); ?>)
                </h3>
            </div>
            <div class="card-body">
                <div class="row" id="todayActivity">
                    <div class="col-md-4 text-center mb-3">
                        <div class="display-4 text-primary" id="todayPickups"><?php echo number_format($today_pickups); ?></div>
                        <small class="text-muted">Pickups Today</small>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <div class="display-4 text-success" id="todayDeliveries"><?php echo number_format($today_deliveries); ?></div>
                        <small class="text-muted">Deliveries Today</small>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <div class="display-4 text-warning" id="todayRevenue">PKR <?php echo number_format($today_revenue, 2); ?></div>
                        <small class="text-muted">Revenue Today</small>
                    </div>
                </div>
            </div>
        </div>
        
       
        
        <!-- Recent Shipments -->
        <div class="table-card">
            <h3><i class="fas fa-list"></i> Recent Shipments</h3>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Tracking ID</th>
                            <th>Sender</th>
                            <th>Receiver</th>
                            <th>From → To</th>
                            <th>Status</th>
                            <th>Charges (PKR)</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($recent_shipments) > 0): ?>
                            <?php foreach ($recent_shipments as $shipment): ?>
                            <tr>
                                <td><strong><?php echo $shipment['tracking_number']; ?></strong></td>
                                <td><?php echo htmlspecialchars($shipment['sender_name']); ?></td>
                                <td><?php echo htmlspecialchars($shipment['receiver_name']); ?></td>
                                <td><?php echo htmlspecialchars($shipment['from_branch']) . ' → ' . htmlspecialchars($shipment['to_branch']); ?></td>
                                <td>
                                    <?php 
                                    $status_class = '';
                                    switch ($shipment['current_status']) {
                                        case 'delivered': $status_class = 'status-delivered'; break;
                                        case 'in_transit': $status_class = 'status-in-transit'; break;
                                        case 'pending': $status_class = 'status-pending'; break;
                                        default: $status_class = 'status-pending';
                                    }
                                    ?>
                                    <span class="status-badge <?php echo $status_class; ?>">
                                        <?php echo ucfirst($shipment['current_status']); ?>
                                    </span>
                                </td>
                                <td><strong><?php echo number_format($shipment['charges'], 2); ?></strong></td>
                                <td><?php echo date('d M Y', strtotime($shipment['created_at'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 30px; color: #999;">
                                    <i class="fas fa-box-open" style="font-size: 48px; margin-bottom: 10px; display: block;"></i>
                                    No shipments found for selected criteria
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="mt-4 text-center">
            <div class="btn-group" role="group">
                <button class="btn btn-primary" onclick="refreshReport()">
                    <i class="fas fa-sync-alt"></i> Refresh Report
                </button>
                <button class="btn btn-success" onclick="exportToExcel()">
                    <i class="fas fa-download"></i> Export Report
                </button>
                <button class="btn btn-warning" onclick="sendReport()">
                    <i class="fas fa-paper-plane"></i> Email Report
                </button>
                <button class="btn btn-info" onclick="showHelp()">
                    <i class="fas fa-question-circle"></i> Help
                </button>
            </div>
        </div>
    </section>

    <style>
        /* Branch Status Section */
#branch-status {
    padding: 20px;
    background-color: #f8f9fa;
    min-height: calc(100vh - 70px);
}

/* Header Styles */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding: 20px;
    background: linear-gradient(135deg, #4361ee 0%, #3a56d4 100%);
    border-radius: 12px;
    color: white;
    box-shadow: 0 4px 12px rgba(67, 97, 238, 0.15);
}

.header-left h1 {
    margin: 0;
    font-size: 28px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 12px;
}

.header-left p {
    margin: 8px 0 0;
    opacity: 0.9;
    font-size: 15px;
}

.header-actions {
    display: flex;
    gap: 12px;
}

/* Button Styles */
.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.btn-primary {
    background-color: #4361ee;
    color: white;
}

.btn-primary:hover {
    background-color: #3a56d4;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
}

.btn-success {
    background-color: #4CAF50;
    color: white;
}

.btn-success:hover {
    background-color: #3d8b40;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);
}

.btn-warning {
    background-color: #FF9800;
    color: white;
}

.btn-warning:hover {
    background-color: #e68900;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(255, 152, 0, 0.3);
}

.btn-info {
    background-color: #17a2b8;
    color: white;
}

.btn-info:hover {
    background-color: #138496;
    transform: translateY(-2px);
}

/* Filters Card */
.filters-card {
    background: white;
    border-radius: 12px;
    padding: 24px;
    margin-bottom: 30px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    border: 1px solid #eaeaea;
}

.filters-card h3 {
    margin: 0 0 20px;
    color: #333;
    font-size: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.filters-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.form-group {
    margin-bottom: 0;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #555;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.form-control {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 14px;
    transition: border-color 0.3s ease;
    background-color: white;
}

.form-control:focus {
    outline: none;
    border-color: #4361ee;
    box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
}

.date-range {
    display: flex;
    gap: 10px;
}

.date-range input {
    flex: 1;
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    border-radius: 12px;
    padding: 24px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    border-left: 4px solid;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    position: relative;
    overflow: hidden;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
}

.stat-card h3 {
    margin: 0 0 15px;
    font-size: 16px;
    color: #666;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
}

.stat-card .value {
    font-size: 36px;
    font-weight: 700;
    color: #333;
    margin-bottom: 10px;
    line-height: 1;
}

.stat-card .trend {
    font-size: 13px;
    color: #28a745;
    display: flex;
    align-items: center;
    gap: 5px;
}

.stat-card .trend.up {
    color: #28a745;
}

.stat-card .trend.down {
    color: #dc3545;
}

/* Card Styles */
.card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    margin-bottom: 30px;
    border: none;
}

.card-header {
    padding: 20px 24px;
    background-color: white;
    border-bottom: 1px solid #eaeaea;
    border-radius: 12px 12px 0 0;
}

.card-title {
    margin: 0;
    font-size: 20px;
    color: #333;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.card-body {
    padding: 24px;
}

.row {
    display: flex;
    flex-wrap: wrap;
    margin: 0 -12px;
}

.col-md-4 {
    flex: 0 0 33.333%;
    max-width: 33.333%;
    padding: 0 12px;
}

.text-center {
    text-align: center;
}

.mb-3 {
    margin-bottom: 1rem;
}

.mb-4 {
    margin-bottom: 1.5rem;
}

.mt-4 {
    margin-top: 1.5rem;
}

.display-4 {
    font-size: 3rem;
    font-weight: 700;
    line-height: 1.2;
}

.text-primary {
    color: #4361ee !important;
}

.text-success {
    color: #4CAF50 !important;
}

.text-warning {
    color: #FF9800 !important;
}

.text-muted {
    color: #6c757d !important;
    font-size: 14px;
}

/* Charts Grid */
.charts-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 30px;
    margin-bottom: 30px;
}

.chart-container {
    background: white;
    border-radius: 12px;
    padding: 24px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
}

.chart-container h3 {
    margin: 0 0 20px;
    font-size: 18px;
    color: #333;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

canvas {
    width: 100% !important;
    height: 300px !important;
}

/* Table Styles */
.table-card {
    background: white;
    border-radius: 12px;
    padding: 24px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    margin-bottom: 30px;
}

.table-card h3 {
    margin: 0 0 20px;
    font-size: 20px;
    color: #333;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}

thead {
    background-color: #f8f9fa;
    border-bottom: 2px solid #eaeaea;
}

thead th {
    padding: 16px 12px;
    text-align: left;
    font-weight: 600;
    color: #555;
    text-transform: uppercase;
    font-size: 13px;
    letter-spacing: 0.5px;
}

tbody tr {
    border-bottom: 1px solid #f0f0f0;
    transition: background-color 0.2s ease;
}

tbody tr:hover {
    background-color: #f8f9fa;
}

tbody td {
    padding: 16px 12px;
    color: #333;
}

tbody td strong {
    font-weight: 600;
}

/* Status Badges */
.status-badge {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-delivered {
    background-color: rgba(76, 175, 80, 0.1);
    color: #2e7d32;
    border: 1px solid rgba(76, 175, 80, 0.2);
}

.status-in-transit {
    background-color: rgba(33, 150, 243, 0.1);
    color: #1565c0;
    border: 1px solid rgba(33, 150, 243, 0.2);
}

.status-pending {
    background-color: rgba(255, 152, 0, 0.1);
    color: #ef6c00;
    border: 1px solid rgba(255, 152, 0, 0.2);
}

/* Button Group */
.btn-group {
    display: inline-flex;
    flex-wrap: wrap;
    gap: 12px;
    justify-content: center;
}

/* No Print Styles */
.no-print {
    /* These elements won't show when printing */
}

@media print {
    .no-print {
        display: none !important;
    }
    
    #branch-status {
        padding: 0;
        background: white;
    }
    
    .header {
        background: white !important;
        color: black !important;
        box-shadow: none !important;
    }
    
    .stat-card, .card, .chart-container, .table-card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
    }
}

/* Responsive Design */
@media (max-width: 1200px) {
    .charts-grid {
        grid-template-columns: 1fr;
    }
    
    .stats-grid {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    }
}

@media (max-width: 768px) {
    .header {
        flex-direction: column;
        gap: 20px;
        text-align: center;
    }
    
    .header-left h1 {
        font-size: 24px;
        justify-content: center;
    }
    
    .col-md-4 {
        flex: 0 0 100%;
        max-width: 100%;
    }
    
    .btn-group {
        flex-direction: column;
        align-items: center;
    }
    
    .btn {
        width: 100%;
        max-width: 300px;
    }
    
    .filters-grid {
        grid-template-columns: 1fr;
    }
    
    .date-range {
        flex-direction: column;
    }
    
    table {
        display: block;
        overflow-x: auto;
        white-space: nowrap;
    }
}

@media (max-width: 480px) {
    .header {
        padding: 15px;
    }
    
    .header-left h1 {
        font-size: 20px;
    }
    
    .stat-card {
        padding: 20px;
    }
    
    .stat-card .value {
        font-size: 28px;
    }
    
    .charts-grid {
        gap: 20px;
    }
    
    .chart-container {
        padding: 20px;
    }
}

/* Animation for refresh */
@keyframes refreshSpin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.refreshing i {
    animation: refreshSpin 1s linear infinite;
}

/* Loading state for charts */
.chart-loading {
    position: relative;
    min-height: 300px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.chart-loading::after {
    content: 'Loading chart...';
    color: #999;
    font-size: 14px;
}

/* Empty state styling */
.table-card .fa-box-open {
    color: #ddd;
}
    </style>


    <script>
        // Initialize charts when branch-status section is shown
        function initBranchReportCharts() {
            // Revenue Chart
            const revenueCtx = document.getElementById('revenueChart');
            if (revenueCtx) {
                const revenueChart = new Chart(revenueCtx.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: <?php echo json_encode(array_column($daily_data, 'date')); ?>,
                        datasets: [{
                            label: 'Daily Revenue (PKR)',
                            data: <?php echo json_encode(array_column($daily_data, 'revenue')); ?>,
                            borderColor: '#4361ee',
                            backgroundColor: 'rgba(67, 97, 238, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4
                        }, {
                            label: 'Collected Revenue (PKR)',
                            data: <?php echo json_encode(array_column($daily_data, 'collected')); ?>,
                            borderColor: '#4CAF50',
                            backgroundColor: 'rgba(76, 175, 80, 0.1)',
                            borderWidth: 2,
                            fill: false,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'top',
                            },
                            title: {
                                display: true,
                                text: 'Revenue Trends Over Time'
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return 'PKR ' + value.toLocaleString();
                                    }
                                }
                            }
                        }
                    }
                });
            }
            
            // Status Chart
            const statusCtx = document.getElementById('statusChart');
            if (statusCtx) {
                const statusChart = new Chart(statusCtx.getContext('2d'), {
                    type: 'pie',
                    data: {
                        labels: <?php echo json_encode(array_column($status_data, 'current_status')); ?>,
                        datasets: [{
                            data: <?php echo json_encode(array_column($status_data, 'count')); ?>,
                            backgroundColor: [
                                '#4361ee', // Primary
                                '#4CAF50', // Success
                                '#2196F3', // Info
                                '#FF9800', // Warning
                                '#F44336', // Danger
                                '#9C27B0'  // Purple
                            ],
                            borderWidth: 2,
                            borderColor: '#fff'
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'right',
                            },
                            title: {
                                display: true,
                                text: 'Shipment Status Distribution'
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const label = context.label || '';
                                        const value = context.raw || 0;
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const percentage = Math.round((value / total) * 100);
                                        return `${label}: ${value} (${percentage}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            }
        }
        
        // Export to Excel function
        function exportToExcel() {
            // Create CSV content
            let csv = 'Branch Performance Report\n';
            csv += document.querySelector('.header-left p').textContent + '\n\n';
            csv += 'Tracking ID,Sender,Receiver,From,To,Status,Charges,Date\n';
            
            <?php foreach ($recent_shipments as $shipment): ?>
            csv += `"<?php echo $shipment['tracking_number']; ?>","<?php echo $shipment['sender_name']; ?>","<?php echo $shipment['receiver_name']; ?>","<?php echo $shipment['from_branch']; ?>","<?php echo $shipment['to_branch']; ?>","<?php echo $shipment['current_status']; ?>","<?php echo $shipment['charges']; ?>","<?php echo date('d M Y', strtotime($shipment['created_at'])); ?>"\n`;
            <?php endforeach; ?>
            
            // Create and download file
            const blob = new Blob([csv], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'branch_report_<?php echo date('Y-m-d'); ?>.csv';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
            
            showNotification('Report exported successfully as CSV!', 'success');
        }
        
        // Refresh report function
        function refreshReport() {
            const form = document.querySelector('form[method="GET"]');
            form.submit();
        }
        
        // Send report via email
        function sendReport() {
            alert('Email report feature will be implemented soon!');
        }
        
        // Show help
        function showHelp() {
            alert('📊 Branch Report Help:\n\n1. Select branch and date range\n2. Click "Generate Report" to update\n3. Use "Export CSV" to download data\n4. Click "Print Report" for hard copy\n5. Charts show revenue and status distribution');
        }
        
        // Initialize charts when section is shown
        document.addEventListener('DOMContentLoaded', function() {
            // Check if we're on branch-status section
            const branchStatusSection = document.getElementById('branch-status');
            if (branchStatusSection && branchStatusSection.classList.contains('active')) {
                initBranchReportCharts();
            }
            
            // Auto-refresh report every 2 minutes if section is active
            setInterval(function() {
                if (document.getElementById('branch-status').classList.contains('active')) {
                    console.log('Auto-refreshing branch report...');
                    refreshReport();
                }
            }, 120000); // 2 minutes
        });
    </script>

    <style>
        /* Additional CSS for branch report */
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 25px;
            margin-bottom: 25px;
        }
        
        .chart-container {
            background: var(--card-bg);
            backdrop-filter: blur(15px);
            border-radius: 22px;
            padding: 25px;
            box-shadow: var(--shadow-light);
            border: 1px solid var(--border-color);
            transition: var(--transition-normal);
        }
        
        .chart-container:hover {
            box-shadow: var(--shadow-medium);
            transform: translateY(-5px);
        }
        
        .chart-container h3 {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-color);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary-color);
        }
        
        @media (max-width: 768px) {
            .charts-grid {
                grid-template-columns: 1fr;
            }
            
            .chart-container {
                padding: 20px;
            }
        }
        
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 15px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }
        
        .status-badge.delivered {
            background: linear-gradient(135deg, rgba(76, 175, 80, 0.2), rgba(76, 175, 80, 0.1));
            color: #2e7d32;
            border: 1px solid rgba(76, 175, 80, 0.3);
        }
        
        .status-badge.in-transit {
            background: linear-gradient(135deg, rgba(33, 150, 243, 0.2), rgba(33, 150, 243, 0.1));
            color: #1565c0;
            border: 1px solid rgba(33, 150, 243, 0.3);
        }
        
        .status-badge.pending {
            background: linear-gradient(135deg, rgba(255, 193, 7, 0.2), rgba(255, 193, 7, 0.1));
            color: #ff8f00;
            border: 1px solid rgba(255, 193, 7, 0.3);
        }
        
        .empty-state {
            padding: 40px 20px;
            text-align: center;
        }
        
        .empty-state i {
            opacity: 0.5;
        }
        
        .empty-state h5 {
            margin: 15px 0 10px;
            color: var(--text-color);
        }
        
        .empty-state p {
            color: var(--text-light);
            font-size: 14px;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Initialize Charts when section is shown
        function initBranchReportCharts() {
            // Revenue Chart
            const revenueCtx = document.getElementById('revenueChart');
            if (revenueCtx) {
                const revenueChart = new Chart(revenueCtx.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: <?php echo json_encode(array_column($daily_data, 'date')); ?>,
                        datasets: [{
                            label: 'Daily Revenue (PKR)',
                            data: <?php echo json_encode(array_column($daily_data, 'revenue')); ?>,
                            borderColor: '#4361ee',
                            backgroundColor: 'rgba(67, 97, 238, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4
                        }, {
                            label: 'Collected Revenue (PKR)',
                            data: <?php echo json_encode(array_column($daily_data, 'collected')); ?>,
                            borderColor: '#4CAF50',
                            backgroundColor: 'rgba(76, 175, 80, 0.1)',
                            borderWidth: 2,
                            fill: false,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'top',
                            },
                            title: {
                                display: true,
                                text: 'Revenue Trends Over Time'
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return 'PKR ' + value.toLocaleString();
                                    }
                                }
                            }
                        }
                    }
                });
            }
            
            // Status Chart
            const statusCtx = document.getElementById('statusChart');
            if (statusCtx) {
                const statusChart = new Chart(statusCtx.getContext('2d'), {
                    type: 'pie',
                    data: {
                        labels: <?php echo json_encode(array_column($status_data, 'current_status')); ?>,
                        datasets: [{
                            data: <?php echo json_encode(array_column($status_data, 'count')); ?>,
                            backgroundColor: [
                                '#4361ee', // Primary
                                '#4CAF50', // Success
                                '#2196F3', // Info
                                '#FF9800', // Warning
                                '#F44336', // Danger
                                '#9C27B0'  // Purple
                            ],
                            borderWidth: 2,
                            borderColor: '#fff'
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'right',
                            },
                            title: {
                                display: true,
                                text: 'Shipment Status Distribution'
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const label = context.label || '';
                                        const value = context.raw || 0;
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const percentage = Math.round((value / total) * 100);
                                        return `${label}: ${value} (${percentage}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            }
        }
        
        // Function to refresh the report
        function refreshReport() {
            const form = document.getElementById('reportFiltersForm');
            form.submit();
        }
        
        // Function to export report to CSV
        function exportToCSV() {
            const csv = [];
            
            // Add headers
            csv.push('Branch Performance Report');
            csv.push('Branch: ' + document.getElementById('branchName').textContent);
            csv.push('Period: ' + document.getElementById('reportPeriod').textContent);
            csv.push('');
            csv.push('Tracking ID,Sender,Receiver,From Branch,To Branch,Status,Charges (PKR),Date');
            
            // Add data rows
            <?php foreach ($recent_shipments as $shipment): ?>
            csv.push(`"<?php echo $shipment['tracking_number']; ?>","<?php echo $shipment['sender_name']; ?>","<?php echo $shipment['receiver_name']; ?>","<?php echo $shipment['from_branch']; ?>","<?php echo $shipment['to_branch']; ?>","<?php echo $shipment['current_status']; ?>","<?php echo $shipment['charges']; ?>","<?php echo date('d M Y', strtotime($shipment['created_at'])); ?>"`);
            <?php endforeach; ?>
            
            // Create and download CSV
            const csvContent = csv.join('\n');
            const blob = new Blob([csvContent], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'branch_report_<?php echo date('Y-m-d'); ?>.csv';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
            
            showNotification('Report exported as CSV successfully!', 'success');
        }
        
        // Function to export full report
        function exportReport() {
            // Create print-friendly version
            const printContent = document.querySelector('#branch-status').innerHTML;
            const newWindow = window.open('', '_blank');
            newWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Branch Performance Report</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 20px; }
                        h1 { color: #4361ee; }
                        .stat-card { border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 10px; }
                        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                        th { background: #4361ee; color: white; padding: 10px; }
                        td { padding: 10px; border-bottom: 1px solid #ddd; }
                    </style>
                </head>
                <body>
                    <h1>Branch Performance Report</h1>
                    <p>Generated on: ${new Date().toLocaleDateString()}</p>
                    ${printContent}
                </body>
                </html>
            `);
            newWindow.document.close();
            newWindow.print();
        }
        
        // Function to send report via email
        function sendReport() {
            alert('Email report feature will be implemented soon!');
            // Email functionality can be added here
        }
        
        // Function to show help
        function showHelp() {
            alert('📊 Branch Report Help:\n\n1. Select branch and date range\n2. Click "Generate Report" to update\n3. Use "Export CSV" to download data\n4. Click "Print Report" for hard copy\n5. Charts show revenue and status distribution');
        }
        
        // Function to view shipment details
        function viewShipment(trackingNumber) {
            // Implement shipment view modal
            alert('Viewing shipment: ' + trackingNumber);
            // You can implement a modal to show shipment details
        }
        
        // Initialize charts when branch-status section is shown
        document.addEventListener('DOMContentLoaded', function() {
            // Check if we're on branch-status section
            const branchStatusSection = document.getElementById('branch-status');
            if (branchStatusSection && branchStatusSection.classList.contains('active')) {
                initBranchReportCharts();
            }
            
            // Auto-refresh report every 2 minutes if section is active
            setInterval(function() {
                if (document.getElementById('branch-status').classList.contains('active')) {
                    console.log('Auto-refreshing branch report...');
                    refreshReport();
                }
            }, 120000); // 2 minutes
        });
    </script>

                <!-- Reports Section -->
<section class="content-section" id="reports">
    <h1 class="section-title mb-4">Download Reports</h1>
    
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-download"></i> Generate Report
            </h3>
        </div>
        <form id="reportForm">
            <div class="form-row">
                <div class="form-group">
                    <label for="reportType" class="form-label">Report Type *</label>
                    <select id="reportType" class="form-control" required>
                        <option value="">Select Report Type</option>
                        <option value="date-wise">📅 Date Wise Report</option>
                        <option value="city-wise">🏙️ City Wise Report</option>
                        <option value="status-wise">📊 Status Wise Report</option>
                        <option value="courier-type-wise">📦 Courier Type Report</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="reportFormat" class="form-label">Format *</label>
                    <select id="reportFormat" class="form-control" required>
                        <option value="csv">📄 CSV (Excel)</option>
                        <option value="xlsx">📊 Excel (XLSX)</option>
                        <option value="pdf">📘 PDF Document</option>
                    </select>
                </div>
            </div>
            
            <!-- Date Fields (for date-wise report) -->
            <div class="form-row" id="dateFields">
                <div class="form-group">
                    <label for="startDate" class="form-label">Start Date</label>
                    <input type="date" id="startDate" class="form-control" 
                           value="<?php echo date('Y-m-d', strtotime('-7 days')); ?>">
                </div>
                <div class="form-group">
                    <label for="endDate" class="form-label">End Date</label>
                    <input type="date" id="endDate" class="form-control" 
                           value="<?php echo date('Y-m-d'); ?>">
                </div>
            </div>
            
            <!-- City Field (for city-wise report) -->
            <div class="form-row" id="cityField" style="display: none;">
                <div class="form-group">
                    <label for="city" class="form-label">City</label>
                    <select id="city" class="form-control">
                        <option value="all">All Cities</option>
                        <?php
                        // Fetch cities from database
                        $cities_sql = "SELECT DISTINCT sender_city as city FROM couriers 
                                     WHERE sender_city IS NOT NULL AND sender_city != ''
                                     UNION 
                                     SELECT DISTINCT receiver_city as city FROM couriers 
                                     WHERE receiver_city IS NOT NULL AND receiver_city != ''
                                     ORDER BY city";
                        $cities_result = $conn->query($cities_sql);
                        
                        if ($cities_result->num_rows > 0) {
                            while($city = $cities_result->fetch_assoc()) {
                                echo '<option value="' . htmlspecialchars($city['city']) . '">' . 
                                     htmlspecialchars($city['city']) . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>
            </div>
            
            <!-- Courier Type Field -->
            <div class="form-row" id="courierTypeField" style="display: none;">
                <div class="form-group">
                    <label for="courierType" class="form-label">Courier Type</label>
                    <select id="courierType" class="form-control">
                        <option value="all">All Types</option>
                        <option value="document">Document</option>
                        <option value="parcel">Parcel</option>
                        <option value="express">Express</option>
                        <option value="fragile">Fragile</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-download"></i> Generate & Download Report
                </button>
                <button type="button" class="btn btn-info" onclick="loadReportsHistory()">
                    <i class="fas fa-sync-alt"></i> Refresh History
                </button>
            </div>
        </form>
    </div>
    
    <!-- Recent Reports Table -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-history"></i> Recent Reports
            </h3>
        </div>
        <div class="table-container">
            <table class="table" id="reportsTable">
                <thead>
                    <tr>
                        <th>Report Name</th>
                        <th>Type</th>
                        <th>Generated Date</th>
                        <th>Format</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="5" class="text-center">
                            <div class="spinner"></div>
                            <p class="mt-2">Loading reports history...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

                <!-- Settings Section -->
                <section class="content-section" id="settings">
                    <h1 class="section-title mb-4">Settings</h1>
                    
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-user"></i> Profile Settings
                            </h3>
                        </div>
                        <form id="profileForm">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="profileName" class="form-label">Full Name</label>
                                    <input type="text" id="profileName" class="form-control" value="John Doe" required>
                                </div>
                                <div class="form-group">
                                    <label for="profileEmail" class="form-label">Email</label>
                                    <input type="email" id="profileEmail" class="form-control" value="john.doe@example.com" required>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="profilePhone" class="form-label">Phone</label>
                                    <input type="tel" id="profilePhone" class="form-control" value="+1234567890" required>
                                </div>
                                <div class="form-group">
                                    <label for="profileBranch" class="form-label">Branch</label>
                                    <select id="profileBranch" class="form-control" required>
                                        <option value="new-york" selected>New York</option>
                                        <option value="los-angeles">Los Angeles</option>
                                        <option value="chicago">Chicago</option>
                                        <option value="houston">Houston</option>
                                        <option value="phoenix">Phoenix</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-key"></i> Change Password
                            </h3>
                        </div>
                        <form id="passwordForm">
                            <div class="form-group">
                                <label for="currentPassword" class="form-label">Current Password</label>
                                <input type="password" id="currentPassword" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="newPassword" class="form-label">New Password</label>
                                <input type="password" id="newPassword" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="confirmPassword" class="form-label">Confirm New Password</label>
                                <input type="password" id="confirmPassword" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-key"></i> Change Password
                                </button>
                            </div>
                        </form>
                    </div>
                </section>
            </main>

            <!-- Floating Action Button -->
            <button class="fab animate-float" id="fabButton">
                <i class="fas fa-plus"></i>
            </button>
        </div>

        <!-- Notification Container -->
        <div class="notification" id="notification">
            <i class="fas fa-check-circle"></i>
            <span id="notificationMessage">Operation completed successfully!</span>
        </div>

        <!-- Modal for View Courier -->
        <div class="modal" id="viewCourierModal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Courier Details</h3>
                    <button class="close-modal" id="closeViewModal">&times;</button>
                </div>
                <div class="modal-body" id="viewCourierContent">
                    <!-- Content loaded dynamically -->
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary" id="printCourier">
                        <i class="fas fa-print"></i> Print
                    </button>
                    <button class="btn btn-danger" id="closeViewModalBtn">Close</button>
                </div>
            </div>
        </div>







    <!-- Add this modal HTML before closing </body> tag -->

    <!-- Edit Courier Modal -->
    <div class="modal" id="editCourierModal">
        <div class="modal-content" style="max-width: 800px;">
            <div class="modal-header">
                <h3><i class="fas fa-edit"></i> Edit Courier</h3>
                <button class="close-modal" id="closeEditModal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="editCourierForm">
                    <input type="hidden" id="editCourierId">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-barcode"></i> Tracking Number</label>
                            <input type="text" id="editTrackingNumber" class="form-control" readonly style="background: #f8f9fa;">
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-calendar"></i> Created Date</label>
                            <input type="text" id="editCreatedDate" class="form-control" readonly style="background: #f8f9fa;">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-user"></i> Sender</label>
                            <input type="text" id="editSenderName" class="form-control" readonly style="background: #f8f9fa;">
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-user-check"></i> Receiver</label>
                            <input type="text" id="editReceiverName" class="form-control" readonly style="background: #f8f9fa;">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-map-marker-alt"></i> From City</label>
                            <input type="text" id="editFromCity" class="form-control" readonly style="background: #f8f9fa;">
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-map-marker"></i> To City</label>
                            <input type="text" id="editToCity" class="form-control" readonly style="background: #f8f9fa;">
                        </div>
                    </div>
                    
                    <h4 style="margin: 20px 0 15px 0; color: var(--primary-color); border-bottom: 2px solid var(--primary-color); padding-bottom: 10px;">
                        <i class="fas fa-cogs"></i> Update Information
                    </h4>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-truck"></i> Courier Status</label>
                            <select id="editCurrentStatus" class="form-control" required>
                                <option value="pending">📝 Pending</option>
                                <option value="collected">📦 Collected</option>
                                <option value="in_transit">🚚 In Transit</option>
                                <option value="at_branch">🏢 At Branch</option>
                                <option value="out_for_delivery">🚚 Out for Delivery</option>
                                <option value="delivered">✅ Delivered</option>
                                <option value="failed">❌ Failed</option>
                                <option value="returned">↩️ Returned</option>
                                <option value="cancelled">🚫 Cancelled</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-money-bill"></i> Payment Status</label>
                            <select id="editPaymentStatus" class="form-control" required>
                                <option value="unpaid">💳 Unpaid</option>
                                <option value="paid">💰 Paid</option>
                                <option value="partial">💲 Partial</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-calendar-check"></i> Estimated Delivery</label>
                            <input type="date" id="editEstimatedDelivery" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-money-bill-wave"></i> Charges (PKR)</label>
                            <input type="number" id="editCharges" class="form-control" step="0.01" min="0" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-weight"></i> Weight (kg)</label>
                            <input type="number" id="editWeight" class="form-control" step="0.01" min="0.1" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-box"></i> Package Type</label>
                            <select id="editPackageType" class="form-control" required>
                                <option value="document">📄 Document</option>
                                <option value="parcel">📦 Parcel</option>
                                <option value="express">⚡ Express</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-sticky-note"></i> Update Notes</label>
                        <textarea id="editNotes" class="form-control" rows="3" 
                                placeholder="Enter any update notes or remarks..."></textarea>
                        <small class="text-muted">This will be added to status history</small>
                    </div>
                    
                    <div class="modal-footer justify-center">
                        <button type="button" class="btn btn-secondary" id="cancelEditBtn" style="min-width: 120px;">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-primary" id="saveEditBtn" style="min-width: 120px;">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>



        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            // DOM Elements
            const dashboardContainer = document.getElementById('dashboardContainer');
            const sidebar = document.querySelector('.sidebar');
            const menuToggle = document.getElementById('menuToggle');
            const sidebarLinks = document.querySelectorAll('.sidebar-link');
            const contentSections = document.querySelectorAll('.content-section');
            const logoutBtn = document.getElementById('logoutBtn');
            const notification = document.getElementById('notification');
            const notificationMessage = document.getElementById('notificationMessage');
            const fabButton = document.getElementById('fabButton');
            const viewCourierModal = document.getElementById('viewCourierModal');
            const closeViewModal = document.getElementById('closeViewModal');
            const closeViewModalBtn = document.getElementById('closeViewModalBtn');
            const viewCourierContent = document.getElementById('viewCourierContent');
            const printCourier = document.getElementById('printCourier');
            const currentSectionTitle = document.getElementById('currentSectionTitle');
            const viewAllBtn = document.getElementById('viewAllBtn');
            const searchBtn = document.getElementById('searchBtn');
            const searchCourier = document.getElementById('searchCourier');
            const notificationBell = document.getElementById('notificationBell');
            const themeToggle = document.getElementById('themeToggle');
            const themeToggleIcon = themeToggle.querySelector('i');

            // Section Titles Mapping
            const sectionTitles = {
                'dashboard': 'Dashboard',
                'new-courier': 'New Courier',
                'courier-list': 'All Couriers',
                'send-sms': 'Send SMS',
                'delivery-sms': 'Delivery SMS',
                'branch-status': 'Branch Status',
                'reports': 'Reports',
                'settings': 'Settings'
            };

            // Check for saved theme preference
            let isDarkTheme = localStorage.getItem('theme') === 'dark';

            // Apply theme on load
            function applyTheme() {
                if (isDarkTheme) {
                    document.body.classList.add('theme-dark');
                    themeToggleIcon.className = 'fas fa-sun';
                    themeToggle.title = 'Switch to Light Theme';
                    showNotification('Dark theme activated', 'info');
                } else {
                    document.body.classList.remove('theme-dark');
                    themeToggleIcon.className = 'fas fa-moon';
                    themeToggle.title = 'Switch to Dark Theme';
                    showNotification('Light theme activated', 'info');
                }
            }

            // Toggle theme function
            function toggleTheme() {
                isDarkTheme = !isDarkTheme;
                localStorage.setItem('theme', isDarkTheme ? 'dark' : 'light');
                applyTheme();
            }

            // Event Listeners
            menuToggle.addEventListener('click', toggleSidebar);
            logoutBtn.addEventListener('click', handleLogout);
            fabButton.addEventListener('click', () => showSection('new-courier'));
            closeViewModal.addEventListener('click', closeModal);
            closeViewModalBtn.addEventListener('click', closeModal);
            printCourier.addEventListener('click', printCourierDetails);
            viewAllBtn.addEventListener('click', () => showSection('courier-list'));
            searchBtn.addEventListener('click', searchCouriers);
            notificationBell.addEventListener('click', showNotifications);
            themeToggle.addEventListener('click', toggleTheme);

            // Search on Enter key
            searchCourier.addEventListener('keyup', function(e) {
                if (e.key === 'Enter') {
                    searchCouriers();
                }
            });

            // Sidebar navigation
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const sectionId = this.getAttribute('data-section');
                    if (sectionId) {
                        showSection(sectionId);
                    }
                });
            });

            // Form submissions
            document.getElementById('newCourierForm').addEventListener('submit', handleNewCourier);
            document.getElementById('sendSmsForm').addEventListener('submit', handleSendSms);
            document.getElementById('deliverySmsForm').addEventListener('submit', handleDeliverySms);
            document.getElementById('reportForm').addEventListener('submit', handleReport);
            document.getElementById('profileForm').addEventListener('submit', handleProfileUpdate);
            document.getElementById('passwordForm').addEventListener('submit', handlePasswordChange);

            // Use template buttons
            document.querySelectorAll('.use-template').forEach(button => {
                button.addEventListener('click', function() {
                    const templateText = this.closest('tr').querySelector('td:nth-child(2)').textContent;
                    document.getElementById('smsMessage').value = templateText;
                    showNotification('Template applied successfully!', 'success');
                });
            });

            // View courier buttons
            document.querySelectorAll('.action-btn.view').forEach(button => {
                button.addEventListener('click', function() {
                    const trackingId = this.closest('tr').querySelector('td:nth-child(1)').textContent;
                    viewCourierDetails(trackingId);
                });
            });

            // Functions
            function toggleSidebar() {
                sidebar.classList.toggle('collapsed');
            }

            // YEH FUNCTION MILNE KE BAAD (line 1330 ke aas-paas)
    function showSection(sectionId) {
        console.log('Showing section:', sectionId);
        
        // 1. Hide ALL content sections
        contentSections.forEach(section => {
            section.classList.remove('active');
            section.style.display = 'none';
        });
        
        // 2. Remove active class from ALL sidebar links
        sidebarLinks.forEach(link => {
            link.classList.remove('active');
        });
        
        // 3. Show selected section
        const currentSection = document.getElementById(sectionId);
        if (currentSection) {
            currentSection.style.display = 'block';
            setTimeout(() => {
                currentSection.classList.add('active');
            }, 10);
            
            // 4. Highlight active sidebar link
            sidebarLinks.forEach(link => {
                if (link.getAttribute('data-section') === sectionId) {
                    link.classList.add('active');
                }
            });
            
            // 5. Update header title
            if (sectionTitles[sectionId]) {
                currentSectionTitle.textContent = sectionTitles[sectionId];
            }
            
            // 6. Load specific section data
            if (sectionId === 'dashboard') {
                loadDashboardCharts();
            } else if (sectionId === 'branch-status') {
                loadBranchCharts();
            } else if (sectionId === 'send-sms') {
                loadSmsStats(); // Load SMS stats when SMS section is shown
            }
        }
        
        // 7. Close sidebar on mobile
        if (window.innerWidth <= 992) {
            sidebar.classList.add('collapsed');
        }
        
        // 8. Scroll to top
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

            function loadSectionData(sectionId) {
                switch(sectionId) {
            case 'send-sms':
                loadSmsTemplates();
                break;
            case 'delivery-sms':
                loadDeliverySmsData();
                break;
            case 'branch-status':
                loadBranchStats();
                break;
        }
            }

            function loadDashboardCharts() {
                const ctx = document.getElementById('performanceChart');
                if (!ctx) return;

                new Chart(ctx.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                        datasets: [{
                            label: 'Shipments',
                            data: [65, 78, 90, 105, 120, 142],
                            borderColor: '#4361ee',
                            backgroundColor: 'rgba(67, 97, 238, 0.1)',
                            fill: true,
                            tension: 0.4
                        }, {
                            label: 'Deliveries',
                            data: [45, 55, 70, 85, 95, 98],
                            borderColor: '#4cc9f0',
                            backgroundColor: 'rgba(76, 201, 240, 0.1)',
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                            }
                        }
                    }
                });
            }

            function loadBranchCharts() {
                const ctx = document.getElementById('branchPerformanceChart');
                if (!ctx) return;

                new Chart(ctx.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: ['NY', 'LA', 'CH', 'HO', 'PH'],
                        datasets: [{
                            label: 'Shipments',
                            data: [142, 98, 76, 54, 32],
                            backgroundColor: '#4361ee'
                        }, {
                            label: 'Delivered',
                            data: [98, 75, 60, 42, 25],
                            backgroundColor: '#4cc9f0'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                            }
                        }
                    }
                });
            }

            function loadCourierList() {
                // Simulate loading data
                setTimeout(() => {
                    showNotification('Courier list loaded successfully!', 'success');
                }, 500);
            }

            async function viewCourierDetails(trackingId) {
                try {
                    // Simulate API call
                    showNotification(`Loading details for ${trackingId}...`, 'info');
                    
                    setTimeout(() => {
                        viewCourierContent.innerHTML = `
                            <div class="courier-details">
                                <div class="detail-group mb-4">
                                    <h4>Tracking Information</h4>
                                    <div class="detail-row">
                                        <span class="detail-label">Tracking ID:</span>
                                        <span class="detail-value">${trackingId}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Status:</span>
                                        <span class="status-badge delivered">Delivered</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Created:</span>
                                        <span class="detail-value">2023-05-15 10:30 AM</span>
                                    </div>
                                </div>
                                
                                <div class="detail-group mb-4">
                                    <h4>Sender Information</h4>
                                    <div class="detail-row">
                                        <span class="detail-label">Name:</span>
                                        <span class="detail-value">John Smith</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Phone:</span>
                                        <span class="detail-value">+1 234 567 8901</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Address:</span>
                                        <span class="detail-value">123 Main St, New York, NY</span>
                                    </div>
                                </div>
                                
                                <div class="detail-group mb-4">
                                    <h4>Receiver Information</h4>
                                    <div class="detail-row">
                                        <span class="detail-label">Name:</span>
                                        <span class="detail-value">Sarah Johnson</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Phone:</span>
                                        <span class="detail-value">+1 987 654 3210</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Address:</span>
                                        <span class="detail-value">456 Oak Ave, Los Angeles, CA</span>
                                    </div>
                                </div>
                                
                                <div class="detail-group">
                                    <h4>Package Details</h4>
                                    <div class="detail-row">
                                        <span class="detail-label">Type:</span>
                                        <span class="detail-value">Parcel</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Weight:</span>
                                        <span class="detail-value">2.5 kg</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Charges:</span>
                                        <span class="detail-value">$25.00</span>
                                    </div>
                                </div>
                            </div>
                        `;
                        
                        viewCourierModal.classList.add('active');
                        showNotification('Courier details loaded!', 'success');
                    }, 1000);
                    
                } catch (error) {
                    console.error('Error loading courier details:', error);
                    showNotification('Error loading courier details', 'error');
                }
            }

            // Search couriers function - real-time search
    function searchCouriers() {
        const searchTerm = document.getElementById('searchCourier').value.toLowerCase();
        const rows = document.querySelectorAll('#courierListTable tr');
        let foundCount = 0;
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                row.style.display = '';
                foundCount++;
            } else {
                row.style.display = 'none';
            }
        });
        
        // Notification show karo kitne couriers mile
        if (searchTerm.length > 0) {
            showNotification(`Found ${foundCount} couriers matching "${searchTerm}"`, 'info');
        }
    }

    // Search on input change (real-time filtering)
    document.getElementById('searchCourier').addEventListener('input', searchCouriers);
    document.getElementById('searchBtn').addEventListener('click', searchCouriers);

            function showNotifications() {
                showNotification('You have 3 new notifications', 'info');
            }

            function handleNewCourier(e) {
        e.preventDefault();
        
        // Form data collect karo
        const formData = {
            senderName: document.getElementById('senderName').value,
            senderPhone: document.getElementById('senderPhone').value,
            senderAddress: document.getElementById('senderAddress').value,
            senderCity: document.getElementById('senderCity').value,
            receiverName: document.getElementById('receiverName').value,
            receiverPhone: document.getElementById('receiverPhone').value,
            receiverAddress: document.getElementById('receiverAddress').value,
            receiverCity: document.getElementById('receiverCity').value,
            courierType: document.getElementById('courierType').value,
            weight: document.getElementById('weight').value,
            deliveryDate: document.getElementById('deliveryDate').value
        };
        
        // Validation
        if (!formData.senderName || !formData.senderPhone || !formData.receiverName) {
            showNotification('Please fill all required fields', 'error');
            return;
        }
        
        showNotification('Creating courier...', 'info');
        
        // AJAX request bhejo
        fetch('create_courier.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Courier created successfully! Tracking: ' + data.tracking_number, 'success');
                e.target.reset();
                
                // Stats update karo
                updateStats(1, 0, 0, 0);
                
                // Recent shipments refresh karo (agar zaroori ho)
                setTimeout(() => {
                    location.reload(); // Simple refresh
                }, 2000);
            } else {
                showNotification('Error: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Network error occurred', 'error');
        });
    }

            function handleSendSms(e) {
                e.preventDefault();
                
                showNotification('Sending SMS...', 'info');
                
                setTimeout(() => {
                    showNotification('SMS sent successfully!', 'success');
                    e.target.reset();
                }, 1500);
            }

            function handleDeliverySms(e) {
                e.preventDefault();
                
                showNotification('Sending delivery notification...', 'info');
                
                setTimeout(() => {
                    showNotification('Delivery SMS sent successfully!', 'success');
                    e.target.reset();
                }, 1500);
            }

            function handleReport(e) {
                e.preventDefault();
                
                showNotification('Generating report...', 'info');
                
                setTimeout(() => {
                    showNotification('Report downloaded successfully!', 'success');
                    e.target.reset();
                }, 2000);
            }

            function handleProfileUpdate(e) {
                e.preventDefault();
                
                showNotification('Updating profile...', 'info');
                
                setTimeout(() => {
                    showNotification('Profile updated successfully!', 'success');
                    
                    // Update UI
                    const name = document.getElementById('profileName').value;
                    const branch = document.getElementById('profileBranch').value;
                    
                    document.getElementById('userName').textContent = name;
                    document.getElementById('userBranch').textContent = branch + ' Branch';
                    document.getElementById('userAvatar').textContent = name.charAt(0);
                }, 1500);
            }

            function handlePasswordChange(e) {
                e.preventDefault();
                
                const newPass = document.getElementById('newPassword').value;
                const confirmPass = document.getElementById('confirmPassword').value;
                
                if (newPass !== confirmPass) {
                    showNotification('Passwords do not match!', 'error');
                    return;
                }
                
                showNotification('Changing password...', 'info');
                
                setTimeout(() => {
                    showNotification('Password changed successfully!', 'success');
                    e.target.reset();
                }, 1500);
            }

            function handleLogout() {
                showNotification('Logging out...', 'info');
                
                setTimeout(() => {
                    showNotification('Logged out successfully!', 'success');
                    // In real app, redirect to login page
                    // window.location.href = 'login.html';
                }, 1500);
            }

            // Stats update function
    function updateStats(totalChange, deliveredChange, transitChange, pendingChange) {
        // Get current values
        let totalElem = document.getElementById('totalShipments');
        let deliveredElem = document.getElementById('deliveredCount');
        let transitElem = document.getElementById('inTransitCount');
        let pendingElem = document.getElementById('pendingCount');
        
        // Convert to numbers and update
        if (totalElem) {
            let current = parseInt(totalElem.textContent) || 0;
            totalElem.textContent = current + totalChange;
        }
        
        if (deliveredElem) {
            let current = parseInt(deliveredElem.textContent) || 0;
            deliveredElem.textContent = current + deliveredChange;
        }
        
        if (transitElem) {
            let current = parseInt(transitElem.textContent) || 0;
            transitElem.textContent = current + transitChange;
        }
        
        if (pendingElem) {
            let current = parseInt(pendingElem.textContent) || 0;
            pendingElem.textContent = current + pendingChange;
        }
    }

    // Refresh stats periodically
    function refreshDashboardStats() {
        fetch('get_dashboard_stats.php?branch_id=<?php echo $user_branch_id; ?>')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('totalShipments').textContent = data.total;
                    document.getElementById('deliveredCount').textContent = data.delivered;
                    document.getElementById('inTransitCount').textContent = data.in_transit;
                    document.getElementById('pendingCount').textContent = data.pending;
                }
            })
            .catch(error => console.error('Error:', error));
    }

    // ✅ Auto-refresh SMS stats every 30 seconds
    function startSmsAutoRefresh() {
        setInterval(() => {
            // Only refresh if we're on the SMS page
            if (document.getElementById('send-sms').classList.contains('active')) {
                loadSmsStats();
            }
        }, 30000); // 30 seconds
    }

    // Start auto-refresh when page loads
    document.addEventListener('DOMContentLoaded', function() {
        // Start auto-refresh
        startSmsAutoRefresh();
        
        // Initialize character counter
        updateCharCounter();
        
        // Load SMS stats if on SMS page
        if (document.getElementById('send-sms').classList.contains('active')) {
            setTimeout(() => loadSmsStats(), 500);
        }
    });

            function showNotification(message, type = 'success') {
                notificationMessage.textContent = message;
                notification.className = `notification ${type} show`;
                
                // Set appropriate icon
                const icon = notification.querySelector('i');
                switch(type) {
                    case 'success':
                        icon.className = 'fas fa-check-circle';
                        break;
                    case 'error':
                        icon.className = 'fas fa-exclamation-circle';
                        break;
                    case 'info':
                        icon.className = 'fas fa-info-circle';
                        break;
                    case 'warning':
                        icon.className = 'fas fa-exclamation-triangle';
                        break;
                }
                
                setTimeout(() => {
                    notification.classList.remove('show');
                }, 3000);
            }

            function closeModal() {
                viewCourierModal.classList.remove('active');
            }

            function printCourierDetails() {
                const printContent = viewCourierContent.innerHTML;
                const originalContent = document.body.innerHTML;
                
                document.body.innerHTML = `
                    <!DOCTYPE html>
                    <html>
                    <head>
                        <title>Courier Details</title>
                        <style>
                            body { font-family: Arial, sans-serif; padding: 20px; }
                            .courier-details { max-width: 800px; margin: 0 auto; }
                            .detail-group { margin-bottom: 20px; border: 1px solid #ddd; padding: 15px; border-radius: 5px; }
                            .detail-group h4 { margin-top: 0; color: #333; border-bottom: 2px solid #007bff; padding-bottom: 5px; }
                            .detail-row { display: flex; margin-bottom: 8px; }
                            .detail-label { font-weight: bold; min-width: 150px; }
                            .detail-value { color: #666; }
                            .status-badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
                            .status-badge.delivered { background: #d4edda; color: #155724; }
                            @media print {
                                @page { margin: 0; }
                                body { margin: 1.6cm; }
                            }
                        </style>
                    </head>
                    <body>
                        ${printContent}
                        <script>
                            window.onload = function() {
                                window.print();
                                setTimeout(function() {
                                    window.close();
                                }, 100);
                            }
                        <\/script>
                    </body>
                    </html>
                `;
                
                window.print();
                document.body.innerHTML = originalContent;
                location.reload();
            }

            // Initialize charts on load
            document.addEventListener('DOMContentLoaded', function() {
                // Apply saved theme
                applyTheme();
                
                // Load charts
                loadDashboardCharts();
                loadBranchCharts();
                
                // Initialize mini calendar
                initializeMiniCalendar();
            });

            function initializeMiniCalendar() {
                const calendar = document.getElementById('miniCalendar');
                if (!calendar) return;
                
                const today = new Date();
                const days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                
                let html = '<div class="calendar-grid">';
                
                // Add day headers
                days.forEach(day => {
                    html += `<div class="calendar-day" style="color: var(--text-light);">${day}</div>`;
                });
                
                // Add days (simplified)
                for (let i = 1; i <= 31; i++) {
                    const isToday = i === today.getDate();
                    html += `<div class="calendar-day ${isToday ? 'active' : ''}">${i}</div>`;
                }
                
                html += '</div>';
                calendar.innerHTML = html;
            }

            // Responsive handling
            window.addEventListener('resize', () => {
                if (window.innerWidth > 992) {
                    sidebar.classList.remove('collapsed');
                }
            });

            // Initialize search functionality
            const searchInput = document.querySelector('.search-input');
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    if (this.value.length > 2) {
                        searchCouriers();
                    }
                });
            }

    // In index.php, replace the existing logoutBtn event listener
    logoutBtn.addEventListener('click', function(e) {
        e.preventDefault();
        showLogoutConfirmation();
    });

    // Logout confirmation function
    function showLogoutConfirmation() {
        // Create modal HTML
        const modalHtml = `
            <div class="modal active" id="logoutModal">
                <div class="modal-content" style="max-width: 500px;">
                    <div class="modal-header">
                        <h3>Confirm Logout</h3>
                        <button class="close-modal" id="closeLogoutModal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="text-center p-4">
                            <i class="fas fa-sign-out-alt" style="font-size: 48px; color: #4361ee; margin-bottom: 20px;"></i>
                            <h4 style="margin-bottom: 15px;">Are you sure you want to logout?</h4>
                            <p style="color: var(--text-light); margin-bottom: 25px;">You will be redirected to the login page.</p>
                        </div>
                    </div>
                    <div class="modal-footer justify-center">
                        <button class="btn btn-danger" id="cancelLogout" style="min-width: 120px;">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                        <button class="btn btn-primary" id="confirmLogout" style="min-width: 120px;">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </div>
                </div>
            </div>
        `;
        
        // Add modal to DOM
        const modalContainer = document.createElement('div');
        modalContainer.innerHTML = modalHtml;
        document.body.appendChild(modalContainer);
        
        // Get modal elements
        const logoutModal = document.getElementById('logoutModal');
        const closeLogoutModal = document.getElementById('closeLogoutModal');
        const cancelLogout = document.getElementById('cancelLogout');
        const confirmLogout = document.getElementById('confirmLogout');
        
        // Event listeners
        function closeModal() {
            logoutModal.classList.remove('active');
            setTimeout(() => {
                document.body.removeChild(modalContainer);
            }, 300);
        }
        
        closeLogoutModal.addEventListener('click', closeModal);
        cancelLogout.addEventListener('click', closeModal);
        
        // Logout confirmation
        confirmLogout.addEventListener('click', function() {
            showNotification('Logging out...', 'info');
            closeModal();
            
            // Redirect after 2 seconds delay
            setTimeout(() => {
                // Call actual logout
                performLogout();
            }, 2000);
        });
        
        // Close modal with ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && logoutModal.classList.contains('active')) {
                closeModal();
            }
        });
    }

    // Actual logout function
    function performLogout() {
        // You can make AJAX call here for server-side logout
        fetch('logout.php', {
            method: 'GET'
        })
        .then(response => {
            if (response.ok) {
                showNotification('Logged out successfully!', 'success');
                // Redirect to login page
                setTimeout(() => {
                    window.location.href = '../login.php';
                }, 1000);
            } else {
                showNotification('Error logging out', 'error');
            }
        })
        .catch(error => {
            console.error('Logout error:', error);
            showNotification('Error logging out', 'error');
        });
    }

    // Add option to close notification with ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const notifications = document.querySelectorAll('.notification.show');
            notifications.forEach(notification => {
                notification.classList.remove('show');
            });
        }
    });

    // Edit courier function
    function editCourier(courierId) {
        showNotification('Edit feature coming soon!', 'info');
        // Future mein implement kar sakte hain
    }

    // Print courier details
    function printCourierDetails(trackingId) {
        // Print functionality
        window.open('print_courier.php?tracking=' + trackingId, '_blank');
    }

    // View courier details from database
    async function viewCourierDetails(trackingId) {
        try {
            showNotification('Loading details for ' + trackingId + '...', 'info');
            
            const response = await fetch('get_courier_details.php?tracking=' + trackingId);
            const data = await response.json();
            
            if (data.success) {
                const courier = data.data;
                
                viewCourierContent.innerHTML = `
                    <div class="courier-details">
                        <div class="detail-group mb-4">
                            <h4>Tracking Information</h4>
                            <div class="detail-row">
                                <span class="detail-label">Tracking ID:</span>
                                <span class="detail-value">${courier.tracking_number}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Status:</span>
                                <span class="status-badge ${courier.current_status}">${courier.current_status}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Created:</span>
                                <span class="detail-value">${courier.created_at}</span>
                            </div>
                        </div>
                        
                        <div class="detail-group mb-4">
                            <h4>Sender Information</h4>
                            <div class="detail-row">
                                <span class="detail-label">Name:</span>
                                <span class="detail-value">${courier.sender_name}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Phone:</span>
                                <span class="detail-value">${courier.sender_phone}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Address:</span>
                                <span class="detail-value">${courier.sender_address}</span>
                            </div>
                        </div>
                        
                        <div class="detail-group mb-4">
                            <h4>Receiver Information</h4>
                            <div class="detail-row">
                                <span class="detail-label">Name:</span>
                                <span class="detail-value">${courier.receiver_name}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Phone:</span>
                                <span class="detail-value">${courier.receiver_phone}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Address:</span>
                                <span class="detail-value">${courier.receiver_address}</span>
                            </div>
                        </div>
                        
                        <div class="detail-group">
                            <h4>Package Details</h4>
                            <div class="detail-row">
                                <span class="detail-label">Type:</span>
                                <span class="detail-value">${courier.package_type}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Weight:</span>
                                <span class="detail-value">${courier.weight} kg</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Charges:</span>
                                <span class="detail-value">PKR ${courier.charges}</span>
                            </div>
                        </div>
                    </div>
                `;
                
                viewCourierModal.classList.add('active');
                showNotification('Courier details loaded!', 'success');
            } else {
                showNotification(data.message, 'error');
            }
            
        } catch (error) {
            console.error('Error loading courier details:', error);
            showNotification('Error loading courier details', 'error');
        }
    }




    // DELETE COURIER FUNCTION - Roman English ma
    function deleteCourier(courierId, trackingNumber) {
        // Confirmation popup show karo
        const isConfirmed = confirm(
            `Kya aap pakka delete karna chahte hain?\n\n` +
            `Courier: #${trackingNumber}\n` +
            `Ye action undo nahi ho sakta!`
        );
        
        // Agar user ne confirm kiya
        if (isConfirmed) {
            // Show loading
            const deleteButton = event.target;
            deleteButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            deleteButton.disabled = true;
            
            // AJAX request bhejo
            fetch('delete_courier.php?id=' + courierId)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Row remove karo
                        const row = deleteButton.closest('tr');
                        row.style.transition = 'all 0.5s ease';
                        row.style.opacity = '0';
                        row.style.height = '0';
                        row.style.padding = '0';
                        row.style.margin = '0';
                        
                        // 0.5 second wait karo animation ke liye
                        setTimeout(() => {
                            row.remove();
                            
                            // Success message show karo
                            showNotification(
                                `Courier #${trackingNumber} successfully deleted!`,
                                'success'
                            );
                            
                            // Stats update karo
                            updateStats(-1, 0, 0, 0);
                            
                            // Check karo agar table empty ho gaya
                            checkEmptyTable();
                        }, 500);
                        
                    } else {
                        // Error message show karo
                        deleteButton.innerHTML = '<i class="fas fa-trash"></i>';
                        deleteButton.disabled = false;
                        showNotification(data.message, 'error');
                    }
                })
                .catch(error => {
                    // Network error handle karo
                    console.error('Error:', error);
                    deleteButton.innerHTML = '<i class="fas fa-trash"></i>';
                    deleteButton.disabled = false;
                    showNotification('Network error, please try again', 'error');
                });
        }
    }

    // NOTIFICATION FUNCTION - Roman English ma
    function showNotification(message, type = 'success') {
        // Notification container dekho agar nahi hai to banao
        let notificationContainer = document.getElementById('notificationContainer');
        if (!notificationContainer) {
            notificationContainer = document.createElement('div');
            notificationContainer.id = 'notificationContainer';
            notificationContainer.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 9999;
                max-width: 400px;
            `;
            document.body.appendChild(notificationContainer);
        }
        
        // Notification element banao
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.style.cssText = `
            background: ${type === 'success' ? '#4CAF50' : '#f44336'};
            color: white;
            padding: 15px 20px;
            margin-bottom: 10px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideInRight 0.3s ease;
        `;
        
        // Icon set karo type ke hisab se
        const icon = type === 'success' ? 
            '<i class="fas fa-check-circle"></i>' : 
            '<i class="fas fa-exclamation-circle"></i>';
        
        notification.innerHTML = `
            ${icon}
            <span>${message}</span>
            <button onclick="this.parentElement.remove()" 
                    style="margin-left: auto; background: none; border: none; color: white; cursor: pointer;">
                <i class="fas fa-times"></i>
            </button>
        `;
        
        // Container ma add karo
        notificationContainer.appendChild(notification);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentElement) {
                notification.style.animation = 'slideOutRight 0.3s ease';
                setTimeout(() => notification.remove(), 300);
            }
        }, 5000);
        
        // CSS animation add karo agar nahi hai
        if (!document.getElementById('notificationAnimations')) {
            const style = document.createElement('style');
            style.id = 'notificationAnimations';
            style.textContent = `
                @keyframes slideInRight {
                    from {
                        transform: translateX(100%);
                        opacity: 0;
                    }
                    to {
                        transform: translateX(0);
                        opacity: 1;
                    }
                }
                @keyframes slideOutRight {
                    from {
                        transform: translateX(0);
                        opacity: 1;
                    }
                    to {
                        transform: translateX(100%);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(style);
        }
    }

    // STATS UPDATE FUNCTION - Roman English ma
    function updateStats(totalChange, deliveredChange, transitChange, pendingChange) {
        // Stats elements dekho
        const statsElements = {
            total: document.getElementById('totalShipments'),
            delivered: document.getElementById('deliveredCount'),
            transit: document.getElementById('inTransitCount'),
            pending: document.getElementById('pendingCount')
        };
        
        // Har stat ko update karo
        for (const [key, element] of Object.entries(statsElements)) {
            if (element) {
                const currentValue = parseInt(element.textContent) || 0;
                let change = 0;
                
                switch(key) {
                    case 'total': change = totalChange; break;
                    case 'delivered': change = deliveredChange; break;
                    case 'transit': change = transitChange; break;
                    case 'pending': change = pendingChange; break;
                }
                
                const newValue = currentValue + change;
                element.textContent = newValue;
                
                // Animation effect
                element.style.transform = 'scale(1.2)';
                element.style.color = change > 0 ? '#4CAF50' : 
                                    change < 0 ? '#f44336' : '#333';
                
                setTimeout(() => {
                    element.style.transform = 'scale(1)';
                    element.style.color = '';
                }, 300);
            }
        }
    }

    // EMPTY TABLE CHECK FUNCTION - Roman English ma
    function checkEmptyTable() {
        const tableBody = document.querySelector('#courierTable tbody');
        const rows = tableBody.querySelectorAll('tr:not(.empty-state-row)');
        
        if (rows.length === 0) {
            // Empty state row dekho agar nahi hai to banao
            let emptyRow = document.querySelector('.empty-state-row');
            if (!emptyRow) {
                emptyRow = document.createElement('tr');
                emptyRow.className = 'empty-state-row';
                emptyRow.innerHTML = `
                    <td colspan="8">
                        <div style="text-align: center; padding: 40px 20px;">
                            <i class="fas fa-box-open" style="font-size: 48px; color: #ccc; margin-bottom: 15px;"></i>
                            <p style="color: #666; font-size: 16px; margin-bottom: 20px;">
                                No couriers found in your branch
                            </p>
                            <a href="new_courier.php" class="btn" 
                            style="background: #4361ee; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none;">
                                <i class="fas fa-plus"></i> Create First Courier
                            </a>
                        </div>
                    </td>
                `;
                tableBody.appendChild(emptyRow);
                
                // Animation effect
                emptyRow.style.opacity = '0';
                emptyRow.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    emptyRow.style.transition = 'all 0.5s ease';
                    emptyRow.style.opacity = '1';
                    emptyRow.style.transform = 'translateY(0)';
                }, 100);
            }
        } else {
            // Agar rows hain to empty row remove karo
            const emptyRow = document.querySelector('.empty-state-row');
            if (emptyRow) {
                emptyRow.remove();
            }
        }
    };

    // EDIT COURIER FUNCTION - Modal show karega
    async function editCourier(courierId) {
        console.log('Editing courier ID:', courierId);
        
        try {
            // Show loading
            showNotification('📥 Loading courier details...', 'info');
            
            // Fetch courier data from server
            const response = await fetch(`get_courier_for_edit.php?id=${courierId}`);
            const data = await response.json();
            
            if (data.success) {
                const courier = data.data;
                console.log('Courier data:', courier);
                
                // Fill form fields
                document.getElementById('editCourierId').value = courier.id;
                document.getElementById('editTrackingNumber').value = courier.tracking_number;
                document.getElementById('editSenderName').value = courier.sender_name;
                document.getElementById('editReceiverName').value = courier.receiver_name;
                document.getElementById('editFromCity').value = courier.sender_city;
                document.getElementById('editToCity').value = courier.receiver_city;
                document.getElementById('editCurrentStatus').value = courier.current_status;
                document.getElementById('editPaymentStatus').value = courier.payment_status;
                document.getElementById('editCharges').value = courier.charges;
                document.getElementById('editWeight').value = courier.weight;
                document.getElementById('editPackageType').value = courier.package_type;
                
                // Format dates
                if (courier.created_at) {
                    const createdDate = new Date(courier.created_at);
                    document.getElementById('editCreatedDate').value = 
                        createdDate.toLocaleDateString('en-GB') + ' ' + 
                        createdDate.toLocaleTimeString('en-GB');
                }
                
                if (courier.estimated_delivery) {
                    const deliveryDate = new Date(courier.estimated_delivery);
                    document.getElementById('editEstimatedDelivery').value = 
                        deliveryDate.toISOString().split('T')[0];
                }
                
                // Show modal with animation
                const modal = document.getElementById('editCourierModal');
                modal.classList.add('active');
                
                showNotification('✅ Courier details loaded!', 'success');
                
            } else {
                showNotification('❌ ' + data.message, 'error');
            }
            
        } catch (error) {
            console.error('Error loading courier:', error);
            showNotification('❌ Error loading courier details', 'error');
        }
    }

    // SAVE EDIT FORM
    document.getElementById('editCourierForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Collect form data
        const formData = {
            courier_id: document.getElementById('editCourierId').value,
            current_status: document.getElementById('editCurrentStatus').value,
            payment_status: document.getElementById('editPaymentStatus').value,
            estimated_delivery: document.getElementById('editEstimatedDelivery').value,
            charges: document.getElementById('editCharges').value,
            weight: document.getElementById('editWeight').value,
            package_type: document.getElementById('editPackageType').value,
            notes: document.getElementById('editNotes').value
        };
        
        // Validation
        if (!formData.current_status || !formData.estimated_delivery) {
            showNotification('❌ Please fill all required fields', 'error');
            return;
        }
        
        // Show loading
        const saveBtn = document.getElementById('saveEditBtn');
        const originalBtnHTML = saveBtn.innerHTML;
        saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
        saveBtn.disabled = true;
        
        try {
            // Send update request
            const response = await fetch('update_courier.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(formData)
            });
            
            const data = await response.json();
            
            if (data.success) {
                showNotification('✅ Courier updated successfully!', 'success');
                
                // Close modal
                document.getElementById('editCourierModal').classList.remove('active');
                
                // Update table row
                updateTableRow(formData.courier_id, formData);
                
                // Clear form
                document.getElementById('editNotes').value = '';
                
            } else {
                showNotification('❌ ' + data.message, 'error');
            }
            
        } catch (error) {
            console.error('Error updating courier:', error);
            showNotification('❌ Network error occurred', 'error');
        } finally {
            // Restore button
            saveBtn.innerHTML = originalBtnHTML;
            saveBtn.disabled = false;
        }
    });

    // UPDATE TABLE ROW AFTER EDIT
    function updateTableRow(courierId, newData) {
        // Find the row with this courier ID
        const rows = document.querySelectorAll('#courierListTable tr');
        
        rows.forEach(row => {
            if (row.innerHTML.includes(`id="${courierId}"`) || row.innerHTML.includes(courierId)) {
                // Update status cell
                const statusCell = row.querySelector('td:nth-child(7)');
                if (statusCell) {
                    const statusBadge = statusCell.querySelector('.status-badge');
                    if (statusBadge) {
                        // Update status badge
                        statusBadge.className = `status-badge ${newData.current_status}`;
                        statusBadge.textContent = getStatusText(newData.current_status);
                        
                        // Add animation
                        statusBadge.style.animation = 'pulse 1s';
                        setTimeout(() => {
                            statusBadge.style.animation = '';
                        }, 1000);
                    }
                }
                
                // Add highlight effect to entire row
                row.style.backgroundColor = 'rgba(76, 175, 80, 0.1)';
                setTimeout(() => {
                    row.style.transition = 'background-color 1s ease';
                    row.style.backgroundColor = '';
                }, 1000);
            }
        });
    }

    // GET STATUS TEXT
    function getStatusText(status) {
        const statusMap = {
            'delivered': 'Delivered ✅',
            'in_transit': 'In Transit 🚚',
            'pending': 'Pending 📝',
            'collected': 'Collected 📦',
            'out_for_delivery': 'Out for Delivery 🚚',
            'at_branch': 'At Branch 🏢',
            'failed': 'Failed ❌',
            'returned': 'Returned ↩️',
            'cancelled': 'Cancelled 🚫'
        };
        return statusMap[status] || status.charAt(0).toUpperCase() + status.slice(1).replace('_', ' ');
    }

    // CLOSE EDIT MODAL
    document.getElementById('closeEditModal').addEventListener('click', closeEditModal);
    document.getElementById('cancelEditBtn').addEventListener('click', closeEditModal);

    function closeEditModal() {
        document.getElementById('editCourierModal').classList.remove('active');
        document.getElementById('editCourierForm').reset();
    }

    // ESC key se modal close
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && document.getElementById('editCourierModal').classList.contains('active')) {
            closeEditModal();
        }
    });

    // VIEW COURIER FUNCTION
    function viewCourier(trackingNumber) {
        window.open(`view_courier.php?tracking=${trackingNumber}`, '_blank');
    }
    // Load SMS Templates
    async function loadSmsTemplates() {
        try {
            const response = await fetch('get_sms_templates.php');
            const data = await response.json();
            
            if (data.success) {
                const tbody = document.querySelector('#smsTemplatesTable tbody');
                tbody.innerHTML = '';
                
                data.templates.forEach(template => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${template.template_name}</td>
                        <td>${template.message}</td>
                        <td>
                            <button class="btn btn-primary btn-sm use-template" data-message="${template.message}">
                                <i class="fas fa-copy"></i> Use
                            </button>
                        </td>
                    `;
                    tbody.appendChild(row);
                });
                
                // Add event listeners to new buttons
                document.querySelectorAll('.use-template').forEach(button => {
                    button.addEventListener('click', function() {
                        const message = this.getAttribute('data-message');
                        document.getElementById('smsMessage').value = message;
                        showNotification('Template applied successfully!', 'success');
                    });
                });
            }
        } catch (error) {
            console.error('Error loading templates:', error);
        }
    }

    // Send SMS (updated function)
    async function handleSendSms(e) {
        e.preventDefault();
        
        const recipient_phone = document.getElementById('smsTo').value;
        const message = document.getElementById('smsMessage').value;
        
        if (!recipient_phone || !message) {
            showNotification('Please enter phone number and message', 'error');
            return;
        }
        
        showNotification('Sending SMS...', 'info');
        
        try {
            const response = await fetch('send_sms.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    recipient_phone: recipient_phone,
                    message: message,
                    sms_type: 'custom'
                })
            });
            
            const data = await response.json();
            
            if (data.success) {
                showNotification('SMS sent successfully!', 'success');
                e.target.reset();
                
                // Log activity
                logActivity('sms_sent', `Sent SMS to ${recipient_phone}`);
            } else {
                showNotification('Error: ' + data.message, 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showNotification('Network error occurred', 'error');
        }
    }

    // Handle Delivery SMS
    async function handleDeliverySms(e) {
        e.preventDefault();
        
        const trackingNumber = document.getElementById('trackingId').value;
        const status = document.getElementById('deliveryStatus').value;
        const customMessage = document.getElementById('deliveryMessage').value;
        
        if (!trackingNumber || !status) {
            showNotification('Please select a courier and status', 'error');
            return;
        }
        
        // Get courier details
        try {
            const response = await fetch(`get_courier_details.php?tracking=${trackingNumber}`);
            const data = await response.json();
            
            if (data.success) {
                const courier = data.data;
                let message = customMessage;
                
                // If no custom message, use template
                if (!message.trim()) {
                    message = generateDeliveryMessage(courier, status);
                }
                
                // Send SMS to both sender and receiver
                const senderPhone = courier.sender_phone;
                const receiverPhone = courier.receiver_phone;
                
                // Send to sender
                const senderResponse = await fetch('send_sms.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        recipient_phone: senderPhone,
                        message: message,
                        sms_type: status,
                        tracking_number: trackingNumber
                    })
                });
                
                // Send to receiver
                const receiverResponse = await fetch('send_sms.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        recipient_phone: receiverPhone,
                        message: message,
                        sms_type: status,
                        tracking_number: trackingNumber
                    })
                });
                
                showNotification('Delivery SMS sent to both parties!', 'success');
                e.target.reset();
            }
        } catch (error) {
            console.error('Error:', error);
            showNotification('Error sending delivery SMS', 'error');
        }
    }

    // Generate delivery message based on status
    function generateDeliveryMessage(courier, status) {
        const templates = {
            'out_for_delivery': `Your courier ${courier.tracking_number} is out for delivery. Expected delivery: today.`,
            'delivered': `Great news! Your courier ${courier.tracking_number} has been delivered successfully.`,
            'failed': `Delivery attempt failed for courier ${courier.tracking_number}. We will try again tomorrow.`,
            'delay': `Your courier ${courier.tracking_number} is delayed due to unforeseen circumstances.`
        };
        
        return templates[status] || `Update for courier ${courier.tracking_number}: ${status}`;
    }

    // Load Delivery SMS Data
    async function loadDeliverySmsData() {
        try {
            const response = await fetch('get_active_couriers.php');
            const data = await response.json();
            
            if (data.success) {
                const select = document.getElementById('trackingId');
                select.innerHTML = '<option value="">Select Tracking ID</option>';
                
                data.couriers.forEach(courier => {
                    const option = document.createElement('option');
                    option.value = courier.tracking_number;
                    option.textContent = `#${courier.tracking_number} - ${courier.sender_name} to ${courier.receiver_name}`;
                    select.appendChild(option);
                });
            }
        } catch (error) {
            console.error('Error loading couriers:', error);
        }
    }

    document.getElementById('sendSmsForm').addEventListener('submit', function(e) {
        e.preventDefault();
        sendSms();
    });
    document.getElementById('deliverySmsForm').addEventListener('submit', handleDeliverySms);

    // Load Branch Stats
    // Load Branch Status from Database
    async function loadBranchStats() {
        try {
            console.log('📊 Loading branch stats from database...');
            
            const response = await fetch('get_branch_stats.php');
            const data = await response.json();
            
            if (data.success) {
                console.log('✅ Branch stats loaded:', data);
                
                // 1. Update branch information
                updateBranchInfo(data.branch_info);
                
                // 2. Update statistics cards
                updateBranchStatsCards(data.stats);
                
                // 3. Create performance chart
                createBranchPerformanceChart(data.chart_data);
                
                // 4. Update today's activity
                updateTodaysActivity(data.stats);
                
                showNotification('✅ Branch status updated successfully!', 'success');
            } else {
                console.error('❌ Error loading branch stats:', data.error);
                showNotification('Error loading branch status: ' + data.error, 'error');
            }
        } catch (error) {
            console.error('❌ Network error loading branch stats:', error);
            showNotification('Network error loading branch status', 'error');
        }
    }

    // Update branch information
    function updateBranchInfo(branchInfo) {
        if (branchInfo) {
            document.getElementById('branchName').textContent = branchInfo.branch_name || 'N/A';
            document.getElementById('branchCity').textContent = branchInfo.city || 'N/A';
            document.getElementById('branchCode').textContent = branchInfo.branch_code || 'N/A';
            document.getElementById('branchAddress').textContent = branchInfo.address || 'N/A';
            
            // Animate updates
            animateElement('branchName');
            animateElement('branchCity');
        }
    }

    // Update branch stats cards
    function updateBranchStatsCards(stats) {
        // Total shipments (30 days)
        updateStatCard('branchTotalShipments', stats.total_last_30, 'branchTotalTrend', 'chart-line');
        
        // Delivered shipments (30 days)
        updateStatCard('branchDeliveredCount', stats.delivered_last_30, 'branchDeliveredTrend', 'arrow-up');
        
        // In transit
        updateStatCard('branchInTransitCount', stats.in_transit, 'branchTransitTrend', 'clock');
        
        // Pending
        updateStatCard('branchPendingCount', stats.pending, 'branchPendingTrend', 'clock');
    }

    // Update individual stat card
    function updateStatCard(elementId, value, trendId, icon) {
        const element = document.getElementById(elementId);
        const trendElement = document.getElementById(trendId);
        
        if (element) {
            const oldValue = parseInt(element.textContent) || 0;
            element.textContent = value;
            
            // Add animation
            element.classList.add('animate-pulse');
            setTimeout(() => element.classList.remove('animate-pulse'), 1000);
            
            // Update trend
            if (trendElement && icon === 'chart-line') {
                trendElement.innerHTML = `<i class="fas fa-${icon}"></i><span>${value} shipments</span>`;
            } else if (trendElement) {
                trendElement.innerHTML = `<i class="fas fa-${icon}"></i><span>Active</span>`;
            }
        }
    }

    // Create performance chart
    function createBranchPerformanceChart(chartData) {
        const ctx = document.getElementById('branchPerformanceChart');
        if (!ctx) {
            console.error('Chart canvas not found');
            return;
        }
        
        // Destroy existing chart if any
        if (window.branchChart) {
            window.branchChart.destroy();
        }
        
        const dates = chartData.map(item => item.date);
        const totals = chartData.map(item => item.total || 0);
        const delivered = chartData.map(item => item.delivered || 0);
        
        window.branchChart = new Chart(ctx.getContext('2d'), {
            type: 'line',
            data: {
                labels: dates,
                datasets: [
                    {
                        label: 'Total Shipments',
                        data: totals,
                        borderColor: '#4361ee',
                        backgroundColor: 'rgba(67, 97, 238, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Delivered',
                        data: delivered,
                        borderColor: '#4cc9f0',
                        backgroundColor: 'rgba(76, 201, 240, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'nearest'
                }
            }
        });
    }

    // Update today's activity
    function updateTodaysActivity(stats) {
        document.getElementById('todayPickups').textContent = stats.today_pickups || 0;
        document.getElementById('todayDeliveries').textContent = stats.today_deliveries || 0;
        document.getElementById('todayRevenue').textContent = stats.today_revenue ? 
            `PKR ${parseFloat(stats.today_revenue).toFixed(2)}` : 'PKR 0.00';
        
        // Add animation
        ['todayPickups', 'todayDeliveries', 'todayRevenue'].forEach(id => {
            const element = document.getElementById(id);
            if (element) {
                element.classList.add('animate__animated', 'animate__pulse');
                setTimeout(() => {
                    element.classList.remove('animate__animated', 'animate__pulse');
                }, 1000);
            }
        });
    }

    // Refresh branch stats
    function refreshBranchStats() {
        showNotification('🔄 Refreshing branch statistics...', 'info');
        loadBranchStats();
    }

    // Animate element
    function animateElement(elementId) {
        const element = document.getElementById(elementId);
        if (element) {
            element.classList.add('animate__animated', 'animate__fadeIn');
            setTimeout(() => {
                element.classList.remove('animate__animated', 'animate__fadeIn');
            }, 1000);
        }
    }

    // Auto-refresh branch stats every 60 seconds
    function startBranchStatsAutoRefresh() {
        setInterval(() => {
            if (document.getElementById('branch-status').classList.contains('active')) {
                loadBranchStats();
            }
        }, 60000); // 60 seconds
    }

    // Create Branch Chart
    function createBranchChart(dailyStats) {
        const ctx = document.getElementById('branchPerformanceChart');
        if (!ctx) return;
        
        const dates = dailyStats.map(stat => stat.date);
        const totals = dailyStats.map(stat => stat.daily_count);
        const delivered = dailyStats.map(stat => stat.daily_delivered);
        
        new Chart(ctx.getContext('2d'), {
            type: 'line',
            data: {
                labels: dates,
                datasets: [{
                    label: 'Total Shipments',
                    data: totals,
                    borderColor: '#4361ee',
                    backgroundColor: 'rgba(67, 97, 238, 0.1)',
                    fill: true,
                    tension: 0.4
                }, {
                    label: 'Delivered',
                    data: delivered,
                    borderColor: '#4cc9f0',
                    backgroundColor: 'rgba(76, 201, 240, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                }
            }
        });
    }

    // Load Delivery SMS Data
    async function loadDeliverySmsData() {
        try {
            const response = await fetch('get_active_couriers.php');
            const data = await response.json();
            
            if (data.success) {
                const select = document.getElementById('trackingId');
                select.innerHTML = '<option value="">Select Tracking ID</option>';
                
                data.couriers.forEach(courier => {
                    const option = document.createElement('option');
                    option.value = courier.tracking_number;
                    option.textContent = `#${courier.tracking_number} - ${courier.sender_name} to ${courier.receiver_name}`;
                    select.appendChild(option);
                });
            }
        } catch (error) {
            console.error('Error loading couriers:', error);
        }
    }

    // Update form submission handlers
    document.getElementById('sendSmsForm').addEventListener('submit', handleSendSms);
    document.getElementById('deliverySmsForm').addEventListener('submit', handleDeliverySms);

    // Update section loading
    function loadSectionData(sectionId) {
        switch(sectionId) {
            case 'dashboard':
                loadDashboardCharts();
                break;
            case 'branch-status':
                loadBranchStats(); // ✅ This loads branch status
                startBranchStatsAutoRefresh(); // Start auto-refresh
                break;
            case 'send-sms':
                loadSmsStats();
                break;
            case 'delivery-sms':
                loadDeliverySmsData();
                break;
            case 'reports':
                loadReports();
                break;
        }
    }

    // Add to your existing showSection function
    // After line: currentSectionTitle.textContent = sectionTitles[sectionId];
    // Add this:
    loadSectionData(sectionId);


    // Load SMS Statistics from Database
    async function loadSmsStats() {
        try {
            showNotification('Loading SMS statistics...', 'info');
            
            const response = await fetch('get_sms_stats.php');
            const data = await response.json();
            
            if (data.success) {
                // ✅ Update all stats cards with database data
                document.getElementById('totalSmsCount').textContent = data.total_count || 0;
                document.getElementById('sentSmsCount').textContent = data.sent_count || 0;
                document.getElementById('pendingSmsCount').textContent = data.stats.pending || 0;
                document.getElementById('failedSmsCount').textContent = data.stats.failed || 0;
                document.getElementById('todaySent').textContent = data.today_count || 0;
                document.getElementById('estimatedCost').textContent = data.estimated_cost || 'PKR 0.00';
                
                // ✅ Success rate calculation
                const successRate = data.success_rate || 100;
                document.getElementById('smsSuccessRate').textContent = `${successRate}%`;
                
                // ✅ Animate the number updates
                animateNumber('totalSmsCount', data.total_count);
                animateNumber('sentSmsCount', data.sent_count);
                
                showNotification('SMS statistics updated!', 'success');
                
                // ✅ Also load recent SMS history
                loadRecentSms();
            } else {
                showNotification('Error loading SMS stats: ' + data.error, 'error');
            }
        } catch (error) {
            console.error('Error loading SMS stats:', error);
            showNotification('Error loading SMS statistics', 'error');
        }
    }

    // ✅ Helper function to animate number changes
    function animateNumber(elementId, newValue) {
        const element = document.getElementById(elementId);
        if (!element) return;
        
        const oldValue = parseInt(element.textContent) || 0;
        if (oldValue === newValue) return;
        
        // Add animation class
        element.classList.add('animate-pulse');
        element.textContent = newValue;
        
        // Remove animation after 1 second
        setTimeout(() => {
            element.classList.remove('animate-pulse');
        }, 1000);
    }

    function updateCharCounter() {
        const message = document.getElementById('smsMessage').value;
        const charCount = message.length;
        const smsCount = Math.ceil(charCount / 160);
        
        document.getElementById('charCount').textContent = charCount;
        document.getElementById('smsCount').textContent = smsCount;
        
        // Update preview
        const preview = document.getElementById('previewContent');
        if (message.trim()) {
            preview.textContent = message;
            preview.style.color = 'var(--text-color)';
        } else {
            preview.innerHTML = '<em style="color: #6c757d; font-style: italic;">Your message will appear here...</em>';
        }
        
        // Change color if over 160 chars
        if (charCount > 160) {
            document.getElementById('charCount').style.color = '#dc3545';
        } else {
            document.getElementById('charCount').style.color = '';
        }
    }

    function applyTemplate() {
        const templateType = document.getElementById('smsTemplate').value;
        const consignment = document.getElementById('smsConsignment').value || 'TRACK123';
        
        const templates = {
            'pickup': `Dear Customer,\n\nYour courier #${consignment} has been successfully picked up from the sender. It will be processed at our facility shortly.\n\nThank you for choosing CourierPro!`,
            'in_transit': `Dear Customer,\n\nYour courier #${consignment} is in transit to the destination branch. Expected arrival: within 24-48 hours.\n\nTrack your shipment on our website.`,
            'out_for_delivery': `Dear Customer,\n\nYour courier #${consignment} is out for delivery today. Please keep your phone handy.\n\nDelivery time: 10 AM - 6 PM`,
            'delivered': `Dear Customer,\n\nGreat news! Your courier #${consignment} has been successfully delivered to the recipient.\n\nThank you for using CourierPro services!`,
            'delay': `Dear Customer,\n\nWe regret to inform you that your courier #${consignment} is experiencing a slight delay due to unforeseen circumstances. We'll update you as soon as it's back on track.\n\nApologies for the inconvenience.`,
            'reminder': `Dear Customer,\n\nThis is a reminder for pending payment of courier #${consignment}. Please clear the dues at your earliest convenience.\n\nThank you!`
        };
        
        if (templateType && templates[templateType]) {
            document.getElementById('smsMessage').value = templates[templateType];
            updateCharCounter();
            showNotification(`✅ ${templateType.replace('_', ' ')} template applied!`, 'success');
        } else if (templateType === '') {
            showNotification('ℹ️ Custom message mode selected', 'info');
        }
    }

    async function sendSms() {
        // Get form values
        const phone = document.getElementById('smsTo').value.trim();
        const message = document.getElementById('smsMessage').value.trim();
        const sender = document.getElementById('smsFrom').value.trim() || 'CourierPro';
        const consignment = document.getElementById('smsConsignment').value.trim();
        
        // Validation
        if (!phone) {
            Swal.fire({
                icon: 'error',
                title: 'Phone Number Required',
                text: 'Please enter a phone number',
                confirmButtonText: 'OK'
            });
            return;
        }
        
        if (!message) {
            Swal.fire({
                icon: 'error',
                title: 'Message Required',
                text: 'Please enter a message',
                confirmButtonText: 'OK'
            });
            return;
        }
        
        // Show loading
        const submitBtn = document.querySelector('#sendSmsForm button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
        submitBtn.disabled = true;
        
        try {
            // ✅ Prepare form data CORRECTLY
            const formData = new FormData();
            formData.append('smsTo', phone);
            formData.append('smsMessage', message);
            formData.append('smsFrom', sender);
            formData.append('smsConsignment', consignment);
            
            // ✅ ADD TIMEOUT to prevent hanging
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 10000); // 10 seconds timeout
            
            // ✅ CORRECT FILE PATH: Make sure path is correct
            const response = await fetch('send_sms_processing.php', {
                method: 'POST',
                body: formData,
                signal: controller.signal
            });
            
            clearTimeout(timeoutId);
            
            // ✅ FIRST CHECK IF RESPONSE IS OK
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            // ✅ Get response text first to debug
            const responseText = await response.text();
            console.log("Raw response:", responseText);
            
            // ✅ Try to parse JSON
            let data;
            try {
                data = JSON.parse(responseText);
            } catch (parseError) {
                console.error("JSON Parse Error:", parseError);
                console.error("Response was:", responseText.substring(0, 500));
                
                // Check if response is HTML error page
                if (responseText.includes('<html') || responseText.includes('<!DOCTYPE')) {
                    throw new Error('Server returned HTML instead of JSON. Check PHP errors.');
                }
                
                throw new Error('Invalid JSON response from server');
            }
            
            // Reset button
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            
            if (data.status === 'success') {
                // Show success notification
                Swal.fire({
                    icon: 'success',
                    title: '✅ SMS Sent Successfully!',
                    html: `
                        <div style="text-align: left; padding: 15px; background: #f8f9fa; border-radius: 8px; margin-top: 15px;">
                            <p style="margin: 8px 0;"><strong>📱 To:</strong> ${phone}</p>
                            <p style="margin: 8px 0;"><strong>✉️ Message:</strong> ${message.substring(0, 50)}...</p>
                            <p style="margin: 8px 0;"><strong>🆔 SMS ID:</strong> #${data.sms_id || 'N/A'}</p>
                            <p style="margin: 8px 0;"><strong>📊 Status:</strong> ${data.message || 'Sent'}</p>
                        </div>
                    `,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#10b981',
                    didClose: () => {
                        // ✅ Clear form AFTER user closes popup
                        document.getElementById('smsTo').value = '';
                        document.getElementById('smsMessage').value = '';
                        document.getElementById('smsFrom').value = 'CourierPro';
                        document.getElementById('smsConsignment').value = '';
                        document.getElementById('smsTemplate').selectedIndex = 0;
                        
                        // Update counters
                        updateCharCounter();
                        
                        // ✅ Refresh stats
                        setTimeout(() => {
                            loadSmsStats();
                            loadRecentSms();
                        }, 1000);
                    }
                });
                
            } else {
                // Show error from server
                Swal.fire({
                    icon: 'error',
                    title: '❌ Failed to Send SMS',
                    html: `
                        <div style="text-align: left;">
                            <p><strong>Error:</strong> ${data.message || 'Unknown error'}</p>
                            ${data.debug ? `<p><small>Debug: ${data.debug}</small></p>` : ''}
                        </div>
                    `,
                    confirmButtonText: 'Try Again'
                });
            }
            
        } catch (error) {
            console.error('SMS Error:', error);
            
            // Reset button
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            
            // ✅ BETTER ERROR MESSAGES
            let errorMessage = error.message;
            let errorDetails = '';
            
            if (error.name === 'AbortError') {
                errorMessage = 'Request timeout - Server is taking too long to respond';
                errorDetails = 'The server did not respond within 10 seconds.';
            } else if (error.message.includes('HTML')) {
                errorMessage = 'PHP Error on Server';
                errorDetails = 'Check PHP error log for details.';
            }
            
            Swal.fire({
                icon: 'error',
                title: '🌐 Connection Error',
                html: `
                    <div style="text-align: left;">
                        <p><strong>${errorMessage}</strong></p>
                        <p>${errorDetails}</p>
                        <hr>
                        <p>Please check:</p>
                        <ul style="text-align: left; margin: 10px 0 20px 20px;">
                            <li>✓ Server (XAMPP/WAMP) is running</li>
                            <li>✓ File path is correct</li>
                            <li>✓ Database connection in PHP file</li>
                            <li>✓ Check browser console for details</li>
                        </ul>
                    </div>
                `,
                confirmButtonText: 'Retry'
            });
        }
    }
    async function loadRecentSms() {
        try {
            const response = await fetch('get_sms_stats.php');
            const data = await response.json();
            
            if (data.success && data.history) {
                updateSmsHistory(data.history);
            } else {
                // If no history, show empty state
                document.getElementById('smsHistory').innerHTML = `
                    <tr>
                        <td colspan="6" class="text-center">
                            <div style="padding: 20px;">
                                <i class="fas fa-inbox" style="font-size: 48px; color: #ccc; margin-bottom: 10px;"></i>
                                <p style="color: var(--text-light);">No SMS sent yet</p>
                                <small class="text-muted">Send your first SMS above</small>
                            </div>
                        </td>
                    </tr>
                `;
            }
        } catch (error) {
            console.error('Error loading SMS history:', error);
            showNotification('Error loading SMS history', 'error');
        }
    }

    function updateSmsHistory(history) {
        const tbody = document.getElementById('smsHistory');
        
        if (!history || history.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center">
                        <i class="fas fa-inbox"></i> No SMS history found
                    </td>
                </tr>
            `;
            return;
        }
        
        let html = '';
        history.forEach(sms => {
            // Format date
            const date = new Date(sms.created_at);
            const formattedDate = date.toLocaleDateString('en-GB') + ' ' + 
                                date.toLocaleTimeString('en-GB', {hour: '2-digit', minute: '2-digit'});
            
            // ✅ Status badge with correct colors
            let statusBadge = '';
            if (sms.status === 'sent') {
                statusBadge = '<span class="status-badge delivered"><i class="fas fa-check-circle"></i> Sent</span>';
            } else if (sms.status === 'pending') {
                statusBadge = '<span class="status-badge pending"><i class="fas fa-clock"></i> Pending</span>';
            } else if (sms.status === 'failed') {
                statusBadge = '<span class="status-badge cancelled"><i class="fas fa-times-circle"></i> Failed</span>';
            }
            
            // ✅ Message type badge
            let typeBadge = '';
            const typeColors = {
                'pickup': 'primary',
                'delivered': 'success',
                'in_transit': 'info',
                'out_for_delivery': 'warning',
                'delay': 'danger',
                'reminder': 'secondary',
                'custom': 'dark'
            };
            
            const typeColor = typeColors[sms.message_type] || 'dark';
            typeBadge = `<span class="badge bg-${typeColor}">${sms.message_type || 'custom'}</span>`;
            
            // Truncate message for display
            const messagePreview = sms.message.length > 40 ? 
                sms.message.substring(0, 40) + '...' : sms.message;
            
            html += `
                <tr>
                    <td><strong>#${sms.id}</strong></td>
                    <td><i class="fas fa-phone"></i> ${sms.recipient_phone}</td>
                    <td title="${sms.message.replace(/"/g, '&quot;')}">
                        <div style="max-width: 200px; overflow: hidden; text-overflow: ellipsis;">
                            ${messagePreview}
                        </div>
                    </td>
                    <td>${typeBadge}</td>
                    <td>${statusBadge}</td>
                    <td>
                        <small style="color: var(--text-light);">
                            <i class="far fa-calendar"></i> ${formattedDate}
                        </small>
                    </td>
                </tr>
            `;
        });
        
        tbody.innerHTML = html;
    }
    function updateSmsHistory(history) {
        const tbody = document.getElementById('smsHistory');
        
        if (!history || history.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center">
                        <i class="fas fa-inbox"></i> No SMS history found
                    </td>
                </tr>
            `;
            return;
        }
        
        let html = '';
        history.forEach(sms => {
            // Format date
            const date = new Date(sms.created_at);
            const formattedDate = date.toLocaleDateString('en-GB') + ' ' + 
                                date.toLocaleTimeString('en-GB', {hour: '2-digit', minute: '2-digit'});
            
            // Status badge
            let statusBadge = '';
            if (sms.status === 'sent') {
                statusBadge = '<span class="status-badge delivered">Sent</span>';
            } else if (sms.status === 'pending') {
                statusBadge = '<span class="status-badge pending">Pending</span>';
            } else if (sms.status === 'failed') {
                statusBadge = '<span class="status-badge cancelled">Failed</span>';
            }
            
            // Truncate message
            const messagePreview = sms.message.length > 40 ? 
                sms.message.substring(0, 40) + '...' : sms.message;
            
            html += `
                <tr>
                    <td>#${sms.id}</td>
                    <td>${sms.recipient_phone}</td>
                    <td title="${sms.message.replace(/"/g, '&quot;')}">${messagePreview}</td>
                    <td>${sms.message_type}</td>
                    <td>${statusBadge}</td>
                    <td>${formattedDate}</td>
                </tr>
            `;
        });
        
        tbody.innerHTML = html;
    }

    function clearSmsForm() {
        document.getElementById('sendSmsForm').reset();
        document.getElementById('smsMessage').value = '';
        updateCharCounter();
    }

    // Update section loading to include SMS
    function loadSectionData(sectionId) {
        switch(sectionId) {
            case 'dashboard':
                loadDashboardCharts();
                break;
            case 'send-sms':
                loadSmsStats(); // Load SMS stats when SMS section is opened
                break;
            case 'delivery-sms':
                loadDeliverySmsData();
                break;
            case 'branch-status':
                loadBranchStats();
                break;
        }
    }

    // Add event listener for SMS form
    document.getElementById('sendSmsForm').addEventListener('submit', function(e) {
        e.preventDefault();
        sendSms();
    });

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize character counter
        updateCharCounter();
        
        // Load SMS templates if needed
        if (document.getElementById('send-sms')) {
            // Auto-load SMS stats if on SMS page
            if (window.location.hash === '#send-sms') {
                setTimeout(() => loadSmsStats(), 500);
            }
        }
    });




    // Delivery SMS Functions - Initialize on DOM ready
    document.addEventListener('DOMContentLoaded', function() {
        // Load initial data
        loadActiveCouriers();
        loadTemplates();
        loadDeliveryHistory();
        
        // Setup form submission handler
        const deliveryForm = document.getElementById('deliverySmsForm');
        if (deliveryForm) {
            deliveryForm.addEventListener('submit', sendDeliverySms);
        } else {
            console.error('Form with ID "deliverySmsForm" not found!');
        }
        
        // Setup other event listeners as in your original code
        // ... rest of your event listener setup code ...
    });

    // Delivery SMS Functions
    async function loadActiveCouriers() {
        try {
            showNotification('Loading active couriers...', 'info');
            
            const response = await fetch('get_active_couriers.php');
            const data = await response.json();
            
            if (data.success && data.couriers.length > 0) {
                const select = document.getElementById('trackingId');
                select.innerHTML = '<option value="">Select Tracking ID</option>';
                
                data.couriers.forEach(courier => {
                    const option = document.createElement('option');
                    option.value = courier.tracking_number;
                    
                    // Show readable text
                    const statusText = getStatusText(courier.current_status);
                    option.textContent = `#${courier.tracking_number} - ${courier.receiver_name} (${statusText})`;
                    
                    // Store data in dataset
                    option.dataset.sender = courier.sender_name;
                    option.dataset.senderPhone = courier.sender_phone;
                    option.dataset.receiver = courier.receiver_name;
                    option.dataset.receiverPhone = courier.receiver_phone;
                    option.dataset.currentStatus = courier.current_status;
                    
                    select.appendChild(option);
                });
                
                showNotification(`Loaded ${data.couriers.length} active couriers`, 'success');
                
                // Add change event to show courier details
                select.addEventListener('change', updateCourierPreview);
                
            } else {
                showNotification('No active couriers found', 'info');
            }
        } catch (error) {
            console.error('Error loading couriers:', error);
            showNotification('Error loading couriers', 'error');
        }
    }

    function updateCourierPreview() {
        const select = document.getElementById('trackingId');
        const selectedOption = select.options[select.selectedIndex];
        const preview = document.getElementById('courierPreview');
        
        if (selectedOption.value) {
            // Update preview with courier details
            document.getElementById('previewSender').textContent = selectedOption.dataset.sender || 'N/A';
            document.getElementById('previewSenderPhone').textContent = selectedOption.dataset.senderPhone || 'N/A';
            document.getElementById('previewReceiver').textContent = selectedOption.dataset.receiver || 'N/A';
            document.getElementById('previewReceiverPhone').textContent = selectedOption.dataset.receiverPhone || 'N/A';
            document.getElementById('previewCurrentStatus').textContent = 
                getStatusText(selectedOption.dataset.currentStatus);
            
            // Set appropriate status class
            const statusClass = getStatusClass(selectedOption.dataset.currentStatus);
            document.getElementById('previewCurrentStatus').className = `status-badge ${statusClass}`;
            
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
        }
    }

    function getStatusClass(status) {
        const statusMap = {
            'delivered': 'delivered',
            'in_transit': 'in-transit',
            'pending': 'pending',
            'out_for_delivery': 'in-transit',
            'collected': 'in-transit',
            'failed': 'cancelled',
            'cancelled': 'cancelled'
        };
        return statusMap[status] || 'pending';
    }

    function updateMessagePreview() {
        const status = document.getElementById('deliveryStatus').value;
        const customMessage = document.getElementById('deliveryMessage').value;
        const trackingSelect = document.getElementById('trackingId');
        const trackingNumber = trackingSelect.value;
        
        let message = customMessage;
        
        if (!message.trim() && status) {
            message = generateMessageTemplate(trackingNumber, status);
        }
        
        // Update preview boxes
        const receiverPreview = document.getElementById('receiverPreview');
        const senderPreview = document.getElementById('senderPreview');
        
        if (message.trim()) {
            receiverPreview.textContent = message;
            senderPreview.textContent = message;
        } else {
            receiverPreview.innerHTML = '<em style="color: #6c757d;">No message to preview</em>';
            senderPreview.innerHTML = '<em style="color: #6c757d;">No message to preview</em>';
        }
    }

    function generateMessageTemplate(trackingNumber, status) {
        const templates = {
            'out_for_delivery': `Dear Customer,\n\nYour courier #${trackingNumber} is out for delivery today. Please keep your phone handy.\n\nDelivery time: 10 AM - 6 PM\n\n- CourierPro`,
            'delivered': `Dear Customer,\n\nGreat news! Your courier #${trackingNumber} has been successfully delivered.\n\nThank you for using CourierPro services!\n\n- CourierPro`,
            'in_transit': `Dear Customer,\n\nYour courier #${trackingNumber} is in transit to destination branch.\nExpected arrival: within 24-48 hours.\n\n- CourierPro`,
            'delay': `Dear Customer,\n\nWe regret to inform you that your courier #${trackingNumber} is experiencing a slight delay.\n\nWe'll update you as soon as it's back on track.\n\n- CourierPro`,
            'failed': `Dear Customer,\n\nDelivery attempt failed for courier #${trackingNumber}.\nWe will try again tomorrow.\n\n- CourierPro`
        };
        
        return templates[status] || `Update for courier #${trackingNumber}: ${status}\n\n- CourierPro`;
    }

    async function sendDeliverySms(e) {
        e.preventDefault();
        
        const trackingNumber = document.getElementById('trackingId').value;
        const status = document.getElementById('deliveryStatus').value;
        const customMessage = document.getElementById('deliveryMessage').value;
        const sendToSender = document.getElementById('sendToSender').checked;
        const sendToReceiver = document.getElementById('sendToReceiver').checked;
        
        // Validation
        if (!trackingNumber) {
            showNotification('Please select a courier', 'error');
            return;
        }
        
        if (!status) {
            showNotification('Please select delivery status', 'error');
            return;
        }
        
        if (!sendToSender && !sendToReceiver) {
            showNotification('Please select at least one recipient', 'error');
            return;
        }
        
        // Prepare data
        const formData = {
            tracking_number: trackingNumber,
            status: status,
            message: customMessage,
            send_to_sender: sendToSender,
            send_to_receiver: sendToReceiver
        };
        
        // Show loading
        const submitBtn = document.querySelector('#deliverySmsForm button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
        submitBtn.disabled = true;
        
        try {
            const response = await fetch('send_delivery_sms.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(formData)
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Success message
                Swal.fire({
                    icon: 'success',
                    title: '✅ Delivery SMS Sent!',
                    html: `
                        <div style="text-align: left;">
                            <p><strong>Tracking:</strong> #${trackingNumber}</p>
                            <p><strong>Status:</strong> ${status}</p>
                            <p><strong>Message:</strong> ${data.message}</p>
                            <hr>
                            <p><strong>Results:</strong></p>
                            <ul>
                                ${data.responses.map(r => 
                                    `<li>${r.recipient}: ${r.success ? '✅ Sent' : '❌ Failed'}</li>`
                                ).join('')}
                            </ul>
                        </div>
                    `,
                    confirmButtonText: 'OK',
                    didClose: () => {
                        // Clear form
                        document.getElementById('deliverySmsForm').reset();
                        document.getElementById('courierPreview').style.display = 'none';
                        
                        // Refresh data
                        loadActiveCouriers();
                        loadDeliveryHistory();
                    }
                });
                
            } else {
                showNotification('Error: ' + data.message, 'error');
            }
            
        } catch (error) {
            console.error('Error sending delivery SMS:', error);
            showNotification('Error sending SMS', 'error');
        } finally {
            // Restore button
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    }

    async function loadDeliveryHistory() {
        try {
            const response = await fetch('get_delivery_history.php');
            const data = await response.json();
            
            if (data.success) {
                updateDeliveryHistory(data.history);
            }
        } catch (error) {
            console.error('Error loading delivery history:', error);
        }
    }

    function updateDeliveryHistory(history) {
        const tbody = document.getElementById('deliveryHistory');
        
        if (!history || history.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center">
                        <i class="fas fa-inbox"></i> No delivery notifications sent yet
                    </td>
                </tr>
            `;
            return;
        }
        
        let html = '';
        history.forEach(item => {
            const date = new Date(item.sent_at);
            const formattedDate = date.toLocaleDateString('en-GB') + ' ' + 
                                date.toLocaleTimeString('en-GB', {hour: '2-digit', minute: '2-digit'});
            
            html += `
                <tr>
                    <td>#${item.id}</td>
                    <td>${item.tracking_number}</td>
                    <td>${item.recipient_phone}</td>
                    <td><span class="badge bg-info">${item.message_type}</span></td>
                    <td><span class="status-badge ${item.status === 'sent' ? 'delivered' : 'pending'}">
                        ${item.status}
                    </span></td>
                    <td><small>${formattedDate}</small></td>
                    <td>
                        <button class="btn btn-sm btn-info" onclick="resendSms(${item.id})">
                            <i class="fas fa-redo"></i>
                        </button>
                    </td>
                </tr>
            `;
        });
        
        tbody.innerHTML = html;
    }

    function resetDeliveryForm() {
        document.getElementById('deliverySmsForm').reset();
        document.getElementById('courierPreview').style.display = 'none';
        document.getElementById('receiverPreview').innerHTML = '<em style="color: #6c757d;">Your message will appear here...</em>';
        document.getElementById('senderPreview').innerHTML = '<em style="color: #6c757d;">Your message will appear here...</em>';
    }

    // Event listeners for delivery SMS section
    document.addEventListener('DOMContentLoaded', function() {
        // Setup delivery form submission
        const deliveryForm = document.getElementById('deliverySmsForm');
        if (deliveryForm) {
            deliveryForm.addEventListener('submit', sendDeliverySms);
        }
        
        // Setup other event listeners
        const statusSelect = document.getElementById('deliveryStatus');
        if (statusSelect) {
            statusSelect.addEventListener('change', updateMessagePreview);
        }
        
        const messageTextarea = document.getElementById('deliveryMessage');
        if (messageTextarea) {
            messageTextarea.addEventListener('input', updateMessagePreview);
        }
        
        // Load data when section is shown
        document.querySelectorAll('.sidebar-link').forEach(link => {
            link.addEventListener('click', function() {
                const sectionId = this.getAttribute('data-section');
                if (sectionId === 'delivery-sms') {
                    setTimeout(() => {
                        loadActiveCouriers();
                        loadDeliveryHistory();
                    }, 300);
                }
            });
        });
    });
    // ==================== DELIVERY SMS FUNCTIONS ====================

    // Load delivery stats
    async function loadDeliveryStats() {
        try {
            console.log('Loading delivery stats...');
            
            const response = await fetch('get_delivery_stats_new.php');
            const data = await response.json();
            
            if (data.success) {
                document.getElementById('todayDeliveries').textContent = data.today_deliveries;
                document.getElementById('pendingDelivery').textContent = data.pending_delivery;
                document.getElementById('outForDelivery').textContent = data.out_for_delivery;
                document.getElementById('deliverySuccessRate').textContent = data.delivery_success_rate;
                
                console.log('Delivery stats loaded:', data);
            } else {
                console.error('Stats error:', data.error);
            }
        } catch (error) {
            console.error('Error loading delivery stats:', error);
        }
    }

    // Load couriers for current branch
    async function loadDeliveryCouriers() {
        try {
            const select = document.getElementById('deliveryTrackingId');
            select.innerHTML = '<option value="">Loading couriers...</option>';
            
            const response = await fetch('get_delivery_couriers.php');
            const data = await response.json();
            
            if (data.success && data.couriers.length > 0) {
                select.innerHTML = '<option value="">Select Tracking ID</option>';
                
                data.couriers.forEach(courier => {
                    const option = document.createElement('option');
                    option.value = courier.tracking_number;
                    option.textContent = `#${courier.tracking_number} - ${courier.receiver_name} (${courier.status_text})`;
                    
                    // Store extra data
                    option.dataset.sender = courier.sender_name;
                    option.dataset.senderPhone = courier.sender_phone;
                    option.dataset.receiver = courier.receiver_name;
                    option.dataset.receiverPhone = courier.receiver_phone;
                    option.dataset.currentStatus = courier.current_status;
                    
                    select.appendChild(option);
                });
                
                showNotification(`Loaded ${data.count} active couriers`, 'success');
            } else {
                select.innerHTML = '<option value="">No active couriers found</option>';
                showNotification('No active couriers in your branch', 'info');
            }
        } catch (error) {
            console.error('Error loading couriers:', error);
            showNotification('Error loading couriers', 'error');
        }
    }

    // Load templates
    async function loadDeliveryTemplates() {
        try {
            const response = await fetch('get_delivery_templates.php');
            const data = await response.json();
            
            if (data.success) {
                const select = document.getElementById('smsTemplateSelect');
                select.innerHTML = '<option value="">Custom Message</option>';
                
                data.templates.forEach(template => {
                    const option = document.createElement('option');
                    option.value = template.type;
                    option.textContent = `${template.name} (${template.type})`;
                    option.dataset.message = template.message;
                    select.appendChild(option);
                });
                
                showNotification('Templates loaded', 'success');
            }
        } catch (error) {
            console.error('Error loading templates:', error);
        }
    }

    // Update courier preview
    function updateCourierPreview() {
        const select = document.getElementById('deliveryTrackingId');
        const selectedOption = select.options[select.selectedIndex];
        const preview = document.getElementById('courierPreview');
        
        if (selectedOption.value) {
            document.getElementById('previewSender').textContent = selectedOption.dataset.sender || 'N/A';
            document.getElementById('previewSenderPhone').textContent = selectedOption.dataset.senderPhone || 'N/A';
            document.getElementById('previewReceiver').textContent = selectedOption.dataset.receiver || 'N/A';
            document.getElementById('previewReceiverPhone').textContent = selectedOption.dataset.receiverPhone || 'N/A';
            
            // Update status badge
            const status = selectedOption.dataset.currentStatus || 'pending';
            const statusText = getDeliveryStatusText(status);
            const statusClass = getDeliveryStatusClass(status);
            
            const statusBadge = document.getElementById('previewCurrentStatus');
            statusBadge.textContent = statusText;
            statusBadge.className = `status-badge ${statusClass}`;
            
            preview.style.display = 'block';
            
            // Update message preview
            updateDeliveryPreview();
        } else {
            preview.style.display = 'none';
        }
    }

    // Update template based on status
    function updateDeliveryTemplate() {
        const status = document.getElementById('deliveryStatus').value;
        const trackingSelect = document.getElementById('deliveryTrackingId');
        const trackingNumber = trackingSelect.value;
        
        if (!trackingNumber) {
            showNotification('Please select a courier first', 'warning');
            return;
        }
        
        const templates = {
            'out_for_delivery': `Dear Customer,\n\nYour courier #${trackingNumber} is out for delivery today. Please keep your phone handy.\n\nDelivery time: 10 AM - 6 PM\n\n- CourierPro`,
            'delivered': `Dear Customer,\n\nGreat news! Your courier #${trackingNumber} has been successfully delivered to the recipient.\n\nThank you for using CourierPro services!\n\n- CourierPro`,
            'in_transit': `Dear Customer,\n\nYour courier #${trackingNumber} is in transit to the destination branch. Expected arrival: within 24-48 hours.\n\n- CourierPro`,
            'delay': `Dear Customer,\n\nWe regret to inform you that your courier #${trackingNumber} is experiencing a slight delay due to unforeseen circumstances. We'll update you as soon as it's back on track.\n\n- CourierPro`,
            'failed': `Dear Customer,\n\nDelivery attempt failed for courier #${trackingNumber}. We will try again tomorrow.\n\n- CourierPro`
        };
        
        if (status && templates[status]) {
            document.getElementById('deliveryMessage').value = templates[status];
            updateDeliveryPreview();
            showNotification(`Template applied for ${status.replace('_', ' ')}`, 'success');
        }
    }

    // Apply selected template
    function applyDeliveryTemplate() {
        const templateSelect = document.getElementById('smsTemplateSelect');
        const selectedOption = templateSelect.options[templateSelect.selectedIndex];
        const trackingSelect = document.getElementById('deliveryTrackingId');
        const trackingNumber = trackingSelect.value;
        
        if (!trackingNumber) {
            showNotification('Please select a courier first', 'warning');
            return;
        }
        
        if (selectedOption.dataset.message) {
            let message = selectedOption.dataset.message;
            message = message.replace(/#TRACKING_NUMBER#/g, trackingNumber);
            document.getElementById('deliveryMessage').value = message;
            updateDeliveryPreview();
        }
    }

    // Update message preview
    function updateDeliveryPreview() {
        const message = document.getElementById('deliveryMessage').value;
        const trackingSelect = document.getElementById('deliveryTrackingId');
        const selectedOption = trackingSelect.options[trackingSelect.selectedIndex];
        
        if (message.trim()) {
            document.getElementById('receiverPreview').textContent = message;
            document.getElementById('senderPreview').textContent = message;
        } else {
            document.getElementById('receiverPreview').innerHTML = '<em style="color: #6c757d;">No message to preview</em>';
            document.getElementById('senderPreview').innerHTML = '<em style="color: #6c757d;">No message to preview</em>';
        }
    }

    // Load delivery history
    async function loadDeliveryHistory() {
        try {
            const response = await fetch('get_delivery_history_new.php');
            const data = await response.json();
            
            if (data.success) {
                updateDeliveryHistoryTable(data.history);
            }
        } catch (error) {
            console.error('Error loading history:', error);
        }
    }

    // Update history table
    function updateDeliveryHistoryTable(history) {
        const tbody = document.getElementById('deliveryHistory');
        
        if (!history || history.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center">
                        <i class="fas fa-inbox"></i> No delivery notifications sent yet
                    </td>
                </tr>
            `;
            return;
        }
        
        let html = '';
        history.forEach(item => {
            const statusBadge = item.status === 'sent' ? 
                '<span class="status-badge delivered">Sent</span>' : 
                '<span class="status-badge pending">Pending</span>';
            
            html += `
                <tr>
                    <td>#${item.id}</td>
                    <td>
                        <div>${item.recipient_name || 'Customer'}</div>
                        <small class="text-muted">${item.recipient_phone}</small>
                    </td>
                    <td>${item.tracking_number}</td>
                    <td><span class="badge bg-info">${item.message_type}</span></td>
                    <td>${statusBadge}</td>
                    <td><small>${item.sent_at}</small></td>
                </tr>
            `;
        });
        
        tbody.innerHTML = html;
    }

    // Send delivery SMS
    async function sendDeliverySms(e) {
        e.preventDefault();
        
        const trackingNumber = document.getElementById('deliveryTrackingId').value;
        const status = document.getElementById('deliveryStatus').value;
        const message = document.getElementById('deliveryMessage').value;
        const sendToSender = document.getElementById('sendToSender').checked;
        const sendToReceiver = document.getElementById('sendToReceiver').checked;
        
        // Validation
        if (!trackingNumber) {
            showNotification('Please select a courier', 'error');
            return;
        }
        
        if (!status) {
            showNotification('Please select delivery status', 'error');
            return;
        }
        
        // Prepare form data
        const formData = new FormData();
        formData.append('tracking_number', trackingNumber);
        formData.append('delivery_status', status);
        formData.append('delivery_message', message);
        formData.append('send_to_sender', sendToSender ? '1' : '0');
        formData.append('send_to_receiver', sendToReceiver ? '1' : '0');
        
        try {
            // Show loading
            const submitBtn = e.target.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
            submitBtn.disabled = true;
            
            // Send request
            const response = await fetch('send_delivery_sms_new.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            console.log('SMS Response:', data);
            
            if (data.success) {
                // Success notification
                Swal.fire({
                    icon: 'success',
                    title: '✅ Delivery SMS Sent!',
                    html: `
                        <div style="text-align: left; padding: 15px;">
                            <p><strong>Tracking:</strong> #${data.tracking_number}</p>
                            <p><strong>Status:</strong> ${data.status}</p>
                            <p><strong>Message:</strong> ${message.substring(0, 80)}...</p>
                            ${data.responses && data.responses.length > 0 ? `
                                <hr>
                                <p><strong>Sent to:</strong></p>
                                <ul>
                                    ${data.responses.map(r => `<li>${r.recipient}: ✅ Sent</li>`).join('')}
                                </ul>
                            ` : ''}
                        </div>
                    `,
                    confirmButtonText: 'OK'
                });
                
                // Clear form
                e.target.reset();
                
                // Refresh data
                setTimeout(() => {
                    loadDeliveryStats();
                    loadDeliveryCouriers();
                    loadDeliveryHistory();
                }, 1000);
                
            } else {
                showNotification('Error: ' + (data.error || 'Failed to send SMS'), 'error');
            }
            
        } catch (error) {
            console.error('SMS Error:', error);
            showNotification('Network error sending SMS', 'error');
        } finally {
            // Restore button
            const submitBtn = e.target.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        }
    }

    // Reset form
    function resetDeliveryForm() {
        document.getElementById('deliverySmsForm').reset();
        document.getElementById('courierPreview').style.display = 'none';
        document.getElementById('receiverPreview').innerHTML = '<em style="color: #6c757d;">Your message will appear here...</em>';
        document.getElementById('senderPreview').innerHTML = '<em style="color: #6c757d;">Your message will appear here...</em>';
    }

    // Helper functions
    function getDeliveryStatusText(status) {
        const statusMap = {
            'pending': 'Pending',
            'in_transit': 'In Transit',
            'out_for_delivery': 'Out for Delivery',
            'delivered': 'Delivered',
            'failed': 'Failed',
            'delay': 'Delayed'
        };
        return statusMap[status] || status;
    }

    function getDeliveryStatusClass(status) {
        const classMap = {
            'delivered': 'delivered',
            'in_transit': 'in-transit',
            'out_for_delivery': 'in-transit',
            'pending': 'pending',
            'failed': 'cancelled',
            'delay': 'pending'
        };
        return classMap[status] || 'pending';
    }

    // Initialize delivery SMS when section loads
    document.querySelectorAll('.sidebar-link').forEach(link => {
        link.addEventListener('click', function() {
            const sectionId = this.getAttribute('data-section');
            if (sectionId === 'delivery-sms') {
                // Wait for section to load
                setTimeout(() => {
                    console.log('Initializing delivery SMS section...');
                    loadDeliveryStats();
                    loadDeliveryCouriers();
                    loadDeliveryTemplates();
                    loadDeliveryHistory();
                    
                    // Add event listeners
                    document.getElementById('deliveryTrackingId').addEventListener('change', updateCourierPreview);
                    document.getElementById('deliverySmsForm').addEventListener('submit', sendDeliverySms);
                }, 500);
            }
        });
    });

    // Auto-load if already on delivery SMS section
    if (document.getElementById('delivery-sms').classList.contains('active')) {
        setTimeout(() => {
            loadDeliveryStats();
            loadDeliveryCouriers();
            loadDeliveryTemplates();
            loadDeliveryHistory();
        }, 1000);
    }


    // Delivery SMS ke liye dropdown load karega
    async function loadDeliveryCouriersDropdown() {
        try {
            console.log('Loading delivery couriers dropdown...');
            
            const select = document.getElementById('deliveryTrackingId');
            if (!select) {
                console.error('Dropdown element not found!');
                return;
            }
            
            select.innerHTML = '<option value="">Loading couriers from database...</option>';
            
            const response = await fetch('get_delivery_dropdown.php');
            const data = await response.json();
            
            console.log('Dropdown response:', data);
            
            if (data.success && data.couriers.length > 0) {
                select.innerHTML = '<option value="">Select Tracking ID</option>';
                
                // Add each courier to dropdown
                data.couriers.forEach(courier => {
                    const option = document.createElement('option');
                    option.value = courier.tracking_number;
                    option.textContent = courier.display_text;
                    
                    // Store extra data for preview
                    option.dataset.senderName = courier.sender_name;
                    option.dataset.senderPhone = courier.sender_phone;
                    option.dataset.receiverName = courier.receiver_name;
                    option.dataset.receiverPhone = courier.receiver_phone;
                    option.dataset.currentStatus = courier.current_status;
                    option.dataset.statusText = courier.status_text;
                    option.dataset.fromBranch = courier.from_branch;
                    
                    select.appendChild(option);
                });
                
                // Add change event to show courier details
                select.addEventListener('change', function() {
                    updateDeliveryCourierPreview(this);
                });
                
                console.log(`✅ Loaded ${data.couriers.length} couriers for delivery`);
                showNotification(`Loaded ${data.couriers.length} couriers from your branch`, 'success');
                
            } else {
                select.innerHTML = '<option value="">No active couriers found in your branch</option>';
                showNotification('No active couriers available for delivery SMS', 'info');
            }
            
        } catch (error) {
            console.error('❌ Error loading delivery couriers:', error);
            const select = document.getElementById('deliveryTrackingId');
            if (select) {
                select.innerHTML = '<option value="">Error loading couriers</option>';
            }
            showNotification('Error loading couriers from database', 'error');
        }
    }

    // Update courier preview when selected
    function updateDeliveryCourierPreview(selectElement) {
        const selectedOption = selectElement.options[selectElement.selectedIndex];
        const previewDiv = document.getElementById('courierPreview');
        
        if (selectedOption.value) {
            // Show preview section
            previewDiv.style.display = 'block';
            
            // Update preview fields
            document.getElementById('previewSender').textContent = selectedOption.dataset.senderName || 'N/A';
            document.getElementById('previewSenderPhone').textContent = selectedOption.dataset.senderPhone || 'N/A';
            document.getElementById('previewReceiver').textContent = selectedOption.dataset.receiverName || 'N/A';
            document.getElementById('previewReceiverPhone').textContent = selectedOption.dataset.receiverPhone || 'N/A';
            
            // Update status badge
            const status = selectedOption.dataset.currentStatus || 'pending';
            const statusText = selectedOption.dataset.statusText || 'Pending';
            const statusClass = getStatusClass(status);
            
            const statusBadge = document.getElementById('previewCurrentStatus');
            statusBadge.textContent = statusText;
            statusBadge.className = `status-badge ${statusClass}`;
            
            // Update message preview
            updateDeliveryMessagePreview();
            
        } else {
            // Hide preview if no courier selected
            previewDiv.style.display = 'none';
        }
    }

    // Helper function for status class
    function getStatusClass(status) {
        const classMap = {
            'delivered': 'delivered',
            'in_transit': 'in-transit',
            'out_for_delivery': 'in-transit',
            'pending': 'pending',
            'at_branch': 'pending',
            'failed': 'cancelled',
            'cancelled': 'cancelled'
        };
        return classMap[status] || 'pending';
    }


    // Branch Status section ke liye
    async function loadBranchStatus() {
        try {
            console.log('Loading branch status...');
            
            const response = await fetch('update_branch_status.php');
            const data = await response.json();
            
            if (data.success) {
                // 1. Update branch info
                document.getElementById('branchName').textContent = data.branch_info.branch_name || 'N/A';
                document.getElementById('branchCity').textContent = data.branch_info.city || 'N/A';
                
                // 2. Update stats cards
                document.getElementById('branchTotalShipments').textContent = data.stats.total_last_30 || 0;
                document.getElementById('branchDeliveredCount').textContent = data.stats.delivered_last_30 || 0;
                document.getElementById('branchInTransitCount').textContent = data.stats.in_transit || 0;
                document.getElementById('branchPendingCount').textContent = data.stats.pending || 0;
                
                // 3. Create chart
                createBranchPerformanceChart(data.chart_data);
                
                console.log('✅ Branch status loaded successfully');
            } else {
                console.error('❌ Error in branch status:', data.error);
                showNotification('Error loading branch status', 'error');
            }
            
        } catch (error) {
            console.error('❌ Error loading branch status:', error);
            showNotification('Network error loading branch status', 'error');
        }
    }

    // Create performance chart
    function createBranchPerformanceChart(chartData) {
        const ctx = document.getElementById('branchPerformanceChart');
        if (!ctx) return;
        
        // Destroy existing chart if any
        if (window.branchChart instanceof Chart) {
            window.branchChart.destroy();
        }
        
        window.branchChart = new Chart(ctx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: chartData.dates || ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'Total Shipments',
                    data: chartData.totals || [0, 0, 0, 0, 0, 0, 0],
                    backgroundColor: '#4361ee',
                    borderColor: '#4361ee',
                    borderWidth: 1
                }, {
                    label: 'Delivered',
                    data: chartData.delivered || [0, 0, 0, 0, 0, 0, 0],
                    backgroundColor: '#4cc9f0',
                    borderColor: '#4cc9f0',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Number of Shipments'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Date'
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Daily Branch Performance'
                    }
                }
            }
        });
    }


    // ==================== DELIVERY SMS FUNCTIONS ====================

    // Initialize Delivery SMS when section loads
    async function initializeDeliverySMS() {
        console.log('🚚 Initializing Delivery SMS...');
        
        try {
            showNotification('Loading delivery SMS...', 'info');
            
            // 1. Load delivery stats
            await loadDeliveryStats();
            
            // 2. Load couriers dropdown
            await loadDeliveryCouriersDropdown();
            
            // 3. Load delivery history
            await loadDeliveryHistory();
            
            // 4. Load templates
            await loadDeliveryTemplates();
            
            showNotification('Delivery SMS loaded successfully!', 'success');
            
        } catch (error) {
            console.error('Delivery SMS initialization error:', error);
            showNotification('Error loading delivery SMS', 'error');
        }
    }

    // Load delivery stats
    async function loadDeliveryStats() {
        try {
            const response = await fetch('get_delivery_stats_new.php');
            const data = await response.json();
            
            if (data.success) {
                // Update all stats cards
                document.getElementById('todayDeliveries').textContent = data.today_deliveries;
                document.getElementById('pendingDelivery').textContent = data.pending_delivery;
                document.getElementById('outForDelivery').textContent = data.out_for_delivery;
                document.getElementById('deliverySuccessRate').textContent = data.delivery_success_rate;
                
                // Animate the numbers
                animateNumberUpdate('todayDeliveries', data.today_deliveries);
                animateNumberUpdate('pendingDelivery', data.pending_delivery);
                
            } else {
                console.error('Stats error:', data.error);
            }
        } catch (error) {
            console.error('Error loading delivery stats:', error);
        }
    }

    // Load couriers for dropdown
    async function loadDeliveryCouriersDropdown() {
        try {
            const select = document.getElementById('deliveryTrackingId');
            select.innerHTML = '<option value="">Loading couriers...</option>';
            
            const response = await fetch('get_delivery_dropdown.php');
            const data = await response.json();
            
            if (data.success && data.couriers.length > 0) {
                select.innerHTML = '<option value="">Select Tracking ID</option>';
                
                // Add each courier to dropdown
                data.couriers.forEach(courier => {
                    const option = document.createElement('option');
                    option.value = courier.tracking_number;
                    option.textContent = courier.display_text;
                    
                    // Store extra data for preview
                    option.dataset.senderName = courier.sender_name;
                    option.dataset.senderPhone = courier.sender_phone;
                    option.dataset.receiverName = courier.receiver_name;
                    option.dataset.receiverPhone = courier.receiver_phone;
                    option.dataset.currentStatus = courier.current_status;
                    option.dataset.statusText = courier.status_text;
                    option.dataset.fromBranch = courier.from_branch;
                    option.dataset.toBranch = courier.to_branch;
                    
                    select.appendChild(option);
                });
                
                // Add change event to show courier details
                select.addEventListener('change', updateCourierPreview);
                
                console.log(`✅ Loaded ${data.couriers.length} couriers for delivery`);
                
            } else {
                select.innerHTML = '<option value="">No active couriers found</option>';
            }
        } catch (error) {
            console.error('Error loading couriers:', error);
            const select = document.getElementById('deliveryTrackingId');
            select.innerHTML = '<option value="">Error loading couriers</option>';
        }
    }

    // Update courier preview
    function updateCourierPreview() {
        const select = document.getElementById('deliveryTrackingId');
        const selectedOption = select.options[select.selectedIndex];
        const previewDiv = document.getElementById('courierPreview');
        
        if (selectedOption.value) {
            // Show preview section
            previewDiv.style.display = 'block';
            
            // Update preview fields
            document.getElementById('previewSender').textContent = selectedOption.dataset.senderName || 'N/A';
            document.getElementById('previewSenderPhone').textContent = selectedOption.dataset.senderPhone || 'N/A';
            document.getElementById('previewReceiver').textContent = selectedOption.dataset.receiverName || 'N/A';
            document.getElementById('previewReceiverPhone').textContent = selectedOption.dataset.receiverPhone || 'N/A';
            
            // Update status badge
            const status = selectedOption.dataset.currentStatus || 'pending';
            const statusText = selectedOption.dataset.statusText || 'Pending';
            const statusClass = getStatusClass(status);
            
            const statusBadge = document.getElementById('previewCurrentStatus');
            statusBadge.textContent = statusText;
            statusBadge.className = `status-badge ${statusClass}`;
            
            // Update message preview based on selected status
            const statusSelect = document.getElementById('deliveryStatus');
            if (statusSelect.value) {
                updateDeliveryPreview();
            }
            
        } else {
            // Hide preview if no courier selected
            previewDiv.style.display = 'none';
        }
    }

    // Update delivery message preview
    function updateDeliveryPreview() {
        const status = document.getElementById('deliveryStatus').value;
        const trackingSelect = document.getElementById('deliveryTrackingId');
        const selectedOption = trackingSelect.options[trackingSelect.selectedIndex];
        const trackingNumber = selectedOption?.value || 'TRACKING_NUMBER';
        
        const customMessage = document.getElementById('deliveryMessage').value;
        
        let message = customMessage;
        
        // If no custom message, generate from template
        if (!message.trim() && status && trackingNumber) {
            message = generateDeliveryMessage(trackingNumber, status);
        }
        
        // Update preview boxes
        document.getElementById('receiverPreview').textContent = message || 'No message to preview';
        document.getElementById('senderPreview').textContent = message || 'No message to preview';
    }

    // Generate delivery message template
    function generateDeliveryMessage(trackingNumber, status) {
        const templates = {
            'out_for_delivery': `Dear Customer,\n\nYour courier #${trackingNumber} is out for delivery today. Please keep your phone handy.\n\nDelivery time: 10 AM - 6 PM\n\n- CourierPro`,
            'delivered': `Dear Customer,\n\nGreat news! Your courier #${trackingNumber} has been successfully delivered to the recipient.\n\nThank you for using CourierPro services!\n\n- CourierPro`,
            'in_transit': `Dear Customer,\n\nYour courier #${trackingNumber} is in transit to the destination branch. Expected arrival: within 24-48 hours.\n\n- CourierPro`,
            'delay': `Dear Customer,\n\nWe regret to inform you that your courier #${trackingNumber} is experiencing a slight delay due to unforeseen circumstances. We'll update you as soon as it's back on track.\n\n- CourierPro`,
            'failed': `Dear Customer,\n\nDelivery attempt failed for courier #${trackingNumber}. We will try again tomorrow.\n\n- CourierPro`
        };
        
        return templates[status] || `Update for courier #${trackingNumber}: ${status}\n\n- CourierPro`;
    }

    // Load delivery templates
    async function loadDeliveryTemplates() {
        try {
            const response = await fetch('get_delivery_templates.php');
            const data = await response.json();
            
            if (data.success) {
                const select = document.getElementById('smsTemplateSelect');
                select.innerHTML = '<option value="">Custom Message</option>';
                
                data.templates.forEach(template => {
                    const option = document.createElement('option');
                    option.value = template.type;
                    option.textContent = `${template.name} (${template.type})`;
                    option.dataset.message = template.message;
                    select.appendChild(option);
                });
            }
        } catch (error) {
            console.error('Error loading templates:', error);
        }
    }

    // Apply template
    function applyDeliveryTemplate() {
        const templateSelect = document.getElementById('smsTemplateSelect');
        const selectedOption = templateSelect.options[templateSelect.selectedIndex];
        const trackingSelect = document.getElementById('deliveryTrackingId');
        const trackingNumber = trackingSelect.value;
        
        if (!trackingNumber) {
            showNotification('Please select a courier first', 'warning');
            return;
        }
        
        if (selectedOption.dataset.message) {
            let message = selectedOption.dataset.message;
            message = message.replace(/#TRACKING_NUMBER#/g, trackingNumber);
            document.getElementById('deliveryMessage').value = message;
            updateDeliveryPreview();
            showNotification(`Template "${selectedOption.textContent}" applied`, 'success');
        }
    }

    // Load delivery history
    async function loadDeliveryHistory() {
        try {
            const response = await fetch('get_delivery_history_new.php');
            const data = await response.json();
            
            if (data.success) {
                updateDeliveryHistoryTable(data.history);
            }
        } catch (error) {
            console.error('Error loading history:', error);
        }
    }

    // Update delivery history table
    function updateDeliveryHistoryTable(history) {
        const tbody = document.getElementById('deliveryHistory');
        
        if (!history || history.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center">
                        <div class="p-4">
                            <i class="fas fa-inbox fa-2x text-muted mb-3"></i>
                            <p class="text-muted">No delivery notifications sent yet</p>
                        </div>
                    </td>
                </tr>
            `;
            return;
        }
        
        let html = '';
        history.forEach(item => {
            const statusBadge = item.status === 'sent' ? 
                '<span class="status-badge delivered">✅ Sent</span>' : 
                '<span class="status-badge pending">⏳ Pending</span>';
            
            html += `
                <tr>
                    <td><strong>#${item.id}</strong></td>
                    <td>
                        <div class="font-weight-bold">${item.recipient_name}</div>
                        <small class="text-muted">${item.recipient_phone}</small>
                    </td>
                    <td>${item.message}</td>
                    <td><span class="badge bg-info">${item.message_type}</span></td>
                    <td>${statusBadge}</td>
                    <td>
                        <small class="text-muted">
                            ${item.created_at}
                        </small>
                    </td>
                </tr>
            `;
        });
        
        tbody.innerHTML = html;
    }

    // Send delivery SMS
    async function sendDeliverySms(e) {
        e.preventDefault();
        
        const trackingNumber = document.getElementById('deliveryTrackingId').value;
        const status = document.getElementById('deliveryStatus').value;
        const message = document.getElementById('deliveryMessage').value;
        const sendToSender = document.getElementById('sendToSender').checked;
        const sendToReceiver = document.getElementById('sendToReceiver').checked;
        
        // Validation
        if (!trackingNumber) {
            showNotification('Please select a courier', 'error');
            return;
        }
        
        if (!status) {
            showNotification('Please select delivery status', 'error');
            return;
        }
        
        if (!sendToSender && !sendToReceiver) {
            showNotification('Please select at least one recipient', 'error');
            return;
        }
        
        if (!message.trim()) {
            showNotification('Please enter a message', 'error');
            return;
        }
        
        // Prepare form data
        const formData = new FormData();
        formData.append('tracking_number', trackingNumber);
        formData.append('delivery_status', status);
        formData.append('delivery_message', message);
        formData.append('send_to_sender', sendToSender ? '1' : '0');
        formData.append('send_to_receiver', sendToReceiver ? '1' : '0');
        
        try {
            // Show loading
            const submitBtn = e.target.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
            submitBtn.disabled = true;
            
            // Send request
            const response = await fetch('send_delivery_sms_new.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Success notification
                Swal.fire({
                    icon: 'success',
                    title: '✅ SMS Sent Successfully!',
                    html: `
                        <div style="text-align: left; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                            <p><strong>📦 Tracking:</strong> #${trackingNumber}</p>
                            <p><strong>📊 Status:</strong> ${status}</p>
                            <p><strong>✉️ Message:</strong> ${message.substring(0, 80)}...</p>
                            <hr>
                            <p><strong>📱 Sent to:</strong></p>
                            <ul style="text-align: left; padding-left: 20px;">
                                ${data.responses.map(r => 
                                    `<li>${r.recipient} (${r.phone}): ${r.success ? '✅ Sent' : '❌ Failed'}</li>`
                                ).join('')}
                            </ul>
                        </div>
                    `,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#10b981',
                    didClose: () => {
                        // Clear form
                        document.getElementById('deliverySmsForm').reset();
                        document.getElementById('courierPreview').style.display = 'none';
                        
                        // Refresh data
                        setTimeout(() => {
                            loadDeliveryStats();
                            loadDeliveryCouriersDropdown();
                            loadDeliveryHistory();
                        }, 1000);
                    }
                });
                
            } else {
                Swal.fire({
                    icon: 'error',
                    title: '❌ Failed to Send SMS',
                    text: data.error || 'Unknown error occurred',
                    confirmButtonText: 'Try Again'
                });
            }
            
        } catch (error) {
            console.error('Error sending SMS:', error);
            Swal.fire({
                icon: 'error',
                title: '🌐 Network Error',
                text: 'Please check your connection and try again',
                confirmButtonText: 'OK'
            });
        } finally {
            // Restore button
            const submitBtn = e.target.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        }
    }

    // Reset delivery form
    function resetDeliveryForm() {
        document.getElementById('deliverySmsForm').reset();
        document.getElementById('courierPreview').style.display = 'none';
        document.getElementById('receiverPreview').textContent = 'Your message will appear here...';
        document.getElementById('senderPreview').textContent = 'Your message will appear here...';
    }

    // Helper functions
    function getStatusClass(status) {
        const classMap = {
            'delivered': 'delivered',
            'in_transit': 'in-transit',
            'out_for_delivery': 'in-transit',
            'pending': 'pending',
            'at_branch': 'pending',
            'failed': 'cancelled',
            'cancelled': 'cancelled',
            'returned': 'cancelled'
        };
        return classMap[status] || 'pending';
    }

    function animateNumberUpdate(elementId, newValue) {
        const element = document.getElementById(elementId);
        if (!element) return;
        
        const oldValue = parseInt(element.textContent) || 0;
        if (oldValue === newValue) return;
        
        element.style.transform = 'scale(1.2)';
        element.style.color = newValue > oldValue ? '#10b981' : '#f59e0b';
        element.textContent = newValue;
        
        setTimeout(() => {
            element.style.transform = 'scale(1)';
            element.style.color = '';
        }, 500);
    }

    // Setup event listeners for Delivery SMS section
    function setupDeliverySmsEventListeners() {
        // Form submission
        const deliveryForm = document.getElementById('deliverySmsForm');
        if (deliveryForm) {
            deliveryForm.addEventListener('submit', sendDeliverySms);
        }
        
        // Status change
        const statusSelect = document.getElementById('deliveryStatus');
        if (statusSelect) {
            statusSelect.addEventListener('change', updateDeliveryPreview);
        }
        
        // Message input
        const messageTextarea = document.getElementById('deliveryMessage');
        if (messageTextarea) {
            messageTextarea.addEventListener('input', updateDeliveryPreview);
        }
        
        // Template select
        const templateSelect = document.getElementById('smsTemplateSelect');
        if (templateSelect) {
            templateSelect.addEventListener('change', applyDeliveryTemplate);
        }
        
        // Refresh button
        const refreshBtn = document.querySelector('button[onclick="loadDeliveryCouriersDropdown()"]');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', function(e) {
                e.preventDefault();
                loadDeliveryCouriersDropdown();
            });
        }
    }

    // Initialize when Delivery SMS section is shown
    document.addEventListener('DOMContentLoaded', function() {
        // When Delivery SMS link is clicked
        document.querySelectorAll('.sidebar-link[data-section="delivery-sms"]').forEach(link => {
            link.addEventListener('click', function() {
                setTimeout(() => {
                    initializeDeliverySMS();
                    setupDeliverySmsEventListeners();
                }, 500);
            });
        });
        
        // If already on Delivery SMS section
        if (document.getElementById('delivery-sms').classList.contains('active')) {
            setTimeout(() => {
                initializeDeliverySMS();
                setupDeliverySmsEventListeners();
            }, 1000);
        }
    });

    // Call initialization when delivery SMS section is shown
    document.addEventListener('DOMContentLoaded', function() {
        // Delivery SMS section pe click karne par
        document.querySelectorAll('.sidebar-link').forEach(link => {
            link.addEventListener('click', function() {
                const sectionId = this.getAttribute('data-section');
                if (sectionId === 'delivery-sms') {
                    setTimeout(() => {
                        initializeDeliverySMS();
                    }, 300);
                }
            });
        });
        
        // Agar already delivery SMS section par hain
        if (document.getElementById('delivery-sms').classList.contains('active')) {
            setTimeout(() => {
                initializeDeliverySMS();
            }, 1000);
        }
    });


    // Delivery SMS initialization
    async function initializeDeliverySMS() {
        console.log('🚚 Initializing Delivery SMS...');
        
        try {
            // 1. Load delivery stats
            await loadDeliveryStats();
            
            // 2. Load couriers dropdown
            await loadDeliveryCouriersDropdown();
            
            // 3. Load delivery history
            await loadDeliveryHistory();
            
            // 4. Load templates
            await loadDeliveryTemplates();
            
            // 5. Setup event listeners
            setupDeliveryEventListeners();
            
            console.log('✅ Delivery SMS initialized successfully');
            
        } catch (error) {
            console.error('❌ Delivery SMS initialization error:', error);
        }
    }

    // Event listeners setup
    function setupDeliveryEventListeners() {
        // 1. Tracking dropdown change
        const trackingSelect = document.getElementById('deliveryTrackingId');
        if (trackingSelect) {
            trackingSelect.addEventListener('change', function() {
                updateDeliveryCourierPreview(this);
            });
        }
        
        // 2. Status change
        const statusSelect = document.getElementById('deliveryStatus');
        if (statusSelect) {
            statusSelect.addEventListener('change', function() {
                updateDeliveryMessagePreview();
            });
        }
        
        // 3. Custom message input
        const messageTextarea = document.getElementById('deliveryMessage');
        if (messageTextarea) {
            messageTextarea.addEventListener('input', function() {
                updateDeliveryMessagePreview();
            });
        }
        
        // 4. Form submission
        const deliveryForm = document.getElementById('deliverySmsForm');
        if (deliveryForm) {
            deliveryForm.addEventListener('submit', handleDeliverySmsForm);
        }
    }

    // Form submission handler
    async function handleDeliverySmsForm(e) {
        e.preventDefault();
        await sendDeliverySms();
    }

    // Load delivery couriers for dropdown
    async function loadDeliveryCouriersDropdown() {
        try {
            const select = document.getElementById('deliveryTrackingId');
            if (!select) return;
            
            select.innerHTML = '<option value="">Loading couriers...</option>';
            
            const response = await fetch('get_delivery_dropdown.php');
            const data = await response.json();
            
            if (data.success && data.couriers.length > 0) {
                select.innerHTML = '<option value="">Select Tracking ID</option>';
                
                data.couriers.forEach(courier => {
                    const option = document.createElement('option');
                    option.value = courier.tracking_number;
                    option.textContent = courier.display_text;
                    
                    // Store data for preview
                    option.dataset.senderName = courier.sender_name;
                    option.dataset.senderPhone = courier.sender_phone;
                    option.dataset.receiverName = courier.receiver_name;
                    option.dataset.receiverPhone = courier.receiver_phone;
                    option.dataset.currentStatus = courier.current_status;
                    option.dataset.statusText = courier.status_text;
                    
                    select.appendChild(option);
                });
                
                showNotification(`Loaded ${data.couriers.length} active couriers`, 'success');
            } else {
                select.innerHTML = '<option value="">No active couriers found</option>';
                showNotification('No active couriers available', 'info');
            }
        } catch (error) {
            console.error('Error loading couriers:', error);
            showNotification('Error loading couriers', 'error');
        }
    }

    // Update courier preview
    function updateDeliveryCourierPreview(selectElement) {
        const selectedOption = selectElement.options[selectElement.selectedIndex];
        const previewDiv = document.getElementById('courierPreview');
        
        if (selectedOption.value) {
            // Show preview
            previewDiv.style.display = 'block';
            
            // Update fields
            document.getElementById('previewSender').textContent = selectedOption.dataset.senderName || 'N/A';
            document.getElementById('previewSenderPhone').textContent = selectedOption.dataset.senderPhone || 'N/A';
            document.getElementById('previewReceiver').textContent = selectedOption.dataset.receiverName || 'N/A';
            document.getElementById('previewReceiverPhone').textContent = selectedOption.dataset.receiverPhone || 'N/A';
            
            // Update status badge
            const status = selectedOption.dataset.currentStatus || 'pending';
            const statusText = selectedOption.dataset.statusText || 'Pending';
            const statusClass = getStatusClass(status);
            
            const statusBadge = document.getElementById('previewCurrentStatus');
            statusBadge.textContent = statusText;
            statusBadge.className = `status-badge ${statusClass}`;
            
            // Update message preview
            updateDeliveryMessagePreview();
        } else {
            previewDiv.style.display = 'none';
        }
    }

    // Update message preview
    function updateDeliveryMessagePreview() {
        const message = document.getElementById('deliveryMessage').value;
        const trackingSelect = document.getElementById('deliveryTrackingId');
        const selectedOption = trackingSelect.options[trackingSelect.selectedIndex];
        
        if (message.trim()) {
            document.getElementById('receiverPreview').textContent = message;
            document.getElementById('senderPreview').textContent = message;
        } else {
            const defaultMessage = `Dear Customer,\n\nYour courier #${selectedOption?.value || 'TRACKING'} is ${document.getElementById('deliveryStatus').value || 'pending'}.\n\n- CourierPro`;
            document.getElementById('receiverPreview').textContent = defaultMessage;
            document.getElementById('senderPreview').textContent = defaultMessage;
        }
    }

    // Send delivery SMS
    async function sendDeliverySms() {
        const trackingNumber = document.getElementById('deliveryTrackingId').value;
        const status = document.getElementById('deliveryStatus').value;
        const message = document.getElementById('deliveryMessage').value;
        const sendToSender = document.getElementById('sendToSender').checked;
        const sendToReceiver = document.getElementById('sendToReceiver').checked;
        
        // Validation
        if (!trackingNumber) {
            showNotification('Please select a courier', 'error');
            return;
        }
        
        if (!status) {
            showNotification('Please select delivery status', 'error');
            return;
        }
        
        // Prepare form data
        const formData = new FormData();
        formData.append('tracking_number', trackingNumber);
        formData.append('delivery_status', status);
        formData.append('delivery_message', message);
        formData.append('send_to_sender', sendToSender ? '1' : '0');
        formData.append('send_to_receiver', sendToReceiver ? '1' : '0');
        
        try {
            // Show loading
            const submitBtn = document.querySelector('#deliverySmsForm button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
            submitBtn.disabled = true;
            
            // Send request
            const response = await fetch('send_delivery_sms.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: '✅ SMS Sent Successfully!',
                    html: `
                        <div style="text-align: left;">
                            <p><strong>Tracking:</strong> #${trackingNumber}</p>
                            <p><strong>Status:</strong> ${status}</p>
                            <p><strong>Message:</strong> ${message.substring(0, 100)}...</p>
                        </div>
                    `,
                    confirmButtonText: 'OK'
                });
                
                // Clear form
                document.getElementById('deliverySmsForm').reset();
                document.getElementById('courierPreview').style.display = 'none';
                
                // Refresh data
                setTimeout(() => {
                    loadDeliveryCouriersDropdown();
                    loadDeliveryHistory();
                }, 1000);
                
            } else {
                showNotification('Error: ' + data.error, 'error');
            }
            
        } catch (error) {
            console.error('Error:', error);
            showNotification('Network error', 'error');
        } finally {
            // Restore button
            const submitBtn = document.querySelector('#deliverySmsForm button[type="submit"]');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    }

    // Call initialization when delivery SMS section is shown
    document.addEventListener('DOMContentLoaded', function() {
        // Delivery SMS section pe click karne par
        document.querySelectorAll('.sidebar-link').forEach(link => {
            link.addEventListener('click', function() {
                const sectionId = this.getAttribute('data-section');
                if (sectionId === 'delivery-sms') {
                    setTimeout(() => {
                        initializeDeliverySMS();
                    }, 300);
                }
            });
        });
        
        // Agar already delivery SMS section par hain
        if (document.getElementById('delivery-sms').classList.contains('active')) {
            setTimeout(() => {
                initializeDeliverySMS();
            }, 1000);
        }
    });

    // ✅ BRANCH REPORT JS IMPROVEMENTS

    // Branch report charts initialize
    async function initBranchReportCharts() {
        try {
            console.log('📊 Initializing branch report charts...');
            
            // Revenue Chart
            const revenueCtx = document.getElementById('revenueChart');
            if (revenueCtx) {
                const revenueChart = new Chart(revenueCtx.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: <?php echo json_encode(array_column($daily_data, 'date')); ?>,
                        datasets: [{
                            label: 'Daily Revenue (PKR)',
                            data: <?php echo json_encode(array_column($daily_data, 'revenue')); ?>,
                            borderColor: '#4361ee',
                            backgroundColor: 'rgba(67, 97, 238, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#4361ee',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointRadius: 5,
                            pointHoverRadius: 8
                        }, {
                            label: 'Collected Revenue (PKR)',
                            data: <?php echo json_encode(array_column($daily_data, 'collected')); ?>,
                            borderColor: '#4CAF50',
                            backgroundColor: 'rgba(76, 175, 80, 0.1)',
                            borderWidth: 2,
                            fill: false,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    font: {
                                        size: 12
                                    }
                                }
                            },
                            title: {
                                display: true,
                                text: 'Revenue Trends Over Time',
                                font: {
                                    size: 16,
                                    weight: 'bold'
                                }
                            },
                            tooltip: {
                                mode: 'index',
                                intersect: false,
                                backgroundColor: 'rgba(0, 0, 0, 0.7)',
                                titleFont: {
                                    size: 14
                                },
                                bodyFont: {
                                    size: 13
                                },
                                padding: 12
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(0, 0, 0, 0.05)'
                                },
                                ticks: {
                                    callback: function(value) {
                                        return 'PKR ' + value.toLocaleString();
                                    }
                                }
                            },
                            x: {
                                grid: {
                                    color: 'rgba(0, 0, 0, 0.05)'
                                }
                            }
                        },
                        interaction: {
                            intersect: false,
                            mode: 'nearest'
                        }
                    }
                });
            }
            
            // Status Distribution Pie Chart
            const statusCtx = document.getElementById('statusChart');
            if (statusCtx) {
                const statusChart = new Chart(statusCtx.getContext('2d'), {
                    type: 'pie',
                    data: {
                        labels: <?php echo json_encode(array_map(function($item) {
                            return ucwords(str_replace('_', ' ', $item['current_status']));
                        }, $status_data)); ?>,
                        datasets: [{
                            data: <?php echo json_encode(array_column($status_data, 'count')); ?>,
                            backgroundColor: [
                                '#4361ee', // Primary - Blue
                                '#4CAF50', // Success - Green
                                '#2196F3', // Info - Light Blue
                                '#FF9800', // Warning - Orange
                                '#F44336', // Danger - Red
                                '#9C27B0', // Purple
                                '#607D8B'  // Gray
                            ],
                            borderWidth: 3,
                            borderColor: '#fff',
                            hoverOffset: 15
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: {
                                    padding: 20,
                                    font: {
                                        size: 12
                                    }
                                }
                            },
                            title: {
                                display: true,
                                text: 'Shipment Status Distribution',
                                font: {
                                    size: 16,
                                    weight: 'bold'
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const label = context.label || '';
                                        const value = context.raw || 0;
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const percentage = Math.round((value / total) * 100);
                                        return `${label}: ${value} (${percentage}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            }
            
            console.log('✅ Charts initialized successfully');
        } catch (error) {
            console.error('❌ Error initializing charts:', error);
        }
    }

    // Refresh report function
    async function refreshReport() {
        try {
            showNotification('🔄 Refreshing branch report...', 'info');
            
            const form = document.getElementById('reportFiltersForm');
            const formData = new FormData(form);
            
            // Add loading state
            const refreshBtn = document.querySelector('button[onclick="refreshReport()"]');
            const originalText = refreshBtn.innerHTML;
            refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Refreshing...';
            refreshBtn.disabled = true;
            
            const response = await fetch('get_branch_report.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Update stats cards
                updateBranchStats(data.stats);
                
                // Update charts
                updateCharts(data.chart_data);
                
                // Update table
                updateShipmentsTable(data.shipments);
                
                showNotification('✅ Branch report refreshed!', 'success');
            } else {
                showNotification('❌ ' + data.error, 'error');
            }
            
        } catch (error) {
            console.error('Refresh error:', error);
            showNotification('❌ Error refreshing report', 'error');
        } finally {
            // Restore button
            const refreshBtn = document.querySelector('button[onclick="refreshReport()"]');
            refreshBtn.innerHTML = originalText;
            refreshBtn.disabled = false;
        }
    }

    // Update stats function
    function updateBranchStats(stats) {
        // Animate number updates
        animateNumberUpdate('branchTotalShipments', stats.total_couriers);
        animateNumberUpdate('branchDeliveredCount', stats.delivered);
        animateNumberUpdate('branchInTransitCount', stats.in_transit);
        animateNumberUpdate('branchPendingCount', stats.pending);
        
        // Today's activity
        animateNumberUpdate('todayPickups', stats.today_pickups);
        animateNumberUpdate('todayDeliveries', stats.today_deliveries);
        
        // Format revenue
        document.getElementById('todayRevenue').textContent = 
            'PKR ' + parseFloat(stats.today_revenue || 0).toFixed(2);
        
        // Add pulse animation
        document.getElementById('todayActivity').classList.add('animate__animated', 'animate__pulse');
        setTimeout(() => {
            document.getElementById('todayActivity').classList.remove('animate__animated', 'animate__pulse');
        }, 1000);
    }

    // Animate number updates
    function animateNumberUpdate(elementId, newValue) {
        const element = document.getElementById(elementId);
        if (!element) return;
        
        const oldValue = parseInt(element.textContent.replace(/,/g, '')) || 0;
        
        if (oldValue !== newValue) {
            element.classList.add('animate__animated', 'animate__bounceIn');
            
            // Format number with commas
            element.textContent = newValue.toLocaleString();
            
            // Color coding
            if (newValue > oldValue) {
                element.style.color = '#4CAF50'; // Green for increase
            } else if (newValue < oldValue) {
                element.style.color = '#F44336'; // Red for decrease
            }
            
            setTimeout(() => {
                element.classList.remove('animate__animated', 'animate__bounceIn');
                element.style.color = '';
            }, 1000);
        }
    }

    // Export to CSV with better formatting
    function exportToCSV() {
        try {
            const csv = [];
            
            // Report header
            csv.push('Branch Performance Report');
            csv.push(`Branch: ${document.getElementById('branchName').textContent}`);
            csv.push(`City: ${document.getElementById('branchCity').textContent}`);
            csv.push(`Period: ${document.getElementById('reportPeriod').textContent}`);
            csv.push(`Generated: ${new Date().toLocaleString()}`);
            csv.push('');
            
            // Summary stats
            csv.push('SUMMARY STATISTICS');
            csv.push('Metric,Value');
            csv.push(`Total Shipments,${document.getElementById('branchTotalShipments').textContent}`);
            csv.push(`Delivered,${document.getElementById('branchDeliveredCount').textContent}`);
            csv.push(`In Transit,${document.getElementById('branchInTransitCount').textContent}`);
            csv.push(`Pending,${document.getElementById('branchPendingCount').textContent}`);
            csv.push('');
            
            // Shipment details
            csv.push('RECENT SHIPMENTS');
            csv.push('Tracking ID,Sender,Receiver,From Branch,To Branch,Status,Charges (PKR),Date');
            
            <?php foreach ($recent_shipments as $shipment): ?>
            csv.push(`"<?php echo $shipment['tracking_number']; ?>","<?php echo addslashes($shipment['sender_name']); ?>","<?php echo addslashes($shipment['receiver_name']); ?>","<?php echo addslashes($shipment['from_branch']); ?>","<?php echo addslashes($shipment['to_branch']); ?>","<?php echo $shipment['current_status']; ?>","<?php echo $shipment['charges']; ?>","<?php echo date('d M Y', strtotime($shipment['created_at'])); ?>"`);
            <?php endforeach; ?>
            
            // Create and download CSV
            const csvContent = csv.join('\n');
            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            
            if (navigator.msSaveBlob) {
                // For IE
                navigator.msSaveBlob(blob, `branch_report_${new Date().toISOString().split('T')[0]}.csv`);
            } else {
                // For modern browsers
                const url = URL.createObjectURL(blob);
                link.href = url;
                link.setAttribute('download', `branch_report_${new Date().toISOString().split('T')[0]}.csv`);
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                URL.revokeObjectURL(url);
            }
            
            showNotification('✅ Report exported as CSV!', 'success');
            
        } catch (error) {
            console.error('Export error:', error);
            showNotification('❌ Error exporting CSV', 'error');
        }
    }

    // Initialize when page loads
    document.addEventListener('DOMContentLoaded', function() {
        // Check if we're on branch-status section
        const branchStatusSection = document.getElementById('branch-status');
        if (branchStatusSection && branchStatusSection.classList.contains('active')) {
            // Initialize charts
            setTimeout(() => {
                initBranchReportCharts();
            }, 500);
            
            // Auto-refresh every 2 minutes
            setInterval(() => {
                if (document.getElementById('branch-status').classList.contains('active')) {
                    refreshReport();
                }
            }, 120000); // 2 minutes
        }
    });






    // Update form submission handler
document.getElementById('reportForm').addEventListener('submit', handleReport);

async function handleReport(e) {
    e.preventDefault();
    
    // Collect form data
    const formData = {
        report_type: document.getElementById('reportType').value,
        format: document.getElementById('reportFormat').value,
        start_date: document.getElementById('startDate').value,
        end_date: document.getElementById('endDate').value,
        city: document.getElementById('city').value || 'all',
        courier_type: document.getElementById('courierType').value || 'all'
    };
    
    // Validation
    if (!formData.report_type || !formData.format) {
        showNotification('Please select report type and format', 'error');
        return;
    }
    
    // Show loading
    showNotification('Generating report...', 'info');
    
    try {
        const response = await fetch('download_report.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData)
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Show success and trigger download
            showNotification('Report generated successfully!', 'success');
            
            // Trigger download
            setTimeout(() => {
                window.open(data.download_url, '_blank');
            }, 1000);
            
            // Refresh reports history
            loadReportsHistory();
            
        } else {
            showNotification('Error: ' + data.message, 'error');
        }
        
    } catch (error) {
        console.error('Error:', error);
        showNotification('Network error occurred', 'error');
    }
}

// Load reports history
async function loadReportsHistory() {
    try {
        const response = await fetch('get_reports_history.php');
        const data = await response.json();
        
        if (data.success) {
            updateReportsTable(data.reports);
        }
    } catch (error) {
        console.error('Error loading reports history:', error);
    }
}

// Update reports table
function updateReportsTable(reports) {
    const tbody = document.querySelector('#reportsTable tbody');
    
    if (!reports || reports.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="5" class="text-center">
                    <div style="padding: 20px;">
                        <i class="fas fa-file-download" style="font-size: 48px; color: #ccc;"></i>
                        <p style="color: var(--text-light); margin-top: 10px;">No reports generated yet</p>
                    </div>
                </td>
            </tr>
        `;
        return;
    }
    
    let html = '';
    reports.forEach(report => {
        html += `
            <tr>
                <td>${report.report_name}</td>
                <td>${report.type}</td>
                <td>${report.generated_date}</td>
                <td>
                    <span class="badge bg-primary">${report.format}</span>
                </td>
                <td>
                    <button class="btn btn-primary btn-sm" onclick="window.open('${report.download_url}', '_blank')">
                        <i class="fas fa-download"></i> Download
                    </button>
                </td>
            </tr>
        `;
    });
    
    tbody.innerHTML = html;
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Load reports history
    setTimeout(() => {
        loadReportsHistory();
    }, 1000);
    
    // Handle report type change
    document.getElementById('reportType').addEventListener('change', function() {
        const type = this.value;
        
        // Hide all fields
        document.getElementById('dateFields').style.display = 'none';
        document.getElementById('cityField').style.display = 'none';
        document.getElementById('courierTypeField').style.display = 'none';
        
        // Show relevant fields based on type
        if (type === 'date-wise') {
            document.getElementById('dateFields').style.display = 'flex';
        } else if (type === 'city-wise') {
            document.getElementById('cityField').style.display = 'flex';
        } else if (type === 'courier-type-wise') {
            document.getElementById('courierTypeField').style.display = 'flex';
        }
    });
});

// View All Button functionality
document.getElementById('viewAllBtn').addEventListener('click', function() {
    // Show courier list section
    showSection('courier-list');
    
    // Optional: Focus on search input
    setTimeout(() => {
        document.getElementById('searchCourier').focus();
    }, 500);
});
        </script>

        <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Animate.css JS (optional) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.js"></script>
    </body>

    </html>