<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function store(Request $request, Category $category)
    {
        $request->validate([
        'name' => 'required|string|max:255',
        'price' => 'required|numeric|min:0'
        ]);

        $category->products()->create([
        'name' => $request->name,
        'price' => $request->price,
        ]);

        return redirect()->back();
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->back();
    }
}
