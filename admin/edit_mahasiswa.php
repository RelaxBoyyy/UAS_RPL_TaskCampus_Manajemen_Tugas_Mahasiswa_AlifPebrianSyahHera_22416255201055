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

if(!isset($_GET['id'])){
    header("Location:data_mahasiswa.php");
    exit;
}

$id=(int)$_GET['id'];

$query=mysqli_query($conn,"
SELECT *
FROM users
WHERE id='$id'
AND role='mahasiswa'
");

if(mysqli_num_rows($query)==0){
    header("Location:data_mahasiswa.php");
    exit;
}

$data=mysqli_fetch_assoc($query);

$error="";

if(isset($_POST['update'])){

    $nama=mysqli_real_escape_string($conn,$_POST['nama']);
    $email=mysqli_real_escape_string($conn,$_POST['email']);

    // cek email selain miliknya sendiri
    $cek=mysqli_query($conn,"
    SELECT id
    FROM users
    WHERE email='$email'
    AND id!='$id'
    ");

    if(mysqli_num_rows($cek)>0){

        $error="Email sudah digunakan.";

    }else{

        mysqli_query($conn,"
        UPDATE users
        SET
        nama='$nama',
        email='$email'
        WHERE id='$id'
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

<title>Edit Mahasiswa</title>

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

<i class="fa-solid fa-user-pen"></i>

Edit Mahasiswa

</h2>

<p>

Perbarui data mahasiswa.

</p>

</div>

<div class="form-card">

<?php if($error!=""): ?>

<div class="alert-error">

<i class="fa-solid fa-circle-exclamation"></i>

<?= $error ?>

</div>

<?php endif; ?>

<form method="POST">

<div class="form-group">

<label>Nama Lengkap</label>

<input
type="text"
name="nama"
value="<?= htmlspecialchars($data['nama']); ?>"
required>

</div>

<div class="form-group">

<label>Email</label>

<input
type="email"
name="email"
value="<?= htmlspecialchars($data['email']); ?>"
required>

</div>

<div class="button-group">

<a
href="data_mahasiswa.php"
class="btn-secondary">

<i class="fa-solid fa-arrow-left"></i>

Kembali

</a>

<button
type="submit"
name="update"
class="btn-primary">

<i class="fa-solid fa-floppy-disk"></i>

Update Data

</button>

</div>

</form>

</div>

</div>

</div>

</body>

</html>