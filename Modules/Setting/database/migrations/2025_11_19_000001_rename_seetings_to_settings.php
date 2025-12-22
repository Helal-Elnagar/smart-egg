<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('seetings') && ! Schema::hasTable('settings')) {
            Schema::rename('seetings', 'settings');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('settings') && ! Schema::hasTable('seetings')) {
            Schema::rename('settings', 'seetings');
        }
    }
};
