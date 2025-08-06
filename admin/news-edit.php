<?php
require_once '../config.php';
requireLogin();

$success = '';
$error = '';
$news = null;

// Get news ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    redirect('news.php');
}

// Get news data
try {
    $stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
    $stmt->execute([$id]);
    $news = $stmt->fetch();
    
    if (!$news) {
        redirect('news.php?error=not_found');
    }
} catch(PDOException $e) {
    redirect('news.php?error=database');
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitize($_POST['title']);
    $content = $_POST['content']; // Don't sanitize content as it may contain HTML
    $excerpt = sanitize($_POST['excerpt']);
    $status = $_POST['status'];
    
    if (empty($title) || empty($content)) {
        $error = 'Judul dan konten harus diisi';
    } else {
        try {
            // Handle image upload
            $image = $news['image']; // Keep existing image by default
            if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
                $uploadedImage = uploadImage($_FILES['image'], 'uploads/news/');
                if ($uploadedImage) {
                    // Delete old image if exists
                    if ($news['image']) {
                        deleteImage($news['image'], 'uploads/news/');
                    }
                    $image = $uploadedImage;
                } else {
                    $error = 'Gagal upload gambar. Pastikan file adalah gambar dan ukuran maksimal 5MB.';
                }
            }
            
            if (empty($error)) {
                // Generate excerpt if empty
                if (empty($excerpt)) {
                    $excerpt = truncateText(strip_tags($content), 150);
                }
                
                $stmt = $pdo->prepare("UPDATE news SET title = ?, content = ?, excerpt = ?, image = ?, status = ?, updated_at = NOW() WHERE id = ?");
                $stmt->execute([$title, $content, $excerpt, $image, $status, $id]);
                
                $success = 'Berita berhasil diupdate!';
                
                // Refresh news data
                $stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
                $stmt->execute([$id]);
                $news = $stmt->fetch();
            }
        } catch(PDOException $e) {
            $error = 'Terjadi kesalahan: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Berita - Admin Panel</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin-style.css">
    <!-- Simple HTML Editor -->
    <style>
        .editor-toolbar {
            border: 1px solid #ddd;
            border-bottom: none;
            background: #f8f9fa;
            padding: 8px;
            border-radius: 4px 4px 0 0;
        }
        
        .editor-toolbar button {
            background: none;
            border: 1px solid #ddd;
            padding: 6px 10px;
            margin-right: 4px;
            border-radius: 3px;
            cursor: pointer;
            font-size: 14px;
        }
        
        .editor-toolbar button:hover {
            background: #e9ecef;
        }
        
        .editor-toolbar button.active {
            background: #007bff;
            color: white;
        }
        
        #content {
            border-radius: 0 0 4px 4px !important;
            border-top: none !important;
            min-height: 300px;
            font-family: inherit;
            resize: vertical;
        }
        
        .current-image {
            max-width: 200px;
            max-height: 150px;
            border-radius: 5px;
            margin-bottom: 10px;
        }
    </style>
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
                    <h1>Edit Berita</h1>
                    <p>Edit dan perbarui berita kampung</p>
                </div>
                <div class="header-right">
                    <a href="news.php" class="btn btn-outline">
                        <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                    </a>
                </div>
            </header>

            <!-- Content -->
            <div class="dashboard-content">
                <div class="dashboard-card">
                    <div class="card-content">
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
                        
                        <form method="POST" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="title">
                                    <i class="fas fa-heading"></i> Judul Berita *
                                </label>
                                <input type="text" id="title" name="title" class="form-control" required
                                       value="<?php echo htmlspecialchars($news['title']); ?>"
                                       placeholder="Masukkan judul berita...">
                            </div>
                            
                            <div class="form-group">
                                <label for="excerpt">
                                    <i class="fas fa-align-left"></i> Ringkasan (Opsional)
                                </label>
                                <textarea id="excerpt" name="excerpt" class="form-control" rows="3"
                                          placeholder="Ringkasan singkat berita (akan dibuat otomatis jika kosong)..."><?php echo htmlspecialchars($news['excerpt']); ?></textarea>
                                <small class="text-muted">Maksimal 150 karakter untuk preview di halaman utama</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="image">
                                    <i class="fas fa-image"></i> Gambar Berita
                                </label>
                                <?php if ($news['image']): ?>
                                    <div style="margin-bottom: 10px;">
                                        <p><strong>Gambar saat ini:</strong></p>
                                        <img src="../uploads/news/<?php echo htmlspecialchars($news['image']); ?>" 
                                             alt="Current image" class="current-image">
                                    </div>
                                <?php endif; ?>
                                <div class="file-upload">
                                    <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(this)">
                                    <div class="file-upload-label">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <p><?php echo $news['image'] ? 'Klik untuk ganti gambar' : 'Klik untuk pilih gambar'; ?> atau drag & drop</p>
                                        <small>Format: JPG, PNG, GIF, WebP (Maks. 5MB)</small>
                                    </div>
                                </div>
                                <img id="imagePreview" class="image-preview" style="display: none;">
                            </div>
                            
                            <div class="form-group">
                                <label for="content">
                                    <i class="fas fa-edit"></i> Konten Berita *
                                </label>
                                <div class="editor-toolbar">
                                    <button type="button" onclick="formatText('bold')" title="Bold">
                                        <i class="fas fa-bold"></i>
                                    </button>
                                    <button type="button" onclick="formatText('italic')" title="Italic">
                                        <i class="fas fa-italic"></i>
                                    </button>
                                    <button type="button" onclick="formatText('underline')" title="Underline">
                                        <i class="fas fa-underline"></i>
                                    </button>
                                    <button type="button" onclick="insertText('heading')" title="Heading">
                                        <i class="fas fa-heading"></i>
                                    </button>
                                    <button type="button" onclick="insertText('list')" title="List">
                                        <i class="fas fa-list-ul"></i>
                                    </button>
                                    <button type="button" onclick="insertText('link')" title="Link">
                                        <i class="fas fa-link"></i>
                                    </button>
                                </div>
                                <textarea id="content" name="content" class="form-control" placeholder="Tulis konten berita di sini..."><?php echo htmlspecialchars($news['content']); ?></textarea>
                                <small class="text-muted">Anda bisa menggunakan HTML tags untuk formatting (contoh: &lt;b&gt;tebal&lt;/b&gt;, &lt;i&gt;miring&lt;/i&gt;, &lt;p&gt;paragraf&lt;/p&gt;)</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="status">
                                    <i class="fas fa-eye"></i> Status Publikasi
                                </label>
                                <select id="status" name="status" class="form-control">
                                    <option value="draft" <?php echo $news['status'] == 'draft' ? 'selected' : ''; ?>>
                                        Draft (Belum Dipublikasi)
                                    </option>
                                    <option value="published" <?php echo $news['status'] == 'published' ? 'selected' : ''; ?>>
                                        Publikasi (Tampil di Website)
                                    </option>
                                </select>
                            </div>
                            
                            <div class="form-actions" style="display: flex; gap: 1rem; margin-top: 2rem;">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-save"></i> Update Berita
                                </button>
                                <a href="news.php" class="btn btn-outline btn-lg">
                                    <i class="fas fa-times"></i> Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Simple text formatting functions
        function formatText(command) {
            const textarea = document.getElementById('content');
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const selectedText = textarea.value.substring(start, end);
            
            if (selectedText) {
                let formattedText = '';
                switch(command) {
                    case 'bold':
                        formattedText = `<b>${selectedText}</b>`;
                        break;
                    case 'italic':
                        formattedText = `<i>${selectedText}</i>`;
                        break;
                    case 'underline':
                        formattedText = `<u>${selectedText}</u>`;
                        break;
                }
                
                textarea.value = textarea.value.substring(0, start) + formattedText + textarea.value.substring(end);
                textarea.focus();
                textarea.setSelectionRange(start + formattedText.length, start + formattedText.length);
            } else {
                alert('Pilih teks yang ingin diformat terlebih dahulu');
            }
        }
        
        function insertText(type) {
            const textarea = document.getElementById('content');
            const cursorPos = textarea.selectionStart;
            let insertText = '';
            
            switch(type) {
                case 'heading':
                    insertText = '<h3>Judul</h3>\n';
                    break;
                case 'list':
                    insertText = '<ul>\n<li>Item 1</li>\n<li>Item 2</li>\n</ul>\n';
                    break;
                case 'link':
                    const url = prompt('Masukkan URL:');
                    const linkText = prompt('Masukkan teks link:');
                    if (url && linkText) {
                        insertText = `<a href="${url}">${linkText}</a>`;
                    }
                    break;
            }
            
            if (insertText) {
                textarea.value = textarea.value.substring(0, cursorPos) + insertText + textarea.value.substring(cursorPos);
                textarea.focus();
                textarea.setSelectionRange(cursorPos + insertText.length, cursorPos + insertText.length);
            }
        }
        
        // Image preview function
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            const file = input.files[0];
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        }
        
        // Auto-generate excerpt from content
        document.getElementById('content').addEventListener('input', function() {
            const excerptField = document.getElementById('excerpt');
            if (excerptField.value.trim() === '') {
                const content = this.value.replace(/<[^>]*>/g, ''); // Remove HTML tags
                excerptField.value = content.substring(0, 150);
            }
        });
        
        // Character counter for excerpt
        document.getElementById('excerpt').addEventListener('input', function() {
            const maxLength = 150;
            const currentLength = this.value.length;
            const remaining = maxLength - currentLength;
            
            let counter = this.parentNode.querySelector('.char-counter');
            if (!counter) {
                counter = document.createElement('small');
                counter.className = 'char-counter text-muted';
                this.parentNode.appendChild(counter);
            }
            
            counter.textContent = `${currentLength}/${maxLength} karakter`;
            counter.style.color = remaining < 20 ? '#dc3545' : '#6c757d';
        });
    </script>
</body>
</html>