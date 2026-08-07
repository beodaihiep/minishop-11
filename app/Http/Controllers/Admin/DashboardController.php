<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
        'categories' => Category::count(),
        'products' => Product::count(),
        'inventory_value' => Product::query()
            ->selectRaw('COALESCE(SUM(price * qty),0) as v')
            ->value('v'),
    ];

    return view('admin.dashboard', compact('stats'));
    }

    public function about()
    {
        // Trả về View About
        return view('admin.about');
    }
}