<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Product\App\Http\Resources\ProductDetailsResource;
use Modules\Product\Models\Packaging;
use Modules\Product\Models\Product;
use Modules\Product\Models\Unit;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_creation_with_relations(): void
    {
        $pack = Packaging::query()->create(['name' => ['en' => 'piece', 'ar' => 'قطعة']]);
        $unit = Unit::query()->create(['name' => ['en' => 'gram', 'ar' => 'جرام']]);

        $product = Product::query()->create([
            'name' => 'Test Product',
            'description' => 'Text description',
            'base_price' => 100,
            'discount_percentage' => 10,
            'quantity' => 5,
            'product_type' => 'egg',
            'is_active' => true,
            'is_refunded' => false,
        ]);
        $product->units()->sync([$unit->id]);
        $product->packaging()->sync([$pack->id]);

        $this->assertNotNull($product->id);
        $this->assertEquals('egg', $product->product_type);
        $this->assertTrue($product->units->pluck('id')->contains($unit->id));
        $this->assertTrue($product->packaging->pluck('id')->contains($pack->id));
        $this->assertEquals('Text description', $product->description);

        $this->assertEquals('piece', $product->packaging->first()->getTranslation('name', 'en'));
        $this->assertEquals('gram', $product->units->first()->getTranslation('name', 'en'));
    }

    public function test_product_details_resource_has_new_fields(): void
    {
        $pack = Packaging::query()->create(['name' => ['en' => 'bag', 'ar' => 'كيس']]);
        $unit = Unit::query()->create(['name' => ['en' => 'kilo', 'ar' => 'كيلو']]);

        $product = Product::query()->create([
            'name' => 'Another Product',
            'description' => 'Desc',
            'base_price' => 50,
            'discount_percentage' => 0,
            'quantity' => 1,
            'product_type' => 'meat',
            'is_active' => true,
            'is_refunded' => false,
        ]);
        $product->units()->sync([$unit->id]);
        $product->packaging()->sync([$pack->id]);

        $data = (new ProductDetailsResource($product))->toArray(request());
        $this->assertArrayHasKey('product_type', $data);
        $this->assertArrayHasKey('packaging', $data);
        $this->assertArrayHasKey('units', $data);
        $this->assertEquals('meat', $data['product_type']);
        $this->assertContains('bag', $data['packaging']);
        $this->assertContains('kilo', $data['units']);
    }
}
