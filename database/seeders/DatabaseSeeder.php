<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Purchase;
use Illuminate\Database\Seeder;
use App\Models\Category;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Создаем, например, 20 главных категорий
//        $categories = Category::factory()->count(20)->create();
//
//        // Для каждой главной категории создаем **только одну подкатегорию**
//        foreach ($categories as $category) {
//            Category::factory()->child($category)->create([
//                'name' => $category->name
//            ]);
//        }
//
//        $this->command->info('categories created: ' . Category::count());

        Product::factory()->count(10)->create();
        Purchase::factory()->count(30)->create();
    }
}
