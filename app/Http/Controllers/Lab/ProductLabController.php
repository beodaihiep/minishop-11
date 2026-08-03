<?php

namespace App\Http\Controllers\Lab;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Validator;

class ProductLabController extends Controller
{
    public function index() {
        return response()->json(Product::all(), 200);
    }

    public function show($id) {
        $product = Product::find($id);
        if (!$product) return response()->json(['message' => 'Không tìm thấy'], 404);
        return response()->json($product, 200);
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:categories,id',
            'sku' => 'required|string|max:30|unique:products,sku',
            'name' => 'required|string',
            'price' => 'required|numeric|min:0',
            'qty' => 'numeric|min:0'
        ]);

        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $product = Product::create($request->all());
        return response()->json($product, 201);
    }

    public function update(Request $request, $id) {
        $product = Product::find($id);
        if (!$product) return response()->json(['message' => 'Không tìm thấy'], 404);

        $validator = Validator::make($request->all(), [
            'category_id' => 'exists:categories,id',
            'sku' => 'string|max:30|unique:products,sku,' . $id, // Bỏ qua trùng lặp với chính nó
            'price' => 'numeric|min:0',
            'qty' => 'numeric|min:0'
        ]);

        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $product->update($request->all());
        return response()->json($product, 200);
    }

    public function destroy($id) {
        $product = Product::find($id);
        if (!$product) return response()->json(['message' => 'Không tìm thấy'], 404);

        $product->delete();
        return response()->json(null, 204);
    }
}