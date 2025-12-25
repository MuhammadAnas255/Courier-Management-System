<?php
session_start();
require_once '../config.php';

// Error reporting ON
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get user branch from session
$user_id = $_SESSION['user_id'] ?? 0;
$user_branch = $_SESSION['branch'] ?? 0;

// Debug
error_log("Delivery Couriers: User ID=$user_id, Branch=$user_branch");

$conn = getConnection();

// Get active couriers for this branch only
$sql = "SELECT 
    c.id,
    c.tracking_number,
    c.sender_name,
    c.sender_phone,
    c.receiver_name,
    c.receiver_phone,
    c.current_status,
    c.charges,
    DATE(c.created_at) as created_date
FROM couriers c
WHERE (c.from_branch_id = ? OR c.to_branch_id = ?)
AND c.current_status IN ('pending', 'in_transit', 'out_for_delivery', 'at_branch')
ORDER BY c.created_at DESC
LIMIT 50";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_branch, $user_branch);
$stmt->execute();
$result = $stmt->get_result();

$couriers = [];
while($row = $result->fetch_assoc()) {
    $couriers[] = [
        'tracking_number' => $row['tracking_number'],
        'sender_name' => $row['sender_name'],
        'sender_phone' => $row['sender_phone'],
        'receiver_name' => $row['receiver_name'],
        'receiver_phone' => $row['receiver_phone'],
        'current_status' => $row['current_status'],
        'status_text' => getStatusText($row['current_status']),
        'created_date' => $row['created_date']
    ];
}

// Helper function
function getStatusText($status) {
    $statusMap = [
        'pending' => 'Pending',
        'in_transit' => 'In Transit',
        'out_for_delivery' => 'Out for Delivery',
        'at_branch' => 'At Branch',
        'delivered' => 'Delivered',
        'failed' => 'Failed'
    ];
    return $statusMap[$status] ?? ucfirst(str_replace('_', ' ', $status));
}

header('Content-Type: application/json');
echo json_encode([
    'success' => true,
    'couriers' => $couriers,
    'count' => count($couriers),
    'branch_id' => $user_branch
]);
?>