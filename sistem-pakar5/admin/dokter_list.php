<?php
require_once "../config/cek_login.php";
include "../config/koneksi.php";

if ($_SESSION['level'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

/* ================= FORMAT NAMA DOKTER ================= */
function formatNamaDokter($nama){
    $nama = preg_replace('/\b(dr\.?|dokter)\b/i', '', $nama);
    $nama = trim(preg_replace('/\s+/', ' ', $nama));
    return "Dr. " . ucwords(strtolower($nama));
}

/* ================= DATA DOKTER ================= */
$dokter = mysqli_query($conn,"
    SELECT * FROM dokter
    ORDER BY nama_dokter ASC
");
$total_dokter = mysqli_num_rows($dokter);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Dokter</title>

<style>
*{box-sizing:border-box}
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#f4f6f9;
}

/* ================= NAVBAR ================= */
.navbar{
    background:linear-gradient(90deg,#1e40af,#2563eb);
    padding:18px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    color:#fff;
}
.navbar h1{
    margin:0;
    font-size:24px;
}
.navbar ul{
    list-style:none;
    display:flex;
    gap:26px;
    margin:0;
    padding:0;
    align-items:center;
}
.navbar li{
    position:relative;
}
.navbar a{
    color:#fff;
    text-decoration:none;
    font-weight:600;
}
.navbar a:hover{
    text-decoration:underline;
}

/* DROPDOWN */
.dropdown-toggle{
    cursor:pointer;
}
.dropdown-menu{
    position:absolute;
    top:38px;
    right:0;
    background:#fff;
    min-width:220px;
    border-radius:12px;
    box-shadow:0 12px 30px rgba(0,0,0,.15);
    display:none;
    overflow:hidden;
    z-index:999;
}
.dropdown-menu a{
    display:block;
    padding:14px 18px;
    color:#1f2937;
    text-decoration:none;
    font-size:15px;
}
.dropdown-menu a:hover{
    background:#f1f5f9;
}
.dropdown-menu.show{
    display:block;
}

/* ================= CONTAINER ================= */
.container{
    max-width:1100px;
    margin:50px auto;
    padding:0 20px;
}

/* ================= CARD ================= */
.card{
    background:#fff;
    padding:30px;
    border-radius:22px;
    box-shadow:0 12px 30px rgba(0,0,0,.1);
}

/* CARD HEADER */
.card-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}
.badge{
    background:#2563eb;
    color:#fff;
    padding:8px 14px;
    border-radius:999px;
    font-weight:bold;
}
.btn{
    padding:10px 18px;
    border-radius:14px;
    background:#22c55e;
    color:#fff;
    text-decoration:none;
    font-weight:bold;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}
th,td{
    padding:14px 16px;
    text-align:left;
}
th{
    background:#2563eb;
    color:#fff;
}
tr:nth-child(even){
    background:#f9fafb;
}
.empty{
    text-align:center;
    padding:40px;
    color:#777;
}

/* FOOTER */
footer{
    text-align:center;
    margin:60px 0 30px;
    color:#94a3b8;
}
</style>
</head>

<body>

<!-- ================= NAVBAR ================= -->
<div class="navbar">
    <h1>🩺 Data Dokter</h1>
    <ul>
        <li><a href="dashboard_admin.php">Dashboard</a></li>
        <li><a href="pasien_list.php">Total Pasien</a></li>
        <li><a href="booking_list.php">Total Booking</a></li>
        <li><a href="statistik_booking.php">Laporan Statistik</a></li>

        <li>
            <a class="dropdown-toggle" id="menuToggle">Manajemen ▾</a>
            <div class="dropdown-menu" id="menuDropdown">
                <a href="jadwal_dokter_tambah.php">🗓️ Jadwal Dokter</a>
                <a href="pasien_manage.php">👥 Data Pasien</a>
                <a href="manajemen_akun.php">🛠️ Manajemen Akun</a>
            </div>
        </li>

        <li><a href="../auth/logout.php">Logout</a></li>
    </ul>
</div>

<!-- ================= CONTENT ================= -->
<div class="container">
    <div class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0">🩺 Daftar Dokter</h2>
                <small>Total dokter terdaftar</small>
            </div>
            <div>
                <span class="badge"><?= $total_dokter ?> Dokter</span>
                <a href="dokter_tambah.php" class="btn">➕ Tambah Dokter</a>
            </div>
        </div>

        <?php if($total_dokter == 0): ?>
            <div class="empty">Belum ada dokter terdaftar</div>
        <?php else: ?>
        <table>
            <tr>
                <th>No</th>
                <th>Nama Dokter</th>
                <th>Spesialis</th>
            </tr>
            <?php $no=1; while($d=mysqli_fetch_assoc($dokter)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars(formatNamaDokter($d['nama_dokter'])) ?></td>
                <td><?= htmlspecialchars($d['spesialis']) ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
        <?php endif; ?>
    </div>
</div>

<footer>
    © 2025 Sistem Pakar
</footer>

<!-- ================= JS DROPDOWN CLICK ================= -->
<script>
const toggle = document.getElementById('menuToggle');
const dropdown = document.getElementById('menuDropdown');

toggle.addEventListener('click', function(e){
    e.stopPropagation();
    dropdown.classList.toggle('show');
});

document.addEventListener('click', function(){
    dropdown.classList.remove('show');
});
</script>

</body>
</html>
