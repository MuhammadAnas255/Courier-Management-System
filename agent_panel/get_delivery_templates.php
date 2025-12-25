<?php
session_start();
include('../config.php');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Access denied']);
    exit();
}

try {
    $conn = getConnection();
    
    // Get SMS templates from database
    $sql = "SELECT id, template_name, message_type, message 
            FROM sms_templates 
            WHERE status = 'active'
            ORDER BY id";
    
    $result = $conn->query($sql);
    $templates = [];
    
    while ($row = $result->fetch_assoc()) {
        $templates[] = [
            'id' => $row['id'],
            'name' => $row['template_name'],
            'type' => $row['message_type'],
            'message' => $row['message']
        ];
    }
    
    echo json_encode([
        'success' => true,
        'templates' => $templates
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>