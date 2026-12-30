/**
 * BAYU CELL - Main JavaScript File (Full Backend & API Integration)
 * -------------------------------------------------------------
 * File ini mengatur interaksi website, konfigurasi toko, integrasi REST API,
 * pemesanan WhatsApp otomatis dengan pencatatan database, live search, dan filter.
 */

// =============================================================
// KONFIGURASI DEFAULT (Digunakan sebagai fallback jika offline)
// =============================================================
let STORE_CONFIG = {
  storeName: "BAYU CELL",
  slogan: "Satu Tempat, Semua Kebutuhan Digital",
  whatsappNumber: "6281234567890",
  address: "Jl. Pemuda No. 88, Samping Swalayan (Konter Depan), Kota Anda",
  openingHours: "Setiap Hari (Senin - Minggu): 08.00 - 22.00 WIB",
  phoneDisplay: "0812-3456-7890",
  email: "kontak.bayucell@gmail.com"
};

// =============================================================
// STATE APLIKASI
// =============================================================
let currentCategory = "all";
let searchQuery = "";
let currentSort = "default";
let liveProducts = []; // Produk dari backend
let liveCategories = []; // Kategori dari backend
let selectedProductForOrder = null;

// =============================================================
// INISIALISASI
// =============================================================
document.addEventListener("DOMContentLoaded", async () => {
  setupStickyHeader();
  setupScrollSpy();
  setupFloatingWA();
  setupOrderModal();
  setupEventListeners();

  // Load data dari Backend API
  await initAppData();
});

/**
 * Mengambil data pengaturan, kategori, dan produk dari Backend API
 */
async function initAppData() {
  try {
    // 1. Ambil Pengaturan Toko dari Backend API
    const resSettings = await fetch("api/settings.php");
    if (resSettings.ok) {
      const jsonSettings = await resSettings.json();
      if (jsonSettings.success && jsonSettings.data) {
        STORE_CONFIG = { ...STORE_CONFIG, ...jsonSettings.data };
      }
    }
  } catch (err) {
    console.log("Menggunakan pengaturan lokal default (API offline/static mode).");
  }

  // Terapkan pengaturan toko ke tampilan HTML
  applyStoreConfigToUI();

  try {
    // 2. Ambil Kategori dari Backend API
    const resCat = await fetch("api/categories.php");
    if (resCat.ok) {
      const jsonCat = await resCat.json();
      if (jsonCat.success && Array.isArray(jsonCat.data) && jsonCat.data.length > 0) {
        liveCategories = [
          { id: "all", name: "Semua Produk", icon: "✨" },
          ...jsonCat.data.map(c => ({ id: c.slug, name: c.name, icon: c.icon }))
        ];
      }
    }
  } catch (err) {
    console.log("Menggunakan daftar kategori lokal.");
  }

  if (liveCategories.length === 0 && typeof CATEGORIES_LIST !== "undefined") {
    liveCategories = CATEGORIES_LIST;
  }
  renderCategoryFilterTabs(liveCategories);

  try {
    // 3. Ambil Produk dari Backend API
    const resProd = await fetch("api/products.php");
    if (resProd.ok) {
      const jsonProd = await resProd.json();
      if (jsonProd.success && Array.isArray(jsonProd.data) && jsonProd.data.length > 0) {
        liveProducts = jsonProd.data;
      }
    }
  } catch (err) {
    console.log("Menggunakan database produk lokal (products.js).");
  }

  if (liveProducts.length === 0 && typeof PRODUCTS_DATA !== "undefined") {
    liveProducts = PRODUCTS_DATA;
  }

  renderProducts();
}

// =============================================================
// 1. APLIKASIKAN KONFIGURASI TOKO KE ELEMEN HTML
// =============================================================
function applyStoreConfigToUI() {
  const defaultMessage = `Halo ${STORE_CONFIG.storeName}, saya ingin bertanya tentang produk pulsa, paket data, atau aksesoris HP.`;
  const defaultWaUrl = buildWhatsAppUrl(STORE_CONFIG.whatsappNumber, defaultMessage);

  document.querySelectorAll(".js-wa-link").forEach(link => {
    link.href = defaultWaUrl;
    link.setAttribute("target", "_blank");
    link.setAttribute("rel", "noopener noreferrer");
  });

  document.querySelectorAll(".js-store-address").forEach(el => el.textContent = STORE_CONFIG.address);
  document.querySelectorAll(".js-store-hours").forEach(el => el.textContent = STORE_CONFIG.openingHours);
  document.querySelectorAll(".js-store-phone").forEach(el => el.textContent = STORE_CONFIG.phoneDisplay);
  document.querySelectorAll(".js-store-wa-number").forEach(el => el.textContent = STORE_CONFIG.phoneDisplay);
}

// =============================================================
// 2. HELPER GENERATOR LINK WHATSAPP
// =============================================================
function buildWhatsAppUrl(phoneNumber, messageText) {
  let cleanNumber = phoneNumber.toString().replace(/[^0-9]/g, "");
  if (cleanNumber.startsWith("08")) {
    cleanNumber = "62" + cleanNumber.substring(1);
  }
  return `https://api.whatsapp.com/send?phone=${cleanNumber}&text=${encodeURIComponent(messageText)}`;
}

// =============================================================
// 3. RENDER KATEGORI FILTER TABS
// =============================================================
function renderCategoryFilterTabs(categories) {
  const filterContainer = document.getElementById("categoryFilterTabs");
  if (!filterContainer) return;

  filterContainer.innerHTML = categories.map(cat => `
    <button 
      type="button" 
      class="filter-tab ${cat.id === currentCategory ? 'active' : ''}" 
      data-category="${cat.id}"
      aria-label="Filter kategori ${cat.name}"
    >
      <span class="tab-icon">${cat.icon}</span>
      <span class="tab-name">${cat.name}</span>
    </button>
  `).join("");

  const filterTabs = filterContainer.querySelectorAll(".filter-tab");
  filterTabs.forEach(tab => {
    tab.addEventListener("click", () => {
      filterTabs.forEach(t => t.classList.remove("active"));
      tab.classList.add("active");
      currentCategory = tab.dataset.category;
      renderProducts();
    });
  });
}

// =============================================================
// 4. RENDER PRODUK DAN KARTU HARGA
// =============================================================
function renderProducts() {
  const productGrid = document.getElementById("productGrid");
  const productCountEl = document.getElementById("productCount");
  const emptyStateEl = document.getElementById("emptyProductState");

  if (!productGrid) return;

  // Filter Kategori
  let filtered = liveProducts.filter(p => {
    if (currentCategory === "all") return true;
    return p.category === currentCategory;
  });

  // Filter Search
  if (searchQuery.trim() !== "") {
    const q = searchQuery.toLowerCase().trim();
    filtered = filtered.filter(p => 
      (p.name && p.name.toLowerCase().includes(q)) ||
      (p.description && p.description.toLowerCase().includes(q)) ||
      (p.categoryLabel && p.categoryLabel.toLowerCase().includes(q)) ||
      (p.operator && p.operator.toLowerCase().includes(q))
    );
  }

  // Sorting
  if (currentSort === "price-low") {
    filtered.sort((a, b) => a.price - b.price);
  } else if (currentSort === "price-high") {
    filtered.sort((a, b) => b.price - a.price);
  } else if (currentSort === "name-asc") {
    filtered.sort((a, b) => a.name.localeCompare(b.name));
  }

  if (productCountEl) {
    productCountEl.textContent = `Menampilkan ${filtered.length} produk`;
  }

  if (filtered.length === 0) {
    productGrid.innerHTML = "";
    if (emptyStateEl) emptyStateEl.style.display = "block";
    return;
  } else {
    if (emptyStateEl) emptyStateEl.style.display = "none";
  }

  productGrid.innerHTML = filtered.map(product => {
    return `
      <div class="product-card" data-id="${product.id}">
        ${product.badge ? `<span class="product-badge">${product.badge}</span>` : ""}
        
        <div class="product-image-wrap">
          <img 
            src="${product.image}" 
            alt="${product.name}" 
            class="product-image"
            loading="lazy"
            onerror="this.src='images/logo.svg'"
          />
          <span class="product-category-tag">${product.categoryLabel || 'Produk'}</span>
        </div>

        <div class="product-body">
          <div class="product-meta">
            <span class="product-operator">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              ${product.operator || 'All Operator'}
            </span>
            <span class="product-stock-tag">
              <span class="dot-status"></span>
              ${product.stock || 'Tersedia'}
            </span>
          </div>

          <h3 class="product-title" title="${product.name}">${product.name}</h3>
          <p class="product-desc">${product.description || ''}</p>
          
          <div class="product-footer">
            <div class="product-price-box">
              <span class="price-label">Harga Spesial</span>
              <span class="price-value">${product.priceFormatted || 'Rp' + product.price}</span>
            </div>

            <!-- Tombol Buka Modal Order / WhatsApp -->
            <button 
              type="button" 
              class="btn-order-wa"
              onclick="openProductOrderModal('${product.id}')"
              aria-label="Pesan ${product.name} via WhatsApp"
            >
              <svg class="wa-icon" viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.007c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.174.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.203c.043.072.043.419-.101.824z"/>
              </svg>
              <span>Pesan via WA</span>
            </button>
          </div>
        </div>
      </div>
    `;
  }).join("");
}

// =============================================================
// 5. MODAL FORM PEMESANAN & INTEGRASI BACKEND ORDER
// =============================================================
function setupOrderModal() {
  const modal = document.getElementById("frontendOrderModal");
  const closeBtn = document.getElementById("closeOrderModalBtn");
  const cancelBtn = document.getElementById("cancelOrderModalBtn");
  const form = document.getElementById("orderCheckoutForm");

  if (closeBtn) closeBtn.addEventListener("click", closeOrderModal);
  if (cancelBtn) cancelBtn.addEventListener("click", closeOrderModal);
  if (modal) {
    modal.addEventListener("click", (e) => {
      if (e.target === modal) closeOrderModal();
    });
  }

  if (form) {
    form.addEventListener("submit", async (e) => {
      e.preventDefault();
      await handleOrderSubmit();
    });
  }
}

function openProductOrderModal(productId) {
  const product = liveProducts.find(p => p.id === productId || p.code === productId);
  if (!product) return;

  selectedProductForOrder = product;

  // Set rincian produk di modal
  document.getElementById("modalProdName").textContent = product.name;
  document.getElementById("modalProdCategory").textContent = product.categoryLabel || "Produk";
  document.getElementById("modalProdPrice").textContent = product.priceFormatted || "Rp" + product.price;
  document.getElementById("modalProdThumb").src = product.image;

  // Sesuaikan placeholder nomor tujuan (pulsa/data vs aksesoris)
  const targetLabel = document.getElementById("modalTargetLabel");
  const targetInput = document.getElementById("modalOrderTarget");
  
  if (product.category === "pulsa" || product.category === "paket-data") {
    targetLabel.textContent = "Nomor HP Tujuan Pulsa / Kuota";
    targetInput.placeholder = "Contoh: 081234567890";
    targetInput.required = true;
  } else if (product.category === "token-listrik") {
    targetLabel.textContent = "Nomor Meteran / ID Pelanggan PLN";
    targetInput.placeholder = "Contoh: 14238592019";
    targetInput.required = true;
  } else if (product.category === "tempered-glass") {
    targetLabel.textContent = "Tipe / Merk HP Anda";
    targetInput.placeholder = "Contoh: Samsung A54 / Redmi Note 12";
    targetInput.required = false;
  } else {
    targetLabel.textContent = "Keterangan / Tipe HP (Opsional)";
    targetInput.placeholder = "Warna hitam / tipe Type-C / keterangan";
    targetInput.required = false;
  }

  const modal = document.getElementById("frontendOrderModal");
  if (modal) modal.classList.add("open");
}

function closeOrderModal() {
  const modal = document.getElementById("frontendOrderModal");
  if (modal) modal.classList.remove("open");
  selectedProductForOrder = null;
}

/**
 * Kirim pesanan ke Backend API (api/order.php), simpan ke database,
 * dan buka WhatsApp dengan nomor pesanan resmi!
 */
async function handleOrderSubmit() {
  if (!selectedProductForOrder) return;

  const btnSubmit = document.getElementById("btnConfirmOrderWa");
  const originalBtnText = btnSubmit.innerHTML;
  btnSubmit.disabled = true;
  btnSubmit.innerHTML = "Memproses Pesanan...";

  const customerName = document.getElementById("modalOrderName").value;
  const customerPhone = document.getElementById("modalOrderPhone").value;
  const targetNumber = document.getElementById("modalOrderTarget").value;
  const paymentMethod = document.getElementById("modalOrderPayment").value;
  const notes = document.getElementById("modalOrderNotes").value;

  const payload = {
    customer_name: customerName,
    customer_phone: customerPhone,
    product_code: selectedProductForOrder.id,
    target_number: targetNumber,
    payment_method: paymentMethod,
    notes: notes
  };

  try {
    // 1. Coba POST ke Backend API
    const response = await fetch("api/order.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(payload)
    });

    if (response.ok) {
      const result = await response.json();
      if (result.success && result.data && result.data.wa_url) {
        showToast(`Pesanan #${result.data.order_code} tercatat! Mengarahkan ke WhatsApp...`);
        closeOrderModal();
        window.open(result.data.wa_url, "_blank", "noopener,noreferrer");
        return;
      }
    }
  } catch (err) {
    console.log("Koneksi API offline, beralih ke fallback WhatsApp langsung.");
  } finally {
    btnSubmit.disabled = false;
    btnSubmit.innerHTML = originalBtnText;
  }

  // Fallback jika backend offline: Rangkai pesan WA langsung
  const fallbackMessage = `Halo *${STORE_CONFIG.storeName}*! 👋
Saya ingin memesan:
📱 *Produk:* ${selectedProductForOrder.name}
💰 *Harga:* ${selectedProductForOrder.priceFormatted}
👤 *Nama:* ${customerName}
📞 *No. WA:* ${customerPhone}
🎯 *Tujuan/ID:* ${targetNumber || '-'}
💳 *Pembayaran:* ${paymentMethod}
📝 *Catatan:* ${notes || '-'}

Mohon segera diproses. Terima kasih!`;

  const fallbackUrl = buildWhatsAppUrl(STORE_CONFIG.whatsappNumber, fallbackMessage);
  showToast("Membuka WhatsApp...");
  closeOrderModal();
  window.open(fallbackUrl, "_blank", "noopener,noreferrer");
}

// =============================================================
// 6. EVENT LISTENERS (SEARCH, SERVICES, CONTACT FORM)
// =============================================================
function setupEventListeners() {
  // Input Pencarian
  const searchInput = document.getElementById("searchProductInput");
  const clearSearchBtn = document.getElementById("clearSearchBtn");

  if (searchInput) {
    searchInput.addEventListener("input", (e) => {
      searchQuery = e.target.value;
      if (clearSearchBtn) {
        clearSearchBtn.style.display = searchQuery.length > 0 ? "flex" : "none";
      }
      renderProducts();
    });
  }

  if (clearSearchBtn) {
    clearSearchBtn.addEventListener("click", () => {
      if (searchInput) searchInput.value = "";
      searchQuery = "";
      clearSearchBtn.style.display = "none";
      renderProducts();
      searchInput.focus();
    });
  }

  // Dropdown Sort
  const sortSelect = document.getElementById("sortProductSelect");
  if (sortSelect) {
    sortSelect.addEventListener("change", (e) => {
      currentSort = e.target.value;
      renderProducts();
    });
  }

  // Tombol Layanan Toko
  const serviceButtons = document.querySelectorAll(".js-btn-service-wa");
  serviceButtons.forEach(btn => {
    btn.addEventListener("click", (e) => {
      e.preventDefault();
      const serviceName = btn.dataset.serviceName || "Layanan Toko BAYU CELL";
      const message = `Halo *${STORE_CONFIG.storeName}*, saya ingin berkonsultasi mengenai layanan: *${serviceName}*. Apakah sedang tersedia? Terima kasih.`;
      const url = buildWhatsAppUrl(STORE_CONFIG.whatsappNumber, message);
      window.open(url, "_blank", "noopener,noreferrer");
    });
  });

  // Mobile Hamburger Toggle
  const mobileToggle = document.getElementById("mobileToggle");
  const navMenu = document.getElementById("navMenu");
  const navBackdrop = document.getElementById("navBackdrop");

  if (mobileToggle && navMenu) {
    mobileToggle.addEventListener("click", () => {
      const isOpen = navMenu.classList.toggle("open");
      mobileToggle.classList.toggle("open");
      mobileToggle.setAttribute("aria-expanded", isOpen);
      if (navBackdrop) navBackdrop.classList.toggle("open", isOpen);
      document.body.style.overflow = isOpen ? "hidden" : "";
    });

    if (navBackdrop) {
      navBackdrop.addEventListener("click", closeMobileMenu);
    }

    navMenu.querySelectorAll(".nav-link").forEach(link => {
      link.addEventListener("click", closeMobileMenu);
    });
  }

  // Contact Form (Integrasi Backend POST api/contact.php)
  const contactForm = document.getElementById("directContactForm");
  if (contactForm) {
    contactForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const name = document.getElementById("formCustomerName")?.value || "Pelanggan";
      const topic = document.getElementById("formCustomerTopic")?.value || "Pertanyaan Umum";
      const message = document.getElementById("formCustomerMessage")?.value || "";

      try {
        const res = await fetch("api/contact.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ name, topic, message })
        });
        if (res.ok) {
          const json = await res.json();
          if (json.success && json.data && json.data.wa_url) {
            showToast("Pesan dicatat! Mengarahkan ke WhatsApp...");
            window.open(json.data.wa_url, "_blank", "noopener,noreferrer");
            return;
          }
        }
      } catch (err) {
        // Fallback langsung ke WA
      }

      const waText = `Halo *${STORE_CONFIG.storeName}*, saya *${name}*.\nTopik: *${topic}*\nPesan:\n${message}\n\nTerima kasih!`;
      const waUrl = buildWhatsAppUrl(STORE_CONFIG.whatsappNumber, waText);
      showToast("Mengarahkan ke WhatsApp...");
      window.open(waUrl, "_blank", "noopener,noreferrer");
    });
  }

  // Back to top
  const backToTopBtn = document.getElementById("backToTopBtn");
  if (backToTopBtn) {
    window.addEventListener("scroll", () => {
      if (window.scrollY > 400) {
        backToTopBtn.classList.add("visible");
      } else {
        backToTopBtn.classList.remove("visible");
      }
    });

    backToTopBtn.addEventListener("click", () => {
      window.scrollTo({ top: 0, behavior: "smooth" });
    });
  }
}

function closeMobileMenu() {
  const mobileToggle = document.getElementById("mobileToggle");
  const navMenu = document.getElementById("navMenu");
  const navBackdrop = document.getElementById("navBackdrop");

  if (navMenu) navMenu.classList.remove("open");
  if (mobileToggle) {
    mobileToggle.classList.remove("open");
    mobileToggle.setAttribute("aria-expanded", "false");
  }
  if (navBackdrop) navBackdrop.classList.remove("open");
  document.body.style.overflow = "";
}

// =============================================================
// 7. STICKY HEADER & SCROLLSPY
// =============================================================
function setupStickyHeader() {
  const header = document.querySelector(".site-header");
  if (!header) return;

  window.addEventListener("scroll", () => {
    if (window.scrollY > 30) {
      header.classList.add("scrolled");
    } else {
      header.classList.remove("scrolled");
    }
  });
}

function setupScrollSpy() {
  const sections = document.querySelectorAll("section[id]");
  const navLinks = document.querySelectorAll(".nav-link[href^='#']");

  if (!sections.length || !navLinks.length) return;

  window.addEventListener("scroll", () => {
    let current = "";
    const scrollPos = window.scrollY + 120;

    sections.forEach(section => {
      const sectionTop = section.offsetTop;
      const sectionHeight = section.offsetHeight;
      if (scrollPos >= sectionTop && scrollPos < sectionTop + sectionHeight) {
        current = section.getAttribute("id");
      }
    });

    navLinks.forEach(link => {
      link.classList.remove("active");
      if (link.getAttribute("href") === `#${current}`) {
        link.classList.add("active");
      }
    });
  });
}

// =============================================================
// 8. FLOATING WHATSAPP BUTTON
// =============================================================
function setupFloatingWA() {
  const floatingTooltip = document.getElementById("floatingWaTooltip");
  const closeTooltip = document.getElementById("closeWaTooltip");

  if (closeTooltip && floatingTooltip) {
    closeTooltip.addEventListener("click", (e) => {
      e.stopPropagation();
      floatingTooltip.style.display = "none";
    });
  }

  setTimeout(() => {
    if (floatingTooltip) floatingTooltip.classList.add("show");
  }, 2500);
}

// =============================================================
// 9. TOAST NOTIFIKASI
// =============================================================
function showToast(message) {
  let toast = document.getElementById("siteToast");
  if (!toast) {
    toast = document.createElement("div");
    toast.id = "siteToast";
    toast.className = "site-toast";
    document.body.appendChild(toast);
  }

  toast.textContent = message;
  toast.classList.add("show");

  setTimeout(() => {
    toast.classList.remove("show");
  }, 3500);
}
