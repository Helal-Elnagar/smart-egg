<?php

namespace Modules\Delivery\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DeliverySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $deliveries = [
            [
                'name' => 'أحمد محمد',
                'email' => 'ahmed.delivery@example.com',
                'phone' => '0501234567',
                'country_code' => '+966',
                'password' => Hash::make('password'),
                'is_active' => true,
                'type' => 'delivery',
            ],
            [
                'name' => 'محمد علي',
                'email' => 'mohamed.delivery@example.com',
                'phone' => '0502345678',
                'country_code' => '+966',
                'password' => Hash::make('password'),
                'is_active' => true,
                'type' => 'delivery',
            ],
            [
                'name' => 'خالد أحمد',
                'email' => 'khaled.delivery@example.com',
                'phone' => '0503456789',
                'country_code' => '+966',
                'password' => Hash::make('password'),
                'is_active' => true,
                'type' => 'delivery',
            ],
            [
                'name' => 'سعد عبدالله',
                'email' => 'saad.delivery@example.com',
                'phone' => '0504567890',
                'country_code' => '+966',
                'password' => Hash::make('password'),
                'is_active' => false,
                'type' => 'delivery',
            ],
            [
                'name' => 'فهد سعيد',
                'email' => 'fahad.delivery@example.com',
                'phone' => '0505678901',
                'country_code' => '+966',
                'password' => Hash::make('password'),
                'is_active' => true,
                'type' => 'delivery',
            ],
            [
                'name' => 'عبدالرحمن حسن',
                'email' => 'abdulrahman.delivery@example.com',
                'phone' => '0506789012',
                'country_code' => '+966',
                'password' => Hash::make('password'),
                'is_active' => true,
                'type' => 'delivery',
            ],
            [
                'name' => 'يوسف إبراهيم',
                'email' => 'youssef.delivery@example.com',
                'phone' => '0507890123',
                'country_code' => '+966',
                'password' => Hash::make('password'),
                'is_active' => true,
                'type' => 'delivery',
            ],
            [
                'name' => 'عمر خالد',
                'email' => 'omar.delivery@example.com',
                'phone' => '0508901234',
                'country_code' => '+966',
                'password' => Hash::make('password'),
                'is_active' => false,
                'type' => 'delivery',
            ],
            [
                'name' => 'طارق ناصر',
                'email' => 'tariq.delivery@example.com',
                'phone' => '0509012345',
                'country_code' => '+966',
                'password' => Hash::make('password'),
                'is_active' => true,
                'type' => 'delivery',
            ],
            [
                'name' => 'ماجد سالم',
                'email' => 'majed.delivery@example.com',
                'phone' => '0510123456',
                'country_code' => '+966',
                'password' => Hash::make('password'),
                'is_active' => true,
                'type' => 'delivery',
            ],
        ];

        foreach ($deliveries as $delivery) {
            User::firstOrCreate(
                ['email' => $delivery['email']],
                $delivery
            );
        }

        $this->command->info('تم إنشاء ' . count($deliveries) . ' مندوب توصيل بنجاح');
    }
}
