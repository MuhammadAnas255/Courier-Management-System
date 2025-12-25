<?php
include 'config.php';

// Total SMS count
$sql_total = "SELECT COUNT(*) as total FROM sms_notifications";
$result_total = $conn->query($sql_total);
$total_sms = $result_total->fetch_assoc()['total'] ?? 0;

// Today's SMS count
$sql_today = "SELECT COUNT(*) as today FROM sms_notifications 
            WHERE DATE(sent_at) = CURDATE() OR DATE(created_at) = CURDATE()";
$result_today = $conn->query($sql_today);
$today_sms = $result_today->fetch_assoc()['today'] ?? 0;

// This month's SMS count
$sql_month = "SELECT COUNT(*) as month FROM sms_notifications 
            WHERE MONTH(created_at) = MONTH(CURDATE()) 
            AND YEAR(created_at) = YEAR(CURDATE())";
$result_month = $conn->query($sql_month);
$month_sms = $result_month->fetch_assoc()['month'] ?? 0;

// Success rate
$sql_success = "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 'sent' THEN 1 ELSE 0 END) as sent
    FROM sms_notifications";
$result_success = $conn->query($sql_success);
$success_data = $result_success->fetch_assoc();
$total_for_rate = $success_data['total'] ?? 1;
$sent = $success_data['sent'] ?? 0;
$success_rate = ($total_for_rate > 0) ? round(($sent / $total_for_rate) * 100) : 100;

// Return JSON
echo json_encode([
    'status' => 'success',
    'total' => $total_sms,
    'today' => $today_sms,
    'month' => $month_sms,
    'sent' => $sent,
    'total_for_rate' => $total_for_rate,
    'success_rate' => $success_rate
]);
?>