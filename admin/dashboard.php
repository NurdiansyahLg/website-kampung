<?php
require_once '../config.php';
requireLogin();

// Get dashboard statistics
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total_news FROM news WHERE status = 'published'");
    $totalNews = $stmt->fetch()['total_news'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total_gallery FROM gallery WHERE status = 'active'");
    $totalGallery = $stmt->fetch()['total_gallery'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total_messages FROM contact_messages WHERE status = 'unread'");
    $unreadMessages = $stmt->fetch()['total_messages'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total_all_messages FROM contact_messages");
    $totalMessages = $stmt->fetch()['total_all_messages'];
    
    // Recent news
    $recentNews = getNews(5);
    
    // Recent messages
    $stmt = $pdo->prepare("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5");
    $stmt->execute();
    $recentMessages = $stmt->fetchAll();
    
} catch(PDOException $e) {
    $totalNews = $totalGallery = $unreadMessages = $totalMessages = 0;
    $recentNews = $recentMessages = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Website Kampung</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <h3><i class="fas fa-home"></i> Admin Panel</h3>
            </div>
            <ul class="sidebar-menu">
                <li class="active">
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
                        <?php if ($unreadMessages > 0): ?>
                            <span class="badge"><?php echo $unreadMessages; ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li>
                    <a href="settings.php">
                        <i class="fas fa-cog"></i> Pengaturan
                    </a>
                </li>
                <li>
                    <a href="../index.php" target="_blank">
                        <i class="fas fa-external-link-alt"></i> Lihat Website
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
                    <h1>Dashboard</h1>
                    <p>Selamat datang, <?php echo $_SESSION['admin_name']; ?>!</p>
                </div>
                <div class="header-right">
                    <span class="current-time" id="currentTime"></span>
                </div>
            </header>

            <!-- Dashboard Content -->
            <div class="dashboard-content">
                <!-- Statistics Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $totalNews; ?></h3>
                            <p>Berita Aktif</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-images"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $totalGallery; ?></h3>
                            <p>Foto Galeri</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $unreadMessages; ?></h3>
                            <p>Pesan Belum Dibaca</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $totalMessages; ?></h3>
                            <p>Total Pesan</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Content -->
                <div class="dashboard-grid">
                    <!-- Recent News -->
                    <div class="dashboard-card">
                        <div class="card-header">
                            <h3><i class="fas fa-newspaper"></i> Berita Terbaru</h3>
                            <a href="news.php" class="btn btn-sm btn-primary">Kelola Semua</a>
                        </div>
                        <div class="card-content">
                            <?php if (empty($recentNews)): ?>
                                <p class="no-data">Belum ada berita</p>
                            <?php else: ?>
                                <?php foreach ($recentNews as $news): ?>
                                    <div class="recent-item">
                                        <div class="item-info">
                                            <h4><?php echo htmlspecialchars($news['title']); ?></h4>
                                            <p><?php echo truncateText($news['excerpt'], 80); ?></p>
                                            <small class="text-muted">
                                                <i class="fas fa-calendar"></i> <?php echo formatDate($news['created_at']); ?>
                                            </small>
                                        </div>
                                        <div class="item-actions">
                                            <a href="news-edit.php?id=<?php echo $news['id']; ?>" class="btn btn-sm btn-outline">Edit</a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Recent Messages -->
                    <div class="dashboard-card">
                        <div class="card-header">
                            <h3><i class="fas fa-envelope"></i> Pesan Terbaru</h3>
                            <a href="messages.php" class="btn btn-sm btn-primary">Lihat Semua</a>
                        </div>
                        <div class="card-content">
                            <?php if (empty($recentMessages)): ?>
                                <p class="no-data">Belum ada pesan</p>
                            <?php else: ?>
                                <?php foreach ($recentMessages as $message): ?>
                                    <div class="recent-item">
                                        <div class="item-info">
                                            <h4><?php echo htmlspecialchars($message['name']); ?></h4>
                                            <p><strong><?php echo htmlspecialchars($message['subject']); ?></strong></p>
                                            <p><?php echo truncateText($message['message'], 60); ?></p>
                                            <small class="text-muted">
                                                <i class="fas fa-calendar"></i> <?php echo formatDate($message['created_at']); ?>
                                                <?php if ($message['status'] == 'unread'): ?>
                                                    <span class="status-unread">Belum dibaca</span>
                                                <?php endif; ?>
                                            </small>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3><i class="fas fa-bolt"></i> Aksi Cepat</h3>
                    </div>
                    <div class="card-content">
                        <div class="quick-actions">
                            <a href="news-add.php" class="quick-action">
                                <i class="fas fa-plus"></i>
                                <span>Tambah Berita</span>
                            </a>
                            <a href="gallery-add.php" class="quick-action">
                                <i class="fas fa-image"></i>
                                <span>Upload Foto</span>
                            </a>
                            <a href="settings.php" class="quick-action">
                                <i class="fas fa-edit"></i>
                                <span>Edit Konten</span>
                            </a>
                            <a href="../index.php" target="_blank" class="quick-action">
                                <i class="fas fa-eye"></i>
                                <span>Preview Website</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Update current time
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleString('id-ID', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
            document.getElementById('currentTime').textContent = timeString;
        }
        
        updateTime();
        setInterval(updateTime, 1000);
    </script>
</body>
</html>