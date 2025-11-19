<?php
include "db.php";

if (!isset($_POST['id'], $_POST['kursi'], $_POST['nama_penumpang'], $_POST['metode'])) {
    die("Data tidak lengkap.");
}
$bus_id = (int)$_POST['id'];
$kursi = (int)$_POST['kursi'];
$nama_penumpang = trim($_POST['nama_penumpang']);
$metode = trim($_POST['metode']);

// ambil data bus
$stmt = mysqli_prepare($conn, "SELECT id, nama_bus, harga, asal, tujuan, jam_berangkat, tanggal FROM bus WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $bus_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$bus = mysqli_fetch_assoc($res);
if (!$bus) die("Bus tidak ditemukan.");

$harga = (int)$bus['harga'];

// double-check kursi (race condition)
$stmtc = mysqli_prepare($conn, "SELECT id FROM pesanan WHERE bus_id = ? AND kursi = ? AND status = 'paid' LIMIT 1");
mysqli_stmt_bind_param($stmtc, "ii", $bus_id, $kursi);
mysqli_stmt_execute($stmtc);
$resc = mysqli_stmt_get_result($stmtc);
if (mysqli_num_rows($resc) > 0) {
    echo "<script>alert('Gagal: kursi sudah dibooking orang lain. Silakan pilih kursi lain.'); window.location='kursi.php?id={$bus_id}';</script>";
    exit;
}

// insert pesanan (paid)
$ins = mysqli_prepare($conn, "INSERT INTO pesanan (bus_id, kursi, nama_penumpang, harga, metode_pembayaran, status) VALUES (?, ?, ?, ?, ?, 'paid')");
mysqli_stmt_bind_param($ins, "iisis", $bus_id, $kursi, $nama_penumpang, $harga, $metode);
$ok = mysqli_stmt_execute($ins);
if (!$ok) {
    die("Gagal menyimpan pesanan: " . mysqli_error($conn));
}
$order_id = mysqli_insert_id($conn);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Success</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header"><h1>Pembayaran Berhasil</h1></header>
<div style="text-align:center; margin-top:30px;" class="center">
  <h2>Terima Kasih!</h2>
  <p>Tiket bus kamu telah berhasil dipesan.</p>

  <div class="bus-card" style="margin-top:18px; text-align:left;">
    <h3>Order ID: <?= htmlspecialchars($order_id); ?></h3>
    <p><b><?= htmlspecialchars($bus['nama_bus']); ?></b></p>
    <p><?= htmlspecialchars($bus['asal']); ?> → <?= htmlspecialchars($bus['tujuan']); ?></p>
    <p>Jam: <?= htmlspecialchars($bus['jam_berangkat']); ?> | Tanggal: <?= htmlspecialchars($bus['tanggal']); ?></p>
    <p>Penumpang: <?= htmlspecialchars($nama_penumpang); ?></p>
    <p>Kursi: <?= htmlspecialchars($kursi); ?></p>
    <p class="harga">Rp <?= number_format($harga); ?></p>
    <p>Metode: <?= htmlspecialchars($metode); ?></p>
    <p><a class="btn-select" href="ticket.php?order_id=<?= urlencode($order_id); ?>" target="_blank">Download / Lihat E-ticket</a></p>
  </div>

  <a class="btn-select" href="index.html" style="margin-top:14px; display:inline-block;">Kembali ke Beranda</a>
</div>
</body>
</html>
