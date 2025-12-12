<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('transactionable_id')->nullable()->after('user_id');
            $table->string('transactionable_type')->nullable()->after('transactionable_id');
            $table->index(['transactionable_type', 'transactionable_id'], 'transactionable_index');
        });

        DB::table('transactions')
            ->whereNull('transactionable_type')
            ->update([
                'transactionable_type' => App\Models\User::class,
                'transactionable_id' => DB::raw('user_id'),
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex('transactionable_index');
            $table->dropColumn(['transactionable_type', 'transactionable_id']);
        });
    }
};
