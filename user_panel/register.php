

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CourierPro | User Registration</title>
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
            --transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        body {
            background-color: #f5f7ff;
            color: var(--dark-color);
            overflow-x: hidden;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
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

        /* Notification Container */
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

        /* Registration Container */
        .register-container {
            width: 100%;
            max-width: 550px;
            position: relative;
            animation: fadeInUp 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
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

        .register-bg {
            position: absolute;
            width: 100%;
            height: 100%;
            background: var(--gradient);
            opacity: 0.8;
            z-index: -2;
            border-radius: 30px;
        }

        .register-bg::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,192C672,181,768,139,864,138.7C960,139,1056,181,1152,181.3C1248,181,1344,139,1392,117.3L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            background-position: bottom;
        }

        .register-box {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            padding: 50px;
            width: 100%;
            box-shadow: var(--shadow);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }

        .register-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--gradient);
        }

        .register-logo {
            text-align: center;
            margin-bottom: 40px;
            animation: logoPulse 2s infinite;
        }

        @keyframes logoPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .register-logo i {
            font-size: 64px;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 15px;
            display: inline-block;
        }

        .register-logo h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 42px;
            font-weight: 900;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .register-logo p {
            color: var(--gray-color);
            font-size: 16px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* Progress Steps */
        .progress-steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
            position: relative;
        }

        .progress-steps::before {
            content: '';
            position: absolute;
            top: 25px;
            left: 0;
            width: 100%;
            height: 3px;
            background: rgba(106, 17, 203, 0.1);
            z-index: 1;
        }

        .progress-bar {
            position: absolute;
            top: 25px;
            left: 0;
            height: 3px;
            background: var(--gradient);
            transition: var(--transition);
            z-index: 2;
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 3;
            cursor: pointer;
        }

        .step-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: white;
            border: 3px solid rgba(106, 17, 203, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--gray-color);
            transition: var(--transition);
            margin-bottom: 10px;
        }

        .step.active .step-icon {
            background: var(--gradient);
            color: white;
            border-color: var(--primary-color);
            transform: scale(1.1);
        }

        .step.completed .step-icon {
            background: var(--success-color);
            color: white;
            border-color: var(--success-color);
        }

        .step.completed .step-icon::after {
            content: '✓';
        }

        .step-label {
            font-size: 14px;
            font-weight: 600;
            color: var(--gray-color);
            transition: var(--transition);
        }

        .step.active .step-label {
            color: var(--primary-color);
        }

        /* Registration Forms */
        .form-section {
            display: none;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .form-section.active {
            display: block;
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-header h2 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--dark-color);
        }

        .form-header p {
            color: var(--gray-color);
            font-size: 16px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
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

        select.form-control {
            appearance: none;
            cursor: pointer;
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

        /* Form Navigation */
        .form-navigation {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 18px 40px;
            background: var(--gradient);
            color: white;
            border: none;
            border-radius: 15px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            position: relative;
            overflow: hidden;
            letter-spacing: 1px;
            text-transform: uppercase;
            min-width: 140px;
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

        .btn-outline {
            background: transparent;
            color: var(--primary-color);
            border: 2px solid rgba(106, 17, 203, 0.2);
        }

        .btn-outline:hover {
            background: rgba(106, 17, 203, 0.05);
        }

        .btn-success {
            background: linear-gradient(135deg, #00b894 0%, #00a085 100%);
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }

        .btn i {
            margin-right: 10px;
            font-size: 18px;
        }

        /* Terms Checkbox */
        .terms-group {
            display: flex;
            align-items: center;
            gap: 15px;
            margin: 30px 0;
        }

        .terms-group input[type="checkbox"] {
            width: 20px;
            height: 20px;
            border-radius: 5px;
            border: 2px solid rgba(106, 17, 203, 0.2);
            cursor: pointer;
            transition: var(--transition);
        }

        .terms-group input[type="checkbox"]:checked {
            background: var(--primary-color);
            border-color: var(--primary-color);
        }

        .terms-group label {
            font-size: 14px;
            color: var(--gray-color);
            cursor: pointer;
        }

        .terms-group a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }

        .terms-group a:hover {
            text-decoration: underline;
        }

        /* Login Link */
        .login-link {
            text-align: center;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            color: var(--gray-color);
        }

        .login-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            margin-left: 5px;
            transition: var(--transition);
        }

        .login-link a:hover {
            text-decoration: underline;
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

        /* Particle Effect */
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
        @media (max-width: 768px) {
            .register-box {
                padding: 30px;
            }
            
            .form-row {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .register-logo h1 {
                font-size: 36px;
            }
            
            .btn {
                padding: 16px 30px;
                min-width: 120px;
            }
        }

        @media (max-width: 576px) {
            .register-box {
                padding: 25px 20px;
            }
            
            .register-logo h1 {
                font-size: 32px;
            }
            
            .form-header h2 {
                font-size: 24px;
            }
            
            .progress-steps {
                margin-bottom: 30px;
            }
            
            .step-icon {
                width: 40px;
                height: 40px;
            }
            
            .step-label {
                font-size: 12px;
            }
            
            .btn {
                padding: 15px 25px;
                font-size: 14px;
            }
        }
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

    <!-- Registration Container -->
    <div class="register-container">
        <div class="register-bg"></div>
        
        <!-- Particle Effect -->
        <div class="particles" id="particles"></div>
        
        <div class="register-box">
            <div class="register-logo">
                <i class="fas fa-shipping-fast"></i>
                <h2>Swift Express</h2>
            </div>
            
            <!-- Progress Steps -->
            <div class="progress-steps">
                <div class="progress-bar" id="progressBar"></div>
                <div class="step active" data-step="1">
                    <div class="step-icon">1</div>
                    <span class="step-label">Personal</span>
                </div>
                <div class="step" data-step="2">
                    <div class="step-icon">2</div>
                    <span class="step-label">Account</span>
                </div>
                <div class="step" data-step="3">
                    <div class="step-icon">3</div>
                    <span class="step-label">Confirm</span>
                </div>
            </div>
            
            <!-- Registration Form -->
            <form id="registrationForm" action="process_register.php" method="POST">
                <!-- Step 1: Personal Information -->
                <div class="form-section active" id="step1">
                    <div class="form-header">
                        <h2>Personal Information</h2>
                        <p>Tell us about yourself</p>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="firstName">First Name *</label>
                            <div class="input-wrapper">
                                <i class="fas fa-user icon"></i>
                                <input type="text" id="firstName" name="firstName" class="form-control" placeholder="Enter first name" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="lastName">Last Name *</label>
                            <div class="input-wrapper">
                                <i class="fas fa-user icon"></i>
                                <input type="text" id="lastName" name="lastName" class="form-control" placeholder="Enter last name" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <div class="input-wrapper">
                            <i class="fas fa-envelope icon"></i>
                            <input type="email" id="email" name="email" class="form-control" placeholder="Enter email address" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <div class="input-wrapper">
                            <i class="fas fa-phone-alt icon"></i>
                            <input type="tel" id="phone" name="phone" class="form-control" placeholder="Enter phone number" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Delivery Address *</label>
                        <div class="input-wrapper">
                            <i class="fas fa-map-marker-alt icon"></i>
                            <input type="text" id="address" name="address" class="form-control" placeholder="Enter street address" required>
                        </div>
                    </div>
                    
                    
                    <div class="form-navigation">
                        <div></div> <!-- Empty div for spacing -->
                        <button type="button" class="btn next-step" data-next="2">
                            Next <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Step 2: Account Details -->
                <div class="form-section" id="step2">
                    <div class="form-header">
                        <h2>Account Details</h2>
                        <p>Secure your account</p>
                    </div>
                    
                    <div class="form-group">
                        <label for="username">Username *</label>
                        <div class="input-wrapper">
                            <i class="fas fa-user-circle icon"></i>
                            <input type="text" id="username" name="username" class="form-control" placeholder="Choose username" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="password">Password *</label>
                            <div class="input-wrapper">
                                <i class="fas fa-lock icon"></i>
                                <input type="password" id="password" name="password" class="form-control" placeholder="Create password" required>
                                <span class="password-toggle" data-target="password">
                                    <i class="fas fa-eye"></i>
                                </span>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirmPassword">Confirm Password *</label>
                            <div class="input-wrapper">
                                <i class="fas fa-lock icon"></i>
                                <input type="password" id="confirmPassword" name="confirmPassword" class="form-control" placeholder="Confirm password" required>
                                <span class="password-toggle" data-target="confirmPassword">
                                    <i class="fas fa-eye"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                   <!-- Step 2 ke form mein security question ke baad -->
<div class="form-group">
    <label for="securityQuestion">Security Question *</label>
    <div class="input-wrapper">
        <i class="fas fa-shield-alt icon"></i>
        <select id="securityQuestion" name="securityQuestion" class="form-control" required>
            <option value="">Select a security question</option>
            <option value="What is your mother's maiden name?">What is your mother's maiden name?</option>
            <option value="What was your first pet's name?">What was your first pet's name?</option>
            <option value="What elementary school did you attend?">What elementary school did you attend?</option>
            <option value="What is your favorite book?">What is your favorite book?</option>
        </select>
    </div>
</div>

<div class="form-group">
    <label for="securityAnswer">Security Answer *</label>
    <div class="input-wrapper">
        <i class="fas fa-key icon"></i>
        <input type="text" id="securityAnswer" name="securityAnswer" class="form-control" placeholder="Enter security answer" required>
    </div>
</div>
                    
                    <div class="form-navigation">
                        <button type="button" class="btn btn-outline prev-step" data-prev="1">
                            <i class="fas fa-arrow-left"></i> Back
                        </button>
                        <button type="button" class="btn next-step" data-next="3">
                            Next <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Step 3: Confirmation -->
                <div class="form-section" id="step3">
                    <div class="form-header">
                        <h2>Review & Confirm</h2>
                        <p>Review your information before submitting</p>
                    </div>
                    
                    <div class="review-summary">
                        <div class="review-item">
                            <h4>Personal Information</h4>
                            <div class="review-content" id="reviewPersonal"></div>
                        </div>
                        
                        <div class="review-item">
                            <h4>Account Details</h4>
                            <div class="review-content" id="reviewAccount"></div>
                        </div>
                    </div>
                    
                    <div class="terms-group">
                        <input type="checkbox" id="terms" name="terms" required>
                        <label for="terms">
                            I agree to the <a href="#" id="termsLink">Terms of Service</a> and <a href="#" id="privacyLink">Privacy Policy</a> *
                        </label>
                    </div>
                    
                    <div class="form-navigation">
                        <button type="button" class="btn btn-outline prev-step" data-prev="2">
                            <i class="fas fa-arrow-left"></i> Back
                        </button>
                        <button type="submit" class="btn btn-success" id="submitBtn">
                            <span id="submitBtnText">Create Account</span>
                        </button>
                    </div>
                </div>
            </form>
            
            <!-- Login Link -->
            <div class="login-link">
                Already have an account? 
                <a href="login.php">Sign in here</a>
            </div>
        </div>
    </div>

   <!-- Existing code... -->

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize particles
        createParticles();
        
        // Check for URL parameters
        const urlParams = new URLSearchParams(window.location.search);
        const error = urlParams.get('error');
        const success = urlParams.get('success');
        
        if (error) {
            // Split multiple errors
            const errors = error.split('|');
            errors.forEach(err => {
                showNotification(err, 'error');
            });
        }
        
        if (success) {
            showNotification(getSuccessMessage(success), 'success');
        }
        
        // Multi-step form functionality
        const steps = document.querySelectorAll('.step');
        const formSections = document.querySelectorAll('.form-section');
        const progressBar = document.getElementById('progressBar');
        let currentStep = 1;
        
        // Initialize progress bar
        updateProgressBar();
        
        // Step navigation
        document.querySelectorAll('.next-step').forEach(button => {
            button.addEventListener('click', function() {
                const nextStep = parseInt(this.getAttribute('data-next'));
                if (validateStep(currentStep)) {
                    goToStep(nextStep);
                }
            });
        });
        
        document.querySelectorAll('.prev-step').forEach(button => {
            button.addEventListener('click', function() {
                const prevStep = parseInt(this.getAttribute('data-prev'));
                goToStep(prevStep);
            });
        });
        
        // Click on step circles
        steps.forEach(step => {
            step.addEventListener('click', function() {
                const stepNumber = parseInt(this.getAttribute('data-step'));
                if (stepNumber < currentStep) {
                    goToStep(stepNumber);
                }
            });
        });
        
        function goToStep(step) {
            // Update current step
            currentStep = step;
            
            // Update step indicators
            steps.forEach(s => {
                const stepNumber = parseInt(s.getAttribute('data-step'));
                s.classList.remove('active');
                if (stepNumber < step) {
                    s.classList.add('completed');
                } else if (stepNumber === step) {
                    s.classList.add('active');
                } else {
                    s.classList.remove('completed');
                }
            });
            
            // Show corresponding form section
            formSections.forEach(section => {
                section.classList.remove('active');
            });
            document.getElementById('step' + step).classList.add('active');
            
            // Update progress bar
            updateProgressBar();
            
            // Update review summary if on last step
            if (step === 3) {
                updateReviewSummary();
            }
        }
        
        function updateProgressBar() {
            const width = ((currentStep - 1) / (steps.length - 1)) * 100;
            progressBar.style.width = width + '%';
        }
        
        function validateStep(step) {
            let valid = true;
            const section = document.getElementById('step' + step);
            const inputs = section.querySelectorAll('input[required], select[required]');
            
            inputs.forEach(input => {
                input.classList.remove('invalid', 'valid');
                
                if (!input.value.trim()) {
                    input.classList.add('invalid');
                    valid = false;
                    showNotification('Please fill in all required fields', 'error');
                } else {
                    input.classList.add('valid');
                    
                    // Email validation
                    if (input.type === 'email') {
                        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!emailRegex.test(input.value)) {
                            input.classList.add('invalid');
                            valid = false;
                            showNotification('Please enter a valid email address', 'error');
                        }
                    }
                    
                    // Phone validation
                    if (input.id === 'phone') {
                        const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
                        if (!phoneRegex.test(input.value.replace(/[^\d+]/g, ''))) {
                            input.classList.add('invalid');
                            valid = false;
                            showNotification('Please enter a valid phone number', 'error');
                        }
                    }
                    
                    // Password validation for step 2
                    if (step === 2) {
                        if (input.id === 'password' && input.value.length < 6) {
                            input.classList.add('invalid');
                            valid = false;
                            showNotification('Password must be at least 6 characters long', 'error');
                        }
                        
                        if (input.id === 'confirmPassword') {
                            const password = document.getElementById('password').value;
                            if (input.value !== password) {
                                input.classList.add('invalid');
                                valid = false;
                                showNotification('Passwords do not match', 'error');
                            }
                        }
                    }
                }
            });
            
            return valid;
        }
        
        function updateReviewSummary() {
            // Personal Information
            const personalInfo = `
                <p><strong>Name:</strong> ${document.getElementById('firstName').value} ${document.getElementById('lastName').value}</p>
                <p><strong>Email:</strong> ${document.getElementById('email').value}</p>
                <p><strong>Phone:</strong> ${document.getElementById('phone').value}</p>
                <p><strong>Address:</strong> ${document.getElementById('address').value}</p>
            `;
            document.getElementById('reviewPersonal').innerHTML = personalInfo;
            
            // Account Details
            const accountInfo = `
                <p><strong>Username:</strong> ${document.getElementById('username').value}</p>
                <p><strong>Security Question:</strong> ${document.getElementById('securityQuestion').value}</p>
            `;
            document.getElementById('reviewAccount').innerHTML = accountInfo;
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
        
      // Form submission - UPDATED VERSION
// Form submission - UPDATED VERSION
document.getElementById('registrationForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    // Validate all steps
    let allValid = true;
    for (let i = 1; i <= 3; i++) {
        if (!validateStep(i)) {
            allValid = false;
            goToStep(i);
            break;
        }
    }
    
    // Check terms agreement
    const termsCheckbox = document.getElementById('terms');
    if (!termsCheckbox.checked) {
        allValid = false;
        goToStep(3);
        showNotification('You must agree to the Terms of Service and Privacy Policy', 'error');
        return;
    }
    
    if (!allValid) {
        return;
    }
    
    // Show loading state
    const submitBtn = document.getElementById('submitBtn');
    const btnText = document.getElementById('submitBtnText');
    
    submitBtn.disabled = true;
    btnText.innerHTML = '<span class="spinner"></span> Creating Account...';
    
    try {
        // Form data collect karo
        const formData = new FormData(this);
        
        // PHP file ko AJAX se submit karo - process_register.php use karein
        const response = await fetch('process_register.php', {
            method: 'POST',
            body: formData
        });
        
        // Response ko JSON mein parse karo
        const result = await response.json();
        
        if (result.success) {
            showNotification(result.message || 'Account created successfully!', 'success');
            
            // Redirect to login page after 2 seconds
            setTimeout(() => {
                window.location.href = 'login.php?success=registered';
            }, 2000);
            
        } else {
            // Show error messages
            if (result.errors) {
                result.errors.forEach(error => {
                    showNotification(error, 'error');
                });
            } else {
                showNotification('Registration failed. Please try again.', 'error');
            }
            
            submitBtn.disabled = false;
            btnText.innerHTML = 'Create Account';
        }
        
    } catch (error) {
        console.error('Error:', error);
        showNotification('Network error. Please try again.', 'error');
        submitBtn.disabled = false;
        btnText.innerHTML = 'Create Account';
    }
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
                'email_exists': 'Email already registered. Please use another email.',
                'invalid_email': 'Invalid email address format.',
                'weak_password': 'Password is too weak. Use at least 6 characters.',
                'username_taken': 'Username already taken. Please choose another.',
                'phone_invalid': 'Invalid phone number format.',
                'server_error': 'Server error. Please try again later.'
            };
            return errorMessages[error] || error;
        }
        
        function getSuccessMessage(success) {
            const successMessages = {
                'registered': 'Registration successful! You can now login.',
                'welcome': 'Welcome to CourierPro! Your account is ready.'
            };
            return successMessages[success] || 'Operation completed successfully!';
        }
        
        // Particle effect
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 30;
            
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
        
        // Terms and Privacy links
        document.getElementById('termsLink').addEventListener('click', function(e) {
            e.preventDefault();
            showNotification('Terms of Service page would open here.', 'info');
        });
        
        document.getElementById('privacyLink').addEventListener('click', function(e) {
            e.preventDefault();
            showNotification('Privacy Policy page would open here.', 'info');
        });
        
        // Auto-hide notifications after 5 seconds
        setInterval(() => {
            const notifications = document.querySelectorAll('.notification');
            if (notifications.length > 3) {
                notifications[0].remove();
            }
        }, 5000);
    });
</script>
</body>
</html>