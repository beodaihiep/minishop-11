@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_heading', 'Bảng điều khiển')

@section('content')
    <div style="background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <p>Chào mừng bạn đến với trang quản trị MiniShop.</p>
        
        <h3>Thống kê tổng quan</h3>
        <ul>
            <!-- Biến $stats được truyền từ DashboardController ở Phiếu 06 -->
            <li>Tổng số sản phẩm: <strong>{{ $stats['products_count'] ?? 0 }}</strong></li>
            <li>Tổng số danh mục: <strong>{{ $stats['categories_count'] ?? 0 }}</strong></li>
        </ul>
    </div>
@endsection