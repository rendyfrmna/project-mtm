{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masakan Tante Misna')</title>

    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    {{-- SweetAlert2 --}}
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <style>
        :root {
            --primary:   #c0392b;
            --primary-d: #962d22;
            --accent:    #f39c12;
            --light-bg:  #fdf6f0;
            --card-shadow: 0 4px 20px rgba(0,0,0,.08);
        }

        body { font-family: 'Nunito', sans-serif; background: var(--light-bg); }

        /* Navbar */
        .navbar-brand span { font-family: 'Playfair Display', serif; color: var(--primary); }
        .navbar { background: #fff !important; box-shadow: 0 2px 12px rgba(0,0,0,.07); }
        .nav-link { font-weight: 600; color: #444 !important; transition: color .2s; }
        .nav-link:hover, .nav-link.active { color: var(--primary) !important; }

        /* Buttons */
        .btn-primary   { background: var(--primary); border-color: var(--primary); font-weight: 600; }
        .btn-primary:hover { background: var(--primary-d); border-color: var(--primary-d); }
        .btn-accent    { background: var(--accent); border: none; color: #fff; font-weight: 600; }
        .btn-accent:hover { background: #e08e0b; color: #fff; }

        /* Cards */
        .card { border: none; border-radius: 14px; box-shadow: var(--card-shadow); }
        .card-menu img { height: 200px; object-fit: cover; border-radius: 14px 14px 0 0; }

        /* Badges */
        .badge-warning  { background: #fff3cd; color: #856404; }
        .badge-info     { background: #cff4fc; color: #055160; }
        .badge-success  { background: #d1e7dd; color: #0a3622; }
        .badge-danger   { background: #f8d7da; color: #842029; }
        .badge-secondary{ background: #e2e3e5; color: #41464b; }
        .badge-primary  { background: #cfe2ff; color: #084298; }

        /* Alert */
        .alert { border-radius: 10px; border: none; }

        /* Cards */
        .card {
            border: none;
            border-radius: 14px;
            box-shadow: var(--card-shadow);
        }

        .card-menu img {
            width: 100%;
            height: 250px;
            object-fit: contain;
            object-position: center;
            background: #fff;
            padding: 10px;
            border-radius: 14px 14px 0 0;
        }
        /* Page header */
        .page-header { background: linear-gradient(135deg, var(--primary) 0%, #e74c3c 100%);
                       color: #fff; padding: 2rem 0; border-radius: 0 0 24px 24px; margin-bottom: 2rem; }

        /* Section heading */
        h2.section-title { font-family: 'Playfair Display', serif; color: var(--primary); }

        /* Pagination */
        .page-link { color: var(--primary); }
        .page-item.active .page-link { background: var(--primary); border-color: var(--primary); }

        /* Sidebar admin */
        .sidebar { min-height: 100vh; background: #1a1a2e; padding-top: 1rem; }
        .sidebar .nav-link { color: rgba(255,255,255,.7) !important; padding: .65rem 1.25rem;
                              border-radius: 8px; margin: 2px 8px; font-size: .92rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active
                            { background: rgba(255,255,255,.1); color: #fff !important; }
        .sidebar .nav-link i { width: 22px; }
        .sidebar-brand { font-family: 'Playfair Display', serif; font-size: 1.2rem;
                         color: #fff; padding: 1rem 1.5rem 1.5rem; display: block;
                         border-bottom: 1px solid rgba(255,255,255,.1); margin-bottom: .5rem; }
        .sidebar-brand small { font-family: 'Nunito', sans-serif; font-size:.7rem;
                                opacity:.6; display:block; font-weight:400; }

        @media (max-width: 768px) {
            .sidebar { min-height: auto; }
        }
    </style>

    @stack('styles')
</head>
<body>

@auth
    @if(auth()->user()->role === 'user')
        {{-- ====== NAVBAR USER ====== --}}
        <nav class="navbar navbar-expand-lg sticky-top">
            <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('user.menu') }}">
                <img src="{{ asset('images/logo.png') }}"
                    alt="Logo"
                    style="width:40px;height:40px;object-fit:contain;">
                <span>Masakan Tante Misna</span>
            </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navUser">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navUser">
                    <ul class="navbar-nav me-auto ms-3">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('user.menu') ? 'active' : '' }}"
                               href="{{ route('user.menu') }}">
                                <i class="bi bi-grid-3x3-gap me-1"></i>Menu
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('user.orders.*') ? 'active' : '' }}"
                               href="{{ route('user.orders.history') }}">
                                <i class="bi bi-clock-history me-1"></i>Pesanan Saya
                            </a>
                        </li>
                    </ul>
                    <ul class="navbar-nav align-items-center gap-2">
                        {{-- Keranjang --}}
                        <li class="nav-item">
                            <a class="nav-link position-relative" href="{{ route('user.cart') }}">
                                <i class="bi bi-cart3 fs-5"></i>
                                @php $cartCount = count(session('cart', [])); @endphp
                                @if($cartCount > 0)
                                    <span class="cart-count">{{ $cartCount }}</span>
                                @endif
                            </a>
                        </li>
                        {{-- User dropdown --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-1"
                               href="#" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle fs-5"></i>
                                {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><span class="dropdown-item-text text-muted small">{{ auth()->user()->email }}</span></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    @endif
@endauth

{{-- Flash messages --}}
@if(session('success') || session('error'))
<div class="container mt-3">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
</div>
@endif

@yield('content')

{{-- Footer user --}}
@auth
@if(auth()->user()->role === 'user')
<footer class="text-center py-4 mt-5 text-muted small border-top">
    &copy; {{ date('Y') }} Masakan Tante Misna — Semua hak dilindungi.
</footer>
@endif
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Auto-dismiss alert setelah 4 detik
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(a => {
            bootstrap.Alert.getOrCreateInstance(a)?.close();
        });
    }, 4000);
</script>
@stack('scripts')
</body>
</html>
