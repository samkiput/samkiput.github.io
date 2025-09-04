<?php
session_start();
require_once __DIR__ . '/../includes/config.php';
if(isset($_SESSION['admin'])){ header('Location: dashboard.php'); exit; }
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $email=$_POST['email']; $password=$_POST['password'];
    if($email==='admin.151601056@gmail.com' && $password==='admin.151601056'){
        $_SESSION['admin']=true; header('Location: dashboard.php'); exit;
    } else $error='Email atau password salah';
}
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Admin Login</title>
<link rel="stylesheet" href="../style_user.css">
</head>
<body>
<div class="wrap">
  <h1>Admin</h1>
  <?php if($error) echo "<p class='err'>$error</p>"; ?>
  <form method="post" class="card">
    <label>Email</label><input name="email" type="email" required>
    <label>Password</label><input name="password" type="password" required>
    <button type="submit">Masuk</button>
  </form>
</div>
</body></html>
