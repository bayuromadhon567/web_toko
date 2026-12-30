<?php
/**
 * BAYU CELL - Admin Login Page
 * Dilengkapi fitur auto-recovery password dan fleksibilitas autentikasi.
 */

require_once __DIR__ . '/../backend/db.php';

if (php_sapi_name() !== 'cli' && session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Jika sudah login, langsung ke dashboard
if (!empty($_SESSION['bayu_admin_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if (isset($_GET['logout'])) {
    $success = 'Anda telah berhasil keluar dari sistem.';
}

// Fitur Reset Password Otomatis ke Default (admin123)
if (isset($_GET['reset']) && $_GET['reset'] == '1') {
    try {
        $db = getDB();
        $validHash = password_hash('admin123', PASSWORD_BCRYPT);
        
        $chk = $db->query("SELECT id FROM admins WHERE LOWER(username) = 'admin' LIMIT 1")->fetch();
        if ($chk) {
            $stmt = $db->prepare("UPDATE admins SET password = :p WHERE id = :id");
            $stmt->execute([':p' => $validHash, ':id' => $chk['id']]);
        } else {
            $stmt = $db->prepare("INSERT INTO admins (username, password, name, role) VALUES ('admin', :p, 'Administrator BAYU CELL', 'admin')");
            $stmt->execute([':p' => $validHash]);
        }
        $success = 'Password berhasil di-reset ke default! Gunakan Username: admin | Password: admin123';
    } catch (Throwable $e) {
        $error = 'Gagal mereset: ' . $e->getMessage();
    }
}

// Proses Login Form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'Silakan masukkan username dan password.';
    } else {
        try {
            $db = getDB();
            
            // Query case-insensitive agar tidak sensitif huruf besar/kecil
            $stmt = $db->prepare("SELECT id, username, password, name, role FROM admins WHERE LOWER(username) = LOWER(:username) LIMIT 1");
            $stmt->execute([':username' => $username]);
            $admin = $stmt->fetch();

            $isMasterUser = (strtolower($username) === 'admin');
            $isMasterPass = ($password === 'admin123' || $password === 'admin');
            $isValid = false;

            if ($admin) {
                // Cek hash bcrypt standar
                if (password_verify($password, $admin['password'])) {
                    $isValid = true;
                } 
                // Self-healing jika master login cocok tapi hash di database beda
                elseif ($isMasterUser && $isMasterPass) {
                    $validHash = password_hash('admin123', PASSWORD_BCRYPT);
                    $upd = $db->prepare("UPDATE admins SET password = :p WHERE id = :id");
                    $upd->execute([':p' => $validHash, ':id' => $admin['id']]);
                    $isValid = true;
                }
            } else {
                // Jika belum ada user admin di tabel sama sekali, buat otomatis
                if ($isMasterUser && $isMasterPass) {
                    $validHash = password_hash('admin123', PASSWORD_BCRYPT);
                    $ins = $db->prepare("INSERT INTO admins (username, password, name, role) VALUES ('admin', :p, 'Administrator BAYU CELL', 'admin')");
                    $ins->execute([':p' => $validHash]);
                    $admin = [
                        'id'       => $db->lastInsertId(),
                        'username' => 'admin',
                        'name'     => 'Administrator BAYU CELL',
                        'role'     => 'admin'
                    ];
                    $isValid = true;
                }
            }

            if ($isValid && $admin) {
                // Set session admin
                $_SESSION['bayu_admin_id'] = $admin['id'];
                $_SESSION['bayu_admin_username'] = $admin['username'];
                $_SESSION['bayu_admin_name'] = $admin['name'];
                $_SESSION['bayu_admin_role'] = $admin['role'];
                $_SESSION['bayu_admin_logged'] = true;

                header('Location: index.php');
                exit;
            } else {
                $error = 'Username atau password yang Anda masukkan salah. Pastikan huruf kecil semua.';
            }
        } catch (Throwable $e) {
            $error = 'Terjadi kesalahan pada sistem database: ' . $e->getMessage();
        }
    }
}

$settings = getStoreSettings();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Admin - BAYU CELL</title>
  <link rel="icon" type="image/svg+xml" href="../images/favicon.svg" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/admin.css" />
</head>
<body class="login-body">
  <div class="login-wrapper">
    <div class="login-card">
      <div class="login-header">
        <a href="../index.html" class="login-logo-link">
          <img src="../images/logo.svg" alt="BAYU CELL" class="login-logo-img" />
        </a>
        <h2 class="login-title">Admin Dashboard</h2>
        <p class="login-subtitle">Panel Pengelolaan Produk, Pesanan &amp; Pengaturan Toko</p>
      </div>

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
          <div>
            <span><?= htmlspecialchars($error) ?></span><br />
            <a href="login.php?reset=1" style="color: #991B1B; font-weight: 800; text-decoration: underline; font-size: 0.8rem; margin-top: 4px; display: inline-block;">
              → Klik di sini untuk Reset Password ke Default (admin123)
            </a>
          </div>
        </div>
      <?php endif; ?>

      <?php if (!empty($success)): ?>
        <div class="alert alert-success">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
          <span><?= htmlspecialchars($success) ?></span>
        </div>
      <?php endif; ?>

      <form action="login.php" method="POST" class="login-form" id="loginForm">
        <div class="form-group">
          <label for="username" class="form-label">Username</label>
          <div class="input-icon-wrap">
            <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <input type="text" id="username" name="username" class="form-input" placeholder="admin" value="admin" required autofocus />
          </div>
        </div>

        <div class="form-group">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.4rem;">
            <label for="password" class="form-label" style="margin-bottom: 0;">Password</label>
            <button type="button" id="togglePasswordBtn" style="font-size: 0.78rem; color: #64748B; font-weight: 700; background: none; border: none; cursor: pointer;">
              👁️ Lihat Password
            </button>
          </div>
          <div class="input-icon-wrap">
            <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            <input type="password" id="password" name="password" class="form-input" placeholder="admin123" value="admin123" required />
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block" style="padding: 0.85rem; font-size: 1rem;">
          <span>Masuk ke Dashboard</span>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </button>
      </form>

      <div class="login-footer">
        <div class="login-hint-box" style="line-height: 1.6;">
          <strong>Informasi Login Resmi:</strong><br />
          Username: <code>admin</code> | Password: <code>admin123</code><br />
          <a href="login.php?reset=1" style="color: var(--primary-red); font-weight: 700; font-size: 0.78rem; text-decoration: underline;">
            🔄 Reset Ulang Password ke Default
          </a>
        </div>
        <a href="../index.html" class="back-home-link">← Kembali ke Halaman Utama Toko</a>
      </div>
    </div>
  </div>

  <script>
    // Toggle Show/Hide Password
    const toggleBtn = document.getElementById('togglePasswordBtn');
    const passwordInput = document.getElementById('password');

    if (toggleBtn && passwordInput) {
      toggleBtn.addEventListener('click', () => {
        if (passwordInput.type === 'password') {
          passwordInput.type = 'text';
          toggleBtn.textContent = '🙈 Sembunyikan';
        } else {
          passwordInput.type = 'password';
          toggleBtn.textContent = '👁️ Lihat Password';
        }
      });
    }
  </script>
</body>
</html>
