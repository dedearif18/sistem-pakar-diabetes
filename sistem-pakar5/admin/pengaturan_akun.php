<?php
require_once "../config/cek_login.php";
include "../config/koneksi.php";

if ($_SESSION['level'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id_admin = (int) $_SESSION['id_user'];

$q = mysqli_query($conn,"
    SELECT nama_lengkap, username 
    FROM users 
    WHERE id = $id_admin
");

$admin = mysqli_fetch_assoc($q);

/* UPDATE DATA */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = trim($_POST['password']);

    if ($password !== "") {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        mysqli_query($conn,"
            UPDATE users 
            SET nama_lengkap='$nama', username='$username', password='$hash'
            WHERE id=$id_admin
        ");
    } else {
        mysqli_query($conn,"
            UPDATE users 
            SET nama_lengkap='$nama', username='$username'
            WHERE id=$id_admin
        ");
    }

    session_destroy();
    header("Location: ../auth/login.php?msg=akun_diubah");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pengaturan Akun</title>

<style>
*{box-sizing:border-box}
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#f4f6f9;
}

/* ===== NAVBAR ===== */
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
.dropdown-btn{
    cursor:pointer;
    font-weight:600;
}
.dropdown-content{
    display:none;
    position:absolute;
    top:38px;
    right:0;
    background:#fff;
    min-width:220px;
    border-radius:14px;
    box-shadow:0 15px 35px rgba(0,0,0,.15);
    overflow:hidden;
    z-index:999;
}
.dropdown-content a{
    display:block;
    padding:14px 18px;
    color:#1f2937;
    text-decoration:none;
}
.dropdown-content a:hover{
    background:#f1f5f9;
}

/* ===== CONTAINER ===== */
.container{
    max-width:500px;
    margin:70px auto;
    padding:0 20px;
}
.card{
    background:#fff;
    padding:36px;
    border-radius:24px;
    box-shadow:0 18px 40px rgba(0,0,0,.12);
}
h2{text-align:center;margin-top:0}
label{
    display:block;
    margin:18px 0 6px;
    font-weight:bold;
}
input{
    width:100%;
    padding:14px;
    border-radius:14px;
    border:1px solid #d1d5db;
}
button{
    width:100%;
    margin-top:26px;
    padding:16px;
    border:none;
    border-radius:16px;
    background:linear-gradient(90deg,#2563eb,#22c55e);
    color:#fff;
    font-weight:bold;
    font-size:16px;
    cursor:pointer;
}
button:hover{opacity:.9}
small{color:#64748b}
.footer{
    text-align:center;
    margin-top:40px;
    color:#94a3b8;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <h1>⚙️ Pengaturan Akun</h1>
    <ul>
        <li><a href="dashboard_admin.php">Dashboard</a></li>
        <li><a href="pasien_list.php">Total Pasien</a></li>
        <li><a href="booking_list.php">Total Booking</a></li>
        <li><a href="statistik_booking.php">Laporan Statistik</a></li>

        <li class="dropdown">
            <span class="dropdown-btn" onclick="toggleDropdown()">Manajemen ▾</span>
            <div class="dropdown-content" id="dropdownMenu">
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
        <h2>🔐 Akun Admin</h2>

        <form method="post">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($admin['nama_lengkap']) ?>" required>

            <label>Username</label>
            <input type="text" name="username" value="<?= htmlspecialchars($admin['username']) ?>" required>

            <label>Password Baru</label>
            <input type="password" name="password" placeholder="Kosongkan jika tidak diubah">
            <small>Jika diubah, Anda akan otomatis logout</small>

            <button type="submit">💾 Simpan Perubahan</button>
        </form>
    </div>

    <div class="footer">© 2025 Sistem Pakar</div>
</div>

<!-- JS DROPDOWN -->
<script>
function toggleDropdown(){
    const menu = document.getElementById("dropdownMenu");
    menu.style.display = (menu.style.display === "block") ? "none" : "block";
}

document.addEventListener("click", function(e){
    const dropdown = document.querySelector(".dropdown");
    const menu = document.getElementById("dropdownMenu");
    if (!dropdown.contains(e.target)) {
        menu.style.display = "none";
    }
});
</script>

</body>
</html>
