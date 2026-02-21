<?php
require_once "../config/cek_login.php";
include "../config/koneksi.php";

if ($_SESSION['level'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

/* ======================
   PAGINATION
====================== */
$limit = 5;
$page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page  = max($page, 1);
$start = ($page - 1) * $limit;

$totalData = mysqli_fetch_row(
    mysqli_query($conn, "SELECT COUNT(*) FROM users WHERE level='user'")
)[0];
$totalPage = ceil($totalData / $limit);

/* ======================
   DATA PASIEN
====================== */
$query = mysqli_query($conn, "
    SELECT id, nama_lengkap, username, created_at
    FROM users
    WHERE level='user'
    ORDER BY created_at DESC
    LIMIT $start, $limit
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Pasien</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#f4f6f9;
}

/* ======================
   NAVBAR
====================== */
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

.navbar ul li{
    position:relative;
}

.navbar a{
    color:#fff;
    text-decoration:none;
    font-weight:600;
    font-size:16px;
    cursor:pointer;
}

.navbar a:hover{
    text-decoration:underline;
}

/* ======================
   DROPDOWN (CLICK BASED)
====================== */
.dropdown-content{
    display:none;
    position:absolute;
    top:42px;
    right:0;
    background:#fff;
    min-width:220px;
    border-radius:14px;
    box-shadow:0 12px 30px rgba(0,0,0,.15);
    overflow:hidden;
    z-index:999;
}

.dropdown-content.show{
    display:block;
}

.dropdown-content a{
    display:block;
    padding:14px 18px;
    color:#1f2937;
    font-size:15px;
    text-decoration:none;
}

.dropdown-content a:hover{
    background:#f1f5f9;
}

/* ======================
   CONTAINER
====================== */
.container{
    max-width:1100px;
    margin:50px auto;
    padding:0 20px;
}

/* TABLE */
.card{
    background:#fff;
    padding:30px;
    border-radius:20px;
    box-shadow:0 12px 30px rgba(0,0,0,.1);
}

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

/* PAGINATION */
.pagination{
    margin-top:30px;
    text-align:center;
}

.pagination a{
    display:inline-block;
    margin:0 6px;
    padding:10px 16px;
    background:#e5e7eb;
    color:#1f2937;
    border-radius:10px;
    text-decoration:none;
    font-weight:600;
}

.pagination a.active{
    background:#2563eb;
    color:#fff;
}

.pagination a:hover{
    background:#c7d2fe;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <h1>👥 Daftar Pasien</h1>
    <ul>
        <li><a href="dashboard_admin.php">Dashboard</a></li>
        <li><a href="booking_list.php">Total Booking</a></li>
        <li><a href="statistik_booking.php">Laporan Statistik</a></li>

        <li class="dropdown">
            <a onclick="toggleDropdown(event)">Manajemen Data ▾</a>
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

<table>
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Username</th>
    <th>Tanggal Daftar</th>
</tr>

<?php
$no = $start + 1;
while($row = mysqli_fetch_assoc($query)):
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
    <td><?= htmlspecialchars($row['username']) ?></td>
    <td><?= date('d-m-Y H:i', strtotime($row['created_at'])) ?></td>
</tr>
<?php endwhile; ?>
</table>

<!-- PAGINATION -->
<div class="pagination">
<?php for($i=1; $i<=$totalPage; $i++): ?>
    <a href="?page=<?= $i ?>" class="<?= $i==$page ? 'active':'' ?>">
        <?= $i ?>
    </a>
<?php endfor; ?>
</div>

</div>
</div>

<!-- ======================
   DROPDOWN SCRIPT
====================== -->
<script>
function toggleDropdown(e){
    e.stopPropagation();
    document.getElementById("dropdownMenu").classList.toggle("show");
}

document.addEventListener("click", function(){
    document.getElementById("dropdownMenu").classList.remove("show");
});
</script>

</body>
</html>
