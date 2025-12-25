<?php
session_start();
include 'config.php';

// Get parameters
$report_type = $_GET['report_type'] ?? 'shipment';

echo '<!DOCTYPE html>
<html>
<head>
    <title>Report Preview</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .stats { background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0; }
    </style>
</head>
<body>
    <h2>Report Preview</h2>
    <div class="stats">
        <strong>Selected Filters:</strong><br>
        Report Type: ' . ucfirst($report_type) . '<br>
        Date Range: ' . ($_GET['start_date'] ?? 'N/A') . ' to ' . ($_GET['end_date'] ?? 'N/A') . '<br>
        Branch: ' . ($_GET['branch_id'] == 'all' ? 'All' : 'Selected') . '<br>
        Status: ' . ($_GET['status'] == 'all' ? 'All' : ucfirst($_GET['status'])) . '
    </div>
    
    <p><em>Note: This is a preview. Actual report will contain complete data.</em></p>
    <p><a href="javascript:window.close()">Close Preview</a></p>
</body>
</html>';
?>