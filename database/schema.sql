-- =============================================================================
-- DATABASE SCHEMA: BAYU CELL (Outlet & Konter HP Modern)
-- Database Name: bayu_cell_db
-- =============================================================================

CREATE DATABASE IF NOT EXISTS `bayu_cell_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `bayu_cell_db`;

-- -----------------------------------------------------------------------------
-- 1. Table: admins
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) DEFAULT NULL,
  `role` VARCHAR(20) DEFAULT 'admin',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 2. Table: settings
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `setting_key` VARCHAR(100) NOT NULL UNIQUE,
  `setting_value` TEXT NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 3. Table: categories
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `slug` VARCHAR(50) NOT NULL UNIQUE,
  `name` VARCHAR(100) NOT NULL,
  `icon` VARCHAR(10) DEFAULT '✨',
  `sort_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 4. Table: products
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(50) NOT NULL UNIQUE,
  `category_id` INT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `price` DECIMAL(12, 2) NOT NULL,
  `price_formatted` VARCHAR(50) NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `badge` VARCHAR(50) DEFAULT NULL,
  `description` TEXT DEFAULT NULL,
  `stock_status` VARCHAR(50) DEFAULT 'Stok Ready',
  `operator` VARCHAR(100) DEFAULT 'All Operator',
  `is_featured` TINYINT(1) DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_product_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 5. Table: services
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `services` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(150) NOT NULL UNIQUE,
  `icon` VARCHAR(10) DEFAULT '⚡',
  `badge` VARCHAR(50) DEFAULT NULL,
  `price_note` VARCHAR(100) NOT NULL,
  `description` TEXT NOT NULL,
  `features` TEXT NOT NULL,
  `sort_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 6. Table: orders
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_code` VARCHAR(50) NOT NULL UNIQUE,
  `customer_name` VARCHAR(100) NOT NULL,
  `customer_phone` VARCHAR(30) NOT NULL,
  `product_id` INT DEFAULT NULL,
  `product_name` VARCHAR(255) NOT NULL,
  `price` DECIMAL(12, 2) NOT NULL,
  `target_number` VARCHAR(100) DEFAULT NULL,
  `notes` TEXT DEFAULT NULL,
  `payment_method` VARCHAR(50) DEFAULT 'WhatsApp / QRIS',
  `status` ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
  `wa_message` TEXT DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 7. Table: contact_messages
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `topic` VARCHAR(100) NOT NULL,
  `message` TEXT NOT NULL,
  `is_read` TINYINT(1) DEFAULT 0,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================================
-- SEED DATA
-- =============================================================================

-- 1. Default Admin (Password: admin123)
-- Hash generated via password_hash('admin123', PASSWORD_BCRYPT)
INSERT INTO `admins` (`id`, `username`, `password`, `name`, `email`, `role`) VALUES
(1, 'admin', '$2y$10$iA9ibwTUaTSzVfbxQZtiCucl8DDsjoWTJLPhgvBx7i04dtvVi727W', 'Administrator BAYU CELL', 'admin@bayucell.com', 'admin')
ON DUPLICATE KEY UPDATE `password`='$2y$10$iA9ibwTUaTSzVfbxQZtiCucl8DDsjoWTJLPhgvBx7i04dtvVi727W', `username`='admin';

-- 2. Default Store Settings
INSERT INTO `settings` (`setting_key`, `setting_value`, `description`) VALUES
('store_name', 'BAYU CELL', 'Nama Toko / Konter'),
('store_slogan', 'Satu Tempat, Semua Kebutuhan Digital', 'Slogan Resmi Toko'),
('whatsapp_number', '6281234567890', 'Nomor WhatsApp Pemesanan (format internasional tanpa +)'),
('phone_display', '0812-3456-7890', 'Nomor Telepon Tampilan'),
('store_address', 'Jl. Pemuda No. 88, Samping Swalayan (Konter Depan), Kota Anda', 'Alamat Lengkap Outlet'),
('opening_hours', 'Setiap Hari (Senin - Minggu): 08.00 - 22.00 WIB', 'Jam Operasional Toko'),
('store_email', 'kontak.bayucell@gmail.com', 'Alamat Email Toko'),
('hero_title', 'Selamat Datang di BAYU CELL', 'Judul Banner Utama')
ON DUPLICATE KEY UPDATE `setting_key`=`setting_key`;

-- 3. Categories
INSERT INTO `categories` (`id`, `slug`, `name`, `icon`, `sort_order`, `is_active`) VALUES
(1, 'pulsa', 'Pulsa All Operator', '⚡', 1, 1),
(2, 'paket-data', 'Paket Internet', '📶', 2, 1),
(3, 'token-listrik', 'Token Listrik', '💡', 3, 1),
(4, 'perdana', 'Kartu Perdana', '💳', 4, 1),
(5, 'charger', 'Charger & Kabel', '🔌', 5, 1),
(6, 'tempered-glass', 'Tempered Glass', '🛡️', 6, 1),
(7, 'aksesoris', 'Headset & Aksesoris', '🎧', 7, 1)
ON DUPLICATE KEY UPDATE `slug`=`slug`;

-- 4. Products
INSERT INTO `products` (`code`, `category_id`, `name`, `price`, `price_formatted`, `image`, `badge`, `description`, `stock_status`, `operator`, `is_featured`, `is_active`) VALUES
-- Pulsa
('pls-01', 1, 'Pulsa Rp10.000 (Semua Operator)', 11000.00, 'Rp11.000', 'images/pulsa.svg', 'Paling Laris', 'Tersedia untuk Telkomsel, Indosat, XL, Axis, Tri, dan Smartfren. Masuk dalam 5-10 detik.', 'Ready 24 Jam', 'All Operator', 1, 1),
('pls-02', 1, 'Pulsa Rp5.000 (Semua Operator)', 6500.00, 'Rp6.500', 'images/pulsa.svg', 'Hemat', 'Nominal kecil untuk perpanjang masa aktif kartu atau darurat pulsa.', 'Ready 24 Jam', 'All Operator', 0, 1),
('pls-03', 1, 'Pulsa Rp20.000 (Semua Operator)', 21000.00, 'Rp21.000', 'images/pulsa.svg', NULL, 'Isi pulsa cepat dan aman tanpa antre, cocok untuk beli paket harian.', 'Ready 24 Jam', 'All Operator', 0, 1),
('pls-04', 1, 'Pulsa Rp50.000 (Semua Operator)', 51000.00, 'Rp51.000', 'images/pulsa.svg', 'Populer', 'Pilihan favorit untuk aktivasi paket internet bulanan semua operator.', 'Ready 24 Jam', 'All Operator', 1, 1),
('pls-05', 1, 'Pulsa Rp100.000 (Semua Operator)', 100000.00, 'Rp100.000', 'images/pulsa.svg', 'Harga Spesial', 'Pulsa nominal besar harga pas tanpa biaya admin berlebih. Masa aktif panjang.', 'Ready 24 Jam', 'All Operator', 0, 1),

-- Paket Internet
('pkt-01', 2, 'Paket Data Hemat 3GB / 7 Hari', 15000.00, 'Rp15.000', 'images/paket-data.svg', 'Termurah', 'Kuota utama 24 jam full tanpa dibagi-bagi, cocok untuk mingguan hemat.', 'Tersedia', 'Telkomsel / XL / Axis / Tri', 1, 1),
('pkt-02', 2, 'Paket Internet 10GB / 30 Hari', 35000.00, 'Rp35.000', 'images/paket-data.svg', 'Terlaris', 'Kuota reguler 30 hari + bonus akses aplikasi sosmed & YouTube.', 'Tersedia', 'All Operator', 1, 1),
('pkt-03', 2, 'Paket Unlimited Sosmed & Chat 30 Hari', 55000.00, 'Rp55.000', 'images/paket-data.svg', 'Pilihan Favorit', 'Bebas WhatsApp, Instagram, TikTok, Facebook tanpa khawatir kuota habis.', 'Tersedia', 'Indosat / Tri / Smartfren', 0, 1),
('pkt-04', 2, 'Paket Data Jumbo 25GB + Nelpon 30 Hari', 75000.00, 'Rp75.000', 'images/paket-data.svg', 'Super Kuota', '25GB Kuota Utama 4G/5G + Nelpon sepuasnya ke sesama operator.', 'Tersedia', 'Telkomsel / XL', 0, 1),
('pkt-05', 2, 'Paket Internet Sultan 50GB / 30 Hari', 100000.00, 'Rp100.000', 'images/paket-data.svg', 'Kapasitas Besar', 'Streaming 4K, meeting online, download, dan gaming bebas buffering sebulan penuh.', 'Tersedia', 'All Operator', 1, 1),

-- Token Listrik
('tkn-01', 3, 'Token Listrik PLN Rp20.000', 22500.00, 'Rp22.500', 'images/token-listrik.svg', '24 Jam', 'Stroom PLN prabayar. Kode token 20 digit dikirim langsung ke WhatsApp Anda.', 'Ready 24 Jam', 'PLN Prabayar', 1, 1),
('tkn-02', 3, 'Token Listrik PLN Rp50.000', 52500.00, 'Rp52.500', 'images/token-listrik.svg', 'Populer', 'Pilihan pas untuk kebutuhan listrik rumah tangga mingguan/bulanan.', 'Ready 24 Jam', 'PLN Prabayar', 1, 1),
('tkn-03', 3, 'Token Listrik PLN Rp100.000', 102500.00, 'Rp102.500', 'images/token-listrik.svg', 'Hemat Admin', 'Nominal besar, kWh maksimal langsung masuk meteran tanpa ribet.', 'Ready 24 Jam', 'PLN Prabayar', 0, 1),
('tkn-04', 3, 'Token Listrik PLN Rp200.000', 202500.00, 'Rp202.500', 'images/token-listrik.svg', NULL, 'Untuk rumah atau usaha dengan pemakaian listrik daya tinggi.', 'Ready 24 Jam', 'PLN Prabayar', 0, 1),

-- Kartu Perdana
('sim-01', 4, 'Kartu Perdana Segel Kuota 10GB Telkomsel', 28000.00, 'Rp28.000', 'images/kartu-perdana.svg', 'Jaringan Terluas', 'Kondisi segel resmi. Siap registrasi KTP & KK, langsung aktif sinyal 4G/5G.', 'Stok Tersedia', 'Telkomsel', 1, 1),
('sim-02', 4, 'Kartu Perdana Indosat IM3 Freedom 15GB', 32000.00, 'Rp32.000', 'images/kartu-perdana.svg', 'Best Value', 'Masa aktif kuota 30 hari sejak registrasi. Nelpon gratis ke sesama Indosat.', 'Stok Tersedia', 'Indosat Ooredoo', 0, 1),
('sim-03', 4, 'Kartu Perdana XL Xtra Combo 20GB', 38000.00, 'Rp38.000', 'images/kartu-perdana.svg', NULL, 'Internet kencang, kuota melimpah, dan bonus YouTube tanpa kuota malam.', 'Stok Tersedia', 'XL Axiata', 0, 1),
('sim-04', 4, 'Kartu Perdana Axis Bronet 12GB Murah', 25000.00, 'Rp25.000', 'images/kartu-perdana.svg', 'Murah Meriah', 'Sangat digemari pelajar dan mahasiswa. Kuota murni 24 jam.', 'Stok Tersedia', 'Axis', 1, 1),
('sim-05', 4, 'Kartu Perdana Nomor Cantik Pilihan', 20000.00, 'Mulai Rp20.000', 'images/kartu-perdana.svg', 'Nomor Pilihan', 'Kombinasi angka mudah diingat, cocok untuk nomor bisnis atau pribadi.', 'Banyak Pilihan', 'All Operator', 0, 1),

-- Charger & Kabel Data
('chg-01', 5, 'Kabel Data Fast Charging Type-C Braided', 20000.00, 'Rp20.000', 'images/charger.svg', 'Best Seller', 'Bahan nylon braided anti kusut dan tidak mudah putus. Support 3A Fast Charging.', 'Stok Ready', 'Aksesoris', 1, 1),
('chg-02', 5, 'Kabel Data Fast Charging Micro USB 1 Meter', 15000.00, 'Rp15.000', 'images/charger.svg', NULL, 'Kabel awet untuk smartphone Android Micro USB. Transfer data cepat & stabil.', 'Stok Ready', 'Aksesoris', 0, 1),
('chg-03', 5, 'Batok Charger 20W Fast Charging Quick Charge', 30000.00, 'Rp30.000', 'images/charger.svg', 'Rekomendasi', 'Pengisian daya 3x lebih cepat tanpa panas berlebih. Dilengkapi smart chip proteksi.', 'Stok Ready', 'Aksesoris', 1, 1),
('chg-04', 5, 'Paket Lengkap Charger + Kabel Type-C Fast Charge', 40000.00, 'Rp40.000', 'images/charger.svg', 'Paket Hemat', 'Satu set kepala adaptor + kabel braided. Langsung colok dan rasakan kecepatan ngecasnya.', 'Stok Ready', 'Aksesoris', 1, 1),
('chg-05', 5, 'Kabel Data 3 in 1 (Type-C, iPhone, Micro USB)', 30000.00, 'Rp30.000', 'images/charger.svg', 'Praktis', '1 kabel untuk semua jenis smartphone! Sangat praktis dibawa bepergian.', 'Stok Ready', 'Aksesoris', 0, 1),

-- Tempered Glass
('tg-01', 6, 'Tempered Glass 9H Bening Full Cover', 10000.00, 'Rp10.000', 'images/tempered-glass.svg', 'Paling Murah', 'Kaca jernih anti gores 9H. Melindungi layar dari benturan dan goresan benda tajam.', 'Semua Tipe HP Ready', 'Proteksi Layar', 1, 1),
('tg-02', 6, 'Tempered Glass Matte (Anti Minyak & Gaming)', 15000.00, 'Rp15.000', 'images/tempered-glass.svg', 'Favorit Gamer', 'Permukaan doff halus anti sidik jari, layar tetap licin nyaman untuk main game berjam-jam.', 'Semua Tipe HP Ready', 'Proteksi Layar', 1, 1),
('tg-03', 6, 'Tempered Glass Privacy Anti-Spy (Anti Intip)', 20000.00, 'Rp20.000', 'images/tempered-glass.svg', 'Privasi Aman', 'Layar hanya terlihat jelas dari depan. Dari samping tampak gelap, chat & data Anda aman.', 'Semua Tipe HP Ready', 'Proteksi Layar', 1, 1),
('tg-04', 6, 'Tempered Glass Curved UV Layar Lengkung', 25000.00, 'Rp25.000', 'images/tempered-glass.svg', 'Tipe Flagship', 'Khusus HP berlayar edge / curved. Lem merata ke seluruh sudut tanpa terangkat.', 'Tersedia', 'Proteksi Layar', 0, 1),
('tg-05', 6, 'Jasa Pemasangan Tempered Glass Presisi', 5000.00, 'Rp5.000', 'images/tempered-glass.svg', 'Layanan Spesial', 'Pemasangan rapi, center sempurna, tanpa gelembung udara, dan bebas debu oleh teknisi kami.', 'Di Outlet Bayu Cell', 'Jasa Outlet', 1, 1),

-- Headset & Aksesoris
('aks-01', 7, 'Headset In-Ear Bass 3.5mm Jack + Microphone', 18000.00, 'Rp18.000', 'images/headset.svg', 'Suara Mantap', 'Bass empuk, vokal jernih, dan microphone peka untuk telepon atau zoom meeting.', 'Stok Ready', 'Audio', 1, 1),
('aks-02', 7, 'Headset Type-C Hi-Fi Extra Bass Digital', 25000.00, 'Rp25.000', 'images/headset.svg', 'HP Modern', 'Langsung colok ke port Type-C HP kekinian tanpa perlu sambungan konverter DAC.', 'Stok Ready', 'Audio', 0, 1),
('aks-03', 7, 'TWS Earphone Wireless Bluetooth 5.3 Low Delay', 65000.00, 'Rp65.000', 'images/headset.svg', 'Best Seller', 'Koneksi Bluetooth stabil, baterai awet hingga 18 jam dengan case, suara jernih surround.', 'Stok Ready', 'Audio', 1, 1),
('aks-04', 7, 'Phone Stand Dudukan Meja Lipat Aluminium', 25000.00, 'Rp25.000', 'images/headset.svg', 'Kokoh', 'Bisa diatur sudut kemiringan dan ketinggian. Cocok untuk nonton drakor atau video call.', 'Stok Ready', 'Aksesoris', 0, 1),
('aks-05', 7, 'Ring Holder HP Metal Rotasi 360° Kuat', 10000.00, 'Rp10.000', 'images/headset.svg', NULL, 'Mencegah HP terjatuh saat digenggam dan berfungsi sebagai standing horizontal.', 'Stok Ready', 'Aksesoris', 0, 1),
('aks-06', 7, 'OTG Adapter Type-C ke USB 3.0 High Speed', 12000.00, 'Rp12.000', 'images/headset.svg', 'Mini & Praktis', 'Hubungkan flashdisk, mouse, atau keyboard langsung ke smartphone dengan mudah.', 'Stok Ready', 'Aksesoris', 0, 1)
ON DUPLICATE KEY UPDATE `code`=`code`;

-- 5. Services
INSERT INTO `services` (`id`, `title`, `slug`, `icon`, `badge`, `price_note`, `description`, `features`, `sort_order`, `is_active`) VALUES
(1, 'Isi Pulsa All Operator', 'isi-pulsa', '⚡', 'Kilat 5 Detik', 'Mulai Rp6.500', 'Pengisian pulsa reguler dan transfer pulsa untuk semua operator di Indonesia dengan proses instan tanpa antre panjang.', 'Telkomsel, Indosat, XL, Axis, Tri, Smartfren\nNominal fleksibel mulai Rp5.000\nBukti SN (Serial Number) transaksi resmi', 1, 1),
(2, 'Pembelian Paket Internet', 'paket-internet', '📶', 'Paling Diminati', 'Mulai Rp15.000', 'Aktivasi paket kuota data langsung ke nomor Anda tanpa ribet isi pulsa dulu. Kuota murni 24 jam dengan harga promo outlet.', 'Paket Harian, Mingguan, Bulanan & Unlimited\nSupport jaringan super cepat 4G & 5G\nTersedia kuota game, YouTube & sosmed', 2, 1),
(3, 'Pembelian Token Listrik', 'token-listrik', '💡', 'Aktif 24 Jam', 'Mulai Rp22.500', 'Listrik berbunyi di tengah malam? Tenang, layanan token PLN prabayar kami siap melayani Anda kapan saja secara cepat.', 'Kode 20 digit langsung dikirim via WhatsApp\nNominal Rp20.000 s/d Rp1.000.000\nBiaya admin ringan & kWh maksimal', 3, 1),
(4, 'Pemasangan Tempered Glass', 'pasang-tempered-glass', '🛡️', 'Presisi & Rapi', 'Hanya Rp5.000', 'Serahkan pemasangan tempered glass kepada ahlinya. Dijamin terpasang center, rapat, bersih dari debu, dan bebas gelembung.', 'Bisa bawa tempered glass sendiri atau beli di toko\nPembersihan layar menyeluruh dengan alkohol khusus\nBisa ditunggu cuma 3-5 menit', 4, 1),
(5, 'Servis Ringan HP', 'servis-ringan-hp', '🔧', 'Bergaransi', 'Konsultasi Gratis', 'Masalah pada colokan charger, baterai boros, speaker sember, atau layar retak? Kami siap bantu perbaikan dengan harga ramah kantong.', 'Ganti baterai smartphone kembung / drop\nPembersihan port charger kotor / tidak mau ngecas\nKonsultasi gratis kerusakan smartphone Anda', 5, 1),
(6, 'Top Up Saldo E-Wallet', 'topup-ewallet', '📲', 'Lengkap', 'Admin Hemat', 'Isi saldo dompet digital DANA, OVO, GoPay, ShopeePay, dan LinkAja tanpa repot ke minimarket atau ATM.', 'Support DANA, OVO, GoPay, ShopeePay\nBisa transfer antar bank dengan biaya ringan\nProses real-time hitungan detik', 6, 1)
ON DUPLICATE KEY UPDATE `slug`=`slug`;

-- 6. Sample Initial Orders
INSERT INTO `orders` (`order_code`, `customer_name`, `customer_phone`, `product_id`, `product_name`, `price`, `target_number`, `notes`, `payment_method`, `status`, `created_at`) VALUES
('BC-20261123-001', 'Ahmad Ridwan', '081298765432', 1, 'Pulsa Rp10.000 (Semua Operator)', 11000.00, '081298765432 (Telkomsel)', 'Tolong kirim cepat ya kak', 'QRIS', 'completed', DATE_SUB(NOW(), INTERVAL 2 HOUR)),
('BC-20261123-002', 'Siti Nurhaliza', '085712345678', 6, 'Paket Data Hemat 3GB / 7 Hari', 15000.00, '085712345678 (Indosat)', 'Untuk tugas kuliah', 'Transfer BCA', 'completed', DATE_SUB(NOW(), INTERVAL 1 HOUR)),
('BC-20261123-003', 'Budi Santoso', '087811223344', 16, 'Kabel Data Fast Charging Type-C Braided', 20000.00, '-', 'Warna hitam kalau ada', 'WhatsApp / Tunai', 'processing', NOW())
ON DUPLICATE KEY UPDATE `order_code`=`order_code`;

-- 7. Sample Contact Messages
INSERT INTO `contact_messages` (`name`, `phone`, `topic`, `message`, `is_read`, `created_at`) VALUES
('Doni Pratama', '082199887766', 'Tanya Stok Aksesoris', 'Halo kak, apakah ada tempered glass matte untuk Xiaomi Redmi Note 13 Pro 5G?', 1, DATE_SUB(NOW(), INTERVAL 3 HOUR)),
('Rini Anggraini', '081344556677', 'Servis HP / Pasang Tempered Glass', 'Mau tanya estimasi biaya ganti baterai Samsung A50 berapa ya kak?', 0, NOW())
ON DUPLICATE KEY UPDATE `id`=`id`;
