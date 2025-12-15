<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gateway_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('gateway_settings', 'is_default')) {
                $table->boolean('is_default')->default(false)->after('test_mode');
            }
        });
    }

    public function down(): void
    {
        Schema::table('gateway_settings', function (Blueprint $table) {
            if (Schema::hasColumn('gateway_settings', 'is_default')) {
                $table->dropColumn('is_default');
            }
        });
    }
};
