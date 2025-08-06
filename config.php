<?php
// config.php - Database configuration and common functions

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // Ganti dengan username database Anda
define('DB_PASS', ''); // Ganti dengan password database Anda
define('DB_NAME', 'kampung_db');

// Site configuration
define('SITE_URL', 'http://localhost:8000'); // Ganti dengan URL website Anda
define('ADMIN_URL', SITE_URL . '/admin');
define('UPLOAD_PATH', 'uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Common functions
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_username']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect(ADMIN_URL . '/login.php');
    }
}

function formatDate($date) {
    return date('d M Y H:i', strtotime($date));
}

function uploadImage($file, $folder = 'images/') {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    
    // Check file size
    if ($file['size'] > MAX_FILE_SIZE) {
        return false;
    }
    
    // Check file type
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($file['type'], $allowedTypes)) {
        return false;
    }
    
    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $uploadPath = $folder . $filename;
    
    // Create directory if not exists
    if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
    }
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        return $filename;
    }
    
    return false;
}

function deleteImage($filename, $folder = 'images/') {
    $filepath = $folder . $filename;
    if (file_exists($filepath)) {
        unlink($filepath);
    }
}

function getSetting($key, $default = '') {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $result = $stmt->fetch();
        
        return $result ? $result['setting_value'] : $default;
    } catch(PDOException $e) {
        return $default;
    }
}

function setSetting($key, $value, $description = '') {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value, description) 
                              VALUES (?, ?, ?) 
                              ON DUPLICATE KEY UPDATE setting_value = ?, description = ?");
        $stmt->execute([$key, $value, $description, $value, $description]);
        return true;
    } catch(PDOException $e) {
        return false;
    }
}

function getNews($limit = null, $status = 'published') {
    global $pdo;
    
    try {
        $sql = "SELECT n.*, u.full_name as author_name 
                FROM news n 
                LEFT JOIN admin_users u ON n.author_id = u.id 
                WHERE n.status = ? 
                ORDER BY n.created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT " . (int)$limit;
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$status]);
        return $stmt->fetchAll();
    } catch(PDOException $e) {
        return [];
    }
}

function getGallery($limit = null, $status = 'active') {
    global $pdo;
    
    try {
        if ($status === 'all') {
            $sql = "SELECT * FROM gallery ORDER BY sort_order ASC, created_at DESC";
            $params = [];
        } else {
            $sql = "SELECT * FROM gallery WHERE status = ? ORDER BY sort_order ASC, created_at DESC";
            $params = [$status];
        }
        
        if ($limit) {
            $sql .= " LIMIT " . (int)$limit;
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch(PDOException $e) {
        return [];
    }
}

function generateSlug($string) {
    $slug = strtolower($string);
    $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
    $slug = preg_replace('/[\s-]+/', '-', $slug);
    return trim($slug, '-');
}

function truncateText($text, $length = 100) {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . '...';
}

// Error reporting (disable in production)
if (strpos($_SERVER['HTTP_HOST'], 'localhost') !== false) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Timezone
date_default_timezone_set('Asia/Jakarta');

// CSRF Protection
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Auto-create uploads directory
if (!file_exists('uploads')) {
    mkdir('uploads', 0777, true);
    mkdir('uploads/images', 0777, true);
    mkdir('uploads/news', 0777, true);
    mkdir('uploads/gallery', 0777, true);
}
?>