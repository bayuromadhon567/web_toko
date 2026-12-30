<?php
/**
 * API: Get Services
 * Endpoint: GET /api/services.php
 */

require_once __DIR__ . '/../backend/db.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Content-Type: application/json; charset=utf-8');

try {
    $db = getDB();
    $stmt = $db->query("
        SELECT id, title, slug, icon, badge, price_note, description, features
        FROM services
        WHERE is_active = 1
        ORDER BY sort_order ASC, id ASC
    ");
    $services = $stmt->fetchAll();

    $data = array_map(function($s) {
        return [
            'id'        => (int)$s['id'],
            'title'     => $s['title'],
            'slug'      => $s['slug'],
            'icon'      => $s['icon'],
            'badge'     => $s['badge'],
            'priceNote' => $s['price_note'],
            'desc'      => $s['description'],
            'features'  => array_filter(array_map('trim', explode("\n", (string)$s['features'])))
        ];
    }, $services);

    sendJsonResponse(true, $data, 'Layanan toko berhasil dimuat.');
} catch (Throwable $e) {
    sendJsonResponse(false, null, 'Gagal memuat layanan: ' . $e->getMessage(), 500);
}
