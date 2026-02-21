<?php
session_start();
require_once "../config/koneksi.php";

/* VALIDASI */
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'dokter') {
    header("Location: ../auth/login.php");
    exit;
}

/* NOTIF */
$success = "";
if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}

/* PAGINATION */
$limit = 10;
$page  = isset($_GET['page']) ? max(1,(int)$_GET['page']) : 1;
$start = ($page-1)*$limit;

$total = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM gejala"))[0];
$pages = ceil($total/$limit);

/* GENERATE KODE */
function generateKodeGejala($conn){
    $q = mysqli_query($conn,"SELECT id_gejala FROM gejala ORDER BY CAST(SUBSTRING(id_gejala,2) AS UNSIGNED) DESC LIMIT 1");
    $r = mysqli_fetch_assoc($q);
    if(!$r) return "G01";
    $n = (int)substr($r['id_gejala'],1)+1;
    return "G".str_pad($n,2,"0",STR_PAD_LEFT);
}

/* TAMBAH */
if(isset($_POST['tambah'])){
    $nama = trim($_POST['nama_gejala']);
    if($nama){
        $kode = generateKodeGejala($conn);
        $stmt = mysqli_prepare($conn,"INSERT INTO gejala VALUES(?,?)");
        mysqli_stmt_bind_param($stmt,"ss",$kode,$nama);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $_SESSION['success']="✅ Gejala berhasil ditambahkan ($kode)";
    }
    header("Location: gejala.php");
    exit;
}

/* HAPUS */
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($conn,"DELETE FROM aturan WHERE id_gejala='$id'");
    mysqli_query($conn,"DELETE FROM gejala WHERE id_gejala='$id'");
    $_SESSION['success']="🗑️ Gejala berhasil dihapus";
    header("Location: gejala.php");
    exit;
}

/* DATA */
$gejala = mysqli_query($conn,"SELECT * FROM gejala ORDER BY id_gejala ASC LIMIT $start,$limit");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Gejala</title>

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

/* DROPDOWN WARAS */
.dropdown{position:relative}
.dropdown-btn{cursor:pointer;font-weight:bold}

.dropdown-menu{
    position:absolute;
    top:42px;
    right:0;
    background:#ffffff;
    border-radius:14px;
    box-shadow:0 15px 35px rgba(0,0,0,.18);
    min-width:230px;
    display:none;
    z-index:9999;
    padding:8px 0;
    border:1px solid #e5e7eb;
}
.dropdown-menu a{
    display:flex;
    gap:12px;
    padding:12px 18px;
    color:#1f2937;
    text-decoration:none;
    font-weight:600;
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
    max-width:900px;
    margin:30px auto;
    background:#fff;
    padding:30px;
    border-radius:16px;
    box-shadow:0 6px 16px rgba(0,0,0,.1);
}

.note{
    background:#eef6ff;
    padding:14px;
    border-left:5px solid #2563eb;
    border-radius:8px;
    margin-bottom:20px;
}

.success{
    background:#dcfce7;
    color:#166534;
    padding:12px;
    border-radius:8px;
    margin-bottom:20px;
    font-weight:bold;
}

form{display:flex;gap:10px;margin-bottom:25px}
input{
    flex:1;
    padding:12px;
    border-radius:8px;
    border:1px solid #ccc;
}
button{
    padding:12px 18px;
    border:none;
    border-radius:8px;
    background:#2563eb;
    color:#fff;
    font-weight:bold;
    cursor:pointer;
}

table{width:100%;border-collapse:collapse}
th,td{
    padding:12px;
    border-bottom:1px solid #e5e7eb;
}
th{background:#f1f5f9}

a.hapus{color:#dc2626;font-weight:bold;text-decoration:none}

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
        <a href="janji_konsultasi.php">Janji Konsultasi</a>
        <a href="detail_pasien.php">Data Pasien</a>
        <a href="edukasi_tambah.php">Edukasi</a>
        <a href="penyakit_gejala.php">Penyakit & Gejala</a>
        <a href="relasi_penyakit_gejala.php">Relasi</a>

        <div class="dropdown">
            <span class="dropdown-btn" onclick="toggleDropdown()">Menu ▾</span>
            <div class="dropdown-menu" id="dropdownMenu">
                <a href="edukasi_list.php">📋 List Edukasi</a>
                <a href="penyakit_tambah.php">➕ Tambah Penyakit</a>
                <hr>
                <a href="aturan.php">⚙️ Aturan</a>
            </div>
        </div>

        <a href="../auth/logout.php">Logout</a>
    </div>
</nav>

<div class="container">

<div class="note">
<b>Info:</b> Gejala akan langsung terintegrasi ke relasi aturan dan proses diagnosa.
</div>

<?php if($success): ?>
<div class="success"><?= $success ?></div>
<?php endif; ?>

<h2>➕ Tambah Gejala</h2>
<form method="post">
    <input type="text" name="nama_gejala" placeholder="Contoh: Sering merasa haus" required>
    <button type="submit" name="tambah">Simpan</button>
</form>

<h2>📋 Daftar Gejala</h2>
<table>
<tr>
    <th>Kode</th>
    <th>Nama Gejala</th>
    <th>Aksi</th>
</tr>

<?php while($g=mysqli_fetch_assoc($gejala)): ?>
<tr>
    <td><?= $g['id_gejala'] ?></td>
    <td><?= htmlspecialchars($g['nama_gejala']) ?></td>
    <td>
        <a class="hapus" href="?hapus=<?= $g['id_gejala'] ?>" onclick="return confirm('Hapus gejala ini?')">Hapus</a>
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
    const m=document.getElementById("dropdownMenu");
    m.style.display = m.style.display==="block" ? "none":"block";
}
document.addEventListener("click",e=>{
    const d=document.querySelector(".dropdown");
    if(!d.contains(e.target)){
        document.getElementById("dropdownMenu").style.display="none";
    }
});
</script>

</body>
</html>
