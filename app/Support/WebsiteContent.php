<?php

namespace App\Support;

use App\Models\Setting;

class WebsiteContent
{
    public const KEY_HOME_BANNERS = 'content_home_banners';

    public const KEY_ABOUT = 'content_about';

    public const KEY_LOCATION = 'content_location';

    /**
     * Default hero banner slides matching the original homepage.
     *
     * @return list<array{image: string, alt: string, fit: string, bg_color: string, is_active: bool, sort_order: int}>
     */
    public static function defaultHomeBanners(): array
    {
        return [
            [
                'image' => 'images/banner-slide-1.jpg',
                'alt' => 'MEOW Pet Shop n Care Purwokerto - Pet Food, Grooming, Doctor, Boarding, Accessories, Vaccination & Delivery',
                'fit' => 'contain',
                'bg_color' => '#f99b21',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'image' => 'images/banner-slide-2.png',
                'alt' => 'MEOW Pet Shop n Care - Tempat Terbaik untuk si Kesayangan - Lengkap Untuk Kebutuhan Hewan Kesayanganmu',
                'fit' => 'cover',
                'bg_color' => '#fdecd5',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'image' => 'images/banner-slide-3.png',
                'alt' => 'Toko '.config('store.name', 'MEOW Pet Shop n Care').' Purwokerto - '.config('store.address', ''),
                'fit' => 'cover',
                'bg_color' => '#1c1917',
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];
    }

    /**
     * Retrieve all hero banner slides ordered by sort_order.
     *
     * @return list<array{image: string, alt: string, fit: string, bg_color: string, is_active: bool, sort_order: int}>
     */
    public static function homeBanners(): array
    {
        $decoded = self::decodeJson(self::KEY_HOME_BANNERS);
        if (! is_array($decoded) || $decoded === []) {
            return self::defaultHomeBanners();
        }

        $items = [];
        foreach (array_values($decoded) as $index => $slide) {
            if (! is_array($slide) || empty($slide['image'])) {
                continue;
            }

            $fit = ($slide['fit'] ?? 'cover') === 'contain' ? 'contain' : 'cover';
            $bgColor = (string) ($slide['bg_color'] ?? '#f99b21');
            if (! preg_match('/^#[0-9a-fA-F]{6}$/', $bgColor)) {
                $bgColor = '#f99b21';
            }

            $items[] = [
                'image' => (string) $slide['image'],
                'alt' => (string) ($slide['alt'] ?? ''),
                'fit' => $fit,
                'bg_color' => $bgColor,
                'is_active' => (bool) ($slide['is_active'] ?? true),
                'sort_order' => (int) ($slide['sort_order'] ?? ($index + 1)),
            ];
        }

        if ($items === []) {
            return self::defaultHomeBanners();
        }

        usort($items, static fn (array $a, array $b): int => $a['sort_order'] <=> $b['sort_order']);

        return array_values($items);
    }

    /**
     * Retrieve only active hero banner slides for the public homepage slider.
     *
     * @return list<array{image: string, alt: string, fit: string, bg_color: string, is_active: bool, sort_order: int}>
     */
    public static function activeHomeBanners(): array
    {
        $active = array_values(array_filter(
            self::homeBanners(),
            static fn (array $slide): bool => $slide['is_active']
        ));

        return $active !== [] ? $active : self::defaultHomeBanners();
    }

    /**
     * Default About page content (excluding the static bottom CTA banner).
     *
     * @return array<string, mixed>
     */
    public static function defaultAbout(): array
    {
        return [
            'hero_title_line1' => 'Bukan Sekadar Toko Pet Shop,',
            'hero_title_line2' => 'Kami Adalah Rumah Kedua Anabul Anda',
            'paragraphs' => [
                'Berawal dari kecintaan yang mendalam terhadap hewan peliharaan di kota Purwokerto, MEOW Pet Shop n Care didirikan untuk menjawab keresahan para pet parent yang menginginkan tempat perawatan hewan yang lengkap, bersih, terjangkau, dan diperlakukan dengan penuh kasih tanpa rasa takut atau stres.',
                'Berlokasi di kawasan strategis '.config('store.address_full').', kami mengintegrasikan 4 layanan utama dalam satu atap: Shop / Retail pakan & perlengkapan original, Klinik Hewan dengan dokter berlisensi, Pet Grooming higienis, serta Pet Hotel ber-AC yang nyaman — didukung layanan delivery langsung ke depan pintu rumah Anda.',
                'Bagi kami, setiap kucing, anjing, dan anabul lainnya adalah anggota keluarga yang layak mendapatkan nutrisi terbaik, perawatan tubuh yang lembut, dan pemeriksaan medis yang cermat.',
            ],
            'stats' => [
                [
                    'target' => 5,
                    'suffix' => '+',
                    'label' => 'Tahun Pengalaman',
                    'subtitle' => 'Melayani Purwokerto & Sekitarnya',
                ],
                [
                    'target' => 2500,
                    'suffix' => '+',
                    'label' => 'Anabul Bahagia',
                    'subtitle' => 'Kucing & Anjing Tersayang',
                ],
            ],
            'hero_image' => 'images/hero-pets.jpg',
            'hero_badge_title' => 'Standar Medis & Higienis',
            'hero_badge_subtitle' => 'Berlisensi Resmi Purwokerto',
            'vision_mission_title' => 'Visi & Misi Kami',
            'vision_mission_subtitle' => 'Komitmen teguh untuk mewujudkan lingkungan yang sehat, bahagia, dan sejahtera bagi seluruh hewan peliharaan di Banyumas Raya.',
            'vision_label' => 'VISI MEOW',
            'vision_title' => 'Pusat Perawatan & Pet Commerce Nomor 1 di Purwokerto',
            'vision_body' => 'Menjadi rujukan utama layanan kesehatan, kecantikan, dan pemenuhan nutrisi hewan peliharaan yang mengedepankan etika veteriner modern, fasilitas steril ber-AC, dan kepuasan pelanggan secara berkesinambungan.',
            'vision_footer' => 'Pelayanan Tulus Sejak Hari Pertama',
            'mission_label' => 'MISI MEOW',
            'mission_title' => '4 Langkah Nyata Kami Setiap Hari',
            'mission_items' => [
                'Menyediakan pakan, vitamin, dan obat original berlisensi resmi dengan harga transparan dan terjangkau.',
                'Memberikan layanan konsultasi medis dokter hewan yang akurat, komunikatif, dan berbasis empati.',
                'Menerapkan prosedur grooming dan boarding yang aman, bersih, tanpa kandang sempit atau kekerasan.',
                'Memfasilitasi kemudahan akses lewat pemesanan online, reservasi mudah, serta pengantaran cepat ke rumah.',
            ],
            'values_title' => 'Mengapa Mempercayakan Anabul ke MEOW?',
            'values_subtitle' => 'Nilai dan standar mutu yang selalu kami pegang teguh dalam setiap pelayanan kepada Anda dan anabul.',
            'values' => [
                [
                    'icon' => 'heart',
                    'title' => 'Kasih Sayang Utama',
                    'description' => 'Kami paham ketakutan anabul saat berada di tempat baru. Seluruh staf kami mengutamakan kenyamanan psikologis tanpa paksaan.',
                ],
                [
                    'icon' => 'shield-check',
                    'title' => 'Tenaga Bersertifikat',
                    'description' => 'Didukung dokter hewan berpengalaman dan groomer berlisensi profesional yang memahami anatomi dan karakteristik spesifik ras.',
                ],
                [
                    'icon' => 'sparkles',
                    'title' => 'Fasilitas Higienis AC',
                    'description' => 'Area klinik, salon, dan hotel penitipan berpendingin AC sejuk dengan sirkulasi udara bersih dan disinfeksi ultraviolet rutin.',
                ],
                [
                    'icon' => 'badge-check',
                    'title' => 'Transparan & Jujur',
                    'description' => 'Rincian biaya jelas sebelum tindakan dimulai, resep obat yang transparan, dan saran jujur sesuai kondisi aktual satwa.',
                ],
            ],
            'team_title' => 'Berkenalan dengan Staf Ahli Kami',
            'team_subtitle' => 'Orang-orang berdedikasi tinggi di balik senyum sehat anabul Anda setiap hari di MEOW Purwokerto.',
            'team' => [
                [
                    'image' => 'images/avatar-risa.jpg',
                    'badge' => 'Dokter Hewan Praktik',
                    'name' => config('store.lead_vet_name', 'drh. Ratih Pangestika'),
                    'role' => 'Senior Veterinary Practitioner',
                    'bio' => 'Berpengalaman dalam penanganan kesehatan kucing dan anjing, diagnosis klinis, vaksinasi, serta konsultasi nutrisi preventif.',
                ],
                [
                    'image' => 'images/avatar-budi.jpg',
                    'badge' => 'Head Groomer',
                    'name' => 'Budi Santoso',
                    'role' => 'Certified Pet Stylist & Grooming Lead',
                    'bio' => 'Spesialis styling bulu ras, medicated bath untuk jamur dan kutu, serta teknik penanganan hewan penakut agar tetap rileks dan tenang.',
                ],
                [
                    'image' => 'images/vet-examination.jpg',
                    'badge' => 'Support & Delivery',
                    'name' => 'Tim Paravet & Caregiver',
                    'role' => 'Klinik, Boarding & Kurir Khusus Satwa',
                    'bio' => 'Staf hotel yang sigap memantau jadwal makan, bermain, sanitasi kandang, serta kurir berhati-hati untuk pengiriman pakan ke rumah Anda.',
                ],
            ],
            'gallery_title' => 'Suasana Toko & Klinik MEOW Purwokerto',
            'gallery_subtitle' => 'Dirancang khusus agar pemilik dan hewan peliharaan merasa aman, nyaman, dan sejuk saat berkunjung.',
            'gallery' => [
                [
                    'image' => 'images/store-banner.jpg',
                    'title' => 'Tampak Depan & Parkir',
                    'subtitle' => config('store.address', ''),
                ],
                [
                    'image' => 'images/store-interior.jpg',
                    'title' => 'Supermarket Pakan & Aksesoris',
                    'subtitle' => 'Koleksi brand terlengkap',
                ],
                [
                    'image' => 'images/vet-examination.jpg',
                    'title' => 'Ruang Klinik & Konsultasi',
                    'subtitle' => 'Steril & berstandar medis',
                ],
                [
                    'image' => 'images/boarding-facility.jpg',
                    'title' => 'Hotel Penitipan Hewan AC',
                    'subtitle' => 'Kamera pantau & steril harian',
                ],
            ],
        ];
    }

    /**
     * Retrieve About page content merged over defaults.
     *
     * @return array<string, mixed>
     */
    public static function about(): array
    {
        $defaults = self::defaultAbout();
        $saved = self::decodeJson(self::KEY_ABOUT);
        if (! is_array($saved)) {
            return $defaults;
        }

        $merged = array_merge($defaults, $saved);
        foreach (['paragraphs', 'stats', 'mission_items', 'values', 'team', 'gallery'] as $listKey) {
            if (! isset($saved[$listKey]) || ! is_array($saved[$listKey]) || $saved[$listKey] === []) {
                $merged[$listKey] = $defaults[$listKey];
            } else {
                $merged[$listKey] = array_values($saved[$listKey]);
            }
        }

        return $merged;
    }

    /**
     * Default Location page content.
     *
     * @return array<string, mixed>
     */
    public static function defaultLocation(): array
    {
        return [
            'hero_title' => 'Kunjungi MEOW Pet Shop n Care',
            'hero_highlight' => 'Pusat Kota Purwokerto',
            'hero_description' => 'Toko dan klinik hewan kami beralamat di '.config('store.address').'. Lokasi sangat strategis di pusat kota, mudah diakses, berfasilitas parkir luas, ber-AC sejuk, dan siap melayani kebutuhan anabul Anda ('.config('store.open_hours').').',
            'facilities_eyebrow' => 'KENYAMANAN KUNJUNGAN',
            'facilities_title' => 'Fasilitas Toko',
            'facilities_items' => [
                'Area Parkir Mobil & Motor (Gratis)',
                'Ruang Tunggu Sejuk Ber-AC',
                'Pembayaran QRIS, Debit & Transfer',
                'Aman & Ramah untuk Anabul Penakut',
            ],
            'map_embed_url' => 'https://maps.google.com/maps?q=H6HV%2BW6+Purwokerto+Lor,+Kabupaten+Banyumas,+Jawa+Tengah&t=&z=16&ie=UTF8&iwloc=&output=embed',
            'map_link_url' => (string) config('store.maps_url', 'https://maps.google.com/?q=H6HV%2BW6+Purwokerto+Lor,+Kabupaten+Banyumas,+Jawa+Tengah'),
            'delivery_title' => 'Jangkauan Pengantaran & Delivery Cepat',
            'delivery_subtitle' => 'Tidak sempat datang ke toko? Kurir kami siap mengantarkan pakan karungan, pasir wangi, obat kutu/jamur, dan aksesoris langsung ke depan pintu Anda.',
            'delivery_areas' => [
                [
                    'name' => 'Purwokerto Utara',
                    'coverage' => 'Bancarkembar, Grendeng, Karangwangkal, Pabuaran, Sumampir, Bobosan.',
                    'estimate' => 'Estimasi Tiba: 30-45 Menit',
                ],
                [
                    'name' => 'Purwokerto Timur',
                    'coverage' => 'Arcawinangun, Kranji, Mersi, Purwokerto Wetan, Purwokerto Lor, Sokanegara.',
                    'estimate' => 'Estimasi Tiba: 30-60 Menit',
                ],
                [
                    'name' => 'Purwokerto Barat & Selatan',
                    'coverage' => 'Kedungwuluh, Kober, Pasirmuncang, Berkoh, Karangklesem, Karangpucung, Tanjung, Teluk.',
                    'estimate' => 'Estimasi Tiba: 45-60 Menit',
                ],
                [
                    'name' => 'Area Penyangga',
                    'coverage' => 'Sokaraja, Baturraden, Sumbang, Karanglewas, Patikraja, Kembaran.',
                    'estimate' => 'Jadwal Pengiriman Harian',
                ],
            ],
            'gallery_title' => 'Tampak Bangunan & Interior Toko Kami',
            'gallery_subtitle' => 'Lihat suasana nyata MEOW Pet Shop n Care Purwokerto sebelum berkunjung langsung.',
            'gallery' => [
                [
                    'image' => 'images/store-banner.jpg',
                    'title' => 'Tampak Depan & Plang Toko',
                    'subtitle' => config('store.address', ''),
                ],
                [
                    'image' => 'images/store-interior.jpg',
                    'title' => 'Area Toko & Pakan Lengkap',
                    'subtitle' => 'Ruangan ber-AC sejuk & bersih',
                ],
                [
                    'image' => 'images/vet-examination.jpg',
                    'title' => 'Ruang Klinik & Rawat Dokter',
                    'subtitle' => 'Peralatan medis steril & nyaman',
                ],
            ],
            'cta_title' => 'Ada Pertanyaan Seputar Lokasi atau Produk?',
            'cta_description' => 'Staf ramah kami siap membantu menjawab pertanyaan Anda melalui WhatsApp ('.config('store.open_hours').').',
            'cta_button_label' => 'Hubungi WhatsApp Sekarang ('.config('store.phone_display').')',
        ];
    }

    /**
     * Retrieve Location page content merged over defaults.
     *
     * @return array<string, mixed>
     */
    public static function location(): array
    {
        $defaults = self::defaultLocation();
        $saved = self::decodeJson(self::KEY_LOCATION);
        if (! is_array($saved)) {
            return $defaults;
        }

        $merged = array_merge($defaults, $saved);
        foreach (['facilities_items', 'delivery_areas', 'gallery'] as $listKey) {
            if (! isset($saved[$listKey]) || ! is_array($saved[$listKey]) || $saved[$listKey] === []) {
                $merged[$listKey] = $defaults[$listKey];
            } else {
                $merged[$listKey] = array_values($saved[$listKey]);
            }
        }

        $normalizedEmbed = self::normalizeMapEmbedUrl((string) ($merged['map_embed_url'] ?? ''));
        $merged['map_embed_url'] = $normalizedEmbed ?? $defaults['map_embed_url'];

        $mapLink = trim((string) ($merged['map_link_url'] ?? ''));
        if (! str_starts_with($mapLink, 'https://') && ! str_starts_with($mapLink, 'http://')) {
            $merged['map_link_url'] = $defaults['map_link_url'];
        }

        return $merged;
    }

    /**
     * Convert pasted Google Maps iframe snippets or place/query URLs into an embeddable URL.
     */
    public static function normalizeMapEmbedUrl(string $rawInput): ?string
    {
        $value = trim($rawInput);
        if ($value === '') {
            return null;
        }

        // Allow pasting full <iframe src="..."></iframe> snippet from Google Maps "Embed a map"
        if (preg_match('/<iframe[^>]*\bsrc=["\']([^"\']+)["\']/i', $value, $matches)) {
            $value = html_entity_decode(trim($matches[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }

        if (! str_starts_with($value, 'https://') && ! str_starts_with($value, 'http://')) {
            return null;
        }

        $parts = parse_url($value);
        $host = strtolower((string) ($parts['host'] ?? ''));
        $path = (string) ($parts['path'] ?? '');
        $query = (string) ($parts['query'] ?? '');

        // Short links cannot be embedded in an iframe without resolving redirects
        if ($host === 'maps.app.goo.gl' || ($host === 'goo.gl' && str_starts_with($path, '/maps'))) {
            return null;
        }

        // Already an official Google Maps embed URL
        if (str_contains($path, '/maps/embed') || str_contains($query, 'output=embed')) {
            return $value;
        }

        $isGoogleMaps = str_contains($host, 'google.') && (str_contains($host, 'maps.') || str_starts_with($path, '/maps'));
        if ($isGoogleMaps) {
            // Prefer exact place pin coordinates (!3dLAT!4dLNG) over viewport center (@LAT,LNG)
            if (preg_match('/!3d(-?\d+(?:\.\d+)?)!4d(-?\d+(?:\.\d+)?)/', $value, $pin)) {
                return "https://maps.google.com/maps?q={$pin[1]},{$pin[2]}&z=17&output=embed";
            }

            if (preg_match('/@(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?)/', $value, $center)) {
                return "https://maps.google.com/maps?q={$center[1]},{$center[2]}&z=17&output=embed";
            }

            parse_str($query, $queryParams);
            if (! empty($queryParams['q']) && is_string($queryParams['q'])) {
                return 'https://maps.google.com/maps?q='.rawurlencode($queryParams['q']).'&z=16&output=embed';
            }

            if (preg_match('#/maps/place/([^/]+)#', $path, $place)) {
                return 'https://maps.google.com/maps?q='.rawurlencode(urldecode($place[1])).'&z=16&output=embed';
            }

            return null;
        }

        return $value;
    }

    /**
     * Resolve an asset URL safely for local images/storage paths or full URLs.
     */
    public static function imageUrl(?string $path, string $fallback = 'images/store-banner.jpg'): string
    {
        $value = trim((string) $path);
        if ($value === '') {
            return asset($fallback);
        }

        if (str_starts_with($value, 'https://') || str_starts_with($value, 'http://')) {
            return $value;
        }

        return asset($value);
    }

    private static function decodeJson(string $key): mixed
    {
        $raw = Setting::getValue($key);
        if (! is_string($raw) || trim($raw) === '') {
            return null;
        }

        $decoded = json_decode($raw, true);

        return json_last_error() === JSON_ERROR_NONE ? $decoded : null;
    }
}
