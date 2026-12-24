<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * @var list<array{name: string, slug: string, price: int, duration_label: string, description: string}>
     */
    private array $vetServices = [
        [
            'slug' => 'vet-konsultasi',
            'name' => 'Konsultasi & Pemeriksaan Umum',
            'price' => 50000,
            'duration_label' => 'Per Sesi / Kunjungan',
            'description' => 'Pemeriksaan fisik lengkap oleh dokter hewan, pengecekan suhu, auskultasi, dan konsultasi gejala kesehatan anabul.',
        ],
        [
            'slug' => 'vet-vaksinasi',
            'name' => 'Vaksinasi Lengkap',
            'price' => 125000,
            'duration_label' => 'Per Dosis / Sesi',
            'description' => 'Program vaksinasi berkala kucing (F3/F4) atau anjing lengkap dengan pemeriksaan kesehatan pra-vaksin & buku vaksin.',
        ],
        [
            'slug' => 'vet-sterilisasi',
            'name' => 'Sterilisasi / Tindakan Medis',
            'price' => 350000,
            'duration_label' => 'Mulai dari / Tindakan',
            'description' => 'Layanan sterilisasi jantan/betina, penanganan luka, jahit luka, dan tindakan bedah minor oleh tim dokter hewan.',
        ],
        [
            'slug' => 'vet-lab',
            'name' => 'Cek Darah & Lab',
            'price' => 150000,
            'duration_label' => 'Per Pemeriksaan',
            'description' => 'Pemeriksaan hematologi darah, tes kit virus cepat (Panleukopenia/Parvo/FIV), serta cek mikroskopik jamur & parasit.',
        ],
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE service_packages MODIFY service_type ENUM('grooming', 'boarding', 'vet') NOT NULL DEFAULT 'grooming'");
        } else {
            Schema::table('service_packages', function (Blueprint $table): void {
                $table->string('service_type', 20)->default('grooming')->change();
            });
        }

        $now = now();
        foreach ($this->vetServices as $svc) {
            DB::table('service_packages')->updateOrInsert(
                ['slug' => $svc['slug']],
                [
                    'name' => $svc['name'],
                    'service_type' => 'vet',
                    'price' => $svc['price'],
                    'duration_label' => $svc['duration_label'],
                    'description' => $svc['description'],
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $slugs = array_column($this->vetServices, 'slug');
        $vetIds = DB::table('service_packages')->whereIn('slug', $slugs)->pluck('id');

        if ($vetIds->isNotEmpty()) {
            $usedIds = DB::table('bookings')->whereIn('service_package_id', $vetIds)->pluck('service_package_id');
            $deletableIds = $vetIds->diff($usedIds);
            if ($deletableIds->isNotEmpty()) {
                DB::table('service_packages')->whereIn('id', $deletableIds)->delete();
            }
        }

        if (DB::getDriverName() === 'mysql' && DB::table('service_packages')->where('service_type', 'vet')->doesntExist()) {
            DB::statement("ALTER TABLE service_packages MODIFY service_type ENUM('grooming', 'boarding') NOT NULL DEFAULT 'grooming'");
        }
    }
};
