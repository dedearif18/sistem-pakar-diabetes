<?php
session_start();
include "../config/koneksi.php";

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; // JANGAN di-escape

    $q = mysqli_query($conn, "
        SELECT * FROM users 
        WHERE username = '$username'
        LIMIT 1
    ");

    if (mysqli_num_rows($q) === 1) {
        $user = mysqli_fetch_assoc($q);

        // ✅ SUPPORT PASSWORD HASH + PLAINTEXT (AMAN)
        if (
            password_verify($password, $user['password']) ||
            $password === $user['password']
        ) {

            $_SESSION['id_user']      = $user['id'];
            $_SESSION['username']     = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['level']        = $user['level'];

            // Redirect otomatis sesuai role
            header("Location: ../{$user['level']}/dashboard_{$user['level']}.php");
            exit;

        } else {
            $error = "Password salah";
        }
    } else {
        $error = "Username tidak ditemukan";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Sistem Pakar</title>

<style>
body {
  margin: 0;
  font-family: 'Segoe UI', sans-serif;
  background: #f4f6f9;
}

header {
  background: linear-gradient(90deg,#1e40af,#2563eb);
  color: #fff;
  padding: 22px;
  text-align: center;
  font-size: 26px;
  font-weight: bold;
}

.login-box {
  width: 420px;
  margin: 80px auto;
  background: #fff;
  padding: 40px;
  border-radius: 18px;
  box-shadow: 0 12px 30px rgba(0,0,0,.1);
}

.login-box h2 {
  text-align: center;
  margin-bottom: 30px;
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
  background: #2563eb;
  color: #fff;
  border: none;
  border-radius: 12px;
  font-size: 18px;
  cursor: pointer;
}

button:hover {
  opacity: .9;
}

.register-btn {
  display: block;
  text-align: center;
  margin-top: 18px;
  padding: 14px;
  background: #22c55e;
  color: #fff;
  text-decoration: none;
  border-radius: 12px;
  font-size: 17px;
  font-weight: bold;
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

<header>Sistem Pakar Diabetes</header>

<div class="login-box">
  <h2>Login</h2>

  <?php if ($error): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <?php if (isset($_GET['status']) && $_GET['status'] === 'ubah_password'): ?>
    <div style="
        background:#fff3cd;
        border-left:6px solid #f59e0b;
        padding:16px;
        border-radius:10px;
        color:#92400e;
        text-align:center;
        margin-bottom:18px;
    ">
        🔒 Password berhasil diubah. Silakan login kembali.
    </div>
  <?php endif; ?>

  <form method="post">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
  </form>

  <a href="register.php" class="register-btn">
    ➕ Daftar Pasien Baru
  </a>
</div>

</body>
</html>
