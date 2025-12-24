<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('supplier_files', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('supplier_id');
            $table->unsignedBigInteger('media_id');
            $table->timestamps();

            $table->index(['supplier_id', 'media_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_files');
    }
};

