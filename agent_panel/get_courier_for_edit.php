<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "courier_db";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed']));
}

// Check authentication
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'agent') {
    die(json_encode(['success' => false, 'message' => 'Unauthorized']));
}

$courier_id = $_GET['id'] ?? 0;

if (empty($courier_id)) {
    die(json_encode(['success' => false, 'message' => 'Courier ID required']));
}

// Fetch courier data
$sql = "SELECT * FROM couriers WHERE id = '$courier_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $courier = $result->fetch_assoc();
    echo json_encode(['success' => true, 'data' => $courier]);
} else {
    echo json_encode(['success' => false, 'message' => 'Courier not found']);
}

$conn->close();
?>