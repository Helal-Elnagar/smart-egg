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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_driver')->nullable()->after('payment_method_id');
            $table->string('gateway_order_id')->nullable()->after('payment_driver');
            $table->text('payment_token')->nullable()->after('gateway_order_id');
            $table->text('payment_redirect_url')->nullable()->after('payment_token');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['payment_driver', 'gateway_order_id', 'payment_token', 'payment_redirect_url']);
        });
    }
};
