<?php
require_once '../config.php';
requireLogin();

// Get all news with pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

try {
    // Get total count
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM news");
    $totalNews = $stmt->fetch()['total'];
    $totalPages = ceil($totalNews / $limit);
    
    // Get news with pagination
    $stmt = $pdo->prepare("SELECT n.*, u.full_name as author_name
                          FROM news n
                          LEFT JOIN admin_users u ON n.author_id = u.id
                          ORDER BY n.created_at DESC
                          LIMIT $limit OFFSET $offset");
    $stmt->execute();
    $newsList = $stmt->fetchAll();
    
} catch(PDOException $e) {
    $newsList = [];
    $totalPages = 1;
    $totalNews = 0;
}

// Handle delete
if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    try {
        // Get image filename before deleting
        $stmt = $pdo->prepare("SELECT image FROM news WHERE id = ?");
        $stmt->execute([$deleteId]);
        $news = $stmt->fetch();
        
        // Delete the record
        $stmt = $pdo->prepare("DELETE FROM news WHERE id = ?");
        $stmt->execute([$deleteId]);
        
        // Delete image file if exists
        if ($news && $news['image']) {
            deleteImage($news['image'], 'uploads/news/');
        }
        
        redirect('news.php?success=deleted');
    } catch(PDOException $e) {
        redirect('news.php?error=delete_failed');
    }
}

$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Berita - Admin Panel</title>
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
                <li>
                    <a href="dashboard.php">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li class="active">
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
                <li>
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
                    <h1>Kelola Berita</h1>
                    <p>Tambah, edit, dan hapus berita kampung</p>
                </div>
                <div class="header-right">
                    <a href="news-add.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Berita
                    </a>
                </div>
            </header>

            <!-- Content -->
            <div class="dashboard-content">
                <?php if ($success == 'deleted'): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> Berita berhasil dihapus!
                    </div>
                <?php elseif ($error == 'delete_failed'): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> Gagal menghapus berita!
                    </div>
                <?php endif; ?>

                <div class="dashboard-card">
                    <div class="card-header">
                        <h3><i class="fas fa-list"></i> Daftar Berita (<?php echo $totalNews; ?> total)</h3>
                        <div style="display: flex; gap: 1rem;">
                            <select onchange="filterByStatus(this.value)" class="form-control" style="width: auto;">
                                <option value="">Semua Status</option>
                                <option value="published">Dipublikasi</option>
                                <option value="draft">Draft</option>
                            </select>
                        </div>
                    </div>
                    <div class="card-content" style="padding: 0;">
                        <?php if (empty($newsList)): ?>
                            <div class="no-data">
                                <i class="fas fa-newspaper" style="font-size: 3rem; margin-bottom: 1rem; color: #ccc;"></i>
                                <p>Belum ada berita. <a href="news-add.php">Tambah berita pertama</a></p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th width="60">Gambar</th>
                                            <th>Judul</th>
                                            <th width="120">Penulis</th>
                                            <th width="100">Status</th>
                                            <th width="140">Tanggal</th>
                                            <th width="120">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($newsList as $news): ?>
                                            <tr>
                                                <td>
                                                    <?php if ($news['image']): ?>
                                                        <img src="../uploads/news/<?php echo $news['image']; ?>" 
                                                             alt="<?php echo htmlspecialchars($news['title']); ?>"
                                                             style="width: 50px; height: 40px; object-fit: cover; border-radius: 5px;">
                                                    <?php else: ?>
                                                        <div style="width: 50px; height: 40px; background: #f8f9fa; border-radius: 5px; display: flex; align-items: center; justify-content: center;">
                                                            <i class="fas fa-image" style="color: #ccc;"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($news['title']); ?></strong>
                                                    <?php if ($news['excerpt']): ?>
                                                        <br><small class="text-muted"><?php echo truncateText($news['excerpt'], 60); ?></small>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo htmlspecialchars($news['author_name']); ?></td>
                                                <td>
                                                    <span class="status-badge status-<?php echo $news['status']; ?>">
                                                        <?php echo $news['status'] == 'published' ? 'Dipublikasi' : 'Draft'; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <small><?php echo formatDate($news['created_at']); ?></small>
                                                </td>
                                                <td>
                                                    <div style="display: flex; gap: 0.25rem;">
                                                        <a href="news-edit.php?id=<?php echo $news['id']; ?>" 
                                                           class="btn btn-sm btn-outline" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <a href="news-preview.php?id=<?php echo $news['id']; ?>" 
                                                           class="btn btn-sm btn-outline" title="Preview" target="_blank">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="?delete=<?php echo $news['id']; ?>" 
                                                           class="btn btn-sm btn-danger" title="Hapus"
                                                           onclick="return confirm('Yakin ingin menghapus berita ini?')">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Pagination -->
                            <?php if ($totalPages > 1): ?>
                                <div class="pagination">
                                    <?php if ($page > 1): ?>
                                        <a href="?page=<?php echo $page - 1; ?>">&laquo; Sebelumnya</a>
                                    <?php endif; ?>
                                    
                                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                        <?php if ($i == $page): ?>
                                            <span class="current"><?php echo $i; ?></span>
                                        <?php else: ?>
                                            <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                    
                                    <?php if ($page < $totalPages): ?>
                                        <a href="?page=<?php echo $page + 1; ?>">Selanjutnya &raquo;</a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function filterByStatus(status) {
            const url = new URL(window.location);
            if (status) {
                url.searchParams.set('status', status);
            } else {
                url.searchParams.delete('status');
            }
            url.searchParams.delete('page'); // Reset to first page
            window.location = url;
        }
        
        // Auto-refresh every 30 seconds for real-time updates
        setTimeout(function() {
            window.location.reload();
        }, 30000);
    </script>
</body>
</html>