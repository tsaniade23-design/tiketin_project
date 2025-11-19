<?php
include "db.php";
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php"); exit;
}

// stats
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM pesanan"))['cnt'];
$total_paid = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM pesanan WHERE status='paid'"))['cnt'];
$total_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(harga),0) AS s FROM pesanan WHERE status='paid'"))['s'];

// list pesanan terbaru
$q = "
  SELECT p.id, p.bus_id, p.kursi, p.nama_penumpang, p.harga, p.metode_pembayaran, p.status, p.created_at, b.nama_bus
  FROM pesanan p
  JOIN bus b ON p.bus_id = b.id
  ORDER BY p.created_at DESC
";
$rows = mysqli_query($conn, $q);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8"><title>Admin Dashboard</title>
  <link rel="stylesheet" href="style.css">
  <style>table{border-collapse:collapse;width:100%}td,th{padding:8px;border-bottom:1px solid #eee}</style>
</head>
<body>
<header class="header"><h1>Admin Dashboard</h1></header>
<div class="center" style="margin-top:18px;">
  <div style="display:flex;gap:20px;flex-wrap:wrap">
    <div class="bus-card" style="flex:1;min-width:200px;">
      <h4>Total Orders</h4><p style="font-size:22px; font-weight:700;"><?= $total_orders; ?></p>
    </div>
    <div class="bus-card" style="flex:1;min-width:200px;">
      <h4>Paid Orders</h4><p style="font-size:22px; font-weight:700;"><?= $total_paid; ?></p>
    </div>
    <div class="bus-card" style="flex:1;min-width:200px;">
      <h4>Total Revenue</h4><p style="font-size:22px; font-weight:700;">Rp <?= number_format($total_revenue); ?></p>
    </div>
  </div>

  <div style="margin-top:20px;">
    <h3>Daftar Pesanan</h3>
    <table>
      <tr>
        <th>ID</th><th>Bus</th><th>Kursi</th><th>Nama</th><th>Harga</th><th>Metode</th><th>Status</th><th>Tanggal</th><th>Aksi</th>
      </tr>
      <?php while($r = mysqli_fetch_assoc($rows)) { ?>
      <tr>
        <td><?= htmlspecialchars($r['id']); ?></td>
        <td><?= htmlspecialchars($r['nama_bus']); ?></td>
        <td><?= htmlspecialchars($r['kursi']); ?></td>
        <td><?= htmlspecialchars($r['nama_penumpang']); ?></td>
        <td>Rp <?= number_format($r['harga']); ?></td>
        <td><?= htmlspecialchars($r['metode_pembayaran']); ?></td>
        <td><?= htmlspecialchars($r['status']); ?></td>
        <td><?= htmlspecialchars($r['created_at']); ?></td>
        <td>
          <?php if($r['status'] !== 'cancel') { ?>
            <form method="POST" action="cancel.php" style="display:inline;">
              <input type="hidden" name="order_id" value="<?= $r['id']; ?>">
              <button class="btn-select" style="background:#ff6b6b;border:none;padding:6px 8px;">Batalkan</button>
            </form>
          <?php } else { echo '-'; } ?>
          &nbsp;
          <a class="btn-select" href="ticket.php?order_id=<?= urlencode($r['id']); ?>" target="_blank">E-ticket</a>
        </td>
      </tr>
      <?php } ?>
    </table>
  </div>

  <div style="margin-top:18px;">
    <a class="btn-select" href="admin_logout.php">Logout</a>
  </div>
</div>
</body>
</html>
