<?php

include "../config/koneksi.php";

$nama = htmlspecialchars(trim($_POST['nama']));
$email = htmlspecialchars(trim($_POST['email']));
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];

/* ===============================
   VALIDASI KONFIRMASI PASSWORD
================================ */

if($password != $confirm){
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

    title:'Registrasi Gagal',

    text:'Konfirmasi password tidak sama.',

    confirmButtonColor:'#2563EB',

    confirmButtonText:'Coba Lagi'

}).then(()=>{

    window.location='register.php';

});

</script>

</body>
</html>

<?php
exit;
}

/* ===============================
   CEK EMAIL
================================ */

$cek = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

if(mysqli_num_rows($cek)>0){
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

    title:'Email Sudah Digunakan',

    text:'Silakan gunakan email yang berbeda.',

    confirmButtonColor:'#F59E0B',

    confirmButtonText:'Kembali'

}).then(()=>{

    window.location='register.php';

});

</script>

</body>
</html>

<?php
exit;
}

/* ===============================
   SIMPAN USER
================================ */

$passwordHash = password_hash($password,PASSWORD_DEFAULT);

mysqli_query($conn,"INSERT INTO users(nama,email,password)

VALUES(

'$nama',

'$email',

'$passwordHash'

)");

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

    title:'Registrasi Berhasil',

    text:'Akun berhasil dibuat. Silakan login.',

    confirmButtonColor:'#2563EB',

    confirmButtonText:'Login Sekarang'

}).then(()=>{

    window.location='login.php';

});

</script>

</body>
</html>