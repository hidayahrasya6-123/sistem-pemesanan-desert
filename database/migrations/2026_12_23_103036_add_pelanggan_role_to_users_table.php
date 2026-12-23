<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', [
                'admin',
                'pemilik_toko',
                'pelanggan'
            ])->default('pemilik_toko')->change();
        });
    }

    public function down(): void
    {
        if (DB::table('users')->where('role', 'pelanggan')->exists()) {
            throw new \RuntimeException(
                'Migration tidak dapat dikembalikan karena masih ada akun pelanggan.'
            );
        }

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', [
                'admin',
                'pemilik_toko'
            ])->default('pemilik_toko')->change();
        });
    }
};