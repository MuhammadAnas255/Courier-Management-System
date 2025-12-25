<?php
// generate_pdf_report.php - Alternative version (HTML to PDF)
session_start();

// Check if PDF data exists
if (!isset($_SESSION['pdf_data']) || empty($_SESSION['pdf_data']['result_data'])) {
    die('No data found for PDF generation.');
}

$pdf_data = $_SESSION['pdf_data'];
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($pdf_data['title']); ?></title>
    <style>
       /* Courier Management System PDF Report - Enhanced CSS */
body {
    font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
    margin: 0;
    padding: 40px;
    background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
    min-height: 100vh;
    box-sizing: border-box;
}

.report-container {
    max-width: 1200px;
    margin: 0 auto;
    background: white;
    border-radius: 20px;
    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.2);
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.header {
    text-align: center;
    padding: 40px 30px 30px;
    background: linear-gradient(135deg, #1a2980 0%, #26d0ce 100%);
    color: white;
    position: relative;
    margin-bottom: 0;
    border-bottom: none;
}

.header:before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #ff9a9e, #fad0c4, #fad0c4, #ff9a9e);
    background-size: 400% 400%;
    animation: gradient 3s ease infinite;
}

@keyframes gradient {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.title {
    font-size: 32px;
    font-weight: 800;
    margin-bottom: 15px;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    color: white;
}

.date {
    color: rgba(255, 255, 255, 0.95);
    font-size: 16px;
    margin-bottom: 10px;
    display: inline-block;
    padding: 8px 20px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 30px;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    margin: 8px;
}

.date:nth-child(3) {
    background: rgba(0, 0, 0, 0.2);
    font-weight: 600;
    font-size: 17px;
    margin-top: 15px;
}

.content-area {
    padding: 40px;
}

table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    margin-top: 0;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    border: 1px solid #e1e5e9;
}

thead {
    background: linear-gradient(135deg, #2d3436 0%, #636e72 100%);
}

th {
    color: white;
    border: none;
    padding: 20px 18px;
    text-align: left;
    font-weight: 700;
    font-size: 15px;
    text-transform: uppercase;
    letter-spacing: 1px;
    border-right: 1px solid rgba(255, 255, 255, 0.1);
    position: relative;
    transition: all 0.3s ease;
}

th:hover {
    background: linear-gradient(135deg, #353b48 0%, #718093 100%);
    transform: translateY(-1px);
}

th:last-child {
    border-right: none;
}

td {
    border: none;
    border-bottom: 1px solid #eef1f5;
    padding: 18px;
    font-size: 15px;
    color: #2d3436;
    transition: all 0.2s ease;
}

tr {
    transition: all 0.3s ease;
}

tr:nth-child(even) {
    background-color: #f8fafc;
}

tr:hover {
    /* background-color: #e3f2fd; */
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

tr:hover td {
    color: #1a237e;
    font-weight: 500;
}

.footer {
    margin-top: 50px;
    text-align: center;
    padding: 25px;
    background: #f8fafc;
    border-top: 1px solid #e1e5e9;
    border-radius: 0 0 20px 20px;
}

.footer p {
    font-size: 14px;
    color: #64748b;
    margin-bottom: 25px;
    font-weight: 500;
    letter-spacing: 0.5px;
}

button {
    background: linear-gradient(135deg, #00b09b 0%, #96c93d 100%);
    color: white;
    border: none;
    padding: 14px 35px;
    margin: 0 12px;
    border-radius: 50px;
    font-weight: 700;
    font-size: 15px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 6px 20px rgba(0, 176, 155, 0.3);
    letter-spacing: 0.5px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 160px;
    position: relative;
    overflow: hidden;
}

button:before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: 0.5s;
}

button:hover:before {
    left: 100%;
}

button:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 176, 155, 0.4);
}

button:active {
    transform: translateY(-1px);
}

button:nth-child(2) {
    background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%);
    box-shadow: 0 6px 20px rgba(255, 65, 108, 0.3);
}

button:nth-child(2):hover {
    box-shadow: 0 10px 25px rgba(255, 65, 108, 0.4);
}

.no-data-message {
    text-align: center;
    padding: 60px 20px;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    border-radius: 15px;
    margin: 30px 0;
    border: 2px dashed #cbd5e1;
}

.no-data-message p {
    font-size: 20px;
    color: #64748b;
    font-weight: 600;
    margin: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
}

.no-data-message p:before {
    content: "📭";
    font-size: 28px;
}

@media print {
    .no-print {
        display: none !important;
    }
    
    body {
        margin: 0;
        padding: 0;
        background: white;
    }
    
    .report-container {
        max-width: 100%;
        box-shadow: none;
        border-radius: 0;
        border: none;
    }
    
    .header {
        background: #2d3436 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    .title {
        color: white !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    table {
        box-shadow: none;
        border: 1px solid #ddd;
    }
    
    thead {
        background: #2d3436 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    th {
        color: white !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    tr:nth-child(even) {
        background-color: #f8f9fa !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    .footer {
        display: none;
    }
}

/* Responsive Design */
@media (max-width: 768px) {
    body {
        padding: 20px;
    }
    
    .content-area {
        padding: 20px;
    }
    
    .title {
        font-size: 24px;
    }
    
    .date {
        font-size: 14px;
        padding: 6px 15px;
        margin: 5px;
    }
    
    th, td {
        padding: 12px;
        font-size: 14px;
    }
    
    button {
        padding: 12px 25px;
        margin: 8px;
        min-width: 140px;
        font-size: 14px;
    }
}

/* Animation for rows */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

tbody tr {
    animation: fadeInUp 0.5s ease-out forwards;
    animation-delay: calc(var(--i, 0) * 0.05s);
    opacity: 0;
}

/* Status styling for common courier statuses */
.status {
    display: inline-block;
    padding: 6px 15px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-delivered {
    background: linear-gradient(135deg, #00b09b, #96c93d);
    color: white;
}

.status-pending {
    background: linear-gradient(135deg, #f7971e, #ffd200);
    color: white;
}

.status-transit {
    background: linear-gradient(135deg, #4a00e0, #8e2de2);
    color: white;
}
    </style>
</head>
<body>
    <div class="header">
        <div class="title"><?php echo htmlspecialchars($pdf_data['title']); ?></div>
        <div class="date">Generated on: <?php echo date('Y-m-d H:i:s'); ?></div>
        <div class="date">Courier Management System</div>
    </div>
    
    <?php if (!empty($pdf_data['result_data'])): ?>
    <table>
        <thead>
            <tr>
                <?php foreach($pdf_data['headers'] as $header): ?>
                    <th><?php echo ucwords(str_replace('_', ' ', $header)); ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach($pdf_data['result_data'] as $row): ?>
                <tr>
                    <?php foreach($row as $value): ?>
                        <td><?php echo htmlspecialchars($value); ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p style="text-align:center;">No data found for the selected criteria.</p>
    <?php endif; ?>
    
    <div class="footer">
        <p>Page 1 of 1</p>
        <button class="no-print" onclick="window.print()">Print PDF</button>
        <button class="no-print" onclick="window.close()">Close</button>
    </div>
    
    <script>
        // Auto print
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
<?php
// Clear session data
unset($_SESSION['pdf_data']);
?>