<?php
require_once '../config.php';
requireLogin();

$message = '';
$error = '';

// Handle mark as read
if (isset($_GET['read'])) {
    $id = (int)$_GET['read'];
    try {
        $stmt = $pdo->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?");
        $stmt->execute([$id]);
        $message = 'Pesan ditandai sebagai sudah dibaca';
    } catch(PDOException $e) {
        $error = 'Gagal mengupdate status pesan';
    }
}

// Handle mark as replied
if (isset($_GET['replied'])) {
    $id = (int)$_GET['replied'];
    try {
        $stmt = $pdo->prepare("UPDATE contact_messages SET status = 'replied' WHERE id = ?");
        $stmt->execute([$id]);
        $message = 'Pesan ditandai sebagai sudah dibalas';
    } catch(PDOException $e) {
        $error = 'Gagal mengupdate status pesan';
    }
}

// Handle delete message
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    try {
        $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
        $stmt->execute([$id]);
        $message = 'Pesan berhasil dihapus';
    } catch(PDOException $e) {
        $error = 'Gagal menghapus pesan';
    }
}

// Get filter
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$where_clause = '';
$params = [];

if ($filter != 'all') {
    $where_clause = 'WHERE status = ?';
    $params[] = $filter;
}

// Get all messages
try {
    $sql = "SELECT * FROM contact_messages $where_clause ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $messages = $stmt->fetchAll();
} catch(PDOException $e) {
    $messages = [];
    $error = 'Gagal mengambil data pesan';
}

// Get message counts
try {
    $stmt = $pdo->query("SELECT status, COUNT(*) as count FROM contact_messages GROUP BY status");
    $counts = [];
    while ($row = $stmt->fetch()) {
        $counts[$row['status']] = $row['count'];
    }
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM contact_messages");
    $total_count = $stmt->fetch()['total'];
} catch(PDOException $e) {
    $counts = [];
    $total_count = 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Kontak - Admin Panel</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <div class="admin-container">
        <nav class="sidebar">
            <div class="sidebar-header">
                <h3><i class="fas fa-shield-alt"></i> Admin Panel</h3>
            </div>
            <ul class="sidebar-menu">
                <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="news.php"><i class="fas fa-newspaper"></i> Kelola Berita</a></li>
                <li><a href="gallery.php"><i class="fas fa-images"></i> Kelola Galeri</a></li>
                <li class="active"><a href="messages.php"><i class="fas fa-envelope"></i> Pesan Kontak</a></li>
                <li><a href="settings.php"><i class="fas fa-cog"></i> Pengaturan</a></li>
                <li><a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> Lihat Website</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>

        <main class="main-content">
            <div class="content-header">
                <h1><i class="fas fa-envelope"></i> Pesan Kontak</h1>
                <p>Kelola pesan yang masuk dari form kontak website</p>
            </div>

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

            <!-- Filter Tabs -->
            <div class="filter-tabs">
                <a href="?filter=all" class="tab <?php echo $filter == 'all' ? 'active' : ''; ?>">
                    <i class="fas fa-list"></i> Semua (<?php echo $total_count; ?>)
                </a>
                <a href="?filter=unread" class="tab <?php echo $filter == 'unread' ? 'active' : ''; ?>">
                    <i class="fas fa-envelope"></i> Belum Dibaca (<?php echo isset($counts['unread']) ? $counts['unread'] : 0; ?>)
                </a>
                <a href="?filter=read" class="tab <?php echo $filter == 'read' ? 'active' : ''; ?>">
                    <i class="fas fa-envelope-open"></i> Sudah Dibaca (<?php echo isset($counts['read']) ? $counts['read'] : 0; ?>)
                </a>
                <a href="?filter=replied" class="tab <?php echo $filter == 'replied' ? 'active' : ''; ?>">
                    <i class="fas fa-reply"></i> Sudah Dibalas (<?php echo isset($counts['replied']) ? $counts['replied'] : 0; ?>)
                </a>
            </div>

            <!-- Messages List -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-list"></i> Daftar Pesan</h3>
                </div>
                <div class="card-body">
                    <?php if (empty($messages)): ?>
                        <p class="no-data">
                            <?php if ($filter == 'all'): ?>
                                Belum ada pesan masuk
                            <?php else: ?>
                                Tidak ada pesan dengan status "<?php echo $filter; ?>"
                            <?php endif; ?>
                        </p>
                    <?php else: ?>
                        <div class="messages-list">
                            <?php foreach ($messages as $msg): ?>
                                <div class="message-item <?php echo $msg['status']; ?>">
                                    <div class="message-header">
                                        <div class="message-info">
                                            <h4><?php echo htmlspecialchars($msg['name']); ?></h4>
                                            <span class="email"><?php echo htmlspecialchars($msg['email']); ?></span>
                                            <span class="date"><?php echo formatDate($msg['created_at']); ?></span>
                                        </div>
                                        <div class="message-status">
                                            <span class="status-badge status-<?php echo $msg['status']; ?>">
                                                <?php
                                                switch($msg['status']) {
                                                    case 'unread': echo 'Belum Dibaca'; break;
                                                    case 'read': echo 'Sudah Dibaca'; break;
                                                    case 'replied': echo 'Sudah Dibalas'; break;
                                                }
                                                ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="message-subject">
                                        <strong>Subjek:</strong> <?php echo htmlspecialchars($msg['subject']); ?>
                                    </div>
                                    
                                    <div class="message-content">
                                        <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                                    </div>
                                    
                                    <div class="message-actions">
                                        <?php if ($msg['status'] == 'unread'): ?>
                                            <a href="?read=<?php echo $msg['id']; ?>&filter=<?php echo $filter; ?>" 
                                               class="btn btn-sm btn-primary">
                                                <i class="fas fa-eye"></i> Tandai Dibaca
                                            </a>
                                        <?php endif; ?>
                                        
                                        <?php if ($msg['status'] != 'replied'): ?>
                                            <a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>?subject=Re: <?php echo urlencode($msg['subject']); ?>" 
                                               class="btn btn-sm btn-success"
                                               onclick="markAsReplied(<?php echo $msg['id']; ?>)">
                                                <i class="fas fa-reply"></i> Balas Email
                                            </a>
                                        <?php endif; ?>
                                        
                                        <?php if ($msg['status'] == 'read'): ?>
                                            <a href="?replied=<?php echo $msg['id']; ?>&filter=<?php echo $filter; ?>" 
                                               class="btn btn-sm btn-info">
                                                <i class="fas fa-check"></i> Tandai Dibalas
                                            </a>
                                        <?php endif; ?>
                                        
                                        <a href="?delete=<?php echo $msg['id']; ?>&filter=<?php echo $filter; ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Yakin ingin menghapus pesan ini?')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script>
        function markAsReplied(messageId) {
            // Mark as replied after a short delay (assuming user will send the email)
            setTimeout(function() {
                if (confirm('Apakah Anda sudah mengirim balasan email? Klik OK untuk menandai pesan sebagai sudah dibalas.')) {
                    window.location.href = '?replied=' + messageId + '&filter=<?php echo $filter; ?>';
                }
            }, 1000);
        }
    </script>

    <style>
        .filter-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid #e9ecef;
        }
        
        .filter-tabs .tab {
            padding: 12px 20px;
            text-decoration: none;
            color: #666;
            border-bottom: 3px solid transparent;
            transition: all 0.3s ease;
        }
        
        .filter-tabs .tab:hover,
        .filter-tabs .tab.active {
            color: #4a7c59;
            border-bottom-color: #4a7c59;
        }
        
        .messages-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        
        .message-item {
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            background: white;
        }
        
        .message-item.unread {
            border-left: 4px solid #dc3545;
            background: #fff5f5;
        }
        
        .message-item.read {
            border-left: 4px solid #ffc107;
        }
        
        .message-item.replied {
            border-left: 4px solid #28a745;
        }
        
        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }
        
        .message-info h4 {
            margin: 0 0 5px 0;
            color: #333;
        }
        
        .message-info .email {
            color: #666;
            font-size: 0.9em;
        }
        
        .message-info .date {
            color: #999;
            font-size: 0.85em;
            margin-left: 15px;
        }
        
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: 500;
        }
        
        .status-badge.status-unread {
            background: #dc3545;
            color: white;
        }
        
        .status-badge.status-read {
            background: #ffc107;
            color: #333;
        }
        
        .status-badge.status-replied {
            background: #28a745;
            color: white;
        }
        
        .message-subject {
            margin-bottom: 15px;
            font-size: 1.1em;
        }
        
        .message-content {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 15px;
            line-height: 1.6;
        }
        
        .message-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .no-data {
            text-align: center;
            color: #666;
            font-style: italic;
            padding: 40px;
        }
    </style>
</body>
</html>