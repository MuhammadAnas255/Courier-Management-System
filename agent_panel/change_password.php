<?php
session_start();
include('../config.php');

// Check authentication
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'agent') {
    die(json_encode(['success' => false, 'message' => 'Unauthorized']));
}

$user_id = $_SESSION['user_id'];

// Get data from POST
$data = json_decode(file_get_contents('php://input'), true);

$current_password = $data['current_password'] ?? '';
$new_password = $data['new_password'] ?? '';

if (empty($current_password) || empty($new_password)) {
    die(json_encode(['success' => false, 'message' => 'All fields are required']));
}

// Database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Connection failed']));
}

// Get current password
$sql = "SELECT password FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Check current password
if (md5($current_password) !== $user['password']) {
    die(json_encode(['success' => false, 'message' => 'Current password is incorrect']));
}

// Update password
$hashed_password = md5($new_password);
$sql = "UPDATE users SET 
        password = ?,
        updated_at = NOW()
        WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $hashed_password, $user_id);

if ($stmt->execute()) {
    // Log activity
    $activity_sql = "INSERT INTO activity_log (user_id, activity_type, description) 
                     VALUES (?, 'password_change', 'Changed password')";
    $activity_stmt = $conn->prepare($activity_sql);
    $activity_stmt->bind_param("i", $user_id);
    $activity_stmt->execute();
    
    echo json_encode(['success' => true, 'message' => 'Password changed successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to change password']);
}

$stmt->close();
$conn->close();
?>