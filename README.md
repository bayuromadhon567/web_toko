# BAYU CELL - Website Outlet & Konter HP Modern (Fullstack)

Website resmi **BAYU CELL** — *"Satu Tempat, Semua Kebutuhan Digital"* kini telah dilengkapi dengan sistem **Backend Lengkap, Database MySQL / SQLite, REST API, Panel Admin Interaktif, dan Integrasi Penuh dengan Frontend & WhatsApp**.

---

## 🌟 Arsitektur & Fitur Lengkap

### 1. Database & Backend (PHP & PDO)
- **Database Utama**: MySQL / MariaDB (`bayu_cell_db`).
- **File Skema & Seed Data**: `database/schema.sql`.
- **Auto-Installer & Auto-Migration**: Sistem secara cerdas mendeteksi database. Jika database belum dibuat di MySQL, sistem akan membuatnya secara otomatis beserta seluruh tabel dan seed data awal.
- **Dual-Engine Auto-Fallback**: Jika MySQL di XAMPP belum dinyalakan, backend secara otomatis beralih ke database SQLite (`database/bayu_cell.sqlite`) sehingga aplikasi dan website **tidak pernah crash atau error 500**.
- **Tabel Database**:
  1. `admins` : Akun administrator dengan enkripsi password `password_hash()` BCRYPT.
  2. `categories` : Kategori produk (Pulsa, Paket Internet, Token PLN, dll).
  3. `products` : Data produk, harga, stok, gambar, badge, dan operator.
  4. `services` : Layanan toko (Isi pulsa, pasang tempered glass, servis ringan HP, dll).
  5. `orders` : Transaksi pesanan masuk dari pelanggan beserta nomor pesanan unik (`BC-YYYYMMDD-XXXX`).
  6. `contact_messages` : Kotak masuk pesan dari form pertanyaan pelanggan.
  7. `settings` : Pengaturan dinamis toko (Nama, Slogan, No WhatsApp, Alamat, Jam Operasional).

---

### 2. Panel Admin Modern (`/admin`)
Akses: `http://localhost/web_toko/admin/`

**Akun Login Default:**
- **Username**: `admin`
- **Password**: `admin123`

**Fitur Panel Admin:**
- **Dashboard Ringkasan**: Statistik Total Produk, Pesanan Menunggu, Total Transaksi, dan Total Omset Penjualan Selesai.
- **Kelola Produk (Full CRUD)**:
  - Tambah produk baru dengan modal interaktif.
  - Edit harga, nama, kategori, deskripsi, operator, dan status stok.
  - Hapus produk dengan konfirmasi keamanan.
  - Tombol toggle status Aktif / Nonaktif langsung dari tabel.
- **Kelola Pesanan Masuk**:
  - Filter pesanan berdasarkan status: *Semua*, *Menunggu (Pending)*, *Diproses*, *Selesai*, *Dibatalkan*.
  - Detail data pemesan: Nama, No WhatsApp, Nomor Tujuan / ID PLN, Metode Pembayaran, Catatan.
  - Ubah status pesanan (misal: ubah ke *Selesai*).
  - Tombol **"Chat WA Pelanggan"**: Membuka WhatsApp langsung ke nomor pembeli dengan format pesan follow-up status otomatis!
- **Kelola Kategori**: Tambah dan atur kategori produk beserta ikon emoji.
- **Pesan Masuk Kontak**: Baca pesan dari form pertanyaan, tandai sudah dibaca, atau balas langsung ke WhatsApp pengirim.
- **Pengaturan Toko**:
  - Ubah **Nomor WhatsApp Toko** tanpa sentuh koding (seluruh tombol WhatsApp di website otomatis terupdate).
  - Ubah Nama Toko, Slogan, Alamat Outlet, dan Jam Operasional.
  - Ubah Password Admin.

---

### 3. REST API Backend (`/api`)
Backend menyediakan API berbasis JSON yang aman dan cepat:
- `GET /api/settings.php` : Mengambil informasi profil & nomor WhatsApp toko.
- `GET /api/categories.php` : Mengambil daftar kategori produk aktif.
- `GET /api/products.php` : Mengambil produk (mendukung filter `?category=...&search=...&sort=...`).
- `GET /api/services.php` : Mengambil daftar layanan toko.
- `POST /api/order.php` : Mencatat pesanan ke database, menghasilkan Kode Pesanan resmi (misal: `BC-20261123-9182`), dan mengembalikan tautan WhatsApp yang siap dibuka.
- `POST /api/contact.php` : Menyimpan pertanyaan pelanggan ke database dan mengarahkan ke chat WhatsApp admin.

---

### 4. Integrasi Penuh Frontend
- **Server-Side + Client-Side**: Halaman dapat diakses melalui [index.php](file:///c:/xampp/htdocs/web_toko/index.php) maupun [index.html](file:///c:/xampp/htdocs/web_toko/index.html).
- **Modal Konfirmasi Pesanan**: Saat pelanggan mengklik *"Pesan via WA"*, muncul modal konfirmasi untuk mengisi Nama, Nomor WhatsApp, dan Nomor Tujuan (misal: Nomor HP yang mau diisi pulsa atau ID Pelanggan PLN).
- **Alur Transaksi Real-Time**:
  1. Pelanggan memilih produk dan klik *"Pesan via WA"*.
  2. Pelanggan mengisi formulir checkout singkat.
  3. Sistem mengirim data ke `api/order.php` dan mencatatnya ke tabel `orders`.
  4. WhatsApp pelanggan otomatis terbuka dengan rincian lengkap beserta **Kode Pesanan Resmi**.
  5. Admin dapat langsung melihat pesanan baru di **Dashboard Admin** dan meresponsnya.

---

## 🚀 Cara Menjalankan & Menguji

### A. Lokal (XAMPP)
1. **Jalankan XAMPP**:
   - Buka **XAMPP Control Panel**.
   - Klik **Start** pada modul **Apache** dan **MySQL**.
2. **Buka Website Utama**:
   - `http://localhost/web_toko/` atau `http://localhost/web_toko/index.php`
3. **Buka Panel Admin**:
   - `http://localhost/web_toko/admin/`
   - Masukkan username: `admin` dan password: `admin123`.

*(Catatan: Jika modul MySQL belum dinyalakan di XAMPP, sistem akan otomatis beralih ke SQLite sehingga website tetap dapat dicoba tanpa kendala).*

### B. Deploy ke Vercel
Proyek ini sudah dikonfigurasi untuk Vercel melalui `vercel.json` dan front-controller `api/index.php` (runtime `vercel-php@0.9.0`):

1. **Push perubahan ke GitHub**:
   ```bash
   git add .
   git commit -m "Adapt BAYU CELL for Vercel deployment"
   git push origin main
   ```
2. **Import di Vercel**:
   - Buka [vercel.com](https://vercel.com) → **Add New Project** → pilih repository `bayuromadhon567/web_toko`.
   - Biarkan **Framework Preset** = `Other`, **Build Command** = kosong, **Output Directory** = kosong.
   - Klik **Deploy**.
3. **Environment Variables (Opsional / Disarankan untuk Data Permanen)**:
   - Tanpa env var MySQL, Vercel otomatis menyalin `database/bayu_cell.sqlite` ke `/tmp/bayu_cell.sqlite` (sifat `/tmp` **sementara** — perubahan data akan reset saat container restart/redeploy).
   - Untuk database **permanen**, hubungkan Cloud MySQL (TiDB Cloud, Aiven, Railway, dll) dan tambahkan variabel ini di **Vercel → Settings → Environment Variables**:
     - `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS`, `DB_NAME` (atau cukup `MYSQL_URL`)
     - `DB_SSL=1` (jika provider MySQL mewajibkan SSL)
     - `ADMIN_SESSION_SECRET` (string acak panjang untuk tanda tangan cookie login admin)
   - Import `database/schema.sql` ke Cloud MySQL (atau biarkan auto-import saat akses pertama).

---

## 📁 Struktur Direktori Proyek

```
c:\xampp\htdocs\web_toko\
│
├── vercel.json             # Konfigurasi deployment & routing Vercel (vercel-php)
├── .vercelignore           # Pengecualian file saat upload ke Vercel
├── .gitignore              # Pengecualian file runtime & secret dari Git
├── index.php               # Halaman utama dengan rendering backend & integrasi DB
├── index.html              # Halaman utama versi client-side dengan AJAX API
├── produk.php              # Halaman katalog produk & harga
├── layanan.php             # Halaman layanan & servis HP
├── tentang.php             # Halaman tentang kami
├── kontak.php              # Halaman kontak & lokasi toko
├── login.php               # Redirect cepat ke admin/login.php
├── README.md               # Dokumentasi lengkap proyek
│
├── backend/
│   ├── config.php          # Konfigurasi env var, /tmp Vercel, & signed cookie auth
│   └── db.php              # Koneksi PDO (MySQL env/lokal + SQLite auto-fallback)
│
├── database/
│   ├── schema.sql          # Skema database MySQL + data seed produk lengkap
│   └── bayu_cell.sqlite    # File database SQLite bawaan (disalin ke /tmp di Vercel)
│
├── api/
│   ├── index.php           # Front-controller router untuk Vercel Serverless
│   ├── settings.php        # Endpoint API Pengaturan Toko
│   ├── categories.php      # Endpoint API Kategori Produk
│   ├── products.php        # Endpoint API Produk (Search & Sort)
│   ├── services.php        # Endpoint API Layanan Toko
│   ├── order.php           # Endpoint API Pembuatan Pesanan
│   └── contact.php         # Endpoint API Form Kontak
│
├── admin/
│   ├── index.php           # Dashboard statistik & pesanan terbaru
│   ├── products.php        # Kelola produk (Tambah, Edit, Hapus, Toggle)
│   ├── orders.php          # Kelola transaksi & follow-up WhatsApp
│   ├── categories.php      # Kelola kategori produk
│   ├── messages.php        # Kelola pesan masuk dari pengunjung
│   ├── settings.php        # Form ubah no WA toko, alamat, profil, & password
│   ├── login.php           # Halaman login admin
│   ├── logout.php          # Proses logout admin
│   ├── auth.php            # Session guard keamanan admin
│   ├── header.php          # Sidebar & topbar admin
│   ├── footer.php          # Footer admin
│   ├── css/admin.css       # Desain tema admin dashboard
│   └── js/admin.js         # Interaktivitas modal & konfirmasi
│
├── css/
│   └── style.css           # Styling frontend toko, responsif & modal
│
├── js/
│   ├── products.js         # Data produk cadangan (fallback offline)
│   └── main.js             # Logika interaksi frontend, AJAX API, & live search
│
└── images/                 # Aset logo dan ilustrasi SVG berkualitas tinggi
```
