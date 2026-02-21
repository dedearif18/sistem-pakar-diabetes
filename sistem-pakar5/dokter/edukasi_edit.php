<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once "../config/koneksi.php";

/* ===============================
   VALIDASI LOGIN
================================ */
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'dokter') {
    header("Location: ../auth/login.php");
    exit;
}

/* ===============================
   AMBIL ID EDUKASI
================================ */
if (!isset($_GET['id'])) {
    header("Location: edukasi_list.php");
    exit;
}

$id = intval($_GET['id']);

/* ===============================
   AMBIL DATA EDUKASI
================================ */
$q = mysqli_query($conn, "SELECT * FROM edukasi WHERE id=$id");
$data = mysqli_fetch_assoc($q);

if (!$data) {
    header("Location: edukasi_list.php");
    exit;
}

$notif = "";
$type  = "";

/* ===============================
   UPDATE EDUKASI
================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $judul     = mysqli_real_escape_string($conn, trim($_POST['judul']));
    $kategori  = mysqli_real_escape_string($conn, trim($_POST['kategori']));
    $ringkasan = mysqli_real_escape_string($conn, trim($_POST['ringkasan']));
    $konten    = mysqli_real_escape_string($conn, trim($_POST['konten']));

    if ($judul && $kategori && $ringkasan && $konten) {

        mysqli_query($conn, "
            UPDATE edukasi SET
                judul='$judul',
                kategori='$kategori',
                ringkasan='$ringkasan',
                konten='$konten'
            WHERE id=$id
        ");

        $notif = "✅ Edukasi berhasil diperbarui";
        $type  = "success";

        // refresh data
        $q = mysqli_query($conn, "SELECT * FROM edukasi WHERE id=$id");
        $data = mysqli_fetch_assoc($q);

    } else {
        $notif = "❌ Semua field wajib diisi";
        $type  = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Edukasi Pasien</title>

<style>
*{box-sizing:border-box}
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#f4f6f9;
}

/* NAVBAR */
nav{
    background:#2563eb;
    padding:16px 32px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    color:#fff;
}
nav a{
    color:#fff;
    text-decoration:none;
    font-weight:bold;
}
nav a:hover{opacity:.85}

/* CONTAINER */
.container{
    max-width:900px;
    margin:40px auto;
    padding:0 20px;
}

/* CARD */
.card{
    background:#fff;
    padding:36px;
    border-radius:24px;
    box-shadow:0 18px 40px rgba(0,0,0,.12);
}

/* FORM */
h2{margin-top:0}
label{
    display:block;
    margin-top:18px;
    font-weight:bold;
}
input,textarea,select{
    width:100%;
    padding:14px 16px;
    margin-top:8px;
    border-radius:14px;
    border:1px solid #d1d5db;
    font-size:15px;
}
textarea{resize:vertical;min-height:140px}
textarea.konten{min-height:220px}
input:focus,textarea:focus,select:focus{
    outline:none;
    border-color:#2563eb;
}

/* BUTTON */
.actions{
    display:flex;
    gap:14px;
    margin-top:28px;
}
button,.btn-back{
    padding:14px 26px;
    border:none;
    border-radius:16px;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    justify-content:center;
}
button{
    background:linear-gradient(90deg,#2563eb,#22c55e);
    color:#fff;
}
button:hover{opacity:.9}
.btn-back{
    background:#e5e7eb;
    color:#1f2937;
}
.btn-back:hover{background:#d1d5db}

/* NOTIF */
.notif{
    padding:16px;
    border-radius:14px;
    margin-bottom:20px;
    font-weight:bold;
}
.success{
    background:#e8f5e9;
    color:#1b5e20;
    border-left:6px solid #22c55e;
}
.error{
    background:#fee2e2;
    color:#7f1d1d;
    border-left:6px solid #ef4444;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav>
    <div>📚 Edukasi Pasien</div>
    <a href="edukasi_list.php">← Kembali</a>
</nav>

<div class="container">

<div class="card">
    <h2>✏️ Edit Edukasi Pasien</h2>
    <p style="color:#64748b">
        Perbarui materi edukasi agar tetap relevan dan mudah dipahami pasien.
    </p>

    <?php if($notif): ?>
        <div class="notif <?= $type ?>"><?= $notif ?></div>
    <?php endif; ?>

    <form method="post">

        <label>Judul Edukasi</label>
        <input type="text" name="judul"
               value="<?= htmlspecialchars($data['judul']) ?>" required>

        <label>Kategori</label>
        <select name="kategori" required>
            <?php
            $kategori = [
                "Diabetes",
                "Gaya Hidup Sehat",
                "Pola Makan",
                "Olahraga",
                "Obat & Terapi",
                "Lainnya"
            ];
            foreach($kategori as $k):
            ?>
            <option <?= $data['kategori']==$k?'selected':'' ?>>
                <?= $k ?>
            </option>
            <?php endforeach; ?>
        </select>

        <label>Ringkasan Singkat</label>
        <textarea name="ringkasan" required><?= htmlspecialchars($data['ringkasan']) ?></textarea>

        <label>Isi Edukasi</label>
        <textarea name="konten" class="konten" required><?= htmlspecialchars($data['konten']) ?></textarea>

        <div class="actions">
            <button type="submit">💾 Simpan Perubahan</button>
            <a href="edukasi_list.php" class="btn-back">Batal</a>
        </div>

    </form>
</div>

</div>

</body>
</html>
