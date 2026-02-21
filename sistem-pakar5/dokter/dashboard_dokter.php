<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once "../config/koneksi.php";

/* ===============================
   VALIDASI LOGIN DOKTER
================================ */
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'dokter') {
    die("Akses ditolak. Silakan login sebagai dokter.");
}

$nama = $_SESSION['nama_lengkap'] ?? 'Dokter';

/* ===============================
   FUNGSI AMAN HITUNG DATA
================================ */
function safeCount($conn, $sql) {
    $q = mysqli_query($conn, $sql);
    if (!$q) return 0;
    $r = mysqli_fetch_row($q);
    return $r[0] ?? 0;
}

/* ===============================
   STATISTIK DASHBOARD
================================ */
$total_janji   = safeCount($conn, "SELECT COUNT(*) FROM booking_konsultasi");
$total_riwayat = safeCount($conn, "SELECT COUNT(*) FROM riwayat");
$total_pasien  = safeCount($conn, "SELECT COUNT(DISTINCT id_user) FROM riwayat");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Dokter</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#f4f6f9;
}

/* HEADER */
header{
    background:linear-gradient(90deg,#1e40af,#2563eb);
    color:#fff;
    padding:22px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
header a{
    color:#fff;
    text-decoration:none;
    font-weight:bold;
}

/* CONTAINER */
.container{
    max-width:1200px;
    margin:40px auto;
    padding:0 20px;
}

/* WELCOME */
.welcome{
    margin-bottom:30px;
}
.welcome h2{margin:0 0 6px}

/* GRID */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:24px;
}

/* CARD */
.card{
    background:#fff;
    padding:28px;
    border-radius:22px;
    box-shadow:0 12px 30px rgba(0,0,0,.1);

    /* 🔑 KUNCI KERAPIAN */
    display:flex;
    flex-direction:column;
}
.card h3{margin-top:0}

.stat{
    font-size:36px;
    font-weight:bold;
    color:#2563eb;
}

.note{
    font-size:14px;
    color:#666;
    margin-top:10px;
    line-height:1.6;
}

/* BUTTON */
.btn{
    display:inline-block;
    margin-top:auto; /* 🔑 BIKIN TOMBOL SELALU DI BAWAH */
    padding:12px 18px;
    color:#fff;
    text-decoration:none;
    border-radius:14px;
    font-weight:bold;
    text-align:center;
}

.btn.blue{background:#2563eb}
.btn.green{background:#22c55e}
.btn.orange{background:#f59e0b}
.btn.purple{background:#8b5cf6}
.btn.teal{background:#14b8a6}
.btn.indigo{background:#6366f1}

/* FOOTER */
footer{
    text-align:center;
    margin:60px 0 30px;
    color:#94a3b8;
}
</style>
</head>

<body>

<header>
    <div>🩺 Dashboard Dokter</div>
    <a href="../auth/logout.php">Logout</a>
</header>

<div class="container">

<div class="welcome">
    <h2>Selamat datang, <?= htmlspecialchars($nama) ?></h2>
    <p>Berikut ringkasan aktivitas dan menu utama dokter</p>
</div>

<div class="grid">

    <!-- RIWAYAT KONSULTASI -->
    <div class="card">
        <h3>📋 Riwayat Konsultasi</h3>
        <div class="stat"><?= $total_riwayat ?></div>
        <p>Total hasil diagnosa pasien</p>
        <div class="note">
            Riwayat lengkap dapat diakses melalui menu Janji Konsultasi.
        </div>
    </div>

    <!-- JANJI KONSULTASI -->
    <div class="card">
        <h3>📅 Janji Konsultasi</h3>
        <div class="stat"><?= $total_janji ?></div>
        <p>Total booking konsultasi</p>
        <a href="janji_konsultasi.php" class="btn orange">Lihat Janji</a>
    </div>

    <!-- DATA PASIEN -->
    <div class="card">
        <h3>👤 Data Pasien</h3>
        <div class="stat"><?= $total_pasien ?></div>
        <p>Pasien yang pernah konsultasi</p>
        <a href="detail_pasien.php" class="btn green">Lihat Pasien</a>
    </div>

    <!-- EDUKASI -->
    <div class="card">
        <h3>📚 Edukasi Pasien</h3>
        <p>Tambahkan artikel & materi edukasi kesehatan</p>
        <a href="edukasi_tambah.php" class="btn purple">➕ Tambah Edukasi</a>
    </div>

    <!-- PENYAKIT & GEJALA -->
    <div class="card">
        <h3>🧬 Penyakit & Gejala</h3>
        <p>Kelola data penyakit dan gejala</p>
        <a href="penyakit_gejala.php" class="btn teal">⚙️ Kelola Data</a>
    </div>

    <!-- RELASI PENYAKIT & GEJALA -->
    <div class="card">
        <h3>🔗 Relasi Penyakit & Gejala</h3>
        <p>Atur rule base diagnosa otomatis</p>
        <a href="relasi_penyakit_gejala.php" class="btn indigo">🔧 Kelola Relasi</a>
    </div>

</div>

</div>

<footer>
    © 2025 Sistem Pakar — Dashboard Dokter
</footer>

</body>
</html>
