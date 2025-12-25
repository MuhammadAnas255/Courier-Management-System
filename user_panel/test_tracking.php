<?php
require_once 'config1.php';

$conn = getConnection();
if ($conn) {
    echo "Database connected successfully!<br>";
    
    // Test a tracking number
    $tracking = 'CR20251210122355269';
    $sql = "SELECT * FROM couriers WHERE tracking_number = '$tracking'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        echo "Tracking number '$tracking' FOUND in database!<br>";
        $row = $result->fetch_assoc();
        echo "Status: " . $row['current_status'] . "<br>";
        echo "Sender: " . $row['sender_name'] . "<br>";
    } else {
        echo "Tracking number '$tracking' NOT FOUND in database!<br>";
    }
    
    // Show all tracking numbers
    $all_sql = "SELECT tracking_number, current_status FROM couriers";
    $all_result = $conn->query($all_sql);
    
    echo "<h3>All tracking numbers in database:</h3>";
    while($row = $all_result->fetch_assoc()) {
        echo $row['tracking_number'] . " - " . $row['current_status'] . "<br>";
    }
    
    $conn->close();
} else {
    echo "Database connection FAILED!<br>";
}
?>