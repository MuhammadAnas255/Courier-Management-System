<?php
session_start();
require_once '../config.php';

// Check if user is logged in as agent
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'agent') {
    echo json_encode(['success' => false, 'error' => 'Unauthorized access']);
    exit();
}

$user_id = $_SESSION['user_id'];
$conn = getConnection();

// Get user's branch
$user_sql = "SELECT branch_id FROM users WHERE id = ?";
$stmt = $conn->prepare($user_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_result = $stmt->get_result();
$user_data = $user_result->fetch_assoc();

if (!$user_data || !$user_data['branch_id']) {
    echo json_encode(['success' => false, 'error' => 'Branch not assigned']);
    exit();
}

$branch_id = $user_data['branch_id'];

// Get branch details
$branch_sql = "SELECT * FROM branches WHERE id = ?";
$stmt = $conn->prepare($branch_sql);
$stmt->bind_param("i", $branch_id);
$stmt->execute();
$branch_result = $stmt->get_result();
$branch_info = $branch_result->fetch_assoc();

// Get stats for last 30 days
$thirty_days_ago = date('Y-m-d', strtotime('-30 days'));

// Total shipments (30 days)
$total_sql = "SELECT COUNT(*) as total FROM couriers 
              WHERE (from_branch_id = ? OR to_branch_id = ?)
              AND DATE(created_at) >= ?";
$stmt = $conn->prepare($total_sql);
$stmt->bind_param("iis", $branch_id, $branch_id, $thirty_days_ago);
$stmt->execute();
$total_result = $stmt->get_result();
$total_data = $total_result->fetch_assoc();

// Delivered shipments (30 days)
$delivered_sql = "SELECT COUNT(*) as delivered FROM couriers 
                  WHERE (from_branch_id = ? OR to_branch_id = ?)
                  AND current_status = 'delivered'
                  AND DATE(created_at) >= ?";
$stmt = $conn->prepare($delivered_sql);
$stmt->bind_param("iis", $branch_id, $branch_id, $thirty_days_ago);
$stmt->execute();
$delivered_result = $stmt->get_result();
$delivered_data = $delivered_result->fetch_assoc();

// In transit shipments
$transit_sql = "SELECT COUNT(*) as in_transit FROM couriers 
                WHERE (from_branch_id = ? OR to_branch_id = ?)
                AND current_status IN ('in_transit', 'out_for_delivery', 'at_branch', 'collected')";
$stmt = $conn->prepare($transit_sql);
$stmt->bind_param("ii", $branch_id, $branch_id);
$stmt->execute();
$transit_result = $stmt->get_result();
$transit_data = $transit_result->fetch_assoc();

// Pending shipments
$pending_sql = "SELECT COUNT(*) as pending FROM couriers 
                WHERE (from_branch_id = ? OR to_branch_id = ?)
                AND current_status = 'pending'";
$stmt = $conn->prepare($pending_sql);
$stmt->bind_param("ii", $branch_id, $branch_id);
$stmt->execute();
$pending_result = $stmt->get_result();
$pending_data = $pending_result->fetch_assoc();

// Today's activity
$today = date('Y-m-d');

// Today's pickups
$today_pickup_sql = "SELECT COUNT(*) as pickups FROM couriers 
                     WHERE from_branch_id = ? 
                     AND DATE(created_at) = ?";
$stmt = $conn->prepare($today_pickup_sql);
$stmt->bind_param("is", $branch_id, $today);
$stmt->execute();
$today_pickup_result = $stmt->get_result();
$today_pickup_data = $today_pickup_result->fetch_assoc();

// Today's deliveries
$today_delivery_sql = "SELECT COUNT(*) as deliveries FROM couriers 
                       WHERE (from_branch_id = ? OR to_branch_id = ?)
                       AND current_status = 'delivered'
                       AND DATE(actual_delivery) = ?";
$stmt = $conn->prepare($today_delivery_sql);
$stmt->bind_param("iis", $branch_id, $branch_id, $today);
$stmt->execute();
$today_delivery_result = $stmt->get_result();
$today_delivery_data = $today_delivery_result->fetch_assoc();

// Today's revenue
$today_revenue_sql = "SELECT SUM(charges) as revenue FROM couriers 
                      WHERE (from_branch_id = ? OR to_branch_id = ?)
                      AND payment_status = 'paid'
                      AND DATE(created_at) = ?";
$stmt = $conn->prepare($today_revenue_sql);
$stmt->bind_param("iis", $branch_id, $branch_id, $today);
$stmt->execute();
$today_revenue_result = $stmt->get_result();
$today_revenue_data = $today_revenue_result->fetch_assoc();

// Last 7 days data for chart
$seven_days_data = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    
    $day_sql = "SELECT 
                COUNT(*) as daily_total,
                SUM(CASE WHEN current_status = 'delivered' THEN 1 ELSE 0 END) as daily_delivered
                FROM couriers 
                WHERE (from_branch_id = ? OR to_branch_id = ?)
                AND DATE(created_at) = ?";
    
    $stmt = $conn->prepare($day_sql);
    $stmt->bind_param("iis", $branch_id, $branch_id, $date);
    $stmt->execute();
    $day_result = $stmt->get_result();
    $day_data = $day_result->fetch_assoc();
    
    $seven_days_data[] = [
        'date' => date('D', strtotime($date)), // Format as Mon, Tue, etc.
        'total' => $day_data['daily_total'] ?? 0,
        'delivered' => $day_data['daily_delivered'] ?? 0
    ];
}

// Prepare response
$response = [
    'success' => true,
    'branch_info' => $branch_info,
    'stats' => [
        'total_last_30' => $total_data['total'] ?? 0,
        'delivered_last_30' => $delivered_data['delivered'] ?? 0,
        'in_transit' => $transit_data['in_transit'] ?? 0,
        'pending' => $pending_data['pending'] ?? 0,
        'today_pickups' => $today_pickup_data['pickups'] ?? 0,
        'today_deliveries' => $today_delivery_data['deliveries'] ?? 0,
        'today_revenue' => $today_revenue_data['revenue'] ?? 0
    ],
    'chart_data' => $seven_days_data
];

header('Content-Type: application/json');
echo json_encode($response);

$conn->close();
?>