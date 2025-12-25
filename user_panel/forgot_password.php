<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CourierPro | Forgot Password</title>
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

        /* Floating Background Shapes */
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

        .notification.info {
            border-left-color: var(--primary-color);
            background: linear-gradient(90deg, rgba(106, 17, 203, 0.1) 0%, rgba(255, 255, 255, 1) 30%);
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

        .notification.info i {
            background-color: rgba(106, 17, 203, 0.1);
            color: var(--primary-color);
        }

        .notification-content h4 {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .notification-content p {
            color: var(--gray-color);
            font-size: 14px;
        }

        /* Forgot Password Container */
        .forgot-container {
            width: 100%;
            max-width: 500px;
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

        .forgot-bg {
            position: absolute;
            width: 100%;
            height: 100%;
            background: var(--gradient);
            opacity: 0.8;
            z-index: -2;
            border-radius: 30px;
        }

        .forgot-bg::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,192C672,181,768,139,864,138.7C960,139,1056,181,1152,181.3C1248,181,1344,139,1392,117.3L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            background-position: bottom;
        }

        .forgot-box {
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

        .forgot-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--gradient);
        }

        .forgot-logo {
            text-align: center;
            margin-bottom: 40px;
            animation: logoPulse 2s infinite;
        }

        @keyframes logoPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .forgot-logo i {
            font-size: 64px;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 15px;
            display: inline-block;
        }

        .forgot-logo h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 36px;
            font-weight: 900;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .forgot-logo p {
            color: var(--gray-color);
            font-size: 16px;
            letter-spacing: 1px;
        }

        /* Form Styles */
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
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--dark-color);
        }

        .form-header p {
            color: var(--gray-color);
            font-size: 15px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 25px;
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
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 18px 30px;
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
            margin-top: 10px;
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

        /* Security Question Display */
        .question-display {
            background: rgba(106, 17, 203, 0.05);
            border: 2px dashed rgba(106, 17, 203, 0.2);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
            text-align: center;
            animation: fadeIn 0.5s ease;
        }

        .question-display p {
            font-size: 16px;
            color: var(--dark-color);
            margin-bottom: 10px;
        }

        .question-display strong {
            color: var(--primary-color);
            font-size: 18px;
            display: block;
            margin-top: 10px;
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

        /* Responsive */
        @media (max-width: 768px) {
            .forgot-box {
                padding: 30px;
            }
            
            .forgot-logo h1 {
                font-size: 32px;
            }
            
            .btn {
                padding: 16px 25px;
            }
        }

        @media (max-width: 576px) {
            .forgot-box {
                padding: 25px 20px;
            }
            
            .forgot-logo h1 {
                font-size: 28px;
            }
            
            .form-header h2 {
                font-size: 22px;
            }
            
            .btn {
                padding: 15px 20px;
                font-size: 14px;
            }
            
            .step-icon {
                width: 40px;
                height: 40px;
            }
            
            .step-label {
                font-size: 12px;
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

    <!-- Forgot Password Container -->
    <div class="forgot-container">
        <div class="forgot-bg"></div>
        
        <!-- Particle Effect -->
        <div class="particles" id="particles"></div>
        
        <div class="forgot-box">
            <div class="forgot-logo">
                <i class="fas fa-key"></i>
                <h1>Reset Password</h1>
                <p>Regain access to your account</p>
            </div>
            
            <!-- Progress Steps -->
            <div class="progress-steps">
                <div class="progress-bar" id="progressBar"></div>
                <div class="step active" data-step="1">
                    <div class="step-icon">1</div>
                    <span class="step-label">Verify Email</span>
                </div>
                <div class="step" data-step="2">
                    <div class="step-icon">2</div>
                    <span class="step-label">Security Check</span>
                </div>
                <div class="step" data-step="3">
                    <div class="step-icon">3</div>
                    <span class="step-label">New Password</span>
                </div>
            </div>
            
            <!-- Forgot Password Form -->
            <form id="forgotForm" method="POST">
                <!-- Step 1: Enter Email -->
                <div class="form-section active" id="step1">
                    <div class="form-header">
                        <h2>Enter Your Email</h2>
                        <p>Please enter the email address associated with your account. We'll verify your identity first.</p>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <div class="input-wrapper">
                            <i class="fas fa-envelope icon"></i>
                            <input type="email" id="email" name="email" class="form-control" placeholder="Enter your registered email" required>
                        </div>
                    </div>
                    
                    <button type="button" class="btn next-step" data-next="2" id="verifyEmailBtn">
                        <span id="verifyBtnText">Verify Email</span>
                    </button>
                </div>
                
                <!-- Step 2: Security Question -->
                <div class="form-section" id="step2">
                    <div class="form-header">
                        <h2>Security Verification</h2>
                        <p>Please answer your security question to verify your identity.</p>
                    </div>
                    
                    <div id="securityQuestionContainer" class="question-display">
                        <p>Your security question will appear here after email verification</p>
                    </div>
                    
                    <div class="form-group">
                        <label for="securityAnswer">Your Answer *</label>
                        <div class="input-wrapper">
                            <i class="fas fa-key icon"></i>
                            <input type="text" id="securityAnswer" name="securityAnswer" class="form-control" placeholder="Enter your answer" required>
                        </div>
                    </div>
                    
                    <div class="form-navigation">
                        <button type="button" class="btn btn-outline prev-step" data-prev="1">
                            <i class="fas fa-arrow-left"></i> Back
                        </button>
                        <button type="button" class="btn next-step" data-next="3" id="verifyAnswerBtn">
                            <span id="verifyAnswerText">Verify Answer</span>
                        </button>
                    </div>
                </div>
                
                <!-- Step 3: New Password -->
                <div class="form-section" id="step3">
                    <div class="form-header">
                        <h2>Create New Password</h2>
                        <p>Enter your new password. Make sure it's strong and memorable.</p>
                    </div>
                    
                    <div class="form-group">
                        <label for="newPassword">New Password *</label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock icon"></i>
                            <input type="password" id="newPassword" name="newPassword" class="form-control" placeholder="Enter new password" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirmPassword">Confirm New Password *</label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock icon"></i>
                            <input type="password" id="confirmPassword" name="confirmPassword" class="form-control" placeholder="Confirm new password" required>
                        </div>
                    </div>
                    
                    <div class="form-navigation">
                        <button type="button" class="btn btn-outline prev-step" data-prev="2">
                            <i class="fas fa-arrow-left"></i> Back
                        </button>
                        <button type="submit" class="btn btn-success" id="resetPasswordBtn">
                            <span id="resetBtnText">Reset Password</span>
                        </button>
                    </div>
                </div>
            </form>
            
            <!-- Login Link -->
            <div class="login-link">
                Remember your password? 
                <a href="login.php">Sign in here</a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize particles
            createParticles();
            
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
                    
                    // Special handling for step 1 (email verification)
                    if (currentStep === 1 && nextStep === 2) {
                        verifyEmail();
                        return;
                    }
                    
                    // Special handling for step 2 (security answer verification)
                    if (currentStep === 2 && nextStep === 3) {
                        verifySecurityAnswer();
                        return;
                    }
                    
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
            }
            
            function updateProgressBar() {
                const width = ((currentStep - 1) / (steps.length - 1)) * 100;
                progressBar.style.width = width + '%';
            }
            
            function validateStep(step) {
                const section = document.getElementById('step' + step);
                const inputs = section.querySelectorAll('input[required]');
                let valid = true;
                
                inputs.forEach(input => {
                    input.classList.remove('invalid', 'valid');
                    
                    if (!input.value.trim()) {
                        input.classList.add('invalid');
                        valid = false;
                        showNotification('Please fill in all required fields', 'error');
                    } else {
                        input.classList.add('valid');
                        
                        // Password validation for step 3
                        if (step === 3) {
                            if (input.id === 'newPassword' && input.value.length < 6) {
                                input.classList.add('invalid');
                                valid = false;
                                showNotification('Password must be at least 6 characters long', 'error');
                            }
                            
                            if (input.id === 'confirmPassword') {
                                const newPassword = document.getElementById('newPassword').value;
                                if (input.value !== newPassword) {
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
            
            // Verify Email (Step 1)
            async function verifyEmail() {
                const emailInput = document.getElementById('email');
                const email = emailInput.value.trim();
                
                if (!email) {
                    emailInput.classList.add('invalid');
                    showNotification('Please enter your email address', 'error');
                    return;
                }
                
                if (!validateEmail(email)) {
                    emailInput.classList.add('invalid');
                    showNotification('Please enter a valid email address', 'error');
                    return;
                }
                
                // Show loading state
                const verifyBtn = document.getElementById('verifyEmailBtn');
                const verifyBtnText = document.getElementById('verifyBtnText');
                const originalText = verifyBtnText.innerHTML;
                
                verifyBtn.disabled = true;
                verifyBtnText.innerHTML = '<span class="spinner"></span> Verifying...';
                
                try {
                    const response = await fetch('verify_email.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `email=${encodeURIComponent(email)}`
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        showNotification('Email verified successfully!', 'success');
                        emailInput.classList.add('valid');
                        
                        // Display security question
                        const questionContainer = document.getElementById('securityQuestionContainer');
                        questionContainer.innerHTML = `
                            <p>Your Security Question:</p>
                            <strong>${result.question}</strong>
                        `;
                        
                        // Store user ID for later use
                        questionContainer.dataset.userId = result.user_id;
                        
                        // Go to next step
                        goToStep(2);
                    } else {
                        showNotification(result.message || 'Email not found in our system', 'error');
                        emailInput.classList.add('invalid');
                    }
                } catch (error) {
                    showNotification('Network error. Please try again.', 'error');
                    console.error('Error:', error);
                } finally {
                    verifyBtn.disabled = false;
                    verifyBtnText.innerHTML = originalText;
                }
            }
            
            // Verify Security Answer (Step 2)
            async function verifySecurityAnswer() {
                const answerInput = document.getElementById('securityAnswer');
                const answer = answerInput.value.trim();
                
                if (!answer) {
                    answerInput.classList.add('invalid');
                    showNotification('Please enter your security answer', 'error');
                    return;
                }
                
                const questionContainer = document.getElementById('securityQuestionContainer');
                const userId = questionContainer.dataset.userId;
                
                if (!userId) {
                    showNotification('Please verify your email first', 'error');
                    return;
                }
                
                // Show loading state
                const verifyBtn = document.getElementById('verifyAnswerBtn');
                const verifyBtnText = document.getElementById('verifyAnswerText');
                const originalText = verifyBtnText.innerHTML;
                
                verifyBtn.disabled = true;
                verifyBtnText.innerHTML = '<span class="spinner"></span> Verifying...';
                
                try {
                    const response = await fetch('verify_answer.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `user_id=${userId}&answer=${encodeURIComponent(answer)}`
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        showNotification('Identity verified successfully!', 'success');
                        answerInput.classList.add('valid');
                        
                        // Store verification token for step 3
                        document.getElementById('step3').dataset.token = result.token;
                        
                        // Go to next step
                        goToStep(3);
                    } else {
                        showNotification(result.message || 'Incorrect security answer', 'error');
                        answerInput.classList.add('invalid');
                    }
                } catch (error) {
                    showNotification('Network error. Please try again.', 'error');
                    console.error('Error:', error);
                } finally {
                    verifyBtn.disabled = false;
                    verifyBtnText.innerHTML = originalText;
                }
            }
            
            // Form submission (Step 3)
            document.getElementById('forgotForm').addEventListener('submit', async function(e) {
                e.preventDefault();
                
                if (!validateStep(3)) {
                    return;
                }
                
                const newPassword = document.getElementById('newPassword').value;
                const confirmPassword = document.getElementById('confirmPassword').value;
                const token = document.getElementById('step3').dataset.token;
                
                if (newPassword !== confirmPassword) {
                    showNotification('Passwords do not match', 'error');
                    return;
                }
                
                // Show loading state
                const resetBtn = document.getElementById('resetPasswordBtn');
                const resetBtnText = document.getElementById('resetBtnText');
                const originalText = resetBtnText.innerHTML;
                
                resetBtn.disabled = true;
                resetBtnText.innerHTML = '<span class="spinner"></span> Resetting...';
                
                try {
                    const response = await fetch('reset_password.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `token=${token}&new_password=${encodeURIComponent(newPassword)}`
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        showNotification('Password reset successful! Redirecting to login...', 'success');
                        
                        // Redirect to login page after 3 seconds
                        setTimeout(() => {
                            window.location.href = 'login.php?success=password_reset';
                        }, 3000);
                    } else {
                        showNotification(result.message || 'Password reset failed', 'error');
                    }
                } catch (error) {
                    showNotification('Network error. Please try again.', 'error');
                    console.error('Error:', error);
                } finally {
                    resetBtn.disabled = false;
                    resetBtnText.innerHTML = originalText;
                }
            });
            
            // Helper functions
            function validateEmail(email) {
                const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return re.test(email);
            }
            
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
            
            // Particle effect
            function createParticles() {
                const particlesContainer = document.getElementById('particles');
                const particleCount = 30;
                
                for (let i = 0; i < particleCount; i++) {
                    const particle = document.createElement('div');
                    particle.className = 'particle';
                    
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
        });


    </script>
</body>
</html>