<?php
/**
 * BAYU CELL - Admin Store Settings
 */

$pageTitle = 'Pengaturan Toko';
$activePage = 'settings';
require_once __DIR__ . '/header.php';

$db = getDB();
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // A. UPDATE PENGATURAN TOKO
    if ($action === 'update_settings') {
        $keys = [
            'store_name'      => sanitizeInput($_POST['store_name'] ?? 'BAYU CELL'),
            'store_slogan'    => sanitizeInput($_POST['store_slogan'] ?? 'Satu Tempat, Semua Kebutuhan Digital'),
            'whatsapp_number' => preg_replace('/[^0-9]/', '', sanitizeInput($_POST['whatsapp_number'] ?? '6281234567890')),
            'phone_display'   => sanitizeInput($_POST['phone_display'] ?? '0812-3456-7890'),
            'store_address'   => sanitizeInput($_POST['store_address'] ?? ''),
            'opening_hours'   => sanitizeInput($_POST['opening_hours'] ?? ''),
            'store_email'     => sanitizeInput($_POST['store_email'] ?? '')
        ];

        $stmt = $db->prepare("
            INSERT INTO settings (setting_key, setting_value) 
            VALUES (:k, :v)
            ON DUPLICATE KEY UPDATE setting_value = :v2
        ");

        // Untuk kompatibilitas SQLite & MySQL
        foreach ($keys as $k => $v) {
            $checkStmt = $db->prepare("SELECT COUNT(*) FROM settings WHERE setting_key = :k");
            $checkStmt->execute([':k' => $k]);
            if ($checkStmt->fetchColumn() > 0) {
                $upd = $db->prepare("UPDATE settings SET setting_value = :v WHERE setting_key = :k");
                $upd->execute([':v' => $v, ':k' => $k]);
            } else {
                $ins = $db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (:k, :v)");
                $ins->execute([':k' => $k, ':v' => $v]);
            }
        }

        $message = 'Pengaturan toko berhasil diperbarui! Seluruh tombol WhatsApp di website telah diperbarui otomatis.';
        $messageType = 'success';
        $settings = getStoreSettings();
    }

    // B. UBAH PASSWORD ADMIN
    elseif ($action === 'change_password') {
        $oldPass = trim($_POST['old_password'] ?? '');
        $newPass = trim($_POST['new_password'] ?? '');
        $confirmPass = trim($_POST['confirm_password'] ?? '');

        if (empty($oldPass) || empty($newPass)) {
            $message = 'Password lama dan password baru wajib diisi.';
            $messageType = 'danger';
        } elseif ($newPass !== $confirmPass) {
            $message = 'Konfirmasi password baru tidak cocok!';
            $messageType = 'danger';
        } elseif (strlen($newPass) < 6) {
            $message = 'Password baru minimal harus 6 karakter!';
            $messageType = 'danger';
        } else {
            $adminId = $_SESSION['bayu_admin_id'];
            $st = $db->prepare("SELECT password FROM admins WHERE id = :id");
            $st->execute([':id' => $adminId]);
            $currentHash = $st->fetchColumn();

            if (password_verify($oldPass, $currentHash)) {
                $newHash = password_hash($newPass, PASSWORD_BCRYPT);
                $upd = $db->prepare("UPDATE admins SET password = :p WHERE id = :id");
                $upd->execute([':p' => $newHash, ':id' => $adminId]);
                $message = 'Password admin berhasil diubah!';
                $messageType = 'success';
            } else {
                $message = 'Password lama yang Anda masukkan salah.';
                $messageType = 'danger';
            }
        }
    }
}
?>

<?php if (!empty($message)): ?>
  <div class="alert alert-<?= $messageType ?>">
    <span><?= htmlspecialchars($message) ?></span>
  </div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; align-items: flex-start;">
  <!-- Form Pengaturan Toko -->
  <div class="card-panel">
    <div class="card-panel-header">
      <h3 class="panel-title">Profil &amp; Kontak Toko BAYU CELL</h3>
    </div>

    <form method="POST" action="settings.php" style="padding: 1.75rem;">
      <input type="hidden" name="action" value="update_settings" />

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
        <div class="form-group">
          <label class="form-label">Nama Toko</label>
          <input type="text" name="store_name" class="form-input" value="<?= htmlspecialchars($settings['storeName']) ?>" required />
        </div>
        <div class="form-group">
          <label class="form-label">Slogan Toko</label>
          <input type="text" name="store_slogan" class="form-input" value="<?= htmlspecialchars($settings['slogan']) ?>" required />
        </div>
      </div>

      <!-- KONTROL NOMOR WHATSAPP -->
      <div style="background: rgba(37, 211, 102, 0.08); border: 1.5px solid rgba(37, 211, 102, 0.3); border-radius: var(--radius-md); padding: 1.25rem; margin-bottom: 1.5rem;">
        <label class="form-label" style="color: #15803D; font-size: 0.95rem;">
          💬 Nomor WhatsApp Pemesanan (Sangat Penting)
        </label>
        <p style="font-size: 0.8rem; color: #4B5563; margin-bottom: 0.5rem;">
          Gunakan format internasional tanpa tanda +, contoh: <strong>6281234567890</strong>. Seluruh tombol pemesanan produk dan chat di website akan diarahkan ke nomor ini.
        </p>
        <input 
          type="text" 
          name="whatsapp_number" 
          class="form-input" 
          value="<?= htmlspecialchars($settings['whatsappNumber']) ?>" 
          style="font-size: 1.1rem; font-weight: 800; color: #15803D;"
          required 
        />
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
        <div class="form-group">
          <label class="form-label">Nomor Telepon Tampilan</label>
          <input type="text" name="phone_display" class="form-input" value="<?= htmlspecialchars($settings['phoneDisplay']) ?>" required />
        </div>
        <div class="form-group">
          <label class="form-label">Email Toko</label>
          <input type="email" name="store_email" class="form-input" value="<?= htmlspecialchars($settings['email']) ?>" required />
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Alamat Lengkap Outlet</label>
        <textarea name="store_address" class="form-textarea" rows="2" required><?= htmlspecialchars($settings['address']) ?></textarea>
      </div>

      <div class="form-group">
        <label class="form-label">Jam Operasional Toko</label>
        <input type="text" name="opening_hours" class="form-input" value="<?= htmlspecialchars($settings['openingHours']) ?>" required />
      </div>

      <button type="submit" class="btn btn-primary">
        <span>Simpan Perubahan Pengaturan</span>
      </button>
    </form>
  </div>

  <!-- Form Ganti Password Admin -->
  <div class="card-panel">
    <div class="card-panel-header">
      <h3 class="panel-title">Keamanan Admin</h3>
    </div>

    <form method="POST" action="settings.php" style="padding: 1.75rem;">
      <input type="hidden" name="action" value="change_password" />

      <div class="form-group">
        <label class="form-label">Password Lama</label>
        <input type="password" name="old_password" class="form-input" placeholder="Masukkan password saat ini..." required />
      </div>

      <div class="form-group">
        <label class="form-label">Password Baru</label>
        <input type="password" name="new_password" class="form-input" placeholder="Minimal 6 karakter..." required />
      </div>

      <div class="form-group">
        <label class="form-label">Konfirmasi Password Baru</label>
        <input type="password" name="confirm_password" class="form-input" placeholder="Ulangi password baru..." required />
      </div>

      <button type="submit" class="btn btn-outline btn-block">
        <span>Ganti Password</span>
      </button>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
