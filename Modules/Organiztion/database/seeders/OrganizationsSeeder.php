<?php

namespace Modules\Organiztion\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Modules\Organiztion\App\Models\Organization;

class OrganizationsSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'account_type' => 'company',
                'full_name' => 'شركة المروج القابضة',
                'mobile_number' => '0562000001',
                'email' => 'holding@org.example',
                'password' => Hash::make('password'),
                'establishment_name' => 'المروج',
                'commercial_registration_number' => 'OCR-20001',
                'registration_issue_date' => now()->subYears(5)->toDateString(),
                'registration_expiry_date' => now()->addYear()->toDateString(),
                'tax_number' => 'OTAX-20001',
                'legal_agent_name' => 'أحمد القحطاني',
                'region_id' => null,
                'city_id' => null,
                'otp_verified' => true,
                'account_status' => 'approved',
                'is_active' => true,
            ],
            [
                'account_type' => 'company',
                'full_name' => 'شركة الصفوة',
                'mobile_number' => '0562000002',
                'email' => 'safwa@org.example',
                'password' => Hash::make('password'),
                'establishment_name' => 'الصفوة',
                'commercial_registration_number' => 'OCR-20002',
                'registration_issue_date' => now()->subYears(2)->toDateString(),
                'registration_expiry_date' => now()->addMonths(9)->toDateString(),
                'tax_number' => 'OTAX-20002',
                'legal_agent_name' => 'فهد الشهري',
                'region_id' => null,
                'city_id' => null,
                'otp_verified' => false,
                'account_status' => 'pending',
                'is_active' => false,
            ],
        ];

        foreach ($items as $item) {
            Organization::firstOrCreate(
                ['email' => $item['email']],
                $item
            );
        }

        $this->command?->info('Created '.count($items).' organizations.');
    }
}
