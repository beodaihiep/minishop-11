@extends('layouts.admin')

@section('title', 'Products')
@section('page_heading', 'Quản lý Sản phẩm')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <p style="margin: 0; color: #666;">Danh sách toàn bộ sản phẩm trong hệ thống (phân trang 10 sản phẩm/trang).</p>
        <a href="{{ route('admin.products.create') }}" class="btn btn-success">+ Thêm sản phẩm</a>
    </div>

    <div style="background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.06);">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 50px;">ID</th>
                    <th style="width: 120px;">SKU</th>
                    <th>Tên sản phẩm</th>
                    <th>Danh mục</th>
                    <th style="width: 140px; text-align: right;">Đơn giá</th>
                    <th style="width: 90px; text-align: center;">Tồn kho</th>
                    <th style="width: 120px; text-align: center;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td><code style="background: #f1f2f6; padding: 2px 6px; border-radius: 3px; color: #e74c3c;">{{ $product->sku }}</code></td>
                        <td><strong>{{ $product->name }}</strong></td>
                        <td>
                            @if($product->category)
                                <span class="badge badge-info">{{ $product->category->name }}</span>
                            @else
                                <span style="color: #95a5a6; font-style: italic;">Chưa phân loại</span>
                            @endif
                        </td>
                        <td style="text-align: right; font-weight: bold; color: #2c3e50;">
                            {{ number_format($product->price) }} VNĐ
                        </td>
                        <td style="text-align: center;">
                            <span class="badge {{ $product->qty > 0 ? 'badge-success' : 'badge-danger' }}">
                                {{ $product->qty }}
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <a href="#" style="color: #3498db; text-decoration: none; margin-right: 8px;">Sửa</a>
                            <span style="color: #ccc;">|</span>
                            <a href="#" style="color: #e74c3c; text-decoration: none; margin-left: 8px;">Xóa</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: #888; padding: 30px;">
                            Chưa có sản phẩm nào trong hệ thống. Hãy nhấn <strong>+ Thêm sản phẩm</strong>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Thanh phân trang -->
        <div style="margin-top: 20px;">
            {{ $products->links() }}
        </div>
    </div>
@endsection