<?php
/**
 * BAYU CELL - Backend Configuration & Helpers
 */

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Timezone Indonesia (WIB)
date_default_timezone_set('Asia/Jakarta');

// Root path & Upload directory
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_DIR', ROOT_PATH . DIRECTORY_SEPARATOR . 'uploads');
define('SESSION_DIR', ROOT_PATH . DIRECTORY_SEPARATOR . 'backend' . DIRECTORY_SEPARATOR . 'sessions');
define('SCHEMA_SQL_PATH', ROOT_PATH . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'schema.sql');
define('SQLITE_DB_PATH', ROOT_PATH . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'bayu_cell.sqlite');

// Session setup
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
// DATABASE CREDENTIALS (XAMPP Default)
// =============================================================================
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'bayu_cell_db');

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
