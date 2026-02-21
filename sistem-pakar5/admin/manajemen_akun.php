<?php
require_once "../config/cek_login.php";
require_once "../config/koneksi.php";

if ($_SESSION['level'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$notif = "";
$notif_type = "";

/* ================== PROSES TAMBAH AKUN ================== */
if (isset($_POST['tambah'])) {

    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $level    = $_POST['level'];

    if (strlen($password) < 6) {
        $notif = "Password minimal 6 karakter";
        $notif_type = "error";
    } else {
        $cek = mysqli_query($conn, "SELECT id FROM users WHERE username='$username'");
        if (mysqli_num_rows($cek) > 0) {
            $notif = "Username sudah digunakan";
            $notif_type = "error";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            mysqli_query($conn,"
                INSERT INTO users (nama_lengkap, username, password, level)
                VALUES ('$nama','$username','$hash','$level')
            ");
            $notif = "Akun berhasil ditambahkan";
            $notif_type = "success";
        }
    }
}

$akun = mysqli_query($conn,"
    SELECT nama_lengkap, username, level
    FROM users
    ORDER BY level, nama_lengkap
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Manajemen Akun</title>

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
    display:none;
    position:absolute;
    top:36px;
    right:0;
    background:#fff;
    min-width:220px;
    border-radius:14px;
    box-shadow:0 14px 35px rgba(0,0,0,.18);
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
    max-width:1200px;
    margin:40px auto;
    padding:0 20px;
}

/* ================= CARD ================= */
.card{
    background:#fff;
    padding:30px;
    border-radius:22px;
    box-shadow:0 12px 30px rgba(0,0,0,.1);
    margin-bottom:30px;
}

/* FORM */
label{font-weight:bold}
input,select{
    width:100%;
    padding:14px;
    border-radius:12px;
    border:1px solid #d1d5db;
    font-size:15px;
}
button{
    background:#f59e0b;
    color:#fff;
    border:none;
    padding:14px 30px;
    font-size:16px;
    font-weight:bold;
    border-radius:14px;
    cursor:pointer;
}
button:hover{opacity:.9}

/* NOTIF */
.notif{
    padding:16px;
    border-radius:14px;
    margin-bottom:20px;
    font-weight:bold;
}
.success{
    background:#e8f5e9;
    color:#1b5e20;
    border-left:6px solid #22c55e;
}
.error{
    background:#fee2e2;
    color:#7f1d1d;
    border-left:6px solid #ef4444;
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
tr:nth-child(even){background:#f9fafb}
.badge{
    padding:6px 12px;
    border-radius:12px;
    font-weight:bold;
    font-size:14px;
}
.admin{background:#fee2e2;color:#7f1d1d}
.dokter{background:#e0f2fe;color:#075985}
.user{background:#dcfce7;color:#166534}

/* FOOTER */
footer{
    text-align:center;
    margin:50px 0 30px;
    color:#94a3b8;
}
</style>
</head>

<body>

<!-- ================= NAVBAR ================= -->
<div class="navbar">
    <h1>🛠️ Manajemen Akun</h1>
    <ul>
        <li><a href="dashboard_admin.php">Dashboard</a></li>
        <li><a href="pasien_list.php">Total Pasien</a></li>
        <li><a href="booking_list.php">Total Booking</a></li>
        <li><a href="statistik_booking.php">Laporan Statistik</a></li>

        <li class="dropdown">
            <span class="dropdown-toggle">Manajemen Data ▾</span>
            <div class="dropdown-menu">
                <a href="jadwal_dokter_tambah.php">🗓️ Jadwal Dokter</a>
                <a href="dokter_list.php">🩺 Data Dokter</a>
                <a href="pasien_manage.php">👥 Data Pasien</a>
            </div>
        </li>
    </ul>
</div>

<div class="container">

<?php if($notif): ?>
<div class="notif <?= $notif_type ?>">
    <?= $notif ?>
</div>
<?php endif; ?>

<!-- ================= TAMBAH AKUN ================= -->
<div class="card">
    <h2>➕ Tambah Akun Baru</h2>

    <form method="post" style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
        <div>
            <label>Nama Lengkap</label>
            <input type="text" name="nama" required>
        </div>
        <div>
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        <div>
            <label>Password</label>
            <input type="text" name="password" required>
        </div>
        <div>
            <label>Level Akun</label>
            <select name="level" required>
                <option value="">-- Pilih Level --</option>
                <option value="admin">Admin</option>
                <option value="dokter">Dokter</option>
                <option value="user">Pasien</option>
            </select>
        </div>
        <div style="grid-column:1/3;text-align:right">
            <button name="tambah">💾 Simpan Akun</button>
        </div>
    </form>
</div>

<!-- ================= DAFTAR AKUN ================= -->
<div class="card">
    <h2>📋 Daftar Akun</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Username</th>
            <th>Level</th>
        </tr>
        <?php $no=1; while($a=mysqli_fetch_assoc($akun)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($a['nama_lengkap']) ?></td>
            <td><?= htmlspecialchars($a['username']) ?></td>
            <td>
                <span class="badge <?= $a['level'] ?>">
                    <?= ucfirst($a['level']) ?>
                </span>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</div>

<footer>
    © 2025 Sistem Pakar Diabetes
</footer>

<!-- ================= JS DROPDOWN ================= -->
<script>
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
