<?php

use App\Models\Setting;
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
        Schema::create('hotel_rooms', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('label', 60);
            $table->string('tier', 20)->default('standard');
            $table->string('status', 20)->default('active');
            $table->string('notes', 255)->nullable();
            $table->timestamps();
        });

        Schema::table('bookings', function (Blueprint $table): void {
            $table->foreignId('hotel_room_id')
                ->nullable()
                ->after('service_package_id')
                ->constrained('hotel_rooms')
                ->nullOnDelete();
        });

        $rawList = Schema::hasTable('settings')
            ? (string) (DB::table('settings')->where('key', 'hotel_rooms_list')->value('value') ?? '')
            : '';

        $initialRooms = trim($rawList) !== ''
            ? Setting::parseHotelRooms($rawList)
            : config('store.hotel_rooms', []);

        if ($initialRooms === []) {
            $initialRooms = [
                ['code' => 'V-01', 'tier' => 'vip', 'label' => 'VIP-01'],
                ['code' => 'V-02', 'tier' => 'vip', 'label' => 'VIP-02'],
                ['code' => 'V-03', 'tier' => 'vip', 'label' => 'VIP-03'],
                ['code' => 'V-04', 'tier' => 'vip', 'label' => 'VIP-04'],
                ['code' => 'V-05', 'tier' => 'vip', 'label' => 'VIP-05'],
                ['code' => 'STD-01', 'tier' => 'standard', 'label' => 'Standard-01'],
                ['code' => 'STD-02', 'tier' => 'standard', 'label' => 'Standard-02'],
                ['code' => 'STD-03', 'tier' => 'standard', 'label' => 'Standard-03'],
                ['code' => 'STD-04', 'tier' => 'standard', 'label' => 'Standard-04'],
                ['code' => 'STD-05', 'tier' => 'standard', 'label' => 'Standard-05'],
            ];
        }

        $now = now();
        foreach ($initialRooms as $room) {
            $code = strtoupper(trim((string) ($room['code'] ?? '')));
            if ($code === '') {
                continue;
            }

            DB::table('hotel_rooms')->updateOrInsert(
                ['code' => $code],
                [
                    'label' => (string) ($room['label'] ?? $code),
                    'tier' => ($room['tier'] ?? 'standard') === 'vip' ? 'vip' : 'standard',
                    'status' => 'active',
                    'notes' => null,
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
        Schema::table('bookings', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('hotel_room_id');
        });

        Schema::dropIfExists('hotel_rooms');
    }
};
