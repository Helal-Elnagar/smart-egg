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
        Schema::table('product_variants', function (Blueprint $table) {
            if (!Schema::hasColumn('product_variants', 'supplier_id')) {
                $table->foreignId('supplier_id')->nullable()->after('product_id')->constrained('suppliers')->cascadeOnDelete();
            }
            
            // Add a temporary index for product_id so we can drop the unique index
            // (MySQL requires an index for the foreign key)
            // Check if index exists first to avoid duplicate error if re-running
            // But we can't easily check index existence by name in Schema builder without custom query.
            // However, we can use a try-catch or just assume it's not there if migration failed before this step.
            // Since previous run failed BEFORE adding this index (it wasn't in the code), it should be fine.
            $table->index('product_id', 'temp_product_id_index');
            
            // Drop the existing unique constraint
            $table->dropUnique(['product_id', 'variant_id']);
            
            // Add new unique constraint including supplier_id
            $table->unique(['product_id', 'variant_id', 'supplier_id']);
            
            // Drop the temporary index as the new unique index covers product_id
            $table->dropIndex('temp_product_id_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            // Restore original state
            
            // Add temp index to drop the new unique
            $table->index('product_id', 'temp_product_id_index');
            
            $table->dropUnique(['product_id', 'variant_id', 'supplier_id']);
            $table->unique(['product_id', 'variant_id']);
            
            $table->dropIndex('temp_product_id_index');
            
            $table->dropForeign(['supplier_id']);
            $table->dropColumn('supplier_id');
        });
    }
};
