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
        Schema::table('user', function (Blueprint $table) {
            $table->string('address_recipient')->nullable();
            $table->string('address_phone', 30)->nullable();
            $table->string('address_province', 100)->nullable();
            $table->string('address_city', 100)->nullable();
            $table->string('address_district', 100)->nullable();
            $table->string('address_postal_code', 10)->nullable();
            $table->text('address_street')->nullable();
            $table->string('address_details')->nullable();
            $table->string('address_label', 20)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user', function (Blueprint $table) {
            $table->dropColumn([
                'address_recipient',
                'address_phone',
                'address_province',
                'address_city',
                'address_district',
                'address_postal_code',
                'address_street',
                'address_details',
                'address_label',
            ]);
        });
    }
};
