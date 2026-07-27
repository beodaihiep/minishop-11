<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Sản phẩm - MiniShop</title>
</head>
<body>
    <h1>Quản lý Sản phẩm</h1>
    <p>Chào mừng đến với trang quản lý chi tiết sản phẩm.</p>
    
    <!-- Nội dung tạm thời -->
    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên sản phẩm</th>
                <th>Trạng thái</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Sản phẩm mẫu A</td>
                <td>Còn hàng</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Sản phẩm mẫu B</td>
                <td>Hết hàng</td>
            </tr>
        </tbody>
    </table>

    <br>
    <hr>
    <!-- Link quay lại Dashboard sử dụng Named Route -->
    <a href="{{ route('admin.dashboard') }}">⬅ Quay lại Dashboard</a>
</body>
</html>