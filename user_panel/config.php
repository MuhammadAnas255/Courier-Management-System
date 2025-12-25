<?php
session_start();

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'courier_db');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8mb4");

// Timezone
date_default_timezone_set('Asia/Karachi');

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// User roles constants (matching your database)
define('USER_ADMIN', 'admin');
define('USER_AGENT', 'agent');
define('USER_CUSTOMER', 'customer');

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
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(trim($input)));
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

// Redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

// Redirect if already logged in
function redirectIfLoggedIn() {
    if (isLoggedIn()) {
        if ($_SESSION['user_type'] == USER_ADMIN) {
            header("Location: admin_panel/index.php");
        } elseif ($_SESSION['user_type'] == USER_AGENT) {
            header("Location: agent_panel/index.php");
        } else {
            header("Location: user_panel/index.php");
        }
        exit();
    }
}

// Logout function
function logout() {
    session_destroy();
    header("Location: ../index.php");
    exit();
}
?>