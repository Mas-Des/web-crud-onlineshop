<?php
session_start();
include "../config/database.php";

if (isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit;
}

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = md5($_POST['password']);

    $q = mysqli_query($conn,
        "SELECT * FROM admins 
         WHERE username='$user' AND password='$pass'"
    );

    if (mysqli_num_rows($q) == 1) {
        $_SESSION['admin'] = true;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin | Komputer Shop</title>

    <!-- CSS LOGIN -->
    <link rel="stylesheet" href="assets/css/admin-login.css">
</head>
<body>

<div class="login-wrapper">

    <!-- LEFT SIDE -->
    <div class="login-left">
        <div class="brand">
            <h1>KOMPUTER SHOP</h1>
            <p>Admin Panel</p>
        </div>

        <div class="tagline">
            <h3>Kelola Data Kursus & Peserta</h3>
            <p>
                Masuk sebagai administrator untuk mengelola
                data peserta, kursus, dan laporan pendaftaran.
            </p>
        </div>
    </div>

    <!-- RIGHT SIDE -->
    <div class="login-right">
        <div class="login-card">

            <h2>Login Admin</h2>
            <p class="subtitle">Silakan masuk untuk melanjutkan</p>

            <?php if (isset($error)): ?>
                <div class="alert">
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label>Username</label>
                    <input type="text"
                           name="username"
                           placeholder="Masukkan username"
                           required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password"
                           name="password"
                           placeholder="Masukkan password"
                           required>
                </div>

                <button type="submit" name="login" class="btn-login">
                    Masuk
                </button>

            </form>

            <div class="footer-text">
                © <?= date('Y') ?> Komputer Shop
            </div>

        </div>
    </div>

</div>

</body>
</html>
