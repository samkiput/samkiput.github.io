<?php
session_start();
if (!isset($_SESSION['user'])) {
  header('Location: login.php');
  exit;
}
$user = $_SESSION['user'];
$dataFile = __DIR__ . '/data/peminjaman.json';
if (!file_exists($dataFile))
  file_put_contents($dataFile, json_encode([], JSON_PRETTY_PRINT));

// handle submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $item = $_POST['item'];
  $qty = intval($_POST['qty']);
  $tgl = $_POST['tgl'];
  $all = json_decode(file_get_contents($dataFile), true);
  $new = ['id' => uniqid('pm_'), 'email' => $user['email'], 'username' => $user['username'], 'kelas' => $user['kelas'], 'absen' => $user['absen'], 'item' => $item, 'qty' => $qty, 'tgl' => $tgl, 'status' => 'pending', 'created' => date('Y-m-d H:i:s')];
  $all[] = $new;
  file_put_contents($dataFile, json_encode($all, JSON_PRETTY_PRINT));
  header('Location: dashboard.php');
  exit;
}

// load user's history
$all = json_decode(file_get_contents($dataFile), true);
$mine = array_values(array_filter($all, function ($p) use ($user) {
  return $p['email'] === $user['email']; }));
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <title>Dashboard Peminjam</title>
  <link rel="stylesheet" href="style_user.css">
</head>

<body>
  <div class="wrap">
    <div class="top">
      <div>Halo, <?= htmlspecialchars($user['username']) ?> (<a href="logout.php">Keluar</a>)</div>
      <div><a class="btn" href="dashboard.php">Dashboard</a></div>
    </div>
    <h1>Ajukan Peminjaman</h1>
    <form method="post" class="card">
      <label>Pilih Barang</label>
      <select name="item" required>
        <option value="">-- pilih --</option>
        <option><b>Infokus</b></option>
        <option><b>Bola</b></option>
        <option>Bola Basket</option>
        <option>Bola Voli</option>
        <option>Proyektor</option>
      </select>
      <label>Jumlah</label><input name="qty" type="number" min="1" value="1" required>
      <label>Tanggal Kembali</label><input name="tgl" type="date" required>
      <button type="submit">Ajukan</button>
    </form>

    <h2>Riwayat Peminjaman Saya</h2>
    <table>
      <tr>
        <th>ID</th>
        <th>Barang</th>
        <th>Qty</th>
        <th>Tgl</th>
        <th>Status</th>
      </tr>
      <?php if (count($mine) === 0): ?>
        <tr>
          <td colspan="5">Belum ada peminjaman.</td>
        </tr>
      <?php else:
        foreach ($mine as $m): ?>
          <tr>
            <td><?= htmlspecialchars($m['id']) ?></td>
            <td><?= htmlspecialchars($m['item']) ?></td>
            <td><?= htmlspecialchars($m['qty']) ?></td>
            <td><?= htmlspecialchars($m['tgl']) ?></td>
            <td><?= htmlspecialchars($m['status']) ?></td>
          </tr>
        <?php endforeach; endif; ?>
    </table>
  </div>
</body>

</html>