<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Post;
use App\Models\Product;
use App\Models\ServicePackage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with complete MEOW Pet Shop data.
     */
    public function run(): void
    {
        // ========================================================
        // 1. SEED USERS (Superadmin, Admin Toko, Staff, Pelanggan)
        // ========================================================
        $superadmin = $this->seedUser('superadmin@meowpetshop.com', [
            'name' => 'Super Administrator',
            'username' => 'superadmin',
            'role' => 'superadmin',
            'email_verified_at' => now(),
        ], 'SEED_SUPERADMIN_PASSWORD');

        $admin = $this->seedUser('admin@meowpetshop.com', [
            'name' => 'Admin Toko MEOW',
            'username' => 'admin',
            'role' => 'admin',
            'email_verified_at' => now(),
        ], 'SEED_ADMIN_PASSWORD');

        $this->seedUser('staff@meowpetshop.com', [
            'name' => 'Staff Groomer & Toko',
            'username' => 'staff',
            'role' => 'staff',
            'email_verified_at' => now(),
        ], 'SEED_STAFF_PASSWORD');

        $customer1 = $this->seedUser('pelanggan@meowpetshop.com', [
            'name' => 'Risa Ananda',
            'username' => 'pelanggan',
            'role' => 'pelanggan',
            'email_verified_at' => now(),
        ], 'SEED_CUSTOMER_PASSWORD');

        $customer2 = $this->seedUser('budi@gmail.com', [
            'name' => 'Budi Santoso',
            'username' => 'budisantoso',
            'role' => 'pelanggan',
            'email_verified_at' => now(),
        ], 'SEED_CUSTOMER_PASSWORD');

        // ========================================================
        // 2. SEED CATEGORIES (Kategori Produk MEOW Pet Shop)
        // ========================================================
        $categoriesData = [
            [
                'name' => 'Pakan Utama',
                'slug' => 'pakan-utama',
                'image' => 'images/rc-babycat.jpg',
                'description' => 'Pakan kering (dry food) & basah (wet food) bernutrisi tinggi untuk anabul kucing dan anjing.',
            ],
            [
                'name' => 'Snack & Nutrisi',
                'slug' => 'snack-nutrisi',
                'image' => 'images/me-o-creamy.jpg',
                'description' => 'Treats, biskuit renyah, susu bebas laktosa, multivitamin energi, dan suplemen daya tahan tubuh.',
            ],
            [
                'name' => 'Pasir & Sanitasi',
                'slug' => 'pasir-sanitasi',
                'image' => 'images/tofu-cat-litter.jpg',
                'description' => 'Pasir gumpal wangi, pasir soya tofu organik ramah lingkungan, litter box, dan pembersih higienis.',
            ],
            [
                'name' => 'Obat & Perawatan',
                'slug' => 'obat-perawatan',
                'image' => 'images/advocate-cat.jpg',
                'description' => 'Obat kutu tetes tengkuk, obat cacing, tetes mata, salep jamur, dan shampo medis medicated.',
            ],
            [
                'name' => 'Perlengkapan & Kandang',
                'slug' => 'perlengkapan-kandang',
                'image' => 'images/cat-tree-tower.jpg',
                'description' => 'Pet cargo travel standar perjalanan, tas travel anabul, cat tree tower, kasur empuk, tempat makan, dan kalung.',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $catData) {
            $categories[$catData['slug']] = Category::updateOrCreate(
                ['slug' => $catData['slug']],
                $catData
            );
        }
        Category::whereNotIn('slug', array_keys($categories))->delete();

        // ========================================================
        // 3. SEED PRODUCTS (18 Produk Resmi Etalase MEOW Pet Shop)
        // ========================================================
        $productsData = [
            [
                'category_slug' => 'pakan-utama',
                'name' => 'Royal Canin Mother & Babycat Ultra Soft 195g',
                'slug' => 'royal-canin-mother-babycat-195g',
                'description' => 'Nutrisi mousse ultra lembut khusus untuk induk kucing yang sedang bunting/menyusui serta anak kucing fase pertama usia 1 hingga 4 bulan.',
                'price' => 34500,
                'stock' => 45,
                'pet_type' => 'cat',
                'image' => 'images/rc-babycat.jpg',
                'is_featured' => true,
                'is_vet_recommended' => false,
                'is_active' => true,
            ],
            [
                'category_slug' => 'pakan-utama',
                'name' => 'Nature Bridge Beauty All Shiny Cat 1.5kg',
                'slug' => 'nature-bridge-beauty-all-shiny-cat-1-5kg',
                'description' => 'Formula grain-free dengan ekstrak salmon murni dan rumput laut khusus untuk menjaga kilau bulu serta mencegah kerontokan pada kucing ras.',
                'price' => 114000,
                'stock' => 28,
                'pet_type' => 'cat',
                'image' => 'images/nature-bridge.jpg',
                'is_featured' => true,
                'is_vet_recommended' => false,
                'is_active' => true,
            ],
            [
                'category_slug' => 'obat-perawatan',
                'name' => 'Advocate Cat Spot-On 40mg Obat Tetes Kutu & Cacing',
                'slug' => 'advocate-cat-spot-on-40mg',
                'description' => 'Perlindungan spektrum luas obat tetes tengkuk untuk membasmi pinjal, tungau telinga, larva cacing hati, dan cacing saluran pencernaan.',
                'price' => 136000,
                'stock' => 18,
                'pet_type' => 'cat',
                'image' => 'images/advocate-cat.jpg',
                'is_featured' => true,
                'is_vet_recommended' => true,
                'is_active' => true,
            ],
            [
                'category_slug' => 'pakan-utama',
                'name' => 'Royal Canin Mini Adult Wet Food 85g Pouch',
                'slug' => 'royal-canin-mini-adult-wet-85g',
                'description' => 'Makanan basah potongan daging lezat dalam saus lezat untuk anjing ras kecil umur 10 bulan hingga 8 tahun dengan berat badan dewasa hingga 10 kg.',
                'price' => 23000,
                'stock' => 50,
                'pet_type' => 'dog',
                'image' => 'images/rc-mini-adult.jpg',
                'is_featured' => true,
                'is_vet_recommended' => false,
                'is_active' => true,
            ],
            [
                'category_slug' => 'pakan-utama',
                'name' => 'Pro Plan Cat Adult Salmon Optirenal 1.3kg',
                'slug' => 'pro-plan-cat-adult-salmon-optirenal-1-3kg',
                'description' => 'Mengandung nutrisi lengkap Optirenal dengan antioksidan dan asam lemak omega untuk memelihara fungsi ginjal yang optimal sepanjang usia kucing.',
                'price' => 185000,
                'stock' => 20,
                'pet_type' => 'cat',
                'image' => 'images/pro-plan-cat.jpg',
                'is_featured' => true,
                'is_vet_recommended' => false,
                'is_active' => true,
            ],
            [
                'category_slug' => 'pakan-utama',
                'name' => 'Royal Canin Veterinary Diet Skin & Coat 400g',
                'slug' => 'royal-canin-vet-skin-coat-400g',
                'description' => 'Diet khusus medis untuk kucing muda dan dewasa yang sering mengalami reaksi alergi kulit dan membantu regenerasi lapisan pelindung kulit alami.',
                'price' => 78000,
                'stock' => 18,
                'pet_type' => 'cat',
                'image' => 'images/rc-skin-coat-400g.jpg',
                'is_featured' => false,
                'is_vet_recommended' => true,
                'is_active' => true,
            ],
            [
                'category_slug' => 'snack-nutrisi',
                'name' => 'Virbac Nutri-Plus Gel Suplemen Energi & Nafsu Makan 120g',
                'slug' => 'virbac-nutri-plus-gel-120g',
                'description' => 'Pasta multivitamin energi tinggi dengan rasa ikan yang sangat disukai anabul pasca operasi, induk menyusui, atau anabul yang mogok makan.',
                'price' => 145000,
                'stock' => 30,
                'pet_type' => 'all',
                'image' => 'images/nutri-plus-gel.jpg',
                'is_featured' => true,
                'is_vet_recommended' => true,
                'is_active' => true,
            ],
            [
                'category_slug' => 'pasir-sanitasi',
                'name' => 'Pasir Kucing Gumpal Wangi Lavender 10L',
                'slug' => 'pasir-kucing-gumpal-lavender-10l',
                'description' => 'Pasir bentonit dengan daya gumpal super kuat, 99.5% bebas debu, serta aroma lavender menyegarkan yang mengikat bau tak sedap seketika.',
                'price' => 55000,
                'stock' => 60,
                'pet_type' => 'cat',
                'image' => 'images/pasir-lavender.jpg',
                'is_featured' => false,
                'is_vet_recommended' => false,
                'is_active' => true,
            ],
            [
                'category_slug' => 'snack-nutrisi',
                'name' => 'Me-O Creamy Treats Bonito Flavor 4x15g Snack Kucing',
                'slug' => 'me-o-creamy-treats-bonito-4x15g',
                'description' => 'Camilan basah gurih rasa ikan cakalang bonito dengan kandungan taurin, zinc, dan omega 6 untuk camilan bonding favorit pemilik dan anabul.',
                'price' => 19500,
                'stock' => 75,
                'pet_type' => 'cat',
                'image' => 'images/me-o-creamy.jpg',
                'is_featured' => false,
                'is_vet_recommended' => false,
                'is_active' => true,
            ],
            [
                'category_slug' => 'pasir-sanitasi',
                'name' => 'Eco Clean Tofu Cat Litter Green Tea 7L Pasir Tahu Organik',
                'slug' => 'eco-clean-tofu-litter-green-tea-7l',
                'description' => 'Pasir gumpal ramah lingkungan berbahan dasar ampas kedelai organik. Tanpa debu kimia dan aman diflush langsung ke saluran toilet.',
                'price' => 68000,
                'stock' => 40,
                'pet_type' => 'cat',
                'image' => 'images/tofu-cat-litter.jpg',
                'is_featured' => false,
                'is_vet_recommended' => false,
                'is_active' => true,
            ],
            [
                'category_slug' => 'obat-perawatan',
                'name' => 'Bravecto Spot-On Kucing 250mg Obat Kutu Tahan 12 Minggu',
                'slug' => 'bravecto-spot-on-kucing-250mg',
                'description' => 'Solusi perlindungan premium obat kutu sistemik jangka panjang. 1 kali aplikasi tetes tengkuk memberikan proteksi menyeluruh selama 3 bulan.',
                'price' => 285000,
                'stock' => 12,
                'pet_type' => 'cat',
                'image' => 'images/bravecto-cat.jpg',
                'is_featured' => false,
                'is_vet_recommended' => true,
                'is_active' => true,
            ],
            [
                'category_slug' => 'perlengkapan-kandang',
                'name' => 'Cat Tree Tower 3 Tingkat dengan Scratching Post & Mainan',
                'slug' => 'cat-tree-tower-3-tingkat',
                'description' => 'Pohon garukan kokoh dengan 3 platform bertingkat, tali rami alami untuk mengasah kuku, serta rumah gantung empuk untuk kucing tidur santai.',
                'price' => 340000,
                'stock' => 8,
                'pet_type' => 'cat',
                'image' => 'images/cat-tree-tower.jpg',
                'is_featured' => false,
                'is_vet_recommended' => false,
                'is_active' => true,
            ],
            [
                'category_slug' => 'obat-perawatan',
                'name' => 'Shampo Kutu & Jamur Medicated Cat & Dog 250ml',
                'slug' => 'shampo-kutu-jamur-medicated-250ml',
                'description' => 'Shampo medis formula ganda mengandung ketoconazole dan ekstrak tea tree oil untuk mengobati infeksi jamur kulit, ringworm, dan kutu.',
                'price' => 48000,
                'stock' => 25,
                'pet_type' => 'all',
                'image' => 'images/shampo-kutu.jpg',
                'is_featured' => false,
                'is_vet_recommended' => true,
                'is_active' => true,
            ],
            [
                'category_slug' => 'perlengkapan-kandang',
                'name' => 'Sisir Deshedding Undercoat Brush untuk Kucing & Anjing',
                'slug' => 'sisir-deshedding-undercoat-brush',
                'description' => 'Mata sisir stainless presisi yang dirancang aman menyisir lapisan bulu bawah, mengangkat hingga 90% bulu rontok tanpa menggores kulit.',
                'price' => 42000,
                'stock' => 35,
                'pet_type' => 'all',
                'image' => 'images/sisir-deshedding.jpg',
                'is_featured' => false,
                'is_vet_recommended' => false,
                'is_active' => true,
            ],
            [
                'category_slug' => 'perlengkapan-kandang',
                'name' => 'Pet Cargo Travel Box Standar Penerbangan & Jalan-Jalan',
                'slug' => 'pet-cargo-travel-box-standar',
                'description' => 'Kotak transportasi anabul dengan ventilasi 4 arah sirkulasi maksimal, pintu kawat besi berpengunci ganda, dan pegangan ergonomis nyaman.',
                'price' => 165000,
                'stock' => 14,
                'pet_type' => 'all',
                'image' => 'images/pet-carrier-box.jpg',
                'is_featured' => false,
                'is_vet_recommended' => false,
                'is_active' => true,
            ],
            [
                'category_slug' => 'perlengkapan-kandang',
                'name' => 'Tempat Makan Minum Kucing Double Bowl Anti Semut Stainless',
                'slug' => 'tempat-makan-double-bowl-anti-semut',
                'description' => 'Dua mangkuk stainless steel anti karat dengan parit penampung air pencegah semut dan tatakan karet anti geser di bagian bawah.',
                'price' => 38000,
                'stock' => 42,
                'pet_type' => 'all',
                'image' => 'images/double-bowl.jpg',
                'is_featured' => false,
                'is_vet_recommended' => false,
                'is_active' => true,
            ],
            [
                'category_slug' => 'pakan-utama',
                'name' => 'Whiskas Cat Food Pouch Tuna 80g Makanan Basah',
                'slug' => 'whiskas-pouch-tuna-80g',
                'description' => 'Potongan ikan tuna segar dalam saus gravy gurih alami yang disukai kucing, mudah dicerna, dan mendukung hidrasi ginjal harian.',
                'price' => 7500,
                'stock' => 100,
                'pet_type' => 'cat',
                'image' => 'images/whiskas-cat.jpg',
                'is_featured' => false,
                'is_vet_recommended' => false,
                'is_active' => true,
            ],
            [
                'category_slug' => 'pakan-utama',
                'name' => 'Bolt Cat Food Tuna Kibble Ikan 1kg Makanan Kering Kucing',
                'slug' => 'bolt-cat-food-tuna-1kg',
                'description' => 'Pakan kering harian ekonomis kibble bentuk ikan yang renyah dan gurih, diperkaya taurin, vitamin E, dan omega 6 untuk menjaga imun anabul.',
                'price' => 24000,
                'stock' => 80,
                'pet_type' => 'cat',
                'image' => 'images/bolt-cat.jpg',
                'is_featured' => false,
                'is_vet_recommended' => false,
                'is_active' => true,
            ],
        ];

        $products = [];
        foreach ($productsData as $prod) {
            $cat = $categories[$prod['category_slug']] ?? null;
            if ($cat) {
                $products[$prod['slug']] = Product::updateOrCreate(
                    ['slug' => $prod['slug']],
                    [
                        'category_id' => $cat->id,
                        'name' => $prod['name'],
                        'slug' => $prod['slug'],
                        'description' => $prod['description'],
                        'price' => $prod['price'],
                        'stock' => $prod['stock'],
                        'pet_type' => $prod['pet_type'],
                        'image' => $prod['image'],
                        'is_featured' => $prod['is_featured'],
                        'is_vet_recommended' => $prod['is_vet_recommended'],
                        'is_active' => $prod['is_active'],
                    ]
                );
            }
        }

        // ========================================================
        // 4. SEED SERVICE PACKAGES (Grooming Salon & Boarding Hotel)
        // ========================================================
        $packagesData = [
            [
                'name' => 'Basic Grooming Sehat',
                'slug' => 'basic-grooming-sehat',
                'service_type' => 'grooming',
                'price' => 65000,
                'duration_label' => '60 Menit',
                'description' => 'Mandi busa harum, potong kuku rapi, pembersihan kotoran telinga, dan perapihan bulu telapak kaki.',
                'is_active' => true,
            ],
            [
                'name' => 'Grooming Treatment Kutu & Jamur',
                'slug' => 'grooming-treatment-kutu-jamur',
                'service_type' => 'grooming',
                'price' => 85000,
                'duration_label' => '75 Menit',
                'description' => 'Mandi obat belerang medicated anti-fungal pembasmi jamur ringworm dan shampoo pembasmi kutu bertahap yang aman.',
                'is_active' => true,
            ],
            [
                'name' => 'Full Salon Spa & Deshedding',
                'slug' => 'full-salon-spa-deshedding',
                'service_type' => 'grooming',
                'price' => 120000,
                'duration_label' => '90 Menit',
                'description' => 'Paket perawatan salon terlengkap: bath & blow, pembuangan bulu mati rontok (deshedding), conditioner bulu sutra, dan parfum anabul premium.',
                'is_active' => true,
            ],
            [
                'name' => 'Pet Hotel Kucing Standar Room AC',
                'slug' => 'pet-hotel-kucing-standar-ac',
                'service_type' => 'boarding',
                'price' => 45000,
                'duration_label' => 'Per Malam',
                'description' => 'Kandang stainless steril nyaman, ruangan ber-AC 24 jam sejuk, pembersihan rutin pasir toilet, dan pengawasan staf terlatih.',
                'is_active' => true,
            ],
            [
                'name' => 'Pet Hotel Kucing VIP Deluxe Room',
                'slug' => 'pet-hotel-kucing-vip-deluxe',
                'service_type' => 'boarding',
                'price' => 75000,
                'duration_label' => 'Per Malam',
                'description' => 'Kamar bertingkat luas privat, video update via WhatsApp 2x sehari, sesi bermain interaktif, dan sirkulasi udara hepa filter.',
                'is_active' => true,
            ],
            [
                'name' => 'Pet Hotel Anjing Ras Kecil Room',
                'slug' => 'pet-hotel-anjing-ras-kecil',
                'service_type' => 'boarding',
                'price' => 65000,
                'duration_label' => 'Per Malam',
                'description' => 'Fasilitas terpisah khusus anjing ras kecil (Pomeranian, Poodle, Shih Tzu), jalan-jalan santai pagi & sore hari, dan kandang nyaman.',
                'is_active' => true,
            ],
            [
                'name' => 'Konsultasi & Pemeriksaan Umum',
                'slug' => 'vet-konsultasi',
                'service_type' => 'vet',
                'price' => 50000,
                'duration_label' => 'Per Sesi / Kunjungan',
                'description' => 'Pemeriksaan fisik lengkap oleh dokter hewan, pengecekan suhu, auskultasi, dan konsultasi gejala kesehatan anabul.',
                'is_active' => true,
            ],
            [
                'name' => 'Vaksinasi Lengkap',
                'slug' => 'vet-vaksinasi',
                'service_type' => 'vet',
                'price' => 125000,
                'duration_label' => 'Per Dosis / Sesi',
                'description' => 'Program vaksinasi berkala kucing (F3/F4) atau anjing lengkap dengan pemeriksaan kesehatan pra-vaksin & buku vaksin.',
                'is_active' => true,
            ],
            [
                'name' => 'Sterilisasi / Tindakan Medis',
                'slug' => 'vet-sterilisasi',
                'service_type' => 'vet',
                'price' => 350000,
                'duration_label' => 'Mulai dari / Tindakan',
                'description' => 'Layanan sterilisasi jantan/betina, penanganan luka, jahit luka, dan tindakan bedah minor oleh tim dokter hewan.',
                'is_active' => true,
            ],
            [
                'name' => 'Cek Darah & Lab',
                'slug' => 'vet-lab',
                'service_type' => 'vet',
                'price' => 150000,
                'duration_label' => 'Per Pemeriksaan',
                'description' => 'Pemeriksaan hematologi darah, tes kit virus cepat (Panleukopenia/Parvo/FIV), serta cek mikroskopik jamur & parasit.',
                'is_active' => true,
            ],
        ];

        $servicePackages = [];
        foreach ($packagesData as $pkg) {
            $servicePackages[$pkg['slug']] = ServicePackage::updateOrCreate(
                ['slug' => $pkg['slug']],
                $pkg
            );
        }

        // ========================================================
        // 5. SEED POSTS (Blog Edukasi & Tips Seputar Anabul)
        // ========================================================
        $postsData = [
            [
                'title' => 'Panduan Lengkap Memilih Pakan Kering vs Pakan Basah untuk Anabul',
                'slug' => 'panduan-memilih-pakan-kering-vs-basah-anabul',
                'category' => 'Nutrisi & Makanan',
                'thumbnail' => 'images/rc-babycat.jpg',
                'excerpt' => 'Ketahui kelebihan dan kekurangan dry food vs wet food agar asupan nutrisi dan hidrasi anabul kesayangan Anda tetap seimbang.',
                'content' => "Memilih jenis makanan yang tepat untuk kucing atau anjing kesayangan Anda seringkali membingungkan para pemilik hewan (pawrents). Pakan kering (dry food) sangat disukai karena praktis, awet, dan membantu membersihkan karang gigi secara mekanik saat dikunyah.\n\nNamun, pakan basah (wet food) memiliki kadar air yang sangat tinggi (sekitar 75-80%) yang sangat krusial untuk mencegah masalah saluran kencing dan batu ginjal, terutama bagi kucing yang jarang minum air secara mandiri.\n\nRekomendasi terbaik dari dokter hewan kami di MEOW Pet Shop Purwokerto adalah menerapkan sistem mixed feeding: kombinasikan kibble kering bergizi tinggi di siang hari dengan porsi pakan basah hangat di pagi atau malam hari.",
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => '5 Tanda Kucing Anda Sedang Mengalami Masalah Kulit dan Jamur',
                'slug' => '5-tanda-kucing-masalah-kulit-dan-jamur',
                'category' => 'Kesehatan Medis',
                'thumbnail' => 'images/vet-examination.jpg',
                'excerpt' => 'Jangan sepelekan garukan yang terlalu sering. Pelajari gejala awal ringworm, scabies, dan infeksi jamur pada anabul.',
                'content' => "Kucing yang sering menggaruk tubuhnya secara berlebihan tidak selalu hanya karena gatal biasa. Jika disertai bulu rontok membentuk pola lingkaran (ringworm) atau kulit kemerahan dan bersisik, itu adalah tanda infeksi jamur atau tungau scabies.\n\nSegera bawa anabul untuk diperiksa di klinik dokter hewan MEOW Pet Shop atau jadwalkan sesi Grooming Medicated Kutu & Jamur untuk mencegah penyebaran ke area tubuh lainnya serta menular ke anggota keluarga.",
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Persiapan Penting Sebelum Menitipkan Kucing di Pet Hotel saat Liburan',
                'slug' => 'persiapan-menitipkan-kucing-di-pet-hotel',
                'category' => 'Tips & Perawatan',
                'thumbnail' => 'images/boarding-facility.jpg',
                'excerpt' => 'Checklist wajib mulai dari buku vaksin, pakan kesukaan, hingga aroma familiar agar anabul tidak stres di hotel.',
                'content' => "Menjelang musim liburan, memastikan anabul berada di tempat yang aman dan terawat adalah prioritas nomor satu. Pet Hotel MEOW Pet Shop n Care Purwokerto dilengkapi ruangan ber-AC 24 jam dan pantauan staf harian.\n\nPastikan anabul Anda sudah mendapatkan vaksinasi dasar tahunan dan tetes kutu sebelum menginap. Membawa selimut atau mainan beraroma rumah juga sangat membantu anabul beradaptasi dengan cepat dan tenang.",
                'is_published' => true,
                'published_at' => now()->subDays(8),
            ],
            [
                'title' => 'Jadwal Vaksinasi dan Pemberian Obat Cacing Wajib untuk Anak Kucing (Kitten)',
                'slug' => 'jadwal-vaksinasi-dan-obat-cacing-kitten',
                'category' => 'Kesehatan Medis',
                'thumbnail' => 'images/advocate-cat.jpg',
                'excerpt' => 'Anak kucing rentan terhadap virus berbahaya seperti panleukopenia. Catat kalender vaksinasi dan pencegahannya.',
                'content' => "Anak kucing mulai kehilangan antibodi alami dari induknya pada usia 6-8 minggu. Pada saat inilah vaksinasi F3 (Tricat) dan pemberian obat cacing berkala menjadi benteng pertahanan vital melawan virus feline panleukopenia, calicivirus, dan rhinotracheitis.\n\nKonsultasikan jadwal vaksinasi kitten Anda dengan dokter hewan kami di MEOW Pet Shop Purwokerto untuk memastikan anabul tumbuh sehat, aktif, dan lincah.",
                'is_published' => true,
                'published_at' => now()->subDays(12),
            ],
        ];

        foreach ($postsData as $post) {
            Post::updateOrCreate(
                ['slug' => $post['slug']],
                array_merge($post, ['user_id' => $admin->id])
            );
        }

        // ========================================================
        // 6. SEED ORDERS & ORDER ITEMS (Contoh Transaksi Produk)
        // ========================================================
        $order1 = Order::updateOrCreate(
            ['order_code' => 'MEOW-ORD-20261001'],
            [
                'customer_name' => 'Risa Ananda',
                'customer_phone' => '081234567890',
                'delivery_method' => 'delivery',
                'shipping_address' => 'Jl. Dr. Angka No. 45, Purwokerto Lor, Banyumas',
                'shipping_notes' => 'Tolong titipkan di pos satpam jika tidak ada orang di rumah.',
                'shipping_cost' => 10000,
                'total_amount' => 79000,
                'status' => 'completed',
            ]
        );

        $prodBabycat = $products['royal-canin-mother-babycat-195g'] ?? null;
        if ($prodBabycat) {
            OrderItem::updateOrCreate(
                ['order_id' => $order1->id, 'product_id' => $prodBabycat->id],
                [
                    'quantity' => 2,
                    'unit_price' => 34500,
                    'subtotal' => 69000,
                ]
            );
        }

        $order2 = Order::updateOrCreate(
            ['order_code' => 'MEOW-ORD-20261002'],
            [
                'customer_name' => 'Budi Santoso',
                'customer_phone' => '081298765432',
                'delivery_method' => 'delivery',
                'shipping_address' => 'Perumahan Limas Agung Blok B3, Purwokerto Timur',
                'shipping_notes' => 'Kirim sore hari jam 16.00 setelah pulang kantor.',
                'shipping_cost' => 10000,
                'total_amount' => 155000,
                'status' => 'shipping',
            ]
        );

        $prodNutri = $products['virbac-nutri-plus-gel-120g'] ?? null;
        if ($prodNutri) {
            OrderItem::updateOrCreate(
                ['order_id' => $order2->id, 'product_id' => $prodNutri->id],
                [
                    'quantity' => 1,
                    'unit_price' => 145000,
                    'subtotal' => 145000,
                ]
            );
        }

        $order3 = Order::updateOrCreate(
            ['order_code' => 'MEOW-ORD-20261003'],
            [
                'customer_name' => 'Siti Rahmawati',
                'customer_phone' => '085712345678',
                'delivery_method' => 'pickup',
                'shipping_address' => null,
                'shipping_notes' => 'Diambil sendiri ke toko sore ini.',
                'shipping_cost' => 0,
                'total_amount' => 114000,
                'status' => 'pending',
            ]
        );

        $prodNature = $products['nature-bridge-beauty-all-shiny-cat-1-5kg'] ?? null;
        if ($prodNature) {
            OrderItem::updateOrCreate(
                ['order_id' => $order3->id, 'product_id' => $prodNature->id],
                [
                    'quantity' => 1,
                    'unit_price' => 114000,
                    'subtotal' => 114000,
                ]
            );
        }

        // ========================================================
        // 7. SEED BOOKINGS (Contoh Reservasi Salon Grooming & Hotel)
        // ========================================================
        $pkgGrooming = $servicePackages['basic-grooming-sehat'] ?? null;
        if ($pkgGrooming) {
            Booking::updateOrCreate(
                ['booking_code' => 'MEOW-BKG-20261001'],
                [
                    'service_package_id' => $pkgGrooming->id,
                    'customer_name' => 'Risa Ananda',
                    'customer_phone' => '081234567890',
                    'pet_name' => 'Mochi',
                    'pet_type' => 'kucing',
                    'pet_weight' => 3.80,
                    'special_notes' => 'Agak penakut dengan suara hairdryer keras, tolong pelan-pelan ya.',
                    'booking_date' => now()->toDateString(),
                    'session_time' => 'pagi',
                    'duration_days' => 1,
                    'service_method' => 'walk_in',
                    'pickup_address' => null,
                    'delivery_fee' => 0,
                    'total_price' => 65000,
                    'status' => 'confirmed',
                ]
            );
        }

        $pkgHotel = $servicePackages['pet-hotel-kucing-vip-deluxe'] ?? null;
        if ($pkgHotel) {
            Booking::updateOrCreate(
                ['booking_code' => 'MEOW-BKG-20261002'],
                [
                    'service_package_id' => $pkgHotel->id,
                    'customer_name' => 'Budi Santoso',
                    'customer_phone' => '081298765432',
                    'pet_name' => 'Oreo',
                    'pet_type' => 'kucing',
                    'pet_weight' => 4.20,
                    'special_notes' => 'Bawa pakan sendiri 1 pack, makan 3x sehari jam 07.00, 13.00, 19.00.',
                    'booking_date' => now()->toDateString(),
                    'session_time' => 'pagi',
                    'duration_days' => 3,
                    'service_method' => 'pickup_delivery',
                    'pickup_address' => 'Perumahan Limas Agung Blok B3, Purwokerto Timur',
                    'delivery_fee' => 15000,
                    'total_price' => (75000 * 3) + 15000,
                    'status' => 'in_progress',
                ]
            );
        }

        $pkgMedicated = $servicePackages['grooming-treatment-kutu-jamur'] ?? null;
        if ($pkgMedicated) {
            Booking::updateOrCreate(
                ['booking_code' => 'MEOW-BKG-20261003'],
                [
                    'service_package_id' => $pkgMedicated->id,
                    'customer_name' => 'Dian Ayu',
                    'customer_phone' => '087814110988',
                    'pet_name' => 'Luna',
                    'pet_type' => 'kucing',
                    'pet_weight' => 3.20,
                    'special_notes' => 'Ada jamur di daun telinga kiri.',
                    'booking_date' => now()->addDay()->toDateString(),
                    'session_time' => 'siang',
                    'duration_days' => 1,
                    'service_method' => 'walk_in',
                    'pickup_address' => null,
                    'delivery_fee' => 0,
                    'total_price' => 85000,
                    'status' => 'pending',
                ]
            );
        }
    }

    /**
     * Buat/perbarui akun seed tanpa pernah menimpa password akun yang sudah ada.
     *
     * Password awal diambil dari environment variable. Di produksi variabel
     * itu wajib diisi; di lokal/testing password acak dibuat dan ditampilkan
     * sekali di output seeder. Tidak ada password hardcode di kode.
     */
    private function seedUser(string $email, array $attributes, string $passwordEnvKey): User
    {
        $user = User::firstOrNew(['email' => $email]);
        $isNew = ! $user->exists;

        $user->fill($attributes);

        if ($isNew) {
            $password = env($passwordEnvKey);

            if (! $password) {
                if (app()->environment('production')) {
                    throw new RuntimeException(
                        "Environment variable {$passwordEnvKey} wajib diisi sebelum seeding akun {$email} di produksi."
                    );
                }

                $password = Str::password(24);
                $this->command?->warn("Password awal akun seed {$email} (hanya ditampilkan sekali): {$password}");
            }

            $user->password = Hash::make($password);
        }

        $user->save();

        return $user;
    }
}
