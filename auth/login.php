<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | TaskCampus</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/login.css">

</head>

<body>

    <!-- Background Decoration -->
    <div class="bg-circle circle1"></div>
    <div class="bg-circle circle2"></div>

    <!-- Navbar -->
    <nav class="navbar">

        <div class="logo">

            <i class="fa-solid fa-book"></i>

            <span>TaskCampus</span>

        </div>

    </nav>

    <!-- Login Container -->

    <section class="login-section">

        <div class="login-card">

            <h2>Selamat Datang Kembali! 👋</h2>

            <p class="subtitle">

                Masuk untuk melanjutkan ke akun Anda

            </p>

            <form action="proses_login.php" method="POST">

                <!-- Email -->

                <div class="input-box">

                    <label>Email</label>

                    <div class="input-group">

                        <i class="fa-regular fa-envelope"></i>

                        <input
                            type="email"
                            name="email"
                            placeholder="Masukkan email Anda"
                            required>

                    </div>

                </div>

                <!-- Password -->

                <div class="input-box">

                    <label>Password</label>

                    <div class="input-group">

                        <i class="fa-solid fa-lock"></i>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password Anda"
                            required>

                        <i
                            class="fa-regular fa-eye togglePassword"
                            id="togglePassword"></i>

                    </div>

                </div>

                <div class="login-option">

                    <label>

                        <input type="checkbox">

                        Ingat saya

                    </label>

                    <a href="#">

                        Lupa password?

                    </a>

                </div>

                <button type="submit">

                    Login

                </button>

            </form>

            <div class="register">

                Belum punya akun?

                <a href="register.php">

                    Daftar sekarang

                </a>

            </div>

        </div>

        <footer>

            © 2026 TaskCampus. Semua hak dilindungi.

        </footer>

    </section>

    <script src="../assets/js/login.js"></script>

</body>

</html>