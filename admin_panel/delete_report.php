<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Not authorized']);
    exit();
}

$report_id = $_GET['id'] ?? 0;

$sql = "DELETE FROM reports WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $report_id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Report deleted']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to delete report']);
}
?>