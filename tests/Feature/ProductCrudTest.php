<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Product\Models\Product;
use Modules\Product\Models\ProductVariant;
use Modules\Product\Models\Variant;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_creation_and_variants(): void
    {
        // 1. Create Product
        $product = Product::query()->create([
            'name' => 'Test Product',
            'description' => 'Text description',
            'product_type' => 'egg',
            'is_active' => true,
        ]);

        $this->assertNotNull($product->id);
        $this->assertEquals('egg', $product->product_type);

        // 2. Create Catalog Variant
        $catalogVariant = Variant::create([
            'type' => 'egg',
            'name' => 'XL',
            'is_active' => true,
        ]);

        // 3. Attach Variant to Product (ProductVariant)
        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'variant_id' => $catalogVariant->id,
            'units_per_package' => 12,
            'items_per_unit' => 30,
            'price' => 15.50,
            'total_price' => 15.50,
            'is_active' => true,
        ]);

        $this->assertNotNull($variant->id);
        $this->assertEquals($catalogVariant->id, $variant->variant_id);
        $this->assertEquals(15.50, $variant->price);
        $this->assertEquals('XL', $variant->variant->name);
    }
}
