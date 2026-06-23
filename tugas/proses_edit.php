<?php

session_start();

include "../config/koneksi.php";

// Cek apakah user sudah login
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_POST['id'];
$user = $_SESSION['id'];

$mata = mysqli_real_escape_string($conn, $_POST['mata_kuliah']);
$judul = mysqli_real_escape_string($conn, $_POST['judul_tugas']);
$desk = mysqli_real_escape_string($conn, $_POST['deskripsi']);
$deadline = $_POST['deadline'];

// Update data tugas
$query = mysqli_query($conn, "

UPDATE tugas

SET

mata_kuliah='$mata',

judul_tugas='$judul',

deskripsi='$desk',

deadline='$deadline'

WHERE

id='$id'

AND

user_id='$user'

");

if($query){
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

    text:'Data tugas berhasil diperbarui.',

    confirmButtonColor:'#2563EB',

    confirmButtonText:'Lihat Daftar Tugas'

}).then(()=>{

    window.location='daftar_tugas.php';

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

    text:'Terjadi kesalahan saat memperbarui data.',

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