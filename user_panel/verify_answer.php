<?php
session_start();
require_once '../config/database.php';

$db = new Database();
$conn = $db->getConnection();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = intval($_POST['user_id']);
    $answer = $_POST['answer'];
    
    // Get user's security answer
    $sql = "SELECT security_answer FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $hashedAnswer = md5($answer);
        
        // Compare answers (MD5 hash comparison)
        if ($hashedAnswer === $user['security_answer']) {
            // Create verification token
            $token = bin2hex(random_bytes(32));
            $_SESSION['reset_token_' . $user_id] = $token;
            $_SESSION['reset_user_id'] = $user_id;
            $_SESSION['reset_expiry'] = time() + 3600; // 1 hour expiry
            
            echo json_encode([
                'success' => true,
                'token' => $token,
                'message' => 'Security answer verified'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Incorrect security answer'
            ]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'User not found']);
    }
    
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>