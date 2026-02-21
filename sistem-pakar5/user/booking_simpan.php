<?php
require_once "../config/cek_login.php";
include "../config/koneksi.php";

$id_user   = $_SESSION['id_user'];
$id_jadwal = $_POST['id_jadwal'] ?? null;
$tanggal   = $_POST['tanggal_booking'] ?? null;

if (!$id_jadwal || !$tanggal) {
    die("Data booking tidak lengkap");
}

// ================== SET KUOTA ==================
$MAX_PASIEN = 100;

// ================== HITUNG YANG SUDAH DITERIMA ==================
$stmt = mysqli_prepare($conn,"
    SELECT COUNT(*) 
    FROM booking_konsultasi 
    WHERE id_jadwal = ? 
    AND tanggal_booking = ? 
    AND status = 'diterima'
");
mysqli_stmt_bind_param($stmt,"is",$id_jadwal,$tanggal);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt,$jumlah_diterima);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

// ================== HITUNG SISA ==================
$sisa_kuota = $MAX_PASIEN - $jumlah_diterima;

if ($sisa_kuota <= 0) {
    header("Location: dashboard_user.php?status=kuota_penuh");
    exit;
}

// ================== SIMPAN BOOKING ==================
mysqli_query($conn,"
    INSERT INTO booking_konsultasi 
    (id_user, id_jadwal, tanggal_booking, status)
    VALUES 
    ('$id_user','$id_jadwal','$tanggal','menunggu')
");

// ================== REDIRECT + INFO SISA ==================
header("Location: dashboard_user.php?status=booking_ok&sisa=$sisa_kuota");
exit;
