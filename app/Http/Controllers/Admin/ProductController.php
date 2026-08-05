<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
   public function index()
{
    // Lấy sp kèm danh mục, sắp xếp theo tên, phân trang 10 sp/trang
    $products = \App\Models\Product::with('category')->orderBy('name')->paginate(10);

    return view('admin.products', compact('products'));
}
}