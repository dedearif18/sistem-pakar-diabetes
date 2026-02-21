<?php
session_start();
include "../config/koneksi.php";

/* =========================
   CEK SESSION
========================= */
if (
    !isset($_SESSION['id_user']) ||
    !isset($_SESSION['hasil_penyakit']) ||
    !isset($_SESSION['gejala_terpilih'])
) {
    die("Session tidak lengkap. Silakan ulangi diagnosa.");
}

$id_user = $_SESSION['id_user'];
$hasil   = $_SESSION['hasil_penyakit'];
$gejala  = $_SESSION['gejala_terpilih']; // array id_gejala (G01, G02, ...)

/* =========================
   SIMPAN RIWAYAT (TANPA id_penyakit)
========================= */
mysqli_query($conn, "
    INSERT INTO riwayat (id_user, hasil_diagnosa, tgl_konsultasi)
    VALUES ('$id_user', '$hasil', NOW())
");

/* ambil ID riwayat */
$id_riwayat = mysqli_insert_id($conn);

/* =========================
   SIMPAN GEJALA TERPILIH
========================= */
foreach ($gejala as $id_gejala) {
    mysqli_query($conn, "
        INSERT INTO riwayat_gejala (id_riwayat, id_gejala)
        VALUES ('$id_riwayat', '$id_gejala')
    ");
}

/* =========================
   REDIRECT KE HASIL
========================= */
header("Location: diagnosa_hasil.php?status=tersimpan");
exit;
