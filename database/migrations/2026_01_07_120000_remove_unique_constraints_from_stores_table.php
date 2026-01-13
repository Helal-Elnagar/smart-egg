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
        Schema::table('stores', function (Blueprint $table) {
            // Drop unique indexes to allow soft deletes to work with same email/mobile
            $table->dropUnique('stores_mobile_number_unique');
            $table->dropUnique('stores_email_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->unique('mobile_number');
            $table->unique('email');
        });
    }
};
