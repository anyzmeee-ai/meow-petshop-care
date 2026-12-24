<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\WebsiteContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WebsiteContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_and_superadmin_can_access_website_content_while_staff_is_forbidden(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin']);
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create(['role' => 'staff']);

        foreach ([$superadmin, $admin] as $user) {
            $this->actingAs($user)
                ->get(route('admin.content.index'))
                ->assertOk()
                ->assertSee('Kelola Halaman Website')
                ->assertSee('Banner Beranda')
                ->assertSee('Tentang Kami')
                ->assertSee('Lokasi & Kontak', false);
        }

        $this->actingAs($staff)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('Kelola Halaman');

        $this->actingAs($staff)->get(route('admin.content.index'))->assertForbidden();
        $this->actingAs($staff)->put(route('admin.content.banners.update'), [])->assertForbidden();
        $this->actingAs($staff)->put(route('admin.content.about.update'), [])->assertForbidden();
        $this->actingAs($staff)->put(route('admin.content.location.update'), [])->assertForbidden();

        $this->app['auth']->forgetGuards();
        $this->get(route('admin.content.index'))->assertRedirect(route('login'));
    }

    public function test_admin_can_update_and_upload_home_banners_only(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);

        $newSlide = UploadedFile::fake()->image('promo-lebaran.png', 1200, 500)->size(400);

        $this->actingAs($admin)->put(route('admin.content.banners.update'), [
            'banners' => [
                [
                    'image' => 'images/banner-slide-1.jpg',
                    'alt' => 'Slide Aktif Uji',
                    'fit' => 'contain',
                    'bg_color' => '#f99b21',
                    'sort_order' => 2,
                    'is_active' => '1',
                ],
                [
                    'image' => 'images/banner-slide-2.png',
                    'alt' => 'Slide Disembunyikan Uji',
                    'fit' => 'cover',
                    'bg_color' => '#fdecd5',
                    'sort_order' => 3,
                    // is_active omitted => hidden
                ],
            ],
            'new_banner_file' => $newSlide,
            'new_banner_alt' => 'Promo Baru Uploaded',
            'new_banner_fit' => 'cover',
            'new_banner_bg_color' => '#112233',
            'new_banner_sort_order' => 1,
        ])->assertRedirect(route('admin.content.index', ['tab' => 'banners']));

        $activeBanners = WebsiteContent::activeHomeBanners();
        $this->assertCount(2, $activeBanners);
        $this->assertSame('Promo Baru Uploaded', $activeBanners[0]['alt']);
        Storage::disk('public')->assertExists(str_replace('storage/', '', $activeBanners[0]['image']));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Promo Baru Uploaded')
            ->assertSee('Slide Aktif Uji')
            ->assertDontSee('Slide Disembunyikan Uji');
    }

    public function test_admin_can_update_about_page_while_cta_stays_static(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $heroUpload = UploadedFile::fake()->image('about-hero.jpg', 800, 600)->size(300);

        $this->actingAs($admin)->put(route('admin.content.about.update'), [
            'hero_title_line1' => 'Judul Tentang Baru Satu',
            'hero_title_line2' => 'Judul Tentang Baru Dua',
            'paragraphs' => ['Paragraf cerita baru kami.'],
            'stats' => [
                ['target' => 10, 'suffix' => '+', 'label' => 'Tahun Berdiri', 'subtitle' => 'Purwokerto'],
            ],
            'hero_image' => 'images/hero-pets.jpg',
            'hero_image_file' => $heroUpload,
            'hero_badge_title' => 'Klinik Resmi',
            'hero_badge_subtitle' => 'Berizin Lengkap',
            'vision_mission_title' => 'Visi Misi Baru',
            'vision_mission_subtitle' => 'Subjudul visi misi.',
            'vision_label' => 'VISI BARU',
            'vision_title' => 'Menjadi Sahabat Anabul',
            'vision_body' => 'Uraian visi baru kami.',
            'vision_footer' => 'Komitmen Kami',
            'mission_label' => 'MISI BARU',
            'mission_title' => 'Langkah Utama',
            'mission_items' => ['Misi pertama kami.'],
            'values_title' => 'Nilai Unggulan',
            'values_subtitle' => 'Subjudul nilai.',
            'values' => [
                ['icon' => 'award', 'title' => 'Terpercaya', 'description' => 'Pelayanan terpercaya.'],
            ],
            'team_title' => 'Tim Dokter Kami',
            'team_subtitle' => 'Berpengalaman.',
            'team' => [
                [
                    'image' => 'images/avatar-risa.jpg',
                    'badge' => 'Dokter Utama',
                    'name' => 'drh. Ratih Pangestika',
                    'role' => 'Dokter Hewan',
                    'bio' => 'Praktik setiap hari.',
                ],
            ],
            'gallery_title' => 'Galeri Baru',
            'gallery_subtitle' => 'Suasana toko.',
            'gallery' => [
                ['image' => 'images/store-banner.jpg', 'title' => 'Ruang Depan', 'subtitle' => 'Nyaman'],
            ],
        ])->assertRedirect(route('admin.content.index', ['tab' => 'about']));

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Judul Tentang Baru Satu')
            ->assertSee('Paragraf cerita baru kami.')
            ->assertSee('drh. Ratih Pangestika')
            ->assertSee('Galeri Baru')
            ->assertSee('storage/website-content/about/')
            ->assertSee('Siap Memanjakan Anabul Anda Hari Ini?');
    }

    public function test_admin_can_update_location_page_and_rejects_unsafe_map_urls(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->put(route('admin.content.location.update'), [
            'hero_title' => 'Lokasi Baru',
            'hero_highlight' => 'Purwokerto',
            'hero_description' => 'Dekat pusat kota.',
            'facilities_title' => 'Fasilitas Lengkap',
            'facilities_items' => ['Parkir luas'],
            'map_embed_url' => 'javascript:alert(1)',
            'map_link_url' => 'https://maps.google.com/?q=-7.42,109.23',
            'delivery_title' => 'Area Kirim',
            'delivery_areas' => [
                ['name' => 'Banyumas Kota', 'coverage' => 'Pusat kota', 'estimate' => '30 menit'],
            ],
            'gallery_title' => 'Foto Lokasi',
            'gallery' => [
                ['image' => 'images/store-banner.jpg', 'title' => 'Tampak Depan', 'subtitle' => 'Jl. Jatiwinangun'],
            ],
            'cta_title' => 'Hubungi Kami',
            'cta_button_label' => 'Chat WA Sekarang',
        ])->assertSessionHasErrors('map_embed_url');

        $this->actingAs($admin)->put(route('admin.content.location.update'), [
            'hero_title' => 'Kunjungi Cabang Utama',
            'hero_highlight' => 'Purwokerto Timur',
            'hero_description' => 'Akses mudah dan parkir luas.',
            'facilities_eyebrow' => 'NYAMAN & BERSIH',
            'facilities_title' => 'Fasilitas Pelanggan',
            'facilities_items' => ['Parkir mobil gratis', 'Ruang tunggu AC'],
            'map_embed_url' => 'https://maps.google.com/maps?q=-7.4243,109.2391&output=embed',
            'map_link_url' => 'https://maps.google.com/?q=-7.4243,109.2391',
            'delivery_title' => 'Area Delivery Cepat',
            'delivery_subtitle' => 'Kirim hari yang sama.',
            'delivery_areas' => [
                ['name' => 'Purwokerto Pusat', 'coverage' => 'Jatiwinangun, Kranji', 'estimate' => '20 menit'],
            ],
            'gallery_title' => 'Suasana Toko Baru',
            'gallery_subtitle' => 'Bersih dan sejuk.',
            'gallery' => [
                ['image' => 'images/store-banner.jpg', 'title' => 'Area Parkir Baru', 'subtitle' => 'Luas dan teduh'],
            ],
            'cta_title' => 'Butuh Arahan Jalan?',
            'cta_description' => 'Chat tim kami kapan saja.',
            'cta_button_label' => 'Tanya Rute via WhatsApp',
        ])->assertRedirect(route('admin.content.index', ['tab' => 'location']));

        $this->get(route('location'))
            ->assertOk()
            ->assertSee('Kunjungi Cabang Utama')
            ->assertSee('Parkir mobil gratis')
            ->assertSee('https://maps.google.com/maps?q=-7.4243,109.2391&output=embed')
            ->assertSee('Purwokerto Pusat')
            ->assertSee('Area Parkir Baru')
            ->assertSee('Tanya Rute via WhatsApp');
    }

    public function test_google_maps_place_url_and_iframe_snippet_are_converted_to_embed_url(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $placeUrl = 'https://www.google.com/maps/place/MEOW+Pet+Shop+n+Care+(KnS)/@-7.4201942,109.2428545,63m/data=!3m1!1e3!4m15!1m8!3m7!1s0x2e655e8c18a1cf77:0xe33f29fcd32be659!2sMEOW+Pet+Shop+n+Care+(KnS)!8m2!3d-7.4201467!4d109.2430396';

        $this->assertSame(
            'https://maps.google.com/maps?q=-7.4201467,109.2430396&z=17&output=embed',
            WebsiteContent::normalizeMapEmbedUrl($placeUrl)
        );

        $this->assertSame(
            'https://www.google.com/maps/embed?pb=!1m18!1m12',
            WebsiteContent::normalizeMapEmbedUrl('<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12" width="600"></iframe>')
        );

        $this->assertNull(WebsiteContent::normalizeMapEmbedUrl('https://maps.app.goo.gl/abc123'));

        $this->actingAs($admin)->put(route('admin.content.location.update'), [
            'hero_title' => 'Lokasi',
            'hero_highlight' => 'Purwokerto',
            'hero_description' => 'Dekat pusat kota.',
            'facilities_title' => 'Fasilitas',
            'facilities_items' => ['Parkir'],
            'map_embed_url' => $placeUrl,
            'map_link_url' => $placeUrl,
            'delivery_title' => 'Area Kirim',
            'delivery_areas' => [['name' => 'Pusat', 'coverage' => 'Kranji', 'estimate' => '30 menit']],
            'gallery_title' => 'Foto',
            'gallery' => [['image' => 'images/store-banner.jpg', 'title' => 'Toko', 'subtitle' => 'Depan']],
            'cta_title' => 'Hubungi',
            'cta_button_label' => 'Chat WA',
        ])->assertRedirect(route('admin.content.index', ['tab' => 'location']));

        $this->get(route('location'))
            ->assertOk()
            ->assertSee('https://maps.google.com/maps?q=-7.4201467,109.2430396&z=17&output=embed');
    }
}
