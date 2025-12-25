<?php
session_start();
include('../config.php');

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'agent') {
    echo json_encode(['success' => false, 'error' => 'Access denied']);
    exit();
}

$agent_id = $_SESSION['user_id'];
$agent_branch_id = $_SESSION['branch_id'] ?? null;

// Get POST data
$tracking_number = $_POST['tracking_number'] ?? '';
$delivery_status = $_POST['delivery_status'] ?? '';
$delivery_message = $_POST['delivery_message'] ?? '';
$send_to_sender = $_POST['send_to_sender'] ?? '0';
$send_to_receiver = $_POST['send_to_receiver'] ?? '0';

if (!$tracking_number || !$delivery_status) {
    echo json_encode(['success' => false, 'error' => 'Missing required fields']);
    exit();
}

try {
    $conn = getConnection();
    
    // Get courier details
    $sql = "SELECT 
                c.*,
                b1.branch_name as from_branch,
                b2.branch_name as to_branch
            FROM couriers c
            LEFT JOIN branches b1 ON c.from_branch_id = b1.id
            LEFT JOIN branches b2 ON c.to_branch_id = b2.id
            WHERE c.tracking_number = ? 
            AND (c.from_branch_id = ? OR c.to_branch_id = ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sii", $tracking_number, $agent_branch_id, $agent_branch_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'error' => 'Courier not found']);
        exit();
    }
    
    $courier = $result->fetch_assoc();
    $responses = [];
    
    // Prepare SMS message
    if (empty($delivery_message)) {
        $message = generateMessage($courier, $delivery_status);
    } else {
        $message = $delivery_message;
    }
    
    // Send to sender if selected
    if ($send_to_sender === '1' && !empty($courier['sender_phone'])) {
        $sender_sms = saveSmsToDatabase(
            $courier['sender_phone'],
            $courier['sender_name'],
            $message,
            $delivery_status,
            $tracking_number,
            $agent_id
        );
        $responses[] = [
            'recipient' => 'Sender: ' . $courier['sender_name'],
            'phone' => $courier['sender_phone'],
            'success' => $sender_sms
        ];
    }
    
    // Send to receiver if selected
    if ($send_to_receiver === '1' && !empty($courier['receiver_phone'])) {
        $receiver_sms = saveSmsToDatabase(
            $courier['receiver_phone'],
            $courier['receiver_name'],
            $message,
            $delivery_status,
            $tracking_number,
            $agent_id
        );
        $responses[] = [
            'recipient' => 'Receiver: ' . $courier['receiver_name'],
            'phone' => $courier['receiver_phone'],
            'success' => $receiver_sms
        ];
    }
    
    // Log activity
    $activity_desc = "Sent delivery SMS for tracking: $tracking_number (Status: $delivery_status)";
    logActivity($agent_id, 'sms', $activity_desc, $_SERVER['REMOTE_ADDR'] ?? '');
    
    echo json_encode([
        'success' => true,
        'message' => 'SMS sent successfully',
        'tracking_number' => $tracking_number,
        'status' => $delivery_status,
        'responses' => $responses
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

// Helper function to generate message
function generateMessage($courier, $status) {
    $templates = [
        'out_for_delivery' => "Dear Customer,\n\nYour courier #{$courier['tracking_number']} is out for delivery today. Please keep your phone handy.\n\nDelivery time: 10 AM - 6 PM\n\n- CourierPro",
        'delivered' => "Dear Customer,\n\nGreat news! Your courier #{$courier['tracking_number']} has been successfully delivered to the recipient.\n\nThank you for using CourierPro services!\n\n- CourierPro",
        'in_transit' => "Dear Customer,\n\nYour courier #{$courier['tracking_number']} is in transit to the destination branch. Expected arrival: within 24-48 hours.\n\n- CourierPro",
        'delay' => "Dear Customer,\n\nWe regret to inform you that your courier #{$courier['tracking_number']} is experiencing a slight delay due to unforeseen circumstances. We'll update you as soon as it's back on track.\n\n- CourierPro",
        'failed' => "Dear Customer,\n\nDelivery attempt failed for courier #{$courier['tracking_number']}. We will try again tomorrow.\n\n- CourierPro"
    ];
    
    return $templates[$status] ?? "Update for courier #{$courier['tracking_number']}: {$status}\n\n- CourierPro";
}

// Helper function to save SMS to database
function saveSmsToDatabase($phone, $name, $message, $type, $tracking, $agent_id) {
    global $conn;
    
    try {
        $sql = "INSERT INTO sms_notifications 
                (recipient_phone, recipient_name, message, message_type, status, sent_by, created_by) 
                VALUES (?, ?, ?, ?, 'sent', ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssii", 
            $phone, 
            $name, 
            $message, 
            $type, 
            $agent_id,
            $agent_id
        );
        
        return $stmt->execute();
    } catch (Exception $e) {
        return false;
    }
}

// Helper function to log activity
function logActivity($user_id, $type, $description, $ip) {
    global $conn;
    
    try {
        $sql = "INSERT INTO activity_log (user_id, activity_type, description, ip_address) 
                VALUES (?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isss", $user_id, $type, $description, $ip);
        $stmt->execute();
    } catch (Exception $e) {
        // Silent fail for logging
    }
}
?>