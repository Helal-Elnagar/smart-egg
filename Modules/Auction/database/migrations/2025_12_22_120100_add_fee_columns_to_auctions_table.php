<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('auctions', function (Blueprint $table) {
            $table->decimal('fees_shipping', 10, 2)->default(0)->after('notes');
            $table->decimal('fees_purchase', 10, 2)->default(0)->after('fees_shipping');
            $table->decimal('fees_financial_operations', 10, 2)->default(0)->after('fees_purchase');
            $table->decimal('fees_platform_commission', 10, 2)->default(0)->after('fees_financial_operations');
            $table->decimal('fees_minimum_adjustment', 10, 2)->default(0)->after('fees_platform_commission');
            $table->decimal('total_amount', 10, 2)->default(0)->after('fees_minimum_adjustment');
        });
    }

    public function down(): void
    {
        Schema::table('auctions', function (Blueprint $table) {
            $table->dropColumn([
                'fees_shipping',
                'fees_purchase',
                'fees_financial_operations',
                'fees_platform_commission',
                'fees_minimum_adjustment',
                'total_amount',
            ]);
        });
    }
};
