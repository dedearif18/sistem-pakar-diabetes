<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once "../config/koneksi.php";

if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'dokter') {
    header("Location: ../auth/login.php");
    exit;
}

$id_dokter = $_SESSION['id_user'];
$notif = "";
$notif_type = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul     = mysqli_real_escape_string($conn, trim($_POST['judul']));
    $kategori  = mysqli_real_escape_string($conn, trim($_POST['kategori']));
    $ringkasan = mysqli_real_escape_string($conn, trim($_POST['ringkasan']));
    $konten    = mysqli_real_escape_string($conn, trim($_POST['konten']));

    if ($judul && $kategori && $ringkasan && $konten) {
        mysqli_query($conn,"
            INSERT INTO edukasi (judul,kategori,ringkasan,konten,dibuat_oleh)
            VALUES ('$judul','$kategori','$ringkasan','$konten',$id_dokter)
        ");
        $notif = "✅ Edukasi berhasil ditambahkan";
        $notif_type = "success";
    } else {
        $notif = "❌ Semua field wajib diisi";
        $notif_type = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Edukasi Pasien</title>

<style>
*{box-sizing:border-box}
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#f4f6f9;
}

/* ===== NAVBAR (WAJIB RELATIVE) ===== */
nav{
    background:linear-gradient(90deg,#1e40af,#2563eb);
    padding:16px 32px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    color:#fff;
    position:relative;
    z-index:10;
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

/* ===== DROPDOWN (SALIN 100% DARI YANG BERHASIL) ===== */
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
    background:#ffffff;
    border-radius:14px;
    box-shadow:0 15px 35px rgba(0,0,0,.18);
    min-width:230px;
    display:none;
    z-index:9999;
    padding:8px 0;
    border:1px solid #e5e7eb;
}

/* ITEM */
.dropdown-menu a{
    display:flex;
    align-items:center;
    gap:12px;
    padding:12px 18px;
    color:#1f2937;          /* HITAM */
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

/* ===== CONTENT ===== */
.container{
    max-width:900px;
    margin:40px auto;
    padding:0 20px;
}

.top-action{margin-bottom:18px}
.top-action a{
    display:inline-block;
    padding:10px 18px;
    border-radius:12px;
    background:#2563eb;
    color:#fff;
    text-decoration:none;
    font-weight:bold;
}

.card{
    background:#fff;
    padding:36px;
    border-radius:24px;
    box-shadow:0 18px 40px rgba(0,0,0,.12);
}

label{display:block;margin-top:18px;font-weight:bold}
input,textarea,select{
    width:100%;
    padding:14px 16px;
    margin-top:8px;
    border-radius:14px;
    border:1px solid #d1d5db;
}
textarea.konten{min-height:220px}

button{
    margin-top:28px;
    padding:16px 28px;
    border:none;
    border-radius:16px;
    background:linear-gradient(90deg,#2563eb,#22c55e);
    color:#fff;
    font-size:16px;
    font-weight:bold;
}

.notif{
    padding:16px;
    border-radius:14px;
    margin-bottom:20px;
    font-weight:bold;
}
.success{background:#e8f5e9;color:#1b5e20}
.error{background:#fee2e2;color:#7f1d1d}
</style>
</head>

<body>

<!-- ===== NAVBAR ===== -->
<nav>
    <div>📚 Edukasi Pasien</div>

    <div class="menu">
        <a href="dashboard_dokter.php">Dashboard</a>
        <a href="janji_konsultasi.php">Janji</a>
        <a href="detail_pasien.php">Pasien</a>
        <a href="penyakit_gejala.php">Penyakit & Gejala</a>
        <a href="relasi_penyakit_gejala.php">Relasi</a>

        <!-- DROPDOWN WARAS -->
        <div class="dropdown">
            <span class="dropdown-btn" onclick="toggleDropdown()">Menu ▾</span>
            <div class="dropdown-menu" id="dropdownMenu">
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

<div class="top-action">
    <a href="edukasi_list.php">📋 Daftar Edukasi</a>
</div>

<div class="card">
<h2>📝 Form Edukasi</h2>

<?php if($notif): ?>
<div class="notif <?= $notif_type ?>"><?= $notif ?></div>
<?php endif; ?>

<form method="post">
    <label>Judul</label>
    <input name="judul" required>

    <label>Kategori</label>
    <select name="kategori" required>
        <option value="">-- Pilih --</option>
        <option>Diabetes</option>
        <option>Gaya Hidup</option>
    </select>

    <label>Ringkasan</label>
    <textarea name="ringkasan" required></textarea>

    <label>Isi</label>
    <textarea name="konten" class="konten" required></textarea>

    <button type="submit">💾 Simpan</button>
</form>
</div>
</div>

<!-- ===== JS ===== -->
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
