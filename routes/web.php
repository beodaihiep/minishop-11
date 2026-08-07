<?php
use Illuminate\Support\Facades\Route;
use App\Models\Product;
use App\Models\Category;
// Import Controllers của Admin
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;

// BỔ SUNG: Import Controllers của Lab (Phiếu 09)
use App\Http\Controllers\Lab\CategoryLabController;
use App\Http\Controllers\Lab\ProductLabController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/about', [DashboardController::class, 'about'])->name('about');
    
    // Categories
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');

    // Products
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');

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
    
    // Route này bắt buộc phải có with('category') để load gộp
    Route::get('/products-with-category', function () {
        return response()->json(Product::with('category')->get());
    });

    // Route này đếm số lượng sản phẩm của từng danh mục
    Route::get('/categories-with-count', function () {
        return response()->json(Category::withCount('products')->get());
    });
});