<?php
include "db.php";

// cek parameter
if (!isset($_GET['asal'], $_GET['tujuan'], $_GET['tanggal'])) {
    die("Input pencarian tidak lengkap.");
}

$asal_raw = trim($_GET['asal']);
$tujuan_raw = trim($_GET['tujuan']);
$tanggal = $_GET['tanggal'];

// basic validation
if ($asal_raw === '' || $tujuan_raw === '' || $tanggal === '') {
    die("Input tidak valid.");
}

// siapkan wildcard
$asal = "%{$asal_raw}%";
$tujuan = "%{$tujuan_raw}%";

// prepared statement
$stmt = mysqli_prepare($conn, "SELECT id, nama_bus, kelas, harga, asal, tujuan, jam_berangkat, tanggal FROM bus WHERE asal LIKE ? AND tujuan LIKE ? AND tanggal = ? ORDER BY harga ASC");
mysqli_stmt_bind_param($stmt, "sss", $asal, $tujuan, $tanggal);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);


?>
<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="style.css">
  <title>Pilih Bus</title>
</head>
<body>

<header class="header">
  <h1>Hasil Pencarian Bus</h1>
</header>

<div class="center" style="margin-top:18px;">

<?php 
if (!$result) {
    echo "<p>Terjadi kesalahan: " . mysqli_error($conn) . "</p>";
} else if (mysqli_num_rows($result) == 0) {
    echo "<p style='text-align:center;'>Tidak ada bus yang ditemukan untuk pencarianmu.</p>";
} else {
    while($row = mysqli_fetch_assoc($result)) { ?>
      <div class="bus-card">
        <div class="bus-info">
          <h3 style="margin:0;"><?= htmlspecialchars($row['nama_bus']); ?></h3>
          <p style="margin:4px 0;">Kelas: <?= htmlspecialchars($row['kelas']); ?> — <?= htmlspecialchars($row['asal']); ?> → <?= htmlspecialchars($row['tujuan']); ?></p>
          <p style="margin:4px 0;">Berangkat: <?= htmlspecialchars($row['jam_berangkat']); ?> | Tanggal: <?= htmlspecialchars($row['tanggal']); ?></p>
        </div>
        <div class="bus-meta">
          <div class="harga">Rp <?= number_format($row['harga']); ?></div>
          <a class="btn-select" href="pesan.php?id=<?= urlencode($row['id']); ?>">Pilih</a>
        </div>
      </div>
    <?php }
}
?>

</div>

</body>
</html>
