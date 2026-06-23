<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/koneksi.php";

$user_id = $_SESSION['id'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Profil Saya | TaskCampus</title>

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

<!-- =======================================
PAGE HEADER
======================================= -->

<div class="page-header">

<h2>

<i class="fa-solid fa-user"></i>

Profil Saya

</h2>

<p>

Kelola informasi akun dan keamanan akun Anda.

</p>

</div>

<!-- =======================================
PROFILE
======================================= -->

<div class="profile-container">

<!-- CARD KIRI -->

<div class="profile-card">

<div class="avatar">

<i class="fa-solid fa-user"></i>

</div>

<h2>

<?= htmlspecialchars($user['nama']); ?>

</h2>

<p>

<?= htmlspecialchars($user['email']); ?>

</p>

<span class="role-badge">

Mahasiswa

</span>

</div>

<!-- FORM -->

<div class="profile-form">

<h3>

<i class="fa-solid fa-id-card"></i>

Informasi Profil

</h3>

<form action="update_profil.php" method="POST">

<div class="form-group">

<label>Nama Lengkap</label>

<input
type="text"
name="nama"
value="<?= htmlspecialchars($user['nama']); ?>"
required>

</div>

<div class="form-group">

<label>Email</label>

<input
type="email"
name="email"
value="<?= htmlspecialchars($user['email']); ?>"
required>

</div>

<button class="btn-simpan">

<i class="fa-solid fa-floppy-disk"></i>

Simpan Perubahan

</button>

</form>

<hr>

<h3>

<i class="fa-solid fa-lock"></i>

Keamanan Akun

</h3>

<form action="update_password.php" method="POST">

<div class="form-group">

<label>Password Lama</label>

<input
type="password"
name="password_lama"
placeholder="Masukkan password lama"
required>

</div>

<div class="form-group">

<label>Password Baru</label>

<input
type="password"
name="password_baru"
placeholder="Masukkan password baru"
required>

</div>

<div class="form-group">

<label>Konfirmasi Password</label>

<input
type="password"
name="konfirmasi"
placeholder="Ulangi password baru"
required>

</div>

<button class="btn-simpan">

<i class="fa-solid fa-key"></i>

Ubah Password

</button>

</form>

</div>

</div>

</div>

</div>

</body>

</html>