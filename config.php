<?php
// config.php
$host = "localhost";
$username = "root";
$password = "";
$database = "courier_db";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set timezone
date_default_timezone_set('Asia/Karachi');
?>