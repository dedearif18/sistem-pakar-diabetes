<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: auth/login.php");
    exit();
}

$id_user = $_SESSION['id_user'];
$nama_dokter = $_POST['nama_dokter'];
$tanggal_janji = $_POST['tanggal_janji'];
$jam_janji = $_POST['jam_janji'];
$catatan = $_POST['catatan'];

// Siapkan variabel untuk file
$hasil_lab_nama = null;

if (isset($_FILES['hasil_lab']) && $_FILES['hasil_lab']['error'] === UPLOAD_ERR_OK) {
    $file_tmp = $_FILES['hasil_lab']['tmp_name'];
    $file_nama = basename($_FILES['hasil_lab']['name']);
    $file_ext = strtolower(pathinfo($file_nama, PATHINFO_EXTENSION));
    $file_target = 'uploads/' . time() . '-' . $file_nama;

    // Validasi ekstensi
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];
    if (in_array($file_ext, $allowed_ext)) {
        if (!is_dir('uploads')) {
            mkdir('uploads', 0755, true);
        }
        if (move_uploaded_file($file_tmp, $file_target)) {
            $hasil_lab_nama = $file_target;
        }
    }
}

// Simpan ke database
$query = "INSERT INTO janji (id_user, nama_dokter, spesialis, tanggal_janji, jam_janji, catatan, hasil_lab) 
          VALUES ('$id_user', '$nama_dokter', 'Umum', '$tanggal_janji', '$jam_janji', '$catatan', '$hasil_lab_nama')";

if (mysqli_query($koneksi, $query)) {
    header("Location: lihat_janji.php?status=sukses");
} else {
    echo "Gagal menyimpan janji: " . mysqli_error($koneksi);
}
?>
