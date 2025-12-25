<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "courier_db";

// Connection create karo
$conn = new mysqli($servername, $username, $password, $database);

// Connection check karo
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Agar user login nahi hai toh login page par redirect karo
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type'])) {
    header("Location: ../login.php");
    exit();
}

// Agar user customer nahi hai toh access deny karo (sirf customers allowed hain)
if ($_SESSION['user_type'] != 'customer') {
    header("Location: ../login.php");
    exit();
}

// Current user ka data fetch karo
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = '$user_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $user_name = $user['full_name'];
    $user_email = $user['email'];
    $user_phone = $user['phone'];
    $user_address = $user['address'];
} else {
    // Agar user database mein nahi mila toh logout karo
    session_destroy();
    header("Location: ../login.php");
    exit();
}

// ================ ADD SHIPMENT FORM SUBMISSION HANDLE KARO ================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_shipment'])) {
    // Form data collect karo
    $sender_name = $conn->real_escape_string($_POST['sender_name']);
    $sender_phone = $conn->real_escape_string($_POST['sender_phone']);
    $sender_address = $conn->real_escape_string($_POST['sender_address']);
    $sender_city = $conn->real_escape_string($_POST['sender_city']);
    $receiver_name = $conn->real_escape_string($_POST['receiver_name']);
    $receiver_phone = $conn->real_escape_string($_POST['receiver_phone']);
    $receiver_address = $conn->real_escape_string($_POST['receiver_address']);
    $receiver_city = $conn->real_escape_string($_POST['receiver_city']);
    $package_type = $conn->real_escape_string($_POST['package_type']);
    $weight = $conn->real_escape_string($_POST['weight']);
    $contents = $conn->real_escape_string($_POST['contents'] ?? '');
    $description = $conn->real_escape_string($_POST['description'] ?? '');
    $from_branch_id = $conn->real_escape_string($_POST['from_branch_id']);
    $to_branch_id = $conn->real_escape_string($_POST['to_branch_id']);
    $charges = $conn->real_escape_string($_POST['charges']);
    $declared_value = $conn->real_escape_string($_POST['declared_value'] ?? 0);
    $payment_status = $conn->real_escape_string($_POST['payment_status']);
    $payment_method = $conn->real_escape_string($_POST['payment_method'] ?? 'cash');
    
    // Auto-generate tracking number
    $tracking_number = 'CR' . date('Ymd') . rand(1000, 9999);
    
    // SQL query - apne couriers table ke columns ke hisaab se adjust karo
    $sql = "INSERT INTO couriers (
        tracking_number, 
        sender_name, 
        sender_phone, 
        sender_address, 
        sender_city,
        receiver_name, 
        receiver_phone, 
        receiver_address, 
        receiver_city,
        package_type, 
        weight, 
        contents, 
        description,
        from_branch_id, 
        to_branch_id, 
        current_status,
        charges, 
        declared_value, 
        payment_status, 
        payment_method,
        customer_id, 
        created_by,
        created_at
    ) VALUES (
        '$tracking_number',
        '$sender_name',
        '$sender_phone',
        '$sender_address',
        '$sender_city',
        '$receiver_name',
        '$receiver_phone',
        '$receiver_address',
        '$receiver_city',
        '$package_type',
        '$weight',
        '$contents',
        '$description',
        '$from_branch_id',
        '$to_branch_id',
        'pending',
        '$charges',
        '$declared_value',
        '$payment_status',
        '$payment_method',
        '$user_id',
        '$user_id',
        NOW()
    )";
    
    if ($conn->query($sql) === TRUE) {
        // Success message
        $_SESSION['success_message'] = "Shipment created successfully! Tracking ID: $tracking_number";
        $_SESSION['tracking_number'] = $tracking_number;
        
        // Page reload karo taake stats update ho jaye
        header("Location: dashboard.php");
        exit();
    } else {
        $_SESSION['error_message'] = "Error creating shipment: " . $conn->error;
        header("Location: dashboard.php");
        exit();
    }
}

// User ke shipments count
$total_shipments_sql = "SELECT COUNT(*) as total FROM couriers WHERE customer_id = '$user_id' OR sender_phone = '$user_phone'";
$total_result = $conn->query($total_shipments_sql);
$total_shipments = $total_result->fetch_assoc()['total'];

$delivered_sql = "SELECT COUNT(*) as delivered FROM couriers WHERE (customer_id = '$user_id' OR sender_phone = '$user_phone') AND current_status = 'delivered'";
$delivered_result = $conn->query($delivered_sql);
$delivered_count = $delivered_result->fetch_assoc()['delivered'];

$in_transit_sql = "SELECT COUNT(*) as in_transit FROM couriers WHERE (customer_id = '$user_id' OR sender_phone = '$user_phone') AND current_status = 'in_transit'";
$in_transit_result = $conn->query($in_transit_sql);
$in_transit_count = $in_transit_result->fetch_assoc()['in_transit'];

$pending_sql = "SELECT COUNT(*) as pending FROM couriers WHERE (customer_id = '$user_id' OR sender_phone = '$user_phone') AND current_status = 'pending'";
$pending_result = $conn->query($pending_sql);
$pending_count = $pending_result->fetch_assoc()['pending'];

// Sab branches fetch karo
$branches_sql = "SELECT * FROM branches WHERE status = 'active' ORDER BY city, branch_name";
$branches_result = $conn->query($branches_sql);




// Agar form submit hua hai
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_shipment'])) {
    $customer_id = $_POST['customer_id'];
    $sender_name = $_POST['sender_name'];
    $sender_phone = $_POST['sender_phone'];
    $sender_address = $_POST['sender_address'];
    $sender_city = $_POST['sender_city'];
    $receiver_name = $_POST['receiver_name'];
    $receiver_phone = $_POST['receiver_phone'];
    $receiver_address = $_POST['receiver_address'];
    $receiver_city = $_POST['receiver_city'];
    $package_type = $_POST['package_type'];
    $weight = $_POST['weight'];
    $contents = $_POST['contents'] ?? '';
    $description = $_POST['description'] ?? '';
    $from_branch_id = $_POST['from_branch_id'];
    $to_branch_id = $_POST['to_branch_id'];
    $current_status = $_POST['current_status'] ?? 'pending';
    $charges = $_POST['charges'];
    $declared_value = $_POST['declared_value'] ?? 0;
    $payment_status = $_POST['payment_status'];
    $payment_method = $_POST['payment_method'] ?? 'cash';
    
    // Auto-generate tracking number
    $tracking_number = 'CR' . date('Ymd') . rand(1000, 9999);
    
    // SQL query to insert data
    $sql = "INSERT INTO couriers (
        tracking_number, 
        sender_name, 
        sender_phone, 
        sender_address, 
        sender_city,
        receiver_name, 
        receiver_phone, 
        receiver_address, 
        receiver_city,
        package_type, 
        weight, 
        contents, 
        description,
        from_branch_id, 
        to_branch_id, 
        current_status,
        charges, 
        declared_value, 
        payment_status, 
        payment_method,
        customer_id, 
        created_by
    ) VALUES (
        '$tracking_number',
        '$sender_name',
        '$sender_phone',
        '$sender_address',
        '$sender_city',
        '$receiver_name',
        '$receiver_phone',
        '$receiver_address',
        '$receiver_city',
        '$package_type',
        '$weight',
        '$contents',
        '$description',
        '$from_branch_id',
        '$to_branch_id',
        '$current_status',
        '$charges',
        '$declared_value',
        '$payment_status',
        '$payment_method',
        '$customer_id',
        '$user_id'
    )";
    
    if ($conn->query($sql) === TRUE) {
        // Success message ke liye session variable set karo
        $_SESSION['success_message'] = "Shipment created successfully! Tracking ID: $tracking_number";
        $_SESSION['tracking_number'] = $tracking_number;
        
        // Page reload karo taake stats update ho jaye
        header("Location: dashboard.php");
        exit();
    } else {
        $_SESSION['error_message'] = "Error creating shipment: " . $conn->error;
        header("Location: dashboard.php");
        exit();
    }
}


// ================ PROFILE UPDATE HANDLER ================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    
    // Sanitize input data
    $full_name = $conn->real_escape_string(trim($_POST['full_name']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $phone = $conn->real_escape_string(trim($_POST['phone']));
    $address = $conn->real_escape_string(trim($_POST['address'] ?? ''));
    $security_question = $conn->real_escape_string(trim($_POST['security_question'] ?? ''));
    $security_answer = $conn->real_escape_string(trim($_POST['security_answer'] ?? ''));
    
    // Variables for password update
    $password_update = '';
    
    // Validation array
    $errors = [];
    
    // Basic validation
    if (empty($full_name)) {
        $errors[] = "Full name is required";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required";
    }
    
    if (empty($phone) || !preg_match('/^[0-9]{10,15}$/', $phone)) {
        $errors[] = "Valid phone number (10-15 digits) is required";
    }
    
    // Check if email already exists (for other users)
    $email_check_sql = "SELECT id FROM users WHERE email = '$email' AND id != '$user_id'";
    $email_check_result = $conn->query($email_check_sql);
    if ($email_check_result->num_rows > 0) {
        $errors[] = "This email is already registered with another account";
    }
    
    // Password update logic - agar new password diya hai
    if (!empty($_POST['new_password'])) {
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        // Current password check karein
        if (empty($current_password)) {
            $errors[] = "Current password is required to change password";
        } else {
            // Get current password from database
            $current_pass_sql = "SELECT password FROM users WHERE id = '$user_id'";
            $current_pass_result = $conn->query($current_pass_sql);
            
            if ($current_pass_result->num_rows > 0) {
                $current_user = $current_pass_result->fetch_assoc();
                
                // MD5 mein check karein kyun ke tumhara system MD5 use kar raha hai
                if (md5($current_password) != $current_user['password']) {
                    $errors[] = "Current password is incorrect";
                } elseif ($new_password != $confirm_password) {
                    $errors[] = "New password and confirm password do not match";
                } elseif (strlen($new_password) < 6) {
                    $errors[] = "New password must be at least 6 characters long";
                } else {
                    // Password valid hai, update karein
                    $hashed_password = md5($new_password);
                    $password_update = ", password = '$hashed_password'";
                }
            }
        }
    }
    
    // Security question validation
    if (empty($security_question)) {
        $errors[] = "Security question is required";
    }
    
    if (empty($security_answer)) {
        $errors[] = "Security answer is required";
    }
    
    // If no errors, update database
    if (empty($errors)) {
        // Build SQL query
        $update_sql = "UPDATE users SET 
                      full_name = '$full_name',
                      email = '$email',
                      phone = '$phone',
                      address = '$address',
                      security_question = '$security_question',
                      security_answer = '$security_answer'
                      $password_update
                      WHERE id = '$user_id'";
        
        if ($conn->query($update_sql) === TRUE) {
            // Success - session update karein
            $_SESSION['name'] = $full_name;
            $_SESSION['email'] = $email;
            $_SESSION['username'] = $email;
            
            // Refresh user data
            $sql = "SELECT * FROM users WHERE id = '$user_id'";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                $user_name = $user['full_name'];
                $user_email = $user['email'];
                $user_phone = $user['phone'];
                $user_address = $user['address'];
                $user_security_question = $user['security_question'] ?? '';
                $user_security_answer = $user['security_answer'] ?? '';
            }
            
            // Success message set karein
            $_SESSION['success_message'] = "Profile updated successfully!";
            
            // Activity log mein entry add karein
            $activity_sql = "INSERT INTO activity_log (user_id, activity_type, description) 
                            VALUES ('$user_id', 'update', 'Updated profile information')";
            $conn->query($activity_sql);
            
            // Redirect to profile section with success message
            header("Location: dashboard.php#profile");
            exit();
            
        } else {
            // Database error
            $_SESSION['error_message'] = "Database error: " . $conn->error;
        }
        
    } else {
        // Validation errors
        $_SESSION['error_message'] = implode("<br>", $errors);
    }
    
    // Redirect to profile section with error message
    header("Location: dashboard.php#profile");
    exit();
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courier Management System - User Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
       /* ================ COMPLETE ENHANCED CSS FOR USER DASHBOARD ================ */

/* CSS Variables */
:root {
    /* Primary Colors */
    --primary-color: #4361ee;
    --secondary-color: #3a0ca3;
    --accent-color: #7209b7;
    --success-color: #4cc9f0;
    --danger-color: #f72585;
    --warning-color: #ff9e00;
    --info-color: #4895ef;
    --dark-color: #1a1a2e;
    --light-color: #f8f9fa;
    
    /* Gradients */
    --gradient-primary: linear-gradient(135deg, #4361ee, #3a0ca3);
    --gradient-success: linear-gradient(135deg, #4cc9f0, #4895ef);
    --gradient-warning: linear-gradient(135deg, #ff9e00, #ff5400);
    --gradient-danger: linear-gradient(135deg, #f72585, #b5179e);
    --gradient-info: linear-gradient(135deg, #7209b7, #3a0ca3);
    
    /* Layout */
    --sidebar-width: 280px;
    --header-height: 70px;
    
    /* Transitions */
    --transition-slow: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    --transition-normal: all 0.3s ease;
    --transition-fast: all 0.2s ease;
    
    /* Shadows */
    --shadow-light: 0 4px 12px rgba(0, 0, 0, 0.08);
    --shadow-medium: 0 8px 25px rgba(0, 0, 0, 0.12);
    --shadow-heavy: 0 15px 40px rgba(0, 0, 0, 0.15);
    --shadow-float: 0 20px 50px rgba(0, 0, 0, 0.2);
    
    /* Light Theme */
    --bg-color: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --card-bg: rgba(255, 255, 255, 0.98);
    --sidebar-bg: rgba(26, 26, 46, 0.98);
    --header-bg: rgba(255, 255, 255, 0.98);
    --text-color: #2d3748;
    --text-light: #718096;
    --text-inverse: white;
    --border-color: rgba(226, 232, 240, 0.8);
    --table-bg: white;
    --table-text: #4a5568;
    --input-bg: rgba(255, 255, 255, 0.95);
    --input-text: var(--dark-color);
    --header-text: var(--dark-color);
    --overlay-bg: rgba(0, 0, 0, 0.5);
}

/* Dark Theme Variables */
.theme-dark {
    --bg-color: linear-gradient(135deg, #1a1a2e, #16213e);
    --card-bg: rgba(26, 26, 46, 0.95);
    --sidebar-bg: rgba(26, 26, 46, 0.98);
    --header-bg: rgba(26, 26, 46, 0.98);
    --text-color: #f7fafc;
    --text-light: #a0aec0;
    --text-inverse: #1a1a2e;
    --border-color: rgba(255, 255, 255, 0.12);
    --table-bg: rgba(26, 26, 46, 0.9);
    --table-text: #e2e8f0;
    --input-bg: rgba(255, 255, 255, 0.12);
    --input-text: #f7fafc;
    --header-text: #f7fafc;
    --overlay-bg: rgba(0, 0, 0, 0.7);
}

/* Base Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Base Typography */
body {
    font-family: 'Poppins', 'Segoe UI', system-ui, -apple-system, sans-serif;
    background: var(--bg-color);
    color: var(--text-color);
    min-height: 100vh;
    line-height: 1.6;
    overflow-x: hidden;
    transition: var(--transition-normal);
}

/* Layout Structure */
.dashboard-container {
    display: flex;
    min-height: 100vh;
    position: relative;
}

/* ================ SIDEBAR STYLES ================ */
.sidebar {
    width: var(--sidebar-width);
    height: 100vh;
    background: var(--sidebar-bg);
    backdrop-filter: blur(20px);
    position: fixed;
    left: 0;
    top: 0;
    z-index: 1000;
    padding: 25px 0;
    transition: var(--transition-slow);
    transform: translateX(0);
    box-shadow: var(--shadow-heavy);
    overflow-y: auto;
}

.sidebar.collapsed {
    transform: translateX(-100%);
}

/* Sidebar Header */
.sidebar-header {
    padding: 0 25px 30px;
    text-align: center;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    margin-bottom: 25px;
}

.sidebar-logo {
    width: 70px;
    height: 70px;
    background: var(--gradient-primary);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    color: white;
    font-size: 28px;
    transition: var(--transition-normal);
}

.sidebar-logo:hover {
    transform: rotate(360deg) scale(1.1);
}

.sidebar-header h2 {
    color: white;
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 5px;
    letter-spacing: 0.5px;
}

.sidebar-header p {
    color: rgba(255, 255, 255, 0.7);
    font-size: 13px;
    font-weight: 300;
}

/* Sidebar Menu */
.sidebar-menu {
    list-style: none;
    padding: 0 15px;
}

.sidebar-item {
    margin-bottom: 8px;
    position: relative;
}

.sidebar-link {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 16px 20px;
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    border-radius: 15px;
    transition: var(--transition-normal);
    position: relative;
    overflow: hidden;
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
    box-shadow: 0 5px 15px rgba(67, 97, 238, 0.4);
}

.sidebar-link.active::before {
    left: 0;
}

.sidebar-icon {
    width: 22px;
    text-align: center;
    font-size: 18px;
    flex-shrink: 0;
}

.sidebar-text {
    flex: 1;
    font-size: 15px;
    font-weight: 500;
}

.sidebar-badge {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.5px;
}

.sidebar-badge.animate-pulse {
    animation: pulse 2s infinite;
}

/* ================ MAIN CONTENT ================ */
.main-content {
    flex: 1;
    margin-left: var(--sidebar-width);
    padding: 25px;
    min-height: 100vh;
    transition: var(--transition-normal);
}

/* Top Header */
.top-header {
    background: var(--header-bg);
    backdrop-filter: blur(15px);
    border-radius: 20px;
    padding: 20px 30px;
    margin-bottom: 30px;
    box-shadow: var(--shadow-light);
    display: flex;
    justify-content: space-between;
    align-items: center;
    animation: slideDown 0.5s ease-out;
    border: 1px solid var(--border-color);
}

.header-left {
    display: flex;
    align-items: center;
    gap: 20px;
}

.menu-toggle {
    width: 48px;
    height: 48px;
    background: var(--gradient-primary);
    border: none;
    border-radius: 14px;
    color: white;
    font-size: 20px;
    cursor: pointer;
    transition: var(--transition-normal);
    display: flex;
    align-items: center;
    justify-content: center;
}

.menu-toggle:hover {
    transform: rotate(90deg) scale(1.1);
    box-shadow: 0 8px 20px rgba(67, 97, 238, 0.4);
}

.header-title {
    font-size: 26px;
    font-weight: 700;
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

.theme-toggle {
    width: 48px;
    height: 48px;
    background: rgba(67, 97, 238, 0.12);
    border: none;
    border-radius: 14px;
    color: var(--primary-color);
    font-size: 22px;
    cursor: pointer;
    transition: var(--transition-normal);
    display: flex;
    align-items: center;
    justify-content: center;
}

.theme-toggle:hover {
    background: var(--primary-color);
    color: white;
    transform: rotate(30deg);
    box-shadow: 0 8px 20px rgba(67, 97, 238, 0.3);
}

/* User Info */
.user-info {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 12px 18px;
    background: rgba(67, 97, 238, 0.08);
    border-radius: 16px;
    transition: var(--transition-normal);
    cursor: pointer;
    border: 1px solid transparent;
}

.user-info:hover {
    background: rgba(67, 97, 238, 0.15);
    border-color: rgba(67, 97, 238, 0.3);
    transform: translateY(-2px);
}

.user-avatar {
    width: 52px;
    height: 52px;
    background: var(--gradient-primary);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 22px;
    font-weight: 700;
    transition: var(--transition-normal);
}

.user-info:hover .user-avatar {
    transform: scale(1.1) rotate(5deg);
}

.user-details h4 {
    font-size: 16px;
    font-weight: 600;
    color: var(--header-text);
    margin-bottom: 4px;
}

.user-details p {
    font-size: 13px;
    color: var(--text-light);
    opacity: 0.9;
}

/* ================ CONTENT SECTIONS ================ */
.content-section {
    display: none;
    opacity: 0;
    transform: translateY(20px);
    animation: slideUpFadeIn 0.6s ease-out forwards;
}

.content-section.active {
    display: block;
}

.section-title {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 30px;
    color: var(--text-color);
    position: relative;
    padding-bottom: 15px;
}

.section-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 70px;
    height: 5px;
    background: var(--gradient-primary);
    border-radius: 3px;
}

/* ================ DASHBOARD SECTION ================ */
.stats-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    margin-bottom: 40px;
}

.stat-card {
    background: var(--card-bg);
    backdrop-filter: blur(15px);
    border-radius: 22px;
    padding: 30px;
    box-shadow: var(--shadow-light);
    transition: var(--transition-normal);
    position: relative;
    overflow: hidden;
    border: 1px solid var(--border-color);
    animation: fadeInUp 0.5s ease-out backwards;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 6px;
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
    position: relative;
    z-index: 1;
}

.stat-value {
    font-size: 46px;
    font-weight: 800;
    margin-bottom: 8px;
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

.stat-card.warning .stat-value {
    background: var(--gradient-warning);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.stat-card.danger .stat-value {
    background: var(--gradient-danger);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.stat-label {
    font-size: 14px;
    color: var(--text-light);
    text-transform: uppercase;
    letter-spacing: 1.5px;
    font-weight: 600;
    margin-bottom: 15px;
}

.stat-icon {
    width: 80px;
    height: 80px;
    border-radius: 22px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    color: white;
    position: absolute;
    top: 25px;
    right: 25px;
    opacity: 0.9;
    transition: var(--transition-normal);
}

.stat-card:hover .stat-icon {
    transform: scale(1.1);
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

/* ================ CARDS ================ */
.card {
    background: var(--card-bg);
    backdrop-filter: blur(15px);
    border-radius: 22px;
    padding: 35px;
    box-shadow: var(--shadow-light);
    margin-bottom: 35px;
    transition: var(--transition-normal);
    border: 1px solid var(--border-color);
    animation: fadeIn 0.5s ease-out;
}

.card:hover {
    box-shadow: var(--shadow-medium);
    transform: translateY(-5px);
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 2px solid rgba(0, 0, 0, 0.06);
}

.theme-dark .card-header {
    border-bottom: 2px solid rgba(255, 255, 255, 0.06);
}

.card-title {
    font-size: 22px;
    font-weight: 700;
    color: var(--text-color);
    display: flex;
    align-items: center;
    gap: 12px;
}

.card-title i {
    color: var(--primary-color);
}

.header-actions {
    display: flex;
    gap: 12px;
}

/* ================ TABLES ================ */
.table-container {
    overflow-x: auto;
    border-radius: 18px;
    box-shadow: var(--shadow-light);
    background: var(--card-bg);
}

.table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    background: var(--table-bg);
    color: var(--table-text);
    border-radius: 18px;
    overflow: hidden;
}

.table thead {
    background: var(--gradient-primary);
}

.table th {
    padding: 20px 25px;
    text-align: left;
    font-weight: 700;
    color: white;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    border-bottom: 2px solid rgba(255, 255, 255, 0.1);
}

.table tbody tr {
    transition: var(--transition-fast);
    border-bottom: 1px solid rgba(0, 0, 0, 0.08);
}

.theme-dark .table tbody tr {
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}

.table tbody tr:last-child {
    border-bottom: none;
}

.table tbody tr:hover {
    background: rgba(67, 97, 238, 0.08);
    transform: translateX(5px);
}

.table td {
    padding: 20px 25px;
    font-size: 15px;
    color: var(--table-text);
    font-weight: 500;
}

.text-center {
    text-align: center;
}

/* ================ STATUS BADGES ================ */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border-radius: 50px;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    transition: var(--transition-normal);
}

.status-badge i {
    font-size: 11px;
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

.status-badge-large {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 18px 30px;
    border-radius: 50px;
    font-size: 18px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin: 20px 0;
    box-shadow: var(--shadow-light);
}

.status-badge-large i {
    font-size: 22px;
}

/* ================ ACTION BUTTONS ================ */
.action-buttons {
    display: flex;
    gap: 10px;
}

.action-btn {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: none;
    cursor: pointer;
    transition: var(--transition-normal);
    font-size: 16px;
    background: transparent;
}

.action-btn.view {
    background: linear-gradient(135deg, rgba(33, 150, 243, 0.15), rgba(33, 150, 243, 0.08));
    color: #2196f3;
}

.action-btn.print {
    background: linear-gradient(135deg, rgba(76, 175, 80, 0.15), rgba(76, 175, 80, 0.08));
    color: #4caf50;
}

.action-btn:hover {
    transform: scale(1.15);
    box-shadow: var(--shadow-light);
}

/* ================ FORM STYLES ================ */
.form-group {
    margin-bottom: 28px;
}

.form-label {
    display: block;
    margin-bottom: 10px;
    color: var(--text-color);
    font-weight: 600;
    font-size: 15px;
    text-transform: uppercase;
    letter-spacing: 0.8px;
}

.form-control {
    width: 100%;
    padding: 18px 22px;
    border: 2px solid #e2e8f0;
    border-radius: 14px;
    font-size: 16px;
    transition: var(--transition-normal);
    background: var(--input-bg);
    color: var(--input-text);
    font-family: inherit;
}

.theme-dark .form-control {
    border: 2px solid rgba(255, 255, 255, 0.15);
}

.form-control:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.2);
    transform: translateY(-2px);
}

.form-control::placeholder {
    color: var(--text-light);
    opacity: 0.7;
}

textarea.form-control {
    min-height: 120px;
    resize: vertical;
}

select.form-control {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%234361ee' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 20px center;
    background-size: 20px;
    padding-right: 50px;
}

.form-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 28px;
    margin-bottom: 30px;
}

/* ================ BUTTONS ================ */
.btn {
    padding: 16px 32px;
    border: none;
    border-radius: 14px;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    transition: var(--transition-normal);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    position: relative;
    overflow: hidden;
    font-family: inherit;
    letter-spacing: 0.5px;
}

.btn::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: var(--transition-slow);
}

.btn:hover::after {
    left: 100%;
}

.btn-primary {
    background: var(--gradient-primary);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 25px rgba(67, 97, 238, 0.4);
}

.btn-danger {
    background: var(--gradient-danger);
    color: white;
}

.btn-danger:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 25px rgba(247, 37, 133, 0.4);
}

.btn-success {
    background: var(--gradient-success);
    color: white;
}

.btn-warning {
    background: var(--gradient-warning);
    color: white;
}

.btn-sm {
    padding: 12px 24px;
    font-size: 14px;
    border-radius: 12px;
}

.btn-lg {
    padding: 20px 40px;
    font-size: 18px;
    border-radius: 16px;
}

.btn-block {
    width: 100%;
}

/* ================ SEARCH BAR ================ */
.search-bar {
    position: relative;
    width: 320px;
}

.search-input {
    width: 100%;
    padding: 16px 50px 16px 22px;
    border: 2px solid #e2e8f0;
    border-radius: 14px;
    font-size: 15px;
    transition: var(--transition-normal);
    background: var(--input-bg);
    color: var(--input-text);
}

.theme-dark .search-input {
    border: 2px solid rgba(255, 255, 255, 0.15);
}

.search-input:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.2);
}

.search-icon {
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-light);
    font-size: 18px;
}

/* ================ TRACKING PAGE ENHANCEMENTS ================ */
.tracking-input-card {
    background: var(--card-bg);
    border-radius: 22px;
    padding: 45px;
    text-align: center;
    box-shadow: var(--shadow-medium);
    border: 2px dashed var(--primary-color);
    max-width: 650px;
    margin: 0 auto;
    transition: var(--transition-normal);
    position: relative;
    overflow: hidden;
}

.tracking-input-card::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(67, 97, 238, 0.1) 0%, transparent 70%);
    z-index: -1;
}

.tracking-input-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-heavy);
    border-color: var(--accent-color);
}

.tracking-icon {
    width: 90px;
    height: 90px;
    background: var(--gradient-primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 30px;
    color: white;
    font-size: 36px;
    animation: pulseGlow 2s infinite;
    box-shadow: 0 10px 30px rgba(67, 97, 238, 0.4);
}

@keyframes pulseGlow {
    0%, 100% {
        box-shadow: 0 10px 30px rgba(67, 97, 238, 0.4);
        transform: scale(1);
    }
    50% {
        box-shadow: 0 15px 40px rgba(67, 97, 238, 0.6);
        transform: scale(1.05);
    }
}

.tracking-form {
    margin: 35px 0;
}

.input-with-icon {
    position: relative;
}

.input-with-icon i {
    position: absolute;
    left: 22px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--primary-color);
    font-size: 20px;
    z-index: 1;
}

.tracking-input {
    padding-left: 55px !important;
    font-size: 18px;
    height: 65px;
    border-radius: 16px;
    border: 2px solid #e2e8f0;
    font-weight: 500;
}

.tracking-input:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.25);
}

.tracking-btn {
    height: 65px;
    font-size: 18px;
    font-weight: 700;
    border-radius: 16px;
    margin-top: 25px;
    letter-spacing: 1px;
    background: var(--gradient-primary);
    color: white;
    border: none;
    cursor: pointer;
    transition: var(--transition-normal);
    width: 100%;
}

.tracking-btn:hover {
    transform: translateY(-4px);
    box-shadow: 0 15px 35px rgba(67, 97, 238, 0.4);
}

.quick-links {
    display: flex;
    justify-content: center;
    gap: 35px;
    margin-top: 35px;
    padding-top: 35px;
    border-top: 1px solid var(--border-color);
}

.quick-links a {
    display: flex;
    align-items: center;
    gap: 12px;
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 600;
    font-size: 15px;
    transition: var(--transition-normal);
    padding: 10px 20px;
    border-radius: 12px;
    background: rgba(67, 97, 238, 0.08);
}

.quick-links a:hover {
    color: white;
    background: var(--gradient-primary);
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(67, 97, 238, 0.3);
}

.tracking-result-container {
    background: var(--card-bg);
    border-radius: 22px;
    padding: 40px;
    margin-top: 45px;
    box-shadow: var(--shadow-medium);
    animation: slideUpFadeIn 0.6s ease-out;
    border: 1px solid var(--border-color);
}

/* Timeline Styles */
.timeline-container {
    position: relative;
    margin: 45px 0;
}

.timeline {
    position: relative;
    padding: 25px 0;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 35px;
    top: 0;
    bottom: 0;
    width: 4px;
    background: linear-gradient(to bottom, var(--primary-color), var(--accent-color));
    border-radius: 4px;
}

.timeline-item {
    position: relative;
    padding-left: 90px;
    margin-bottom: 35px;
    animation: fadeInRight 0.6s ease-out;
}

.timeline-marker {
    position: absolute;
    left: 25px;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: white;
    border: 4px solid var(--primary-color);
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: var(--transition-normal);
}

.timeline-marker.active {
    background: var(--primary-color);
    box-shadow: 0 0 0 8px rgba(67, 97, 238, 0.25);
    animation: pulseMarker 2s infinite;
}

.timeline-marker.completed {
    background: #4CAF50;
    border-color: #4CAF50;
}

.timeline-marker.pending {
    background: #ff9800;
    border-color: #ff9800;
}

@keyframes pulseMarker {
    0%, 100% {
        box-shadow: 0 0 0 8px rgba(67, 97, 238, 0.25);
    }
    50% {
        box-shadow: 0 0 0 12px rgba(67, 97, 238, 0.15);
    }
}

.timeline-content {
    background: linear-gradient(135deg, rgba(67, 97, 238, 0.1), rgba(67, 97, 238, 0.05));
    padding: 25px;
    border-radius: 18px;
    border-left: 5px solid var(--primary-color);
    transition: var(--transition-normal);
}

.timeline-content:hover {
    transform: translateX(10px);
    box-shadow: var(--shadow-light);
}

.timeline-content.completed {
    border-left-color: #4CAF50;
    background: linear-gradient(135deg, rgba(76, 175, 80, 0.1), rgba(76, 175, 80, 0.05));
}

.timeline-content.active {
    border-left-color: var(--warning-color);
    background: linear-gradient(135deg, rgba(255, 152, 0, 0.1), rgba(255, 152, 0, 0.05));
}

.timeline-date {
    font-size: 15px;
    color: var(--text-light);
    margin-bottom: 8px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
}

.timeline-date::before {
    content: '📅';
    font-size: 14px;
}

.timeline-title {
    font-weight: 700;
    color: var(--text-color);
    margin-bottom: 10px;
    font-size: 18px;
}

.timeline-description {
    font-size: 15px;
    color: var(--text-light);
    line-height: 1.6;
}

/* Shipment Details Grid */
.shipment-details-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 28px;
    margin: 35px 0;
}

.detail-card {
    background: linear-gradient(135deg, rgba(67, 97, 238, 0.1), rgba(67, 97, 238, 0.05));
    padding: 30px;
    border-radius: 18px;
    text-align: center;
    transition: var(--transition-normal);
    border: 1px solid rgba(67, 97, 238, 0.1);
}

.detail-card:hover {
    transform: translateY(-8px);
    background: linear-gradient(135deg, rgba(67, 97, 238, 0.15), rgba(67, 97, 238, 0.1));
    box-shadow: var(--shadow-light);
}

.detail-card i {
    font-size: 36px;
    color: var(--primary-color);
    margin-bottom: 20px;
    display: block;
}

.detail-card h5 {
    font-size: 15px;
    color: var(--text-light);
    margin-bottom: 12px;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    font-weight: 700;
}

.detail-card .value {
    font-size: 22px;
    font-weight: 800;
    color: var(--text-color);
    margin: 0;
}

/* Delivery Progress */
.delivery-progress {
    margin: 35px 0;
    background: var(--card-bg);
    padding: 30px;
    border-radius: 18px;
    box-shadow: var(--shadow-light);
}

.progress-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.progress-header span:first-child {
    font-size: 18px;
    font-weight: 700;
    color: var(--text-color);
}

.progress-header span:last-child {
    font-size: 16px;
    font-weight: 700;
    color: var(--primary-color);
    background: rgba(67, 97, 238, 0.1);
    padding: 8px 16px;
    border-radius: 50px;
}

.progress-bar {
    height: 12px;
    background: #e2e8f0;
    border-radius: 6px;
    overflow: hidden;
    margin-bottom: 25px;
    position: relative;
}

.progress-fill {
    height: 100%;
    background: var(--gradient-primary);
    border-radius: 6px;
    transition: width 1.5s ease;
    position: relative;
    overflow: hidden;
}

.progress-fill::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
    animation: shimmer 2s infinite;
}

@keyframes shimmer {
    100% {
        left: 100%;
    }
}

.progress-steps {
    display: flex;
    justify-content: space-between;
    position: relative;
    margin-top: 10px;
}

.progress-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    flex: 1;
    position: relative;
    z-index: 1;
}

.progress-step i {
    width: 45px;
    height: 45px;
    background: #e2e8f0;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 12px;
    color: #718096;
    font-size: 18px;
    transition: var(--transition-normal);
}

.progress-step.active i {
    background: var(--primary-color);
    color: white;
    box-shadow: 0 8px 20px rgba(67, 97, 238, 0.4);
}

.progress-step.completed i {
    background: #4CAF50;
    color: white;
    box-shadow: 0 8px 20px rgba(76, 175, 80, 0.4);
}

.progress-step span {
    font-size: 13px;
    color: var(--text-light);
    max-width: 90px;
    font-weight: 600;
    transition: var(--transition-normal);
}

.progress-step.active span {
    color: var(--primary-color);
    font-weight: 700;
}

.progress-step.completed span {
    color: #4CAF50;
}

/* Tracking Tips */
.tracking-tips {
    background: linear-gradient(135deg, rgba(67, 97, 238, 0.1), rgba(67, 97, 238, 0.05));
    padding: 35px;
    border-radius: 22px;
    border-left: 6px solid var(--primary-color);
    margin-top: 45px;
}

.tracking-tips h5 {
    font-size: 20px;
    font-weight: 700;
    color: var(--text-color);
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.tracking-tips h5 i {
    color: var(--primary-color);
}

.tips-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 25px;
    margin-top: 20px;
}

.tip-item {
    text-align: center;
    padding: 25px;
    background: var(--card-bg);
    border-radius: 18px;
    transition: var(--transition-normal);
    border: 1px solid var(--border-color);
}

.tip-item:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-light);
    border-color: var(--primary-color);
}

.tip-item i {
    font-size: 36px;
    color: var(--primary-color);
    margin-bottom: 20px;
    display: block;
}

.tip-item p {
    font-size: 15px;
    color: var(--text-color);
    margin: 0;
    line-height: 1.6;
    font-weight: 500;
}

/* Action Buttons */
.tracking-actions {
    display: flex;
    gap: 20px;
    margin-top: 40px;
    justify-content: center;
}

.tracking-action-btn {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 18px 30px;
    border-radius: 16px;
    border: none;
    font-weight: 700;
    cursor: pointer;
    transition: var(--transition-normal);
    font-size: 16px;
    letter-spacing: 0.5px;
}

.tracking-action-btn.primary {
    background: var(--gradient-primary);
    color: white;
}

.tracking-action-btn.secondary {
    background: linear-gradient(135deg, rgba(67, 97, 238, 0.15), rgba(67, 97, 238, 0.08));
    color: var(--primary-color);
    border: 2px solid rgba(67, 97, 238, 0.3);
}

.tracking-action-btn:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-medium);
}

.tracking-action-btn.primary:hover {
    box-shadow: 0 15px 30px rgba(67, 97, 238, 0.4);
}

.tracking-action-btn.secondary:hover {
    background: linear-gradient(135deg, rgba(67, 97, 238, 0.25), rgba(67, 97, 238, 0.15));
}

/* ================ NOTIFICATION ================ */
.notification {
    position: fixed;
    top: 30px;
    right: 30px;
    padding: 22px 28px;
    border-radius: 18px;
    color: white;
    font-weight: 600;
    box-shadow: var(--shadow-heavy);
    transform: translateX(150%);
    transition: transform 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    z-index: 9999;
    display: flex;
    align-items: center;
    gap: 18px;
    max-width: 450px;
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.notification.show {
    transform: translateX(0);
}

.notification.success {
    background: linear-gradient(135deg, rgba(76, 175, 80, 0.95), rgba(56, 142, 60, 0.95));
}

.notification.error {
    background: linear-gradient(135deg, rgba(244, 67, 54, 0.95), rgba(211, 47, 47, 0.95));
}

.notification.info {
    background: linear-gradient(135deg, rgba(33, 150, 243, 0.95), rgba(13, 71, 161, 0.95));
}

.notification.warning {
    background: linear-gradient(135deg, rgba(255, 193, 7, 0.95), rgba(245, 127, 23, 0.95));
}

.notification i {
    font-size: 24px;
}

/* ================ MODAL STYLES ================ */
.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: var(--overlay-bg);
    backdrop-filter: blur(10px);
    z-index: 10000;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 30px;
    opacity: 0;
    transition: opacity 0.4s ease;
}

.modal.active {
    display: flex;
    animation: fadeIn 0.4s ease forwards;
}

.modal-content {
    background: var(--card-bg);
    backdrop-filter: blur(20px);
    border-radius: 28px;
    width: 100%;
    max-width: 750px;
    max-height: 90vh;
    overflow-y: auto;
    transform: scale(0.8);
    animation: modalZoomIn 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55) forwards;
    box-shadow: var(--shadow-float);
    border: 1px solid var(--border-color);
}

.modal-header {
    padding: 30px 35px;
    border-bottom: 2px solid rgba(0, 0, 0, 0.08);
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: var(--gradient-primary);
    color: white;
    border-radius: 28px 28px 0 0;
    position: sticky;
    top: 0;
    z-index: 1;
}

.theme-dark .modal-header {
    border-bottom: 2px solid rgba(255, 255, 255, 0.08);
}

.modal-header h3 {
    font-size: 24px;
    font-weight: 700;
    margin: 0;
}

.close-modal {
    background: rgba(255, 255, 255, 0.25);
    border: none;
    width: 44px;
    height: 44px;
    border-radius: 12px;
    color: white;
    font-size: 26px;
    cursor: pointer;
    transition: var(--transition-normal);
    display: flex;
    align-items: center;
    justify-content: center;
}

.close-modal:hover {
    background: rgba(255, 255, 255, 0.35);
    transform: rotate(90deg);
}

.modal-body {
    padding: 35px;
    color: var(--text-color);
}

.modal-footer {
    padding: 25px 35px;
    border-top: 2px solid rgba(0, 0, 0, 0.08);
    display: flex;
    justify-content: flex-end;
    gap: 20px;
    background: rgba(0, 0, 0, 0.02);
    border-radius: 0 0 28px 28px;
}

.theme-dark .modal-footer {
    border-top: 2px solid rgba(255, 255, 255, 0.08);
    background: rgba(255, 255, 255, 0.02);
}

/* ================ ANIMATIONS ================ */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideUpFadeIn {
    0% {
        opacity: 0;
        transform: translateY(30px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInUp {
    0% {
        opacity: 0;
        transform: translateY(30px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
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

@keyframes fadeInRight {
    from {
        opacity: 0;
        transform: translateX(-30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.7;
    }
}

/* ================ RESPONSIVE DESIGN ================ */
@media (max-width: 1200px) {
    .stats-container {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .shipment-details-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 992px) {
    .sidebar {
        transform: translateX(-100%);
        width: 300px;
    }
    
    .sidebar.active {
        transform: translateX(0);
    }
    
    .main-content {
        margin-left: 0;
        padding: 20px;
    }
    
    .header-title {
        font-size: 22px;
    }
    
    .tracking-input-card {
        padding: 35px;
    }
}

@media (max-width: 768px) {
    .stats-container {
        grid-template-columns: 1fr;
    }
    
    .shipment-details-grid {
        grid-template-columns: 1fr;
    }
    
    .header-right {
        gap: 15px;
    }
    
    .search-bar {
        width: 220px;
    }
    
    .card {
        padding: 25px;
    }
    
    .top-header {
        padding: 15px 20px;
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .header-left, .header-right {
        width: 100%;
        justify-content: space-between;
    }
    
    .tracking-input-card {
        padding: 25px;
        margin: 0 10px;
    }
    
    .quick-links {
        flex-direction: column;
        gap: 15px;
    }
    
    .tracking-actions {
        flex-direction: column;
        align-items: stretch;
    }
    
    .modal-content {
        margin: 20px;
    }
    
    .timeline-item {
        padding-left: 70px;
    }
    
    .timeline::before {
        left: 25px;
    }
    
    .timeline-marker {
        left: 15px;
    }
}

@media (max-width: 576px) {
    .section-title {
        font-size: 26px;
    }
    
    .header-title {
        font-size: 20px;
    }
    
    .user-details {
        display: none;
    }
    
    .search-bar {
        width: 180px;
    }
    
    .table th,
    .table td {
        padding: 15px;
    }
    
    .modal-body {
        padding: 25px;
    }
    
    .btn {
        padding: 14px 25px;
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .card-header {
        flex-direction: column;
        gap: 15px;
        align-items: flex-start;
    }
    
    .header-actions {
        align-self: flex-end;
    }
}

/* Print Styles */
@media print {
    .sidebar,
    .top-header,
    .btn,
    .action-buttons,
    .tracking-actions,
    .modal-footer {
        display: none !important;
    }
    
    .main-content {
        margin: 0;
        padding: 0;
    }
    
    .card {
        box-shadow: none;
        border: 1px solid #ddd;
        page-break-inside: avoid;
    }
    
    .table {
        page-break-inside: avoid;
    }
}

/* ================ UTILITY CLASSES ================ */
.text-muted {
    color: var(--text-light) !important;
}

.text-center {
    text-align: center;
}

.mb-3 { margin-bottom: 15px; }
.mb-4 { margin-bottom: 20px; }
.mb-5 { margin-bottom: 25px; }
.mt-3 { margin-top: 15px; }
.mt-4 { margin-top: 20px; }
.mt-5 { margin-top: 25px; }
.p-3 { padding: 15px; }
.p-4 { padding: 20px; }
.p-5 { padding: 25px; }

.d-flex {
    display: flex;
}

.gap-3 { gap: 15px; }
.gap-4 { gap: 20px; }
.gap-5 { gap: 25px; }

.justify-center {
    justify-content: center;
}

.justify-between {
    justify-content: space-between;
}

.align-center {
    align-items: center;
}

.flex-column {
    flex-direction: column;
}

.w-100 {
    width: 100%;
}

.h-100 {
    height: 100%;
}

/* Custom Scrollbar */
::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

::-webkit-scrollbar-track {
    background: rgba(0, 0, 0, 0.05);
    border-radius: 4px;
}

.theme-dark ::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.05);
}

::-webkit-scrollbar-thumb {
    background: var(--primary-color);
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: var(--secondary-color);
}

/* Selection Color */
::selection {
    background: rgba(67, 97, 238, 0.3);
    color: white;
}

/* Focus Outline */
:focus-visible {
    outline: 2px solid var(--primary-color);
    outline-offset: 2px;
}

/* Loading State */
.loading {
    position: relative;
    pointer-events: none;
    opacity: 0.7;
}

.loading::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 24px;
    height: 24px;
    margin: -12px 0 0 -12px;
    border: 3px solid rgba(67, 97, 238, 0.3);
    border-top-color: var(--primary-color);
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

/* Success/Error States */
.success-state {
    border-color: #4CAF50 !important;
}

.error-state {
    border-color: #f44336 !important;
}

.warning-state {
    border-color: #ff9800 !important;
}

/* Tooltips */
[data-tooltip] {
    position: relative;
}

[data-tooltip]::before {
    content: attr(data-tooltip);
    position: absolute;
    bottom: 100%;
    left: 50%;
    transform: translateX(-50%);
    padding: 8px 12px;
    background: var(--dark-color);
    color: white;
    font-size: 12px;
    border-radius: 6px;
    white-space: nowrap;
    opacity: 0;
    visibility: hidden;
    transition: var(--transition-normal);
    z-index: 1000;
}

[data-tooltip]::after {
    content: '';
    position: absolute;
    bottom: 100%;
    left: 50%;
    transform: translateX(-50%);
    border: 6px solid transparent;
    border-top-color: var(--dark-color);
    opacity: 0;
    visibility: hidden;
    transition: var(--transition-normal);
}

[data-tooltip]:hover::before,
[data-tooltip]:hover::after {
    opacity: 1;
    visibility: visible;
}


/* CSS mein yeh lines add karo */
.logout-link {
    background: linear-gradient(135deg, #f72585, #b5179e) !important;
}

.logout-link::before {
    background: transparent !important;
}

.logout-link:hover {
    background: linear-gradient(135deg, #f72585, #b5179e) !important;
    transform: none !important;
}


/* Add these lines to your CSS file */
.sidebar-item .sidebar-link.logout-link {
    background: linear-gradient(135deg, #f72585, #b5179e) !important;
    border: 2px solid rgba(255, 255, 255, 0.3) !important;
}

.sidebar-item .sidebar-link.logout-link::before {
    display: none !important;
}

.sidebar-item .sidebar-link.logout-link:hover {
    background: linear-gradient(135deg, #f72585, #b5179e) !important;
    transform: translateX(0) !important;
    box-shadow: 0 5px 15px rgba(247, 37, 133, 0.4) !important;
}

.sidebar-item .sidebar-link.logout-link:active {
    transform: scale(0.98) !important;
    transition: transform 0.1s !important;
}

/* Remove any conflicting transitions */
.sidebar-link {
    transition: all 0.3s ease !important;
}

.logout-link {
    transition: none !important;
}




/* ================ LOGOUT MODAL STYLES ================ */
.logout-modal-content {
    background: var(--card-bg);
    backdrop-filter: blur(20px);
    border-radius: 28px;
    width: 100%;
    max-width: 500px;
    max-height: 90vh;
    overflow-y: auto;
    transform: scale(0.8);
    animation: modalZoomIn 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55) forwards;
    box-shadow: var(--shadow-float);
    border: 1px solid var(--border-color);
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}

.logout-modal-header {
    padding: 25px 30px;
    border-bottom: 2px solid rgba(0, 0, 0, 0.08);
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: var(--gradient-danger);
    color: white;
    border-radius: 28px 28px 0 0;
}

.theme-dark .logout-modal-header {
    border-bottom: 2px solid rgba(255, 255, 255, 0.08);
}

.logout-modal-header h3 {
    font-size: 22px;
    font-weight: 700;
    margin: 0;
}

.logout-close-modal {
    background: rgba(255, 255, 255, 0.25);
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

.logout-close-modal:hover {
    background: rgba(255, 255, 255, 0.35);
    transform: rotate(90deg);
}

.logout-modal-body {
    padding: 30px;
    color: var(--text-color);
    text-align: center;
}

.logout-icon-circle {
    width: 80px;
    height: 80px;
    background: var(--gradient-danger);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    color: white;
    font-size: 32px;
}

.logout-buttons {
    display: flex;
    gap: 15px;
    margin-top: 25px;
}

.btn-logout-cancel {
    flex: 1;
    padding: 15px;
    border-radius: 12px;
    border: none;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn-logout-confirm {
    flex: 1;
    padding: 15px;
    border-radius: 12px;
    border: none;
    background: linear-gradient(135deg, #f72585, #b5179e);
    color: white;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn-logout-cancel:hover,
.btn-logout-confirm:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
}


/* CSS Variables section mein add karo */
:root {
    /* ... existing variables ... */
    --gradient-logout: linear-gradient(135deg, #f72585, #b5179e);
}

.theme-dark {
    /* ... existing variables ... */
    --gradient-logout: linear-gradient(135deg, #f72585, #8a0c5e);
}

/* Sidebar logout link ke liye special styles */
.sidebar-item .logout-link {
    background: var(--gradient-logout) !important;
    border: 2px solid rgba(255, 255, 255, 0.3) !important;
}

.sidebar-item .logout-link:hover {
    background: var(--gradient-logout) !important;
    transform: translateX(5px) !important;
    box-shadow: 0 5px 15px rgba(247, 37, 133, 0.4) !important;
}

.sidebar-item .logout-link:active {
    transform: scale(0.98) !important;
}

/* Hover animation disable karo logout ke liye */
.sidebar-item .logout-link::before {
    display: none !important;
}




/* Fix logout button in sidebar */
.sidebar-item .logout-link {
    background: linear-gradient(135deg, #f72585, #b5179e) !important;
    border: 2px solid rgba(255, 255, 255, 0.3) !important;
    color: white !important;
    margin-top: 10px !important;
}

.sidebar-item .logout-link:hover {
    background: linear-gradient(135deg, #f72585, #b5179e) !important;
    transform: scale(1.02) !important;
    box-shadow: 0 5px 15px rgba(247, 37, 133, 0.4) !important;
}

.sidebar-item .logout-link:active {
    transform: scale(0.98) !important;
}

/* Remove conflicting hover effects */
.sidebar-item .logout-link::before {
    display: none !important;
}


/* Profile Form Error Styles */
.error-field {
    border-color: #f44336 !important;
    box-shadow: 0 0 0 2px rgba(244, 67, 54, 0.2) !important;
}

.field-error {
    color: #f44336;
    font-size: 12px;
    margin-top: 5px;
    padding: 5px 10px;
    background: rgba(244, 67, 54, 0.1);
    border-radius: 5px;
    border-left: 3px solid #f44336;
}



    </style>


</head>
<body>
    <!-- Dashboard Container -->
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar animate__animated animate__slideInLeft">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <i class="fas fa-shipping-fast"></i>
                </div>
                <h2>CourierPro</h2>
                <p>User Dashboard</p>
            </div>
            
            <ul class="sidebar-menu">
                <li class="sidebar-item">
                    <a href="#" class="sidebar-link active" data-section="dashboard">
                        <i class="sidebar-icon fas fa-tachometer-alt"></i>
                        <span class="sidebar-text">Dashboard</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="#" class="sidebar-link" data-section="add-shipment">
                        <i class="sidebar-icon fas fa-plus-circle"></i>
                        <span class="sidebar-text">Add Shipment</span>
                        <span class="sidebar-badge animate-pulse">New</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="#" class="sidebar-link" data-section="track-shipment">
                        <i class="sidebar-icon fas fa-search"></i>
                        <span class="sidebar-text">Track Shipment</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="#" class="sidebar-link" data-section="my-shipments">
                        <i class="sidebar-icon fas fa-box"></i>
                        <span class="sidebar-text">My Shipments</span>
                        <span class="sidebar-badge"><?php echo $total_shipments; ?></span>
                    </a>
                </li>
                <li class="sidebar-item">
    <a href="#" class="sidebar-link logout-link" id="logoutBtn">
        <i class="sidebar-icon fas fa-sign-out-alt"></i>
        <span class="sidebar-text">Logout</span>
    </a>
</li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Header -->
            <div class="top-header animate__animated animate__slideInDown">
                <div class="header-left">
                    <button class="menu-toggle" id="menuToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1 class="header-title" id="currentSectionTitle">Dashboard</h1>
                </div>
                
                <div class="header-right">
                    <!-- Theme Toggle Button -->
                    <button class="theme-toggle" id="themeToggle" title="Toggle Theme">
                        <i class="fas fa-moon"></i>
                    </button>
                    
                    <div class="user-info">
                        <div class="user-avatar" id="userAvatar">
                            <?php echo strtoupper(substr($user_name, 0, 1)); ?>
                        </div>
                        <div class="user-details">
                            <h4 id="userName"><?php echo htmlspecialchars($user_name); ?></h4>
                            <p id="userType">Customer</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dashboard Section -->
            <section class="content-section active" id="dashboard">
                <div class="stats-container">
                    <div class="stat-card">
                        <div class="stat-info">
                            <div class="stat-value" id="totalShipments"><?php echo $total_shipments; ?></div>
                            <div class="stat-label">Total Shipments</div>
                        </div>
                        <div class="stat-icon primary">
                            <i class="fas fa-box"></i>
                        </div>
                    </div>
                    
                    <div class="stat-card success">
                        <div class="stat-info">
                            <div class="stat-value" id="deliveredCount"><?php echo $delivered_count; ?></div>
                            <div class="stat-label">Delivered</div>
                        </div>
                        <div class="stat-icon success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                    
                    <div class="stat-card warning">
                        <div class="stat-info">
                            <div class="stat-value" id="inTransitCount"><?php echo $in_transit_count; ?></div>
                            <div class="stat-label">In Transit</div>
                        </div>
                        <div class="stat-icon warning">
                            <i class="fas fa-truck"></i>
                        </div>
                    </div>
                    
                    <div class="stat-card danger">
                        <div class="stat-info">
                            <div class="stat-value" id="pendingCount"><?php echo $pending_count; ?></div>
                            <div class="stat-label">Pending</div>
                        </div>
                        <div class="stat-icon danger">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-shipping-fast"></i> Recent Shipments
                        </h3>
                        <a href="#" class="btn btn-primary btn-sm" onclick="showSection('add-shipment')">
                            <i class="fas fa-plus"></i> Add New Shipment
                        </a>
                    </div>
                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Tracking ID</th>
                                    <th>Sender</th>
                                    <th>Receiver</th>
                                    <th>From</th>
                                    <th>To</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="recentShipments">
                                <?php
                                $recent_sql = "SELECT c.*, b1.branch_name as from_branch, b2.branch_name as to_branch 
                                            FROM couriers c
                                            LEFT JOIN branches b1 ON c.from_branch_id = b1.id
                                            LEFT JOIN branches b2 ON c.to_branch_id = b2.id
                                            WHERE c.customer_id = '$user_id' OR c.sender_phone = '$user_phone'
                                            ORDER BY c.created_at DESC 
                                            LIMIT 5";
                                $recent_result = $conn->query($recent_sql);
                                
                                if ($recent_result && $recent_result->num_rows > 0) {
                                    while($row = $recent_result->fetch_assoc()) {
                                        $status_class = '';
                                        $status_text = '';
                                        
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
                                        }
                                        
                                        $date = date('d-m-Y', strtotime($row['created_at']));
                                ?>
                                <tr>
                                    <td>#<?php echo htmlspecialchars($row['tracking_number']); ?></td>
                                    <td><?php echo htmlspecialchars($row['sender_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['receiver_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['from_branch']); ?></td>
                                    <td><?php echo htmlspecialchars($row['to_branch']); ?></td>
                                    <td><?php echo $date; ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $status_class; ?>">
                                            <?php echo $status_text; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="action-btn view" onclick="viewShipmentDetails('<?php echo $row['tracking_number']; ?>')">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="action-btn print" onclick="printShipment('<?php echo $row['tracking_number']; ?>')">
                                                <i class="fas fa-print"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php
                                    }
                                } else {
                                ?>
                                <tr>
                                    <td colspan="8" class="text-center">
                                        <div style="padding: 30px;">
                                            <i class="fas fa-box-open" style="font-size: 48px; color: #ccc; margin-bottom: 15px;"></i>
                                            <p style="color: var(--text-light);">No shipments found</p>
                                            <a href="#" class="btn btn-primary btn-sm mt-2" onclick="showSection('add-shipment')">
                                                <i class="fas fa-plus"></i> Add Your First Shipment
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
                </div>
            </section>

            <!-- Add Shipment Section -->
            <section class="content-section" id="add-shipment">
                <h1 class="section-title mb-4">Add New Shipment</h1>
                
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-plus-circle"></i> Shipment Details
                        </h3>
                    </div>


                            


                    
                    <form id="addShipmentForm" method="POST" action="" onsubmit="return validateForm()">
                        <input type="hidden" name="customer_id" value="<?php echo $user_id; ?>">
                        <input type="hidden" name="customer_name" value="<?php echo htmlspecialchars($user_name); ?>">
                        <input type="hidden" name="customer_phone" value="<?php echo htmlspecialchars($user_phone); ?>">
                        
                        <div class="card-body">
                            <!-- Sender Details (Auto-filled from profile) -->
                            <h4 class="mb-3" style="color: var(--primary-color); border-bottom: 2px solid var(--primary-color); padding-bottom: 8px;">
                                <i class="fas fa-user"></i> Sender Information
                            </h4>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="senderName" class="form-label">Sender Name *</label>
                                    <input type="text" name="sender_name" id="senderName" class="form-control" value="<?php echo htmlspecialchars($user_name); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="senderPhone" class="form-label">Sender Phone *</label>
                                    <input type="tel" name="sender_phone" id="senderPhone" class="form-control" value="<?php echo htmlspecialchars($user_phone); ?>" required>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="senderAddress" class="form-label">Sender Address *</label>
                                    <textarea name="sender_address" id="senderAddress" class="form-control" rows="2" placeholder="House #, Street, Area" required><?php echo htmlspecialchars($user_address); ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="senderCity" class="form-label">Sender City *</label>
                                    <input type="text" name="sender_city" id="senderCity" class="form-control" placeholder="Karachi, Lahore, Islamabad" required>
                                </div>
                            </div>
                            
                            <!-- Receiver Details -->
                            <h4 class="mb-3 mt-4" style="color: var(--primary-color); border-bottom: 2px solid var(--primary-color); padding-bottom: 8px;">
                                <i class="fas fa-user-friends"></i> Receiver Information
                            </h4>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="receiverName" class="form-label">Receiver Name *</label>
                                    <input type="text" name="receiver_name" id="receiverName" class="form-control" placeholder="Enter receiver full name" required>
                                </div>
                                <div class="form-group">
                                    <label for="receiverPhone" class="form-label">Receiver Phone *</label>
                                    <input type="tel" name="receiver_phone" id="receiverPhone" class="form-control" placeholder="03004445566" required>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="receiverAddress" class="form-label">Receiver Address *</label>
                                    <textarea name="receiver_address" id="receiverAddress" class="form-control" rows="2" placeholder="House #, Street, Area" required></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="receiverCity" class="form-label">Receiver City *</label>
                                    <input type="text" name="receiver_city" id="receiverCity" class="form-control" placeholder="Karachi, Lahore, Islamabad" required>
                                </div>
                            </div>
                            
                            <!-- Package Details -->
                            <h4 class="mb-3 mt-4" style="color: var(--primary-color); border-bottom: 2px solid var(--primary-color); padding-bottom: 8px;">
                                <i class="fas fa-box"></i> Package Details
                            </h4>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="packageType" class="form-label">Package Type *</label>
                                    <select name="package_type" id="packageType" class="form-control" required>
                                        <option value="">Select Type</option>
                                        <option value="document">Document (Files, Letters)</option>
                                        <option value="parcel">Parcel (General Items)</option>
                                        <option value="fragile">Fragile (Glass, Electronics)</option>
                                        <option value="express">Express Delivery</option>
                                        <option value="heavy">Heavy Package</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="weight" class="form-label">Weight (kg) *</label>
                                    <input type="number" name="weight" id="weight" class="form-control" placeholder="1.5" step="0.01" min="0.1" max="100" required>
                                    <small class="text-muted">Enter weight in kilograms</small>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="contents" class="form-label">Package Contents</label>
                                    <textarea name="contents" id="contents" class="form-control" rows="2" placeholder="What's inside the package?"></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea name="description" id="description" class="form-control" rows="2" placeholder="Any special instructions?"></textarea>
                                </div>
                            </div>
                            
                            <!-- Branch & Delivery -->
                            <h4 class="mb-3 mt-4" style="color: var(--primary-color); border-bottom: 2px solid var(--primary-color); padding-bottom: 8px;">
                                <i class="fas fa-map-marker-alt"></i> Branch & Delivery
                            </h4>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="fromBranch" class="form-label">From Branch *</label>
                                    <select name="from_branch_id" id="fromBranch" class="form-control" required>
                                        <option value="">Select Origin Branch</option>
                                        <?php
                                        if ($branches_result && $branches_result->num_rows > 0) {
                                            while($branch = $branches_result->fetch_assoc()) {
                                                $branch_label = $branch['branch_name'] . ' - ' . $branch['city'] . ' (' . $branch['area'] . ')';
                                                echo '<option value="' . $branch['id'] . '">' . htmlspecialchars($branch_label) . '</option>';
                                            }
                                        } else {
                                            echo '<option value="">No branches available</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="toBranch" class="form-label">To Branch *</label>
                                    <select name="to_branch_id" id="toBranch" class="form-control" required>
                                        <option value="">Select Destination Branch</option>
                                        <?php
                                        // Reset result pointer for second dropdown
                                        $branches_result->data_seek(0);
                                        if ($branches_result && $branches_result->num_rows > 0) {
                                            while($branch = $branches_result->fetch_assoc()) {
                                                $branch_label = $branch['branch_name'] . ' - ' . $branch['city'] . ' (' . $branch['area'] . ')';
                                                echo '<option value="' . $branch['id'] . '">' . htmlspecialchars($branch_label) . '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="estimatedDelivery" class="form-label">Expected Delivery Date</label>
                                    <input type="date" name="estimated_delivery" id="estimatedDelivery" class="form-control">
                                    <small class="text-muted">Leave empty for auto-calculation</small>
                                </div>
                                <div class="form-group">
                                    <label for="currentStatus" class="form-label">Initial Status</label>
                                    <select name="current_status" id="currentStatus" class="form-control">
                                        <option value="pending">Pending</option>
                                    </select>
                                </div>
                            </div>
                            
                            <!-- Payment Details -->
                            <h4 class="mb-3 mt-4" style="color: var(--primary-color); border-bottom: 2px solid var(--primary-color); padding-bottom: 8px;">
                                <i class="fas fa-money-bill-wave"></i> Payment Details
                            </h4>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="charges" class="form-label">Charges (PKR) *</label>
                                    <input type="number" name="charges" id="charges" class="form-control" placeholder="300.00" step="0.01" min="0" required>
                                    <small class="text-muted">Delivery charges in Pakistani Rupees</small>
                                </div>
                                <div class="form-group">
                                    <label for="declaredValue" class="form-label">Declared Value (PKR)</label>
                                    <input type="number" name="declared_value" id="declaredValue" class="form-control" placeholder="1000.00" step="0.01" min="0">
                                    <small class="text-muted">Package value for insurance</small>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="paymentStatus" class="form-label">Payment Status *</label>
                                    <select name="payment_status" id="paymentStatus" class="form-control" required>
                                        <option value="unpaid" selected>Unpaid</option>
                                        <option value="paid">Paid</option>
                                        <option value="cod">Cash on Delivery</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="paymentMethod" class="form-label">Payment Method</label>
                                    <select name="payment_method" id="paymentMethod" class="form-control">
                                        <option value="cash">Cash</option>
                                        <option value="credit_card">Credit Card</option>
                                        <option value="online">Online</option>
                                        <option value="bank_transfer">Bank Transfer</option>
                                    </select>
                                </div>
                            </div>
                            
                            <!-- Submit Buttons -->
                            <div class="form-group d-flex gap-3 mt-4 pt-3" style="border-top: 1px solid var(--border-color);">
                                <button type="submit" name="create_shipment" class="btn btn-primary btn-lg" style="flex: 1;">
                                    <i class="fas fa-save"></i> Create Shipment
                                </button>
                                <button type="reset" class="btn btn-danger btn-lg">
                                    <i class="fas fa-times"></i> Clear Form
                                </button>
                                <input type="hidden" name="create_shipment" value="1">
                            </div>
                        </div>
                    </form>
                </div>
            </section>

            
            <!-- Track Shipment Section -->
<section class="content-section" id="track-shipment">
    <h1 class="section-title mb-4">Track Your Shipment</h1>
    
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-search-location"></i> Enter Tracking Details
            </h3>
            <div class="header-actions">
                <button class="btn btn-primary btn-sm" onclick="showSection('my-shipments')">
                    <i class="fas fa-history"></i> View History
                </button>
            </div>
        </div>
        
        <div class="card-body">
            <!-- Tracking Input Card -->
            <div class="tracking-input-card">
                <div class="tracking-icon">
                    <i class="fas fa-shipping-fast"></i>
                </div>
                <h4>Enter Tracking Number</h4>
                <p class="text-muted">Track your shipment in real-time</p>
                
                <form id="trackShipmentForm" class="tracking-form">
                    <div class="form-group">
                        <div class="input-with-icon">
                            <i class="fas fa-barcode"></i>
                            <input type="text" id="trackingNumber" class="form-control tracking-input" 
                                   placeholder="Enter tracking number (e.g., CR202312151234)" required>
                        </div>
                        <small class="form-text text-muted">Tracking number shipment receipt par milega</small>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-block tracking-btn">
                            <i class="fas fa-search"></i> Track Shipment
                        </button>
                    </div>
                </form>
                
                <div class="quick-links">
                    <a href="#" onclick="showSection('my-shipments')">
                        <i class="fas fa-box"></i> My Shipments
                    </a>
                    <a href="#" onclick="showSection('add-shipment')">
                        <i class="fas fa-plus"></i> New Shipment
                    </a>
                </div>
            </div>
            
            <!-- Tracking Result Container -->
            <div id="trackingResult" class="tracking-result-container" style="display: none;">
                <!-- Results will load here -->
            </div>
            
            <!-- Tracking Tips -->
            <div class="tracking-tips mt-5">
                <h5><i class="fas fa-lightbulb"></i> Tracking Tips</h5>
                <div class="tips-grid">
                    <div class="tip-item">
                        <i class="fas fa-receipt"></i>
                        <p>Tracking number apke receipt par milega</p>
                    </div>
                    <div class="tip-item">
                        <i class="fas fa-history"></i>
                        <p>Real-time updates har 2-4 ghante mein</p>
                    </div>
                    <div class="tip-item">
                        <i class="fas fa-phone-alt"></i>
                        <p>Help needed? Call: 0800-12345</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

            <!-- My Shipments Section -->
            <section class="content-section" id="my-shipments">
                <h1 class="section-title mb-4">My Shipments</h1>
                
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-box"></i> All Shipments
                        </h3>
                        <div class="search-bar">
                            <input type="text" id="searchShipments" class="search-input" placeholder="Search shipments...">
                            <i class="fas fa-search search-icon"></i>
                        </div>
                    </div>
                    
                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Tracking ID</th>
                                    <th>Sender</th>
                                    <th>Receiver</th>
                                    <th>From</th>
                                    <th>To</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="allShipments">
                                <?php
                                $all_sql = "SELECT c.*, b1.branch_name as from_branch, b2.branch_name as to_branch 
                                          FROM couriers c
                                          LEFT JOIN branches b1 ON c.from_branch_id = b1.id
                                          LEFT JOIN branches b2 ON c.to_branch_id = b2.id
                                          WHERE c.customer_id = '$user_id' OR c.sender_phone = '$user_phone'
                                          ORDER BY c.created_at DESC";
                                $all_result = $conn->query($all_sql);
                                
                                if ($all_result && $all_result->num_rows > 0) {
                                    while($row = $all_result->fetch_assoc()) {
                                        $status_class = '';
                                        $status_text = '';
                                        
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
                                        }
                                        
                                        $date = date('d-m-Y', strtotime($row['created_at']));
                                ?>
                                <tr>
                                    <td>#<?php echo htmlspecialchars($row['tracking_number']); ?></td>
                                    <td><?php echo htmlspecialchars($row['sender_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['receiver_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['from_branch']); ?></td>
                                    <td><?php echo htmlspecialchars($row['to_branch']); ?></td>
                                    <td><?php echo $date; ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $status_class; ?>">
                                            <?php echo $status_text; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="action-btn view" onclick="viewShipmentDetails('<?php echo $row['tracking_number']; ?>')">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="action-btn print" onclick="printShipment('<?php echo $row['tracking_number']; ?>')">
                                                <i class="fas fa-print"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php
                                    }
                                } else {
                                ?>
                                <tr>
                                    <td colspan="8" class="text-center">
                                        <div style="padding: 30px;">
                                            <i class="fas fa-box-open" style="font-size: 48px; color: #ccc; margin-bottom: 15px;"></i>
                                            <p style="color: var(--text-light);">No shipments found</p>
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
            </section>

            <!-- Profile Section -->
<section class="content-section" id="profile">
    <h1 class="section-title mb-4">My Profile</h1>
    
    <!-- Success/Error Messages -->
    <?php if (isset($_SESSION['success_message'])): ?>
    <div class="notification success show mb-3" style="position: relative; transform: none;">
        <i class="fas fa-check-circle"></i>
        <span><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></span>
    </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error_message'])): ?>
    <div class="notification error show mb-3" style="position: relative; transform: none;">
        <i class="fas fa-exclamation-circle"></i>
        <span><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></span>
    </div>
    <?php endif; ?>
    
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-user"></i> Profile Information
            </h3>
        </div>
        <div class="card-body">
            <form id="profileForm" method="POST" action="" onsubmit="return validateProfileForm()">
                <input type="hidden" name="update_profile" value="1">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="profileName" class="form-label">Full Name *</label>
                        <input type="text" id="profileName" name="full_name" class="form-control" 
                               value="<?php echo htmlspecialchars($user_name); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="profileEmail" class="form-label">Email *</label>
                        <input type="email" id="profileEmail" name="email" class="form-control" 
                               value="<?php echo htmlspecialchars($user_email); ?>" required>
                        <small class="text-muted">Email should be unique for each user</small>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="profilePhone" class="form-label">Phone *</label>
                        <input type="tel" id="profilePhone" name="phone" class="form-control" 
                               value="<?php echo htmlspecialchars($user_phone); ?>" required 
                               pattern="[0-9]{10,15}" title="10-15 digits only">
                        <small class="text-muted">10-15 digits only (without spaces)</small>
                    </div>
                    <div class="form-group">
                        <label for="profileAddress" class="form-label">Address</label>
                        <textarea id="profileAddress" name="address" class="form-control" rows="2"><?php echo htmlspecialchars($user_address); ?></textarea>
                    </div>
                </div>
                
                <!-- Password Update Section -->
                <div class="card mt-4" style="background: rgba(67, 97, 238, 0.05); border: 2px solid rgba(67, 97, 238, 0.1);">
                    <div class="card-body">
                        <h5 style="color: var(--primary-color); margin-bottom: 15px;">
                            <i class="fas fa-key"></i> Change Password (Optional)
                        </h5>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="currentPassword" class="form-label">Current Password</label>
                                <input type="password" id="currentPassword" name="current_password" class="form-control" 
                                       placeholder="Enter your current password">
                                <small class="text-muted">Required only if changing password</small>
                            </div>
                            <div class="form-group">
                                <label for="newPassword" class="form-label">New Password</label>
                                <input type="password" id="newPassword" name="new_password" class="form-control" 
                                       placeholder="Enter new password (min 6 characters)">
                            </div>
                            <div class="form-group">
                                <label for="confirmPassword" class="form-label">Confirm New Password</label>
                                <input type="password" id="confirmPassword" name="confirm_password" class="form-control" 
                                       placeholder="Confirm new password">
                            </div>
                        </div>
                        <div class="alert alert-info" style="background: rgba(33, 150, 243, 0.1); border: 1px solid rgba(33, 150, 243, 0.3); padding: 12px; border-radius: 10px; margin-top: 10px;">
                            <i class="fas fa-info-circle"></i> 
                            <small>Leave password fields empty if you don't want to change password</small>
                        </div>
                    </div>
                </div>
                
                <!-- Security Question Section -->
                <div class="card mt-4" style="background: rgba(76, 175, 80, 0.05); border: 2px solid rgba(76, 175, 80, 0.1);">
                    <div class="card-body">
                        <h5 style="color: #4CAF50; margin-bottom: 15px;">
                            <i class="fas fa-shield-alt"></i> Security Information *
                        </h5>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="securityQuestion" class="form-label">Security Question *</label>
                                <select id="securityQuestion" name="security_question" class="form-control" required>
                                    <option value="">Select a security question</option>
                                    <option value="What is your mother's maiden name?" 
                                        <?php echo (isset($user['security_question']) && $user['security_question'] == "What is your mother's maiden name?") ? 'selected' : ''; ?>>
                                        What is your mother's maiden name?
                                    </option>
                                    <option value="What was your first pet's name?" 
                                        <?php echo (isset($user['security_question']) && $user['security_question'] == "What was your first pet's name?") ? 'selected' : ''; ?>>
                                        What was your first pet's name?
                                    </option>
                                    <option value="What city were you born in?" 
                                        <?php echo (isset($user['security_question']) && $user['security_question'] == "What city were you born in?") ? 'selected' : ''; ?>>
                                        What city were you born in?
                                    </option>
                                    <option value="What is your favorite teacher's name?" 
                                        <?php echo (isset($user['security_question']) && $user['security_question'] == "What is your favorite teacher's name?") ? 'selected' : ''; ?>>
                                        What is your favorite teacher's name?
                                    </option>
                                    <option value="What was your childhood nickname?" 
                                        <?php echo (isset($user['security_question']) && $user['security_question'] == "What was your childhood nickname?") ? 'selected' : ''; ?>>
                                        What was your childhood nickname?
                                    </option>
                                    <option value="What is the name of your first school?" 
                                        <?php echo (isset($user['security_question']) && $user['security_question'] == "What is the name of your first school?") ? 'selected' : ''; ?>>
                                        What is the name of your first school?
                                    </option>
                                </select>
                                <small class="text-muted">Select a question for password recovery</small>
                            </div>
                            <div class="form-group">
                                <label for="securityAnswer" class="form-label">Security Answer *</label>
                                <input type="text" id="securityAnswer" name="security_answer" class="form-control" 
                                       value="<?php echo htmlspecialchars($user['security_answer'] ?? ''); ?>" 
                                       placeholder="Enter answer to security question" required>
                                <small class="text-muted">Remember this answer for password recovery</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Submit Buttons -->
                <div class="form-group d-flex gap-3 mt-4 pt-3" style="border-top: 1px solid var(--border-color);">
                    <button type="submit" class="btn btn-primary btn-lg" style="flex: 1;">
                        <i class="fas fa-save"></i> Update Profile
                    </button>
                    <button type="button" class="btn btn-danger btn-lg" onclick="resetProfileForm()">
                        <i class="fas fa-times"></i> Reset Form
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
        </main>
    </div>

    <!-- Notification Container -->
    <div class="notification" id="notification">
        <i class="fas fa-check-circle"></i>
        <span id="notificationMessage">Operation completed successfully!</span>
    </div>

    <!-- Modal for View Shipment -->
    <div class="modal" id="viewShipmentModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Shipment Details</h3>
                <button class="close-modal" id="closeModal">&times;</button>
            </div>
            <div class="modal-body" id="viewShipmentContent">
                <!-- Content loaded dynamically -->
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary" id="printShipmentBtn">
                    <i class="fas fa-print"></i> Print
                </button>
                <button class="btn btn-danger" id="closeModalBtn">Close</button>
            </div>
        </div>
    </div>

    <script>
        // DOM Elements
        const sidebar = document.querySelector('.sidebar');
        const menuToggle = document.getElementById('menuToggle');
        const sidebarLinks = document.querySelectorAll('.sidebar-link');
        const contentSections = document.querySelectorAll('.content-section');
        const logoutBtn = document.getElementById('logoutBtn');
        const themeToggle = document.getElementById('themeToggle');
        const themeToggleIcon = themeToggle.querySelector('i');
        const currentSectionTitle = document.getElementById('currentSectionTitle');
        const notification = document.getElementById('notification');
        const notificationMessage = document.getElementById('notificationMessage');

        // Section Titles Mapping
        const sectionTitles = {
            'dashboard': 'Dashboard',
            'add-shipment': 'Add Shipment',
            'track-shipment': 'Track Shipment',
            'my-shipments': 'My Shipments',
            'profile': 'Profile'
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
        themeToggle.addEventListener('click', toggleTheme);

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
        document.getElementById('addShipmentForm').addEventListener('submit', handleAddShipment);
        document.getElementById('trackShipmentForm').addEventListener('submit', handleTrackShipment);
        document.getElementById('profileForm').addEventListener('submit', handleProfileUpdate);

        // Search functionality
        document.getElementById('searchShipments').addEventListener('input', function() {
            searchShipments(this.value.toLowerCase());
        });

        // Functions
        function toggleSidebar() {
            sidebar.classList.toggle('collapsed');
        }

        function showSection(sectionId) {
            // Sidebar links ko active karo
            sidebarLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('data-section') === sectionId) {
                    link.classList.add('active');
                }
            });

            // Sab sections ko pehle HIDE karo
            contentSections.forEach(section => {
                section.classList.remove('active');
                section.style.display = 'none';
            });

            // Sirf current section ko show karo
            const currentSection = document.getElementById(sectionId);
            if (currentSection) {
                currentSection.classList.add('active');
                currentSection.style.display = 'block';
                
                // Header title update karo
                if (sectionTitles[sectionId]) {
                    currentSectionTitle.textContent = sectionTitles[sectionId];
                }
            }

            // Mobile pe sidebar close karo
            if (window.innerWidth <= 992) {
                sidebar.classList.remove('collapsed');
            }

            // Top pe scroll karo
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        async function handleAddShipment(e) {
    e.preventDefault();
    
    // Form validation karo
    const form = e.target;
    const formData = new FormData(form);
    
    // Required fields check karo
    const requiredFields = ['receiver_name', 'receiver_phone', 'receiver_address', 'receiver_city', 
                          'package_type', 'weight', 'charges', 'from_branch_id', 'to_branch_id'];
    
    let isValid = true;
    let errorMessage = '';
    
    requiredFields.forEach(field => {
        if (!formData.get(field)) {
            isValid = false;
            errorMessage = `Please fill in all required fields`;
        }
    });
    
    if (!isValid) {
        showNotification(errorMessage, 'error');
        return;
    }
    
    // Form submit karo
    form.submit();
}

        function showTrackingNumberModal(trackingNumber) {
            const modalHtml = `
                <div class="modal active" id="trackingModal">
                    <div class="modal-content" style="max-width: 500px;">
                        <div class="modal-header">
                            <h3>Shipment Created Successfully!</h3>
                            <button class="close-modal" onclick="closeTrackingModal()">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="text-center p-4">
                                <i class="fas fa-check-circle" style="font-size: 48px; color: #4caf50; margin-bottom: 20px;"></i>
                                <h4 style="margin-bottom: 15px;">Your Shipment Has Been Created</h4>
                                <div class="tracking-number-box" style="background: var(--gradient-primary); padding: 20px; border-radius: 15px; margin: 20px 0;">
                                    <p style="color: white; margin-bottom: 10px;">Tracking Number</p>
                                    <h2 style="color: white; font-weight: bold; letter-spacing: 2px;">${trackingNumber}</h2>
                                </div>
                                <p style="color: var(--text-light); margin-bottom: 20px;">Please save this tracking number for future reference.</p>
                                <div class="d-flex gap-3 justify-center">
                                    <button class="btn btn-primary" onclick="printTrackingNumber('${trackingNumber}')">
                                        <i class="fas fa-print"></i> Print
                                    </button>
                                    <button class="btn btn-success" onclick="copyTrackingNumber('${trackingNumber}')">
                                        <i class="fas fa-copy"></i> Copy
                                    </button>
                                    <button class="btn btn-danger" onclick="closeTrackingModal()">
                                        Close
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            const modalContainer = document.createElement('div');
            modalContainer.innerHTML = modalHtml;
            document.body.appendChild(modalContainer);
        }

        function closeTrackingModal() {
            const modal = document.getElementById('trackingModal');
            if (modal) {
                modal.classList.remove('active');
                setTimeout(() => {
                    modal.parentNode.removeChild(modal);
                }, 300);
            }
        }

        function printTrackingNumber(trackingNumber) {
            const printContent = `
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Tracking Number - ${trackingNumber}</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 20px; text-align: center; }
                        .print-header { margin-bottom: 30px; }
                        .print-header h1 { color: #4361ee; }
                        .tracking-number { font-size: 32px; font-weight: bold; color: #333; margin: 30px 0; padding: 20px; border: 2px dashed #4361ee; border-radius: 10px; }
                        .instructions { margin-top: 30px; color: #666; font-size: 14px; }
                        .footer { margin-top: 50px; color: #999; font-size: 12px; }
                    </style>
                </head>
                <body>
                    <div class="print-header">
                        <h1>CourierPro</h1>
                        <p>Shipment Tracking Details</p>
                    </div>
                    <p>Your shipment has been created successfully!</p>
                    <div class="tracking-number">${trackingNumber}</div>
                    <p>Use this tracking number to check your shipment status</p>
                    <div class="instructions">
                        <p><strong>How to track your shipment:</strong></p>
                        <p>1. Go to "Track Shipment" page</p>
                        <p>2. Enter this tracking number</p>
                        <p>3. Click "Track Shipment" button</p>
                    </div>
                    <div class="footer">
                        <p>Printed on: ${new Date().toLocaleDateString()}</p>
                        <p>Thank you for choosing CourierPro</p>
                    </div>
                </body>
                </html>
            `;
            
            const printWindow = window.open('', '_blank');
            printWindow.document.write(printContent);
            printWindow.document.close();
            printWindow.print();
        }

        function copyTrackingNumber(trackingNumber) {
            navigator.clipboard.writeText(trackingNumber)
                .then(() => {
                    showNotification('Tracking number copied to clipboard!', 'success');
                })
                .catch(err => {
                    console.error('Failed to copy: ', err);
                    showNotification('Failed to copy tracking number', 'error');
                });
        }

        // Enhanced Tracking Functionality
async function handleTrackShipment(e) {
    e.preventDefault();
    const trackingNumber = document.getElementById('trackingNumber').value.trim();
    
    if (!trackingNumber) {
        showNotification('Please enter a tracking number', 'error');
        return;
    }

    // Show loading state
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Tracking...';
    submitBtn.disabled = true;

    try {
        // Simulate API call with 1.5 second delay
        await new Promise(resolve => setTimeout(resolve, 1500));
        
        // Show tracking result
        showTrackingResult(trackingNumber);
        
        // Reset button
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        
    } catch (error) {
        console.error('Error tracking shipment:', error);
        showNotification('Error tracking shipment', 'error');
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }
}

function showTrackingResult(trackingNumber) {
    const trackingResult = document.getElementById('trackingResult');
    
    // Sample tracking data (in real app, fetch from server)
    const shipmentData = {
        trackingNumber: trackingNumber,
        status: 'in_transit',
        statusText: 'In Transit',
        sender: {
            name: '<?php echo htmlspecialchars($user_name); ?>',
            phone: '<?php echo htmlspecialchars($user_phone); ?>',
            address: '<?php echo htmlspecialchars($user_address); ?>',
            city: 'Karachi'
        },
        receiver: {
            name: 'Ahmed Raza',
            phone: '0300-1234567',
            address: 'House #123, Street 45, Gulberg',
            city: 'Lahore'
        },
        package: {
            type: 'Parcel',
            weight: '2.5 kg',
            contents: 'Electronics',
            value: 'PKR 15,000'
        },
        charges: 'PKR 450.00',
        paymentStatus: 'Paid',
        createdDate: '15 Dec 2023',
        estimatedDelivery: '20 Dec 2023',
        timeline: [
            {
                date: '15 Dec 2023, 10:30 AM',
                title: 'Shipment Created',
                description: 'Shipment registered at Karachi branch',
                status: 'completed'
            },
            {
                date: '15 Dec 2023, 02:15 PM',
                title: 'Processing',
                description: 'Package sorted at Karachi hub',
                status: 'completed'
            },
            {
                date: '16 Dec 2023, 09:00 AM',
                title: 'In Transit',
                description: 'Dispatched to Lahore via road transport',
                status: 'active'
            },
            {
                date: 'Expected 18 Dec 2023',
                title: 'Arrival at Destination',
                description: 'Expected arrival at Lahore branch',
                status: 'pending'
            },
            {
                date: 'Expected 20 Dec 2023',
                title: 'Out for Delivery',
                description: 'Will be delivered to receiver',
                status: 'pending'
            }
        ]
    };

    // Generate HTML for tracking result
    const resultHTML = `
        <div class="tracking-result">
            <!-- Status Header -->
            <div class="status-header text-center mb-4">
                <h4>Tracking: ${shipmentData.trackingNumber}</h4>
                <span class="status-badge-large ${shipmentData.status}">
                    <i class="fas fa-truck"></i>
                    ${shipmentData.statusText}
                </span>
            </div>
            
            <!-- Delivery Progress -->
            <div class="delivery-progress">
                <div class="progress-header">
                    <span>Delivery Progress</span>
                    <span>60% Complete</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: 60%"></div>
                </div>
                <div class="progress-steps">
                    <div class="progress-step completed">
                        <i class="fas fa-box"></i>
                        <span>Booked</span>
                    </div>
                    <div class="progress-step completed">
                        <i class="fas fa-warehouse"></i>
                        <span>Processing</span>
                    </div>
                    <div class="progress-step active">
                        <i class="fas fa-truck"></i>
                        <span>In Transit</span>
                    </div>
                    <div class="progress-step">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Arrived</span>
                    </div>
                    <div class="progress-step">
                        <i class="fas fa-home"></i>
                        <span>Delivered</span>
                    </div>
                </div>
            </div>
            
            <!-- Shipment Details Grid -->
            <div class="shipment-details-grid">
                <div class="detail-card">
                    <i class="fas fa-calendar-day"></i>
                    <h5>Created Date</h5>
                    <div class="value">${shipmentData.createdDate}</div>
                </div>
                <div class="detail-card">
                    <i class="fas fa-calendar-check"></i>
                    <h5>Estimated Delivery</h5>
                    <div class="value">${shipmentData.estimatedDelivery}</div>
                </div>
                <div class="detail-card">
                    <i class="fas fa-weight-hanging"></i>
                    <h5>Package Weight</h5>
                    <div class="value">${shipmentData.package.weight}</div>
                </div>
                <div class="detail-card">
                    <i class="fas fa-money-bill-wave"></i>
                    <h5>Charges</h5>
                    <div class="value">${shipmentData.charges}</div>
                </div>
            </div>
            
            <!-- Timeline -->
            <div class="timeline-container">
                <h5><i class="fas fa-history"></i> Shipment Timeline</h5>
                <div class="timeline">
                    ${shipmentData.timeline.map((item, index) => `
                        <div class="timeline-item">
                            <div class="timeline-marker ${item.status}"></div>
                            <div class="timeline-content ${item.status === 'completed' ? 'completed' : ''}">
                                <div class="timeline-date">${item.date}</div>
                                <div class="timeline-title">${item.title}</div>
                                <div class="timeline-description">${item.description}</div>
                            </div>
                        </div>
                    `).join('')}
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="tracking-actions">
                <button class="tracking-action-btn primary" onclick="printTrackingDetails('${shipmentData.trackingNumber}')">
                    <i class="fas fa-print"></i> Print Details
                </button>
                <button class="tracking-action-btn secondary" onclick="shareTracking('${shipmentData.trackingNumber}')">
                    <i class="fas fa-share-alt"></i> Share Status
                </button>
                <button class="tracking-action-btn secondary" onclick="showSection('add-shipment')">
                    <i class="fas fa-plus"></i> New Shipment
                </button>
            </div>
        </div>
    `;

    trackingResult.innerHTML = resultHTML;
    trackingResult.style.display = 'block';
    
    // Scroll to results
    trackingResult.scrollIntoView({ behavior: 'smooth', block: 'start' });
    
    // Show success notification
    showNotification('Shipment found! Tracking details loaded.', 'success');
}

// Additional Functions
function printTrackingDetails(trackingNumber) {
    showNotification('Preparing print...', 'info');
    setTimeout(() => {
        // Print logic here
        showNotification('Print ready!', 'success');
    }, 1000);
}

function shareTracking(trackingNumber) {
    if (navigator.share) {
        navigator.share({
            title: 'My Courier Tracking',
            text: `Track my shipment: ${trackingNumber}`,
            url: window.location.href
        });
    } else {
        navigator.clipboard.writeText(trackingNumber)
            .then(() => showNotification('Tracking number copied to clipboard!', 'success'))
            .catch(() => showNotification('Failed to copy tracking number', 'error'));
    }
}

        function searchShipments(searchTerm) {
            const rows = document.querySelectorAll('#allShipments tr');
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
            
            if (searchTerm) {
                showNotification(`Found ${foundCount} shipments`, 'info');
            }
        }

        function validateProfileForm() {
    const fullName = document.getElementById('profileName').value.trim();
    const email = document.getElementById('profileEmail').value.trim();
    const phone = document.getElementById('profilePhone').value.trim();
    const newPassword = document.getElementById('newPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const currentPassword = document.getElementById('currentPassword').value;
    const securityQuestion = document.getElementById('securityQuestion').value;
    const securityAnswer = document.getElementById('securityAnswer').value.trim();
    
    // Clear previous errors
    clearProfileErrors();
    
    let isValid = true;
    let errorMessages = [];
    
    // Full Name validation
    if (!fullName) {
        markFieldError('profileName', 'Full name is required');
        isValid = false;
        errorMessages.push('Full name is required');
    }
    
    // Email validation
    if (!email) {
        markFieldError('profileEmail', 'Email is required');
        isValid = false;
        errorMessages.push('Email is required');
    } else if (!isValidEmail(email)) {
        markFieldError('profileEmail', 'Please enter a valid email address');
        isValid = false;
        errorMessages.push('Please enter a valid email address');
    }
    
    // Phone validation
    if (!phone) {
        markFieldError('profilePhone', 'Phone number is required');
        isValid = false;
        errorMessages.push('Phone number is required');
    } else if (!isValidPhone(phone)) {
        markFieldError('profilePhone', 'Phone number must be 10-15 digits only');
        isValid = false;
        errorMessages.push('Phone number must be 10-15 digits only');
    }
    
    // Security Question validation
    if (!securityQuestion) {
        markFieldError('securityQuestion', 'Security question is required');
        isValid = false;
        errorMessages.push('Security question is required');
    }
    
    // Security Answer validation
    if (!securityAnswer) {
        markFieldError('securityAnswer', 'Security answer is required');
        isValid = false;
        errorMessages.push('Security answer is required');
    }
    
    // Password validation (only if new password is provided)
    if (newPassword) {
        if (!currentPassword) {
            markFieldError('currentPassword', 'Current password is required to change password');
            isValid = false;
            errorMessages.push('Current password is required to change password');
        }
        
        if (newPassword.length < 6) {
            markFieldError('newPassword', 'New password must be at least 6 characters long');
            isValid = false;
            errorMessages.push('New password must be at least 6 characters long');
        }
        
        if (newPassword !== confirmPassword) {
            markFieldError('confirmPassword', 'New password and confirm password do not match');
            isValid = false;
            errorMessages.push('New password and confirm password do not match');
        }
    }
    
    // Agar errors hain, show karein
    if (!isValid) {
        const errorMessage = errorMessages.join('<br>');
        showNotification(errorMessage, 'error');
        
        // Pehla error field par focus karein
        const firstErrorField = document.querySelector('.error-field');
        if (firstErrorField) {
            firstErrorField.focus();
        }
    }
    
    return isValid;
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function isValidPhone(phone) {
    const phoneRegex = /^[0-9]{10,15}$/;
    return phoneRegex.test(phone);
}

function markFieldError(fieldId, message) {
    const field = document.getElementById(fieldId);
    if (field) {
        field.classList.add('error-field');
        field.style.borderColor = '#f44336';
        
        // Tooltip ya message add karein
        const errorElement = document.createElement('div');
        errorElement.className = 'field-error';
        errorElement.style.color = '#f44336';
        errorElement.style.fontSize = '12px';
        errorElement.style.marginTop = '5px';
        errorElement.textContent = message;
        
        // Pehle se error element hata dein
        const existingError = field.parentNode.querySelector('.field-error');
        if (existingError) {
            field.parentNode.removeChild(existingError);
        }
        
        field.parentNode.appendChild(errorElement);
    }
}

function clearProfileErrors() {
    // Sab error classes aur styles remove karein
    const errorFields = document.querySelectorAll('.error-field');
    errorFields.forEach(field => {
        field.classList.remove('error-field');
        field.style.borderColor = '';
    });
    
    // Sab error messages remove karein
    const errorMessages = document.querySelectorAll('.field-error');
    errorMessages.forEach(msg => msg.remove());
}

function resetProfileForm() {
    // Clear all form fields except profile data
    const form = document.getElementById('profileForm');
    
    // Current data fetch karein (PHP variables se)
    const currentName = '<?php echo htmlspecialchars($user_name); ?>';
    const currentEmail = '<?php echo htmlspecialchars($user_email); ?>';
    const currentPhone = '<?php echo htmlspecialchars($user_phone); ?>';
    const currentAddress = '<?php echo htmlspecialchars($user_address); ?>';
    const currentSecQuestion = '<?php echo htmlspecialchars($user['security_question'] ?? ''); ?>';
    const currentSecAnswer = '<?php echo htmlspecialchars($user['security_answer'] ?? ''); ?>';
    
    // Values reset karein
    document.getElementById('profileName').value = currentName;
    document.getElementById('profileEmail').value = currentEmail;
    document.getElementById('profilePhone').value = currentPhone;
    document.getElementById('profileAddress').value = currentAddress;
    document.getElementById('securityQuestion').value = currentSecQuestion;
    document.getElementById('securityAnswer').value = currentSecAnswer;
    
    // Password fields clear karein
    document.getElementById('currentPassword').value = '';
    document.getElementById('newPassword').value = '';
    document.getElementById('confirmPassword').value = '';
    
    // Clear errors
    clearProfileErrors();
    
    showNotification('Form reset to original values', 'info');
}

// Event listener update karein
document.getElementById('profileForm').addEventListener('submit', function(e) {
    // Form validation pehle check karein
    if (!validateProfileForm()) {
        e.preventDefault(); // Form submit nahi hoga
    }
    // Agar validation pass ho gaya, toh form automatically submit hoga
    // kyun ke action="" hai aur method="POST" hai
});

        function handleLogout() {
            showNotification('Logging out...', 'info');
            
            setTimeout(() => {
                window.location.href = 'logout.php';
            }, 1000);
        }

        function showNotification(message, type = 'success') {
            notificationMessage.textContent = message;
            notification.className = `notification ${type} show`;
            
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

        function viewShipmentDetails(trackingNumber) {
            // Show modal with shipment details
            const modal = document.getElementById('viewShipmentModal');
            const content = document.getElementById('viewShipmentContent');
            
            // Load shipment details (simulated)
            content.innerHTML = `
                <div class="shipment-details">
                    <div class="detail-group mb-4">
                        <h4>Tracking Information</h4>
                        <div class="detail-row">
                            <span class="detail-label">Tracking ID:</span>
                            <span class="detail-value">${trackingNumber}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Status:</span>
                            <span class="status-badge in-transit">In Transit</span>
                        </div>
                    </div>
                    
                    <div class="detail-group mb-4">
                        <h4>Sender Information</h4>
                        <div class="detail-row">
                            <span class="detail-label">Name:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($user_name); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Phone:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($user_phone); ?></span>
                        </div>
                    </div>
                    
                    <div class="detail-group">
                        <h4>Receiver Information</h4>
                        <div class="detail-row">
                            <span class="detail-label">Name:</span>
                            <span class="detail-value">Sarah Johnson</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Phone:</span>
                            <span class="detail-value">+1 987 654 3210</span>
                        </div>
                    </div>
                </div>
            `;
            
            modal.classList.add('active');
            
            // Add event listeners for modal buttons
            document.getElementById('closeModal').addEventListener('click', () => modal.classList.remove('active'));
            document.getElementById('closeModalBtn').addEventListener('click', () => modal.classList.remove('active'));
            document.getElementById('printShipmentBtn').addEventListener('click', () => printShipment(trackingNumber));
        }

        function printShipment(trackingNumber) {
            const printContent = `
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Shipment Details - ${trackingNumber}</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 20px; }
                        .shipment-details { max-width: 800px; margin: 0 auto; }
                        .detail-group { margin-bottom: 20px; border: 1px solid #ddd; padding: 15px; border-radius: 5px; }
                        .detail-group h4 { margin-top: 0; color: #333; border-bottom: 2px solid #007bff; padding-bottom: 5px; }
                        .detail-row { display: flex; margin-bottom: 8px; }
                        .detail-label { font-weight: bold; min-width: 150px; }
                        .detail-value { color: #666; }
                        .print-header { text-align: center; margin-bottom: 30px; }
                        .print-header h1 { color: #4361ee; }
                        .print-footer { margin-top: 30px; text-align: center; color: #666; font-size: 12px; }
                    </style>
                </head>
                <body>
                    <div class="print-header">
                        <h1>CourierPro</h1>
                        <p>Shipment Tracking Details</p>
                    </div>
                    <div class="shipment-details">
                        <div class="detail-group">
                            <h4>Tracking Information</h4>
                            <div class="detail-row">
                                <span class="detail-label">Tracking ID:</span>
                                <span class="detail-value">${trackingNumber}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Status:</span>
                                <span class="detail-value">In Transit</span>
                            </div>
                        </div>
                        
                        <div class="detail-group">
                            <h4>Sender Information</h4>
                            <div class="detail-row">
                                <span class="detail-label">Name:</span>
                                <span class="detail-value"><?php echo htmlspecialchars($user_name); ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Phone:</span>
                                <span class="detail-value"><?php echo htmlspecialchars($user_phone); ?></span>
                            </div>
                        </div>
                        
                        <div class="detail-group">
                            <h4>Receiver Information</h4>
                            <div class="detail-row">
                                <span class="detail-label">Name:</span>
                                <span class="detail-value">Sarah Johnson</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Phone:</span>
                                <span class="detail-value">+1 987 654 3210</span>
                            </div>
                        </div>
                    </div>
                    <div class="print-footer">
                        <p>Printed on: ${new Date().toLocaleDateString()}</p>
                        <p>Thank you for choosing CourierPro</p>
                    </div>
                </body>
                </html>
            `;
            
            const printWindow = window.open('', '_blank');
            printWindow.document.write(printContent);
            printWindow.document.close();
            printWindow.print();
        }

        // Initialize on load
        document.addEventListener('DOMContentLoaded', function() {
            applyTheme();
            
            // Auto-fill sender city based on address
            const senderAddress = document.getElementById('senderAddress');
            if (senderAddress && senderAddress.value) {
                // Simple city extraction (for demo purposes)
                const address = senderAddress.value.toLowerCase();
                if (address.includes('karachi')) {
                    document.getElementById('senderCity').value = 'Karachi';
                } else if (address.includes('lahore')) {
                    document.getElementById('senderCity').value = 'Lahore';
                } else if (address.includes('islamabad')) {
                    document.getElementById('senderCity').value = 'Islamabad';
                }
            }
        });

        // Responsive handling
        window.addEventListener('resize', () => {
            if (window.innerWidth > 992) {
                sidebar.classList.remove('collapsed');
            }
        });


        <!-- Success/Error Messages -->
<?php if (isset($_SESSION['success_message'])): ?>
<div class="notification success show" id="autoNotification">
    <i class="fas fa-check-circle"></i>
    <span><?php echo $_SESSION['success_message']; ?></span>
</div>
<?php 
    unset($_SESSION['success_message']);
    endif; 
?>

<?php if (isset($_SESSION['error_message'])): ?>
<div class="notification error show" id="autoNotification">
    <i class="fas fa-exclamation-circle"></i>
    <span><?php echo $_SESSION['error_message']; ?></span>
</div>
<?php 
    unset($_SESSION['error_message']);
    endif; 
?>

function validateForm() {
    // Required fields check karo
    const required = ['receiver_name', 'receiver_phone', 'receiver_address', 'receiver_city', 
                     'package_type', 'weight', 'charges', 'from_branch_id', 'to_branch_id'];
    
    for (let field of required) {
        const input = document.querySelector(`[name="${field}"]`);
        if (!input || !input.value.trim()) {
            showNotification(`Please fill in ${field.replace('_', ' ')}`, 'error');
            input.focus();
            return false;
        }
    }
    
    // Weight validation
    const weight = document.querySelector('[name="weight"]').value;
    if (parseFloat(weight) <= 0) {
        showNotification('Weight must be greater than 0', 'error');
        return false;
    }
    
    // Charges validation
    const charges = document.querySelector('[name="charges"]').value;
    if (parseFloat(charges) <= 0) {
        showNotification('Charges must be greater than 0', 'error');
        return false;
    }
    
    return true;
}



// Logout ka confirmation modal banayein
const logoutModalHtml = `
 <!-- Dashboard.php ke body ke end mein, modal ko simple banayein -->
<div class="modal" id="logoutModal">
    <div class="modal-content" style="max-width: 500px;">
        <div class="modal-header">
            <h3><i class="fas fa-sign-out-alt"></i> Logout Confirmation</h3>
            <button class="close-modal" onclick="hideLogoutModal()">&times;</button>
        </div>
        <div class="modal-body">
            <div style="text-align: center; padding: 20px;">
                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #f72585, #b5179e); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                    <i class="fas fa-sign-out-alt" style="color: white; font-size: 32px;"></i>
                </div>
                <h4 style="margin: 20px 0 10px; color: var(--text-color); font-weight: 600;">
                    Are you sure you want to logout?
                </h4>
                <p style="color: var(--text-light); margin-bottom: 30px;">
                    You will be redirected to the login page.
                </p>
                
                <div style="display: flex; gap: 15px; margin-top: 25px;">
                    <button class="btn btn-primary" onclick="hideLogoutModal()" style="flex: 1;">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button class="btn btn-danger" onclick="performLogout()" style="flex: 1;">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
`;

// Modal show karne ka function
function showLogoutModal() {
    // Agar modal pehle se nahi hai to banayein
    if (!document.getElementById('logoutModal')) {
        const modalContainer = document.createElement('div');
        modalContainer.innerHTML = logoutModalHtml;
        document.body.appendChild(modalContainer);
    }
    
    // Modal ko show karein
    const modal = document.getElementById('logoutModal');
    modal.classList.add('active');
    
    // Confirm button pe click event add karein
    document.getElementById('confirmLogoutBtn').addEventListener('click', performLogout);
}

// Modal close karne ka function
function closeLogoutModal() {
    const modal = document.getElementById('logoutModal');
    if (modal) {
        modal.classList.remove('active');
    }
}

// Asli logout karne ka function
function performLogout() {
    showNotification('Logout ho raha hai...', 'info');
    
    // 1 second wait karo phir logout page par redirect karo
    setTimeout(() => {
        window.location.href = 'logout.php';
    }, 1000);
}
    </script>

<!-- Logout Confirmation Modal -->
<!-- Logout Confirmation Modal -->
<div class="modal" id="logoutModal">
    <div class="logout-modal-content">
        <div class="logout-modal-header">
            <h3><i class="fas fa-sign-out-alt"></i> Logout Confirmation</h3>
            <button class="logout-close-modal" id="modalCloseBtn">&times;</button>
        </div>
        <div class="logout-modal-body">
            <div class="logout-content">
                <div class="logout-icon-circle">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
                <h4 style="margin: 20px 0 10px; color: var(--text-color); font-weight: 600;">
                    Are you sure you want to logout?
                </h4>
                <p style="color: var(--text-light); margin-bottom: 25px; line-height: 1.5;">
                    You will be redirected to the login page. Make sure you have saved all your work.
                </p>
                
                <div class="logout-buttons">
                    <button class="btn-logout-cancel" id="cancelLogoutBtn">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button class="btn-logout-confirm" id="confirmLogoutBtn">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
// =============================
// NEW LOGOUT CONFIRMATION MODAL
// =============================

// =============================
// LOGOUT CONFIRMATION MODAL
// =============================

// Modal show karne ka function
function showLogoutModal() {
    const modal = document.getElementById('logoutModal');
    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
        
        // Center modal
        const modalContent = modal.querySelector('.logout-modal-content');
        if (modalContent) {
            modalContent.style.position = 'fixed';
            modalContent.style.top = '50%';
            modalContent.style.left = '50%';
            modalContent.style.transform = 'translate(-50%, -50%)';
        }
    }
}

// Modal hide karne ka function
function hideLogoutModal() {
    const modal = document.getElementById('logoutModal');
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }
}

// Asli logout function
function performLogout() {
    const confirmBtn = document.getElementById('confirmLogoutBtn');
    if (confirmBtn) {
        // Original text save karein
        const originalText = confirmBtn.innerHTML;
        
        // Loading state show karein
        confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging out...';
        confirmBtn.disabled = true;
        
        // Cancel button bhi disable karein
        const cancelBtn = document.getElementById('cancelLogoutBtn');
        if (cancelBtn) {
            cancelBtn.disabled = true;
        }
        
        // Notification show karein
        showNotification('Logging out... Please wait', 'info');
        
        // 1.5 seconds baad logout
        setTimeout(() => {
            window.location.href = 'logout.php';
        }, 1500);
    }
}

// Logout button click handler
function handleLogoutClick(e) {
    e.preventDefault();
    e.stopPropagation();
    showLogoutModal();
}

// Event listeners setup function
function setupLogoutModalListeners() {
    const logoutBtn = document.getElementById('logoutBtn');
    const modalCloseBtn = document.getElementById('modalCloseBtn');
    const cancelBtn = document.getElementById('cancelLogoutBtn');
    const confirmBtn = document.getElementById('confirmLogoutBtn');
    const modal = document.getElementById('logoutModal');
    
    // Logout button click
    if (logoutBtn) {
        // Purana event listener remove karein (agar hai toh)
        logoutBtn.removeEventListener('click', handleLogoutClick);
        logoutBtn.addEventListener('click', handleLogoutClick);
    }
    
    // Close button click
    if (modalCloseBtn) {
        modalCloseBtn.addEventListener('click', hideLogoutModal);
    }
    
    // Cancel button click
    if (cancelBtn) {
        cancelBtn.addEventListener('click', hideLogoutModal);
    }
    
    // Confirm button click
    if (confirmBtn) {
        confirmBtn.addEventListener('click', performLogout);
    }
    
    // Modal ke bahar click karne par (overlay)
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                hideLogoutModal();
            }
        });
    }
    
    // Escape key press
    document.addEventListener('keydown', function(e) {
        const modal = document.getElementById('logoutModal');
        if (e.key === 'Escape' && modal && modal.classList.contains('active')) {
            hideLogoutModal();
        }
    });
}

// CSS fix for logout link hover (taake hover pe logout na ho)
function fixLogoutLinkHover() {
    const logoutLink = document.querySelector('.logout-link');
    if (logoutLink) {
        // Remove hover effects that might cause auto logout
        logoutLink.onmouseenter = null;
        logoutLink.onmouseover = null;
        
        // CSS inline fix
        logoutLink.style.cursor = 'pointer';
    }
}

// Initialize everything
document.addEventListener('DOMContentLoaded', function() {
    applyTheme();
    setupEventListeners();
    setupLogoutModalListeners();
    fixLogoutLinkHover();
    
    // Debug
    console.log('Logout system initialized');
});

// Setup all event listeners
function setupEventListeners() {
    // Menu toggle
    menuToggle.addEventListener('click', toggleSidebar);
    
    // Theme toggle
    themeToggle.addEventListener('click', toggleTheme);
    
    // Sidebar navigation (logout link ke alawa sab)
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
    document.getElementById('addShipmentForm').addEventListener('submit', handleAddShipment);
    document.getElementById('trackShipmentForm').addEventListener('submit', handleTrackShipment);
    document.getElementById('profileForm').addEventListener('submit', handleProfileUpdate);
    
    // Search functionality
    document.getElementById('searchShipments').addEventListener('input', function() {
        searchShipments(this.value.toLowerCase());
    });
}
// DOM Elements - yeh sabhi variables define kar lo
const sidebar = document.querySelector('.sidebar');
const menuToggle = document.getElementById('menuToggle');
const sidebarLinks = document.querySelectorAll('.sidebar-link');
const contentSections = document.querySelectorAll('.content-section');
const logoutBtn = document.getElementById('logoutBtn'); // Logout button
const themeToggle = document.getElementById('themeToggle');
const themeToggleIcon = themeToggle.querySelector('i');
const currentSectionTitle = document.getElementById('currentSectionTitle');
const notification = document.getElementById('notification');
const notificationMessage = document.getElementById('notificationMessage');

// Logout Modal elements
const logoutModal = document.getElementById('logoutModal');
const modalCloseBtn = document.getElementById('modalCloseBtn');
const cancelLogoutBtn = document.getElementById('cancelLogoutBtn');
const confirmLogoutBtn = document.getElementById('confirmLogoutBtn');

// Functions
function toggleSidebar() {
    sidebar.classList.toggle('collapsed');
}

function showSection(sectionId) {
    sidebarLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('data-section') === sectionId) {
            link.classList.add('active');
        }
    });

    contentSections.forEach(section => {
        section.classList.remove('active');
        section.style.display = 'none';
    });

    const currentSection = document.getElementById(sectionId);
    if (currentSection) {
        currentSection.classList.add('active');
        currentSection.style.display = 'block';
        
        if (sectionTitles[sectionId]) {
            currentSectionTitle.textContent = sectionTitles[sectionId];
        }
    }

    if (window.innerWidth <= 992) {
        sidebar.classList.remove('collapsed');
    }

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// **IMPORTANT: Logout Modal Functions - Ismein changes hai**
function showLogoutModal() {
    if (logoutModal) {
        logoutModal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function hideLogoutModal() {
    if (logoutModal) {
        logoutModal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }
}

function performLogout() {
    if (confirmLogoutBtn) {
        const originalText = confirmLogoutBtn.innerHTML;
        confirmLogoutBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging out...';
        confirmLogoutBtn.disabled = true;
        
        showNotification('Logging out... Please wait', 'info');
        
        setTimeout(() => {
            window.location.href = 'logout.php';
        }, 1500);
    }
}

function showNotification(message, type = 'success') {
    notificationMessage.textContent = message;
    notification.className = `notification ${type} show`;
    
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

// **FIXED: Event Listeners - Yahan sahi setup karna hai**
function setupEventListeners() {
    // Menu toggle
    menuToggle.addEventListener('click', toggleSidebar);
    
    // Theme toggle
    themeToggle.addEventListener('click', toggleTheme);
    
    // **Logout button - Yeh sahi se setup karo**
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Logout button clicked'); // Debug ke liye
            showLogoutModal();
        });
    }
    
    // Sidebar navigation
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const sectionId = this.getAttribute('data-section');
            if (sectionId && sectionId !== 'logout') {
                showSection(sectionId);
            }
        });
    });
    
    // Form submissions
    document.getElementById('addShipmentForm').addEventListener('submit', handleAddShipment);
    document.getElementById('trackShipmentForm').addEventListener('submit', handleTrackShipment);
    document.getElementById('profileForm').addEventListener('submit', handleProfileUpdate);
    
    // Search functionality
    document.getElementById('searchShipments').addEventListener('input', function() {
        searchShipments(this.value.toLowerCase());
    });
    
    // Modal events - Yeh fix karo
    if (modalCloseBtn) {
        modalCloseBtn.addEventListener('click', hideLogoutModal);
    }
    
    if (cancelLogoutBtn) {
        cancelLogoutBtn.addEventListener('click', hideLogoutModal);
    }
    
    if (confirmLogoutBtn) {
        confirmLogoutBtn.addEventListener('click', performLogout);
    }
    
    // Modal ke bahar click
    if (logoutModal) {
        logoutModal.addEventListener('click', function(e) {
            if (e.target === this) {
                hideLogoutModal();
            }
        });
    }
    
    // Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && logoutModal && logoutModal.classList.contains('active')) {
            hideLogoutModal();
        }
    });
}

// **NEW: CSS fix for logout link hover**
function fixLogoutLink() {
    const logoutLink = document.querySelector('.logout-link');
    if (logoutLink) {
        // CSS inline fix for hover issue
        logoutLink.style.setProperty('transition', 'none', 'important');
        logoutLink.style.setProperty('transform', 'none', 'important');
        logoutLink.style.setProperty('--transition-normal', 'none', 'important');
    }
}

// Initialize everything
document.addEventListener('DOMContentLoaded', function() {
    applyTheme();
    setupEventListeners();
    fixLogoutLink(); // Yeh naya function call karo
    
    // Auto-fill sender city
    const senderAddress = document.getElementById('senderAddress');
    if (senderAddress && senderAddress.value) {
        const address = senderAddress.value.toLowerCase();
        if (address.includes('karachi')) {
            document.getElementById('senderCity').value = 'Karachi';
        } else if (address.includes('lahore')) {
            document.getElementById('senderCity').value = 'Lahore';
        } else if (address.includes('islamabad')) {
            document.getElementById('senderCity').value = 'Islamabad';
        }
    }
    
    // Debug: Check if event listeners are working
    console.log('DOM loaded, logout button:', logoutBtn);
});
</script>
<script>
// ==================== BASIC SETUP ====================
const sidebar = document.querySelector('.sidebar');
const menuToggle = document.getElementById('menuToggle');
const themeToggle = document.getElementById('themeToggle');
const currentSectionTitle = document.getElementById('currentSectionTitle');
const notification = document.getElementById('notification');
const notificationMessage = document.getElementById('notificationMessage');

// Section Titles
const sectionTitles = {
    'dashboard': 'Dashboard',
    'add-shipment': 'Add Shipment',
    'track-shipment': 'Track Shipment',
    'my-shipments': 'My Shipments',
    'profile': 'Profile'
};

// ==================== LOGOUT SYSTEM ====================
// Show logout modal
function showLogoutModal() {
    const modal = document.getElementById('logoutModal');
    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

// Hide logout modal
function hideLogoutModal() {
    const modal = document.getElementById('logoutModal');
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }
}

// Perform actual logout
function performLogout() {
    const confirmBtn = document.querySelector('#logoutModal .btn-danger');
    if (confirmBtn) {
        const originalText = confirmBtn.innerHTML;
        confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging out...';
        confirmBtn.disabled = true;
        
        showNotification('Logging out...', 'info');
        
        setTimeout(() => {
            window.location.href = 'logout.php';
        }, 1000);
    }
}

// ==================== NOTIFICATION SYSTEM ====================
function showNotification(message, type = 'success') {
    if (!notification) return;
    
    notificationMessage.textContent = message;
    notification.className = `notification ${type} show`;
    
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

// ==================== SIDEBAR NAVIGATION ====================
function toggleSidebar() {
    sidebar.classList.toggle('collapsed');
}

function showSection(sectionId) {
    // Update sidebar links
    document.querySelectorAll('.sidebar-link').forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('data-section') === sectionId) {
            link.classList.add('active');
        }
    });

    // Update content sections
    document.querySelectorAll('.content-section').forEach(section => {
        section.classList.remove('active');
        section.style.display = 'none';
    });

    const currentSection = document.getElementById(sectionId);
    if (currentSection) {
        currentSection.classList.add('active');
        currentSection.style.display = 'block';
        
        if (sectionTitles[sectionId]) {
            currentSectionTitle.textContent = sectionTitles[sectionId];
        }
    }

    // Mobile pe sidebar close karo
    if (window.innerWidth <= 992) {
        sidebar.classList.remove('collapsed');
    }

    // Top pe scroll karo
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// ==================== THEME SYSTEM ====================
function toggleTheme() {
    const isDarkTheme = document.body.classList.contains('theme-dark');
    
    if (isDarkTheme) {
        document.body.classList.remove('theme-dark');
        localStorage.setItem('theme', 'light');
        themeToggle.innerHTML = '<i class="fas fa-moon"></i>';
        showNotification('Light theme activated', 'info');
    } else {
        document.body.classList.add('theme-dark');
        localStorage.setItem('theme', 'dark');
        themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
        showNotification('Dark theme activated', 'info');
    }
}

function applyTheme() {
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark') {
        document.body.classList.add('theme-dark');
        themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
    } else {
        document.body.classList.remove('theme-dark');
        themeToggle.innerHTML = '<i class="fas fa-moon"></i>';
    }
}

// ==================== FORM HANDLERS ====================
function handleAddShipment(e) {
    e.preventDefault();
    
    const form = e.target;
    const formData = new FormData(form);
    
    const requiredFields = ['receiver_name', 'receiver_phone', 'receiver_address', 
                          'receiver_city', 'package_type', 'weight', 'charges', 
                          'from_branch_id', 'to_branch_id'];
    
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!formData.get(field)) {
            isValid = false;
        }
    });
    
    if (!isValid) {
        showNotification('Please fill in all required fields', 'error');
        return;
    }
    
    // Submit the form
    form.submit();
}

function handleTrackShipment(e) {
    e.preventDefault();
    const trackingNumber = document.getElementById('trackingNumber').value.trim();
    
    if (!trackingNumber) {
        showNotification('Please enter a tracking number', 'error');
        return;
    }
    
    showNotification(`Tracking shipment: ${trackingNumber}`, 'info');
    // Add actual tracking logic here
}

function handleProfileUpdate(e) {
    e.preventDefault();
    showNotification('Profile updated successfully!', 'success');
}

// ==================== EVENT LISTENERS SETUP ====================
function setupEventListeners() {
    // Menu toggle
    if (menuToggle) {
        menuToggle.addEventListener('click', toggleSidebar);
    }
    
    // Theme toggle
    if (themeToggle) {
        themeToggle.addEventListener('click', toggleTheme);
    }
    
    // Logout button - MOST IMPORTANT FIX
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        console.log('Logout button found, adding event listener');
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Logout button clicked');
            showLogoutModal();
        });
    }
    
    // Sidebar navigation links
    document.querySelectorAll('.sidebar-link[data-section]').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const sectionId = this.getAttribute('data-section');
            showSection(sectionId);
        });
    });
    
    // Form submissions
    const addShipmentForm = document.getElementById('addShipmentForm');
    if (addShipmentForm) {
        addShipmentForm.addEventListener('submit', handleAddShipment);
    }
    
    const trackShipmentForm = document.getElementById('trackShipmentForm');
    if (trackShipmentForm) {
        trackShipmentForm.addEventListener('submit', handleTrackShipment);
    }
    
    const profileForm = document.getElementById('profileForm');
    if (profileForm) {
        profileForm.addEventListener('submit', handleProfileUpdate);
    }
    
    // Search functionality
    const searchInput = document.getElementById('searchShipments');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#allShipments tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
    
    // Modal overlay click to close
    const logoutModal = document.getElementById('logoutModal');
    if (logoutModal) {
        logoutModal.addEventListener('click', function(e) {
            if (e.target === this) {
                hideLogoutModal();
            }
        });
    }
    
    // Escape key to close modal
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            hideLogoutModal();
        }
    });
}

// ==================== INITIALIZE EVERYTHING ====================
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing...');
    
    // Apply saved theme
    applyTheme();
    
    // Setup all event listeners
    setupEventListeners();
    
    // Check for success/error messages
    const autoNotification = document.getElementById('autoNotification');
    if (autoNotification) {
        setTimeout(() => {
            autoNotification.classList.remove('show');
        }, 3000);
    }
    
    console.log('Initialization complete');
});

// ==================== HELPER FUNCTIONS ====================
function searchShipments(searchTerm) {
    const rows = document.querySelectorAll('#allShipments tr');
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
    
    if (searchTerm) {
        showNotification(`Found ${foundCount} shipments`, 'info');
    }
}

function viewShipmentDetails(trackingNumber) {
    showNotification(`Viewing shipment: ${trackingNumber}`, 'info');
    // Add actual view logic here
}

function printShipment(trackingNumber) {
    showNotification(`Printing shipment: ${trackingNumber}`, 'info');
    // Add actual print logic here
}

// ==================== FIX LOGOUT LINK HOVER ====================
// CSS fix to prevent logout link hover issues
document.addEventListener('DOMContentLoaded', function() {
    const logoutLink = document.querySelector('.logout-link');
    if (logoutLink) {
        // Remove any conflicting transitions
        logoutLink.style.transition = 'none';
        
        // Ensure it looks like a logout button
        logoutLink.style.background = 'linear-gradient(135deg, #f72585, #b5179e)';
        logoutLink.style.color = 'white';
        logoutLink.style.border = '2px solid rgba(255, 255, 255, 0.3)';
    }
});
</script>
</body>
</html>