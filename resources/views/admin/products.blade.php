@extends('layouts.admin')

@section('title', 'Products')
@section('page_heading', 'Quản lý Sản phẩm')

@section('content')
    <!-- Nút thêm mới chuyển hướng đến route create -->
    <a href="{{ route('admin.products.create') }}" class="btn">Thêm mới</a>
    
    <div style="background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-top: 15px;">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- fake data P07; thay Eloquent P09–11 -->
                <tr>
                    <td>1</td>
                    <td>MacBook Pro 16 inch</td>
                    <td>Laptop</td>
                    <td>55,000,000 VNĐ</td>
                    <td>
                        <a href="#" style="color: blue; text-decoration: none;">Sửa</a> | 
                        <a href="#" style="color: red; text-decoration: none;">Xóa</a>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>iPhone 15 Pro Max 256GB</td>
                    <td>Điện thoại</td>
                    <td>29,500,000 VNĐ</td>
                    <td>
                        <a href="#" style="color: blue; text-decoration: none;">Sửa</a> | 
                        <a href="#" style="color: red; text-decoration: none;">Xóa</a>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Samsung Galaxy S24 Ultra</td>
                    <td>Điện thoại</td>
                    <td>31,000,000 VNĐ</td>
                    <td>
                        <a href="#" style="color: blue; text-decoration: none;">Sửa</a> | 
                        <a href="#" style="color: red; text-decoration: none;">Xóa</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection