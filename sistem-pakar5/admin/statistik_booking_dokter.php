<?php
require_once "../config/cek_login.php";
include "../config/koneksi.php";

if ($_SESSION['level'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$q = mysqli_query($conn,"
    SELECT d.id, d.nama_dokter, COUNT(b.id) total
    FROM dokter d
    LEFT JOIN jadwal_dokter j ON d.id=j.id_dokter
    LEFT JOIN booking_konsultasi b ON j.id=b.id_jadwal
    GROUP BY d.id
");

$label = [];
$data  = [];
$idDokter = [];

while($r = mysqli_fetch_assoc($q)){
    $label[]    = $r['nama_dokter'];
    $data[]     = $r['total'];
    $idDokter[] = $r['id'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Booking per Dokter</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
    margin:0;
    font-family:Segoe UI,sans-serif;
    background:#f4f6f9;
}
.container{
    max-width:900px;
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
}
.chart-wrap{
    height:320px; /* 🔥 KUNCI UKURAN */
}
h2{
    margin-top:0;
}
</style>
</head>

<body>

<div class="container">
    <a href="dashboard_admin.php" class="back">← Dashboard</a>

    <div class="card">
        <h2>🩺 Booking per Dokter</h2>
        <p style="color:#666;margin-top:-10px">
            Klik grafik untuk melihat detail pasien
        </p>

        <div class="chart-wrap">
            <canvas id="chartDokter"></canvas>
        </div>
    </div>
</div>

<script>
const dokterId = <?= json_encode($idDokter) ?>;

new Chart(document.getElementById('chartDokter'),{
    type:'pie',
    data:{
        labels:<?= json_encode($label) ?>,
        datasets:[{
            data:<?= json_encode($data) ?>,
            backgroundColor:[
                '#2563eb','#22c55e','#f97316','#ef4444','#8b5cf6'
            ]
        }]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false, // 🔥 penting
        onClick:(evt, elements)=>{
            if(elements.length > 0){
                const index = elements[0].index;
                const id = dokterId[index];
                window.location.href = 
                    'detail_booking_dokter.php?id_dokter=' + id;
            }
        }
    }
});
</script>

</body>
</html>
