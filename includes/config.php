
<?php
define('DB_HOST','localhost');
define('DB_USER','root');
define('DB_PASS','');
define('DB_NAME','sapras_hidden_db');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) { die('Koneksi gagal: '.$conn->connect_error); }
$conn->set_charset('utf8mb4');

function clean($s){ return htmlspecialchars(trim($s), ENT_QUOTES, 'UTF-8'); }
function is_admin(){ return isset($_SESSION['role']) && $_SESSION['role']==='admin'; }
function is_peminjam(){ return isset($_SESSION['role']) && $_SESSION['role']==='peminjam'; }
function require_admin(){ if(!is_admin()){ header('Location: /sapras_hidden_admin/admin/login.php'); exit; } }
function require_peminjam(){ if(!is_peminjam()){ header('Location: /sapras_hidden_admin/login.php'); exit; } }
?>
