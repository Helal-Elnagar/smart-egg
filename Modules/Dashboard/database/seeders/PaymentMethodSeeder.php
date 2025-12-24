<?php

namespace Modules\Dashboard\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Dashboard\Models\PaymentMethod;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paymentMethods = [
            [
                'name' => 'Cash',
                'is_active' => true,
            ],
            [
                'name' => 'Visa',
                'is_active' => true,
            ],
            [
                'name' => 'Mada',
                'is_active' => true,
            ],
            [
                'name' => 'Mastercard',
                'is_active' => true,
            ],
            [
                'name' => 'Wallet',
                'is_active' => true,
            ],
        ];

        // Use updateOrCreate to avoid duplicates and allow re-running the seeder
        foreach ($paymentMethods as $method) {
            PaymentMethod::updateOrCreate(
                ['name' => $method['name']], // Search by name
                $method // Update or create with this data
            );
        }

        $this->command->info('Created '.count($paymentMethods).' payment methods: '.implode(', ', array_column($paymentMethods, 'name')));
    }
}
