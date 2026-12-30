<?php
/**
 * API: Create Order & Generate WhatsApp Link
 * Endpoint: POST /api/order.php
 */

require_once __DIR__ . '/../backend/db.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJsonResponse(false, null, 'Metode HTTP tidak didukung. Gunakan POST.', 405);
}

try {
    // Ambil payload JSON atau form-data POST
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        $input = $_POST;
    }

    $customerName  = sanitizeInput($input['customer_name'] ?? '');
    $customerPhone = sanitizeInput($input['customer_phone'] ?? '');
    $productCode   = sanitizeInput($input['product_code'] ?? $input['product_id'] ?? '');
    $targetNumber  = sanitizeInput($input['target_number'] ?? '');
    $notes         = sanitizeInput($input['notes'] ?? '');
    $paymentMethod = sanitizeInput($input['payment_method'] ?? 'WhatsApp / QRIS');

    // Validasi input wajib
    if (empty($customerName)) {
        sendJsonResponse(false, null, 'Nama lengkap pemesan wajib diisi.', 400);
    }
    if (empty($customerPhone)) {
        sendJsonResponse(false, null, 'Nomor WhatsApp pemesan wajib diisi.', 400);
    }
    if (empty($productCode)) {
        sendJsonResponse(false, null, 'ID atau kode produk wajib disertakan.', 400);
    }

    $db = getDB();

    // Cari produk di database
    $stmt = $db->prepare("
        SELECT p.id, p.code, p.name, p.price, p.price_formatted, p.stock_status, c.name as category_name
        FROM products p
        JOIN categories c ON p.category_id = c.id
        WHERE p.code = :code OR p.id = :id
        LIMIT 1
    ");
    $stmt->execute([
        ':code' => $productCode,
        ':id'   => is_numeric($productCode) ? (int)$productCode : 0
    ]);
    $product = $stmt->fetch();

    if (!$product) {
        sendJsonResponse(false, null, 'Produk tidak ditemukan di database toko.', 404);
    }

    // Buat kode pesanan unik
    $orderCode = generateOrderCode();
    $settings = getStoreSettings();
    $storeName = $settings['storeName'] ?? 'BAYU CELL';
    $storeWa = $settings['whatsappNumber'] ?? '6281234567890';

    // Rangkai format pesan WhatsApp yang profesional
    $waMessage = "Halo *{$storeName}*! 👋\n";
    $waMessage .= "Saya ingin konfirmasi pemesanan produk dengan rincian berikut:\n\n";
    $waMessage .= "🛒 *No. Pesanan:* `{$orderCode}`\n";
    $waMessage .= "📱 *Produk:* {$product['name']}\n";
    $waMessage .= "🏷️ *Kategori:* {$product['category_name']}\n";
    $waMessage .= "💰 *Total Harga:* {$product['price_formatted']}\n";
    $waMessage .= "👤 *Nama Pemesan:* {$customerName}\n";
    $waMessage .= "📞 *No. WhatsApp:* {$customerPhone}\n";
    if (!empty($targetNumber)) {
        $waMessage .= "🎯 *Tujuan/ID Pelanggan:* {$targetNumber}\n";
    }
    $waMessage .= "💳 *Metode Bayar:* {$paymentMethod}\n";
    if (!empty($notes)) {
        $waMessage .= "📝 *Catatan:* {$notes}\n";
    }
    $waMessage .= "\nMohon segera diproses ya min. Terima kasih!";

    // Simpan pesanan ke database
    $insertStmt = $db->prepare("
        INSERT INTO orders (
            order_code, customer_name, customer_phone, product_id, 
            product_name, price, target_number, notes, 
            payment_method, status, wa_message
        ) VALUES (
            :order_code, :customer_name, :customer_phone, :product_id, 
            :product_name, :price, :target_number, :notes, 
            :payment_method, 'pending', :wa_message
        )
    ");

    $insertStmt->execute([
        ':order_code'     => $orderCode,
        ':customer_name'  => $customerName,
        ':customer_phone' => $customerPhone,
        ':product_id'     => $product['id'],
        ':product_name'   => $product['name'],
        ':price'          => $product['price'],
        ':target_number'  => $targetNumber ?: '-',
        ':notes'          => $notes ?: '-',
        ':payment_method' => $paymentMethod,
        ':wa_message'     => $waMessage
    ]);

    // Bangun URL WhatsApp
    $waUrl = generateWhatsAppUrl($storeWa, $waMessage);

    sendJsonResponse(true, [
        'order_code'     => $orderCode,
        'product_name'   => $product['name'],
        'price'          => $product['price'],
        'price_formatted'=> $product['price_formatted'],
        'wa_url'         => $waUrl,
        'wa_message'     => $waMessage
    ], 'Pesanan berhasil dibuat! Mengarahkan ke WhatsApp...', 201);

} catch (Throwable $e) {
    sendJsonResponse(false, null, 'Terjadi kesalahan sistem saat membuat pesanan: ' . $e->getMessage(), 500);
}
