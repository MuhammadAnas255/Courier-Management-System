<?php
// send_sms_processing.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session
session_start();

// Database connection - SIMPLE
$host = "localhost";
$username = "root";
$password = "";
$database = "courier_db";

$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8mb4");

// For debugging
$debug_log = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Get POST data
    $phone = isset($_POST['smsTo']) ? trim($_POST['smsTo']) : '';
    $message = isset($_POST['smsMessage']) ? trim($_POST['smsMessage']) : '';
    $from_name = isset($_POST['smsFrom']) ? trim($_POST['smsFrom']) : 'CourierPro';
    $consignment = isset($_POST['smsConsignment']) ? trim($_POST['smsConsignment']) : '';
    
    // Debug log
    $debug_log[] = "Phone: $phone";
    $debug_log[] = "Message length: " . strlen($message);
    $debug_log[] = "From: $from_name";
    
    // Validation
    if (empty($phone)) {
        echo json_encode(['status' => 'error', 'message' => 'Phone number is required']);
        exit;
    }
    
    if (empty($message)) {
        echo json_encode(['status' => 'error', 'message' => 'Message is required']);
        exit;
    }
    
    // Clean phone number
    $phone_clean = preg_replace('/[^0-9]/', '', $phone);
    
    // Default values
    $recipient_name = 'Customer';
    $message_type = 'custom';
    $status = 'sent';
    $sent_by = 1; // Default admin user ID
    $delivery_report = 'SMS saved to database';
    $current_time = date('Y-m-d H:i:s');
    
    // Determine message type
    $message_lower = strtolower($message);
    if (strpos($message_lower, 'pickup') !== false) $message_type = 'pickup';
    elseif (strpos($message_lower, 'deliver') !== false) $message_type = 'delivered';
    elseif (strpos($message_lower, 'transit') !== false) $message_type = 'in_transit';
    elseif (strpos($message_lower, 'out for delivery') !== false) $message_type = 'out_for_delivery';
    elseif (strpos($message_lower, 'delay') !== false) $message_type = 'delay';
    elseif (strpos($message_lower, 'remind') !== false) $message_type = 'reminder';
    
    // SQL query - SIMPLE
    $sql = "INSERT INTO sms_notifications (
        recipient_phone, 
        recipient_name, 
        message, 
        message_type, 
        status, 
        sent_by,
        sent_at,
        delivery_report,
        created_at
    ) VALUES (
        '$phone_clean',
        '$recipient_name',
        '" . $conn->real_escape_string($message) . "',
        '$message_type',
        '$status',
        $sent_by,
        '$current_time',
        '$delivery_report',
        '$current_time'
    )";
    
    $debug_log[] = "SQL Query: $sql";
    
    // Execute query
    if ($conn->query($sql) === TRUE) {
        $sms_id = $conn->insert_id;
        $debug_log[] = "SUCCESS: SMS ID = $sms_id";
        
        // Verify insertion
        $verify_sql = "SELECT * FROM sms_notifications WHERE id = $sms_id";
        $verify_result = $conn->query($verify_sql);
        
        if ($verify_result && $verify_result->num_rows > 0) {
            $debug_log[] = "VERIFIED: SMS exists in database";
            
            // Return success
            echo json_encode([
                'status' => 'success',
                'message' => '✅ SMS saved to database successfully!',
                'sms_id' => $sms_id,
                'debug' => $debug_log
            ]);
            
        } else {
            $debug_log[] = "ERROR: SMS not found after insertion";
            echo json_encode([
                'status' => 'error',
                'message' => 'SMS inserted but verification failed',
                'debug' => $debug_log
            ]);
        }
        
    } else {
        $error = $conn->error;
        $debug_log[] = "DATABASE ERROR: $error";
        
        echo json_encode([
            'status' => 'error',
            'message' => 'Database error: ' . $error,
            'debug' => $debug_log
        ]);
    }
    
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method'
    ]);
}

// Close connection
$conn->close();

// For debugging - save log to file
file_put_contents('sms_debug.log', print_r($debug_log, true) . "\n\n", FILE_APPEND);
?>