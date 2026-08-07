@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_heading', 'Bảng điều khiển')

@section('content')
    <div style="margin-bottom: 25px;">
        <p style="color: #666; font-size: 1.05rem; margin: 0 0 20px 0;">Chào mừng bạn đến với trang quản trị <strong>MiniShop</strong>. Dưới đây là dữ liệu thống kê thời gian thực từ hệ thống.</p>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px;">
            <!-- Card Categories -->
            <div style="background: white; border-radius: 8px; padding: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.06); border-left: 4px solid #3498db;">
                <div style="color: #7f8c8d; font-size: 0.9rem; text-transform: uppercase; font-weight: bold; margin-bottom: 8px;">Tổng số danh mục</div>
                <div style="font-size: 2rem; font-weight: bold; color: #2c3e50;">{{ $stats['categories'] ?? 0 }}</div>
                <div style="margin-top: 10px;">
                    <a href="{{ route('admin.categories.index') }}" style="color: #3498db; text-decoration: none; font-size: 0.85rem; font-weight: bold;">Xem danh mục &rarr;</a>
                </div>
            </div>

            <!-- Card Products -->
            <div style="background: white; border-radius: 8px; padding: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.06); border-left: 4px solid #2ecc71;">
                <div style="color: #7f8c8d; font-size: 0.9rem; text-transform: uppercase; font-weight: bold; margin-bottom: 8px;">Tổng số sản phẩm</div>
                <div style="font-size: 2rem; font-weight: bold; color: #2c3e50;">{{ $stats['products'] ?? 0 }}</div>
                <div style="margin-top: 10px;">
                    <a href="{{ route('admin.products.index') }}" style="color: #2ecc71; text-decoration: none; font-size: 0.85rem; font-weight: bold;">Xem sản phẩm &rarr;</a>
                </div>
            </div>

            <!-- Card Inventory Value -->
            <div style="background: white; border-radius: 8px; padding: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.06); border-left: 4px solid #e67e22;">
                <div style="color: #7f8c8d; font-size: 0.9rem; text-transform: uppercase; font-weight: bold; margin-bottom: 8px;">Giá trị tồn kho</div>
                <div style="font-size: 2rem; font-weight: bold; color: #2c3e50;">{{ number_format($stats['inventory_value'] ?? 0) }} <span style="font-size: 1.1rem; color: #7f8c8d; font-weight: normal;">VNĐ</span></div>
                <div style="margin-top: 10px; color: #95a5a6; font-size: 0.85rem;">
                    (Tính bằng: Tổng Σ price * qty)
                </div>
            </div>
        </div>
    </div>
@endsection