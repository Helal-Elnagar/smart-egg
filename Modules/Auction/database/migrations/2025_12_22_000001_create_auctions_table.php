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
        Schema::create('auctions', function (Blueprint $table) {
            $table->id();
            $table->morphs('organization'); // organization_id, organization_type (User, Organization, etc.)
            $table->json('product_type')->nullable(); // egg, meat, etc. stored as JSON array
            $table->foreignId('payment_method_id')->nullable()->constrained('payment_methods');
            $table->foreignId('address_id')->nullable()->constrained('addresses');
            $table->integer('delivery_duration')->nullable(); // in days
            $table->text('notes')->nullable();
            $table->string('status')->default('waiting_for_offers');
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auctions');
    }
};
