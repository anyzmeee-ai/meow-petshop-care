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
        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'unique_code')) {
                $table->integer('unique_code')->default(0)->after('total_amount');
            }

            if (! Schema::hasColumn('orders', 'final_amount')) {
                $table->unsignedBigInteger('final_amount')->default(0)->after('unique_code');
            }

            if (! Schema::hasColumn('orders', 'payment_proof')) {
                $table->string('payment_proof')->nullable()->after('payment_method');
            }

            if (! Schema::hasColumn('orders', 'payment_status')) {
                $table->string('payment_status', 30)->default('unpaid')->after('payment_proof');
            }

            if (! Schema::hasColumn('orders', 'payment_notes')) {
                $table->text('payment_notes')->nullable()->after('payment_status');
            }

            $table->string('payment_method', 50)->default('bank_transfer')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $columnsToDrop = [];
            foreach (['unique_code', 'final_amount', 'payment_proof', 'payment_status', 'payment_notes'] as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $columnsToDrop[] = $col;
                }
            }

            if (! empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
