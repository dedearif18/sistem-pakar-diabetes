<?php
require_once "../config/cek_login.php";
include "../config/koneksi.php";

$id_user = $_SESSION['id_user'];

$query = mysqli_query($conn, "
    SELECT username, nama_lengkap 
    FROM users 
    WHERE id = '$id_user'
");
$user = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pengaturan Akun</title>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f9;
}
.card {
    max-width: 500px;
    margin: 60px auto;
    background: #fff;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(0,0,0,.1);
}
h2 {
    margin-bottom: 20px;
}
label {
    display: block;
    margin-top: 15px;
}
input {
    width: 100%;
    padding: 10px;
    margin-top: 6px;
    border-radius: 8px;
    border: 1px solid #ccc;
}
button {
    margin-top: 25px;
    padding: 12px;
    width: 100%;
    border: none;
    background: #2563eb;
    color: #fff;
    font-size: 16px;
    border-radius: 10px;
    cursor: pointer;
}
a {
    display: block;
    margin-top: 20px;
    text-align: center;
}
</style>
</head>

<body>

<?php if (isset($_GET['status']) && $_GET['status'] === 'ok'): ?>
    <div style="
        max-width:500px;
        margin:30px auto;
        background:#e8f5e9;
        border-left:6px solid #2e7d32;
        padding:18px 22px;
        border-radius:12px;
        color:#1b5e20;
        font-size:16px;
        text-align:center;
    ">
        ✅ Perubahan akun berhasil disimpan
    </div>
<?php endif; ?>

<div class="card">
    <h2>⚙️ Pengaturan Akun</h2>

    <form method="post" action="pengaturan_akun_proses.php">
        <label>Nama Lengkap</label>
        <input type="text" name="nama_lengkap" 
               value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required>

        <label>Username</label>
        <input type="text" name="username" 
               value="<?= htmlspecialchars($user['username']) ?>" required>

        <label>Password Baru (opsional)</label>
        <input type="password" name="password">

        <button type="submit">💾 Simpan Perubahan</button>
    </form>

    <a href="dashboard_user.php">← Kembali ke Dashboard</a>
</div>

</body>
</html>
