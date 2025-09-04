<?php
session_start();
if(!isset($_SESSION['admin'])){ header('Location: login.php'); exit; }
$file = __DIR__ . '/../data/peminjaman.json';
if(!file_exists($file)) file_put_contents($file, json_encode([], JSON_PRETTY_PRINT));
$all = json_decode(file_get_contents($file), true);

// actions
if(isset($_GET['aksi']) && isset($_GET['id'])){
    $id = $_GET['id'];
    foreach($all as $k=>$p){
        if($p['id']===$id){
            if($_GET['aksi']==='terima') $all[$k]['status']='Diterima';
            if($_GET['aksi']==='tolak') $all[$k]['status']='Ditolak';
            if($_GET['aksi']==='hapus') unset($all[$k]);
        }
    }
    file_put_contents($file, json_encode(array_values($all), JSON_PRETTY_PRINT));
    header('Location: dashboard.php'); exit;
}
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Admin Dashboard</title>
<link rel="stylesheet" href="../style_user.css">
</head>
<body>
<div class="wrap">
  <div class="top"><div>Halo, Admin (<a href="logout.php">Keluar</a>)</div></div>
  <h1>Dashboard Admin</h1>
  <table>
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Kelas</th><th>Absen</th><th>Barang</th><th>Qty</th><th>Tgl</th><th>Status</th><th>Aksi</th></tr>
    <?php if(count($all)===0): ?>
      <tr><td colspan="10">Belum ada peminjaman.</td></tr>
    <?php else: foreach($all as $p): ?>
      <tr>
        <td><?=htmlspecialchars($p['id'])?></td>
        <td><?=htmlspecialchars($p['username'])?></td>
        <td><?=htmlspecialchars($p['email'])?></td>
        <td><?=htmlspecialchars($p['kelas'])?></td>
        <td><?=htmlspecialchars($p['absen'])?></td>
        <td><?=htmlspecialchars($p['item'])?></td>
        <td><?=htmlspecialchars($p['qty'])?></td>
        <td><?=htmlspecialchars($p['tgl'])?></td>
        <td><?=htmlspecialchars($p['status'])?></td>
        <td>
          <a href="?aksi=terima&id=<?= $p['id'] ?>">Terima</a> |
          <a href="?aksi=tolak&id=<?= $p['id'] ?>">Tolak</a> |
          <a href="?aksi=hapus&id=<?= $p['id'] ?>" onclick="return confirm('Hapus peminjaman ini?')">Hapus</a>
        </td>
      </tr>
    <?php endforeach; endif; ?>
  </table>
</div>
</body></html>
