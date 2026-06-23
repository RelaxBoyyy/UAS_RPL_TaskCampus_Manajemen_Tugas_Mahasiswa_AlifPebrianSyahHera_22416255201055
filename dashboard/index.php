<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SESSION['role'] == 'admin') {
    header("Location: ../admin/dashboard.php");
    exit;
}

include "../config/koneksi.php";

$user_id = $_SESSION['id'];

/* ==========================
   Statistik Dashboard
========================== */

$total = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM tugas
WHERE user_id='$user_id'
"));

$selesai = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM tugas
WHERE user_id='$user_id'
AND status='Selesai'
"));

$belum = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM tugas
WHERE user_id='$user_id'
AND status='Belum Selesai'
"));

/* ==========================
   Progress
========================== */

$persen = ($total['total'] > 0)
    ? ($selesai['total'] / $total['total']) * 100
    : 0;

/* ==========================
   Tugas Terbaru
========================== */

$tugas = mysqli_query($conn,"
SELECT *
FROM tugas
WHERE user_id='$user_id'
ORDER BY deadline ASC
LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Dashboard | TaskCampus</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<link rel="stylesheet"
href="../assets/css/style.css">

<link rel="stylesheet"
href="../assets/css/dashboard.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="../assets/js/sweetalert.js"></script>

</head>

<body>

<div class="wrapper">

<?php include "../includes/sidebar.php"; ?>

<div class="main-content">

<?php include "../includes/navbar.php"; ?>

<!-- HEADER -->

<div class="page-header">

<h2>

<i class="fa-solid fa-house"></i>

Dashboard

</h2>

<p>

Selamat datang kembali,

<strong><?= htmlspecialchars($_SESSION['nama']); ?></strong>

Semoga harimu produktif 😊

</p>

</div>

<!-- ==========================
     CARD STATISTIK
========================== -->

<div class="cards">

    <!-- Total Tugas -->
    <div class="card total-card">

        <div class="card-icon">

            <i class="fa-solid fa-book"></i>

        </div>

        <div class="card-content">

            <h3>Total Tugas</h3>

            <h1><?= $total['total']; ?></h1>

            <small>Seluruh tugas yang telah dibuat</small>

        </div>

    </div>

    <!-- Selesai -->
    <div class="card success-card">

        <div class="card-icon">

            <i class="fa-solid fa-circle-check"></i>

        </div>

        <div class="card-content">

            <h3>Tugas Selesai</h3>

            <h1><?= $selesai['total']; ?></h1>

            <small>Tugas yang telah diselesaikan</small>

        </div>

    </div>

    <!-- Belum -->
    <div class="card warning-card">

        <div class="card-icon">

            <i class="fa-solid fa-clock"></i>

        </div>

        <div class="card-content">

            <h3>Belum Selesai</h3>

            <h1><?= $belum['total']; ?></h1>

            <small>Tugas yang masih dikerjakan</small>

        </div>

    </div>

</div>

<!-- PROGRESS -->

<div class="progress-card">

<div class="table-header">

<h3>

<i class="fa-solid fa-chart-line"></i>

Progress Penyelesaian

</h3>

<span>

<?= round($persen); ?>%

</span>

</div>

<div class="progress">

<div class="progress-bar"

style="width:<?= round($persen); ?>%">

</div>

</div>

<p>

Anda telah menyelesaikan

<strong><?= $selesai['total']; ?></strong>

dari

<strong><?= $total['total']; ?></strong>

tugas.

</p>

</div>

<!-- TABEL -->

<div class="table-card">

<div class="table-header">

<h3>

<i class="fa-solid fa-list-check"></i>

Tugas Terbaru

</h3>

</div>

<table>

<thead>

<tr>

<th>Mata Kuliah</th>

<th>Deadline</th>

<th>Status</th>

</tr>

</thead>

<tbody>

<?php
if(mysqli_num_rows($tugas)>0):

while($row=mysqli_fetch_assoc($tugas)):
?>

<tr>

<td>

<?= htmlspecialchars($row['mata_kuliah']); ?>

</td>

<td>

<?= date('d M Y',strtotime($row['deadline'])); ?>

</td>

<td>

<?php if($row['status']=="Selesai"): ?>

<span class="badge success">

Selesai

</span>

<?php else: ?>

<span class="badge warning">

Belum

</span>

<?php endif; ?>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>

<td colspan="3" class="empty-data">

<i class="fa-solid fa-folder-open"></i>

<p>

Belum ada tugas yang ditambahkan.

</p>

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

</div>

<script src="../assets/js/dashboard.js"></script>

</body>

</html>