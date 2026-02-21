<?php
require_once "../config/cek_login.php";
include "../config/koneksi.php";

if ($_SESSION['level'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

/* =======================
   HAPUS PASIEN + RIWAYAT
======================= */
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);

    mysqli_query($conn, "DELETE FROM riwayat WHERE id_user=$id");
    mysqli_query($conn, "DELETE FROM users WHERE id=$id AND level='user'");

    header("Location: pasien_manage.php?msg=deleted");
    exit;
}

/* =======================
   RESET PASSWORD
======================= */
if (isset($_POST['reset'])) {
    $id = intval($_POST['id']);
    $password = password_hash("123456", PASSWORD_DEFAULT);

    mysqli_query($conn, "UPDATE users SET password='$password' WHERE id=$id");

    header("Location: pasien_manage.php?msg=reset");
    exit;
}

/* =======================
   DATA PASIEN
======================= */
$pasien = mysqli_query($conn, "
    SELECT id, nama_lengkap, username
    FROM users
    WHERE level='user'
    ORDER BY nama_lengkap ASC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Manajemen Pasien</title>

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
    position:relative;
}
.navbar h1{
    margin:0;
    font-size:24px;
    display:flex;
    align-items:center;
    gap:10px;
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
.navbar a:hover{
    text-decoration:underline;
}

/* ================= DROPDOWN (CLICK) ================= */
.dropdown{
    position:relative;
}
.dropdown-toggle{
    cursor:pointer;
    user-select:none;
}
.dropdown-menu{
    position:absolute;
    top:42px;
    right:0;
    background:#fff;
    min-width:220px;
    border-radius:14px;
    box-shadow:0 12px 30px rgba(0,0,0,.15);
    display:none;
    overflow:hidden;
    z-index:100;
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
    max-width:1000px;
    margin:40px auto;
    padding:0 20px;
}

/* ================= CARD ================= */
.card{
    background:#fff;
    padding:30px;
    border-radius:22px;
    box-shadow:0 14px 35px rgba(0,0,0,.1);
}

/* HEADER CARD */
.card-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}
.card-header h2{margin:0}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}
th{
    background:#2563eb;
    color:#fff;
    padding:16px;
    text-align:left;
}
td{
    padding:16px;
}
tr:nth-child(even){
    background:#f9fafb;
}

/* BUTTON */
.btn{
    padding:8px 16px;
    border-radius:12px;
    border:none;
    font-weight:bold;
    cursor:pointer;
    text-decoration:none;
    display:inline-block;
}
.info{background:#2563eb;color:#fff}
.reset{background:#f59e0b;color:#fff}
.hapus{background:#ef4444;color:#fff}

.tambah{
    background:#22c55e;
    color:#fff;
    padding:10px 18px;
    border-radius:12px;
    text-decoration:none;
    font-weight:600;
}
.tambah:hover{background:#16a34a}

/* NOTIF */
.notif{
    padding:16px 20px;
    border-radius:14px;
    margin-bottom:20px;
    font-weight:bold;
}
.success{
    background:#e8f5e9;
    color:#1b5e20;
    border-left:6px solid #22c55e;
}
.danger{
    background:#fee2e2;
    color:#7f1d1d;
    border-left:6px solid #ef4444;
}
.note{
    margin-top:16px;
    color:#555;
}
</style>
</head>

<body>

<!-- ================= NAVBAR ================= -->
<div class="navbar">
    <h1>👥 Manajemen Pasien</h1>

    <ul>
        <li><a href="dashboard_admin.php">Dashboard</a></li>
        <li><a href="pasien_list.php">Total Pasien</a></li>
        <li><a href="booking_list.php">Total Booking</a></li>
        <li><a href="statistik_booking.php">Laporan Statistik</a></li>

        <li class="dropdown">
            <span class="dropdown-toggle">Manajemen ▾</span>
            <div class="dropdown-menu">
                <a href="jadwal_dokter_tambah.php">🗓️ Jadwal Dokter</a>
                <a href="dokter_list.php">🩺 Data Dokter</a>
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
    <h2>Daftar Pasien</h2>
    <a href="user_tambah.php" class="tambah">➕ Tambah Pasien</a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="notif <?= $_GET['msg']=='deleted' ? 'danger' : 'success' ?>">
        <?php if ($_GET['msg']=='deleted'): ?>
            ✅ Akun pasien & seluruh riwayat berhasil dihapus
        <?php elseif ($_GET['msg']=='reset'): ?>
            🔑 Password pasien berhasil di-reset ke <b>123456</b>
        <?php endif; ?>
    </div>
<?php endif; ?>

<table>
<tr>
    <th>Nama</th>
    <th>Username</th>
    <th>Aksi</th>
</tr>

<?php while($p=mysqli_fetch_assoc($pasien)): ?>
<tr>
    <td><?= htmlspecialchars($p['nama_lengkap']) ?></td>
    <td><?= htmlspecialchars($p['username']) ?></td>
    <td>
        <a class="btn info" href="riwayat_pasien.php?id=<?= $p['id'] ?>">Riwayat</a>

        <form method="post" style="display:inline">
            <input type="hidden" name="id" value="<?= $p['id'] ?>">
            <button name="reset" class="btn reset">Reset PW</button>
        </form>

        <a class="btn hapus"
           href="?hapus=<?= $p['id'] ?>"
           onclick="return confirm('Yakin hapus pasien ini? Semua riwayat akan ikut terhapus!')">
           Hapus
        </a>
    </td>
</tr>
<?php endwhile; ?>
</table>

<p class="note">🔑 Password reset default: <b>123456</b></p>

</div>
</div>

<!-- ================= JS DROPDOWN ================= -->
<script>
const toggle = document.querySelector('.dropdown-toggle');
const menu   = document.querySelector('.dropdown-menu');

toggle.addEventListener('click', e => {
    e.stopPropagation();
    menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
});

document.addEventListener('click', () => {
    menu.style.display = 'none';
});
</script>

</body>
</html>
