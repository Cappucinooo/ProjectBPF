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
            $table->unsignedInteger('consignment_sold_quantity')->default(0)->after('quantity');
            $table->unsignedInteger('consignment_remaining_quantity')->nullable()->after('consignment_sold_quantity');
            $table->unsignedBigInteger('consignment_sales_amount')->default(0)->after('consignment_remaining_quantity');
            $table->timestamp('consignment_settled_at')->nullable()->after('consignment_sales_amount');
            $table->timestamp('consignment_reported_at')->nullable()->after('consignment_settled_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn([
                'consignment_sold_quantity',
                'consignment_remaining_quantity',
                'consignment_sales_amount',
                'consignment_settled_at',
                'consignment_reported_at',
            ]);
        });
    }
};
