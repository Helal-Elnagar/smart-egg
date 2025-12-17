<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Cart\Models\CartItem;
use Modules\Cart\Services\CartService;
use Modules\Product\Models\Product;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CartWalletDeductionTest extends TestCase
{
    use RefreshDatabase;

    public function test_apply_wallet_deduction_caps_by_balance_and_payable(): void
    {
        $user = User::query()->create([
            'name' => 'Wallet User',
            'email' => 'wallet@example.com',
            'phone' => '5550000001',
            'password' => bcrypt('password'),
            'is_active' => true,
        ]);

        $product = Product::query()->create([
            'name' => 'Test Product',
            'description' => 'Desc',
            'quantity' => 10,
            'product_type' => 'egg',
            'is_active' => true,
        ]);

        $service = new CartService();
        $cart = $service->getOrCreateCart($user->id);

        CartItem::query()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 100,
            'total' => 200,
        ]);

        $service->recalculateCartTotals($cart);

        DB::table('wallets')->insert([
            'walletable_type' => User::class,
            'walletable_id' => $user->id,
            'balance' => 150,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $cart = $service->applyWalletDeduction($user->id, 300);

        $this->assertEquals(150.00, (float) $cart->wallet_deduction);
        $this->assertEquals(80.00, (float) $cart->total);

        $cart = $service->applyWalletDeduction($user->id, 50);

        $this->assertEquals(50.00, (float) $cart->wallet_deduction);
        $this->assertEquals(180.00, (float) $cart->total);
    }

    public function test_remove_wallet_deduction_resets_total(): void
    {
        $user = User::query()->create([
            'name' => 'Wallet User 2',
            'email' => 'wallet2@example.com',
            'phone' => '5550000002',
            'password' => bcrypt('password'),
            'is_active' => true,
        ]);

        $product = Product::query()->create([
            'name' => 'Another Product',
            'description' => 'Desc',
            'quantity' => 5,
            'product_type' => 'egg',
            'is_active' => true,
        ]);

        $service = new CartService();
        $cart = $service->getOrCreateCart($user->id);

        CartItem::query()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 100,
            'total' => 200,
        ]);

        $service->recalculateCartTotals($cart);

        DB::table('wallets')->insert([
            'walletable_type' => User::class,
            'walletable_id' => $user->id,
            'balance' => 500,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $cart = $service->applyWalletDeduction($user->id, 300);
        $this->assertEquals(230.00, (float) ($cart->subtotal - $cart->discount + $cart->vat_amount));
        $this->assertEquals(230.00, (float) $cart->wallet_deduction);
        $this->assertEquals(0.00, (float) $cart->total);
        $cart = $service->removeWalletDeduction($user->id);

        $this->assertEquals(0.00, (float) $cart->wallet_deduction);
        $this->assertEquals(230.00, (float) $cart->total);
    }
}
