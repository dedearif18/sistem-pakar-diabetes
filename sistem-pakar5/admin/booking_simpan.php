<?php
require_once "../config/cek_login.php";
include "../config/koneksi.php";

$id_user   = $_SESSION['id_user'];
$id_jadwal = $_POST['id_jadwal'];
$tanggal   = $_POST['tanggal_booking'];

// ====== BATAS MAKSIMAL ======
$MAX_PASIEN = 100;

// CEK JUMLAH YANG SUDAH DITERIMA
$stmt = mysqli_prepare($conn,"
    SELECT COUNT(*) 
    FROM booking_konsultasi 
    WHERE id_jadwal=? 
    AND tanggal_booking=? 
    AND status='diterima'
");
mysqli_stmt_bind_param($stmt,"is",$id_jadwal,$tanggal);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt,$jumlah);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if($jumlah >= $MAX_PASIEN){
    die("Kuota penuh untuk hari ini");
}

// SIMPAN BOOKING
mysqli_query($conn,"
    INSERT INTO booking_konsultasi (id_user,id_jadwal,tanggal_booking,status)
    VALUES ('$id_user','$id_jadwal','$tanggal','menunggu')
");

header("Location: dashboard_user.php?status=booking_ok");
exit;
