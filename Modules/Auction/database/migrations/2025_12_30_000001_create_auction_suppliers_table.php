<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auction_suppliers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('auction_id');
            $table->unsignedBigInteger('supplier_id');
            $table->string('supplier_type');
            $table->string('status')->default('waiting_for_offers');
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();

            $table->foreign('auction_id')->references('id')->on('auctions')->onDelete('cascade');
            $table->index(['auction_id', 'supplier_id', 'supplier_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auction_suppliers');
    }
};
