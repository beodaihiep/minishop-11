<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - MiniShop Admin</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; display: flex; margin: 0; min-height: 100vh; background-color: #f4f6f9; color: #333; }
        .sidebar { width: 250px; background-color: #2c3e50; color: white; padding: 20px; flex-shrink: 0; }
        .sidebar h2 { margin-top: 0; color: #ecf0f1; font-size: 1.4rem; padding-bottom: 15px; border-bottom: 1px solid #3d566e; }
        .sidebar a { display: block; color: #bdc3c7; text-decoration: none; padding: 12px 15px; margin-bottom: 6px; border-radius: 6px; font-size: 0.95rem; transition: all 0.2s; }
        .sidebar a:hover { background-color: #34495e; color: white; transform: translateX(3px); }
        /* CSS cho menu được active */
        .sidebar a.active { background-color: #3498db; color: white; font-weight: bold; }
        .content { flex: 1; padding: 30px; overflow-y: auto; }
        h1 { margin-top: 0; margin-bottom: 20px; font-size: 1.7rem; color: #2c3e50; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; background: white; }
        table, th, td { border: 1px solid #e9ecef; }
        th, td { padding: 12px 15px; text-align: left; }
        th { background-color: #f8f9fa; font-weight: 600; color: #495057; }
        tr:hover { background-color: #f8fafc; }
        .btn { padding: 9px 16px; border: none; text-decoration: none; border-radius: 5px; display: inline-block; font-weight: 500; font-size: 0.9rem; cursor: pointer; transition: background-color 0.2s; }
        .btn-success { background-color: #27ae60; color: white; }
        .btn-success:hover { background-color: #219653; }
        .btn-primary { background-color: #3498db; color: white; }
        .btn-primary:hover { background-color: #2980b9; }
        .btn-secondary { background-color: #95a5a6; color: white; }
        .btn-secondary:hover { background-color: #7f8c8d; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600; }
        .badge-info { background-color: #e1f0fa; color: #2980b9; }
        .badge-success { background-color: #e8f8f0; color: #27ae60; }
        .badge-danger { background-color: #fdeeee; color: #e74c3c; }
        /* Phân trang Laravel mặc định */
        nav[role="navigation"] { display: flex; justify-content: space-between; align-items: center; }
        nav[role="navigation"] svg { width: 20px; height: 20px; }
        nav[role="navigation"] div:first-child p { margin: 0; color: #666; font-size: 0.9rem; }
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