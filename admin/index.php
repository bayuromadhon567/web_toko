<?php
/**
 * BAYU CELL - Admin Dashboard Overview
 */

$pageTitle = 'Dashboard Utama';
$activePage = 'dashboard';
require_once __DIR__ . '/header.php';

$db = getDB();

// 1. Ambil Statistik
$totalProducts = (int)$db->query("SELECT COUNT(*) FROM products WHERE is_active = 1")->fetchColumn();
$totalOrders = (int)$db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$pendingOrders = (int)$db->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();

// Total Pendapatan dari pesanan selesai
$revenueStmt = $db->query("SELECT SUM(price) FROM orders WHERE status = 'completed'");
$totalRevenue = (float)($revenueStmt->fetchColumn() ?: 0);

// 2. Ambil 5 Pesanan Terbaru
$recentOrdersStmt = $db->query("
    SELECT id, order_code, customer_name, customer_phone, product_name, price, status, created_at, target_number
    FROM orders
    ORDER BY id DESC
    LIMIT 5
");
$recentOrders = $recentOrdersStmt->fetchAll();
?>

<!-- 1. METRIC STAT CARDS -->
<div class="stats-cards-grid">
  <!-- Card 1: Total Produk -->
  <div class="stat-metric-card">
    <div class="metric-icon-wrap red">📦</div>
    <div class="metric-info">
      <h4>Total Produk Aktif</h4>
      <div class="metric-number"><?= number_format($totalProducts) ?></div>
    </div>
  </div>

  <!-- Card 2: Pesanan Baru -->
  <div class="stat-metric-card">
    <div class="metric-icon-wrap amber">⏳</div>
    <div class="metric-info">
      <h4>Pesanan Menunggu</h4>
      <div class="metric-number"><?= number_format($pendingOrders) ?></div>
    </div>
  </div>

  <!-- Card 3: Total Semua Pesanan -->
  <div class="stat-metric-card">
    <div class="metric-icon-wrap blue">🛒</div>
    <div class="metric-info">
      <h4>Total Transaksi</h4>
      <div class="metric-number"><?= number_format($totalOrders) ?></div>
    </div>
  </div>

  <!-- Card 4: Total Omset Selesai -->
  <div class="stat-metric-card">
    <div class="metric-icon-wrap green">💰</div>
    <div class="metric-info">
      <h4>Total Omset Selesai</h4>
      <div class="metric-number" style="font-size: 1.4rem;"><?= formatRupiah($totalRevenue) ?></div>
    </div>
  </div>
</div>

<!-- 2. QUICK ACTIONS & INFO BANNER -->
<div class="card-panel" style="background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%); color: #FFF; border: none;">
  <div style="padding: 1.75rem 2rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1.5rem;">
    <div>
      <span style="background: var(--primary-red); color: #FFF; font-size: 0.75rem; font-weight: 800; padding: 0.25rem 0.75rem; border-radius: 9999px; text-transform: uppercase;">Outlet &amp; Konter Aktif</span>
      <h2 style="font-size: 1.5rem; font-weight: 900; margin: 0.5rem 0 0.25rem;"><?= htmlspecialchars($settings['storeName']) ?></h2>
      <p style="color: #94A3B8; font-size: 0.9rem;">
        Nomor WhatsApp Toko: <strong style="color: #4ADE80;"><?= htmlspecialchars($settings['whatsappNumber']) ?></strong> | 
        Alamat: <?= htmlspecialchars($settings['address']) ?>
      </p>
    </div>
    <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
      <a href="products.php" class="btn btn-primary">
        <span>+ Kelola Produk</span>
      </a>
      <a href="orders.php" class="btn btn-success">
        <span>Cek Semua Pesanan</span>
      </a>
      <a href="settings.php" class="btn btn-outline" style="color: #FFF; border-color: rgba(255,255,255,0.2);">
        <span>Ubah No. WA Toko</span>
      </a>
    </div>
  </div>
</div>

<!-- 3. RECENT ORDERS TABLE -->
<div class="card-panel">
  <div class="card-panel-header">
    <h3 class="panel-title">Pesanan Masuk Terbaru</h3>
    <a href="orders.php" class="btn btn-outline btn-sm">Lihat Semua Pesanan →</a>
  </div>

  <div class="table-responsive">
    <table class="data-table">
      <thead>
        <tr>
          <th>Kode Pesanan</th>
          <th>Tanggal</th>
          <th>Pelanggan</th>
          <th>Produk</th>
          <th>Harga</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($recentOrders)): ?>
          <tr>
            <td colspan="7" style="text-align: center; padding: 2.5rem; color: #94A3B8;">
              Belum ada pesanan yang masuk. Pesanan yang dibuat pelanggan melalui WhatsApp akan muncul di sini.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($recentOrders as $order): ?>
            <tr>
              <td>
                <strong style="color: var(--primary-red); font-family: monospace; font-size: 0.95rem;">
                  <?= htmlspecialchars($order['order_code']) ?>
                </strong>
              </td>
              <td><?= date('d M Y, H:i', strtotime($order['created_at'])) ?></td>
              <td>
                <strong><?= htmlspecialchars($order['customer_name']) ?></strong><br />
                <span style="font-size: 0.8rem; color: #64748B;"><?= htmlspecialchars($order['customer_phone']) ?></span>
              </td>
              <td>
                <span><?= htmlspecialchars($order['product_name']) ?></span>
                <?php if (!empty($order['target_number']) && $order['target_number'] !== '-'): ?>
                  <br /><small style="color: #0284C7;">Tujuan: <?= htmlspecialchars($order['target_number']) ?></small>
                <?php endif; ?>
              </td>
              <td><strong><?= formatRupiah($order['price']) ?></strong></td>
              <td>
                <span class="status-pill <?= htmlspecialchars($order['status']) ?>">
                  <?= htmlspecialchars($order['status']) ?>
                </span>
              </td>
              <td>
                <a 
                  href="<?= generateWhatsAppUrl($order['customer_phone'], "Halo kak {$order['customer_name']}, terima kasih telah memesan di BAYU CELL dengan No. Pesanan {$order['order_code']}. Pesanan Anda sedang kami proses.") ?>" 
                  target="_blank" 
                  class="btn btn-success btn-sm"
                  title="Hubungi via WhatsApp"
                >
                  <span>Chat Pelanggan</span>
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
