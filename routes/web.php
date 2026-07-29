<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->name('admin.')->group(function () {
    // 4 route cũ từ P06
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/about', function () { return view('admin.about'); })->name('about');
    
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');

    // Route Thêm mới cho Phiếu 07 (Placeholder)
    Route::get('/categories/create', function () { return view('admin.categories.create'); })->name('categories.create');
    Route::get('/products/create', function () { return view('admin.products.create'); })->name('products.create');

    // Route Flash Demo
    Route::get('/flash-demo', function () {
        return redirect()->route('admin.dashboard')
            ->with('success', 'Layout OK — san sang Migration');
    })->name('flash-demo');
});