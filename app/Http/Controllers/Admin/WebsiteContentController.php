<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\WebsiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WebsiteContentController extends Controller
{
    /**
     * Allowed Lucide icon choices for About page core values.
     *
     * @var list<string>
     */
    private array $allowedIcons = ['heart', 'shield-check', 'sparkles', 'badge-check', 'award', 'clock', 'star', 'smile', 'stethoscope', 'truck'];

    /**
     * Display the website content management page with tabs.
     */
    public function index(Request $request): View
    {
        $allowedTabs = ['banners', 'about', 'location'];
        $requestedTab = (string) $request->query('tab', 'banners');
        $activeTab = in_array($requestedTab, $allowedTabs, true) ? $requestedTab : 'banners';

        $banners = WebsiteContent::homeBanners();
        $about = WebsiteContent::about();
        $location = WebsiteContent::location();
        $iconOptions = $this->allowedIcons;

        return view('pages.admin.content.index', compact(
            'activeTab',
            'banners',
            'about',
            'location',
            'iconOptions'
        ));
    }

    /**
     * Update homepage hero banner slider items.
     */
    public function updateBanners(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'banners' => 'nullable|array',
            'banners.*.image' => 'nullable|string|max:255',
            'banners.*.image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'banners.*.alt' => 'nullable|string|max:250',
            'banners.*.fit' => 'nullable|in:contain,cover',
            'banners.*.bg_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'banners.*.sort_order' => 'nullable|integer|min:1|max:99',
            'banners.*.is_active' => 'nullable|boolean',
            'banners.*.remove' => 'nullable|boolean',
            'new_banner_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'new_banner_alt' => 'nullable|string|max:250',
            'new_banner_fit' => 'nullable|in:contain,cover',
            'new_banner_bg_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'new_banner_sort_order' => 'nullable|integer|min:1|max:99',
        ], [
            'banners.*.image_file.image' => 'File gambar banner harus berupa gambar.',
            'banners.*.image_file.mimes' => 'Format gambar banner harus JPG, PNG, atau WEBP.',
            'banners.*.image_file.max' => 'Ukuran gambar banner maksimal 3MB.',
            'banners.*.bg_color.regex' => 'Warna latar harus berupa kode hex 6 digit (contoh: #f99b21).',
            'new_banner_file.image' => 'File banner baru harus berupa gambar.',
            'new_banner_file.mimes' => 'Format banner baru harus JPG, PNG, atau WEBP.',
            'new_banner_file.max' => 'Ukuran banner baru maksimal 3MB.',
            'new_banner_bg_color.regex' => 'Warna latar banner baru harus berupa kode hex 6 digit.',
        ]);

        $items = [];
        foreach ($request->input('banners', []) as $index => $slide) {
            if (! empty($slide['remove'])) {
                continue;
            }

            $imagePath = trim((string) ($slide['image'] ?? ''));
            if ($request->hasFile("banners.{$index}.image_file")) {
                $stored = $request->file("banners.{$index}.image_file")->store('website-content/banners', 'public');
                $imagePath = 'storage/'.$stored;
            }

            if ($imagePath === '') {
                continue;
            }

            $items[] = [
                'image' => $imagePath,
                'alt' => trim((string) ($slide['alt'] ?? '')),
                'fit' => ($slide['fit'] ?? 'cover') === 'contain' ? 'contain' : 'cover',
                'bg_color' => (string) ($slide['bg_color'] ?? '#f99b21'),
                'sort_order' => max(1, (int) ($slide['sort_order'] ?? ($index + 1))),
                'is_active' => ! empty($slide['is_active']),
            ];
        }

        if ($request->hasFile('new_banner_file')) {
            $stored = $request->file('new_banner_file')->store('website-content/banners', 'public');
            $items[] = [
                'image' => 'storage/'.$stored,
                'alt' => trim((string) ($validated['new_banner_alt'] ?? 'Banner MEOW Pet Shop')),
                'fit' => ($validated['new_banner_fit'] ?? 'cover') === 'contain' ? 'contain' : 'cover',
                'bg_color' => (string) ($validated['new_banner_bg_color'] ?? '#f99b21'),
                'sort_order' => max(1, (int) ($validated['new_banner_sort_order'] ?? (count($items) + 1))),
                'is_active' => true,
            ];
        }

        if ($items === []) {
            return redirect()->route('admin.content.index', ['tab' => 'banners'])
                ->withErrors(['banners' => 'Minimal harus ada 1 slide banner di Beranda.'])
                ->withInput();
        }

        usort($items, static fn (array $a, array $b): int => $a['sort_order'] <=> $b['sort_order']);

        Setting::setMany([
            WebsiteContent::KEY_HOME_BANNERS => json_encode(array_values($items), JSON_UNESCAPED_UNICODE),
        ], 'website_content');

        return redirect()->route('admin.content.index', ['tab' => 'banners'])
            ->with('status', 'Banner slider Beranda berhasil diperbarui!');
    }

    /**
     * Update About page content (excluding the static bottom CTA banner).
     */
    public function updateAbout(Request $request): RedirectResponse
    {
        $request->validate([
            'hero_title_line1' => 'required|string|max:160',
            'hero_title_line2' => 'required|string|max:160',
            'paragraphs' => 'required|array|min:1',
            'paragraphs.*' => 'nullable|string|max:1000',
            'stats' => 'required|array|min:1|max:4',
            'stats.*.target' => 'required|integer|min:0|max:1000000',
            'stats.*.suffix' => 'nullable|string|max:10',
            'stats.*.label' => 'required|string|max:80',
            'stats.*.subtitle' => 'nullable|string|max:120',
            'hero_image' => 'nullable|string|max:255',
            'hero_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'hero_badge_title' => 'required|string|max:80',
            'hero_badge_subtitle' => 'nullable|string|max:100',
            'vision_mission_title' => 'required|string|max:140',
            'vision_mission_subtitle' => 'nullable|string|max:400',
            'vision_label' => 'required|string|max:60',
            'vision_title' => 'required|string|max:180',
            'vision_body' => 'required|string|max:800',
            'vision_footer' => 'nullable|string|max:120',
            'mission_label' => 'required|string|max:60',
            'mission_title' => 'required|string|max:180',
            'mission_items' => 'required|array|min:1',
            'mission_items.*' => 'nullable|string|max:400',
            'values_title' => 'required|string|max:160',
            'values_subtitle' => 'nullable|string|max:400',
            'values' => 'required|array|min:1|max:6',
            'values.*.icon' => 'nullable|string|max:40',
            'values.*.title' => 'required|string|max:80',
            'values.*.description' => 'required|string|max:400',
            'team_title' => 'required|string|max:160',
            'team_subtitle' => 'nullable|string|max:400',
            'team' => 'required|array|min:1|max:12',
            'team.*.image' => 'nullable|string|max:255',
            'team.*.image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'team.*.badge' => 'nullable|string|max:60',
            'team.*.name' => 'required|string|max:100',
            'team.*.role' => 'nullable|string|max:120',
            'team.*.bio' => 'nullable|string|max:500',
            'gallery_title' => 'required|string|max:160',
            'gallery_subtitle' => 'nullable|string|max:400',
            'gallery' => 'required|array|min:1|max:8',
            'gallery.*.image' => 'nullable|string|max:255',
            'gallery.*.image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'gallery.*.title' => 'required|string|max:100',
            'gallery.*.subtitle' => 'nullable|string|max:160',
        ], [
            'hero_image_file.max' => 'Ukuran foto utama maksimal 3MB.',
            'team.*.image_file.max' => 'Ukuran foto anggota tim maksimal 3MB.',
            'gallery.*.image_file.max' => 'Ukuran foto galeri maksimal 3MB.',
        ]);

        $current = WebsiteContent::about();

        $heroImage = trim((string) $request->input('hero_image', $current['hero_image']));
        if ($request->hasFile('hero_image_file')) {
            $heroImage = 'storage/'.$request->file('hero_image_file')->store('website-content/about', 'public');
        }

        $paragraphs = array_values(array_filter(array_map(
            static fn (mixed $text): string => trim((string) $text),
            (array) $request->input('paragraphs', [])
        ), static fn (string $text): bool => $text !== ''));

        $missionItems = array_values(array_filter(array_map(
            static fn (mixed $text): string => trim((string) $text),
            (array) $request->input('mission_items', [])
        ), static fn (string $text): bool => $text !== ''));

        $stats = [];
        foreach ((array) $request->input('stats', []) as $item) {
            $stats[] = [
                'target' => max(0, (int) ($item['target'] ?? 0)),
                'suffix' => trim((string) ($item['suffix'] ?? '')),
                'label' => trim((string) ($item['label'] ?? '')),
                'subtitle' => trim((string) ($item['subtitle'] ?? '')),
            ];
        }

        $values = [];
        foreach ((array) $request->input('values', []) as $item) {
            $icon = (string) ($item['icon'] ?? 'heart');
            $values[] = [
                'icon' => in_array($icon, $this->allowedIcons, true) ? $icon : 'heart',
                'title' => trim((string) ($item['title'] ?? '')),
                'description' => trim((string) ($item['description'] ?? '')),
            ];
        }

        $team = [];
        foreach ((array) $request->input('team', []) as $idx => $member) {
            if (! empty($member['remove'])) {
                continue;
            }
            $img = trim((string) ($member['image'] ?? 'images/avatar-risa.jpg'));
            if ($request->hasFile("team.{$idx}.image_file")) {
                $img = 'storage/'.$request->file("team.{$idx}.image_file")->store('website-content/team', 'public');
            }
            $team[] = [
                'image' => $img !== '' ? $img : 'images/avatar-risa.jpg',
                'badge' => trim((string) ($member['badge'] ?? '')),
                'name' => trim((string) ($member['name'] ?? '')),
                'role' => trim((string) ($member['role'] ?? '')),
                'bio' => trim((string) ($member['bio'] ?? '')),
            ];
        }

        $gallery = [];
        foreach ((array) $request->input('gallery', []) as $idx => $photo) {
            if (! empty($photo['remove'])) {
                continue;
            }
            $img = trim((string) ($photo['image'] ?? 'images/store-banner.jpg'));
            if ($request->hasFile("gallery.{$idx}.image_file")) {
                $img = 'storage/'.$request->file("gallery.{$idx}.image_file")->store('website-content/gallery', 'public');
            }
            $gallery[] = [
                'image' => $img !== '' ? $img : 'images/store-banner.jpg',
                'title' => trim((string) ($photo['title'] ?? '')),
                'subtitle' => trim((string) ($photo['subtitle'] ?? '')),
            ];
        }

        $payload = [
            'hero_title_line1' => trim((string) $request->input('hero_title_line1')),
            'hero_title_line2' => trim((string) $request->input('hero_title_line2')),
            'paragraphs' => $paragraphs !== [] ? $paragraphs : $current['paragraphs'],
            'stats' => $stats !== [] ? $stats : $current['stats'],
            'hero_image' => $heroImage !== '' ? $heroImage : $current['hero_image'],
            'hero_badge_title' => trim((string) $request->input('hero_badge_title')),
            'hero_badge_subtitle' => trim((string) $request->input('hero_badge_subtitle', '')),
            'vision_mission_title' => trim((string) $request->input('vision_mission_title')),
            'vision_mission_subtitle' => trim((string) $request->input('vision_mission_subtitle', '')),
            'vision_label' => trim((string) $request->input('vision_label')),
            'vision_title' => trim((string) $request->input('vision_title')),
            'vision_body' => trim((string) $request->input('vision_body')),
            'vision_footer' => trim((string) $request->input('vision_footer', '')),
            'mission_label' => trim((string) $request->input('mission_label')),
            'mission_title' => trim((string) $request->input('mission_title')),
            'mission_items' => $missionItems !== [] ? $missionItems : $current['mission_items'],
            'values_title' => trim((string) $request->input('values_title')),
            'values_subtitle' => trim((string) $request->input('values_subtitle', '')),
            'values' => $values !== [] ? $values : $current['values'],
            'team_title' => trim((string) $request->input('team_title')),
            'team_subtitle' => trim((string) $request->input('team_subtitle', '')),
            'team' => $team !== [] ? $team : $current['team'],
            'gallery_title' => trim((string) $request->input('gallery_title')),
            'gallery_subtitle' => trim((string) $request->input('gallery_subtitle', '')),
            'gallery' => $gallery !== [] ? $gallery : $current['gallery'],
        ];

        Setting::setMany([
            WebsiteContent::KEY_ABOUT => json_encode($payload, JSON_UNESCAPED_UNICODE),
        ], 'website_content');

        return redirect()->route('admin.content.index', ['tab' => 'about'])
            ->with('status', 'Konten halaman Tentang Kami berhasil diperbarui!');
    }

    /**
     * Update Location page content.
     */
    public function updateLocation(Request $request): RedirectResponse
    {
        $request->validate([
            'hero_title' => 'required|string|max:160',
            'hero_highlight' => 'required|string|max:120',
            'hero_description' => 'required|string|max:600',
            'facilities_eyebrow' => 'nullable|string|max:80',
            'facilities_title' => 'required|string|max:100',
            'facilities_items' => 'required|array|min:1',
            'facilities_items.*' => 'nullable|string|max:160',
            'map_embed_url' => ['required', 'string', 'max:2000'],
            'map_link_url' => ['required', 'url', 'max:1000', 'regex:/^https?:\/\//i'],
            'delivery_title' => 'required|string|max:160',
            'delivery_subtitle' => 'nullable|string|max:500',
            'delivery_areas' => 'required|array|min:1|max:8',
            'delivery_areas.*.name' => 'required|string|max:100',
            'delivery_areas.*.coverage' => 'required|string|max:400',
            'delivery_areas.*.estimate' => 'nullable|string|max:100',
            'gallery_title' => 'required|string|max:160',
            'gallery_subtitle' => 'nullable|string|max:400',
            'gallery' => 'required|array|min:1|max:6',
            'gallery.*.image' => 'nullable|string|max:255',
            'gallery.*.image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'gallery.*.title' => 'required|string|max:100',
            'gallery.*.subtitle' => 'nullable|string|max:160',
            'cta_title' => 'required|string|max:180',
            'cta_description' => 'nullable|string|max:400',
            'cta_button_label' => 'required|string|max:120',
        ], [
            'map_embed_url.required' => 'URL atau kode embed peta Google Maps wajib diisi.',
            'map_link_url.url' => 'URL tombol Open in Maps tidak valid.',
            'map_link_url.regex' => 'URL tombol Open in Maps harus diawali https:// atau http://.',
            'gallery.*.image_file.max' => 'Ukuran foto toko maksimal 3MB.',
        ]);

        $normalizedEmbedUrl = WebsiteContent::normalizeMapEmbedUrl((string) $request->input('map_embed_url'));
        if ($normalizedEmbedUrl === null) {
            return redirect()->route('admin.content.index', ['tab' => 'location'])
                ->withErrors(['map_embed_url' => 'Link peta tidak bisa di-embed. Gunakan URL lengkap Google Maps (/maps/place/...), kode <iframe> dari menu Share → Embed a map, atau URL yang mengandung koordinat. Jangan gunakan link pendek maps.app.goo.gl.'])
                ->withInput();
        }

        $current = WebsiteContent::location();

        $facilitiesItems = array_values(array_filter(array_map(
            static fn (mixed $text): string => trim((string) $text),
            (array) $request->input('facilities_items', [])
        ), static fn (string $text): bool => $text !== ''));

        $deliveryAreas = [];
        foreach ((array) $request->input('delivery_areas', []) as $area) {
            $deliveryAreas[] = [
                'name' => trim((string) ($area['name'] ?? '')),
                'coverage' => trim((string) ($area['coverage'] ?? '')),
                'estimate' => trim((string) ($area['estimate'] ?? '')),
            ];
        }

        $gallery = [];
        foreach ((array) $request->input('gallery', []) as $idx => $photo) {
            $img = trim((string) ($photo['image'] ?? 'images/store-banner.jpg'));
            if ($request->hasFile("gallery.{$idx}.image_file")) {
                $img = 'storage/'.$request->file("gallery.{$idx}.image_file")->store('website-content/location', 'public');
            }
            $gallery[] = [
                'image' => $img !== '' ? $img : 'images/store-banner.jpg',
                'title' => trim((string) ($photo['title'] ?? '')),
                'subtitle' => trim((string) ($photo['subtitle'] ?? '')),
            ];
        }

        $payload = [
            'hero_title' => trim((string) $request->input('hero_title')),
            'hero_highlight' => trim((string) $request->input('hero_highlight')),
            'hero_description' => trim((string) $request->input('hero_description')),
            'facilities_eyebrow' => trim((string) $request->input('facilities_eyebrow', 'KENYAMANAN KUNJUNGAN')),
            'facilities_title' => trim((string) $request->input('facilities_title')),
            'facilities_items' => $facilitiesItems !== [] ? $facilitiesItems : $current['facilities_items'],
            'map_embed_url' => $normalizedEmbedUrl,
            'map_link_url' => trim((string) $request->input('map_link_url')),
            'delivery_title' => trim((string) $request->input('delivery_title')),
            'delivery_subtitle' => trim((string) $request->input('delivery_subtitle', '')),
            'delivery_areas' => $deliveryAreas !== [] ? $deliveryAreas : $current['delivery_areas'],
            'gallery_title' => trim((string) $request->input('gallery_title')),
            'gallery_subtitle' => trim((string) $request->input('gallery_subtitle', '')),
            'gallery' => $gallery !== [] ? $gallery : $current['gallery'],
            'cta_title' => trim((string) $request->input('cta_title')),
            'cta_description' => trim((string) $request->input('cta_description', '')),
            'cta_button_label' => trim((string) $request->input('cta_button_label')),
        ];

        Setting::setMany([
            WebsiteContent::KEY_LOCATION => json_encode($payload, JSON_UNESCAPED_UNICODE),
        ], 'website_content');

        return redirect()->route('admin.content.index', ['tab' => 'location'])
            ->with('status', 'Konten halaman Lokasi & Kontak berhasil diperbarui!');
    }
}
