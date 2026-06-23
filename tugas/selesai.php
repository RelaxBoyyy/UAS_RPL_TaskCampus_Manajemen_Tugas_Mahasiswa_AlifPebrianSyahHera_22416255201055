<?php

session_start();

include "../config/koneksi.php";

$id=$_GET['id'];

$user=$_SESSION['id'];

mysqli_query($conn,"
UPDATE tugas
SET status='Selesai'
WHERE id='$id'
AND user_id='$user'
");

header("Location: daftar_tugas.php");