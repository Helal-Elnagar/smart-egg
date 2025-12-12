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
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->decimal('balance', 18, 2)->default(0);
            $table->unsignedBigInteger('walletable_id');
            $table->string('walletable_type');
            $table->index(['walletable_type', 'walletable_id'], 'walletable_index');
            // Uncomment to enforce single wallet per owner
            // $table->unique(['walletable_type', 'walletable_id'], 'walletable_unique');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallets');
    }
};
