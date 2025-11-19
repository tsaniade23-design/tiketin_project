<?php
// ticket.php - generate PNG ticket sederhana
include "db.php";

if (!isset($_GET['order_id']) || !is_numeric($_GET['order_id'])) die("Order ID tidak valid.");
$order_id = (int)$_GET['order_id'];

$stmt = mysqli_prepare($conn, "
  SELECT p.*, b.nama_bus, b.asal, b.tujuan, b.jam_berangkat, b.tanggal
  FROM pesanan p
  JOIN bus b ON p.bus_id = b.id
  WHERE p.id = ?
");
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($res);
if (!$order) die("Order tidak ditemukan.");

// generate image
$w = 800; $h = 400;
$img = imagecreatetruecolor($w, $h);
$white = imagecolorallocate($img, 255,255,255);
$blue = imagecolorallocate($img, 0,102,255);
$black = imagecolorallocate($img, 25,25,25);
$gray = imagecolorallocate($img, 120,120,120);

imagefilledrectangle($img, 0,0,$w,$h,$white);

// header bar
imagefilledrectangle($img, 0,0,$w,80,$blue);
$fontBold = __DIR__ . '/fonts/Inter-Bold.ttf';
$fontReg = __DIR__ . '/fonts/Inter-Regular.ttf';
if (file_exists($fontBold)) {
    imagettftext($img, 24, 0, 24, 50, $white, $fontBold, 'E-TICKET - Tiket Bus');
} else {
    imagestring($img, 5, 24, 36, 'E-TICKET - Tiket Bus', $white);
}

// main text
$y = 120;
$texts = [
  "Order ID: {$order['id']}",
  "Nama: {$order['nama_penumpang']}",
  "Bus: {$order['nama_bus']}",
  "Rute: {$order['asal']} -> {$order['tujuan']}",
  "Tanggal: {$order['tanggal']} | Jam: {$order['jam_berangkat']}",
  "Kursi: {$order['kursi']}",
  "Harga: Rp " . number_format($order['harga'])
];

$xx = 30;
foreach($texts as $i => $t) {
    if (file_exists($fontReg)) imagettftext($img, 14, 0, $xx, $y + ($i*28), $black, $fontReg, $t);
    else imagestring($img, 4, $xx, $y + ($i*22), $t, $black);
}

// barcode-like block
$bx = 520; $by = 140;
for ($i=0;$i<20;$i++){
    $x = $bx + ($i*12);
    $hbar = ($i % 3 == 0) ? 140 : 90;
    $color = ($i%2==0)?$black:$gray;
    imagefilledrectangle($img, $x, $by + (140 - $hbar), $x+8, $by + 140, $color);
}

// footer small
imagestring($img, 3, 24, $h-28, "Terima kasih telah menggunakan layanan kami.", $gray);

// output
header('Content-Type: image/png');
imagepng($img);
imagedestroy($img);
