<?php
// Debugging ke liye
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

// Database connection
$conn = new mysqli('localhost', 'root', '', 'courier_db');

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $conn->connect_error]);
    exit;
}

// Get POST data
$input = file_get_contents('php://input');
error_log("Received data: " . $input);
$data = json_decode($input, true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'No data received or JSON decode failed']);
    exit;
}

// Debug log
error_log("User Type: " . ($data['user_type'] ?? 'not set'));
error_log("Username: " . ($data['username'] ?? 'not set'));
error_log("Email: " . ($data['email'] ?? 'not set'));

// Check user type and validate
if (isset($data['user_type'])) {
    $userType = $data['user_type'];
    $response = null;
    
    if ($userType === 'admin') {
        $username = $data['username'] ?? '';
        $password = $data['password'] ?? '';
        
        // MD5 use karo
        $hashedPassword = md5($password);
        
        $sql = "SELECT * FROM users WHERE username = ? AND password = ? AND user_type = 'admin' AND status = 'active'";
        error_log("Admin SQL: " . $sql);
        error_log("Admin Username: " . $username);
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $username, $hashedPassword);
        
    } else if ($userType === 'agent') {
        $username = $data['username'] ?? '';
        $password = $data['password'] ?? '';
        $branch_id = isset($data['branch_id']) ? intval($data['branch_id']) : 0;
        
        error_log("Agent Login Attempt:");
        error_log("Username: " . $username);
        error_log("Branch ID: " . $branch_id);
        
        // MD5 use karo
        $hashedPassword = md5($password);
        
        // First check if branch exists and is active
        if ($branch_id > 0) {
            $branchCheck = $conn->prepare("SELECT id, branch_name FROM branches WHERE id = ? AND status = 'active'");
            $branchCheck->bind_param("i", $branch_id);
            $branchCheck->execute();
            $branchResult = $branchCheck->get_result();
            
            if ($branchResult->num_rows == 0) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Selected branch is not active or does not exist.'
                ]);
                exit;
            }
        }
        
        // Check agent credentials
        $sql = "SELECT u.*, b.branch_name, b.city as branch_city 
                FROM users u 
                LEFT JOIN branches b ON u.branch_id = b.id 
                WHERE u.username = ? AND u.password = ? 
                AND u.user_type = 'agent' 
                AND u.status = 'active'";
        
        // Agar branch_id provided hai to usko bhi check karo
        if ($branch_id > 0) {
            $sql .= " AND u.branch_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssi", $username, $hashedPassword, $branch_id);
        } else {
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $username, $hashedPassword);
        }
        
        error_log("Agent SQL: " . $sql);
        
    } else if ($userType === 'customer') {
        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';
        
        // MD5 use karo
        $hashedPassword = md5($password);
        
        error_log("Customer Login Attempt:");
        error_log("Email: " . $email);
        error_log("Password (md5): " . $hashedPassword);
        
        // Pehle check karo table structure
        $checkTable = $conn->query("SHOW COLUMNS FROM users LIKE 'user_type'");
        $tableInfo = $checkTable->fetch_assoc();
        error_log("Table structure: " . print_r($tableInfo, true));
        
        // Check karo kya users exist karte hain
        $checkUser = $conn->query("SELECT COUNT(*) as count FROM users WHERE user_type = 'customer'");
        $userCount = $checkUser->fetch_assoc();
        error_log("Total customers in DB: " . $userCount['count']);
        
        $sql = "SELECT * FROM users WHERE email = ? AND password = ? AND user_type = 'customer' AND status = 'active'";
        error_log("Customer SQL: " . $sql);
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $email, $hashedPassword);
        
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid user type']);
        exit;
    }
    
    // Execute query
    $stmt->execute();
    $result = $stmt->get_result();
    
    error_log("Rows found: " . $result->num_rows);
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        error_log("User found: " . print_r($user, true));
        
        // Start session
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_type'] = $user['user_type'];
        $_SESSION['full_name'] = $user['full_name'] ?? '';
        $_SESSION['branch_id'] = $user['branch_id'] ?? null;
        $_SESSION['branch_name'] = $user['branch_name'] ?? null;
        $_SESSION['username'] = $user['username'] ?? $user['email'];
        $_SESSION['email'] = $user['email'];
        
        // Log login activity
        $logSql = "INSERT INTO activity_log (user_id, activity_type, description, ip_address, user_agent) 
                   VALUES (?, 'login', 'User logged in successfully', ?, ?)";
        $logStmt = $conn->prepare($logSql);
        $ip = $_SERVER['REMOTE_ADDR'];
        $agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
        $logStmt->bind_param("iss", $user['id'], $ip, $agent);
        $logStmt->execute();
        
        echo json_encode([
            'success' => true,
            'message' => 'Login successful!',
            'user_type' => $user['user_type'],
            'user_name' => $user['full_name'] ?? $user['username'],
            'branch_name' => $user['branch_name'] ?? 'Not Assigned'
        ]);
        
    } else {
        // Agar user nahi mila to debug karo
        error_log("Login failed for user_type: " . $userType);
        
        // Query check karne ke liye
        if ($userType === 'customer') {
            // Check karo kya email exist karta hai
            $checkEmail = $conn->prepare("SELECT * FROM users WHERE email = ?");
            $checkEmail->bind_param("s", $email);
            $checkEmail->execute();
            $emailResult = $checkEmail->get_result();
            
            if ($emailResult->num_rows > 0) {
                error_log("Email exists but password wrong or status inactive");
                $message = 'Incorrect password or account inactive.';
            } else {
                error_log("Email not found in database");
                $message = 'Email not registered.';
            }
        } else if ($userType === 'agent') {
            // Check karo kya username exist karta hai
            $checkUser = $conn->prepare("SELECT * FROM users WHERE username = ? AND user_type = 'agent'");
            $checkUser->bind_param("s", $username);
            $checkUser->execute();
            $userResult = $checkUser->get_result();
            
            if ($userResult->num_rows > 0) {
                error_log("Username exists but password wrong or status inactive");
                $message = 'Incorrect password or account inactive.';
            } else {
                error_log("Username not found for agents");
                $message = 'Agent ID not found.';
            }
        } else {
            $message = 'Invalid credentials. Please try again.';
        }
        
        echo json_encode([
            'success' => false,
            'message' => $message
        ]);
    }
    
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'No user type specified']);
}

$conn->close();
?>