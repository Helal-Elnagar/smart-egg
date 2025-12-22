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
            // Payment reference fields
            if (! Schema::hasColumn('auctions', 'payment_method_id')) {
                $table->foreignId('payment_method_id')->nullable()->constrained('payment_methods')->nullOnDelete();
            }

            if (! Schema::hasColumn('auctions', 'bank_id')) {
                $table->foreignId('bank_id')->nullable()->constrained('banks')->nullOnDelete();
            }

            if (! Schema::hasColumn('auctions', 'company_id')) {
                $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            }

            // Gateway fields
            if (! Schema::hasColumn('auctions', 'payment_driver')) {
                $table->string('payment_driver')->nullable();
            }
            if (! Schema::hasColumn('auctions', 'gateway_order_id')) {
                $table->string('gateway_order_id')->nullable();
            }
            if (! Schema::hasColumn('auctions', 'payment_token')) {
                $table->text('payment_token')->nullable();
            }
            if (! Schema::hasColumn('auctions', 'payment_redirect_url')) {
                $table->text('payment_redirect_url')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('auctions', function (Blueprint $table) {
            $table->dropForeign(['bank_id']);
            $table->dropForeign(['company_id']);
            // $table->dropForeign(['payment_method_id']);
            $table->dropColumn([
                'bank_id',
                'company_id',
                'payment_driver',
                'gateway_order_id',
                'payment_token',
                'payment_redirect_url',
            ]);
        });
    }
};
