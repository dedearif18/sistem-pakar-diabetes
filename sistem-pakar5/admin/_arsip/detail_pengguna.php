<?php
session_start();
include '../config/koneksi.php';

// Proteksi admin
if (!isset($_SESSION['id_user']) || $_SESSION['level'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$data = mysqli_query($koneksi, "SELECT * FROM users WHERE id=$id");
$user = mysqli_fetch_assoc($data);

if (!$user) {
    echo "Pengguna tidak ditemukan.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pengguna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3 class="mb-4">Detail Pengguna</h3>

    <table class="table table-bordered bg-white">
        <tr><th>Nama Lengkap</th><td><?= htmlspecialchars($user['nama_lengkap']) ?></td></tr>
        <tr><th>Username</th><td><?= htmlspecialchars($user['username']) ?></td></tr>
        <tr><th>Level</th><td><?= htmlspecialchars($user['level']) ?></td></tr>
    </table>

    <a href="manajemen_pengguna.php" class="btn btn-secondary mt-3">Kembali</a>
</div>
</body>
</html>
