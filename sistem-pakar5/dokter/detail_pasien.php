<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once "../config/koneksi.php";

if ($_SESSION['level'] !== 'dokter') {
    die("Akses ditolak");
}

/* PAGINATION */
$limit = 5;
$page  = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$start = ($page - 1) * $limit;

$total = mysqli_fetch_row(mysqli_query($conn,"
    SELECT COUNT(DISTINCT u.id)
    FROM users u
    JOIN riwayat r ON u.id = r.id_user
"))[0];

$pages = ceil($total / $limit);

$pasien = mysqli_query($conn,"
    SELECT DISTINCT u.id, u.nama_lengkap
    FROM users u
    JOIN riwayat r ON u.id = r.id_user
    ORDER BY u.nama_lengkap
    LIMIT $start, $limit
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Pasien</title>

<style>
/* RESET PENTING */
*{
    box-sizing:border-box;
    backdrop-filter:none !important;
}
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#f4f6f9;
}

/* NAVBAR */
nav{
    background:#2563eb;
    padding:14px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    color:#fff;
    position:relative;
    z-index:1000;
}
nav .menu{
    display:flex;
    gap:18px;
    align-items:center;
}
nav .menu a{
    color:#fff;
    text-decoration:none;
    font-weight:bold;
}
nav .menu a:hover{opacity:.85}

/* ===== DROPDOWN WARAS FIX TOTAL ===== */
.dropdown{position:relative}
.dropdown-btn{
    cursor:pointer;
    font-weight:bold;
    user-select:none;
}

/* BOX */
.dropdown-menu{
    position:absolute;
    top:42px;
    right:0;
    background:#ffffff !important;
    opacity:1 !important;
    border-radius:14px;
    box-shadow:0 15px 35px rgba(0,0,0,.18);
    min-width:230px;
    display:none;
    z-index:99999;
    padding:8px 0;
    border:1px solid #e5e7eb;
    backdrop-filter:none !important;
}

/* ITEM */
.dropdown-menu a{
    display:flex;
    align-items:center;
    gap:12px;
    padding:12px 18px;
    color:#1f2937 !important;
    text-decoration:none;
    font-weight:600;
    font-size:14px;
    background:#ffffff;
}

/* HOVER */
.dropdown-menu a:hover{
    background:#eff6ff;
    color:#2563eb !important;
}

/* DIVIDER */
.dropdown-menu hr{
    border:none;
    border-top:1px solid #e5e7eb;
    margin:6px 0;
}

/* CONTENT */
.container{max-width:900px;margin:40px auto;padding:0 20px}
.card{
    background:#fff;
    padding:30px;
    border-radius:22px;
    box-shadow:0 12px 30px rgba(0,0,0,.1)
}

/* TABLE */
table{width:100%;border-collapse:collapse;margin-top:20px}
th,td{padding:14px}
th{background:#2563eb;color:#fff}
tr:nth-child(even){background:#f9fafb}

/* BUTTON */
.btn{
    padding:8px 14px;
    border-radius:10px;
    background:#2563eb;
    color:#fff;
    text-decoration:none;
    font-weight:bold
}

/* PAGINATION */
.pagination{text-align:center;margin-top:25px}
.pagination a{
    margin:0 4px;
    padding:6px 12px;
    background:#e5e7eb;
    border-radius:8px;
    text-decoration:none;
    color:#000;
    font-weight:bold;
}
.pagination .active{background:#2563eb;color:#fff}
</style>
</head>

<body>

<nav>
    <div>🩺 Sistem Pakar Diabetes</div>

    <div class="menu">
        <a href="dashboard_dokter.php">Dashboard</a>
        <a href="janji_konsultasi.php">Janji Pasien</a>
        <a href="edukasi_tambah.php">Edukasi</a>
        <a href="penyakit_gejala.php">Penyakit & Gejala</a>
        <a href="relasi_penyakit_gejala.php">Relasi</a>

        <!-- DROPDOWN FINAL -->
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
<h2>👤 Daftar Pasien</h2>

<table>
<tr>
    <th>Nama Pasien</th>
    <th>Aksi</th>
</tr>

<?php while($p=mysqli_fetch_assoc($pasien)): ?>
<tr>
    <td><?= htmlspecialchars($p['nama_lengkap']) ?></td>
    <td>
        <a href="riwayat_konsultasi.php?id=<?= $p['id'] ?>" class="btn">
            Lihat Riwayat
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
</div>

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
