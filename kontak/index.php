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

<body bgcolor="FFFFFF" id="home">

    <?php include '../navbar/navbar.php'; ?>

    <section class="contact-hero-section">
    <div class="contact-hero-container">
        <div class="contact-hero-left">
            <span class="sub-title-contact">HUBUNGI KAMI</span>
            <h1 class="main-title-contact">Kami Senang<br>Mendengar dari Anda</h1>
            <div class="divider-leaf-contact">
                <span class="line-contact"></span>
                <span class="leaf-icon-contact">💚</span>
                <span class="line-contact"></span>
            </div>
            <p class="tagline-contact">Punya pertanyaan, butuh bantuan, atau ingin memesan bouquet spesial? Jangan ragu untuk menghubungi kami. Tim Bloom Heaven siap membantu Anda!</p>
        </div>
        <div class="contact-hero-right">
            <img src="image/contact-bouquet.png" alt="Bloom Heaven Bouquet" class="hero-bouquet-img">
        </div>
    </div>
</section>

<section class="contact-info-cards-section">
    <div class="info-cards-container">
        <div class="info-card">
            <div class="info-card-icon">
                <i class="fas fa-phone-alt"></i>
            </div>
            <div class="info-card-content">
                <h4>Telepon / WhatsApp</h4>
                <p class="info-highlight">0812-3456-7890</p>
                <p class="info-sub">Senin - Minggu, 08.00 - 20.00</p>
            </div>
        </div>
        <div class="info-card">
            <div class="info-card-icon">
                <i class="far fa-envelope"></i>
            </div>
            <div class="info-card-content">
                <h4>Email</h4>
                <p class="info-highlight">hello@bloomheaven.com</p>
                <p class="info-sub">Kami akan membalas secepat mungkin</p>
            </div>
        </div>
        <div class="info-card">
            <div class="info-card-icon">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <div class="info-card-content">
                <h4>Alamat Toko</h4>
                <p class="info-desc">Jl. Kemang Raya No. 25<br>Jakarta Selatan 12730</p>
                <a href="#" class="map-link">Google Maps <i class="fas fa-external-link-alt"></i></a>
            </div>
        </div>
        <div class="info-card">
            <div class="info-card-icon">
                <i class="fab fa-instagram"></i>
            </div>
            <div class="info-card-content">
                <h4>Instagram</h4>
                <p class="info-highlight">@bloomheaven.flower</p>
                <p class="info-sub">Ikuti kami untuk inspirasi bouquet terbaru!</p>
            </div>
        </div>
    </div>
</section>

<section class="main-contact-section">
    <div class="main-contact-container">
        
        <div class="contact-form-wrapper">
            <h2>Kirim Pesan</h2>
            <div class="form-title-divider">💚</div>
            <p class="form-instruction">Isi formulir di bawah ini dan kami akan segera menghubungi Anda.</p>
            
            <form action="" method="POST" class="bloom-form">
                <div class="form-row-two">
                    <div class="form-group-item">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" placeholder="Masukkan nama lengkap Anda" required>
                    </div>
                    <div class="form-group-item">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="Masukkan email Anda" required>
                    </div>
                </div>
                
                <div class="form-group-item">
                    <label>Nomor WhatsApp</label>
                    <input type="text" name="whatsapp" placeholder="Masukkan nomor WhatsApp Anda" required>
                </div>
                
                <div class="form-group-item">
                    <label>Subjek</label>
                    <select name="subjek" required>
                        <option value="" disabled selected>Pilih subjek</option>
                        <option value="Tanya Produk">Tanya Produk</option>
                        <option value="Custom Bouquet">Custom Bouquet</option>
                        <option value="Komplain/Saran">Komplain / Saran</option>
                    </select>
                </div>
                
                <div class="form-group-item">
                    <label>Pesan</label>
                    <textarea name="pesan" rows="5" placeholder="Tulis pesan Anda di sini..." required></textarea>
                </div>
                
                <button type="submit" class="btn-submit-contact">
                    <i class="far fa-paper-plane"></i> Kirim Pesan
                </button>
            </form>
        </div>

        <div class="contact-map-wrapper">
            <h2>Lokasi Kami</h2>
            <div class="form-title-divider">💚</div>
            <p class="form-instruction">Temukan toko kami dengan mudah.</p>
            
            <div class="map-box-display">
                <img src="image/map-placeholder.jpg" alt="Peta Lokasi Bloom Heaven" class="static-map-img">
                <div class="map-floating-card">
                    <h5>Bloom Heaven Flower Shop</h5>
                    <p>Jl. Kemang Raya No. 25,<br>Jakarta Selatan 12730</p>
                    <a href="#">Lihat di Google Maps <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            
            <div class="store-facilities-grid">
                <div class="facility-item">
                    <span class="facility-icon">🚗</span>
                    <div class="facility-text">
                        <p>Parkir tersedia di depan toko atau di area sekitar.</p>
                    </div>
                </div>
                <div class="facility-item">
                    <span class="facility-icon">🏪</span>
                    <div class="facility-text">
                        <h5>Buka Setiap Hari</h5>
                        <p>08.00 - 20.00 WIB</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<div class="value-bar-container">
    <div class="value-item">
        <span class="v-icon">💐</span>
        <div>
            <h4>Bunga Segar Berkualitas</h4>
            <p>Dari petani pilihan terbaik</p>
        </div>
    </div>
    <div class="value-item">
        <span class="v-icon">🚚</span>
        <div>
            <h4>Pengiriman Cepat</h4>
            <p>Sampai di hari yang sama</p>
        </div>
    </div>
    <div class="value-item">
        <span class="v-icon">📦</span>
        <div>
            <h4>Packing Aman & Rapi</h4>
            <p>Dikemas dengan hati-hati</p>
        </div>
    </div>
    <div class="value-item">
        <span class="v-icon">💖</span>
        <div>
            <h4>100% Kepuasan</h4>
            <p>Garansi kepuasan pelanggan</p>
        </div>
    </div>
</div>
    <?php include '../footer/footer.php'; ?>
</body>
</html>