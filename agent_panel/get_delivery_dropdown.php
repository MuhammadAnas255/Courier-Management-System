<?php
session_start();
include('../config.php');

// Check if user is logged in and is agent
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'agent') {
    echo json_encode(['success' => false, 'error' => 'Access denied']);
    exit();
}

$agent_id = $_SESSION['user_id'];
$agent_branch_id = $_SESSION['branch_id'] ?? null;

if (!$agent_branch_id) {
    echo json_encode(['success' => false, 'error' => 'Branch not assigned']);
    exit();
}

try {
    $conn = getConnection();
    
    // Get active couriers for this agent's branch
    $sql = "SELECT 
                c.id,
                c.tracking_number,
                c.sender_name,
                c.sender_phone,
                c.receiver_name,
                c.receiver_phone,
                c.current_status,
                c.from_branch_id,
                c.to_branch_id,
                b1.branch_name as from_branch_name,
                b2.branch_name as to_branch_name,
                CASE 
                    WHEN c.current_status = 'delivered' THEN 'Delivered ✅'
                    WHEN c.current_status = 'in_transit' THEN 'In Transit 🚚'
                    WHEN c.current_status = 'out_for_delivery' THEN 'Out for Delivery 🚚'
                    WHEN c.current_status = 'pending' THEN 'Pending 📝'
                    WHEN c.current_status = 'at_branch' THEN 'At Branch 🏢'
                    WHEN c.current_status = 'failed' THEN 'Failed ❌'
                    WHEN c.current_status = 'cancelled' THEN 'Cancelled 🚫'
                    ELSE c.current_status
                END as status_text
            FROM couriers c
            LEFT JOIN branches b1 ON c.from_branch_id = b1.id
            LEFT JOIN branches b2 ON c.to_branch_id = b2.id
            WHERE (c.from_branch_id = ? OR c.to_branch_id = ?)
            AND c.current_status NOT IN ('cancelled', 'returned')
            ORDER BY c.created_at DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $agent_branch_id, $agent_branch_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $couriers = [];
    while ($row = $result->fetch_assoc()) {
        $couriers[] = [
            'tracking_number' => $row['tracking_number'],
            'sender_name' => $row['sender_name'],
            'sender_phone' => $row['sender_phone'],
            'receiver_name' => $row['receiver_name'],
            'receiver_phone' => $row['receiver_phone'],
            'current_status' => $row['current_status'],
            'status_text' => $row['status_text'],
            'from_branch' => $row['from_branch_name'],
            'to_branch' => $row['to_branch_name'],
            'display_text' => "#{$row['tracking_number']} - {$row['sender_name']} to {$row['receiver_name']} ({$row['status_text']})"
        ];
    }
    
    echo json_encode([
        'success' => true,
        'couriers' => $couriers,
        'count' => count($couriers)
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>