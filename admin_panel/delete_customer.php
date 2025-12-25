<?php
include 'config.php';

header('Content-Type: application/json');

if (isset($_GET['id'])) {
    $customer_id = intval($_GET['id']);
    
    try {
        // Start transaction
        $conn->begin_transaction();
        
        // 1. First, check if customer exists
        $check_sql = "SELECT id, full_name FROM users WHERE id = ? AND user_type = 'customer'";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("i", $customer_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows == 0) {
            echo json_encode(['status' => 'error', 'message' => 'Customer not found']);
            exit();
        }
        
        // 2. Check if customer has any shipments
        $shipment_sql = "SELECT COUNT(*) as shipment_count FROM couriers WHERE customer_id = ?";
        $shipment_stmt = $conn->prepare($shipment_sql);
        $shipment_stmt->bind_param("i", $customer_id);
        $shipment_stmt->execute();
        $shipment_result = $shipment_stmt->get_result();
        $shipment_data = $shipment_result->fetch_assoc();
        
        if ($shipment_data['shipment_count'] > 0) {
            echo json_encode(['status' => 'error', 'message' => 'Cannot delete customer with existing shipments']);
            exit();
        }
        
        // 3. Check for other foreign key references (sms_notifications, messages, etc.)
        // First delete from activity_log
        $delete_activity_sql = "DELETE FROM activity_log WHERE user_id = ?";
        $delete_activity_stmt = $conn->prepare($delete_activity_sql);
        $delete_activity_stmt->bind_param("i", $customer_id);
        $delete_activity_stmt->execute();
        
        // Delete from sms_notifications
        $delete_sms_sql = "DELETE FROM sms_notifications WHERE sent_by = ?";
        $delete_sms_stmt = $conn->prepare($delete_sms_sql);
        $delete_sms_stmt->bind_param("i", $customer_id);
        $delete_sms_stmt->execute();
        
        // Delete from messages (if exists)
        try {
            $delete_messages_sql = "DELETE FROM messages WHERE sender_id = ? OR receiver_id = ?";
            $delete_messages_stmt = $conn->prepare($delete_messages_sql);
            $delete_messages_stmt->bind_param("ii", $customer_id, $customer_id);
            $delete_messages_stmt->execute();
        } catch (Exception $e) {
            // Ignore if messages table doesn't exist
        }
        
        // Delete from couriers (as created_by or updated_by)
        try {
            $update_couriers_sql = "UPDATE couriers SET created_by = NULL, updated_by = NULL WHERE created_by = ? OR updated_by = ?";
            $update_couriers_stmt = $conn->prepare($update_couriers_sql);
            $update_couriers_stmt->bind_param("ii", $customer_id, $customer_id);
            $update_couriers_stmt->execute();
        } catch (Exception $e) {
            // Ignore error
        }
        
        // 4. Now delete the customer from users table
        $delete_customer_sql = "DELETE FROM users WHERE id = ? AND user_type = 'customer'";
        $delete_customer_stmt = $conn->prepare($delete_customer_sql);
        $delete_customer_stmt->bind_param("i", $customer_id);
        
        if ($delete_customer_stmt->execute()) {
            // Commit transaction
            $conn->commit();
            echo json_encode(['status' => 'success', 'message' => 'Customer deleted successfully']);
        } else {
            // Rollback on error
            $conn->rollback();
            echo json_encode(['status' => 'error', 'message' => 'Error deleting customer: ' . $conn->error]);
        }
        
        // Close statements
        $check_stmt->close();
        $shipment_stmt->close();
        $delete_activity_stmt->close();
        $delete_sms_stmt->close();
        if (isset($delete_messages_stmt)) $delete_messages_stmt->close();
        if (isset($update_couriers_stmt)) $update_couriers_stmt->close();
        $delete_customer_stmt->close();
        
    } catch (Exception $e) {
        // Rollback on any exception
        $conn->rollback();
        echo json_encode(['status' => 'error', 'message' => 'Transaction failed: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'No customer ID provided']);
}
?>