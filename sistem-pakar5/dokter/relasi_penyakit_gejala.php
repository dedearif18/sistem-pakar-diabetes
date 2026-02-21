<?php
session_start();
require_once "../config/koneksi.php";

/* ================== VALIDASI LOGIN ================== */
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'dokter') {
    header("Location: ../auth/login.php");
    exit;
}

/* ================== HAPUS RELASI ================== */
if (isset($_GET['hapus'])) {
    $id_penyakit = $_GET['id_penyakit'];
    $id_gejala   = $_GET['id_gejala'];

    mysqli_query($conn, "
        DELETE FROM aturan 
        WHERE id_penyakit='$id_penyakit' 
          AND id_gejala='$id_gejala'
    ");

    header("Location: relasi_penyakit_gejala.php");
    exit;
}

/* ================== PAGINATION ================== */
$limit = 10;
$page  = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$start = ($page - 1) * $limit;

/* ================== TOTAL DATA ================== */
$total = mysqli_fetch_row(mysqli_query($conn, "
    SELECT COUNT(*) 
    FROM aturan a
    JOIN penyakit p ON a.id_penyakit = p.id_penyakit
    JOIN gejala g   ON a.id_gejala   = g.id_gejala
"))[0];

$pages = ceil($total / $limit);

/* ================== DATA RELASI ================== */
$relasi = mysqli_query($conn, "
    SELECT 
        p.id_penyakit,
        p.nama_penyakit,
        g.id_gejala,
        g.nama_gejala
    FROM aturan a
    JOIN penyakit p ON a.id_penyakit = p.id_penyakit
    JOIN gejala g   ON a.id_gejala   = g.id_gejala
    ORDER BY p.nama_penyakit, g.nama_gejala
    LIMIT $start, $limit
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Relasi Penyakit & Gejala</title>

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
nav .left{
    font-weight:bold;
}
nav .menu{
    display:flex;
    align-items:center;
    gap:18px;
}
nav a{
    color:#fff;
    text-decoration:none;
    font-weight:bold;
}

/* ===== DROPDOWN ===== */
.dropdown{
    position:relative;
}
.dropdown-btn{
    cursor:pointer;
}
.dropdown-menu{
    position:absolute;
    top:40px;
    right:0;
    background:#fff;
    min-width:220px;
    border-radius:10px;
    box-shadow:0 10px 25px rgba(0,0,0,.15);
    display:none;
    z-index:1000;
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
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-top:0;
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
.btn.red{background:#dc2626}

.note{
    background:#eef6ff;
    padding:14px;
    border-left:5px solid #1976d2;
    border-radius:8px;
    margin-bottom:25px;
}

table{
    width:100%;
    border-collapse:collapse;
}
th,td{
    padding:12px;
    border-bottom:1px solid #e5e7eb;
    text-align:left;
}
th{background:#f1f5f9}

.pagination{
    text-align:center;
    margin-top:25px;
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
</style>
</head>

<body>

<!-- ===== NAVBAR ===== -->
<nav>
    <div class="left">🩺 Sistem Pakar Diabetes</div>
    <div class="menu">
        <a href="dashboard_dokter.php">Dashboard</a>
        <a href="janji_konsultasi.php">Janji Pasien</a>
        <a href="detail_pasien.php">Data Pasien</a>
        <a href="edukasi_tambah.php">Edukasi</a>
        <a href="penyakit_gejala.php">Penyakit & Gejala</a>

        <!-- DROPDOWN -->
        <div class="dropdown">
            <span class="dropdown-btn">⚙️ Menu</span>
            <div class="dropdown-menu" id="dropdownMenu">
                <a href="edukasi_list.php">📋 List Edukasi</a>
                <a href="penyakit_tambah.php">⚙️ Kelola Penyakit</a>
                <a href="gejala.php">⚙️ Kelola Gejala</a>
            </div>
        </div>

        <a href="../auth/logout.php">Logout</a>
    </div>
</nav>

<div class="container">

<h2>
    🔗 Relasi Penyakit & Gejala
    <a href="aturan.php" class="btn">⚙️ Kelola Relasi</a>
</h2>

<div class="note">
Halaman ini menampilkan <b>SELURUH relasi</b> antara penyakit dan gejala  
yang digunakan dalam proses <b>diagnosa otomatis</b>.
</div>

<table>
<tr>
    <th>Kode Penyakit</th>
    <th>Nama Penyakit</th>
    <th>Kode Gejala</th>
    <th>Nama Gejala</th>
    <th>Aksi</th>
</tr>

<?php if(mysqli_num_rows($relasi)==0): ?>
<tr>
    <td colspan="5">Belum ada relasi penyakit & gejala</td>
</tr>
<?php endif; ?>

<?php while($r = mysqli_fetch_assoc($relasi)): ?>
<tr>
    <td>P<?= str_pad($r['id_penyakit'],2,'0',STR_PAD_LEFT) ?></td>
    <td><?= htmlspecialchars($r['nama_penyakit']) ?></td>
    <td>G<?= str_pad($r['id_gejala'],2,'0',STR_PAD_LEFT) ?></td>
    <td><?= htmlspecialchars($r['nama_gejala']) ?></td>
    <td>
        <a class="btn gray"
           href="aturan_edit.php?id_penyakit=<?= $r['id_penyakit'] ?>&id_gejala=<?= $r['id_gejala'] ?>">
           ✏️ Edit
        </a>
        <a class="btn red"
           href="?hapus=1&id_penyakit=<?= $r['id_penyakit'] ?>&id_gejala=<?= $r['id_gejala'] ?>"
           onclick="return confirm('Hapus relasi ini?')">
           🗑️ Hapus
        </a>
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

<!-- ===== DROPDOWN SCRIPT ===== -->
<script>
const btn = document.querySelector('.dropdown-btn');
const menu = document.getElementById('dropdownMenu');

btn.addEventListener('click', (e) => {
    e.stopPropagation();
    menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
});

document.addEventListener('click', () => {
    menu.style.display = 'none';
});
</script>

</body>
</html>
