<?php
// File: generate_report.php
// Direct report download - NO REDIRECTS, NO EXTRA PAGES

// Database connection
$servername = "localhost";
$username = "root"; // Change as per your setup
$password = ""; // Change as per your setup
$dbname = "courier_db"; // Change as per your setup

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get parameters from POST or GET
$start_date = isset($_REQUEST['start_date']) ? $_REQUEST['start_date'] : date('Y-m-01');
$end_date = isset($_REQUEST['end_date']) ? $_REQUEST['end_date'] : date('Y-m-d');
$format = isset($_REQUEST['report_format']) ? $_REQUEST['report_format'] : 'excel';
$report_type = isset($_REQUEST['report_type']) ? $_REQUEST['report_type'] : 'shipment';

// Basic validation
if (empty($start_date) || empty($end_date)) {
    die("Error: Please provide start and end dates");
}

if (strtotime($start_date) > strtotime($end_date)) {
    die("Error: Start date cannot be greater than end date");
}

// Build SQL query based on filters
$sql = "SELECT 
    tracking_number,
    sender_name,
    sender_phone,
    receiver_name,
    receiver_phone,
    current_status,
    charges as amount,
    package_type,
    payment_status,
    DATE(created_at) as date_created
    FROM couriers 
    WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date'";

// Additional filters
if (isset($_REQUEST['branch_id']) && $_REQUEST['branch_id'] != 'all') {
    $branch_id = intval($_REQUEST['branch_id']);
    $sql .= " AND (from_branch_id = $branch_id OR to_branch_id = $branch_id)";
}

if (isset($_REQUEST['status']) && $_REQUEST['status'] != 'all') {
    $status = $conn->real_escape_string($_REQUEST['status']);
    $sql .= " AND current_status = '$status'";
}

if (isset($_REQUEST['courier_type']) && $_REQUEST['courier_type'] != 'all') {
    $courier_type = $conn->real_escape_string($_REQUEST['courier_type']);
    $sql .= " AND package_type = '$courier_type'";
}

$sql .= " ORDER BY created_at DESC";

// Execute query
$result = $conn->query($sql);

// Generate report based on format
if ($format == 'pdf') {
    generatePDFReport($conn, $result, $start_date, $end_date, $report_type);
} elseif ($format == 'csv') {
    generateCSVReport($conn, $result, $start_date, $end_date, $report_type);
} else {
    generateExcelReport($conn, $result, $start_date, $end_date, $report_type);
}

$conn->close();

// ===================== REPORT GENERATION FUNCTIONS =====================

function generateExcelReport($conn, $result, $start_date, $end_date, $report_type) {
    $filename = "courier_report_" . date('Ymd_His') . ".xls";
    
    // Set headers for Excel download
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Pragma: no-cache");
    header("Expires: 0");
    
    // Start Excel content
    echo "<html>";
    echo "<head>";
    echo "<meta charset='UTF-8'>";
    echo "<style>";
    echo "table { border-collapse: collapse; width: 100%; }";
    echo "th { background-color: #4CAF50; color: white; font-weight: bold; padding: 8px; border: 1px solid #ddd; }";
    echo "td { padding: 8px; border: 1px solid #ddd; }";
    echo "tr:nth-child(even) { background-color: #f2f2f2; }";
    echo "</style>";
    echo "</head>";
    echo "<body>";
    
    // Report header
    echo "<h2>CourierPro Management System</h2>";
    echo "<h3>Shipment Report</h3>";
    echo "<p><strong>Report Period:</strong> $start_date to $end_date</p>";
    echo "<p><strong>Generated On:</strong> " . date('Y-m-d H:i:s') . "</p>";
    echo "<p><strong>Total Records:</strong> " . ($result ? $result->num_rows : 0) . "</p>";
    echo "<br>";
    
    // Data table
    if ($result && $result->num_rows > 0) {
        echo "<table border='1'>";
        echo "<tr>";
        echo "<th>#</th>";
        echo "<th>Tracking No</th>";
        echo "<th>Sender Name</th>";
        echo "<th>Sender Phone</th>";
        echo "<th>Receiver Name</th>";
        echo "<th>Receiver Phone</th>";
        echo "<th>Status</th>";
        echo "<th>Amount</th>";
        echo "<th>Package Type</th>";
        echo "<th>Payment Status</th>";
        echo "<th>Date</th>";
        echo "</tr>";
        
        $counter = 1;
        $total_amount = 0;
        
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $counter . "</td>";
            echo "<td>" . $row['tracking_number'] . "</td>";
            echo "<td>" . $row['sender_name'] . "</td>";
            echo "<td>" . $row['sender_phone'] . "</td>";
            echo "<td>" . $row['receiver_name'] . "</td>";
            echo "<td>" . $row['receiver_phone'] . "</td>";
            echo "<td>" . $row['current_status'] . "</td>";
            echo "<td>" . number_format($row['amount'], 2) . "</td>";
            echo "<td>" . $row['package_type'] . "</td>";
            echo "<td>" . $row['payment_status'] . "</td>";
            echo "<td>" . $row['date_created'] . "</td>";
            echo "</tr>";
            
            $total_amount += $row['amount'];
            $counter++;
        }
        
        // Summary row
        echo "<tr style='background-color: #e8f4ff; font-weight: bold;'>";
        echo "<td colspan='7' style='text-align: right;'>TOTAL:</td>";
        echo "<td>" . number_format($total_amount, 2) . "</td>";
        echo "<td colspan='3'></td>";
        echo "</tr>";
        
        echo "</table>";
    } else {
        echo "<p>No records found for the selected criteria.</p>";
    }
    
    echo "<br><br>";
    echo "<p style='font-size: 12px; color: #666;'>This is a computer generated report.</p>";
    echo "</body>";
    echo "</html>";
    
    exit();
}

function generateCSVReport($conn, $result, $start_date, $end_date, $report_type) {
    $filename = "courier_report_" . date('Ymd_His') . ".csv";
    
    // Set headers for CSV download
    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Pragma: no-cache");
    header("Expires: 0");
    
    // Open output stream
    $output = fopen('php://output', 'w');
    
    // Add BOM for UTF-8
    fwrite($output, "\xEF\xBB\xBF");
    
    // Header information
    fputcsv($output, ['CourierPro Management System']);
    fputcsv($output, ['Shipment Report']);
    fputcsv($output, ['Report Period:', $start_date . ' to ' . $end_date]);
    fputcsv($output, ['Generated On:', date('Y-m-d H:i:s')]);
    fputcsv($output, ['Total Records:', ($result ? $result->num_rows : 0)]);
    fputcsv($output, []); // Empty line
    
    // Column headers
    fputcsv($output, [
        '#',
        'Tracking No',
        'Sender Name',
        'Sender Phone',
        'Receiver Name',
        'Receiver Phone',
        'Status',
        'Amount',
        'Package Type',
        'Payment Status',
        'Date'
    ]);
    
    // Data rows
    if ($result && $result->num_rows > 0) {
        $counter = 1;
        $total_amount = 0;
        
        while ($row = $result->fetch_assoc()) {
            fputcsv($output, [
                $counter,
                $row['tracking_number'],
                $row['sender_name'],
                $row['sender_phone'],
                $row['receiver_name'],
                $row['receiver_phone'],
                $row['current_status'],
                number_format($row['amount'], 2),
                $row['package_type'],
                $row['payment_status'],
                $row['date_created']
            ]);
            
            $total_amount += $row['amount'];
            $counter++;
        }
        
        // Summary row
        fputcsv($output, []);
        fputcsv($output, ['', '', '', '', '', '', 'TOTAL:', number_format($total_amount, 2), '', '', '']);
    }
    
    fclose($output);
    exit();
}

function generatePDFReport($conn, $result, $start_date, $end_date, $report_type) {
    // Check if TCPDF is available
    if (file_exists('tcpdf/tcpdf.php') || file_exists('vendor/tecnickcom/tcpdf/tcpdf.php')) {
        generatePDFWithTCPDF($conn, $result, $start_date, $end_date, $report_type);
    } else {
        generatePDFWithFPDF($conn, $result, $start_date, $end_date, $report_type);
    }
}

function generatePDFWithTCPDF($conn, $result, $start_date, $end_date, $report_type) {
    // Include TCPDF library
    if (file_exists('tcpdf/tcpdf.php')) {
        require_once('tcpdf/tcpdf.php');
    } elseif (file_exists('vendor/tecnickcom/tcpdf/tcpdf.php')) {
        require_once('vendor/tecnickcom/tcpdf/tcpdf.php');
    } else {
        // Fallback to simple HTML if TCPDF not found
        generateSimplePDF($conn, $result, $start_date, $end_date, $report_type);
        return;
    }
    
    // Create new PDF document
    $pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
    
    // Set document information
    $pdf->SetCreator('CourierPro Management System');
    $pdf->SetAuthor('CourierPro');
    $pdf->SetTitle('Shipment Report');
    $pdf->SetSubject('Shipment Report');
    
    // Remove default header/footer
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    
    // Set margins
    $pdf->SetMargins(15, 15, 15);
    $pdf->SetAutoPageBreak(TRUE, 15);
    
    // Add a page
    $pdf->AddPage();
    
    // Set font
    $pdf->SetFont('helvetica', '', 10);
    
    // Report header
    $html = '<h1 style="text-align:center;color:#2c3e50;">CourierPro Management System</h1>';
    $html .= '<h2 style="text-align:center;color:#3498db;">Shipment Report</h2>';
    $html .= '<p><strong>Report Period:</strong> ' . $start_date . ' to ' . $end_date . '</p>';
    $html .= '<p><strong>Generated On:</strong> ' . date('Y-m-d H:i:s') . '</p>';
    $html .= '<p><strong>Total Records:</strong> ' . ($result ? $result->num_rows : 0) . '</p>';
    $html .= '<br>';
    
    // Create table
    if ($result && $result->num_rows > 0) {
        $html .= '<table border="1" cellpadding="4" style="border-collapse: collapse; width: 100%;">';
        $html .= '<thead>';
        $html .= '<tr style="background-color:#4CAF50;color:white;">';
        $html .= '<th style="width:5%;">#</th>';
        $html .= '<th style="width:12%;">Tracking No</th>';
        $html .= '<th style="width:12%;">Sender Name</th>';
        $html .= '<th style="width:10%;">Sender Phone</th>';
        $html .= '<th style="width:12%;">Receiver Name</th>';
        $html .= '<th style="width:10%;">Receiver Phone</th>';
        $html .= '<th style="width:8%;">Status</th>';
        $html .= '<th style="width:8%;">Amount</th>';
        $html .= '<th style="width:10%;">Package Type</th>';
        $html .= '<th style="width:10%;">Payment Status</th>';
        $html .= '<th style="width:8%;">Date</th>';
        $html .= '</tr>';
        $html .= '</thead>';
        $html .= '<tbody>';
        
        $counter = 1;
        $total_amount = 0;
        
        while ($row = $result->fetch_assoc()) {
            $row_bg = ($counter % 2 == 0) ? 'background-color:#f2f2f2;' : '';
            $html .= '<tr style="' . $row_bg . '">';
            $html .= '<td>' . $counter . '</td>';
            $html .= '<td>' . $row['tracking_number'] . '</td>';
            $html .= '<td>' . $row['sender_name'] . '</td>';
            $html .= '<td>' . $row['sender_phone'] . '</td>';
            $html .= '<td>' . $row['receiver_name'] . '</td>';
            $html .= '<td>' . $row['receiver_phone'] . '</td>';
            $html .= '<td>' . $row['current_status'] . '</td>';
            $html .= '<td style="text-align:right;">' . number_format($row['amount'], 2) . '</td>';
            $html .= '<td>' . $row['package_type'] . '</td>';
            $html .= '<td>' . $row['payment_status'] . '</td>';
            $html .= '<td>' . $row['date_created'] . '</td>';
            $html .= '</tr>';
            
            $total_amount += $row['amount'];
            $counter++;
        }
        
        // Summary row
        $html .= '<tr style="background-color:#e8f4ff;font-weight:bold;">';
        $html .= '<td colspan="7" style="text-align:right;">TOTAL:</td>';
        $html .= '<td style="text-align:right;">' . number_format($total_amount, 2) . '</td>';
        $html .= '<td colspan="3"></td>';
        $html .= '</tr>';
        
        $html .= '</tbody>';
        $html .= '</table>';
    } else {
        $html .= '<p style="color:#e74c3c;font-weight:bold;">No records found for the selected criteria.</p>';
    }
    
    // Footer
    $html .= '<br><br>';
    $html .= '<p style="font-size:10px;color:#666;text-align:center;">This is a computer generated report.</p>';
    
    // Write HTML content
    $pdf->writeHTML($html, true, false, true, false, '');
    
    // Close and output PDF document
    $filename = "courier_report_" . date('Ymd_His') . ".pdf";
    $pdf->Output($filename, 'D');
    exit();
}

function generatePDFWithFPDF($conn, $result, $start_date, $end_date, $report_type) {
    // Check if FPDF is available
    if (file_exists('fpdf/fpdf.php')) {
        require_once('fpdf/fpdf.php');
        
        // Create PDF
        $pdf = new FPDF('L', 'mm', 'A4');
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);
        
        // Title
        $pdf->Cell(0, 10, 'CourierPro Management System', 0, 1, 'C');
        $pdf->SetFont('Arial', 'B', 14);
        $pdf->Cell(0, 10, 'Shipment Report', 0, 1, 'C');
        
        // Report details
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(0, 6, 'Report Period: ' . $start_date . ' to ' . $end_date, 0, 1);
        $pdf->Cell(0, 6, 'Generated On: ' . date('Y-m-d H:i:s'), 0, 1);
        $pdf->Cell(0, 6, 'Total Records: ' . ($result ? $result->num_rows : 0), 0, 1);
        $pdf->Ln(10);
        
        // Create table header
        if ($result && $result->num_rows > 0) {
            // Table header
            $pdf->SetFont('Arial', 'B', 8);
            $pdf->Cell(10, 8, '#', 1);
            $pdf->Cell(25, 8, 'Tracking No', 1);
            $pdf->Cell(25, 8, 'Sender Name', 1);
            $pdf->Cell(25, 8, 'Sender Phone', 1);
            $pdf->Cell(25, 8, 'Receiver Name', 1);
            $pdf->Cell(25, 8, 'Receiver Phone', 1);
            $pdf->Cell(20, 8, 'Status', 1);
            $pdf->Cell(20, 8, 'Amount', 1);
            $pdf->Cell(20, 8, 'Package Type', 1);
            $pdf->Cell(25, 8, 'Payment Status', 1);
            $pdf->Cell(20, 8, 'Date', 1);
            $pdf->Ln();
            
            $pdf->SetFont('Arial', '', 8);
            $counter = 1;
            $total_amount = 0;
            
            while ($row = $result->fetch_assoc()) {
                $pdf->Cell(10, 8, $counter, 1);
                $pdf->Cell(25, 8, $row['tracking_number'], 1);
                $pdf->Cell(25, 8, substr($row['sender_name'], 0, 15), 1);
                $pdf->Cell(25, 8, $row['sender_phone'], 1);
                $pdf->Cell(25, 8, substr($row['receiver_name'], 0, 15), 1);
                $pdf->Cell(25, 8, $row['receiver_phone'], 1);
                $pdf->Cell(20, 8, $row['current_status'], 1);
                $pdf->Cell(20, 8, number_format($row['amount'], 2), 1);
                $pdf->Cell(20, 8, $row['package_type'], 1);
                $pdf->Cell(25, 8, $row['payment_status'], 1);
                $pdf->Cell(20, 8, $row['date_created'], 1);
                $pdf->Ln();
                
                $total_amount += $row['amount'];
                $counter++;
                
                // Add new page if needed
                if ($counter % 25 == 0) {
                    $pdf->AddPage('L');
                    // Re-add header
                    $pdf->SetFont('Arial', 'B', 8);
                    $pdf->Cell(10, 8, '#', 1);
                    $pdf->Cell(25, 8, 'Tracking No', 1);
                    $pdf->Cell(25, 8, 'Sender Name', 1);
                    $pdf->Cell(25, 8, 'Sender Phone', 1);
                    $pdf->Cell(25, 8, 'Receiver Name', 1);
                    $pdf->Cell(25, 8, 'Receiver Phone', 1);
                    $pdf->Cell(20, 8, 'Status', 1);
                    $pdf->Cell(20, 8, 'Amount', 1);
                    $pdf->Cell(20, 8, 'Package Type', 1);
                    $pdf->Cell(25, 8, 'Payment Status', 1);
                    $pdf->Cell(20, 8, 'Date', 1);
                    $pdf->Ln();
                    $pdf->SetFont('Arial', '', 8);
                }
            }
            
            // Total row
            $pdf->SetFont('Arial', 'B', 8);
            $pdf->Cell(160, 8, 'TOTAL:', 1);
            $pdf->Cell(20, 8, number_format($total_amount, 2), 1);
            $pdf->Cell(65, 8, '', 1);
        } else {
            $pdf->SetFont('Arial', '', 12);
            $pdf->Cell(0, 10, 'No records found for the selected criteria.', 0, 1, 'C');
        }
        
        // Footer
        $pdf->SetY(-15);
        $pdf->SetFont('Arial', 'I', 8);
        $pdf->Cell(0, 10, 'This is a computer generated report.', 0, 0, 'C');
        
        // Output PDF
        $filename = "courier_report_" . date('Ymd_His') . ".pdf";
        $pdf->Output($filename, 'D');
        exit();
    } else {
        generateSimplePDF($conn, $result, $start_date, $end_date, $report_type);
    }
}

function generateSimplePDF($conn, $result, $start_date, $end_date, $report_type) {
    $filename = "courier_report_" . date('Ymd_His') . ".pdf";
    
    // Set headers for PDF download
    header("Content-Type: application/pdf");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Pragma: no-cache");
    header("Expires: 0");
    
    // Generate HTML that will look good when saved as PDF
    echo "<html>";
    echo "<head>";
    echo "<meta charset='UTF-8'>";
    echo "<style>";
    echo "@page { size: landscape; margin: 20mm; }";
    echo "body { font-family: Arial, sans-serif; margin: 0; padding: 20px; }";
    echo "h1 { color: #2c3e50; text-align: center; margin-bottom: 5px; }";
    echo "h2 { color: #3498db; text-align: center; margin-top: 5px; margin-bottom: 20px; }";
    echo "p { margin: 5px 0; }";
    echo "table { border-collapse: collapse; width: 100%; margin-top: 20px; font-size: 11px; }";
    echo "th { background-color: #4CAF50; color: white; font-weight: bold; padding: 6px; border: 1px solid #ddd; text-align: left; }";
    echo "td { padding: 6px; border: 1px solid #ddd; }";
    echo "tr:nth-child(even) { background-color: #f2f2f2; }";
    echo ".total-row { background-color: #e8f4ff; font-weight: bold; }";
    echo ".footer { font-size: 10px; color: #666; text-align: center; margin-top: 30px; }";
    echo "</style>";
    echo "</head>";
    echo "<body>";
    
    // Report header
    echo "<h1>CourierPro Management System</h1>";
    echo "<h2>Shipment Report</h2>";
    echo "<p><strong>Report Period:</strong> $start_date to $end_date</p>";
    echo "<p><strong>Generated On:</strong> " . date('Y-m-d H:i:s') . "</p>";
    echo "<p><strong>Total Records:</strong> " . ($result ? $result->num_rows : 0) . "</p>";
    
    // Data table
    if ($result && $result->num_rows > 0) {
        echo "<table>";
        echo "<tr>";
        echo "<th>#</th>";
        echo "<th>Tracking No</th>";
        echo "<th>Sender Name</th>";
        echo "<th>Sender Phone</th>";
        echo "<th>Receiver Name</th>";
        echo "<th>Receiver Phone</th>";
        echo "<th>Status</th>";
        echo "<th>Amount</th>";
        echo "<th>Package Type</th>";
        echo "<th>Payment Status</th>";
        echo "<th>Date</th>";
        echo "</tr>";
        
        $counter = 1;
        $total_amount = 0;
        
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $counter . "</td>";
            echo "<td>" . $row['tracking_number'] . "</td>";
            echo "<td>" . $row['sender_name'] . "</td>";
            echo "<td>" . $row['sender_phone'] . "</td>";
            echo "<td>" . $row['receiver_name'] . "</td>";
            echo "<td>" . $row['receiver_phone'] . "</td>";
            echo "<td>" . $row['current_status'] . "</td>";
            echo "<td style='text-align:right;'>" . number_format($row['amount'], 2) . "</td>";
            echo "<td>" . $row['package_type'] . "</td>";
            echo "<td>" . $row['payment_status'] . "</td>";
            echo "<td>" . $row['date_created'] . "</td>";
            echo "</tr>";
            
            $total_amount += $row['amount'];
            $counter++;
        }
        
        // Summary row
        echo "<tr class='total-row'>";
        echo "<td colspan='7' style='text-align:right;'>TOTAL:</td>";
        echo "<td style='text-align:right;'>" . number_format($total_amount, 2) . "</td>";
        echo "<td colspan='3'></td>";
        echo "</tr>";
        
        echo "</table>";
    } else {
        echo "<p style='color:#e74c3c;font-weight:bold;margin-top:20px;'>No records found for the selected criteria.</p>";
    }
    
    echo "<div class='footer'>";
    echo "This is a computer generated report.";
    echo "</div>";
    echo "</body>";
    echo "</html>";
    
    exit();
}
?>