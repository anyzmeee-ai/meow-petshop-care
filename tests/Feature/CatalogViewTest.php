<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CatalogViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_renders_uniform_brand_filters_product_cards_and_footer_clearance(): void
    {
        $category = Category::create([
            'name' => 'Dry Food',
            'slug' => 'dry-food',
        ]);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Royal Canin Hairball Care 400g',
            'slug' => 'royal-canin-hairball-400g',
            'description' => 'Pakan kucing dewasa',
            'price' => 85000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $response = $this->get(route('catalog'));

        $response->assertOk();
        $response->assertSee('h-14 w-full flex items-center justify-center rounded-xl border bg-white', false);
        $response->assertSee('border-stone-200/90 hover:border-orange-300', false);
        $response->assertSee('w-full h-full object-cover pointer-events-none', false);
        $response->assertSee("['border-[#f97316]', 'ring-2', 'ring-[#f97316]', 'shadow-sm']", false);

        $response->assertSee('flex flex-col h-full group', false);
        $response->assertSee('aspect-square bg-white rounded-xl p-2 sm:p-3 flex items-center justify-center overflow-hidden', false);
        $response->assertSee('w-full h-full object-contain', false);
        $response->assertSee('line-clamp-2 min-h-[2.25rem] sm:min-h-[2.5rem]', false);
        $response->assertSee('pt-3 sm:pt-4 mt-auto border-t border-stone-100 flex items-center justify-between', false);

        $response->assertSee('md:pr-20', false);
        $response->assertSee('Purwokerto • Banyumas • Jawa Tengah • Indonesia', false);
    }

    public function test_catalog_paginates_12_products_per_page_with_range_summary_and_query_string(): void
    {
        $category = Category::create([
            'name' => 'Katalog Uji',
            'slug' => 'katalog-uji',
        ]);

        for ($i = 1; $i <= 18; $i++) {
            $num = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            Product::create([
                'category_id' => $category->id,
                'name' => "Produk Uji {$num}",
                'slug' => "produk-uji-{$num}",
                'description' => 'Deskripsi produk uji',
                'price' => 25000 + ($i * 1000),
                'stock' => 5,
                'is_active' => true,
            ]);
        }

        $pageOne = $this->get(route('catalog', ['category' => 'katalog-uji']));

        $pageOne->assertOk();
        $pageOne->assertSee('Menampilkan 1–12 dari 18 produk ready', false);
        $pageOne->assertSee('Produk Uji 01', false);
        $pageOne->assertSee('Produk Uji 12', false);
        $pageOne->assertDontSee('Produk Uji 13', false);
        $pageOne->assertSee('id="catalog-pagination"', false);
        $pageOne->assertSee('category=katalog-uji&amp;page=2', false);
        $pageOne->assertSee('Sebelumnya', false);
        $pageOne->assertSee('Berikutnya', false);
        $pageOne->assertDontSee('pagination.previous', false);
        $pageOne->assertDontSee('pagination.next', false);

        $pageTwo = $this->get(route('catalog', ['category' => 'katalog-uji', 'page' => 2]));

        $pageTwo->assertOk();
        $pageTwo->assertSee('Menampilkan 13–18 dari 18 produk ready', false);
        $pageTwo->assertSee('Produk Uji 13', false);
        $pageTwo->assertSee('Produk Uji 18', false);
        $pageTwo->assertDontSee('Produk Uji 01', false);
    }

    public function test_catalog_ux_controls_sorting_chips_price_presets_and_mobile_drawer(): void
    {
        $catFood = Category::create(['name' => 'Cat Food', 'slug' => 'cat-food-ux']);
        $catMed = Category::create(['name' => 'Obat & Vitamin', 'slug' => 'obat-vitamin-ux']);

        $rcMid = Product::create([
            'category_id' => $catFood->id,
            'name' => 'Royal Canin Indoor 2kg',
            'slug' => 'rc-indoor-2kg-ux',
            'description' => 'Nutrisi kucing rumahan',
            'price' => 240000,
            'stock' => 6,
            'is_featured' => false,
            'is_active' => true,
        ]);

        $whiskasCheap = Product::create([
            'category_id' => $catFood->id,
            'name' => 'Whiskas Pouch Tuna 85g',
            'slug' => 'whiskas-pouch-ux',
            'description' => 'Pakan basah',
            'price' => 9000,
            'stock' => 25,
            'is_featured' => true,
            'is_active' => true,
        ]);

        $advocateMid = Product::create([
            'category_id' => $catMed->id,
            'name' => 'Advocate Spot-On Kucing',
            'slug' => 'advocate-spot-ux',
            'description' => 'Obat tetes kutu cacing',
            'price' => 130000,
            'stock' => 8,
            'is_featured' => false,
            'is_active' => true,
        ]);

        // 1. Catalog UX controls rendered cleanly
        $page = $this->get(route('catalog'));
        $page->assertOk();
        $page->assertSee('placeholder="Cari nama produk, obat, atau merek..."', false);
        $page->assertSee('id="product-sort"', false);
        $page->assertSee('Terpopuler', false);
        $page->assertSee('Terbaru', false);
        $page->assertSee('Harga Terendah', false);
        $page->assertSee('Harga Tertinggi', false);
        $page->assertSee('id="price-min-input"', false);
        $page->assertSee('id="price-max-input"', false);
        $page->assertSee('&lt; Rp 50rb', false);
        $page->assertSee('Rp 50rb - 150rb', false);
        $page->assertSee('&gt; Rp 150rb', false);
        $page->assertSee('Filter &amp; Urutkan', false);
        $page->assertSee('Terapkan Filter', false);
        $page->assertSee(route('catalog.show', $whiskasCheap->slug), false);

        // 2. Price Ascending sorting order across filtered test products
        $asc = $this->get(route('catalog', [
            'category' => 'cat-food-ux,obat-vitamin-ux',
            'sort' => 'price_asc',
        ]));
        $asc->assertOk();
        $asc->assertSeeInOrder([
            'Whiskas Pouch Tuna 85g',
            'Advocate Spot-On Kucing',
            'Royal Canin Indoor 2kg',
        ]);

        // 3. Price Descending sorting order across filtered test products
        $desc = $this->get(route('catalog', [
            'category' => 'cat-food-ux,obat-vitamin-ux',
            'sort' => 'price_desc',
        ]));
        $desc->assertOk();
        $desc->assertSeeInOrder([
            'Royal Canin Indoor 2kg',
            'Advocate Spot-On Kucing',
            'Whiskas Pouch Tuna 85g',
        ]);

        // 4. Filter by brand + category + price renders Active Filter Chips & Reset Semua
        $filtered = $this->get(route('catalog', [
            'brand' => 'royal-canin',
            'category' => 'cat-food-ux',
            'min_price' => 150000,
        ]));
        $filtered->assertOk();
        $filtered->assertSee('Royal Canin Indoor 2kg', false);
        $filtered->assertDontSee('Whiskas Pouch Tuna 85g', false);
        $filtered->assertDontSee('Advocate Spot-On Kucing', false);
        $filtered->assertSee('id="active-filter-chips"', false);
        $filtered->assertSee('Merek: Royal Canin', false);
        $filtered->assertSee('Kategori: Cat Food', false);
        $filtered->assertSee('Harga: &gt; Rp 150rb', false);
        $filtered->assertSee('Reset Semua', false);
    }

    public function test_product_detail_page_and_async_cart_add_endpoint_work_correctly(): void
    {
        $category = Category::create(['name' => 'Klinik & Obat', 'slug' => 'klinik-obat']);
        $activeProduct = Product::create([
            'category_id' => $category->id,
            'name' => 'Vitamin Bulu Anabul',
            'slug' => 'vitamin-bulu-anabul',
            'description' => 'Membuat bulu sehat dan berkilau.',
            'price' => 75000,
            'stock' => 12,
            'is_active' => true,
        ]);

        $inactiveProduct = Product::create([
            'category_id' => $category->id,
            'name' => 'Produk Nonaktif',
            'slug' => 'produk-nonaktif',
            'description' => 'Tidak dijual lagi',
            'price' => 50000,
            'stock' => 5,
            'is_active' => false,
        ]);

        $detailResponse = $this->get(route('catalog.show', $activeProduct->slug));
        $detailResponse->assertOk();
        $detailResponse->assertSee('Vitamin Bulu Anabul', false);
        $detailResponse->assertSee('Membuat bulu sehat dan berkilau.', false);
        $detailResponse->assertSee('Tambah ke Keranjang', false);
        // Menu Shop tetap aktif pada halaman detail produk
        $this->assertMatchesRegularExpression(
            '/<a href="[^"]*\/catalog"\s+class="[^"]*text-\[#f97316\] font-bold[^"]*">\s*Shop\s*<\/a>/',
            $detailResponse->getContent()
        );

        $this->get(route('catalog.show', $inactiveProduct->slug))->assertNotFound();

        // AJAX POST /cart/add menyimpan ke session & merespons JSON
        $ajaxCart = $this->postJson(route('cart.add'), [
            'product_id' => $activeProduct->id,
            'quantity' => 2,
        ]);

        $ajaxCart->assertOk()->assertJson([
            'success' => true,
            'message' => 'Berhasil ditambahkan ke keranjang',
            'cart_count' => 2,
        ]);

        // Refresh halaman menampilkan badge cart SSR angka 2 di navbar
        $homeAfterAdd = $this->get(route('catalog'));
        $homeAfterAdd->assertOk();
        $homeAfterAdd->assertSee('id="header-cart-badge"', false);
        $homeAfterAdd->assertSee('>2</span>', false);
        $homeAfterAdd->assertSee('Berhasil ditambahkan ke keranjang', false);
    }

    public function test_catalog_pet_type_filter_chips_vet_badge_and_out_of_stock_handling(): void
    {
        $category = Category::create([
            'name' => 'Katalog Spesialis Uji',
            'slug' => 'katalog-spesialis-uji',
        ]);

        $catFood = Product::create([
            'category_id' => $category->id,
            'name' => 'Kibble Khusus Kucing',
            'slug' => 'kibble-khusus-kucing-test',
            'description' => 'Nutrisi harian kucing.',
            'price' => 65000,
            'stock' => 12,
            'pet_type' => 'cat',
            'is_vet_recommended' => false,
            'is_active' => true,
        ]);

        $dogFood = Product::create([
            'category_id' => $category->id,
            'name' => 'Kibble Khusus Anjing',
            'slug' => 'kibble-khusus-anjing-test',
            'description' => 'Nutrisi harian anjing.',
            'price' => 75000,
            'stock' => 8,
            'pet_type' => 'dog',
            'is_vet_recommended' => false,
            'is_active' => true,
        ]);

        $universalClinical = Product::create([
            'category_id' => $category->id,
            'name' => 'Obat Tetes Klinis Universal',
            'slug' => 'obat-tetes-klinis-universal-test',
            'description' => 'Perlindungan parasit untuk anabul.',
            'price' => 140000,
            'stock' => 5,
            'pet_type' => 'all',
            'is_vet_recommended' => true,
            'is_active' => true,
        ]);

        $outOfStockProduct = Product::create([
            'category_id' => $category->id,
            'name' => 'Mangkuk Travel Kosong',
            'slug' => 'mangkuk-travel-kosong-test',
            'description' => 'Perlengkapan makan minum universal.',
            'price' => 35000,
            'stock' => 0,
            'pet_type' => 'all',
            'is_vet_recommended' => false,
            'is_active' => true,
        ]);

        // 1. Default catalog renders Jenis Hewan segmented pills above Kategori Produk
        $defaultPage = $this->get(route('catalog', ['category' => 'katalog-spesialis-uji']));
        $defaultPage->assertOk();
        $defaultPage->assertSeeInOrder([
            'Jenis Hewan',
            'Semua',
            'Kucing',
            'Anjing',
            'Kategori Produk',
        ]);

        // Renders vet recommendation badge & clinical note on medical products
        $defaultPage->assertSee('Rekomendasi Dokter', false);
        $defaultPage->assertSee('bg-sky-50 text-sky-700 border border-sky-200 text-[10px] sm:text-[11px] font-medium', false);
        $defaultPage->assertSee('Konsultasikan dosis pemakaian dengan dokter hewan kami.', false);

        // Renders out-of-stock gray badge, dimmed image, and disabled gray button
        $defaultPage->assertSee('Stok Habis', false);
        $defaultPage->assertSee('bg-slate-200 text-slate-600', false);
        $defaultPage->assertSee('opacity-60 grayscale-[30%]', false);
        $defaultPage->assertSee('bg-slate-300 text-white flex items-center justify-center cursor-not-allowed', false);

        // All 4 items show under Semua
        $defaultPage->assertSee($catFood->name);
        $defaultPage->assertSee($dogFood->name);
        $defaultPage->assertSee($universalClinical->name);
        $defaultPage->assertSee($outOfStockProduct->name);

        // 2. Filtering Kucing shows cat + all items, hides dog-only item, and renders chip
        $catFiltered = $this->get(route('catalog', [
            'category' => 'katalog-spesialis-uji',
            'pet_type' => 'cat',
        ]));
        $catFiltered->assertOk();
        $catFiltered->assertSee($catFood->name);
        $catFiltered->assertSee($universalClinical->name);
        $catFiltered->assertSee($outOfStockProduct->name);
        $catFiltered->assertDontSee($dogFood->name);
        $catFiltered->assertSee('id="active-filter-chips"', false);
        $catFiltered->assertSee('Jenis Hewan: Kucing', false);

        // 3. Filtering Anjing shows dog + all items, hides cat-only item, and renders chip
        $dogFiltered = $this->get(route('catalog', [
            'category' => 'katalog-spesialis-uji',
            'pet_type' => 'dog',
        ]));
        $dogFiltered->assertOk();
        $dogFiltered->assertSee($dogFood->name);
        $dogFiltered->assertSee($universalClinical->name);
        $dogFiltered->assertSee($outOfStockProduct->name);
        $dogFiltered->assertDontSee($catFood->name);
        $dogFiltered->assertSee('Jenis Hewan: Anjing', false);

        // 4. Verify seeded catalog classification (mini adult = dog, sisir/cargo/bowl = all, advocate/bravecto/rc vet = vet recommended)
        $seededDogView = $this->get(route('catalog', ['pet_type' => 'dog']));
        $seededDogView->assertOk();
        $seededDogView->assertSee('Royal Canin Mini Adult Wet Food 85g Pouch', false);
        $seededDogView->assertSee('Sisir Deshedding Undercoat Brush', false);
        $seededDogView->assertSee('Pet Cargo Travel Box Standar', false);
        $seededDogView->assertSee('Tempat Makan Minum Kucing Double Bowl Anti Semut Stainless', false);
        $seededDogView->assertDontSee('Whiskas Cat Food Pouch Tuna 80g', false);

        // 5. Detail page displays clinical badge for vet products and blocks out-of-stock purchase
        $clinicalDetail = $this->get(route('catalog.show', $universalClinical->slug));
        $clinicalDetail->assertOk();
        $clinicalDetail->assertSee('Rekomendasi Dokter', false);
        $clinicalDetail->assertSee('Konsultasikan dosis pemakaian dengan dokter hewan kami.', false);

        $outDetail = $this->get(route('catalog.show', $outOfStockProduct->slug));
        $outDetail->assertOk();
        $outDetail->assertSee('Stok Habis', false);
        $outDetail->assertSee('opacity-60 grayscale-[30%]', false);
        $outDetail->assertDontSee('Rekomendasi Dokter', false);

        // Out-of-stock POST /cart/add is rejected with 422
        $this->postJson(route('cart.add'), [
            'product_id' => $outOfStockProduct->id,
            'quantity' => 1,
        ])->assertStatus(422)->assertJson([
            'success' => false,
            'message' => 'Maaf, stok produk sedang habis.',
        ]);
    }

    public function test_shop_url_query_synchronization_query_safety_image_optimization_and_store_config(): void
    {
        $category = Category::where('slug', 'pakan-utama')->firstOrFail();

        $noImageProduct = Product::create([
            'category_id' => $category->id,
            'name' => 'Royal Canin Sterilised No Image Test',
            'slug' => 'rc-sterilised-no-image-test',
            'description' => 'Produk tanpa path gambar awal.',
            'price' => 95000,
            'stock' => 7,
            'pet_type' => 'cat',
            'image' => null,
            'is_active' => true,
        ]);

        // 1. Model fallback image URL
        $this->assertStringContainsString('images/product-placeholder.svg', $noImageProduct->image_url);

        // 2. Full /shop query parameter combination syncs DB query, UI state, and active Shop nav + prevents lazy loading (no N+1)
        Model::preventLazyLoading(true);
        try {
            $shopResponse = $this->get('/shop?'.http_build_query([
                'animal' => 'kucing',
                'brand' => 'royal-canin',
                'categories' => ['pakan-utama'],
                'min_price' => 50000,
                'sort' => 'price_asc',
                'search' => 'Skin',
            ]));
        } finally {
            Model::preventLazyLoading(false);
        }

        $shopResponse->assertOk();
        $html = $shopResponse->getContent();
        $gridHtml = Str::between($html, 'id="catalog-results-region"', '</section>');

        $this->assertStringContainsString('Royal Canin Veterinary Diet Skin &amp; Coat 400g', $gridHtml);
        $this->assertStringNotContainsString('Royal Canin Mini Adult Wet Food 85g Pouch', $gridHtml);
        $this->assertStringNotContainsString('Royal Canin Mother &amp; Babycat Ultra Soft 195g', $gridHtml);
        // Active UI state reflects URL query params
        $this->assertMatchesRegularExpression('/data-pet-type="cat"[^>]*data-active="true"/s', $html);
        $this->assertMatchesRegularExpression('/value="pakan-utama"\s+checked/s', $html);
        $this->assertMatchesRegularExpression('/data-brand="royal-canin"[^>]*data-active="true"/s', $html);
        $shopResponse->assertSee('value="Skin"', false);
        $shopResponse->assertSee('value="50.000"', false);
        $shopResponse->assertSee('<option value="price_asc" selected>', false);
        $shopResponse->assertSee('Jenis Hewan: Kucing', false);
        $shopResponse->assertSee('Merek: Royal Canin', false);
        // Navbar Shop active
        $this->assertMatchesRegularExpression(
            '/<a href="[^"]*\/catalog"\s+class="[^"]*text-\[#f97316\] font-bold[^"]*">\s*Shop\s*<\/a>/',
            $html
        );

        // 3. Lazy-loading + async decoding + error fallback on product card images, NOT on navbar logo
        $this->assertMatchesRegularExpression(
            '/<img src="[^"]*images\/logo-transparent\.png"[^>]*>/',
            $html
        );
        preg_match('/<img src="[^"]*images\/logo-transparent\.png"[^>]*>/', $html, $navbarLogoMatch);
        $this->assertStringNotContainsString('loading="lazy"', $navbarLogoMatch[0] ?? '');

        $shopResponse->assertSee('loading="lazy"', false);
        $shopResponse->assertSee('decoding="async"', false);
        $shopResponse->assertSee('images/product-placeholder.svg', false);

        // 4. Centralized store config rendered cleanly in footer / WhatsApp CTA
        $shopResponse->assertSee(config('store.address'), false);
        $shopResponse->assertSee(config('store.phone_display'), false);
        $shopResponse->assertSee('https://wa.me/'.config('store.whatsapp_number'), false);

        // 5. Combined filter query string preserved across pagination (?animal=kucing&sort=price_asc&page=2)
        $pagedShop = $this->get('/shop?animal=kucing&sort=price_asc');
        $pagedShop->assertOk();
        $pagedShop->assertSee('animal=kucing&amp;sort=price_asc&amp;page=2', false);

        // 6. Malformed / weird / nested-array URL parameters NEVER trigger 500
        $malformedResponse = $this->get('/shop?search[]=bad&animal[]=bad&categories[0][evil]=x&brand[]=evil&min_price=abc&max_price=-500&sort=DROP+TABLE&page[]=invalid');
        $malformedResponse->assertOk();

        // 7. Non-matching search renders clean empty state "Produk tidak ditemukan" + "Reset Filter"
        $emptyResponse = $this->get('/shop?search=tidak-mungkin-ada-xyz-999');
        $emptyResponse->assertOk();
        $emptyResponse->assertSee('Produk tidak ditemukan', false);
        $emptyResponse->assertSee('Reset Filter', false);
    }
}
