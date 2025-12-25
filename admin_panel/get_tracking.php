<?php
// get_tracking.php
include 'config.php';

// Get tracking number from POST request
$tracking_number = $_POST['tracking_number'] ?? '';

if(empty($tracking_number)) {
    echo '<div style="color: var(--danger-color); text-align: center; padding: 20px;">
            <i class="fas fa-exclamation-triangle"></i>
            Please enter a tracking number
          </div>';
    exit;
}

// Search in database for SPECIFIC tracking number
$sql = "SELECT c.*, 
               b1.branch_name as from_branch, 
               b2.branch_name as to_branch,
               u.full_name as agent_name
        FROM couriers c 
        LEFT JOIN branches b1 ON c.from_branch_id = b1.id 
        LEFT JOIN branches b2 ON c.to_branch_id = b2.id
        LEFT JOIN users u ON c.assigned_agent_id = u.id
        WHERE c.tracking_number = ?
        LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $tracking_number);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $shipment = $result->fetch_assoc();
    
    // Determine status class
    $statusClass = '';
    if($shipment['current_status'] == 'delivered') $statusClass = 'delivered';
    elseif(in_array($shipment['current_status'], ['in_transit', 'out_for_delivery'])) $statusClass = 'in-progress';
    else $statusClass = 'pending';
    
    // Create beautiful tracking result
    echo '<div class="tracking-details" style="background: white; border-radius: 15px; padding: 25px; box-shadow: 0 8px 20px rgba(0,0,0,0.08);">';
    
    echo '<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 2px solid #f0f0f0;">';
    echo '<h3 style="color: var(--primary-color); margin: 0;">
            <i class="fas fa-box"></i> Tracking Details
          </h3>';
    echo '<span class="status '.$statusClass.'" style="font-size: 14px; padding: 8px 16px;">
            '.ucfirst(str_replace("_", " ", $shipment['current_status'])).'
          </span>';
    echo '</div>';
    
    // Shipment Information
    echo '<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 25px;">';
    
    echo '<div>
            <h4 style="color: var(--gray-color); margin-bottom: 8px; font-size: 14px;">
              <i class="fas fa-hashtag"></i> Tracking Number
            </h4>
            <p style="font-size: 18px; font-weight: 600; color: var(--dark-color);">
              '.$shipment['tracking_number'].'
            </p>
          </div>';
          
    echo '<div>
            <h4 style="color: var(--gray-color); margin-bottom: 8px; font-size: 14px;">
              <i class="fas fa-calendar"></i> Created Date
            </h4>
            <p style="font-size: 16px; color: var(--dark-color);">
              '.date('F d, Y', strtotime($shipment['created_at'])).'
            </p>
          </div>';
    
    echo '</div>';
    
    // Sender & Receiver Info
    echo '<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 30px; margin-bottom: 30px;">';
    
    // Sender
    echo '<div style="background: #f8fafc; padding: 20px; border-radius: 10px; border-left: 4px solid var(--primary-color);">
            <h4 style="color: var(--primary-color); margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
              <i class="fas fa-user"></i> Sender Details
            </h4>
            <p style="margin-bottom: 8px;"><strong>Name:</strong> '.$shipment['sender_name'].'</p>
            <p style="margin-bottom: 8px;"><strong>Phone:</strong> '.$shipment['sender_phone'].'</p>
            <p style="margin-bottom: 8px;"><strong>Address:</strong> '.$shipment['sender_address'].'</p>
            <p><strong>From:</strong> '.$shipment['from_branch'].'</p>
          </div>';
    
    // Receiver
    echo '<div style="background: #f0f9ff; padding: 20px; border-radius: 10px; border-left: 4px solid var(--success-color);">
            <h4 style="color: var(--success-color); margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
              <i class="fas fa-user-friends"></i> Receiver Details
            </h4>
            <p style="margin-bottom: 8px;"><strong>Name:</strong> '.$shipment['receiver_name'].'</p>
            <p style="margin-bottom: 8px;"><strong>Phone:</strong> '.$shipment['receiver_phone'].'</p>
            <p style="margin-bottom: 8px;"><strong>Address:</strong> '.$shipment['receiver_address'].'</p>
            <p><strong>To:</strong> '.$shipment['to_branch'].'</p>
          </div>';
    
    echo '</div>';
    
    // Package & Payment Info
    echo '<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px;">';
    
    echo '<div style="text-align: center; padding: 15px; background: #fef3c7; border-radius: 10px;">
            <i class="fas fa-box-open" style="font-size: 24px; color: #f59e0b; margin-bottom: 10px;"></i>
            <h4 style="margin-bottom: 5px; font-size: 14px; color: var(--gray-color);">Package Type</h4>
            <p style="font-weight: 600; color: var(--dark-color);">'.ucfirst($shipment['package_type']).'</p>
          </div>';
          
    echo '<div style="text-align: center; padding: 15px; background: #dbeafe; border-radius: 10px;">
            <i class="fas fa-weight-hanging" style="font-size: 24px; color: #3b82f6; margin-bottom: 10px;"></i>
            <h4 style="margin-bottom: 5px; font-size: 14px; color: var(--gray-color);">Weight</h4>
            <p style="font-weight: 600; color: var(--dark-color);">'.$shipment['weight'].' kg</p>
          </div>';
          
    echo '<div style="text-align: center; padding: 15px; background: #dcfce7; border-radius: 10px;">
            <i class="fas fa-money-bill-wave" style="font-size: 24px; color: #10b981; margin-bottom: 10px;"></i>
            <h4 style="margin-bottom: 5px; font-size: 14px; color: var(--gray-color);">Charges</h4>
            <p style="font-weight: 600; color: var(--dark-color);">PKR '.number_format($shipment['charges'], 2).'</p>
            <small style="color: var(--gray-color);">Status: '.ucfirst($shipment['payment_status']).'</small>
          </div>';
    
    echo '</div>';
    
    // Timeline
    echo '<div>
            <h4 style="color: var(--dark-color); margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
              <i class="fas fa-road"></i> Shipment Journey
            </h4>
            <div class="track-timeline">';
    
    // Timeline items based on status
    $timeline_items = [
        ['pending', 'Shipment Created', $shipment['created_at']],
        ['collected', 'Collected from Sender', $shipment['pickup_date'] ?? ''],
        ['in_transit', 'In Transit', $shipment['transit_date'] ?? ''],
        ['at_branch', 'Arrived at Destination', $shipment['arrival_date'] ?? ''],
        ['out_for_delivery', 'Out for Delivery', $shipment['out_for_delivery_date'] ?? ''],
        ['delivered', 'Delivered Successfully', $shipment['delivered_date'] ?? '']
    ];
    
    foreach($timeline_items as $item) {
        list($status, $title, $date) = $item;
        
        $is_active = false;
        $is_completed = false;
        
        // Check current status
        if($shipment['current_status'] == $status) {
            $is_active = true;
        } elseif(array_search($shipment['current_status'], array_column($timeline_items, 0)) >= array_search($status, array_column($timeline_items, 0))) {
            $is_completed = true;
        }
        
        echo '<div class="timeline-item '.($is_active ? 'active' : '').' '.($is_completed ? 'completed' : '').'">
                <div class="timeline-date">'.(!empty($date) ? date('M d, Y H:i', strtotime($date)) : 'Pending').'</div>
                <div class="timeline-title">'.$title.'</div>
                <div class="timeline-desc">'.($is_completed ? 'Completed' : ($is_active ? 'In Progress' : 'Pending')).'</div>
              </div>';
    }
    
    echo '</div></div>';
    
    echo '</div>'; // Close tracking-details div
    
} else {
    // No tracking number found
    echo '<div style="text-align: center; padding: 40px; background: #fef2f2; border-radius: 15px; border: 2px dashed #fecaca;">
            <i class="fas fa-search" style="font-size: 64px; color: #ef4444; margin-bottom: 20px;"></i>
            <h3 style="color: #dc2626; margin-bottom: 10px;">Tracking Number Not Found</h3>
            <p style="color: #6b7280; margin-bottom: 20px;">
              No shipment found with tracking number: <strong>'.$tracking_number.'</strong>
            </p>
            <p style="color: #9ca3af; font-size: 14px;">
              Please check the number and try again.
            </p>
          </div>';
}

$conn->close();
?>