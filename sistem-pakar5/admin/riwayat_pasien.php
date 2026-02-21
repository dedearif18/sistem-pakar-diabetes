<?php
require_once "../config/cek_login.php";
include "../config/koneksi.php";

if ($_SESSION['level'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = intval($_GET['id'] ?? 0);
if (!$id_user) {
    header("Location: dashboard_admin.php");
    exit;
}

// DATA PASIEN
$pasien = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT nama_lengkap FROM users WHERE id=$id_user
"));

// RIWAYAT
$riwayat = mysqli_query($conn,"
    SELECT r.*, p.solusi
    FROM riwayat r
    LEFT JOIN penyakit p 
        ON p.nama_penyakit = r.hasil_diagnosa
    WHERE r.id_user = $id_user
    ORDER BY r.tgl_konsultasi DESC
");

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Riwayat Pasien</title>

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
</style>
</head>

<body>

<div class="container">
    <a href="javascript:history.back()" class="back">← Kembali</a>

    <div class="card">
        <h2>📋 Riwayat Konsultasi</h2>
        <b>Pasien:</b> <?= htmlspecialchars($pasien['nama_lengkap']) ?>
    </div>

    <?php if(mysqli_num_rows($riwayat)==0): ?>
        <div class="card">Belum ada riwayat konsultasi</div>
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
    SELECT gejala.nama_gejala
    FROM riwayat_gejala
    JOIN gejala ON riwayat_gejala.id_gejala = gejala.id_gejala
    WHERE riwayat_gejala.id_riwayat = {$r['id']}
");

        while($gg=mysqli_fetch_assoc($g)){
            echo "<li>{$gg['nama_gejala']}</li>";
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
