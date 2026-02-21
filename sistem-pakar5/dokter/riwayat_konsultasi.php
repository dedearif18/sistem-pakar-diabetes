<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once "../config/koneksi.php";

if ($_SESSION['level'] !== 'dokter') {
    die("Akses ditolak");
}

$id_user = intval($_GET['id'] ?? 0);
if (!$id_user) {
    die("Pasien tidak valid");
}

/* DATA PASIEN */
$pasien = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT nama_lengkap 
    FROM users 
    WHERE id = $id_user
"));

/* RIWAYAT KONSULTASI */
$riwayat = mysqli_query($conn,"
    SELECT 
        r.id,
        r.tgl_konsultasi,
        r.hasil_diagnosa,
        r.solusi
    FROM riwayat r
    WHERE r.id_user = $id_user
    ORDER BY r.tgl_konsultasi DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Riwayat Konsultasi Pasien</title>

<style>
body{
    margin:0;
    font-family:Segoe UI,sans-serif;
    background:#f4f6f9;
}
.container{
    max-width:1000px;
    margin:50px auto;
    padding:0 20px;
}
.back{
    display:inline-block;
    margin-bottom:20px;
    text-decoration:none;
    font-weight:bold;
    color:#2563eb;
}
.card{
    background:#fff;
    padding:30px;
    border-radius:22px;
    box-shadow:0 12px 30px rgba(0,0,0,.1);
    margin-bottom:30px;
}
.badge{
    display:inline-block;
    padding:8px 16px;
    border-radius:999px;
    background:#2563eb;
    color:#fff;
    font-weight:bold;
    margin-bottom:16px;
}
h3{ margin:16px 0 6px }
ul{ margin:6px 0 0 20px }
.empty{
    text-align:center;
    color:#777;
    padding:40px;
}
</style>
</head>

<body>

<div class="container">
    <a href="detail_pasien.php" class="back">← Kembali ke Daftar Pasien</a>

    <div class="card">
        <h2>📋 Riwayat Konsultasi</h2>
        <b>Pasien:</b> <?= htmlspecialchars($pasien['nama_lengkap'] ?? '-') ?>
    </div>

    <?php if(mysqli_num_rows($riwayat)==0): ?>
        <div class="card empty">Belum ada riwayat konsultasi</div>
    <?php endif; ?>

    <?php while($r=mysqli_fetch_assoc($riwayat)): ?>
    <div class="card">
        <div class="badge">
            <?= date('d M Y H:i', strtotime($r['tgl_konsultasi'])) ?>
        </div>

        <h3>🧠 Hasil Diagnosa</h3>
        <p><?= htmlspecialchars($r['hasil_diagnosa']) ?></p>

        <h3>🩺 Gejala</h3>
        <ul>
        <?php
        $g = mysqli_query($conn,"
            SELECT g.nama_gejala
            FROM riwayat_gejala rg
            JOIN gejala g ON rg.id_gejala = g.id_gejala
            WHERE rg.id_riwayat = {$r['id']}
        ");
        while($gg=mysqli_fetch_assoc($g)){
            echo "<li>".htmlspecialchars($gg['nama_gejala'])."</li>";
        }
        ?>
        </ul>

        <h3>💊 Solusi</h3>
        <p><?= nl2br(htmlspecialchars($r['solusi'])) ?></p>
    </div>
    <?php endwhile; ?>

</div>

</body>
</html>
