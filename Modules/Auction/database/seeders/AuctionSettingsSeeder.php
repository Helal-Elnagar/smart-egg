<?php

namespace Modules\Auction\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Setting\Models\Setting;

class AuctionSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            'auction_offer_timeout_hours' => 24,
            'auction_acceptance_timeout_hours' => 48,
        ];

        foreach ($settings as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
