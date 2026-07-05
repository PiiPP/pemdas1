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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body bgcolor="FFFAF0" id="home">


    <?php include '../navbar/navbar.php'; ?>

<!-- ================= 1. HERO SECTION (ABOUT US) ================= -->
   <section class="about-premium-section">
    <div class="about-premium-container">
        
        <div class="about-content-side">
            <span class="about-tagline">ABOUT US</span>
            <h1 class="about-main-title">Tentang Bloom Heaven</h1>
            
            <h2 class="about-sub-quote">"Making every moment happier with flowers."</h2>
            
            <p class="about-description">
                Bloom Heaven hadir untuk memberikan kebahagiaan melalui rangkaian bunga segar yang dibuat dengan penuh cinta, untuk setiap momen spesial dalam hidupmu. Kami percaya bahwa setiap kelopak bunga mampu menyampaikan pesan yang tak terucapkan.
            </p>
            
            <div class="about-features-grid">
                
                <div class="about-feature-item">
                    <div class="about-feature-icon">
                        <i class="fas fa-spa"></i>
                    </div>
                    <div class="about-feature-text">
                        <h3>Bunga Segar</h3>
                        <p>Pilihan Terbaik</p>
                    </div>
                </div>

                <div class="about-feature-item">
                    <div class="about-feature-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <div class="about-feature-text">
                        <h3>Dibuat Dengan Cinta</h3>
                        <p>Penuh Dedikasi</p>
                    </div>
                </div>

                <div class="about-feature-item">
                    <div class="about-feature-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <div class="about-feature-text">
                        <h3>Pengiriman Cepat</h3>
                        <p>Aman & Tepat Waktu</p>
                    </div>
                </div>

            </div>
        </div>

        <div class="about-image-side">
            <div class="arch-image-wrapper">
                <img src="path-ke-gambar-bunga-kamu.png" alt="Bloom Heaven Illustration">
            </div>
        </div>

    </div>
</section>

    <!-- ================= 2. OUR STORY SECTION ================= -->
    <!-- ================= SECTION OUR STORY PREMIUM ================= -->
<section class="story-premium-section">
    <div class="story-premium-container">
        
        <!-- SISI KIRI: WADAH GAMBAR DENGAN BADGE -->
        <div class="story-image-side">
            <img src="https://xstore.8theme.com/elementor3/plants-store/wp-content/uploads/sites/8/2024/09/2.jpg" alt="Bloom Heaven Ambience">
            <div class="story-badge-overlay">Bloom Heaven</div>
        </div>

        <!-- SISI KANAN: KONTEN TEKS CERITA -->
        <div class="story-text-side">
            <h2 class="story-title">Our Story</h2>
            <div class="story-line-accent"></div>
            
            <p class="story-paragraph">
                Perjalanan <strong>Bloom Heaven</strong> dimulai dari sebuah mimpi sederhana di sudut kota kecil. Didorong oleh kecintaan yang mendalam terhadap alam dan keyakinan bahwa bunga memiliki bahasa tersendiri, kami memulai langkah pertama kami untuk merangkai kisah lewat keindahan kelopak bunga. Bagi kami, bunga bukan sekadar pajangan, melainkan sebuah jembatan emosi yang mampu mewakili perasaan terindah manusia.
            </p>
            
            <p class="story-paragraph">
                Melihat betapa berartinya kehadiran sebuah buket bunga dalam momen-momen krusial kehidupan—mulai dari air mata kebahagiaan di hari kelulusan, debaran hangat di hari pernikahan, hingga ungkapan simpati yang menenangkan—kami berkomitmen untuk mendirikan Bloom Heaven sebagai tempat di mana kebahagiaan itu dirajut dengan penuh ketelitian dan kasih sayang.
            </p>

            <p class="story-paragraph">
                Kini, didukung oleh para petani lokal terbaik dan dedikasi dari florist berbakat kami, Bloom Heaven terus tumbuh mengiringi setiap tawa, kejutan, dan pesan cinta Anda. Kami tidak hanya mengirimkan rangkaian bunga segar, kami mengantarkan sepenggal surga kecil untuk melengkapi momen paling berharga dalam hidup Anda.
            </p>
        </div>

    </div>
</section>
    <?php include '../footer/footer.php'; ?>
</body>
</html>