<?php
/**
 * BAYU CELL - Halaman Produk & Harga (produk.php)
 */

require_once __DIR__ . '/backend/db.php';

$settings = getStoreSettings();
$db = getDB();

$categories = $db->query("
    SELECT id, slug, name, icon 
    FROM categories 
    WHERE is_active = 1 
    ORDER BY sort_order ASC
")->fetchAll();

$defaultWaUrl = generateWhatsAppUrl(
    $settings['whatsappNumber'], 
    "Halo {$settings['storeName']}, saya ingin bertanya tentang produk pulsa, kuota, atau aksesoris HP."
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Katalog Produk &amp; Harga - <?= htmlspecialchars($settings['storeName']) ?></title>
  <meta name="description" content="Daftar produk dan harga pulsa, paket kuota internet, token listrik PLN, kartu perdana, charger, tempered glass, dan aksesoris HP di <?= htmlspecialchars($settings['storeName']) ?>." />
  <meta name="theme-color" content="#DC2626" />

  <link rel="icon" type="image/svg+xml" href="images/favicon.svg" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>

  <!-- HEADER -->
  <header class="site-header" id="siteHeader">
    <div class="container navbar">
      <a href="index.php" class="brand-logo-link" aria-label="Beranda <?= htmlspecialchars($settings['storeName']) ?>">
        <img src="images/logo.svg" alt="Logo <?= htmlspecialchars($settings['storeName']) ?>" class="brand-logo-img" />
      </a>

      <nav class="nav-menu" id="navMenu">
        <a href="index.php" class="nav-link">Home</a>
        <a href="tentang.php" class="nav-link">Tentang Kami</a>
        <a href="produk.php" class="nav-link active">Produk</a>
        <a href="layanan.php" class="nav-link">Layanan</a>
        <a href="kontak.php" class="nav-link">Kontak</a>
      </nav>

      <div class="nav-actions">
        <a href="<?= $defaultWaUrl ?>" target="_blank" rel="noopener noreferrer" class="btn btn-wa-header js-wa-link">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
            <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.007c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.174.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.203c.043.072.043.419-.101.824z"/>
          </svg>
          <span>Chat WhatsApp</span>
        </a>

        <button type="button" class="mobile-toggle" id="mobileToggle" aria-label="Buka menu navigasi" aria-expanded="false">
          <span></span>
          <span></span>
          <span></span>
        </button>
      </div>
    </div>
  </header>

  <div class="nav-backdrop" id="navBackdrop"></div>

  <!-- HERO MINI BANNER -->
  <section style="background-color: var(--dark-bg); color: #FFF; padding: 130px 0 50px; text-align: center; border-bottom: 1px solid var(--dark-border);">
    <div class="container">
      <span class="section-tag">Katalog Lengkap</span>
      <h1 class="section-title light" style="font-size: 2.5rem; margin-top: 0.5rem;">Daftar Produk &amp; Harga <span><?= htmlspecialchars($settings['storeName']) ?></span></h1>
      <p class="section-subtitle light" style="max-width: 600px; margin: 0 auto;">Pilih pulsa, paket internet, token listrik, tempered glass, charger, dan aksesoris HP terbaik dengan harga terjangkau.</p>
    </div>
  </section>

  <!-- KATALOG PRODUK -->
  <section class="products-section" id="produk" style="padding-top: 3.5rem;">
    <div class="container">
      <div class="catalog-controls">
        <div class="search-sort-bar">
          <div class="search-box-wrap">
            <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="11" cy="11" r="8"></circle>
              <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            <input 
              type="text" 
              id="searchProductInput" 
              class="search-input" 
              placeholder="Cari pulsa, kuota, charger, tempered glass..." 
              aria-label="Cari produk"
            />
            <button type="button" class="clear-search-btn" id="clearSearchBtn" title="Hapus pencarian">✕</button>
          </div>

          <div class="sort-box-wrap">
            <label for="sortProductSelect" class="sort-label">Urutkan:</label>
            <select id="sortProductSelect" class="sort-select">
              <option value="default">Paling Populer</option>
              <option value="price-low">Harga: Termurah</option>
              <option value="price-high">Harga: Tertinggi</option>
              <option value="name-asc">Nama Produk (A-Z)</option>
            </select>
          </div>
        </div>

        <div class="filter-tabs-wrapper" id="categoryFilterTabs">
          <!-- Rendered dynamically by js/main.js -->
        </div>
      </div>

      <div class="catalog-status-bar">
        <span class="product-count-text" id="productCount">Memuat produk...</span>
        <div class="wa-notice-pill">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
          <span>Pemesanan otomatis via WhatsApp 1-Klik</span>
        </div>
      </div>

      <div class="product-grid" id="productGrid">
        <!-- Rendered dynamically by js/main.js & api/products.php -->
      </div>

      <div class="empty-product-state" id="emptyProductState">
        <div class="empty-state-icon">🔍</div>
        <h3>Produk Tidak Ditemukan</h3>
        <p>Maaf, produk yang Anda cari tidak tersedia. Hubungi kami langsung via WhatsApp.</p>
        <a href="<?= $defaultWaUrl ?>" target="_blank" class="btn btn-primary js-wa-link">Tanyakan Produk via WhatsApp</a>
      </div>
    </div>
  </section>

  <!-- MODAL PEMESANAN -->
  <div class="modal-overlay" id="frontendOrderModal">
    <div class="modal-box">
      <div class="modal-header">
        <h3 class="modal-title">Konfirmasi Pemesanan</h3>
        <button type="button" class="close-modal-btn" id="closeOrderModalBtn" aria-label="Tutup form">✕</button>
      </div>

      <form id="orderCheckoutForm">
        <div class="modal-body">
          <div class="modal-product-preview">
            <img src="images/pulsa.svg" alt="Preview Produk" id="modalProdThumb" class="modal-product-img" onerror="this.src='images/logo.svg'" />
            <div class="modal-product-info">
              <h4 id="modalProdName">Nama Produk</h4>
              <p id="modalProdCategory">Kategori</p>
              <div class="modal-product-price" id="modalProdPrice">Rp0</div>
            </div>
          </div>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.85rem;">
            <div class="form-group">
              <label for="modalOrderName" class="form-label">Nama Lengkap <span style="color:red;">*</span></label>
              <input type="text" id="modalOrderName" class="form-input" placeholder="Nama Anda..." required />
            </div>

            <div class="form-group">
              <label for="modalOrderPhone" class="form-label">No. WhatsApp <span style="color:red;">*</span></label>
              <input type="tel" id="modalOrderPhone" class="form-input" placeholder="081234567890" required />
            </div>
          </div>

          <div class="form-group">
            <label for="modalOrderTarget" class="form-label" id="modalTargetLabel">Nomor HP Tujuan Pulsa / Kuota</label>
            <input type="text" id="modalOrderTarget" class="form-input" placeholder="Contoh: 081234567890" />
          </div>

          <div class="form-group">
            <label for="modalOrderPayment" class="form-label">Metode Pembayaran</label>
            <select id="modalOrderPayment" class="form-select">
              <option value="QRIS (Semua Bank &amp; E-Wallet)">QRIS (Semua Bank &amp; E-Wallet)</option>
              <option value="Transfer Bank (BCA / BRI / Mandiri / BNI)">Transfer Bank (BCA / BRI / Mandiri / BNI)</option>
              <option value="DANA / OVO / GoPay / ShopeePay">DANA / OVO / GoPay / ShopeePay</option>
              <option value="Bayar Tunai di Outlet BAYU CELL">Bayar Tunai di Outlet BAYU CELL</option>
            </select>
          </div>

          <div class="form-group" style="margin-bottom: 0;">
            <label for="modalOrderNotes" class="form-label">Catatan Tambahan (Opsional)</label>
            <input type="text" id="modalOrderNotes" class="form-input" placeholder="Warna / varian / keterangan khusus..." />
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-outline" id="cancelOrderModalBtn">Batal</button>
          <button type="submit" class="btn btn-order-wa" id="btnConfirmOrderWa">
            <span>Kirim Pesanan ke WhatsApp</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- FLOATING WA & BACK TO TOP -->
  <div class="floating-wa-container">
    <a href="<?= $defaultWaUrl ?>" target="_blank" class="floating-wa-btn js-wa-link" id="floatingWaBtn" aria-label="Chat WhatsApp Sekarang">
      <span class="wa-online-indicator"></span>
      <svg viewBox="0 0 24 24" fill="currentColor">
        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.007c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.174.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.203c.043.072.043.419-.101.824z"/>
      </svg>
    </a>
  </div>

  <footer class="site-footer">
    <div class="container footer-bottom-bar" style="border-top:none; text-align: center; justify-content: center;">
      <p>&copy; 2026 <span><?= htmlspecialchars($settings['storeName']) ?></span>. All Rights Reserved. <a href="admin/" style="color:#F87171; margin-left:8px;">🔐 Login Admin</a></p>
    </div>
  </footer>

  <script src="js/products.js"></script>
  <script src="js/main.js"></script>
</body>
</html>
