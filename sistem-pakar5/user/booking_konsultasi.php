<?php
require_once "../config/cek_login.php";

$id_jadwal = $_GET['id_jadwal'] ?? null;
if (!$id_jadwal) {
    die("Jadwal tidak valid");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Booking Konsultasi</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f6f9;
}
.container {
    max-width: 500px;
    margin: 60px auto;
    background: #fff;
    padding: 30px;
    border-radius: 12px;
}
label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
}
input {
    width: 100%;
    padding: 10px;
    margin-bottom: 20px;
}
.btn-green {
    background: #22c55e;
    color: white;
    border: none;
    padding: 12px;
    width: 100%;
    font-size: 16px;
    border-radius: 8px;
    cursor: pointer;
}
</style>
</head>

<body>
<div class="container">

<h2>Booking Konsultasi</h2>

<form action="booking_simpan.php" method="POST">
    <input type="hidden" name="id_jadwal" value="<?= $id_jadwal ?>">

    <label>Tanggal Konsultasi</label>
    <input type="date" name="tanggal_booking" required>

    <button type="submit" class="btn-green">
        Konfirmasi Booking
    </button>
</form>

</div>
</body>
</html>
