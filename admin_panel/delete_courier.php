<?php
session_start();
include 'config.php';

// Debug: Check session
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!-- Debug: Session check -->";
echo "<!-- User ID in session: " . (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'NOT SET') . " -->";

// Check if user is logged in - SIMPLIFIED VERSION
if(!isset($_SESSION['user_id'])) {
    echo "<!-- Redirecting to login -->";
    header("Location: login.php");
    exit();
}

// Get courier ID
$courier_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

echo "<!-- Deleting courier ID: $courier_id -->";

if($courier_id > 0) {
    try {
        // Start transaction
        $conn->begin_transaction();
        
        echo "<!-- Transaction started -->";
        
        // First, delete related records from status_history
        $sql1 = "DELETE FROM status_history WHERE courier_id = ?";
        $stmt1 = $conn->prepare($sql1);
        if($stmt1) {
            $stmt1->bind_param("i", $courier_id);
            $stmt1->execute();
            $stmt1->close();
            echo "<!-- Status history deleted -->";
        }
        
        // Then, delete sms notifications (if table exists)
        $sql2 = "DELETE FROM sms_notifications WHERE courier_id = ?";
        $stmt2 = $conn->prepare($sql2);
        if($stmt2) {
            $stmt2->bind_param("i", $courier_id);
            $stmt2->execute();
            $stmt2->close();
            echo "<!-- SMS notifications deleted -->";
        }
        
        // Finally, delete courier
        $sql3 = "DELETE FROM couriers WHERE id = ?";
        $stmt3 = $conn->prepare($sql3);
        $stmt3->bind_param("i", $courier_id);
        
        if($stmt3->execute()) {
            $conn->commit();
            echo "<!-- Courier deleted successfully -->";
            
            // Activity log
            $user_id = $_SESSION['user_id'];
            $activity_desc = "Deleted courier ID: $courier_id";
            $activity_sql = "INSERT INTO activity_log (user_id, activity_type, description) 
                           VALUES (?, 'delete', ?)";
            $stmt4 = $conn->prepare($activity_sql);
            if($stmt4) {
                $stmt4->bind_param("is", $user_id, $activity_desc);
                $stmt4->execute();
                $stmt4->close();
                echo "<!-- Activity logged -->";
            }
            
            $_SESSION['success_message'] = '✅ Courier deleted successfully!';
            echo "<!-- Success message set in session -->";
        } else {
            $conn->rollback();
            $_SESSION['error_message'] = '❌ Error deleting courier!';
            echo "<!-- Rollback executed -->";
        }
        
        $stmt3->close();
    } catch (Exception $e) {
        if (isset($conn)) {
            $conn->rollback();
        }
        $_SESSION['error_message'] = '❌ Error: ' . $e->getMessage();
        echo "<!-- Exception caught: " . $e->getMessage() . " -->";
    }
} else {
    $_SESSION['error_message'] = '❌ Invalid courier ID!';
    echo "<!-- Invalid courier ID -->";
}

$conn->close();

echo "<!-- Redirecting to index.php -->";
// Force redirect with JavaScript as well
echo "<script>
    setTimeout(function() {
        window.location.href = 'index.php';
    }, 100);
</script>";

// PHP redirect
header("Location: index.php");
exit();
?>