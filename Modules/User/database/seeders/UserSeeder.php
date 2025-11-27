<?php

namespace Modules\User\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Modules\Setting\Models\City;
use Modules\Setting\Models\District;
use Modules\Setting\Models\Region;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Test User',
                'email' => 'test@example.com',
                'country_code' => '+966',
                'phone' => '500000001',
                'password' => bcrypt('password'),
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Ahmed Ali',
                'email' => 'ahmed@example.com',
                'country_code' => '+966',
                'phone' => '500000002',
                'password' => bcrypt('password'),
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Mohammed Hassan',
                'email' => 'mohammed@example.com',
                'country_code' => '+966',
                'phone' => '500000003',
                'password' => bcrypt('password'),
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Fatima Salem',
                'email' => 'fatima@example.com',
                'country_code' => '+966',
                'phone' => '500000004',
                'password' => bcrypt('password'),
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Sara Abdullah',
                'email' => 'sara@example.com',
                'country_code' => '+966',
                'phone' => '500000005',
                'password' => bcrypt('password'),
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $userData) {
            User::create($userData);
        }
    }
}
