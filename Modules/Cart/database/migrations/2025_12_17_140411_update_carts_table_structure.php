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
        // Update carts table to use polymorphic relationship
        Schema::table('carts', function (Blueprint $table) {
            // Drop existing foreign key and column if exists
            // Assuming user_id was foreign key to users
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
            
            // Add polymorphic columns
            $table->nullableMorphs('user'); // user_id, user_type (nullable for guests?)
            // If guests are not allowed, use morphs('user')
            
            // Re-add user_id and user_type if nullableMorphs is not desired or to be explicit
            // But let's assume we want to support both auth users and potentially guests or just generic users
            // The prompt says "polymorphic with auth user (similar to the favorites implementation)"
            // Favorites was morphs('user').
        });

        // Update cart_items table
        Schema::table('cart_items', function (Blueprint $table) {
            $table->foreignId('product_variant_id')->after('product_id')->constrained('product_variants')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropForeign(['product_variant_id']);
            $table->dropColumn('product_variant_id');
        });

        Schema::table('carts', function (Blueprint $table) {
            $table->dropMorphs('user');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
        });
    }
};
