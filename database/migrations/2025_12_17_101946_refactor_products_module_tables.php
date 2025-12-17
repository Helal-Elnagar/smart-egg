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
        // Drop legacy tables
        Schema::dropIfExists('product_price_histories');
        Schema::dropIfExists('product_prices');
        Schema::dropIfExists('product_packaging');
        Schema::dropIfExists('product_unit');
        Schema::dropIfExists('packaging');
        Schema::dropIfExists('units');

        // Update products table
        Schema::table('products', function (Blueprint $table) {
            // Drop legacy columns
            // Check if columns exist before dropping to avoid errors if already dropped
            if (Schema::hasColumn('products', 'package_id')) {
                $table->dropConstrainedForeignId('package_id');
            }
            if (Schema::hasColumn('products', 'unit_id')) {
                $table->dropConstrainedForeignId('unit_id');
            }
            
            $columnsToDrop = ['base_price', 'quantity'];
            foreach ($columnsToDrop as $col) {
                if (Schema::hasColumn('products', $col)) {
                    $table->dropColumn($col);
                }
            }

            // Add new columns if missing
            if (!Schema::hasColumn('products', 'image')) {
                $table->string('image')->nullable()->after('description');
            }
            // Ensure product_type is correct (it should be enum)
            // We assume it exists from previous migration, but if not we can add it.
            // Previous search showed it exists.
        });

        // Create variants table
        Schema::create('variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('type'); // egg, meat, organics
            $table->string('name'); // Variant Name (Size, Type, etc.)
            
            // Flexible columns for different types
            $table->decimal('weight', 10, 3)->nullable(); // Weight in Kg (Meat, Organics)
            $table->integer('units_per_package')->nullable(); // Trays/Carton (Egg) or Trays/Bags (Meat)
            $table->integer('items_per_unit')->nullable(); // Eggs per Tray (Egg)
            
            $table->decimal('price', 10, 2); // Input Price (Per Carton or Per Kg)
            $table->decimal('total_price', 10, 2); // Calculated Total Price
            
            $table->boolean('is_active')->default(true);
            $table->boolean('is_available')->default(true); // Availability status
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('variants');

        // Recreating dropped tables would be complex and depends on original schema state.
        // For this refactor, down method is best effort or destructive.
        // We will just restore columns to products for now.
        
        Schema::table('products', function (Blueprint $table) {
             $table->decimal('base_price', 10, 2)->nullable();
             $table->integer('quantity')->nullable();
             // Foreign keys and other tables are skipped for brevity as this is a major refactor
        });
    }
};
