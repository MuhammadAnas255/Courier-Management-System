<?php
session_start();
require_once '../config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$branch_id = $_SESSION['branch'] ?? 0;

if (!$branch_id) {
    echo json_encode(['success' => false, 'error' => 'Branch ID not found']);
    exit;
}

$conn = getConnection();

// 1. Get branch info
$branch_sql = "SELECT branch_name, city, area, address, phone FROM branches WHERE id = ?";
$stmt = $conn->prepare($branch_sql);
$stmt->bind_param("i", $branch_id);
$stmt->execute();
$branch_result = $stmt->get_result();
$branch_info = $branch_result->fetch_assoc();

// 2. Get branch stats (LAST 30 DAYS)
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

// 3. Get daily performance for chart (LAST 7 DAYS)
$daily_sql = "SELECT 
    DATE(created_at) as date,
    COUNT(*) as total,
    SUM(CASE WHEN current_status = 'delivered' THEN 1 ELSE 0 END) as delivered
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
$dates = [];
$totals = [];
$delivered = [];

while($row = $daily_result->fetch_assoc()) {
    $daily_stats[] = $row;
    $dates[] = date('d M', strtotime($row['date']));
    $totals[] = (int)$row['total'];
    $delivered[] = (int)$row['delivered'];
}

// Fill missing days
$chart_data = [
    'dates' => $dates,
    'totals' => $totals,
    'delivered' => $delivered
];

header('Content-Type: application/json');
echo json_encode([
    'success' => true,
    'branch_info' => $branch_info,
    'stats' => [
        'total_last_30' => $stats['total_last_30'] ?? 0,
        'delivered_last_30' => $stats['delivered_last_30'] ?? 0,
        'in_transit' => $stats['in_transit'] ?? 0,
        'pending' => $stats['pending'] ?? 0
    ],
    'chart_data' => $chart_data,
    'branch_id' => $branch_id
]);
?>