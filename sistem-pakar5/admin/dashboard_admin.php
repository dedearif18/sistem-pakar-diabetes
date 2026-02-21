<?php
require_once "../config/cek_login.php";
include "../config/koneksi.php";

if ($_SESSION['level'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// ================== DATA STATISTIK ==================
$total_pasien = mysqli_fetch_row(
    mysqli_query($conn, "SELECT COUNT(*) FROM users WHERE level='user'")
)[0];

$total_booking = mysqli_fetch_row(
    mysqli_query($conn, "SELECT COUNT(*) FROM booking_konsultasi")
)[0];

$menunggu = mysqli_fetch_row(
    mysqli_query($conn, "SELECT COUNT(*) FROM booking_konsultasi WHERE status='menunggu'")
)[0];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>

<style>
*{box-sizing:border-box}
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#f4f6f9;
}

/* NAVBAR */
nav{
    background:linear-gradient(90deg,#1e40af,#2563eb);
    color:#fff;
    padding:18px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
nav h1{
    margin:0;
    font-size:26px;
}
nav ul{
    list-style:none;
    display:flex;
    gap:26px;
    margin:0;
    padding:0;
    align-items:center;
}
nav ul li a{
    color:#fff;
    text-decoration:none;
    font-weight:600;
    font-size:16px;
}
nav ul li a:hover{
    text-decoration:underline;
}
.logout{
    background:#ef4444;
    padding:8px 16px;
    border-radius:10px;
}

/* CONTAINER */
.container{
    max-width:1200px;
    margin:40px auto;
    padding:0 20px;
}

/* SECTION TITLE */
.section-title{
    margin:45px 0 20px;
    font-size:22px;
    color:#1f2937;
}

/* CARDS */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:24px;
}

.card{
    background:#fff;
    padding:26px;
    border-radius:20px;
    box-shadow:0 12px 30px rgba(0,0,0,.08);
    text-decoration:none;
    color:inherit;
    transition:.2s ease;
}
.card:hover{
    transform:translateY(-4px);
    box-shadow:0 18px 40px rgba(0,0,0,.12);
}
.card h3{
    margin:0 0 12px;
    font-size:18px;
    color:#555;
}
.card .number{
    font-size:38px;
    font-weight:bold;
    color:#2563eb;
}
.card small{color:#777}

footer{
    text-align:center;
    margin:60px 0 30px;
    color:#777;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav>
    <h1>Dashboard Admin</h1>
    <ul>
        <li><a href="booking_list.php">📋 Booking Konsultasi</a></li>
        <li><a href="pengaturan_akun.php">⚙️ Pengaturan Akun</a></li>
        <li><a href="../auth/logout.php" class="logout">Logout</a></li>
    </ul>
</nav>

<div class="container">

<!-- ================= STATISTIK UTAMA ================= -->
<div class="section-title">📊 Statistik Utama</div>
<div class="cards">

    <a href="pasien_list.php" class="card">
        <h3>Total Pasien</h3>
        <div class="number"><?= $total_pasien ?></div>
        <small>Jumlah seluruh pasien</small>
    </a>

    <a href="booking_list.php" class="card">
        <h3>Total Booking</h3>
        <div class="number"><?= $total_booking ?></div>
        <small><?= $menunggu ?> menunggu konfirmasi</small>
    </a>

    <a href="statistik_booking.php" class="card">
        <h3>Laporan Statistik</h3>
        <div class="number">📈</div>
        <small>Booking • Dokter • Penyakit</small>
    </a>

</div>

<!-- ================= MANAJEMEN DATA ================= -->
<div class="section-title">🗂️ Manajemen Data</div>
<div class="cards">

    <a href="jadwal_dokter_tambah.php" class="card">
        <h3>Jadwal Dokter</h3>
        <div class="number">🗓️</div>
        <small>Atur jadwal praktik</small>
    </a>

    <a href="dokter_list.php" class="card">
        <h3>Data Dokter</h3>
        <div class="number">🩺</div>
        <small>Lihat & kelola dokter</small>
    </a>

    <a href="pasien_manage.php" class="card">
        <h3>Data Pasien</h3>
        <div class="number">👥</div>
        <small>Kelola akun pasien</small>
    </a>

    <a href="manajemen_akun.php" class="card">
        <h3>Manajemen Akun</h3>
        <div class="number">🛠️</div>
        <small>Admin • Dokter • Pasien</small>
    </a>

</div>

</div>

<footer>
    © 2025 Sistem Pakar Diabetes
</footer>

</body>
</html>
