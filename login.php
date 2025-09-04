<?php
session_start();
$usersFile = __DIR__ . '/data/users.json';
if (!file_exists($usersFile)) file_put_contents($usersFile, json_encode([], JSON_PRETTY_PRINT));
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $email=trim($_POST['email']); $password=trim($_POST['password']);
    $users=json_decode(file_get_contents($usersFile), true);
    foreach($users as $u){
        if($u['email']===$email && $u['password']===$password && ($u['role']==='user' || $u['role']==='admin')){
            $_SESSION['user']=$u; header('Location: dashboard.php'); exit;
        }
    }
    $error='Email atau password salah';
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Login Pengguna</title>
<link rel="stylesheet" href="style_user.css">
</head>
<body>
<div class="wrap">
  <h1>Login Pengguna</h1>
  <?php if($error) echo "<p class='err'>$error</p>"; ?>
  <form method="post" class="card">
    <label>Email</label><input name="email" type="email" required>
    <label>Password</label><input name="password" type="password" required>
    <button type="submit">Masuk</button>
  </form>
  <p>Belum punya akun? <a href="register.php">Daftar</a></p>
</div>
</body>
</html>
