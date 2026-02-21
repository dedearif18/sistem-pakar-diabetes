<?php
require_once "../config/cek_login.php";
include "../config/koneksi.php";

$id_user      = $_SESSION['id_user'];
$nama         = $_POST['nama_lengkap'];
$username     = $_POST['username'];
$password_new = $_POST['password'];

if ($password_new !== '') {
    // update + logout paksa
    mysqli_query($conn, "
        UPDATE users SET
            nama_lengkap = '$nama',
            username = '$username',
            password = '$password_new'
        WHERE id = '$id_user'
    ");

    session_destroy();
    header("Location: ../auth/login.php?status=ubah_password");
    exit;

} else {
    // update tanpa logout
    mysqli_query($conn, "
        UPDATE users SET
            nama_lengkap = '$nama',
            username = '$username'
        WHERE id = '$id_user'
    ");

    $_SESSION['nama_lengkap'] = $nama;
    $_SESSION['username']     = $username;

    header("Location: pengaturan_akun.php?status=ok");
    exit;
}
