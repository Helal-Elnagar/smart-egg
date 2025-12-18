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
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('receiver_name');
            $table->string('phone');
            $table->decimal('lat', 10, 8)->nullable();
            $table->decimal('lang', 11, 8)->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_default')->default(false);
            $table->unsignedBigInteger('addressable_id');
            $table->string('addressable_type');
            $table->timestamps();

            $table->index(['addressable_type', 'addressable_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
