<?php
session_start();
require_once '../config/database.php';

$db = new Database();
$conn = $db->getConnection();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    
    // Check if email exists in users table
    $sql = "SELECT id, email, security_question FROM users WHERE email = ? AND user_type = 'customer'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        echo json_encode([
            'success' => true,
            'user_id' => $user['id'],
            'question' => $user['security_question'] ?: 'No security question found',
            'message' => 'Email verified successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Email not found in our system'
        ]);
    }
    
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>