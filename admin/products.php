<?php
/**
 * BAYU CELL - Admin Product Management (Full CRUD)
 */

$pageTitle = 'Kelola Produk & Harga';
$activePage = 'products';
require_once __DIR__ . '/header.php';

$db = getDB();
$message = '';
$messageType = '';

// 1. HANDLER POST ACTIONS (Tambah, Edit, Hapus, Toggle)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // A. TAMBAH PRODUK BARU
    if ($action === 'add_product') {
        $name = sanitizeInput($_POST['name'] ?? '');
        $categoryId = (int)($_POST['category_id'] ?? 1);
        $price = (float)($_POST['price'] ?? 0);
        $badge = sanitizeInput($_POST['badge'] ?? null) ?: null;
        $operator = sanitizeInput($_POST['operator'] ?? 'All Operator');
        $stockStatus = sanitizeInput($_POST['stock_status'] ?? 'Stok Ready');
        $description = sanitizeInput($_POST['description'] ?? '');
        $image = sanitizeInput($_POST['image'] ?? 'images/pulsa.svg');

        if (!empty($name) && $price > 0) {
            $code = 'prd-' . time() . '-' . rand(10, 99);
            $priceFormatted = formatRupiah($price);

            $stmt = $db->prepare("
                INSERT INTO products (
                    code, category_id, name, price, price_formatted, 
                    image, badge, description, stock_status, operator, is_active
                ) VALUES (
                    :code, :cat_id, :name, :price, :price_fmt, 
                    :image, :badge, :desc, :stock, :operator, 1
                )
            ");
            $stmt->execute([
                ':code'      => $code,
                ':cat_id'    => $categoryId,
                ':name'      => $name,
                ':price'     => $price,
                ':price_fmt' => $priceFormatted,
                ':image'     => $image,
                ':badge'     => $badge,
                ':desc'      => $description,
                ':stock'     => $stockStatus,
                ':operator'  => $operator
            ]);
            $message = 'Produk baru berhasil ditambahkan!';
            $messageType = 'success';
        } else {
            $message = 'Gagal: Nama produk dan harga wajib diisi!';
            $messageType = 'danger';
        }
    }

    // B. EDIT PRODUK
    elseif ($action === 'edit_product') {
        $id = (int)($_POST['product_id'] ?? 0);
        $name = sanitizeInput($_POST['name'] ?? '');
        $categoryId = (int)($_POST['category_id'] ?? 1);
        $price = (float)($_POST['price'] ?? 0);
        $badge = sanitizeInput($_POST['badge'] ?? null) ?: null;
        $operator = sanitizeInput($_POST['operator'] ?? 'All Operator');
        $stockStatus = sanitizeInput($_POST['stock_status'] ?? 'Stok Ready');
        $description = sanitizeInput($_POST['description'] ?? '');
        $image = sanitizeInput($_POST['image'] ?? 'images/pulsa.svg');

        if ($id > 0 && !empty($name) && $price > 0) {
            $priceFormatted = formatRupiah($price);
            $stmt = $db->prepare("
                UPDATE products SET
                    category_id = :cat_id,
                    name = :name,
                    price = :price,
                    price_formatted = :price_fmt,
                    image = :image,
                    badge = :badge,
                    description = :desc,
                    stock_status = :stock,
                    operator = :operator
                WHERE id = :id
            ");
            $stmt->execute([
                ':cat_id'    => $categoryId,
                ':name'      => $name,
                ':price'     => $price,
                ':price_fmt' => $priceFormatted,
                ':image'     => $image,
                ':badge'     => $badge,
                ':desc'      => $description,
                ':stock'     => $stockStatus,
                ':operator'  => $operator,
                ':id'        => $id
            ]);
            $message = 'Data produk berhasil diperbarui!';
            $messageType = 'success';
        } else {
            $message = 'Gagal: Rincian produk tidak valid.';
            $messageType = 'danger';
        }
    }

    // C. HAPUS PRODUK
    elseif ($action === 'delete_product') {
        $id = (int)($_POST['product_id'] ?? 0);
        if ($id > 0) {
            $stmt = $db->prepare("DELETE FROM products WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $message = 'Produk berhasil dihapus!';
            $messageType = 'success';
        }
    }

    // D. TOGGLE STATUS AKTIF
    elseif ($action === 'toggle_status') {
        $id = (int)($_POST['product_id'] ?? 0);
        $current = (int)($_POST['current_status'] ?? 1);
        $newStatus = ($current === 1) ? 0 : 1;

        if ($id > 0) {
            $stmt = $db->prepare("UPDATE products SET is_active = :status WHERE id = :id");
            $stmt->execute([':status' => $newStatus, ':id' => $id]);
            $message = 'Status visibilitas produk berhasil diperbarui!';
            $messageType = 'success';
        }
    }
}

// 2. QUERY DAFTAR KATEGORI UNTUK FORM & FILTER
$categories = $db->query("SELECT id, slug, name, icon FROM categories ORDER BY sort_order ASC")->fetchAll();

// 3. QUERY PRODUK DENGAN FILTER & SEARCH
$filterCat = sanitizeInput($_GET['category'] ?? 'all');
$search = sanitizeInput($_GET['search'] ?? '');

$sql = "
    SELECT p.*, c.name as category_name
    FROM products p
    JOIN categories c ON p.category_id = c.id
    WHERE 1=1
";
$params = [];

if ($filterCat !== 'all' && $filterCat !== '') {
    $sql .= " AND c.slug = :cat";
    $params[':cat'] = $filterCat;
}

if (!empty($search)) {
    $sql .= " AND (p.name LIKE :q OR p.code LIKE :q OR p.operator LIKE :q)";
    $params[':q'] = "%{$search}%";
}

$sql .= " ORDER BY p.id DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<!-- Alert Feedback -->
<?php if (!empty($message)): ?>
  <div class="alert alert-<?= $messageType ?>">
    <span><?= htmlspecialchars($message) ?></span>
  </div>
<?php endif; ?>

<!-- PANEL DATA PRODUK -->
<div class="card-panel">
  <div class="card-panel-header">
    <div>
      <h3 class="panel-title">Daftar Produk &amp; Layanan</h3>
      <span style="font-size: 0.85rem; color: #64748B;">Total: <?= count($products) ?> produk ditemukan</span>
    </div>

    <div class="panel-actions">
      <!-- Form Pencarian & Filter -->
      <form method="GET" action="products.php" style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
        <input 
          type="text" 
          name="search" 
          class="form-input" 
          placeholder="Cari produk..." 
          value="<?= htmlspecialchars($search) ?>" 
          style="padding: 0.5rem 0.85rem; width: 180px;"
        />
        <select name="category" class="form-select" style="padding: 0.5rem 0.85rem; width: 170px;" onchange="this.form.submit()">
          <option value="all">Semua Kategori</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= htmlspecialchars($cat['slug']) ?>" <?= $filterCat === $cat['slug'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($cat['icon'] . ' ' . $cat['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-outline btn-sm">Cari</button>
        <?php if (!empty($search) || $filterCat !== 'all'): ?>
          <a href="products.php" class="btn btn-outline btn-sm" title="Reset filter">Reset</a>
        <?php endif; ?>
      </form>

      <!-- Tombol Buka Modal Tambah Produk -->
      <button type="button" class="btn btn-primary" data-modal-open="modalAddProduct">
        <span>+ Tambah Produk Baru</span>
      </button>
    </div>
  </div>

  <div class="table-responsive">
    <table class="data-table">
      <thead>
        <tr>
          <th>Gambar</th>
          <th>Nama Produk &amp; Operator</th>
          <th>Kategori</th>
          <th>Harga</th>
          <th>Stok Status</th>
          <th>Visibilitas</th>
          <th style="text-align: right;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($products)): ?>
          <tr>
            <td colspan="7" style="text-align: center; padding: 3rem; color: #94A3B8;">
              Tidak ada produk yang cocok dengan pencarian atau filter Anda.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($products as $prod): ?>
            <tr>
              <td>
                <img 
                  src="../<?= htmlspecialchars($prod['image']) ?>" 
                  alt="<?= htmlspecialchars($prod['name']) ?>" 
                  class="prod-thumb-mini"
                  onerror="this.src='../images/logo.svg'"
                />
              </td>
              <td>
                <strong><?= htmlspecialchars($prod['name']) ?></strong>
                <?php if (!empty($prod['badge'])): ?>
                  <span style="background: rgba(220, 38, 38, 0.1); color: var(--primary-red); font-size: 0.72rem; font-weight: 800; padding: 2px 6px; border-radius: 4px; margin-left: 4px;">
                    <?= htmlspecialchars($prod['badge']) ?>
                  </span>
                <?php endif; ?>
                <br />
                <span style="font-size: 0.8rem; color: #64748B;">
                  Kode: <code><?= htmlspecialchars($prod['code']) ?></code> • Operator: <?= htmlspecialchars($prod['operator']) ?>
                </span>
              </td>
              <td>
                <span style="font-size: 0.85rem; font-weight: 700; color: #334155;">
                  <?= htmlspecialchars($prod['category_name']) ?>
                </span>
              </td>
              <td>
                <strong style="color: var(--primary-red); font-size: 1rem;">
                  <?= htmlspecialchars($prod['price_formatted']) ?>
                </strong>
              </td>
              <td>
                <span style="font-size: 0.85rem; color: #16A34A; font-weight: 600;">
                  ● <?= htmlspecialchars($prod['stock_status']) ?>
                </span>
              </td>
              <td>
                <form method="POST" action="products.php" style="display:inline;">
                  <input type="hidden" name="action" value="toggle_status" />
                  <input type="hidden" name="product_id" value="<?= $prod['id'] ?>" />
                  <input type="hidden" name="current_status" value="<?= $prod['is_active'] ?>" />
                  <button type="submit" class="btn btn-sm <?= $prod['is_active'] ? 'btn-success' : 'btn-outline' ?>" title="Klik untuk mengubah status">
                    <?= $prod['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                  </button>
                </form>
              </td>
              <td style="text-align: right;">
                <div style="display: flex; gap: 0.35rem; justify-content: flex-end;">
                  <!-- Tombol Edit Modal -->
                  <button 
                    type="button" 
                    class="btn btn-outline btn-sm js-btn-edit-prod"
                    data-id="<?= $prod['id'] ?>"
                    data-name="<?= htmlspecialchars($prod['name']) ?>"
                    data-category="<?= $prod['category_id'] ?>"
                    data-price="<?= $prod['price'] ?>"
                    data-badge="<?= htmlspecialchars($prod['badge'] ?? '') ?>"
                    data-operator="<?= htmlspecialchars($prod['operator']) ?>"
                    data-stock="<?= htmlspecialchars($prod['stock_status']) ?>"
                    data-desc="<?= htmlspecialchars($prod['description'] ?? '') ?>"
                    data-image="<?= htmlspecialchars($prod['image']) ?>"
                  >
                    Edit
                  </button>

                  <!-- Tombol Hapus -->
                  <form method="POST" action="products.php" class="js-confirm-delete" data-item-name="<?= htmlspecialchars($prod['name']) ?>" style="display:inline;">
                    <input type="hidden" name="action" value="delete_product" />
                    <input type="hidden" name="product_id" value="<?= $prod['id'] ?>" />
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- =========================================================================
     MODAL 1: TAMBAH PRODUK BARU
     ========================================================================= -->
<div class="modal-overlay" id="modalAddProduct">
  <div class="modal-box">
    <div class="modal-header">
      <h3 class="modal-title">Tambah Produk Baru</h3>
      <button type="button" class="close-modal-btn" data-modal-close>✕</button>
    </div>

    <form method="POST" action="products.php">
      <input type="hidden" name="action" value="add_product" />
      <div class="modal-body">
        <div class="form-group">
          <label class="form-label">Nama Produk <span style="color:red;">*</span></label>
          <input type="text" name="name" class="form-input" placeholder="Contoh: Pulsa Rp10.000 (Semua Operator)" required />
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
          <div class="form-group">
            <label class="form-label">Kategori <span style="color:red;">*</span></label>
            <select name="category_id" class="form-select" required>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['icon'] . ' ' . $cat['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label">Harga (Rupiah) <span style="color:red;">*</span></label>
            <input type="number" name="price" class="form-input" placeholder="11000" min="500" step="500" required />
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
          <div class="form-group">
            <label class="form-label">Operator / Tipe</label>
            <input type="text" name="operator" class="form-input" placeholder="All Operator / Telkomsel / Aksesoris" value="All Operator" />
          </div>

          <div class="form-group">
            <label class="form-label">Badge Label (Opsional)</label>
            <input type="text" name="badge" class="form-input" placeholder="Paling Laris / Populer / Promo" />
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
          <div class="form-group">
            <label class="form-label">Status Stok</label>
            <select name="stock_status" class="form-select">
              <option value="Ready 24 Jam">Ready 24 Jam</option>
              <option value="Stok Ready">Stok Ready</option>
              <option value="Tersedia">Tersedia</option>
              <option value="Stok Terbatas">Stok Terbatas</option>
              <option value="Habis">Habis</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label">Ikon / Gambar Produk</label>
            <select name="image" class="form-select">
              <option value="images/pulsa.svg">⚡ Gambar Pulsa</option>
              <option value="images/paket-data.svg">📶 Gambar Paket Internet</option>
              <option value="images/token-listrik.svg">💡 Gambar Token Listrik PLN</option>
              <option value="images/kartu-perdana.svg">💳 Gambar Kartu Perdana</option>
              <option value="images/charger.svg">🔌 Gambar Charger &amp; Kabel</option>
              <option value="images/tempered-glass.svg">🛡️ Gambar Tempered Glass</option>
              <option value="images/headset.svg">🎧 Gambar Headset / Audio</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Deskripsi Singkat</label>
          <textarea name="description" class="form-textarea" placeholder="Tuliskan spesifikasi, kuota, atau keterangan produk..." rows="3"></textarea>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Produk</button>
      </div>
    </form>
  </div>
</div>

<!-- =========================================================================
     MODAL 2: EDIT PRODUK
     ========================================================================= -->
<div class="modal-overlay" id="modalEditProduct">
  <div class="modal-box">
    <div class="modal-header">
      <h3 class="modal-title">Edit Data Produk</h3>
      <button type="button" class="close-modal-btn" data-modal-close>✕</button>
    </div>

    <form method="POST" action="products.php">
      <input type="hidden" name="action" value="edit_product" />
      <input type="hidden" name="product_id" id="editProductId" />

      <div class="modal-body">
        <div class="form-group">
          <label class="form-label">Nama Produk <span style="color:red;">*</span></label>
          <input type="text" name="name" id="editProductName" class="form-input" required />
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
          <div class="form-group">
            <label class="form-label">Kategori <span style="color:red;">*</span></label>
            <select name="category_id" id="editProductCategory" class="form-select" required>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['icon'] . ' ' . $cat['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label">Harga (Rupiah) <span style="color:red;">*</span></label>
            <input type="number" name="price" id="editProductPrice" class="form-input" min="500" step="500" required />
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
          <div class="form-group">
            <label class="form-label">Operator / Tipe</label>
            <input type="text" name="operator" id="editProductOperator" class="form-input" />
          </div>

          <div class="form-group">
            <label class="form-label">Badge Label</label>
            <input type="text" name="badge" id="editProductBadge" class="form-input" />
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
          <div class="form-group">
            <label class="form-label">Status Stok</label>
            <select name="stock_status" id="editProductStock" class="form-select">
              <option value="Ready 24 Jam">Ready 24 Jam</option>
              <option value="Stok Ready">Stok Ready</option>
              <option value="Tersedia">Tersedia</option>
              <option value="Stok Terbatas">Stok Terbatas</option>
              <option value="Habis">Habis</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label">Gambar</label>
            <select name="image" id="editProductImage" class="form-select">
              <option value="images/pulsa.svg">⚡ Gambar Pulsa</option>
              <option value="images/paket-data.svg">📶 Gambar Paket Internet</option>
              <option value="images/token-listrik.svg">💡 Gambar Token Listrik PLN</option>
              <option value="images/kartu-perdana.svg">💳 Gambar Kartu Perdana</option>
              <option value="images/charger.svg">🔌 Gambar Charger &amp; Kabel</option>
              <option value="images/tempered-glass.svg">🛡️ Gambar Tempered Glass</option>
              <option value="images/headset.svg">🎧 Gambar Headset / Audio</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Deskripsi Singkat</label>
          <textarea name="description" id="editProductDesc" class="form-textarea" rows="3"></textarea>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<script>
// Handler isi data form modal edit saat tombol Edit diklik
document.querySelectorAll('.js-btn-edit-prod').forEach(btn => {
  btn.addEventListener('click', () => {
    document.getElementById('editProductId').value = btn.dataset.id;
    document.getElementById('editProductName').value = btn.dataset.name;
    document.getElementById('editProductCategory').value = btn.dataset.category;
    document.getElementById('editProductPrice').value = btn.dataset.price;
    document.getElementById('editProductBadge').value = btn.dataset.badge;
    document.getElementById('editProductOperator').value = btn.dataset.operator;
    document.getElementById('editProductStock').value = btn.dataset.stock;
    document.getElementById('editProductDesc').value = btn.dataset.desc;
    document.getElementById('editProductImage').value = btn.dataset.image;

    document.getElementById('modalEditProduct').classList.add('open');
  });
});
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
