<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'courier_db');

// Start session
session_start();

// Error reporting - production ke liye off karein
error_reporting(0);
ini_set('display_errors', 0);

// Function to sanitize input
function sanitize($input, $conn) {
    return mysqli_real_escape_string($conn, trim($input));
}

// Connect to database
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'errors' => ['Database connection failed']]);
    exit();
}

// Set charset
$conn->set_charset("utf8");

// Set content type to JSON
header('Content-Type: application/json');

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect and sanitize form data
    $firstName = sanitize($_POST['firstName'] ?? '', $conn);
    $lastName = sanitize($_POST['lastName'] ?? '', $conn);
    $email = sanitize($_POST['email'] ?? '', $conn);
    $phone = sanitize($_POST['phone'] ?? '', $conn);
    $address = sanitize($_POST['address'] ?? '', $conn);
    $username = sanitize($_POST['username'] ?? '', $conn);
    $password = $_POST['password'] ?? ''; // Raw password
    $confirmPassword = $_POST['confirmPassword'] ?? '';
    $securityQuestion = sanitize($_POST['securityQuestion'] ?? '', $conn);
    $securityAnswer = sanitize($_POST['securityAnswer'] ?? '', $conn);
    $terms = isset($_POST['terms']) ? true : false;
    
    // Validate required fields
    $errors = [];
    
    if (empty($firstName)) $errors[] = "First name is required";
    if (empty($lastName)) $errors[] = "Last name is required";
    if (empty($email)) $errors[] = "Email is required";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format";
    if (empty($phone)) $errors[] = "Phone number is required";
    if (empty($address)) $errors[] = "Address is required";
    if (empty($username)) $errors[] = "Username is required";
    if (empty($password)) $errors[] = "Password is required";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters";
    if ($password !== $confirmPassword) $errors[] = "Passwords do not match";
    if (empty($securityQuestion)) $errors[] = "Security question is required";
    if (empty($securityAnswer)) $errors[] = "Security answer is required";
    if (!$terms) $errors[] = "You must agree to the terms and conditions";
    
    // Check if email already exists
    if (empty($errors)) {
        $checkEmail = "SELECT id FROM users WHERE email = ?";
        $stmt = $conn->prepare($checkEmail);
        if ($stmt) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();
            
            if ($stmt->num_rows > 0) {
                $errors[] = "Email already registered. Please use another email.";
            }
            $stmt->close();
        }
    }
    
    // Check if username already exists
    if (empty($errors)) {
        $checkUsername = "SELECT id FROM users WHERE username = ?";
        $stmt = $conn->prepare($checkUsername);
        if ($stmt) {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->store_result();
            
            if ($stmt->num_rows > 0) {
                $errors[] = "Username already taken. Please choose another.";
            }
            $stmt->close();
        }
    }
    
    // If no errors, insert user
    if (empty($errors)) {
        // Hash password (MD5 - same as existing users)
        $hashedPassword = md5($password);
        
        // Hash security answer (optional but recommended)
        $hashedSecurityAnswer = md5($securityAnswer);
        // OR store plain (less secure): $hashedSecurityAnswer = $securityAnswer;
        
        // Generate full name
        $fullName = $firstName . ' ' . $lastName;
        
        // Set default values - CUSTOMER HI BANEGA
        $userType = 'customer';
        $status = 'active';
        $city = 'Karachi'; // Default city
        
        // Prepare SQL query with SECURITY QUESTION
        $sql = "INSERT INTO users (
            username, 
            password, 
            email, 
            full_name, 
            phone, 
            address, 
            city, 
            user_type, 
            status, 
            security_question, 
            security_answer,
            created_at, 
            updated_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";
        
        $stmt = $conn->prepare($sql);
        
        if ($stmt) {
            $stmt->bind_param(
                "sssssssssss", 
                $username, 
                $hashedPassword, 
                $email, 
                $fullName, 
                $phone, 
                $address, 
                $city, 
                $userType, 
                $status,
                $securityQuestion,
                $hashedSecurityAnswer  // OR $securityAnswer for plain text
            );
            
            if ($stmt->execute()) {
                // Registration successful - return JSON
                echo json_encode([
                    'success' => true,
                    'message' => 'Registration successful! Redirecting to login...'
                ]);
            } else {
                $errors[] = "Database error: " . $stmt->error;
                echo json_encode([
                    'success' => false,
                    'errors' => $errors
                ]);
            }
            $stmt->close();
        } else {
            $errors[] = "Database prepare error: " . $conn->error;
            echo json_encode([
                'success' => false,
                'errors' => $errors
            ]);
        }
    } else {
        // Return errors as JSON
        echo json_encode([
            'success' => false,
            'errors' => $errors
        ]);
    }
    
    $conn->close();
    
} else {
    // If not POST request
    echo json_encode([
        'success' => false,
        'errors' => ['Invalid request method']
    ]);
}
?>