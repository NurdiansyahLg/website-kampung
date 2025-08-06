<?php
require_once 'config.php';

// Get dynamic content from database
$siteSettings = [];
$settingKeys = ['site_name', 'site_description', 'contact_address', 'contact_phone', 'contact_email', 
                'hero_title', 'hero_subtitle', 'about_title', 'about_content'];

foreach ($settingKeys as $key) {
    $siteSettings[$key] = getSetting($key, '');
}

// Get latest news
$latestNews = getNews(3, 'published');

// Get gallery images
$galleryImages = getGallery(6, 'active');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($siteSettings['site_name'] ?: 'Website Kampung'); ?> - Beranda</title>
    <meta name="description" content="<?php echo htmlspecialchars($siteSettings['site_description']); ?>">
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="navbar">
            <div class="nav-container">
                <div class="nav-logo">
                    <h2><i class="fas fa-home"></i> <?php echo htmlspecialchars($siteSettings['site_name'] ?: 'Kampung Kita'); ?></h2>
                </div>
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="#home" class="nav-link">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a href="#tentang" class="nav-link">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a href="#berita" class="nav-link">Berita</a>
                    </li>
                    <li class="nav-item">
                        <a href="#galeri" class="nav-link">Galeri</a>
                    </li>
                    <li class="nav-item">
                        <a href="#kontak" class="nav-link">Kontak</a>
                    </li>
                    <li class="nav-item">
                        <a href="admin/login.php" class="nav-link" style="color: #ffd700;">
                            <i class="fas fa-user-shield"></i> Admin
                        </a>
                    </li>
                </ul>
                <div class="nav-toggle" id="mobile-menu">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </div>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-container">
            <div class="hero-content">
                <h1><?php echo htmlspecialchars($siteSettings['hero_title'] ?: 'Selamat Datang di Kampung Kita'); ?></h1>
                <p><?php echo htmlspecialchars($siteSettings['hero_subtitle'] ?: 'Kampung yang damai, sejahtera, dan penuh kebersamaan'); ?></p>
                <a href="#tentang" class="btn-primary">Pelajari Lebih Lanjut</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="tentang" class="about">
        <div class="container">
            <div class="section-header">
                <h2><?php echo htmlspecialchars($siteSettings['about_title'] ?: 'Tentang Kampung Kita'); ?></h2>
                <p>Mengenal lebih dekat kampung yang kaya akan tradisi dan budaya</p>
            </div>
            <div class="about-content">
                <div class="about-text">
                    <h3>Sejarah Kampung</h3>
                    <?php if ($siteSettings['about_content']): ?>
                        <div><?php echo $siteSettings['about_content']; ?></div>
                    <?php else: ?>
                        <p>Kampung ini telah berdiri sejak tahun 1800-an dan memiliki sejarah yang panjang. Dengan penduduk yang ramah dan gotong royong yang masih kental, kampung ini menjadi contoh kehidupan masyarakat yang harmonis.</p>
                    <?php endif; ?>
                    
                    <h3>Visi & Misi</h3>
                    <ul>
                        <li><strong>Visi:</strong> Menjadi kampung yang maju, sejahtera, dan berbudaya</li>
                        <li><strong>Misi:</strong> Meningkatkan kesejahteraan masyarakat melalui pembangunan yang berkelanjutan</li>
                    </ul>
                </div>
                <div class="about-stats">
                    <div class="stat-item">
                        <i class="fas fa-users"></i>
                        <h3>500+</h3>
                        <p>Penduduk</p>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-home"></i>
                        <h3>150+</h3>
                        <p>Rumah</p>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-tree"></i>
                        <h3>80%</h3>
                        <p>Area Hijau</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- News Section -->
    <section id="berita" class="news">
        <div class="container">
            <div class="section-header">
                <h2>Berita Terkini</h2>
                <p>Informasi terbaru dari kampung kita</p>
            </div>
            <div class="news-grid">
                <?php if (empty($latestNews)): ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: #666;">
                        <i class="fas fa-newspaper" style="font-size: 3rem; margin-bottom: 1rem; color: #ccc;"></i>
                        <p>Belum ada berita terbaru.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($latestNews as $news): ?>
                        <article class="news-card">
                            <div class="news-image">
                                <?php if ($news['image']): ?>
                                    <img src="admin/uploads/news/<?php echo $news['image']; ?>" alt="<?php echo htmlspecialchars($news['title']); ?>">
                                <?php else: ?>
                                    <div style="height: 200px; background: linear-gradient(45deg, #f0f0f0, #e0e0e0); display: flex; align-items: center; justify-content: center; color: #666;">
                                        <i class="fas fa-newspaper" style="font-size: 2rem;"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="news-content">
                                <span class="news-date"><?php echo formatDate($news['created_at']); ?></span>
                                <h3><?php echo htmlspecialchars($news['title']); ?></h3>
                                <p><?php echo htmlspecialchars($news['excerpt'] ?: truncateText(strip_tags($news['content']), 120)); ?></p>
                                <a href="news-detail.php?id=<?php echo $news['id']; ?>" class="read-more">Baca Selengkapnya</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="galeri" class="gallery">
        <div class="container">
            <div class="section-header">
                <h2>Galeri Kampung</h2>
                <p>Dokumentasi kegiatan dan keindahan kampung</p>
            </div>
            <div class="gallery-grid">
                <?php if (empty($galleryImages)): ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: #666;">
                        <i class="fas fa-images" style="font-size: 3rem; margin-bottom: 1rem; color: #ccc;"></i>
                        <p>Belum ada foto di galeri.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($galleryImages as $gallery): ?>
                        <div class="gallery-item">
                            <img src="uploads/gallery/<?php echo $gallery['image']; ?>" alt="<?php echo htmlspecialchars($gallery['alt_text']); ?>">
                            <div class="gallery-overlay">
                                <i class="fas fa-search-plus"></i>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="kontak" class="contact">
        <div class="container">
            <div class="section-header">
                <h2>Hubungi Kami</h2>
                <p>Jangan ragu untuk menghubungi kami</p>
            </div>
            <div class="contact-content">
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h3>Alamat</h3>
                            <p><?php echo nl2br(htmlspecialchars($siteSettings['contact_address'] ?: 'Jl. Kampung Damai No. 123\nDesa Sejahtera, Kec. Harmoni\nKab. Tenteram 12345')); ?></p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <h3>Telepon</h3>
                            <p><?php echo htmlspecialchars($siteSettings['contact_phone'] ?: '(021) 1234-5678'); ?></p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h3>Email</h3>
                            <p><?php echo htmlspecialchars($siteSettings['contact_email'] ?: 'info@kampungkita.id'); ?></p>
                        </div>
                    </div>
                </div>
                <div class="contact-form">
                    <form action="contact.php" method="POST">
                        <div class="form-group">
                            <input type="text" id="name" name="name" placeholder="Nama Lengkap" required>
                        </div>
                        <div class="form-group">
                            <input type="email" id="email" name="email" placeholder="Email" required>
                        </div>
                        <div class="form-group">
                            <input type="text" id="subject" name="subject" placeholder="Subjek" required>
                        </div>
                        <div class="form-group">
                            <textarea id="message" name="message" rows="5" placeholder="Pesan Anda" required></textarea>
                        </div>
                        <button type="submit" class="btn-primary">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><i class="fas fa-home"></i> <?php echo htmlspecialchars($siteSettings['site_name'] ?: 'Kampung Kita'); ?></h3>
                    <p><?php echo htmlspecialchars($siteSettings['site_description'] ?: 'Website resmi kampung yang menghubungkan seluruh warga dalam satu platform digital.'); ?></p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h3>Menu Utama</h3>
                    <ul>
                        <li><a href="#home">Beranda</a></li>
                        <li><a href="#tentang">Tentang</a></li>
                        <li><a href="#berita">Berita</a></li>
                        <li><a href="#galeri">Galeri</a></li>
                        <li><a href="#kontak">Kontak</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Informasi</h3>
                    <ul>
                        <li><a href="#">Struktur Organisasi</a></li>
                        <li><a href="#">Program Kerja</a></li>
                        <li><a href="#">Pengumuman</a></li>
                        <li><a href="#">Dokumentasi</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Kontak Info</h3>
                    <div class="contact-info-footer">
                        <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($siteSettings['contact_address'] ?: 'Jl. Kampung Damai No. 123'); ?></p>
                        <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($siteSettings['contact_phone'] ?: '(021) 1234-5678'); ?></p>
                        <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($siteSettings['contact_email'] ?: 'info@kampungkita.id'); ?></p>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($siteSettings['site_name'] ?: 'Kampung Kita'); ?>. Semua hak cipta dilindungi.</p>
            </div>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>