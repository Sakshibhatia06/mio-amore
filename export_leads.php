<?php
// export_leads.php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo "Access denied.";
    exit;
}
include "config.php";

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=leads.csv');

$out = fopen('php://output','w');
fputcsv($out, ['ID','Application No','Name','Phone','Location','Price','Date','Created At']);

$sql = "SELECT id, application_no, name, phone, location, price, letter_date, created_at FROM leads ORDER BY created_at DESC";
$res = $conn->query($sql);
if ($res && $res->num_rows) {
    while($r = $res->fetch_assoc()) {
        fputcsv($out, [
          $r['id'], $r['application_no'], $r['name'], $r['phone'], $r['location'], $r['price'], $r['letter_date'], $r['created_at']
        ]);
    }
}
fclose($out);
$conn->close();
exit;
