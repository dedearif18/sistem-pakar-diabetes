<?php
include '../config/koneksi.php';
session_start();

// Hanya admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_SESSION['level'] === 'admin') {
    $id = intval($_POST['id_janji']);
    $status = $_POST['status'];

    $query = "UPDATE janji SET status='$status' WHERE id=$id";
    mysqli_query($koneksi, $query);
}

header("Location: lihat_janji.php");
exit();
?>
