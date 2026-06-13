{{-- resources/views/layouts/admin.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin — @yield('title', 'Tante Misna')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        :root { --primary:#c0392b; --primary-d:#962d22; --accent:#f39c12; }
        body   { font-family:'Nunito',sans-serif; background:#f4f6fb; }
        .sidebar { width:250px; min-height:100vh; background:#1a1a2e;
                   position:fixed; top:0; left:0; z-index:100; overflow-y:auto; }
        .sidebar .brand { font-family:'Playfair Display',serif; color:#fff;
                          padding:1.25rem 1.5rem; border-bottom:1px solid rgba(255,255,255,.1);
                          display:block; font-size:1.1rem; text-decoration:none; }
        .sidebar .brand small { font-family:'Nunito',sans-serif; font-size:.7rem; opacity:.5; display:block; }
        .sidebar .nav-link { color:rgba(255,255,255,.65) !important; padding:.6rem 1.25rem;
                              border-radius:8px; margin:1px 10px; font-size:.9rem; font-weight:600; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active
                             { background:rgba(255,255,255,.12); color:#fff !important; }
        .sidebar .nav-link i { width:22px; }
        .sidebar .nav-section { color:rgba(255,255,255,.3); font-size:.72rem; font-weight:700;
                                 letter-spacing:.08em; text-transform:uppercase;
                                 padding:.75rem 1.5rem .25rem; }
        .main-content { margin-left:250px; padding:0; min-height:100vh; }
        .topbar { background:#fff; box-shadow:0 1px 8px rgba(0,0,0,.06);
                  padding:.75rem 1.5rem; display:flex; align-items:center;
                  justify-content:space-between; position:sticky; top:0; z-index:99; }
        .topbar .page-title { font-family:'Playfair Display',serif;
                               font-size:1.25rem; color:#222; margin:0; }
        .content-area { padding:1.5rem; }
        .stat-card { border:none; border-radius:14px; box-shadow:0 4px 20px rgba(0,0,0,.07); }
        .card { border:none; border-radius:12px; box-shadow:0 2px 12px rgba(0,0,0,.06); }
        .badge-warning  { background:#fff3cd; color:#856404; }
        .badge-info     { background:#cff4fc; color:#055160; }
        .badge-success  { background:#d1e7dd; color:#0a3622; }
        .badge-danger   { background:#f8d7da; color:#842029; }
        .badge-secondary{ background:#e2e3e5; color:#41464b; }
        .badge-primary  { background:#cfe2ff; color:#084298; }
        .btn-primary    { background:var(--primary); border-color:var(--primary); font-weight:600; }
        .btn-primary:hover { background:var(--primary-d); border-color:var(--primary-d); }
        @media(max-width:768px){
            .sidebar { transform:translateX(-100%); transition:.3s; }
            .sidebar.show { transform:translateX(0); }
            .main-content { margin-left:0; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- Sidebar --}}
<nav class="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="brand">
        Tante Misna
        <small>Panel Admin</small>
    </a>

    <div class="nav-section">Utama</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               href="{{ route('admin.dashboard') }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
    </ul>

    <div class="nav-section">Kelola</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.menu.*') ? 'active' : '' }}"
               href="{{ route('admin.menu.index') }}">
                <i class="bi bi-grid-3x3-gap"></i> Data Menu
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
               href="{{ route('admin.orders.index') }}">
                <i class="bi bi-bag-check"></i> Data Pesanan
                @php $pending = \App\Models\Order::where('status_order','pending')->count(); @endphp
                @if($pending > 0)
                    <span class="badge bg-danger ms-1">{{ $pending }}</span>
                @endif
            </a>
        </li>
    </ul>

    <div class="nav-section mt-3">Akun</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.profile') ? 'active' : '' }}"
               href="{{ route('admin.profile') }}">
                <i class="bi bi-person-circle"></i> Profil Saya
            </a>
        </li>
        <li class="nav-item">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="nav-link w-100 text-start border-0 bg-transparent">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </button>
            </form>
        </li>
    </ul>
</nav>

{{-- Main Content --}}
<div class="main-content">
    <div class="topbar">
        <h1 class="page-title">@yield('title', 'Dashboard')</h1>
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-person-circle fs-5 text-muted"></i>
            <span class="small fw-600">{{ auth()->user()->name }}</span>
        </div>
    </div>

    <div class="content-area">
        {{-- Flash messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(a => {
            bootstrap.Alert.getOrCreateInstance(a)?.close();
        });
    }, 4000);
</script>
@stack('scripts')
</body>
</html>
