<?php
// Serverless entry to handle any non-static routes on Vercel.
// We route most requests via vercel.json to either static assets, direct PHP files, or here.
// Important: Vercel runtime is read-only; block any write attempts and surface guidance.

declare(strict_types=1);

// Basic security headers
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer-when-downgrade');

// Deny any HTTP methods that could imply file mutation in this app
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if (in_array($method, ['PUT', 'PATCH', 'DELETE'], true)) {
    http_response_code(405);
    header('Allow: GET, POST');
    echo 'Method not allowed';
    exit;
}

// Guard local uploads: runtime FS is read-only on Vercel
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if (preg_match('#^/(uploads|admin/uploads)(/|$)#i', $path)) {
    http_response_code(403);
    header('Cache-Control: no-store');
    echo 'Uploads are disabled on this deployment. Configure external storage (e.g., S3) and update config.php to use it.';
    exit;
}

// Route to front-controller files if they exist
// 1) Direct mapping for common site roots
$docRoot = dirname(__DIR__);
$candidateFiles = [];

// Map some friendly paths
if ($path === '/' || $path === '') {
    $candidateFiles[] = $docRoot . DIRECTORY_SEPARATOR . 'index.php';
} else {
    // Try direct file match relative to project root
    $relative = ltrim($path, '/');
    // If the request ends with .php, attempt to serve it
    if (str_ends_with(strtolower($relative), '.php')) {
        $candidateFiles[] = $docRoot . DIRECTORY_SEPARATOR . $relative;
    }
    // Fallback to index.php for other friendly URLs
    $candidateFiles[] = $docRoot . DIRECTORY_SEPARATOR . 'index.php';
}

// Serve the first existing PHP file
foreach ($candidateFiles as $file) {
    if (is_file($file) && substr($file, -4) === '.php') {
        require $file;
        exit;
    }
}

// If nothing matched, 404
http_response_code(404);
echo 'Not Found';