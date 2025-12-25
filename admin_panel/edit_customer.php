<?php
// [file name]: edit_customer.php

include 'config.php';

// Check if customer ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$customer_id = intval($_GET['id']);

// Fetch customer details
$sql = "SELECT * FROM users WHERE id = ? AND user_type = 'customer'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();
$customer = $result->fetch_assoc();
$stmt->close();

if (!$customer) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Customer - CourierPro</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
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
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .edit-customer-container {
            width: 100%;
            max-width: 900px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(67, 97, 238, 0.15);
            overflow: hidden;
            animation: slideUp 0.5s ease;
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

        /* Header */
        .edit-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .edit-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .edit-header::after {
            content: '';
            position: absolute;
            bottom: -30px;
            right: 20px;
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }

        .header-title {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-title i {
            font-size: 32px;
            color: var(--accent-color);
            background: rgba(255, 255, 255, 0.1);
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .header-title h1 {
            font-size: 28px;
            font-weight: 600;
        }

        .header-title p {
            font-size: 14px;
            opacity: 0.9;
            margin-top: 5px;
        }

        .back-button {
            background: rgba(255, 255, 255, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 12px 25px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: var(--transition);
            text-decoration: none;
            z-index: 1;
        }

        .back-button:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
        }

        /* Customer Info */
        .customer-info-card {
            padding: 25px 30px;
            background: white;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .customer-avatar-large {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 28px;
            font-weight: 700;
        }

        .customer-basic-info h3 {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .customer-basic-info p {
            color: var(--gray-color);
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .customer-stats {
            margin-left: auto;
            display: flex;
            gap: 25px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary-color);
        }

        .stat-label {
            font-size: 13px;
            color: var(--gray-color);
            margin-top: 5px;
        }

        /* Form Container */
        .form-container-edit {
            padding: 30px;
        }

        .form-section {
            margin-bottom: 35px;
            padding-bottom: 25px;
            border-bottom: 1px solid #f0f0f0;
        }

        .form-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .form-section-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 25px;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .form-section-title i {
            font-size: 20px;
            width: 40px;
            height: 40px;
            background: rgba(67, 97, 238, 0.1);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group-full {
            margin-bottom: 20px;
        }

        .form-group-full label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark-color);
            font-size: 14px;
        }

        .form-group-full .form-control {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: var(--transition);
            background: #fafafa;
        }

        .form-group-full .form-control:focus {
            border-color: var(--primary-color);
            background: white;
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1);
            outline: none;
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236c757d' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 16px;
            padding-right: 45px;
        }

        .password-field {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--gray-color);
            cursor: pointer;
            font-size: 18px;
        }

        /* Status Badge */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            margin-left: 20px;
        }

        .status-active {
            background: rgba(74, 222, 128, 0.1);
            color: var(--success-color);
        }

        .status-inactive {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-color);
        }

        /* Form Actions */
        .form-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 40px;
            padding-top: 25px;
            border-top: 1px solid #eee;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 16px 30px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            min-width: 140px;
        }

        .btn-primary {
            background: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background: var(--secondary-color);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(67, 97, 238, 0.2);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        .btn-danger {
            background: var(--danger-color);
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
            transform: translateY(-2px);
        }

        /* Success/Error Messages */
        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .alert-success {
            background: rgba(74, 222, 128, 0.1);
            border-left: 4px solid var(--success-color);
            color: var(--success-color);
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            border-left: 4px solid var(--danger-color);
            color: var(--danger-color);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .edit-customer-container {
                border-radius: 15px;
            }

            .edit-header {
                padding: 20px;
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }

            .header-title {
                flex-direction: column;
                text-align: center;
            }

            .customer-info-card {
                flex-direction: column;
                text-align: center;
                padding: 20px;
            }

            .customer-stats {
                margin-left: 0;
                margin-top: 20px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .customer-stats {
                flex-direction: column;
                gap: 15px;
            }

            .form-container-edit {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="edit-customer-container">
        <!-- Header -->
        <div class="edit-header">
            <div class="header-title">
                <i class="fas fa-user-edit"></i>
                <div>
                    <h1>Edit Customer</h1>
                    <p>Update customer information and settings</p>
                </div>
            </div>
            <a href="index.php" class="back-button">
                <i class="fas fa-arrow-left"></i>
                Back to Dashboard
            </a>
        </div>

        <!-- Customer Info Card -->
        <div class="customer-info-card">
            <div class="customer-avatar-large">
                <?php echo strtoupper(substr($customer['full_name'], 0, 2)); ?>
            </div>
            <div class="customer-basic-info">
                <h3><?php echo htmlspecialchars($customer['full_name']); ?></h3>
                <p>
                    <i class="fas fa-id-badge"></i>
                    ID: <?php echo $customer['id']; ?>
                    <span class="status-badge <?php echo $customer['status'] == 'active' ? 'status-active' : 'status-inactive'; ?>">
                        <i class="fas fa-circle" style="font-size: 8px;"></i>
                        <?php echo ucfirst($customer['status']); ?>
                    </span>
                </p>
                <p><i class="fas fa-calendar"></i> Joined: <?php echo date('F d, Y', strtotime($customer['created_at'])); ?></p>
            </div>
            <div class="customer-stats">
                <div class="stat-item">
                    <?php
                    // Get customer's shipment stats
                    $sql_stats = "SELECT 
                        COUNT(*) as total_shipments,
                        SUM(CASE WHEN current_status = 'delivered' THEN 1 ELSE 0 END) as delivered_shipments
                        FROM couriers WHERE customer_id = ?";
                    $stmt_stats = $conn->prepare($sql_stats);
                    $stmt_stats->bind_param("i", $customer_id);
                    $stmt_stats->execute();
                    $result_stats = $stmt_stats->get_result();
                    $stats = $result_stats->fetch_assoc();
                    $stmt_stats->close();
                    ?>
                    <div class="stat-value"><?php echo $stats['total_shipments'] ?? 0; ?></div>
                    <div class="stat-label">Total Shipments</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value"><?php echo $stats['delivered_shipments'] ?? 0; ?></div>
                    <div class="stat-label">Delivered</div>
                </div>
            </div>
        </div>

        <!-- Success/Error Messages -->
        <?php if(isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
            </div>
        <?php endif; ?>

        <?php if(isset($_SESSION['error_message'])): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
            </div>
        <?php endif; ?>

        <!-- Edit Form -->
        <div class="form-container-edit">
            <form id="editCustomerForm" action="update_customer.php" method="POST">
                <input type="hidden" name="customer_id" value="<?php echo $customer['id']; ?>">

                <!-- Personal Information Section -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-user-circle"></i>
                        Personal Information
                    </div>

                    <div class="form-row">
                        <div class="form-group-full">
                            <label for="full_name">Full Name *</label>
                            <input type="text" id="full_name" name="full_name" class="form-control" 
                                   value="<?php echo htmlspecialchars($customer['full_name']); ?>" required>
                        </div>

                        <div class="form-group-full">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" class="form-control" 
                                   value="<?php echo htmlspecialchars($customer['email']); ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group-full">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" class="form-control" 
                                   value="<?php echo htmlspecialchars($customer['phone']); ?>" required>
                        </div>

                        <div class="form-group-full">
                            <label for="username">Username *</label>
                            <input type="text" id="username" name="username" class="form-control" 
                                   value="<?php echo htmlspecialchars($customer['username']); ?>" required>
                        </div>
                    </div>
                </div>

                <!-- Location Information -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-map-marker-alt"></i>
                        Location Information
                    </div>

                    <div class="form-row">
                        <div class="form-group-full">
                            <label for="city">City</label>
                            <input type="text" id="city" name="city" class="form-control" 
                                   value="<?php echo htmlspecialchars($customer['city'] ?? ''); ?>">
                        </div>

                        <div class="form-group-full">
                            <label for="address">Address</label>
                            <textarea id="address" name="address" class="form-control" rows="3"><?php echo htmlspecialchars($customer['address'] ?? ''); ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Account Settings -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-user-shield"></i>
                        Account Settings
                    </div>

                    <div class="form-row">
                        <div class="form-group-full password-field">
                            <label for="password">Password (Leave empty to keep current)</label>
                            <input type="password" id="password" name="password" class="form-control" 
                                   placeholder="Enter new password">
                            <button type="button" class="toggle-password" onclick="togglePassword()">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>

                        <div class="form-group-full">
                            <label for="status">Account Status *</label>
                            <select id="status" name="status" class="form-control" required>
                                <option value="active" <?php echo $customer['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo $customer['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="confirmCancel()">
                        <i class="fas fa-times"></i>
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Update Customer
                    </button>
                </div>
            </form>
            <?php
// [file name]: edit_customer.php

include 'config.php';

// Check if customer ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$customer_id = intval($_GET['id']);

// Form submit handle karo
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize input
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $username = trim($_POST['username']);
    $city = trim($_POST['city'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $status = $_POST['status'];
    $password = !empty($_POST['password']) ? trim($_POST['password']) : '';
    
    // Validation
    $errors = [];
    
    if (empty($full_name)) $errors[] = "Full name is required";
    if (empty($email)) $errors[] = "Email is required";
    if (empty($phone)) $errors[] = "Phone is required";
    if (empty($username)) $errors[] = "Username is required";
    
    // Email format check
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    // Check if email/username exists for other users
    $check_sql = "SELECT id FROM users WHERE (email = ? OR username = ?) AND id != ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ssi", $email, $username, $customer_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        $errors[] = "Email or username already exists";
    }
    $check_stmt->close();
    
    if (empty($errors)) {
        // Update query prepare karo
        if (!empty($password)) {
            // Password update ke saath
            $hashed_password = md5($password); // Ya password_hash() use karo
            $sql = "UPDATE users SET 
                    full_name = ?,
                    email = ?,
                    phone = ?,
                    username = ?,
                    city = ?,
                    address = ?,
                    status = ?,
                    password = ?
                    WHERE id = ? AND user_type = 'customer'";
            
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssssssi", $full_name, $email, $phone, $username, $city, $address, $status, $hashed_password, $customer_id);
        } else {
            // Bina password update ke
            $sql = "UPDATE users SET 
                    full_name = ?,
                    email = ?,
                    phone = ?,
                    username = ?,
                    city = ?,
                    address = ?,
                    status = ?
                    WHERE id = ? AND user_type = 'customer'";
            
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssssi", $full_name, $email, $phone, $username, $city, $address, $status, $customer_id);
        }
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = 'Customer updated successfully!';
            
            // Redirect to same page with success message
            header("Location: edit_customer.php?id=$customer_id&success=1");
            exit();
        } else {
            $_SESSION['error_message'] = 'Error updating customer: ' . $conn->error;
        }
        $stmt->close();
    } else {
        $_SESSION['error_message'] = implode('<br>', $errors);
    }
}

// Fetch customer details (update ke baad refresh ke liye)
$sql = "SELECT * FROM users WHERE id = ? AND user_type = 'customer'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();
$customer = $result->fetch_assoc();
$stmt->close();

if (!$customer) {
    header('Location: index.php');
    exit();
}
?>
        </div>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.querySelector('.toggle-password i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleButton.classList.remove('fa-eye');
                toggleButton.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleButton.classList.remove('fa-eye-slash');
                toggleButton.classList.add('fa-eye');
            }
        }

        // Confirm cancel
        function confirmCancel() {
            if (confirm('Are you sure you want to cancel? Any unsaved changes will be lost.')) {
                window.location.href = 'index.php';
            }
        }

        // Form submission
        document.getElementById('editCustomerForm').addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            // Show loading state
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
            submitBtn.disabled = true;
            
            // Allow form to submit normally
        });

        // Add some validation
        document.addEventListener('DOMContentLoaded', function() {
            const emailInput = document.getElementById('email');
            const phoneInput = document.getElementById('phone');
            
            // Basic email validation
            emailInput.addEventListener('blur', function() {
                const email = this.value;
                const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                
                if (email && !emailPattern.test(email)) {
                    alert('Please enter a valid email address');
                    this.focus();
                }
            });
            
            // Basic phone validation
            phoneInput.addEventListener('blur', function() {
                const phone = this.value;
                const phonePattern = /^[0-9+\-\s()]+$/;
                
                if (phone && !phonePattern.test(phone)) {
                    alert('Please enter a valid phone number');
                    this.focus();
                }
            });
        });
    </script>
</body>
</html>