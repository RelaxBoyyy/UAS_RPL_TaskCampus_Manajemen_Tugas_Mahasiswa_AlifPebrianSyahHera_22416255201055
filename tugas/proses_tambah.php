<?php

session_start();

include "../config/koneksi.php";

// Cek apakah user sudah login
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['id'];

$mata_kuliah = htmlspecialchars(trim($_POST['mata_kuliah']));
$judul_tugas = htmlspecialchars(trim($_POST['judul_tugas']));
$deskripsi = htmlspecialchars(trim($_POST['deskripsi']));
$deadline = $_POST['deadline'];

$query = mysqli_query($conn, "INSERT INTO tugas(

user_id,

mata_kuliah,

judul_tugas,

deskripsi,

deadline

)

VALUES(

'$user_id',

'$mata_kuliah',

'$judul_tugas',

'$deskripsi',

'$deadline'

)");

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

    text:'Tugas berhasil ditambahkan.',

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

    text:'Terjadi kesalahan saat menyimpan data.',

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