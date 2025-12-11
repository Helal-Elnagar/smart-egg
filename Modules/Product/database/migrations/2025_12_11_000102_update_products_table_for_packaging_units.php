<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Change translatable JSON columns to non-translatable types
            $table->string('name')->change();
            $table->text('description')->nullable()->change();

            // Add foreign keys to packaging and units
            $table->foreignId('package_id')->nullable()->constrained('packaging')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('unit_id')->nullable()->constrained('units')->cascadeOnUpdate()->restrictOnDelete();

            // Add product type enum
            $table->enum('product_type', ['egg', 'meat', 'organics'])->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Revert product type and foreign keys
            $table->dropConstrainedForeignId('package_id');
            $table->dropConstrainedForeignId('unit_id');
            $table->dropColumn('product_type');

            // Revert columns back to JSON (original state)
            $table->json('name')->change();
            $table->json('description')->nullable()->change();
        });
    }
};
