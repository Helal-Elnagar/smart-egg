<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Modules\Wallet\Models\Wallet;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            User::query()
                ->select('id', 'balance')
                ->orderBy('id')
                ->chunk(500, function ($users) {
                    foreach ($users as $user) {
                        $exists = Wallet::query()
                            ->where('walletable_type', User::class)
                            ->where('walletable_id', $user->id)
                            ->exists();

                        if (! $exists) {
                            Wallet::query()->create([
                                'walletable_type' => User::class,
                                'walletable_id' => $user->id,
                                'balance' => $user->balance ?? 0,
                            ]);
                        }
                    }
                });
        });
    }

    public function down(): void
    {
        // No-op: keep wallets intact
    }
};
