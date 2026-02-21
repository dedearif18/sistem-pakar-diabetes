<?php
session_start();
include '../config/koneksi.php';

// Proteksi: hanya admin yang bisa akses
if (!isset($_SESSION['id_user']) || $_SESSION['level'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Ambil ID pengguna dari parameter URL
if (!isset($_GET['id'])) {
    header("Location: manajemen_pengguna.php");
    exit();
}

$id = intval($_GET['id']);
$data = mysqli_query($koneksi, "SELECT * FROM users WHERE id = $id");
$pengguna = mysqli_fetch_assoc($data);

if (!$pengguna) {
    echo "Pengguna tidak ditemukan.";
    exit();
}

// Proses update jika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $username     = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password     = $_POST['password']; // Boleh kosong jika tidak ingin mengubah
    $level        = $_POST['level'];

    if (!empty($password)) {
        $update = "UPDATE users SET nama_lengkap='$nama_lengkap', username='$username', password='$password', level='$level' WHERE id=$id";
    } else {
        $update = "UPDATE users SET nama_lengkap='$nama_lengkap', username='$username', level='$level' WHERE id=$id";
    }

    if (mysqli_query($koneksi, $update)) {
        header("Location: manajemen_pengguna.php");
        exit();
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pengguna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3 class="mb-4">Edit Pengguna</h3>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($pengguna['nama_lengkap']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($pengguna['username']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password (biarkan kosong jika tidak diubah)</label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Level</label>
            <select name="level" class="form-select" required>
                <option value="user" <?= $pengguna['level'] == 'user' ? 'selected' : '' ?>>User</option>
                <option value="dokter" <?= $pengguna['level'] == 'dokter' ? 'selected' : '' ?>>Dokter</option>
            </select>
        </div>
        <div class="d-flex justify-content-between">
            <a href="manajemen_pengguna.php" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
        </div>
    </form>
</div>
</body>
</html>
