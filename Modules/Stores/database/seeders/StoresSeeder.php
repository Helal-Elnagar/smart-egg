<?php

namespace Modules\Stores\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Modules\Stores\App\Models\Store;

class StoresSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'full_name' => 'أسواق النخبة',
                'mobile_number' => '0573000001',
                'email' => 'elite@store.example',
                'password' => Hash::make('password'),
                'account_type' => 'supermarket',
                'commercial_registration_number' => 'SCR-30001',
                'registration_issue_date' => now()->subYears(3)->toDateString(),
                'registration_expiry_date' => now()->addYear()->toDateString(),
                'tax_number' => 'STAX-30001',
                'region_id' => null,
                'city_id' => null,
                'otp_verified' => true,
                'account_status' => 'approved',
            ],
            [
                'full_name' => 'بقالة المنار',
                'mobile_number' => '0573000002',
                'email' => 'manar@store.example',
                'password' => Hash::make('password'),
                'account_type' => 'grocery',
                'commercial_registration_number' => 'SCR-30002',
                'registration_issue_date' => now()->subYear()->toDateString(),
                'registration_expiry_date' => now()->addMonths(11)->toDateString(),
                'tax_number' => 'STAX-30002',
                'region_id' => null,
                'city_id' => null,
                'otp_verified' => false,
                'account_status' => 'pending',
            ],
        ];

        foreach ($items as $item) {
            Store::firstOrCreate(
                ['email' => $item['email']],
                $item
            );
        }

        $this->command?->info('Created '.count($items).' stores.');
    }
}
