<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "courier_db";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check authentication - only agents can edit
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'agent') {
    header("Location: ../login.php?error=access_denied");
    exit();
}

$courier_id = $_GET['id'] ?? 0;

if (empty($courier_id)) {
    header("Location: index.php?error=invalid_id");
    exit();
}

// Get courier data
$sql = "SELECT c.*, 
               b1.branch_name as from_branch_name,
               b2.branch_name as to_branch_name,
               u.full_name as agent_name
        FROM couriers c
        LEFT JOIN branches b1 ON c.from_branch_id = b1.id
        LEFT JOIN branches b2 ON c.to_branch_id = b2.id
        LEFT JOIN users u ON c.assigned_agent_id = u.id
        WHERE c.id = ?";
        
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $courier_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: index.php?error=courier_not_found");
    exit();
}

$courier = $result->fetch_assoc();
$stmt->close();

// Get current user info
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'] ?? 'Agent';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $current_status = $_POST['current_status'] ?? '';
    $payment_status = $_POST['payment_status'] ?? '';
    $estimated_delivery = $_POST['estimated_delivery'] ?? '';
    $charges = $_POST['charges'] ?? '';
    $notes = $_POST['notes'] ?? '';
    $weight = $_POST['weight'] ?? '';
    $package_type = $_POST['package_type'] ?? '';
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Get old status first
        $old_sql = "SELECT current_status FROM couriers WHERE id = ?";
        $old_stmt = $conn->prepare($old_sql);
        $old_stmt->bind_param("i", $courier_id);
        $old_stmt->execute();
        $old_result = $old_stmt->get_result();
        $old_data = $old_result->fetch_assoc();
        $old_status = $old_data['current_status'];
        $old_stmt->close();
        
        // Update courier
        $update_sql = "UPDATE couriers SET 
                      current_status = ?,
                      payment_status = ?,
                      estimated_delivery = ?,
                      charges = ?,
                      weight = ?,
                      package_type = ?,
                      notes = CONCAT(IFNULL(notes, ''), '\n[', DATE_FORMAT(NOW(), '%Y-%m-%d %H:%i:%s'), '] ', ?),
                      updated_by = ?,
                      updated_at = NOW()
                      WHERE id = ?";
        
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("sssssssii", 
            $current_status, 
            $payment_status, 
            $estimated_delivery, 
            $charges,
            $weight,
            $package_type,
            $notes,
            $user_id,
            $courier_id
        );
        
        if ($stmt->execute()) {
            // If status changed, add to history
            if ($old_status != $current_status) {
                $history_sql = "INSERT INTO status_history (courier_id, status, description, updated_by) 
                               VALUES (?, ?, ?, ?)";
                $history_desc = "Status changed from " . $old_status . " to " . $current_status;
                if (!empty($notes)) {
                    $history_desc .= ". Note: " . $notes;
                }
                $history_stmt = $conn->prepare($history_sql);
                $history_stmt->bind_param("issi", $courier_id, $current_status, $history_desc, $user_id);
                $history_stmt->execute();
                $history_stmt->close();
            }
            
            // Activity log
            $activity_sql = "INSERT INTO activity_log (user_id, activity_type, description) 
                            VALUES (?, 'update', ?)";
            $desc = "Updated courier ID: $courier_id (Tracking: " . $courier['tracking_number'] . ")";
            $activity_stmt = $conn->prepare($activity_sql);
            $activity_stmt->bind_param("is", $user_id, $desc);
            $activity_stmt->execute();
            $activity_stmt->close();
            
            $conn->commit();
            
            // Redirect to index page with success message
            header("Location: index.php?success=courier_updated&id=" . $courier_id);
            exit();
            
        } else {
            throw new Exception("Update failed: " . $stmt->error);
        }
        
    } catch (Exception $e) {
        $conn->rollback();
        // Redirect to index page with error message
        header("Location: index.php?error=update_failed&message=" . urlencode($e->getMessage()));
        exit();
    }
}

// If it's not a POST request or there was an error before redirect, show the form
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Courier - Agent Panel</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .edit-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 800px;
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
        
        .header a {
            color: white;
            text-decoration: none;
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 15px;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        
        .header a:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }
        
        .content {
            padding: 30px;
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .info-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
            border-left: 4px solid #4361ee;
        }
        
        .info-row {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 10px;
        }
        
        .info-item {
            flex: 1;
            min-width: 200px;
        }
        
        .info-label {
            font-weight: 600;
            color: #333;
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .info-value {
            color: #666;
            background: white;
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: white;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #4361ee;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
        }
        
        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-row .form-group {
            flex: 1;
            margin-bottom: 0;
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-badge.pending { background: #fff3cd; color: #856404; }
        .status-badge.collected { background: #cce5ff; color: #004085; }
        .status-badge.in_transit { background: #d1ecf1; color: #0c5460; }
        .status-badge.at_branch { background: #d4edda; color: #155724; }
        .status-badge.out_for_delivery { background: #d1ecf1; color: #0c5460; }
        .status-badge.delivered { background: #d4edda; color: #155724; }
        .status-badge.failed { background: #f8d7da; color: #721c24; }
        .status-badge.returned { background: #fff3cd; color: #856404; }
        .status-badge.cancelled { background: #f5c6cb; color: #721c24; }
        
        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
                gap: 15px;
            }
            
            .content {
                padding: 20px;
            }
            
            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="edit-container">
        <div class="header">
            <h1><i class="fas fa-edit"></i> Edit Courier</h1>
            <a href="index.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
        </div>
        
        <div class="content">
            <div class="info-card">
                <h3 style="margin-bottom: 15px; color: #4361ee;">Courier Information</h3>
                <div class="info-row">
                    <div class="info-item">
                        <div class="info-label">Tracking Number</div>
                        <div class="info-value">#<?php echo htmlspecialchars($courier['tracking_number']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Current Status</div>
                        <div class="info-value">
                            <span class="status-badge <?php echo $courier['current_status']; ?>">
                                <?php echo str_replace('_', ' ', ucfirst($courier['current_status'])); ?>
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="info-row">
                    <div class="info-item">
                        <div class="info-label">Sender</div>
                        <div class="info-value"><?php echo htmlspecialchars($courier['sender_name']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Receiver</div>
                        <div class="info-value"><?php echo htmlspecialchars($courier['receiver_name']); ?></div>
                    </div>
                </div>
                
                <div class="info-row">
                    <div class="info-item">
                        <div class="info-label">From City</div>
                        <div class="info-value"><?php echo htmlspecialchars($courier['sender_city']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">To City</div>
                        <div class="info-value"><?php echo htmlspecialchars($courier['receiver_city']); ?></div>
                    </div>
                </div>
            </div>
            
            <form method="POST" action="">
                <h3 style="margin-bottom: 20px; color: #4361ee;">Update Details</h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="current_status" class="form-control" required>
                            <option value="pending" <?php echo $courier['current_status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="collected" <?php echo $courier['current_status'] == 'collected' ? 'selected' : ''; ?>>Collected</option>
                            <option value="in_transit" <?php echo $courier['current_status'] == 'in_transit' ? 'selected' : ''; ?>>In Transit</option>
                            <option value="at_branch" <?php echo $courier['current_status'] == 'at_branch' ? 'selected' : ''; ?>>At Branch</option>
                            <option value="out_for_delivery" <?php echo $courier['current_status'] == 'out_for_delivery' ? 'selected' : ''; ?>>Out for Delivery</option>
                            <option value="delivered" <?php echo $courier['current_status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                            <option value="failed" <?php echo $courier['current_status'] == 'failed' ? 'selected' : ''; ?>>Failed</option>
                            <option value="returned" <?php echo $courier['current_status'] == 'returned' ? 'selected' : ''; ?>>Returned</option>
                            <option value="cancelled" <?php echo $courier['current_status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Payment Status</label>
                        <select name="payment_status" class="form-control" required>
                            <option value="unpaid" <?php echo $courier['payment_status'] == 'unpaid' ? 'selected' : ''; ?>>Unpaid</option>
                            <option value="paid" <?php echo $courier['payment_status'] == 'paid' ? 'selected' : ''; ?>>Paid</option>
                            <option value="partial" <?php echo $courier['payment_status'] == 'partial' ? 'selected' : ''; ?>>Partial</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Estimated Delivery</label>
                        <input type="date" name="estimated_delivery" class="form-control" 
                               value="<?php echo $courier['estimated_delivery']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Charges (PKR)</label>
                        <input type="number" name="charges" class="form-control" step="0.01" min="0"
                               value="<?php echo $courier['charges']; ?>" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Weight (kg)</label>
                        <input type="number" name="weight" class="form-control" step="0.01" min="0.1"
                               value="<?php echo $courier['weight']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Package Type</label>
                        <select name="package_type" class="form-control" required>
                            <option value="document" <?php echo $courier['package_type'] == 'document' ? 'selected' : ''; ?>>Document</option>
                            <option value="parcel" <?php echo $courier['package_type'] == 'parcel' ? 'selected' : ''; ?>>Parcel</option>
                            <option value="fragile" <?php echo $courier['package_type'] == 'fragile' ? 'selected' : ''; ?>>Fragile</option>
                            <option value="express" <?php echo $courier['package_type'] == 'express' ? 'selected' : ''; ?>>Express</option>
                            <option value="heavy" <?php echo $courier['package_type'] == 'heavy' ? 'selected' : ''; ?>>Heavy</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Update Notes</label>
                    <textarea name="notes" class="form-control" rows="3" 
                              placeholder="Enter any update notes or remarks..."></textarea>
                    <small style="color: #666; font-size: 12px;">This will be added to status history</small>
                </div>
                
                <div class="btn-group">
                    <button type="button" class="btn btn-secondary" onclick="window.history.back()">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        // Set minimum date to today for estimated delivery
        const today = new Date().toISOString().split('T')[0];
        document.querySelector('input[name="estimated_delivery"]').min = today;
    </script>
</body>
</html>
<?php
$conn->close();
?>