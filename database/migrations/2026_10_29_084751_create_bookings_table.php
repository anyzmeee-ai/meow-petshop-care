<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 30)->unique();
            $table->foreignId('service_package_id')->constrained('service_packages')->restrictOnDelete();
            $table->string('customer_name', 100);
            $table->string('customer_phone', 20);
            $table->string('pet_name', 50);
            $table->enum('pet_type', ['kucing', 'anjing', 'lainnya'])->default('kucing');
            $table->decimal('pet_weight', 4, 2);
            $table->text('special_notes')->nullable();
            $table->date('booking_date');
            $table->enum('session_time', ['pagi', 'siang', 'sore']);
            $table->unsignedTinyInteger('duration_days')->default(1);
            $table->enum('service_method', ['walk_in', 'pickup_delivery'])->default('walk_in');
            $table->text('pickup_address')->nullable();
            $table->unsignedInteger('delivery_fee')->default(0);
            $table->unsignedInteger('total_price');
            $table->enum('status', ['pending', 'confirmed', 'picked_up', 'in_progress', 'delivering', 'completed', 'cancelled'])->default('pending');
            $table->timestamps();

            $table->index(['booking_date', 'status', 'service_method']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
