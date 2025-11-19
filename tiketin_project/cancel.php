<?php
include "db.php";
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php"); exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['order_id'])) {
    header("Location: admin.php"); exit;
}
$order_id = (int)$_POST['order_id'];

$stmt = mysqli_prepare($conn, "UPDATE pesanan SET status = 'cancel' WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);

header("Location: admin.php");
exit;
