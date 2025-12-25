<?php
session_start();

// Database configuration DIRECT (config.php ka issue bypass)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'courier_db');

// Simple connection function
function getSimpleConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        return null;
    }
    $conn->set_charset("utf8mb4");
    return $conn;
}

// Sanitize input
function cleanInput($input) {
    return htmlspecialchars(trim($input));
}

// Main tracking function
function trackCourier($trackingNumber) {
    $response = [
        'success' => false,
        'message' => '',
        'data' => []
    ];
    
    // Validate input
    $trackingNumber = cleanInput($trackingNumber);
    if (empty($trackingNumber)) {
        $response['message'] = 'Please enter a tracking number';
        return $response;
    }
    
    // Connect to database
    $conn = getSimpleConnection();
    if (!$conn) {
        $response['message'] = 'Database connection failed';
        return $response;
    }
    
    // Query courier
    $sql = "SELECT 
                c.*,
                b1.branch_name as from_branch_name,
                b1.city as from_city,
                b2.branch_name as to_branch_name,
                b2.city as to_city,
                u1.full_name as agent_name,
                u2.full_name as customer_name,
                u2.phone as customer_phone
            FROM couriers c
            LEFT JOIN branches b1 ON c.from_branch_id = b1.id
            LEFT JOIN branches b2 ON c.to_branch_id = b2.id
            LEFT JOIN users u1 ON c.assigned_agent_id = u1.id
            LEFT JOIN users u2 ON c.customer_id = u2.id
            WHERE c.tracking_number = ?";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        $response['message'] = 'Query preparation failed';
        $conn->close();
        return $response;
    }
    
    $stmt->bind_param("s", $trackingNumber);
    if (!$stmt->execute()) {
        $response['message'] = 'Query execution failed';
        $stmt->close();
        $conn->close();
        return $response;
    }
    
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $response['message'] = 'Tracking number not found';
        $stmt->close();
        $conn->close();
        return $response;
    }
    
    $courier = $result->fetch_assoc();
    $stmt->close();
    
    // Get status history
    $history_sql = "SELECT * FROM status_history 
                   WHERE courier_id = ? 
                   ORDER BY created_at DESC";
    $history_stmt = $conn->prepare($history_sql);
    $history_stmt->bind_param("i", $courier['id']);
    $history_stmt->execute();
    $history_result = $history_stmt->get_result();
    
    $status_history = [];
    while ($row = $history_result->fetch_assoc()) {
        $status_history[] = [
            'status' => $row['status'],
            'description' => $row['description'] ?? '',
            'created_at' => date('F d, Y - H:i', strtotime($row['created_at']))
        ];
    }
    $history_stmt->close();
    
    // Format status
    $statusMap = [
        'pending' => 'Pending',
        'collected' => 'Collected',
        'in_transit' => 'In Transit',
        'at_branch' => 'At Branch',
        'out_for_delivery' => 'Out for Delivery',
        'delivered' => 'Delivered',
        'failed' => 'Delivery Failed',
        'returned' => 'Returned',
        'cancelled' => 'Cancelled'
    ];
    
    $displayStatus = isset($statusMap[$courier['current_status']]) 
        ? $statusMap[$courier['current_status']] 
        : ucfirst($courier['current_status']);
    
    // Calculate progress
    $progressMap = [
        'pending' => '25%',
        'collected' => '30%',
        'in_transit' => '50%',
        'at_branch' => '75%',
        'out_for_delivery' => '90%',
        'delivered' => '100%'
    ];
    
    $progress = isset($progressMap[$courier['current_status']]) 
        ? $progressMap[$courier['current_status']] 
        : '25%';
    
    // Prepare response data
    $response['success'] = true;
    $response['data'] = [
        'tracking_number' => $courier['tracking_number'],
        'status' => $displayStatus,
        'status_code' => $courier['current_status'],
        'sender_name' => $courier['sender_name'],
        'sender_phone' => $courier['sender_phone'],
        'sender_city' => $courier['sender_city'],
        'sender_address' => $courier['sender_address'],
        'receiver_name' => $courier['receiver_name'],
        'receiver_phone' => $courier['receiver_phone'],
        'receiver_city' => $courier['receiver_city'],
        'receiver_address' => $courier['receiver_address'],
        'package_type' => ucfirst($courier['package_type']),
        'weight' => $courier['weight'] . ' kg',
        'dimensions' => $courier['dimensions'] ?? 'Not specified',
        'description' => $courier['description'] ?? '',
        'contents' => $courier['contents'] ?? 'Not specified',
        'charges' => 'PKR ' . number_format($courier['charges'], 2),
        'payment_status' => ucfirst($courier['payment_status']),
        'estimated_delivery' => $courier['estimated_delivery'] 
            ? date('F d, Y', strtotime($courier['estimated_delivery'])) 
            : 'Not specified',
        'actual_delivery' => $courier['actual_delivery'] 
            ? date('F d, Y - H:i', strtotime($courier['actual_delivery'])) 
            : null,
        'from_branch' => $courier['from_branch_name'] . ', ' . $courier['from_city'],
        'to_branch' => $courier['to_branch_name'] . ', ' . $courier['to_city'],
        'assigned_agent' => $courier['agent_name'] ?? 'Not assigned',
        'customer_name' => $courier['customer_name'] ?? 'Not specified',
        'customer_phone' => $courier['customer_phone'] ?? 'Not specified',
        'status_history' => $status_history,
        'progress' => $progress,
        'progress_percentage' => $progress
    ];
    
    $conn->close();
    return $response;
}

// Handle request
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $trackingNumber = $_POST['tracking_number'] ?? '';
    $result = trackCourier($trackingNumber);
    echo json_encode($result);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method. Use POST.',
        'data' => []
    ]);
}
?>