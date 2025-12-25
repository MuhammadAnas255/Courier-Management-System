<?php
session_start();
include 'config.php';

// SIMPLE DELETE - NO TRANSACTION, NO RELATED RECORDS
$courier_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($courier_id > 0) {
    $sql = "DELETE FROM couriers WHERE id = $courier_id";
    
    if ($conn->query($sql) === TRUE) {
        $_SESSION['success_message'] = '✅ Courier deleted successfully!';
    } else {
        $_SESSION['error_message'] = '❌ Error: ' . $conn->error;
    }
} else {
    $_SESSION['error_message'] = '❌ Invalid courier ID!';
}

$conn->close();
header("Location: index.php");
exit();