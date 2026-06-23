<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">

    <!-- ==========================
         SIDEBAR TOP
    =========================== -->
    <div>

        <!-- Logo -->
        <div class="logo">

            <i class="fa-solid fa-user-shield"></i>

            <span>TaskCampus</span>

        </div>

        <!-- Profil Admin -->
        <div class="sidebar-user">

            <div class="avatar">

                <i class="fa-solid fa-user-shield"></i>

            </div>

            <h4>

                <?= htmlspecialchars($_SESSION['nama']); ?>

            </h4>

            <p>

                <?= htmlspecialchars($_SESSION['email']); ?>

            </p>

            <span class="role-badge">

                <i class="fa-solid fa-crown"></i>

                Administrator

            </span>

        </div>

        <!-- Judul Menu -->
        <div class="menu-title">

            Menu Admin

        </div>

        <!-- Menu -->
        <ul class="menu-list">

            <li class="<?= ($currentPage == 'dashboard.php') ? 'active' : ''; ?>">

                <a href="../admin/dashboard.php" title="Dashboard">

                    <i class="fa-solid fa-gauge-high"></i>

                    <span>Dashboard</span>

                </a>

            </li>

            <li class="<?= ($currentPage == 'data_mahasiswa.php') ? 'active' : ''; ?>">

                <a href="../admin/data_mahasiswa.php" title="Data Mahasiswa">

                    <i class="fa-solid fa-user-graduate"></i>

                    <span>Data Mahasiswa</span>

                </a>

            </li>

            <li class="<?= ($currentPage == 'data_tugas.php') ? 'active' : ''; ?>">

                <a href="../admin/data_tugas.php" title="Data Tugas">

                    <i class="fa-solid fa-list-check"></i>

                    <span>Data Tugas</span>

                </a>

            </li>

            <li class="<?= ($currentPage == 'profil_admin.php') ? 'active' : ''; ?>">

                <a href="../admin/profil_admin.php" title="Profil">

                    <i class="fa-solid fa-user"></i>

                    <span>Profil</span>

                </a>

            </li>

        </ul>

    </div>

    <!-- ==========================
         SIDEBAR BOTTOM
    =========================== -->

    <div>

        <ul class="menu-list">

            <li>

                <a href="../auth/logout.php"

                   class="logout-link"

                   onclick="return confirm('Yakin ingin logout?')">

                    <i class="fa-solid fa-right-from-bracket"></i>

                    <span>Logout</span>

                </a>

            </li>

        </ul>

        <div class="sidebar-footer">

            <strong>TaskCampus Admin</strong>

            <br>

            <small>Version 1.0</small>

        </div>

    </div>

</div>