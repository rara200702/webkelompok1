<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="A3 Meuble — Koleksi furniture premium untuk hunian elegan Anda.">
    <title>@yield('title', 'Beranda') — A3 Meuble</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/a3meuble.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-a3 sticky-top">
        <div class="container">
            <a class="brand-logo" href="{{ route('home') }}">
                <div class="brand-mark">A3</div>
                <div class="brand-text">
                    <strong>Meuble</strong>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMain">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item"><a class="nav-link nav-link-a3" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-a3" href="{{ route('products.index') }}">Koleksi</a></li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-a3 position-relative" href="{{ route('cart.index') }}">
                            Keranjang
                            @if(($cartCount ?? 0) > 0)
                                <span class="cart-badge">{{ $cartCount }}</span>
                            @endif
                        </a>
                    </li>
                    @auth
                        @if(auth()->user()->isAdmin())
                            <li class="nav-item"><a class="nav-link nav-link-a3" href="{{ route('admin.dashboard') }}">Admin</a></li>
                        @else
                            <li class="nav-item"><a class="nav-link nav-link-a3" href="{{ route('account.edit') }}">{{ auth()->user()->name }}</a></li>
                        @endif
                        <li class="nav-item ms-lg-2">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-a3-outline">Keluar</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link nav-link-a3" href="{{ route('login') }}">Masuk</a></li>
                        <li class="nav-item ms-lg-1"><a class="btn btn-sm btn-a3-gold" href="{{ route('register') }}">Daftar</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    @if(session('success'))
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    @yield('content')

    <footer class="footer-a3">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <a href="{{ route('home') }}" class="brand-logo text-white text-decoration-none">
                        <div class="brand-mark">A3</div>
                        <div class="brand-text">
                            <strong class="text-white">Meuble</strong>
                        </div>
                    </a>
                    <p class="mt-3 small opacity-75">Menghadirkan furniture berkualitas dengan sentuhan desain kontemporer untuk ruang hidup yang lebih indah.</p>
                </div>
                <div class="col-lg-4">
                    <h6 class="text-uppercase letter-spacing mb-3" style="letter-spacing:0.15em;font-size:0.75rem;color:var(--a3-gold)">Tautan</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="{{ route('home') }}">Beranda</a></li>
                        <li class="mb-2"><a href="{{ route('products.index') }}">Koleksi Produk</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="text-uppercase mb-3" style="letter-spacing:0.15em;font-size:0.75rem;color:var(--a3-gold)">Kontak</h6>
                    <p class="small mb-1 opacity-75">info@a3meuble.com</p>
                    <p class="small mb-0 opacity-75">Senin – Sabtu, 09.00 – 18.00</p>
                </div>
            </div>
            <hr class="border-secondary my-4 opacity-25">
            <p class="text-center small mb-0 opacity-50">&copy; {{ date('Y') }} A3 Meuble. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
