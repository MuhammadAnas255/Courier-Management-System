<?php
session_start();
include 'config.php';

$customer_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch customer details
$sql = "SELECT * FROM users WHERE id = ? AND user_type = 'customer'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Customer not found!";
    exit();
}

$customer = $result->fetch_assoc();

// Get shipment statistics
$stats_sql = "SELECT 
        COUNT(*) as total_shipments,
        SUM(CASE WHEN current_status = 'delivered' THEN 1 ELSE 0 END) as delivered,
        SUM(CASE WHEN current_status IN ('in_transit', 'at_branch', 'out_for_delivery') THEN 1 ELSE 0 END) as in_progress,
        SUM(CASE WHEN current_status = 'pending' THEN 1 ELSE 0 END) as pending,
        SUM(charges) as total_spent,
        SUM(CASE WHEN payment_status = 'paid' THEN charges ELSE 0 END) as paid_amount
        FROM couriers 
        WHERE customer_id = ?";
$stats_stmt = $conn->prepare($stats_sql);
$stats_stmt->bind_param("i", $customer_id);
$stats_stmt->execute();
$stats_result = $stats_stmt->get_result();
$stats = $stats_result->fetch_assoc();

// Get recent shipments
$shipments_sql = "SELECT c.*, b1.branch_name as from_branch, b2.branch_name as to_branch 
                 FROM couriers c 
                 LEFT JOIN branches b1 ON c.from_branch_id = b1.id 
                 LEFT JOIN branches b2 ON c.to_branch_id = b2.id 
                 WHERE c.customer_id = ? 
                 ORDER BY c.created_at DESC";
$shipments_stmt = $conn->prepare($shipments_sql);
$shipments_stmt->bind_param("i", $customer_id);
$shipments_stmt->execute();
$shipments_result = $shipments_stmt->get_result();

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Details - CourierPro</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background-color: #f5f7fb;
            color: #212529;
            padding: 20px;
        }
        
        .customer-details-container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            overflow: hidden;
            animation: fadeIn 0.5s ease;
        }
        
        .customer-header {
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            color: white;
            padding: 30px;
            display: flex;
            align-items: center;
            gap: 30px;
        }
        
        .customer-avatar-large {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4cc9f0, #4361ee);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            font-weight: bold;
            color: white;
            border: 4px solid white;
        }
        
        .customer-info h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        .customer-info p {
            opacity: 0.9;
            margin-bottom: 5px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            margin-top: 10px;
        }
        
        .status-active {
            background-color: rgba(76, 201, 240, 0.2);
            color: #4cc9f0;
        }
        
        .status-inactive {
            background-color: rgba(239, 68, 68, 0.2);
            color: #ef4444;
        }
        
        .customer-content {
            padding: 30px;
        }
        
        .section-title {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #212529;
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .section-title i {
            color: #4361ee;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            transition: transform 0.3s ease;
            border-left: 4px solid #4361ee;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            background: white;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        
        .stat-number {
            font-size: 36px;
            font-weight: bold;
            color: #4361ee;
            margin-bottom: 10px;
        }
        
        .stat-label {
            color: #6c757d;
            font-size: 16px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .info-section {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 12px;
        }
        
        .info-item {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .info-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        
        .info-label {
            font-weight: 600;
            color: #6c757d;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 16px;
        }
        
        .shipments-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .shipments-table th {
            background-color: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #212529;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .shipments-table td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .shipments-table tr:hover {
            background-color: #f9f9f9;
        }
        
        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
            display: inline-block;
        }
        
        .status.delivered {
            background-color: rgba(34, 197, 94, 0.1);
            color: #22c55e;
        }
        
        .status.in-progress {
            background-color: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
        }
        
        .status.pending {
            background-color: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }
        
        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 25px;
            background-color: #4361ee;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 500;
            margin-top: 20px;
            transition: all 0.3s ease;
        }
        
        .back-button:hover {
            background-color: #3a0ca3;
            transform: translateY(-3px);
        }
        
        .print-button {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 25px;
            background-color: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 500;
            margin-top: 20px;
            margin-left: 10px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        
        .print-button:hover {
            background-color: #5a6268;
            transform: translateY(-3px);
        }
        
        .actions-container {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        @media (max-width: 768px) {
            .customer-header {
                flex-direction: column;
                text-align: center;
                gap: 20px;
            }
            
            .customer-avatar-large {
                width: 80px;
                height: 80px;
                font-size: 32px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .actions-container {
                flex-direction: column;
            }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="customer-details-container">
        <!-- Customer Header -->
        <div class="customer-header">
            <div class="customer-avatar-large">
                <?php echo strtoupper(substr($customer['full_name'], 0, 2)); ?>
            </div>
            <div class="customer-info">
                <h1><?php echo htmlspecialchars($customer['full_name']); ?></h1>
                <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($customer['email']); ?></p>
                <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($customer['phone']); ?></p>
                <p><i class="fas fa-user-tag"></i> Customer Account</p>
                <span class="status-badge <?php echo $customer['status'] == 'active' ? 'status-active' : 'status-inactive'; ?>">
                    <i class="fas fa-circle"></i> <?php echo ucfirst($customer['status']); ?>
                </span>
            </div>
        </div>
        
        <!-- Customer Content -->
        <div class="customer-content">
            <!-- Statistics -->
            <h2 class="section-title">
                <i class="fas fa-chart-bar"></i>
                Shipping Statistics
            </h2>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['total_shipments'] ?? 0; ?></div>
                    <div class="stat-label">Total Shipments</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['delivered'] ?? 0; ?></div>
                    <div class="stat-label">Delivered</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['in_progress'] ?? 0; ?></div>
                    <div class="stat-label">In Progress</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-number">PKR <?php echo number_format($stats['total_spent'] ?? 0, 2); ?></div>
                    <div class="stat-label">Total Spent</div>
                </div>
            </div>
            
            <!-- Customer Information -->
            <h2 class="section-title">
                <i class="fas fa-user-circle"></i>
                Customer Information
            </h2>
            
            <div class="info-grid">
                <div class="info-section">
                    <h3 style="color: #4361ee; margin-bottom: 20px;">Account Details</h3>
                    
                    <div class="info-item">
                        <div class="info-label">Username</div>
                        <div class="info-value"><?php echo htmlspecialchars($customer['username']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Account Status</div>
                        <div class="info-value">
                            <span class="status-badge <?php echo $customer['status'] == 'active' ? 'status-active' : 'status-inactive'; ?>">
                                <?php echo ucfirst($customer['status']); ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Member Since</div>
                        <div class="info-value"><?php echo date('F d, Y', strtotime($customer['created_at'])); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Last Login</div>
                        <div class="info-value">
                            <?php 
                            if ($customer['last_login']) {
                                echo date('F d, Y h:i A', strtotime($customer['last_login']));
                            } else {
                                echo 'Never logged in';
                            }
                            ?>
                        </div>
                    </div>
                </div>
                
                <div class="info-section">
                    <h3 style="color: #4361ee; margin-bottom: 20px;">Contact Information</h3>
                    
                    <div class="info-item">
                        <div class="info-label">Email Address</div>
                        <div class="info-value"><?php echo htmlspecialchars($customer['email']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Phone Number</div>
                        <div class="info-value"><?php echo htmlspecialchars($customer['phone']); ?></div>
                    </div>
                    
                    <?php if($customer['city']): ?>
                    <div class="info-item">
                        <div class="info-label">City</div>
                        <div class="info-value"><?php echo htmlspecialchars($customer['city']); ?></div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($customer['address']): ?>
                    <div class="info-item">
                        <div class="info-label">Address</div>
                        <div class="info-value"><?php echo htmlspecialchars($customer['address']); ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Recent Shipments -->
            <?php if($shipments_result->num_rows > 0): ?>
            <h2 class="section-title">
                <i class="fas fa-shipping-fast"></i>
                Recent Shipments
            </h2>
            
            <table class="shipments-table">
                <thead>
                    <tr>
                        <th>Tracking No.</th>
                        <th>Destination</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Amount</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($shipment = $shipments_result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <a href="view_courier_details.php?id=<?php echo $shipment['id']; ?>" style="color: #4361ee; text-decoration: none;">
                                <?php echo $shipment['tracking_number']; ?>
                            </a>
                        </td>
                        <td><?php echo $shipment['to_branch']; ?></td>
                        <td><?php echo ucfirst($shipment['package_type']); ?></td>
                        <td>
                            <?php 
                            $statusClass = '';
                            if($shipment['current_status'] == 'delivered') $statusClass = 'delivered';
                            elseif(in_array($shipment['current_status'], ['in_transit', 'out_for_delivery'])) $statusClass = 'in-progress';
                            else $statusClass = 'pending';
                            ?>
                            <span class="status <?php echo $statusClass; ?>">
                                <?php echo ucfirst(str_replace('_', ' ', $shipment['current_status'])); ?>
                            </span>
                        </td>
                        <td>PKR <?php echo number_format($shipment['charges'], 2); ?></td>
                        <td><?php echo date('M d, Y', strtotime($shipment['created_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div style="text-align: center; padding: 40px; background: #f8f9fa; border-radius: 12px;">
                <i class="fas fa-box" style="font-size: 64px; color: #ccc; margin-bottom: 20px;"></i>
                <h3 style="color: #6c757d; margin-bottom: 10px;">No Shipments Yet</h3>
                <p style="color: #6c757d;">This customer hasn't created any shipments yet.</p>
            </div>
            <?php endif; ?>
            
            <!-- Action Buttons -->
            <div class="actions-container">
                <a href="index.php" class="back-button">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
                
                <button onclick="window.print()" class="print-button">
                    <i class="fas fa-print"></i> Print Details
                </button>
            </div>
        </div>
    </div>
    
    <script>
        // Add print functionality
        function printCustomerDetails() {
            const printContent = document.querySelector('.customer-details-container').innerHTML;
            const originalContent = document.body.innerHTML;
            
            document.body.innerHTML = `
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Customer Details - <?php echo $customer['full_name']; ?></title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 20px; }
                        .print-header { text-align: center; margin-bottom: 30px; }
                        .customer-info { margin-bottom: 20px; }
                        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                        th { background-color: #f2f2f2; }
                        .section { margin-bottom: 30px; }
                    </style>
                </head>
                <body>
                    <div class="print-header">
                        <h1>Customer Details Report</h1>
                        <p>Generated on: ${new Date().toLocaleDateString()}</p>
                    </div>
                    ${printContent}
                </body>
                </html>
            `;
            
            window.print();
            document.body.innerHTML = originalContent;
            window.location.reload();
        }
    </script>
</body>
</html>