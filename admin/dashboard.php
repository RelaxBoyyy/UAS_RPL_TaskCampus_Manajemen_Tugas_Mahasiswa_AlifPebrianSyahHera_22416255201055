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

/* ==========================================
   STATISTIK DASHBOARD
========================================== */

// Total Mahasiswa
$qMahasiswa = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='mahasiswa'");
$totalMahasiswa = mysqli_fetch_assoc($qMahasiswa)['total'];

// Total Tugas
$qTugas = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tugas");
$totalTugas = mysqli_fetch_assoc($qTugas)['total'];

// Total Selesai
$qSelesai = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tugas WHERE status='Selesai'");
$totalSelesai = mysqli_fetch_assoc($qSelesai)['total'];

// Total Belum
$qBelum = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tugas WHERE status='Belum Selesai'");
$totalBelum = mysqli_fetch_assoc($qBelum)['total'];

/* ==========================================
   MAHASISWA TERBARU
========================================== */

$mahasiswa = mysqli_query($conn, "
SELECT
    users.id,
    users.nama,
    users.email,
    COUNT(tugas.id) AS total_tugas
FROM users
LEFT JOIN tugas
ON users.id = tugas.user_id
WHERE users.role='mahasiswa'
GROUP BY users.id
ORDER BY users.id DESC
LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin | TaskCampus</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<link rel="stylesheet" href="../assets/css/style.css">

<link rel="stylesheet" href="../assets/css/dashboard_admin.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="../assets/js/sweetalert.js"></script>

</head>

<body>

<div class="wrapper">

    <!-- SIDEBAR -->
    <?php include "../includes/sidebar_admin.php"; ?>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- NAVBAR -->
        <?php include "../includes/navbar_admin.php"; ?>

        <!-- HEADER -->
        <section class="page-header">

            <h2>

                <i class="fa-solid fa-gauge-high"></i>

                Dashboard Admin

            </h2>

            <p>

                Selamat datang kembali,

                <strong><?= htmlspecialchars($_SESSION['nama']); ?></strong>

            </p>

        </section>

        <!-- CARD STATISTIK -->
        <section class="cards">

            <div class="card card-blue">

                <i class="fa-solid fa-user-graduate"></i>

                <h3>Mahasiswa</h3>

                <h1><?= $totalMahasiswa; ?></h1>

            </div>

            <div class="card card-indigo">

                <i class="fa-solid fa-book"></i>

                <h3>Total Tugas</h3>

                <h1><?= $totalTugas; ?></h1>

            </div>

            <div class="card card-green">

                <i class="fa-solid fa-circle-check"></i>

                <h3>Selesai</h3>

                <h1><?= $totalSelesai; ?></h1>

            </div>

            <div class="card card-orange">

                <i class="fa-solid fa-clock"></i>

                <h3>Belum Selesai</h3>

                <h1><?= $totalBelum; ?></h1>

            </div>

        </section>

        <!-- TABEL MAHASISWA -->
        <section class="table-card">

            <div class="table-header">

                <h3>

                    <i class="fa-solid fa-users"></i>

                    Mahasiswa Terbaru

                </h3>

            </div>

            <table>

                <thead>

                    <tr>

                        <th>Nama</th>

                        <th>Email</th>

                        <th>Total Tugas</th>

                    </tr>

                </thead>

                <tbody>

                <?php if(mysqli_num_rows($mahasiswa)>0): ?>

                    <?php while($row=mysqli_fetch_assoc($mahasiswa)): ?>

                    <tr>

                        <td><?= htmlspecialchars($row['nama']); ?></td>

                        <td><?= htmlspecialchars($row['email']); ?></td>

                        <td><?= $row['total_tugas']; ?></td>

                    </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="3" class="empty-data">

                            <i class="fa-solid fa-folder-open"></i>

                            <p>Belum ada data mahasiswa.</p>

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </section>

    </main>

</div>

</body>

</html>