<?php
// load_analytics_data.php
include '../config.php';

header('Content-Type: application/json');

// Get filter parameters
$date_range = isset($_POST['date_range']) ? $_POST['date_range'] : 'month';
$branch_id = isset($_POST['branch_id']) && $_POST['branch_id'] != 'all' ? $_POST['branch_id'] : null;
$package_type = isset($_POST['package_type']) && $_POST['package_type'] != 'all' ? $_POST['package_type'] : null;
$start_date = isset($_POST['start_date']) ? $_POST['start_date'] : null;
$end_date = isset($_POST['end_date']) ? $_POST['end_date'] : null;

// Build WHERE clause
$where_conditions = [];
$params = [];
$types = '';

// Date range filter
if ($date_range == 'custom' && $start_date && $end_date) {
    $where_conditions[] = "DATE(created_at) BETWEEN ? AND ?";
    $params[] = $start_date;
    $params[] = $end_date;
    $types .= 'ss';
} elseif ($date_range != 'custom') {
    switch ($date_range) {
        case 'today':
            $where_conditions[] = "DATE(created_at) = CURDATE()";
            break;
        case 'week':
            $where_conditions[] = "YEARWEEK(created_at) = YEARWEEK(CURDATE())";
            break;
        case 'month':
            $where_conditions[] = "MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())";
            break;
        case 'quarter':
            $where_conditions[] = "QUARTER(created_at) = QUARTER(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())";
            break;
        case 'year':
            $where_conditions[] = "YEAR(created_at) = YEAR(CURDATE())";
            break;
    }
}

// Branch filter
if ($branch_id) {
    $where_conditions[] = "(from_branch_id = ? OR to_branch_id = ?)";
    $params[] = $branch_id;
    $params[] = $branch_id;
    $types .= 'ii';
}

// Package type filter
if ($package_type) {
    $where_conditions[] = "package_type = ?";
    $params[] = $package_type;
    $types .= 's';
}

$where_sql = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

// Get statistics
// 1. Total Couriers
$sql_total = "SELECT COUNT(*) as total FROM couriers $where_sql";
$stmt_total = $conn->prepare($sql_total);
if (!empty($params)) {
    $stmt_total->bind_param($types, ...$params);
}
$stmt_total->execute();
$result_total = $stmt_total->get_result();
$total_couriers = $result_total->fetch_assoc()['total'] ?? 0;

// 2. In Progress Couriers
$sql_in_progress = "SELECT COUNT(*) as in_progress FROM couriers $where_sql 
                   AND current_status IN ('in_transit', 'out_for_delivery', 'at_branch')";
$stmt_in_progress = $conn->prepare($sql_in_progress);
if (!empty($params)) {
    $stmt_in_progress->bind_param($types, ...$params);
}
$stmt_in_progress->execute();
$result_in_progress = $stmt_in_progress->get_result();
$in_progress = $result_in_progress->fetch_assoc()['in_progress'] ?? 0;

// 3. Delivered Couriers
$sql_delivered = "SELECT COUNT(*) as delivered FROM couriers $where_sql 
                 AND current_status = 'delivered'";
$stmt_delivered = $conn->prepare($sql_delivered);
if (!empty($params)) {
    $stmt_delivered->bind_param($types, ...$params);
}
$stmt_delivered->execute();
$result_delivered = $stmt_delivered->get_result();
$delivered = $result_delivered->fetch_assoc()['delivered'] ?? 0;

// 4. Pending Couriers
$sql_pending = "SELECT COUNT(*) as pending FROM couriers $where_sql 
               AND current_status = 'pending'";
$stmt_pending = $conn->prepare($sql_pending);
if (!empty($params)) {
    $stmt_pending->bind_param($types, ...$params);
}
$stmt_pending->execute();
$result_pending = $stmt_pending->get_result();
$pending = $result_pending->fetch_assoc()['pending'] ?? 0;

// 5. Total Revenue
$sql_total_payments = "SELECT SUM(charges) as total_payments FROM couriers $where_sql";
$stmt_total_payments = $conn->prepare($sql_total_payments);
if (!empty($params)) {
    $stmt_total_payments->bind_param($types, ...$params);
}
$stmt_total_payments->execute();
$result_total_payments = $stmt_total_payments->get_result();
$total_payments = $result_total_payments->fetch_assoc()['total_payments'] ?? 0;

// 6. Collected Revenue
$sql_revenue = "SELECT SUM(charges) as collected_revenue FROM couriers $where_sql 
               AND payment_status = 'paid'";
$stmt_revenue = $conn->prepare($sql_revenue);
if (!empty($params)) {
    $stmt_revenue->bind_param($types, ...$params);
}
$stmt_revenue->execute();
$result_revenue = $stmt_revenue->get_result();
$collected_revenue = $result_revenue->fetch_assoc()['collected_revenue'] ?? 0;

// Calculate percentages
$total = max($total_couriers, 1);
$pending_percent = round(($pending / $total) * 100);
$in_progress_percent = round(($in_progress / $total) * 100);
$delivered_percent = round(($delivered / $total) * 100);

// Get monthly data
$sql_monthly = "SELECT 
    DATE_FORMAT(created_at, '%Y-%m') as month,
    COUNT(*) as total,
    SUM(CASE WHEN current_status = 'delivered' THEN 1 ELSE 0 END) as delivered,
    SUM(CASE WHEN current_status = 'pending' THEN 1 ELSE 0 END) as pending,
    SUM(CASE WHEN current_status IN ('in_transit', 'out_for_delivery', 'at_branch') THEN 1 ELSE 0 END) as in_progress
    FROM couriers 
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY month ASC";

$result_monthly = $conn->query($sql_monthly);
$monthly_labels = [];
$monthly_total = [];
$monthly_delivered = [];
$monthly_in_progress = [];

while($row = $result_monthly->fetch_assoc()) {
    $monthly_labels[] = date('M Y', strtotime($row['month'] . '-01'));
    $monthly_total[] = $row['total'];
    $monthly_delivered[] = $row['delivered'];
    $monthly_in_progress[] = $row['in_progress'];
}

// Prepare response
$response = [
    'total_shipments' => $total_couriers,
    'pending' => $pending,
    'pending_percent' => $pending_percent,
    'in_progress' => $in_progress,
    'in_progress_percent' => $in_progress_percent,
    'delivered' => $delivered,
    'delivered_percent' => $delivered_percent,
    'total_payments' => $total_payments,
    'total_payments_formatted' => number_format($total_payments, 2),
    'collected_payments' => number_format($collected_revenue, 2),
    'pending_payments' => number_format(($total_payments - $collected_revenue), 2),
    'monthly_labels' => $monthly_labels,
    'monthly_total' => $monthly_total,
    'monthly_delivered' => $monthly_delivered,
    'monthly_in_progress' => $monthly_in_progress,
    'pending_revenue' => number_format($pending * ($total_payments / $total), 2),
    'in_progress_revenue' => number_format($in_progress * ($total_payments / $total), 2),
    'delivered_revenue' => number_format($delivered * ($total_payments / $total), 2)
];

echo json_encode($response);
?>