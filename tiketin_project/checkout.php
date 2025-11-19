<?php
include "db.php";

if (!isset($_POST['id'], $_POST['kursi'])) {
    die("Data checkout tidak lengkap.");
}
$bus_id = (int)$_POST['id'];
$kursi = (int)$_POST['kursi'];

// ambil bus
$stmt = mysqli_prepare($conn, "SELECT id, nama_bus, harga, asal, tujuan, jam_berangkat, tanggal FROM bus WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $bus_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$bus = mysqli_fetch_assoc($res);
if (!$bus) die("Bus tidak ditemukan.");

// cek apakah kursi sudah dibooking (status paid)
$stmt2 = mysqli_prepare($conn, "SELECT id FROM pesanan WHERE bus_id = ? AND kursi = ? AND status = 'paid' LIMIT 1");
mysqli_stmt_bind_param($stmt2, "ii", $bus_id, $kursi);
mysqli_stmt_execute($stmt2);
$res2 = mysqli_stmt_get_result($stmt2);
if (mysqli_num_rows($res2) > 0) {
    echo "<script>alert('Maaf, kursi sudah dibooking. Silakan pilih kursi lain.'); window.location='kursi.php?id={$bus_id}';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Checkout</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header"><h1>Checkout</h1></header>
<div class="center" style="margin-top:18px;">
  <div class="bus-card" style="align-items:flex-start;">
    <div class="bus-info">
      <h3><?= htmlspecialchars($bus['nama_bus']); ?></h3>
      <p><?= htmlspecialchars($bus['asal']); ?> → <?= htmlspecialchars($bus['tujuan']); ?></p>
      <p>Jam: <?= htmlspecialchars($bus['jam_berangkat']); ?> | Tanggal: <?= htmlspecialchars($bus['tanggal']); ?></p>
      <p>Kursi terpilih: <b><?= $kursi; ?></b></p>
    </div>
    <div class="bus-meta">
      <div class="harga">Rp <?= number_format($bus['harga']); ?></div>
    </div>
  </div>

  <form action="pembayaran.php" method="POST" style="margin-top:16px;">
    <input type="hidden" name="id" value="<?= htmlspecialchars($bus['id']); ?>">
    <input type="hidden" name="kursi" value="<?= $kursi; ?>">

    <label>Nama Penumpang</label>
    <input type="text" name="nama_penumpang" required placeholder="Nama sesuai KTP">

    <button class="btn-primary" style="margin-top:10px;">Pilih Metode Pembayaran</button>
  </form>
</div>
</body>
</html>
