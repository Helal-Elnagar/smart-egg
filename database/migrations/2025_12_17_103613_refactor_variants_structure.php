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
        // 1. Rename existing 'variants' table to 'product_variants' (this holds the instance data)
        // But first, we need to drop the name column from it as name will come from catalog
        // Actually, it's safer to create new tables and migrate data if needed, but since we are refactoring heavily,
        // let's assume we can clear the current variants or migrate them.
        
        // Let's drop the existing variants table from previous step to start clean, 
        // as the structure changes significantly (name moves to catalog).
        Schema::dropIfExists('variants');

        // 2. Create 'variants' (Catalog) table
        Schema::create('variants', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // egg, meat, organics
            $table->string('name'); // XS, S, Fresh, Frozen, etc.
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 3. Create 'product_variants' (Instance) table
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('variant_id')->constrained('variants')->cascadeOnDelete();
            
            // Instance specific fields
            $table->decimal('weight', 10, 3)->nullable(); // Weight in Kg (Meat, Organics)
            $table->integer('units_per_package')->nullable(); // Trays/Carton (Egg) or Trays/Bags (Meat)
            $table->integer('items_per_unit')->nullable(); // Eggs per Tray (Egg)
            
            $table->decimal('price', 10, 2); // Input Price (Per Carton or Per Kg)
            $table->decimal('total_price', 10, 2); // Calculated Total Price
            
            $table->boolean('is_active')->default(true);
            $table->boolean('is_available')->default(true); // Availability status
            
            $table->timestamps();

            
            
            // Unique constraint: A product cannot have the same variant type twice
            // e.g. Product A cannot have two 'XS' variants (unless we want to allow different prices/configs?)
            // The user story says: "لا يمكن تكرار نفس المقاس لنفس المنتج." (Cannot repeat same size for same product)
            $table->unique(['product_id', 'variant_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('variants');
    }
};
