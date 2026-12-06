<?php

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $newCategories = [
            'pakan-utama' => [
                'name' => 'Pakan Utama',
                'slug' => 'pakan-utama',
                'image' => 'images/rc-babycat.jpg',
                'description' => 'Pakan kering (dry food) & basah (wet food) bernutrisi tinggi untuk anabul kucing dan anjing.',
            ],
            'snack-nutrisi' => [
                'name' => 'Snack & Nutrisi',
                'slug' => 'snack-nutrisi',
                'image' => 'images/me-o-creamy.jpg',
                'description' => 'Treats, biskuit renyah, susu bebas laktosa, multivitamin energi, dan suplemen daya tahan tubuh.',
            ],
            'pasir-sanitasi' => [
                'name' => 'Pasir & Sanitasi',
                'slug' => 'pasir-sanitasi',
                'image' => 'images/tofu-cat-litter.jpg',
                'description' => 'Pasir gumpal wangi, pasir soya tofu organik ramah lingkungan, litter box, dan pembersih higienis.',
            ],
            'obat-perawatan' => [
                'name' => 'Obat & Perawatan',
                'slug' => 'obat-perawatan',
                'image' => 'images/advocate-cat.jpg',
                'description' => 'Obat kutu tetes tengkuk, obat cacing, tetes mata, salep jamur, dan shampo medis medicated.',
            ],
            'perlengkapan-kandang' => [
                'name' => 'Perlengkapan & Kandang',
                'slug' => 'perlengkapan-kandang',
                'image' => 'images/cat-tree-tower.jpg',
                'description' => 'Pet cargo travel standar perjalanan, tas travel anabul, cat tree tower, kasur empuk, tempat makan, dan kalung.',
            ],
        ];

        $categoryModels = [];
        foreach ($newCategories as $slug => $data) {
            $categoryModels[$slug] = Category::updateOrCreate(
                ['slug' => $slug],
                $data
            );
        }

        // Product mapping to new category slugs
        $productMapping = [
            'royal-canin-mother-babycat-195g' => 'pakan-utama',
            'nature-bridge-beauty-all-shiny-cat-1-5kg' => 'pakan-utama',
            'royal-canin-mini-adult-wet-85g' => 'pakan-utama',
            'pro-plan-cat-adult-salmon-optirenal-1-3kg' => 'pakan-utama',
            'royal-canin-vet-skin-coat-400g' => 'pakan-utama',
            'whiskas-pouch-tuna-80g' => 'pakan-utama',
            'bolt-cat-food-tuna-1kg' => 'pakan-utama',

            'me-o-creamy-treats-bonito-4x15g' => 'snack-nutrisi',
            'virbac-nutri-plus-gel-120g' => 'snack-nutrisi',

            'pasir-kucing-gumpal-lavender-10l' => 'pasir-sanitasi',
            'eco-clean-tofu-litter-green-tea-7l' => 'pasir-sanitasi',

            'advocate-cat-spot-on-40mg' => 'obat-perawatan',
            'bravecto-spot-on-kucing-250mg' => 'obat-perawatan',
            'shampo-kutu-jamur-medicated-250ml' => 'obat-perawatan',

            'cat-tree-tower-3-tingkat' => 'perlengkapan-kandang',
            'sisir-deshedding-undercoat-brush' => 'perlengkapan-kandang',
            'pet-cargo-travel-box-standar' => 'perlengkapan-kandang',
            'tempat-makan-double-bowl-anti-semut' => 'perlengkapan-kandang',
        ];

        foreach ($productMapping as $productSlug => $categorySlug) {
            if (isset($categoryModels[$categorySlug])) {
                Product::where('slug', $productSlug)->update([
                    'category_id' => $categoryModels[$categorySlug]->id,
                ]);
            }
        }

        // Reassign any leftover products to Pakan Utama
        $pakanUtamaId = $categoryModels['pakan-utama']->id;
        $validCategoryIds = array_map(fn ($c) => $c->id, $categoryModels);
        Product::whereNotIn('category_id', $validCategoryIds)->update([
            'category_id' => $pakanUtamaId,
        ]);

        // Remove old unused categories
        Category::whereNotIn('id', $validCategoryIds)->delete();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reversible if needed
    }
};
