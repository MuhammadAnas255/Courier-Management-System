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

$full_name = $data['full_name'] ?? '';
$email = $data['email'] ?? '';
$phone = $data['phone'] ?? '';

if (empty($full_name) || empty($email)) {
    die(json_encode(['success' => false, 'message' => 'Name and email are required']));
}

// Database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Connection failed']));
}

// Check if email already exists
$check_sql = "SELECT id FROM users WHERE email = ? AND id != ?";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("si", $email, $user_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    die(json_encode(['success' => false, 'message' => 'Email already exists']));
}
$check_stmt->close();

// Update user profile
$sql = "UPDATE users SET 
        full_name = ?,
        email = ?,
        phone = ?,
        updated_at = NOW()
        WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssi", $full_name, $email, $phone, $user_id);

if ($stmt->execute()) {
    // Update session
    $_SESSION['name'] = $full_name;
    $_SESSION['email'] = $email;
    
    // Log activity
    $activity_sql = "INSERT INTO activity_log (user_id, activity_type, description) 
                     VALUES (?, 'update', 'Updated profile information')";
    $activity_stmt = $conn->prepare($activity_sql);
    $activity_stmt->bind_param("i", $user_id);
    $activity_stmt->execute();
    
    echo json_encode(['success' => true, 'message' => 'Profile updated successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update profile']);
}

$stmt->close();
$conn->close();
?>