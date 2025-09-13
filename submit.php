<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $conn->real_escape_string(trim($_POST['name']));
    $email   = $conn->real_escape_string(trim($_POST['email']));
    $phone   = $conn->real_escape_string(trim($_POST['phone']));
    $city    = $conn->real_escape_string(trim($_POST['city']));
    $message = $conn->real_escape_string(trim($_POST['message']));

    if (empty($name) || empty($email) || empty($phone)) {
        header("Location: ".$_SERVER['PHP_SELF']."?msg=error_required");
        exit;
    }

    $sql = "INSERT INTO inquiry_detail (name, email, phone, city, message)
            VALUES ('$name', '$email', '$phone', '$city', '$message')";

    if ($conn->query($sql) === TRUE) {
        header("Location: ".$_SERVER['PHP_SELF']."?msg=success");
        exit;
    } else {
        header("Location: ".$_SERVER['PHP_SELF']."?msg=error_db");
        exit;
    }
}
$conn->close();
?>
