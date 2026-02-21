<?php
require_once "../config/cek_login.php";
include "../config/koneksi.php";

$data = mysqli_query($conn,"
    SELECT hasil_diagnosa, COUNT(*) total
    FROM riwayat
    GROUP BY hasil_diagnosa
    ORDER BY total DESC
");

$label=[]; 
$jumlah=[];
while($d=mysqli_fetch_assoc($data)){
    $label[]=$d['hasil_diagnosa'];
    $jumlah[]=$d['total'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Statistik Penyakit</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{margin:0;font-family:'Segoe UI',sans-serif;background:#f4f6f9}
.container{max-width:900px;margin:60px auto}
.card{
    background:#fff;
    padding:30px;
    border-radius:22px;
    box-shadow:0 14px 35px rgba(0,0,0,.1);
}
.back{
    display:inline-block;
    margin-bottom:20px;
    font-weight:bold;
    color:#2563eb;
    text-decoration:none;
}
canvas{
    max-height:400px;
}
</style>
</head>

<body>
<div class="container">

<a href="dashboard_admin.php" class="back">← Dashboard</a>

<div class="card">
<h2>📊 Statistik Penyakit Pasien</h2>
<canvas id="chart"></canvas>
</div>

</div>

<script>
new Chart(document.getElementById('chart'),{
    type:'bar',
    data:{
        labels:<?= json_encode($label) ?>,
        datasets:[{
            label:'Jumlah Kasus',
            data:<?= json_encode($jumlah) ?>,
            backgroundColor:'#2563eb'
        }]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false
    }
});
</script>

</body>
</html>
