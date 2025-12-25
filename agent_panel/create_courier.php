<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "courier_db";

// Connection banayein
$conn = new mysqli($servername, $username, $password, $database);

// Connection check karein
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed']));
}

// Check karein agar user logged in hai aur agent hai
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'agent') {
    die(json_encode(['success' => false, 'message' => 'Access denied']));
}

// JSON data receive karein
$input = json_decode(file_get_contents('php://input'), true);

// Required fields check karein
$required_fields = ['senderName', 'senderPhone', 'receiverName', 'receiverPhone', 'receiverAddress', 'receiverCity'];
foreach ($required_fields as $field) {
    if (empty($input[$field])) {
        die(json_encode(['success' => false, 'message' => $field . ' is required']));
    }
}

// User details lein
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'] ?? 'Agent';

// User ki branch ID nikal lein
$user_query = "SELECT branch_id FROM users WHERE id = '$user_id'";
$user_result = $conn->query($user_query);

if ($user_result->num_rows == 0) {
    die(json_encode(['success' => false, 'message' => 'User not found']));
}

$user_data = $user_result->fetch_assoc();
$from_branch_id = $user_data['branch_id'];

if (!$from_branch_id) {
    die(json_encode(['success' => false, 'message' => 'Agent is not assigned to any branch']));
}

// Receiver city ka branch find karein
$receiver_city = $conn->real_escape_string($input['receiverCity']);
$branch_query = "SELECT id FROM branches WHERE city = '$receiver_city' LIMIT 1";
$branch_result = $conn->query($branch_query);

if ($branch_result->num_rows > 0) {
    $branch_data = $branch_result->fetch_assoc();
    $to_branch_id = $branch_data['id'];
} else {
    // Agar receiver city mein branch nahi hai, to same branch rahega
    $to_branch_id = $from_branch_id;
}

// Charges calculate karein (simple formula)
$weight = floatval($input['weight'] ?? 1.0);
$base_charge = 150; // Settings se le sakte hain
$charges = $base_charge + ($weight * 50);

// Tracking number generate karein
$tracking_number = 'CR' . date('YmdHis') . rand(100, 999);

// Courier insert karein
$sql = "INSERT INTO couriers (
    tracking_number,
    sender_name,
    sender_phone,
    sender_address,
    sender_city,
    receiver_name,
    receiver_phone,
    receiver_address,
    receiver_city,
    package_type,
    weight,
    description,
    charges,
    payment_status,
    payment_method,
    from_branch_id,
    to_branch_id,
    assigned_agent_id,
    customer_id,
    current_status,
    estimated_delivery,
    created_by,
    created_at
) VALUES (
    '$tracking_number',
    '" . $conn->real_escape_string($input['senderName']) . "',
    '" . $conn->real_escape_string($input['senderPhone']) . "',
    '" . $conn->real_escape_string($input['senderAddress'] ?? '') . "',
    '" . $conn->real_escape_string($input['senderCity'] ?? '') . "',
    '" . $conn->real_escape_string($input['receiverName']) . "',
    '" . $conn->real_escape_string($input['receiverPhone']) . "',
    '" . $conn->real_escape_string($input['receiverAddress']) . "',
    '" . $conn->real_escape_string($input['receiverCity']) . "',
    '" . $conn->real_escape_string($input['courierType'] ?? 'parcel') . "',
    '$weight',
    '" . $conn->real_escape_string($input['description'] ?? '') . "',
    '$charges',
    'unpaid',
    'cash',
    '$from_branch_id',
    '$to_branch_id',
    '$user_id',
    NULL,
    'pending',
    '" . ($input['deliveryDate'] ?? date('Y-m-d', strtotime('+3 days'))) . "',
    '$user_id',
    NOW()
)";

if ($conn->query($sql) === TRUE) {
    $courier_id = $conn->insert_id;
    
    // Status history mein entry add karein
    $status_sql = "INSERT INTO status_history (courier_id, status, description, updated_by, created_at) 
                   VALUES ('$courier_id', 'pending', 'Courier created by agent', '$user_id', NOW())";
    $conn->query($status_sql);
    
    // Activity log mein entry add karein
    $activity_sql = "INSERT INTO activity_log (user_id, activity_type, description, ip_address, created_at) 
                     VALUES ('$user_id', 'create', 'Created new courier ID: $courier_id', '" . $_SERVER['REMOTE_ADDR'] . "', NOW())";
    $conn->query($activity_sql);
    
    echo json_encode([
        'success' => true,
        'message' => 'Courier created successfully',
        'tracking_number' => $tracking_number,
        'courier_id' => $courier_id
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Error creating courier: ' . $conn->error
    ]);
}

$conn->close();
?>