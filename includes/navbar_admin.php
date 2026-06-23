<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$nama = $_SESSION['nama'] ?? "Administrator";

date_default_timezone_set('Asia/Jakarta');

$tanggal = date('d F Y');
?>

<div class="navbar">

    <!-- ===========================
         LEFT
    ============================ -->

    <div class="navbar-left">

        <h2>Dashboard Admin</h2>

        <small>

            Selamat datang kembali 👋

        </small>

    </div>

    <!-- ===========================
         RIGHT
    ============================ -->

    <div class="navbar-right">

        <!-- Tanggal & Jam -->

        <div class="navbar-date">

            <i class="fa-regular fa-calendar-days"></i>

            <span><?= $tanggal; ?></span>

            <span class="divider">|</span>

            <i class="fa-regular fa-clock"></i>

            <span id="clock"></span>

        </div>

        <!-- Notifikasi -->

        <div class="notification">

            <i class="fa-regular fa-bell"></i>

            <span class="notification-dot"></span>

        </div>

        <!-- Profil -->

        <div class="admin-info">

            <div class="admin-text">

                <strong>

                    <?= htmlspecialchars($nama); ?>

                </strong>

                <span>

                    Administrator

                </span>

            </div>

            <div class="admin-avatar">

                <i class="fa-solid fa-user-shield"></i>

            </div>

        </div>

    </div>

</div>

<script>

function updateClock(){

    const now = new Date();

    let h = String(now.getHours()).padStart(2,'0');

    let m = String(now.getMinutes()).padStart(2,'0');

    let s = String(now.getSeconds()).padStart(2,'0');

    document.getElementById("clock").innerHTML = h + ":" + m + ":" + s;

}

setInterval(updateClock,1000);

updateClock();

</script>