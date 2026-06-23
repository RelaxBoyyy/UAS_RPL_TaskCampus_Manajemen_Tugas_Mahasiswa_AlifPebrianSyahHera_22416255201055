<?php

session_start();

include "../config/koneksi.php";

// ===============================
// Cek Session Login
// ===============================

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_SESSION['id'];

$password_lama = $_POST['password_lama'];
$password_baru = $_POST['password_baru'];
$konfirmasi = $_POST['konfirmasi'];

// ===============================
// Ambil Data User
// ===============================

$query = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
$user = mysqli_fetch_assoc($query);

// ===============================
// Validasi Password Lama
// ===============================

if (!password_verify($password_lama, $user['password'])) {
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

    icon:'error',

    title:'Password Salah',

    text:'Password lama yang Anda masukkan tidak sesuai.',

    confirmButtonColor:'#EF4444',

    confirmButtonText:'Coba Lagi'

}).then(()=>{

    history.back();

});

</script>

</body>

</html>

<?php
exit;
}

// ===============================
// Validasi Konfirmasi Password
// ===============================

if ($password_baru != $konfirmasi) {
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

    icon:'warning',

    title:'Konfirmasi Tidak Cocok',

    text:'Konfirmasi password baru tidak sesuai.',

    confirmButtonColor:'#F59E0B',

    confirmButtonText:'Perbaiki'

}).then(()=>{

    history.back();

});

</script>

</body>

</html>

<?php
exit;
}

// ===============================
// Update Password
// ===============================

$passwordHash = password_hash($password_baru, PASSWORD_DEFAULT);

$update = mysqli_query($conn, "

UPDATE users

SET password='$passwordHash'

WHERE id='$id'

");

if($update){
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

    icon:'success',

    title:'Berhasil',

    text:'Password berhasil diperbarui.',

    confirmButtonColor:'#2563EB',

    confirmButtonText:'Kembali ke Profil'

}).then(()=>{

    window.location='profil.php';

});

</script>

</body>

</html>

<?php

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

    icon:'error',

    title:'Gagal',

    text:'Terjadi kesalahan saat mengubah password.',

    confirmButtonColor:'#EF4444',

    confirmButtonText:'Kembali'

}).then(()=>{

    history.back();

});

</script>

</body>

</html>

<?php
}
?>