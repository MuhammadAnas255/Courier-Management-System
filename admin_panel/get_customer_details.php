<?php
header('Content-Type: application/json');
include 'config.php';

if (isset($_GET['id'])) {
    $customer_id = intval($_GET['id']);
    
    // Fetch customer details
    $sql = "SELECT * FROM users WHERE id = ? AND user_type = 'customer'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $customer = $result->fetch_assoc();
        
        // Get shipment stats
        $stats_sql = "SELECT 
                COUNT(*) as total_shipments,
                SUM(CASE WHEN current_status = 'delivered' THEN 1 ELSE 0 END) as delivered,
                SUM(CASE WHEN current_status IN ('in_transit', 'at_branch', 'out_for_delivery') THEN 1 ELSE 0 END) as in_progress,
                SUM(CASE WHEN current_status = 'pending' THEN 1 ELSE 0 END) as pending,
                SUM(charges) as total_spent
                FROM couriers 
                WHERE customer_id = ?";
        $stats_stmt = $conn->prepare($stats_sql);
        $stats_stmt->bind_param("i", $customer_id);
        $stats_stmt->execute();
        $stats_result = $stats_stmt->get_result();
        $stats = $stats_result->fetch_assoc();
        
        // Get recent shipments
        $shipments_sql = "SELECT c.*, b1.branch_name as from_branch, b2.branch_name as to_branch 
                         FROM couriers c 
                         LEFT JOIN branches b1 ON c.from_branch_id = b1.id 
                         LEFT JOIN branches b2 ON c.to_branch_id = b2.id 
                         WHERE c.customer_id = ? 
                         ORDER BY c.created_at DESC 
                         LIMIT 5";
        $shipments_stmt = $conn->prepare($shipments_sql);
        $shipments_stmt->bind_param("i", $customer_id);
        $shipments_stmt->execute();
        $shipments_result = $shipments_stmt->get_result();
        $recent_shipments = [];
        while ($row = $shipments_result->fetch_assoc()) {
            $recent_shipments[] = $row;
        }
        
        echo json_encode([
            'status' => 'success',
            'customer' => $customer,
            'stats' => $stats,
            'recent_shipments' => $recent_shipments
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Customer not found']);
    }
    
    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'No customer ID provided']);
}
?>