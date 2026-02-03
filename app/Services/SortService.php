<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class SortService
{
    /**
     * Сортировка/перемещение товара или категории
     */
    public function sortItem(string $type, int $id, int $newOrder, ?int $newCategoryId = null)
    {
        return DB::transaction(function () use ($type, $id, $newOrder, $newCategoryId) {
            if ($type === 'product') {
                return $this->sortProduct($id, $newOrder, $newCategoryId);
            } else {
                return $this->sortCategory($id, $newOrder, $newCategoryId);
            }
        });
    }

    /**
     * Сортировка товара
     */
    private function sortProduct(int $productId, int $newOrder, ?int $newCategoryId = null)
    {
        $product = Product::find($productId);

        if (!$product) {
            return null;
        }

        $oldCategoryId = $product->category_id;
        $oldOrder = $product->order;

        // Если перемещаем в другую категорию
        if ($newCategoryId && $newCategoryId !== $oldCategoryId) {
            // Обновляем порядок в старой категории

            Product::where('category_id', $oldCategoryId)
                ->where('order', '>', $oldOrder)
                ->decrement('order');

            // Освобождаем место в новой категории
            Product::where('category_id', $newCategoryId)
                ->where('order', '>=', $newOrder)
                ->increment('order');

            // Обновляем товар
            $product->category_id = $newCategoryId;
            $product->order = $newOrder;
            $product->save();
        } else {
            // Сортировка внутри текущей категории
            $categoryId = $newCategoryId ?? $oldCategoryId;
            if ($newOrder === $oldOrder) {
                $product->order = $newOrder;
            }

            if($newOrder > $oldOrder){
                Product::where('category_id', $categoryId)
                    ->whereBetween('order',[$oldOrder+1,$newOrder])
                    ->decrement('order');
            } else {
                // Перемещение вверх
                Product::where('category_id', $categoryId)
                    ->whereBetween('order',[$newOrder,$oldOrder-1] )
                    ->increment('order');
            }

            $product->order = $newOrder;
            $product->save();
        }

        return $product->fresh();
    }

    /**
     * Сортировка категории
     */
    private function sortCategory(int $categoryId, int $newOrder, ?int $newParentId = null)
    {
        $category = Category::find($categoryId);
        if (!$category) return null;

        // 0 → null
        $newParentId = $newParentId === 0 ? null : $newParentId;

        $oldParentId = $category->parent_id;
        $oldOrder    = $category->order;

        // 🔹 ПЕРЕМЕЩЕНИЕ В ДРУГОГО РОДИТЕЛЯ (включая корень)
        if ($newParentId !== $oldParentId) {

            // 1. Сжимаем старый список
            Category::where('parent_id', $oldParentId)
                ->where('order', '>', $oldOrder)
                ->decrement('order');

            // 2. Освобождаем место в новом родителе
            Category::where('parent_id', $newParentId)
                ->where('order', '>=', $newOrder)
                ->increment('order');

            // 3. Обновляем категорию
            $category->parent_id = $newParentId;
            $category->order = $newOrder;
            $category->save();

            return $category->fresh();
        }

        // 🔹 СОРТИРОВКА ВНУТРИ ТОГО ЖЕ РОДИТЕЛЯ
        if ($newOrder === $oldOrder) {
            return $category->fresh();
        }

        if ($newOrder > $oldOrder) {
            Category::where('parent_id', $oldParentId)
                ->whereBetween('order', [$oldOrder + 1, $newOrder])
                ->decrement('order');
        } else {
            Category::where('parent_id', $oldParentId)
                ->whereBetween('order', [$newOrder, $oldOrder - 1])
                ->increment('order');
        }

        $category->order = $newOrder;
        $category->save();

        return $category->fresh();
    }

}
