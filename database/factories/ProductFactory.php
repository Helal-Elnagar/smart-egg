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
            'name' => ['en' => $this->faker->words(3, true), 'ar' => 'اسم المنتج'],
            'description' => ['en' => $this->faker->sentence, 'ar' => 'وصف المنتج'],
            'parent_category_id' => $parentCategory->id,
            'category_id' => $category->id,
            'base_price' => $this->faker->randomFloat(2, 10, 1000),
            'discount_percentage' => $this->faker->optional()->randomFloat(2, 5, 50),
            'is_active' => $this->faker->boolean(90),
            'is_refunded' => $this->faker->boolean(10),
        ];
    }
}
