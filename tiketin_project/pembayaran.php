<?php
include "db.php";

if (!isset($_POST['id'], $_POST['kursi'], $_POST['nama_penumpang'])) {
    die("Data pembayaran tidak lengkap.");
}

$id = (int)$_POST['id'];
$kursi = (int)$_POST['kursi'];
$nama_penumpang = trim($_POST['nama_penumpang']);

$stmt = mysqli_prepare($conn, "SELECT id, nama_bus, harga FROM bus WHERE id = ?");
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
  <title>Pembayaran</title>
</head>
<body>

<header class="header"><h1>Pembayaran</h1></header>

<div class="center" style="margin-top:18px;">
  <div class="bus-card" style="align-items:flex-start;">
    <div class="bus-info">
      <h3><?= htmlspecialchars($bus['nama_bus']); ?></h3>
      <p>Penumpang: <?= htmlspecialchars($nama_penumpang); ?></p>
      <p>Kursi: <?= $kursi; ?></p>
    </div>
    <div class="bus-meta">
      <div class="harga">Rp <?= number_format($bus['harga']); ?></div>
    </div>
  </div>

  <form action="success.php" method="POST" style="margin-top:14px;">
    <input type="hidden" name="id" value="<?= htmlspecialchars($bus['id']); ?>">
    <input type="hidden" name="kursi" value="<?= $kursi; ?>">
    <input type="hidden" name="nama_penumpang" value="<?= htmlspecialchars($nama_penumpang); ?>">

    <p><b>Pilih Metode Pembayaran</b></p>

    <button class="btn-select" name="metode" value="QRIS" style="display:block; margin-bottom:8px;">QRIS</button>
    <button class="btn-select" name="metode" value="Transfer Bank" style="display:block; margin-bottom:8px;">Transfer Bank</button>
    <button class="btn-select" name="metode" value="Virtual Account" style="display:block;">Virtual Account</button>
  </form>
</div>

</body>
</html>
