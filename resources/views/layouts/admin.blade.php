<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - MiniShop Admin</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; margin: 0; min-height: 100vh; }
        .sidebar { width: 250px; background-color: #2c3e50; color: white; padding: 20px; }
        .sidebar h2 { margin-top: 0; color: #ecf0f1; }
        .sidebar a { display: block; color: #bdc3c7; text-decoration: none; padding: 10px; margin-bottom: 5px; border-radius: 4px; }
        .sidebar a:hover { background-color: #34495e; color: white; }
        /* CSS cho menu được active */
        .sidebar a.active { background-color: #3498db; color: white; font-weight: bold; }
        .content { flex: 1; padding: 20px; background-color: #f8f9fa; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 10px; text-align: left; }
        th { background-color: #ecf0f1; }
        .btn { padding: 8px 12px; background-color: #27ae60; color: white; text-decoration: none; border-radius: 4px; display: inline-block; margin-bottom: 10px; }
    </style>
</head>
<body>

    <!-- Sidebar dùng chung -->
    <div class="sidebar">
        <h2>MiniShop</h2>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Categories</a>
        <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">Products</a>
        <a href="{{ route('admin.about') }}" class="{{ request()->routeIs('admin.about') ? 'active' : '' }}">About</a>
    </div>

    <!-- Nội dung thay đổi theo từng trang -->
    <div class="content">
        <h1>@yield('page_heading')</h1>
        
        <!-- Nhúng thông báo flash -->
        @include('partials.flash')

        <!-- Chỗ trống để các trang con nhồi nội dung vào -->
        @yield('content')
    </div>

</body>
</html>