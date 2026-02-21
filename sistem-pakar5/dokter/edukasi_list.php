<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once "../config/koneksi.php";

if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'dokter') {
    header("Location: ../auth/login.php");
    exit;
}

/* PAGINATION */
$limit = 5;
$page  = isset($_GET['page']) ? max(1,(int)$_GET['page']) : 1;
$start = ($page - 1) * $limit;

$total = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM edukasi"))[0];
$pages = ceil($total / $limit);

$data = mysqli_query($conn,"
    SELECT id, judul, kategori, ringkasan
    FROM edukasi
    ORDER BY created_at DESC
    LIMIT $start,$limit
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Edukasi Pasien</title>

<style>
body{margin:0;font-family:'Segoe UI',sans-serif;background:#f4f6f9}

/* NAVBAR */
nav{
    background:#2563eb;
    padding:14px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    color:#fff;
    position:relative; /* PENTING */
}
.menu{
    display:flex;
    align-items:center;
    gap:18px;
}
.menu a{
    color:#fff;
    text-decoration:none;
    font-weight:bold;
}

/* ===== DROPDOWN WARAS (COPY DARI DETAIL PASIEN) ===== */
.dropdown{position:relative}
.dropdown-btn{
    cursor:pointer;
    font-weight:bold;
    user-select:none;
}

.dropdown-menu{
    position:absolute;
    top:42px;
    right:0;
    background:#ffffff;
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
    gap:12px;
    padding:14px 18px;
    color:#1f2937;
    text-decoration:none;
    font-weight:600;
    font-size:15px;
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

/* CONTAINER */
.container{max-width:1100px;margin:40px auto;padding:0 20px}

/* CARD */
.card{
    background:#fff;
    padding:30px;
    border-radius:22px;
    box-shadow:0 12px 30px rgba(0,0,0,.1)
}

/* TABLE */
table{width:100%;border-collapse:collapse;margin-top:20px}
th,td{padding:14px;vertical-align:top}
th{background:#2563eb;color:#fff}
tr:nth-child(even){background:#f9fafb}

/* AKSI */
.aksi{display:flex;gap:10px}
.btn{
    padding:8px 16px;
    border-radius:10px;
    font-weight:bold;
    color:#fff;
    text-decoration:none;
}
.edit{background:#22c55e}
.hapus{background:#ef4444}

/* PAGINATION */
.pagination{text-align:center;margin-top:30px}
.pagination a{
    margin:0 4px;
    padding:8px 14px;
    background:#e5e7eb;
    border-radius:10px;
    text-decoration:none;
    font-weight:bold;
    color:#000;
}
.pagination .active{background:#2563eb;color:#fff}
</style>
</head>

<body>

<nav>
    <div>📚 Edukasi Pasien</div>
    <div class="menu">
        <a href="dashboard_dokter.php">Dashboard</a>
        <a href="janji_konsultasi.php">Janji</a>
        <a href="detail_pasien.php">Pasien</a>
        <a href="penyakit_gejala.php">Penyakit & Gejala</a>
        <a href="relasi_penyakit_gejala.php">Relasi</a>
        <a href="edukasi_tambah.php">Tambah Edukasi</a>

        <div class="dropdown">
            <span class="dropdown-btn" onclick="toggleDropdown()">Menu ▾</span>
            <div class="dropdown-menu" id="dropdownMenu">
                <a href="gejala.php">🧬 Kelola Gejala</a>
                <a href="penyakit_tambah.php">➕ Tambah Penyakit</a>
                <hr>
                <a href="aturan.php">⚙️ Aturan</a>
            </div>
        </div>

        <a href="../auth/logout.php">Logout</a>
    </div>
</nav>

<div class="container">
<div class="card">
<h2>📋 Daftar Edukasi Pasien</h2>

<table>
<tr>
    <th>Judul</th>
    <th>Kategori</th>
    <th>Ringkasan</th>
    <th>Aksi</th>
</tr>

<?php while($e=mysqli_fetch_assoc($data)): ?>
<tr>
    <td><?= htmlspecialchars($e['judul']) ?></td>
    <td><?= htmlspecialchars($e['kategori']) ?></td>
    <td><?= htmlspecialchars($e['ringkasan']) ?></td>
    <td>
        <div class="aksi">
            <a class="btn edit" href="edukasi_edit.php?id=<?= $e['id'] ?>">Edit</a>
            <a class="btn hapus" href="edukasi_hapus.php?id=<?= $e['id'] ?>"
               onclick="return confirm('Hapus edukasi ini?')">Hapus</a>
        </div>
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
    if (!dropdown.contains(e.target)) menu.style.display = "none";
});
</script>

</body>
</html>
