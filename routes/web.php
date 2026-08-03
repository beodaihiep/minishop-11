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
Route::prefix('lab')->group(function () {
    // Categories
    Route::get('/categories', [CategoryLabController::class, 'index']);
    Route::post('/categories', [CategoryLabController::class, 'store']);
    Route::get('/categories/{id}', [CategoryLabController::class, 'show']);
    Route::put('/categories/{id}', [CategoryLabController::class, 'update']);
    Route::delete('/categories/{id}', [CategoryLabController::class, 'destroy']);

    // Products
    Route::get('/products', [ProductLabController::class, 'index']);
    Route::post('/products', [ProductLabController::class, 'store']);
    Route::get('/products/{id}', [ProductLabController::class, 'show']);
    Route::put('/products/{id}', [ProductLabController::class, 'update']);
    Route::delete('/products/{id}', [ProductLabController::class, 'destroy']);
});