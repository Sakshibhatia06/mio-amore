<?php
session_start();
header('Content-Type: application/json');
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in']!==true){
    echo json_encode(['status'=>'error','msg'=>'Access denied']);
    exit;
}
include "config.php";

$id = $_POST['id'] ?? 0;
$application_no = $_POST['application_no'] ?? '';
$name = $_POST['name'] ?? '';
$phone = $_POST['phone'] ?? '';
$location = $_POST['location'] ?? '';
$price = $_POST['price'] ?? 0;
$letter_date = $_POST['letter_date'] ?? null;

if(!$id || !$name || !$phone){
    echo json_encode(['status'=>'error','msg'=>'ID, Name and Phone are required']);
    exit;
}

$stmt = $conn->prepare("UPDATE leads SET application_no=?, name=?, phone=?, location=?, price=?, letter_date=? WHERE id=?");
$stmt->bind_param("ssssssi",$application_no,$name,$phone,$location,$price,$letter_date,$id);
if($stmt->execute()){
    echo json_encode(['status'=>'success','msg'=>'Lead updated successfully']);
}else{
    echo json_encode(['status'=>'error','msg'=>'Database error: '.$stmt->error]);
}
$stmt->close();
