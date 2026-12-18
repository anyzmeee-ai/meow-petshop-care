<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            if (! Schema::hasColumn('products', 'pet_type')) {
                $table->string('pet_type', 20)->default('all')->after('stock');
            }

            if (! Schema::hasColumn('products', 'is_vet_recommended')) {
                $table->boolean('is_vet_recommended')->default(false)->after('is_featured');
            }
        });

        $catSlugs = [
            'royal-canin-mother-babycat-195g',
            'nature-bridge-beauty-all-shiny-cat-1-5kg',
            'advocate-cat-spot-on-40mg',
            'pro-plan-cat-adult-salmon-optirenal-1-3kg',
            'royal-canin-vet-skin-coat-400g',
            'pasir-kucing-gumpal-lavender-10l',
            'me-o-creamy-treats-bonito-4x15g',
            'eco-clean-tofu-litter-green-tea-7l',
            'bravecto-spot-on-kucing-250mg',
            'cat-tree-tower-3-tingkat',
            'whiskas-pouch-tuna-80g',
            'bolt-cat-food-tuna-1kg',
            'royal-canin-renal-loaf',
        ];

        $dogSlugs = [
            'royal-canin-mini-adult-wet-85g',
        ];

        $universalSlugs = [
            'virbac-nutri-plus-gel-120g',
            'shampo-kutu-jamur-medicated-250ml',
            'sisir-deshedding-undercoat-brush',
            'pet-cargo-travel-box-standar',
            'tempat-makan-double-bowl-anti-semut',
        ];

        $vetRecommendedSlugs = [
            'advocate-cat-spot-on-40mg',
            'bravecto-spot-on-kucing-250mg',
            'royal-canin-vet-skin-coat-400g',
            'shampo-kutu-jamur-medicated-250ml',
            'virbac-nutri-plus-gel-120g',
            'royal-canin-renal-loaf',
        ];

        DB::table('products')->whereIn('slug', $catSlugs)->update(['pet_type' => 'cat']);
        DB::table('products')->whereIn('slug', $dogSlugs)->update(['pet_type' => 'dog']);
        DB::table('products')->whereIn('slug', $universalSlugs)->update(['pet_type' => 'all']);
        DB::table('products')->whereIn('slug', $vetRecommendedSlugs)->update(['is_vet_recommended' => true]);

        $handledSlugs = array_merge($catSlugs, $dogSlugs, $universalSlugs);
        DB::table('products')
            ->whereNotIn('slug', $handledSlugs)
            ->orderBy('id')
            ->chunkById(50, function ($rows): void {
                foreach ($rows as $row) {
                    $haystack = strtolower(($row->name ?? '').' '.($row->description ?? ''));
                    $isCat = str_contains($haystack, 'kucing') || str_contains($haystack, 'cat');
                    $isDog = str_contains($haystack, 'anjing') || str_contains($haystack, 'dog');
                    $isUniversalAccessory = str_contains($haystack, 'sisir')
                        || str_contains($haystack, 'cargo')
                        || str_contains($haystack, 'bowl')
                        || str_contains($haystack, 'mangkuk');

                    $petType = 'all';
                    if (! $isUniversalAccessory) {
                        if ($isCat && ! $isDog) {
                            $petType = 'cat';
                        } elseif ($isDog && ! $isCat) {
                            $petType = 'dog';
                        }
                    }

                    $isVet = str_contains($haystack, 'veterinary')
                        || str_contains($haystack, 'medicated')
                        || str_contains($haystack, 'spot-on')
                        || str_contains($haystack, 'renal')
                        || str_contains($haystack, 'obat kutu');

                    DB::table('products')->where('id', $row->id)->update([
                        'pet_type' => $petType,
                        'is_vet_recommended' => $isVet,
                    ]);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $columns = [];
            foreach (['pet_type', 'is_vet_recommended'] as $col) {
                if (Schema::hasColumn('products', $col)) {
                    $columns[] = $col;
                }
            }

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
