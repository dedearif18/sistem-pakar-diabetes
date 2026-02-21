<?php
session_start();
require_once "../config/koneksi.php";

if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'dokter') {
    header("Location: ../auth/login.php");
    exit;
}

$notif = '';

if (isset($_POST['simpan'])) {
    $penyakit = $_POST['penyakit'];
    $gejala   = $_POST['gejala'] ?? [];

    if ($penyakit && count($gejala) > 0) {
        mysqli_query($conn, "DELETE FROM aturan WHERE id_penyakit='$penyakit'");
        foreach ($gejala as $g) {
            mysqli_query($conn,"INSERT INTO aturan (id_penyakit,id_gejala) VALUES ('$penyakit','$g')");
        }
        $notif = "✅ Relasi berhasil disimpan";
    }
}

$penyakit = mysqli_query($conn,"SELECT * FROM penyakit ORDER BY nama_penyakit");
$gejala   = mysqli_query($conn,"SELECT * FROM gejala ORDER BY nama_gejala");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Aturan</title>

<style>
body{margin:0;font-family:'Segoe UI',sans-serif;background:#f4f6f9}

/* NAVBAR WARAS */
nav{
    background:#2563eb;
    padding:14px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    color:#fff;
    position:relative;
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

/* DROPDOWN (COPY DARI YANG BISA) */
.dropdown{position:relative}
.dropdown-btn{
    cursor:pointer;
    font-weight:bold;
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
    z-index:9999;
    padding:8px 0;
    border:1px solid #e5e7eb;
}

/* ITEM */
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

/* HOVER */
.dropdown-menu a:hover{
    background:#eff6ff;
    color:#2563eb;
}

/* CONTAINER */
.container{
    max-width:900px;
    margin:40px auto;
    background:#fff;
    padding:30px;
    border-radius:16px;
}

/* FORM */
.grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:10px;
}
button{
    margin-top:20px;
    padding:12px;
    background:#2563eb;
    color:#fff;
    border:none;
    border-radius:10px;
    font-weight:bold;
}
.alert{
    background:#dcfce7;
    padding:14px;
    border-left:5px solid #22c55e;
    margin-bottom:20px;
}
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
            <div class="dropdown-menu" id="dropdownMenu">
                <a href="gejala.php">🧬 Kelola Gejala</a>
                <a href="penyakit_tambah.php">➕ Tambah Penyakit</a>
                <a href="edukasi_list.php">📋 List Edukasi</a>
            </div>
        </div>

        <a href="../auth/logout.php">Logout</a>
    </div>
</nav>

<div class="container">

<h2>🔗 Aturan Penyakit & Gejala</h2>

<?php if($notif): ?>
<div class="alert"><?= $notif ?></div>
<?php endif; ?>

<form method="post">

<label>Pilih Penyakit</label>
<select name="penyakit" required style="width:100%;padding:12px;border-radius:8px">
<?php while($p=mysqli_fetch_assoc($penyakit)): ?>
<option value="<?= $p['id_penyakit'] ?>">
<?= $p['id_penyakit'].' - '.$p['nama_penyakit'] ?>
</option>
<?php endwhile; ?>
</select>

<br><br>

<label>Pilih Gejala</label>
<div class="grid">
<?php while($g=mysqli_fetch_assoc($gejala)): ?>
<label>
<input type="checkbox" name="gejala[]" value="<?= $g['id_gejala'] ?>">
<?= $g['id_gejala'].' - '.$g['nama_gejala'] ?>
</label>
<?php endwhile; ?>
</div>

<button type="submit" name="simpan">Simpan Relasi</button>
</form>

</div>

<script>
function toggleDropdown(){
    const menu=document.getElementById("dropdownMenu");
    menu.style.display = menu.style.display==="block" ? "none":"block";
}
document.addEventListener("click",function(e){
    const d=document.querySelector(".dropdown");
    const m=document.getElementById("dropdownMenu");
    if(!d.contains(e.target)) m.style.display="none";
});
</script>

</body>
</html>
