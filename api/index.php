<?php
/**
 * BAYU CELL - Vercel Front-Controller Router
 * Mengarahkan seluruh halaman PHP publik, panel admin, dan proteksi file sensitif
 * agar proyek berjalan rapi di Vercel Serverless Functions (vercel-php).
 */

$rootDir = dirname(__DIR__);
$rawUri  = $_SERVER['REQUEST_URI'] ?? '/';
$path    = parse_url($rawUri, PHP_URL_PATH) ?: '/';
$path    = rawurldecode($path);

// Normalisasi path & cegah path traversal
if (str_contains($path, "\0") || str_contains($path, '..') || str_contains($path, '\\')) {
    http_response_code(400);
    echo '400 Bad Request';
    exit;
}

// Redirect /admin -> /admin/ agar aset relatif (css/admin.css, js/admin.js) tetap akurat
if ($path === '/admin') {
    $query = parse_url($rawUri, PHP_URL_QUERY);
    $location = '/admin/' . ($query ? '?' . $query : '');
    header('Location: ' . $location, true, 301);
    exit;
}

// Blokir akses langsung ke folder/file internal & sensitif
$blockedPrefixes = ['/backend/', '/database/', '/uploads/'];
foreach ($blockedPrefixes as $prefix) {
    if ($path === rtrim($prefix, '/') || str_starts_with($path, $prefix)) {
        http_response_code(403);
        echo '403 Forbidden';
        exit;
    }
}

$blockedExact = [
    '/admin/auth.php',
    '/admin/header.php',
    '/admin/footer.php',
    '/README.md',
    '/vercel.json',
];
if (in_array($path, $blockedExact, true) || preg_match('/\.(sqlite|sqlite3|sql|env|log)$/i', $path)) {
    http_response_code(403);
    echo '403 Forbidden';
    exit;
}

// Whitelist rute PHP yang diizinkan
$routes = [
    // Halaman Publik
    '/'                  => 'index.php',
    '/index.php'         => 'index.php',
    '/produk'            => 'produk.php',
    '/produk.php'        => 'produk.php',
    '/layanan'           => 'layanan.php',
    '/layanan.php'       => 'layanan.php',
    '/tentang'           => 'tentang.php',
    '/tentang.php'       => 'tentang.php',
    '/kontak'            => 'kontak.php',
    '/kontak.php'        => 'kontak.php',
    '/login'             => 'login.php',
    '/login.php'         => 'login.php',

    // Halaman Admin
    '/admin/'               => 'admin/index.php',
    '/admin/index.php'      => 'admin/index.php',
    '/admin/login.php'      => 'admin/login.php',
    '/admin/logout.php'     => 'admin/logout.php',
    '/admin/products.php'   => 'admin/products.php',
    '/admin/orders.php'     => 'admin/orders.php',
    '/admin/categories.php' => 'admin/categories.php',
    '/admin/messages.php'   => 'admin/messages.php',
    '/admin/settings.php'   => 'admin/settings.php',

    // API Endpoints (fallback jika melewati router)
    '/api/settings.php'   => 'api/settings.php',
    '/api/categories.php' => 'api/categories.php',
    '/api/products.php'   => 'api/products.php',
    '/api/services.php'   => 'api/services.php',
    '/api/order.php'      => 'api/order.php',
    '/api/contact.php'    => 'api/contact.php',
];

if (!isset($routes[$path])) {
    http_response_code(404);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>404 - Halaman Tidak Ditemukan | BAYU CELL</title>';
    echo '<style>body{font-family:system-ui,-apple-system,sans-serif;background:#0B0F19;color:#F8FAFC;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;padding:1.5rem;text-align:center}.card{background:#111827;border:1px solid #1E293B;border-radius:16px;padding:2.5rem;max-width:420px}h1{color:#DC2626;font-size:3rem;margin:0 0 .5rem}p{color:#94A3B8;margin:0 0 1.5rem}a{display:inline-block;background:#DC2626;color:#fff;text-decoration:none;font-weight:700;padding:.75rem 1.4rem;border-radius:10px}</style></head>';
    echo '<body><div class="card"><h1>404</h1><p>Halaman yang Anda cari tidak ditemukan di BAYU CELL.</p><a href="/">Kembali ke Beranda</a></div></body></html>';
    exit;
}

$targetRelative = $routes[$path];
$targetFile     = $rootDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $targetRelative);

if (!is_file($targetFile)) {
    http_response_code(404);
    echo '404 Not Found';
    exit;
}

// Sesuaikan SERVER superglobal & working directory agar perilaku identik dengan Apache
$_SERVER['SCRIPT_NAME']     = '/' . $targetRelative;
$_SERVER['PHP_SELF']        = '/' . $targetRelative;
$_SERVER['SCRIPT_FILENAME'] = $targetFile;
chdir(dirname($targetFile));

require $targetFile;
