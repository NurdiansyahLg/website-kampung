<?php
// contact.php - Simple contact form handler
// This file handles form submissions from the contact form

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate input data
    $name = filter_var(trim($_POST["name"]), FILTER_SANITIZE_STRING);
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $subject = filter_var(trim($_POST["subject"]), FILTER_SANITIZE_STRING);
    $message = filter_var(trim($_POST["message"]), FILTER_SANITIZE_STRING);
    
    // Validation
    $errors = array();
    
    if (empty($name)) {
        $errors[] = "Nama harus diisi";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email tidak valid";
    }
    
    if (empty($subject)) {
        $errors[] = "Subjek harus diisi";
    }
    
    if (empty($message)) {
        $errors[] = "Pesan harus diisi";
    }
    
    // If no errors, process the form
    if (empty($errors)) {
        // Email configuration
        $to = "admin@kampungkita.id"; // Ganti dengan email admin
        $email_subject = "Pesan dari Website: " . $subject;
        
        // Email content
        $email_body = "Anda menerima pesan baru dari website kampung.\n\n";
        $email_body .= "Nama: $name\n";
        $email_body .= "Email: $email\n";
        $email_body .= "Subjek: $subject\n\n";
        $email_body .= "Pesan:\n$message\n";
        
        // Email headers
        $headers = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();
        
        // Send email (uncomment when ready to use)
        // if (mail($to, $email_subject, $email_body, $headers)) {
        //     $success_message = "Terima kasih! Pesan Anda telah terkirim.";
        // } else {
        //     $error_message = "Maaf, terjadi kesalahan. Silakan coba lagi.";
        // }
        
        // For demo purposes, just show success message
        $success_message = "Terima kasih! Pesan Anda telah terkirim.";
        
        // Save to file (optional - for backup)
        $log_entry = date('Y-m-d H:i:s') . " - Nama: $name, Email: $email, Subjek: $subject\n";
        file_put_contents('contact_messages.log', $log_entry, FILE_APPEND | LOCK_EX);
        
    } else {
        $error_message = implode(", ", $errors);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - Website Kampung</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="navbar">
            <div class="nav-container">
                <div class="nav-logo">
                    <h2><i class="fas fa-home"></i> Kampung Kita</h2>
                </div>
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="index.php" class="nav-link">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php#tentang" class="nav-link">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php#berita" class="nav-link">Berita</a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php#galeri" class="nav-link">Galeri</a>
                    </li>
                    <li class="nav-item">
                        <a href="#kontak" class="nav-link">Kontak</a>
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

    <!-- Contact Section -->
    <section id="kontak" class="contact" style="margin-top: 80px;">
        <div class="container">
            <div class="section-header">
                <h2>Hubungi Kami</h2>
                <p>Jangan ragu untuk menghubungi kami</p>
            </div>
            
            <?php if (isset($success_message)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $success_message; ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($error_message)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>
            
            <div class="contact-content">
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h3>Alamat</h3>
                            <p>Jl. Kampung Damai No. 123<br>Desa Sejahtera, Kec. Harmoni<br>Kab. Tenteram 12345</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <h3>Telepon</h3>
                            <p>(021) 1234-5678</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h3>Email</h3>
                            <p>info@kampungkita.id</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <h3>Jam Pelayanan</h3>
                            <p>Senin - Jumat: 08:00 - 16:00<br>Sabtu: 08:00 - 12:00<br>Minggu: Tutup</p>
                        </div>
                    </div>
                </div>
                <div class="contact-form">
                    <form method="POST" action="contact.php">
                        <div class="form-group">
                            <input type="text" id="name" name="name" placeholder="Nama Lengkap" required 
                                   value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <input type="email" id="email" name="email" placeholder="Email" required
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <input type="text" id="subject" name="subject" placeholder="Subjek" required
                                   value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <textarea id="message" name="message" rows="5" placeholder="Pesan Anda" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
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
                    <h3><i class="fas fa-home"></i> Kampung Kita</h3>
                    <p>Website resmi kampung yang menghubungkan seluruh warga dalam satu platform digital.</p>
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
                        <li><a href="index.php">Beranda</a></li>
                        <li><a href="index.php#tentang">Tentang</a></li>
                        <li><a href="index.php#berita">Berita</a></li>
                        <li><a href="index.php#galeri">Galeri</a></li>
                        <li><a href="contact.php">Kontak</a></li>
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
                        <p><i class="fas fa-map-marker-alt"></i> Jl. Kampung Damai No. 123</p>
                        <p><i class="fas fa-phone"></i> (021) 1234-5678</p>
                        <p><i class="fas fa-envelope"></i> info@kampungkita.id</p>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Kampung Kita. Semua hak cipta dilindungi.</p>
            </div>
        </div>
    </footer>

    <script src="js/script.js"></script>
    
    <style>
        .alert {
            padding: 15px;
            margin: 20px 0;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .alert i {
            font-size: 1.2rem;
        }
    </style>
</body>
</html>