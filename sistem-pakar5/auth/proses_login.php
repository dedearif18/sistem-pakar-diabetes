<?php
session_start();
include "../config/koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$q = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
$data = mysqli_fetch_assoc($q);

if ($data && $password === $data['password']) {

    $_SESSION['id_user']      = $data['id'];
    $_SESSION['username']     = $data['username'];
    $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
    $_SESSION['level']        = $data['level'];

    header("Location: ../user/dashboard_user.php");
    exit;
} else {
    header("Location: login.php?error=1");
    exit;
}
