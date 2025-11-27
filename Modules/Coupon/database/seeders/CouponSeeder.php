<?php

namespace Modules\Coupon\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Coupon\Models\Coupon;
use Carbon\Carbon;

class CouponSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Truncate the table to start fresh
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Coupon::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $coupons = [
            [
                'code' => 'WELCOME10',
                'discount_percent' => 10,
                'discount_amount' => null,
                'min_purchase' => 100.00,
                'valid_from' => Carbon::now(),
                'valid_until' => Carbon::now()->addMonths(3),
                'usage_times' => 100,
                'is_active' => true,
            ],
            [
                'code' => 'SAVE20',
                'discount_percent' => 20,
                'discount_amount' => null,
                'min_purchase' => 200.00,
                'valid_from' => Carbon::now(),
                'valid_until' => Carbon::now()->addMonths(6),
                'usage_times' => 50,
                'is_active' => true,
            ],
            [
                'code' => 'FLAT50',
                'discount_percent' => null,
                'discount_amount' => 50.00,
                'min_purchase' => 150.00,
                'valid_from' => Carbon::now(),
                'valid_until' => Carbon::now()->addMonths(1),
                'usage_times' => 200,
                'is_active' => true,
            ],
            [
                'code' => 'NEWYEAR2024',
                'discount_percent' => 15,
                'discount_amount' => null,
                'min_purchase' => 50.00,
                'valid_from' => Carbon::now()->subDays(5),
                'valid_until' => Carbon::now()->addDays(30),
                'usage_times' => 500,
                'is_active' => true,
            ],
            [
                'code' => 'EXPIRED',
                'discount_percent' => 25,
                'discount_amount' => null,
                'min_purchase' => 100.00,
                'valid_from' => Carbon::now()->subMonths(2),
                'valid_until' => Carbon::now()->subMonth(),
                'usage_times' => 10,
                'is_active' => false,
            ],
            [
                'code' => 'SUMMER2024',
                'discount_percent' => 30,
                'discount_amount' => null,
                'min_purchase' => 300.00,
                'valid_from' => Carbon::now(),
                'valid_until' => Carbon::now()->addMonths(2),
                'usage_times' => 0, // Unlimited
                'is_active' => true,
            ],
        ];

        foreach ($coupons as $couponData) {
            Coupon::create($couponData);
        }

        $this->command->info('Created ' . count($coupons) . ' coupons');
    }
}
