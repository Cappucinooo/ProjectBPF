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
            $table->string('order_type', 20)->default('retail')->after('payment_status');
            $table->date('bulk_requested_date')->nullable()->after('order_type');
            $table->text('bulk_notes')->nullable()->after('bulk_requested_date');
            $table->unsignedBigInteger('delivery_fee')->default(0)->after('bulk_notes');
            $table->string('delivery_zone', 20)->nullable()->after('delivery_fee');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn([
                'order_type',
                'bulk_requested_date',
                'bulk_notes',
                'delivery_fee',
                'delivery_zone',
            ]);
        });
    }
};
