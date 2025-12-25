<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid method']);
    exit;
}

// Data collect karo
$tracking_number = $_POST['tracking_number'] ?? '';
$delivery_status = $_POST['delivery_status'] ?? '';
$delivery_message = $_POST['delivery_message'] ?? '';
$send_to_sender = $_POST['send_to_sender'] ?? 0;
$send_to_receiver = $_POST['send_to_receiver'] ?? 0;
$user_id = $_SESSION['user_id'] ?? 0;

if (empty($tracking_number) || empty($delivery_status)) {
    echo json_encode(['success' => false, 'error' => 'Tracking number and status required']);
    exit;
}

$conn = getConnection();

// Courier details fetch karo
$sql = "SELECT * FROM couriers WHERE tracking_number = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $tracking_number);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'error' => 'Courier not found']);
    exit;
}

$courier = $result->fetch_assoc();
$responses = [];

// SMS table insert karo
$sms_sql = "INSERT INTO sms_notifications 
    (recipient_phone, recipient_name, message, message_type, status, sent_by, created_at, sent_at)
    VALUES (?, ?, ?, ?, 'sent', ?, NOW(), NOW())";

// Sender ko SMS bhejo
if ($send_to_sender && !empty($courier['sender_phone'])) {
    $stmt = $conn->prepare($sms_sql);
    $stmt->bind_param("ssssi", 
        $courier['sender_phone'],
        $courier['sender_name'],
        $delivery_message,
        $delivery_status,
        $user_id
    );
    
    if ($stmt->execute()) {
        $responses[] = ['recipient' => "Sender: {$courier['sender_phone']}", 'success' => true];
    }
}

// Receiver ko SMS bhejo
if ($send_to_receiver && !empty($courier['receiver_phone'])) {
    $stmt = $conn->prepare($sms_sql);
    $stmt->bind_param("ssssi", 
        $courier['receiver_phone'],
        $courier['receiver_name'],
        $delivery_message,
        $delivery_status,
        $user_id
    );
    
    if ($stmt->execute()) {
        $responses[] = ['recipient' => "Receiver: {$courier['receiver_phone']}", 'success' => true];
    }
}

// Activity log me entry dalo
$log_sql = "INSERT INTO activity_log (user_id, activity_type, description, created_at)
            VALUES (?, 'sms', ?, NOW())";
$log_desc = "Sent delivery SMS for #$tracking_number (Status: $delivery_status)";
$stmt = $conn->prepare($log_sql);
$stmt->bind_param("is", $user_id, $log_desc);
$stmt->execute();

echo json_encode([
    'success' => true,
    'message' => 'Delivery SMS sent successfully',
    'tracking_number' => $tracking_number,
    'status' => $delivery_status,
    'responses' => $responses
]);
?>