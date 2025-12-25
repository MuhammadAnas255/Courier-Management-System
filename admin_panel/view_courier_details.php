<?php
include 'config.php';

if (isset($_GET['id'])) {
    $courier_id = $_GET['id'];
    
    $sql = "SELECT c.*, b1.branch_name as from_branch, b2.branch_name as to_branch 
            FROM couriers c 
            LEFT JOIN branches b1 ON c.from_branch_id = b1.id 
            LEFT JOIN branches b2 ON c.to_branch_id = b2.id 
            WHERE c.id = $courier_id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $courier = $result->fetch_assoc();
    } else {
        die("Courier not found!");
    }
    
    // Fetch status history
    $history_sql = "SELECT * FROM status_history WHERE courier_id = $courier_id ORDER BY created_at DESC";
    $history_result = $conn->query($history_sql);
} else {
    die("No courier ID provided!");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courier Details</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background-color: #f5f7fb;
            padding: 20px;
        }
        
        .details-container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #4361ee;
            padding-bottom: 15px;
        }
        
        .tracking-number {
            font-size: 24px;
            font-weight: bold;
            color: #4361ee;
        }
        
        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
        }
        
        .status-pending {
            background-color: #fef3c7;
            color: #d97706;
        }
        
        .status-in-transit {
            background-color: #dbeafe;
            color: #1d4ed8;
        }
        
        .status-delivered {
            background-color: #dcfce7;
            color: #16a34a;
        }
        
        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .detail-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
        }
        
        .detail-section h3 {
            color: #4361ee;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .detail-item {
            margin-bottom: 10px;
            display: flex;
        }
        
        .detail-label {
            font-weight: 600;
            min-width: 120px;
            color: #6c757d;
        }
        
        .detail-value {
            flex: 1;
        }
        
        .timeline {
            border-left: 3px solid #4361ee;
            padding-left: 20px;
            margin-left: 10px;
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .timeline-item:last-child {
            border-bottom: none;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -26px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: #4361ee;
        }
        
        .timeline-date {
            font-size: 12px;
            color: #6c757d;
        }
        
        .timeline-title {
            font-weight: 600;
            margin: 5px 0;
        }
        
        .timeline-desc {
            font-size: 14px;
            color: #495057;
        }
        
        .btn {
            padding: 10px 20px;
            background-color: #4361ee;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn:hover {
            background-color: #3a0ca3;
        }
    </style>
</head>
<body>
    <div class="details-container">
        <div class="header">
            <div>
                <h1><i class="fas fa-box"></i> Courier Details</h1>
                <div class="tracking-number"><?php echo $courier['tracking_number']; ?></div>
            </div>
            <div>
                <?php 
                $statusClass = 'status-pending';
                if($courier['current_status'] == 'delivered') $statusClass = 'status-delivered';
                elseif(in_array($courier['current_status'], ['in_transit', 'out_for_delivery'])) $statusClass = 'status-in-transit';
                ?>
                <span class="status-badge <?php echo $statusClass; ?>">
                    <?php echo ucfirst(str_replace('_', ' ', $courier['current_status'])); ?>
                </span>
            </div>
        </div>
        
        <div class="details-grid">
            <div class="detail-section">
                <h3><i class="fas fa-user"></i> Sender Details</h3>
                <div class="detail-item">
                    <div class="detail-label">Name:</div>
                    <div class="detail-value"><?php echo $courier['sender_name']; ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Phone:</div>
                    <div class="detail-value"><?php echo $courier['sender_phone']; ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Address:</div>
                    <div class="detail-value"><?php echo $courier['sender_address']; ?></div>
                </div>
            </div>
            
            <div class="detail-section">
                <h3><i class="fas fa-user-friends"></i> Receiver Details</h3>
                <div class="detail-item">
                    <div class="detail-label">Name:</div>
                    <div class="detail-value"><?php echo $courier['receiver_name']; ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Phone:</div>
                    <div class="detail-value"><?php echo $courier['receiver_phone']; ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Address:</div>
                    <div class="detail-value"><?php echo $courier['receiver_address']; ?></div>
                </div>
            </div>
        </div>
        
        <div class="details-grid">
            <div class="detail-section">
                <h3><i class="fas fa-box-open"></i> Shipment Details</h3>
                <div class="detail-item">
                    <div class="detail-label">Package Type:</div>
                    <div class="detail-value"><?php echo ucfirst($courier['package_type']); ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Weight:</div>
                    <div class="detail-value"><?php echo $courier['weight']; ?> kg</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Charges:</div>
                    <div class="detail-value">$<?php echo $courier['charges']; ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Payment Method:</div>
                    <div class="detail-value"><?php echo ucfirst($courier['payment_method']); ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Estimated Delivery:</div>
                    <div class="detail-value"><?php echo $courier['estimated_delivery']; ?></div>
                </div>
            </div>
            
            <div class="detail-section">
                <h3><i class="fas fa-info-circle"></i> Additional Info</h3>
                <div class="detail-item">
                    <div class="detail-label">From Branch:</div>
                    <div class="detail-value"><?php echo $courier['from_branch']; ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">To Branch:</div>
                    <div class="detail-value"><?php echo $courier['to_branch']; ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Created On:</div>
                    <div class="detail-value"><?php echo $courier['created_at']; ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Description:</div>
                    <div class="detail-value"><?php echo $courier['description'] ?: 'No description'; ?></div>
                </div>
            </div>
        </div>
        
        <div style="margin: 30px 0;">
            <h3><i class="fas fa-history"></i> Status History</h3>
            <div class="timeline">
                <?php
                if ($history_result->num_rows > 0) {
                    while($history = $history_result->fetch_assoc()) {
                        echo '<div class="timeline-item">';
                        echo '<div class="timeline-date">' . $history['created_at'] . '</div>';
                        echo '<div class="timeline-title">' . ucfirst(str_replace('_', ' ', $history['status'])) . '</div>';
                        echo '<div class="timeline-desc">' . $history['description'] . '</div>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>No status history available.</p>';
                }
                ?>
            </div>
        </div>
        
        <div style="display: flex; gap: 15px; justify-content: center;">
            <a href="edit_courier.php?id=<?php echo $courier_id; ?>" class="btn">
                <i class="fas fa-edit"></i> Edit Courier
            </a>
            <a href="index.php" class="btn" style="background-color: #6c757d;">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
            <button onclick="window.print()" class="btn" style="background-color: #10b981;">
                <i class="fas fa-print"></i> Print Details
            </button>
        </div>
    </div>
</body>
</html>