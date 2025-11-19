<?php
include "db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID bus tidak valid.");
}

$id = (int)$_GET['id'];

$stmt = mysqli_prepare($conn, "SELECT id, nama_bus, kelas, harga, asal, tujuan, jam_berangkat, tanggal FROM bus WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$bus = mysqli_fetch_assoc($res);

if (!$bus) {
    die("Bus tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="style.css">
  <title>Konfirmasi Pesanan</title>
</head>
<body>

<header class="header">
  <h1>Detail Tiket</h1>
</header>

<div class="center" style="margin-top:18px;">
  <div class="bus-card" style="align-items:flex-start;">
    <div class="bus-info">
      <h2 style="margin:0;"><?= htmlspecialchars($bus['nama_bus']); ?></h2>
      <p><?= htmlspecialchars($bus['asal']); ?> → <?= htmlspecialchars($bus['tujuan']); ?></p>
      <p>Kelas: <?= htmlspecialchars($bus['kelas']); ?></p>
      <p>Jam: <?= htmlspecialchars($bus['jam_berangkat']); ?> | Tanggal: <?= htmlspecialchars($bus['tanggal']); ?></p>
    </div>
    <div class="bus-meta">
      <div class="harga">Rp <?= number_format($bus['harga']); ?></div>
      <a class="btn-select" href="kursi.php?id=<?= urlencode($bus['id']); ?>">Pilih Kursi</a>
    </div>
  </div>
</div>

</body>
</html>
