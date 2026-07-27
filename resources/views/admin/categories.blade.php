<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Danh mục - MiniShop</title>
</head>
<body>
    <h1>Quản lý Danh mục</h1>
    <p>Chào mừng đến với trang quản lý danh mục sản phẩm.</p>
    
    <!-- Nội dung tạm thời -->
    <ul>
        <li>Danh mục 1: Điện thoại</li>
        <li>Danh mục 2: Laptop</li>
        <li>Danh mục 3: Phụ kiện</li>
    </ul>

    <hr>
    <!-- Link quay lại Dashboard sử dụng Named Route -->
    <a href="{{ route('admin.dashboard') }}">⬅ Quay lại Dashboard</a>
</body>
</html>