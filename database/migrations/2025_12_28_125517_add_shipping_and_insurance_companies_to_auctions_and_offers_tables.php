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
        Schema::table('auctions', function (Blueprint $table) {
            $table->foreignId('shipping_company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->foreignId('insurance_company_id')->nullable()->constrained('companies')->nullOnDelete();
        });

        Schema::table('auction_offers', function (Blueprint $table) {
            $table->foreignId('shipping_company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->foreignId('insurance_company_id')->nullable()->constrained('companies')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('auctions', function (Blueprint $table) {
            $table->dropForeign(['shipping_company_id']);
            $table->dropForeign(['insurance_company_id']);
            $table->dropColumn(['shipping_company_id', 'insurance_company_id']);
        });

        Schema::table('auction_offers', function (Blueprint $table) {
            $table->dropForeign(['shipping_company_id']);
            $table->dropForeign(['insurance_company_id']);
            $table->dropColumn(['shipping_company_id', 'insurance_company_id']);
        });
    }
};
