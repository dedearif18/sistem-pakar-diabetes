<?php
session_start();
include "../config/koneksi.php";

/* =========================
   CEK LOGIN
========================= */
if (!isset($_SESSION['level'])) {
    header("Location: ../auth/login.php");
    exit;
}

$level   = $_SESSION['level'];
$id_user = $_SESSION['id_user'] ?? null;

/* =========================
   DASHBOARD & MENU LINK
========================= */
$dashboard       = "../auth/login.php";
$menu_edukasi    = "../user/edukasi.php";
$menu_jadwal     = "../user/jadwal_dokter.php";
$menu_konsultasi = "../user/diagnosa.php"; // ✅ LANGSUNG KE FORM DIAGNOSA

if ($level === 'admin') {
    $dashboard = "../admin/dashboard_admin.php";
} elseif ($level === 'dokter') {
    $dashboard = "../dokter/dashboard_dokter.php";
} elseif ($level === 'user') {
    $dashboard = "../user/dashboard_user.php";
}

/* =========================
   QUERY RIWAYAT
========================= */
$query = "
    SELECT 
        r.id,
        r.hasil_diagnosa,
        r.tgl_konsultasi,
        u.nama_lengkap
    FROM riwayat r
    JOIN users u ON r.id_user = u.id
";

if ($level === 'user') {
    $query .= " WHERE r.id_user = '$id_user'";
}

$query .= " ORDER BY r.tgl_konsultasi DESC";
$qRiwayat = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Riwayat Konsultasi</title>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f9;
    margin: 0;
}

/* =========================
   NAVBAR (RAMAH LANSIA)
========================= */
.navbar {
    background: #2563eb;
    padding: 18px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.navbar .logo {
    color: #ffffff;
    font-size: 26px;
    font-weight: 700;
}

.navbar ul {
    list-style: none;
    display: flex;
    gap: 34px;
    margin: 0;
    padding: 0;
    align-items: center;
}

.navbar ul li a {
    color: #e0e7ff;
    text-decoration: none;
    font-size: 18px;
    font-weight: 500;
}

.navbar ul li a:hover {
    color: #ffffff;
    text-decoration: underline;
}

/* BUTTON MULAI KONSULTASI */
.btn-konsultasi {
    background: #16a34a;
    color: #ffffff !important;
    padding: 12px 24px;
    border-radius: 14px;
    font-size: 18px;
    font-weight: 600;
    text-decoration: none;
}

.btn-konsultasi:hover {
    background: #15803d;
}

/* =========================
   CONTAINER
========================= */
.container {
    max-width: 1000px;
    margin: 40px auto;
    background: #ffffff;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(0,0,0,.08);
}

h1 {
    color: #2563eb;
    margin-bottom: 25px;
    font-size: 30px;
}

/* =========================
   TABLE
========================= */
table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 16px;
    border-bottom: 1px solid #e5e7eb;
    font-size: 16px;
}

th {
    background: #f1f5f9;
    font-weight: 600;
}

tr:hover {
    background: #f9fafb;
}

/* =========================
   BUTTON
========================= */
a.btn-detail {
    padding: 10px 18px;
    background: #2563eb;
    color: #ffffff;
    border-radius: 10px;
    text-decoration: none;
    font-size: 15px;
}
a.btn-detail:hover {
    opacity: .9;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">🩺 Sistem Pakar Diabetes</div>
    <ul>
        <li><a href="<?= $dashboard ?>">Dashboard</a></li>
        <li><a href="<?= $menu_edukasi ?>">Edukasi</a></li>
        <li><a href="<?= $menu_jadwal ?>">Jadwal Dokter</a></li>
        <li>
            <a href="<?= $menu_konsultasi ?>" class="btn-konsultasi">
                ➕ Mulai Konsultasi
            </a>
        </li>
    </ul>
</div>

<!-- CONTENT -->
<div class="container">

    <h1>📋 Riwayat Konsultasi</h1>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Pasien</th>
            <th>Hasil Diagnosis</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>

        <?php if (mysqli_num_rows($qRiwayat) > 0): ?>
            <?php $no = 1; while ($r = mysqli_fetch_assoc($qRiwayat)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($r['nama_lengkap']) ?></td>
                <td><?= htmlspecialchars($r['hasil_diagnosa']) ?></td>
                <td><?= date('d-m-Y H:i', strtotime($r['tgl_konsultasi'])) ?></td>
                <td>
                    <a class="btn-detail" href="riwayat_detail.php?id=<?= $r['id'] ?>">
                        🔍 Detail
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" style="text-align:center;">
                    <em>Belum ada riwayat konsultasi</em>
                </td>
            </tr>
        <?php endif; ?>
    </table>

</div>

</body>
</html>
