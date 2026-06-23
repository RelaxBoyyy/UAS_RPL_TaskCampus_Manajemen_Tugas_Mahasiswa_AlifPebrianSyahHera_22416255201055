```php
<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SESSION['role'] != "admin") {
    header("Location: ../dashboard/index.php");
    exit;
}

include "../config/koneksi.php";

/* ===================================
   Statistik
=================================== */

$totalTugas = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM tugas
"))['total'];

$totalSelesai = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM tugas
WHERE status='Selesai'
"))['total'];

$totalBelum = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM tugas
WHERE status='Belum Selesai'
"))['total'];

$totalDeadlineHariIni = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM tugas
WHERE deadline = CURDATE()
"))['total'];

/* ===================================
   Pencarian
=================================== */

$cari = "";

if(isset($_GET['cari'])){

    $cari = mysqli_real_escape_string($conn,$_GET['cari']);

    $query = mysqli_query($conn,"
    SELECT
        tugas.*,
        users.nama
    FROM tugas
    INNER JOIN users
    ON tugas.user_id = users.id
    WHERE
        users.nama LIKE '%$cari%'
        OR tugas.judul_tugas LIKE '%$cari%'
        OR tugas.mata_kuliah LIKE '%$cari%'
    ORDER BY tugas.deadline ASC
    ");

}else{

    $query = mysqli_query($conn,"
    SELECT
        tugas.*,
        users.nama
    FROM tugas
    INNER JOIN users
    ON tugas.user_id = users.id
    ORDER BY tugas.deadline ASC
    ");

}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Data Tugas</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<link rel="stylesheet"
href="../assets/css/style.css">

<link rel="stylesheet"
href="../assets/css/dashboard_admin.css">

</head>

<body>

<div class="wrapper">

<?php include "../includes/sidebar_admin.php"; ?>

<div class="main-content">

<?php include "../includes/navbar_admin.php"; ?>

<div class="page-header">

<h2>

<i class="fa-solid fa-list-check"></i>

Data Tugas

</h2>

<p>

Monitoring seluruh tugas mahasiswa TaskCampus.

</p>

</div>

<!-- CARD -->

<div class="cards">

<div class="card">

<i class="fa-solid fa-list-check"></i>

<h3>Total Tugas</h3>

<h1><?= $totalTugas; ?></h1>

</div>

<div class="card">

<i class="fa-solid fa-circle-check"></i>

<h3>Tugas Selesai</h3>

<h1><?= $totalSelesai; ?></h1>

</div>

<div class="card">

<i class="fa-solid fa-clock"></i>

<h3>Belum Selesai</h3>

<h1><?= $totalBelum; ?></h1>

</div>

<div class="card">

<i class="fa-solid fa-calendar-day"></i>

<h3>Deadline Hari Ini</h3>

<h1><?= $totalDeadlineHariIni; ?></h1>

</div>

</div>

<!-- TABLE -->

<div class="table-card">

<div class="table-header">

<h3>

<i class="fa-solid fa-list-check"></i>

Daftar Tugas Mahasiswa

</h3>

<div class="table-tools">

<form>

<input
type="text"
name="cari"
placeholder="Cari tugas..."
value="<?= htmlspecialchars($cari); ?>">

<button type="submit">

<i class="fa-solid fa-search"></i>

</button>

</form>

</div>

</div>

<table>

<thead>

<tr>

<th>No</th>

<th>Mahasiswa</th>

<th>Mata Kuliah</th>

<th>Judul Tugas</th>

<th>Deadline</th>

<th>Status</th>

</tr>

</thead>

<tbody>

<?php

$no = 1;

if(mysqli_num_rows($query) > 0):

while($row = mysqli_fetch_assoc($query)):

?>

<tr>

<td><?= $no++; ?></td>

<td><?= htmlspecialchars($row['nama']); ?></td>

<td><?= htmlspecialchars($row['mata_kuliah']); ?></td>

<td><?= htmlspecialchars($row['judul_tugas']); ?></td>

<td>

<?= date('d M Y', strtotime($row['deadline'])); ?>

</td>

<td>

<?php if($row['status'] == 'Selesai'): ?>

<span class="badge success">

Selesai

</span>

<?php else: ?>

<span class="badge warning">

Belum Selesai

</span>

<?php endif; ?>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>

<td colspan="6" class="empty-data">

<i class="fa-solid fa-folder-open"></i>

<p>

Belum ada data tugas.

</p>

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

</div>

</body>

</html>
```
