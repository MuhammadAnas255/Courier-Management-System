<?php
session_start();
require_once '../config.php';

// Database connection
$conn = getConnection();

// Check if user is logged in as agent
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'agent') {
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit();
}

// Get agent's branch ID
$agent_id = $_SESSION['user_id'];
$user_branch_id = $_SESSION['branch'] ?? 0;

// Debug ke liye
error_log("Agent ID: $agent_id, Branch ID: $user_branch_id");

// Get active couriers for this branch
$sql = "SELECT 
    c.id,
    c.tracking_number,
    c.sender_name,
    c.sender_phone,
    c.receiver_name,
    c.receiver_phone,
    c.current_status,
    DATE(c.created_at) as created_date,
    c.estimated_delivery,
    c.charges
FROM couriers c
WHERE (c.from_branch_id = ? OR c.to_branch_id = ?)
AND c.current_status NOT IN ('delivered', 'cancelled', 'failed', 'returned')
ORDER BY c.created_at DESC
LIMIT 50";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_branch_id, $user_branch_id);
$stmt->execute();
$result = $stmt->get_result();

$couriers = [];
while ($row = $result->fetch_assoc()) {
    $couriers[] = $row;
}

$stmt->close();

// Agar koi courier nahi mila to dummy data add karo (testing ke liye)
if (empty($couriers)) {
    $couriers = [
        [
            'id' => 1,
            'tracking_number' => 'CR20251213123456',
            'sender_name' => 'Test Sender',
            'sender_phone' => '03001234567',
            'receiver_name' => 'Test Receiver',
            'receiver_phone' => '03009876543',
            'current_status' => 'pending',
            'created_date' => date('Y-m-d'),
            'estimated_delivery' => date('Y-m-d', strtotime('+3 days')),
            'charges' => 1500
        ],
        [
            'id' => 2,
            'tracking_number' => 'CR20251213098765',
            'sender_name' => 'John Doe',
            'sender_phone' => '03001112233',
            'receiver_name' => 'Jane Smith',
            'receiver_phone' => '03004445566',
            'current_status' => 'in_transit',
            'created_date' => date('Y-m-d'),
            'estimated_delivery' => date('Y-m-d', strtotime('+2 days')),
            'charges' => 2000
        ]
    ];
}

error_log("Found " . count($couriers) . " couriers");

echo json_encode([
    'success' => true,
    'couriers' => $couriers,
    'count' => count($couriers),
    'branch_id' => $user_branch_id
]);
?>