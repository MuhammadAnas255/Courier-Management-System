<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'courier_db';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set default timezone
date_default_timezone_set('Asia/Karachi');

// Debug mode (comment out in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

$exchange_rate = 280;
?>