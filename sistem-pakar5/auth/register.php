<?php
session_start();
include "../config/koneksi.php";

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $confirm  = mysqli_real_escape_string($conn, $_POST['confirm']);

    if ($password !== $confirm) {
        $error = "Konfirmasi password tidak cocok";
    } else {

        // cek username sudah ada atau belum
        $cek = mysqli_query($conn, "
            SELECT id FROM users WHERE username = '$username'
        ");

        if (mysqli_num_rows($cek) > 0) {
            $error = "Username sudah digunakan";
        } else {

            // simpan user baru (level = user)
            mysqli_query($conn, "
                INSERT INTO users (username, password, nama_lengkap, level)
                VALUES ('$username', '$password', '$nama', 'user')
            ");

            $id_user = mysqli_insert_id($conn);

            // auto login
            $_SESSION['id_user']      = $id_user;
            $_SESSION['username']     = $username;
            $_SESSION['nama_lengkap'] = $nama;
            $_SESSION['level']        = 'user';

            header("Location: ../user/dashboard_user.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Pasien Baru</title>

<style>
body {
  margin: 0;
  font-family: 'Segoe UI', sans-serif;
  background: #f4f6f9;
}

header {
  background: #22c55e;
  color: #fff;
  padding: 22px;
  text-align: center;
  font-size: 26px;
  font-weight: bold;
}

.box {
  width: 460px;
  margin: 70px auto;
  background: #fff;
  padding: 40px;
  border-radius: 18px;
  box-shadow: 0 12px 30px rgba(0,0,0,.1);
}

.box h2 {
  text-align: center;
  margin-bottom: 28px;
}

input {
  width: 100%;
  padding: 14px;
  font-size: 16px;
  margin-bottom: 18px;
  border-radius: 10px;
  border: 1px solid #d1d5db;
}

button {
  width: 100%;
  padding: 14px;
  background: #22c55e;
  color: #fff;
  border: none;
  border-radius: 12px;
  font-size: 18px;
  cursor: pointer;
}

button:hover {
  opacity: .9;
}

.back {
  display: block;
  text-align: center;
  margin-top: 18px;
  color: #2563eb;
  text-decoration: none;
  font-size: 16px;
}

.error {
  background: #fee2e2;
  color: #991b1b;
  padding: 12px;
  border-radius: 10px;
  margin-bottom: 18px;
  text-align: center;
}
</style>
</head>

<body>

<header>DAFTAR PASIEN BARU</header>

<div class="box">
  <h2>Buat Akun Pasien</h2>

  <?php if ($error): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="post">
    <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required>
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="password" name="confirm" placeholder="Ulangi Password" required>

    <button type="submit">Daftar</button>
  </form>

  <a href="login.php" class="back">← Kembali ke Login</a>
</div>

</body>
</html>
