<?php
/**
 * BAYU CELL - Main Website (PHP Full Integration)
 * Menampilkan data langsung dari Database (MySQL / SQLite) dengan API fallback.
 */

require_once __DIR__ . '/backend/db.php';

$settings = getStoreSettings();
$db = getDB();

// Ambil Kategori Aktif
$categories = $db->query("
    SELECT id, slug, name, icon 
    FROM categories 
    WHERE is_active = 1 
    ORDER BY sort_order ASC
")->fetchAll();

// Ambil Layanan Aktif
$services = $db->query("
    SELECT * 
    FROM services 
    WHERE is_active = 1 
    ORDER BY sort_order ASC
")->fetchAll();

// URL WhatsApp Default
$defaultWaUrl = generateWhatsAppUrl(
    $settings['whatsappNumber'], 
    "Halo {$settings['storeName']}, saya ingin bertanya tentang produk pulsa, paket data, atau aksesoris HP."
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />

  <title><?= htmlspecialchars($settings['storeName']) ?> - <?= htmlspecialchars($settings['slogan']) ?></title>
  <meta name="description" content="<?= htmlspecialchars($settings['storeName']) ?> menyediakan pulsa semua operator, paket data internet, token listrik PLN, kartu perdana, charger, tempered glass, dan aksesoris HP terlengkap dengan harga terjangkau." />
  <meta name="theme-color" content="#DC2626" />

  <link rel="icon" type="image/svg+xml" href="images/favicon.svg" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>

  <!-- =========================================================================
       1. NAVIGATION BAR / HEADER
       ========================================================================= -->
  <header class="site-header" id="siteHeader">
    <div class="container navbar">
      <a href="#home" class="brand-logo-link" aria-label="Beranda <?= htmlspecialchars($settings['storeName']) ?>">
        <img src="images/logo.svg" alt="Logo <?= htmlspecialchars($settings['storeName']) ?>" class="brand-logo-img" />
      </a>

      <nav class="nav-menu" id="navMenu">
        <a href="#home" class="nav-link active">Home</a>
        <a href="#tentang-kami" class="nav-link">Tentang Kami</a>
        <a href="#produk" class="nav-link">Produk</a>
        <a href="#layanan" class="nav-link">Layanan</a>
        <a href="#kontak" class="nav-link">Kontak</a>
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

  <!-- =========================================================================
       2. HERO SECTION
       ========================================================================= -->
  <section class="hero-section" id="home">
    <div class="container hero-grid">
      <div class="hero-content">
        <div class="hero-badge-pill">
          <span class="hero-badge-dot"></span>
          <span>Outlet &amp; Konter HP Terpercaya</span>
        </div>

        <h1 class="hero-title">
          Selamat Datang di <br />
          <span class="text-red"><?= htmlspecialchars($settings['storeName']) ?></span>
        </h1>

        <div class="hero-slogan-box">
          <p class="hero-slogan">"<?= htmlspecialchars($settings['slogan']) ?>"</p>
        </div>

        <p class="hero-description">
          Pusat isi ulang pulsa kilat semua operator, paket data kuota hemat, token listrik PLN 24 jam, kartu perdana segel, serta aksesoris smartphone berkualitas dengan jaminan harga termurah dan pelayanan ramah.
        </p>

        <div class="hero-cta-group">
          <a href="#produk" class="btn btn-primary">
            <span>Lihat Produk &amp; Harga</span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>

          <a href="#kontak" class="btn btn-outline-white">
            <span>Hubungi Kami</span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          </a>
        </div>

        <div class="hero-stats-row">
          <div class="stat-item">
            <h4><span>&lt; 10</span> Detik</h4>
            <p>Proses Pulsa &amp; Data</p>
          </div>
          <div class="stat-item">
            <h4><span>100%</span> Asli</h4>
            <p>Aksesoris Bergaransi</p>
          </div>
          <div class="stat-item">
            <h4><span>24</span> Jam</h4>
            <p>Order Token Listrik</p>
          </div>
        </div>
      </div>

      <div class="hero-visual">
        <div class="hero-image-wrapper">
          <img src="images/hero-phones.svg" alt="Smartphone dan Aksesoris <?= htmlspecialchars($settings['storeName']) ?>" class="hero-main-img" />
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================================
       3. VALUE HIGHLIGHTS BANNER
       ========================================================================= -->
  <section class="highlights-section">
    <div class="container highlights-grid">
      <div class="highlight-card">
        <div class="highlight-icon-box">⚡</div>
        <div class="highlight-info">
          <h4>Transaksi Cepat</h4>
          <p>Pulsa &amp; token langsung masuk hitungan detik</p>
        </div>
      </div>
      <div class="highlight-card">
        <div class="highlight-icon-box">💰</div>
        <div class="highlight-info">
          <h4>Harga Terjangkau</h4>
          <p>Harga jujur, hemat, dan bersaing di kelasnya</p>
        </div>
      </div>
      <div class="highlight-card">
        <div class="highlight-icon-box">🛡️</div>
        <div class="highlight-info">
          <h4>Pasang Presisi</h4>
          <p>Pemasangan tempered glass rapi tanpa gelembung</p>
        </div>
      </div>
      <div class="highlight-card">
        <div class="highlight-icon-box">💬</div>
        <div class="highlight-info">
          <h4>Pesan via WhatsApp</h4>
          <p>Order mudah cukup klik langsung terhubung</p>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================================
       4. KATEGORI PRODUK
       ========================================================================= -->
  <section class="categories-section" id="kategori">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">Katalog Lengkap</span>
        <h2 class="section-title">Kategori Produk <span>Unggulan</span></h2>
        <p class="section-subtitle">
          Temukan seluruh kebutuhan telekomunikasi, token harian, dan aksesoris smartphone Anda di <?= htmlspecialchars($settings['storeName']) ?>.
        </p>
      </div>

      <div class="categories-grid">
        <div class="category-card" onclick="location.href='#produk'">
          <div class="category-icon-wrap">⚡</div>
          <h3 class="category-card-title">Pulsa Semua Operator</h3>
          <p class="category-card-desc">Tersedia Telkomsel, Indosat, XL, Axis, Tri, dan Smartfren mulai dari Rp5.000 hingga Rp100.000.</p>
          <div class="category-card-action">
            <span>Lihat Daftar Harga</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </div>
        </div>

        <div class="category-card" onclick="location.href='#produk'">
          <div class="category-icon-wrap">📶</div>
          <h3 class="category-card-title">Paket Internet</h3>
          <p class="category-card-desc">Kuota harian, mingguan, dan bulanan hemat mulai Rp15.000 hingga Rp100.000 full 24 jam.</p>
          <div class="category-card-action">
            <span>Pilih Paket Data</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </div>
        </div>

        <div class="category-card" onclick="location.href='#produk'">
          <div class="category-icon-wrap">💡</div>
          <h3 class="category-card-title">Token Listrik PLN</h3>
          <p class="category-card-desc">Stroom PLN prabayar 24 jam non-stop (20k, 50k, 100k, 200k) langsung kirim kode 20 digit.</p>
          <div class="category-card-action">
            <span>Beli Token PLN</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </div>
        </div>

        <div class="category-card" onclick="location.href='#produk'">
          <div class="category-icon-wrap">💳</div>
          <h3 class="category-card-title">Kartu Perdana</h3>
          <p class="category-card-desc">Perdana segel kuota besar dan nomor cantik pilihan siap registrasi resmi KTP &amp; KK.</p>
          <div class="category-card-action">
            <span>Cek Kartu Perdana</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </div>
        </div>

        <div class="category-card" onclick="location.href='#produk'">
          <div class="category-icon-wrap">🔌</div>
          <h3 class="category-card-title">Charger &amp; Kabel Data</h3>
          <p class="category-card-desc">Fast Charging Type-C, Micro USB, Lightning iPhone berkabel braided awet (Rp20.000–Rp40.000).</p>
          <div class="category-card-action">
            <span>Lihat Charger</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </div>
        </div>

        <div class="category-card" onclick="location.href='#produk'">
          <div class="category-icon-wrap">🛡️</div>
          <h3 class="category-card-title">Tempered Glass</h3>
          <p class="category-card-desc">Kaca pelindung layar 9H bening, matte anti-minyak, dan anti-spy (Rp10.000–Rp25.000).</p>
          <div class="category-card-action">
            <span>Pilih Pelindung Layar</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </div>
        </div>

        <div class="category-card" onclick="location.href='#produk'">
          <div class="category-icon-wrap">🎧</div>
          <h3 class="category-card-title">Headset &amp; Aksesoris HP</h3>
          <p class="category-card-desc">Headset bass mantap, TWS Bluetooth nirkabel, stand HP meja, ring holder, dan adapter OTG.</p>
          <div class="category-card-action">
            <span>Eksplor Aksesoris</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================================
       5. DAFTAR PRODUK DAN HARGA (KATALOG DENGAN LIVE SEARCH & FILTER)
       ========================================================================= -->
  <section class="products-section" id="produk">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">Daftar Produk &amp; Harga</span>
        <h2 class="section-title">Katalog Produk <span><?= htmlspecialchars($settings['storeName']) ?></span></h2>
        <p class="section-subtitle">
          Pilih produk yang Anda butuhkan dan klik tombol WhatsApp untuk memesan secara instan dengan pesan otomatis.
        </p>
      </div>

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
          <span>Terkoneksi Database &amp; Pesan WhatsApp Otomatis</span>
        </div>
      </div>

      <div class="product-grid" id="productGrid">
        <!-- Rendered dynamically by js/main.js & api/products.php -->
      </div>

      <div class="empty-product-state" id="emptyProductState">
        <div class="empty-state-icon">🔍</div>
        <h3>Produk Tidak Ditemukan</h3>
        <p>Maaf, produk yang Anda cari tidak tersedia. Coba gunakan kata kunci lain atau hubungi kami langsung via WhatsApp.</p>
        <a href="<?= $defaultWaUrl ?>" target="_blank" class="btn btn-primary js-wa-link">Tanyakan Produk via WhatsApp</a>
      </div>
    </div>
  </section>

  <!-- =========================================================================
       6. LAYANAN TOKO
       ========================================================================= -->
  <section class="services-section" id="layanan">
    <div class="container">
      <div class="section-header">
        <span class="section-tag light">Solusi Digital Lengkap</span>
        <h2 class="section-title light">Layanan Unggulan <span>Toko Kami</span></h2>
        <p class="section-subtitle light">
          Selain menjual aksesoris, <?= htmlspecialchars($settings['storeName']) ?> juga melayani berbagai kebutuhan digital harian dan teknis smartphone Anda.
        </p>
      </div>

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

  <!-- =========================================================================
       7. CARA PEMESANAN (HOW TO ORDER)
       ========================================================================= -->
  <section class="order-steps-section">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">Mudah &amp; Praktis</span>
        <h2 class="section-title">Cara Pemesanan di <span><?= htmlspecialchars($settings['storeName']) ?></span></h2>
        <p class="section-subtitle">Hanya perlu 3 langkah mudah untuk bertransaksi dan mendapatkan produk favorit Anda.</p>
      </div>

      <div class="steps-grid">
        <div class="step-card">
          <div class="step-number-bubble">1</div>
          <div class="step-icon-wrap">📱</div>
          <h3 class="step-title">Pilih Produk atau Layanan</h3>
          <p class="step-desc">
            Cari produk yang Anda butuhkan pada katalog kami: pulsa, paket internet, token listrik, atau aksesoris HP.
          </p>
        </div>

        <div class="step-card">
          <div class="step-number-bubble">2</div>
          <div class="step-icon-wrap">💬</div>
          <h3 class="step-title">Klik Pesan via WhatsApp</h3>
          <p class="step-desc">
            Klik tombol hijau "Pesan via WA". Rincian produk akan tercatat di sistem kami dan otomatis tersusun di WhatsApp Anda.
          </p>
        </div>

        <div class="step-card">
          <div class="step-number-bubble">3</div>
          <div class="step-icon-wrap">🚀</div>
          <h3 class="step-title">Selesai &amp; Diproses Kilat</h3>
          <p class="step-desc">
            Konfirmasi pesanan dan pembayaran (transfer / QRIS / tunai di outlet). Pesanan Anda langsung diproses seketika!
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================================
       8. TENTANG KAMI (ABOUT US)
       ========================================================================= -->
  <section class="about-section" id="tentang-kami">
    <div class="container about-grid">
      <div class="about-visual">
        <img src="images/about-store.svg" alt="Toko <?= htmlspecialchars($settings['storeName']) ?>" class="about-image" />
        <div class="about-experience-badge">
          <div class="exp-years">100%</div>
          <div class="exp-label">Terpercaya &amp; Jujur</div>
        </div>
      </div>

      <div class="about-content">
        <span class="section-tag">Tentang Kami</span>
        <h2 class="about-title"><?= htmlspecialchars($settings['storeName']) ?></h2>
        <p class="about-lead">Outlet dan Konter HP Modern Terpercaya</p>
        
        <p class="about-text">
          <strong><?= htmlspecialchars($settings['storeName']) ?></strong> adalah outlet dan konter HP yang berkomitmen menjadi <em>"<?= htmlspecialchars($settings['slogan']) ?>"</em> bagi seluruh masyarakat. Kami menyediakan berbagai kebutuhan komunikasi harian mulai dari isi pulsa kilat semua operator, kuota internet murah, token listrik PLN 24 jam, hingga aksesoris gadget terlengkap.
        </p>

        <p class="about-text">
          Dengan mengedepankan <strong>harga terjangkau</strong>, <strong>kualitas produk terjamin</strong>, dan <strong>pelayanan ramah</strong>, kami senantiasa memberikan pengalaman belanja yang nyaman baik datang langsung ke konter maupun pemesanan praktis secara online melalui WhatsApp.
        </p>

        <div class="about-features-grid">
          <div class="about-feature-item">
            <div class="feature-check-icon">✓</div>
            <div>
              <h5>Harga Transparan</h5>
              <p>Tanpa biaya tersembunyi, harga bersaing dan hemat.</p>
            </div>
          </div>
          <div class="about-feature-item">
            <div class="feature-check-icon">✓</div>
            <div>
              <h5>Proses Super Cepat</h5>
              <p>Sistem otomatis, pulsa &amp; kuota langsung terkirim.</p>
            </div>
          </div>
          <div class="about-feature-item">
            <div class="feature-check-icon">✓</div>
            <div>
              <h5>Aksesoris Bergaransi</h5>
              <p>Charger, kabel, dan headset telah melalui uji fungsi.</p>
            </div>
          </div>
          <div class="about-feature-item">
            <div class="feature-check-icon">✓</div>
            <div>
              <h5>Pelayanan Ramah</h5>
              <p>Teknisi &amp; staf siap melayani dan memberikan solusi terbaik.</p>
            </div>
          </div>
        </div>

        <a href="#kontak" class="btn btn-primary">
          <span>Kunjungi Konter Kami</span>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
      </div>
    </div>
  </section>

  <!-- =========================================================================
       9. KONTAK & LOKASI TOKO
       ========================================================================= -->
  <section class="contact-section" id="kontak">
    <div class="container">
      <div class="section-header">
        <span class="section-tag light">Hubungi Kami</span>
        <h2 class="section-title light">Informasi Kontak &amp; <span>Lokasi</span></h2>
        <p class="section-subtitle light">
          Punya pertanyaan seputar produk, stok, atau butuh bantuan servis? Hubungi kami langsung atau datang ke outlet!
        </p>
      </div>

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

  <!-- =========================================================================
       10. FOOTER
       ========================================================================= -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-top-grid">
        <div>
          <img src="images/logo.svg" alt="<?= htmlspecialchars($settings['storeName']) ?>" class="footer-brand-img" />
          <p class="footer-brand-desc">
            <strong><?= htmlspecialchars($settings['storeName']) ?></strong> adalah outlet dan konter HP terdepan yang menyediakan segala kebutuhan digital Anda dengan transaksi aman, harga terjangkau, dan pelayanan prima.
          </p>
          <div class="footer-social-links">
            <a href="<?= $defaultWaUrl ?>" target="_blank" class="social-pill js-wa-link" title="WhatsApp" aria-label="WhatsApp">💬</a>
            <a href="#kontak" class="social-pill" title="Lokasi" aria-label="Lokasi">📍</a>
            <a href="#home" class="social-pill" title="Instagram" aria-label="Instagram">📸</a>
          </div>
        </div>

        <div>
          <h4 class="footer-heading">Menu Cepat</h4>
          <ul class="footer-links-list">
            <li><a href="#home">Home</a></li>
            <li><a href="#tentang-kami">Tentang Kami</a></li>
            <li><a href="#produk">Katalog Produk</a></li>
            <li><a href="#layanan">Layanan Toko</a></li>
            <li><a href="#kontak">Kontak &amp; Alamat</a></li>
            <li style="margin-top: 0.6rem;">
              <a href="admin/" style="color: #F87171; font-weight: 700; display: inline-flex; align-items: center; gap: 0.35rem;">
                <span>🔐 Login Admin Panel</span>
              </a>
            </li>
          </ul>
        </div>

        <div>
          <h4 class="footer-heading">Kategori Produk</h4>
          <ul class="footer-links-list">
            <li><a href="#produk">Pulsa All Operator</a></li>
            <li><a href="#produk">Paket Kuota Internet</a></li>
            <li><a href="#produk">Token Listrik PLN 24 Jam</a></li>
            <li><a href="#produk">Charger &amp; Kabel Data</a></li>
            <li><a href="#produk">Tempered Glass &amp; Jasa</a></li>
            <li><a href="#produk">Headset &amp; TWS Wireless</a></li>
          </ul>
        </div>

        <div>
          <h4 class="footer-heading">Layanan Kami</h4>
          <ul class="footer-links-list">
            <li><a href="#layanan">Isi Ulang Pulsa Kilat</a></li>
            <li><a href="#layanan">Aktivasi Paket Internet</a></li>
            <li><a href="#layanan">Pemasangan Tempered Glass Rp5.000</a></li>
            <li><a href="#layanan">Servis Ringan Smartphone</a></li>
            <li><a href="#layanan">Top Up Saldo E-Wallet</a></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom-bar">
        <p>&copy; 2026 <span><?= htmlspecialchars($settings['storeName']) ?></span>. All Rights Reserved. <?= htmlspecialchars($settings['slogan']) ?>.</p>
        <p>
          <a href="admin/" style="color: #94A3B8; text-decoration: underline;">Panel Admin</a> | Dibuat untuk Outlet &amp; Konter HP Modern.
        </p>
      </div>
    </div>
  </footer>

  <!-- =========================================================================
       11. MODAL CHECKOUT & KONFIRMASI PEMESANAN (INTEGRASI DATABASE & WA)
       ========================================================================= -->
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
          <button type="submit" class="btn btn-order-wa" id="btnConfirmOrderWa" style="padding: 0.75rem 1.4rem; font-size: 0.95rem;">
            <svg class="wa-icon" viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
              <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.007c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.174.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.203c.043.072.043.419-.101.824z"/>
            </svg>
            <span>Kirim Pesanan ke WhatsApp</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- =========================================================================
       12. FLOATING WHATSAPP WIDGET & BACK TO TOP
       ========================================================================= -->
  <div class="floating-wa-container">
    <div class="floating-wa-tooltip" id="floatingWaTooltip">
      <div class="tooltip-header">
        <span class="tooltip-title">Halo dari <?= htmlspecialchars($settings['storeName']) ?>! 👋</span>
        <button type="button" class="close-tooltip-btn" id="closeWaTooltip" aria-label="Tutup sapaan">✕</button>
      </div>
      <p class="tooltip-text">Butuh pulsa, kuota, atau aksesoris HP? Klik di sini untuk chat WhatsApp langsung dengan kami!</p>
    </div>

    <a href="<?= $defaultWaUrl ?>" target="_blank" class="floating-wa-btn js-wa-link" id="floatingWaBtn" aria-label="Chat WhatsApp Sekarang">
      <span class="wa-online-indicator" title="Admin Online"></span>
      <svg viewBox="0 0 24 24" fill="currentColor">
        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.007c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.174.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.203c.043.072.043.419-.101.824z"/>
      </svg>
    </a>
  </div>

  <button type="button" class="back-to-top-btn" id="backToTopBtn" aria-label="Kembali ke atas">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
      <path d="m18 15-6-6-6 6"/>
    </svg>
  </button>

  <!-- =========================================================================
       13. SCRIPTS
       ========================================================================= -->
  <script src="js/products.js"></script>
  <script src="js/main.js"></script>
</body>
</html>
