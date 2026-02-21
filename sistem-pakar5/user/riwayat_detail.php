<?php
session_start();
include "../config/koneksi.php";

/* =======================
   CEK LOGIN
======================= */
if (!isset($_SESSION['level'])) {
    header("Location: ../auth/login.php");
    exit;
}

/* =======================
   VALIDASI ID
======================= */
if (!isset($_GET['id'])) {
    die("ID riwayat tidak ditemukan");
}

$id_riwayat = intval($_GET['id']);
$level      = $_SESSION['level'];
$id_user    = $_SESSION['id_user'] ?? null;

/* =======================
   QUERY DETAIL RIWAYAT + SOLUSI
======================= */
$sql = "
    SELECT 
        r.id,
        r.hasil_diagnosa,
        r.tgl_konsultasi,
        u.nama_lengkap,
        p.solusi
    FROM riwayat r
    JOIN users u ON r.id_user = u.id
    LEFT JOIN penyakit p ON p.nama_penyakit = r.hasil_diagnosa
    WHERE r.id = ?
";

if ($level === 'user') {
    $sql .= " AND r.id_user = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $id_riwayat, $id_user);
} else {
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_riwayat);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data   = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data tidak ditemukan atau tidak punya akses");
}

/* =======================
   QUERY GEJALA
======================= */
$qGejala = mysqli_query($conn, "
    SELECT g.nama_gejala
    FROM riwayat_gejala rg
    JOIN gejala g ON rg.id_gejala = g.id_gejala
    WHERE rg.id_riwayat = '$id_riwayat'
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Konsultasi</title>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f9;
}
.card {
    max-width: 850px;
    margin: 40px auto;
    background: #fff;
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(0,0,0,.08);
}
h1 {
    text-align: center;
    color: #2563eb;
}
.patient-name {
    text-align: center;
    font-size: 26px;
    font-weight: 700;
}
.date {
    text-align: center;
    color: #6b7280;
    margin-bottom: 30px;
}
.section {
    margin-top: 30px;
}
.diagnosis {
    text-align: center;
    font-size: 28px;
    font-weight: 800;
    color: #16a34a;
}
.gejala-list {
    list-style: none;
    padding-left: 0;
}
.gejala-list li {
    padding: 8px 0;
}
.saran {
    background: #fff7d6;
    padding: 20px;
    border-left: 6px solid #f59e0b;
    border-radius: 10px;
}
.actions {
    margin-top: 40px;
    text-align: center;
}
.actions a, .actions button {
    padding: 12px 26px;
    border-radius: 10px;
    border: none;
    cursor: pointer;
}
.btn-back {
    background: #2563eb;
    color: #fff;
}
.btn-print {
    background: #111827;
    color: #fff;
}
</style>
</head>

<body>

<div class="card">
    <h1>📄 Detail Konsultasi</h1>

    <div class="patient-name"><?= htmlspecialchars($data['nama_lengkap']) ?></div>
    <div class="date"><?= date('d-m-Y H:i', strtotime($data['tgl_konsultasi'])) ?></div>

    <div class="section">
        <h3>🩺 Hasil Diagnosis</h3>
        <div class="diagnosis"><?= htmlspecialchars($data['hasil_diagnosa']) ?></div>
    </div>

    <div class="section">
        <h3>📌 Gejala yang Dipilih</h3>
        <?php if (mysqli_num_rows($qGejala) > 0): ?>
            <ul class="gejala-list">
                <?php while ($g = mysqli_fetch_assoc($qGejala)): ?>
                    <li>✔️ <?= htmlspecialchars($g['nama_gejala']) ?></li>
                <?php endwhile; ?>
            </ul>
        <?php else: ?>
            <em>Tidak ada gejala tersimpan</em>
        <?php endif; ?>
    </div>

    <div class="section">
        <h3>💡 Saran Penanganan</h3>
        <div class="saran">
            <?= htmlspecialchars($data['solusi'] ?? 'Saran belum tersedia') ?>
        </div>
    </div>

    <div class="actions">
        <a href="riwayat_konsultasi.php" class="btn-back">← Kembali</a>
        <button onclick="window.print()" class="btn-print">🖨 Cetak</button>
    </div>
</div>

</body>
</html>
