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
        Schema::table('user', function (Blueprint $table) {
            $table->string('role')->default('Pelanggan')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('user')->where('role', 'Kurir')->exists()) {
            throw new RuntimeException('Hapus atau ubah akun kurir sebelum membatalkan migrasi role.');
        }

        Schema::table('user', function (Blueprint $table) {
            $table->enum('role', ['Administrator', 'Pelanggan'])->default('Pelanggan')->change();
        });
    }
};
