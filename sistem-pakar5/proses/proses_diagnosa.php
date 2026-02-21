<?php
session_start();
include "../config/koneksi.php";

if (!isset($_POST['gejala'])) {
    header("Location: ../user/diagnosa.php");
    exit;
}

$gejala = $_POST['gejala'];
$_SESSION['gejala_terpilih'] = $gejala;

$gejalaString = "'" . implode("','", $gejala) . "'";

$query = "
    SELECT p.id_penyakit, p.nama_penyakit, COUNT(*) AS total
    FROM aturan a
    JOIN penyakit p ON a.id_penyakit = p.id_penyakit
    WHERE a.id_gejala IN ($gejalaString)
    GROUP BY p.id_penyakit
    ORDER BY total DESC
    LIMIT 1
";

$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

$_SESSION['id_penyakit'] = $data['id_penyakit'];
$_SESSION['hasil_penyakit'] = $data['nama_penyakit'];

header("Location: ../user/diagnosa_hasil.php");
exit;
