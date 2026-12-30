<?php
/**
 * BAYU CELL - Database Connection Manager (PDO)
 * Mendukung MySQL (Primary) dengan Auto-Installer & Auto-Migration.
 * Jika MySQL belum aktif di XAMPP, otomatis fallback ke SQLite agar sistem tidak crash.
 */

require_once __DIR__ . '/config.php';

class Database {
    private static ?PDO $pdo = null;
    private static string $driverType = 'unknown';

    public static function getConnection(): PDO {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        // Di Vercel tanpa env var MySQL eksternal, langsung gunakan SQLite (/tmp/bayu_cell.sqlite)
        // agar tidak terkena timeout koneksi ke 127.0.0.1:3306.
        if (IS_VERCEL && !HAS_REMOTE_MYSQL) {
            return self::initSqliteFallback();
        }

        // 1. Coba koneksi ke MySQL terlebih dahulu
        try {
            $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_TIMEOUT            => 3, // Fast timeout jika MySQL tidak terjangkau
            ];

            // Opsi SSL untuk Cloud MySQL (TiDB Cloud, Aiven, PlanetScale, Railway, dll)
            if (DB_SSL || DB_SSL_CA !== '') {
                $sslCaAttr = defined('Pdo\\Mysql::ATTR_SSL_CA') ? constant('Pdo\\Mysql::ATTR_SSL_CA') : PDO::MYSQL_ATTR_SSL_CA;
                $sslVerifyAttr = defined('Pdo\\Mysql::ATTR_SSL_VERIFY_SERVER_CERT') ? constant('Pdo\\Mysql::ATTR_SSL_VERIFY_SERVER_CERT') : PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT;
                if (DB_SSL_CA !== '' && file_exists(DB_SSL_CA)) {
                    $options[$sslCaAttr] = DB_SSL_CA;
                } else {
                    $options[$sslVerifyAttr] = false;
                }
            }

            // Coba konek langsung ke DB_NAME dulu (beberapa Cloud MySQL tidak mengizinkan SHOW DATABASES)
            try {
                $dbPdo = new PDO($dsn . ";dbname=" . DB_NAME, DB_USER, DB_PASS, $options);
                // Pastikan tabel dasar ada
                try {
                    $dbPdo->query("SELECT 1 FROM settings LIMIT 1");
                } catch (Throwable $tblErr) {
                    if (file_exists(SCHEMA_SQL_PATH)) {
                        $dbPdo->exec(file_get_contents(SCHEMA_SQL_PATH));
                    }
                }
                self::$pdo = $dbPdo;
            } catch (Throwable $directErr) {
                // Jika DB belum ada (biasanya di XAMPP lokal), buat otomatis
                $serverPdo = new PDO($dsn, DB_USER, DB_PASS, $options);
                $stmt = $serverPdo->query("SHOW DATABASES LIKE '" . DB_NAME . "'");
                $dbExists = (bool)$stmt->fetchColumn();

                if (!$dbExists) {
                    $serverPdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                }

                $dbPdo = new PDO($dsn . ";dbname=" . DB_NAME, DB_USER, DB_PASS, $options);
                if (!$dbExists && file_exists(SCHEMA_SQL_PATH)) {
                    $sql = file_get_contents(SCHEMA_SQL_PATH);
                    $dbPdo->exec($sql);
                }
                self::$pdo = $dbPdo;
            }

            // Self-healing: Pastikan akun admin ada & hash password valid untuk 'admin123'
            try {
                $checkStmt = self::$pdo->query("SELECT id, password FROM admins WHERE username = 'admin' LIMIT 1");
                $adminRow = $checkStmt->fetch();

                if (!$adminRow) {
                    $validHash = password_hash('admin123', PASSWORD_BCRYPT);
                    $ins = self::$pdo->prepare("INSERT INTO admins (username, password, name, role) VALUES ('admin', :p, 'Administrator BAYU CELL', 'admin')");
                    $ins->execute([':p' => $validHash]);
                }
            } catch (Throwable $t) {
                // Abaikan jika struktur tabel belum selesai
            }

            self::$driverType = 'mysql';
            return self::$pdo;
        } catch (Throwable $e) {
            // MySQL tidak dapat dihubungi atau error -> Gunakan fallback SQLite
            return self::initSqliteFallback();
        }
    }

    /**
     * Fallback SQLite jika MySQL belum dinyalakan di XAMPP atau tidak diset di Vercel
     */
    private static function initSqliteFallback(): PDO {
        try {
            $dbFile = SQLITE_DB_PATH;
            $dbDir = dirname($dbFile);
            if (!is_dir($dbDir)) {
                @mkdir($dbDir, 0777, true);
            }

            $isNew = !file_exists($dbFile) || filesize($dbFile) === 0;

            // Di Vercel, salin database SQLite bawaan ke /tmp agar bisa ditulis
            if (IS_VERCEL && $isNew && file_exists(BUNDLED_SQLITE_DB_PATH) && filesize(BUNDLED_SQLITE_DB_PATH) > 0) {
                if (@copy(BUNDLED_SQLITE_DB_PATH, $dbFile)) {
                    @chmod($dbFile, 0666);
                    $isNew = false;
                }
            }

            $pdo = new PDO("sqlite:" . $dbFile, null, null, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);

            if ($isNew) {
                self::createSqliteSchema($pdo);
            } else {
                // Pastikan akun admin ada
                try {
                    $checkStmt = $pdo->query("SELECT id, password FROM admins WHERE username = 'admin' LIMIT 1");
                    $adminRow = $checkStmt->fetch();
                    if (!$adminRow) {
                        $validHash = password_hash('admin123', PASSWORD_BCRYPT);
                        $ins = $pdo->prepare("INSERT INTO admins (username, password, name, role) VALUES ('admin', :p, 'Administrator BAYU CELL', 'admin')");
                        $ins->execute([':p' => $validHash]);
                    }
                } catch (Throwable $t) {}
            }

            self::$pdo = $pdo;
            self::$driverType = 'sqlite';
            return self::$pdo;
        } catch (Throwable $e) {
            die("Database Connection Error: " . htmlspecialchars($e->getMessage()));
        }
    }

    /**
     * Buat schema tabel SQLite & seed data default
     */
    private static function createSqliteSchema(PDO $pdo): void {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS admins (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                username TEXT UNIQUE NOT NULL,
                password TEXT NOT NULL,
                name TEXT NOT NULL,
                email TEXT,
                role TEXT DEFAULT 'admin',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS settings (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                setting_key TEXT UNIQUE NOT NULL,
                setting_value TEXT NOT NULL,
                description TEXT,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS categories (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                slug TEXT UNIQUE NOT NULL,
                name TEXT NOT NULL,
                icon TEXT DEFAULT '✨',
                sort_order INTEGER DEFAULT 0,
                is_active INTEGER DEFAULT 1,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS products (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                code TEXT UNIQUE NOT NULL,
                category_id INTEGER NOT NULL,
                name TEXT NOT NULL,
                price REAL NOT NULL,
                price_formatted TEXT NOT NULL,
                image TEXT NOT NULL,
                badge TEXT,
                description TEXT,
                stock_status TEXT DEFAULT 'Stok Ready',
                operator TEXT DEFAULT 'All Operator',
                is_featured INTEGER DEFAULT 0,
                is_active INTEGER DEFAULT 1,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS services (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT NOT NULL,
                slug TEXT UNIQUE NOT NULL,
                icon TEXT DEFAULT '⚡',
                badge TEXT,
                price_note TEXT NOT NULL,
                description TEXT NOT NULL,
                features TEXT NOT NULL,
                sort_order INTEGER DEFAULT 0,
                is_active INTEGER DEFAULT 1,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS orders (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                order_code TEXT UNIQUE NOT NULL,
                customer_name TEXT NOT NULL,
                customer_phone TEXT NOT NULL,
                product_id INTEGER,
                product_name TEXT NOT NULL,
                price REAL NOT NULL,
                target_number TEXT,
                notes TEXT,
                payment_method TEXT DEFAULT 'WhatsApp / QRIS',
                status TEXT DEFAULT 'pending',
                wa_message TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS contact_messages (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                phone TEXT,
                topic TEXT NOT NULL,
                message TEXT NOT NULL,
                is_read INTEGER DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );
        ");

        // Seed Admin Default (password: admin123)
        $hash = password_hash('admin123', PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT OR IGNORE INTO admins (id, username, password, name, email, role) VALUES (1, 'admin', ?, 'Administrator BAYU CELL', 'admin@bayucell.com', 'admin')");
        $stmt->execute([$hash]);

        // Seed Settings
        $settings = [
            ['store_name', 'BAYU CELL', 'Nama Toko / Konter'],
            ['store_slogan', 'Satu Tempat, Semua Kebutuhan Digital', 'Slogan Resmi Toko'],
            ['whatsapp_number', '6281234567890', 'Nomor WhatsApp Pemesanan'],
            ['phone_display', '0812-3456-7890', 'Nomor Telepon Tampilan'],
            ['store_address', 'Jl. Pemuda No. 88, Samping Swalayan (Konter Depan), Kota Anda', 'Alamat Lengkap Outlet'],
            ['opening_hours', 'Setiap Hari (Senin - Minggu): 08.00 - 22.00 WIB', 'Jam Operasional Toko'],
            ['store_email', 'kontak.bayucell@gmail.com', 'Alamat Email Toko'],
            ['hero_title', 'Selamat Datang di BAYU CELL', 'Judul Banner Utama']
        ];
        $stSet = $pdo->prepare("INSERT OR IGNORE INTO settings (setting_key, setting_value, description) VALUES (?, ?, ?)");
        foreach ($settings as $s) {
            $stSet->execute($s);
        }

        // Seed Categories
        $cats = [
            [1, 'pulsa', 'Pulsa All Operator', '⚡', 1],
            [2, 'paket-data', 'Paket Internet', '📶', 2],
            [3, 'token-listrik', 'Token Listrik', '💡', 3],
            [4, 'perdana', 'Kartu Perdana', '💳', 4],
            [5, 'charger', 'Charger & Kabel', '🔌', 5],
            [6, 'tempered-glass', 'Tempered Glass', '🛡️', 6],
            [7, 'aksesoris', 'Headset & Aksesoris', '🎧', 7]
        ];
        $stCat = $pdo->prepare("INSERT OR IGNORE INTO categories (id, slug, name, icon, sort_order) VALUES (?, ?, ?, ?, ?)");
        foreach ($cats as $c) {
            $stCat->execute($c);
        }

        // Seed Products
        $products = [
            ['pls-01', 1, 'Pulsa Rp10.000 (Semua Operator)', 11000, 'Rp11.000', 'images/pulsa.svg', 'Paling Laris', 'Tersedia untuk Telkomsel, Indosat, XL, Axis, Tri, dan Smartfren. Masuk dalam 5-10 detik.', 'Ready 24 Jam', 'All Operator', 1],
            ['pls-02', 1, 'Pulsa Rp5.000 (Semua Operator)', 6500, 'Rp6.500', 'images/pulsa.svg', 'Hemat', 'Nominal kecil untuk perpanjang masa aktif kartu atau darurat pulsa.', 'Ready 24 Jam', 'All Operator', 0],
            ['pls-03', 1, 'Pulsa Rp20.000 (Semua Operator)', 21000, 'Rp21.000', 'images/pulsa.svg', null, 'Isi pulsa cepat dan aman tanpa antre, cocok untuk beli paket harian.', 'Ready 24 Jam', 'All Operator', 0],
            ['pls-04', 1, 'Pulsa Rp50.000 (Semua Operator)', 51000, 'Rp51.000', 'images/pulsa.svg', 'Populer', 'Pilihan favorit untuk aktivasi paket internet bulanan semua operator.', 'Ready 24 Jam', 'All Operator', 1],
            ['pls-05', 1, 'Pulsa Rp100.000 (Semua Operator)', 100000, 'Rp100.000', 'images/pulsa.svg', 'Harga Spesial', 'Pulsa nominal besar harga pas tanpa biaya admin berlebih. Masa aktif panjang.', 'Ready 24 Jam', 'All Operator', 0],
            ['pkt-01', 2, 'Paket Data Hemat 3GB / 7 Hari', 15000, 'Rp15.000', 'images/paket-data.svg', 'Termurah', 'Kuota utama 24 jam full tanpa dibagi-bagi, cocok untuk mingguan hemat.', 'Tersedia', 'Telkomsel / XL / Axis / Tri', 1],
            ['pkt-02', 2, 'Paket Internet 10GB / 30 Hari', 35000, 'Rp35.000', 'images/paket-data.svg', 'Terlaris', 'Kuota reguler 30 hari + bonus akses aplikasi sosmed & YouTube.', 'Tersedia', 'All Operator', 1],
            ['pkt-03', 2, 'Paket Unlimited Sosmed & Chat 30 Hari', 55000, 'Rp55.000', 'images/paket-data.svg', 'Pilihan Favorit', 'Bebas WhatsApp, Instagram, TikTok, Facebook tanpa khawatir kuota habis.', 'Tersedia', 'Indosat / Tri / Smartfren', 0],
            ['pkt-04', 2, 'Paket Data Jumbo 25GB + Nelpon 30 Hari', 75000, 'Rp75.000', 'images/paket-data.svg', 'Super Kuota', '25GB Kuota Utama 4G/5G + Nelpon sepuasnya ke sesama operator.', 'Tersedia', 'Telkomsel / XL', 0],
            ['pkt-05', 2, 'Paket Internet Sultan 50GB / 30 Hari', 100000, 'Rp100.000', 'images/paket-data.svg', 'Kapasitas Besar', 'Streaming 4K, meeting online, download, dan gaming bebas buffering sebulan penuh.', 'Tersedia', 'All Operator', 1],
            ['tkn-01', 3, 'Token Listrik PLN Rp20.000', 22500, 'Rp22.500', 'images/token-listrik.svg', '24 Jam', 'Stroom PLN prabayar. Kode token 20 digit dikirim langsung ke WhatsApp Anda.', 'Ready 24 Jam', 'PLN Prabayar', 1],
            ['tkn-02', 3, 'Token Listrik PLN Rp50.000', 52500, 'Rp52.500', 'images/token-listrik.svg', 'Populer', 'Pilihan pas untuk kebutuhan listrik rumah tangga mingguan/bulanan.', 'Ready 24 Jam', 'PLN Prabayar', 1],
            ['tkn-03', 3, 'Token Listrik PLN Rp100.000', 102500, 'Rp102.500', 'images/token-listrik.svg', 'Hemat Admin', 'Nominal besar, kWh maksimal langsung masuk meteran tanpa ribet.', 'Ready 24 Jam', 'PLN Prabayar', 0],
            ['tkn-04', 3, 'Token Listrik PLN Rp200.000', 202500, 'Rp202.500', 'images/token-listrik.svg', null, 'Untuk rumah atau usaha dengan pemakaian listrik daya tinggi.', 'Ready 24 Jam', 'PLN Prabayar', 0],
            ['sim-01', 4, 'Kartu Perdana Segel Kuota 10GB Telkomsel', 28000, 'Rp28.000', 'images/kartu-perdana.svg', 'Jaringan Terluas', 'Kondisi segel resmi. Siap registrasi KTP & KK, langsung aktif sinyal 4G/5G.', 'Stok Tersedia', 'Telkomsel', 1],
            ['sim-02', 4, 'Kartu Perdana Indosat IM3 Freedom 15GB', 32000, 'Rp32.000', 'images/kartu-perdana.svg', 'Best Value', 'Masa aktif kuota 30 hari sejak registrasi. Nelpon gratis ke sesama Indosat.', 'Stok Tersedia', 'Indosat Ooredoo', 0],
            ['sim-03', 4, 'Kartu Perdana XL Xtra Combo 20GB', 38000, 'Rp38.000', 'images/kartu-perdana.svg', null, 'Internet kencang, kuota melimpah, dan bonus YouTube tanpa kuota malam.', 'Stok Tersedia', 'XL Axiata', 0],
            ['sim-04', 4, 'Kartu Perdana Axis Bronet 12GB Murah', 25000, 'Rp25.000', 'images/kartu-perdana.svg', 'Murah Meriah', 'Sangat digemari pelajar dan mahasiswa. Kuota murni 24 jam.', 'Stok Tersedia', 'Axis', 1],
            ['sim-05', 4, 'Kartu Perdana Nomor Cantik Pilihan', 20000, 'Mulai Rp20.000', 'images/kartu-perdana.svg', 'Nomor Pilihan', 'Kombinasi angka mudah diingat, cocok untuk nomor bisnis atau pribadi.', 'Banyak Pilihan', 'All Operator', 0],
            ['chg-01', 5, 'Kabel Data Fast Charging Type-C Braided', 20000, 'Rp20.000', 'images/charger.svg', 'Best Seller', 'Bahan nylon braided anti kusut dan tidak mudah putus. Support 3A Fast Charging.', 'Stok Ready', 'Aksesoris', 1],
            ['chg-02', 5, 'Kabel Data Fast Charging Micro USB 1 Meter', 15000, 'Rp15.000', 'images/charger.svg', null, 'Kabel awet untuk smartphone Android Micro USB. Transfer data cepat & stabil.', 'Stok Ready', 'Aksesoris', 0],
            ['chg-03', 5, 'Batok Charger 20W Fast Charging Quick Charge', 30000, 'Rp30.000', 'images/charger.svg', 'Rekomendasi', 'Pengisian daya 3x lebih cepat tanpa panas berlebih. Dilengkapi smart chip proteksi.', 'Stok Ready', 'Aksesoris', 1],
            ['chg-04', 5, 'Paket Lengkap Charger + Kabel Type-C Fast Charge', 40000, 'Rp40.000', 'images/charger.svg', 'Paket Hemat', 'Satu set kepala adaptor + kabel braided. Langsung colok dan rasakan kecepatan ngecasnya.', 'Stok Ready', 'Aksesoris', 1],
            ['chg-05', 5, 'Kabel Data 3 in 1 (Type-C, iPhone, Micro USB)', 30000, 'Rp30.000', 'images/charger.svg', 'Praktis', '1 kabel untuk semua jenis smartphone! Sangat praktis dibawa bepergian.', 'Stok Ready', 'Aksesoris', 0],
            ['tg-01', 6, 'Tempered Glass 9H Bening Full Cover', 10000, 'Rp10.000', 'images/tempered-glass.svg', 'Paling Murah', 'Kaca jernih anti gores 9H. Melindungi layar dari benturan dan goresan benda tajam.', 'Semua Tipe HP Ready', 'Proteksi Layar', 1],
            ['tg-02', 6, 'Tempered Glass Matte (Anti Minyak & Gaming)', 15000, 'Rp15.000', 'images/tempered-glass.svg', 'Favorit Gamer', 'Permukaan doff halus anti sidik jari, layar tetap licin nyaman untuk main game berjam-jam.', 'Semua Tipe HP Ready', 'Proteksi Layar', 1],
            ['tg-03', 6, 'Tempered Glass Privacy Anti-Spy (Anti Intip)', 20000, 'Rp20.000', 'images/tempered-glass.svg', 'Privasi Aman', 'Layar hanya terlihat jelas dari depan. Dari samping tampak gelap, chat & data Anda aman.', 'Semua Tipe HP Ready', 'Proteksi Layar', 1],
            ['tg-04', 6, 'Tempered Glass Curved UV Layar Lengkung', 25000, 'Rp25.000', 'images/tempered-glass.svg', 'Tipe Flagship', 'Khusus HP berlayar edge / curved. Lem merata ke seluruh sudut tanpa terangkat.', 'Tersedia', 'Proteksi Layar', 0],
            ['tg-05', 6, 'Jasa Pemasangan Tempered Glass Presisi', 5000, 'Rp5.000', 'images/tempered-glass.svg', 'Layanan Spesial', 'Pemasangan rapi, center sempurna, tanpa gelembung udara, dan bebas debu oleh teknisi kami.', 'Di Outlet Bayu Cell', 'Jasa Outlet', 1],
            ['aks-01', 7, 'Headset In-Ear Bass 3.5mm Jack + Microphone', 18000, 'Rp18.000', 'images/headset.svg', 'Suara Mantap', 'Bass empuk, vokal jernih, dan microphone peka untuk telepon atau zoom meeting.', 'Stok Ready', 'Audio', 1],
            ['aks-02', 7, 'Headset Type-C Hi-Fi Extra Bass Digital', 25000, 'Rp25.000', 'images/headset.svg', 'HP Modern', 'Langsung colok ke port Type-C HP kekinian tanpa perlu sambungan konverter DAC.', 'Stok Ready', 'Audio', 0],
            ['aks-03', 7, 'TWS Earphone Wireless Bluetooth 5.3 Low Delay', 65000, 'Rp65.000', 'images/headset.svg', 'Best Seller', 'Koneksi Bluetooth stabil, baterai awet hingga 18 jam dengan case, suara jernih surround.', 'Stok Ready', 'Audio', 1],
            ['aks-04', 7, 'Phone Stand Dudukan Meja Lipat Aluminium', 25000, 'Rp25.000', 'images/headset.svg', 'Kokoh', 'Bisa diatur sudut kemiringan dan ketinggian. Cocok untuk nonton drakor atau video call.', 'Stok Ready', 'Aksesoris', 0],
            ['aks-05', 7, 'Ring Holder HP Metal Rotasi 360° Kuat', 10000, 'Rp10.000', 'images/headset.svg', null, 'Mencegah HP terjatuh saat digenggam dan berfungsi sebagai standing horizontal.', 'Stok Ready', 'Aksesoris', 0],
            ['aks-06', 7, 'OTG Adapter Type-C ke USB 3.0 High Speed', 12000, 'Rp12.000', 'images/headset.svg', 'Mini & Praktis', 'Hubungkan flashdisk, mouse, atau keyboard langsung ke smartphone dengan mudah.', 'Stok Ready', 'Aksesoris', 0]
        ];

        $stProd = $pdo->prepare("INSERT OR IGNORE INTO products (code, category_id, name, price, price_formatted, image, badge, description, stock_status, operator, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($products as $p) {
            $stProd->execute($p);
        }

        // Seed Services
        $services = [
            [1, 'Isi Pulsa All Operator', 'isi-pulsa', '⚡', 'Kilat 5 Detik', 'Mulai Rp6.500', 'Pengisian pulsa reguler dan transfer pulsa untuk semua operator di Indonesia dengan proses instan tanpa antre panjang.', "Telkomsel, Indosat, XL, Axis, Tri, Smartfren\nNominal fleksibel mulai Rp5.000\nBukti SN (Serial Number) transaksi resmi", 1],
            [2, 'Pembelian Paket Internet', 'paket-internet', '📶', 'Paling Diminati', 'Mulai Rp15.000', 'Aktivasi paket kuota data langsung ke nomor Anda tanpa ribet isi pulsa dulu. Kuota murni 24 jam dengan harga promo outlet.', "Paket Harian, Mingguan, Bulanan & Unlimited\nSupport jaringan super cepat 4G & 5G\nTersedia kuota game, YouTube & sosmed", 2],
            [3, 'Pembelian Token Listrik', 'token-listrik', '💡', 'Aktif 24 Jam', 'Mulai Rp22.500', 'Listrik berbunyi di tengah malam? Tenang, layanan token PLN prabayar kami siap melayani Anda kapan saja secara cepat.', "Kode 20 digit langsung dikirim via WhatsApp\nNominal Rp20.000 s/d Rp1.000.000\nBiaya admin ringan & kWh maksimal", 3],
            [4, 'Pemasangan Tempered Glass', 'pasang-tempered-glass', '🛡️', 'Presisi & Rapi', 'Hanya Rp5.000', 'Serahkan pemasangan tempered glass kepada ahlinya. Dijamin terpasang center, rapat, bersih dari debu, dan bebas gelembung.', "Bisa bawa tempered glass sendiri atau beli di toko\nPembersihan layar menyeluruh dengan alkohol khusus\nBisa ditunggu cuma 3-5 menit", 4],
            [5, 'Servis Ringan HP', 'servis-ringan-hp', '🔧', 'Bergaransi', 'Konsultasi Gratis', 'Masalah pada colokan charger, baterai boros, speaker sember, atau layar retak? Kami siap bantu perbaikan dengan harga ramah kantong.', "Ganti baterai smartphone kembung / drop\nPembersihan port charger kotor / tidak mau ngecas\nKonsultasi gratis kerusakan smartphone Anda", 5],
            [6, 'Top Up Saldo E-Wallet', 'topup-ewallet', '📲', 'Lengkap', 'Admin Hemat', 'Isi saldo dompet digital DANA, OVO, GoPay, ShopeePay, dan LinkAja tanpa repot ke minimarket atau ATM.', "Support DANA, OVO, GoPay, ShopeePay\nBisa transfer antar bank dengan biaya ringan\nProses real-time hitungan detik", 6]
        ];

        $stSrv = $pdo->prepare("INSERT OR IGNORE INTO services (id, title, slug, icon, badge, price_note, description, features, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($services as $srv) {
            $stSrv->execute($srv);
        }

        // Seed Sample Orders
        $pdo->exec("
            INSERT OR IGNORE INTO orders (id, order_code, customer_name, customer_phone, product_id, product_name, price, target_number, notes, payment_method, status) VALUES
            (1, 'BC-20261123-001', 'Ahmad Ridwan', '081298765432', 1, 'Pulsa Rp10.000 (Semua Operator)', 11000, '081298765432 (Telkomsel)', 'Tolong kirim cepat ya kak', 'QRIS', 'completed'),
            (2, 'BC-20261123-002', 'Siti Nurhaliza', '085712345678', 6, 'Paket Data Hemat 3GB / 7 Hari', 15000, '085712345678 (Indosat)', 'Untuk tugas kuliah', 'Transfer BCA', 'completed'),
            (3, 'BC-20261123-003', 'Budi Santoso', '087811223344', 16, 'Kabel Data Fast Charging Type-C Braided', 20000, '-', 'Warna hitam kalau ada', 'WhatsApp / Tunai', 'processing');

            INSERT OR IGNORE INTO contact_messages (id, name, phone, topic, message, is_read) VALUES
            (1, 'Doni Pratama', '082199887766', 'Tanya Stok Aksesoris', 'Halo kak, apakah ada tempered glass matte untuk Xiaomi Redmi Note 13 Pro 5G?', 1),
            (2, 'Rini Anggraini', '081344556677', 'Servis HP / Pasang Tempered Glass', 'Mau tanya estimasi biaya ganti baterai Samsung A50 berapa ya kak?', 0);
        ");
    }

    public static function getDriverType(): string {
        if (self::$pdo === null) {
            self::getConnection();
        }
        return self::$driverType;
    }
}

/**
 * Shorthand helper untuk mendapatkan objek PDO
 */
function getDB(): PDO {
    return Database::getConnection();
}

/**
 * Helper untuk mengambil setting toko dari database
 */
function getStoreSettings(): array {
    $db = getDB();
    $stmt = $db->query("SELECT setting_key, setting_value FROM settings");
    $raw = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

    return [
        'storeName'      => $raw['store_name'] ?? 'BAYU CELL',
        'slogan'         => $raw['store_slogan'] ?? 'Satu Tempat, Semua Kebutuhan Digital',
        'whatsappNumber' => $raw['whatsapp_number'] ?? '6281234567890',
        'phoneDisplay'   => $raw['phone_display'] ?? '0812-3456-7890',
        'address'        => $raw['store_address'] ?? 'Jl. Pemuda No. 88, Samping Swalayan (Konter Depan), Kota Anda',
        'openingHours'   => $raw['opening_hours'] ?? 'Setiap Hari (Senin - Minggu): 08.00 - 22.00 WIB',
        'email'          => $raw['store_email'] ?? 'kontak.bayucell@gmail.com',
        'heroTitle'      => $raw['hero_title'] ?? 'Selamat Datang di BAYU CELL',
        'databaseDriver' => Database::getDriverType()
    ];
}
