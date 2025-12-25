<?php
session_start();
include '../config.php';

$agent_id = $_GET['id'] ?? 0;

if($agent_id > 0) {
    // Get agent name for notification
    $sql = "SELECT full_name FROM users WHERE id = ? AND user_type = 'agent'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $agent_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows > 0) {
        $agent = $result->fetch_assoc();
        $agent_name = htmlspecialchars($agent['full_name']);
        
        // Soft delete - status inactive karo (ya actual delete karo agar aap chahte hain)
        // Agar permanent delete karna hai to:
        $delete_sql = "DELETE FROM users WHERE id = ? AND user_type = 'agent'";
        // Agar soft delete karna hai to:
        // $delete_sql = "UPDATE users SET status = 'inactive' WHERE id = ?";
        
        $delete_stmt = $conn->prepare($delete_sql);
        $delete_stmt->bind_param("i", $agent_id);
        
        if($delete_stmt->execute()) {
            // Success message ke saath redirect
            $_SESSION['success_message'] = "✅ Agent '$agent_name' deleted successfully!";
        } else {
            $_SESSION['error_message'] = "❌ Error deleting agent!";
        }
        $delete_stmt->close();
    }
    $stmt->close();
}

// Redirect back to dashboard
header("Location: index.php");
exit();
?>