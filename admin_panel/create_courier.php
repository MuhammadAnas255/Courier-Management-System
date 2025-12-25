<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Debug: Check what data is coming
    echo "<pre>";
    echo "POST Data Received:\n";
    print_r($_POST);
    echo "</pre>";
    
    // Sender details
    $sender_name = $_POST['senderName'] ?? '';
    $sender_phone = $_POST['senderPhone'] ?? '';
    $sender_email = $_POST['senderEmail'] ?? '';
    $sender_address = $_POST['senderAddress'] ?? '';
    $sender_city = $_POST['senderCity'] ?? '';
    
    // Receiver details
    $receiver_name = $_POST['receiverName'] ?? '';
    $receiver_phone = $_POST['receiverPhone'] ?? '';
    $receiver_email = $_POST['receiverEmail'] ?? '';
    $receiver_address = $_POST['receiverAddress'] ?? '';
    $receiver_city = $_POST['receiverCity'] ?? '';
    
    // Shipment details
    $package_type = $_POST['packageType'] ?? '';
    $weight = $_POST['weight'] ?? 0;
    $estimated_delivery = $_POST['deliveryDate'] ?? '';
    $charges = $_POST['amount'] ?? 0;
    $payment_method = $_POST['paymentMode'] ?? 'cash';
    $payment_status = $_POST['paymentStatus'] ?? 'unpaid';
    $from_branch_id = $_POST['fromBranch'] ?? 1;
    $to_branch_id = $_POST['toBranch'] ?? 2;
    $current_status = $_POST['courierStatus'] ?? 'pending';
    $description = $_POST['description'] ?? '';
    $contents = $_POST['contents'] ?? '';
    
    // Generate tracking number
    $tracking_number = 'CR' . date('YmdHis') . rand(100, 999);
    
    // Insert into couriers table - ALL FIELDS INCLUDED
    $sql = "INSERT INTO couriers (
        tracking_number, 
        sender_name, sender_phone, sender_email, sender_address, sender_city,
        receiver_name, receiver_phone, receiver_email, receiver_address, receiver_city,
        package_type, weight, estimated_delivery, charges, 
        payment_method, payment_status, from_branch_id, to_branch_id, 
        current_status, description, contents, created_by
    ) VALUES (
        '$tracking_number',
        '$sender_name', '$sender_phone', '$sender_email', '$sender_address', '$sender_city',
        '$receiver_name', '$receiver_phone', '$receiver_email', '$receiver_address', '$receiver_city',
        '$package_type', $weight, '$estimated_delivery', $charges,
        '$payment_method', '$payment_status', $from_branch_id, $to_branch_id,
        '$current_status', '$description', '$contents', 1
    )";
    
    echo "<br>SQL Query: " . $sql . "<br>";
    
    if ($conn->query($sql) === TRUE) {
        $courier_id = $conn->insert_id;
        
        // Insert into status_history
        $history_sql = "INSERT INTO status_history (courier_id, status, description, updated_by) 
                       VALUES ('$courier_id', '$current_status', 'Courier created successfully', 1)";
        $conn->query($history_sql);
        
        echo "<div style='padding: 20px; background: #d4edda; color: #155724; border-radius: 5px; margin: 20px;'>
                <h3>✅ Courier Created Successfully!</h3>
                <p><strong>Tracking Number:</strong> $tracking_number</p>
                <p><strong>Sender:</strong> $sender_name ($sender_phone)</p>
                <p><strong>Receiver:</strong> $receiver_name ($receiver_phone)</p>
                <p><strong>Amount:</strong> $$charges</p>
                <p><strong>Status:</strong> " . ucfirst(str_replace('_', ' ', $current_status)) . "</p>
                <br>
                <a href='index.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Dashboard</a>
                <a href='view_courier_details.php?id=$courier_id' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-left: 10px;'>View Details</a>
              </div>";
        
        // Optional: Redirect after 5 seconds
        echo "<script>
                setTimeout(function() {
                    window.location.href = 'index.php';
                }, 5000);
              </script>";
        
    } else {
        echo "<div style='padding: 20px; background: #f8d7da; color: #721c24; border-radius: 5px; margin: 20px;'>
                <h3>❌ Error Creating Courier!</h3>
                <p><strong>Error:</strong> " . $conn->error . "</p>
                <br>
                <a href='javascript:history.back()' style='background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go Back</a>
              </div>";
    }
        
    // Close connection
    $conn->close();
    
} else {
    echo "<div style='padding: 20px; background: #fff3cd; color: #856404; border-radius: 5px; margin: 20px;'>
            <h3>⚠️ No Form Data Received</h3>
            <p>Please submit the form from the courier creation page.</p>
            <br>
            <a href='index.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Dashboard</a>
          </div>";
}
?>