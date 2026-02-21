<?php
session_start();
require_once "../config/koneksi.php";

/* ================== VALIDASI LOGIN ================== */
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'dokter') {
    header("Location: ../auth/login.php");
    exit;
}

/* ================== VALIDASI PARAM ================== */
if (!isset($_GET['id_penyakit']) || !isset($_GET['id_gejala'])) {
    header("Location: relasi_penyakit_gejala.php");
    exit;
}

$id_penyakit = $_GET['id_penyakit'];
$id_gejala   = $_GET['id_gejala'];

$notif = '';
$type  = '';

/* ================== SIMPAN EDIT ================== */
if (isset($_POST['simpan'])) {
    $penyakit_baru = $_POST['id_penyakit'];
    $gejala_baru   = $_POST['id_gejala'];

    // hapus relasi lama
    mysqli_query($conn, "
        DELETE FROM aturan 
        WHERE id_penyakit='$id_penyakit' 
        AND id_gejala='$id_gejala'
    ");

    // insert relasi baru
    mysqli_query($conn, "
        INSERT INTO aturan (id_penyakit, id_gejala)
        VALUES ('$penyakit_baru', '$gejala_baru')
    ");

    header("Location: relasi_penyakit_gejala.php");
    exit;
}

/* ================== DATA DROPDOWN ================== */
$penyakit = mysqli_query($conn, "
    SELECT id_penyakit, nama_penyakit 
    FROM penyakit 
    ORDER BY nama_penyakit
");

$gejala = mysqli_query($conn, "
    SELECT id_gejala, nama_gejala 
    FROM gejala 
    ORDER BY nama_gejala
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Relasi Penyakit & Gejala</title>

<style>
body{
    font-family:'Segoe UI',sans-serif;
    background:#f4f6f9;
    margin:0;
}
nav{
    background:#1976d2;
    padding:15px 30px;
    display:flex;
    justify-content:space-between;
    color:#fff;
}
nav a{
    color:#fff;
    text-decoration:none;
    font-weight:bold;
}

.container{
    max-width:700px;
    margin:40px auto;
    background:#fff;
    padding:30px;
    border-radius:14px;
    box-shadow:0 6px 16px rgba(0,0,0,.1);
}

h2{
    color:#1976d2;
    margin-top:0;
}

form{
    display:flex;
    flex-direction:column;
    gap:15px;
}

select, button{
    padding:12px;
    border-radius:8px;
    border:1px solid #ccc;
}

button{
    background:#2563eb;
    color:#fff;
    border:none;
    font-weight:bold;
    cursor:pointer;
}
button:hover{opacity:.9}
</style>
</head>

<body>

<nav>
    <div>🩺 Sistem Pakar Diabetes</div>
    <a href="relasi_penyakit_gejala.php">← Kembali</a>
</nav>

<div class="container">

<h2>✏️ Edit Relasi Penyakit & Gejala</h2>

<form method="post">

<label>Penyakit</label>
<select name="id_penyakit" required>
<?php while($p = mysqli_fetch_assoc($penyakit)): ?>
<option value="<?= $p['id_penyakit'] ?>"
    <?= $p['id_penyakit']==$id_penyakit?'selected':'' ?>>
    P<?= str_pad($p['id_penyakit'],2,'0',STR_PAD_LEFT) ?> - 
    <?= htmlspecialchars($p['nama_penyakit']) ?>
</option>
<?php endwhile; ?>
</select>

<label>Gejala</label>
<select name="id_gejala" required>
<?php while($g = mysqli_fetch_assoc($gejala)): ?>
<option value="<?= $g['id_gejala'] ?>"
    <?= $g['id_gejala']==$id_gejala?'selected':'' ?>>
    G<?= str_pad($g['id_gejala'],2,'0',STR_PAD_LEFT) ?> - 
    <?= htmlspecialchars($g['nama_gejala']) ?>
</option>
<?php endwhile; ?>
</select>

<button type="submit" name="simpan">💾 Simpan Perubahan</button>

</form>

</div>
</body>
</html>
