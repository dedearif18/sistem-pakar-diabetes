<?php
require_once "../config/cek_login.php";
include "../config/koneksi.php";

$id   = $_GET['id'];
$aksi = $_GET['aksi'];

if ($aksi == 'terima') {

    // 🔒 BATAS KUOTA (contoh: max 10 pasien)
    $cek = mysqli_query($conn, "
        SELECT COUNT(*) as total
        FROM booking_konsultasi
        WHERE status='diterima'
    ");
    $data = mysqli_fetch_assoc($cek);

    if ($data['total'] >= 10) {
        die("Kuota hari ini penuh");
    }

    mysqli_query($conn, "
        UPDATE booking_konsultasi
        SET status='diterima'
        WHERE id='$id'
    ");

} elseif ($aksi == 'tolak') {

    mysqli_query($conn, "
        UPDATE booking_konsultasi
        SET status='ditolak'
        WHERE id='$id'
    ");

}

header("Location: booking_list.php");
exit;
