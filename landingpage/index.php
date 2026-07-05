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

     <section class="hero">
        <div class="hero-content">
            <h1>Fresh Flower For Every Moment</h1>
            <p>Kami menyediakan bunga segar dan berkualitas untuk setiap momen spesial Anda.</p>
            <a href="../Kategoriproduk/index.php" class="btn-hero">Collections</a>
            <a href="https://api.whatsapp.com/send?phone=6282184533017&text=Halo%20Bloom%20Heaven,%20saya%20sedang%20mencari%20rangkaian%20bunga%20tapi%20bingung%20yang%20cocok%20untuk%20acara%20saya.%20Boleh%20bantu%20berikan%20rekomendasi%20terbaik%20beserta%20harganya?"" class="btn-hero">Order Bucket</a>
        </div>
    </section>

    <section class="features-section">
        <div class="features-container">
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-truck"></i></div>
                <div class="feature-text">
                    <h3>Pengiriman Hari yang Sama</h3>
                    <p>Pesan sebelum jam 12.00, bunga sampai di hari yang sama.</p>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-spa"></i></div>
                <div class="feature-text">
                    <h3>100% Bunga Segar</h3>
                    <p>Dipetik langsung dari petani lokal berkualitas tinggi.</p>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-headset"></i></div>
                <div class="feature-text">
                    <h3>Layanan Pelanggan</h3>
                    <p>Konsultasi gratis rangkaian bunga lewat tim ahli kami.</p>
                </div>
            </div>
        </div>
    </section>


    <section class="bloom-category-section">
        <div class="bloom-category-container">
            
            <h2 class="bloom-category-title">PILIH BUNGA DARI TOKO ONLINE KAMI</h2>
            <div class="bloom-category-grid">
                
                <div class="bloom-category-card">
                    <h3>Bunga Meja</h3>
                    <div class="bloom-category-img-wrapper">
                        <img src="https://www.whitebloom.co.id/wp-content/uploads/2025/12/Sunshine-Bloom.webp" alt="Koleksi Bunga Meja">
                    </div>
                    <a href="../Kategoriproduk/daftar_produk.php?kategori=meja" class="bloom-btn-collection">Lihat Koleksi</a>
                </div>

                <div class="bloom-category-card">
                    <h3>Standing Flower</h3>
                    <div class="bloom-category-img-wrapper">
                        <img src="https://www.whitebloom.co.id/wp-content/uploads/2025/12/Devotion-Standing-Flower-Arrangements.webp" alt="Koleksi Standing Flower">
                    </div>
                    <a href="../Kategoriproduk/daftar_produk.php?kategori=standing" class="bloom-btn-collection">Lihat Koleksi</a>
                </div>

                <div class="bloom-category-card">
                    <h3>Buket Bunga</h3>
                    <div class="bloom-category-img-wrapper">
                        <img src="https://www.whitebloom.co.id/wp-content/uploads/2025/12/Pink-Rose-Bouquet.webp" alt="Koleksi Buket Bunga">
                    </div>
                    <a href="../Kategoriproduk/daftar_produk.php?kategori=bouquet" class="bloom-btn-collection">Lihat Koleksi</a>
                </div>

                <div class="bloom-category-card">
                    <h3>Wedding</h3>
                    <div class="bloom-category-img-wrapper">
                        <img src="https://www.whitebloom.co.id/wp-content/uploads/2026/01/Maison-Buket-Mawar-Merah-600x600.webp" alt="Koleksi wedding">
                    </div>
                    <a href="../Kategoriproduk/daftar_produk.php?kategori=wedding" class="bloom-btn-collection">Lihat Koleksi</a>
                </div>

            </div>
        </div>
    </section>


<section class="bestseller-section">
    
    <div class="section-header">
        <h2>PRODUK BEST SELLER</h2>
        <a href="../Kategoriproduk/index.php" class="link-semua">Lihat Semua Produk &rarr;</a>
    </div>

    <div class="products-grid">
        
        <!-- Produk 1 (Bisa Diklik) -->
        <a href="../Kategoriproduk/detail.php?nama=Eterna+Rosa" class="product-card">
            <div class="product-img">
                <img src="https://www.whitebloom.co.id/wp-content/uploads/2026/02/Eterna-Rosa.webp" alt="Eterna Rosa">
            </div>
            <div class="product-info">
                <h3>Eterna Rosa</h3>
                <p class="price">Rp450,000</p>
            </div>
        </a>

        <!-- Produk 2 (Bisa Diklik) -->
        <a href="../Kategoriproduk/detail.php?nama=Blooming+Bouquet" class="product-card">
            <div class="product-img">
                <img src="https://www.whitebloom.co.id/wp-content/uploads/2026/02/Blooming-Bouquet%E2%80%8B-600x600.webp" alt="Blooming Bouquet">
            </div>
            <div class="product-info">
                <h3>Blooming Bouquet</h3>
                <p class="price">Rp900,000</p>
            </div>
        </a>

        <!-- Produk 3 (Bisa Diklik) -->
        <a href="../Kategoriproduk/detail.php?nama=Pink+Sunbeam" class="product-card">
            <div class="product-img">
                <img src="https://www.whitebloom.co.id/wp-content/uploads/2026/02/Pink-Sunbeam-600x600.webp" alt="Sunny Congratulations Bouquet">
            </div>
            <div class="product-info">
                <h3>Pink Sunbeam</h3>
                <p class="price">Rp650,000</p>
            </div>
        </a>

        <!-- Produk 4 (Bisa Diklik) -->
        <a href="../Kategoriproduk/detail.php?nama=Purple+Tulip+Bouquet" class="product-card">
            <div class="product-img">
                <img src="https://www.whitebloom.co.id/wp-content/uploads/2026/02/Purple-Tulip-Bouquet-600x600.webp" alt="Purple Tulip Bouquet">
            </div>
            <div class="product-info">
                <h3>Purple Tulip Bouquet</h3>
                <p class="price">Rp850,000</p>
            </div>
        </a>
        <a href="../Kategoriproduk/detail.php?nama=Sunny+Congratulations+Bouquet" class="product-card">
            <div class="product-img">
                <img src="https://www.whitebloom.co.id/wp-content/uploads/2026/02/Sunny-Congratulations-Bouquet-600x600.webp" alt="Purple Tulip Bouquet">
            </div>
            <div class="product-info">
                <h3>Sunny Congratulations Bouquet</h3>
                <p class="price">Rp850,000</p>
            </div>
        </a>

        <a href="../Kategoriproduk/detail.php?nama=Eternal+Love+Heart" class="product-card">
            <div class="product-img">
                <img src="https://www.whitebloom.co.id/wp-content/uploads/2026/02/Eternal-Love-Heart.webp" alt="Purple Tulip Bouquet">
            </div>
            <div class="product-info">
                <h3>Eternal Love Heart</h3>
                <p class="price">Rp2.500,000</p>
            </div>
        </a>

        <a href="../Kategoriproduk/detail.php?nama=Pretty+White+Rose" class="product-card">
            <div class="product-img">
                <img src="https://www.whitebloom.co.id/wp-content/uploads/2025/12/Pretty-White-Rose.webp" alt="Purple Tulip Bouquet">
            </div>
            <div class="product-info">
                <h3>Pretty White Rose</h3>
                <p class="price">Rp750,000</p>
            </div>
        </a>
        <a href="../Kategoriproduk/detail.php?nama=Beautiful+Anyelir" class="product-card">
            <div class="product-img">
                <img src="https://www.whitebloom.co.id/wp-content/uploads/2025/12/Beauty-Anyelir.webp" alt="Purple Tulip Bouquet">
            </div>
            <div class="product-info">
                <h3>Beauty Anyelir</h3>
                <p class="price">Rp750,000</p>
            </div>
        </a>
    </div>
</section>

    <section class="testi-section">
    <div class="testi-container">
        
        <h2 class="testi-title">Apa Kata Mereka?</h2>
        
        <div class="testi-grid">
            
            <div class="testi-card">
                <div class="testi-icon-box">
                    <i class="fas fa-quote-left"></i>
                </div>
                <p class="testi-comment">"Bunganya segar banget pas sampai! Adminnya juga sabar banget bantuin milih kombinasi warna buat buket wisuda adik saya."</p>
                <div class="testi-user-info">
                    <span class="testi-author">Amanda R.</span>
                    <span class="testi-status">Pembeli Terverifikasi</span>
                </div>
            </div>

            <div class="testi-card">
                <div class="testi-icon-box">
                    <i class="fas fa-quote-left"></i>
                </div>
                <p class="testi-comment">"Pengiriman super cepat dan packing-nya aman banget jadi bunganya gak ada yang rontok di jalan. Sangat recommended untuk kado dadakan!"</p>
                <div class="testi-user-info">
                    <span class="testi-author">Dimas S.</span>
                    <span class="testi-status">Pembeli Terverifikasi</span>
                </div>
            </div>

            <div class="testi-card">
                <div class="testi-icon-box">
                    <i class="fas fa-quote-left"></i>
                </div>
                <p class="testi-comment">"Pesan hampers bunga meja untuk kado grand opening toko temen, hasilnya mewah dan harganya sangat bersahabat dibanding toko lain."</p>
                <div class="testi-user-info">
                    <span class="testi-author">Citra K.</span>
                    <span class="testi-status">Pembeli Terverifikasi</span>
                </div>
            </div>
        </div>
    </div>
    </section>
    
        <?php include '../footer/footer.php'; ?>

</body>
</html>