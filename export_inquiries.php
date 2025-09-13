<?php
include "config.php";

// Set headers for download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=enquiries.csv');

// Open output stream
$output = fopen("php://output", "w");

// Column headers
fputcsv($output, ['ID', 'Name', 'Email', 'Phone', 'City', 'Message', 'Created At']);

// Fetch data
$sql = "SELECT id, name, email, phone, city, message, created_at FROM inquiry_detail ORDER BY created_at DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }
}

fclose($output);
$conn->close();
exit;
