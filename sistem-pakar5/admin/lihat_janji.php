<?php
session_start();
include '../config/koneksi.php';

// Cek jika bukan admin
if (!isset($_SESSION['id_user']) || $_SESSION['level'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Proses ubah status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ubah_status'])) {
    $id_janji = intval($_POST['id_janji']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);
    mysqli_query($koneksi, "UPDATE janji SET status = '$status' WHERE id = $id_janji");
}

// Pencarian
$keyword = isset($_GET['cari']) ? mysqli_real_escape_string($koneksi, $_GET['cari']) : '';
$sql = "SELECT j.*, u.nama_lengkap AS nama_pasien 
        FROM janji j 
        JOIN users u ON j.id_user = u.id
        WHERE u.nama_lengkap LIKE '%$keyword%'
        ORDER BY j.tanggal_janji DESC, j.jam_janji DESC";
$data = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Janji Konsultasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3 class="mb-4">Data Janji Konsultasi</h3>

    <!-- Form Pencarian -->
    <form method="get" class="mb-3">
        <input type="text" name="cari" placeholder="Cari nama pasien..." class="form-control" value="<?= htmlspecialchars($keyword) ?>">
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped bg-white">
            <thead class="table-primary">
                <tr>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Catatan</th>
                    <th>Hasil Lab</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($data)) : ?>
                <tr>
                    <td><?= htmlspecialchars($row['nama_pasien']) ?></td>
                    <td><?= htmlspecialchars($row['nama_dokter']) ?></td>
                    <td><?= htmlspecialchars($row['tanggal_janji']) ?></td>
                    <td><?= htmlspecialchars($row['jam_janji']) ?></td>
                    <td><?= htmlspecialchars($row['catatan']) ?></td>
                    <td>
                        <?php if (!empty($row['hasil_lab'])) : ?>
                            <a href="../<?= $row['hasil_lab'] ?>" target="_blank" class="btn btn-info btn-sm">Lihat</a>
                        <?php else : ?>
                            <span class="text-muted">Tidak ada</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row['status'] ?? 'Belum Diperiksa') ?></td>
                    <td>
                        <form method="post" class="d-flex gap-2">
                            <input type="hidden" name="id_janji" value="<?= $row['id'] ?>">
                            <select name="status" class="form-select form-select-sm">
                                <option value="Belum Diperiksa" <?= ($row['status'] == 'Belum Diperiksa' ? 'selected' : '') ?>>Belum Diperiksa</option>
                                <option value="Sudah Diperiksa" <?= ($row['status'] == 'Sudah Diperiksa' ? 'selected' : '') ?>>Sudah Diperiksa</option>
                            </select>
                            <button type="submit" name="ubah_status" class="btn btn-primary btn-sm">Ubah</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Tombol Kembali -->
    <div class="text-center mt-4">
        <a href="dashboard_admin.php" class="btn btn-secondary">Kembali ke Dashboard</a>
    </div>
</div>
</body>
</html>
