<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Category\Models\Category;
use Modules\Product\Models\Product;

class ProductFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Product::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $parentCategory = Category::inRandomOrder()->first() ?? Category::factory()->create();
        $category = Category::where('parent_id', $parentCategory->id)->inRandomOrder()->first() ?? Category::factory()->create(['parent_id' => $parentCategory->id]);

        return [
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->sentence,
            'parent_category_id' => $parentCategory->id,
            'category_id' => $category->id,
            'base_price' => $this->faker->randomFloat(2, 10, 1000),
            'discount_percentage' => $this->faker->optional()->randomFloat(2, 5, 50),
            'package_id' => \Modules\Product\Models\Packaging::inRandomOrder()->value('id') ?? \Modules\Product\Models\Packaging::query()->create(['name' => ['en' => 'piece', 'ar' => 'قطعة']])->id,
            'unit_id' => \Modules\Product\Models\Unit::inRandomOrder()->value('id') ?? \Modules\Product\Models\Unit::query()->create(['name' => ['en' => 'gram', 'ar' => 'جرام']])->id,
            'product_type' => $this->faker->randomElement(['egg', 'meat', 'organics']),
            'is_active' => $this->faker->boolean(90),
            'is_refunded' => $this->faker->boolean(10),
        ];
    }
}
