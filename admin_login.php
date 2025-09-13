<?php
// admin_login.php
session_start();
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin_dashboard.php");
    exit;
}
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Login</title>
  <style>
    body{font-family:Arial,Helvetica,sans-serif;background:#f5f7fb;display:flex;align-items:center;justify-content:center;height:100vh;margin:0}
    .login-box{width:360px;background:#fff;padding:24px;border-radius:10px;box-shadow:0 10px 30px rgba(0,0,0,0.08)}
    .login-box h2{text-align:center;margin:0 0 18px}
    .form-group{margin-bottom:12px}
    .form-control{width:100%;padding:10px;border:1px solid #ddd;border-radius:6px}
    .btn{width:100%;padding:10px;border:0;border-radius:6px;background:#007bff;color:#fff;cursor:pointer}
    .error{color:#d9534f;margin:8px 0}
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Admin Login</h2>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        include "config.php";
        $username = trim($_POST['username']);
        $password = $_POST['password'];

        // Plain text check
        $stmt = $conn->prepare("SELECT id, password FROM admin_users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $db_password);
            $stmt->fetch();

            if ($password === $db_password) { // direct match
                session_regenerate_id(true);
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $id;
                $_SESSION['admin_user'] = $username;
                header("Location: admin_dashboard.php");
                exit;
            } else {
                echo "<div class='error'>Invalid credentials.</div>";
            }
        } else {
            echo "<div class='error'>Invalid credentials.</div>";
        }
        $stmt->close();
        $conn->close();
    }
    ?>

    <form method="POST" action="">
      <div class="form-group">
        <input class="form-control" type="text" name="username" placeholder="Username" required>
      </div>
      <div class="form-group">
        <input class="form-control" type="password" name="password" placeholder="Password" required>
      </div>
      <button class="btn" type="submit">Login</button>
    </form>
  </div>
</body>
</html>
