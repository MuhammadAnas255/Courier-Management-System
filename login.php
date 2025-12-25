<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CourierPro | Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@800;900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        :root {
            --primary-color: #6a11cb;
            --secondary-color: #2575fc;
            --accent-color: #00dbde;
            --gradient: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            --gradient-reverse: linear-gradient(135deg, #2575fc 0%, #6a11cb 100%);
            --light-color: #f8f9fa;
            --dark-color: #1a1a2e;
            --success-color: #00b894;
            --warning-color: #fdcb6e;
            --danger-color: #ff7675;
            --gray-color: #6c757d;
            --sidebar-width: 280px;
            --header-height: 80px;
            --transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        body {
            background-color: #f5f7ff;
            color: var(--dark-color);
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* Floating Background Elements */
        .floating-shapes {
            position: fixed;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: -1;
        }

        .shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
            filter: blur(40px);
            animation: float 20s infinite linear;
        }

        .shape:nth-child(1) {
            width: 400px;
            height: 400px;
            background: var(--primary-color);
            top: -150px;
            left: -150px;
            animation-delay: 0s;
        }

        .shape:nth-child(2) {
            width: 300px;
            height: 300px;
            background: var(--secondary-color);
            bottom: -100px;
            right: -100px;
            animation-delay: 5s;
        }

        .shape:nth-child(3) {
            width: 200px;
            height: 200px;
            background: var(--accent-color);
            top: 50%;
            left: 80%;
            animation-delay: 10s;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(20px, 20px) rotate(90deg); }
            50% { transform: translate(0, 40px) rotate(180deg); }
            75% { transform: translate(-20px, 20px) rotate(270deg); }
        }

        /* Neon Glow Effects */
        .neon-border {
            position: relative;
        }

        .neon-border::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: var(--gradient);
            border-radius: inherit;
            z-index: -1;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .neon-border:hover::before {
            opacity: 1;
            animation: neonGlow 1.5s infinite alternate;
        }

        @keyframes neonGlow {
            from { filter: blur(0px); }
            to { filter: blur(10px); }
        }

        /* Error/Success Messages */
        .notification-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            max-width: 400px;
        }

        .notification {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: var(--shadow);
            transform: translateX(120%);
            animation: slideIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
            border-left: 5px solid transparent;
        }

        @keyframes slideIn {
            to { transform: translateX(0); }
        }

        .notification.error {
            border-left-color: var(--danger-color);
            background: linear-gradient(90deg, rgba(255, 118, 117, 0.1) 0%, rgba(255, 255, 255, 1) 30%);
        }

        .notification.success {
            border-left-color: var(--success-color);
            background: linear-gradient(90deg, rgba(0, 184, 148, 0.1) 0%, rgba(255, 255, 255, 1) 30%);
        }

        .notification i {
            font-size: 24px;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
        }

        .notification.error i {
            background-color: rgba(255, 118, 117, 0.1);
            color: var(--danger-color);
        }

        .notification.success i {
            background-color: rgba(0, 184, 148, 0.1);
            color: var(--success-color);
        }

        .notification-content h4 {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .notification-content p {
            color: var(--gray-color);
            font-size: 14px;
        }

        /* Login Page */
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        .login-bg {
            position: absolute;
            width: 100%;
            height: 100%;
            background: var(--gradient);
            opacity: 0.8;
            z-index: -2;
        }

        .login-bg::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,192C672,181,768,139,864,138.7C960,139,1056,181,1152,181.3C1248,181,1344,139,1392,117.3L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            background-position: bottom;
        }

        .login-box {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            padding: 50px;
            width: 100%;
            max-width: 480px;
            box-shadow: var(--shadow);
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: fadeInUp 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }

        .login-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--gradient);
        }

        @keyframes fadeInUp {
            from { 
                opacity: 0; 
                transform: translateY(60px) scale(0.9); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0) scale(1); 
            }
        }

        .login-logo {
            text-align: center;
            margin-bottom: 40px;
            animation: logoPulse 2s infinite;
        }

        @keyframes logoPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .login-logo i {
            font-size: 64px;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 15px;
            display: inline-block;
        }

        .login-logo h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 42px;
            font-weight: 900;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .login-logo p {
            color: var(--gray-color);
            font-size: 16px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .login-tabs {
            display: flex;
            margin-bottom: 30px;
            background: rgba(106, 17, 203, 0.05);
            border-radius: 15px;
            padding: 5px;
            position: relative;
        }

        .login-tab-slider {
            position: absolute;
            top: 5px;
            left: 5px;
            width: calc(33.333% - 10px);
            height: calc(100% - 10px);
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(106, 17, 203, 0.1);
            transition: var(--transition);
            z-index: 1;
        }

        .login-tab {
            flex: 1;
            text-align: center;
            padding: 15px;
            font-weight: 600;
            color: var(--gray-color);
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            z-index: 2;
            border-radius: 12px;
        }

        .login-tab.active {
            color: var(--primary-color);
        }

        .login-form {
            display: none;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .login-form.active {
            display: block;
        }

        .form-group {
            margin-bottom: 30px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 12px;
            font-weight: 500;
            color: var(--dark-color);
            font-size: 15px;
            transition: var(--transition);
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper .icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-color);
            font-size: 20px;
            transition: var(--transition);
            z-index: 2;
        }

        .form-control {
            width: 100%;
            padding: 18px 20px 18px 60px;
            border: 2px solid rgba(106, 17, 203, 0.1);
            border-radius: 15px;
            font-size: 16px;
            transition: var(--transition);
            background: rgba(255, 255, 255, 0.8);
            position: relative;
            z-index: 1;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(106, 17, 203, 0.1);
            outline: none;
            padding-left: 65px;
            transform: translateY(-2px);
        }

        .form-control:focus + .icon {
            color: var(--primary-color);
            transform: translateY(-50%) scale(1.2);
        }

        .form-control.valid {
            border-color: var(--success-color);
            background: rgba(0, 184, 148, 0.05);
        }

        .form-control.invalid {
            border-color: var(--danger-color);
            background: rgba(255, 118, 117, 0.05);
        }

        .btn {
            display: inline-block;
            width: 100%;
            padding: 20px;
            background: var(--gradient);
            color: white;
            border: none;
            border-radius: 15px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-align: center;
            text-decoration: none;
            position: relative;
            overflow: hidden;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }

        .btn:active {
            transform: translateY(-2px);
        }

        .btn-success {
            background: linear-gradient(135deg, #00b894 0%, #00a085 100%);
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }

        .password-toggle {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-color);
            cursor: pointer;
            font-size: 18px;
            z-index: 3;
        }

        .password-toggle:hover {
            color: var(--primary-color);
        }

        .login-footer {
            text-align: center;
            margin-top: 30px;
            color: var(--gray-color);
            font-size: 14px;
        }

        .login-footer a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            position: relative;
            transition: var(--transition);
        }

        .login-footer a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--gradient);
            transition: var(--transition);
        }

        .login-footer a:hover::after {
            width: 100%;
        }

        /* Loading Spinner */
        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.8s linear infinite;
            margin-right: 10px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Dashboard Container */
        .dashboard-container {
            display: none;
            min-height: 100vh;
        }

        .dashboard-container.active {
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: var(--transition);
            z-index: 1000;
            box-shadow: var(--shadow);
            border-right: 1px solid rgba(0, 0, 0, 0.05);
            transform: translateX(0);
        }

        .sidebar-header {
            padding: 30px 25px;
            background: var(--gradient);
            position: relative;
            overflow: hidden;
        }

        .sidebar-header::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,192C672,181,768,139,864,138.7C960,139,1056,181,1152,181.3C1248,181,1344,139,1392,117.3L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            top: -50%;
            left: -50%;
            animation: wave 20s infinite linear;
        }

        @keyframes wave {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
            position: relative;
            z-index: 1;
        }

        .logo i {
            font-size: 36px;
            color: white;
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.1));
        }

        .logo h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 24px;
            font-weight: 800;
            color: white;
            letter-spacing: 1px;
        }

        .sidebar-menu {
            padding: 30px 0;
        }

        .menu-title {
            padding: 15px 25px 10px;
            font-size: 12px;
            font-weight: 600;
            color: var(--gray-color);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 18px 25px;
            color: var(--dark-color);
            text-decoration: none;
            transition: var(--transition);
            border-left: 5px solid transparent;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .menu-item::before {
            content: '';
            position: absolute;
            left: -100%;
            top: 0;
            width: 100%;
            height: 100%;
            background: var(--gradient);
            transition: var(--transition);
            z-index: -1;
        }

        .menu-item:hover::before, .menu-item.active::before {
            left: 0;
        }

        .menu-item:hover, .menu-item.active {
            color: white;
            padding-left: 30px;
            border-left-color: var(--accent-color);
        }

        .menu-item i {
            width: 24px;
            margin-right: 15px;
            font-size: 20px;
            transition: var(--transition);
        }

        .menu-item span {
            font-weight: 500;
            transition: var(--transition);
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
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 999;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .menu-toggle {
            display: none;
            font-size: 24px;
            cursor: pointer;
            color: var(--primary-color);
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .menu-toggle:hover {
            background: rgba(106, 17, 203, 0.1);
            transform: rotate(90deg);
        }

        .page-title h1 {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark-color);
            position: relative;
            display: inline-block;
        }

        .page-title h1::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--gradient);
            border-radius: 2px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .notification {
            position: relative;
            cursor: pointer;
        }

        .notification i {
            font-size: 24px;
            color: var(--gray-color);
            transition: var(--transition);
        }

        .notification:hover i {
            color: var(--primary-color);
            transform: scale(1.1);
        }

        .notification-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: linear-gradient(135deg, #ff7675 0%, #fdcb6e 100%);
            color: white;
            font-size: 11px;
            font-weight: 600;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
            cursor: pointer;
            padding: 10px 15px;
            border-radius: 15px;
            transition: var(--transition);
        }

        .user-profile:hover {
            background: rgba(106, 17, 203, 0.05);
        }

        .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 15px;
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 20px;
            box-shadow: 0 4px 15px rgba(106, 17, 203, 0.2);
            transition: var(--transition);
        }

        .user-profile:hover .user-avatar {
            transform: rotate(10deg) scale(1.1);
        }

        .user-info {
            line-height: 1.4;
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
            padding: 40px;
            display: none;
            animation: contentSlide 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes contentSlide {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .content.active {
            display: block;
        }

        /* Dashboard Content */
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            cursor: pointer;
            opacity: 0;
            transform: translateY(30px);
            border: 1px solid rgba(0, 0, 0, 0.03);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--gradient);
        }

        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }

        .stat-card.animated {
            animation: cardPop 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        }

        @keyframes cardPop {
            to { opacity: 1; transform: translateY(0); }
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            font-size: 30px;
            color: white;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
        }

        .stat-card:hover .stat-icon {
            transform: scale(1.1) rotate(5deg);
        }

        .stat-card:nth-child(1) .stat-icon {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
        }

        .stat-card:nth-child(2) .stat-icon {
            background: linear-gradient(135deg, #00b894 0%, #00a085 100%);
        }

        .stat-card:nth-child(3) .stat-icon {
            background: linear-gradient(135deg, #fdcb6e 0%, #e17055 100%);
        }

        .stat-card:nth-child(4) .stat-icon {
            background: linear-gradient(135deg, #ff7675 0%, #e84393 100%);
        }

        .stat-info h3 {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 10px;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stat-info p {
            color: var(--gray-color);
            font-size: 16px;
        }

        /* Quick Actions */
        .quick-actions {
            margin-bottom: 50px;
        }

        .section-title {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 30px;
            color: var(--dark-color);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .section-title i {
            color: var(--primary-color);
            font-size: 30px;
        }

        .action-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 25px;
        }

        .action-btn {
            background: white;
            border-radius: 20px;
            padding: 30px 25px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            box-shadow: var(--shadow);
            transition: var(--transition);
            text-decoration: none;
            color: var(--dark-color);
            cursor: pointer;
            border: 1px solid rgba(0, 0, 0, 0.03);
            opacity: 0;
            transform: translateY(30px);
        }

        .action-btn:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
            color: var(--primary-color);
        }

        .action-btn.animated {
            animation: cardPop 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        }

        .action-btn i {
            font-size: 42px;
            margin-bottom: 20px;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            transition: var(--transition);
        }

        .action-btn:hover i {
            transform: scale(1.2);
        }

        .action-btn span {
            font-weight: 600;
            font-size: 18px;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 25px;
            color: var(--gray-color);
            font-size: 14px;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            background: white;
            margin-top: 40px;
            border-radius: 20px 20px 0 0;
        }

        .footer p {
            margin: 5px 0;
        }

        /* Particle Effect for Login */
        .particles {
            position: absolute;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .particle {
            position: absolute;
            background: white;
            border-radius: 50%;
            opacity: 0.1;
            animation: particleFloat linear infinite;
        }

        @keyframes particleFloat {
            to { transform: translateY(-1000px); }
        }

        /* Responsive */
        @media (max-width: 1200px) {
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
                display: flex;
            }
        }

        @media (max-width: 992px) {
            .stats-cards {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .action-buttons {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .header {
                padding: 0 25px;
            }
            
            .content {
                padding: 25px;
            }
        }

        @media (max-width: 768px) {
            .stats-cards {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                grid-template-columns: 1fr;
            }
            
            .login-box {
                padding: 30px;
            }
            
            .user-info {
                display: none;
            }
        }

        @media (max-width: 576px) {
            .header {
                padding: 0 20px;
            }
            
            .content {
                padding: 20px;
            }
            
            .login-box {
                padding: 25px 20px;
            }
            
            .page-title h1 {
                font-size: 22px;
            }
        }

        /* Animation Delays */
        .delay-1 { animation-delay: 0.1s !important; }
        .delay-2 { animation-delay: 0.2s !important; }
        .delay-3 { animation-delay: 0.3s !important; }
        .delay-4 { animation-delay: 0.4s !important; }
        .delay-5 { animation-delay: 0.5s !important; }
        .delay-6 { animation-delay: 0.6s !important; }
        .delay-7 { animation-delay: 0.7s !important; }
        .delay-8 { animation-delay: 0.8s !important; }










        
    </style>
</head>
<body>
    <!-- Floating Background Shapes -->
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <!-- Notification Container -->
    <div class="notification-container" id="notificationContainer"></div>

    <!-- Login Page -->
    <div class="login-container" id="loginPage">
        <div class="login-bg"></div>
        
        <!-- Particle Effect -->
        <div class="particles" id="particles"></div>
        
        <div class="login-box">
            <div class="login-logo">
                <i class="fas fa-shipping-fast"></i>
                <h2>Swift Express</h2>
              
            </div>

        
            
            <div class="login-tabs">
                <div class="login-tab-slider" id="tabSlider"></div>
                <div class="login-tab active" data-tab="admin">Admin</div>
                <div class="login-tab" data-tab="agent">Agent</div>
                <div class="login-tab" data-tab="user">User</div>
            </div>
            
         <!-- Admin Login Form -->
<form class="login-form active" id="adminForm" onsubmit="return false;">
    <div class="form-group">
        <label for="adminUsername">Administrator ID</label>
        <div class="input-wrapper">
            <i class="fas fa-user-shield icon"></i>
            <input type="text" id="adminUsername" name="adminUsername" class="form-control" placeholder="Enter admin ID" required>
        </div>
    </div>
    
    <div class="form-group">
        <label for="adminPassword">Security Key</label>
        <div class="input-wrapper">
            <i class="fas fa-key icon"></i>
            <input type="password" id="adminPassword" name="adminPassword" class="form-control" placeholder="Enter security key" required>
            <span class="password-toggle" data-target="adminPassword">
                <i class="fas fa-eye"></i>
            </span>
        </div>
    </div>
    
    <button type="submit" class="btn" id="adminLoginBtn">
        <span id="adminBtnText">Access Control Panel</span>
    </button>
    
    <div class="login-footer">
        <p>Elevated privileges required. <a href="#" style="color: var(--primary-color);">Request access</a></p>
    </div>
</form>


<!-- Agent Login Form -->
<form class="login-form" id="agentForm" onsubmit="return false;">
    <div class="form-group">
        <label for="agentUsername">Agent ID</label>
        <div class="input-wrapper">
            <i class="fas fa-id-card-alt icon"></i>
            <input type="text" id="agentUsername" name="agentUsername" class="form-control" placeholder="Enter agent ID" required>
        </div>
    </div>
    
    <div class="form-group">
        <label for="agentPassword">Password</label>
        <div class="input-wrapper">
            <i class="fas fa-lock icon"></i>
            <input type="password" id="agentPassword" name="agentPassword" class="form-control" placeholder="Enter password" required>
            <span class="password-toggle" data-target="agentPassword">
                <i class="fas fa-eye"></i>
            </span>
        </div>
    </div>
    
    <div class="form-group">
        <label for="agentBranch">Branch Location</label>
        <div class="input-wrapper">
            <i class="fas fa-map-marker-alt icon"></i>
            <select id="agentBranch" name="agentBranch" class="form-control" required>
                <option value="">Loading branches...</option>
                <!-- Branches will be loaded via JavaScript -->
            </select>
        </div>
    </div>
    
    <button type="submit" class="btn" id="agentLoginBtn">
        <span id="agentBtnText">Agent Login</span>
    </button>
</form>

<!-- User Login Form -->
<form class="login-form" id="userForm" onsubmit="return false;">
    <div class="form-group">
        <label for="userEmail">Email Address</label>
        <div class="input-wrapper">
            <i class="fas fa-envelope icon"></i>
            <input type="email" id="userEmail" name="userEmail" class="form-control" placeholder="Enter your email" required>
        </div>
    </div>
    
    <div class="form-group">
        <label for="userPassword">Password</label>
        <div class="input-wrapper">
            <i class="fas fa-lock icon"></i>
            <input type="password" id="userPassword" name="userPassword" class="form-control" placeholder="Enter password" required>
            <span class="password-toggle" data-target="userPassword">
                <i class="fas fa-eye"></i>
            </span>
        </div>
    </div>
    
    <!-- YEH LINE ADD KAREIN (Forgot Password Link) -->
    <div class="form-group" style="text-align: right; margin-top: -15px; margin-bottom: 20px;">
        <a href="forgot_password.php" style="color: var(--primary-color); font-size: 14px; text-decoration: none;">
            <i class="fas fa-key" style="margin-right: 5px;"></i> Forgot Password?
        </a>
    </div>
    
    <button type="submit" class="btn" id="userLoginBtn">
        <span id="userBtnText">Track & Manage</span>
    </button>
    
    <div class="login-footer">
        <p>New to CourierPro? <a href="../E-PROJECT/user_panel/register.php" style="color: var(--primary-color);">Create account</a></p>
    </div>
</form>
    
    <!-- Dashboard Container (Hidden until login) -->
    <div class="dashboard-container" id="dashboardContainer">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <i class="fas fa-rocket"></i>
                    <h2>CourierPro</h2>
                </div>
            </div>
            
            <div class="sidebar-menu">
                <div class="menu-title">Navigation</div>
                <a class="menu-item active" data-page="dashboard">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                
                <div class="menu-title">Shipments</div>
                <a class="menu-item" data-page="newCourier">
                    <i class="fas fa-plus-circle"></i>
                    <span>New Courier</span>
                </a>
                <a class="menu-item" data-page="viewCouriers">
                    <i class="fas fa-eye"></i>
                    <span>Track Shipments</span>
                </a>
                <a class="menu-item" data-page="sendSms">
                    <i class="fas fa-sms"></i>
                    <span>Send Alerts</span>
                </a>
                
                <div class="menu-title">Account</div>
                <a class="menu-item" id="logoutBtn">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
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
                    <div class="notification">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">3</span>
                    </div>
                    
                    <div class="user-profile">
                        <div class="user-avatar" id="userAvatar">A</div>
                        <div class="user-info">
                            <h4 id="userName">Administrator</h4>
                            <p id="userRole">System Admin</p>
                        </div>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
            </header>
            
            <!-- Content Pages -->
            <div class="content active" id="dashboard">
                <!-- Stats Cards -->
                <div class="stats-cards">
                    <div class="stat-card delay-1">
                        <div class="stat-icon">
                            <i class="fas fa-box-open"></i>
                        </div>
                        <div class="stat-info">
                            <h3>1,248</h3>
                            <p>Active Shipments</p>
                        </div>
                    </div>
                    
                    <div class="stat-card delay-2">
                        <div class="stat-icon">
                            <i class="fas fa-truck-moving"></i>
                        </div>
                        <div class="stat-info">
                            <h3>342</h3>
                            <p>In Transit</p>
                        </div>
                    </div>
                    
                    <div class="stat-card delay-3">
                        <div class="stat-icon">
                            <i class="fas fa-check-double"></i>
                        </div>
                        <div class="stat-info">
                            <h3>856</h3>
                            <p>Delivered</p>
                        </div>
                    </div>
                    
                    <div class="stat-card delay-4">
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-info">
                            <h3>50</h3>
                            <p>Pending</p>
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
                            <span>Send Alert</span>
                        </a>
                        
                        <a class="action-btn delay-3" href="create_agent.php">
                            <i class="fas fa-user-plus"></i>
                            <span>Add Agent</span>
                        </a>
                        
                        <a class="action-btn delay-4" href="reports.php">
                            <i class="fas fa-chart-line"></i>
                            <span>Analytics</span>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="footer">
                <p>CourierPro Management System &copy; 2023 | v3.0</p>
                <p style="font-size: 12px; margin-top: 5px;">Premium delivery tracking with real-time analytics</p>
            </div>
        </div>
    </div>

    

 <script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize particles
    createParticles();
    
    // Check for URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    const error = urlParams.get('error');
    const success = urlParams.get('success');
    
    if (error) {
        showNotification(getErrorMessage(error), 'error');
    }
    
    if (success) {
        showNotification(getSuccessMessage(success), 'success');
    }
    
    // Tab switching with slider animation
    const loginTabs = document.querySelectorAll('.login-tab');
    const loginForms = document.querySelectorAll('.login-form');
    const tabSlider = document.getElementById('tabSlider');
    
    function updateTabSlider(activeTab) {
        const index = Array.from(loginTabs).indexOf(activeTab);
        const width = 100 / loginTabs.length;
        tabSlider.style.width = `calc(${width}% - 10px)`;
        tabSlider.style.left = `calc(${index * width}% + 5px)`;
    }
    
    // Initialize slider position
    updateTabSlider(document.querySelector('.login-tab.active'));
    
    loginTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const tabName = this.getAttribute('data-tab');
            
            // Update active tab and slider
            loginTabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            updateTabSlider(this);
            
            // Show corresponding form
            loginForms.forEach(form => form.classList.remove('active'));
            document.getElementById(tabName + 'Form').classList.add('active');
            
            // Load branches when agent tab is clicked
            if (tabName === 'agent') {
                loadBranches();
            }
            
            // RESET BUTTONS WHEN SWITCHING TABS
            resetLoginButtons();
        });
    });
    
    // Load branches from database
    async function loadBranches() {
        try {
            const response = await fetch('get_branches.php');
            const result = await response.json();
            
            const branchSelect = document.getElementById('agentBranch');
            
            if (result.success) {
                branchSelect.innerHTML = '<option value="">Select your branch</option>';
                
                result.branches.forEach(branch => {
                    const option = document.createElement('option');
                    option.value = branch.id;
                    option.textContent = `${branch.branch_name} - ${branch.city}`;
                    branchSelect.appendChild(option);
                });
            } else {
                branchSelect.innerHTML = `
                    <option value="">Select your branch</option>
                    <option value="1">Karachi Nazimabad Branch</option>
                    <option value="2">Karachi Gulshan Branch</option>
                    <option value="3">Karachi Saddar Branch</option>
                    <option value="4">Lahore Main Branch</option>
                    <option value="5">Lahore DHA Branch</option>
                `;
            }
        } catch (error) {
            console.error('Error loading branches:', error);
        }
    }
    
    // Load branches when page loads (if agent tab is active by default)
    if (document.querySelector('.login-tab.active').getAttribute('data-tab') === 'agent') {
        loadBranches();
    }
    
    // Password toggle functionality
    document.querySelectorAll('.password-toggle').forEach(toggle => {
        toggle.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const icon = this.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });
    
    // FORM SUBMISSION - UPDATED VERSION
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Basic form validation
            const inputs = this.querySelectorAll('input[required], select[required]');
            let valid = true;
            
            inputs.forEach(input => {
                input.classList.remove('invalid', 'valid');
                
                if (!input.value.trim()) {
                    input.classList.add('invalid');
                    valid = false;
                    showNotification('Please fill in all required fields', 'error');
                } else {
                    input.classList.add('valid');
                }
            });
            
            if (!valid) return;
            
            // Loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const btnText = submitBtn.querySelector('span');
            const originalText = btnText.innerHTML;
            
            // Form type determine
            const formId = this.id;
            let userType = '';
            
            if (formId === 'adminForm') userType = 'admin';
            if (formId === 'agentForm') userType = 'agent';
            if (formId === 'userForm') userType = 'customer';
            
            // Loading state
            btnText.innerHTML = '<span class="spinner"></span> Processing...';
            submitBtn.disabled = true;
            
            // Prepare data for database check
            const loginData = {
                username: '',
                password: '',
                user_type: userType
            };
            
            if (userType === 'admin') {
                loginData.username = document.getElementById('adminUsername').value;
                loginData.password = document.getElementById('adminPassword').value;
            } else if (userType === 'agent') {
                loginData.username = document.getElementById('agentUsername').value;
                loginData.password = document.getElementById('agentPassword').value;
                loginData.branch_id = document.getElementById('agentBranch').value;
            } else if (userType === 'customer') {
                loginData.email = document.getElementById('userEmail').value;
                loginData.password = document.getElementById('userPassword').value;
            }
            
            // Send AJAX request to PHP file
            try {
                const response = await fetch('login_check.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(loginData)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showNotification(result.message, 'success');
                    
                    // Redirection based on user type
                    setTimeout(() => {
                        if (userType === 'admin') {
                            window.location.href = 'admin_panel/index.php';
                        } else if (userType === 'agent') {
                            window.location.href = 'agent_panel/index.php';
                        } else if (userType === 'customer') {
                            window.location.href = 'user_panel/dashboard.php';
                        }
                    }, 1000);
                    
                } else {
                    showNotification(result.message, 'error');
                    btnText.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
                
            } catch (error) {
                showNotification('Connection error. Please try again.', 'error');
                btnText.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });
    });
    
    // Logout functionality
    document.getElementById('logoutBtn').addEventListener('click', function(e) {
        e.preventDefault();
        
        // Create and submit logout form
        const logoutForm = document.createElement('form');
        logoutForm.method = 'POST';
        logoutForm.action = 'logout.php';
        document.body.appendChild(logoutForm);
        logoutForm.submit();
    });
    
    // Sidebar toggle for mobile
    document.getElementById('menuToggle').addEventListener('click', function() {
        document.querySelector('.sidebar').classList.toggle('active');
        this.querySelector('i').classList.toggle('fa-bars');
        this.querySelector('i').classList.toggle('fa-times');
    });
    
    // Page navigation
    const menuItems = document.querySelectorAll('.menu-item[data-page]');
    const contentPages = document.querySelectorAll('.content');
    const pageTitle = document.getElementById('pageTitle');
    const actionButtons = document.querySelectorAll('.action-btn[data-page]');
    
    function navigateToPage(pageId) {
        if (!pageId) return;
        
        // Update active menu item
        document.querySelectorAll('.menu-item').forEach(menu => {
            menu.classList.remove('active');
        });
        
        // Update page title
        const pageTitles = {
            'dashboard': 'Dashboard',
            'newCourier': 'Create New Courier',
            'viewCouriers': 'Track Shipments',
            'sendSms': 'Send Alerts'
        };
        
        pageTitle.textContent = pageTitles[pageId] || 'Dashboard';
        
        // Hide all content pages
        contentPages.forEach(page => {
            page.classList.remove('active');
        });
        
        // Show selected page
        const selectedPage = document.getElementById(pageId);
        if (selectedPage) {
            selectedPage.classList.add('active');
            animateDashboardElements();
        }
        
        // Close sidebar on mobile
        if (window.innerWidth <= 1200) {
            document.querySelector('.sidebar').classList.remove('active');
        }
    }
    
    menuItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const pageId = this.getAttribute('data-page');
            navigateToPage(pageId);
        });
    });
    
    actionButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const pageId = this.getAttribute('data-page');
            if (pageId) {
                navigateToPage(pageId);
            }
        });
    });
    
    // Notification system
    function showNotification(message, type = 'info') {
        const container = document.getElementById('notificationContainer');
        const id = 'notification-' + Date.now();
        
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.id = id;
        
        let icon = 'fa-info-circle';
        if (type === 'error') icon = 'fa-exclamation-circle';
        if (type === 'success') icon = 'fa-check-circle';
        
        notification.innerHTML = `
            <i class="fas ${icon}"></i>
            <div class="notification-content">
                <h4>${type.charAt(0).toUpperCase() + type.slice(1)}</h4>
                <p>${message}</p>
            </div>
        `;
        
        container.appendChild(notification);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            notification.style.opacity = '0';
            notification.style.transform = 'translateX(120%)';
            setTimeout(() => {
                if (document.getElementById(id)) {
                    document.getElementById(id).remove();
                }
            }, 500);
        }, 5000);
    }
    
    function getErrorMessage(error) {
        const errorMessages = {
            'invalid_password': 'Invalid credentials. Please try again.',
            'user_not_found': 'Account not found. Please check your details.',
            'account_disabled': 'Account suspended. Contact support.',
            'login_failed': 'Authentication failed. Please retry.',
            'session_expired': 'Session expired. Please login again.',
            'access_denied': 'Insufficient permissions for this action.'
        };
        return errorMessages[error] || 'An unexpected error occurred.';
    }
    
    function getSuccessMessage(success) {
        const successMessages = {
            'registered': 'Welcome aboard! Your account is ready.',
            'password_reset': 'Reset instructions sent to your email.',
            'logged_out': 'Successfully logged out. See you soon!'
        };
        return successMessages[success] || 'Operation completed!';
    }
    
    // Dashboard animations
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
    
    // Initialize dashboard animations
    animateDashboardElements();
    
    // Particle effect for login page
    function createParticles() {
        const particlesContainer = document.getElementById('particles');
        const particleCount = 50;
        
        for (let i = 0; i < particleCount; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            
            // Random properties
            const size = Math.random() * 5 + 2;
            const posX = Math.random() * 100;
            const duration = Math.random() * 20 + 10;
            const delay = Math.random() * 10;
            
            particle.style.width = `${size}px`;
            particle.style.height = `${size}px`;
            particle.style.left = `${posX}%`;
            particle.style.animationDuration = `${duration}s`;
            particle.style.animationDelay = `${delay}s`;
            
            particlesContainer.appendChild(particle);
        }
    }
    
    // Auto-hide notifications after 5 seconds
    setInterval(() => {
        const notifications = document.querySelectorAll('.notification');
        if (notifications.length > 3) {
            notifications[0].remove();
        }
    }, 5000);
    
    // ============ FIX FOR PROCESSING BUTTON STUCK ISSUE ============
    
    // Function to reset all login buttons
    function resetLoginButtons() {
        // Reset admin button
        const adminBtn = document.getElementById('adminLoginBtn');
        if (adminBtn) {
            adminBtn.disabled = false;
            const adminBtnText = document.getElementById('adminBtnText');
            if (adminBtnText) {
                adminBtnText.innerHTML = 'Access Control Panel';
            }
        }
        
        // Reset agent button
        const agentBtn = document.getElementById('agentLoginBtn');
        if (agentBtn) {
            agentBtn.disabled = false;
            const agentBtnText = document.getElementById('agentBtnText');
            if (agentBtnText) {
                agentBtnText.innerHTML = 'Agent Login';
            }
        }
        
        // Reset user button
        const userBtn = document.getElementById('userLoginBtn');
        if (userBtn) {
            userBtn.disabled = false;
            const userBtnText = document.getElementById('userBtnText');
            if (userBtnText) {
                userBtnText.innerHTML = 'Track & Manage';
            }
        }
    }
    
    // Reset buttons when page loads
    window.addEventListener('load', resetLoginButtons);
    
    // Reset buttons when page becomes visible again (back button)
    document.addEventListener('visibilitychange', function() {
        if (!document.hidden) {
            resetLoginButtons();
        }
    });
    
    // Reset buttons when browser back/forward buttons are used
    window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
            resetLoginButtons();
        }
    });
    
    // Reset buttons on any click in login container
    const loginPage = document.getElementById('loginPage');
    if (loginPage) {
        loginPage.addEventListener('click', function(e) {
            // If click is not on submit button, reset buttons
            if (!e.target.closest('button[type="submit"]')) {
                resetLoginButtons();
            }
        });
    }
    
    // Additional safety: Reset buttons every 30 seconds if they're stuck
    setInterval(() => {
        const submitButtons = document.querySelectorAll('button[type="submit"]');
        submitButtons.forEach(btn => {
            const btnText = btn.querySelector('span');
            if (btnText && btnText.innerHTML.includes('Processing')) {
                resetLoginButtons();
            }
        });
    }, 30000);
});
</script>
</body>
</html>