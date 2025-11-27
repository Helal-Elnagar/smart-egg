<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Category\Models\Category;

class CategoryFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Category::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => [
                'en' => fake()?->words(2, true) ?? 'hello world',
                'ar' => 'قسم '.fake()?->words(1, true) ?? ' رئيسي',
            ],
            'parent_id' => null,
            'is_active' => fake()->boolean(90),
        ];
    }
}
