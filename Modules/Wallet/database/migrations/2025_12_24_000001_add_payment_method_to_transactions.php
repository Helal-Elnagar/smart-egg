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
            $table->foreignId('payment_method_id')
                ->nullable()
                ->after('user_id')
                ->constrained('payment_methods')
                ->nullOnDelete();
            $table->index('payment_method_id', 'transactions_payment_method_id_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex('transactions_payment_method_id_index');
            $table->dropConstrainedForeignId('payment_method_id');
        });
    }
};

