<?php
session_start();
require_once '../config/database.php';

$db = new Database();
$conn = $db->getConnection();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'];
    $new_password = $_POST['new_password'];
    
    if (!isset($_SESSION['reset_user_id']) || !isset($_SESSION['reset_expiry'])) {
        echo json_encode(['success' => false, 'message' => 'Session expired']);
        exit;
    }
    
    $user_id = $_SESSION['reset_user_id'];
    $expiry = $_SESSION['reset_expiry'];
    
    // Check token and expiry
    if (time() > $expiry) {
        echo json_encode(['success' => false, 'message' => 'Token expired. Please start again.']);
        session_destroy();
        exit;
    }
    
    if (!isset($_SESSION['reset_token_' . $user_id]) || 
        $_SESSION['reset_token_' . $user_id] !== $token) {
        echo json_encode(['success' => false, 'message' => 'Invalid token']);
        exit;
    }
    
    // Update password
    $hashed_password = md5($new_password);
    $sql = "UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $hashed_password, $user_id);
    
    if ($stmt->execute()) {
        // Clear reset session
        unset($_SESSION['reset_token_' . $user_id]);
        unset($_SESSION['reset_user_id']);
        unset($_SESSION['reset_expiry']);
        
        echo json_encode([
            'success' => true,
            'message' => 'Password reset successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to reset password'
        ]);
    }
    
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>