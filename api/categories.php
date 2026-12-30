<?php
/**
 * API: Get Categories
 * Endpoint: GET /api/categories.php
 */

require_once __DIR__ . '/../backend/db.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Content-Type: application/json; charset=utf-8');

try {
    $db = getDB();
    $stmt = $db->query("
        SELECT c.id, c.slug, c.name, c.icon, c.sort_order, COUNT(p.id) as product_count
        FROM categories c
        LEFT JOIN products p ON p.category_id = c.id AND p.is_active = 1
        WHERE c.is_active = 1
        GROUP BY c.id, c.slug, c.name, c.icon, c.sort_order
        ORDER BY c.sort_order ASC, c.id ASC
    ");
    $categories = $stmt->fetchAll();

    sendJsonResponse(true, $categories, 'Kategori produk berhasil dimuat.');
} catch (Throwable $e) {
    sendJsonResponse(false, null, 'Gagal memuat kategori: ' . $e->getMessage(), 500);
}
