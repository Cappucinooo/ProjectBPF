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
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('payment_method', 20)->default('cod');
            $table->string('payment_status', 30)->default('due_on_delivery');
            $table->string('payment_proof_path')->nullable();
            $table->timestamp('payment_verified_at')->nullable();
            $table->string('shipping_recipient')->nullable();
            $table->string('shipping_phone', 30)->nullable();
            $table->string('shipping_province', 100)->nullable();
            $table->string('shipping_city', 100)->nullable();
            $table->string('shipping_district', 100)->nullable();
            $table->string('shipping_postal_code', 10)->nullable();
            $table->text('shipping_street')->nullable();
            $table->string('shipping_address_details')->nullable();
            $table->string('shipping_label', 20)->nullable();
            $table->string('shipping_courier')->nullable();
            $table->string('tracking_number')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('received_at')->nullable();
            $table->timestamp('funds_released_at')->nullable();
            $table->index(['payment_method', 'payment_status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex(['payment_method', 'payment_status']);
            $table->dropColumn([
                'payment_method',
                'payment_status',
                'payment_proof_path',
                'payment_verified_at',
                'shipping_recipient',
                'shipping_phone',
                'shipping_province',
                'shipping_city',
                'shipping_district',
                'shipping_postal_code',
                'shipping_street',
                'shipping_address_details',
                'shipping_label',
                'shipping_courier',
                'tracking_number',
                'shipped_at',
                'delivered_at',
                'received_at',
                'funds_released_at',
            ]);
        });
    }
};
