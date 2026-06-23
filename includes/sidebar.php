<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">

    <!-- =========================
         Header Sidebar
    ========================== -->

    <div>

        <!-- Logo -->

        <div class="logo">

            <i class="fa-solid fa-book-open-reader"></i>

            <span>TaskCampus</span>

        </div>

        <!-- Informasi Pengguna -->

        <div class="sidebar-user">

            <div class="avatar">

                <i class="fa-solid fa-user-graduate"></i>

            </div>

            <h4>

                <?= htmlspecialchars($_SESSION['nama']); ?>

            </h4>

            <p>

                <?= htmlspecialchars($_SESSION['email']); ?>

            </p>

            <span class="role-badge">

                Mahasiswa

            </span>

        </div>

        <!-- Menu -->

        <div class="menu-title">

            Menu Utama

        </div>

        <ul>

            <!-- Dashboard -->

            <li class="<?= ($currentPage == 'index.php') ? 'active' : ''; ?>">

                <a href="../dashboard/index.php">

                    <i class="fa-solid fa-house"></i>

                    <span>Dashboard</span>

                </a>

            </li>

            <!-- Daftar Tugas -->

            <li class="<?= ($currentPage == 'daftar_tugas.php') ? 'active' : ''; ?>">

                <a href="../tugas/daftar_tugas.php">

                    <i class="fa-solid fa-list-check"></i>

                    <span>Daftar Tugas</span>

                </a>

            </li>

            <!-- Tambah Tugas -->

            <li class="<?= ($currentPage == 'tambah_tugas.php') ? 'active' : ''; ?>">

                <a href="../tugas/tambah_tugas.php">

                    <i class="fa-solid fa-circle-plus"></i>

                    <span>Tambah Tugas</span>

                </a>

            </li>

            <!-- Profil -->

            <li class="<?= ($currentPage == 'profil.php') ? 'active' : ''; ?>">

                <a href="../profil/profil.php">

                    <i class="fa-solid fa-user"></i>

                    <span>Profil Saya</span>

                </a>

            </li>

        </ul>

    </div>

    <!-- =========================
         Footer Sidebar
    ========================== -->

    <div>

        <ul>

            <li>

                <a href="#"

                   class="logout-link"

                   onclick="confirmLogout('../auth/logout.php'); return false;">

                    <i class="fa-solid fa-right-from-bracket"></i>

                    <span>Logout</span>

                </a>

            </li>

        </ul>

        <div class="sidebar-footer">

            <strong>

                TaskCampus

            </strong>

            <br>

            <small>

                Version 1.0

            </small>

        </div>

    </div>

</div>