<?php
session_start();

// Database connection
$conn = mysqli_connect("127.0.0.1", "root", "", "courier_db");

if (!$conn) {
    die("Database connection error!");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $full_name = mysqli_real_escape_string($conn, $_POST['agentFullName']);
    $email = mysqli_real_escape_string($conn, $_POST['agentEmail']);
    $phone = mysqli_real_escape_string($conn, $_POST['agentPhone']);
    $branch_id = mysqli_real_escape_string($conn, $_POST['agentBranch']);
    $username = mysqli_real_escape_string($conn, $_POST['agentUsername']);
    $password_input = mysqli_real_escape_string($conn, $_POST['agentPassword']);
    $role = mysqli_real_escape_string($conn, $_POST['agentRole']);
    $status = mysqli_real_escape_string($conn, $_POST['agentStatus']);
    $address = mysqli_real_escape_string($conn, $_POST['agentAddress']);
    
    // Validation
    if (empty($full_name) || empty($email) || empty($phone) || empty($username) || empty($password_input)) {
        $_SESSION['error'] = "All required fields must be filled!";
        header("Location: index.php");
        exit();
    }
    
    // Check existing user
    $check_sql = "SELECT id FROM users WHERE username = '$username' OR email = '$email'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {
        $_SESSION['error'] = "Username or Email already exists!";
        header("Location: index.php");
        exit();
    }
    
    // Hash password
    $hashed_password = md5($password_input);
    
    // Insert into database
    $sql = "INSERT INTO users (username, password, email, full_name, phone, user_type, branch_id, address, city, status, created_at, updated_at) 
            VALUES ('$username', '$hashed_password', '$email', '$full_name', '$phone', 'agent', '$branch_id', '$address', 'Karachi', '$status', NOW(), NOW())";
    
    if (mysqli_query($conn, $sql)) {
        // SUCCESS - SAHI HAI YE
        $_SESSION['success'] = "✅ Agent '$full_name' created successfully!";
        
        // REDIRECT TO INDEX.PH - SAHI HAI YE
        header("Location: index.php");
        exit();
    } else {
        $_SESSION['error'] = "Error: " . mysqli_error($conn);
        header("Location: index.php");
        exit();
    }
}

mysqli_close($conn);
?>