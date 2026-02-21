<?php
require_once "../config/cek_login.php";
include "../config/koneksi.php";

if ($_SESSION['level'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$where = "";
if (isset($_GET['status']) && $_GET['status'] === 'menunggu') {
    $where = "WHERE b.status='menunggu'";
}

$query = mysqli_query($conn, "
    SELECT 
        b.id,
        u.nama_lengkap,
        b.tanggal_booking,
        j.jam,
        b.status
    FROM booking_konsultasi b
    JOIN users u ON b.id_user = u.id
    JOIN jadwal_dokter j ON b.id_jadwal = j.id
    $where
    ORDER BY b.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Manajemen Booking</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#f4f6f9;
}

/* ===== NAVBAR ===== */
.navbar{
    background:linear-gradient(90deg,#1e40af,#2563eb);
    padding:18px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    color:#fff;
}

.navbar h1{
    margin:0;
    font-size:24px;
}

.navbar ul{
    list-style:none;
    display:flex;
    gap:28px;
    margin:0;
    padding:0;
    align-items:center;
}

.navbar li{
    position:relative;
}

.navbar a{
    color:#fff;
    text-decoration:none;
    font-weight:600;
    font-size:16px;
}

.navbar a:hover{
    text-decoration:underline;
}

/* ===== DROPDOWN (CLICK BASED) ===== */
.dropdown-content{
    display:none;
    position:absolute;
    top:42px;
    right:0;
    background:#fff;
    min-width:230px;
    border-radius:14px;
    box-shadow:0 12px 30px rgba(0,0,0,.15);
    overflow:hidden;
    z-index:999;
}

.dropdown-content a{
    display:block;
    padding:14px 18px;
    color:#1f2937;
    font-size:15px;
}

.dropdown-content a:hover{
    background:#f1f5f9;
}

/* ===== CONTENT ===== */
.container{
    max-width:1200px;
    margin:50px auto;
    padding:0 20px;
}

.card{
    background:#fff;
    padding:30px;
    border-radius:22px;
    box-shadow:0 14px 35px rgba(0,0,0,.1);
}

h2{
    margin-top:0;
    margin-bottom:25px;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    font-size:17px;
}

th{
    background:#2563eb;
    color:#fff;
    padding:16px;
    text-align:left;
}

td{
    padding:16px;
    border-bottom:1px solid #e5e7eb;
}

.status-menunggu{color:#f59e0b;font-weight:bold;}
.status-diterima{color:#16a34a;font-weight:bold;}
.status-ditolak{color:#dc2626;font-weight:bold;}

.btn{
    padding:8px 14px;
    border-radius:10px;
    text-decoration:none;
    font-weight:bold;
    color:#fff;
    display:inline-block;
}

.btn-accept{background:#22c55e;}
.btn-reject{background:#ef4444;}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <h1>📋 Manajemen Booking</h1>
    <ul>
        <li><a href="dashboard_admin.php">Dashboard</a></li>
        <li><a href="pasien_list.php">Total Pasien</a></li>
        <li><a href="statistik_booking.php">Laporan Statistik</a></li>

        <li class="dropdown">
            <a href="#" id="dropdownToggle">Manajemen Data ▾</a>
            <div class="dropdown-content" id="dropdownMenu">
                <a href="jadwal_dokter_tambah.php">🗓️ Jadwal Dokter</a>
                <a href="dokter_list.php">🩺 Data Dokter</a>
                <a href="pasien_manage.php">👥 Data Pasien</a>
                <a href="manajemen_akun.php">🛠️ Manajemen Akun</a>
            </div>
        </li>

        <li><a href="../auth/logout.php">Logout</a></li>
    </ul>
</div>

<!-- CONTENT -->
<div class="container">
<div class="card">

<h2>📋 Daftar Booking Konsultasi</h2>

<table>
<tr>
    <th>Pasien</th>
    <th>Tanggal</th>
    <th>Jam</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php while($row = mysqli_fetch_assoc($query)): ?>
<tr>
    <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
    <td><?= date('d-m-Y', strtotime($row['tanggal_booking'])) ?></td>
    <td><?= htmlspecialchars($row['jam']) ?></td>
    <td class="status-<?= $row['status'] ?>">
        <?= ucfirst($row['status']) ?>
    </td>
    <td>
        <?php if($row['status']=='menunggu'): ?>
            <a class="btn btn-accept" href="booking_update.php?id=<?= $row['id'] ?>&aksi=terima">Terima</a>
            <a class="btn btn-reject" href="booking_update.php?id=<?= $row['id'] ?>&aksi=tolak">Tolak</a>
        <?php else: ?>
            -
        <?php endif; ?>
    </td>
</tr>
<?php endwhile; ?>

</table>

</div>
</div>

<!-- ===== DROPDOWN SCRIPT ===== -->
<script>
const toggle = document.getElementById('dropdownToggle');
const menu   = document.getElementById('dropdownMenu');

toggle.addEventListener('click', function(e){
    e.preventDefault();
    e.stopPropagation();
    menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
});

document.addEventListener('click', function(e){
    if (!menu.contains(e.target) && e.target !== toggle) {
        menu.style.display = 'none';
    }
});
</script>

</body>
</html>
