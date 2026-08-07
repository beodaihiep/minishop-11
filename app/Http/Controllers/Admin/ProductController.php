<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    /**
     * Hiển thị danh sách sản phẩm (kèm quan hệ category và phân trang 10).
     */
    public function index()
    {
        $products = Product::with('category')->orderBy('name')->paginate(10);
        return view('admin.products', compact('products'));
    }

    /**
     * Hiển thị form tạo sản phẩm mới, lấy danh sách categories cho dropdown.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Lưu sản phẩm mới vào cơ sở dữ liệu.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sku' => 'required|unique:products,sku|max:30',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'qty' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ], [
            'category_id.required' => 'Vui lòng chọn danh mục sản phẩm.',
            'category_id.exists' => 'Danh mục đã chọn không hợp lệ.',
            'sku.required' => 'Mã SKU không được để trống.',
            'sku.unique' => 'Mã SKU này đã tồn tại trong hệ thống.',
            'name.required' => 'Tên sản phẩm không được để trống.',
            'price.required' => 'Giá sản phẩm không được để trống.',
            'price.numeric' => 'Giá sản phẩm phải là định dạng số.',
            'price.min' => 'Giá sản phẩm không được âm.',
            'qty.required' => 'Số lượng tồn kho không được để trống.',
            'qty.integer' => 'Số lượng phải là số nguyên.',
            'qty.min' => 'Số lượng không được âm.',
        ]);

        Product::create($request->only(['category_id', 'sku', 'name', 'price', 'qty', 'description']));

        return redirect()->route('admin.products.index')->with('success', 'Thêm sản phẩm mới thành công!');
    }
}