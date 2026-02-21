<?php
session_start();
if (!isset($_SESSION['hasil_diagnosa'])) {
    echo "Tidak ada data diagnosa.";
    exit();
}

include 'config/koneksi.php';

$gejala_ids = $_SESSION['hasil_diagnosa'];
$penyakit = $_SESSION['hasil_penyakit'] ?? 'Tidak diketahui';

// Ambil nama gejala
$gejala_nama = [];
foreach ($gejala_ids as $id) {
    $result = mysqli_query($koneksi, "SELECT nama_gejala FROM gejala WHERE id_gejala = '$id'");
    if ($row = mysqli_fetch_assoc($result)) {
        $gejala_nama[] = $row['nama_gejala'];
    }
}

// Ambil deskripsi dan saran
$query = mysqli_query($koneksi, "SELECT deskripsi, saran_penanganan FROM penyakit WHERE nama_penyakit = '$penyakit'");
$data = mysqli_fetch_assoc($query);
$deskripsi = $data['deskripsi'] ?? 'Tidak tersedia.';
$saran = $data['saran_penanganan'] ?? 'Tidak tersedia.';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Hasil Diagnosis</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f6f9;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 800px;
      margin: 60px auto;
      background-color: #fff;
      padding: 40px 50px;
      border-radius: 15px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    }
    h2 {
      color: #1976d2;
      text-align: center;
      margin-bottom: 25px;
    }
    .section-title {
      margin-top: 30px;
      font-weight: bold;
      color: #333;
    }
    ul {
      margin: 10px 0 20px 20px;
      padding: 0;
      line-height: 1.6;
    }
    .penyakit {
      color: green;
      font-weight: bold;
      font-size: 20px;
      text-align: center;
      margin-top: 25px;
    }
    .deskripsi, .saran {
      margin-top: 15px;
      line-height: 1.7;
    }
    .btn {
      display: flex;
      justify-content: center;
      margin-top: 35px;
    }
    .btn a {
      text-decoration: none;
      background-color: #1976d2;
      color: #fff;
      padding: 12px 28px;
      border-radius: 8px;
      font-size: 16px;
      transition: 0.3s ease;
    }
    .btn a:hover {
      background-color: #135ba1;
    }
  </style>
  <style>
/* ================= PRINT MODE ================= */
@media print {

    /* SEMBUNYIKAN SEMUA YANG TIDAK PERLU */
    .no-print,
    nav,
    footer {
        display: none !important;
    }

    /* PAKSA WARNA TETAP MUNCUL */
    * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        box-shadow: none !important;
    }

    body {
        background: #fff !important;
        margin: 0;
        padding: 0;
    }

    /* RAPKAN AREA HASIL */
    .container {
        box-shadow: none !important;
        border-radius: 0 !important;
        padding: 0 !important;
    }
}
</style>

</head>
<body>

<div class="container">
  <h2>Hasil Diagnosis</h2>

  <div class="section-title">Gejala yang Anda alami:</div>
  <ul>
    <?php foreach ($gejala_nama as $g): ?>
      <li><?= htmlspecialchars($g) ?></li>
    <?php endforeach; ?>
  </ul>

  <div class="penyakit">
    Kemungkinan Penyakit: <?= htmlspecialchars($penyakit) ?>
  </div>

  <div class="section-title">Deskripsi:</div>
  <div class="deskripsi"><?= nl2br(htmlspecialchars($deskripsi)) ?></div>

  <div class="section-title">Saran Penanganan:</div>
  <div class="saran"><?= nl2br(htmlspecialchars($saran)) ?></div>

  <div class="btn">
    <a href="dashboard_user.php">Kembali ke Dashboard</a>
  </div>
</div>

</body>
</html>
