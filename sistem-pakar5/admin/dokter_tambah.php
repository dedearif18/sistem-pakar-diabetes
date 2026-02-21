<?php
require_once "../config/cek_login.php";
include "../config/koneksi.php";

if ($_SESSION['level'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_dokter']);
    $spesialis = mysqli_real_escape_string($conn, $_POST['spesialis']);

    mysqli_query($conn,"
        INSERT INTO dokter (nama_dokter, spesialis)
        VALUES ('$nama', '$spesialis')
    ");

    header("Location: dokter_list.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Dokter</title>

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
    gap:28px;
    margin:0;
    padding:0;
    align-items:center;
}
.navbar a{
    color:#fff;
    text-decoration:none;
    font-weight:600;
}
.navbar a:hover{ text-decoration:underline }

/* DROPDOWN */
.dropdown{ position:relative; }
.dropdown-toggle{ cursor:pointer; }

.dropdown-content{
    display:none;
    position:absolute;
    top:42px;
    right:0;
    background:#fff;
    min-width:220px;
    border-radius:14px;
    box-shadow:0 16px 40px rgba(0,0,0,.18);
    overflow:hidden;
    z-index:999;
}
.dropdown-content a{
    display:block;
    padding:14px 18px;
    color:#1f2937;
    font-size:15px;
    text-decoration:none;
}
.dropdown-content a:hover{
    background:#f1f5f9;
}
.dropdown.show .dropdown-content{
    display:block;
}

/* ================= CONTENT ================= */
.container{
    max-width:1000px;
    margin:70px auto;
    padding:0 20px;
    display:flex;
    justify-content:center;
}
.card{
    background:#fff;
    width:420px;
    padding:36px;
    border-radius:24px;
    box-shadow:0 20px 50px rgba(0,0,0,.1);
    text-align:center;
}
.card h2{margin:0 0 8px}
.card p{color:#64748b;margin-bottom:26px}

/* FORM */
.form-group{text-align:left;margin-bottom:18px}
label{font-weight:bold;display:block;margin-bottom:6px}
input{
    width:100%;
    padding:14px 16px;
    border-radius:14px;
    border:1px solid #cbd5e1;
    font-size:15px;
}
input:focus{
    outline:none;
    border-color:#2563eb;
}

/* BUTTON */
button{
    width:100%;
    margin-top:14px;
    padding:16px;
    border:none;
    border-radius:16px;
    background:linear-gradient(90deg,#2563eb,#22c55e);
    color:#fff;
    font-size:17px;
    font-weight:bold;
    cursor:pointer;
}
button:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(0,0,0,.2);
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

<!-- NAVBAR -->
<div class="navbar">
    <h1>➕ Tambah Dokter</h1>
    <ul>
        <li><a href="dashboard_admin.php">Dashboard</a></li>
        <li><a href="pasien_list.php">Total Pasien</a></li>
        <li><a href="booking_list.php">Total Booking</a></li>
        <li><a href="statistik_booking.php">Laporan Statistik</a></li>

        <li class="dropdown" id="dropdownMenu">
            <a class="dropdown-toggle">Manajemen Data ▾</a>
            <div class="dropdown-content">
                <a href="jadwal_dokter_tambah.php">🗓️ Jadwal Dokter</a>
                <a href="dokter_list.php">🩺 Data Dokter</a>
                <a href="pasien_manage.php">👥 Data Pasien</a>
                <a href="manajemen_akun.php">🛠️ Manajemen Akun</a>
            </div>
        </li>

        <li><a href="../auth/logout.php">Logout</a></li>
    </ul>
</div>

<!-- CONTENT -->
<div class="container">
    <div class="card">
        <h2>🩺 Form Dokter</h2>
        <p>Tambahkan data dokter ke sistem</p>

        <form method="post">
            <div class="form-group">
                <label>Nama Dokter</label>
                <input type="text" name="nama_dokter" placeholder="Nama lengkap dokter" required>
            </div>

            <div class="form-group">
                <label>Spesialis</label>
                <input type="text" name="spesialis" placeholder="Contoh: Umum / Penyakit Dalam" required>
            </div>

            <button type="submit">➕ Tambah Dokter</button>
        </form>
    </div>
</div>

<footer>
    © 2025 Sistem Pakar
</footer>

<!-- JS DROPDOWN (CLICK & STAY) -->
<script>
const dropdown = document.getElementById('dropdownMenu');
const toggle = dropdown.querySelector('.dropdown-toggle');

toggle.addEventListener('click', (e)=>{
    e.stopPropagation();
    dropdown.classList.toggle('show');
});

document.addEventListener('click', ()=>{
    dropdown.classList.remove('show');
});
</script>

</body>
</html>
