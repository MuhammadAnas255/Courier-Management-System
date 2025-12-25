<?php
session_start();
include 'config.php';

// Set header for JSON response
header('Content-Type: application/json');

// Check if user is logged in
if(!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Please login first']);
    exit();
}

// Get courier ID
$courier_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($courier_id > 0) {
    try {
        // Start transaction
        $conn->begin_transaction();
        
        // First, delete related records
        $sql1 = "DELETE FROM status_history WHERE courier_id = ?";
        $stmt1 = $conn->prepare($sql1);
        $stmt1->bind_param("i", $courier_id);
        $stmt1->execute();
        $stmt1->close();
        
        // Then, delete sms notifications
        $sql2 = "DELETE FROM sms_notifications WHERE courier_id = ?";
        $stmt2 = $conn->prepare($sql2);
        $stmt2->bind_param("i", $courier_id);
        $stmt2->execute();
        $stmt2->close();
        
        // Finally, delete courier
        $sql3 = "DELETE FROM couriers WHERE id = ?";
        $stmt3 = $conn->prepare($sql3);
        $stmt3->bind_param("i", $courier_id);
        
        if($stmt3->execute()) {
            $conn->commit();
            
            // Activity log
            $user_id = $_SESSION['user_id'] ?? 1;
            $activity_sql = "INSERT INTO activity_log (user_id, activity_type, description) 
                           VALUES ($user_id, 'delete', 'Deleted courier ID: $courier_id')";
            $conn->query($activity_sql);
            
            echo json_encode([
                'status' => 'success', 
                'message' => 'Courier deleted successfully!',
                'courier_id' => $courier_id
            ]);
        } else {
            $conn->rollback();
            echo json_encode(['status' => 'error', 'message' => 'Error deleting courier!']);
        }
        
        $stmt3->close();
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid courier ID!']);
}

$conn->close();
?>