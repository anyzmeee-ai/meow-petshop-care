<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Hak superadmin sekarang hanya berasal dari kolom role.
     *
     * Akun superadmin lama dibuat seeder dengan role 'admin' dan dikenali
     * dari username/email-nya; naikkan role-nya agar tetap superadmin.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('superadmin', 'admin', 'staff', 'pelanggan') NOT NULL DEFAULT 'pelanggan'");
        }

        DB::table('users')
            ->where('username', 'superadmin')
            ->orWhere('email', 'superadmin@meowpetshop.com')
            ->update(['role' => 'superadmin']);
    }

    public function down(): void
    {
        DB::table('users')
            ->where('role', 'superadmin')
            ->where(function ($query): void {
                $query->where('username', 'superadmin')
                    ->orWhere('email', 'superadmin@meowpetshop.com');
            })
            ->update(['role' => 'admin']);

        if (DB::getDriverName() === 'mysql' && DB::table('users')->where('role', 'superadmin')->doesntExist()) {
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'staff', 'pelanggan') NOT NULL DEFAULT 'pelanggan'");
        }
    }
};
