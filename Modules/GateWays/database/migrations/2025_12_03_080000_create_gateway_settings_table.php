<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gateway_settings', function (Blueprint $table) {
            $table->id();
            $table->string('driver')->index();
            $table->string('base_url')->nullable();
            $table->text('api_key')->nullable();
            $table->unsignedBigInteger('integration_id')->nullable();
            $table->string('iframe_id')->nullable();
            $table->text('hmac_secret')->nullable();
            $table->boolean('test_mode')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gateway_settings');
    }
};
