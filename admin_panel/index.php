<?php
include '../config.php';
// checkSession();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courier Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }/* Theme Toggle Button */
.theme-toggle {
    background: rgba(67, 97, 238, 0.1);
    border: none;
    width: 45px;
    height: 45px;
    border-radius: 12px;
    cursor: pointer;
    font-size: 20px;
    color: #4361ee;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.theme-toggle:hover {
    background: #4361ee;
    color: white;
    transform: rotate(30deg);
}

/* Add this CSS in the style section of your second index.php file */

/* Dark Theme Variables */
body.dark-mode {
    --primary-color: #4361ee;
    --secondary-color: #3a0ca3;
    --accent-color: #7209b7;
    --success-color: #4cc9f0;
    --danger-color: #f72585;
    --warning-color: #ff9e00;
    --info-color: #4895ef;
    --dark-color: #1a1a2e;
    --light-color: #f8f9fa;
    --sidebar-width: 260px;
    --header-height: 70px;
    
    /* Dark theme specific */
    --bg-color: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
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
    --shadow-light: 0 4px 6px rgba(0, 0, 0, 0.3);
    --shadow-medium: 0 6px 15px rgba(0, 0, 0, 0.4);
    --shadow-heavy: 0 10px 30px rgba(0, 0, 0, 0.5);
}

/* Dark Theme Application */
body.dark-mode {
    background: var(--bg-color);
    color: var(--text-color);
}

/* Dashboard Container */
body.dark-mode .dashboard-container {
    background: var(--bg-color);
}

/* Sidebar */
body.dark-mode .sidebar {
    background: var(--sidebar-bg);
    backdrop-filter: blur(10px);
    border-right: 1px solid var(--border-color);
}

body.dark-mode .sidebar-header {
    border-bottom: 1px solid var(--border-color);
}

body.dark-mode .sidebar-header p {
    color: var(--text-light);
}

body.dark-mode .menu-title {
    color: var(--text-light);
}

body.dark-mode .menu-item {
    color: var(--text-light);
    border-left-color: transparent;
}

body.dark-mode .menu-item:hover,
body.dark-mode .menu-item.active {
    background-color: rgba(67, 97, 238, 0.2);
    border-left-color: var(--accent-color);
    color: var(--text-color);
}

/* Header */
body.dark-mode .header {
    background-color: var(--header-bg);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid var(--border-color);
    box-shadow: var(--shadow-light);
}

body.dark-mode .page-title h1 {
    color: var(--text-color);
}

/* Content Areas */
body.dark-mode .content {
    background: transparent;
}

/* Cards */
body.dark-mode .stat-card,
body.dark-mode .card,
body.dark-mode .form-container,
body.dark-mode .table-container,
body.dark-mode .agent-card,
body.dark-mode .customer-card,
body.dark-mode .sms-contacts,
body.dark-mode .sms-form-container,
body.dark-mode .filters-container,
body.dark-mode .chart-container,
body.dark-mode .track-container {
    background-color: var(--card-bg);
    backdrop-filter: blur(10px);
    border: 1px solid var(--border-color);
    box-shadow: var(--shadow-light);
    color: var(--text-color);
}

/* Stat Cards Hover */
body.dark-mode .stat-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-heavy);
    border-color: var(--primary-color);
}

/* Form Elements */
body.dark-mode .form-control,
body.dark-mode .search-box input,
body.dark-mode .search-input,
body.dark-mode textarea {
    background-color: var(--input-bg);
    border: 2px solid var(--border-color);
    color: var(--input-text);
}

body.dark-mode .form-control:focus,
body.dark-mode .search-box input:focus,
body.dark-mode .search-input:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
    background-color: rgba(255, 255, 255, 0.15);
}

body.dark-mode .form-control::placeholder {
    color: var(--text-light);
}

/* Tables */
body.dark-mode table {
    background-color: var(--table-bg);
    color: var(--table-text);
}

body.dark-mode thead {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
}

body.dark-mode th {
    color: white;
    border-bottom: 2px solid var(--border-color);
}

body.dark-mode td {
    border-bottom: 1px solid var(--border-color);
    color: var(--table-text);
}

body.dark-mode tr:hover {
    background-color: rgba(67, 97, 238, 0.1);
}

/* Buttons */
body.dark-mode .btn {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
}

body.dark-mode .btn-secondary {
    background: linear-gradient(135deg, #6c757d, #495057);
}

body.dark-mode .btn-success {
    background: linear-gradient(135deg, var(--success-color), #4895ef);
}

body.dark-mode .btn-danger {
    background: linear-gradient(135deg, var(--danger-color), #b5179e);
}

body.dark-mode .btn:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-medium);
}

/* Status Badges */
body.dark-mode .status {
    border: 1px solid currentColor;
}

body.dark-mode .status.pending {
    background-color: rgba(255, 193, 7, 0.15);
    color: #ffc107;
}

body.dark-mode .status.in-progress {
    background-color: rgba(33, 150, 243, 0.15);
    color: #2196f3;
}

body.dark-mode .status.delivered {
    background-color: rgba(76, 175, 80, 0.15);
    color: #4caf50;
}

/* Action Icons */
body.dark-mode .action-icons i {
    background-color: rgba(255, 255, 255, 0.1);
}

body.dark-mode .action-icons i:hover {
    background-color: rgba(67, 97, 238, 0.2);
}

/* Charts */
body.dark-mode .chart-placeholder {
    background: rgba(255, 255, 255, 0.05);
    color: var(--text-light);
}

/* Timeline */
body.dark-mode .track-timeline::before {
    background-color: var(--border-color);
}

body.dark-mode .timeline-item {
    border-bottom: 1px solid var(--border-color);
}

body.dark-mode .timeline-item::before {
    background-color: var(--border-color);
    box-shadow: 0 0 0 3px var(--card-bg);
}

body.dark-mode .timeline-item.active::before {
    background-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
}

body.dark-mode .timeline-item.completed::before {
    background-color: var(--success-color);
}

/* Search Box */
body.dark-mode .search-box {
    background-color: var(--input-bg);
    border: 1px solid var(--border-color);
}

body.dark-mode .search-box i {
    color: var(--text-light);
}

/* Contact Items */
body.dark-mode .contact-item {
    color: var(--text-color);
}

body.dark-mode .contact-item:hover {
    background-color: rgba(67, 97, 238, 0.1);
}

body.dark-mode .contact-item.active {
    background-color: rgba(67, 97, 238, 0.2);
    border-left-color: var(--primary-color);
}

body.dark-mode .contact-info p {
    color: var(--text-light);
}

/* Notification */
body.dark-mode .notification i {
    color: var(--text-light);
}

/* User Profile */
body.dark-mode .user-info h4 {
    color: var(--text-color);
}

body.dark-mode .user-info p {
    color: var(--text-light);
}


/* Form Sections */
body.dark-mode .form-section {
    border-bottom: 1px solid var(--border-color);
}

body.dark-mode .form-section-title {
    color: var(--primary-color);
}

/* Agent Cards */
body.dark-mode .agent-card {
    border: 1px solid var(--border-color);
}

body.dark-mode .agent-card:hover {
    border-color: var(--primary-color);
    box-shadow: var(--shadow-heavy);
}

body.dark-mode .agent-detail {
    border-bottom: 1px solid var(--border-color);
}

/* Customer Cards */
body.dark-mode .customer-header {
    border-bottom: 1px solid var(--border-color);
}

/* SMS Stats Dashboard */
body.dark-mode .sms-stats-dashboard {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
}

body.dark-mode .sms-stat-card {
    background: rgba(255, 255, 255, 0.08);
    border-left-color: currentColor;
}

body.dark-mode .sms-stat-card:hover {
    background: rgba(255, 255, 255, 0.12);
}

/* Live SMS Activity */
body.dark-mode #liveSmsActivity > div {
    background: rgba(255, 255, 255, 0.05);
    border-left-color: currentColor;
}

/* Scrollbar */
body.dark-mode::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.1);
}

body.dark-mode::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
}

body.dark-mode::-webkit-scrollbar-thumb:hover {
    background: var(--secondary-color);
}

/* Popups */
body.dark-mode .logout-popup {
    background: linear-gradient(145deg, var(--card-bg), rgba(26, 26, 46, 0.8));
    color: var(--text-color);
    border: 1px solid var(--border-color);
}

body.dark-mode .logout-popup h3 {
    color: var(--text-color);
}

body.dark-mode .logout-popup p {
    color: var(--text-light);
}

/* Animations */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

/* Custom Dark Mode Utilities */
.dark-mode .text-muted {
    color: var(--text-light) !important;
}

.dark-mode .bg-light {
    background-color: var(--card-bg) !important;
}

.dark-mode .border {
    border-color: var(--border-color) !important;
}

/* Theme Toggle Button Dark Mode */
body.dark-mode .theme-toggle {
    background: rgba(255, 255, 255, 0.1);
    color: var(--text-color);
}

body.dark-mode .theme-toggle:hover {
    background: var(--primary-color);
    color: white;
}

/* Responsive Dark Mode */
@media (max-width: 768px) {
    body.dark-mode .sidebar {
        background: var(--sidebar-bg);
    }
    
    body.dark-mode .header {
        background-color: var(--header-bg);
    }
}

/* Print Styles for Dark Mode */
@media print {
    body.dark-mode .sidebar,
    body.dark-mode .header,
    body.dark-mode .theme-toggle {
        display: none !important;
    }
    
    body.dark-mode .content {
        color: #000 !important;
        background: white !important;
    }
    
    body.dark-mode .card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
        background: white !important;
        color: #000 !important;
    }
}

/* Specific Element Fixes */
body.dark-mode .form-group-full label {
    color: var(--text-color);
}

body.dark-mode .section-title {
    color: var(--text-color);
}

body.dark-mode .section-title i {
    color: var(--primary-color);
}

body.dark-mode .detail-label {
    color: var(--text-light);
}

body.dark-mode .detail-value {
    color: var(--text-color);
}

body.dark-mode .customer-detail i {
    color: var(--primary-color);
}

/* Charts Container */
body.dark-mode #pieChartContainer,
body.dark-mode #lineChartContainer {
    background: transparent;
}

/* Table Headers */
body.dark-mode .table th {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
}

/* Modal-like elements */
body.dark-mode .logout-popup-overlay {
    background: rgba(0, 0, 0, 0.8);
    backdrop-filter: blur(5px);
}

        :root {
            --primary-color: #4361ee;
            --secondary-color: #3a0ca3;
            --accent-color: #4cc9f0;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --success-color: #4ade80;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --gray-color: #6c757d;
            --sidebar-width: 260px;
            --header-height: 70px;
            --transition: all 0.3s ease;
        }

        body {
            background-color: #f5f7fb;
            color: var(--dark-color);
            overflow-x: hidden;
        }

        /* Dashboard Layout */
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--primary-color), var(--secondary-color));
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: var(--transition);
            z-index: 1000;
            box-shadow: 5px 0 15px rgba(0, 0, 0, 0.1);
            transform: translateX(0);
        }

        .sidebar-header {
            padding: 20px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo i {
            font-size: 28px;
            color: var(--accent-color);
        }

        .logo h2 {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .menu-title {
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.7);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            transition: var(--transition);
            border-left: 4px solid transparent;
            cursor: pointer;
        }

        .menu-item:hover, .menu-item.active {
            background-color: rgba(255, 255, 255, 0.1);
            border-left-color: var(--accent-color);
            color: white;
            padding-left: 25px;
        }

        .menu-item i {
            width: 24px;
            margin-right: 12px;
            font-size: 18px;
        }

        .menu-item span {
            font-weight: 500;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            transition: var(--transition);
        }

        /* Header */
        .header {
            height: var(--header-height);
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .menu-toggle {
            display: none;
            font-size: 22px;
            cursor: pointer;
            color: var(--primary-color);
        }

        .page-title h1 {
            font-size: 24px;
            font-weight: 600;
            color: var(--dark-color);
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .notification {
            position: relative;
            cursor: pointer;
        }

        .notification i {
            font-size: 22px;
            color: var(--gray-color);
            transition: var(--transition);
        }

        .notification i:hover {
            color: var(--primary-color);
        }

        .notification-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: var(--danger-color);
            color: white;
            font-size: 12px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background-color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 18px;
        }

        .user-info h4 {
            font-weight: 600;
            font-size: 16px;
        }

        .user-info p {
            font-size: 13px;
            color: var(--gray-color);
        }

        /* Content Area */
        .content {
            padding: 30px;
            display: none;
            animation: fadeIn 0.5s ease;
        }

        .content.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Dashboard Content */
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background-color: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.05);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            cursor: pointer;
            opacity: 0;
            transform: translateY(20px);
        }

        .stat-card.animated {
            opacity: 1;
            transform: translateY(0);
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.1);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 6px;
            height: 100%;
        }

        .stat-card:nth-child(1)::before {
            background-color: var(--primary-color);
        }

        .stat-card:nth-child(2)::before {
            background-color: var(--success-color);
        }

        .stat-card:nth-child(3)::before {
            background-color: var(--warning-color);
        }

        .stat-card:nth-child(4)::before {
            background-color: var(--danger-color);
        }

        .stat-card:nth-child(5)::before {
            background-color: #ff9800;
        }

        .stat-card:nth-child(6)::before {
            background-color: #9c27b0;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 24px;
            color: white;
        }

        .stat-card:nth-child(1) .stat-icon {
            background-color: var(--primary-color);
        }

        .stat-card:nth-child(2) .stat-icon {
            background-color: var(--success-color);
        }

        .stat-card:nth-child(3) .stat-icon {
            background-color: var(--warning-color);
        }

        .stat-card:nth-child(4) .stat-icon {
            background-color: var(--danger-color);
        }

        .stat-card:nth-child(5) .stat-icon {
            background-color: #ff9800;
        }

        .stat-card:nth-child(6) .stat-icon {
            background-color: #9c27b0;
        }

        .stat-info h3 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stat-info p {
            color: var(--gray-color);
            font-size: 15px;
        }

        /* Quick Actions */
        .quick-actions {
            margin-bottom: 40px;
        }

        .section-title {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 20px;
            color: var(--dark-color);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: var(--primary-color);
        }

        .action-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }

        .action-btn {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.05);
            transition: var(--transition);
            text-decoration: none;
            color: var(--dark-color);
            cursor: pointer;
            opacity: 0;
            transform: translateY(20px);
        }

        .action-btn.animated {
            opacity: 1;
            transform: translateY(0);
        }

        .action-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.1);
            color: var(--primary-color);
        }

        .action-btn i {
            font-size: 32px;
            margin-bottom: 15px;
            color: var(--primary-color);
        }

        .action-btn span {
            font-weight: 500;
            font-size: 16px;
        }

        /* Page Styles */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .search-box {
            display: flex;
            align-items: center;
            background-color: white;
            border-radius: 10px;
            padding: 10px 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            width: 300px;
            max-width: 100%;
        }

        .search-box i {
            color: var(--gray-color);
            margin-right: 10px;
            font-size: 18px;
        }

        .search-box input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 16px;
            background: transparent;
        }

        /* Form Pages */
        .form-container {
            background-color: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            animation: fadeInUp 0.6s ease;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-section {
            margin-bottom: 30px;
            padding-bottom: 25px;
            border-bottom: 1px solid #eee;
        }

        .form-section-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-section-title i {
            font-size: 20px;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group-full {
            margin-bottom: 25px;
        }

        .form-group-full label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark-color);
        }

        .form-group-full .form-control {
            width: 100%;
            padding: 14px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: var(--transition);
        }

        .form-group-full .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
            outline: none;
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 30px;
        }

        .btn {
            display: inline-block;
            padding: 15px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-align: center;
            text-decoration: none;
        }

        .btn:hover {
            background-color: var(--secondary-color);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(67, 97, 238, 0.2);
        }

        .btn:active {
            transform: translateY(-1px);
        }

        .btn-secondary {
            background-color: #6c757d;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
        }

        /* Table Styles */
        .table-container {
            background-color: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            animation: fadeInUp 0.6s ease;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        thead {
            background-color: #f8f9fa;
        }

        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: var(--dark-color);
            border-bottom: 2px solid #eee;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        tr {
            transition: var(--transition);
        }

        tr:hover {
            background-color: #f9f9f9;
        }

        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
            display: inline-block;
        }

        .status.pending {
            background-color: rgba(245, 158, 11, 0.1);
            color: var(--warning-color);
        }

        .status.in-progress {
            background-color: rgba(59, 130, 246, 0.1);
            color: var(--primary-color);
        }

        .status.delivered {
            background-color: rgba(34, 197, 94, 0.1);
            color: var(--success-color);
        }

        .action-icons {
            display: flex;
            gap: 12px;
        }

        .action-icons i {
            font-size: 18px;
            cursor: pointer;
            transition: var(--transition);
            padding: 8px;
            border-radius: 6px;
            background-color: #f8f9fa;
        }

        .action-icons i:hover {
            transform: scale(1.1);
        }

        .fa-eye {
            color: var(--primary-color);
        }

        .fa-eye:hover {
            background-color: rgba(67, 97, 238, 0.1);
        }

        .fa-edit {
            color: var(--warning-color);
        }

        .fa-edit:hover {
            background-color: rgba(245, 158, 11, 0.1);
        }

        .fa-trash {
            color: var(--danger-color);
        }

        .fa-trash:hover {
            background-color: rgba(239, 68, 68, 0.1);
        }

        .fa-sms {
            color: var(--success-color);
        }

        .fa-sms:hover {
            background-color: rgba(34, 197, 94, 0.1);
        }

        /* Agent Management */
        .agent-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }

        .agent-card {
            background-color: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            transition: var(--transition);
            animation: fadeInUp 0.5s ease;
            position: relative;
            overflow: hidden;
        }

        .agent-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.12);
        }

        .agent-card-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .agent-avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: 700;
            margin-right: 20px;
        }

        .agent-info h3 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .agent-info p {
            color: var(--gray-color);
            font-size: 14px;
        }

        .agent-details {
            margin-bottom: 20px;
        }

        .agent-detail {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #f0f0f0;
        }

        .agent-detail:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: var(--gray-color);
            font-weight: 500;
        }

        .detail-value {
            font-weight: 600;
        }

        .agent-actions {
            display: flex;
            gap: 10px;
        }

        .agent-actions .btn {
            flex: 1;
            padding: 10px;
            font-size: 14px;
        }

        /* Customer Management */
        .customer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
        }

        .customer-card {
            background-color: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            transition: var(--transition);
            animation: fadeInUp 0.5s ease;
        }

        .customer-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.12);
        }

        .customer-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #f0f0f0;
        }

        .customer-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--success-color), #22c55e);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 22px;
            font-weight: 700;
            margin-right: 15px;
        }

        .customer-info h3 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .customer-info p {
            color: var(--gray-color);
            font-size: 14px;
        }

        .customer-details {
            margin-bottom: 20px;
        }

        .customer-detail {
            display: flex;
            margin-bottom: 8px;
        }

        .customer-detail i {
            width: 20px;
            color: var(--primary-color);
            margin-right: 10px;
            margin-top: 3px;
        }

        /* SMS Page */
        .sms-container {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 25px;
        }

        @media (max-width: 992px) {
            .sms-container {
                grid-template-columns: 1fr;
            }
        }

        .sms-contacts {
            background-color: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        .sms-form-container {
            background-color: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        .contact-list {
            max-height: 500px;
            overflow-y: auto;
        }

        .contact-item {
            display: flex;
            align-items: center;
            padding: 15px;
            border-radius: 10px;
            cursor: pointer;
            transition: var(--transition);
            margin-bottom: 10px;
        }

        .contact-item:hover {
            background-color: #f8f9fa;
        }

        .contact-item.active {
            background-color: rgba(67, 97, 238, 0.1);
            border-left: 4px solid var(--primary-color);
        }

        .contact-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background-color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            margin-right: 15px;
        }

        .contact-info h4 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 3px;
        }

        .contact-info p {
            font-size: 14px;
            color: var(--gray-color);
        }

        /* Reports Page */
        .filters-container {
            background-color: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
            animation: fadeInUp 0.5s ease;
        }

        .filter-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .chart-container {
            background-color: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
            animation: fadeInUp 0.6s ease;
        }

        .chart-placeholder {
            height: 300px;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray-color);
            font-size: 18px;
        }

        /* Track Shipment */
        .track-container {
            background-color: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            max-width: 800px;
            margin: 0 auto;
            animation: fadeInUp 0.6s ease;
        }

        .track-input {
            display: flex;
            gap: 15px;
            margin-bottom: 40px;
        }

        .track-input input {
            flex: 1;
            padding: 18px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: var(--transition);
        }

        .track-input input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
            outline: none;
        }

        .track-timeline {
            position: relative;
            padding-left: 30px;
        }

        .track-timeline::before {
            content: '';
            position: absolute;
            left: 10px;
            top: 0;
            bottom: 0;
            width: 3px;
            background-color: #e0e0e0;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #f0f0f0;
        }

        .timeline-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -36px;
            top: 5px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background-color: #e0e0e0;
            z-index: 1;
        }

        .timeline-item.active::before {
            background-color: var(--primary-color);
            box-shadow: 0 0 0 5px rgba(67, 97, 238, 0.2);
        }

        .timeline-item.completed::before {
            background-color: var(--success-color);
        }

        .timeline-date {
            font-size: 14px;
            color: var(--gray-color);
            margin-bottom: 5px;
        }

        .timeline-title {
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 5px;
        }

        .timeline-desc {
            color: var(--gray-color);
            font-size: 14px;
        }

        

        /* Responsive */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .menu-toggle {
                display: block;
            }
        }

        @media (max-width: 768px) {
            .stats-cards {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .action-buttons {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .header {
                padding: 0 20px;
            }
            
            .content {
                padding: 20px;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .track-input {
                flex-direction: column;
            }
            
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .search-box {
                width: 100%;
            }
        }

        @media (max-width: 576px) {
            .stats-cards {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                grid-template-columns: 1fr;
            }
            
            .user-info {
                display: none;
            }
        }

        /* Animation Delays */
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
        .delay-4 { animation-delay: 0.4s; }
        .delay-5 { animation-delay: 0.5s; }
        .delay-6 { animation-delay: 0.6s; }

        /* Delete Button Style */
.btn-danger {
    background-color: var(--danger-color);
    position: relative;
    overflow: hidden;
}

.btn-danger:hover {
    background-color: #dc2626;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3);
}

.btn-danger:active {
    transform: translateY(0);
}

.btn-danger::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 5px;
    height: 5px;
    background: rgba(255, 255, 255, 0.5);
    border-radius: 100%;
    transform: translate(-50%, -50%);
    animation: ripple 1s infinite;
}

@keyframes ripple {
    0% {
        width: 0;
        height: 0;
        opacity: 0.5;
    }
    100% {
        width: 500px;
        height: 500px;
        opacity: 0;
    }
}

/* Agent Actions Layout */
.agent-actions {
    display: flex;
    gap: 8px;
}

.agent-actions .btn {
    flex: 1;
    padding: 10px 5px;
    font-size: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
}


/* Popup Notifications */
.success-popup, .error-popup {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 15px 20px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
    z-index: 9999;
    animation: slideInRight 0.3s ease;
    max-width: 350px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.success-popup {
    background-color: var(--success-color);
    color: white;
    border-left: 5px solid #22c55e;
}

.error-popup {
    background-color: var(--danger-color);
    color: white;
    border-left: 5px solid #dc2626;
}

@keyframes slideInRight {
    from { transform: translateX(100%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}

@keyframes slideOutRight {
    from { transform: translateX(0); opacity: 1; }
    to { transform: translateX(100%); opacity: 0; }
}

.success-popup i.fa-times, .error-popup i.fa-times {
    cursor: pointer;
    margin-left: 10px;
}


/* Chart Styles */
#pieChartContainer, #lineChartContainer {
    position: relative;
    animation: fadeIn 0.8s ease;
}

/* Filter Animation */
#customDateRange {
    animation: slideDown 0.3s ease;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Stats Card Hover Effects for Filtered Data */
.stat-card[data-filtered="true"] {
    border: 2px solid var(--primary-color);
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% {
        box-shadow: 0 0 0 0 rgba(67, 97, 238, 0.4);
    }
    70% {
        box-shadow: 0 0 0 10px rgba(67, 97, 238, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(67, 97, 238, 0);
    }
}

/* Logout Popup Styles - IMPROVED */
.logout-popup-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.75);
    backdrop-filter: blur(5px);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 999999;
    animation: fadeIn 0.3s ease;
}

.logout-popup {
    background: linear-gradient(145deg, #ffffff, #f8f9fa);
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
    text-align: center;
    max-width: 420px;
    width: 90%;
    animation: slideUp 0.4s ease;
    border: 1px solid rgba(255, 255, 255, 0.2);
    position: relative;
    overflow: hidden;
}

.logout-popup::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
    background: linear-gradient(90deg, #ef4444, #f59e0b);
}

.logout-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #4d67ddff, #9965edff);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
    color: white;
    font-size: 36px;
    box-shadow: 0 10px 25px rgba(239, 68, 68, 0.3);
    animation: pulse 2s infinite;
}

.logout-popup h3 {
    font-size: 24px;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 10px;
    font-family: 'Poppins', sans-serif;
}

.logout-popup p {
    color: #6b7280;
    font-size: 16px;
    line-height: 1.5;
    margin-bottom: 30px;
    padding: 0 10px;
}

.logout-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-top: 20px;
}

.logout-btn {
    padding: 14px 30px;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 600;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    min-width: 140px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.cancel-btn {
    background: linear-gradient(135deg, #6c757d, #5a6268);
    color: white;
}

.cancel-btn:hover {
    background: linear-gradient(135deg, #5a6268, #495057);
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(108, 117, 125, 0.3);
}

.confirm-btn {
    background: linear-gradient(135deg, #5065caff, #9965edff);
    color: white;
}

.confirm-btn:hover {
    background: linear-gradient(135deg, #9965edff, #5065caff);
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(239, 68, 68, 0.3);
}

@keyframes pulse {
    0% {
        box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7);
    }
    70% {
        box-shadow: 0 0 0 15px rgba(239, 68, 68, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(239, 68, 68, 0);
    }
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(50px) scale(0.9);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}


/* Customer Cards Animation Fix */
.customer-card {
    opacity: 0;
    transform: translateY(20px);
    animation: fadeInUp 0.5s ease forwards;
}

.customer-card.delay-1 { animation-delay: 0.1s; }
.customer-card.delay-2 { animation-delay: 0.2s; }
.customer-card.delay-3 { animation-delay: 0.3s; }
.customer-card.delay-4 { animation-delay: 0.4s; }

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}


/* Add this to your existing CSS */
#manageCustomer .customer-card {
    opacity: 0;
    animation: slideUpFade 0.6s ease forwards;
}

#manageCustomer .customer-card.delay-1 { animation-delay: 0.1s; }
#manageCustomer .customer-card.delay-2 { animation-delay: 0.2s; }
#manageCustomer .customer-card.delay-3 { animation-delay: 0.3s; }
#manageCustomer .customer-card.delay-4 { animation-delay: 0.4s; }

@keyframes slideUpFade {
    0% {
        opacity: 0;
        transform: translateY(30px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}


    </style>
</head>
<body>
    <!-- Dashboard Container (Now visible by default) -->




    
    <div class="dashboard-container" id="dashboardContainer">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <i class="fas fa-shipping-fast"></i>
                    <h2>Swift Express</h2>
                </div>
            </div>
            
            <div class="sidebar-menu">
                <div class="menu-title">Main Menu</div>
                <a class="menu-item active" data-page="dashboard">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                
                <div class="menu-title">Courier Management</div>
                <a class="menu-item" data-page="newCourier">
                    <i class="fas fa-plus-circle"></i>
                    <span>New Courier</span>
                </a>
                <a class="menu-item" data-page="viewCouriers">
                    <i class="fas fa-eye"></i>
                    <span>View All Couriers</span>
                </a>
                <a class="menu-item" data-page="sendSms">
                    <i class="fas fa-sms"></i>
                    <span>Send SMS</span>
                </a>
                
                
                <div class="menu-title">Agent Management</div>
                <a class="menu-item" data-page="createAgent">
                    <i class="fas fa-user-plus"></i>
                    <span>Create Agent</span>
                </a>
                <a class="menu-item" data-page="manageAgent">
                    <i class="fas fa-users-cog"></i>
                    <span>Manage Agent</span>
                </a>
                
                <div class="menu-title">Customer Management</div>
                <a class="menu-item" data-page="manageCustomer">
                    <i class="fas fa-address-book"></i>
                    <span>Manage Customers</span>
                </a>
                
                <div class="menu-title">Reports</div>
                <a class="menu-item" data-page="statusCount">
                    <i class="fas fa-chart-bar"></i>
                    <span>Status Count</span>
                </a>
                <a class="menu-item" data-page="downloadReports">
                    <i class="fas fa-download"></i>
                    <span>Download Reports</span>
                </a>
                
                <div class="menu-title">User Features</div>
                <a class="menu-item" data-page="trackShipment">
                    <i class="fas fa-search"></i>
                    <span>Track Shipment</span>
                </a>
                <a class="menu-item" href="#" id="logoutBtn" onclick="confirmLogout()">
    <i class="fas fa-sign-out-alt"></i>
    <span>Log out</span>
</a>
            </div>
        </aside>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <header class="header">
                <div class="header-left">
                    <div class="menu-toggle" id="menuToggle">
                        <i class="fas fa-bars"></i>
                    </div>
                    <div class="page-title">
                        <h1 id="pageTitle">Dashboard</h1>
                    </div>
                </div>
                
                <div class="header-right">
    <!-- Add this line -->
    <button class="theme-toggle" id="themeToggle">
        <i class="fas fa-moon"></i>
    </button>
    
   
    
    <div class="user-profile">
        <h3>ADMIN</h3>
        
    </div>
</div>
            </header>
            
          
        
          
          
          
          
          
          
          
          
          
          
          
          
          
          
          
          
          
          
            <!-- Content Pages -->
            <?php












// Database se statistics nikalo


include 'config.php';

// 1. Total Couriers
$sql_total = "SELECT COUNT(*) as total FROM couriers";
$result_total = $conn->query($sql_total);
$total_couriers = $result_total->fetch_assoc()['total'] ?? 0;

// 2. In Progress Couriers (in_transit, out_for_delivery, at_branch)
$sql_in_progress = "SELECT COUNT(*) as in_progress FROM couriers WHERE current_status IN ('in_transit', 'out_for_delivery', 'at_branch')";
$result_in_progress = $conn->query($sql_in_progress);
$in_progress = $result_in_progress->fetch_assoc()['in_progress'] ?? 0;

// 3. Delivered Couriers
$sql_delivered = "SELECT COUNT(*) as delivered FROM couriers WHERE current_status = 'delivered'";
$result_delivered = $conn->query($sql_delivered);
$delivered = $result_delivered->fetch_assoc()['delivered'] ?? 0;

// 4. Pending Couriers
$sql_pending = "SELECT COUNT(*) as pending FROM couriers WHERE current_status = 'pending'";
$result_pending = $conn->query($sql_pending);
$pending = $result_pending->fetch_assoc()['pending'] ?? 0;

// 5. Total Revenue - All payments (paid + unpaid)
$sql_total_payments = "SELECT SUM(charges) as total_payments FROM couriers";
$result_total_payments = $conn->query($sql_total_payments);
$total_payments = $result_total_payments->fetch_assoc()['total_payments'] ?? 0;

// 6. Collected Revenue - Only PAID payments
$sql_revenue = "SELECT SUM(charges) as collected_revenue FROM couriers WHERE payment_status = 'paid'";
$result_revenue = $conn->query($sql_revenue);
$collected_revenue = $result_revenue->fetch_assoc()['collected_revenue'] ?? 0;

// Calculate percentages
$total = max($total_couriers, 1);
$pending_percent = round(($pending / $total) * 100);
$in_progress_percent = round(($in_progress / $total) * 100);
$delivered_percent = round(($delivered / $total) * 100);
?>




<!-- Success/Error Messages -->
<?php if(isset($_SESSION['success_message'])): ?>
    <div class="success-popup" id="successPopup">
        <i class="fas fa-check-circle"></i>
        <span><?php echo $_SESSION['success_message']; ?></span>
        <i class="fas fa-times" onclick="closePopup()"></i>
    </div>
    <?php unset($_SESSION['success_message']); ?>
<?php endif; ?>

<?php if(isset($_SESSION['error_message'])): ?>
    <div class="error-popup" id="errorPopup">
        <i class="fas fa-exclamation-circle"></i>
        <span><?php echo $_SESSION['error_message']; ?></span>
        <i class="fas fa-times" onclick="closePopup()"></i>
    </div>
    <?php unset($_SESSION['error_message']); ?>
<?php endif; ?>





          <div class="content active" id="dashboard">
    <!-- Stats Cards -->
    <div class="stats-cards">
        <!-- Card 1: Total Shipments -->
        <div class="stat-card delay-1">
            <div class="stat-icon">
                <i class="fas fa-box"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $total_couriers; ?></h3>
                <p>Total Shipments</p>
            </div>
        </div>
        
        <!-- Card 2: In Progress -->
        <div class="stat-card delay-2">
            <div class="stat-icon">
                <i class="fas fa-spinner"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $in_progress; ?></h3>
                <p>In Progress (<?php echo $in_progress_percent; ?>%)</p>
            </div>
        </div>
        
        <!-- Card 3: Delivered -->
        <div class="stat-card delay-3">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $delivered; ?></h3>
                <p>Delivered (<?php echo $delivered_percent; ?>%)</p>
            </div>
        </div>
        
        <!-- Card 4: Pending -->
        <div class="stat-card delay-4">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $pending; ?></h3>
                <p>Pending (<?php echo $pending_percent; ?>%)</p>
            </div>
        </div>
        
        <!-- Card 5: Total Payments - FULL WIDTH -->
        <div class="stat-card delay-5" style="grid-column: span 2;">
            <div class="stat-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-info">
                <h3 style="display: flex; align-items: center; gap: 10px;">
                    <span style="font-size: 24px; color: var(--gray-color);">PKR:</span>
                    <?php echo number_format($total_payments, 2); ?>
                </h3>
                <p>Total Payments</p>
                <div style="font-size: 14px; color: #6c757d; margin-top: 8px;">
                    Pending: PKR <?php echo number_format(($total_payments - $collected_revenue), 2); ?> | 
                    Collected: PKR <?php echo number_format($collected_revenue, 2); ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="quick-actions">
        <h2 class="section-title">
            <i class="fas fa-bolt"></i>
            Quick Actions
        </h2>
        
        <div class="action-buttons">
            <a class="action-btn delay-1" data-page="newCourier">
                <i class="fas fa-plus-circle"></i>
                <span>New Courier</span>
            </a>
            
            <a class="action-btn delay-2" data-page="sendSms">
                <i class="fas fa-sms"></i>
                <span>Send SMS</span>
            </a>
            
            <a class="action-btn delay-3" data-page="createAgent">
                <i class="fas fa-user-plus"></i>
                <span>Create Agent</span>
            </a>
            
            <a class="action-btn delay-4" data-page="downloadReports">
                <i class="fas fa-download"></i>
                <span>Download Report</span>
            </a>
            
            <a class="action-btn delay-5" data-page="trackShipment">
                <i class="fas fa-search"></i>
                <span>Track Shipment</span>
            </a>
            
            <a class="action-btn delay-6" data-page="statusCount">
                <i class="fas fa-chart-bar"></i>
                <span>View Analytics</span>
            </a>
        </div>
    </div>
    
    <!-- Recent Shipments -->
    <div class="table-container">
        <h2 class="section-title">
            <i class="fas fa-history"></i>
            Recent Shipments
        </h2>
        
        <?php
        include 'config.php';
        
        // Fetch recent shipments (latest 5)
        $sql = "SELECT c.*, b1.branch_name as from_branch, b2.branch_name as to_branch 
                FROM couriers c 
                LEFT JOIN branches b1 ON c.from_branch_id = b1.id 
                LEFT JOIN branches b2 ON c.to_branch_id = b2.id 
                ORDER BY c.created_at DESC 
                LIMIT 5";
        $result = $conn->query($sql);
        ?>
        
        <table>
            <thead>
                <tr>
                    <th>Tracking No.</th>
                    <th>Sender</th>
                    <th>Receiver</th>
                    <th>Destination</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if ($result->num_rows > 0):
                    while($row = $result->fetch_assoc()): 
                ?>
                <tr>
                    <td><?php echo $row['tracking_number']; ?></td>
                    <td><?php echo $row['sender_name']; ?></td>
                    <td><?php echo $row['receiver_name']; ?></td>
                    <td><?php echo $row['to_branch']; ?></td>
                    <td>
                        <?php 
                        $statusClass = '';
                        if($row['current_status'] == 'delivered') $statusClass = 'delivered';
                        elseif(in_array($row['current_status'], ['in_transit', 'out_for_delivery'])) $statusClass = 'in-progress';
                        else $statusClass = 'pending';
                        ?>
                        <span class="status <?php echo $statusClass; ?>">
                            <?php echo ucfirst(str_replace('_', ' ', $row['current_status'])); ?>
                        </span>
                    </td>
                 <td>
    <div class="action-icons">
        <a href="view_courier_details.php?id=<?php echo $row['id']; ?>" target="_blank" title="View Details">
            <i class="fas fa-eye"></i>
        </a>
        <a href="edit_courier.php?id=<?php echo $row['id']; ?>" title="Edit Courier">
            <i class="fas fa-edit"></i>
        </a>
        <a href="delete_courier.php?id=<?php echo $row['id']; ?>" 
           onclick="return confirmDelete(<?php echo $row['id']; ?>, '<?php echo addslashes($row['tracking_number']); ?>')" 
           title="Delete Courier">
            <i class="fas fa-trash"></i>
        </a>
    </div>
</td>
                </tr>
                <?php 
                    endwhile;
                else: 
                ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 30px;">
                        <i class="fas fa-box" style="font-size: 48px; color: #ccc; margin-bottom: 15px;"></i>
                        <p>No recent shipments found</p>
                        <p style="font-size: 14px; color: #6c757d;">Create your first courier to get started</p>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
            
     <div class="content" id="newCourier">
    <div class="page-header">
        <h1 class="section-title">
            <i class="fas fa-plus-circle"></i>
            Create New Courier
        </h1>
    </div>
    
    <div class="form-container">
        <form id="courierForm" action="create_courier.php" method="POST">
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fas fa-user"></i>
                    Sender Details
                </div>
                
                <div class="form-row">
                    <div class="form-group-full">
                        <label for="senderName">Full Name *</label>
                        <input type="text" id="senderName" name="senderName" class="form-control" placeholder="Enter sender's full name" required>
                    </div>
                    
                    <div class="form-group-full">
                        <label for="senderPhone">Phone Number *</label>
                        <input type="tel" id="senderPhone" name="senderPhone" class="form-control" placeholder="Enter sender's phone number" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group-full">
                        <label for="senderEmail">Email Address</label>
                        <input type="email" id="senderEmail" name="senderEmail" class="form-control" placeholder="Enter sender's email">
                    </div>
                    
                    <div class="form-group-full">
                        <label for="senderCity">Sender City *</label>
                        <input type="text" id="senderCity" name="senderCity" class="form-control" placeholder="Enter sender's city" required>
                    </div>
                </div>
                
                <div class="form-group-full">
                    <label for="senderAddress">Full Address *</label>
                    <textarea id="senderAddress" name="senderAddress" class="form-control" placeholder="Enter sender's complete address" rows="3" required></textarea>
                </div>
            </div>
            
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fas fa-user-friends"></i>
                    Receiver Details
                </div>
                
                <div class="form-row">
                    <div class="form-group-full">
                        <label for="receiverName">Full Name *</label>
                        <input type="text" id="receiverName" name="receiverName" class="form-control" placeholder="Enter receiver's full name" required>
                    </div>
                    
                    <div class="form-group-full">
                        <label for="receiverPhone">Phone Number *</label>
                        <input type="tel" id="receiverPhone" name="receiverPhone" class="form-control" placeholder="Enter receiver's phone number" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group-full">
                        <label for="receiverEmail">Email Address</label>
                        <input type="email" id="receiverEmail" name="receiverEmail" class="form-control" placeholder="Enter receiver's email">
                    </div>
                    
                    <div class="form-group-full">
                        <label for="receiverCity">Receiver City *</label>
                        <input type="text" id="receiverCity" name="receiverCity" class="form-control" placeholder="Enter receiver's city" required>
                    </div>
                </div>
                
                <div class="form-group-full">
                    <label for="receiverAddress">Full Address *</label>
                    <textarea id="receiverAddress" name="receiverAddress" class="form-control" placeholder="Enter receiver's complete address" rows="3" required></textarea>
                </div>
            </div>
            
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fas fa-box-open"></i>
                    Shipment Details
                </div>
                
                <div class="form-row">
                    <div class="form-group-full">
                        <label for="packageType">Package Type *</label>
                        <select id="packageType" name="packageType" class="form-control" required>
                            <option value="">Select type</option>
                            <option value="document">Document</option>
                            <option value="parcel">Parcel</option>
                            <option value="express">Express Delivery</option>
                            <option value="fragile">Fragile Items</option>
                            <option value="heavy">Heavy Goods</option>
                        </select>
                    </div>
                    
                    <div class="form-group-full">
                        <label for="weight">Weight (kg) *</label>
                        <input type="number" id="weight" name="weight" class="form-control" placeholder="Enter weight in kg" step="0.1" required>
                    </div>
                    
                    <div class="form-group-full">
                        <label for="deliveryDate">Expected Delivery Date *</label>
                        <input type="date" id="deliveryDate" name="deliveryDate" class="form-control" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group-full">
                        <label for="paymentMode">Payment Mode *</label>
                        <select id="paymentMode" name="paymentMode" class="form-control" required>
                            <option value="">Select payment</option>
                            <option value="cash">Cash</option>
                            <option value="cod">Cash on Delivery</option>
                            <option value="prepaid">Prepaid</option>
                            <option value="card">Credit/Debit Card</option>
                            <option value="online">Online Payment</option>
                        </select>
                    </div>
                    
                    <div class="form-group-full">
                        <label for="paymentStatus">Payment Status *</label>
                        <select id="paymentStatus" name="paymentStatus" class="form-control" required>
                            <option value="unpaid">Unpaid</option>
                            <option value="paid">Paid</option>
                            <option value="partial">Partial Payment</option>
                        </select>
                    </div>
                    
                    <div class="form-group-full">
                        <label for="amount">Amount ($) *</label>
                        <input type="number" id="amount" name="amount" class="form-control" placeholder="Enter amount" step="0.01" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group-full">
                        <label for="fromBranch">From Branch *</label>
                        <select id="fromBranch" name="fromBranch" class="form-control" required>
                            <option value="">Select branch</option>
                            <option value="1">Karachi Nazimabad Branch</option>
                            <option value="2">Karachi Gulshan Branch</option>
                            <option value="3">Karachi Saddar Branch</option>
                            <option value="4">Lahore Main Branch</option>
                            <option value="5">Lahore DHA Branch</option>
                        </select>
                    </div>
                    
                    <div class="form-group-full">
                        <label for="toBranch">To Branch *</label>
                        <select id="toBranch" name="toBranch" class="form-control" required>
                            <option value="">Select branch</option>
                            <option value="1">Karachi Nazimabad Branch</option>
                            <option value="2">Karachi Gulshan Branch</option>
                            <option value="3">Karachi Saddar Branch</option>
                            <option value="4">Lahore Main Branch</option>
                            <option value="5">Lahore DHA Branch</option>
                        </select>
                    </div>
                    
                    <div class="form-group-full">
                        <label for="courierStatus">Current Status *</label>
                        <select id="courierStatus" name="courierStatus" class="form-control" required>
                            <option value="pending" selected>Pending</option>
                            <option value="collected">Collected</option>
                            <option value="in_transit">In Transit</option>
                            <option value="at_branch">At Branch</option>
                            <option value="out_for_delivery">Out for Delivery</option>
                            <option value="delivered">Delivered</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group-full">
                    <label for="description">Package Description</label>
                    <textarea id="description" name="description" class="form-control" placeholder="Enter package description" rows="3"></textarea>
                </div>
                
                <div class="form-group-full">
                    <label for="contents">Package Contents</label>
                    <textarea id="contents" name="contents" class="form-control" placeholder="Enter package contents" rows="2"></textarea>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="reset" class="btn btn-secondary">Clear Form</button>
                <button type="submit" class="btn">Create Courier Bill</button>
            </div>
        </form>
    </div>
</div>
            
            <!-- View All Couriers Page -->
            <div class="content" id="viewCouriers">
    <div class="page-header">
        <h1 class="section-title">
            <i class="fas fa-eye"></i>
            View All Courier Details
        </h1>
        
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="Search by consignment, name, or phone..." onkeyup="searchCouriers()">
        </div>
    </div>
    
    <div class="table-container">
        <div id="courierTableContainer">
            <?php
            include 'config.php';
            
            $sql = "SELECT c.*, b1.branch_name as from_branch, b2.branch_name as to_branch 
                    FROM couriers c 
                    LEFT JOIN branches b1 ON c.from_branch_id = b1.id 
                    LEFT JOIN branches b2 ON c.to_branch_id = b2.id 
                    ORDER BY c.created_at DESC";
            $result = $conn->query($sql);
            ?>
            
            <table id="courierTable">
                <thead>
                    <tr>
                        <th>Tracking No.</th>
                        <th>Sender</th>
                        <th>Receiver</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($result->num_rows > 0):
                        while($row = $result->fetch_assoc()): 
                    ?>
                    <tr>
                        <td><?php echo $row['tracking_number']; ?></td>
                        <td>
                            <?php echo $row['sender_name']; ?><br>
                            <small><?php echo $row['sender_phone']; ?></small>
                        </td>
                        <td>
                            <?php echo $row['receiver_name']; ?><br>
                            <small><?php echo $row['receiver_phone']; ?></small>
                        </td>
                        <td><?php echo $row['from_branch']; ?></td>
                        <td><?php echo $row['to_branch']; ?></td>
                        <td><?php echo ucfirst($row['package_type']); ?></td>
                        <td>
                            <?php 
                            $statusClass = '';
                            if($row['current_status'] == 'delivered') $statusClass = 'delivered';
                            elseif(in_array($row['current_status'], ['in_transit', 'out_for_delivery'])) $statusClass = 'in-progress';
                            else $statusClass = 'pending';
                            ?>
                            <span class="status <?php echo $statusClass; ?>">
                                <?php echo ucfirst(str_replace('_', ' ', $row['current_status'])); ?>
                            </span>
                        </td>
                       <td>
    <div class="action-icons">
        <a href="view_courier_details.php?id=<?php echo $row['id']; ?>" target="_blank" title="View Details">
            <i class="fas fa-eye"></i>
        </a>
        <a href="edit_courier.php?id=<?php echo $row['id']; ?>" title="Edit Courier">
            <i class="fas fa-edit"></i>
        </a>
        <a href="delete_courier.php?id=<?php echo $row['id']; ?>" 
           onclick="return confirmDelete(<?php echo $row['id']; ?>, '<?php echo addslashes($row['tracking_number']); ?>')" 
           title="Delete Courier">
            <i class="fas fa-trash"></i>
        </a>
    </div>
</td>
                    </tr>
                    <?php 
                        endwhile;
                    else: 
                    ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 30px;">
                            <i class="fas fa-box" style="font-size: 48px; color: #ccc; margin-bottom: 15px;"></i>
                            <p>No couriers found</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
            
            <!-- Send SMS Page -->
<!-- Send SMS Page -->
<div class="content" id="sendSms">
    <div class="page-header">
        <h1 class="section-title">
            <i class="fas fa-sms"></i>
            Send SMS Notification
        </h1>
    </div>
    
    <!-- SMS Statistics Dashboard - IMPROVED -->
    <div class="sms-stats-dashboard" style="
        background: linear-gradient(135deg, #4361ee, #3a0ca3);
        color: white;
        padding: 25px;
        border-radius: 15px;
        margin-bottom: 30px;
        box-shadow: 0 8px 25px rgba(67, 97, 238, 0.25);
    ">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <h3 style="font-size: 22px; color: white; display: flex; align-items: center; gap: 12px; margin: 0;">
                <i class="fas fa-chart-line"></i> SMS Analytics Dashboard
            </h3>
            <button onclick="refreshSmsStats()" 
                    style="background: rgba(255,255,255,0.15); 
                           border: 1px solid rgba(255,255,255,0.3); 
                           color: white; 
                           padding: 8px 16px; 
                           border-radius: 8px; 
                           cursor: pointer; 
                           display: flex; 
                           align-items: center; 
                           gap: 8px;
                           transition: all 0.3s ease;">
                <i class="fas fa-sync-alt"></i> Refresh Stats
            </button>
        </div>
        
        <div class="sms-stats-grid" style="
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        ">
            <!-- Total SMS Sent -->
            <div class="sms-stat-card" id="totalSmsCard" style="
                background: rgba(255, 255, 255, 0.08);
                padding: 20px;
                border-radius: 12px;
                border-left: 4px solid #4cc9f0;
                backdrop-filter: blur(10px);
                transition: all 0.3s ease;
                cursor: pointer;
            " onclick="showSmsHistory('total')">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px;">
                    <div>
                        <div style="font-size: 32px; font-weight: bold; color: #4cc9f0;" id="totalSmsCount">
                            <?php
                            include 'config.php';
                            $sql_total = "SELECT COUNT(*) as total FROM sms_notifications";
                            $result_total = $conn->query($sql_total);
                            $total_sms = $result_total->fetch_assoc()['total'] ?? 0;
                            echo $total_sms;
                            ?>
                        </div>
                        <div style="font-size: 15px; opacity: 0.9;">Total SMS Sent</div>
                    </div>
                    <div style="
                        width: 55px;
                        height: 55px;
                        background: rgba(76, 201, 240, 0.15);
                        border-radius: 12px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-size: 26px;
                        color: #4cc9f0;
                    ">
                        <i class="fas fa-sms"></i>
                    </div>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 13px; opacity: 0.8;">
                    <span><i class="fas fa-history"></i> All-time</span>
                    <span id="totalSmsChange" style="color: #4ade80;">
                        <i class="fas fa-arrow-up"></i> +12%
                    </span>
                </div>
            </div>
            
            <!-- Today's SMS -->
            <div class="sms-stat-card" id="todaySmsCard" style="
                background: rgba(255, 255, 255, 0.08);
                padding: 20px;
                border-radius: 12px;
                border-left: 4px solid #4ade80;
                backdrop-filter: blur(10px);
                transition: all 0.3s ease;
                cursor: pointer;
            " onclick="showSmsHistory('today')">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px;">
                    <div>
                        <div style="font-size: 32px; font-weight: bold; color: #4ade80;" id="todaySmsCount">
                            <?php
                            $sql_today = "SELECT COUNT(*) as today FROM sms_notifications 
                                        WHERE DATE(sent_at) = CURDATE() OR DATE(created_at) = CURDATE()";
                            $result_today = $conn->query($sql_today);
                            $today_sms = $result_today->fetch_assoc()['today'] ?? 0;
                            echo $today_sms;
                            ?>
                        </div>
                        <div style="font-size: 15px; opacity: 0.9;">Today's SMS</div>
                    </div>
                    <div style="
                        width: 55px;
                        height: 55px;
                        background: rgba(74, 222, 128, 0.15);
                        border-radius: 12px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-size: 26px;
                        color: #4ade80;
                    ">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 13px; opacity: 0.8;">
                    <span><i class="fas fa-clock"></i> Updated: <?php echo date('H:i'); ?></span>
                    <span id="todaySmsChange" style="color: #4ade80;">
                        <i class="fas fa-arrow-up"></i> +<?php echo min($today_sms, 100); ?>%
                    </span>
                </div>
            </div>
            
            <!-- This Month -->
            <div class="sms-stat-card" id="monthSmsCard" style="
                background: rgba(255, 255, 255, 0.08);
                padding: 20px;
                border-radius: 12px;
                border-left: 4px solid #f59e0b;
                backdrop-filter: blur(10px);
                transition: all 0.3s ease;
                cursor: pointer;
            " onclick="showSmsHistory('month')">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px;">
                    <div>
                        <div style="font-size: 32px; font-weight: bold; color: #f59e0b;" id="monthSmsCount">
                            <?php
                            $sql_month = "SELECT COUNT(*) as month FROM sms_notifications 
                                        WHERE MONTH(created_at) = MONTH(CURDATE()) 
                                        AND YEAR(created_at) = YEAR(CURDATE())";
                            $result_month = $conn->query($sql_month);
                            $month_sms = $result_month->fetch_assoc()['month'] ?? 0;
                            echo $month_sms;
                            ?>
                        </div>
                        <div style="font-size: 15px; opacity: 0.9;">This Month</div>
                    </div>
                    <div style="
                        width: 55px;
                        height: 55px;
                        background: rgba(245, 158, 11, 0.15);
                        border-radius: 12px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-size: 26px;
                        color: #f59e0b;
                    ">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 13px; opacity: 0.8;">
                    <span><i class="fas fa-calendar"></i> <?php echo date('F Y'); ?></span>
                    <span id="monthSmsChange" style="color: #4ade80;">
                        <i class="fas fa-arrow-up"></i> +<?php echo min(round($month_sms/10), 50); ?>%
                    </span>
                </div>
            </div>
            
            <!-- Success Rate -->
            <div class="sms-stat-card" id="successRateCard" style="
                background: rgba(255, 255, 255, 0.08);
                padding: 20px;
                border-radius: 12px;
                border-left: 4px solid #ef4444;
                backdrop-filter: blur(10px);
                transition: all 0.3s ease;
                cursor: pointer;
            " onclick="showSmsHistory('success')">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px;">
                    <div>
                        <div style="font-size: 32px; font-weight: bold; color: #ef4444;" id="successRate">
                            <?php
                            $sql_success = "SELECT 
                                COUNT(*) as total,
                                SUM(CASE WHEN status = 'sent' THEN 1 ELSE 0 END) as sent
                                FROM sms_notifications";
                            $result_success = $conn->query($sql_success);
                            $success_data = $result_success->fetch_assoc();
                            $total = $success_data['total'] ?? 1;
                            $sent = $success_data['sent'] ?? 0;
                            $success_rate = ($total > 0) ? round(($sent / $total) * 100) : 100;
                            echo $success_rate . '%';
                            ?>
                        </div>
                        <div style="font-size: 15px; opacity: 0.9;">Delivery Rate</div>
                    </div>
                    <div style="
                        width: 55px;
                        height: 55px;
                        background: rgba(239, 68, 68, 0.15);
                        border-radius: 12px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-size: 26px;
                        color: #ef4444;
                    ">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 13px; opacity: 0.8;">
                    <span><i class="fas fa-check-circle"></i> <?php echo $sent; ?>/<?php echo $total; ?> sent</span>
                    <span id="successRateChange" style="color: #4ade80;">
                        <i class="fas fa-arrow-up"></i> +5%
                    </span>
                </div>
            </div>
        </div>
        
        <!-- Real-time SMS Activity -->
        <div style="
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        ">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <h4 style="font-size: 17px; color: white; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-bolt"></i> Live SMS Activity
                </h4>
                <div style="display: flex; gap: 10px;">
                    <span style="font-size: 12px; padding: 4px 8px; background: rgba(76, 201, 240, 0.2); border-radius: 4px;">
                        <i class="fas fa-circle" style="color: #4cc9f0; font-size: 8px;"></i> Recent
                    </span>
                    <span style="font-size: 12px; padding: 4px 8px; background: rgba(74, 222, 128, 0.2); border-radius: 4px;">
                        <i class="fas fa-circle" style="color: #4ade80; font-size: 8px;"></i> Sent
                    </span>
                    <span style="font-size: 12px; padding: 4px 8px; background: rgba(239, 68, 68, 0.2); border-radius: 4px;">
                        <i class="fas fa-circle" style="color: #ef4444; font-size: 8px;"></i> Failed
                    </span>
                </div>
            </div>
            
            <div id="liveSmsActivity" style="
                max-height: 150px;
                overflow-y: auto;
                font-size: 14px;
                padding-right: 10px;
            ">
                <?php
                $sql_live = "SELECT * FROM sms_notifications 
                            ORDER BY created_at DESC 
                            LIMIT 8";
                $result_live = $conn->query($sql_live);
                
                if ($result_live->num_rows > 0) {
                    while($sms = $result_live->fetch_assoc()) {
                        $time_ago = time_ago($sms['created_at']);
                        $phone_display = substr($sms['recipient_phone'], -4);
                        $status_color = ($sms['status'] == 'sent') ? '#4ade80' : '#ef4444';
                        $status_icon = ($sms['status'] == 'sent') ? 'fa-check-circle' : 'fa-exclamation-circle';
                        $bg_color = ($sms['status'] == 'sent') ? 'rgba(74, 222, 128, 0.1)' : 'rgba(239, 68, 68, 0.1)';
                        
                        echo '<div style="
                            background: ' . $bg_color . ';
                            padding: 12px;
                            border-radius: 8px;
                            margin-bottom: 8px;
                            border-left: 3px solid ' . $status_color . ';
                            display: flex;
                            justify-content: space-between;
                            align-items: center;
                            animation: fadeIn 0.5s ease;
                        ">
                            <div>
                                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 5px;">
                                    <i class="fas ' . $status_icon . '" style="color: ' . $status_color . ';"></i>
                                    <span style="color: #4cc9f0; font-weight: 500;">****' . $phone_display . '</span>
                                </div>
                                <div style="color: rgba(255,255,255,0.7); font-size: 12px;">
                                    ' . substr($sms['message'], 0, 40) . (strlen($sms['message']) > 40 ? '...' : '') . '
                                </div>
                            </div>
                            <div style="text-align: right;">
                                <div style="color: #ccc; font-size: 12px;">' . $time_ago . '</div>
                                <div style="color: ' . $status_color . '; font-size: 11px; margin-top: 3px;">
                                    ' . ucfirst($sms['status']) . '
                                </div>
                            </div>
                        </div>';
                    }
                } else {
                    echo '<div style="text-align: center; padding: 20px; color: rgba(255,255,255,0.5);">
                            <i class="fas fa-inbox" style="font-size: 32px; margin-bottom: 10px;"></i>
                            <p>No SMS activity yet</p>
                            <p style="font-size: 12px;">Send your first SMS to see activity here</p>
                          </div>';
                }
                
                // Time ago function
                function time_ago($datetime) {
                    $time = strtotime($datetime);
                    $now = time();
                    $diff = $now - $time;
                    
                    if ($diff < 60) {
                        return 'Just now';
                    } elseif ($diff < 3600) {
                        $min = floor($diff / 60);
                        return $min . ' min ago';
                    } elseif ($diff < 86400) {
                        $hr = floor($diff / 3600);
                        return $hr . ' hr ago';
                    } else {
                        return date('M d', $time);
                    }
                }
                ?>
            </div>
        </div>
    </div>
    
    <div class="sms-container">

        <div class="sms-contacts">
            <h3 class="section-title" style="font-size: 18px;">
                <i class="fas fa-users"></i>
                Select Contact
            </h3>
            
            <div class="contact-list" id="contactList">
                <?php
                // Database se contacts fetch karo
                include 'config.php';
                
                // Customers fetch karo
                $sql_customers = "SELECT id, full_name, phone, email FROM users WHERE user_type = 'customer' LIMIT 10";
                $result_customers = $conn->query($sql_customers);
                
                // Senders fetch karo (couriers table se)
                $sql_senders = "SELECT DISTINCT sender_name, sender_phone FROM couriers WHERE sender_phone IS NOT NULL AND sender_phone != '' LIMIT 5";
                $result_senders = $conn->query($sql_senders);
                
                // Receivers fetch karo (couriers table se)
                $sql_receivers = "SELECT DISTINCT receiver_name, receiver_phone FROM couriers WHERE receiver_phone IS NOT NULL AND receiver_phone != '' LIMIT 5";
                $result_receivers = $conn->query($sql_receivers);
                
                $contact_count = 0;
                
                // Customers show karo
                if ($result_customers->num_rows > 0) {
                    while($row = $result_customers->fetch_assoc()) {
                        $contact_count++;
                        $initial = substr($row['full_name'], 0, 2);
                        $active = ($contact_count == 1) ? 'active' : '';
                ?>
                <div class="contact-item <?php echo $active; ?>" onclick="selectContact('<?php echo $row['phone']; ?>', '<?php echo addslashes($row['full_name']); ?>')">
                    <div class="contact-avatar"><?php echo strtoupper($initial); ?></div>
                    <div class="contact-info">
                        <h4><?php echo $row['full_name']; ?></h4>
                        <p><?php echo $row['phone']; ?></p>
                    </div>
                </div>
                <?php
                    }
                }
                
                // Senders show karo
                if ($result_senders->num_rows > 0) {
                    while($row = $result_senders->fetch_assoc()) {
                        $contact_count++;
                        $initial = substr($row['sender_name'], 0, 2);
                ?>
                <div class="contact-item" onclick="selectContact('<?php echo $row['sender_phone']; ?>', '<?php echo addslashes($row['sender_name']); ?>')">
                    <div class="contact-avatar" style="background-color: var(--primary-color);"><?php echo strtoupper($initial); ?></div>
                    <div class="contact-info">
                        <h4><?php echo $row['sender_name']; ?></h4>
                        <p><?php echo $row['sender_phone']; ?> (Sender)</p>
                    </div>
                </div>
                <?php
                    }
                }
                
                // Receivers show karo
                if ($result_receivers->num_rows > 0) {
                    while($row = $result_receivers->fetch_assoc()) {
                        $contact_count++;
                        $initial = substr($row['receiver_name'], 0, 2);
                ?>
                <div class="contact-item" onclick="selectContact('<?php echo $row['receiver_phone']; ?>', '<?php echo addslashes($row['receiver_name']); ?>')">
                    <div class="contact-avatar" style="background-color: var(--success-color);"><?php echo strtoupper($initial); ?></div>
                    <div class="contact-info">
                        <h4><?php echo $row['receiver_name']; ?></h4>
                        <p><?php echo $row['receiver_phone']; ?> (Receiver)</p>
                    </div>
                </div>
                <?php
                    }
                }
                
                if ($contact_count == 0) {
                ?>
                <div style="text-align: center; padding: 20px; color: var(--gray-color);">
                    <i class="fas fa-users-slash" style="font-size: 48px; margin-bottom: 15px;"></i>
                    <p>No contacts found</p>
                    <p style="font-size: 14px;">Add customers or couriers first</p>
                </div>
                <?php
                }
                ?>
            </div>
            
            <!-- Search Contacts -->
            <div style="margin-top: 15px;">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchContacts" placeholder="Search contacts..." onkeyup="searchContacts()">
                </div>
            </div>
        </div>
        
        <div class="sms-form-container">
            <form id="smsForm" action="send_sms_processing.php" method="POST">
                <div class="form-group-full">
                    <label for="smsTo">To (Phone Number) *</label>
                    <input type="text" id="smsTo" name="smsTo" class="form-control" placeholder="Enter phone number" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group-full">
                        <label for="smsFrom">From (Your Name/Company) *</label>
                        <input type="text" id="smsFrom" name="smsFrom" class="form-control" placeholder="Enter sender name" value="CourierPro Inc." required>
                    </div>
                    
                    <div class="form-group-full">
                        <label for="smsConsignment">Consignment Number</label>
                        <input type="text" id="smsConsignment" name="smsConsignment" class="form-control" placeholder="Enter consignment number">
                    </div>
                </div>
                
                <div class="form-group-full">
                    <label for="smsTemplate">Select Template</label>
                    <select id="smsTemplate" class="form-control" onchange="applyTemplate()">
                        <option value="">Custom Message</option>
                        <option value="pickup">Pickup Notification</option>
                        <option value="transit">In Transit Update</option>
                        <option value="delivered">Delivery Confirmation</option>
                        <option value="delay">Delay Notification</option>
                        <option value="arrival">Arrived at Branch</option>
                        <option value="out_for_delivery">Out for Delivery</option>
                        <option value="payment">Payment Reminder</option>
                    </select>
                </div>
                
                <div class="form-group-full">
                    <label for="smsMessage">Message *</label>
                    <textarea id="smsMessage" name="smsMessage" class="form-control" rows="8" placeholder="Type your message here..." required></textarea>
                    <div style="display: flex; justify-content: space-between; margin-top: 5px;">
                        <small id="charCount">Characters: 0</small>
                        <small>SMS Count: <span id="smsCount">0</span></small>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="clearForm()">Clear</button>
                    <button type="submit" class="btn" id="sendSmsBtn">
                        <i class="fas fa-paper-plane"></i> Send SMS
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.sms-stat-card:hover {
    transform: translateY(-3px);
    background: rgba(255, 255, 255, 0.12) !important;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Scrollbar styling */
#liveSmsActivity::-webkit-scrollbar {
    width: 5px;
}

#liveSmsActivity::-webkit-scrollbar-track {
    background: rgba(255,255,255,0.05);
    border-radius: 10px;
}

#liveSmsActivity::-webkit-scrollbar-thumb {
    background: rgba(255,255,255,0.2);
    border-radius: 10px;
}
</style>

<script>
// SMS Form Submission - SIMPLE WORKING
document.getElementById('smsForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Validation
    const phone = document.getElementById('smsTo').value.trim();
    const message = document.getElementById('smsMessage').value.trim();
    
    if (!phone) {
        alert('Phone number is required!');
        return;
    }
    
    if (!message) {
        alert('Message is required!');
        return;
    }
    
    // Button loading state
    const submitBtn = document.getElementById('sendSmsBtn');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
    submitBtn.disabled = true;
    
    // Create FormData
    const formData = new FormData(this);
    
    // Send AJAX request
    fetch('send_sms_processing.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        // Reset button
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        
        console.log('Response:', data);
        
        if (data.status === 'success') {
            // Success
            alert('✅ SMS saved to database successfully!\nSMS ID: ' + data.sms_id);
            
            // Clear message field
            document.getElementById('smsMessage').value = '';
            updateCharCount();
            
            // Refresh page to update stats
            setTimeout(() => {
                location.reload();
            }, 1500);
            
        } else {
            // Error
            alert('❌ ' + data.message);
        }
    })
    .catch(error => {
        // Reset button on error
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        
        console.error('Error:', error);
        alert('❌ Network error! Check console for details.');
    });
});

// Character counter
function updateCharCount() {
    const message = document.getElementById('smsMessage').value;
    const charCount = message.length;
    const smsCount = Math.ceil(message.length / 160);
    
    document.getElementById('charCount').textContent = `Characters: ${charCount}`;
    document.getElementById('smsCount').textContent = smsCount;
}

// Template apply
function applyTemplate() {
    const template = document.getElementById('smsTemplate').value;
    const consignment = document.getElementById('smsConsignment').value || 'TRACK123';
    const messageTextarea = document.getElementById('smsMessage');
    
    const templates = {
        'pickup': `Dear Customer,\n\nYour courier ${consignment} has been successfully picked up from the sender. It will be processed at our facility shortly.\n\nThank you for choosing CourierPro!`,
        'transit': `Dear Customer,\n\nYour courier ${consignment} is in transit to the destination branch. Expected arrival: within 24-48 hours.\n\nTrack your shipment on our website.`,
        'delivered': `Dear Customer,\n\nGreat news! Your courier ${consignment} has been successfully delivered to the recipient.\n\nThank you for using CourierPro services!`,
        'delay': `Dear Customer,\n\nWe regret to inform you that your courier ${consignment} is experiencing a slight delay due to unforeseen circumstances. We'll update you as soon as it's back on track.\n\nApologies for the inconvenience.`,
        'arrival': `Dear Customer,\n\nYour courier ${consignment} has arrived at the destination branch and will be out for delivery soon.\n\nPlease ensure someone is available to receive it.`,
        'out_for_delivery': `Dear Customer,\n\nYour courier ${consignment} is out for delivery today. Please keep your phone handy.\n\nDelivery time: 10 AM - 6 PM`,
        'payment': `Dear Customer,\n\nThis is a reminder for pending payment of courier ${consignment}. Please clear the dues at your earliest convenience.\n\nThank you!`
    };
    
    if (template && templates[template]) {
        messageTextarea.value = templates[template];
        updateCharCount();
    }
}

// Contact select
function selectContact(phone, name) {
    document.getElementById('smsTo').value = phone;
    document.querySelectorAll('.contact-item').forEach(item => {
        item.classList.remove('active');
    });
    event.currentTarget.classList.add('active');
}

// Search contacts
function searchContacts() {
    const input = document.getElementById('searchContacts').value.toUpperCase();
    const contacts = document.querySelectorAll('.contact-item');
    
    contacts.forEach(contact => {
        const text = contact.textContent || contact.innerText;
        contact.style.display = text.toUpperCase().indexOf(input) > -1 ? '' : 'none';
    });
}

// Clear form
function clearForm() {
    document.getElementById('smsForm').reset();
    document.getElementById('smsTemplate').value = '';
    updateCharCount();
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Character count
    if (document.getElementById('smsMessage')) {
        document.getElementById('smsMessage').addEventListener('input', updateCharCount);
        updateCharCount();
    }
    
    // Auto select first contact
    const firstContact = document.querySelector('.contact-item');
    if (firstContact) {
        const phone = firstContact.querySelector('p').textContent.split('(')[0].trim();
        const name = firstContact.querySelector('h4').textContent;
        selectContact(phone, name);
    }
});
</script>
            
            <!-- Create Agent Page -->
            <div class="content" id="createAgent">
    <div class="page-header">
        <h1 class="section-title">
            <i class="fas fa-user-plus"></i>
            Create New Agent
        </h1>
    </div>
    
    <div class="form-container">
        <form id="agentCreateForm" action="create_agent.php" method="POST">
            <!-- Form fields yahi rahenge -->
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fas fa-id-card"></i>
                    Agent Details
                </div>
                
                <div class="form-row">
                    <div class="form-group-full">
                        <label for="agentFullName">Full Name *</label>
                        <input type="text" id="agentFullName" name="agentFullName" class="form-control" placeholder="Enter agent's full name" required>
                    </div>
                    
                    <div class="form-group-full">
                        <label for="agentEmail">Email Address *</label>
                        <input type="email" id="agentEmail" name="agentEmail" class="form-control" placeholder="Enter agent's email" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group-full">
                        <label for="agentPhone">Phone Number *</label>
                        <input type="tel" id="agentPhone" name="agentPhone" class="form-control" placeholder="Enter agent's phone number" required>
                    </div>
                    
                    <div class="form-group-full">
                        <label for="agentBranch">Branch Location *</label>
                        <select id="agentBranch" name="agentBranch" class="form-control" required>
                            <option value="">Select branch</option>
                            <option value="1">Karachi Nazimabad Branch</option>
                            <option value="2">Karachi Gulshan Branch</option>
                            <option value="3">Karachi Saddar Branch</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <!-- Login Credentials Section -->
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fas fa-user-shield"></i>
                    Login Credentials
                </div>
                
                <div class="form-row">
                    <div class="form-group-full">
                        <label for="agentUsername">Username *</label>
                        <input type="text" id="agentUsername" name="agentUsername" class="form-control" placeholder="Create username for agent" required>
                    </div>
                    
                    <div class="form-group-full">
                        <label for="agentPassword">Password *</label>
                        <input type="password" id="agentPassword" name="agentPassword" class="form-control" placeholder="Create password" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group-full">
                        <label for="agentRole">Role/Position *</label>
                        <select id="agentRole" name="agentRole" class="form-control" required>
                            <option value="">Select role</option>
                            <option value="branch-manager">Branch Manager</option>
                            <option value="delivery-agent">Delivery Agent</option>
                            <option value="customer-service">Customer Service</option>
                        </select>
                    </div>
                    
                    <div class="form-group-full">
                        <label for="agentStatus">Account Status *</label>
                        <select id="agentStatus" name="agentStatus" class="form-control" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <!-- Agent Address -->
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fas fa-map-marker-alt"></i>
                    Agent Address
                </div>
                
                <div class="form-group-full">
                    <label for="agentAddress">Full Address *</label>
                    <textarea id="agentAddress" name="agentAddress" class="form-control" placeholder="Enter agent's complete address" rows="3" required></textarea>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="reset" class="btn btn-secondary">Clear Form</button>
                <button type="submit" class="btn">Create Agent Account</button>
            </div>
        </form>
    </div>
</div>
            
           <!-- Manage Agent Page - ONLY HTML CHANGES -->
<div class="content" id="manageAgent">
    <div class="page-header">
        <h1 class="section-title">
            <i class="fas fa-users-cog"></i>
            Manage Agents
        </h1>
        
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="agentSearch" placeholder="Search agents by name, phone, branch..." onkeyup="searchAgents()">
        </div>
    </div>
    
    <!-- Agent Statistics -->
    <div style="margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <button class="btn" onclick="window.location.href='create_agent.php'">
                <i class="fas fa-user-plus"></i> Add New Agent
            </button>
        </div>
        
        <div>
            <span style="color: var(--gray-color);">
                <?php
                include 'config.php';
                $sql_count = "SELECT COUNT(*) as total FROM users WHERE user_type = 'agent'";
                $result_count = $conn->query($sql_count);
                $total_agents = $result_count->fetch_assoc()['total'] ?? 0;
                ?>
                Total Agents: <strong><?php echo $total_agents; ?></strong> |
                Active: <strong style="color: var(--success-color);">
                    <?php 
                    $sql_active = "SELECT COUNT(*) as active FROM users WHERE user_type = 'agent' AND status = 'active'";
                    $result_active = $conn->query($sql_active);
                    echo $result_active->fetch_assoc()['active'] ?? 0;
                    ?>
                </strong>
            </span>
        </div>
    </div>
    
    <!-- Agents Grid - USING CUSTOMER-GRID CLASS -->
    <div class="customer-grid" id="agentsContainer">
        <?php
        include 'config.php';
        
        // Fetch all agents with branch details
        $sql = "SELECT u.*, b.branch_name,
                (SELECT COUNT(*) FROM couriers WHERE assigned_agent_id = u.id) as total_assigned,
                (SELECT COUNT(*) FROM couriers WHERE assigned_agent_id = u.id AND current_status = 'delivered') as delivered_count
                FROM users u 
                LEFT JOIN branches b ON u.branch_id = b.id 
                WHERE u.user_type = 'agent' 
                ORDER BY u.created_at DESC";
        $result = $conn->query($sql);
        
        if ($result->num_rows > 0):
            $delay = 1;
            while($agent = $result->fetch_assoc()): 
                // Calculate performance percentage
                $total_assigned = $agent['total_assigned'];
                $delivered = $agent['delivered_count'];
                $performance_rate = ($total_assigned > 0) ? round(($delivered / $total_assigned) * 100) : 0;
                
                // Get initials for avatar
                $initials = substr($agent['full_name'], 0, 2);
        ?>
        <div class="customer-card delay-<?php echo $delay; ?>" id="agent-<?php echo $agent['id']; ?>">
            <div class="customer-header">
                <div class="customer-avatar" style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color));">
                    <?php echo strtoupper($initials); ?>
                </div>
                <div class="customer-info">
                    <h3><?php echo htmlspecialchars($agent['full_name']); ?></h3>
                    <p>
                        <?php 
                        if($agent['total_assigned'] > 0) {
                            echo $agent['total_assigned'] . ' assigned | ' . $performance_rate . '% success';
                        } else {
                            echo 'No shipments assigned';
                        }
                        ?>
                    </p>
                </div>
                <span class="status <?php echo $agent['status'] == 'active' ? 'delivered' : 'pending'; ?>" style="margin-left: auto;">
                    <?php echo ucfirst($agent['status']); ?>
                </span>
            </div>
            
            <div class="customer-details">
                <div class="customer-detail">
                    <i class="fas fa-envelope"></i>
                    <span><?php echo htmlspecialchars($agent['email']); ?></span>
                </div>
                <div class="customer-detail">
                    <i class="fas fa-phone"></i>
                    <span><?php echo htmlspecialchars($agent['phone']); ?></span>
                </div>
                <?php if($agent['branch_name']): ?>
                <div class="customer-detail">
                    <i class="fas fa-map-marker-alt"></i>
                    <span><?php echo htmlspecialchars($agent['branch_name']); ?></span>
                </div>
                <?php endif; ?>
                <div class="customer-detail">
                    <i class="fas fa-user-tag"></i>
                    <span><?php echo ucfirst(str_replace('-', ' ', $agent['user_type'])); ?></span>
                </div>
            </div>
            
            <div class="agent-actions">
                <button class="btn" onclick="viewAgentDetails(<?php echo $agent['id']; ?>)">
                    <i class="fas fa-eye"></i> View
                </button>
                <button class="btn" onclick="editAgent(<?php echo $agent['id']; ?>)">
                    <i class="fas fa-edit"></i> Edit
                </button>
                <button class="btn btn-danger" onclick="toggleAgentStatus(<?php echo $agent['id']; ?>, '<?php echo $agent['status']; ?>')" style="background-color: <?php echo $agent['status'] == 'active' ? 'var(--danger-color)' : 'var(--success-color)'; ?>">
                    <i class="fas fa-power-off"></i> <?php echo $agent['status'] == 'active' ? 'Deactivate' : 'Activate'; ?>
                </button>
            </div>
        </div>
        <?php 
            $delay++;
            if($delay > 4) $delay = 1;
            endwhile; 
        else: 
        ?>
        <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
            <i class="fas fa-users-slash" style="font-size: 64px; color: #ccc; margin-bottom: 20px;"></i>
            <h3 style="color: var(--gray-color); margin-bottom: 10px;">No Agents Found</h3>
            <p style="color: var(--gray-color); margin-bottom: 20px;">Add your first agent to get started</p>
            <button class="btn" onclick="window.location.href='create_agent.php'">
                <i class="fas fa-user-plus"></i> Add First Agent
            </button>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Agent Management Functions
function searchAgents() {
    const input = document.getElementById('agentSearch').value.toUpperCase();
    const agentCards = document.querySelectorAll('.customer-card');
    
    agentCards.forEach(card => {
        const text = card.textContent || card.innerText;
        if (text.toUpperCase().indexOf(input) > -1) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
}

// View Agent Details in new tab
function viewAgentDetails(agentId) {
    window.open('view_agent_details.php?id=' + agentId, '_blank');
}

// Edit Agent
function editAgent(agentId) {
    window.open('edit_agent.php?id=' + agentId, '_blank');
}

// Toggle Agent Status
function toggleAgentStatus(agentId, currentStatus) {
    const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
    const action = currentStatus === 'active' ? 'deactivate' : 'activate';
    const agentName = document.querySelector(`#agent-${agentId} .customer-info h3`).textContent;
    
    if (confirm(`Are you sure you want to ${action} agent "${agentName}"?`)) {
        // Show loading
        const button = event.target;
        const originalHTML = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        button.disabled = true;
        
        // Send AJAX request
        fetch('toggle_agent_status.php?id=' + agentId + '&status=' + newStatus)
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // Update status on card
                    const agentCard = document.getElementById('agent-' + agentId);
                    if (agentCard) {
                        // Update status badge
                        const statusSpan = agentCard.querySelector('.status');
                        if (statusSpan) {
                            statusSpan.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
                            statusSpan.className = 'status ' + (newStatus === 'active' ? 'delivered' : 'pending');
                        }
                        
                        // Update button
                        const toggleBtn = agentCard.querySelector('.btn-danger');
                        if (toggleBtn) {
                            toggleBtn.innerHTML = `<i class="fas fa-power-off"></i> ${newStatus === 'active' ? 'Deactivate' : 'Activate'}`;
                            toggleBtn.style.backgroundColor = newStatus === 'active' ? 'var(--danger-color)' : 'var(--success-color)';
                            toggleBtn.onclick = function() {
                                toggleAgentStatus(agentId, newStatus);
                            };
                        }
                    }
                    
                    // Show success notification
                    showNotification(`✅ Agent ${action}d successfully!`, 'success');
                } else {
                    showNotification(`❌ Error: ${data.message}`, 'error');
                    button.innerHTML = originalHTML;
                    button.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('❌ Network error. Please try again.', 'error');
                button.innerHTML = originalHTML;
                button.disabled = false;
            });
    }
}

// Notification function
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `notification-popup ${type}`;
    notification.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
        <span>${message}</span>
        <i class="fas fa-times close-notification"></i>
    `;
    
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background-color: ${type === 'success' ? '#10b981' : '#ef4444'};
        color: white;
        padding: 15px 20px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        display: flex;
        align-items: center;
        gap: 10px;
        z-index: 9999;
        animation: slideInRight 0.3s ease;
        max-width: 350px;
    `;
    
    document.body.appendChild(notification);
    
    // Close notification on click
    notification.querySelector('.close-notification').addEventListener('click', function() {
        notification.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => {
            if (notification.parentElement) {
                document.body.removeChild(notification);
            }
        }, 300);
    });
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (document.body.contains(notification)) {
            notification.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => {
                if (document.body.contains(notification)) {
                    document.body.removeChild(notification);
                }
            }, 300);
        }
    }, 5000);
    
    return notification;
}
</script>
            
            <!-- Manage Customer Page -->
           <!-- Manage Customer Page - UPDATED -->
<div class="content" id="manageCustomer">
    <div class="page-header">
        <h1 class="section-title">
            <i class="fas fa-address-book"></i>
            Manage Customers
        </h1>
        
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="customerSearch" placeholder="Search customers..." onkeyup="searchCustomers()">
        </div>
    </div>
    
    <!-- Add Customer Button -->
    <div style="margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center;">
        
        <div>
            <span style="color: var(--gray-color);">
                <?php
                include 'config.php';
                // Count only customers from users table
                $sql_count = "SELECT COUNT(*) as total FROM users WHERE user_type = 'customer'";
                $result_count = $conn->query($sql_count);
                $total_customers = $result_count->fetch_assoc()['total'] ?? 0;
                ?>
                Total Customers: <strong><?php echo $total_customers; ?></strong>
            </span>
        </div>
    </div>
    
    <!-- Add Customer Form (Initially Hidden) -->
    <div class="form-container" id="addCustomerForm" style="display: none; margin-bottom: 30px; animation: fadeInUp 0.5s ease;">
        <h3 class="section-title" style="font-size: 18px; margin-bottom: 20px;">
            <i class="fas fa-user-plus"></i>
            Add New Customer
        </h3>
        
        <form id="customerAddForm" action="create_customer.php" method="POST">
            <div class="form-row">
                <div class="form-group-full">
                    <label for="newFullName">Full Name *</label>
                    <input type="text" id="newFullName" name="full_name" class="form-control" placeholder="Enter customer's full name" required>
                </div>
                
                <div class="form-group-full">
                    <label for="newEmail">Email Address *</label>
                    <input type="email" id="newEmail" name="email" class="form-control" placeholder="Enter customer's email" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group-full">
                    <label for="newPhone">Phone Number *</label>
                    <input type="tel" id="newPhone" name="phone" class="form-control" placeholder="Enter customer's phone number" required>
                </div>
                
                <div class="form-group-full">
                    <label for="newUsername">Username *</label>
                    <input type="text" id="newUsername" name="username" class="form-control" placeholder="Create username" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group-full">
                    <label for="newPassword">Password *</label>
                    <input type="password" id="newPassword" name="password" class="form-control" placeholder="Create password" required>
                </div>
                
                <div class="form-group-full">
                    <label for="newCity">City</label>
                    <input type="text" id="newCity" name="city" class="form-control" placeholder="Enter city">
                </div>
            </div>
            
            <div class="form-group-full">
                <label for="newAddress">Address</label>
                <textarea id="newAddress" name="address" class="form-control" placeholder="Enter customer's address" rows="2"></textarea>
            </div>
            
            <div class="form-actions">
                <button type="button" class="btn btn-secondary" onclick="hideAddCustomerForm()">Cancel</button>
                <button type="submit" class="btn">Add Customer</button>
            </div>
        </form>
    </div>
    
    <!-- Edit Customer Form (Hidden) -->
    <div class="form-container" id="editCustomerForm" style="display: none; margin-bottom: 30px; animation: fadeInUp 0.5s ease;">
        <h3 class="section-title" style="font-size: 18px; margin-bottom: 20px;">
            <i class="fas fa-user-edit"></i>
            Edit Customer
        </h3>
        
        <form id="customerEditForm" action="update_customer.php" method="POST">
            <input type="hidden" id="editCustomerId" name="customer_id">
            
            <div class="form-row">
                <div class="form-group-full">
                    <label for="editFullName">Full Name *</label>
                    <input type="text" id="editFullName" name="full_name" class="form-control" required>
                </div>
                
                <div class="form-group-full">
                    <label for="editEmail">Email Address *</label>
                    <input type="email" id="editEmail" name="email" class="form-control" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group-full">
                    <label for="editPhone">Phone Number *</label>
                    <input type="tel" id="editPhone" name="phone" class="form-control" required>
                </div>
                
                <div class="form-group-full">
                    <label for="editUsername">Username *</label>
                    <input type="text" id="editUsername" name="username" class="form-control" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group-full">
                    <label for="editPassword">Password (Leave empty to keep current)</label>
                    <input type="password" id="editPassword" name="password" class="form-control" placeholder="Enter new password">
                </div>
                
                <div class="form-group-full">
                    <label for="editCity">City</label>
                    <input type="text" id="editCity" name="city" class="form-control">
                </div>
            </div>
            
            <div class="form-group-full">
                <label for="editAddress">Address</label>
                <textarea id="editAddress" name="address" class="form-control" rows="2"></textarea>
            </div>
            
            <div class="form-row">
                <div class="form-group-full">
                    <label for="editStatus">Status *</label>
                    <select id="editStatus" name="status" class="form-control" required>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="button" class="btn btn-secondary" onclick="hideEditCustomerForm()">Cancel</button>
                <button type="submit" class="btn">Update Customer</button>
            </div>
        </form>
    </div>
    
    <!-- Customers Grid -->
    <div class="customer-grid" id="customersContainer">
        <?php
        include 'config.php';
        
        // Fetch all customers from users table
        $sql = "SELECT u.*, 
                (SELECT COUNT(*) FROM couriers WHERE customer_id = u.id) as total_shipments,
                (SELECT COUNT(*) FROM couriers WHERE customer_id = u.id AND current_status = 'delivered') as delivered_shipments
                FROM users u 
                WHERE u.user_type = 'customer' 
                ORDER BY u.created_at DESC";
        $result = $conn->query($sql);
        
        if ($result->num_rows > 0):
            $delay = 1;
            while($customer = $result->fetch_assoc()): 
                // Calculate delivery rate
                $total = $customer['total_shipments'];
                $delivered = $customer['delivered_shipments'];
                $delivery_rate = ($total > 0) ? round(($delivered / $total) * 100) : 0;
                
                // Get initials for avatar
                $initials = substr($customer['full_name'], 0, 2);
        ?>
        <div class="customer-card delay-<?php echo $delay; ?>" id="customer-<?php echo $customer['id']; ?>">
            <div class="customer-header">
                <div class="customer-avatar" style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color));">
                    <?php echo strtoupper($initials); ?>
                </div>
                <div class="customer-info">
                    <h3><?php echo htmlspecialchars($customer['full_name']); ?></h3>
                    <p>
                        <?php 
                        if($customer['total_shipments'] > 0) {
                            echo $customer['total_shipments'] . ' shipments | ' . $delivery_rate . '% success';
                        } else {
                            echo 'New Customer';
                        }
                        ?>
                    </p>
                </div>
                <span class="status <?php echo $customer['status'] == 'active' ? 'delivered' : 'pending'; ?>" style="margin-left: auto;">
                    <?php echo ucfirst($customer['status']); ?>
                </span>
            </div>
            
            <div class="customer-details">
                <div class="customer-detail">
                    <i class="fas fa-envelope"></i>
                    <span><?php echo htmlspecialchars($customer['email']); ?></span>
                </div>
                <div class="customer-detail">
                    <i class="fas fa-phone"></i>
                    <span><?php echo htmlspecialchars($customer['phone']); ?></span>
                </div>
                <?php if($customer['city']): ?>
                <div class="customer-detail">
                    <i class="fas fa-map-marker-alt"></i>
                    <span><?php echo htmlspecialchars($customer['city']); ?></span>
                </div>
                <?php endif; ?>
                <div class="customer-detail">
                    <i class="fas fa-calendar"></i>
                    <span>Joined: <?php echo date('M d, Y', strtotime($customer['created_at'])); ?></span>
                </div>
            </div>
            
            <div class="agent-actions">
                <button class="btn" onclick="viewCustomerDetails(<?php echo $customer['id']; ?>)">
                    <i class="fas fa-eye"></i> View
                </button>
                <button class="btn" onclick="editCustomer(<?php echo $customer['id']; ?>)">
                    <i class="fas fa-edit"></i> Edit
                </button>
                <button class="btn btn-danger" onclick="deleteCustomer(<?php echo $customer['id']; ?>, '<?php echo addslashes($customer['full_name']); ?>')">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </div>
        </div>
        <?php 
            $delay++;
            if($delay > 4) $delay = 1;
            endwhile; 
        else: 
        ?>
        <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
            <i class="fas fa-users-slash" style="font-size: 64px; color: #ccc; margin-bottom: 20px;"></i>
            <h3 style="color: var(--gray-color); margin-bottom: 10px;">No Customers Found</h3>
            <p style="color: var(--gray-color); margin-bottom: 20px;">Add your first customer to get started</p>
            <button class="btn" onclick="showAddCustomerForm()">
                <i class="fas fa-user-plus"></i> Add First Customer
            </button>
        </div>
        <?php endif; ?>
    </div>
</div>
            

<!-- Status Count Page - SIMPLE FIX -->
<div class="content" id="statusCount">
    <div class="page-header">
    <h1 class="section-title">
        <i class="fas fa-chart-bar"></i>
        Shipment Status Analytics
    </h1>
    
    <!-- Apply Filter Button - FIXED -->
    <div>
        <button class="btn" onclick="applyFilters()">
            <i class="fas fa-filter"></i> Apply Filters
        </button>
        <button class="btn btn-secondary" onclick="resetFilters()">
            <i class="fas fa-redo"></i> Reset Filters
        </button>
    </div>
</div>

    <div class="filters-container">
        <form id="analyticsFilterForm">
            <div class="filter-row">
                <div class="form-group-full">
                    <label for="dateRange">Date Range</label>
                    <select id="dateRange" name="date_range" class="form-control" onchange="updateCustomDate()">
                        <option value="today">Today</option>
                        <option value="week">This Week</option>
                        <option value="month" selected>This Month</option>
                        <option value="quarter">This Quarter</option>
                        <option value="year">This Year</option>
                        <option value="custom">Custom Range</option>
                    </select>
                </div>
                
                <div class="form-group-full" id="customDateRange" style="display: none;">
                    <div class="form-row">
                        <div class="form-group-full">
                            <label for="start_date">Start Date</label>
                            <input type="date" id="start_date" name="start_date" class="form-control">
                        </div>
                        <div class="form-group-full">
                            <label for="end_date">End Date</label>
                            <input type="date" id="end_date" name="end_date" class="form-control">
                        </div>
                    </div>
                </div>
                
                <div class="form-group-full">
                    <label for="branchFilter">Branch Filter</label>
                    <select id="branchFilter" name="branch_id" class="form-control">
                        <option value="all">All Branches</option>
                        <?php
                        include 'config.php';
                        $sql_branches = "SELECT id, branch_name FROM branches ORDER BY branch_name";
                        $result_branches = $conn->query($sql_branches);
                        while($branch = $result_branches->fetch_assoc()):
                        ?>
                        <option value="<?php echo $branch['id']; ?>"><?php echo $branch['branch_name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-group-full">
                    <label for="courierTypeFilter">Courier Type</label>
                    <select id="courierTypeFilter" name="package_type" class="form-control">
                        <option value="all">All Types</option>
                        <option value="document">Document</option>
                        <option value="parcel">Parcel</option>
                        <option value="express">Express</option>
                        <option value="fragile">Fragile Items</option>
                        <option value="heavy">Heavy Goods</option>
                    </select>
                </div>
            </div>
        </form>
    </div>
    
    <?php
    include 'config.php';
    
    // Default filters
    $date_range = isset($_GET['date_range']) ? $_GET['date_range'] : 'month';
    $branch_id = isset($_GET['branch_id']) && $_GET['branch_id'] != 'all' ? $_GET['branch_id'] : null;
    $package_type = isset($_GET['package_type']) && $_GET['package_type'] != 'all' ? $_GET['package_type'] : null;
    $start_date = isset($_GET['start_date']) ? $_GET['start_date'] : null;
    $end_date = isset($_GET['end_date']) ? $_GET['end_date'] : null;
    
    // Build WHERE clause based on filters
    $where_conditions = [];
    $params = [];
    
    // Date range filter
    if ($date_range == 'custom' && $start_date && $end_date) {
        $where_conditions[] = "DATE(created_at) BETWEEN ? AND ?";
        $params[] = $start_date;
        $params[] = $end_date;
    } elseif ($date_range != 'custom') {
        switch ($date_range) {
            case 'today':
                $where_conditions[] = "DATE(created_at) = CURDATE()";
                break;
            case 'week':
                $where_conditions[] = "YEARWEEK(created_at) = YEARWEEK(CURDATE())";
                break;
            case 'month':
                $where_conditions[] = "MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())";
                break;
            case 'quarter':
                $where_conditions[] = "QUARTER(created_at) = QUARTER(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())";
                break;
            case 'year':
                $where_conditions[] = "YEAR(created_at) = YEAR(CURDATE())";
                break;
        }
    }
    
    // Branch filter
    if ($branch_id) {
        $where_conditions[] = "(from_branch_id = ? OR to_branch_id = ?)";
        $params[] = $branch_id;
        $params[] = $branch_id;
    }
    
    // Package type filter
    if ($package_type) {
        $where_conditions[] = "package_type = ?";
        $params[] = $package_type;
    }
    
    $where_sql = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";
    
    // Get statistics with filters
    // 1. Total Couriers
    $sql_total = "SELECT COUNT(*) as total FROM couriers $where_sql";
    $stmt_total = $conn->prepare($sql_total);
    if (!empty($params)) {
        $types = str_repeat('s', count($params));
        $stmt_total->bind_param($types, ...$params);
    }
    $stmt_total->execute();
    $result_total = $stmt_total->get_result();
    $filtered_total_couriers = $result_total->fetch_assoc()['total'] ?? 0;
    
    // 2. In Progress Couriers
    $sql_in_progress = "SELECT COUNT(*) as in_progress FROM couriers $where_sql 
                       AND current_status IN ('in_transit', 'out_for_delivery', 'at_branch')";
    $stmt_in_progress = $conn->prepare($sql_in_progress);
    if (!empty($params)) {
        $stmt_in_progress->bind_param($types, ...$params);
    }
    $stmt_in_progress->execute();
    $result_in_progress = $stmt_in_progress->get_result();
    $filtered_in_progress = $result_in_progress->fetch_assoc()['in_progress'] ?? 0;
    
    // 3. Delivered Couriers
    $sql_delivered = "SELECT COUNT(*) as delivered FROM couriers $where_sql 
                     AND current_status = 'delivered'";
    $stmt_delivered = $conn->prepare($sql_delivered);
    if (!empty($params)) {
        $stmt_delivered->bind_param($types, ...$params);
    }
    $stmt_delivered->execute();
    $result_delivered = $stmt_delivered->get_result();
    $filtered_delivered = $result_delivered->fetch_assoc()['delivered'] ?? 0;
    
    // 4. Pending Couriers
    $sql_pending = "SELECT COUNT(*) as pending FROM couriers $where_sql 
                   AND current_status = 'pending'";
    $stmt_pending = $conn->prepare($sql_pending);
    if (!empty($params)) {
        $stmt_pending->bind_param($types, ...$params);
    }
    $stmt_pending->execute();
    $result_pending = $stmt_pending->get_result();
    $filtered_pending = $result_pending->fetch_assoc()['pending'] ?? 0;
    
    // 5. Total Revenue
    $sql_total_payments = "SELECT SUM(charges) as total_payments FROM couriers $where_sql";
    $stmt_total_payments = $conn->prepare($sql_total_payments);
    if (!empty($params)) {
        $stmt_total_payments->bind_param($types, ...$params);
    }
    $stmt_total_payments->execute();
    $result_total_payments = $stmt_total_payments->get_result();
    $filtered_total_payments = $result_total_payments->fetch_assoc()['total_payments'] ?? 0;
    
    // 6. Collected Revenue
    $sql_revenue = "SELECT SUM(charges) as collected_revenue FROM couriers $where_sql 
                   AND payment_status = 'paid'";
    $stmt_revenue = $conn->prepare($sql_revenue);
    if (!empty($params)) {
        $stmt_revenue->bind_param($types, ...$params);
    }
    $stmt_revenue->execute();
    $result_revenue = $stmt_revenue->get_result();
    $filtered_collected_revenue = $result_revenue->fetch_assoc()['collected_revenue'] ?? 0;
    
    // Calculate percentages
    $filtered_total = max($filtered_total_couriers, 1);
    $filtered_pending_percent = round(($filtered_pending / $filtered_total) * 100);
    $filtered_in_progress_percent = round(($filtered_in_progress / $filtered_total) * 100);
    $filtered_delivered_percent = round(($filtered_delivered / $filtered_total) * 100);
    
    // Get monthly data for chart
    $sql_monthly = "SELECT 
        DATE_FORMAT(created_at, '%Y-%m') as month,
        COUNT(*) as total,
        SUM(CASE WHEN current_status = 'delivered' THEN 1 ELSE 0 END) as delivered,
        SUM(CASE WHEN current_status = 'pending' THEN 1 ELSE 0 END) as pending,
        SUM(CASE WHEN current_status IN ('in_transit', 'out_for_delivery', 'at_branch') THEN 1 ELSE 0 END) as in_progress
        FROM couriers 
        WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
        GROUP BY DATE_FORMAT(created_at, '%Y-%m')
        ORDER BY month ASC";
    
    $result_monthly = $conn->query($sql_monthly);
    $monthly_data = [];
    $monthly_labels = [];
    $monthly_total = [];
    $monthly_delivered = [];
    $monthly_pending = [];
    $monthly_in_progress = [];
    
    while($row = $result_monthly->fetch_assoc()) {
        $monthly_labels[] = date('M Y', strtotime($row['month'] . '-01'));
        $monthly_total[] = $row['total'];
        $monthly_delivered[] = $row['delivered'];
        $monthly_pending[] = $row['pending'];
        $monthly_in_progress[] = $row['in_progress'];
    }
    ?>
    
    <!-- Stats Cards with Filtered Data -->
    <div class="stats-cards">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $filtered_total_couriers; ?></h3>
                <p>Total Shipments</p>
                <?php if (!empty($where_conditions)): ?>
                <small style="color: var(--gray-color); font-size: 12px;">
                    (Filtered)
                </small>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $filtered_pending; ?></h3>
                <p>Pending (<?php echo $filtered_pending_percent; ?>%)</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-truck-loading"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $filtered_in_progress; ?></h3>
                <p>In Progress (<?php echo $filtered_in_progress_percent; ?>%)</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-check-double"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $filtered_delivered; ?></h3>
                <p>Delivered (<?php echo $filtered_delivered_percent; ?>%)</p>
            </div>
        </div>
        
        <!-- Revenue Card -->
        <div class="stat-card delay-5" style="grid-column: span 2;">
            <div class="stat-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-info">
                <h3 style="display: flex; align-items: center; gap: 10px;">
                    <span style="font-size: 24px; color: var(--gray-color);">PKR:</span>
                    <?php echo number_format($filtered_total_payments, 2); ?>
                </h3>
                <p>Total Payments</p>
                <div style="font-size: 14px; color: #6c757d; margin-top: 8px;">
                    Pending: PKR <?php echo number_format(($filtered_total_payments - $filtered_collected_revenue), 2); ?> | 
                    Collected: PKR <?php echo number_format($filtered_collected_revenue, 2); ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Charts Section -->
    <div class="chart-container">
        <h3 class="section-title" style="font-size: 18px; margin-bottom: 20px;">
            <i class="fas fa-chart-pie"></i>
            Status Distribution
        </h3>
        <div id="pieChartContainer" style="height: 300px;"></div>
    </div>
    
    <!-- Detailed Statistics Table -->
    <div class="table-container">
        <h3 class="section-title" style="font-size: 18px; margin-bottom: 20px;">
            <i class="fas fa-table"></i>
            Detailed Statistics
        </h3>
        
        <table>
            <thead>
                <tr>
                    <th>Status</th>
                    <th>Count</th>
                    <th>Percentage</th>
                    <th>Revenue (PKR)</th>
                    <th>Avg. Delivery Time</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span class="status pending">Pending</span></td>
                    <td><?php echo $filtered_pending; ?></td>
                    <td><?php echo $filtered_pending_percent; ?>%</td>
                    <td><?php echo number_format($filtered_pending * ($filtered_total_payments / $filtered_total), 2); ?></td>
                    <td>-</td>
                </tr>
                <tr>
                    <td><span class="status in-progress">In Progress</span></td>
                    <td><?php echo $filtered_in_progress; ?></td>
                    <td><?php echo $filtered_in_progress_percent; ?>%</td>
                    <td><?php echo number_format($filtered_in_progress * ($filtered_total_payments / $filtered_total), 2); ?></td>
                    <td>3-5 days</td>
                </tr>
                <tr>
                    <td><span class="status delivered">Delivered</span></td>
                    <td><?php echo $filtered_delivered; ?></td>
                    <td><?php echo $filtered_delivered_percent; ?>%</td>
                    <td><?php echo number_format($filtered_delivered * ($filtered_total_payments / $filtered_total), 2); ?></td>
                    <td>2.5 days</td>
                </tr>
                <tr style="font-weight: bold; background-color: #f8f9fa;">
                    <td>Total</td>
                    <td><?php echo $filtered_total_couriers; ?></td>
                    <td>100%</td>
                    <td><?php echo number_format($filtered_total_payments, 2); ?></td>
                    <td>3.2 days</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
            
            <!-- Download Reports Page -->
<div class="content" id="downloadReports">
    <div class="page-header">
        <h1 class="section-title">
            <i class="fas fa-download"></i>
            Download Reports
        </h1>
    </div>
    
    <div class="form-container">
        <form id="downloadReportForm" action="generate_report.php" method="POST" target="_blank">
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fas fa-cog"></i>
                    Report Configuration
                </div>
                
                <div class="form-row">
                    <div class="form-group-full">
                        <label for="report_type">Report Type *</label>
                        <select id="report_type" name="report_type" class="form-control" required>
                            <option value="shipment">Shipment Report</option>
                            <option value="agent">Agent Performance</option>
                            <option value="customer">Customer Report</option>
                            <option value="financial">Financial Report</option>
                            <option value="delivery">Delivery Performance</option>
                        </select>
                    </div>
                    
                    <div class="form-group-full">
                        <label for="report_format">Report Format *</label>
                        <select id="report_format" name="report_format" class="form-control" required>
                            <option value="csv">CSV File</option>
                            <option value="excel">Excel (XLSX)</option>
                            <option value="pdf">PDF Document</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fas fa-calendar-alt"></i>
                    Date Range
                </div>
                
                <div class="form-row">
                    <div class="form-group-full">
                        <label for="start_date">Start Date *</label>
                        <input type="date" id="start_date" name="start_date" class="form-control" value="<?php echo date('Y-m-d', strtotime('-30 days')); ?>" required>
                    </div>
                    
                    <div class="form-group-full">
                        <label for="end_date">End Date *</label>
                        <input type="date" id="end_date" name="end_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>
            </div>
            
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fas fa-filter"></i>
                    Filters
                </div>
                
                <div class="form-row">
                    <div class="form-group-full">
                        <label for="branch_id">Branch</label>
                        <select id="branch_id" name="branch_id" class="form-control">
                            <option value="all">All Branches</option>
                            <?php
                            include 'config.php';
                            $sql_branches = "SELECT id, branch_name FROM branches ORDER BY branch_name";
                            $result_branches = $conn->query($sql_branches);
                            while($branch = $result_branches->fetch_assoc()):
                            ?>
                            <option value="<?php echo $branch['id']; ?>"><?php echo $branch['branch_name']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group-full">
                        <label for="status">Shipment Status</label>
                        <select id="status" name="status" class="form-control">
                            <option value="all">All Statuses</option>
                            <option value="pending">Pending</option>
                            <option value="in_transit">In Transit</option>
                            <option value="out_for_delivery">Out for Delivery</option>
                            <option value="delivered">Delivered</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group-full">
                        <label for="agent_id">Agent</label>
                        <select id="agent_id" name="agent_id" class="form-control">
                            <option value="all">All Agents</option>
                            <?php
                            $sql_agents = "SELECT id, full_name FROM users WHERE user_type = 'agent' ORDER BY full_name";
                            $result_agents = $conn->query($sql_agents);
                            while($agent = $result_agents->fetch_assoc()):
                            ?>
                            <option value="<?php echo $agent['id']; ?>"><?php echo $agent['full_name']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group-full">
                        <label for="courier_type">Courier Type</label>
                        <select id="courier_type" name="courier_type" class="form-control">
                            <option value="all">All Types</option>
                            <option value="document">Document</option>
                            <option value="parcel">Parcel</option>
                            <option value="express">Express</option>
                            <option value="fragile">Fragile Items</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="form-actions">
              
                <button type="submit" class="btn" id="generateReportBtn">
                    <i class="fas fa-download"></i> Generate & Download Report
                </button>
            </div>
        </form>
    </div>
    
    <!-- Report History Section -->
    <div class="table-container" style="margin-top: 30px;">
        <h3 class="section-title" style="font-size: 18px;">
            <i class="fas fa-history"></i>
            Recent Generated Reports
        </h3>
        
        <div id="reportHistory">
            <?php
            include 'config.php';
            $sql_reports = "SELECT r.*, u.full_name as generated_by_name 
                           FROM reports r 
                           LEFT JOIN users u ON r.generated_by = u.id 
                           ORDER BY r.created_at DESC 
                           LIMIT 10";
            $result_reports = $conn->query($sql_reports);
            
            if ($result_reports->num_rows > 0):
            ?>
            <table>
                <thead>
                    <tr>
                        <th>Report Name</th>
                        <th>Generated On</th>
                        <th>Type</th>
                        <th>Format</th>
                        <th>Generated By</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($report = $result_reports->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($report['report_name']); ?></td>
                        <td><?php echo date('Y-m-d H:i', strtotime($report['created_at'])); ?></td>
                        <td><?php echo ucfirst($report['report_type']); ?></td>
                        <td><?php echo strtoupper($report['file_type']); ?></td>
                        <td><?php echo htmlspecialchars($report['generated_by_name']); ?></td>
                        <td>
                            <div class="action-icons">
                                <a href="#" onclick="downloadReport(<?php echo $report['id']; ?>)" title="Download">
                                    <i class="fas fa-download"></i>
                                </a>
                                <a href="#" onclick="deleteReport(<?php echo $report['id']; ?>)" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div style="text-align: center; padding: 30px; color: var(--gray-color);">
                <i class="fas fa-file-alt" style="font-size: 48px; margin-bottom: 15px;"></i>
                <p>No reports generated yet</p>
                <p style="font-size: 14px;">Generate your first report using the form above</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// SIMPLE FIX - Just date validation, button auto-refresh
document.getElementById('downloadReportForm').addEventListener('submit', function(e) {
    // Validate dates
    const startDate = new Date(document.getElementById('start_date').value);
    const endDate = new Date(document.getElementById('end_date').value);
    
    if (startDate > endDate) {
        e.preventDefault();
        alert('Start date cannot be after end date!');
        return false;
    }
    
    // Button ko temporarily disable karo (1 second ke liye)
    const btn = document.getElementById('generateReportBtn');
    btn.disabled = true;
    
    // 1 second baad button enable ho jaye
    setTimeout(() => {
        btn.disabled = false;
    }, 1000);
    
    // Allow form submission
    return true;
});

// On page load, check and reset button if needed
document.addEventListener('DOMContentLoaded', function() {
    const lastReportTime = localStorage.getItem('lastReportTime');
    const btn = document.getElementById('generateReportBtn');
    
    if (lastReportTime && btn) {
        const timeDiff = Date.now() - parseInt(lastReportTime);
        
        // If report was generated more than 10 seconds ago, reset button
        if (timeDiff > 10000) {
            resetReportButton();
        }
    }
    
    // Also reset button when user focuses back on the page
    window.addEventListener('focus', resetReportButton);
    
    // Function to reset button
    function resetReportButton() {
        const btn = document.getElementById('generateReportBtn');
        if (btn && btn.dataset.originalHTML) {
            btn.innerHTML = btn.dataset.originalHTML;
            btn.disabled = btn.dataset.originalDisabled === 'true';
            localStorage.removeItem('lastReportTime');
        }
    }
});

function previewReport() {
    // Collect form data
    const formData = new FormData(document.getElementById('downloadReportForm'));
    
    // Convert to URL parameters
    const params = new URLSearchParams();
    for (const [key, value] of formData) {
        params.append(key, value);
    }
    
    // Open preview in new tab
    window.open('preview_report.php?' + params.toString(), '_blank');
}

function loadReportHistory() {
    fetch('get_report_history.php')
        .then(response => response.text())
        .then(html => {
            document.getElementById('reportHistory').innerHTML = html;
        })
        .catch(error => {
            console.error('Error loading report history:', error);
        });
}

function downloadReport(reportId) {
    window.open('download_report.php?id=' + reportId, '_blank');
}

function deleteReport(reportId) {
    if (confirm('Are you sure you want to delete this report?')) {
        fetch('delete_report.php?id=' + reportId)
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    loadReportHistory();
                    showNotification('✅ Report deleted successfully!', 'success');
                } else {
                    showNotification('❌ ' + data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('❌ Network error', 'error');
            });
    }
}
</script>
            
           <div class="content" id="trackShipment">
    <div class="track-container">
        <h1 class="section-title" style="text-align: center; margin-bottom: 30px;">
            <i class="fas fa-search"></i>
            Track Your Shipment
        </h1>
        
        <div class="track-input">
            <input type="text" placeholder="Enter consignment number (e.g., CR202403250001)" 
                   id="trackingNumber" required>
            <button class="btn" id="trackBtn">Track Shipment</button>
        </div>
        
        <!-- Add this container to show results -->
        <div id="trackingResult" style="margin-top: 30px;"></div>
    </div>
</div>

<script>
document.getElementById('trackBtn').addEventListener('click', function() {
    const trackingNumber = document.getElementById('trackingNumber').value.trim();
    const trackingResult = document.getElementById('trackingResult');
    
    if (!trackingNumber) {
        trackingResult.innerHTML = `
            <div style="color: var(--danger-color); text-align: center; padding: 20px;">
                <i class="fas fa-exclamation-circle"></i>
                Please enter a tracking number
            </div>
        `;
        trackingResult.style.display = 'block';
        return;
    }
    
    // Show loading
    trackingResult.innerHTML = `
        <div style="text-align: center; padding: 40px;">
            <i class="fas fa-spinner fa-spin" style="font-size: 32px; color: var(--primary-color);"></i>
            <p style="margin-top: 15px; color: var(--gray-color);">Searching for shipment...</p>
        </div>
    `;
    trackingResult.style.display = 'block';
    
    // AJAX call
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'get_tracking.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        if (xhr.status === 200) {
            // Add fade-in animation
            trackingResult.innerHTML = xhr.responseText;
            trackingResult.style.opacity = '0';
            trackingResult.style.display = 'block';
            
            // Animate the result
            setTimeout(() => {
                trackingResult.style.transition = 'opacity 0.5s ease';
                trackingResult.style.opacity = '1';
                
                // Animate timeline items
                const timelineItems = trackingResult.querySelectorAll('.timeline-item');
                timelineItems.forEach((item, index) => {
                    setTimeout(() => {
                        item.style.opacity = '0';
                        item.style.transform = 'translateY(10px)';
                        item.style.transition = 'all 0.3s ease';
                        
                        setTimeout(() => {
                            item.style.opacity = '1';
                            item.style.transform = 'translateY(0)';
                        }, 50);
                    }, index * 100);
                });
            }, 50);
        }
    };
    
    xhr.onerror = function() {
        trackingResult.innerHTML = `
            <div style="color: var(--danger-color); text-align: center; padding: 20px;">
                <i class="fas fa-exclamation-triangle"></i>
                Network error. Please try again.
            </div>
        `;
    };
    
    // Send tracking number to PHP
    xhr.send('tracking_number=' + encodeURIComponent(trackingNumber));
});

// Allow Enter key to trigger search
document.getElementById('trackingNumber').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        document.getElementById('trackBtn').click();
    }
});
</script>
            
       
       <script>


// Delete courier with confirmation
function confirmDelete(courierId, trackingNumber) {
    if (confirm(`Are you sure you want to delete courier ${trackingNumber}?\nThis action cannot be undone!`)) {
        // Show loading on the delete button
        const deleteBtn = event.target.closest('a');
        const originalHTML = deleteBtn.innerHTML;
        deleteBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        deleteBtn.style.pointerEvents = 'none';
        
        // Send delete request
        fetch('delete_courier.php?id=' + courierId)
            .then(response => {
                // Check if redirecting to login
                if (response.redirected && response.url.includes('login.php')) {
                    throw new Error('Session expired. Please login again.');
                }
                return response.text();
            })
            .then(data => {
                console.log('Delete response:', data);
                
                // Remove the row from table
                const row = deleteBtn.closest('tr');
                if (row) {
                    // Animation for deletion
                    row.style.transition = 'all 0.5s ease';
                    row.style.opacity = '0';
                    row.style.transform = 'translateX(-100px)';
                    
                    setTimeout(() => {
                        row.remove();
                        
                        // Show success notification
                        showNotification('✅ Courier deleted successfully!', 'success');
                        
                        // Reload page after 1 second to refresh stats
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    }, 500);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error: ' + error.message);
                deleteBtn.innerHTML = originalHTML;
                deleteBtn.style.pointerEvents = 'auto';
            });
        
        return false; // Prevent default link behavior
    }
    return false; // Prevent default link behavior
}

// Improved notification function
function showNotification(message, type = 'success') {
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.custom-notification');
    existingNotifications.forEach(notif => notif.remove());
    
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `custom-notification ${type}`;
    notification.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
        <span>${message}</span>
        <i class="fas fa-times close-notification"></i>
    `;
    
    // Add styles for notification
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background-color: ${type === 'success' ? '#10b981' : '#ef4444'};
        color: white;
        padding: 15px 20px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        display: flex;
        align-items: center;
        gap: 10px;
        z-index: 9999;
        animation: slideInRight 0.3s ease;
        max-width: 350px;
        border-left: 5px solid ${type === 'success' ? '#059669' : '#dc2626'};
    `;
    
    document.body.appendChild(notification);
    
    // Close notification on click
    notification.querySelector('.close-notification').addEventListener('click', function() {
        notification.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => {
            if (notification.parentElement) {
                document.body.removeChild(notification);
            }
        }, 300);
    });
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (document.body.contains(notification)) {
            notification.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => {
                if (document.body.contains(notification)) {
                    document.body.removeChild(notification);
                }
            }, 300);
        }
    }, 5000);
    
    return notification;
}



        document.addEventListener('DOMContentLoaded', function() {
            // Sidebar toggle for mobile
            document.getElementById('menuToggle').addEventListener('click', function() {
                document.querySelector('.sidebar').classList.toggle('active');
            });
            
            // Page navigation
            const menuItems = document.querySelectorAll('.menu-item, .action-btn');
            const contentPages = document.querySelectorAll('.content');
            const pageTitle = document.getElementById('pageTitle');
            
            menuItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const pageId = this.getAttribute('data-page');
                    if (!pageId) return;
                    
                    // Update active menu item
                    document.querySelectorAll('.menu-item').forEach(menu => {
                        menu.classList.remove('active');
                    });
                    
                    if (this.classList.contains('menu-item')) {
                        this.classList.add('active');
                    } else {
                        // Find corresponding menu item for action button
                        const correspondingMenuItem = document.querySelector(`.menu-item[data-page="${pageId}"]`);
                        if (correspondingMenuItem) {
                            correspondingMenuItem.classList.add('active');
                        }
                    }
                    
                    // Update page title
                    const pageTitles = {
                        'dashboard': 'Dashboard',
                        'newCourier': 'Create New Courier',
                        'viewCouriers': 'View All Couriers',
                        'sendSms': 'Send SMS',
                        'createAgent': 'Create Agent',
                        'manageAgent': 'Manage Agents',
                        'manageCustomer': 'Manage Customers',
                        'statusCount': 'Status Analytics',
                        'downloadReports': 'Download Reports',
                        'trackShipment': 'Track Shipment',
                      
                    };
                    
                    pageTitle.textContent = pageTitles[pageId] || 'Dashboard';
                    
                    // Hide all content pages
                    contentPages.forEach(page => {
                        page.classList.remove('active');
                    });
                    
                    // Show selected page
                    document.getElementById(pageId).classList.add('active');
                    
                    // Close sidebar on mobile after selection
                    if (window.innerWidth <= 1024) {
                        document.querySelector('.sidebar').classList.remove('active');
                    }
                    
                    // Animate elements on new page
                    setTimeout(() => {
                        animatePageElements(pageId);
                    }, 100);
                });
            });
            
            // Track shipment functionality
            document.getElementById('trackBtn').addEventListener('click', function() {
                const trackingNumber = document.getElementById('trackingNumber').value.trim();
                const trackingResult = document.getElementById('trackingResult');
                const noTrackingResult = document.getElementById('noTrackingResult');
                
                if (trackingNumber === 'CP-2023-00125' || trackingNumber === '') {
                    // Show tracking result
                    trackingResult.style.display = 'block';
                    noTrackingResult.style.display = 'none';
                    
                    // Animate timeline items
                    const timelineItems = document.querySelectorAll('.timeline-item');
                    timelineItems.forEach((item, index) => {
                        setTimeout(() => {
                            item.style.opacity = '0';
                            item.style.transform = 'translateX(-20px)';
                            item.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                            
                            setTimeout(() => {
                                item.style.opacity = '1';
                                item.style.transform = 'translateX(0)';
                            }, 100);
                        }, index * 100);
                    });
                } else {
                    // Show no result
                    trackingResult.style.display = 'none';
                    noTrackingResult.style.display = 'block';
                    
                    // Animate no result
                    noTrackingResult.style.opacity = '0';
                    noTrackingResult.style.transform = 'translateY(20px)';
                    noTrackingResult.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    
                    setTimeout(() => {
                        noTrackingResult.style.opacity = '1';
                        noTrackingResult.style.transform = 'translateY(0)';
                    }, 100);
                }
            });
            
            // Contact selection in SMS page
            const contactItems = document.querySelectorAll('.contact-item');
            contactItems.forEach(item => {
                item.addEventListener('click', function() {
                    contactItems.forEach(contact => contact.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Update SMS form with contact info
                    const contactName = this.querySelector('h4').textContent;
                    const contactPhone = this.querySelector('p').textContent;
                    
                    document.getElementById('smsTo').value = contactPhone;
                    
                    // Animate contact selection
                    this.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 200);
                });
            });
            
            // Form submissions - MODIFIED VERSION
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    // Only show loading animation but allow form to submit
                    const submitBtn = this.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        const originalText = submitBtn.innerHTML;
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
                        submitBtn.disabled = true;
                        
                        // Auto reset after 5 seconds if form doesn't submit
                        setTimeout(() => {
                            submitBtn.innerHTML = originalText;
                            submitBtn.disabled = false;
                        }, 5000);
                    }
                    // Form will submit normally to PHP file
                });
            });
            
            // Initialize dashboard animations
            function animateDashboardElements() {
                // Animate stat cards
                const statCards = document.querySelectorAll('.stat-card');
                statCards.forEach((card, index) => {
                    setTimeout(() => {
                        card.classList.add('animated');
                    }, index * 150);
                });
                
                // Animate action buttons
                const actionButtons = document.querySelectorAll('.action-btn');
                actionButtons.forEach((btn, index) => {
                    setTimeout(() => {
                        btn.classList.add('animated');
                    }, index * 100);
                });
            }
            
            // Animate elements on page load
            function animatePageElements(pageId) {
                // Animate cards on agent management page
                if (pageId === 'manageAgent') {
                    const agentCards = document.querySelectorAll('.agent-card');
                    agentCards.forEach((card, index) => {
                        card.style.opacity = '0';
                        card.style.transform = 'translateY(20px)';
                        card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                        
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'translateY(0)';
                        }, index * 150);
                    });
                }
                
                // Animate customer cards
                if (pageId === 'manageCustomer') {
                    const customerCards = document.querySelectorAll('.customer-card');
                    customerCards.forEach((card, index) => {
                        card.style.opacity = '0';
                        card.style.transform = 'translateY(20px)';
                        card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                        
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'translateY(0)';
                        }, index * 150);
                    });
                }
                
                // Animate form container
                const formContainer = document.querySelector('.form-container');
                if (formContainer) {
                    formContainer.style.opacity = '0';
                    formContainer.style.transform = 'translateY(20px)';
                    formContainer.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    
                    setTimeout(() => {
                        formContainer.style.opacity = '1';
                        formContainer.style.transform = 'translateY(0)';
                    }, 100);
                }
                
                // Animate table container
                const tableContainer = document.querySelector('.table-container');
                if (tableContainer) {
                    tableContainer.style.opacity = '0';
                    tableContainer.style.transform = 'translateY(20px)';
                    tableContainer.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    
                    setTimeout(() => {
                        tableContainer.style.opacity = '1';
                        tableContainer.style.transform = 'translateY(0)';
                    }, 100);
                }
            }
            
            // Notification function
            function showNotification(message, type = 'info') {
                // Create notification element
                const notification = document.createElement('div');
                notification.className = `notification-popup ${type}`;
                notification.innerHTML = `
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'}"></i>
                    <span>${message}</span>
                    <i class="fas fa-times close-notification"></i>
                `;
                
                // Add styles for notification
                notification.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background-color: ${type === 'success' ? 'var(--success-color)' : 'var(--primary-color)'};
                    color: white;
                    padding: 15px 20px;
                    border-radius: 10px;
                    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
                    display: flex;
                    align-items: center;
                    gap: 10px;
                    z-index: 9999;
                    animation: slideInRight 0.3s ease;
                    max-width: 350px;
                `;
                
                document.body.appendChild(notification);
                
                // Close notification on click
                notification.querySelector('.close-notification').addEventListener('click', function() {
                    notification.style.animation = 'slideOutRight 0.3s ease';
                    setTimeout(() => {
                        document.body.removeChild(notification);
                    }, 300);
                });
                
                // Auto remove after 5 seconds
                setTimeout(() => {
                    if (document.body.contains(notification)) {
                        notification.style.animation = 'slideOutRight 0.3s ease';
                        setTimeout(() => {
                            if (document.body.contains(notification)) {
                                document.body.removeChild(notification);
                            }
                        }, 300);
                    }
                }, 5000);
            }
            
            // Add CSS for notification animations
            const style = document.createElement('style');
            style.textContent = `
                @keyframes slideInRight {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
                
                @keyframes slideOutRight {
                    from { transform: translateX(0); opacity: 1; }
                    to { transform: translateX(100%); opacity: 0; }
                }
                
                .notification-popup i.fa-times {
                    cursor: pointer;
                    margin-left: 10px;
                }
            `;
            document.head.appendChild(style);
            
            // Initialize dashboard animations
            animateDashboardElements();
            
            // ===========================================
            // COURIER MANAGEMENT FUNCTIONS - ADDED CODE
            // ===========================================
            
            // View Courier Details
            window.viewCourier = function(courierId) {
                window.open('view_courier_details.php?id=' + courierId, '_blank');
            }
            
            // Edit Courier
            window.editCourier = function(courierId) {
                window.location.href = 'edit_courier.php?id=' + courierId;
            }
            
           // Delete Courier with confirmation
window.deleteCourier = function(courierId) {
    if (confirm('Are you sure you want to delete this courier?\nThis action cannot be undone!')) {
        // Loading animation
        const btn = event.target;
        const originalHTML = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        btn.style.pointerEvents = 'none';
        
        // AJAX call for deletion
        fetch('delete_courier.php?id=' + courierId)
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                // Success notification
                showNotification('success', 'Courier deleted successfully!');
                
                // Remove row from table
                const row = btn.closest('tr');
                if (row) {
                    row.style.opacity = '0';
                    row.style.transform = 'translateX(-100%)';
                    setTimeout(() => {
                        row.remove();
                        
                        // Reload page after 1 second
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    }, 300);
                }
            } else {
                showNotification('error', data.message);
                btn.innerHTML = originalHTML;
                btn.style.pointerEvents = 'auto';
            }
        })
        .catch(error => {
            showNotification('error', 'Network error! Please try again.');
            btn.innerHTML = originalHTML;
            btn.style.pointerEvents = 'auto';
        });
    }
}
            
            // Search Agents
            window.searchAgents = function() {
                var input = document.getElementById('agentSearch');
                var filter = input.value.toUpperCase();
                var cards = document.querySelectorAll('.agent-card');
                
                cards.forEach(card => {
                    var text = card.textContent || card.innerText;
                    if (text.toUpperCase().indexOf(filter) > -1) {
                        card.style.display = '';
                    } else {
                        card.style.display = 'none';
                    }
                });
            }
            
            // Edit Agent
            // Dashboard page pe yeh function rahega
// Edit Agent - WORKING
window.editAgent = function(agentId) {
    window.open('edit_agent.php?id=' + agentId, '_blank');
}

// Toggle Agent Status - WORKING
window.toggleAgentStatus = function(agentId, currentStatus) {
    var newStatus = currentStatus === 'active' ? 'inactive' : 'active';
    var action = currentStatus === 'active' ? 'Deactivate' : 'Activate';
    
    if (confirm('Are you sure you want to ' + action.toLowerCase() + ' this agent?')) {
        window.location.href = 'toggle_agent_status.php?id=' + agentId + '&status=' + newStatus;
    }
}

// Delete Agent - SIMPLE & WORKING
window.deleteAgent = function(agentId) {
    if (confirm('Are you sure you want to delete this agent?')) {
        window.location.href = 'delete_agent.php?id=' + agentId;
    }
}
            
            // Send SMS
            window.sendSMS = function(phoneNumber) {
                document.getElementById('smsTo').value = phoneNumber;
                // Switch to SMS page
                document.querySelector('.menu-item[data-page="sendSms"]').click();
            }
            
            // Initialize search functions
            document.getElementById('searchInput')?.addEventListener('keyup', searchCouriers);
            document.getElementById('agentSearch')?.addEventListener('keyup', searchAgents);
            
            // Track Shipment AJAX
            document.getElementById('trackBtn')?.addEventListener('click', function() {
                var trackingNumber = document.getElementById('trackingNumber').value.trim();
                
                if (!trackingNumber) {
                    alert('Please enter tracking number');
                    return;
                }
                
                var xhr = new XMLHttpRequest();
                xhr.open('POST', 'get_tracking.php', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                xhr.onload = function() {
                    if (xhr.status === 200) {
                        document.getElementById('trackingResult').innerHTML = xhr.responseText;
                        document.getElementById('trackingResult').style.display = 'block';
                    }
                };
                xhr.send('tracking_number=' + trackingNumber);
            });
        
            // ===========================================
            // CODE END
            // ===========================================
        });




        // Customer Management Functions
window.showAddCustomerForm = function() {
    document.getElementById('addCustomerForm').style.display = 'block';
    document.getElementById('editCustomerForm').style.display = 'none';
}

window.hideAddCustomerForm = function() {
    document.getElementById('addCustomerForm').style.display = 'none';
}

window.showEditCustomerForm = function() {
    document.getElementById('editCustomerForm').style.display = 'block';
    document.getElementById('addCustomerForm').style.display = 'none';
}

window.hideEditCustomerForm = function() {
    document.getElementById('editCustomerForm').style.display = 'none';
}

// Edit Customer
window.editCustomer = function(customerId) {
    // AJAX request to get customer details
    fetch('get_customer_details.php?id=' + customerId)
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                // Fill form with customer data
                document.getElementById('editCustomerId').value = data.customer.id;
                document.getElementById('editFullName').value = data.customer.full_name;
                document.getElementById('editEmail').value = data.customer.email;
                document.getElementById('editPhone').value = data.customer.phone;
                document.getElementById('editUsername').value = data.customer.username;
                document.getElementById('editCity').value = data.customer.city || '';
                document.getElementById('editAddress').value = data.customer.address || '';
                document.getElementById('editStatus').value = data.customer.status;
                
                // Show edit form
                showEditCustomerForm();
                
                // Scroll to form
                document.getElementById('editCustomerForm').scrollIntoView({ 
                    behavior: 'smooth',
                    block: 'start'
                });
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Network error. Please try again.');
        });
}

// Delete Customer
window.deleteCustomer = function(customerId, customerName) {
    if (confirm('Are you sure you want to delete customer "' + customerName + '"?\nThis action cannot be undone!')) {
        // Show loading on the button
        const button = event.target;
        const originalHTML = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        button.disabled = true;
        
        // Send delete request
        fetch('delete_customer.php?id=' + customerId)
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // Remove the customer card with animation
                    const customerCard = document.getElementById('customer-' + customerId);
                    if (customerCard) {
                        customerCard.style.opacity = '0';
                        customerCard.style.transform = 'translateY(-20px)';
                        customerCard.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                        
                        setTimeout(() => {
                            customerCard.remove();
                            
                            // Show success message
                            alert('Customer deleted successfully!');
                            
                            // Refresh page after 1 second
                            setTimeout(() => {
                                location.reload();
                            }, 1000);
                        }, 300);
                    }
                } else {
                    alert('Error: ' + data.message);
                    button.innerHTML = originalHTML;
                    button.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Network error. Please try again.');
                button.innerHTML = originalHTML;
                button.disabled = false;
            });
    }
}

// View Customer Details - NEW TAB mein open hoga
window.viewCustomerDetails = function(customerId) {
    window.open('view_customer_details.php?id=' + customerId, '_blank');
}

// Search Customers
window.searchCustomers = function() {
    const input = document.getElementById('customerSearch').value.toUpperCase();
    const customerCards = document.querySelectorAll('.customer-card');
    
    customerCards.forEach(card => {
        const text = card.textContent || card.innerText;
        if (text.toUpperCase().indexOf(input) > -1) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
}


// Edit Customer - NEW PAGE mein open hoga
window.editCustomer = function(customerId) {
    window.open('edit_customer.php?id=' + customerId, '_blank');
}
        


// Chart.js Library include
const chartScript = document.createElement('script');
chartScript.src = 'https://cdn.jsdelivr.net/npm/chart.js';
document.head.appendChild(chartScript);

// Wait for Chart.js to load
chartScript.onload = function() {
    initializeCharts();
};

function initializeCharts() {
    // Pie Chart for Status Distribution
    const pieCtx = document.createElement('canvas');
    pieCtx.id = 'pieChart';
    document.getElementById('pieChartContainer').appendChild(pieCtx);
    
    const pieChart = new Chart(pieCtx.getContext('2d'), {
        type: 'pie',
        data: {
            labels: ['Pending', 'In Progress', 'Delivered'],
            datasets: [{
                data: [
                    <?php echo $filtered_pending; ?>,
                    <?php echo $filtered_in_progress; ?>,
                    <?php echo $filtered_delivered; ?>
                ],
                backgroundColor: [
                    'rgba(245, 158, 11, 0.7)',
                    'rgba(59, 130, 246, 0.7)',
                    'rgba(34, 197, 94, 0.7)'
                ],
                borderColor: [
                    'rgb(245, 158, 11)',
                    'rgb(59, 130, 246)',
                    'rgb(34, 197, 94)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.label || '';
                            if (label) {
                                label += ': ';
                            }
                            const value = context.raw;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = Math.round((value / total) * 100);
                            label += value + ' (' + percentage + '%)';
                            return label;
                        }
                    }
                }
            }
        }
    });
    
    // Line Chart for Monthly Trends
    const lineCtx = document.createElement('canvas');
    lineCtx.id = 'lineChart';
    document.getElementById('lineChartContainer').appendChild(lineCtx);
    
    const lineChart = new Chart(lineCtx.getContext('2d'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($monthly_labels); ?>,
            datasets: [
                {
                    label: 'Total Shipments',
                    data: <?php echo json_encode($monthly_total); ?>,
                    borderColor: 'rgb(67, 97, 238)',
                    backgroundColor: 'rgba(67, 97, 238, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                },
                {
                    label: 'Delivered',
                    data: <?php echo json_encode($monthly_delivered); ?>,
                    borderColor: 'rgb(34, 197, 94)',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    borderWidth: 2,
                    fill: false,
                    tension: 0.4
                },
                {
                    label: 'In Progress',
                    data: <?php echo json_encode($monthly_in_progress); ?>,
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 2,
                    fill: false,
                    tension: 0.4
                }
            ]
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
                        text: 'Month'
                    }
                }
            },
            plugins: {
                tooltip: {
                    mode: 'index',
                    intersect: false
                }
            }
        }
    });
}

// Simple Filter Functions
function updateCustomDate() {
    const dateRange = document.getElementById('dateRange').value;
    const customDateRange = document.getElementById('customDateRange');
    
    if (dateRange === 'custom') {
        customDateRange.style.display = 'block';
    } else {
        customDateRange.style.display = 'none';
    }
}

// Apply Filters Function - SIMPLE
function applyFilters() {
    // Get all filter values
    const form = document.getElementById('analyticsFilterForm');
    const formData = new FormData(form);
    
    // Build query string
    const params = new URLSearchParams();
    for (const [key, value] of formData) {
        if (value) {
            params.append(key, value);
        }
    }
    
    // Get current URL path (analytics page)
    const currentUrl = window.location.pathname;
    const analyticsPageId = 'statusCount';
    
    // Check if we're on analytics page
    const analyticsPage = document.getElementById(analyticsPageId);
    if (analyticsPage && analyticsPage.classList.contains('active')) {
        // Reload the page with filters
        window.location.href = currentUrl + '?page=' + analyticsPageId + '&' + params.toString();
    } else {
        // Switch to analytics page first
        document.querySelector('.menu-item[data-page="' + analyticsPageId + '"]').click();
        
        // Apply filters after switching
        setTimeout(() => {
            window.location.href = currentUrl + '?page=' + analyticsPageId + '&' + params.toString();
        }, 500);
    }
}


// Update the applyFilters() and resetFilters() functions
function applyFilters() {
    // Get filter values
    const dateRange = document.getElementById('dateRange').value;
    const branchFilter = document.getElementById('branchFilter').value;
    const courierTypeFilter = document.getElementById('courierTypeFilter').value;
    const startDate = document.getElementById('start_date')?.value || '';
    const endDate = document.getElementById('end_date')?.value || '';
    
    // Build URL with filters but stay on analytics page
    const params = new URLSearchParams();
    params.append('date_range', dateRange);
    params.append('branch_id', branchFilter);
    params.append('package_type', courierTypeFilter);
    
    if (dateRange === 'custom' && startDate && endDate) {
        params.append('start_date', startDate);
        params.append('end_date', endDate);
    }
    
    // Update URL without redirecting to dashboard
    const currentUrl = window.location.pathname + '?page=statusCount';
    const newUrl = currentUrl + '&' + params.toString();
    
    // Show loading indicator
    const statsCards = document.querySelector('.stats-cards');
    if (statsCards) {
        const originalHTML = statsCards.innerHTML;
        statsCards.innerHTML = `
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
                <i class="fas fa-spinner fa-spin" style="font-size: 32px; color: var(--primary-color);"></i>
                <p style="margin-top: 15px;">Applying filters...</p>
            </div>
        `;
        
        // Simulate a small delay for UX
        setTimeout(() => {
            // Reload only the analytics page content
            window.location.href = newUrl;
        }, 800);
    }
}

function resetFilters() {
    // Reset form values
    document.getElementById('dateRange').value = 'month';
    document.getElementById('branchFilter').value = 'all';
    document.getElementById('courierTypeFilter').value = 'all';
    
    // Hide custom date range if visible
    const customDateRange = document.getElementById('customDateRange');
    if (customDateRange) {
        customDateRange.style.display = 'none';
    }
    
    // Reset to default URL (analytics page without filters)
    const currentUrl = window.location.pathname;
    window.location.href = currentUrl + '?page=statusCount';
}

// Updated applyFilters function
function applyFilters() {
    // 1. Form data collect karo
    const dateRange = document.getElementById('dateRange').value;
    const branchFilter = document.getElementById('branchFilter').value;
    const courierTypeFilter = document.getElementById('courierTypeFilter').value;
    let startDate = '';
    let endDate = '';
    
    if (dateRange === 'custom') {
        startDate = document.getElementById('start_date').value;
        endDate = document.getElementById('end_date').value;
    }
    
    // 2. AJAX request bhejo
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'fetch_filtered_stats.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        if (xhr.status === 200) {
            const response = JSON.parse(xhr.responseText);
            
            // 3. Stats cards update karo
            updateFilteredStats(response);
            
            // 4. Charts update karo
            if (window.pieChart && response.pie_data) {
                window.pieChart.data.datasets[0].data = response.pie_data;
                window.pieChart.update();
            }
            
            // 5. Notification show karo
            showNotification(`✅ Filters applied successfully! ${response.total_shipments} shipments found`, 'success');
        }
    };
    
    // 6. Data prepare karo
    const params = new URLSearchParams();
    params.append('date_range', dateRange);
    params.append('branch_id', branchFilter);
    params.append('package_type', courierTypeFilter);
    if (startDate) params.append('start_date', startDate);
    if (endDate) params.append('end_date', endDate);
    
    xhr.send(params.toString());
    
    return false; // Prevent form submission
}

// Stats update function
function updateFilteredStats(data) {
    // Total Shipments
    if (data.total_shipments !== undefined) {
        document.querySelector('.stat-card:nth-child(1) .stat-info h3').textContent = data.total_shipments;
    }
    
    // Pending
    if (data.pending !== undefined) {
        document.querySelector('.stat-card:nth-child(2) .stat-info h3').textContent = data.pending;
        document.querySelector('.stat-card:nth-child(2) .stat-info p').textContent = 
            `Pending (${data.pending_percent || 0}%)`;
    }
    
    // In Progress
    if (data.in_progress !== undefined) {
        document.querySelector('.stat-card:nth-child(3) .stat-info h3').textContent = data.in_progress;
        document.querySelector('.stat-card:nth-child(3) .stat-info p').textContent = 
            `In Progress (${data.in_progress_percent || 0}%)`;
    }
    
    // Delivered
    if (data.delivered !== undefined) {
        document.querySelector('.stat-card:nth-child(4) .stat-info h3').textContent = data.delivered;
        document.querySelector('.stat-card:nth-child(4) .stat-info p').textContent = 
            `Delivered (${data.delivered_percent || 0}%)`;
    }
    
    // Revenue
    if (data.total_payments !== undefined) {
        const revenueElement = document.querySelector('.stat-card:nth-child(5) .stat-info h3 span:nth-child(2)');
        if (revenueElement) {
            revenueElement.textContent = data.total_payments_formatted || data.total_payments;
        }
    }
    
    // Mark cards as filtered
    document.querySelectorAll('.stat-card').forEach(card => {
        card.setAttribute('data-filtered', 'true');
        setTimeout(() => {
            card.removeAttribute('data-filtered');
        }, 2000);
    });
}


// Load analytics data via AJAX
function loadAnalyticsData() {
    const form = document.getElementById('analyticsFilterForm');
    const formData = new FormData(form);
    
    // Show loading indicator
    const statsCards = document.querySelector('.stats-cards');
    if (statsCards) {
        statsCards.innerHTML = `
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
                <i class="fas fa-spinner fa-spin" style="font-size: 32px; color: var(--primary-color);"></i>
                <p style="margin-top: 15px;">Loading analytics data...</p>
            </div>
        `;
    }
    
    // Send AJAX request
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'load_analytics_data.php', true);
    xhr.onload = function() {
        if (xhr.status === 200) {
            // Parse the response
            const response = JSON.parse(xhr.responseText);
            
            // Update stats cards
            updateStatsCards(response);
            
            // Update charts
            updateCharts(response);
            
            // Update table
            updateStatisticsTable(response);
        }
    };
    
    // Convert FormData to URL encoded string
    const params = new URLSearchParams();
    for (const [key, value] of formData) {
        params.append(key, value);
    }
    
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.send(params.toString());
}

function updateStatsCards(data) {
    const html = `
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-info">
                <h3>${data.total_shipments}</h3>
                <p>Total Shipments</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <h3>${data.pending}</h3>
                <p>Pending (${data.pending_percent}%)</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-truck-loading"></i>
            </div>
            <div class="stat-info">
                <h3>${data.in_progress}</h3>
                <p>In Progress (${data.in_progress_percent}%)</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-check-double"></i>
            </div>
            <div class="stat-info">
                <h3>${data.delivered}</h3>
                <p>Delivered (${data.delivered_percent}%)</p>
            </div>
        </div>
        
        <div class="stat-card delay-5" style="grid-column: span 2;">
            <div class="stat-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-info">
                <h3 style="display: flex; align-items: center; gap: 10px;">
                    <span style="font-size: 24px; color: var(--gray-color);">PKR:</span>
                    ${data.total_payments_formatted}
                </h3>
                <p>Total Payments</p>
                <div style="font-size: 14px; color: #6c757d; margin-top: 8px;">
                    Pending: PKR ${data.pending_payments} | 
                    Collected: PKR ${data.collected_payments}
                </div>
            </div>
        </div>
    `;
    
    document.querySelector('.stats-cards').innerHTML = html;
    
    // Re-animate cards
    setTimeout(() => {
        const cards = document.querySelectorAll('.stat-card');
        cards.forEach((card, index) => {
            setTimeout(() => {
                card.classList.add('animated');
            }, index * 150);
        });
    }, 100);
}

function updateCharts(data) {
    // Update pie chart
    if (window.pieChart) {
        window.pieChart.data.datasets[0].data = [
            data.pending,
            data.in_progress,
            data.delivered
        ];
        window.pieChart.update();
    }
    
    // Update line chart
    if (window.lineChart) {
        window.lineChart.data.labels = data.monthly_labels;
        window.lineChart.data.datasets[0].data = data.monthly_total;
        window.lineChart.data.datasets[1].data = data.monthly_delivered;
        window.lineChart.data.datasets[2].data = data.monthly_in_progress;
        window.lineChart.update();
    }
}

function updateStatisticsTable(data) {
    const tableBody = document.querySelector('.table-container tbody');
    if (tableBody) {
        tableBody.innerHTML = `
            <tr>
                <td><span class="status pending">Pending</span></td>
                <td>${data.pending}</td>
                <td>${data.pending_percent}%</td>
                <td>${data.pending_revenue}</td>
                <td>-</td>
            </tr>
            <tr>
                <td><span class="status in-progress">In Progress</span></td>
                <td>${data.in_progress}</td>
                <td>${data.in_progress_percent}%</td>
                <td>${data.in_progress_revenue}</td>
                <td>3-5 days</td>
            </tr>
            <tr>
                <td><span class="status delivered">Delivered</span></td>
                <td>${data.delivered}</td>
                <td>${data.delivered_percent}%</td>
                <td>${data.delivered_revenue}</td>
                <td>2.5 days</td>
            </tr>
            <tr style="font-weight: bold; background-color: #f8f9fa;">
                <td>Total</td>
                <td>${data.total_shipments}</td>
                <td>100%</td>
                <td>${data.total_payments_formatted}</td>
                <td>3.2 days</td>
            </tr>
        `;
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateCustomDate();
    
    // Prevent form submission (use AJAX instead)
    const analyticsForm = document.getElementById('analyticsFilterForm');
    if (analyticsForm) {
        analyticsForm.addEventListener('submit', function(e) {
            e.preventDefault();
            loadAnalyticsData();
            
            // Update URL without reloading
            const formData = new FormData(this);
            const params = new URLSearchParams();
            for (const [key, value] of formData) {
                params.append(key, value);
            }
            
            const newUrl = window.location.pathname + '?' + params.toString();
            window.history.pushState({}, '', newUrl);
        });
    }
    
    // Load initial data if on analytics page
    const analyticsPage = document.getElementById('statusCount');
    if (analyticsPage && analyticsPage.classList.contains('active')) {
        loadAnalyticsData();
    }
});
    </script>
    

    <script>
// ===========================================
// SIMPLE FIX - NO REDIRECT AT ALL
// ===========================================

// Simple apply filters - just show loading and stay on page
function applyFilters() {
    console.log("Apply filters clicked - staying on analytics page");
    
    // Show loading message
    const statsCards = document.querySelector('.stats-cards');
    if (statsCards) {
        const originalHTML = statsCards.innerHTML;
        statsCards.innerHTML = `
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
                <i class="fas fa-filter" style="font-size: 32px; color: var(--primary-color);"></i>
                <p style="margin-top: 15px;">Filters applied successfully!</p>
                <p style="font-size: 14px; color: #6c757d;">(Data would refresh here in real implementation)</p>
            </div>
        `;
        
        // Restore after 2 seconds
        setTimeout(() => {
            statsCards.innerHTML = originalHTML;
        }, 2000);
    }
    
    // Prevent any navigation
    return false;
}

// Simple reset filters - just show message and stay on page
function resetFilters() {
    console.log("Reset filters clicked - staying on analytics page");
    
    // Reset form values
    if (document.getElementById('dateRange')) {
        document.getElementById('dateRange').value = 'month';
    }
    if (document.getElementById('branchFilter')) {
        document.getElementById('branchFilter').value = 'all';
    }
    if (document.getElementById('courierTypeFilter')) {
        document.getElementById('courierTypeFilter').value = 'all';
    }
    
    // Hide custom date range
    const customDateRange = document.getElementById('customDateRange');
    if (customDateRange) {
        customDateRange.style.display = 'none';
    }
    
    // Show success message
    const statsCards = document.querySelector('.stats-cards');
    if (statsCards) {
        const originalHTML = statsCards.innerHTML;
        statsCards.innerHTML = `
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
                <i class="fas fa-check-circle" style="font-size: 32px; color: var(--success-color);"></i>
                <p style="margin-top: 15px;">Filters reset successfully!</p>
                <p style="font-size: 14px; color: #6c757d;">Showing default data</p>
            </div>
        `;
        
        // Restore after 2 seconds
        setTimeout(() => {
            statsCards.innerHTML = originalHTML;
        }, 2000);
    }
    
    // Prevent any navigation
    return false;
}

// Update custom date range
function updateCustomDate() {
    const dateRange = document.getElementById('dateRange');
    const customDateRange = document.getElementById('customDateRange');
    
    if (dateRange && customDateRange) {
        if (dateRange.value === 'custom') {
            customDateRange.style.display = 'block';
        } else {
            customDateRange.style.display = 'none';
        }
    }
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Set up date range change
    const dateRangeSelect = document.getElementById('dateRange');
    if (dateRangeSelect) {
        dateRangeSelect.addEventListener('change', updateCustomDate);
        updateCustomDate();
    }
    
    // Override the buttons to prevent navigation
    const applyBtn = document.querySelector('button[onclick*="applyFilters"]');
    const resetBtn = document.querySelector('button[onclick*="resetFilters"]');
    
    if (applyBtn) {
        applyBtn.setAttribute('onclick', 'return applyFilters()');
    }
    
    if (resetBtn) {
        resetBtn.setAttribute('onclick', 'return resetFilters()');
    }
});

// ===========================================
// IMPROVED ANALYTICS FILTER SYSTEM
// ===========================================

let pieChart = null;
let lineChart = null;

function initializeCharts() {
    // Pie Chart for Status Distribution
    const pieCtx = document.getElementById('pieChartContainer');
    if (pieCtx) {
        // Clear existing canvas
        pieCtx.innerHTML = '<canvas id="pieChart"></canvas>';
        
        const canvas = pieCtx.querySelector('canvas');
        if (canvas) {
            pieChart = new Chart(canvas.getContext('2d'), {
                type: 'pie',
                data: {
                    labels: ['Pending', 'In Progress', 'Delivered'],
                    datasets: [{
                        data: [
                            <?php echo $filtered_pending; ?>,
                            <?php echo $filtered_in_progress; ?>,
                            <?php echo $filtered_delivered; ?>
                        ],
                        backgroundColor: [
                            'rgba(245, 158, 11, 0.7)',
                            'rgba(59, 130, 246, 0.7)',
                            'rgba(34, 197, 94, 0.7)'
                        ],
                        borderColor: [
                            'rgb(245, 158, 11)',
                            'rgb(59, 130, 246)',
                            'rgb(34, 197, 94)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                        }
                    }
                }
            });
        }
    }
    
    // Line Chart Container agar nahi hai toh create karo
    const lineContainer = document.getElementById('lineChartContainer');
    if (!lineContainer) {
        const chartSection = document.createElement('div');
        chartSection.className = 'chart-container';
        chartSection.innerHTML = `
            <h3 class="section-title" style="font-size: 18px; margin-bottom: 20px;">
                <i class="fas fa-chart-line"></i>
                Monthly Shipment Trends
            </h3>
            <div id="lineChartContainer" style="height: 300px;"></div>
        `;
        document.querySelector('#statusCount').insertBefore(chartSection, document.querySelector('#statusCount .table-container'));
    }
    
    // Line Chart
    const lineCtx = document.getElementById('lineChartContainer');
    if (lineCtx) {
        // Clear existing canvas
        lineCtx.innerHTML = '<canvas id="lineChart"></canvas>';
        
        const canvas = lineCtx.querySelector('canvas');
        if (canvas) {
            lineChart = new Chart(canvas.getContext('2d'), {
                type: 'line',
                data: {
                    labels: <?php echo json_encode($monthly_labels); ?>,
                    datasets: [
                        {
                            label: 'Total Shipments',
                            data: <?php echo json_encode($monthly_total); ?>,
                            borderColor: 'rgb(67, 97, 238)',
                            backgroundColor: 'rgba(67, 97, 238, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4
                        },
                        {
                            label: 'Delivered',
                            data: <?php echo json_encode($monthly_delivered); ?>,
                            borderColor: 'rgb(34, 197, 94)',
                            backgroundColor: 'rgba(34, 197, 94, 0.1)',
                            borderWidth: 2,
                            fill: false,
                            tension: 0.4
                        }
                    ]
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
                                text: 'Month'
                            }
                        }
                    }
                }
            });
        }
    }
}

// Simple Filter Functions
function updateCustomDate() {
    const dateRange = document.getElementById('dateRange');
    const customDateRange = document.getElementById('customDateRange');
    
    if (dateRange && customDateRange) {
        if (dateRange.value === 'custom') {
            customDateRange.style.display = 'block';
        } else {
            customDateRange.style.display = 'none';
        }
    }
}

// Apply Filters Function - WORKING
function applyFilters() {
    console.log('Applying filters...');
    
    // Get filter values
    const formData = new FormData(document.getElementById('analyticsFilterForm'));
    const filters = {};
    
    // Convert FormData to object
    for (const [key, value] of formData) {
        filters[key] = value;
    }
    
    // Show loading
    showLoading();
    
    // Send AJAX request
    fetch('load_analytics_data.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams(filters)
    })
    .then(response => response.json())
    .then(data => {
        console.log('Data received:', data);
        updateAnalyticsData(data);
        showNotification('✅ Filters applied successfully!', 'success');
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('❌ Error applying filters', 'error');
    });
}

// Reset Filters Function
function resetFilters() {
    // Reset form
    document.getElementById('dateRange').value = 'month';
    document.getElementById('branchFilter').value = 'all';
    document.getElementById('courierTypeFilter').value = 'all';
    document.getElementById('customDateRange').style.display = 'none';
    
    // Show loading
    showLoading();
    
    // Send AJAX request with default filters
    fetch('load_analytics_data.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'date_range=month&branch_id=all&package_type=all'
    })
    .then(response => response.json())
    .then(data => {
        updateAnalyticsData(data);
        showNotification('✅ Filters reset successfully!', 'success');
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('❌ Error resetting filters', 'error');
    });
}

// Show loading animation
function showLoading() {
    const statsCards = document.querySelector('.stats-cards');
    if (statsCards) {
        const originalHTML = statsCards.innerHTML;
        statsCards.innerHTML = `
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
                <i class="fas fa-spinner fa-spin" style="font-size: 32px; color: var(--primary-color);"></i>
                <p style="margin-top: 15px;">Loading analytics data...</p>
            </div>
        `;
        
        // Store original HTML for fallback
        statsCards.dataset.original = originalHTML;
    }
}

// Update analytics data on page
function updateAnalyticsData(data) {
    // Update stats cards
    updateStatsCards(data);
    
    // Update charts
    updateCharts(data);
    
    // Update table
    updateTable(data);
}

// Update stats cards
function updateStatsCards(data) {
    const statsCards = document.querySelector('.stats-cards');
    if (!statsCards) return;
    
    const html = `
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-info">
                <h3>${data.total_shipments}</h3>
                <p>Total Shipments</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <h3>${data.pending}</h3>
                <p>Pending (${data.pending_percent}%)</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-truck-loading"></i>
            </div>
            <div class="stat-info">
                <h3>${data.in_progress}</h3>
                <p>In Progress (${data.in_progress_percent}%)</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-check-double"></i>
            </div>
            <div class="stat-info">
                <h3>${data.delivered}</h3>
                <p>Delivered (${data.delivered_percent}%)</p>
            </div>
        </div>
        
        <div class="stat-card" style="grid-column: span 2;">
            <div class="stat-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-info">
                <h3 style="display: flex; align-items: center; gap: 10px;">
                    <span style="font-size: 24px; color: var(--gray-color);">PKR:</span>
                    ${data.total_payments_formatted}
                </h3>
                <p>Total Payments</p>
                <div style="font-size: 14px; color: #6c757d; margin-top: 8px;">
                    Pending: PKR ${data.pending_payments} | 
                    Collected: PKR ${data.collected_payments}
                </div>
            </div>
        </div>
    `;
    
    statsCards.innerHTML = html;
    
    // Animate cards
    setTimeout(() => {
        const cards = statsCards.querySelectorAll('.stat-card');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 150);
        });
    }, 100);
}

// Update charts
function updateCharts(data) {
    // Update pie chart
    if (pieChart && data.pie_data) {
        pieChart.data.datasets[0].data = data.pie_data;
        pieChart.update();
    } else if (pieChart) {
        // Create pie data from filtered stats
        pieChart.data.datasets[0].data = [
            data.pending,
            data.in_progress,
            data.delivered
        ];
        pieChart.update();
    }
    
    // Update line chart
    if (lineChart) {
        lineChart.data.labels = data.monthly_labels || [];
        lineChart.data.datasets[0].data = data.monthly_total || [];
        lineChart.data.datasets[1].data = data.monthly_delivered || [];
        lineChart.update();
    }
}

// Update table
function updateTable(data) {
    const tableBody = document.querySelector('#statusCount .table-container tbody');
    if (!tableBody) return;
    
    tableBody.innerHTML = `
        <tr>
            <td><span class="status pending">Pending</span></td>
            <td>${data.pending}</td>
            <td>${data.pending_percent}%</td>
            <td>PKR ${data.pending_revenue}</td>
            <td>-</td>
        </tr>
        <tr>
            <td><span class="status in-progress">In Progress</span></td>
            <td>${data.in_progress}</td>
            <td>${data.in_progress_percent}%</td>
            <td>PKR ${data.in_progress_revenue}</td>
            <td>3-5 days</td>
        </tr>
        <tr>
            <td><span class="status delivered">Delivered</span></td>
            <td>${data.delivered}</td>
            <td>${data.delivered_percent}%</td>
            <td>PKR ${data.delivered_revenue}</td>
            <td>2.5 days</td>
        </tr>
        <tr style="font-weight: bold; background-color: #f8f9fa;">
            <td>Total</td>
            <td>${data.total_shipments}</td>
            <td>100%</td>
            <td>PKR ${data.total_payments_formatted}</td>
            <td>3.2 days</td>
        </tr>
    `;
}

// Notification function
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `custom-notification ${type}`;
    notification.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
        <span>${message}</span>
        <i class="fas fa-times close-notification"></i>
    `;
    
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background-color: ${type === 'success' ? '#10b981' : '#ef4444'};
        color: white;
        padding: 15px 20px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        display: flex;
        align-items: center;
        gap: 10px;
        z-index: 9999;
        animation: slideInRight 0.3s ease;
        max-width: 350px;
        border-left: 5px solid ${type === 'success' ? '#059669' : '#dc2626'};
    `;
    
    document.body.appendChild(notification);
    
    // Close notification on click
    notification.querySelector('.close-notification').addEventListener('click', function() {
        notification.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => {
            if (notification.parentElement) {
                document.body.removeChild(notification);
            }
        }, 300);
    });
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (document.body.contains(notification)) {
            notification.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => {
                if (document.body.contains(notification)) {
                    document.body.removeChild(notification);
                }
            }, 300);
        }
    }, 5000);
}

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Check if on analytics page
    const analyticsPage = document.getElementById('statusCount');
    if (analyticsPage && analyticsPage.classList.contains('active')) {
        // Initialize charts
        initializeCharts();
        
        // Set up date range change
        const dateRangeSelect = document.getElementById('dateRange');
        if (dateRangeSelect) {
            dateRangeSelect.addEventListener('change', updateCustomDate);
            updateCustomDate();
        }
    }
});

// Also initialize when switching to analytics page
document.querySelectorAll('.menu-item, .action-btn').forEach(item => {
    item.addEventListener('click', function() {
        const pageId = this.getAttribute('data-page');
        
        // Check if switching to analytics page
        setTimeout(() => {
            if (pageId === 'statusCount') {
                initializeCharts();
                
                const dateRangeSelect = document.getElementById('dateRange');
                if (dateRangeSelect) {
                    dateRangeSelect.addEventListener('change', updateCustomDate);
                    updateCustomDate();
                }
            }
        }, 300);
    });
});
// Replace the existing themeToggle function with this improved version
const themeToggle = document.getElementById('themeToggle');
let isDarkMode = localStorage.getItem('darkMode') === 'true';

// Apply saved theme on page load
function applyTheme() {
    if (isDarkMode) {
        document.body.classList.add('dark-mode');
        themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
        themeToggle.title = 'Switch to Light Theme';
    } else {
        document.body.classList.remove('dark-mode');
        themeToggle.innerHTML = '<i class="fas fa-moon"></i>';
        themeToggle.title = 'Switch to Dark Theme';
    }
}

// Apply theme immediately
applyTheme();

// Toggle function
themeToggle.addEventListener('click', function() {
    isDarkMode = !isDarkMode;
    localStorage.setItem('darkMode', isDarkMode);
    applyTheme();
    
    // Show notification
    const notification = document.createElement('div');
    notification.className = 'theme-notification';
    notification.innerHTML = `
        <i class="fas fa-${isDarkMode ? 'moon' : 'sun'}"></i>
        <span>${isDarkMode ? 'Dark' : 'Light'} theme activated</span>
    `;
    
    notification.style.cssText = `
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: ${isDarkMode ? 'var(--card-bg)' : 'white'};
        color: ${isDarkMode ? 'var(--text-color)' : 'black'};
        padding: 10px 20px;
        border-radius: 10px;
        box-shadow: var(--shadow-medium);
        display: flex;
        align-items: center;
        gap: 10px;
        z-index: 9999;
        animation: slideInUp 0.3s ease;
        border: 1px solid ${isDarkMode ? 'var(--border-color)' : '#ddd'};
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOutDown 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 2000);
});

// Add notification animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInUp {
        from {
            transform: translateY(100%);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutDown {
        from {
            transform: translateY(0);
            opacity: 1;
        }
        to {
            transform: translateY(100%);
            opacity: 0;
        }
    }
    
    .theme-notification i {
        color: var(--primary-color);
    }
`;
document.head.appendChild(style);


// Logout confirmation function - IMPROVED DESIGN
function confirmLogout() {
    // Custom popup banayega - IMPROVED VERSION
    const popupHTML = `
        <div class="logout-popup-overlay">
            <div class="logout-popup">
                <div class="logout-icon">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
                <h3>Leaving So Soon?</h3>
                <p>Are you sure you want to logout from CourierPro Admin Panel?<br>Your session will be securely closed.</p>
                
                <div class="logout-buttons">
                    <button id="cancelLogout" class="logout-btn cancel-btn">
                        <i class="fas fa-arrow-left"></i> Stay Here
                    </button>
                    
                    <button id="confirmLogout" class="logout-btn confirm-btn">
                        <i class="fas fa-sign-out-alt"></i> Yes, Logout
                    </button>
                </div>
                
                <div style="margin-top: 25px; padding-top: 20px; border-top: 1px solid #e5e7eb;">
                    <p style="font-size: 14px; color: #9ca3af;">
                        <i class="fas fa-info-circle" style="color: #6b7280;"></i>
                        You can login again anytime
                    </p>
                </div>
            </div>
        </div>
    `;
    
    // Popup ko page mein add karo
    document.body.insertAdjacentHTML('beforeend', popupHTML);
    
    // Cancel button ke liye event listener
    document.getElementById('cancelLogout').addEventListener('click', function() {
        // Animation ke sath close karo
        const overlay = document.querySelector('.logout-popup-overlay');
        overlay.style.animation = 'fadeOut 0.3s ease';
        
        setTimeout(() => {
            overlay.remove();
        }, 300);
    });
    
    // Confirm button ke liye event listener
    document.getElementById('confirmLogout').addEventListener('click', function() {
        // Button ko loading state mein change karo
        this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging out...';
        this.disabled = true;
        
        // Thoda delay dekar redirect karo (UX ke liye)
        setTimeout(() => {
            // Logout karne ke liye redirect karo
            window.location.href = 'logout.php';
        }, 800);
    });
    
    // Outside click se bhi close ho jaye
    document.querySelector('.logout-popup-overlay').addEventListener('click', function(e) {
        if (e.target.classList.contains('logout-popup-overlay')) {
            this.style.animation = 'fadeOut 0.3s ease';
            
            setTimeout(() => {
                this.remove();
            }, 300);
        }
    });
    
    // Escape key se bhi close ho jaye
    document.addEventListener('keydown', function closeOnEscape(e) {
        if (e.key === 'Escape') {
            const overlay = document.querySelector('.logout-popup-overlay');
            if (overlay) {
                overlay.style.animation = 'fadeOut 0.3s ease';
                
                setTimeout(() => {
                    overlay.remove();
                    document.removeEventListener('keydown', closeOnEscape);
                }, 300);
            }
        }
    });
}

// Customer Cards Animation Function - ADD THIS
function animateCustomerCards() {
    const customerCards = document.querySelectorAll('.customer-card');
    
    customerCards.forEach((card, index) => {
        // Reset animation state
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        // Apply animation with delay
        setTimeout(() => {
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
}

// Then update your page navigation function:
menuItems.forEach(item => {
    item.addEventListener('click', function(e) {
        e.preventDefault();
        
        const pageId = this.getAttribute('data-page');
        if (!pageId) return;
        
        // ... your existing code ...
        
        // Show selected page
        document.getElementById(pageId).classList.add('active');
        
        // NEW: Animate customer cards when on manageCustomer page
        if (pageId === 'manageCustomer') {
            setTimeout(() => {
                animateCustomerCards();
            }, 300);
        }
        
        // ... rest of your code ...
    });
});

// Call this function when page loads AND when switching to customer page
function initializeCustomerPage() {
    // Animate customer cards
    animateCustomerCards();
    
    // Setup search functionality
    const searchInput = document.getElementById('customerSearch');
    if (searchInput) {
        searchInput.addEventListener('input', searchCustomers);
    }
    
    // Setup add customer form toggle
    const addForm = document.getElementById('addCustomerForm');
    const editForm = document.getElementById('editCustomerForm');
    
    if (addForm) addForm.style.display = 'none';
    if (editForm) editForm.style.display = 'none';
}

// Update page switch logic
if (pageId === 'manageCustomer') {
    setTimeout(() => {
        initializeCustomerPage();
    }, 100);
}
</script>
</body>
</html>