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
        Schema::table('bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('bookings', 'payment_method')) {
                $table->string('payment_method', 50)->default('pay_on_site')->after('total_price');
            }

            if (! Schema::hasColumn('bookings', 'unique_code')) {
                $table->integer('unique_code')->default(0)->after('payment_method');
            }

            if (! Schema::hasColumn('bookings', 'final_amount')) {
                $table->unsignedBigInteger('final_amount')->default(0)->after('unique_code');
            }

            if (! Schema::hasColumn('bookings', 'payment_proof')) {
                $table->string('payment_proof')->nullable()->after('final_amount');
            }

            if (! Schema::hasColumn('bookings', 'payment_status')) {
                $table->string('payment_status', 30)->default('unpaid')->after('payment_proof');
            }

            if (! Schema::hasColumn('bookings', 'payment_notes')) {
                $table->text('payment_notes')->nullable()->after('payment_status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $columnsToDrop = [];
            foreach (['payment_method', 'unique_code', 'final_amount', 'payment_proof', 'payment_status', 'payment_notes'] as $col) {
                if (Schema::hasColumn('bookings', $col)) {
                    $columnsToDrop[] = $col;
                }
            }

            if (! empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
