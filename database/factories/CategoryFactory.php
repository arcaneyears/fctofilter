<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition()
    {
        return [
            'name' => $this->faker->unique()->word,
            'parent_id' => null,
            'order' => $this->faker->numberBetween(1, 100),
        ];
    }

    public function child(Category $parent)
    {
        return $this->state(fn () => ['parent_id' => $parent->id]);
    }
}
