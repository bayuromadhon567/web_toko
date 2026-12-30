<?php
/**
 * BAYU CELL - Admin Shared Header & Sidebar
 */

require_once __DIR__ . '/auth.php';
checkAdminAuth();

$admin = getCurrentAdmin();
$settings = getStoreSettings();
$currentDriver = Database::getDriverType();

// Hitung unread messages & pending orders untuk badge
$db = getDB();
$pendingOrdersCount = (int)$db->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
$unreadMessagesCount = (int)$db->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0")->fetchColumn();

// Helper untuk active navigation link
function isNavActive($pageName, $currentPage) {
    return ($pageName === $currentPage) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($pageTitle ?? 'Dashboard Admin') ?> - BAYU CELL</title>
  <link rel="icon" type="image/svg+xml" href="../images/favicon.svg" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/admin.css" />
</head>
<body>
  <div class="admin-layout">
    <!-- Sidebar Navigation -->
    <aside class="admin-sidebar" id="adminSidebar">
      <div class="sidebar-header">
        <a href="index.php">
          <img src="../images/logo.svg" alt="BAYU CELL" class="sidebar-logo" />
        </a>
      </div>

      <nav class="sidebar-nav">
        <span class="nav-category-header">Utama</span>
        
        <a href="index.php" class="sidebar-link <?= isNavActive('dashboard', $activePage ?? '') ?>">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
          <span>Dashboard</span>
        </a>

        <a href="orders.php" class="sidebar-link <?= isNavActive('orders', $activePage ?? '') ?>">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
          <span>Pesanan Masuk</span>
          <?php if ($pendingOrdersCount > 0): ?>
            <span class="badge-count" style="background:#F59E0B;"><?= $pendingOrdersCount ?></span>
          <?php endif; ?>
        </a>

        <span class="nav-category-header">Katalog &amp; Data</span>

        <a href="products.php" class="sidebar-link <?= isNavActive('products', $activePage ?? '') ?>">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
          <span>Kelola Produk</span>
        </a>

        <a href="categories.php" class="sidebar-link <?= isNavActive('categories', $activePage ?? '') ?>">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
          <span>Kategori Produk</span>
        </a>

        <a href="messages.php" class="sidebar-link <?= isNavActive('messages', $activePage ?? '') ?>">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
          <span>Pesan Kontak</span>
          <?php if ($unreadMessagesCount > 0): ?>
            <span class="badge-count" style="background:#EF4444;"><?= $unreadMessagesCount ?></span>
          <?php endif; ?>
        </a>

        <span class="nav-category-header">Konfigurasi</span>

        <a href="settings.php" class="sidebar-link <?= isNavActive('settings', $activePage ?? '') ?>">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
          <span>Pengaturan Toko</span>
        </a>
      </nav>

      <div class="sidebar-footer">
        <div class="admin-profile-box">
          <div class="admin-avatar">B</div>
          <div class="admin-profile-info">
            <h5><?= htmlspecialchars($admin['name']) ?></h5>
            <p>@<?= htmlspecialchars($admin['username']) ?></p>
          </div>
        </div>
        <a href="logout.php" class="btn-sidebar-logout">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
          <span>Keluar</span>
        </a>
      </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="admin-main">
      <!-- Topbar -->
      <header class="admin-topbar">
        <div class="topbar-left">
          <h1 class="topbar-title"><?= htmlspecialchars($pageTitle ?? 'Dashboard Admin') ?></h1>
        </div>
        <div class="topbar-right">
          <!-- Status Database -->
          <?php if ($currentDriver === 'mysql'): ?>
            <span class="db-status-pill mysql" title="Koneksi MySQL Aktif">
              ● Database MySQL Aktif
            </span>
          <?php elseif (IS_VERCEL): ?>
            <span class="db-status-pill sqlite" title="SQLite sementara di /tmp (reset saat cold start). Hubungkan Cloud MySQL via Environment Variables Vercel untuk data permanen.">
              ● SQLite Sementara (/tmp)
            </span>
          <?php else: ?>
            <span class="db-status-pill sqlite" title="Menggunakan SQLite Fallback (Nyalakan MySQL di XAMPP untuk beralih)">
              ● Database SQLite Aktif
            </span>
          <?php endif; ?>

          <!-- Lihat Website Toko -->
          <a href="../index.php" target="_blank" class="btn-view-store">
            <span>Buka Website</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
          </a>
        </div>
      </header>

      <!-- Content Area -->
      <main class="admin-content">
