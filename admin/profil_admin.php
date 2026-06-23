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

$idAdmin = $_SESSION['id'];

$notif = "";
$notifType = "";

/* ===================================
   UPDATE PROFIL
=================================== */

if (isset($_POST['update_profil'])) {

    $nama  = htmlspecialchars(trim($_POST['nama']));
    $email = htmlspecialchars(trim($_POST['email']));

    $cekEmail = mysqli_query($conn,"
    SELECT id
    FROM users
    WHERE email='$email'
    AND id != '$idAdmin'
    ");

    if(mysqli_num_rows($cekEmail) > 0){

        $notif = "Email sudah digunakan pengguna lain.";
        $notifType = "error";

    }else{

        $update = mysqli_query($conn,"
        UPDATE users
        SET
        nama='$nama',
        email='$email'
        WHERE id='$idAdmin'
        ");

        if($update){

            $_SESSION['nama'] = $nama;
            $_SESSION['email'] = $email;

            $notif = "Profil berhasil diperbarui.";
            $notifType = "success";

        }else{

            $notif = "Gagal memperbarui profil.";
            $notifType = "error";

        }

    }

}

/* ===================================
   UPDATE PASSWORD
=================================== */

if (isset($_POST['update_password'])) {

    $passwordLama = $_POST['password_lama'];
    $passwordBaru = $_POST['password_baru'];
    $konfirmasi   = $_POST['konfirmasi_password'];

    $admin = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT *
    FROM users
    WHERE id='$idAdmin'
    "));

    if (!password_verify($passwordLama, $admin['password'])) {

        $notif = "Password lama tidak sesuai.";
        $notifType = "error";

    } elseif ($passwordBaru != $konfirmasi) {

        $notif = "Konfirmasi password tidak cocok.";
        $notifType = "error";

    } elseif (strlen($passwordBaru) < 6) {

        $notif = "Password minimal 6 karakter.";
        $notifType = "error";

    } else {

        $hash = password_hash($passwordBaru, PASSWORD_DEFAULT);

        $updatePass = mysqli_query($conn,"
        UPDATE users
        SET password='$hash'
        WHERE id='$idAdmin'
        ");

        if($updatePass){

            $notif = "Password berhasil diperbarui.";
            $notifType = "success";

        }else{

            $notif = "Gagal memperbarui password.";
            $notifType = "error";

        }

    }

}

/* ===================================
   DATA ADMIN
=================================== */

$admin = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM users
WHERE id='$idAdmin'
"));



?>
<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Profil Admin</title>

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

<i class="fa-solid fa-user-shield"></i>

Profil Admin

</h2>

<p>

Kelola informasi akun administrator.

</p>

</div>

<?php if($notif != ""): ?>

<div class="alert-message <?= $notifType; ?>">

    <i class="fa-solid fa-circle-info"></i>

    <?= $notif; ?>

</div>

<?php endif; ?>

<div class="profile-grid">

    <!-- INFORMASI PROFIL -->

    <div class="form-card">

        <h3 class="profile-title">

            <i class="fa-solid fa-id-card"></i>

            Informasi Profil

        </h3>

        <div class="form-group">

            <label>Nama</label>

            <input
            type="text"
            value="<?= htmlspecialchars($admin['nama']); ?>"
            readonly>

        </div>

        <div class="form-group">

            <label>Email</label>

            <input
            type="text"
            value="<?= htmlspecialchars($admin['email']); ?>"
            readonly>

        </div>

        <div class="form-group">

            <label>Role</label>

            <input
            type="text"
            value="Administrator"
            readonly>

        </div>

        <div class="form-group">

            <label>Bergabung Sejak</label>

            <input
            type="text"
            value="<?= date('d F Y', strtotime($admin['created_at'])); ?>"
            readonly>

        </div>

    </div>

    <!-- EDIT PROFIL -->

    <div class="form-card">

        <h3 class="profile-title">

            <i class="fa-solid fa-user-pen"></i>

            Edit Profil

        </h3>

        <form method="POST">

            <div class="form-group">

                <label>Nama</label>

                <input
                type="text"
                name="nama"
                required
                value="<?= htmlspecialchars($admin['nama']); ?>">

            </div>

            <div class="form-group">

                <label>Email</label>

                <input
                type="email"
                name="email"
                required
                value="<?= htmlspecialchars($admin['email']); ?>">

            </div>

            <div class="button-group">

                <button
                type="submit"
                name="update_profil"
                class="btn-primary">

                    <i class="fa-solid fa-floppy-disk"></i>

                    Simpan Perubahan

                </button>

            </div>

        </form>

    </div>

</div>

<!-- GANTI PASSWORD -->

<div class="form-card">

    <h3 class="profile-title">

        <i class="fa-solid fa-key"></i>

        Ganti Password

    </h3>

    <form method="POST">

        <div class="form-group">

            <label>Password Lama</label>

            <input
            type="password"
            name="password_lama"
            required>

        </div>

        <div class="form-group">

            <label>Password Baru</label>

            <input
            type="password"
            name="password_baru"
            required>

        </div>

        <div class="form-group">

            <label>Konfirmasi Password Baru</label>

            <input
            type="password"
            name="konfirmasi_password"
            required>

        </div>

        <div class="button-group">

            <button
            type="submit"
            name="update_password"
            class="btn-primary">

                <i class="fa-solid fa-lock"></i>

                Perbarui Password

            </button>

        </div>

    </form>

</div>

</div>

</div>

</body>

</html>
