<?php
session_start();
include('../config.php');

// Database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Connection failed']));
}

// Get branch ID from session
$branch_id = isset($_SESSION['branch']) ? $_SESSION['branch'] : (isset($_GET['branch_id']) ? $_GET['branch_id'] : null);

if (!$branch_id) {
    die(json_encode(['success' => false, 'message' => 'Branch ID required']));
}

// Get stats for this branch
$stats = [];

// 1. Total couriers
$sql = "SELECT COUNT(*) as total FROM couriers 
        WHERE from_branch_id = ? OR to_branch_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $branch_id, $branch_id);
$stmt->execute();
$result = $stmt->get_result();
$stats['total'] = $result->fetch_assoc()['total'] ?? 0;

// 2. Delivered
$sql = "SELECT COUNT(*) as delivered FROM couriers 
        WHERE (from_branch_id = ? OR to_branch_id = ?)
        AND current_status = 'delivered'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $branch_id, $branch_id);
$stmt->execute();
$result = $stmt->get_result();
$stats['delivered'] = $result->fetch_assoc()['delivered'] ?? 0;

// 3. In Transit
$sql = "SELECT COUNT(*) as in_transit FROM couriers 
        WHERE (from_branch_id = ? OR to_branch_id = ?)
        AND current_status = 'in_transit'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $branch_id, $branch_id);
$stmt->execute();
$result = $stmt->get_result();
$stats['in_transit'] = $result->fetch_assoc()['in_transit'] ?? 0;

// 4. Pending
$sql = "SELECT COUNT(*) as pending FROM couriers 
        WHERE (from_branch_id = ? OR to_branch_id = ?)
        AND current_status = 'pending'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $branch_id, $branch_id);
$stmt->execute();
$result = $stmt->get_result();
$stats['pending'] = $result->fetch_assoc()['pending'] ?? 0;

echo json_encode(['success' => true, ...$stats]);
?>