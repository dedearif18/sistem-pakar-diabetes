<?php
session_start();
include "../config/koneksi.php"; // WAJIB: pakai $conn

if (!isset($_SESSION['hasil_penyakit'], $_SESSION['gejala_terpilih'], $_SESSION['id_penyakit'])) {
    echo "Tidak ada data diagnosa.";
    exit;
}

$penyakit     = $_SESSION['hasil_penyakit'];
$id_penyakit  = $_SESSION['id_penyakit'];
$gejala_ids   = $_SESSION['gejala_terpilih'];

/* =========================
   AMBIL SOLUSI PENYAKIT
   ========================= */
$qP = mysqli_query($conn, "
    SELECT solusi 
    FROM penyakit 
    WHERE id_penyakit = '$id_penyakit'
");
$p = mysqli_fetch_assoc($qP);
$solusi = $p['solusi'] ?? 'Tidak tersedia.';

/* =========================
   AMBIL NAMA GEJALA
   ========================= */
$gejala_nama = [];
foreach ($gejala_ids as $id) {
    $q = mysqli_query($conn, "SELECT nama_gejala FROM gejala WHERE id_gejala='$id'");
    if ($row = mysqli_fetch_assoc($q)) {
        $gejala_nama[] = $row['nama_gejala'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hasil Diagnosis</title>

<style>
body {
    background: #f4f6fb;
    font-family: "Segoe UI", sans-serif;
}

/* CARD */
.container {
    max-width: 960px;
    margin: 60px auto;
    background: #fff;
    padding: 55px 60px;
    border-radius: 22px;
    box-shadow: 0 18px 45px rgba(0,0,0,.12);
} 

/* ALERT */
.alert-success {
    background: #dcfce7;
    border-left: 8px solid #22c55e;
    color: #166534;
    padding: 18px 24px;
    border-radius: 14px;
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 35px;
}

/* JUDUL */
h1 {
    text-align: center;
    font-size: 44px;
    font-weight: 800;
    color: #2563eb;
    margin-bottom: 45px;
}

/* SECTION */
.section-title {
    font-size: 23px;
    font-weight: 700;
    margin-bottom: 14px;
}

/* GEJALA */
ul {
    font-size: 20px;
    line-height: 1.9;
    margin-left: 25px;
}

/* HASIL */
.hasil {
    text-align: center;
    font-size: 32px;
    font-weight: 800;
    color: #16a34a;
    margin: 45px 0;
}

/* SARAN */
.saran {
    background: #fef3c7;
    padding: 28px 32px;
    border-left: 8px solid #f59e0b;
    border-radius: 16px;
    font-size: 20px;
    line-height: 1.8;
}

/* BUTTON */
.action-buttons {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 50px;
    flex-wrap: wrap;
}

.btn {
    padding: 16px 30px;
    font-size: 16px;
    font-weight: 700;
    border-radius: 14px;
    border: none;
    cursor: pointer;
    color: #fff;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.primary  { background: #2563eb; }
.success  { background: #22c55e; }
.warning  { background: #f59e0b; }
.dark     { background: #0f172a; }

/* PRINT */
@media print {
    .no-print { display: none !important; }
    body { background: #fff; }
    .container { box-shadow: none; padding: 0; }
}
</style>
</head>

<body>

<div class="container">

<?php if (isset($_GET['status']) && $_GET['status'] === 'tersimpan'): ?>
    <div class="alert-success">
        ✅ Hasil diagnosis berhasil disimpan ke riwayat konsultasi.
    </div>
<?php endif; ?>

<h1>Hasil Diagnosis</h1>

<div>
    <div class="section-title">Gejala yang Dipilih</div>
    <ul>
        <?php foreach ($gejala_nama as $g): ?>
            <li><?= htmlspecialchars($g) ?></li>
        <?php endforeach; ?>
    </ul>
</div>

<div class="hasil">
    <?= htmlspecialchars($penyakit) ?>
</div>

<div>
    <div class="section-title">Saran Penanganan</div>
    <div class="saran"><?= nl2br(htmlspecialchars($solusi)) ?></div>
</div>

<div class="action-buttons no-print">
    <a href="diagnosa.php" class="btn primary">🔄 Diagnosis Ulang</a>
    <a href="dashboard_user.php" class="btn success">🏠 Dashboard</a>

    <form action="simpan_hasil.php" method="POST">
        <button type="submit" class="btn warning">💾 Simpan Hasil</button>
    </form>

    <button onclick="window.print()" class="btn dark">🖨️ Cetak</button>
</div>

</div>

</body>
</html>
