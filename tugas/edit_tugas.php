<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../auth/login.php");
    exit;
}

include "../config/koneksi.php";

$id=$_GET['id'];
$user=$_SESSION['id'];

$query=mysqli_query($conn,"
SELECT *
FROM tugas
WHERE id='$id'
AND user_id='$user'
");

$data=mysqli_fetch_assoc($query);

if(!$data){
    header("Location: daftar_tugas.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Edit Tugas</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<link rel="stylesheet"
href="../assets/css/style.css">

<link rel="stylesheet"
href="../assets/css/dashboard.css">

</head>

<body>

<div class="wrapper">

<?php include "../includes/sidebar.php"; ?>

<div class="main-content">

<?php include "../includes/navbar.php"; ?>

<div class="form-card">

<h2>

<i class="fa-solid fa-pen"></i>

Edit Tugas

</h2>

<form action="proses_edit.php" method="POST">

<input
type="hidden"
name="id"
value="<?= $data['id']; ?>">

<div class="form-group">

<label>Mata Kuliah</label>

<input
type="text"
name="mata_kuliah"
value="<?= htmlspecialchars($data['mata_kuliah']); ?>"
required>

</div>

<div class="form-group">

<label>Judul Tugas</label>

<input
type="text"
name="judul_tugas"
value="<?= htmlspecialchars($data['judul_tugas']); ?>"
required>

</div>

<div class="form-group">

<label>Deskripsi</label>

<textarea
name="deskripsi"
rows="5"><?= htmlspecialchars($data['deskripsi']); ?></textarea>

</div>

<div class="form-group">

<label>Deadline</label>

<input
type="date"
name="deadline"
value="<?= $data['deadline']; ?>"
required>

</div>

<button class="btn-simpan">

<i class="fa-solid fa-floppy-disk"></i>

Update Tugas

</button>

</form>

</div>

</div>

</div>

</body>

</html>