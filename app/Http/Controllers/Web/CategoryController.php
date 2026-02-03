<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::whereNull('parent_id')->with('children')->get();
        return view('categories.index', compact('categories'));
    }

    public function create(Request $request)
    {
        $categories = Category::all(); // Чтобы можно было выбрать родителя
        $parent_id = $request->parent_id;
        return view('categories.create', compact('categories', 'parent_id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
            'order' => 'nullable|integer'
        ]);

        Category::create($request->only('name','parent_id','order'));

        return redirect()->route('categories.index');


    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $category->update(['name' => $request->name]);
        return redirect()->route('categories.index');
    }


    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('categories.index');
    }

    public function show(Category $category)
    {
        $category->load('products', 'children');
        return view('categories.show', compact('category'));
    }

}
