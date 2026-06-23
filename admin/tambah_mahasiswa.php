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

$error = "";

if(isset($_POST['simpan'])){

    $nama = mysqli_real_escape_string($conn,$_POST['nama']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = password_hash($_POST['password'],PASSWORD_DEFAULT);

    // cek email
    $cek = mysqli_query($conn,"
    SELECT *
    FROM users
    WHERE email='$email'
    ");

    if(mysqli_num_rows($cek)>0){

        $error="Email sudah digunakan.";

    }else{

        mysqli_query($conn,"
        INSERT INTO users
        (
            nama,
            email,
            password,
            role
        )
        VALUES
        (
            '$nama',
            '$email',
            '$password',
            'mahasiswa'
        )
        ");

        header("Location:data_mahasiswa.php");
        exit;

    }

}
?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Tambah Mahasiswa</title>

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

<i class="fa-solid fa-user-plus"></i>

Tambah Mahasiswa

</h2>

<p>

Tambahkan akun mahasiswa baru.

</p>

</div>

<div class="form-card">

<?php if($error!=""): ?>

<div class="alert-error">

<i class="fa-solid fa-circle-exclamation"></i>

<?= $error; ?>

</div>

<?php endif; ?>

<form method="POST">

<div class="form-group">

<label>Nama Lengkap</label>

<input
type="text"
name="nama"
required>

</div>

<div class="form-group">

<label>Email</label>

<input
type="email"
name="email"
required>

</div>

<div class="form-group">

<label>Password</label>

<input
type="password"
name="password"
required>

</div>

<div class="button-group">

<a href="data_mahasiswa.php"
class="btn-secondary">

<i class="fa-solid fa-arrow-left"></i>

Kembali

</a>

<button
type="submit"
name="simpan"
class="btn-primary">

<i class="fa-solid fa-floppy-disk"></i>

Simpan

</button>

</div>

</form>

</div>

</div>

</div>

</body>

</html>