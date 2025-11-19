<?php
include "db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID bus tidak valid.");
}
$bus_id = (int)$_GET['id'];

// ambil data bus
$stmt = mysqli_prepare($conn, "SELECT id, nama_bus, harga FROM bus WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $bus_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$bus = mysqli_fetch_assoc($res);
if (!$bus) die("Bus tidak ditemukan.");

// ambil kursi yang sudah 'paid'
$stmt2 = mysqli_prepare($conn, "SELECT kursi FROM pesanan WHERE bus_id = ? AND status = 'paid'");
mysqli_stmt_bind_param($stmt2, "i", $bus_id);
mysqli_stmt_execute($stmt2);
$res2 = mysqli_stmt_get_result($stmt2);
$booked = [];
while ($r = mysqli_fetch_assoc($res2)) $booked[] = (int)$r['kursi'];
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Pilih Kursi - <?= htmlspecialchars($bus['nama_bus']); ?></title>
  <link rel="stylesheet" href="style.css">
  <style>
    .grid-seat {
      display: grid;
      grid-template-columns: repeat(4, 70px);
      gap: 12px;
      justify-content: center;
      margin-top: 20px;
    }
    .seat {
      background: #f1f5f9;
      padding: 12px;
      text-align: center;
      border-radius: 10px;
      font-weight: 700;
      cursor: pointer;
      transition: transform .12s ease, background .12s;
      user-select: none;
    }
    .seat:hover { transform: scale(1.05); }
    .seat.selected { background: #0066ff; color:white; transform: scale(1.08); }
    .seat.taken { background: #ff4d4d; color: white; cursor: not-allowed; opacity:0.85; transform:none;}
    .legend { display:flex; gap:10px; align-items:center; justify-content:center; margin-top:10px; }
    .legend span { display:inline-block; width:16px; height:16px; border-radius:4px; margin-right:6px; vertical-align:middle; }
    .legend .l-available { background:#f1f5f9; border:1px solid #ddd; }
    .legend .l-selected { background:#0066ff; }
    .legend .l-taken { background:#ff4d4d; }
    .center { width:90%; margin:auto; }
  </style>
</head>
<body>
<header class="header"><h1>Pilih Kursi</h1></header>
<div class="center" style="margin-top:18px;">
  <h2><?= htmlspecialchars($bus['nama_bus']); ?></h2>

  <form action="checkout.php" method="POST" id="seatForm">
    <input type="hidden" name="id" value="<?= $bus['id']; ?>">
    <input type="hidden" id="seat_no" name="kursi">

    <div style="text-align:center; margin-bottom:8px;">
      <small>Layout: A B  -  C D (2-2)</small>
    </div>

    <div class="grid-seat" id="gridSeat">
      <?php
      for ($i=1; $i<=32; $i++) {
          $taken = in_array($i, $booked) ? "taken" : "";
          echo "<div class='seat $taken' data-seat='$i'>" . $i . "</div>";
      }
      ?>
    </div>

    <div class="legend">
      <div><span class="l-available"></span> Available</div>
      <div><span class="l-selected"></span> Selected</div>
      <div><span class="l-taken"></span> Taken</div>
    </div>

    <div style="text-align:center; margin-top:18px;">
      <button class="btn-primary" type="submit">Lanjutkan</button>
    </div>
  </form>
</div>

<script>
// Interactive seat selection
const seats = document.querySelectorAll('.seat');
let selected = null;
seats.forEach(s => {
  s.addEventListener('click', function(){
    if (s.classList.contains('taken')) return; // disable
    if (selected) selected.classList.remove('selected');
    s.classList.add('selected');
    selected = s;
    document.getElementById('seat_no').value = s.dataset.seat;
  });
});

document.getElementById('seatForm').addEventListener('submit', function(e){
  if (!document.getElementById('seat_no').value) {
    e.preventDefault();
    alert('Pilih kursi terlebih dahulu.');
  }
});
</script>
</body>
</html>
