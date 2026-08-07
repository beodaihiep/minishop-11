@extends('layouts.admin')

@section('title', 'Categories')
@section('page_heading', 'Quản lý Danh mục')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <p style="margin: 0; color: #666;">Danh sách toàn bộ danh mục sản phẩm trong hệ thống.</p>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-success">+ Thêm danh mục mới</a>
    </div>
    
    <div style="background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.06);">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 60px;">ID</th>
                    <th>Tên danh mục</th>
                    <th>Mô tả</th>
                    <th style="width: 140px; text-align: center;">Số sản phẩm</th>
                    <th style="width: 120px; text-align: center;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td><strong>{{ $category->name }}</strong></td>
                        <td>{{ $category->description ?? '—' }}</td>
                        <td style="text-align: center;">
                            <span class="badge badge-info">{{ $category->products_count }} sản phẩm</span>
                        </td>
                        <td style="text-align: center;">
                            <a href="#" style="color: #3498db; text-decoration: none; margin-right: 8px;">Sửa</a>
                            <span style="color: #ccc;">|</span>
                            <a href="#" style="color: #e74c3c; text-decoration: none; margin-left: 8px;">Xóa</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #888; padding: 30px;">
                            Chưa có danh mục nào trong hệ thống. Hãy nhấn <strong>+ Thêm danh mục mới</strong>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection