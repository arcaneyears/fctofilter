<?php


use App\Http\Controllers\AuthController;
use App\Http\Controllers\Web\CategoryController;
use App\Http\Controllers\Web\ProductController;
use App\Http\Controllers\Web\SortController;
use App\Models\Category;
use App\Models\Product;

Route::get('/', function (){
    return view('welcome');

});

    Route::get('/login',    [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);


// ─── Защищённые роуты ───
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Показ всех категорий
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

    // Форма создания новой категории
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');

    // Сохранение новой категории
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');

    // Форма редактирования категории
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');

    // Обновление категории
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');

    // Удаление категории
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/categories/{category}', [CategoryController::class, 'show'])
        ->name('categories.show');



    // Создание продукта в категории
    Route::post('/categories/{category}/products', [ProductController::class, 'store'])
        ->name('products.store');

    // Удаление продукта
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])
        ->name('products.destroy');

    //Перемещение продукта
    Route::post('products/sort', [SortController::class, 'sort'])->name('products.sort');

    Route::get('products/{product}/move', function ($id) {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('product-move', compact('product', 'categories'));
    })->name('products.showMoveForm');
    //Перемещение категорий

    Route::post('categories/sort', [SortController::class, 'sort'])->name('categories.sort');

    Route::get('categories/{category}/move', function ($id) {
        $category = \App\Models\Category::findOrFail($id);
        $categories = \App\Models\Category::all();
        return view('category-move', compact('category', 'categories'));
    })->name('categories.showMoveForm');
});

