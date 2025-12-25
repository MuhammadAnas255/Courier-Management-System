<?php
session_start();
include('../config.php');

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'agent') {
    echo json_encode(['success' => false, 'error' => 'Access denied']);
    exit();
}

$agent_branch_id = $_SESSION['branch_id'] ?? null;

try {
    $conn = getConnection();
    $today = date('Y-m-d');
    
    // Today's deliveries
    $sql1 = "SELECT COUNT(*) as count FROM couriers 
             WHERE (from_branch_id = ? OR to_branch_id = ?) 
             AND current_status = 'delivered' 
             AND DATE(created_at) = ?";
    $stmt1 = $conn->prepare($sql1);
    $stmt1->bind_param("iis", $agent_branch_id, $agent_branch_id, $today);
    $stmt1->execute();
    $today_deliveries = $stmt1->get_result()->fetch_assoc()['count'];
    
    // Pending delivery
    $sql2 = "SELECT COUNT(*) as count FROM couriers 
             WHERE (from_branch_id = ? OR to_branch_id = ?) 
             AND current_status = 'pending'";
    $stmt2 = $conn->prepare($sql2);
    $stmt2->bind_param("ii", $agent_branch_id, $agent_branch_id);
    $stmt2->execute();
    $pending_delivery = $stmt2->get_result()->fetch_assoc()['count'];
    
    // Out for delivery
    $sql3 = "SELECT COUNT(*) as count FROM couriers 
             WHERE (from_branch_id = ? OR to_branch_id = ?) 
             AND current_status = 'out_for_delivery'";
    $stmt3 = $conn->prepare($sql3);
    $stmt3->bind_param("ii", $agent_branch_id, $agent_branch_id);
    $stmt3->execute();
    $out_for_delivery = $stmt3->get_result()->fetch_assoc()['count'];
    
    // Success rate (delivered/total)
    $sql4 = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN current_status = 'delivered' THEN 1 ELSE 0 END) as delivered
             FROM couriers 
             WHERE (from_branch_id = ? OR to_branch_id = ?)";
    $stmt4 = $conn->prepare($sql4);
    $stmt4->bind_param("ii", $agent_branch_id, $agent_branch_id);
    $stmt4->execute();
    $result4 = $stmt4->get_result()->fetch_assoc();
    
    $total = $result4['total'] ?: 1;
    $delivered = $result4['delivered'] ?: 0;
    $success_rate = round(($delivered / $total) * 100, 2);
    
    echo json_encode([
        'success' => true,
        'today_deliveries' => $today_deliveries,
        'pending_delivery' => $pending_delivery,
        'out_for_delivery' => $out_for_delivery,
        'delivery_success_rate' => $success_rate . '%'
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>