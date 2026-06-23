<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Tambah Tugas | TaskCampus</title>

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

<i class="fa-solid fa-circle-plus"></i>

Tambah Tugas

</h2>

<p>

Tambahkan tugas baru agar seluruh pekerjaan kuliah dapat terorganisir dengan baik.

</p>

</div>

<!-- =========================
     FORM
========================= -->

<div class="form-card">

<form action="proses_tambah.php" method="POST">

<div class="form-group">

<label>

<i class="fa-solid fa-book"></i>

Mata Kuliah

</label>

<input
type="text"
name="mata_kuliah"
placeholder="Contoh : Rekayasa Perangkat Lunak"
required>

</div>

<div class="form-group">

<label>

<i class="fa-solid fa-file-lines"></i>

Judul Tugas

</label>

<input
type="text"
name="judul_tugas"
placeholder="Masukkan judul tugas"
required>

</div>

<div class="form-group">

<label>

<i class="fa-solid fa-align-left"></i>

Deskripsi

</label>

<textarea
name="deskripsi"
rows="5"
placeholder="Masukkan deskripsi tugas (opsional)"></textarea>

</div>

<div class="form-group">

<label>

<i class="fa-solid fa-calendar-days"></i>

Deadline

</label>

<input
type="date"
name="deadline"
required>

</div>

<!-- BUTTON -->

<div class="form-action">

<a href="daftar_tugas.php" class="btn-secondary">

<i class="fa-solid fa-arrow-left"></i>

Kembali

</a>

<button
type="submit"
class="btn-simpan">

<i class="fa-solid fa-floppy-disk"></i>

Simpan Tugas

</button>

</div>

</form>

</div>

</div>

</div>

</body>

</html>