<?php
$conn = mysqli_connect("localhost", "root", "", "sistem_pakar");

if (!$conn) {
    die("Koneksi database gagal");
}
