<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ReportController;
use Illuminate\Support\Facades\Route;

// Метод 1: Список категорий с товарами
Route::get('/categories', [CategoryController::class, 'index']);

// Метод 2: Отчет по покупкам
Route::get('/reports/purchases', [ReportController::class, 'purchases']);

// Метод 3: Сортировка/перемещение
//Route::post('/sort', [SortController::class, 'sort']);
