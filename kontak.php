<?php
/**
 * BAYU CELL - Halaman Kontak & Lokasi (kontak.php)
 */

require_once __DIR__ . '/backend/db.php';

$settings = getStoreSettings();
$defaultWaUrl = generateWhatsAppUrl(
    $settings['whatsappNumber'],
    "Halo {$settings['storeName']}, saya ingin bertanya mengenai produk atau layanan."
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kontak &amp; Lokasi - <?= htmlspecialchars($settings['storeName']) ?></title>
  <meta name="description" content="Hubungi <?= htmlspecialchars($settings['storeName']) ?> melalui WhatsApp, kunjungi alamat outlet, atau kirim pertanyaan langsung ke admin." />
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
        <a href="produk.php" class="nav-link">Produk</a>
        <a href="layanan.php" class="nav-link">Layanan</a>
        <a href="kontak.php" class="nav-link active">Kontak</a>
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
      <span class="section-tag light">Hubungi Kami</span>
      <h1 class="section-title light" style="font-size: 2.5rem; margin-top: 0.5rem;">Kontak &amp; Lokasi <span><?= htmlspecialchars($settings['storeName']) ?></span></h1>
      <p class="section-subtitle light" style="max-width: 620px; margin: 0 auto;">Punya pertanyaan seputar produk, stok, atau servis HP? Hubungi kami langsung atau kunjungi outlet kami.</p>
    </div>
  </section>

  <!-- KONTAK & FORM -->
  <section class="contact-section" id="kontak" style="padding: 4rem 0 6rem;">
    <div class="container">
      <div class="contact-grid">
        <div class="contact-info-wrap">
          <div class="contact-card-item">
            <div class="contact-card-icon">💬</div>
            <div class="contact-card-text">
              <h4>WhatsApp Resmi (Paling Cepat)</h4>
              <p>Respon cepat untuk tanya harga, cek stok &amp; pemesanan kilat.</p>
              <a href="<?= $defaultWaUrl ?>" target="_blank" class="js-wa-link js-store-wa-number"><?= htmlspecialchars($settings['phoneDisplay']) ?></a>
            </div>
          </div>

          <div class="contact-card-item">
            <div class="contact-card-icon">📍</div>
            <div class="contact-card-text">
              <h4>Alamat Outlet <?= htmlspecialchars($settings['storeName']) ?></h4>
              <p class="js-store-address"><?= htmlspecialchars($settings['address']) ?></p>
              <p style="margin-top: 0.35rem; color: #22C55E; font-size: 0.8rem; font-weight: 700;">★ Tempat parkir luas &amp; strategis</p>
            </div>
          </div>

          <div class="contact-card-item">
            <div class="contact-card-icon">⏰</div>
            <div class="contact-card-text">
              <h4>Jam Operasional Toko</h4>
              <p class="js-store-hours"><?= htmlspecialchars($settings['openingHours']) ?></p>
              <p style="margin-top: 0.35rem; color: #F87171; font-size: 0.8rem; font-weight: 700;">• Pulsa &amp; Token PLN WhatsApp tetap aktif malam hari</p>
            </div>
          </div>

          <div class="contact-card-item">
            <div class="contact-card-icon">💳</div>
            <div class="contact-card-text">
              <h4>Metode Pembayaran</h4>
              <p>Menerima Tunai (Cash), QRIS Semua Bank, Transfer BCA/BRI/Mandiri/BNI, DANA, OVO, &amp; GoPay.</p>
            </div>
          </div>
        </div>

        <div class="contact-form-card">
          <div class="form-header-badge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
            <span>Tersimpan di Database &amp; Kirim WhatsApp</span>
          </div>
          <h3 class="contact-form-title">Tanya Langsung ke Admin</h3>
          <p class="contact-form-subtitle">Ketik pesan Anda di bawah, sistem kami akan mencatat pesan dan langsung menghubungkannya ke WhatsApp admin.</p>

          <form id="directContactForm">
            <div class="form-group">
              <label for="formCustomerName" class="form-label">Nama Anda</label>
              <input type="text" id="formCustomerName" class="form-input" placeholder="Masukkan nama Anda..." required />
            </div>

            <div class="form-group">
              <label for="formCustomerTopic" class="form-label">Topik Kebutuhan</label>
              <select id="formCustomerTopic" class="form-select">
                <option value="Tanya Stok Aksesoris">Tanya Stok Aksesoris / Tempered Glass</option>
                <option value="Beli Pulsa / Paket Internet">Beli Pulsa / Paket Data Internet</option>
                <option value="Beli Token Listrik">Beli Token Listrik PLN</option>
                <option value="Servis HP / Pasang Tempered Glass">Konsultasi Servis HP / Pasang Tempered Glass</option>
                <option value="Pertanyaan Lainnya">Pertanyaan Lainnya</option>
              </select>
            </div>

            <div class="form-group">
              <label for="formCustomerMessage" class="form-label">Detail Pesan / Pertanyaan</label>
              <textarea id="formCustomerMessage" class="form-textarea" placeholder="Contoh: Halo admin, apakah charger Type-C fast charging dan tempered glass untuk HP Redmi Note 12 masih ready?" required></textarea>
            </div>

            <button type="submit" class="btn-submit-wa">
              <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor">
                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.007c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.174.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.203c.043.072.043.419-.101.824z"/>
              </svg>
              <span>Kirim Pesan ke WhatsApp Toko</span>
            </button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- FLOATING WA -->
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
