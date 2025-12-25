<?php
// [file name]: update_customer.php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_id = intval($_POST['customer_id']);
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $username = trim($_POST['username']);
    $city = trim($_POST['city'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $status = $_POST['status'];
    
    // Validation
    $errors = [];
    
    if (empty($full_name)) $errors[] = "Full name is required";
    if (empty($email)) $errors[] = "Email is required";
    if (empty($phone)) $errors[] = "Phone is required";
    if (empty($username)) $errors[] = "Username is required";
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    // Check if username or email already exists for other users
    $check_sql = "SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ssi", $username, $email, $customer_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        $_SESSION['error_message'] = 'Username or email already exists for another user!';
        header("Location: edit_customer.php?id=$customer_id");
        exit();
    }
    $check_stmt->close();
    
    // Update query
    $sql = "UPDATE users SET 
            full_name = ?,
            email = ?,
            phone = ?,
            username = ?,
            city = ?,
            address = ?,
            status = ?
            WHERE id = ? AND user_type = 'customer'";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssi", $full_name, $email, $phone, $username, $city, $address, $status, $customer_id);
    
    if ($stmt->execute()) {
        // Update password if provided
        if (!empty($_POST['password'])) {
            $new_password = md5($_POST['password']);
            $password_sql = "UPDATE users SET password = ? WHERE id = ?";
            $password_stmt = $conn->prepare($password_sql);
            $password_stmt->bind_param("si", $new_password, $customer_id);
            $password_stmt->execute();
            $password_stmt->close();
        }
        
        // Log activity
        $user_id = $_SESSION['user_id'] ?? 1;
        $activity_sql = "INSERT INTO activity_log (user_id, activity_type, description) VALUES (?, 'update', ?)";
        $activity_stmt = $conn->prepare($activity_sql);
        $description = "Updated customer ID: " . $customer_id;
        $activity_stmt->bind_param("is", $user_id, $description);
        $activity_stmt->execute();
        $activity_stmt->close();
        
        $_SESSION['success_message'] = 'Customer updated successfully!';
    } else {
        $_SESSION['error_message'] = 'Error updating customer: ' . $conn->error;
    }
    $stmt->close();
}

// Redirect back to edit page
header("Location: edit_customer.php?id=$customer_id");
exit();
?>