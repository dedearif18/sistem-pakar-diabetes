<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$nama = $_SESSION['nama_lengkap'] ?? $_SESSION['username'];

/* =========================
   MENU LINK
========================= */
$dashboard        = "../user/dashboard_user.php";
$menu_edukasi     = "../user/edukasi.php";
$menu_riwayat     = "../user/riwayat_konsultasi.php";
$menu_konsultasi  = "../user/diagnosa.php"; // langsung ke diagnosa

$qJadwal = mysqli_query($conn, "
    SELECT 
        jd.id AS id_jadwal,
        d.nama_dokter,
        d.spesialis,
        jd.hari,
        jd.jam
    FROM jadwal_dokter jd
    JOIN dokter d ON jd.id_dokter = d.id
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Jadwal Dokter</title>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f9;
    margin: 0;
}

/* =========================
   NAVBAR (KONSISTEN & RAMAH LANSIA)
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

/* BUTTON NAVBAR */
.btn-konsultasi {
    background: #16a34a;
    color: #ffffff !important;
    padding: 12px 22px;
    border-radius: 12px;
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
    max-width: 1100px;
    margin: 40px auto;
    background: #ffffff;
    padding: 40px;
    border-radius: 18px;
    box-shadow: 0 12px 30px rgba(0,0,0,.1);
}

h1 {
    color: #2563eb;
    font-size: 30px;
}

/* =========================
   TABLE
========================= */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 25px;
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
.btn-book {
    padding: 10px 20px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 15px;
    background: #22c55e;
    color: #ffffff;
}

.btn-book:hover {
    opacity: .9;
}

/* ALERT */
.alert-success {
    background: #e8f5e9;
    padding: 15px;
    border-radius: 10px;
    color: #2e7d32;
    margin-bottom: 20px;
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
        <li><a href="<?= $menu_riwayat ?>">Riwayat Konsultasi</a></li>
        <li>
            <a href="<?= $menu_konsultasi ?>" class="btn-konsultasi">
                ➕ Mulai Konsultasi
            </a>
        </li>
    </ul>
</div>

<!-- CONTENT -->
<div class="container">

    <h1>👨‍⚕️ Jadwal Dokter</h1>
    <p>Halo <strong><?= htmlspecialchars($nama) ?></strong>, silakan pilih dokter:</p>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'booking_ok'): ?>
        <div class="alert-success">
            ✅ Booking berhasil! Silakan tunggu konfirmasi dokter.
        </div>
    <?php endif; ?>

    <table>
        <tr>
            <th>Nama Dokter</th>
            <th>Spesialis</th>
            <th>Hari</th>
            <th>Jam</th>
            <th>Aksi</th>
        </tr>

        <?php while ($j = mysqli_fetch_assoc($qJadwal)): ?>
        <tr>
            <td><?= htmlspecialchars($j['nama_dokter']) ?></td>
            <td><?= htmlspecialchars($j['spesialis']) ?></td>
            <td><?= htmlspecialchars($j['hari']) ?></td>
            <td><?= htmlspecialchars($j['jam']) ?></td>
            <td>
                <a class="btn-book"
                   href="booking_konsultasi.php?id_jadwal=<?= $j['id_jadwal'] ?>">
                   Booking
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

</div>

</body>
</html>
