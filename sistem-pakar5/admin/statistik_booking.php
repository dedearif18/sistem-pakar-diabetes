<?php
require_once "../config/cek_login.php";
include "../config/koneksi.php";

if ($_SESSION['level'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

/* =========================
   BOOKING HARIAN
========================= */
$qBookingHarian = mysqli_query($conn, "
    SELECT DATE(created_at) AS tanggal, COUNT(*) AS total
    FROM booking_konsultasi
    GROUP BY DATE(created_at)
    ORDER BY DATE(created_at)
");

/* =========================
   BOOKING PER DOKTER
========================= */
$qBookingDokter = mysqli_query($conn, "
    SELECT d.nama_dokter, COUNT(b.id) AS total
    FROM booking_konsultasi b
    JOIN jadwal_dokter jd ON b.id_jadwal = jd.id
    JOIN dokter d ON jd.id_dokter = d.id
    GROUP BY d.id
");

/* =========================
   STATISTIK PENYAKIT
========================= */
$qPenyakit = mysqli_query($conn, "
    SELECT hasil_diagnosa, COUNT(*) AS total
    FROM riwayat
    GROUP BY hasil_diagnosa
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Statistik</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

.navbar li{
    position:relative;
}

.navbar a{
    color:#fff;
    text-decoration:none;
    font-weight:600;
    font-size:16px;
}

.navbar a:hover{
    text-decoration:underline;
}

/* DROPDOWN (CLICK MODE) */
.dropdown-toggle{
    cursor:pointer;
}

.dropdown-menu{
    display:none;
    position:absolute;
    top:38px;
    right:0;
    background:#fff;
    min-width:220px;
    border-radius:12px;
    box-shadow:0 12px 30px rgba(0,0,0,.15);
    overflow:hidden;
    z-index:999;
}

.dropdown-menu a{
    display:block;
    padding:14px 18px;
    color:#1f2937;
    font-size:15px;
    text-decoration:none;
}

.dropdown-menu a:hover{
    background:#f1f5f9;
}

/* ================= CONTENT ================= */
.container{
    max-width:1100px;
    margin:40px auto;
    padding:0 20px;
}

.card{
    background:#fff;
    padding:30px;
    border-radius:18px;
    box-shadow:0 12px 30px rgba(0,0,0,.08);
    margin-bottom:40px;
}

.card h2{
    margin-bottom:20px;
    color:#2563eb;
}

/* CHART SIZE CONTROL */
.chart-wrapper{
    max-width:800px;
    margin:0 auto;
}
.chart-small{
    height:320px !important;
}
.chart-pie{
    max-width:420px;
    height:420px !important;
    margin:0 auto;
}
</style>
</head>

<body>

<!-- ================= NAVBAR ================= -->
<div class="navbar">
    <h1>📊 Laporan Statistik</h1>

    <ul>
        <li><a href="dashboard_admin.php">Dashboard</a></li>
        <li><a href="pasien_list.php">Total Pasien</a></li>
        <li><a href="booking_list.php">Total Booking</a></li>

        <li class="dropdown">
            <span class="dropdown-toggle">Manajemen Data ▾</span>
            <div class="dropdown-menu">
                <a href="jadwal_dokter_tambah.php">🗓️ Jadwal Dokter</a>
                <a href="dokter_list.php">🩺 Data Dokter</a>
                <a href="pasien_manage.php">👥 Data Pasien</a>
                <a href="manajemen_akun.php">🛠️ Manajemen Akun</a>
            </div>
        </li>

        <li><a href="../auth/logout.php">Logout</a></li>
    </ul>
</div>

<!-- ================= CONTENT ================= -->
<div class="container">

    <div class="card">
        <h2>📈 Grafik Booking Harian</h2>
        <div class="chart-wrapper">
            <canvas id="chartHarian" class="chart-small"></canvas>
        </div>
    </div>

    <div class="card">
        <h2>🩺 Booking per Dokter</h2>
        <div class="chart-wrapper">
            <canvas id="chartDokter" class="chart-small"></canvas>
        </div>
    </div>

    <div class="card">
        <h2>🦠 Statistik Penyakit</h2>
        <div class="chart-pie">
            <canvas id="chartPenyakit"></canvas>
        </div>
    </div>

</div>

<script>
/* ================= DROPDOWN CLICK LOGIC ================= */
const toggle = document.querySelector('.dropdown-toggle');
const menu   = document.querySelector('.dropdown-menu');

toggle.addEventListener('click', (e) => {
    e.stopPropagation();
    menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
});

document.addEventListener('click', () => {
    menu.style.display = 'none';
});

/* ================= BOOKING HARIAN ================= */
const labelHarian = [
<?php while($r=mysqli_fetch_assoc($qBookingHarian)){ echo "'".$r['tanggal']."',"; } ?>
];
const dataHarian = [
<?php mysqli_data_seek($qBookingHarian,0);
while($r=mysqli_fetch_assoc($qBookingHarian)){ echo $r['total'].","; } ?>
];

new Chart(chartHarian,{
    type:'line',
    data:{
        labels:labelHarian,
        datasets:[{
            label:'Total Booking',
            data:dataHarian,
            borderColor:'#2563eb',
            backgroundColor:'rgba(37,99,235,.2)',
            tension:.4,
            fill:true
        }]
    },
    options:{responsive:true,maintainAspectRatio:false}
});

/* ================= BOOKING DOKTER ================= */
const labelDokter = [
<?php while($r=mysqli_fetch_assoc($qBookingDokter)){ echo "'".$r['nama_dokter']."',"; } ?>
];
const dataDokter = [
<?php mysqli_data_seek($qBookingDokter,0);
while($r=mysqli_fetch_assoc($qBookingDokter)){ echo $r['total'].","; } ?>
];

new Chart(chartDokter,{
    type:'bar',
    data:{
        labels:labelDokter,
        datasets:[{
            label:'Total Booking',
            data:dataDokter,
            backgroundColor:'#22c55e'
        }]
    },
    options:{responsive:true,maintainAspectRatio:false}
});

/* ================= STATISTIK PENYAKIT ================= */
const labelPenyakit = [
<?php while($r=mysqli_fetch_assoc($qPenyakit)){ echo "'".$r['hasil_diagnosa']."',"; } ?>
];
const dataPenyakit = [
<?php mysqli_data_seek($qPenyakit,0);
while($r=mysqli_fetch_assoc($qPenyakit)){ echo $r['total'].","; } ?>
];

new Chart(chartPenyakit,{
    type:'pie',
    data:{
        labels:labelPenyakit,
        datasets:[{
            data:dataPenyakit,
            backgroundColor:[
                '#2563eb','#22c55e','#f97316','#ef4444','#a855f7','#14b8a6'
            ]
        }]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false,
        plugins:{ legend:{ position:'bottom' } }
    }
});
</script>

</body>
</html>
