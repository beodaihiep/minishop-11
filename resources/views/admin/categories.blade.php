@extends('layouts.admin')

@section('title', 'Categories')
@section('page_heading', 'Quản lý Danh mục')

@section('content')
    <!-- Nút thêm mới chuyển hướng đến route create -->
    <a href="{{ route('admin.categories.create') }}" class="btn">Thêm mới</a>
    
    <div style="background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-top: 15px;">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- fake data P07; thay Eloquent P09–11 -->
                <tr>
                    <td>1</td>
                    <td>Laptop</td>
                    <td>Máy tính xách tay các loại</td>
                    <td>
                        <a href="#" style="color: blue; text-decoration: none;">Sửa</a> | 
                        <a href="#" style="color: red; text-decoration: none;">Xóa</a>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Điện thoại</td>
                    <td>Smartphone chính hãng</td>
                    <td>
                        <a href="#" style="color: blue; text-decoration: none;">Sửa</a> | 
                        <a href="#" style="color: red; text-decoration: none;">Xóa</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection