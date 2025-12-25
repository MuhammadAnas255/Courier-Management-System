<?php
// Test Database Connection
$host = "localhost";
$username = "root";
$password = "";
$database = "courier_db";

echo "<h2>Testing Database Connection...</h2>";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("<div style='color: red;'><h3>❌ Connection FAILED!</h3> Error: " . $conn->connect_error . "</div>");
}

echo "<div style='color: green;'><h3>✅ Connection SUCCESSFUL!</h3></div>";

// Test if tables exist
$tables = ['users', 'branches', 'couriers'];
foreach ($tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result->num_rows > 0) {
        echo "<p>✅ Table '$table' exists</p>";
    } else {
        echo "<p style='color: red;'>❌ Table '$table' NOT found</p>";
    }
}

// Test data in couriers table
$result = $conn->query("SELECT COUNT(*) as count FROM couriers");
$row = $result->fetch_assoc();
echo "<p>📦 Total shipments in couriers table: <strong>" . $row['count'] . "</strong></p>";

// Test data in branches table
$result = $conn->query("SELECT COUNT(*) as count FROM branches");
$row = $result->fetch_assoc();
echo "<p>🏢 Total branches: <strong>" . $row['count'] . "</strong></p>";

echo "<h3>Sample Data from couriers table:</h3>";
$result = $conn->query("SELECT tracking_number, sender_name, receiver_name, current_status FROM couriers LIMIT 5");
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Tracking</th><th>Sender</th><th>Receiver</th><th>Status</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['tracking_number'] . "</td>";
    echo "<td>" . $row['sender_name'] . "</td>";
    echo "<td>" . $row['receiver_name'] . "</td>";
    echo "<td>" . $row['current_status'] . "</td>";
    echo "</tr>";
}
echo "</table>";

$conn->close();
?>