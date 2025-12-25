<?php
session_start();
include('../config.php');

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'agent') {
    echo json_encode(['success' => false, 'error' => 'Access denied']);
    exit();
}

$agent_id = $_SESSION['user_id'];

try {
    $conn = getConnection();
    
    // Get SMS history for this agent (last 20)
    $sql = "SELECT 
                id,
                recipient_phone,
                recipient_name,
                message,
                message_type,
                status,
                sent_at,
                created_at
            FROM sms_notifications 
            WHERE created_by = ?
            ORDER BY created_at DESC 
            LIMIT 20";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $agent_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $history = [];
    while ($row = $result->fetch_assoc()) {
        $history[] = [
            'id' => $row['id'],
            'recipient_phone' => $row['recipient_phone'],
            'recipient_name' => $row['recipient_name'] ?: 'Customer',
            'message' => substr($row['message'], 0, 50) . (strlen($row['message']) > 50 ? '...' : ''),
            'message_type' => $row['message_type'],
            'status' => $row['status'],
            'sent_at' => $row['sent_at'] ? date('Y-m-d H:i', strtotime($row['sent_at'])) : 'Pending',
            'created_at' => date('Y-m-d H:i', strtotime($row['created_at']))
        ];
    }
    
    echo json_encode([
        'success' => true,
        'history' => $history,
        'count' => count($history)
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>