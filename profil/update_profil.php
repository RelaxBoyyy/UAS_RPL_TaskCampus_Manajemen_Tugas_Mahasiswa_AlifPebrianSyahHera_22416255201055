<?php

session_start();
include "../config/koneksi.php";

$id = $_SESSION['id'];

$nama = mysqli_real_escape_string($conn, $_POST['nama']);
$email = mysqli_real_escape_string($conn, $_POST['email']);

mysqli_query($conn,"
UPDATE users
SET
nama='$nama',
email='$email'
WHERE id='$id'
");

$_SESSION['nama'] = $nama;

header("Location: profil.php");