<?php
require_once "../config/cek_login.php";
include "../config/koneksi.php";

if ($_SESSION['level'] !== 'admin') {
    die("Akses ditolak");
}

$id = $_GET['id'];
$aksi = $_GET['aksi'];

if ($aksi === 'terima') {
    $status = 'diterima';
} elseif ($aksi === 'tolak') {
    $status = 'ditolak';
} else {
    die("Aksi tidak valid");
}

mysqli_query($conn, "
    UPDATE booking_konsultasi 
    SET status='$status' 
    WHERE id='$id'
");

header("Location: booking_list.php");
exit;
