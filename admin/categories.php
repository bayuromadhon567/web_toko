<?php
/**
 * BAYU CELL - Admin Category Management
 */

$pageTitle = 'Kelola Kategori Produk';
$activePage = 'categories';
require_once __DIR__ . '/header.php';

$db = getDB();
$message = '';
$messageType = '';

// POST Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Tambah Kategori
    if ($action === 'add_category') {
        $name = sanitizeInput($_POST['name'] ?? '');
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        $icon = sanitizeInput($_POST['icon'] ?? '✨');
        $sort = (int)($_POST['sort_order'] ?? 0);

        if (!empty($name) && !empty($slug)) {
            $stmt = $db->prepare("INSERT INTO categories (name, slug, icon, sort_order, is_active) VALUES (:name, :slug, :icon, :sort, 1)");
            $stmt->execute([':name' => $name, ':slug' => $slug, ':icon' => $icon, ':sort' => $sort]);
            $message = 'Kategori baru berhasil ditambahkan!';
            $messageType = 'success';
        }
    }
    // Hapus Kategori
    elseif ($action === 'delete_category') {
        $id = (int)($_POST['category_id'] ?? 0);
        if ($id > 0) {
            $stmt = $db->prepare("DELETE FROM categories WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $message = 'Kategori berhasil dihapus!';
            $messageType = 'success';
        }
    }
}

// Ambil daftar kategori beserta jumlah produk
$stmt = $db->query("
    SELECT c.*, COUNT(p.id) as total_products
    FROM categories c
    LEFT JOIN products p ON p.category_id = c.id
    GROUP BY c.id
    ORDER BY c.sort_order ASC, c.id ASC
");
$categories = $stmt->fetchAll();
?>

<?php if (!empty($message)): ?>
  <div class="alert alert-<?= $messageType ?>">
    <span><?= htmlspecialchars($message) ?></span>
  </div>
<?php endif; ?>

<div class="card-panel">
  <div class="card-panel-header">
    <h3 class="panel-title">Daftar Kategori Produk</h3>
    <button type="button" class="btn btn-primary" data-modal-open="modalAddCat">
      <span>+ Tambah Kategori Baru</span>
    </button>
  </div>

  <div class="table-responsive">
    <table class="data-table">
      <thead>
        <tr>
          <th>Ikon</th>
          <th>Nama Kategori</th>
          <th>Slug URL</th>
          <th>Jumlah Produk</th>
          <th>Urutan</th>
          <th style="text-align: right;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($categories as $cat): ?>
          <tr>
            <td style="font-size: 1.5rem;"><?= htmlspecialchars($cat['icon']) ?></td>
            <td><strong><?= htmlspecialchars($cat['name']) ?></strong></td>
            <td><code><?= htmlspecialchars($cat['slug']) ?></code></td>
            <td>
              <span style="background: rgba(2, 132, 199, 0.1); color: #0284C7; font-weight: 700; padding: 2px 8px; border-radius: 9999px;">
                <?= $cat['total_products'] ?> Produk
              </span>
            </td>
            <td><?= $cat['sort_order'] ?></td>
            <td style="text-align: right;">
              <form method="POST" action="categories.php" class="js-confirm-delete" data-item-name="<?= htmlspecialchars($cat['name']) ?>" style="display:inline;">
                <input type="hidden" name="action" value="delete_category" />
                <input type="hidden" name="category_id" value="<?= $cat['id'] ?>" />
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Tambah Kategori -->
<div class="modal-overlay" id="modalAddCat">
  <div class="modal-box">
    <div class="modal-header">
      <h3 class="modal-title">Tambah Kategori Baru</h3>
      <button type="button" class="close-modal-btn" data-modal-close>✕</button>
    </div>

    <form method="POST" action="categories.php">
      <input type="hidden" name="action" value="add_category" />
      <div class="modal-body">
        <div class="form-group">
          <label class="form-label">Nama Kategori <span style="color:red;">*</span></label>
          <input type="text" name="name" class="form-input" placeholder="Contoh: Powerbank &amp; Baterai" required />
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
          <div class="form-group">
            <label class="form-label">Ikon Emoji</label>
            <input type="text" name="icon" class="form-input" value="⚡" required />
          </div>
          <div class="form-group">
            <label class="form-label">Urutan Tampil (Sort Order)</label>
            <input type="number" name="sort_order" class="form-input" value="10" />
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Kategori</button>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
