<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Trả về dữ liệu giả cho View Dashboard
        $stats = [
            'categories' => 3,
            'products' => 8,
            'inventory_value' => 41380000
        ];
        
        return view('admin.dashboard', compact('stats'));
    }

    public function about()
    {
        // Trả về View About
        return view('admin.about');
    }
}