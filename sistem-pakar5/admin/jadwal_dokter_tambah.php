<?php
require_once "../config/cek_login.php";
require_once "../config/koneksi.php";

if ($_SESSION['level'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$notif = "";

/* ================= SIMPAN JADWAL ================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_dokter   = intval($_POST['id_dokter']);
    $hari        = mysqli_real_escape_string($conn, $_POST['hari']);
    $jam_mulai   = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];

    $jam = $jam_mulai . " - " . $jam_selesai;

    mysqli_query($conn, "
        INSERT INTO jadwal_dokter (id_dokter, hari, jam)
        VALUES ($id_dokter, '$hari', '$jam')
    ");

    $notif = "✅ Jadwal dokter berhasil ditambahkan";
}

/* ================= DATA DOKTER ================= */
$dokter = mysqli_query($conn, "
    SELECT id, nama_dokter, spesialis
    FROM dokter
    ORDER BY nama_dokter ASC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Jadwal Dokter</title>

<style>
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

.navbar ul li{
    position:relative;
}

.navbar a{
    color:#fff;
    text-decoration:none;
    font-weight:600;
    font-size:15px;
}

.navbar a:hover{
    text-decoration:underline;
}

/* DROPDOWN */
.dropdown-toggle{
    cursor:pointer;
}

.dropdown-content{
    display:none;
    position:absolute;
    top:40px;
    right:0;
    background:#fff;
    min-width:220px;
    border-radius:12px;
    box-shadow:0 12px 30px rgba(0,0,0,.15);
    overflow:hidden;
    z-index:99;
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

/* ================= CONTAINER ================= */
.container{
    max-width:800px;
    margin:50px auto;
    padding:0 20px;
}

.card{
    background:#fff;
    padding:35px;
    border-radius:22px;
    box-shadow:0 12px 30px rgba(0,0,0,.1);
}

h2{
    margin-top:0;
}

label{
    display:block;
    margin-top:18px;
    font-weight:bold;
}

select,input{
    width:100%;
    padding:14px;
    margin-top:8px;
    border-radius:12px;
    border:1px solid #d1d5db;
    font-size:16px;
}

button{
    margin-top:28px;
    width:100%;
    padding:14px;
    border:none;
    border-radius:14px;
    background:#22c55e;
    color:#fff;
    font-size:18px;
    font-weight:bold;
    cursor:pointer;
}

.notif{
    background:#e8f5e9;
    border-left:6px solid #22c55e;
    padding:16px;
    border-radius:12px;
    margin-bottom:20px;
    color:#1b5e20;
    font-weight:bold;
}

footer{
    text-align:center;
    margin:50px 0 30px;
    color:#94a3b8;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <h1>🗓️ Jadwal Dokter</h1>
    <ul>
        <li><a href="dashboard_admin.php">Dashboard</a></li>
        <li><a href="pasien_list.php">Total Pasien</a></li>
        <li><a href="booking_list.php">Total Booking</a></li>
        <li><a href="statistik_booking.php">Laporan Statistik</a></li>

        <li class="dropdown">
            <a class="dropdown-toggle">Manajemen Data ▾</a>
            <div class="dropdown-content">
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
    <h2>🗓️ Form Jadwal Dokter</h2>
    <p>Jadwal yang ditambahkan akan langsung muncul di menu booking pasien</p>

    <?php if($notif): ?>
        <div class="notif"><?= $notif ?></div>
    <?php endif; ?>

    <form method="post">

        <label>Dokter</label>
        <select name="id_dokter" required>
            <option value="">-- Pilih Dokter --</option>
            <?php while($d=mysqli_fetch_assoc($dokter)): ?>
                <option value="<?= $d['id'] ?>">
                    <?= htmlspecialchars($d['nama_dokter']) ?> — <?= htmlspecialchars($d['spesialis']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Hari Praktik</label>
        <input type="text" name="hari" placeholder="Contoh: Senin - Rabu" required>

        <label>Jam Mulai</label>
        <input type="time" name="jam_mulai" required>

        <label>Jam Selesai</label>
        <input type="time" name="jam_selesai" required>

        <button type="submit">💾 Simpan Jadwal</button>

    </form>
</div>

</div>

<footer>
    © 2025 Sistem Pakar — Manajemen Jadwal Dokter
</footer>

<script>
/* ================= DROPDOWN CLICK & STAY ================= */
const toggle = document.querySelector('.dropdown-toggle');
const dropdown = document.querySelector('.dropdown-content');

toggle.addEventListener('click', (e) => {
    e.stopPropagation();
    dropdown.style.display =
        dropdown.style.display === 'block' ? 'none' : 'block';
});

document.addEventListener('click', () => {
    dropdown.style.display = 'none';
});
</script>

</body>
</html>
