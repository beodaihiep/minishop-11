<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
</head>
<body>
    <h1>Trang Quản Trị - Dashboard</h1>
    
    <h2>Thống kê hệ thống:</h2>
    <ul>
        <li>Số danh mục: {{ $stats['categories'] }}</li>
        <li>Số sản phẩm: {{ $stats['products'] }}</li>
        <li>Tổng doanh thu: {{ number_format($stats['inventory_value']) }} VNĐ</li>
    </ul>
    
    <hr>
    
    <!-- Tạo link điều hướng bằng Named Route -->
    <a href="{{ route('admin.categories.index') }}">Quản lý Danh mục</a> |
    <a href="{{ route('admin.products.index') }}">Quản lý Sản phẩm</a> |
    <a href="{{ route('admin.about') }}">Giới thiệu</a>
</body>
</html>