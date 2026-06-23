<?php
session_start();
include "../config/koneksi.php";

$email = htmlspecialchars(trim($_POST['email']));
$password = $_POST['password'];

// ===============================
// Cek Email
// ===============================

$query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

if(mysqli_num_rows($query) == 1){

    $user = mysqli_fetch_assoc($query);

    // ===============================
    // Verifikasi Password
    // ===============================

    if(password_verify($password, $user['password'])){

        // ===============================
        // Simpan Session
        // ===============================

        $_SESSION['login'] = true;
        $_SESSION['id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        // ===============================
        // Redirect Berdasarkan Role
        // ===============================

        if($user['role'] == "admin"){

            $redirect = "../admin/dashboard.php";

        }else{

            $redirect = "../dashboard/index.php";

        }

        ?>

        <!DOCTYPE html>
        <html lang="id">

        <head>

            <meta charset="UTF-8">

            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        </head>

        <body>

        <script>

        Swal.fire({

            icon: 'success',

            title: 'Login Berhasil',

            text: 'Selamat datang, <?= htmlspecialchars($user['nama']); ?> 👋',

            confirmButtonColor: '#2563EB',

            confirmButtonText: 'Masuk'

        }).then(() => {

            window.location = "<?= $redirect; ?>";

        });

        </script>

        </body>

        </html>

        <?php

        exit;

    }else{

        ?>

        <!DOCTYPE html>
        <html lang="id">

        <head>

            <meta charset="UTF-8">

            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        </head>

        <body>

        <script>

        Swal.fire({

            icon: 'error',

            title: 'Login Gagal',

            text: 'Password yang Anda masukkan salah.',

            confirmButtonColor: '#EF4444',

            confirmButtonText: 'Coba Lagi'

        }).then(() => {

            window.location = "login.php";

        });

        </script>

        </body>

        </html>

        <?php

    }

}else{

    ?>

    <!DOCTYPE html>
    <html lang="id">

    <head>

        <meta charset="UTF-8">

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    </head>

    <body>

    <script>

    Swal.fire({

        icon: 'warning',

        title: 'Email Tidak Ditemukan',

        text: 'Silakan periksa kembali email Anda.',

        confirmButtonColor: '#F59E0B',

        confirmButtonText: 'Kembali'

    }).then(() => {

        window.location = "login.php";

    });

    </script>

    </body>

    </html>

    <?php

}
?>