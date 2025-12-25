<?php
session_start();
include('../config.php');

// Check authentication
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'agent') {
    die(json_encode(['success' => false, 'message' => 'Unauthorized']));
}

$branch_id = $_SESSION['branch'] ?? 0;

if (!$branch_id) {
    die(json_encode(['success' => false, 'message' => 'Branch ID required']));
}

// Get data from POST
$data = json_decode(file_get_contents('php://input'), true);

$report_type = $data['report_type'] ?? '';
$start_date = $data['start_date'] ?? '';
$end_date = $data['end_date'] ?? '';
$format = $data['format'] ?? 'xlsx';

// Database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Connection failed']));
}

// Base query
$sql = "SELECT 
        c.tracking_number,
        c.sender_name,
        c.receiver_name,
        c.sender_city,
        c.receiver_city,
        c.package_type,
        c.weight,
        c.charges,
        c.current_status,
        c.payment_status,
        DATE(c.created_at) as created_date,
        b1.branch_name as from_branch,
        b2.branch_name as to_branch
        FROM couriers c
        LEFT JOIN branches b1 ON c.from_branch_id = b1.id
        LEFT JOIN branches b2 ON c.to_branch_id = b2.id
        WHERE (c.from_branch_id = ? OR c.to_branch_id = ?)";

$params = [$branch_id, $branch_id];
$param_types = "ii";

// Add filters based on report type
if (!empty($start_date) && !empty($end_date)) {
    $sql .= " AND DATE(c.created_at) BETWEEN ? AND ?";
    $params[] = $start_date;
    $params[] = $end_date;
    $param_types .= "ss";
}

// Add ordering
$sql .= " ORDER BY c.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param($param_types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$report_data = [];
while($row = $result->fetch_assoc()) {
    $report_data[] = $row;
}

// For now, return JSON. In production, generate Excel/PDF
echo json_encode([
    'success' => true,
    'message' => 'Report generated successfully',
    'data' => $report_data,
    'count' => count($report_data),
    'format' => $format
]);

$stmt->close();
$conn->close();
?>