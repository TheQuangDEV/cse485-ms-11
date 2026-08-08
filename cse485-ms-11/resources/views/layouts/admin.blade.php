<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Dashboard') - MiniShop</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3f4f6; margin: 0; }
        .wrapper { display: flex; min-height: 100vh; }
        nav.sidebar { width: 220px; background: #1f2937; color: #fff; padding: 16px; }
        nav.sidebar a { display: block; color: #d1d5db; text-decoration: none; padding: 8px 0; }
        nav.sidebar a.active, nav.sidebar a:hover { color: #fff; font-weight: bold; }
        main { flex: 1; padding: 24px; }
        .card { background: #fff; border-radius: 8px; padding: 16px; box-shadow: 0 1px 3px rgba(0,0,0,.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { text-align: left; padding: 8px; border-bottom: 1px solid #e5e7eb; }
        .btn { background: #2563eb; color: #fff; border: 0; padding: 8px 14px; border-radius: 6px; cursor: pointer; text-decoration: none; display: inline-block; }
        .alert-success { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 12px; }
        .alert-error { background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 6px; margin-bottom: 12px; }
        .stat-grid { display: flex; gap: 16px; margin-top: 12px; }
        .stat-card { flex: 1; background: #fff; border-radius: 8px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,.1); }
        .stat-card .num { font-size: 28px; font-weight: bold; color: #2563eb; }
        .stat-card .label { color: #6b7280; font-size: 14px; margin-top: 4px; }
    </style>
</head>
<body>
    <div class="wrapper">
        <nav class="sidebar">
            <h3>MiniShop Admin</h3>
            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('admin.products.index') }}"
               class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">Products</a>
            <a href="{{ route('admin.categories.index') }}"
               class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Categories</a>
        </nav>

        <main>
            <h2>@yield('page_heading')</h2>

            @include('partials.flash')

            @yield('content')
        </main>
    </div>
</body>
</html>
