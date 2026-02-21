<?php
require_once "../config/cek_login.php";
include "../config/koneksi.php";

if ($_SESSION['level'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$q = mysqli_query($conn,"
    SELECT hasil_diagnosa, COUNT(*) total
    FROM riwayat
    GROUP BY hasil_diagnosa
");

$label=[]; $data=[];
while($r=mysqli_fetch_assoc($q)){
    $label[] = $r['hasil_diagnosa'];
    $data[]  = $r['total'];
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Statistik Penyakit</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body{font-family:Segoe UI;background:#f4f6f9}
.container{max-width:900px;margin:50px auto}
.card{background:#fff;padding:30px;border-radius:20px;box-shadow:0 10px 30px rgba(0,0,0,.1)}
.back{margin-bottom:20px;display:inline-block}
</style>
</head>
<body>

<div class="container">
<a class="back" href="dashboard_admin.php">← Dashboard</a>

<div class="card">
<h2>📊 Statistik Penyakit Pasien</h2>
<canvas id="chart" height="120"></canvas>
</div>
</div>

<script>
new Chart(document.getElementById('chart'),{
type:'bar',
data:{
labels:<?= json_encode($label) ?>,
datasets:[{
label:'Jumlah Kasus',
data:<?= json_encode($data) ?>,
backgroundColor:'#2563eb'
}]
},
options:{responsive:true}
});
</script>
</body>
</html>
