<?php
session_start();
require_once 'config.php';

$user_id = $_SESSION['user_id'] ?? 0;

$conn = getConnection();

$sql = "SELECT 
    sn.id,
    sn.recipient_phone,
    sn.recipient_name,
    sn.message,
    sn.message_type,
    sn.status,
    sn.sent_at,
    sn.created_at
FROM sms_notifications sn
WHERE sn.sent_by = ?
AND sn.message_type IN ('delivered', 'out_for_delivery', 'in_transit', 'delay', 'failed')
ORDER BY sn.created_at DESC
LIMIT 20";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$history = [];
while($row = $result->fetch_assoc()) {
    // Tracking number extract karo message se
    preg_match('/#([A-Z0-9]+)/', $row['message'], $matches);
    $tracking = $matches[1] ?? 'N/A';
    
    $history[] = [
        'id' => $row['id'],
        'recipient_phone' => $row['recipient_phone'],
        'recipient_name' => $row['recipient_name'],
        'message_preview' => substr($row['message'], 0, 50) . '...',
        'message_type' => $row['message_type'],
        'status' => $row['status'],
        'tracking_number' => $tracking,
        'sent_at' => date('d-m-Y H:i', strtotime($row['sent_at']))
    ];
}

echo json_encode([
    'success' => true,
    'history' => $history,
    'count' => count($history)
]);
?>