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

/* ===================================
   Notifikasi
=================================== */

$notif = "";
$notifType = "";

if (isset($_GET['hapus'])) {

    if ($_GET['hapus'] == "sukses") {

        $notif = "Data mahasiswa berhasil dihapus.";
        $notifType = "success";

    } elseif ($_GET['hapus'] == "gagal") {

        $notif = "Data mahasiswa gagal dihapus.";
        $notifType = "error";

    }

}

/* ===================================
   Statistik
=================================== */

$totalMahasiswa = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM users
WHERE role='mahasiswa'
"))['total'];

$totalAdmin = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM users
WHERE role='admin'
"))['total'];

$totalEmail = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM users
WHERE email IS NOT NULL
AND email!=''
"))['total'];

/* ===================================
   Pencarian
=================================== */

$cari="";

if(isset($_GET['cari'])){

    $cari=mysqli_real_escape_string($conn,$_GET['cari']);

    $query=mysqli_query($conn,"
    SELECT users.*,
    COUNT(tugas.id) total_tugas
    FROM users
    LEFT JOIN tugas
    ON users.id=tugas.user_id
    WHERE
    users.role='mahasiswa'
    AND
    (
        users.nama LIKE '%$cari%'
        OR
        users.email LIKE '%$cari%'
    )
    GROUP BY users.id
    ORDER BY users.nama ASC
    ");

}else{

    $query=mysqli_query($conn,"
    SELECT users.*,
    COUNT(tugas.id) total_tugas
    FROM users
    LEFT JOIN tugas
    ON users.id=tugas.user_id
    WHERE users.role='mahasiswa'
    GROUP BY users.id
    ORDER BY users.nama ASC
    ");

}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Data Mahasiswa</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<link rel="stylesheet"
href="../assets/css/style.css">

<link rel="stylesheet"
href="../assets/css/dashboard_admin.css">

</head>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<body>

<div class="wrapper">

<?php include "../includes/sidebar_admin.php"; ?>

<div class="main-content">

<?php include "../includes/navbar_admin.php"; ?>

<div class="page-header">

<h2>

<i class="fa-solid fa-user-graduate"></i>

Data Mahasiswa

</h2>

<p>

Kelola seluruh mahasiswa TaskCampus.

</p>

</div>

<?php if($notif != ""): ?>

<div class="alert-message <?= $notifType; ?>">

<i class="fa-solid fa-circle-info"></i>

<?= $notif; ?>

</div>

<?php endif; ?>

<!-- CARD -->

<div class="cards">

<div class="card">

<i class="fa-solid fa-users"></i>

<h3>Total Mahasiswa</h3>

<h1><?= $totalMahasiswa; ?></h1>

</div>

<div class="card">

<i class="fa-solid fa-user-check"></i>

<h3>Mahasiswa Aktif</h3>

<h1><?= $totalMahasiswa; ?></h1>

</div>

<div class="card">

<i class="fa-solid fa-user-shield"></i>

<h3>Administrator</h3>

<h1><?= $totalAdmin; ?></h1>

</div>

<div class="card">

<i class="fa-solid fa-envelope"></i>

<h3>Email Terdaftar</h3>

<h1><?= $totalEmail; ?></h1>

</div>

</div>

<!-- TABLE -->

<div class="table-card">

<div class="table-header">

<h3>

<i class="fa-solid fa-users"></i>

Daftar Mahasiswa

</h3>

<div class="table-tools">

<a href="tambah_mahasiswa.php"
class="btn-primary">

<i class="fa-solid fa-plus"></i>

Tambah

</a>

<form>

<input
type="text"
name="cari"
placeholder="Cari mahasiswa..."
value="<?= htmlspecialchars($cari); ?>">

<button type="submit">

<i class="fa-solid fa-search"></i>

</button>

</form>

</div>

</div>

<table>

<thead>

<tr>

<th>No</th>

<th>Nama</th>

<th>Email</th>

<th>Role</th>

<th>Total Tugas</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

if(mysqli_num_rows($query)>0):

while($row=mysqli_fetch_assoc($query)):

?>

<tr>

<td><?= $no++; ?></td>

<td><?= htmlspecialchars($row['nama']); ?></td>

<td><?= htmlspecialchars($row['email']); ?></td>

<td>

<span class="badge success">

Mahasiswa

</span>

</td>

<td>

<?= $row['total_tugas']; ?>

</td>

<td>

<a
class="btn-edit"
href="edit_mahasiswa.php?id=<?= $row['id']; ?>">

<i class="fa-solid fa-pen"></i>

<a
class="btn-delete"
href="#"
data-url="hapus_mahasiswa.php?id=<?= $row['id']; ?>">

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

Belum ada data mahasiswa.

</p>

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

</div>

<script>

document.querySelectorAll('.btn-delete').forEach(button => {

    button.addEventListener('click', function(e){

        e.preventDefault();

        const url = this.dataset.url;

        Swal.fire({

            title: 'Hapus Data Mahasiswa?',

            text: 'Data mahasiswa dan seluruh tugas yang dimiliki akan dihapus permanen.',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor: '#2563EB',

            cancelButtonColor: '#EF4444',

            confirmButtonText: 'Ya, Hapus',

            cancelButtonText: 'Batal',

            reverseButtons: true

        }).then((result) => {

            if(result.isConfirmed){

                window.location.href = url;

            }

        });

    });

});

</script>

</body>

</html>