<?php
require_once "../config/cek_login.php";
include "../config/koneksi.php";

if ($_SESSION['level'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id_dokter = intval($_GET['id_dokter'] ?? 0);
if (!$id_dokter) {
    header("Location: dashboard_admin.php");
    exit;
}

// ================= DATA DOKTER =================
$dokter = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT nama_dokter 
    FROM dokter 
    WHERE id = $id_dokter
"));

// ================= DATA BOOKING + PASIEN =================
$data = mysqli_query($conn,"
    SELECT 
        u.id AS id_user,
        u.nama_lengkap,
        u.username,
        b.tanggal_booking,
        b.status
    FROM booking_konsultasi b
    JOIN jadwal_dokter j ON b.id_jadwal = j.id
    JOIN users u ON b.id_user = u.id
    WHERE j.id_dokter = $id_dokter
    ORDER BY b.tanggal_booking DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Booking Dokter</title>

<style>
body{
    margin:0;
    font-family:Segoe UI,sans-serif;
    background:#f4f6f9;
}
.container{
    max-width:1100px;
    margin:50px auto;
    padding:0 20px;
}
.back{
    display:inline-block;
    margin-bottom:20px;
    text-decoration:none;
    font-weight:bold;
    color:#2563eb;
}
.card{
    background:#fff;
    padding:30px;
    border-radius:22px;
    box-shadow:0 12px 30px rgba(0,0,0,.1);
}
h2{
    margin-top:0;
}
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}
th,td{
    padding:14px 16px;
    text-align:left;
}
th{
    background:#2563eb;
    color:#fff;
}
tr:nth-child(even){
    background:#f9fafb;
}
.badge{
    padding:6px 14px;
    border-radius:999px;
    font-weight:bold;
    font-size:14px;
}
.menunggu{ background:#fde68a; color:#92400e; }
.diterima{ background:#bbf7d0; color:#166534; }
.ditolak{ background:#fecaca; color:#7f1d1d; }

.btn{
    padding:8px 16px;
    border-radius:10px;
    text-decoration:none;
    font-weight:bold;
    font-size:14px;
    display:inline-block;
}
.detail{
    background:#2563eb;
    color:#fff;
}
.empty{
    text-align:center;
    color:#777;
    padding:40px 0;
}
</style>
</head>

<body>

<div class="container">
    <a href="statistik_booking_dokter.php" class="back">← Kembali</a>

    <div class="card">
        <h2>🩺 Booking Pasien — <?= htmlspecialchars($dokter['nama_dokter'] ?? '-') ?></h2>

        <?php if(mysqli_num_rows($data) == 0): ?>
            <div class="empty">Belum ada booking untuk dokter ini</div>
        <?php else: ?>
        <table>
            <tr>
                <th>Nama Pasien</th>
                <th>Username</th>
                <th>Tanggal Booking</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>

            <?php while($r = mysqli_fetch_assoc($data)): ?>
            <tr>
                <td><?= htmlspecialchars($r['nama_lengkap']) ?></td>
                <td><?= htmlspecialchars($r['username']) ?></td>
                <td><?= htmlspecialchars($r['tanggal_booking']) ?></td>
                <td>
                    <span class="badge <?= $r['status'] ?>">
                        <?= ucfirst($r['status']) ?>
                    </span>
                </td>
                <td>
                    <!-- 🔥 FIX UTAMA ADA DI SINI -->
                    <a 
                      class="btn detail" 
                      href="riwayat_pasien.php?id=<?= $r['id_user'] ?>"
                    >
                      Riwayat
                    </a>
                </td>
            </tr>
            <?php endwhile ?>
        </table>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
