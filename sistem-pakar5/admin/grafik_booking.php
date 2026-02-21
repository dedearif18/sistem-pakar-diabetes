<?php
require_once "../config/cek_login.php";
include "../config/koneksi.php";

if ($_SESSION['level'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// ================== DATA GRAFIK ==================
$data_harian = mysqli_query($conn,"
    SELECT tanggal_booking, COUNT(*) total
    FROM booking_konsultasi
    GROUP BY tanggal_booking
    ORDER BY tanggal_booking ASC
");

$tanggal = [];
$total = [];

while($row = mysqli_fetch_assoc($data_harian)){
    $tanggal[] = $row['tanggal_booking'];
    $total[]   = $row['total'];
}

// STATUS
$diterima = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM booking_konsultasi WHERE status='diterima'"))[0];
$menunggu = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM booking_konsultasi WHERE status='menunggu'"))[0];
$ditolak  = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM booking_konsultasi WHERE status='ditolak'"))[0];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Grafik Booking</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f9;
}

nav {
    background: linear-gradient(90deg,#1e40af,#2563eb);
    color: white;
    padding: 20px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

nav a {
    color: white;
    text-decoration: none;
    font-weight: bold;
}

.container {
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 20px;
}

.card {
    background: white;
    padding: 24px;
    border-radius: 20px;
    box-shadow: 0 12px 30px rgba(0,0,0,.08);
    margin-bottom: 30px;
}

.card h2 {
    margin-top: 0;
    margin-bottom: 20px;
}

/* 🔥 PENTING: BIKIN GRAFIK NORMAL */
.chart-box {
    position: relative;
    height: 320px;
}

.chart-box.pie {
    height: 300px;
    max-width: 500px;
    margin: auto;
}
</style>
</head>

<body>

<nav>
    <h2>Grafik Booking</h2>
    <a href="dashboard_admin.php">← Kembali</a>
</nav>

<div class="container">

    <!-- GRAFIK HARIAN -->
    <div class="card">
        <h2>📈 Booking per Hari</h2>
        <div class="chart-box">
            <canvas id="chartHarian"></canvas>
        </div>
    </div>

    <!-- GRAFIK STATUS -->
    <div class="card">
        <h2>📊 Status Booking</h2>
        <div class="chart-box pie">
            <canvas id="chartStatus"></canvas>
        </div>
    </div>

</div>

<script>
new Chart(document.getElementById('chartHarian'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($tanggal) ?>,
        datasets: [{
            label: 'Jumlah Booking',
            data: <?= json_encode($total) ?>,
            backgroundColor: '#2563eb'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: { beginAtZero: true }
        }
    }
});

new Chart(document.getElementById('chartStatus'), {
    type: 'pie',
    data: {
        labels: ['Diterima', 'Menunggu', 'Ditolak'],
        datasets: [{
            data: [<?= $diterima ?>, <?= $menunggu ?>, <?= $ditolak ?>],
            backgroundColor: ['#22c55e','#facc15','#ef4444']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});
</script>

</body>
</html>
