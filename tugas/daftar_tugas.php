<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/koneksi.php";

$user_id = $_SESSION['id'];

/* ==========================
   Pencarian
========================== */

$cari = "";

if (isset($_GET['cari'])) {

    $cari = mysqli_real_escape_string($conn, $_GET['cari']);

    $query = mysqli_query($conn,"
        SELECT *
        FROM tugas
        WHERE user_id='$user_id'
        AND (
            mata_kuliah LIKE '%$cari%'
            OR judul_tugas LIKE '%$cari%'
        )
        ORDER BY deadline ASC
    ");

}else{

    $query = mysqli_query($conn,"
        SELECT *
        FROM tugas
        WHERE user_id='$user_id'
        ORDER BY deadline ASC
    ");

}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Daftar Tugas | TaskCampus</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<link rel="stylesheet"
href="../assets/css/style.css">

<link rel="stylesheet"
href="../assets/css/dashboard.css">

</head>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="../assets/js/sweetalert.js"></script>

<body>

<div class="wrapper">

<?php include "../includes/sidebar.php"; ?>

<div class="main-content">

<?php include "../includes/navbar.php"; ?>

<!-- =========================
     HEADER
========================= -->

<div class="page-header">

<h2>

<i class="fa-solid fa-list-check"></i>

Daftar Tugas

</h2>

<p>

Lihat, cari, ubah, tandai selesai, atau hapus tugas yang telah Anda buat.

</p>

</div>

<!-- =========================
     TABLE
========================= -->

<div class="table-card">

<div class="table-header">

<h3>

<i class="fa-solid fa-table"></i>

Daftar Seluruh Tugas

</h3>

<form method="GET">

<input
type="text"
name="cari"
placeholder="Cari mata kuliah atau judul..."
value="<?= htmlspecialchars($cari); ?>">

<button type="submit">

<i class="fa-solid fa-magnifying-glass"></i>

</button>

</form>

</div>

<table>

<thead>

<tr>

<th>No</th>

<th>Mata Kuliah</th>

<th>Judul Tugas</th>

<th>Deadline</th>

<th>Status</th>

<th width="150">Aksi</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($query)>0):

$no=1;

while($data=mysqli_fetch_assoc($query)):

?>

<tr>

<td><?= $no++; ?></td>

<td><?= htmlspecialchars($data['mata_kuliah']); ?></td>

<td><?= htmlspecialchars($data['judul_tugas']); ?></td>

<td><?= date('d M Y',strtotime($data['deadline'])); ?></td>

<td>

<?php if($data['status']=="Selesai"): ?>

<span class="badge success">

Selesai

</span>

<?php else: ?>

<span class="badge warning">

Belum

</span>

<?php endif; ?>

</td>

<td>

<a
class="btn-edit"
href="edit_tugas.php?id=<?= $data['id']; ?>"
title="Edit">

<i class="fa-solid fa-pen"></i>

</a>

<a
class="btn-success"
href="selesai.php?id=<?= $data['id']; ?>"
title="Selesai">

<i class="fa-solid fa-check"></i>

</a>

<a
class="btn-delete"
href="#"
title="Hapus"
onclick="confirmDelete('hapus_tugas.php?id=<?= $data['id']; ?>'); return false;">

<i class="fa-solid fa-trash"></i>

</a>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>

<td colspan="6" class="empty-data">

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

</body>

</html>