<?php

namespace Modules\Order\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\Dashboard\Models\PaymentMethod;
use Modules\Order\Models\Order;
use Modules\Order\Models\OrderItem;
use Modules\Order\Enums\OrderStatus;
// use Modules\Order\Enums\PaymentMethod;
use Modules\Product\Models\Product;
// use Modules\Dashboard\Models\PaymentMethod;
use Modules\Coupon\Models\Coupon;
use App\Models\User;
use Carbon\Carbon;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Truncate the tables to start fresh (order_items first due to foreign key)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        OrderItem::truncate();
        Order::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $users = User::all();
        $products = Product::where('is_active', true)->get();
        $coupons = Coupon::where('is_active', true)->get();

        if ($users->isEmpty()) {
            $this->command->warn('No users found. Please seed users first.');
            return;
        }

        if ($products->isEmpty()) {
            $this->command->warn('No products found. Please seed products first.');
            return;
        }

        $statuses = OrderStatus::cases();
        $paymentMethods = PaymentMethod::where('is_active', true)->get();
        
        if ($paymentMethods->isEmpty()) {
            $this->command->warn('No active payment methods found. Please seed payment methods first.');
            return;
        }

        $vatRate = 15; // Default VAT rate 15%

        // Create 30 orders for testing
        for ($i = 1; $i <= 30; $i++) {
            $user = $users->random();
            $status = $statuses[array_rand($statuses)];
            $paymentMethod = $paymentMethods->random();
            // $note = $notes[array_rand($notes)];

            // Create orders with different dates (some older, some recent)
            $daysAgo = rand(0, 60); // Orders from last 60 days
            $createdAt = Carbon::now()->subDays($daysAgo);

            // Create order with 1-5 items
            $itemsCount = rand(1, 5);
            $subtotal = 0;
            $orderItems = [];

            for ($j = 0; $j < $itemsCount; $j++) {
                $product = $products->random();
                $quantity = rand(1, 5);
                $price = $product->base_price;
                $itemTotal = $price * $quantity;
                $subtotal += $itemTotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'total' => $itemTotal,
                ];
            }

            // Calculate VAT
            $vatAmount = $subtotal * $vatRate / 100;

            // Apply coupon discount (30% chance)
            $coupon = null;
            $discount = 0;
            if (rand(1, 100) <= 30 && $coupons->isNotEmpty()) {
                $coupon = $coupons->random();
                if ($coupon && $coupon->isValid() && $subtotal >= $coupon->min_purchase) {
                    $discount = $coupon->calculateDiscount($subtotal);
                } else {
                    $coupon = null;
                }
            }

            // Calculate total
            $total = $subtotal + $vatAmount - $discount;

            // Set paid_at if status is completed
            $paidAt = null;
            if (in_array($status->value, ['paid', 'completed'])) {
                $paidAt = $createdAt->copy()->addMinutes(rand(5, 60));
            }

            $order = Order::create([
                'user_id' => $user->id,
                'coupon_id' => $coupon ? $coupon->id : null,
                'order_number' => 'ORD-' . str_pad($i, 6, '0', STR_PAD_LEFT) . '-' . strtoupper(substr(uniqid(), -6)),
                'subtotal' => $subtotal,
                'vat_amount' => $vatAmount,
                'discount' => $discount,
                'total' => $total,
                'status' => $status->value,
                'payment_method_id' => $paymentMethod->id,
                'paid_at' => $paidAt,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            // Create order items
            foreach ($orderItems as $itemData) {
                $itemData['order_id'] = $order->id;
                $itemData['created_at'] = $createdAt;
                $itemData['updated_at'] = $createdAt;
                OrderItem::create($itemData);
            }
        }

        $this->command->info('Created 30 test orders with order items.');

        // Display summary
        $statusCounts = Order::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $this->command->info('Order status distribution:');
        foreach ($statusCounts as $status => $count) {
            $this->command->info("  - {$status}: {$count}");
        }
    }
}
