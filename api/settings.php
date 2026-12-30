<?php
/**
 * API: Get Store Settings
 * Endpoint: GET /api/settings.php
 */

require_once __DIR__ . '/../backend/db.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Content-Type: application/json; charset=utf-8');

try {
    $settings = getStoreSettings();
    sendJsonResponse(true, $settings, 'Pengaturan toko berhasil dimuat.');
} catch (Throwable $e) {
    sendJsonResponse(false, null, 'Gagal memuat pengaturan: ' . $e->getMessage(), 500);
}
