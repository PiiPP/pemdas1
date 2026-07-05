<?php
session_start();

// Jika di dalam session belum ada daftar pengguna, kita buatkan wadah kosongnya
if (!isset($_SESSION['daftar_pengguna'])) {
    $_SESSION['daftar_pengguna'] = [
        // Kita masukkan satu akun bawaan (default)
        "admin" => "bloom123"
    ];
}

$pesan_sukses = "";
$pesan_error = "";

// Cek jika tombol daftar diklik
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_baru = trim($_POST['username']);
    $pass_baru = trim($_POST['password']);

    // Validasi input tidak boleh kosong
    if (!empty($user_baru) && !empty($pass_baru)) {
        // Cek apakah username sudah pernah terdaftar atau belum
        if (array_key_exists($user_baru, $_SESSION['daftar_pengguna'])) {
            $pesan_error = "Username sudah digunakan, cari nama lain!";
        } else {
            // Masukkan data pengguna baru ke dalam session array
            $_SESSION['daftar_pengguna'][$user_baru] = $pass_baru;
            $pesan_sukses = "Akun berhasil dibuat! Silakan <a href='login.php' style='color: #1E3F20; font-weight: bold;'>Login di sini</a>.";
        }
    } else {
        $pesan_error = "Semua kolom pendaftaran wajib diisi!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun - Bloom Heaven</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>

<div class="login-container">
    <h2>Daftar Akun Baru</h2>

    <?php if (!empty($pesan_error)): ?>
        <div class="alert-danger"><?= $pesan_error; ?></div>
    <?php endif; ?>
    
    <?php if (!empty($pesan_sukses)): ?>
        <div class="alert-success" style="background-color: #e2ebe4; color: #1E3F20; padding: 12px; border-radius: 6px; font-size: 13px; margin-bottom: 20px; border: 1px solid #7D9482; text-align: center; font-weight: 600;"><?= $pesan_sukses; ?></div>
    <?php endif; ?>

    <form action="" method="POST" class="login-form">
        <div class="form-group">
            <label for="username">Username Baru</label>
            <input type="text" id="username" name="username" placeholder="Buat username Anda" required>
        </div>
        
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Buat password Anda" required>
        </div>
        
        <button type="submit" class="btn-login">Daftar Akun</button>
    </form>
    
    <p style="text-align: center; font-size: 12px; margin-top: 20px; font-family: 'Montserrat', sans-serif; color: #666;">
        Sudah punya akun? <a href="login.php" style="color: #4A6B51; text-decoration: none; font-weight: 600;">Masuk di sini</a>
    </p>
</div>

</body>
</html>