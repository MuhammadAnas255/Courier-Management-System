<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "courier_db";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed']));
}

// Check authentication
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'agent') {
    die(json_encode(['success' => false, 'message' => 'Unauthorized']));
}

// Get JSON data
$input = json_decode(file_get_contents('php://input'), true);

$courier_id = $conn->real_escape_string($input['courier_id']);
$current_status = $conn->real_escape_string($input['current_status']);
$payment_status = $conn->real_escape_string($input['payment_status']);
$estimated_delivery = $conn->real_escape_string($input['estimated_delivery']);
$charges = floatval($input['charges']);
$weight = floatval($input['weight']);
$package_type = $conn->real_escape_string($input['package_type']);
$notes = $conn->real_escape_string($input['notes'] ?? '');
$user_id = $_SESSION['user_id'];

// Start transaction
$conn->begin_transaction();

try {
    // Get old status
    $old_sql = "SELECT current_status FROM couriers WHERE id = '$courier_id'";
    $old_result = $conn->query($old_sql);
    $old_data = $old_result->fetch_assoc();
    $old_status = $old_data['current_status'];
    
    // Update courier
    $update_sql = "UPDATE couriers SET 
                  current_status = '$current_status',
                  payment_status = '$payment_status',
                  estimated_delivery = '$estimated_delivery',
                  charges = '$charges',
                  weight = '$weight',
                  package_type = '$package_type',
                  updated_by = '$user_id',
                  updated_at = NOW()
                  WHERE id = '$courier_id'";
    
    if ($conn->query($update_sql)) {
        // Add to status history if status changed
        if ($old_status != $current_status) {
            $history_desc = "Status changed from $old_status to $current_status";
            if (!empty($notes)) {
                $history_desc .= ". Note: $notes";
            }
            
            $history_sql = "INSERT INTO status_history (courier_id, status, description, updated_by) 
                           VALUES ('$courier_id', '$current_status', '$history_desc', '$user_id')";
            $conn->query($history_sql);
        }
        
        // Log activity
        $activity_sql = "INSERT INTO activity_log (user_id, activity_type, description) 
                        VALUES ('$user_id', 'update', 'Updated courier ID: $courier_id')";
        $conn->query($activity_sql);
        
        $conn->commit();
        echo json_encode(['success' => true, 'message' => 'Courier updated successfully']);
    } else {
        throw new Exception("Update failed: " . $conn->error);
    }
    
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conn->close();
?>