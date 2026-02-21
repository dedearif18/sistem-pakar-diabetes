<?php
require_once "../config/cek_login.php";
include "../config/koneksi.php";

if ($_SESSION['level'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if ($nama && $username && $_POST['password']) {
        mysqli_query($conn, "
            INSERT INTO users (nama_lengkap, username, password, level)
            VALUES ('$nama', '$username', '$password', 'user')
        ");
        $pesan = "success";
    } else {
        $pesan = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Pasien</title>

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
.navbar a{
    color:#fff;
    text-decoration:none;
    font-weight:600;
}
.navbar a:hover{ text-decoration:underline }

/* DROPDOWN */
.dropdown{ position:relative }
.dropdown-toggle{
    cursor:pointer;
}
.dropdown-menu{
    position:absolute;
    top:40px;
    right:0;
    background:#fff;
    min-width:220px;
    border-radius:14px;
    box-shadow:0 14px 40px rgba(0,0,0,.15);
    display:none;
    overflow:hidden;
    z-index:99;
}
.dropdown-menu a{
    display:block;
    padding:14px 18px;
    color:#1f2937;
    text-decoration:none;
    font-weight:500;
}
.dropdown-menu a:hover{
    background:#f1f5f9;
}

/* ================= CONTAINER ================= */
.container{
    max-width:500px;
    margin:70px auto;
    padding:0 20px;
}

/* ================= CARD ================= */
.card{
    background:#fff;
    padding:36px;
    border-radius:24px;
    box-shadow:0 20px 50px rgba(0,0,0,.1);
}
.card h2{
    margin-top:0;
    text-align:center;
}

/* FORM */
.form-group{ margin-bottom:18px }
label{
    display:block;
    margin-bottom:6px;
    font-weight:600;
}
input{
    width:100%;
    padding:14px;
    border-radius:14px;
    border:1px solid #cbd5e1;
    font-size:16px;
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
button:hover{ opacity:.9 }

/* NOTIF */
.notif{
    padding:14px;
    border-radius:14px;
    margin-bottom:20px;
    text-align:center;
    font-weight:bold;
}
.success{ background:#e8f5e9;color:#1b5e20 }
.error{ background:#fee2e2;color:#7f1d1d }
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <h1>➕ Tambah Pasien</h1>
    <ul>
        <li><a href="dashboard_admin.php">Dashboard</a></li>
        <li><a href="pasien_list.php">Total Pasien</a></li>
        <li><a href="booking_list.php">Total Booking</a></li>
        <li><a href="statistik_booking.php">Laporan Statistik</a></li>

        <li class="dropdown">
            <a class="dropdown-toggle">Manajemen Data ▾</a>
            <div class="dropdown-menu">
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
        <h2>🧑‍⚕️ Form Pendaftaran Pasien</h2>

        <?php if($pesan): ?>
            <div class="notif <?= $pesan ?>">
                <?= $pesan=='success'
                    ? '✅ Pasien berhasil ditambahkan'
                    : '❌ Semua field wajib diisi'
                ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Nama Pasien</label>
                <input type="text" name="nama" placeholder="Nama lengkap pasien" required>
            </div>

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Username login pasien" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Password awal pasien" required>
            </div>

            <button type="submit">➕ Tambah Pasien</button>
        </form>
    </div>
</div>

<script>
/* ===== DROPDOWN CLICK & STAY ===== */
const toggle = document.querySelector('.dropdown-toggle');
const menu   = document.querySelector('.dropdown-menu');

toggle.addEventListener('click', (e)=>{
    e.stopPropagation();
    menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
});

document.addEventListener('click', ()=>{
    menu.style.display = 'none';
});
</script>

</body>
</html>
