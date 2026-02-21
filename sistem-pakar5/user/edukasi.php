<?php
session_start();
require_once "../config/koneksi.php";

/* ================= ROLE REDIRECT ================= */
$redirect = '../auth/login.php';
if (isset($_SESSION['level'])) {
    if ($_SESSION['level'] === 'admin') {
        $redirect = '../admin/dashboard_admin.php';
    } elseif ($_SESSION['level'] === 'dokter') {
        $redirect = '../dokter/dashboard_dokter.php';
    } elseif ($_SESSION['level'] === 'user') {
        $redirect = 'dashboard_user.php';
    }
}

/* ================= SEARCH & PAGINATION ================= */
$limit = 5;
$page  = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$start = ($page - 1) * $limit;

$q = $_GET['q'] ?? '';
$kategori = $_GET['kategori'] ?? '';

$where = "WHERE 1=1";
if ($q) {
    $safe = mysqli_real_escape_string($conn, $q);
    $where .= " AND (judul LIKE '%$safe%' OR ringkasan LIKE '%$safe%')";
}
if ($kategori) {
    $safe = mysqli_real_escape_string($conn, $kategori);
    $where .= " AND kategori='$safe'";
}

$total = mysqli_fetch_row(mysqli_query(
    $conn, "SELECT COUNT(*) FROM edukasi $where"
))[0];
$pages = ceil($total / $limit);

$edukasi = mysqli_query($conn, "
    SELECT * FROM edukasi
    $where
    ORDER BY created_at DESC
    LIMIT $start,$limit
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edukasi Diabetes</title>

<style>
body{font-family:'Segoe UI',sans-serif;background:#f4f6f9;margin:0}

/* NAVBAR */
nav{
    background:#1976d2;
    padding:15px 30px;
    display:grid;
    grid-template-columns:1fr auto 1fr;
    align-items:center;
}
nav .left{color:#fff;font-size:22px;font-weight:bold}
nav .center{
    display:flex;
    gap:8px;
    justify-content:center;
}
nav .right{text-align:right}
nav input, nav select{
    padding:7px 10px;
    border-radius:8px;
    border:none;
}
nav button{
    padding:7px 14px;
    border-radius:8px;
    border:none;
    background:#2563eb;
    color:#fff;
    font-weight:bold;
    cursor:pointer;
}
nav a{
    color:#fff;
    text-decoration:none;
    font-weight:bold;
}

/* CONTAINER */
.container{
    max-width:900px;
    margin:30px auto;
    background:#fff;
    padding:30px 40px;
    border-radius:14px;
    box-shadow:0 6px 16px rgba(0,0,0,.1);
}

/* STATIC CONTENT */
h2{color:#1976d2;border-bottom:1px solid #ddd;padding-bottom:6px}
ul{margin-top:10px}

/* BUTTONS */
.btn{
    padding:10px 18px;
    border-radius:10px;
    border:none;
    font-weight:bold;
    cursor:pointer;
}
.blue{background:#2563eb;color:#fff}
.gray{background:#64748b;color:#fff}
.green{background:#16a34a;color:#fff}
.center{text-align:center;margin:25px 0}

/* EDUKASI DOKTER */
.edukasi-box{display:none;margin-top:30px}
.edukasi-item{
    border:1px solid #e5e7eb;
    border-radius:14px;
    padding:20px;
    margin-bottom:20px;
}
.edukasi-item h3{margin:0;color:#1e40af}
.kategori{
    display:inline-block;
    background:#e0e7ff;
    color:#1e40af;
    padding:4px 10px;
    border-radius:999px;
    font-size:13px;
    margin:6px 0;
}
.konten{display:none;margin-top:14px;line-height:1.7}

/* ACTIONS */
.actions{
    display:flex;
    justify-content:space-between;
    margin-top:16px;
}

/* PAGINATION */
.pagination{text-align:center;margin-top:30px}
.pagination a{
    margin:0 4px;
    padding:6px 12px;
    background:#e5e7eb;
    border-radius:6px;
    text-decoration:none;
    color:#000;
}
.pagination .active{background:#2563eb;color:#fff}
</style>

<script>
function toggleDokter(){
    const box = document.getElementById('edukasiDokter');
    const btn = document.getElementById('btnDokter');
    const show = box.style.display !== 'block';
    box.style.display = show ? 'block' : 'none';
    btn.innerText = show ? '❌ Sembunyikan Edukasi Dokter' : '👨‍⚕️ Lihat Edukasi dari Dokter';
}

function toggleKonten(id, btn){
    const el = document.getElementById(id);
    const open = el.style.display !== 'block';
    el.style.display = open ? 'block' : 'none';
    btn.innerText = open ? '🔽 Lihat Lebih Sedikit' : '📖 Baca Selengkapnya';
}

function printClean(id){
    const source = document.getElementById(id).cloneNode(true);
    source.querySelectorAll('button').forEach(b=>b.remove());
    const win = window.open('', '', 'width=800,height=600');
    win.document.write('<html><head><title>Cetak</title></head><body>'+source.innerHTML+'</body></html>');
    win.document.close();
    win.print();
    win.close();
}
</script>
</head>

<body>

<nav>
    <div class="left">Sistem Pakar Diabetes</div>

    <!-- SEARCH + FILTER (TENGAH) -->
    <form class="center" method="get">
        <input type="text" name="q" placeholder="Cari edukasi..." value="<?= htmlspecialchars($q) ?>">
        <select name="kategori">
            <option value="">Semua Kategori</option>
            <option <?= $kategori=='Diabetes'?'selected':'' ?>>Diabetes</option>
            <option <?= $kategori=='Pola Makan'?'selected':'' ?>>Pola Makan</option>
            <option <?= $kategori=='Olahraga'?'selected':'' ?>>Olahraga</option>
        </select>
        <button>Cari</button>
    </form>

    <div class="right">
        <a href="<?= $redirect ?>">⬅ Dashboard</a>
    </div>
</nav>

<div class="container">

<!-- ===== EDUKASI STATIS ===== -->
<div id="edukasiStatis">
<h2>Deskripsi Penyakit Diabetes</h2>
<p>Diabetes Mellitus adalah penyakit kronis akibat gangguan insulin yang menyebabkan gula darah tinggi.</p>

<h2>Cara Mencegah Diabetes</h2>
<ul>
    <li>Mengatur pola makan seimbang</li>
    <li>Berolahraga secara rutin</li>
    <li>Menjaga berat badan ideal</li>
    <li>Menghindari stres berlebihan</li>
    <li>Rutin cek kadar gula darah</li>
</ul>

<h2>Makanan & Minuman yang Boleh Dikonsumsi</h2>
<ul>
    <li>Sayur dan buah segar</li>
    <li>Karbohidrat kompleks</li>
    <li>Air putih</li>
    <li>Protein rendah lemak</li>
</ul>

<h2>Makanan & Minuman yang Tidak Boleh Dikonsumsi</h2>
<ul>
    <li>Makanan tinggi gula</li>
    <li>Fast food & gorengan</li>
    <li>Minuman bersoda & alkohol</li>
</ul>
</div>

<div class="center">
    <button class="btn green" onclick="printClean('edukasiStatis')">🖨️ Cetak Edukasi Statis</button>
</div>

<hr>

<div class="center">
    <button id="btnDokter" class="btn gray" onclick="toggleDokter()">👨‍⚕️ Lihat Edukasi dari Dokter</button>
</div>

<!-- ===== EDUKASI DOKTER ===== -->
<div id="edukasiDokter" class="edukasi-box">

<?php while($e=mysqli_fetch_assoc($edukasi)): ?>
<div class="edukasi-item" id="edukasi<?= $e['id'] ?>">
    <h3><?= htmlspecialchars($e['judul']) ?></h3>
    <span class="kategori"><?= htmlspecialchars($e['kategori']) ?></span>
    <p><?= nl2br(htmlspecialchars($e['ringkasan'])) ?></p>

    <div class="konten" id="konten<?= $e['id'] ?>">
        <hr><?= nl2br(htmlspecialchars($e['konten'])) ?>
    </div>

    <div class="actions">
        <button class="btn blue" onclick="toggleKonten('konten<?= $e['id'] ?>', this)">
            📖 Baca Selengkapnya
        </button>
        <button class="btn green" onclick="printClean('edukasi<?= $e['id'] ?>')">
            🖨️ Cetak Edukasi Ini
        </button>
    </div>
</div>
<?php endwhile; ?>

<div class="pagination">
<?php for($i=1;$i<=$pages;$i++): ?>
<a href="?page=<?= $i ?>&q=<?= urlencode($q) ?>&kategori=<?= urlencode($kategori) ?>"
   class="<?= $i==$page?'active':'' ?>"><?= $i ?></a>
<?php endfor; ?>
</div>

</div>
</div>
</body>
</html>
