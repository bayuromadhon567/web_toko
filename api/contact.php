<?php
/**
 * API: Handle Contact Messages
 * Endpoint: POST /api/contact.php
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
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        $input = $_POST;
    }

    $name    = sanitizeInput($input['name'] ?? '');
    $phone   = sanitizeInput($input['phone'] ?? '');
    $topic   = sanitizeInput($input['topic'] ?? 'Pertanyaan Umum');
    $message = sanitizeInput($input['message'] ?? '');

    if (empty($name)) {
        sendJsonResponse(false, null, 'Nama lengkap wajib diisi.', 400);
    }
    if (empty($message)) {
        sendJsonResponse(false, null, 'Pesan pertanyaan tidak boleh kosong.', 400);
    }

    $db = getDB();
    $stmt = $db->prepare("
        INSERT INTO contact_messages (name, phone, topic, message, is_read)
        VALUES (:name, :phone, :topic, :message, 0)
    ");
    $stmt->execute([
        ':name'    => $name,
        ':phone'   => $phone ?: '-',
        ':topic'   => $topic,
        ':message' => $message
    ]);

    $settings = getStoreSettings();
    $storeName = $settings['storeName'] ?? 'BAYU CELL';
    $storeWa = $settings['whatsappNumber'] ?? '6281234567890';

    $waText = "Halo *{$storeName}*! 👋\n";
    $waText .= "Saya *{$name}* ingin bertanya:\n";
    $waText .= "📌 *Topik:* {$topic}\n";
    if (!empty($phone) && $phone !== '-') {
        $waText .= "📞 *Kontak:* {$phone}\n";
    }
    $waText .= "💬 *Pesan:*\n{$message}\n\n";
    $waText .= "Mohon infonya ya min, terima kasih!";

    $waUrl = generateWhatsAppUrl($storeWa, $waText);

    sendJsonResponse(true, [
        'wa_url'  => $waUrl,
        'message' => 'Pesan Anda berhasil dicatat dan siap dikirim via WhatsApp.'
    ], 'Pesan berhasil disimpan.');

} catch (Throwable $e) {
    sendJsonResponse(false, null, 'Gagal memproses pesan: ' . $e->getMessage(), 500);
}
