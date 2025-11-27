<?php

namespace Modules\Cart\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Cart\Models\Cart;
use Modules\Cart\Models\CartItem;
use Modules\Product\Models\Product;

class CartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = Product::all();
        $users = User::all();

        if ($products->isEmpty() || $users->isEmpty()) {
            $this->command->warn('No products or users found. Please seed products and users first.');
            return;
        }

        // Create carts for some users
        for ($i = 0; $i < 20; $i++) {
            $user = $users->random();
            
            // Get or create cart for user
            $cart = Cart::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'subtotal' => 0,
                    'discount' => 0,
                    'vat_amount' => 0,
                    'total' => 0,
                ]
            );

            // Add 1-5 random items to cart
            $itemCount = rand(1, 5);
            $selectedProducts = $products->random(min($itemCount, $products->count()));

            foreach ($selectedProducts as $product) {
                $quantity = rand(1, 4);
                $price = $product->base_price;

                CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'total' => $price * $quantity,
                ]);
            }

            // Recalculate cart totals
            $cart->calculateTotals();
        }
    }
}
