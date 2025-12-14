<?php

namespace Modules\Supplier\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Modules\Supplier\App\Models\Supplier;

class SuppliersSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'المروّج',
                'email' => 'promo@supplier.example',
                'phone' => '0551000001',
                'password' => Hash::make('password'),
                'account_type' => 'supplier',
                'product_types' => ['eggs', 'organic'],
                'commercial_registration_number' => 'CR-10001',
                'commercial_issue_date' => now()->subYears(2)->startOfMonth()->toDateString(),
                'commercial_expiry_date' => now()->addYear()->endOfMonth()->toDateString(),
                'tax_number' => 'TAX-10001',
                'municipality_license_number' => 'ML-10001',
                'municipality_issue_date' => now()->subYears(1)->startOfMonth()->toDateString(),
                'municipality_expiry_date' => now()->addYear()->endOfMonth()->toDateString(),
                'region_id' => null,
                'city_id' => null,
                'map_location' => null,
                'bank_name' => 'Al Rajhi',
                'beneficiary_name' => 'شركة المروّج',
                'account_number' => '1234567890',
                'iban' => 'SA12345678901234567890',
                'review_status' => 'approved',
                'is_active' => true,
            ],
            [
                'name' => 'أمل الخير',
                'email' => 'amal@supplier.example',
                'phone' => '0551000002',
                'password' => Hash::make('password'),
                'account_type' => 'farm',
                'product_types' => ['eggs'],
                'commercial_registration_number' => 'CR-10002',
                'commercial_issue_date' => now()->subYears(3)->startOfMonth()->toDateString(),
                'commercial_expiry_date' => now()->addMonths(6)->endOfMonth()->toDateString(),
                'tax_number' => 'TAX-10002',
                'municipality_license_number' => 'ML-10002',
                'municipality_issue_date' => now()->subYears(2)->startOfMonth()->toDateString(),
                'municipality_expiry_date' => now()->addMonths(6)->endOfMonth()->toDateString(),
                'region_id' => null,
                'city_id' => null,
                'map_location' => null,
                'bank_name' => 'SNB',
                'beneficiary_name' => 'مزرعة أمل الخير',
                'account_number' => '2234567890',
                'iban' => 'SA22345678901234567890',
                'review_status' => 'approved',
                'is_active' => true,
            ],
            [
                'name' => 'رغوي',
                'email' => 'raghwi@supplier.example',
                'phone' => '0551000003',
                'password' => Hash::make('password'),
                'account_type' => 'factory',
                'product_types' => ['poultry_meat'],
                'commercial_registration_number' => 'CR-10003',
                'commercial_issue_date' => now()->subYear()->startOfMonth()->toDateString(),
                'commercial_expiry_date' => now()->addYear()->endOfMonth()->toDateString(),
                'tax_number' => 'TAX-10003',
                'municipality_license_number' => 'ML-10003',
                'municipality_issue_date' => now()->subMonths(10)->startOfMonth()->toDateString(),
                'municipality_expiry_date' => now()->addMonths(14)->endOfMonth()->toDateString(),
                'region_id' => null,
                'city_id' => null,
                'map_location' => null,
                'bank_name' => 'Riyad Bank',
                'beneficiary_name' => 'مصنع رغوي',
                'account_number' => '3234567890',
                'iban' => 'SA32345678901234567890',
                'review_status' => 'pending',
                'is_active' => true,
            ],
            [
                'name' => 'الشفية',
                'email' => 'shafia@supplier.example',
                'phone' => '0551000004',
                'password' => Hash::make('password'),
                'account_type' => 'supplier',
                'product_types' => ['eggs', 'poultry_meat'],
                'commercial_registration_number' => 'CR-10004',
                'commercial_issue_date' => now()->subYears(4)->startOfMonth()->toDateString(),
                'commercial_expiry_date' => now()->addMonths(3)->endOfMonth()->toDateString(),
                'tax_number' => 'TAX-10004',
                'municipality_license_number' => 'ML-10004',
                'municipality_issue_date' => now()->subYears(3)->startOfMonth()->toDateString(),
                'municipality_expiry_date' => now()->addMonths(3)->endOfMonth()->toDateString(),
                'region_id' => null,
                'city_id' => null,
                'map_location' => null,
                'bank_name' => 'Al Bilad',
                'beneficiary_name' => 'مؤسسة الشفية',
                'account_number' => '4234567890',
                'iban' => 'SA42345678901234567890',
                'review_status' => 'approved',
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            Supplier::firstOrCreate(
                ['email' => $item['email']],
                $item
            );
        }

        $this->command?->info('Created '.count($items).' suppliers.');
    }
}
