<?php
session_start();

// Pastikan wadah akun di session sudah aktif
if (!isset($_SESSION['daftar_pengguna'])) {
    $_SESSION['daftar_pengguna'] = [
        "admin" => "bloom123"
    ];
}

if (isset($_SESSION['login_user'])) {
    header("Location: ../landingpage/index.php");
    exit;
}

$pesan_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input_user = trim($_POST['username']);
    $input_pass = trim($_POST['password']);

    // Cek apakah username ada di daftar session, dan pastikan password-nya cocok
    if (array_key_exists($input_user, $_SESSION['daftar_pengguna']) && $_SESSION['daftar_pengguna'][$input_user] === $input_pass) {
        $_SESSION['login_user'] = $input_user;
        header("Location: ../landingpage/index.php");
        exit;
    } else {
        $pesan_error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Bloom Heaven</title>
    <link rel="stylesheet" href="style.css">
<body>

<div class="login-container">
    <h2>Masuk ke Bloom Heaven</h2>

    <?php if (!empty($pesan_error)): ?>
        <div class="alert-danger"><?= $pesan_error; ?></div>
    <?php endif; ?>

    <form action="" method="POST" class="login-form">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Masukkan username" required>
        </div>
        
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password" required>
        </div>
        
        <button type="submit" class="btn-login">Masuk</button>
    </form>
    
    <p style="text-align: center; font-size: 12px; margin-top: 20px; font-family: 'Montserrat', sans-serif; color: #666;">
        Belum punya akun? <a href="register.php" style="color: #4A6B51; text-decoration: none; font-weight: 600;">Daftar di sini</a>
    </p>
</div>

</body>
</html>