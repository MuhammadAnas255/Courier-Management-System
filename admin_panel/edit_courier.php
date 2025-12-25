<?php
session_start();
include 'config.php';

// Check if ID is provided
if (isset($_GET['id'])) {
    $courier_id = $_GET['id'];
    
    // Fetch courier details
    $sql = "SELECT * FROM couriers WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $courier_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $courier = $result->fetch_assoc();
    } else {
        die("Courier not found!");
    }
    $stmt->close();
} else {
    die("No courier ID provided!");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $sender_name = mysqli_real_escape_string($conn, $_POST['senderName']);
    $sender_phone = mysqli_real_escape_string($conn, $_POST['senderPhone']);
    $sender_address = mysqli_real_escape_string($conn, $_POST['senderAddress']);
    $receiver_name = mysqli_real_escape_string($conn, $_POST['receiverName']);
    $receiver_phone = mysqli_real_escape_string($conn, $_POST['receiverPhone']);
    $receiver_address = mysqli_real_escape_string($conn, $_POST['receiverAddress']);
    $package_type = mysqli_real_escape_string($conn, $_POST['courierType']);
    $weight = mysqli_real_escape_string($conn, $_POST['weight']);
    $estimated_delivery = mysqli_real_escape_string($conn, $_POST['deliveryDate']);
    $charges = mysqli_real_escape_string($conn, $_POST['amount']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['paymentMode']);
    $payment_status = mysqli_real_escape_string($conn, $_POST['paymentStatus']);
    $current_status = mysqli_real_escape_string($conn, $_POST['status']);
    $from_branch = mysqli_real_escape_string($conn, $_POST['fromBranch']);
    $to_branch = mysqli_real_escape_string($conn, $_POST['toBranch']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    // Update query with prepared statement
    $update_sql = "UPDATE couriers SET 
                    sender_name = ?,
                    sender_phone = ?,
                    sender_address = ?,
                    receiver_name = ?,
                    receiver_phone = ?,
                    receiver_address = ?,
                    package_type = ?,
                    weight = ?,
                    estimated_delivery = ?,
                    charges = ?,
                    payment_method = ?,
                    payment_status = ?,
                    current_status = ?,
                    from_branch_id = ?,
                    to_branch_id = ?,
                    description = ?,
                    updated_at = NOW()
                    WHERE id = ?";
    
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("sssssssssssssiisi", 
        $sender_name,
        $sender_phone,
        $sender_address,
        $receiver_name,
        $receiver_phone,
        $receiver_address,
        $package_type,
        $weight,
        $estimated_delivery,
        $charges,
        $payment_method,
        $payment_status,
        $current_status,
        $from_branch,
        $to_branch,
        $description,
        $courier_id
    );
    
    if ($stmt->execute()) {
        // Add to status history if status changed
        if ($current_status != $courier['current_status']) {
            $history_sql = "INSERT INTO status_history (courier_id, status, description) 
                VALUES (?, ?, 'Status updated via edit form')";
            $history_stmt = $conn->prepare($history_sql);
            $history_stmt->bind_param("is", $courier_id, $current_status);
            $history_stmt->execute();
            $history_stmt->close();
        }
        
        // Set session success message
        $_SESSION['success_message'] = 'Courier updated successfully!';
        
        // Redirect to index.php
        header("Location: index.php");
        exit();
    } else {
        $error_message = "Error updating courier: " . $conn->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Courier #<?php echo $courier['tracking_number']; ?> | Courier Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* CSS same as aapka original file - copy karo */
        :root {
            --primary: #4361ee;
            --primary-dark: #3a0ca3;
            --secondary: #7209b7;
            --success: #4cc9f0;
            --warning: #f8961e;
            --danger: #f72585;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --border-radius: 15px;
            --box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            --transition: all 0.3s ease;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fb 0%, #e9edf7 100%);
            min-height: 100vh;
            padding: 20px;
            animation: fadeIn 0.8s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .form-container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            animation: slideUp 0.5s ease-out;
            position: relative;
            overflow: hidden;
        }
        
        .form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: linear-gradient(to bottom, var(--primary), var(--secondary));
        }
        
        @keyframes slideUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        .form-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid rgba(67, 97, 238, 0.1);
        }
        
        .form-header h1 {
            font-size: 28px;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .tracking-badge {
            background: linear-gradient(135deg, var(--secondary), var(--primary));
            color: white;
            padding: 8px 16px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 14px;
            display: inline-block;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(114, 9, 183, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(114, 9, 183, 0); }
            100% { box-shadow: 0 0 0 0 rgba(114, 9, 183, 0); }
        }
        
        .status-indicator {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-pending {
            background: linear-gradient(135deg, #fef3c7, #fbbf24);
            color: #92400e;
        }
        
        .status-in-transit {
            background: linear-gradient(135deg, #dbeafe, #3b82f6);
            color: #1e40af;
        }
        
        .status-delivered {
            background: linear-gradient(135deg, #dcfce7, #16a34a);
            color: #166534;
        }
        
        .form-section {
            margin-bottom: 40px;
            padding: 25px;
            background: var(--light);
            border-radius: 12px;
            border-left: 4px solid var(--primary);
            transition: var(--transition);
        }
        
        .form-section:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .form-section h3 {
            color: var(--primary);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(67, 97, 238, 0.2);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-columns {
            display: flex;
            gap: 25px;
            margin-bottom: 20px;
        }
        
        .form-columns > div {
            flex: 1;
        }
        
        .form-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
            font-size: 14px;
        }
        
        .form-label i {
            margin-right: 8px;
            color: var(--primary);
        }
        
        .form-control {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: var(--transition);
            background: white;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }
        
        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%234361ee' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 16px;
            padding-right: 40px;
        }
        
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        
        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid rgba(0,0,0,0.1);
            justify-content: center;
        }
        
        .btn {
            padding: 14px 28px;
            border-radius: 8px;
            font-weight: 500;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: var(--transition);
            border: none;
            min-width: 160px;
            position: relative;
            overflow: hidden;
        }
        
        .btn::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: 0.5s;
        }
        
        .btn:hover::after {
            left: 100%;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(67, 97, 238, 0.4);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #6c757d, #495057);
            color: white;
            box-shadow: 0 5px 15px rgba(108, 117, 125, 0.3);
        }
        
        .btn-secondary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(108, 117, 125, 0.4);
        }
        
        /* Loading Animation */
        .btn-loading {
            position: relative;
            color: transparent !important;
        }
        
        .btn-loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            border: 3px solid white;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .form-container {
                padding: 30px;
            }
            
            .form-grid-3 {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 768px) {
            .form-container {
                padding: 20px;
            }
            
            .form-columns {
                flex-direction: column;
                gap: 0;
            }
            
            .form-grid-3 {
                grid-template-columns: 1fr;
            }
            
            .form-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .form-header h1 {
                font-size: 24px;
            }
            
            .form-section {
                padding: 20px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 10px;
            }
            
            .form-container {
                padding: 15px;
            }
            
            .form-section {
                padding: 15px;
            }
            
            .form-section h3 {
                font-size: 18px;
            }
        }
        
        /* Error Message */
        .error-message {
            background: rgba(247, 37, 133, 0.1);
            color: var(--danger);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid var(--danger);
            display: none;
        }
        
        .success-message {
            background: rgba(76, 201, 240, 0.1);
            color: var(--success);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid var(--success);
        }
    </style>
</head>
<body>
    <div class="form-container">
        <div class="form-header">
            <h1>
                <i class="fas fa-edit"></i>
                Edit Courier Details
                <span class="tracking-badge">
                    <i class="fas fa-barcode"></i>
                    <?php echo htmlspecialchars($courier['tracking_number']); ?>
                </span>
            </h1>
            <div class="status-indicator <?php 
                if($courier['current_status'] == 'delivered') echo 'status-delivered';
                elseif(in_array($courier['current_status'], ['in_transit', 'out_for_delivery'])) echo 'status-in-transit';
                else echo 'status-pending';
            ?>">
                <?php echo ucfirst(str_replace('_', ' ', $courier['current_status'])); ?>
            </div>
        </div>
        
        <?php if(isset($error_message)): ?>
            <div class="error-message" id="errorMessage">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo htmlspecialchars($error_message); ?>
            </div>
            <script>
                document.getElementById('errorMessage').style.display = 'block';
            </script>
        <?php endif; ?>
        
        <?php if(isset($_SESSION['success_message'])): ?>
            <div class="success-message" id="successMessage">
                <i class="fas fa-check-circle"></i>
                <?php echo $_SESSION['success_message']; ?>
                <?php unset($_SESSION['success_message']); ?>
            </div>
        <?php endif; ?>
        
        <form id="editCourierForm" method="POST" action="">
            <!-- Sender & Receiver Section -->
            <div class="form-section">
                <div class="form-columns">
                    <div>
                        <h3><i class="fas fa-user-tie"></i> Sender Information</h3>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-user"></i> Sender Name</label>
                            <input type="text" name="senderName" class="form-control" 
                                   value="<?php echo htmlspecialchars($courier['sender_name']); ?>" 
                                   required
                                   placeholder="Enter sender's full name">
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-phone"></i> Sender Phone</label>
                            <input type="text" name="senderPhone" class="form-control" 
                                   value="<?php echo htmlspecialchars($courier['sender_phone']); ?>" 
                                   required
                                   placeholder="Enter sender's phone number">
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-map-marker-alt"></i> Sender Address</label>
                            <textarea name="senderAddress" class="form-control" rows="3" required
                                      placeholder="Enter complete sender address"><?php echo htmlspecialchars($courier['sender_address']); ?></textarea>
                        </div>
                    </div>
                    
                    <div>
                        <h3><i class="fas fa-user-friends"></i> Receiver Information</h3>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-user"></i> Receiver Name</label>
                            <input type="text" name="receiverName" class="form-control" 
                                   value="<?php echo htmlspecialchars($courier['receiver_name']); ?>" 
                                   required
                                   placeholder="Enter receiver's full name">
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-phone"></i> Receiver Phone</label>
                            <input type="text" name="receiverPhone" class="form-control" 
                                   value="<?php echo htmlspecialchars($courier['receiver_phone']); ?>" 
                                   required
                                   placeholder="Enter receiver's phone number">
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-map-marker-alt"></i> Receiver Address</label>
                            <textarea name="receiverAddress" class="form-control" rows="3" required
                                      placeholder="Enter complete receiver address"><?php echo htmlspecialchars($courier['receiver_address']); ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Shipment Details Section -->
            <div class="form-section">
                <h3><i class="fas fa-shipping-fast"></i> Shipment Details</h3>
                <div class="form-grid-3">
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-box"></i> Package Type</label>
                        <select name="courierType" class="form-control" required>
                            <option value="document" <?php echo ($courier['package_type'] == 'document') ? 'selected' : ''; ?>>Document</option>
                            <option value="parcel" <?php echo ($courier['package_type'] == 'parcel') ? 'selected' : ''; ?>>Parcel</option>
                            <option value="express" <?php echo ($courier['package_type'] == 'express') ? 'selected' : ''; ?>>Express</option>
                            <option value="fragile" <?php echo ($courier['package_type'] == 'fragile') ? 'selected' : ''; ?>>Fragile</option>
                            <option value="heavy" <?php echo ($courier['package_type'] == 'heavy') ? 'selected' : ''; ?>>Heavy</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-weight-hanging"></i> Weight (kg)</label>
                        <input type="number" name="weight" class="form-control" step="0.1" 
                               value="<?php echo $courier['weight']; ?>" required
                               placeholder="Enter weight in kg">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-calendar-day"></i> Estimated Delivery</label>
                        <input type="date" name="deliveryDate" class="form-control" 
                               value="<?php echo $courier['estimated_delivery']; ?>">
                    </div>
                </div>
                
                <div class="form-grid-3">
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-money-bill-wave"></i> Charges ($)</label>
                        <input type="number" name="amount" class="form-control" step="0.01" 
                               value="<?php echo $courier['charges']; ?>" required
                               placeholder="Enter charges amount">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-credit-card"></i> Payment Method</label>
                        <select name="paymentMode" class="form-control" required>
                            <option value="cash" <?php echo ($courier['payment_method'] == 'cash') ? 'selected' : ''; ?>>Cash</option>
                            <option value="credit_card" <?php echo ($courier['payment_method'] == 'credit_card') ? 'selected' : ''; ?>>Credit Card</option>
                            <option value="online" <?php echo ($courier['payment_method'] == 'online') ? 'selected' : ''; ?>>Online</option>
                            <option value="bank_transfer" <?php echo ($courier['payment_method'] == 'bank_transfer') ? 'selected' : ''; ?>>Bank Transfer</option>
                            <option value="cod" <?php echo ($courier['payment_method'] == 'cod') ? 'selected' : ''; ?>>Cash on Delivery</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-money-check-alt"></i> Payment Status</label>
                        <select name="paymentStatus" class="form-control" required>
                            <option value="paid" <?php echo ($courier['payment_status'] == 'paid') ? 'selected' : ''; ?>>Paid</option>
                            <option value="unpaid" <?php echo ($courier['payment_status'] == 'unpaid') ? 'selected' : ''; ?>>Unpaid</option>
                            <option value="partial" <?php echo ($courier['payment_status'] == 'partial') ? 'selected' : ''; ?>>Partial</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-grid-3">
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-tasks"></i> Courier Status</label>
                        <select name="status" class="form-control" required>
                            <option value="pending" <?php echo ($courier['current_status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="collected" <?php echo ($courier['current_status'] == 'collected') ? 'selected' : ''; ?>>Collected</option>
                            <option value="in_transit" <?php echo ($courier['current_status'] == 'in_transit') ? 'selected' : ''; ?>>In Transit</option>
                            <option value="at_branch" <?php echo ($courier['current_status'] == 'at_branch') ? 'selected' : ''; ?>>At Branch</option>
                            <option value="out_for_delivery" <?php echo ($courier['current_status'] == 'out_for_delivery') ? 'selected' : ''; ?>>Out for Delivery</option>
                            <option value="delivered" <?php echo ($courier['current_status'] == 'delivered') ? 'selected' : ''; ?>>Delivered</option>
                            <option value="failed" <?php echo ($courier['current_status'] == 'failed') ? 'selected' : ''; ?>>Failed</option>
                            <option value="returned" <?php echo ($courier['current_status'] == 'returned') ? 'selected' : ''; ?>>Returned</option>
                            <option value="cancelled" <?php echo ($courier['current_status'] == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-map-marker-alt"></i> From Branch</label>
                        <select name="fromBranch" class="form-control" required>
                            <?php
                            $branch_sql = "SELECT * FROM branches WHERE status = 'active'";
                            $branch_result = $conn->query($branch_sql);
                            while($branch = $branch_result->fetch_assoc()) {
                                $selected = ($courier['from_branch_id'] == $branch['id']) ? 'selected' : '';
                                echo "<option value='{$branch['id']}' $selected>{$branch['branch_name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-map-marker-alt"></i> To Branch</label>
                        <select name="toBranch" class="form-control" required>
                            <?php
                            $branch_result = $conn->query($branch_sql);
                            while($branch = $branch_result->fetch_assoc()) {
                                $selected = ($courier['to_branch_id'] == $branch['id']) ? 'selected' : '';
                                echo "<option value='{$branch['id']}' $selected>{$branch['branch_name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label"><i class="fas fa-file-alt"></i> Description</label>
                    <textarea name="description" class="form-control" rows="3" 
                              placeholder="Enter any additional notes or description"><?php echo htmlspecialchars($courier['description']); ?></textarea>
                </div>
            </div>
            
            <div class="action-buttons">
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="fas fa-save"></i> Update Courier
                </button>
                <button type="button" class="btn btn-secondary" onclick="window.location.href='index.php'">
                    <i class="fas fa-times"></i> Cancel
                </button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('editCourierForm').addEventListener('submit', function(e) {
            // Validation check
            const requiredFields = document.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#f72585';
                } else {
                    field.style.borderColor = '#e0e0e0';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fill all required fields marked with *');
                return false;
            }
            
            // Show loading animation
            const submitBtn = document.getElementById('submitBtn');
            const originalText = submitBtn.innerHTML;
            
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
            submitBtn.disabled = true;
            
            // Allow form to submit
            return true;
        });
        
        // Form field focus effects
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('.form-control');
            
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.style.borderColor = 'var(--primary)';
                    this.style.boxShadow = '0 0 0 3px rgba(67, 97, 238, 0.1)';
                });
                
                input.addEventListener('blur', function() {
                    this.style.borderColor = '#e0e0e0';
                    this.style.boxShadow = 'none';
                });
            });
            
            // Auto-hide success message after 5 seconds
            const successMessage = document.getElementById('successMessage');
            if (successMessage) {
                setTimeout(() => {
                    successMessage.style.opacity = '0';
                    successMessage.style.transition = 'opacity 0.5s ease';
                    setTimeout(() => {
                        successMessage.style.display = 'none';
                    }, 500);
                }, 5000);
            }
        });
    </script>
</body>
</html>