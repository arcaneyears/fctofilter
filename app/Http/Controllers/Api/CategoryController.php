<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * Отобразить список всех категорий с товарами
     */
    public function index()
    {
        $categories = Category::root()
            ->with([
                'childrenRecursive.products',
                'products'
            ])
            ->get();

        return CategoryResource::collection($categories);
    }
}
