<?php
session_start();
require_once '../config.php';

// Check authentication
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$tracking_number = $_GET['tracking'] ?? '';

if (empty($tracking_number)) {
    echo json_encode(['success' => false, 'message' => 'Tracking number required']);
    exit();
}

// Fetch courier details
$sql = "SELECT 
            c.*,
            b1.branch_name as from_branch_name,
            b2.branch_name as to_branch_name,
            b1.city as from_city,
            b2.city as to_city,
            u1.full_name as agent_name,
            u2.full_name as customer_name
        FROM couriers c
        LEFT JOIN branches b1 ON c.from_branch_id = b1.id
        LEFT JOIN branches b2 ON c.to_branch_id = b2.id
        LEFT JOIN users u1 ON c.assigned_agent_id = u1.id
        LEFT JOIN users u2 ON c.customer_id = u2.id
        WHERE c.tracking_number = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $tracking_number);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $courier = $result->fetch_assoc();
    echo json_encode(['success' => true, 'data' => $courier]);
} else {
    echo json_encode(['success' => false, 'message' => 'Courier not found']);
}

$stmt->close();
$conn->close();
?>