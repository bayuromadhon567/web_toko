/**
 * BAYU CELL - Admin JavaScript Interactions
 */

document.addEventListener('DOMContentLoaded', () => {
  setupModals();
  setupDeleteConfirmations();
});

// Setup Modal Popups
function setupModals() {
  const openButtons = document.querySelectorAll('[data-modal-open]');
  const closeButtons = document.querySelectorAll('[data-modal-close]');

  openButtons.forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const targetId = btn.getAttribute('data-modal-open');
      const targetModal = document.getElementById(targetId);
      if (targetModal) {
        targetModal.classList.add('open');
      }
    });
  });

  closeButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      const modal = btn.closest('.modal-overlay');
      if (modal) {
        modal.classList.remove('open');
      }
    });
  });

  // Tutup jika klik overlay di luar box
  const overlays = document.querySelectorAll('.modal-overlay');
  overlays.forEach(overlay => {
    overlay.addEventListener('click', (e) => {
      if (e.target === overlay) {
        overlay.classList.remove('open');
      }
    });
  });
}

// Konfirmasi Hapus
function setupDeleteConfirmations() {
  const deleteForms = document.querySelectorAll('.js-confirm-delete');
  deleteForms.forEach(form => {
    form.addEventListener('submit', (e) => {
      const itemName = form.getAttribute('data-item-name') || 'item ini';
      if (!confirm(`Apakah Anda yakin ingin menghapus ${itemName}? Tindakan ini tidak dapat dibatalkan.`)) {
        e.preventDefault();
      }
    });
  });
}
