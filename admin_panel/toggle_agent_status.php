<?php
session_start();
include '../config.php';

// Agent ID aur status get karo
$agent_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$new_status = isset($_GET['status']) ? $_GET['status'] : '';

// Check agar valid status hai
if($agent_id > 0 && ($new_status == 'active' || $new_status == 'inactive')) {
    // Database mein update karo
    $sql = "UPDATE users SET status = ?, updated_at = NOW() WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $new_status, $agent_id);
    $stmt->execute();
    $stmt->close();
}

// Direct manageAgent page par redirect karo
echo "<script>
    alert('✅ Agent status updated successfully!');
    window.location.href = 'index.php?page=manageAgent';
</script>";
exit();
?>


<?php
session_start();
include '../config.php';

$agent_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$new_status = isset($_GET['status']) ? $_GET['status'] : '';

// Basic validation
if($agent_id <= 0 || !in_array($new_status, ['active', 'inactive'])) {
    die("<script>alert('Invalid request!'); window.history.back();</script>");
}

// Agent ka naam get karo
$sql = "SELECT full_name FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $agent_id);
$stmt->execute();
$result = $stmt->get_result();
$agent = $result->fetch_assoc();
$agent_name = htmlspecialchars($agent['full_name'] ?? 'Agent');
$stmt->close();

// Update query
$sql = "UPDATE users SET status = ?, updated_at = NOW() WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $new_status, $agent_id);

if($stmt->execute()) {
    $action = $new_status == 'active' ? 'activated' : 'deactivated';
    $action_urdu = $new_status == 'active' ? 'active kar diya gaya' : 'deactive kar diya gaya';
    
    // Success page with auto redirect
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Status Updated</title>
        <style>
            body {
                margin: 0;
                padding: 0;
                background: linear-gradient(45deg, #667eea, #764ba2);
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                font-family: Arial, sans-serif;
            }
            .success-box {
                background: white;
                padding: 40px;
                border-radius: 15px;
                text-align: center;
                box-shadow: 0 10px 30px rgba(0,0,0,0.3);
                max-width: 500px;
                animation: popup 0.5s ease;
            }
            @keyframes popup {
                0% { transform: scale(0.5); opacity: 0; }
                100% { transform: scale(1); opacity: 1; }
            }
            .icon {
                font-size: 70px;
                color: #4CAF50;
                margin-bottom: 20px;
            }
            h2 {
                color: #333;
                margin-bottom: 15px;
            }
            p {
                color: #666;
                margin-bottom: 25px;
                font-size: 18px;
            }
            .agent-name {
                color: #2196F3;
                font-weight: bold;
            }
            .countdown {
                color: #888;
                font-size: 14px;
                margin-top: 20px;
            }
        </style>
    </head>
    <body>
        <div class='success-box'>
            <div class='icon'>✅</div>
            <h2>Kaam Ho Gaya!</h2>
            <p>Agent <span class='agent-name'>$agent_name</span><br>$action_urdu hai.</p>
            <div class='countdown' id='countdown'>5 seconds mein redirect ho raha hai...</div>
        </div>
        
        <script>
            var seconds = 5;
            var countdownElement = document.getElementById('countdown');
            
            var timer = setInterval(function() {
                seconds--;
                countdownElement.innerHTML = seconds + ' seconds mein redirect ho raha hai...';
                
                if(seconds <= 0) {
                    clearInterval(timer);
                    window.location.href = 'index.php?page=manageAgent';
                }
            }, 1000);
        </script>
    </body>
    </html>";
} else {
    echo "<script>
        alert('Error! Kuch problem hai.');
        window.history.back();
    </script>";
}

$stmt->close();
$conn->close();
?>