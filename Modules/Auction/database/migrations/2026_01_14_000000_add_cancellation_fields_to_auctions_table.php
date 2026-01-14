<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('auctions', function (Blueprint $table) {
            if (! Schema::hasColumn('auctions', 'cancellation_status')) {
                $table->string('cancellation_status')->nullable()->after('status');
            }

            if (! Schema::hasColumn('auctions', 'cancellation_previous_status')) {
                $table->string('cancellation_previous_status')->nullable()->after('cancellation_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('auctions', function (Blueprint $table) {
            if (Schema::hasColumn('auctions', 'cancellation_previous_status')) {
                $table->dropColumn('cancellation_previous_status');
            }

            if (Schema::hasColumn('auctions', 'cancellation_status')) {
                $table->dropColumn('cancellation_status');
            }
        });
    }
};

