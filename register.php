<?php
session_start();
$usersFile = __DIR__ . '/data/users.json';
if (!file_exists($usersFile)) file_put_contents($usersFile, json_encode([], JSON_PRETTY_PRINT));
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $username=trim($_POST['username']);
    $email=trim($_POST['email']);
    $kelas=trim($_POST['kelas']);
    $absen=trim($_POST['absen']);
    $password=trim($_POST['password']);
    $users=json_decode(file_get_contents($usersFile), true);
    foreach($users as $u){
        if($u['email']===$email){ $msg='Email sudah terdaftar'; break;}
    }
    if(!$msg){
        $users[]=['username'=>$username,'email'=>$email,'kelas'=>$kelas,'absen'=>$absen,'password'=>$password,'role'=>'user'];
        file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT));
        header('Location: login.php'); exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Daftar Peminjam</title>
<link rel="stylesheet" href="style_user.css">
</head>
<body>
<div class="wrap">
  <h1>Daftar Peminjam</h1>
  <?php if($msg) echo "<p class='err'>$msg</p>"; ?>
  <form method="post" class="card">
    <label>Username</label><input name="username" required>
    <label>Email</label><input name="email" type="email" required>
    <label>Kelas</label><input name="kelas" required>
    <label>No Absen</label><input name="absen" required>
    <label>Password</label><input name="password" type="password" required>
    <button type="submit">Daftar</button>
  </form>
  <p>Sudah punya akun? <a href="login.php">Login</a></p>
</div>
</body>
</html>
