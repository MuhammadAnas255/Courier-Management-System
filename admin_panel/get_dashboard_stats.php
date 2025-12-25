<?php
include 'config.php';
session_start();

$response = [];

// PKR to USD conversion rate
$usd_rate = 280;

// 1. Total Couriers
$sql_total = "SELECT COUNT(*) as total FROM couriers";
$result_total = $conn->query($sql_total);
$response['total_couriers'] = $result_total->fetch_assoc()['total'] ?? 0;

// 2. In Progress Couriers
$sql_in_progress = "SELECT COUNT(*) as in_progress FROM couriers WHERE current_status IN ('in_transit', 'out_for_delivery', 'at_branch')";
$result_in_progress = $conn->query($sql_in_progress);
$response['in_progress'] = $result_in_progress->fetch_assoc()['in_progress'] ?? 0;

// 3. Delivered Couriers
$sql_delivered = "SELECT COUNT(*) as delivered FROM couriers WHERE current_status = 'delivered'";
$result_delivered = $conn->query($sql_delivered);
$response['delivered'] = $result_delivered->fetch_assoc()['delivered'] ?? 0;

// 4. Pending Couriers
$sql_pending = "SELECT COUNT(*) as pending FROM couriers WHERE current_status = 'pending'";
$result_pending = $conn->query($sql_pending);
$response['pending'] = $result_pending->fetch_assoc()['pending'] ?? 0;

// 5. Total Revenue (Convert to USD)
$sql_revenue = "SELECT SUM(charges) as total_revenue FROM couriers WHERE payment_status = 'paid'";
$result_revenue = $conn->query($sql_revenue);
$total_revenue_pkr = $result_revenue->fetch_assoc()['total_revenue'] ?? 0;
$response['total_revenue'] = number_format($total_revenue_pkr / $usd_rate, 2);

// 6. Pending Payments (Convert to USD)
$sql_pending_payments = "SELECT SUM(charges) as pending_payments FROM couriers WHERE payment_status = 'unpaid'";
$result_pending_payments = $conn->query($sql_pending_payments);
$pending_payments_pkr = $result_pending_payments->fetch_assoc()['pending_payments'] ?? 0;
$response['pending_payments'] = number_format($pending_payments_pkr / $usd_rate, 2);

// 7. Today's SMS Count
$today = date('Y-m-d');
$sql_sms_today = "SELECT COUNT(*) as sms_today FROM sms_notifications WHERE DATE(created_at) = '$today'";
$result_sms_today = $conn->query($sql_sms_today);
$response['sms_today'] = $result_sms_today->fetch_assoc()['sms_today'] ?? 0;

header('Content-Type: application/json');
echo json_encode($response);
?>  