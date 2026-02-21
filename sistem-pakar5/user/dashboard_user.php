<?php
require_once "../config/cek_login.php";
include "../config/koneksi.php";

if ($_SESSION['level'] !== 'user') {
    header("Location: ../auth/login.php");
    exit;
}

$nama    = $_SESSION['nama_lengkap'] ?? $_SESSION['username'];
$inisial = strtoupper(substr($nama, 0, 1));
$status  = $_GET['status'] ?? '';

// ================== KUOTA HARI INI ==================
$MAX_PASIEN = 100;
$hari_ini   = date('Y-m-d');

// Ambil jadwal aktif (contoh: jadwal pertama)
$qJadwal = mysqli_query($conn, "SELECT id FROM jadwal_dokter LIMIT 1");
$jadwal  = mysqli_fetch_assoc($qJadwal);
$id_jadwal = $jadwal['id'] ?? 0;

// Hitung yang diterima
$jumlah_diterima = 0;
if ($id_jadwal) {
    $stmt = mysqli_prepare($conn,"
        SELECT COUNT(*) 
        FROM booking_konsultasi 
        WHERE id_jadwal=? 
        AND tanggal_booking=? 
        AND status='diterima'
    ");
    mysqli_stmt_bind_param($stmt,"is",$id_jadwal,$hari_ini);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt,$jumlah_diterima);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
}

$sisa_kuota = max(0, $MAX_PASIEN - $jumlah_diterima);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard User</title>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f9;
    font-size: 18px;
}

/* NAVBAR */
nav {
    background: linear-gradient(90deg,#1e4fd7,#2563eb);
    color: #fff;
    padding: 18px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

nav .title {
    font-size: 24px;
    font-weight: bold;
}

nav a {
    color: #fff;
    text-decoration: none;
    margin-left: 20px;
}

/* USER MENU */
.user-menu { position: relative; }

.user-btn {
    display: flex;
    align-items: center;
    gap: 12px;
    background: rgba(255,255,255,0.15);
    border: none;
    color: #fff;
    padding: 10px 18px;
    border-radius: 30px;
    cursor: pointer;
}

.avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: #22c55e;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

.dropdown {
    position: absolute;
    top: 60px;
    right: 0;
    background: #fff;
    min-width: 220px;
    border-radius: 14px;
    box-shadow: 0 10px 30px rgba(0,0,0,.2);
    display: none;
}

.dropdown a {
    display: block;
    padding: 16px;
    color: #333;
    text-decoration: none;
}

.dropdown a:hover { background:#f1f5f9; }

/* NOTIF */
.notif {
    max-width: 1000px;
    margin: 30px auto;
    background: #e8f5e9;
    color: #1b5e20;
    padding: 22px;
    border-radius: 14px;
    font-size: 20px;
    text-align: center;
    border-left: 8px solid #22c55e;
}

/* HERO */
.hero {
    max-width: 1200px;
    margin: 40px auto;
    display: grid;
    grid-template-columns: 1.5fr 1fr;
    gap: 40px;
}

.hero h1 { font-size: 46px; }

.hero p {
    font-size: 20px;
    color: #555;
}

.btn {
    display: inline-block;
    margin-top: 25px;
    background: linear-gradient(90deg,#2563eb,#22c55e);
    color: #fff;
    padding: 18px 36px;
    border-radius: 16px;
    text-decoration: none;
    font-weight: bold;
}

/* CARD */
.card {
    background: #fff;
    padding: 28px;
    border-radius: 22px;
    box-shadow: 0 12px 30px rgba(0,0,0,.1);
}

.card h3 { margin-top:0; }

.quota {
    margin-top: 20px;
    padding: 18px;
    border-radius: 14px;
    font-size: 20px;
    text-align: center;
}

.quota.ok {
    background: #ecfdf5;
    color: #065f46;
    border-left: 8px solid #22c55e;
}

.quota.full {
    background: #fee2e2;
    color: #7f1d1d;
    border-left: 8px solid #ef4444;
}

/* FOOTER */
footer {
    text-align: center;
    color: #777;
    margin: 60px 0 30px;
}
</style>
</head>

<body>

<nav>
    <div class="title">Sistem Pakar Diabetes</div>

    <div style="display:flex;align-items:center;">
        <a href="edukasi.php">Edukasi</a>
        <a href="riwayat_konsultasi.php">Riwayat</a>
        <a href="jadwal_dokter.php">Dokter</a>

        <div class="user-menu">
            <button class="user-btn" id="userBtn">
                <div class="avatar"><?= $inisial ?></div>
                <?= htmlspecialchars($nama) ?> ⌄
            </button>

            <div class="dropdown" id="userDropdown">
                <a href="pengaturan_akun.php">⚙️ Pengaturan Akun</a>
                <a href="../auth/logout.php">🚪 Logout</a>
            </div>
        </div>
    </div>
</nav>

<?php if ($status === 'booking_ok'): ?>
<div class="notif">
    ✅ Booking konsultasi berhasil dikirim. Silakan tunggu konfirmasi dokter.
</div>
<?php endif; ?>

<section class="hero">
    <div>
        <h1>Selamat Datang, <?= htmlspecialchars($nama) ?> 👋</h1>
        <p>
            Sistem Pakar Diabetes membantu Anda mengenali gejala awal Diabetes Mellitus
            serta memberikan edukasi kesehatan yang mudah dipahami dan terpercaya.
        </p>
        <a href="diagnosa.php" class="btn">Mulai Konsultasi</a>
    </div>

    <div class="card">
        <h3>Informasi & Kuota Hari Ini</h3>
        <ul>
            <li>👤 Username: <?= htmlspecialchars($_SESSION['username']); ?></li>
            <li>📅 Tanggal: <?= date('d M Y'); ?></li>
        </ul>

        <div class="quota <?= $sisa_kuota > 0 ? 'ok' : 'full' ?>">
            <?php if ($sisa_kuota > 0): ?>
                🟢 Sisa kuota konsultasi hari ini:<br>
                <b><?= $sisa_kuota ?> pasien</b>
            <?php else: ?>
                🔴 Kuota hari ini sudah penuh
            <?php endif; ?>
        </div>
    </div>
</section>

<footer>
    &copy; 2025 Sistem Pakar Diabetes
</footer>

<script>
const btn = document.getElementById('userBtn');
const dropdown = document.getElementById('userDropdown');

btn.addEventListener('click', e => {
    e.stopPropagation();
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
});
document.addEventListener('click', () => dropdown.style.display = 'none');
</script>

</body>
</html>
