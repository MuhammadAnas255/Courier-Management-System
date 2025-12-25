<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "courier_db";

// Connection create karo
$conn = new mysqli($servername, $username, $password, $database);

// Connection check karo
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check authentication
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'agent') {
    header("Location: ../login.php");
    exit();
}

// Tracking number get karo
$tracking_number = $_GET['tracking'] ?? '';
if (empty($tracking_number)) {
    die("Tracking number not provided!");
}

// Courier details fetch karo
$sql = "SELECT 
    c.*,
    b1.branch_name as from_branch_name,
    b2.branch_name as to_branch_name,
    b1.city as from_city,
    b2.city as to_city,
    u1.full_name as agent_name
FROM couriers c
LEFT JOIN branches b1 ON c.from_branch_id = b1.id
LEFT JOIN branches b2 ON c.to_branch_id = b2.id
LEFT JOIN users u1 ON c.assigned_agent_id = u1.id
WHERE c.tracking_number = '$tracking_number'";

$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Courier not found!");
}

$courier = $result->fetch_assoc();

// Status history fetch karo
$history_sql = "SELECT * FROM status_history 
               WHERE courier_id = '{$courier['id']}' 
               ORDER BY created_at DESC";
$history_result = $conn->query($history_sql);

function getStatusText($status) {
    $status_map = [
        'delivered' => 'Delivered',
        'in_transit' => 'In Transit',
        'pending' => 'Pending',
        'collected' => 'Collected',
        'out_for_delivery' => 'Out for Delivery',
        'at_branch' => 'At Branch',
        'failed' => 'Failed',
        'returned' => 'Returned',
        'cancelled' => 'Cancelled'
    ];
    return $status_map[$status] ?? ucfirst(str_replace('_', ' ', $status));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courier Details - <?php echo $courier['tracking_number']; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            color: white;
            padding: 25px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-back {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-back:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }
        
        .content {
            padding: 30px;
        }
        
        .section {
            margin-bottom: 30px;
            background: #f8f9fa;
            border-radius: 15px;
            padding: 25px;
            border-left: 5px solid #4361ee;
        }
        
        .section h2 {
            color: #4361ee;
            margin-bottom: 20px;
            font-size: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .info-item {
            margin-bottom: 15px;
        }
        
        .info-label {
            font-weight: 600;
            color: #555;
            font-size: 14px;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .info-value {
            font-size: 16px;
            color: #333;
            padding: 8px 0;
        }
        
        .status-badge {
            display: inline-block;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-badge.delivered {
            background: rgba(76, 175, 80, 0.15);
            color: #2e7d32;
            border: 1px solid rgba(76, 175, 80, 0.3);
        }
        
        .status-badge.in-transit {
            background: rgba(33, 150, 243, 0.15);
            color: #1565c0;
            border: 1px solid rgba(33, 150, 243, 0.3);
        }
        
        .status-badge.pending {
            background: rgba(255, 193, 7, 0.15);
            color: #ff8f00;
            border: 1px solid rgba(255, 193, 7, 0.3);
        }
        
        .status-badge.cancelled {
            background: rgba(244, 67, 54, 0.15);
            color: #d32f2f;
            border: 1px solid rgba(244, 67, 54, 0.3);
        }
        
        .timeline {
            position: relative;
            padding-left: 30px;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 10px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #4361ee;
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 20px;
            padding-left: 20px;
        }
        
        .timeline-dot {
            position: absolute;
            left: -18px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #4361ee;
            border: 3px solid white;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }
        
        .timeline-date {
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
        }
        
        .timeline-status {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        
        .timeline-desc {
            color: #666;
            font-size: 14px;
        }
        
        .actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #eee;
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: #4361ee;
            color: white;
        }
        
        .btn-primary:hover {
            background: #3a0ca3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #545b62;
            transform: translateY(-2px);
        }
        
        .btn-print {
            background: #28a745;
            color: white;
        }
        
        @media print {
            .header, .actions {
                display: none;
            }
            
            body {
                background: white;
                padding: 0;
            }
            
            .container {
                box-shadow: none;
                border-radius: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-eye"></i> Courier Details</h1>
            <a href="index.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
        
        <div class="content">
            <!-- Basic Information Section -->
            <div class="section">
                <h2><i class="fas fa-info-circle"></i> Basic Information</h2>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Tracking Number</div>
                        <div class="info-value">#<?php echo htmlspecialchars($courier['tracking_number']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Status</div>
                        <div class="info-value">
                            <?php 
                            $status_class = $courier['current_status'];
                            if ($status_class == 'in_transit') $status_class = 'in-transit';
                            ?>
                            <span class="status-badge <?php echo $status_class; ?>">
                                <?php echo getStatusText($courier['current_status']); ?>
                            </span>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Created Date</div>
                        <div class="info-value"><?php echo date('d-m-Y H:i:s', strtotime($courier['created_at'])); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Package Type</div>
                        <div class="info-value"><?php echo htmlspecialchars(ucfirst($courier['package_type'])); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Weight</div>
                        <div class="info-value"><?php echo htmlspecialchars($courier['weight']); ?> kg</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Charges</div>
                        <div class="info-value">PKR <?php echo number_format($courier['charges'], 2); ?></div>
                    </div>
                </div>
            </div>
            
            <!-- Sender Information Section -->
            <div class="section">
                <h2><i class="fas fa-user"></i> Sender Information</h2>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Sender Name</div>
                        <div class="info-value"><?php echo htmlspecialchars($courier['sender_name']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Sender Phone</div>
                        <div class="info-value"><?php echo htmlspecialchars($courier['sender_phone']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Sender Address</div>
                        <div class="info-value"><?php echo htmlspecialchars($courier['sender_address']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Sender City</div>
                        <div class="info-value"><?php echo htmlspecialchars($courier['sender_city']); ?></div>
                    </div>
                </div>
            </div>
            
            <!-- Receiver Information Section -->
            <div class="section">
                <h2><i class="fas fa-user-check"></i> Receiver Information</h2>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Receiver Name</div>
                        <div class="info-value"><?php echo htmlspecialchars($courier['receiver_name']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Receiver Phone</div>
                        <div class="info-value"><?php echo htmlspecialchars($courier['receiver_phone']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Receiver Address</div>
                        <div class="info-value"><?php echo htmlspecialchars($courier['receiver_address']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Receiver City</div>
                        <div class="info-value"><?php echo htmlspecialchars($courier['receiver_city']); ?></div>
                    </div>
                </div>
            </div>
            
            <!-- Branch Information Section -->
            <div class="section">
                <h2><i class="fas fa-building"></i> Branch Information</h2>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">From Branch</div>
                        <div class="info-value">
                            <?php 
                            echo htmlspecialchars($courier['from_branch_name'] ?? 'N/A');
                            if (!empty($courier['from_city'])) {
                                echo ' (' . htmlspecialchars($courier['from_city']) . ')';
                            }
                            ?>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">To Branch</div>
                        <div class="info-value">
                            <?php 
                            echo htmlspecialchars($courier['to_branch_name'] ?? 'N/A');
                            if (!empty($courier['to_city'])) {
                                echo ' (' . htmlspecialchars($courier['to_city']) . ')';
                            }
                            ?>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Assigned Agent</div>
                        <div class="info-value"><?php echo htmlspecialchars($courier['agent_name'] ?? 'N/A'); ?></div>
                    </div>
                </div>
            </div>
            
            <!-- Status History Section -->
            <div class="section">
                <h2><i class="fas fa-history"></i> Status History</h2>
                <div class="timeline">
                    <?php if ($history_result && $history_result->num_rows > 0): ?>
                        <?php while($history = $history_result->fetch_assoc()): ?>
                            <div class="timeline-item">
                                <div class="timeline-dot"></div>
                                <div class="timeline-date">
                                    <?php echo date('d-m-Y H:i:s', strtotime($history['created_at'])); ?>
                                </div>
                                <div class="timeline-status">
                                    <?php echo getStatusText($history['status']); ?>
                                </div>
                                <div class="timeline-desc">
                                    <?php echo htmlspecialchars($history['description']); ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p>No status history available.</p>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Notes Section -->
            <?php if (!empty($courier['description'])): ?>
            <div class="section">
                <h2><i class="fas fa-sticky-note"></i> Package Description</h2>
                <p><?php echo nl2br(htmlspecialchars($courier['description'])); ?></p>
            </div>
            <?php endif; ?>
            
            <!-- Action Buttons -->
            <div class="actions">
                <button onclick="window.print()" class="btn btn-print">
                    <i class="fas fa-print"></i> Print
                </button>
                <a href="edit_courier.php?id=<?php echo $courier['id']; ?>" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Close
                </a>
            </div>
        </div>
    </div>
    
    <script>
        // Print functionality
        function printPage() {
            window.print();
        }
        
        // Go back to list
        function goBack() {
            window.history.back();
        }
    </script>
</body>
</html>

<?php 
$conn->close();
?>