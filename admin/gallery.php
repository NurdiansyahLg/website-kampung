<?php
require_once '../config.php';
requireLogin();

$message = '';
$error = '';

// Handle delete gallery item
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    try {
        // Get image filename before deleting
        $stmt = $pdo->prepare("SELECT image FROM gallery WHERE id = ?");
        $stmt->execute([$id]);
        $gallery = $stmt->fetch();
        
        if ($gallery) {
            // Delete from database
            $stmt = $pdo->prepare("DELETE FROM gallery WHERE id = ?");
            $stmt->execute([$id]);
            
            // Delete image file
            deleteImage($gallery['image'], 'uploads/gallery/');
            
            $message = 'Foto berhasil dihapus';
        }
    } catch(PDOException $e) {
        $error = 'Gagal menghapus foto';
    }
}

// Handle add new gallery item
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_gallery'])) {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $alt_text = sanitize($_POST['alt_text']);
    $sort_order = (int)$_POST['sort_order'];
    
    if (empty($title)) {
        $error = 'Judul harus diisi';
    } else {
        // Handle image upload
        $image_filename = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
            $image_filename = uploadImage($_FILES['image'], 'uploads/gallery/');
            if (!$image_filename) {
                $error = 'Gagal upload gambar';
            }
        } else {
            $error = 'Gambar harus diupload';
        }
        
        if (!$error && $image_filename) {
            try {
                $stmt = $pdo->prepare("INSERT INTO gallery (title, description, image, alt_text, sort_order) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$title, $description, $image_filename, $alt_text, $sort_order]);
                $message = 'Foto berhasil ditambahkan';
            } catch(PDOException $e) {
                $error = 'Gagal menyimpan foto';
                if ($image_filename) {
                    deleteImage($image_filename, 'uploads/gallery/');
                }
            }
        }
    }
}

// Handle update gallery item
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_gallery'])) {
    $id = (int)$_POST['id'];
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $alt_text = sanitize($_POST['alt_text']);
    $sort_order = (int)$_POST['sort_order'];
    $status = $_POST['status'];
    
    if (empty($title)) {
        $error = 'Judul harus diisi';
    } else {
        try {
            // Get current image
            $stmt = $pdo->prepare("SELECT image FROM gallery WHERE id = ?");
            $stmt->execute([$id]);
            $current = $stmt->fetch();
            
            $image_filename = $current['image'];
            
            // Handle new image upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
                $new_image = uploadImage($_FILES['image'], 'uploads/gallery/');
                if ($new_image) {
                    // Delete old image
                    deleteImage($current['image'], 'uploads/gallery/');
                    $image_filename = $new_image;
                }
            }
            
            $stmt = $pdo->prepare("UPDATE gallery SET title = ?, description = ?, image = ?, alt_text = ?, sort_order = ?, status = ? WHERE id = ?");
            $stmt->execute([$title, $description, $image_filename, $alt_text, $sort_order, $status, $id]);
            $message = 'Foto berhasil diupdate';
        } catch(PDOException $e) {
            $error = 'Gagal mengupdate foto';
        }
    }
}

// Get all gallery items
$gallery_items = getGallery(null, 'all');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Galeri - Admin Panel</title>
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
                <li>
                    <a href="news.php">
                        <i class="fas fa-newspaper"></i> Kelola Berita
                    </a>
                </li>
                <li class="active">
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
                    <h1>Kelola Galeri</h1>
                    <p>Kelola foto-foto galeri website kampung</p>
                </div>
                <div class="header-right">
                    <button onclick="showAddForm()" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Foto
                    </button>
                </div>
            </header>

            <!-- Content -->
            <div class="dashboard-content">
                <?php if ($message): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <!-- Add New Gallery Item Form -->
                <div id="addForm" class="dashboard-card" style="display: none;">
                    <div class="card-header">
                        <h3><i class="fas fa-plus"></i> Tambah Foto Baru</h3>
                        <button onclick="hideAddForm()" class="btn btn-sm btn-outline">
                            <i class="fas fa-times"></i> Tutup
                        </button>
                    </div>
                    <div class="card-content">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="dashboard-grid" style="grid-template-columns: 1fr 1fr;">
                                <div class="form-group">
                                    <label for="title">
                                        <i class="fas fa-heading"></i> Judul Foto
                                    </label>
                                    <input type="text" id="title" name="title" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="sort_order">
                                        <i class="fas fa-sort-numeric-up"></i> Urutan
                                    </label>
                                    <input type="number" id="sort_order" name="sort_order" class="form-control" value="0" min="0">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="description">
                                    <i class="fas fa-align-left"></i> Deskripsi
                                </label>
                                <textarea id="description" name="description" class="form-control" rows="3"></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label for="alt_text">
                                    <i class="fas fa-tag"></i> Alt Text (untuk SEO)
                                </label>
                                <input type="text" id="alt_text" name="alt_text" class="form-control">
                            </div>
                            
                            <div class="form-group">
                                <label for="image">
                                    <i class="fas fa-upload"></i> Upload Gambar
                                </label>
                                <input type="file" id="image" name="image" class="form-control" accept="image/*" required>
                                <small class="form-text">Format: JPG, PNG, GIF, WEBP. Maksimal 5MB</small>
                            </div>
                            
                            <div style="display: flex; gap: 1rem;">
                                <button type="submit" name="add_gallery" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Tambah Foto
                                </button>
                                <button type="button" onclick="hideAddForm()" class="btn btn-outline">
                                    <i class="fas fa-times"></i> Batal
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Gallery Items List -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3><i class="fas fa-images"></i> Daftar Foto Galeri (<?php echo count($gallery_items); ?> foto)</h3>
                        <div style="display: flex; gap: 1rem;">
                            <select onchange="filterByStatus(this.value)" class="form-control" style="width: auto;">
                                <option value="">Semua Status</option>
                                <option value="active">Aktif</option>
                                <option value="inactive">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="card-content">
                        <?php if (empty($gallery_items)): ?>
                            <div class="no-data">
                                <i class="fas fa-images" style="font-size: 3rem; margin-bottom: 1rem; color: #ccc;"></i>
                                <p>Belum ada foto di galeri. <a href="#" onclick="showAddForm()">Tambah foto pertama</a></p>
                            </div>
                        <?php else: ?>
                            <div class="gallery-grid">
                                <?php foreach ($gallery_items as $item): ?>
                                    <div class="gallery-item">
                                        <div class="gallery-image">
                                            <img src="../uploads/gallery/<?php echo htmlspecialchars($item['image']); ?>"
                                                 alt="<?php echo htmlspecialchars($item['alt_text']); ?>"
                                                 onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjE1MCIgdmlld0JveD0iMCAwIDIwMCAxNTAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iMTUwIiBmaWxsPSIjRjhGOUZBIi8+CjxwYXRoIGQ9Ik04NSA2MEw5NSA3MEwxMTUgNTBMMTM1IDcwTDE0NSA2MEwxNjUgODBWMTIwSDM1VjgwTDU1IDYwTDc1IDgwTDg1IDYwWiIgZmlsbD0iI0RERERERCIvPgo8Y2lyY2xlIGN4PSI2NSIgY3k9IjUwIiByPSIxMCIgZmlsbD0iI0RERERERCIvPgo8L3N2Zz4K'">
                                            <div class="gallery-overlay">
                                                <button class="btn btn-sm btn-outline" onclick="editGallery(<?php echo $item['id']; ?>)" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="?delete=<?php echo $item['id']; ?>"
                                                   class="btn btn-sm btn-danger" title="Hapus"
                                                   onclick="return confirm('Yakin ingin menghapus foto ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="gallery-info">
                                            <h4><?php echo htmlspecialchars($item['title']); ?></h4>
                                            <?php if ($item['description']): ?>
                                                <p><?php echo truncateText($item['description'], 80); ?></p>
                                            <?php endif; ?>
                                            <div class="gallery-meta">
                                                <span class="status-badge status-<?php echo $item['status']; ?>">
                                                    <?php echo $item['status'] == 'active' ? 'Aktif' : 'Nonaktif'; ?>
                                                </span>
                                                <span class="meta-info">Urutan: <?php echo $item['sort_order']; ?></span>
                                                <span class="meta-info"><?php echo formatDate($item['created_at']); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Foto Galeri</h3>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <div class="modal-body">
                <form id="editForm" method="POST" enctype="multipart/form-data">
                    <input type="hidden" id="edit_id" name="id">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="edit_title">Judul Foto</label>
                            <input type="text" id="edit_title" name="title" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_sort_order">Urutan</label>
                            <input type="number" id="edit_sort_order" name="sort_order" min="0">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_description">Deskripsi</label>
                        <textarea id="edit_description" name="description" rows="3"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_alt_text">Alt Text</label>
                        <input type="text" id="edit_alt_text" name="alt_text">
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_status">Status</label>
                        <select id="edit_status" name="status">
                            <option value="active">Aktif</option>
                            <option value="inactive">Nonaktif</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_image">Ganti Gambar (opsional)</label>
                        <input type="file" id="edit_image" name="image" accept="image/*">
                        <small>Kosongkan jika tidak ingin mengganti gambar</small>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" name="update_gallery" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update
                        </button>
                        <button type="button" class="btn btn-secondary" onclick="closeModal()">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Show/hide add form
        function showAddForm() {
            document.getElementById('addForm').style.display = 'block';
            document.getElementById('title').focus();
        }
        
        function hideAddForm() {
            document.getElementById('addForm').style.display = 'none';
            document.querySelector('form').reset();
        }
        
        // Filter by status
        function filterByStatus(status) {
            const url = new URL(window.location);
            if (status) {
                url.searchParams.set('status', status);
            } else {
                url.searchParams.delete('status');
            }
            window.location = url;
        }
        
        function editGallery(id) {
            // Get gallery data via AJAX or from PHP data
            <?php
            echo "const galleryData = " . json_encode($gallery_items) . ";";
            ?>
            
            const item = galleryData.find(g => g.id == id);
            if (item) {
                document.getElementById('edit_id').value = item.id;
                document.getElementById('edit_title').value = item.title;
                document.getElementById('edit_description').value = item.description || '';
                document.getElementById('edit_alt_text').value = item.alt_text || '';
                document.getElementById('edit_sort_order').value = item.sort_order;
                document.getElementById('edit_status').value = item.status;
                
                document.getElementById('editModal').style.display = 'block';
            }
        }
        
        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
        
        // Show add form if there's an error (to maintain form state)
        <?php if ($error && $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_gallery'])): ?>
        document.addEventListener('DOMContentLoaded', function() {
            showAddForm();
        });
        <?php endif; ?>
    </script>

    <style>
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-top: 1rem;
        }
        
        .gallery-item {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        
        .gallery-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .gallery-image {
            position: relative;
            height: 200px;
            overflow: hidden;
        }
        
        .gallery-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .gallery-item:hover .gallery-image img {
            transform: scale(1.05);
        }
        
        .gallery-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }
        
        .gallery-info {
            padding: 1rem;
        }
        
        .gallery-info h4 {
            margin: 0 0 0.5rem 0;
            font-size: 1.1rem;
            color: #333;
            font-weight: 600;
        }
        
        .gallery-info p {
            margin: 0 0 1rem 0;
            color: #666;
            font-size: 0.9rem;
            line-height: 1.4;
        }
        
        .gallery-meta {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }
        
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-badge.status-active {
            background: #d4edda;
            color: #155724;
        }
        
        .status-badge.status-inactive {
            background: #f8d7da;
            color: #721c24;
        }
        
        .meta-info {
            font-size: 0.8rem;
            color: #999;
        }
        
        .no-data {
            text-align: center;
            padding: 3rem 1rem;
            color: #666;
        }
        
        .no-data i {
            display: block;
            margin-bottom: 1rem;
        }
        
        .no-data a {
            color: #4a7c59;
            text-decoration: none;
            font-weight: 500;
        }
        
        .no-data a:hover {
            text-decoration: underline;
        }
        
        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        
        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 0;
            border-radius: 8px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .modal-header {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-header h3 {
            margin: 0;
            color: #333;
        }
        
        .close {
            font-size: 1.5rem;
            font-weight: bold;
            color: #999;
            cursor: pointer;
            border: none;
            background: none;
        }
        
        .close:hover {
            color: #333;
        }
        
        .modal-body {
            padding: 1.5rem;
        }
        
        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .gallery-grid {
                grid-template-columns: 1fr;
            }
            
            .dashboard-grid {
                grid-template-columns: 1fr !important;
            }
        }
    </style>
</body>
</html>