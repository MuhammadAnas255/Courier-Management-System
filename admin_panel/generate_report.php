<?php
session_start();
include 'config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Get report parameters
$report_type = $_POST['report_type'] ?? 'shipment';
$report_format = $_POST['report_format'] ?? 'pdf';
$start_date = $_POST['start_date'] ?? '';
$end_date = $_POST['end_date'] ?? '';
$branch_id = $_POST['branch_id'] ?? 'all';
$status_filter = $_POST['status'] ?? 'all';
$agent_id = $_POST['agent_id'] ?? 'all';
$courier_type = $_POST['courier_type'] ?? 'all';

// Build filename
$filename = $report_type . '_report_' . date('Y-m-d_H-i-s') . '.' . $report_format;

// Build WHERE clause
$where_conditions = [];
$params = [];
$types = '';

if ($start_date && $end_date) {
    $where_conditions[] = "DATE(c.created_at) BETWEEN ? AND ?";
    $params[] = $start_date;
    $params[] = $end_date;
    $types .= 'ss';
}

if ($branch_id != 'all') {
    $where_conditions[] = "(c.from_branch_id = ? OR c.to_branch_id = ?)";
    $params[] = $branch_id;
    $params[] = $branch_id;
    $types .= 'ii';
}

if ($status_filter != 'all') {
    $where_conditions[] = "c.current_status = ?";
    $params[] = $status_filter;
    $types .= 's';
}

if ($agent_id != 'all') {
    $where_conditions[] = "c.assigned_agent_id = ?";
    $params[] = $agent_id;
    $types .= 'i';
}

if ($courier_type != 'all') {
    $where_conditions[] = "c.package_type = ?";
    $params[] = $courier_type;
    $types .= 's';
}

$where_sql = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

// Generate report based on type
switch ($report_type) {
    case 'shipment':
        generateShipmentReport($conn, $where_sql, $params, $types, $filename, $report_format);
        break;
    case 'agent':
        generateAgentReport($conn, $where_sql, $params, $types, $filename, $report_format);
        break;
    case 'financial':
        generateFinancialReport($conn, $where_sql, $params, $types, $filename, $report_format);
        break;
    case 'customer':
        generateCustomerReport($conn, $where_sql, $params, $types, $filename, $report_format);
        break;
    default:
        generateShipmentReport($conn, $where_sql, $params, $types, $filename, $report_format);
}

// Function to generate shipment report
function generateShipmentReport($conn, $where_sql, $params, $types, $filename, $format) {
    $sql = "SELECT 
        c.tracking_number,
        c.sender_name,
        c.sender_phone,
        c.receiver_name,
        c.receiver_phone,
        b1.branch_name as from_branch,
        b2.branch_name as to_branch,
        c.package_type,
        c.weight,
        c.charges,
        c.current_status,
        c.payment_status,
        DATE(c.created_at) as created_date,
        DATE(c.estimated_delivery) as estimated_delivery,
        c.actual_delivery
    FROM couriers c
    LEFT JOIN branches b1 ON c.from_branch_id = b1.id
    LEFT JOIN branches b2 ON c.to_branch_id = b2.id
    $where_sql
    ORDER BY c.created_at DESC";
    
    $stmt = $conn->prepare($sql);
    if ($types && !empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Save to reports table
    saveReportToDatabase($conn, $sql, $filename, $format, $_SESSION['user_id']);
    
    // Output based on format
    switch ($format) {
        case 'csv':
            generateCSV($result, $filename, 'Shipment Report');
            break;
        case 'excel':
            generateExcel($result, $filename, 'Shipment Report');
            break;
        case 'pdf':
            generatePDF($result, $filename, 'Shipment Report');
            break;
        default:
            generateCSV($result, $filename, 'Shipment Report');
    }
}

// Function to generate CSV
function generateCSV($result, $filename, $title) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    $output = fopen('php://output', 'w');
    
    // Add headers
    $headers = [];
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $headers = array_keys($row);
        fputcsv($output, $headers);
        
        // Reset pointer
        $result->data_seek(0);
    }
    
    // Add data
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }
    
    fclose($output);
    exit();
}

// Function to generate Excel (simple HTML table for now)
function generateExcel($result, $filename, $title) {
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    echo '<html><head><meta charset="UTF-8"></head><body>';
    echo '<h2>' . $title . '</h2>';
    echo '<h3>Generated on: ' . date('Y-m-d H:i:s') . '</h3>';
    
    if ($result->num_rows > 0) {
        echo '<table border="1">';
        
        // Headers
        echo '<tr style="background-color:#f2f2f2;">';
        $row = $result->fetch_assoc();
        foreach ($row as $key => $value) {
            echo '<th>' . ucwords(str_replace('_', ' ', $key)) . '</th>';
        }
        echo '</tr>';
        
        // Reset pointer
        $result->data_seek(0);
        
        // Data rows
        while ($row = $result->fetch_assoc()) {
            echo '<tr>';
            foreach ($row as $value) {
                echo '<td>' . htmlspecialchars($value) . '</td>';
            }
            echo '</tr>';
        }
        
        echo '</table>';
    } else {
        echo '<p>No data found for the selected criteria.</p>';
    }
    
    echo '</body></html>';
    exit();
}

// Function to generate PDF
function generatePDF($result, $filename, $title) {
    // Data store karo session mein ya temporary file mein
    $_SESSION['pdf_data'] = [
        'result_data' => [],
        'title' => $title,
        'headers' => [],
        'filename' => $filename
    ];
    
    // Data collect karo
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['pdf_data']['headers'] = array_keys($row);
        
        // Reset pointer
        $result->data_seek(0);
        
        // All data store karo
        while ($row = $result->fetch_assoc()) {
            $_SESSION['pdf_data']['result_data'][] = $row;
        }
    }
    
    // PDF generation page par redirect karo
    header('Location: generate_pdf_report.php');
    exit();
}

// Save report to database
function saveReportToDatabase($conn, $query, $filename, $format, $user_id) {
    $sql = "INSERT INTO reports (report_name, report_type, file_path, file_type, generated_by, parameters) 
            VALUES (?, 'custom', ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $report_name = 'Generated Report - ' . date('Y-m-d H:i:s');
    $file_path = 'reports/' . $filename;
    $params = json_encode(['query' => $query]);
    
    $stmt->bind_param('sssis', $report_name, $file_path, $format, $user_id, $params);
    $stmt->execute();
}
?>