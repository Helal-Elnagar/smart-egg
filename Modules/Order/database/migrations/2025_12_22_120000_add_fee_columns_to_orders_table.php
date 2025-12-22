<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('shipping_price', 10, 2)->default(0)->after('discount');
            $table->decimal('purchase_fee', 10, 2)->default(0)->after('shipping_price');
            $table->decimal('financial_operations_fee', 10, 2)->default(0)->after('purchase_fee');
            $table->decimal('platform_commission', 10, 2)->default(0)->after('financial_operations_fee');
            $table->decimal('minimum_order_adjustment', 10, 2)->default(0)->after('platform_commission');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'shipping_price',
                'purchase_fee',
                'financial_operations_fee',
                'platform_commission',
                'minimum_order_adjustment',
            ]);
        });
    }
};
