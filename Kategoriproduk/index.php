<?php session_start(); ?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bloom Heaven</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Playfair+Display:ital,wght@1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="../navbar/style.css">
    <link rel="stylesheet" href="../footer/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

    <?php include '../navbar/navbar.php'; ?>

    <div class="category-banner">
        <div class="banner-content">
            <h1> Kategori Produk </h1>
            <p>Temukan bouquet dan rangkaian bunga terbaik untuk setiap momen spesialmu.</p>
        </div>
    </div>

    <div class="category-layout-container">
        
        <input type="radio" id="all" name="category-filter" checked>
        <input type="radio" id="bouquet" name="category-filter">
        <input type="radio" id="meja" name="category-filter">
        <input type="radio" id="standing" name="category-filter">
        <input type="radio" id="box" name="category-filter">
        
        <input type="radio" id="birthday" name="category-filter">
        <input type="radio" id="anniversary" name="category-filter">
        <input type="radio" id="graduation" name="category-filter">
        <input type="radio" id="wedding" name="category-filter">
        

        
        <aside class="filter-sidebar">
            <div class="filter-group">
                <h3>Kategori</h3>
                <ul class="filter-list">
                    <li><label for="all"><span class="icon"></span> Semua Produk</label></li>
                    <li><label for="bouquet"><span class="icon"></span> Buket Bunga</label></li>
                    <li><label for="meja"><span class="icon"></span> Table Flowers</label></li>
                    <li><label for="standing"><span class="icon"></span> Standing Flower</label></li>
                </ul>
            </div>


            <div class="filter-group">
                <h3>Momen</h3>
                <ul class="filter-list select-momen-list">
                    <li><label for="birthday"> Ulang Tahun</label></li>
                    <li><label for="anniversary"> Anniversary</label></li>
                    <li><label for="graduation"> Wisuda</label></li>
                    <li><label for="wedding"> Wedding</label></li>
                </ul>
            </div>
        </aside>

        <main class="product-content-area">
            <div class="category-product-grid">
                <div class="cat-prod-card p-meja">
                    <img src="https://www.whitebloom.co.id/wp-content/uploads/2025/12/Sunshine-Bloom.webp" alt="Bunga">
                    <div class="cat-prod-info">
                        <h3>Table Flowers</h3>
                        <p class="cat-price">Rp 500.000 - 750.000</p>
                        <a href="daftar_produk.php?kategori=meja" class="btn-add-cart">Lihat Koleksi</a>
                    </div>
                </div>

                <div class="cat-prod-card p-standing">
                    <img src="https://www.whitebloom.co.id/wp-content/uploads/2025/12/Devotion-Standing-Flower-Arrangements.webp" alt="Bunga">
                    <div class="cat-prod-info">
                        <h3>Standing Flowers</h3>
                        <p class="cat-price">Rp 1.900.000 - 2.700.000</p>
                        <a href="daftar_produk.php?kategori=standing" class="btn-add-cart">Lihat Koleksi</a>
                    </div>
                </div>

                <div class="cat-prod-card p-bouquet">
                    <img src="https://www.whitebloom.co.id/wp-content/uploads/2026/01/Maison-Buket-Mawar-Merah-600x600.webp" alt="Bunga">
                    <div class="cat-prod-info">
                        <h3>Buket</h3>
                        <p class="cat-price">Rp 500.000 - 1.500.000</p>
                        <a href="daftar_produk.php?kategori=buket" class="btn-add-cart">Lihat Koleksi</a>
                    </div>
                </div>

                <div class="cat-prod-card m-wedding">
                    <img src="https://www.whitebloom.co.id/wp-content/uploads/2026/01/Solar-Rose-Hand-Bouquet.webp" alt="Bunga">
                    <div class="cat-prod-info">
                        <h3>Wedding</h3>
                        <p class="cat-price">Rp 450.000 - 1.500.000</p>
                        <a href="daftar_produk.php?kategori=wedding" class="btn-add-cart">Lihat Koleksi</a>
                    </div>
                </div>

                <div class="cat-prod-card m-birthday ">
                    <img src="https://www.whitebloom.co.id/wp-content/uploads/2026/02/Sunny-Congratulations-Bouquet-600x600.webp" alt="Bunga">
                    <div class="cat-prod-info">
                        <h3>Ulang Tahun</h3>
                        <p class="cat-price">Rp 500.000 - 970.000</p>
                        <a href="daftar_produk.php?kategori=birthday" class="btn-add-cart">Lihat Koleksi</a>
                    </div>
                </div>

                <div class="cat-prod-card m-anniversary">
                    <img src="https://www.whitebloom.co.id/wp-content/uploads/2026/01/Ivory-Buket-Mawar-Pink.webp" alt="Bunga">
                    <div class="cat-prod-info">
                        <h3>Anniversary</h3>
                        <p class="cat-price">Rp 450.000 - 650.000</p>
                        <a href="daftar_produk.php?kategori=anniversary" class="btn-add-cart">Lihat Koleksi</a>
                    </div>
                </div>

                <div class="cat-prod-card m-graduation" data-price="450000">
                    <img src="https://www.whitebloom.co.id/wp-content/uploads/2026/02/Blooming-Bouquet%E2%80%8B-600x600.webp" alt="Bunga">
                    <div class="cat-prod-info">
                        <h3>Graduation</h3>
                        <p class="cat-price">Rp 450.000 - 950.000</p>
                        <a href="daftar_produk.php?kategori=graduation" class="btn-add-cart">Lihat Koleksi</a>
                    </div>
                </div>

            </div>
        </main>
    </div>
    <?php include '../footer/footer.php'; ?>
</body>
</html>