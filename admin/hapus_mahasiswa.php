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

if (!isset($_GET['id'])) {
    header("Location: data_mahasiswa.php");
    exit;
}

$id = (int) $_GET['id'];

/* ==========================
   Cek mahasiswa
========================== */

$cek = mysqli_query($conn, "
SELECT *
FROM users
WHERE id='$id'
AND role='mahasiswa'
");

if (mysqli_num_rows($cek) == 0) {
    header("Location: data_mahasiswa.php");
    exit;
}

/* ==========================
   Hapus tugas mahasiswa
========================== */

mysqli_query($conn, "
DELETE FROM tugas
WHERE user_id='$id'
");

/* ==========================
   Hapus akun mahasiswa
========================== */

$hapus = mysqli_query($conn, "
DELETE FROM users
WHERE id='$id'
AND role='mahasiswa'
");

if ($hapus) {

    header("Location: data_mahasiswa.php?hapus=sukses");
    exit;

} else {

    header("Location: data_mahasiswa.php?hapus=gagal");
    exit;

}
?>