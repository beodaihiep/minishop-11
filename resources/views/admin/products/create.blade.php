@extends('layouts.admin')

@section('title', 'Thêm Sản phẩm mới')
@section('page_heading', 'Thêm Sản phẩm mới')

@section('content')
    <div style="margin-bottom: 15px;">
        <a href="{{ route('admin.products.index') }}" style="color: #3498db; text-decoration: none; font-size: 0.9rem;">&larr; Quay lại danh sách sản phẩm</a>
    </div>

    <div style="background-color: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.06); max-width: 700px;">
        <form action="{{ route('admin.products.store') }}" method="POST">
            @csrf

            <!-- Select Danh mục (Quan hệ belongsTo) -->
            <div class="form-group" style="margin-bottom: 20px;">
                <label for="category_id" style="display: block; font-weight: bold; margin-bottom: 6px; color: #2c3e50;">
                    Danh mục sản phẩm <span style="color: #e74c3c;">*</span>
                </label>
                <select 
                    id="category_id" 
                    name="category_id" 
                    class="form-control" 
                    required
                    style="width: 100%; padding: 10px; border: 1px solid {{ $errors->has('category_id') ? '#e74c3c' : '#ccc' }}; border-radius: 4px; box-sizing: border-box; background-color: white;"
                >
                    <option value="">-- Chọn danh mục sản phẩm --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div style="color: #e74c3c; font-size: 0.85rem; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Mã SKU -->
            <div class="form-group" style="margin-bottom: 20px;">
                <label for="sku" style="display: block; font-weight: bold; margin-bottom: 6px; color: #2c3e50;">
                    Mã SKU <span style="color: #e74c3c;">*</span>
                </label>
                <input 
                    type="text" 
                    id="sku" 
                    name="sku" 
                    class="form-control" 
                    placeholder="VD: LAPTOP-DELL-01, TN-SONY-WH1000..." 
                    value="{{ old('sku') }}"
                    required
                    style="width: 100%; padding: 10px; border: 1px solid {{ $errors->has('sku') ? '#e74c3c' : '#ccc' }}; border-radius: 4px; box-sizing: border-box;"
                >
                @error('sku')
                    <div style="color: #e74c3c; font-size: 0.85rem; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Tên sản phẩm -->
            <div class="form-group" style="margin-bottom: 20px;">
                <label for="name" style="display: block; font-weight: bold; margin-bottom: 6px; color: #2c3e50;">
                    Tên sản phẩm <span style="color: #e74c3c;">*</span>
                </label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    class="form-control" 
                    placeholder="VD: Laptop Dell XPS 13 Plus..." 
                    value="{{ old('name') }}"
                    required
                    style="width: 100%; padding: 10px; border: 1px solid {{ $errors->has('name') ? '#e74c3c' : '#ccc' }}; border-radius: 4px; box-sizing: border-box;"
                >
                @error('name')
                    <div style="color: #e74c3c; font-size: 0.85rem; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Giá và Số lượng -->
            <div style="display: flex; gap: 20px; margin-bottom: 20px;">
                <div class="form-group" style="flex: 1;">
                    <label for="price" style="display: block; font-weight: bold; margin-bottom: 6px; color: #2c3e50;">
                        Giá bán (VNĐ) <span style="color: #e74c3c;">*</span>
                    </label>
                    <input 
                        type="number" 
                        id="price" 
                        name="price" 
                        class="form-control" 
                        placeholder="VD: 15000000" 
                        min="0"
                        value="{{ old('price') }}"
                        required
                        style="width: 100%; padding: 10px; border: 1px solid {{ $errors->has('price') ? '#e74c3c' : '#ccc' }}; border-radius: 4px; box-sizing: border-box;"
                    >
                    @error('price')
                        <div style="color: #e74c3c; font-size: 0.85rem; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" style="flex: 1;">
                    <label for="qty" style="display: block; font-weight: bold; margin-bottom: 6px; color: #2c3e50;">
                        Số lượng tồn kho <span style="color: #e74c3c;">*</span>
                    </label>
                    <input 
                        type="number" 
                        id="qty" 
                        name="qty" 
                        class="form-control" 
                        placeholder="VD: 25" 
                        min="0"
                        value="{{ old('qty', 0) }}"
                        required
                        style="width: 100%; padding: 10px; border: 1px solid {{ $errors->has('qty') ? '#e74c3c' : '#ccc' }}; border-radius: 4px; box-sizing: border-box;"
                    >
                    @error('qty')
                        <div style="color: #e74c3c; font-size: 0.85rem; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Mô tả -->
            <div class="form-group" style="margin-bottom: 25px;">
                <label for="description" style="display: block; font-weight: bold; margin-bottom: 6px; color: #2c3e50;">
                    Mô tả sản phẩm
                </label>
                <textarea 
                    id="description" 
                    name="description" 
                    class="form-control" 
                    rows="3" 
                    placeholder="Mô tả thông số hoặc điểm nổi bật của sản phẩm..."
                    style="width: 100%; padding: 10px; border: 1px solid {{ $errors->has('description') ? '#e74c3c' : '#ccc' }}; border-radius: 4px; box-sizing: border-box;"
                >{{ old('description') }}</textarea>
                @error('description')
                    <div style="color: #e74c3c; font-size: 0.85rem; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-success" style="cursor: pointer; font-size: 0.95rem; padding: 10px 20px;">Lưu sản phẩm</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary" style="text-decoration: none; padding: 10px 20px; background-color: #95a5a6; color: white; border-radius: 4px; display: inline-block;">Hủy</a>
            </div>
        </form>
    </div>
@endsection