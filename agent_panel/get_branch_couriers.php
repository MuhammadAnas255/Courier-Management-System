<?php
session_start();
require_once '../config.php';

// Debug mode ON
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get user ID and branch from session
$user_id = $_SESSION['user_id'] ?? 0;
$branch_id = $_SESSION['branch'] ?? 0;

// Log for debugging
error_log("Branch Couriers Request - User: $user_id, Branch: $branch_id");

if (!$branch_id) {
    echo json_encode([
        'success' => false,
        'error' => 'Branch ID not found in session. Please login again.',
        'branch_id' => $branch_id
    ]);
    exit;
}

$conn = getConnection();

// 1. FIRST, Get branch name for display
$branch_sql = "SELECT branch_name, city, area FROM branches WHERE id = ?";
$stmt = $conn->prepare($branch_sql);
$stmt->bind_param("i", $branch_id);
$stmt->execute();
$branch_result = $stmt->get_result();

if ($branch_result->num_rows === 0) {
    echo json_encode(['success' => false, 'error' => 'Branch not found']);
    exit;
}

$branch_info = $branch_result->fetch_assoc();

// 2. Get ALL couriers for this branch (from OR to branch)
$couriers_sql = "SELECT 
    c.id,
    c.tracking_number,
    c.sender_name,
    c.sender_phone,
    c.receiver_name,
    c.receiver_phone,
    c.current_status,
    c.package_type,
    c.weight,
    c.charges,
    DATE(c.created_at) as created_date,
    DATE(c.estimated_delivery) as estimated_delivery,
    b1.branch_name as from_branch,
    b2.branch_name as to_branch
FROM couriers c
LEFT JOIN branches b1 ON c.from_branch_id = b1.id
LEFT JOIN branches b2 ON c.to_branch_id = b2.id
WHERE (c.from_branch_id = ? OR c.to_branch_id = ?)
AND c.current_status NOT IN ('cancelled')
ORDER BY c.created_at DESC
LIMIT 100";

$stmt = $conn->prepare($couriers_sql);
$stmt->bind_param("ii", $branch_id, $branch_id);
$stmt->execute();
$result = $stmt->get_result();

$couriers = [];
while($row = $result->fetch_assoc()) {
    // Get status display text
    $status_text = getStatusDisplay($row['current_status']);
    
    $couriers[] = [
        'id' => $row['id'],
        'tracking_number' => $row['tracking_number'],
        'sender_name' => $row['sender_name'],
        'sender_phone' => $row['sender_phone'],
        'receiver_name' => $row['receiver_name'],
        'receiver_phone' => $row['receiver_phone'],
        'current_status' => $row['current_status'],
        'status_display' => $status_text,
        'package_type' => $row['package_type'],
        'weight' => $row['weight'],
        'charges' => $row['charges'],
        'created_date' => $row['created_date'],
        'estimated_delivery' => $row['estimated_delivery'],
        'from_branch' => $row['from_branch'],
        'to_branch' => $row['to_branch']
    ];
}

// 3. Get branch statistics
$stats_sql = "SELECT 
    COUNT(*) as total_last_30,
    SUM(CASE WHEN current_status = 'delivered' THEN 1 ELSE 0 END) as delivered_last_30,
    SUM(CASE WHEN current_status IN ('in_transit', 'out_for_delivery') THEN 1 ELSE 0 END) as in_transit,
    SUM(CASE WHEN current_status = 'pending' THEN 1 ELSE 0 END) as pending
FROM couriers 
WHERE (from_branch_id = ? OR to_branch_id = ?)
AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";

$stmt = $conn->prepare($stats_sql);
$stmt->bind_param("ii", $branch_id, $branch_id);
$stmt->execute();
$stats_result = $stmt->get_result();
$stats = $stats_result->fetch_assoc();

// 4. Get daily stats for chart (last 7 days)
$daily_sql = "SELECT 
    DATE(created_at) as date,
    COUNT(*) as daily_count,
    SUM(CASE WHEN current_status = 'delivered' THEN 1 ELSE 0 END) as daily_delivered
FROM couriers 
WHERE (from_branch_id = ? OR to_branch_id = ?)
AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
GROUP BY DATE(created_at)
ORDER BY date ASC";

$stmt = $conn->prepare($daily_sql);
$stmt->bind_param("ii", $branch_id, $branch_id);
$stmt->execute();
$daily_result = $stmt->get_result();

$daily_stats = [];
while($row = $daily_result->fetch_assoc()) {
    $daily_stats[] = [
        'date' => $row['date'],
        'daily_count' => (int)$row['daily_count'],
        'daily_delivered' => (int)$row['daily_delivered']
    ];
}

header('Content-Type: application/json');
echo json_encode([
    'success' => true,
    'branch_info' => $branch_info,
    'couriers' => $couriers,
    'couriers_count' => count($couriers),
    'stats' => $stats,
    'daily_stats' => $daily_stats,
    'branch_id' => $branch_id
]);

// Helper function
function getStatusDisplay($status) {
    $status_map = [
        'pending' => '📝 Pending',
        'collected' => '📦 Collected',
        'in_transit' => '🚚 In Transit',
        'at_branch' => '🏢 At Branch',
        'out_for_delivery' => '🚚 Out for Delivery',
        'delivered' => '✅ Delivered',
        'failed' => '❌ Failed',
        'returned' => '↩️ Returned',
        'cancelled' => '🚫 Cancelled'
    ];
    return $status_map[$status] ?? ucfirst(str_replace('_', ' ', $status));
}
?>