<?php
// get_sms_stats.php - FIXED VERSION
header('Content-Type: application/json');
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'courier_db';

// Database connection
$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed']);
    exit();
}

// Get user ID from session
$user_id = $_SESSION['user_id'] ?? 0;

// Get SMS statistics
$stats = [
    'total' => 0,
    'sent' => 0,
    'today' => 0,
    'failed' => 0,
    'pending' => 0
];

// Total SMS count
$sql_total = "SELECT COUNT(*) as total FROM sms_notifications WHERE sent_by = ?";
$stmt = $conn->prepare($sql_total);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result_total = $stmt->get_result();
$stats['total'] = $result_total->fetch_assoc()['total'] ?? 0;
$stmt->close();

// Sent SMS count
$sql_sent = "SELECT COUNT(*) as sent FROM sms_notifications WHERE sent_by = ? AND status = 'sent'";
$stmt = $conn->prepare($sql_sent);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result_sent = $stmt->get_result();
$stats['sent'] = $result_sent->fetch_assoc()['sent'] ?? 0;
$stmt->close();

// Today's SMS count
$sql_today = "SELECT COUNT(*) as today FROM sms_notifications WHERE sent_by = ? AND DATE(created_at) = CURDATE()";
$stmt = $conn->prepare($sql_today);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result_today = $stmt->get_result();
$stats['today'] = $result_today->fetch_assoc()['today'] ?? 0;
$stmt->close();

// Failed SMS count
$sql_failed = "SELECT COUNT(*) as failed FROM sms_notifications WHERE sent_by = ? AND status = 'failed'";
$stmt = $conn->prepare($sql_failed);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result_failed = $stmt->get_result();
$stats['failed'] = $result_failed->fetch_assoc()['failed'] ?? 0;
$stmt->close();

// Pending SMS count
$sql_pending = "SELECT COUNT(*) as pending FROM sms_notifications WHERE sent_by = ? AND status = 'pending'";
$stmt = $conn->prepare($sql_pending);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result_pending = $stmt->get_result();
$stats['pending'] = $result_pending->fetch_assoc()['pending'] ?? 0;
$stmt->close();

// Recent SMS history
$sql_history = "SELECT * FROM sms_notifications WHERE sent_by = ? ORDER BY created_at DESC LIMIT 10";
$stmt = $conn->prepare($sql_history);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result_history = $stmt->get_result();
$history = [];
while($row = $result_history->fetch_assoc()) {
    $history[] = $row;
}
$stmt->close();

$conn->close();

// Calculate success rate
$total_sms = $stats['total'] > 0 ? $stats['total'] : 1;
$success_rate = round(($stats['sent'] / $total_sms) * 100);

// Return JSON response
echo json_encode([
    'success' => true,
    'stats' => $stats,
    'history' => $history,
    'today_count' => $stats['today'],
    'total_count' => $stats['total'],
    'sent_count' => $stats['sent'],
    'pending_count' => $stats['pending'],
    'failed_count' => $stats['failed'],
    'success_rate' => $success_rate,
    'estimated_cost' => 'PKR ' . number_format($stats['total'] * 1.5, 2) // Assuming PKR 1.5 per SMS
]);
?>