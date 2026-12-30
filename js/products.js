/**
 * BAYU CELL - Data Produk & Layanan
 * -------------------------------------------------------------
 * Anda dapat dengan mudah menambah, menghapus, atau mengubah 
 * data produk dan harga di bawah ini.
 */

const PRODUCTS_DATA = [
  // ==================== 1. PULSA SEMUA OPERATOR ====================
  {
    id: "pls-01",
    name: "Pulsa Rp10.000 (Semua Operator)",
    category: "pulsa",
    categoryLabel: "Pulsa Operator",
    price: 11000,
    priceFormatted: "Rp11.000",
    image: "images/pulsa.svg",
    badge: "Paling Laris",
    description: "Tersedia untuk Telkomsel, Indosat, XL, Axis, Tri, dan Smartfren. Masuk dalam 5-10 detik.",
    stock: "Ready 24 Jam",
    operator: "All Operator"
  },
  {
    id: "pls-02",
    name: "Pulsa Rp5.000 (Semua Operator)",
    category: "pulsa",
    categoryLabel: "Pulsa Operator",
    price: 6500,
    priceFormatted: "Rp6.500",
    image: "images/pulsa.svg",
    badge: "Hemat",
    description: "Nominal kecil untuk perpanjang masa aktif kartu atau darurat pulsa.",
    stock: "Ready 24 Jam",
    operator: "All Operator"
  },
  {
    id: "pls-03",
    name: "Pulsa Rp20.000 (Semua Operator)",
    category: "pulsa",
    categoryLabel: "Pulsa Operator",
    price: 21000,
    priceFormatted: "Rp21.000",
    image: "images/pulsa.svg",
    badge: null,
    description: "Isi pulsa cepat dan aman tanpa antre, cocok untuk beli paket harian.",
    stock: "Ready 24 Jam",
    operator: "All Operator"
  },
  {
    id: "pls-04",
    name: "Pulsa Rp50.000 (Semua Operator)",
    category: "pulsa",
    categoryLabel: "Pulsa Operator",
    price: 51000,
    priceFormatted: "Rp51.000",
    image: "images/pulsa.svg",
    badge: "Populer",
    description: "Pilihan favorit untuk aktivasi paket internet bulanan semua operator.",
    stock: "Ready 24 Jam",
    operator: "All Operator"
  },
  {
    id: "pls-05",
    name: "Pulsa Rp100.000 (Semua Operator)",
    category: "pulsa",
    categoryLabel: "Pulsa Operator",
    price: 100000,
    priceFormatted: "Rp100.000",
    image: "images/pulsa.svg",
    badge: "Harga Spesial",
    description: "Pulsa nominal besar harga pas tanpa biaya admin berlebih. Masa aktif panjang.",
    stock: "Ready 24 Jam",
    operator: "All Operator"
  },

  // ==================== 2. PAKET INTERNET ====================
  {
    id: "pkt-01",
    name: "Paket Data Hemat 3GB / 7 Hari",
    category: "paket-data",
    categoryLabel: "Paket Internet",
    price: 15000,
    priceFormatted: "Rp15.000",
    image: "images/paket-data.svg",
    badge: "Termurah",
    description: "Kuota utama 24 jam full tanpa dibagi-bagi, cocok untuk mingguan hemat.",
    stock: "Tersedia",
    operator: "Telkomsel / XL / Axis / Tri"
  },
  {
    id: "pkt-02",
    name: "Paket Internet 10GB / 30 Hari",
    category: "paket-data",
    categoryLabel: "Paket Internet",
    price: 35000,
    priceFormatted: "Rp35.000",
    image: "images/paket-data.svg",
    badge: "Terlaris",
    description: "Kuota reguler 30 hari + bonus akses aplikasi sosmed & YouTube.",
    stock: "Tersedia",
    operator: "All Operator"
  },
  {
    id: "pkt-03",
    name: "Paket Unlimited Sosmed & Chat 30 Hari",
    category: "paket-data",
    categoryLabel: "Paket Internet",
    price: 55000,
    priceFormatted: "Rp55.000",
    image: "images/paket-data.svg",
    badge: "Pilihan Favorit",
    description: "Bebas WhatsApp, Instagram, TikTok, Facebook tanpa khawatir kuota habis.",
    stock: "Tersedia",
    operator: "Indosat / Tri / Smartfren"
  },
  {
    id: "pkt-04",
    name: "Paket Data Jumbo 25GB + Nelpon 30 Hari",
    category: "paket-data",
    categoryLabel: "Paket Internet",
    price: 75000,
    priceFormatted: "Rp75.000",
    image: "images/paket-data.svg",
    badge: "Super Kuota",
    description: "25GB Kuota Utama 4G/5G + Nelpon sepuasnya ke sesama operator.",
    stock: "Tersedia",
    operator: "Telkomsel / XL"
  },
  {
    id: "pkt-05",
    name: "Paket Internet Sultan 50GB / 30 Hari",
    category: "paket-data",
    categoryLabel: "Paket Internet",
    price: 100000,
    priceFormatted: "Rp100.000",
    image: "images/paket-data.svg",
    badge: "Kapasitas Besar",
    description: "Streaming 4K, meeting online, download, dan gaming bebas buffering sebulan penuh.",
    stock: "Tersedia",
    operator: "All Operator"
  },

  // ==================== 3. TOKEN LISTRIK PLN ====================
  {
    id: "tkn-01",
    name: "Token Listrik PLN Rp20.000",
    category: "token-listrik",
    categoryLabel: "Token Listrik",
    price: 22500,
    priceFormatted: "Rp22.500",
    image: "images/token-listrik.svg",
    badge: "24 Jam",
    description: "Stroom PLN prabayar. Kode token 20 digit dikirim langsung ke WhatsApp Anda.",
    stock: "Ready 24 Jam",
    operator: "PLN Prabayar"
  },
  {
    id: "tkn-02",
    name: "Token Listrik PLN Rp50.000",
    category: "token-listrik",
    categoryLabel: "Token Listrik",
    price: 52500,
    priceFormatted: "Rp52.500",
    image: "images/token-listrik.svg",
    badge: "Populer",
    description: "Pilihan pas untuk kebutuhan listrik rumah tangga mingguan/bulanan.",
    stock: "Ready 24 Jam",
    operator: "PLN Prabayar"
  },
  {
    id: "tkn-03",
    name: "Token Listrik PLN Rp100.000",
    category: "token-listrik",
    categoryLabel: "Token Listrik",
    price: 102500,
    priceFormatted: "Rp102.500",
    image: "images/token-listrik.svg",
    badge: "Hemat Admin",
    description: "Nominal besar, kWh maksimal langsung masuk meteran tanpa ribet.",
    stock: "Ready 24 Jam",
    operator: "PLN Prabayar"
  },
  {
    id: "tkn-04",
    name: "Token Listrik PLN Rp200.000",
    category: "token-listrik",
    categoryLabel: "Token Listrik",
    price: 202500,
    priceFormatted: "Rp202.500",
    image: "images/token-listrik.svg",
    badge: null,
    description: "Untuk rumah atau usaha dengan pemakaian listrik daya tinggi.",
    stock: "Ready 24 Jam",
    operator: "PLN Prabayar"
  },

  // ==================== 4. KARTU PERDANA ====================
  {
    id: "sim-01",
    name: "Kartu Perdana Segel Kuota 10GB Telkomsel",
    category: "perdana",
    categoryLabel: "Kartu Perdana",
    price: 28000,
    priceFormatted: "Rp28.000",
    image: "images/kartu-perdana.svg",
    badge: "Jaringan Terluas",
    description: "Kondisi segel resmi. Siap registrasi KTP & KK, langsung aktif sinyal 4G/5G.",
    stock: "Stok Tersedia",
    operator: "Telkomsel"
  },
  {
    id: "sim-02",
    name: "Kartu Perdana Indosat IM3 Freedom 15GB",
    category: "perdana",
    categoryLabel: "Kartu Perdana",
    price: 32000,
    priceFormatted: "Rp32.000",
    image: "images/kartu-perdana.svg",
    badge: "Best Value",
    description: "Masa aktif kuota 30 hari sejak registrasi. Nelpon gratis ke sesama Indosat.",
    stock: "Stok Tersedia",
    operator: "Indosat Ooredoo"
  },
  {
    id: "sim-03",
    name: "Kartu Perdana XL Xtra Combo 20GB",
    category: "perdana",
    categoryLabel: "Kartu Perdana",
    price: 38000,
    priceFormatted: "Rp38.000",
    image: "images/kartu-perdana.svg",
    badge: null,
    description: "Internet kencang, kuota melimpah, dan bonus YouTube tanpa kuota malam.",
    stock: "Stok Tersedia",
    operator: "XL Axiata"
  },
  {
    id: "sim-04",
    name: "Kartu Perdana Axis Bronet 12GB Murah",
    category: "perdana",
    categoryLabel: "Kartu Perdana",
    price: 25000,
    priceFormatted: "Rp25.000",
    image: "images/kartu-perdana.svg",
    badge: "Murah Meriah",
    description: "Sangat digemari pelajar dan mahasiswa. Kuota murni 24 jam.",
    stock: "Stok Tersedia",
    operator: "Axis"
  },
  {
    id: "sim-05",
    name: "Kartu Perdana Nomor Cantik Pilihan",
    category: "perdana",
    categoryLabel: "Kartu Perdana",
    price: 20000,
    priceFormatted: "Mulai Rp20.000",
    image: "images/kartu-perdana.svg",
    badge: "Nomor Pilihan",
    description: "Kombinasi angka mudah diingat, cocok untuk nomor bisnis atau pribadi.",
    stock: "Banyak Pilihan",
    operator: "All Operator"
  },

  // ==================== 5. CHARGER & KABEL DATA ====================
  {
    id: "chg-01",
    name: "Kabel Data Fast Charging Type-C Braided",
    category: "charger",
    categoryLabel: "Charger & Kabel Data",
    price: 20000,
    priceFormatted: "Rp20.000",
    image: "images/charger.svg",
    badge: "Best Seller",
    description: "Bahan nylon braided anti kusut dan tidak mudah putus. Support 3A Fast Charging.",
    stock: "Stok Ready",
    operator: "Aksesoris"
  },
  {
    id: "chg-02",
    name: "Kabel Data Fast Charging Micro USB 1 Meter",
    category: "charger",
    categoryLabel: "Charger & Kabel Data",
    price: 15000,
    priceFormatted: "Rp15.000",
    image: "images/charger.svg",
    badge: null,
    description: "Kabel awet untuk smartphone Android Micro USB. Transfer data cepat & stabil.",
    stock: "Stok Ready",
    operator: "Aksesoris"
  },
  {
    id: "chg-03",
    name: "Batok Charger 20W Fast Charging Quick Charge",
    category: "charger",
    categoryLabel: "Charger & Kabel Data",
    price: 30000,
    priceFormatted: "Rp30.000",
    image: "images/charger.svg",
    badge: "Rekomendasi",
    description: "Pengisian daya 3x lebih cepat tanpa panas berlebih. Dilengkapi smart chip proteksi.",
    stock: "Stok Ready",
    operator: "Aksesoris"
  },
  {
    id: "chg-04",
    name: "Paket Lengkap Charger + Kabel Type-C Fast Charge",
    category: "charger",
    categoryLabel: "Charger & Kabel Data",
    price: 40000,
    priceFormatted: "Rp40.000",
    image: "images/charger.svg",
    badge: "Paket Hemat",
    description: "Satu set kepala adaptor + kabel braided. Langsung colok dan rasakan kecepatan ngecasnya.",
    stock: "Stok Ready",
    operator: "Aksesoris"
  },
  {
    id: "chg-05",
    name: "Kabel Data 3 in 1 (Type-C, iPhone, Micro USB)",
    category: "charger",
    categoryLabel: "Charger & Kabel Data",
    price: 30000,
    priceFormatted: "Rp30.000",
    image: "images/charger.svg",
    badge: "Praktis",
    description: "1 kabel untuk semua jenis smartphone! Sangat praktis dibawa bepergian.",
    stock: "Stok Ready",
    operator: "Aksesoris"
  },

  // ==================== 6. TEMPERED GLASS & JASA ====================
  {
    id: "tg-01",
    name: "Tempered Glass 9H Bening Full Cover",
    category: "tempered-glass",
    categoryLabel: "Tempered Glass",
    price: 10000,
    priceFormatted: "Rp10.000",
    image: "images/tempered-glass.svg",
    badge: "Paling Murah",
    description: "Kaca jernih anti gores 9H. Melindungi layar dari benturan dan goresan benda tajam.",
    stock: "Semua Tipe HP Ready",
    operator: "Proteksi Layar"
  },
  {
    id: "tg-02",
    name: "Tempered Glass Matte (Anti Minyak & Gaming)",
    category: "tempered-glass",
    categoryLabel: "Tempered Glass",
    price: 15000,
    priceFormatted: "Rp15.000",
    image: "images/tempered-glass.svg",
    badge: "Favorit Gamer",
    description: "Permukaan doff halus anti sidik jari, layar tetap licin nyaman untuk main game berjam-jam.",
    stock: "Semua Tipe HP Ready",
    operator: "Proteksi Layar"
  },
  {
    id: "tg-03",
    name: "Tempered Glass Privacy Anti-Spy (Anti Intip)",
    category: "tempered-glass",
    categoryLabel: "Tempered Glass",
    price: 20000,
    priceFormatted: "Rp20.000",
    image: "images/tempered-glass.svg",
    badge: "Privasi Aman",
    description: "Layar hanya terlihat jelas dari depan. Dari samping tampak gelap, chat & data Anda aman.",
    stock: "Semua Tipe HP Ready",
    operator: "Proteksi Layar"
  },
  {
    id: "tg-04",
    name: "Tempered Glass Curved UV Layar Lengkung",
    category: "tempered-glass",
    categoryLabel: "Tempered Glass",
    price: 25000,
    priceFormatted: "Rp25.000",
    image: "images/tempered-glass.svg",
    badge: "Tipe Flagship",
    description: "Khusus HP berlayar edge / curved. Lem merata ke seluruh sudut tanpa terangkat.",
    stock: "Tersedia",
    operator: "Proteksi Layar"
  },
  {
    id: "tg-05",
    name: "Jasa Pemasangan Tempered Glass Presisi",
    category: "tempered-glass",
    categoryLabel: "Layanan Toko",
    price: 5000,
    priceFormatted: "Rp5.000",
    image: "images/tempered-glass.svg",
    badge: "Layanan Spesial",
    description: "Pemasangan rapi, center sempurna, tanpa gelembung udara, dan bebas debu oleh teknisi kami.",
    stock: "Di Outlet Bayu Cell",
    operator: "Jasa Outlet"
  },

  // ==================== 7. HEADSET & AKSESORIS HP ====================
  {
    id: "aks-01",
    name: "Headset In-Ear Bass 3.5mm Jack + Microphone",
    category: "aksesoris",
    categoryLabel: "Headset & Aksesoris",
    price: 18000,
    priceFormatted: "Rp18.000",
    image: "images/headset.svg",
    badge: "Suara Mantap",
    description: "Bass empuk, vokal jernih, dan microphone peka untuk telepon atau zoom meeting.",
    stock: "Stok Ready",
    operator: "Audio"
  },
  {
    id: "aks-02",
    name: "Headset Type-C Hi-Fi Extra Bass Digital",
    category: "aksesoris",
    categoryLabel: "Headset & Aksesoris",
    price: 25000,
    priceFormatted: "Rp25.000",
    image: "images/headset.svg",
    badge: "HP Modern",
    description: "Langsung colok ke port Type-C HP kekinian tanpa perlu sambungan konverter DAC.",
    stock: "Stok Ready",
    operator: "Audio"
  },
  {
    id: "aks-03",
    name: "TWS Earphone Wireless Bluetooth 5.3 Low Delay",
    category: "aksesoris",
    categoryLabel: "Headset & Aksesoris",
    price: 65000,
    priceFormatted: "Rp65.000",
    image: "images/headset.svg",
    badge: "Best Seller",
    description: "Koneksi Bluetooth stabil, baterai awet hingga 18 jam dengan case, suara jernih surround.",
    stock: "Stok Ready",
    operator: "Audio"
  },
  {
    id: "aks-04",
    name: "Phone Stand Dudukan Meja Lipat Aluminium",
    category: "aksesoris",
    categoryLabel: "Headset & Aksesoris",
    price: 25000,
    priceFormatted: "Rp25.000",
    image: "images/headset.svg",
    badge: "Kokoh",
    description: "Bisa diatur sudut kemiringan dan ketinggian. Cocok untuk nonton drakor atau video call.",
    stock: "Stok Ready",
    operator: "Aksesoris"
  },
  {
    id: "aks-05",
    name: "Ring Holder HP Metal Rotasi 360° Kuat",
    category: "aksesoris",
    categoryLabel: "Headset & Aksesoris",
    price: 10000,
    priceFormatted: "Rp10.000",
    image: "images/headset.svg",
    badge: null,
    description: "Mencegah HP terjatuh saat digenggam dan berfungsi sebagai standing horizontal.",
    stock: "Stok Ready",
    operator: "Aksesoris"
  },
  {
    id: "aks-06",
    name: "OTG Adapter Type-C ke USB 3.0 High Speed",
    category: "aksesoris",
    categoryLabel: "Headset & Aksesoris",
    price: 12000,
    priceFormatted: "Rp12.000",
    image: "images/headset.svg",
    badge: "Mini & Praktis",
    description: "Hubungkan flashdisk, mouse, atau keyboard langsung ke smartphone dengan mudah.",
    stock: "Stok Ready",
    operator: "Aksesoris"
  }
];

// Kategori yang tersedia untuk tombol filter
const CATEGORIES_LIST = [
  { id: "all", name: "Semua Produk", icon: "✨" },
  { id: "pulsa", name: "Pulsa All Operator", icon: "⚡" },
  { id: "paket-data", name: "Paket Internet", icon: "📶" },
  { id: "token-listrik", name: "Token Listrik", icon: "💡" },
  { id: "perdana", name: "Kartu Perdana", icon: "💳" },
  { id: "charger", name: "Charger & Kabel", icon: "🔌" },
  { id: "tempered-glass", name: "Tempered Glass", icon: "🛡️" },
  { id: "aksesoris", name: "Headset & Aksesoris", icon: "🎧" }
];
