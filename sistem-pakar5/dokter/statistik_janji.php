<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once "../config/koneksi.php";

if ($_SESSION['level'] !== 'dokter') die("Akses ditolak");

$stat = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT
        COUNT(*) total,
        SUM(status='menunggu') menunggu,
        SUM(status='diterima') diterima,
        SUM(status='ditolak') ditolak
    FROM booking_konsultasi
"));
?>
<!DOCTYPE html>
<html>
<head>
<title>Statistik Janji</title>
<style>
body{font-family:Segoe UI;background:#f4f6f9}
.container{max-width:900px;margin:60px auto}
.grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
.card{background:#fff;padding:30px;border-radius:20px;text-align:center;
box-shadow:0 10px 25px rgba(0,0,0,.1)}
h1{margin:0;font-size:36px;color:#2563eb}
</style>
</head>
<body>
<div class="container">
<div class="grid">
<div class="card"><h1><?= $stat['total'] ?></h1>Total</div>
<div class="card"><h1><?= $stat['menunggu'] ?></h1>Menunggu</div>
<div class="card"><h1><?= $stat['diterima'] ?></h1>Diterima</div>
<div class="card"><h1><?= $stat['ditolak'] ?></h1>Ditolak</div>
</div>
</div>
</body>
</html>
