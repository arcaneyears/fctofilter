<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition()
    {
        return [
            'category_id' => $this->faker->numberBetween(10,20), // будет задан при создании
            'name' => $this->faker->word . ' ' . $this->faker->randomNumber(3),
            'price' => $this->faker->randomFloat(2, 50, 3000),
            'order' => $this->faker->numberBetween(1, 10),
        ];
    }
}
