<?php
session_start();
require 'koneksi.php';

if (isset($_SESSION['id_pengguna'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM pengguna WHERE email='$email'");
    if (mysqli_num_rows($query) === 1) {
        $row = mysqli_fetch_assoc($query);

        // Mendukung password biasa ('12345') maupun password_hash()
        if ($password === $row['password'] || md5($password) === $row['password'] || password_verify($password, $row['password'])) {
            $_SESSION['id_pengguna'] = $row['id_pengguna'];
            $_SESSION['nama']        = $row['nama'];
            $_SESSION['peran']       = $row['peran'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Email atau password salah!";
        }
    } else {
        $error = "Email atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Udukku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="app-wrapper">
    <div class="header-top">
        <div class="header-brand">
            <img src="assets/Logo Udukku.png" alt="Logo Udukku" class="header-logo">
            <div class="header-text">
                <h1>Udukku</h1>
                <p>Manajemen Usaha Lebih Mudah</p>
            </div>
        </div>
    </div>

    <div class="container" style="margin-top: 10px;">
        <div class="card">
            <h2 style="margin-bottom: 4px; font-size: 1.25rem;">Selamat datang!</h2>
            <p style="font-size: 0.82rem; color: #6b7280; margin-bottom: 20px;">Masuk ke akun Udukku</p>

            <?php if ($error): ?>
                <div class="alert-error"><?= $error; ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Masukkan email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                </div>

                <button type="submit" name="login" class="btn-primary">LOGIN</button>
            </form>
        </div>
    </div>
</div>
<script src="app.js"></script>
</body>
</html>