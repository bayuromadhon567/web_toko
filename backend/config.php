<?php
/**
 * BAYU CELL - Backend Configuration & Helpers
 * Kompatibel dengan XAMPP (lokal) dan Vercel Serverless (vercel-php).
 */

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Timezone Indonesia (WIB)
date_default_timezone_set('Asia/Jakarta');

// Deteksi lingkungan Vercel Serverless
$isVercelEnv = (getenv('VERCEL') !== false && getenv('VERCEL') !== '')
    || (getenv('VERCEL_ENV') !== false && getenv('VERCEL_ENV') !== '');
define('IS_VERCEL', $isVercelEnv);

// Root path & direktori file
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_DIR', IS_VERCEL ? '/tmp/uploads' : ROOT_PATH . DIRECTORY_SEPARATOR . 'uploads');
define('SESSION_DIR', IS_VERCEL ? '/tmp/sessions' : ROOT_PATH . DIRECTORY_SEPARATOR . 'backend' . DIRECTORY_SEPARATOR . 'sessions');
define('SCHEMA_SQL_PATH', ROOT_PATH . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'schema.sql');
define('BUNDLED_SQLITE_DB_PATH', ROOT_PATH . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'bayu_cell.sqlite');
define('SQLITE_DB_PATH', IS_VERCEL ? '/tmp/bayu_cell.sqlite' : BUNDLED_SQLITE_DB_PATH);

// Session setup (gunakan /tmp/sessions pada Vercel karena filesystem project read-only)
if (php_sapi_name() !== 'cli') {
    if (!is_dir(SESSION_DIR)) {
        @mkdir(SESSION_DIR, 0777, true);
    }
    if (is_dir(SESSION_DIR) && is_writable(SESSION_DIR)) {
        @session_save_path(SESSION_DIR);
    }
    if (session_status() === PHP_SESSION_NONE) {
        @session_start();
    }
}

// =============================================================================
// DATABASE CREDENTIALS (Environment Variables untuk Vercel / Cloud MySQL, fallback XAMPP)
// =============================================================================
$envDbUrl = getenv('MYSQL_URL') ?: getenv('DATABASE_URL') ?: '';
$parsedMysql = null;
if ($envDbUrl !== '' && str_starts_with(strtolower($envDbUrl), 'mysql://')) {
    $parsedMysql = parse_url($envDbUrl);
}

$envDbHost = getenv('DB_HOST');
$hasRemoteMysql = ($parsedMysql !== null) || ($envDbHost !== false && $envDbHost !== '');
define('HAS_REMOTE_MYSQL', $hasRemoteMysql);

if ($parsedMysql !== null) {
    define('DB_HOST', $parsedMysql['host'] ?? '127.0.0.1');
    define('DB_PORT', (string)($parsedMysql['port'] ?? '3306'));
    define('DB_USER', isset($parsedMysql['user']) ? rawurldecode($parsedMysql['user']) : 'root');
    define('DB_PASS', isset($parsedMysql['pass']) ? rawurldecode($parsedMysql['pass']) : '');
    define('DB_NAME', isset($parsedMysql['path']) ? ltrim($parsedMysql['path'], '/') : 'bayu_cell_db');
} else {
    define('DB_HOST', ($envDbHost !== false && $envDbHost !== '') ? $envDbHost : '127.0.0.1');
    define('DB_PORT', getenv('DB_PORT') ?: '3306');
    define('DB_USER', getenv('DB_USER') ?: 'root');
    define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
    define('DB_NAME', getenv('DB_NAME') ?: 'bayu_cell_db');
}

// Opsi SSL untuk Cloud MySQL (TiDB Cloud, Aiven, PlanetScale, Railway, dll)
define('DB_SSL', in_array(strtolower((string)(getenv('DB_SSL') ?: '')), ['1', 'true', 'yes'], true));
define('DB_SSL_CA', getenv('DB_SSL_CA') ?: '');

// =============================================================================
// STATELESS SIGNED ADMIN COOKIE (Agar login admin tetap bertahan di Vercel Serverless)
// =============================================================================
define('ADMIN_COOKIE_NAME', 'bayu_admin_token');

function getAdminTokenSecret(): string {
    $envSecret = getenv('ADMIN_SESSION_SECRET');
    if ($envSecret !== false && $envSecret !== '') {
        return $envSecret;
    }
    return hash('sha256', DB_HOST . '|' . DB_NAME . '|' . DB_PASS . '|bayu_cell_auth_v1');
}

function base64UrlEncode(string $data): string {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function base64UrlDecode(string $data): string {
    $pad = strlen($data) % 4;
    if ($pad > 0) {
        $data .= str_repeat('=', 4 - $pad);
    }
    return base64_decode(strtr($data, '-_', '+/')) ?: '';
}

function isHttpsRequest(): bool {
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        return true;
    }
    if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https') {
        return true;
    }
    return false;
}

function setAdminAuthSession(array $admin): void {
    $_SESSION['bayu_admin_id']       = $admin['id'];
    $_SESSION['bayu_admin_username'] = $admin['username'];
    $_SESSION['bayu_admin_name']     = $admin['name'];
    $_SESSION['bayu_admin_role']     = $admin['role'] ?? 'admin';
    $_SESSION['bayu_admin_logged']   = true;

    if (php_sapi_name() === 'cli' || headers_sent()) {
        return;
    }

    $exp = time() + (7 * 24 * 60 * 60); // 7 hari
    $payload = base64UrlEncode(json_encode([
        'id'       => $admin['id'],
        'username' => $admin['username'],
        'name'     => $admin['name'],
        'role'     => $admin['role'] ?? 'admin',
        'exp'      => $exp,
    ]));
    $sig   = base64UrlEncode(hash_hmac('sha256', $payload, getAdminTokenSecret(), true));
    $token = $payload . '.' . $sig;

    setcookie(ADMIN_COOKIE_NAME, $token, [
        'expires'  => $exp,
        'path'     => '/',
        'secure'   => isHttpsRequest(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function getAuthenticatedAdmin(): ?array {
    if (!empty($_SESSION['bayu_admin_id']) && !empty($_SESSION['bayu_admin_logged'])) {
        return [
            'id'       => $_SESSION['bayu_admin_id'],
            'username' => $_SESSION['bayu_admin_username'] ?? 'admin',
            'name'     => $_SESSION['bayu_admin_name'] ?? 'Admin BAYU CELL',
            'role'     => $_SESSION['bayu_admin_role'] ?? 'admin',
        ];
    }

    $token = $_COOKIE[ADMIN_COOKIE_NAME] ?? '';
    if ($token === '' || !str_contains($token, '.')) {
        return null;
    }

    [$payload, $sig] = explode('.', $token, 2);
    $expected = base64UrlEncode(hash_hmac('sha256', $payload, getAdminTokenSecret(), true));
    if (!hash_equals($expected, $sig)) {
        return null;
    }

    $data = json_decode(base64UrlDecode($payload), true);
    if (!is_array($data) || empty($data['id']) || empty($data['exp']) || $data['exp'] < time()) {
        return null;
    }

    // Sinkronkan kembali ke $_SESSION untuk kode yang membaca $_SESSION['bayu_admin_id']
    $_SESSION['bayu_admin_id']       = $data['id'];
    $_SESSION['bayu_admin_username'] = $data['username'] ?? 'admin';
    $_SESSION['bayu_admin_name']     = $data['name'] ?? 'Admin BAYU CELL';
    $_SESSION['bayu_admin_role']     = $data['role'] ?? 'admin';
    $_SESSION['bayu_admin_logged']   = true;

    return [
        'id'       => $data['id'],
        'username' => $data['username'] ?? 'admin',
        'name'     => $data['name'] ?? 'Admin BAYU CELL',
        'role'     => $data['role'] ?? 'admin',
    ];
}

function clearAdminAuthSession(): void {
    $_SESSION = [];
    if (php_sapi_name() !== 'cli' && !headers_sent()) {
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        setcookie(ADMIN_COOKIE_NAME, '', [
            'expires'  => time() - 3600,
            'path'     => '/',
            'secure'   => isHttpsRequest(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
    if (session_status() === PHP_SESSION_ACTIVE) {
        @session_destroy();
    }
}

// =============================================================================
// HELPER FUNCTIONS
// =============================================================================

/**
 * Return JSON response and exit
 */
function sendJsonResponse($success, $data = null, $message = '', $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success'   => (bool)$success,
        'message'   => $message,
        'data'      => $data,
        'timestamp' => date('Y-m-d H:i:s')
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

/**
 * Clean & sanitize user inputs
 */
function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    return htmlspecialchars(trim((string)$data), ENT_QUOTES, 'UTF-8');
}

/**
 * Generate unique Order Code (e.g. BC-20261123-A7B2)
 */
function generateOrderCode() {
    $date = date('Ymd');
    $rand = strtoupper(substr(bin2hex(random_bytes(4)), 0, 4));
    return "BC-{$date}-{$rand}";
}

/**
 * Build WhatsApp click to chat URL
 */
function generateWhatsAppUrl($phoneNumber, $messageText) {
    $cleanNumber = preg_replace('/[^0-9]/', '', (string)$phoneNumber);
    if (str_starts_with($cleanNumber, '08')) {
        $cleanNumber = '62' . substr($cleanNumber, 1);
    }
    return "https://api.whatsapp.com/send?phone={$cleanNumber}&text=" . rawurlencode($messageText);
}

/**
 * Format Rupiah currency
 */
function formatRupiah($amount) {
    return 'Rp' . number_format((float)$amount, 0, ',', '.');
}
