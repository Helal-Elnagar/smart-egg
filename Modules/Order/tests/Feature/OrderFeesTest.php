<?php

namespace Modules\Order\Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Modules\Cart\Models\Cart;
use Modules\Cart\Models\CartItem;
use Modules\Product\Models\Product;
use Modules\Product\Models\ProductVariant;
use Modules\Order\Services\OrderService;
use Modules\Setting\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;

class OrderFeesTest extends TestCase
{
    // use RefreshDatabase; 

    public function test_order_creation_saves_shipping_and_commission()
    {
        // 1. Setup Data
        $user = User::factory()->create();
        
        // Mock Settings
        Setting::updateOrCreate(['key' => 'fees_fixed_shipping_fee'], ['value' => '25.00']);
        Setting::updateOrCreate(['key' => 'fees_supplier_commission_percent'], ['value' => '10']); // 10%
        Setting::updateOrCreate(['key' => 'fees_purchase_fee'], ['value' => '5.00']);
        Setting::updateOrCreate(['key' => 'fees_financial_operations_fee'], ['value' => '2.00']);
        
        // Clear global cache if relevant
        // \Cache::flush(); 

        // Create Product & Variant
        $product = Product::create([
            'name' => 'Test Product', 
            'is_active' => true
        ]);
        
        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'price' => 100.00,
            'is_active' => true,
            'is_available' => true,
            'weight' => 1,
            'units_per_package' => 1,
            'items_per_unit' => 1,
        ]);
        
        // Create Cart
        $cart = Cart::create([
            'user_id' => $user->id,
            'user_type' => get_class($user),
            'subtotal' => 100.00,
            'vat_amount' => 15.00,
            'discount' => 0,
            'delivery_fee' => 25.00, 
            'total' => 140.00, // 100 + 15 + 25
        ]);
        
        CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => 1,
            'price' => 100.00,
            'total' => 100.00,
        ]);
        
        // 2. Execute Service
        $service = app(OrderService::class);
        $order = $service->createOrder($user, [
            'payment_method_id' => 1, // Cash
             'status' => 'pending'
        ]);
        
        // 3. Assertions
        $this->assertEquals(25.00, (float)$order->shipping_price, 'Shipping price should be saved');
        $this->assertEquals(5.00, (float)$order->purchase_fee, 'Purchase fee should be saved');
        $this->assertEquals(2.00, (float)$order->financial_operations_fee, 'Financial ops fee should be saved');
        
        // Commission: 10% of 100 = 10.00
        $this->assertEquals(10.00, (float)$order->platform_commission, 'Commission should be saved');
        
        // Total check
        $expectedTotal = 100.00 + 15.00 + 25.00 + 5.00 + 2.00 + 10.00;
        $this->assertEquals($expectedTotal, (float)$order->total, 'Total should include all fees');
    }
}
