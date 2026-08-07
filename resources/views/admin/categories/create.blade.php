@extends('layouts.admin')

@section('title', 'Thêm Danh mục mới')
@section('page_heading', 'Thêm Danh mục mới')

@section('content')
    <div style="margin-bottom: 15px;">
        <a href="{{ route('admin.categories.index') }}" style="color: #3498db; text-decoration: none; font-size: 0.9rem;">&larr; Quay lại danh sách danh mục</a>
    </div>

    <div style="background-color: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.06); max-width: 650px;">
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf

            <div class="form-group" style="margin-bottom: 20px;">
                <label for="name" style="display: block; font-weight: bold; margin-bottom: 6px; color: #2c3e50;">
                    Tên danh mục <span style="color: #e74c3c;">*</span>
                </label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    class="form-control" 
                    placeholder="Nhập tên danh mục (ví dụ: Tai nghe, Bàn phím...)" 
                    value="{{ old('name') }}"
                    required
                    style="width: 100%; padding: 10px; border: 1px solid {{ $errors->has('name') ? '#e74c3c' : '#ccc' }}; border-radius: 4px; box-sizing: border-box;"
                >
                @error('name')
                    <div style="color: #e74c3c; font-size: 0.85rem; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label for="description" style="display: block; font-weight: bold; margin-bottom: 6px; color: #2c3e50;">
                    Mô tả danh mục
                </label>
                <textarea 
                    id="description" 
                    name="description" 
                    class="form-control" 
                    rows="4" 
                    placeholder="Nhập mô tả ngắn gọn về danh mục..."
                    style="width: 100%; padding: 10px; border: 1px solid {{ $errors->has('description') ? '#e74c3c' : '#ccc' }}; border-radius: 4px; box-sizing: border-box;"
                >{{ old('description') }}</textarea>
                @error('description')
                    <div style="color: #e74c3c; font-size: 0.85rem; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-success" style="cursor: pointer; font-size: 0.95rem; padding: 10px 20px;">Lưu danh mục</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary" style="text-decoration: none; padding: 10px 20px; background-color: #95a5a6; color: white; border-radius: 4px; display: inline-block;">Hủy</a>
            </div>
        </form>
    </div>
@endsection