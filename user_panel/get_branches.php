<?php
header('Content-Type: application/json');

// Database connection
$conn = new mysqli('localhost', 'root', '', 'courier_db');

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed']));
}

// Fetch active branches from database
$sql = "SELECT id, branch_code, branch_name, city, area 
        FROM branches 
        WHERE status = 'active' 
        ORDER BY city, branch_name";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $branches = [];
    while($row = $result->fetch_assoc()) {
        $branches[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'branches' => $branches,
        'count' => count($branches)
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'No branches found',
        'branches' => []
    ]);
}

$conn->close();
?>