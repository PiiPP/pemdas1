<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bloom Heaven</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Playfair+Display:ital,wght@1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body bgcolor="FFFFFF" id="home">
<nav class="main-navbar">
    <div class="nav-top-container">
        <a href="../landingpage/index.php" class="navbar-brand">
            <span class="brand-text">Bloom Heaven</span>
        </a>

        <input type="checkbox" id="navbar-toggle-check" class="nav-toggle-check">
        <label for="navbar-toggle-check" class="nav-hamburger-btn">
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
        </label>

        <ul class="navbar-links-menu">
            <li><a href="../landingpage/index.php" class="nav-link-item active">Beranda</a></li>
            <li><a href="../Kategoriproduk/index.php" class="nav-link-item">Produk</a></li>
            <li><a href="../about/index.php" class="nav-link-item">Tentang</a></li>
            <li><a href="../kontak/index.php" class="nav-link-item">Kontak</a></li>
        </ul>

        <div class="navbar-utils-actions">
    
    <?php if (isset($_SESSION['login_user'])): ?>
        <a href="../login/logout.php" class="util-action-item" title="Keluar (<?= $_SESSION['login_user']; ?>)">
            <i class="fas fa-sign-out-alt"></i> Keluar
        </a>
    <?php else: ?>
        <a href="../login/login.php" class="util-action-item" title="Masuk / Daftar">
            <i class="far fa-user"></i> Masuk
        </a>
    <?php endif; ?>

</div>
    </div>
</nav>
</body>
</html>