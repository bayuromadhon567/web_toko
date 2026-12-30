<?php
/**
 * BAYU CELL - Admin Contact Messages
 */

$pageTitle = 'Pesan Masuk Kontak';
$activePage = 'messages';
require_once __DIR__ . '/header.php';

$db = getDB();
$message = '';
$messageType = '';

// Actions: Mark as Read, Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $msgId = (int)($_POST['message_id'] ?? 0);

    if ($action === 'mark_read' && $msgId > 0) {
        $stmt = $db->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = :id");
        $stmt->execute([':id' => $msgId]);
        $message = 'Pesan telah ditandai sebagai sudah dibaca.';
        $messageType = 'success';
    } elseif ($action === 'delete_message' && $msgId > 0) {
        $stmt = $db->prepare("DELETE FROM contact_messages WHERE id = :id");
        $stmt->execute([':id' => $msgId]);
        $message = 'Pesan berhasil dihapus.';
        $messageType = 'success';
    }
}

$stmt = $db->query("SELECT * FROM contact_messages ORDER BY id DESC");
$messages = $stmt->fetchAll();
?>

<?php if (!empty($message)): ?>
  <div class="alert alert-<?= $messageType ?>">
    <span><?= htmlspecialchars($message) ?></span>
  </div>
<?php endif; ?>

<div class="card-panel">
  <div class="card-panel-header">
    <h3 class="panel-title">Kotak Masuk Pesan Pelanggan</h3>
    <span style="font-size: 0.85rem; color: #64748B;">Total: <?= count($messages) ?> pesan</span>
  </div>

  <div class="table-responsive">
    <table class="data-table">
      <thead>
        <tr>
          <th>Status</th>
          <th>Waktu</th>
          <th>Pengirim</th>
          <th>Topik Kebutuhan</th>
          <th>Isi Pesan</th>
          <th style="text-align: right;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($messages)): ?>
          <tr>
            <td colspan="6" style="text-align: center; padding: 3rem; color: #94A3B8;">
              Belum ada pesan kontak dari pelanggan.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($messages as $msg): ?>
            <tr style="<?= empty($msg['is_read']) ? 'background: rgba(220, 38, 38, 0.03);' : '' ?>">
              <td>
                <?php if (empty($msg['is_read'])): ?>
                  <span style="background: #FEE2E2; color: #DC2626; font-size: 0.72rem; font-weight: 800; padding: 2px 7px; border-radius: 9999px;">
                    BARU
                  </span>
                <?php else: ?>
                  <span style="color: #94A3B8; font-size: 0.8rem;">Dibaca</span>
                <?php endif; ?>
              </td>
              <td><?= date('d M Y, H:i', strtotime($msg['created_at'])) ?></td>
              <td>
                <strong><?= htmlspecialchars($msg['name']) ?></strong><br />
                <span style="font-size: 0.8rem; color: #64748B;"><?= htmlspecialchars($msg['phone']) ?></span>
              </td>
              <td>
                <span style="font-weight: 700; color: #0284C7;">
                  <?= htmlspecialchars($msg['topic']) ?>
                </span>
              </td>
              <td>
                <p style="font-size: 0.88rem; color: #334155; max-width: 380px;">
                  <?= nl2br(htmlspecialchars($msg['message'])) ?>
                </p>
              </td>
              <td style="text-align: right;">
                <div style="display: flex; gap: 0.35rem; justify-content: flex-end;">
                  <?php if (!empty($msg['phone']) && $msg['phone'] !== '-'): ?>
                    <a 
                      href="<?= generateWhatsAppUrl($msg['phone'], "Halo kak {$msg['name']}, kami dari BAYU CELL menanggapi pertanyaan Anda mengenai {$msg['topic']}.") ?>" 
                      target="_blank" 
                      class="btn btn-success btn-sm"
                      title="Balas di WhatsApp"
                    >
                      Balas WA
                    </a>
                  <?php endif; ?>

                  <?php if (empty($msg['is_read'])): ?>
                    <form method="POST" action="messages.php" style="display:inline;">
                      <input type="hidden" name="action" value="mark_read" />
                      <input type="hidden" name="message_id" value="<?= $msg['id'] ?>" />
                      <button type="submit" class="btn btn-outline btn-sm">Tandai Dibaca</button>
                    </form>
                  <?php endif; ?>

                  <form method="POST" action="messages.php" class="js-confirm-delete" data-item-name="pesan ini" style="display:inline;">
                    <input type="hidden" name="action" value="delete_message" />
                    <input type="hidden" name="message_id" value="<?= $msg['id'] ?>" />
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

<?php require_once __DIR__ . '/footer.php'; ?>
