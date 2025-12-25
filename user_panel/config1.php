<?php
// Start session at the VERY BEGINNING
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'courier_db');

// User roles constants
define('USER_ADMIN', 'admin');
define('USER_AGENT', 'agent');
define('USER_CUSTOMER', 'customer');

// Timezone
date_default_timezone_set('Asia/Karachi');

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection function - FIXED VERSION
function getConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        // Don't die, just return false
        error_log("Connection failed: " . $conn->connect_error);
        return false;
    }
    
    $conn->set_charset("utf8mb4");
    return $conn;
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check user type/role
function checkUserRole($requiredRole) {
    if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != $requiredRole) {
        header("Location: ../login.php?error=access_denied");
        exit();
    }
}

// Sanitize input
function sanitize($input) {
    $conn = getConnection();
    if ($conn) {
        return mysqli_real_escape_string($conn, htmlspecialchars(trim($input)));
    }
    return htmlspecialchars(trim($input));
}

// Get user info
function getUserInfo() {
    if (isset($_SESSION['user_id'])) {
        return [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['name'] ?? '',
            'email' => $_SESSION['email'] ?? '',
            'username' => $_SESSION['username'] ?? '',
            'type' => $_SESSION['user_type'] ?? '',
            'branch' => $_SESSION['branch'] ?? '',
            'phone' => $_SESSION['phone'] ?? ''
        ];
    }
    return null;
}
?>