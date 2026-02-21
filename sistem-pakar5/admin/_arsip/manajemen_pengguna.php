<?php
session_start();
include '../config/koneksi.php';

// Cek jika bukan admin
if (!isset($_SESSION['id_user']) || $_SESSION['level'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Hapus pengguna jika ada permintaan
if (isset($_GET['hapus'])) {
    $id_hapus = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM users WHERE id=$id_hapus AND level != 'admin'");
    header("Location: manajemen_pengguna.php");
    exit();
}

// Ambil semua pengguna (kecuali admin)
$pengguna = mysqli_query($koneksi, "SELECT * FROM users WHERE level != 'admin' ORDER BY level, nama_lengkap ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Pengguna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg" style="background: linear-gradient(to right, #007bff, #00c6ff); box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold text-white" href="dashboard_admin.php">🩺 Sistem Pakar</a>
    <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin" aria-controls="navbarAdmin" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarAdmin">
      <ul class="navbar-nav mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link text-white fw-semibold" href="dashboard_admin.php">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white fw-semibold" href="manajemen_pengguna.php">Manajemen Pengguna</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-warning fw-bold" href="../logout.php">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>


<div class="container mt-4">
    <h3 class="mb-4">Manajemen Pengguna</h3>
    <a href="../register_user.php" class="btn btn-success mb-3">+ Tambah Pengguna</a>

    <table class="table table-bordered bg-white">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>Username</th>
                <th>Level</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($pengguna)) : ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= htmlspecialchars($row['level']) ?></td>
                <td>
                    <a href="edit_pengguna.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin hapus?')" class="btn btn-sm btn-danger">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
