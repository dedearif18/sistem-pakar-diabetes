<?php
require_once "../config/cek_login.php";
include "../config/koneksi.php";

$id_user     = $_SESSION['id_user'];
$nama        = $_POST['nama_pasien'];
$dokter      = $_POST['dokter'];
$tanggal     = $_POST['tanggal'];
$jam         = $_POST['jam'];
$keluhan     = $_POST['keluhan'];

mysqli_query($conn, "
    INSERT INTO booking_konsultasi 
    (id_user, nama_pasien, dokter, tanggal, jam, keluhan)
    VALUES
    ('$id_user', '$nama', '$dokter', '$tanggal', '$jam', '$keluhan')
");

header("Location: dashboard_user.php?status=booking_ok");
exit;

