<?php  
session_start();
require_once "../config/koneksi.php";

/* ================== VALIDASI LOGIN DOKTER ================== */
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'dokter') {
    header("Location: ../auth/login.php");
    exit; 
}

/* ================== PAGINATION ================== */
$limit = 5;
$page  = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$start = ($page - 1) * $limit;

/* ================== HITUNG TOTAL ================== */
$total_penyakit = mysqli_fetch_row(
    mysqli_query($conn, "SELECT COUNT(*) FROM penyakit")
)[0];

$total_gejala = mysqli_fetch_row(
    mysqli_query($conn, "SELECT COUNT(*) FROM gejala")
)[0];

$pages_penyakit = ceil($total_penyakit / $limit);
$pages_gejala   = ceil($total_gejala / $limit);

/* ================== AMBIL DATA ================== */
$penyakit = mysqli_query($conn,"
    SELECT id_penyakit, nama_penyakit, solusi
    FROM penyakit
    ORDER BY id_penyakit ASC
    LIMIT $start, $limit
");

$gejala = mysqli_query($conn,"
    SELECT id_gejala, nama_gejala
    FROM gejala
    ORDER BY id_gejala ASC
    LIMIT $start, $limit
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Manajemen Penyakit & Gejala</title>

<style>
body{
    font-family:'Segoe UI',sans-serif;
    background:#f4f6f9;
    margin:0;
}

/* ===== NAVBAR ===== */
nav{
    background:#1976d2;
    padding:14px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    color:#fff;
}
nav .menu{
    display:flex;
    gap:18px;
    align-items:center;
}
nav a{
    color:#fff;
    text-decoration:none;
    font-weight:bold;
}
nav a:hover{opacity:.85}

/* ===== DROPDOWN ===== */
.dropdown{
    position:relative;
}
.dropdown-btn{
    cursor:pointer;
    user-select:none;
}
.dropdown-menu{
    position:absolute;
    top:38px;
    right:0;
    background:#fff;
    border-radius:10px;
    box-shadow:0 10px 25px rgba(0,0,0,.15);
    min-width:200px;
    display:none;
    z-index:999;
}
.dropdown-menu a{
    display:block;
    padding:12px 16px;
    color:#1f2937;
    text-decoration:none;
    font-weight:600;
}
.dropdown-menu a:hover{
    background:#f1f5f9;
}

/* ===== CONTENT ===== */
.container{
    max-width:1100px;
    margin:30px auto;
    background:#fff;
    padding:30px;
    border-radius:14px;
    box-shadow:0 6px 16px rgba(0,0,0,.1);
}

h2{
    color:#1976d2;
    border-bottom:1px solid #ddd;
    padding-bottom:6px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.btn{
    padding:8px 14px;
    background:#2563eb;
    color:#fff;
    border-radius:8px;
    text-decoration:none;
    font-weight:bold;
    font-size:14px;
}
.btn.gray{background:#64748b}

table{
    width:100%;
    border-collapse:collapse;
    margin-bottom:25px;
}
th,td{
    padding:12px;
    border-bottom:1px solid #e5e7eb;
    text-align:left;
}
th{background:#f1f5f9}

.pagination{
    text-align:center;
    margin-bottom:40px;
}
.pagination a{
    margin:0 4px;
    padding:6px 12px;
    background:#e5e7eb;
    border-radius:6px;
    text-decoration:none;
    color:#000;
}
.pagination .active{
    background:#2563eb;
    color:#fff;
}

.note{
    background:#eef6ff;
    padding:14px;
    border-left:5px solid #1976d2;
    border-radius:8px;
    margin-bottom:30px;
}
</style>
</head>

<body>

<!-- ===== NAVBAR ===== -->
<nav>
    <div>🩺 Sistem Pakar Diabetes</div>

    <div class="menu">
        <a href="dashboard_dokter.php">Dashboard</a>
        <a href="janji_konsultasi.php">Janji Pasien</a>
        <a href="detail_pasien.php">Data Pasien</a>

        <!-- TOMBOL EDUKASI (BUKAN DROPDOWN) -->
        <a href="edukasi_tambah.php">Edukasi</a>

        <!-- DROPDOWN MENU TAMBAHAN -->
        <div class="dropdown">
            <span class="dropdown-btn" onclick="toggleDropdown()">Menu ▾</span>
            <div class="dropdown-menu" id="dropdownMenu">
                <a href="edukasi_list.php">📋 List Edukasi</a>
                <a href="aturan.php">⚙️ Aturan</a>
            </div>
        </div>

        <a href="relasi_penyakit_gejala.php">Relasi</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</nav>

<div class="container">

<div class="note">
<b>Info:</b> Halaman ini hanya menampilkan <b>data penyakit</b> dan <b>data gejala</b>.  
Gunakan tombol di setiap section untuk melakukan pengelolaan data.
</div>

<!-- ================= DATA PENYAKIT ================= -->
<h2>
    📋 Data Penyakit
    <a href="penyakit_tambah.php" class="btn gray">⚙️ Kelola Penyakit</a>
</h2>

<table>
<tr>
    <th>Kode</th>
    <th>Nama Penyakit</th>
    <th>Solusi</th>
</tr>
<?php while($p = mysqli_fetch_assoc($penyakit)): ?>
<tr>
    <td>P<?= str_pad($p['id_penyakit'],2,'0',STR_PAD_LEFT) ?></td>
    <td><?= htmlspecialchars($p['nama_penyakit']) ?></td>
    <td><?= htmlspecialchars($p['solusi'] ?? '-') ?></td>
</tr>
<?php endwhile; ?>
</table>

<div class="pagination">
<?php for($i=1;$i<=$pages_penyakit;$i++): ?>
<a class="<?= $i==$page?'active':'' ?>" href="?page=<?= $i ?>"><?= $i ?></a>
<?php endfor; ?>
</div>

<!-- ================= DATA GEJALA ================= -->
<h2>
    📋 Data Gejala
    <a href="gejala.php" class="btn gray">⚙️ Kelola Gejala</a>
</h2>

<table>
<tr>
    <th>Kode</th>
    <th>Nama Gejala</th>
</tr>
<?php while($g = mysqli_fetch_assoc($gejala)): ?>
<tr>
    <td>G<?= str_pad($g['id_gejala'],2,'0',STR_PAD_LEFT) ?></td>
    <td><?= htmlspecialchars($g['nama_gejala']) ?></td>
</tr>
<?php endwhile; ?>
</table>

<div class="pagination">
<?php for($i=1;$i<=$pages_gejala;$i++): ?>
<a class="<?= $i==$page?'active':'' ?>" href="?page=<?= $i ?>"><?= $i ?></a>
<?php endfor; ?>
</div>

</div>

<!-- ===== JS DROPDOWN ===== -->
<script>
function toggleDropdown(){
    const menu = document.getElementById("dropdownMenu");
    menu.style.display = menu.style.display === "block" ? "none" : "block";
}

document.addEventListener("click", function(e){
    const dropdown = document.querySelector(".dropdown");
    const menu = document.getElementById("dropdownMenu");
    if (!dropdown.contains(e.target)) {
        menu.style.display = "none";
    }
});
</script>

</body>
</html>
