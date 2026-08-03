<?php

namespace App\Http\Controllers\Lab;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Validator;

class CategoryLabController extends Controller
{
    public function index() {
        return response()->json(Category::all(), 200);
    }

    public function show($id) {
        $category = Category::find($id);
        if (!$category) return response()->json(['message' => 'Không tìm thấy'], 404);
        return response()->json($category, 200);
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100|unique:categories,name',
        ]);

        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $category = Category::create($request->all());
        return response()->json($category, 201);
    }

    public function update(Request $request, $id) {
        $category = Category::find($id);
        if (!$category) return response()->json(['message' => 'Không tìm thấy'], 404);

        $category->update($request->all());
        return response()->json($category, 200);
    }

    // Quan trọng: Logic xóa danh mục
    public function destroy($id) {
        $category = Category::find($id);
        if (!$category) return response()->json(['message' => 'Không tìm thấy'], 404);

        // Kiểm tra xem có Product nào đang dùng category_id này không
        if (Product::where('category_id', $id)->exists()) {
            return response()->json(['error' => 'Không thể xóa danh mục đang có sản phẩm'], 422);
        }

        $category->delete();
        return response()->json(null, 204); // 204 là No Content (Xóa thành công)
    }
}