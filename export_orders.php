<?php
include "db.php";

// Fetch all orders
$sql = "SELECT * FROM orders ORDER BY created_at DESC";
$result = $conn->query($sql);

// Set headers for CSV download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=orders_report.csv');

// Open PHP output stream
$output = fopen("php://output", "w");

// Write column headers
fputcsv($output, ['Order ID','Customer Name','Phone','Address','Amount','Payment Method','Payment Status','Delivery Status','Date']);

if($result && $result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        fputcsv($output, [
            $row['id'],
            $row['name'],
            $row['phone'],
            $row['address'],
            $row['amount'],
            $row['payment_method'],
            ucfirst($row['status']),
            $row['delivery_status'],
            $row['created_at']
        ]);
    }
}
fclose($output);
exit;
