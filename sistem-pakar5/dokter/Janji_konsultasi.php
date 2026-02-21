<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once "../config/koneksi.php";

if ($_SESSION['level'] !== 'dokter') {
    die("Akses ditolak");
}

/* UPDATE STATUS */
if (isset($_GET['aksi'], $_GET['id'])) {
    $id = intval($_GET['id']);
    if ($_GET['aksi'] === 'terima') {
        mysqli_query($conn,"UPDATE booking_konsultasi SET status='diterima' WHERE id=$id");
    }
    if ($_GET['aksi'] === 'tolak') {
        mysqli_query($conn,"UPDATE booking_konsultasi SET status='ditolak' WHERE id=$id");
    }
    header("Location: janji_konsultasi.php");
    exit;
}

/* PAGINATION */
$limit = 5;
$page  = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$start = ($page - 1) * $limit;

$total = mysqli_fetch_row(mysqli_query($conn,"
    SELECT COUNT(*) FROM booking_konsultasi
"))[0];

$pages = ceil($total / $limit);

/* DATA */
$data = mysqli_query($conn,"
    SELECT b.*, u.nama_lengkap
    FROM booking_konsultasi b
    JOIN users u ON b.id_user = u.id
    ORDER BY b.tanggal_booking DESC
    LIMIT $start, $limit
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Janji Konsultasi</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#f4f6f9;
}

/* ===== NAVBAR ===== */
nav{
    background:#2563eb;
    padding:14px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    color:#fff;
    position:relative;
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
.dropdown{position:relative}
.dropdown-btn{
    cursor:pointer;
    font-weight:bold;
    user-select:none;
}

/* DROPDOWN BOX */
.dropdown-menu{
    position:absolute;
    top:42px;
    right:0;
    background:#ffffff;
    border-radius:14px;
    box-shadow:0 15px 35px rgba(0,0,0,.18);
    min-width:230px;
    display:none;
    z-index:999;
    padding:8px 0;
    border:1px solid #e5e7eb;
}

/* ITEM */
.dropdown-menu a{
    display:flex;
    align-items:center;
    gap:12px;
    padding:12px 18px;
    color:#1f2937;
    text-decoration:none;
    font-weight:600;
    font-size:14px;
}

/* HOVER */
.dropdown-menu a:hover{
    background:#eff6ff;
    color:#2563eb;
}

/* DIVIDER */
.dropdown-menu hr{
    border:none;
    border-top:1px solid #e5e7eb;
    margin:6px 0;
}

/* ===== CONTAINER ===== */
.container{
    max-width:1100px;
    margin:40px auto;
    padding:0 20px;
}

/* CARD */
.card{
    background:#fff;
    padding:30px;
    border-radius:22px;
    box-shadow:0 12px 30px rgba(0,0,0,.1);
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}
th,td{padding:14px}
th{
    background:#2563eb;
    color:#fff;
}
tr:nth-child(even){background:#f9fafb}

/* BADGE */
.badge{
    padding:6px 12px;
    border-radius:12px;
    font-weight:bold;
}
.menunggu{background:#fde68a;color:#92400e}
.diterima{background:#bbf7d0;color:#166534}
.ditolak{background:#fecaca;color:#7f1d1d}

/* BUTTON */
.btn{
    padding:6px 14px;
    border-radius:10px;
    text-decoration:none;
    font-weight:bold;
    font-size:14px;
}
.ok{background:#22c55e;color:#fff}
.no{background:#ef4444;color:#fff}

/* PAGINATION */
.pagination{
    text-align:center;
    margin-top:25px;
}
.pagination a{
    margin:0 4px;
    padding:6px 12px;
    background:#e5e7eb;
    border-radius:8px;
    text-decoration:none;
    color:#000;
    font-weight:bold;
}
.pagination .active{
    background:#2563eb;
    color:#fff;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav>
    <div>🩺 Sistem Pakar Diabetes</div>

    <div class="menu">
        <a href="dashboard_dokter.php">Dashboard</a>
        <a href="detail_pasien.php">Data Pasien</a>
        <a href="edukasi_tambah.php">Edukasi</a>
        <a href="penyakit_gejala.php">Penyakit & Gejala</a>
        <a href="relasi_penyakit_gejala.php">Relasi</a>

        <!-- DROPDOWN -->
        <div class="dropdown">
            <span class="dropdown-btn" onclick="toggleDropdown()">Menu ▾</span>
            <div class="dropdown-menu" id="dropdownMenu">
                <a href="edukasi_list.php">📋 List Edukasi</a>
                <a href="penyakit_tambah.php">➕ Tambah Penyakit</a>
                <a href="gejala.php">🧬 Kelola Gejala</a>
                <hr>
                <a href="aturan.php">⚙️ Aturan</a>
            </div>
        </div>

        <a href="../auth/logout.php">Logout</a>
    </div>
</nav>

<div class="container">
<div class="card">

<h2>📅 Janji Konsultasi Pasien</h2>

<table>
<tr>
    <th>Pasien</th>
    <th>Tanggal</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php while($d=mysqli_fetch_assoc($data)): ?>
<tr>
    <td><?= htmlspecialchars($d['nama_lengkap']) ?></td>
    <td><?= htmlspecialchars($d['tanggal_booking']) ?></td>
    <td><span class="badge <?= $d['status'] ?>"><?= ucfirst($d['status']) ?></span></td>
    <td>
        <?php if($d['status']=='menunggu'): ?>
            <a href="?aksi=terima&id=<?= $d['id'] ?>" class="btn ok">Terima</a>
            <a href="?aksi=tolak&id=<?= $d['id'] ?>" class="btn no">Tolak</a>
        <?php else: ?> -
        <?php endif; ?>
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
</div>

<!-- JS DROPDOWN -->
<script>
function toggleDropdown(){
    const menu = document.getElementById("dropdownMenu");
    menu.style.display = menu.style.display === "block" ? "none" : "block";
}
document.addEventListener("click", function(e){
    const dropdown = document.querySelector(".dropdown");
    const menu = document.getElementById("dropdownMenu");
    if (!dropdown.contains(e.target)) menu.style.display = "none";
});
</script>

</body>
</html>
