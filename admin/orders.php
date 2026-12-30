<?php
/**
 * BAYU CELL - Admin Order Management
 */

$pageTitle = 'Kelola Pesanan Masuk';
$activePage = 'orders';
require_once __DIR__ . '/header.php';

$db = getDB();
$message = '';
$messageType = '';

// 1. UPDATE STATUS PESANAN
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_order_status') {
    $orderId = (int)($_POST['order_id'] ?? 0);
    $newStatus = sanitizeInput($_POST['status'] ?? 'pending');

    $validStatuses = ['pending', 'processing', 'completed', 'cancelled'];
    if ($orderId > 0 && in_array($newStatus, $validStatuses)) {
        $stmt = $db->prepare("UPDATE orders SET status = :status, updated_at = CURRENT_TIMESTAMP WHERE id = :id");
        $stmt->execute([':status' => $newStatus, ':id' => $orderId]);
        $message = "Status pesanan berhasil diubah menjadi: {$newStatus}!";
        $messageType = 'success';
    }
}

// 2. QUERY PESANAN DENGAN FILTER & SEARCH
$statusFilter = sanitizeInput($_GET['status'] ?? 'all');
$search = sanitizeInput($_GET['search'] ?? '');

$sql = "SELECT * FROM orders WHERE 1=1";
$params = [];

if ($statusFilter !== 'all' && $statusFilter !== '') {
    $sql .= " AND status = :status";
    $params[':status'] = $statusFilter;
}

if (!empty($search)) {
    $sql .= " AND (order_code LIKE :q OR customer_name LIKE :q OR customer_phone LIKE :q OR product_name LIKE :q)";
    $params[':q'] = "%{$search}%";
}

$sql .= " ORDER BY id DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

// Hitung total order per status untuk badge filter
$counts = [
    'all'        => (int)$db->query("SELECT COUNT(*) FROM orders")->fetchColumn(),
    'pending'    => (int)$db->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn(),
    'processing' => (int)$db->query("SELECT COUNT(*) FROM orders WHERE status = 'processing'")->fetchColumn(),
    'completed'  => (int)$db->query("SELECT COUNT(*) FROM orders WHERE status = 'completed'")->fetchColumn(),
    'cancelled'  => (int)$db->query("SELECT COUNT(*) FROM orders WHERE status = 'cancelled'")->fetchColumn()
];
?>

<!-- Alert Feedback -->
<?php if (!empty($message)): ?>
  <div class="alert alert-<?= $messageType ?>">
    <span><?= htmlspecialchars($message) ?></span>
  </div>
<?php endif; ?>

<!-- PANEL PESANAN -->
<div class="card-panel">
  <div class="card-panel-header">
    <div>
      <h3 class="panel-title">Daftar Semua Pesanan Pelanggan</h3>
      <span style="font-size: 0.85rem; color: #64748B;">Menampilkan <?= count($orders) ?> transaksi</span>
    </div>

    <!-- Filter Status Tabs & Search -->
    <div class="panel-actions">
      <form method="GET" action="orders.php" style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
        <input 
          type="text" 
          name="search" 
          class="form-input" 
          placeholder="Cari kode/nama..." 
          value="<?= htmlspecialchars($search) ?>" 
          style="padding: 0.5rem 0.85rem; width: 170px;"
        />
        <input type="hidden" name="status" value="<?= htmlspecialchars($statusFilter) ?>" />
        <button type="submit" class="btn btn-outline btn-sm">Cari</button>
      </form>
    </div>
  </div>

  <!-- Status Filter Pills -->
  <div style="padding: 1rem 1.75rem; border-bottom: 1px solid var(--light-border); display: flex; gap: 0.5rem; overflow-x: auto;">
    <a href="orders.php?status=all" class="btn btn-sm <?= $statusFilter === 'all' ? 'btn-primary' : 'btn-outline' ?>">
      Semua (<?= $counts['all'] ?>)
    </a>
    <a href="orders.php?status=pending" class="btn btn-sm <?= $statusFilter === 'pending' ? 'btn-primary' : 'btn-outline' ?>" style="<?= $statusFilter === 'pending' ? 'background:#F59E0B;' : '' ?>">
      Menunggu (<?= $counts['pending'] ?>)
    </a>
    <a href="orders.php?status=processing" class="btn btn-sm <?= $statusFilter === 'processing' ? 'btn-primary' : 'btn-outline' ?>" style="<?= $statusFilter === 'processing' ? 'background:#0284C7;' : '' ?>">
      Diproses (<?= $counts['processing'] ?>)
    </a>
    <a href="orders.php?status=completed" class="btn btn-sm <?= $statusFilter === 'completed' ? 'btn-primary' : 'btn-outline' ?>" style="<?= $statusFilter === 'completed' ? 'background:#16A34A;' : '' ?>">
      Selesai (<?= $counts['completed'] ?>)
    </a>
    <a href="orders.php?status=cancelled" class="btn btn-sm <?= $statusFilter === 'cancelled' ? 'btn-primary' : 'btn-outline' ?>">
      Dibatalkan (<?= $counts['cancelled'] ?>)
    </a>
  </div>

  <div class="table-responsive">
    <table class="data-table">
      <thead>
        <tr>
          <th>Kode Pesanan</th>
          <th>Waktu Order</th>
          <th>Pelanggan</th>
          <th>Produk &amp; Total</th>
          <th>Tujuan / Catatan</th>
          <th>Status</th>
          <th>Ubah Status</th>
          <th style="text-align: right;">Aksi WA</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($orders)): ?>
          <tr>
            <td colspan="8" style="text-align: center; padding: 3rem; color: #94A3B8;">
              Tidak ada data pesanan yang ditemukan untuk kategori ini.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($orders as $ord): ?>
            <tr>
              <td>
                <strong style="color: var(--primary-red); font-family: monospace; font-size: 0.95rem;">
                  <?= htmlspecialchars($ord['order_code']) ?>
                </strong>
                <br />
                <span style="font-size: 0.75rem; color: #64748B;"><?= htmlspecialchars($ord['payment_method']) ?></span>
              </td>
              <td>
                <span style="font-size: 0.85rem;"><?= date('d M Y', strtotime($ord['created_at'])) ?></span><br />
                <small style="color: #64748B;"><?= date('H:i', strtotime($ord['created_at'])) ?> WIB</small>
              </td>
              <td>
                <strong><?= htmlspecialchars($ord['customer_name']) ?></strong><br />
                <a href="tel:<?= htmlspecialchars($ord['customer_phone']) ?>" style="font-size: 0.82rem; color: #0284C7;">
                  <?= htmlspecialchars($ord['customer_phone']) ?>
                </a>
              </td>
              <td>
                <span style="font-weight: 700;"><?= htmlspecialchars($ord['product_name']) ?></span><br />
                <strong style="color: var(--primary-red);"><?= formatRupiah($ord['price']) ?></strong>
              </td>
              <td>
                <span style="font-size: 0.85rem; color: #334155;">
                  <strong>Tujuan:</strong> <?= htmlspecialchars($ord['target_number'] ?: '-') ?>
                </span>
                <?php if (!empty($ord['notes']) && $ord['notes'] !== '-'): ?>
                  <br /><small style="color: #64748B;">Ket: <?= htmlspecialchars($ord['notes']) ?></small>
                <?php endif; ?>
              </td>
              <td>
                <span class="status-pill <?= htmlspecialchars($ord['status']) ?>">
                  <?= htmlspecialchars($ord['status']) ?>
                </span>
              </td>
              <td>
                <!-- Dropdown Form Ubah Status Cepat -->
                <form method="POST" action="orders.php" style="display: inline-block;">
                  <input type="hidden" name="action" value="update_order_status" />
                  <input type="hidden" name="order_id" value="<?= $ord['id'] ?>" />
                  <select name="status" class="form-select" style="padding: 0.35rem 0.5rem; font-size: 0.8rem; width: 120px;" onchange="this.form.submit()">
                    <option value="pending" <?= $ord['status'] === 'pending' ? 'selected' : '' ?>>Menunggu</option>
                    <option value="processing" <?= $ord['status'] === 'processing' ? 'selected' : '' ?>>Diproses</option>
                    <option value="completed" <?= $ord['status'] === 'completed' ? 'selected' : '' ?>>Selesai</option>
                    <option value="cancelled" <?= $ord['status'] === 'cancelled' ? 'selected' : '' ?>>Dibatalkan</option>
                  </select>
                </form>
              </td>
              <td style="text-align: right;">
                <?php
                // Teks balasan WhatsApp otomatis sesuai status
                $statusMsg = "Halo kak *{$ord['customer_name']}*, pesanan Anda di BAYU CELL *({$ord['order_code']})* untuk *{$ord['product_name']}* saat ini berstatus: *{$ord['status']}*.";
                if ($ord['status'] === 'completed') {
                    $statusMsg .= " Pulsa/paket/barang Anda sudah berhasil diproses. Terima kasih telah berbelanja di BAYU CELL!";
                } elseif ($ord['status'] === 'processing') {
                    $statusMsg .= " Sedang kami proses pengisian/penyiapan sekarang ya kak.";
                }
                $followUpUrl = generateWhatsAppUrl($ord['customer_phone'], $statusMsg);
                ?>
                <a 
                  href="<?= $followUpUrl ?>" 
                  target="_blank" 
                  class="btn btn-success btn-sm"
                  title="Hubungi Pelanggan di WhatsApp"
                >
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.007c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.174.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.203c.043.072.043.419-.101.824z"/></svg>
                  <span>Chat WA</span>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
