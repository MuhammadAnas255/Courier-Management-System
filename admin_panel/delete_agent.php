<?php
session_start();
include '../config.php';

// Get agent ID
$agent_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($agent_id > 0) {
    // Pehle agent ka naam nikalo
    $sql = "SELECT full_name FROM users WHERE id = ? AND user_type = 'agent'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $agent_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows > 0) {
        $agent = $result->fetch_assoc();
        $agent_name = htmlspecialchars($agent['full_name']);
        
        // Soft delete - status inactive karo
        $update_sql = "UPDATE users SET status = 'inactive', updated_at = NOW() WHERE id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("i", $agent_id);
        
        if($update_stmt->execute()) {
            // Success with nice popup
            echo "<!DOCTYPE html>
            <html>
            <head>
                <title>Agent Deleted</title>
                <style>
                    * {
                        margin: 0;
                        padding: 0;
                        box-sizing: border-box;
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    }
                    
                    body {
                        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        min-height: 100vh;
                        padding: 20px;
                    }
                    
                    .success-box {
                        background: white;
                        border-radius: 20px;
                        padding: 40px;
                        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                        text-align: center;
                        max-width: 500px;
                        width: 100%;
                        animation: fadeIn 0.5s ease;
                    }
                    
                    @keyframes fadeIn {
                        from { opacity: 0; transform: translateY(-30px); }
                        to { opacity: 1; transform: translateY(0); }
                    }
                    
                    .icon {
                        font-size: 80px;
                        color: #4ade80;
                        margin-bottom: 20px;
                    }
                    
                    h1 {
                        color: #333;
                        margin-bottom: 15px;
                        font-size: 28px;
                    }
                    
                    p {
                        color: #666;
                        margin-bottom: 25px;
                        font-size: 18px;
                        line-height: 1.5;
                    }
                    
                    .agent-name {
                        color: #4361ee;
                        font-weight: bold;
                    }
                    
                    .countdown {
                        color: #888;
                        font-size: 14px;
                        margin-top: 20px;
                    }
                    
                    .loader {
                        width: 100%;
                        height: 4px;
                        background: #f0f0f0;
                        border-radius: 2px;
                        margin-top: 20px;
                        overflow: hidden;
                    }
                    
                    .loader-bar {
                        height: 100%;
                        width: 0%;
                        background: linear-gradient(90deg, #4ade80, #4361ee);
                        border-radius: 2px;
                        animation: loading 3s linear forwards;
                    }
                    
                    @keyframes loading {
                        to { width: 100%; }
                    }
                </style>
            </head>
            <body>
                <div class='success-box'>
                    <div class='icon'>✅</div>
                    <h1>Agent Deleted Successfully!</h1>
                    <p>Agent <span class='agent-name'>$agent_name</span> has been deleted.</p>
                    <p style='font-size: 16px; color: #666;'>Agent has been marked as inactive in the system.</p>
                    
                    <div class='loader'>
                        <div class='loader-bar'></div>
                    </div>
                    <p class='countdown' id='countdown'>Redirecting to dashboard in 3 seconds...</p>
                </div>
                
                <script>
                    var seconds = 3;
                    var countdownElement = document.getElementById('countdown');
                    
                    var timer = setInterval(function() {
                        seconds--;
                        countdownElement.innerHTML = 'Redirecting to dashboard in ' + seconds + ' seconds...';
                        
                        if(seconds <= 0) {
                            clearInterval(timer);
                            window.location.href = 'index.php';
                        }
                    }, 1000);
                </script>
            </body>
            </html>";
        } else {
            echo "<script>
                alert('❌ Error deleting agent!');
                window.history.back();
            </script>";
        }
        $update_stmt->close();
    } else {
        echo "<script>
            alert('Agent not found!');
            window.location.href = 'index.php';
        </script>";
    }
    $stmt->close();
} else {
    echo "<script>
        alert('Invalid agent ID!');
        window.location.href = 'index.php';
    </script>";
}

$conn->close();
?>