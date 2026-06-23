<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | TaskCampus</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/register.css">

</head>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="../assets/js/sweetalert.js"></script>

<body>

<div class="bg-circle circle1"></div>
<div class="bg-circle circle2"></div>

<nav class="navbar">

    <div class="logo">

        <i class="fa-solid fa-book"></i>

        <span>TaskCampus</span>

    </div>

</nav>

<section class="register-section">

<div class="register-card">

<h2>Buat Akun Baru ✨</h2>

<p class="subtitle">

Silakan lengkapi data di bawah ini

</p>

<form action="proses_register.php" method="POST">

<div class="input-box">

<label>Nama Lengkap</label>

<div class="input-group">

<i class="fa-regular fa-user"></i>

<input
type="text"
name="nama"
placeholder="Masukkan nama lengkap"
required>

</div>

</div>

<div class="input-box">

<label>Email</label>

<div class="input-group">

<i class="fa-regular fa-envelope"></i>

<input
type="email"
name="email"
placeholder="Masukkan email"
required>

</div>

</div>

<div class="input-box">

<label>Password</label>

<div class="input-group">

<i class="fa-solid fa-lock"></i>

<input
type="password"
id="password"
name="password"
placeholder="Masukkan password"
required>

<i
class="fa-regular fa-eye togglePassword"
id="togglePassword"></i>

</div>

</div>

<div class="input-box">

<label>Konfirmasi Password</label>

<div class="input-group">

<i class="fa-solid fa-lock"></i>

<input
type="password"
id="confirmPassword"
name="confirm_password"
placeholder="Ulangi password"
required>

<i
class="fa-regular fa-eye toggleConfirmPassword"
id="toggleConfirmPassword"></i>

</div>

</div>

<button type="submit">

Daftar

</button>

</form>

<div class="login-link">

Sudah punya akun?

<a href="login.php">

Login

</a>

</div>

</div>

<footer>

© 2026 TaskCampus. Semua hak dilindungi.

</footer>

</section>

<script src="../assets/js/register.js"></script>

</body>

</html>