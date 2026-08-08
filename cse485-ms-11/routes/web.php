<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin routes - Phieu 11: chi Read + Create cho ca 2 bang.
| Edit/Update/Destroy se them o Phieu 12.
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    // ----- Dashboard (stats that, khong hardcode) -----
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ----- Categories: index + create + store -----
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    // edit/update/destroy -> Phieu 12

    // ----- Products: index + create + store -----
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    // edit/update/destroy -> Phieu 12
});

// Trang chu redirect vao dashboard admin
Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});
