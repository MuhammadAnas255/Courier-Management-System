<!-- view_agent_details.php - FIXED VERSION -->
<?php
session_start();
include 'config.php';

$agent_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($agent_id == 0) {
    die("<div style='text-align:center; padding:50px; font-family:Poppins;'>
            <h2 style='color:#ef4444;'>❌ Invalid Agent ID</h2>
            <p>Please provide a valid agent ID.</p>
            <a href='javascript:window.close()' style='display:inline-block; margin-top:20px; padding:10px 20px; background:#4361ee; color:white; text-decoration:none; border-radius:5px;'>
                Close Window
            </a>
        </div>");
}

// Fetch agent details
$sql = "SELECT u.*, b.branch_name 
        FROM users u 
        LEFT JOIN branches b ON u.branch_id = b.id 
        WHERE u.id = ? AND u.user_type = 'agent'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $agent_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0) {
    die("<div style='text-align:center; padding:50px; font-family:Poppins;'>
            <h2 style='color:#ef4444;'>❌ Agent Not Found</h2>
            <p>The requested agent does not exist.</p>
            <a href='javascript:window.close()' style='display:inline-block; margin-top:20px; padding:10px 20px; background:#4361ee; color:white; text-decoration:none; border-radius:5px;'>
                Close Window
            </a>
        </div>");
}

$agent = $result->fetch_assoc();

// Get agent statistics
$stats_sql = "SELECT 
    COUNT(*) as total_assigned,
    SUM(CASE WHEN current_status = 'delivered' THEN 1 ELSE 0 END) as delivered,
    SUM(CASE WHEN current_status IN ('in_transit', 'at_branch', 'out_for_delivery') THEN 1 ELSE 0 END) as in_progress,
    SUM(CASE WHEN current_status = 'pending' THEN 1 ELSE 0 END) as pending,
    SUM(charges) as total_handled,
    SUM(CASE WHEN payment_status = 'paid' THEN charges ELSE 0 END) as collected_amount
    FROM couriers 
    WHERE assigned_agent_id = ?";
$stats_stmt = $conn->prepare($stats_sql);
$stats_stmt->bind_param("i", $agent_id);
$stats_stmt->execute();
$stats_result = $stats_stmt->get_result();
$stats = $stats_result->fetch_assoc();

// Get recent shipments
$shipments_sql = "SELECT c.*, b1.branch_name as from_branch, b2.branch_name as to_branch 
                 FROM couriers c 
                 LEFT JOIN branches b1 ON c.from_branch_id = b1.id 
                 LEFT JOIN branches b2 ON c.to_branch_id = b2.id 
                 WHERE c.assigned_agent_id = ? 
                 ORDER BY c.created_at DESC 
                 LIMIT 10";
$shipments_stmt = $conn->prepare($shipments_sql);
$shipments_stmt->bind_param("i", $agent_id);
$shipments_stmt->execute();
$shipments_result = $shipments_stmt->get_result();

// Get initials for avatar
$initials = substr($agent['full_name'], 0, 2);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($agent['full_name']); ?> - Agent Details | CourierPro</title>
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
            min-height: 100vh;
        }
        
        .agent-details-container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            overflow: hidden;
            animation: fadeIn 0.5s ease;
        }
        
        /* HEADER SECTION */
        .agent-header {
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            color: white;
            padding: 30px;
            display: flex;
            align-items: center;
            gap: 30px;
            position: relative;
        }
        
        .agent-avatar-large {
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
            flex-shrink: 0;
        }
        
        .agent-info h1 {
            font-size: 32px;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .agent-info p {
            opacity: 0.9;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 10px;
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
        
        .header-actions {
            position: absolute;
            right: 30px;
            top: 30px;
            display: flex;
            gap: 10px;
        }
        
        .header-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        
        .header-btn:hover {
            background: rgba(255,255,255,0.3);
            transform: scale(1.1);
        }
        
        /* CONTENT SECTION */
        .agent-content {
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
        
        /* STATISTICS */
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
            transition: all 0.3s ease;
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
        
        /* INFO SECTIONS */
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
            font-size: 14px;
        }
        
        .info-value {
            font-size: 16px;
            color: #212529;
        }
        
        /* SHIPMENTS TABLE */
        .shipments-table-container {
            overflow-x: auto;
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
        
        /* STATUS BADGES */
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
        
        /* BUTTONS */
        .actions-container {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 25px;
            background-color: #4361ee;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 500;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(67, 97, 238, 0.2);
        }
        
        .btn-close {
            background-color: #6c757d;
        }
        
        .btn-close:hover {
            background-color: #5a6268;
        }
        
        .btn-print {
            background-color: #f59e0b;
        }
        
        .btn-print:hover {
            background-color: #d97706;
        }
        
        .btn-edit {
            background-color: #4ade80;
        }
        
        .btn-edit:hover {
            background-color: #22c55e;
        }
        
        .btn-sms {
            background-color: #9c27b0;
        }
        
        .btn-sms:hover {
            background-color: #7b1fa2;
        }
        
        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 40px;
            background: #f8f9fa;
            border-radius: 12px;
            margin-top: 20px;
        }
        
        .empty-state i {
            font-size: 64px;
            color: #ccc;
            margin-bottom: 20px;
        }
        
        .empty-state h3 {
            color: #6c757d;
            margin-bottom: 10px;
        }
        
        .empty-state p {
            color: #6c757d;
            margin-bottom: 20px;
        }
        
        /* PERFORMANCE BADGE */
        .performance-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            margin-top: 5px;
        }
        
        .performance-excellent {
            background-color: rgba(34, 197, 94, 0.1);
            color: #22c55e;
        }
        
        .performance-good {
            background-color: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
        }
        
        .performance-average {
            background-color: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }
        
        .performance-poor {
            background-color: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }
        
        /* ANIMATIONS */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* RESPONSIVE */
        @media (max-width: 768px) {
            .agent-header {
                flex-direction: column;
                text-align: center;
                gap: 20px;
                padding: 20px;
            }
            
            .agent-avatar-large {
                width: 80px;
                height: 80px;
                font-size: 32px;
            }
            
            .header-actions {
                position: relative;
                right: auto;
                top: auto;
                justify-content: center;
                margin-top: 15px;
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
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }
        
        /* PRINT STYLES */
        @media print {
            .header-actions,
            .actions-container,
            .header-btn {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="agent-details-container">
        <!-- Agent Header -->
        <div class="agent-header">
            <div class="agent-avatar-large">
                <?php echo strtoupper($initials); ?>
            </div>
            <div class="agent-info">
                <h1><?php echo htmlspecialchars($agent['full_name']); ?></h1>
                <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($agent['email']); ?></p>
                <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($agent['phone']); ?></p>
                <p><i class="fas fa-building"></i> <?php echo htmlspecialchars($agent['branch_name'] ?: 'No Branch Assigned'); ?></p>
                <span class="status-badge <?php echo $agent['status'] == 'active' ? 'status-active' : 'status-inactive'; ?>">
                    <i class="fas fa-circle"></i> <?php echo ucfirst($agent['status']); ?>
                </span>
            </div>
            
            <div class="header-actions">
                <button class="header-btn" onclick="window.close()" title="Close">
                    <i class="fas fa-times"></i>
                </button>
                <button class="header-btn" onclick="window.print()" title="Print">
                    <i class="fas fa-print"></i>
                </button>
                <button class="header-btn" onclick="editAgent()" title="Edit">
                    <i class="fas fa-edit"></i>
                </button>
            </div>
        </div>
        
        <!-- Agent Content -->
        <div class="agent-content">
            <!-- Performance Statistics -->
            <h2 class="section-title">
                <i class="fas fa-chart-bar"></i>
                Performance Statistics
            </h2>
            
            <div class="stats-grid">
                <?php
                // Calculate success rate
                $total_assigned = $stats['total_assigned'] ?? 0;
                $delivered = $stats['delivered'] ?? 0;
                $success_rate = ($total_assigned > 0) ? round(($delivered / $total_assigned) * 100) : 0;
                
                // Determine performance level
                if($success_rate >= 90) {
                    $perf_class = 'performance-excellent';
                    $perf_text = 'Excellent';
                } elseif($success_rate >= 75) {
                    $perf_class = 'performance-good';
                    $perf_text = 'Good';
                } elseif($success_rate >= 50) {
                    $perf_class = 'performance-average';
                    $perf_text = 'Average';
                } else {
                    $perf_class = 'performance-poor';
                    $perf_text = 'Needs Improvement';
                }
                ?>
                
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_assigned; ?></div>
                    <div class="stat-label">Total Shipments Assigned</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-number"><?php echo $delivered; ?></div>
                    <div class="stat-label">Successfully Delivered</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['in_progress'] ?? 0; ?></div>
                    <div class="stat-label">Currently In Progress</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-number"><?php echo $success_rate; ?>%</div>
                    <div class="stat-label">Success Rate</div>
                    <div class="performance-badge <?php echo $perf_class; ?>">
                        <i class="fas fa-star"></i> <?php echo $perf_text; ?>
                    </div>
                </div>
                
                <div class="stat-card" style="grid-column: span 2;">
                    <div class="stat-number" style="font-size: 28px;">
                        PKR <?php echo number_format($stats['total_handled'] ?? 0, 2); ?>
                    </div>
                    <div class="stat-label">
                        Total Value Handled (Collected: PKR <?php echo number_format($stats['collected_amount'] ?? 0, 2); ?>)
                    </div>
                </div>
            </div>
            
            <!-- Agent Information -->
            <h2 class="section-title">
                <i class="fas fa-user-circle"></i>
                Agent Information
            </h2>
            
            <div class="info-grid">
                <div class="info-section">
                    <h3 style="color: #4361ee; margin-bottom: 20px;">Account Details</h3>
                    
                    <div class="info-item">
                        <div class="info-label">Full Name</div>
                        <div class="info-value"><?php echo htmlspecialchars($agent['full_name']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Username</div>
                        <div class="info-value"><?php echo htmlspecialchars($agent['username']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Account Type</div>
                        <div class="info-value"><?php echo ucfirst(str_replace('-', ' ', $agent['user_type'])); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Account Status</div>
                        <div class="info-value">
                            <span class="status-badge <?php echo $agent['status'] == 'active' ? 'status-active' : 'status-inactive'; ?>">
                                <?php echo ucfirst($agent['status']); ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Member Since</div>
                        <div class="info-value"><?php echo date('F d, Y', strtotime($agent['created_at'])); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Last Login</div>
                        <div class="info-value">
                            <?php 
                            if ($agent['last_login'] && $agent['last_login'] != '0000-00-00 00:00:00') {
                                echo date('F d, Y h:i A', strtotime($agent['last_login']));
                            } else {
                                echo 'Never logged in';
                            }
                            ?>
                        </div>
                    </div>
                </div>
                
                <div class="info-section">
                    <h3 style="color: #4361ee; margin-bottom: 20px;">Contact & Location</h3>
                    
                    <div class="info-item">
                        <div class="info-label">Email Address</div>
                        <div class="info-value"><?php echo htmlspecialchars($agent['email']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Phone Number</div>
                        <div class="info-value"><?php echo htmlspecialchars($agent['phone']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Assigned Branch</div>
                        <div class="info-value"><?php echo htmlspecialchars($agent['branch_name'] ?: 'Not Assigned'); ?></div>
                    </div>
                    
                    <?php if($agent['city']): ?>
                    <div class="info-item">
                        <div class="info-label">City</div>
                        <div class="info-value"><?php echo htmlspecialchars($agent['city']); ?></div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($agent['address']): ?>
                    <div class="info-item">
                        <div class="info-label">Address</div>
                        <div class="info-value"><?php echo nl2br(htmlspecialchars($agent['address'])); ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Recent Shipments -->
            <h2 class="section-title">
                <i class="fas fa-shipping-fast"></i>
                Recent Shipments Assigned
            </h2>
            
            <?php if($shipments_result->num_rows > 0): ?>
            <div class="shipments-table-container">
                <table class="shipments-table">
                    <thead>
                        <tr>
                            <th>Tracking No.</th>
                            <th>Sender</th>
                            <th>Receiver</th>
                            <th>From/To</th>
                            <th>Status</th>
                            <th>Amount</th>
                            <th>Assigned Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($shipment = $shipments_result->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <a href="view_courier_details.php?id=<?php echo $shipment['id']; ?>" target="_blank" style="color: #4361ee; text-decoration: none;">
                                    <?php echo $shipment['tracking_number']; ?>
                                </a>
                            </td>
                            <td><?php echo htmlspecialchars($shipment['sender_name']); ?></td>
                            <td><?php echo htmlspecialchars($shipment['receiver_name']); ?></td>
                            <td>
                                <?php echo $shipment['from_branch']; ?> → 
                                <?php echo $shipment['to_branch']; ?>
                            </td>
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
            </div>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-box-open"></i>
                <h3>No Shipments Assigned Yet</h3>
                <p>This agent hasn't been assigned any shipments yet.</p>
            </div>
            <?php endif; ?>
            
            <!-- Action Buttons -->
            <div class="actions-container">
                <button class="btn btn-close" onclick="window.close()">
                    <i class="fas fa-times"></i> Close Window
                </button>
                
                <button class="btn btn-print" onclick="window.print()">
                    <i class="fas fa-print"></i> Print Details
                </button>
                
                <button class="btn btn-edit" onclick="editAgent()">
                    <i class="fas fa-edit"></i> Edit Agent
                </button>
                
               
            </div>
        </div>
    </div>

    <script>
    // Edit Agent
    function editAgent() {
        window.open('edit_agent.php?id=<?php echo $agent_id; ?>', '_blank');
    }
    
    // Send SMS
    function sendSMS() {
        const phone = '<?php echo $agent['phone']; ?>';
        const name = '<?php echo addslashes($agent['full_name']); ?>';
        window.open(`send_sms.php?phone=${encodeURIComponent(phone)}&name=${encodeURIComponent(name)}`, '_blank');
    }
    
    // Toggle Agent Status
    function toggleAgentStatus() {
        const currentStatus = '<?php echo $agent['status']; ?>';
        const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
        const action = currentStatus === 'active' ? 'deactivate' : 'activate';
        
        if(confirm(`Are you sure you want to ${action} this agent?`)) {
            fetch('toggle_agent_status.php?id=<?php echo $agent_id; ?>&status=' + newStatus)
                .then(response => response.json())
                .then(data => {
                    if(data.status === 'success') {
                        alert('Agent status updated successfully!');
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Network error. Please try again.');
                });
        }
    }
    
    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Escape to close
        if(e.key === 'Escape') {
            window.close();
        }
        // Ctrl+P to print
        if(e.ctrlKey && e.key === 'p') {
            e.preventDefault();
            window.print();
        }
        // Ctrl+E to edit
        if(e.ctrlKey && e.key === 'e') {
            e.preventDefault();
            editAgent();
        }
        // Ctrl+S to send SMS
        if(e.ctrlKey && e.key === 's') {
            e.preventDefault();
            sendSMS();
        }
    });
    
    // Print function
    function printDetails() {
        window.print();
    }
    
    // Page load animations
    document.addEventListener('DOMContentLoaded', function() {
        // Animate stat cards
        const statCards = document.querySelectorAll('.stat-card');
        statCards.forEach((card, index) => {
            setTimeout(() => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 100);
            }, index * 100);
        });
        
        // Animate info sections
        const infoSections = document.querySelectorAll('.info-section');
        infoSections.forEach((section, index) => {
            setTimeout(() => {
                section.style.opacity = '0';
                section.style.transform = 'translateY(20px)';
                section.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                
                setTimeout(() => {
                    section.style.opacity = '1';
                    section.style.transform = 'translateY(0)';
                }, 100);
            }, index * 150);
        });
    });
    
    // Show notification
    function showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        notification.className = 'notification';
        notification.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
            <span>${message}</span>
            <i class="fas fa-times" onclick="this.parentElement.remove()"></i>
        `;
        
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${type === 'success' ? '#10b981' : '#ef4444'};
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 9999;
            animation: slideIn 0.3s ease;
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            if(document.body.contains(notification)) {
                notification.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => notification.remove(), 300);
            }
        }, 5000);
    }
    </script>
</body>
</html>