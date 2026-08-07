@if (session('success'))
    <div style="background-color: #d4edda; color: #155724; padding: 12px 16px; margin-bottom: 20px; border: 1px solid #c3e6cb; border-radius: 6px; display: flex; align-items: center; font-size: 0.95rem;">
        <span style="font-size: 1.2rem; margin-right: 8px;">✓</span> {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div style="background-color: #f8d7da; color: #721c24; padding: 12px 16px; margin-bottom: 20px; border: 1px solid #f5c6cb; border-radius: 6px; display: flex; align-items: center; font-size: 0.95rem;">
        <span style="font-size: 1.2rem; margin-right: 8px;">⚠</span> {{ session('error') }}
    </div>
@endif