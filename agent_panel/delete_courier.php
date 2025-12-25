<?php
session_start();
require_once '../config.php';

// Check authentication
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'agent') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$courier_id = $_GET['id'] ?? 0;
$user_id = $_SESSION['user_id'];

if (empty($courier_id)) {
    echo json_encode(['success' => false, 'message' => 'Courier ID required']);
    exit();
}

// Start transaction
$conn->begin_transaction();

try {
    // Get tracking number for notification
    $tracking_sql = "SELECT tracking_number FROM couriers WHERE id = ?";
    $stmt = $conn->prepare($tracking_sql);
    $stmt->bind_param("i", $courier_id);
    $stmt->execute();
    $tracking_result = $stmt->get_result();
    $tracking_data = $tracking_result->fetch_assoc();
    $tracking_number = $tracking_data['tracking_number'] ?? '';
    $stmt->close();
    
    // First delete from status_history
    $conn->query("DELETE FROM status_history WHERE courier_id = '$courier_id'");
    
    // Then delete from couriers
    $delete_sql = "DELETE FROM couriers WHERE id = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("i", $courier_id);
    
    if ($stmt->execute()) {
        // Log activity
        $activity_sql = "INSERT INTO activity_log (user_id, activity_type, description) 
                        VALUES (?, 'delete', ?)";
        $activity_desc = "Deleted courier ID: $courier_id (Tracking: $tracking_number)";
        $activity_stmt = $conn->prepare($activity_sql);
        $activity_stmt->bind_param("is", $user_id, $activity_desc);
        $activity_stmt->execute();
        $activity_stmt->close();
        
        $conn->commit();
        echo json_encode(['success' => true, 'message' => 'Courier deleted successfully']);
    } else {
        throw new Exception("Delete failed");
    }
    
    $stmt->close();
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Error deleting courier: ' . $e->getMessage()]);
}

$conn->close();
?>