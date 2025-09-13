<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['status' => 'error', 'msg' => 'Access denied']);
    exit;
}

include "config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id'])) {
    $id = (int)$_POST['id'];

    $stmt = $conn->prepare("DELETE FROM leads WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'msg' => 'Lead deleted successfully', 'id' => $id]);
    } else {
        echo json_encode(['status' => 'error', 'msg' => 'Database error: '.$stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'msg' => 'Invalid request']);
}
