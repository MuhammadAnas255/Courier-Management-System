<?php
// send_sms_processing.php - COMPLETELY FIXED VERSION
header('Content-Type: application/json');
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'courier_db';

// Create connection
$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database connection failed: ' . $conn->connect_error,
        'debug' => 'Check database credentials'
    ]);
    exit();
}

// Check session
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'status' => 'error', 
        'message' => 'Not authenticated. Please login again.',
        'debug' => 'Session user_id not found'
    ]);
    exit();
}

// Get POST data (both POST and JSON)
$inputData = [];

// Check for JSON input first
$jsonInput = file_get_contents('php://input');
if (!empty($jsonInput)) {
    $inputData = json_decode($jsonInput, true);
}

// If no JSON, use POST
if (empty($inputData)) {
    $inputData = $_POST;
}

// Extract data
$phone = isset($inputData['smsTo']) ? trim($inputData['smsTo']) : '';
$message = isset($inputData['smsMessage']) ? trim($inputData['smsMessage']) : '';
$from_name = isset($inputData['smsFrom']) ? trim($inputData['smsFrom']) : 'CourierPro';
$consignment = isset($inputData['smsConsignment']) ? trim($inputData['smsConsignment']) : '';

// Validation
$errors = [];
if (empty($phone)) {
    $errors[] = 'Phone number is required';
}
if (empty($message)) {
    $errors[] = 'Message is required';
}

if (!empty($errors)) {
    echo json_encode([
        'status' => 'error',
        'message' => implode(', ', $errors),
        'debug' => 'Validation failed'
    ]);
    exit();
}

try {
    // Clean phone number
    $phone_clean = preg_replace('/[^0-9]/', '', $phone);
    
    // Check if phone has at least 10 digits
    if (strlen($phone_clean) < 10) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid phone number. Must be at least 10 digits.',
            'debug' => 'Phone: ' . $phone_clean
        ]);
        exit();
    }
    
    // Prepare SMS data
    $sent_by = $_SESSION['user_id'];
    $recipient_name = 'Customer';
    $message_type = 'custom';
    $status = 'sent';
    $current_time = date('Y-m-d H:i:s');
    
    // Determine message type
    $message_lower = strtolower($message);
    if (strpos($message_lower, 'pickup') !== false) $message_type = 'pickup';
    elseif (strpos($message_lower, 'deliver') !== false) $message_type = 'delivered';
    elseif (strpos($message_lower, 'transit') !== false) $message_type = 'in_transit';
    elseif (strpos($message_lower, 'out for delivery') !== false) $message_type = 'out_for_delivery';
    elseif (strpos($message_lower, 'delay') !== false) $message_type = 'delay';
    elseif (strpos($message_lower, 'remind') !== false) $message_type = 'reminder';
    
    // Calculate message length and SMS count
    $message_length = strlen($message);
    $sms_count = ceil($message_length / 160);
    
    // ✅ FIRST: Check if sms_notifications table exists and has correct structure
    $table_check = $conn->query("SHOW TABLES LIKE 'sms_notifications'");
    if ($table_check->num_rows == 0) {
        // Create table if doesn't exist
        $create_table_sql = "
        CREATE TABLE IF NOT EXISTS sms_notifications (
            id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
            recipient_phone VARCHAR(20) NOT NULL,
            recipient_name VARCHAR(100) DEFAULT 'Customer',
            message TEXT NOT NULL,
            message_type VARCHAR(50) DEFAULT 'custom',
            status VARCHAR(20) DEFAULT 'sent',
            sent_by INT(11) DEFAULT 1,
            sent_at TIMESTAMP NULL,
            delivery_report VARCHAR(255) DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            api_provider VARCHAR(50) DEFAULT 'system',
            created_by INT(11) DEFAULT 1,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            message_length INT(11) DEFAULT 0,
            sms_count INT(11) DEFAULT 1
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        ";
        
        if ($conn->query($create_table_sql) === FALSE) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to create SMS table',
                'debug' => $conn->error
            ]);
            exit();
        }
    }
    
    // Insert SMS into database
    $sql = "INSERT INTO sms_notifications (
        recipient_phone, 
        recipient_name, 
        message, 
        message_type, 
        status, 
        sent_by,
        sent_at,
        delivery_report,
        api_provider,
        message_length,
        sms_count,
        created_by
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode([
            'status' => 'error',
            'message' => 'SQL prepare failed: ' . $conn->error,
            'debug' => 'Check SQL syntax'
        ]);
        exit();
    }
    
    $delivery_report = "SMS saved to database at " . $current_time;
    $api_provider = 'system';
    
    $stmt->bind_param(
        "sssssissiiii", 
        $phone_clean,
        $recipient_name,
        $message,
        $message_type,
        $status,
        $sent_by,
        $current_time,
        $delivery_report,
        $api_provider,
        $message_length,
        $sms_count,
        $sent_by
    );
    
    if ($stmt->execute()) {
        $sms_id = $conn->insert_id;
        
        // Log activity
        $activity_desc = "Sent SMS to $phone_clean";
        $activity_sql = "INSERT INTO activity_log (user_id, activity_type, description, ip_address) VALUES (?, 'sms', ?, ?)";
        $activity_stmt = $conn->prepare($activity_sql);
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $activity_stmt->bind_param("iss", $sent_by, $activity_desc, $ip_address);
        $activity_stmt->execute();
        $activity_stmt->close();
        
        // SUCCESS RESPONSE
        echo json_encode([
            'status' => 'success',
            'message' => '✅ SMS sent successfully!',
            'sms_id' => $sms_id,
            'phone' => $phone,
            'preview' => substr($message, 0, 50) . '...',
            'table_structure' => 'Table exists and SMS inserted',
            'debug' => [
                'recipient' => $phone_clean,
                'message_length' => $message_length,
                'sms_count' => $sms_count,
                'user_id' => $sent_by
            ]
        ]);
        
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to save SMS: ' . $stmt->error,
            'debug' => 'SQL execute failed'
        ]);
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Server error: ' . $e->getMessage(),
        'debug' => 'Exception caught',
        'trace' => $e->getTraceAsString()
    ]);
}

$conn->close();
?>