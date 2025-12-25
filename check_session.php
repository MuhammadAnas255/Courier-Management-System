<?php
session_start();
header('Content-Type: application/json');

$response = [
    'logged_in' => false,
    'user_type' => null
];

if (isset($_SESSION['user_id']) && isset($_SESSION['user_type'])) {
    $response['logged_in'] = true;
    $response['user_type'] = $_SESSION['user_type'];
}

echo json_encode($response);
?>