<?php
/**
 * BAYU CELL - Halaman Layanan & Servis (layanan.php)
 */

require_once __DIR__ . '/backend/db.php';

$settings = getStoreSettings();
$db = getDB();

$services = $db->query("
    SELECT * 
    FROM services 
    WHERE is_active = 1 
    ORDER BY sort_order ASC
")->fetchAll();

$defaultWaUrl = generateWhatsAppUrl(
    $settings['whatsappNumber'], 
    "Halo {$settings['storeName']}, saya ingin berkonsultasi mengenai layanan konter HP & servis."
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Layanan Toko &amp; Servis HP - <?= htmlspecialchars($settings['storeName']) ?></title>
  <meta name="description" content="Layanan isi pulsa kilat, paket data, token listrik PLN 24 jam, pasang tempered glass presisi Rp5.000, dan servis ringan HP di <?= htmlspecialchars($settings['storeName']) ?>." />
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
        <a href="layanan.php" class="nav-link active">Layanan</a>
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
      <span class="section-tag light">Solusi Digital Lengkap</span>
      <h1 class="section-title light" style="font-size: 2.5rem; margin-top: 0.5rem;">Layanan Unggulan <span><?= htmlspecialchars($settings['storeName']) ?></span></h1>
      <p class="section-subtitle light" style="max-width: 620px; margin: 0 auto;">Kami melayani isi pulsa kilat, paket data, token PLN 24 jam, pemasangan tempered glass presisi, servis ringan smartphone, dan top-up saldo e-wallet.</p>
    </div>
  </section>

  <!-- LAYANAN GRID -->
  <section class="services-section" style="padding: 4rem 0 6rem;">
    <div class="container">
      <div class="services-grid">
        <?php foreach ($services as $srv): ?>
          <div class="service-card">
            <div class="service-header-row">
              <div class="service-icon-box"><?= htmlspecialchars($srv['icon']) ?></div>
              <?php if (!empty($srv['badge'])): ?>
                <span class="service-badge featured"><?= htmlspecialchars($srv['badge']) ?></span>
              <?php endif; ?>
            </div>
            <h3 class="service-title"><?= htmlspecialchars($srv['title']) ?></h3>
            <p class="service-desc"><?= htmlspecialchars($srv['description']) ?></p>
            
            <ul class="service-features-list">
              <?php 
              $feats = array_filter(array_map('trim', explode("\n", (string)$srv['features'])));
              foreach ($feats as $f): 
              ?>
                <li>
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                  <span><?= htmlspecialchars($f) ?></span>
                </li>
              <?php endforeach; ?>
            </ul>

            <div class="service-footer">
              <span class="service-price-note"><?= htmlspecialchars($srv['price_note']) ?></span>
              <a href="#" class="btn-service-chat js-btn-service-wa" data-service-name="<?= htmlspecialchars($srv['title']) ?>">
                <span>Konsultasi WA</span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </a>
            </div>
          </div>
        <?php endforeach; ?>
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
