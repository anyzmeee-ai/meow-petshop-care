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
            if (! Schema::hasColumn('bookings', 'check_out_date')) {
                $table->date('check_out_date')->nullable()->after('booking_date');
            }

            if (! Schema::hasColumn('bookings', 'duration_nights')) {
                $table->unsignedSmallInteger('duration_nights')->nullable()->after('duration_days');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $columns = [];
            foreach (['check_out_date', 'duration_nights'] as $col) {
                if (Schema::hasColumn('bookings', $col)) {
                    $columns[] = $col;
                }
            }

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
