@extends('layouts.admin') 

@section('content')
<div class="container-fluid mt-4">
    <h2>Danh sách sản phẩm</h2>
    
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>SKU</th>
                    <th>Tên SP</th>
                    <th>Danh mục</th>
                    <th>Giá</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->sku }}</td>
                    <td>{{ $product->name }}</td>
                    <!-- Gọi tên danh mục kèm dấu ? để chống lỗi -->
                    <td>{{ $product->category?->name }}</td> 
                    <td>{{ number_format($product->price) }} VNĐ</td>
                    <td>
                        <a href="#" class="btn btn-sm btn-primary">Sửa</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Hiển thị thanh phân trang -->
    <div class="mt-3">
        {{ $products->links() }}
    </div>
</div>
@endsection