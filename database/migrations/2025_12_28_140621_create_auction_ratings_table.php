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
        Schema::create('auction_ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('auction_id')->constrained()->cascadeOnDelete();
            
            // The entity providing the rating (Buyer)
            $table->morphs('rater');
            
            // The type of entity being rated (supplier, shipping_company, insurance_company, platform, customer_service, services)
            $table->string('rated_type');
            
            // The ID of the specific entity being rated (e.g., supplier_id, company_id)
            // Nullable because 'platform', 'customer_service', 'services' don't have a specific ID
            $table->unsignedBigInteger('rated_target_id')->nullable();
            
            $table->unsignedTinyInteger('rating'); // 1-5
            $table->text('comment')->nullable();
            
            $table->timestamps();
            
            // Ensure one rating per type per auction by the same rater
            $table->unique(['auction_id', 'rater_type', 'rater_id', 'rated_type', 'rated_target_id'], 'unique_auction_rating');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auction_ratings');
    }
};
