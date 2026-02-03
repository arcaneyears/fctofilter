<?php

namespace Database\Factories;

use App\Models\Purchase;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

class PurchaseFactory extends Factory
{
    protected $model = Purchase::class;

    public function definition()
    {
        return [
            'product_id' => Product::inRandomOrder()->first()->id,
            'quantity' => $this->faker->numberBetween(1, 3),
            'purchased_at' => Carbon::now()->subDays(rand(0, 30))
                ->addHours(rand(0, 23))
                ->addMinutes(rand(0, 59)),
        ];
    }
}
