<?php
session_start();
require_once "../config/koneksi.php";

/* ================== VALIDASI LOGIN DOKTER ================== */
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'dokter') {
    header("Location: ../auth/login.php");
    exit;
}

$notif = '';
$type  = '';

/* ================== PAGINATION ================== */
$limit = 5;
$page  = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$start = ($page - 1) * $limit;

$total = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM penyakit"))[0];
$pages = ceil($total / $limit);

/* ================== GENERATE KODE ================== */
function generateKodePenyakit($conn) {
    $q = mysqli_query($conn,"SELECT id_penyakit FROM penyakit ORDER BY id_penyakit DESC LIMIT 1");
    if ($row = mysqli_fetch_assoc($q)) {
        $num = (int) substr($row['id_penyakit'],1) + 1;
    } else {
        $num = 1;
    }
    return 'P'.str_pad($num,2,'0',STR_PAD_LEFT);
}

/* ================== SIMPAN ================== */
if (isset($_POST['simpan'])) {
    $nama = trim($_POST['nama_penyakit']);
    $solusi = trim($_POST['solusi']);

    if ($nama==='') {
        $notif="❌ Nama penyakit wajib diisi";
        $type="error";
    } else {
        $kode = generateKodePenyakit($conn);
        $stmt = mysqli_prepare($conn,"INSERT INTO penyakit VALUES(?,?,?)");
        mysqli_stmt_bind_param($stmt,"sss",$kode,$nama,$solusi);
        mysqli_stmt_execute($stmt);
        $notif="✅ Penyakit <b>$kode</b> berhasil ditambahkan";
        $type="success";
    }
}

/* ================== HAPUS ================== */
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($conn,$_GET['hapus']);
    mysqli_query($conn,"DELETE FROM aturan WHERE id_penyakit='$id'");
    mysqli_query($conn,"DELETE FROM penyakit WHERE id_penyakit='$id'");
    header("Location: penyakit_tambah.php");
    exit;
}

/* ================== DATA ================== */
$data = mysqli_query($conn,"
    SELECT * FROM penyakit
    ORDER BY id_penyakit ASC
    LIMIT $start,$limit
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Penyakit</title>

<style>
body{margin:0;font-family:'Segoe UI',sans-serif;background:#f4f6f9}

/* NAVBAR */
nav{
    background:#2563eb;
    padding:16px 32px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    color:#fff;
    position:relative;
}
nav .menu{
    display:flex;
    gap:20px;
    align-items:center;
}
nav a{
    color:#fff;
    text-decoration:none;
    font-weight:bold;
}
nav a:hover{opacity:.85}

/* DROPDOWN WARAS */
.dropdown{position:relative}
.dropdown-btn{cursor:pointer;font-weight:bold}

.dropdown-menu{
    position:absolute;
    top:42px;
    right:0;
    background:#ffffff !important;
    border-radius:14px;
    box-shadow:0 15px 35px rgba(0,0,0,.18);
    min-width:240px;
    display:none;
    z-index:9999;
    padding:8px 0;
    border:1px solid #e5e7eb;
}

.dropdown-menu a{
    display:flex;
    align-items:center;
    gap:14px;
    padding:14px 20px;
    color:#1f2937;
    font-weight:600;
    font-size:15px;
    text-decoration:none;
}

.dropdown-menu a:hover{
    background:#eff6ff;
    color:#2563eb;
}

.dropdown-menu hr{
    border:none;
    border-top:1px solid #e5e7eb;
    margin:6px 0;
}

/* CONTENT */
.container{
    max-width:950px;
    margin:40px auto;
    background:#fff;
    padding:30px;
    border-radius:18px;
    box-shadow:0 12px 30px rgba(0,0,0,.1)
}

h2{color:#2563eb;margin-top:0}

.alert{
    padding:14px;
    border-radius:10px;
    font-weight:bold;
    margin-bottom:20px;
}
.success{background:#e8f5e9;color:#14532d;border-left:6px solid #22c55e}
.error{background:#fee2e2;color:#7f1d1d;border-left:6px solid #ef4444}

form{display:flex;flex-direction:column;gap:14px;margin-bottom:40px}
input,textarea{
    padding:14px;
    border-radius:10px;
    border:1px solid #d1d5db;
    font-size:15px;
}

button{
    padding:14px;
    background:#2563eb;
    color:#fff;
    border:none;
    border-radius:12px;
    font-weight:bold;
    cursor:pointer;
}

table{width:100%;border-collapse:collapse}
th,td{padding:14px;border-bottom:1px solid #e5e7eb}
th{background:#f1f5f9}

a.hapus{color:#dc2626;font-weight:bold}

.pagination{text-align:center;margin-top:25px}
.pagination a{
    padding:8px 14px;
    margin:0 4px;
    background:#e5e7eb;
    border-radius:8px;
    text-decoration:none;
    font-weight:bold;
    color:#000;
}
.pagination .active{background:#2563eb;color:#fff}
</style>
</head>

<body>

<nav>
    <div>🩺 Sistem Pakar Diabetes</div>
    <div class="menu">
        <a href="dashboard_dokter.php">Dashboard</a>
        <a href="janji_konsultasi.php">Janji</a>
        <a href="detail_pasien.php">Pasien</a>
        <a href="edukasi_tambah.php">Edukasi</a>
        <a href="penyakit_gejala.php">Penyakit & Gejala</a>
        <a href="relasi_penyakit_gejala.php">Relasi</a>

        <div class="dropdown">
            <span class="dropdown-btn" onclick="toggleDropdown()">Menu ▾</span>
            <div class="dropdown-menu" id="menuDrop">
                <a href="edukasi_list.php">📋 List Edukasi</a>
                <a href="gejala.php">🧬 Kelola Gejala</a>
                <hr>
                <a href="aturan.php">⚙️ Aturan</a>
            </div>
        </div>

        <a href="../auth/logout.php">Logout</a>
    </div>
</nav>

<div class="container">

<h2>➕ Tambah Penyakit Baru</h2>

<?php if($notif): ?>
<div class="alert <?= $type ?>"><?= $notif ?></div>
<?php endif; ?>

<form method="post">
    <input type="text" name="nama_penyakit" placeholder="Nama penyakit" required>
    <textarea name="solusi" placeholder="Solusi / penanganan (opsional)"></textarea>
    <button name="simpan">Simpan Penyakit</button>
</form>

<h2>📋 Daftar Penyakit</h2>

<table>
<tr>
    <th>Kode</th>
    <th>Nama</th>
    <th>Solusi</th>
    <th>Aksi</th>
</tr>

<?php while($p=mysqli_fetch_assoc($data)): ?>
<tr>
    <td><?= $p['id_penyakit'] ?></td>
    <td><?= htmlspecialchars($p['nama_penyakit']) ?></td>
    <td><?= htmlspecialchars($p['solusi'] ?: '-') ?></td>
    <td>
        <a class="hapus" href="?hapus=<?= $p['id_penyakit'] ?>" onclick="return confirm('Hapus?')">Hapus</a>
    </td>
</tr>
<?php endwhile; ?>
</table>

<div class="pagination">
<?php for($i=1;$i<=$pages;$i++): ?>
<a class="<?= $i==$page?'active':'' ?>" href="?page=<?= $i ?>"><?= $i ?></a>
<?php endfor; ?>
</div>

</div>

<script>
function toggleDropdown(){
    const m=document.getElementById("menuDrop");
    m.style.display=m.style.display==="block"?"none":"block";
}
document.addEventListener("click",e=>{
    const d=document.querySelector(".dropdown");
    const m=document.getElementById("menuDrop");
    if(!d.contains(e.target)) m.style.display="none";
});
</script>

</body>
</html>
