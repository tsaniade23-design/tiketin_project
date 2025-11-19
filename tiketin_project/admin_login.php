<?php
include "db.php";
session_start();
if (isset($_SESSION['admin'])) {
    header("Location: admin.php"); exit;
}
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username']);
    $pass = $_POST['password'];
    $stmt = mysqli_prepare($conn, "SELECT id, username, password_hash, fullname FROM admin_users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $user);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($res);
    if ($row && password_verify($pass, $row['password_hash'])) {
        $_SESSION['admin'] = ['id'=>$row['id'], 'username'=>$row['username'], 'fullname'=>$row['fullname']];
        header("Location: admin.php"); exit;
    } else {
        $err = "Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8"><title>Admin Login</title>
  <link rel="stylesheet" href="style.css">
  <style>.login-box{width:340px;margin:60px auto;padding:18px;background:white;border-radius:10px;box-shadow:0 8px 20px rgba(0,0,0,.06)}</style>
</head>
<body>
<header class="header"><h1>Admin Panel</h1></header>
<div class="login-box">
  <h3>Login Admin</h3>
  <?php if($err) echo "<p style='color:red;'>".htmlspecialchars($err)."</p>"; ?>
  <form method="POST">
    <label>Username</label>
    <input type="text" name="username" required>
    <label>Password</label>
    <input type="password" name="password" required>
    <button class="btn-primary" type="submit" style="margin-top:10px;">Login</button>
  </form>
</div>
</body>
</html>
