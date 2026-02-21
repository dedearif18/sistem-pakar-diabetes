<?php
session_start();
require_once "../config/cek_login.php";
include "../config/koneksi.php";

/* =========================
   DASHBOARD REDIRECT
========================= */
$dashboard = "../auth/login.php";

if ($_SESSION['level'] === 'admin') {
    $dashboard = "../admin/dashboard_admin.php";
} elseif ($_SESSION['level'] === 'dokter') {
    $dashboard = "../dokter/dashboard_dokter.php";
} elseif ($_SESSION['level'] === 'user') {
    $dashboard = "../user/dashboard_user.php";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Form Diagnosis Penyakit</title>

<style>
body {
    background-color: #f4f6f9;
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
}

.container {
    max-width: 960px;
    margin: 50px auto;
    background-color: #fff;
    padding: 30px 40px;
    border-radius: 15px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

h2 {
    color: #1976d2;
    margin-bottom: 20px;
    font-weight: bold;
}

/* GEJALA */
.gejala-wrapper {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px 30px;
    margin-top: 20px;
}

label {
    font-size: 18px;
}

input[type="checkbox"] {
    transform: scale(1.3);
    margin-right: 10px;
}

/* BUTTON AREA */
.btn-submit {
    margin-top: 35px;
    display: flex;
    justify-content: center;
    gap: 20px;
}

/* BUTTON */
.btn {
    padding: 14px 32px;
    font-size: 16px;
    border-radius: 10px;
    border: none;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    text-align: center;
}

/* PRIMARY */
.btn-primary {
    background-color: #1976d2;
    color: #fff;
}
.btn-primary:hover {
    opacity: .9;
}

/* SECONDARY */
.btn-secondary {
    background-color: #111827;
    color: #fff;
}
.btn-secondary:hover {
    opacity: .9;
}
</style>
</head>

<body>

<div class="container">
    <h2>🩺 Form Diagnosis Penyakit</h2>

    <form action="../proses/proses_diagnosa.php" method="POST">

        <div class="gejala-wrapper">
            <?php
            $query = mysqli_query($conn, "SELECT * FROM gejala ORDER BY id_gejala");
            while ($data = mysqli_fetch_assoc($query)) :
            ?>
                <label>
                    <input type="checkbox" name="gejala[]" value="<?= $data['id_gejala']; ?>">
                    <?= htmlspecialchars($data['nama_gejala']); ?>
                </label>
            <?php endwhile; ?>
        </div>

        <!-- BUTTON -->
        <div class="btn-submit">
            <a href="<?= $dashboard ?>" class="btn btn-secondary">
                ← Kembali ke Dashboard
            </a>

            <button type="submit" class="btn btn-primary">
                Proses Diagnosis
            </button>
        </div>

    </form>
</div>

</body>
</html>
