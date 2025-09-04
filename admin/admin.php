<?php
session_start();

if(!isset($_SESSION['username']) || $_SESSION['role'] != 'admin'){
    header("Location: index.php");
    exit;
}
?>

<h1>Admin Panel</h1>
<p>Ini halaman admin, user biasa tidak bisa melihat ini.</p>
<a href="logout.php">Logout</a>
    