<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — A3 Meuble</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Outfit:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="{{ asset('css/a3meuble.css') }}" rel="stylesheet">
    <style>
        body { background: var(--a3-cream); font-family: 'Outfit', sans-serif; }
        .sidebar-admin {
            min-height: 100vh;
            width: 260px;
            background: linear-gradient(180deg, var(--a3-dark), var(--a3-charcoal));
            padding: 1.5rem;
        }
        .sidebar-admin .brand-mark { margin-bottom: 0.5rem; }
        .sidebar-admin a {
            color: rgba(255,255,255,.75);
            text-decoration: none;
            padding: 0.65rem 1rem;
            display: block;
            border-radius: 10px;
            font-size: 0.95rem;
            margin-bottom: 2px;
        }
        .sidebar-admin a:hover, .sidebar-admin a.active {
            background: rgba(201, 169, 98, 0.15);
            color: var(--a3-gold-light);
        }
        .admin-main { padding: 2rem; }
        .admin-card {
            background: #fff;
            border-radius: var(--a3-radius);
            border: 1px solid var(--a3-sand);
            box-shadow: var(--a3-shadow);
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <aside class="sidebar-admin text-white">
            <a href="{{ route('home') }}" class="brand-logo text-white text-decoration-none mb-4 d-block">
                <div class="brand-mark">A3</div>
                <div class="brand-text">
                    <strong class="text-white">Meuble</strong>
                    <span>Panel Admin</span>
                </div>
            </a>
            <nav class="d-flex flex-column">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">Produk</a>
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Kategori</a>
                <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">Pesanan</a>
                <hr class="border-secondary opacity-25 my-3">
                <a href="{{ route('home') }}" target="_blank">↗ Lihat Website</a>
                <form action="{{ route('logout') }}" method="POST" class="mt-2">
                    @csrf
                    <button type="submit" class="btn btn-link text-white text-decoration-none p-0 ps-3 opacity-75">Keluar</button>
                </form>
            </nav>
        </aside>
        <main class="flex-grow-1 admin-main">
            @if(session('success'))
                <div class="alert alert-success border-0 rounded-3 shadow-sm">{{ session('success') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
