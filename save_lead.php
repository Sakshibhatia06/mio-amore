<?php
// save_lead.php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit;
}

include "config.php";

$app_no = trim($_POST['application_no'] ?? '');
$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$location = trim($_POST['location'] ?? '');
$price = !empty($_POST['price']) ? (float)$_POST['price'] : 0;
$letter_date = !empty($_POST['letter_date']) ? $_POST['letter_date'] : null;

if ($name === '' || $phone === '') {
    die("Name and Phone are required!");
}

$stmt = $conn->prepare("INSERT INTO leads (application_no, name, phone, location, price, letter_date) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $app_no, $name, $phone, $location, $price, $letter_date);

if ($stmt->execute()) {
    header("Location: admin_dashboard.php?section=leads");
    exit;
} else {
    die("DB Error: " . $stmt->error);
}

$stmt->close();
$conn->close();
