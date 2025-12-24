<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auction_offer_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('auction_offer_id')->constrained('auction_offers')->cascadeOnDelete();
            $table->foreignId('auction_item_id')->constrained('auction_items')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products');
            $table->foreignId('variant_id')->nullable()->constrained('variants');
            $table->integer('quantity');
            $table->decimal('price', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auction_offer_items');
    }
};
