<?php
require_once '../config.php';
requireLogin();

$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $settings = [
        'site_name' => sanitize($_POST['site_name']),
        'site_description' => sanitize($_POST['site_description']),
        'contact_address' => sanitize($_POST['contact_address']),
        'contact_phone' => sanitize($_POST['contact_phone']),
        'contact_email' => sanitize($_POST['contact_email']),
        'hero_title' => sanitize($_POST['hero_title']),
        'hero_subtitle' => sanitize($_POST['hero_subtitle']),
        'about_title' => sanitize($_POST['about_title']),
        'about_content' => $_POST['about_content'] // Don't sanitize as it may contain HTML
    ];
    
    try {
        foreach ($settings as $key => $value) {
            setSetting($key, $value);
        }
        $success = 'Pengaturan berhasil disimpan!';
    } catch(Exception $e) {
        $error = 'Gagal menyimpan pengaturan: ' . $e->getMessage();
    }
}

// Get current settings
$currentSettings = [];
$settingKeys = ['site_name', 'site_description', 'contact_address', 'contact_phone', 'contact_email', 
                'hero_title', 'hero_subtitle', 'about_title', 'about_content'];

foreach ($settingKeys as $key) {
    $currentSettings[$key] = getSetting($key);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Website - Admin Panel</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin-style.css">
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <h3><i class="fas fa-home"></i> Admin Panel</h3>
            </div>
            <ul class="sidebar-menu">
                <li>
                    <a href="dashboard.php">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="news.php">
                        <i class="fas fa-newspaper"></i> Kelola Berita
                    </a>
                </li>
                <li>
                    <a href="gallery.php">
                        <i class="fas fa-images"></i> Kelola Galeri
                    </a>
                </li>
                <li>
                    <a href="messages.php">
                        <i class="fas fa-envelope"></i> Pesan Kontak
                    </a>
                </li>
                <li class="active">
                    <a href="settings.php">
                        <i class="fas fa-cog"></i> Pengaturan
                    </a>
                </li>
                <li>
                    <a href="logout.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <header class="content-header">
                <div class="header-left">
                    <h1>Pengaturan Website</h1>
                    <p>Kelola informasi dan konten website kampung</p>
                </div>
                <div class="header-right">
                    <a href="../index.php" target="_blank" class="btn btn-outline">
                        <i class="fas fa-external-link-alt"></i> Preview Website
                    </a>
                </div>
            </header>

            <!-- Content -->
            <div class="dashboard-content">
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="dashboard-grid">
                        <!-- Basic Information -->
                        <div class="dashboard-card">
                            <div class="card-header">
                                <h3><i class="fas fa-info-circle"></i> Informasi Dasar</h3>
                            </div>
                            <div class="card-content">
                                <div class="form-group">
                                    <label for="site_name">
                                        <i class="fas fa-home"></i> Nama Website/Kampung
                                    </label>
                                    <input type="text" id="site_name" name="site_name" class="form-control" 
                                           value="<?php echo htmlspecialchars($currentSettings['site_name']); ?>" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="site_description">
                                        <i class="fas fa-align-left"></i> Deskripsi Website
                                    </label>
                                    <textarea id="site_description" name="site_description" class="form-control" rows="3"><?php echo htmlspecialchars($currentSettings['site_description']); ?></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <div class="dashboard-card">
                            <div class="card-header">
                                <h3><i class="fas fa-address-book"></i> Informasi Kontak</h3>
                            </div>
                            <div class="card-content">
                                <div class="form-group">
                                    <label for="contact_address">
                                        <i class="fas fa-map-marker-alt"></i> Alamat
                                    </label>
                                    <textarea id="contact_address" name="contact_address" class="form-control" rows="3"><?php echo htmlspecialchars($currentSettings['contact_address']); ?></textarea>
                                </div>
                                
                                <div class="form-group">
                                    <label for="contact_phone">
                                        <i class="fas fa-phone"></i> Nomor Telepon
                                    </label>
                                    <input type="text" id="contact_phone" name="contact_phone" class="form-control" 
                                           value="<?php echo htmlspecialchars($currentSettings['contact_phone']); ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="contact_email">
                                        <i class="fas fa-envelope"></i> Email
                                    </label>
                                    <input type="email" id="contact_email" name="contact_email" class="form-control" 
                                           value="<?php echo htmlspecialchars($currentSettings['contact_email']); ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hero Section -->
                    <div class="dashboard-card">
                        <div class="card-header">
                            <h3><i class="fas fa-image"></i> Hero Section (Banner Utama)</h3>
                        </div>
                        <div class="card-content">
                            <div class="form-group">
                                <label for="hero_title">
                                    <i class="fas fa-heading"></i> Judul Hero
                                </label>
                                <input type="text" id="hero_title" name="hero_title" class="form-control" 
                                       value="<?php echo htmlspecialchars($currentSettings['hero_title']); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="hero_subtitle">
                                    <i class="fas fa-align-center"></i> Subjudul Hero
                                </label>
                                <input type="text" id="hero_subtitle" name="hero_subtitle" class="form-control" 
                                       value="<?php echo htmlspecialchars($currentSettings['hero_subtitle']); ?>">
                            </div>
                        </div>
                    </div>

                    <!-- About Section -->
                    <div class="dashboard-card">
                        <div class="card-header">
                            <h3><i class="fas fa-users"></i> Section Tentang Kampung</h3>
                        </div>
                        <div class="card-content">
                            <div class="form-group">
                                <label for="about_title">
                                    <i class="fas fa-heading"></i> Judul Section Tentang
                                </label>
                                <input type="text" id="about_title" name="about_title" class="form-control" 
                                       value="<?php echo htmlspecialchars($currentSettings['about_title']); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="about_content">
                                    <i class="fas fa-edit"></i> Konten Tentang Kampung
                                </label>
                                <textarea id="about_content" name="about_content" class="form-control"><?php echo htmlspecialchars($currentSettings['about_content']); ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Save Button -->
                    <div class="dashboard-card">
                        <div class="card-content">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <p><strong>Catatan:</strong> Perubahan akan langsung terlihat di website setelah disimpan.</p>
                                </div>
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-save"></i> Simpan Pengaturan
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Initialize TinyMCE for about content
        tinymce.init({
            selector: '#about_content',
            height: 300,
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'charmap', 'preview',
                'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'insertdatetime', 'help', 'wordcount'
            ],
            toolbar: 'undo redo | blocks | bold italic | alignleft aligncenter alignright | bullist numlist | removeformat | help',
            content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif; font-size: 14px; }',
            language: 'id',
            menubar: false,
            branding: false
        });

        // Auto-save draft every 30 seconds
        let autoSaveTimer;
        function startAutoSave() {
            autoSaveTimer = setInterval(function() {
                // You can implement auto-save functionality here
                console.log('Auto-save triggered');
            }, 30000);
        }

        // Start auto-save when page loads
        document.addEventListener('DOMContentLoaded', function() {
            startAutoSave();
        });

        // Clear auto-save when form is submitted
        document.querySelector('form').addEventListener('submit', function() {
            clearInterval(autoSaveTimer);
        });
    </script>
</body>
</html>