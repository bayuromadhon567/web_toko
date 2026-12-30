<?php
/**
 * API: Get Products (with Search, Category Filter, and Sorting)
 * Endpoint: GET /api/products.php
 */

require_once __DIR__ . '/../backend/db.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Content-Type: application/json; charset=utf-8');

try {
    $db = getDB();

    $categorySlug = isset($_GET['category']) ? sanitizeInput($_GET['category']) : 'all';
    $search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
    $sort = isset($_GET['sort']) ? sanitizeInput($_GET['sort']) : 'default';
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 0;

    $sql = "
        SELECT 
            p.id, 
            p.code, 
            p.name, 
            p.price, 
            p.price_formatted, 
            p.image, 
            p.badge, 
            p.description, 
            p.stock_status, 
            p.operator, 
            p.is_featured,
            c.id as category_id,
            c.slug as category, 
            c.name as category_label
        FROM products p
        JOIN categories c ON p.category_id = c.id
        WHERE p.is_active = 1 AND c.is_active = 1
    ";

    $params = [];

    // Filter Kategori
    if ($categorySlug !== 'all' && $categorySlug !== '') {
        $sql .= " AND c.slug = :category";
        $params[':category'] = $categorySlug;
    }

    // Filter Pencarian
    if ($search !== '') {
        $sql .= " AND (p.name LIKE :q OR p.description LIKE :q OR p.operator LIKE :q OR c.name LIKE :q)";
        $params[':q'] = "%{$search}%";
    }

    // Sorting
    switch ($sort) {
        case 'price-low':
            $sql .= " ORDER BY p.price ASC";
            break;
        case 'price-high':
            $sql .= " ORDER BY p.price DESC";
            break;
        case 'name-asc':
            $sql .= " ORDER BY p.name ASC";
            break;
        case 'featured':
            $sql .= " ORDER BY p.is_featured DESC, p.id DESC";
            break;
        default:
            $sql .= " ORDER BY p.is_featured DESC, c.sort_order ASC, p.id ASC";
            break;
    }

    if ($limit > 0) {
        $sql .= " LIMIT " . (int)$limit;
    }

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll();

    // Pastikan format data konsisten untuk frontend
    $formattedProducts = array_map(function($item) {
        return [
            'id'             => $item['code'],
            'db_id'          => (int)$item['id'],
            'name'           => $item['name'],
            'category'       => $item['category'],
            'categoryLabel'  => $item['category_label'],
            'price'          => (float)$item['price'],
            'priceFormatted' => $item['price_formatted'],
            'image'          => $item['image'],
            'badge'          => $item['badge'],
            'description'    => $item['description'],
            'stock'          => $item['stock_status'],
            'operator'       => $item['operator'],
            'isFeatured'     => (bool)$item['is_featured']
        ];
    }, $products);

    sendJsonResponse(true, $formattedProducts, 'Daftar produk berhasil dimuat.');
} catch (Throwable $e) {
    sendJsonResponse(false, null, 'Gagal memuat produk: ' . $e->getMessage(), 500);
}
