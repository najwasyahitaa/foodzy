<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Foodzy - Sistem Pesan Antar Makanan')</title>
    
    <!-- CSS Bootstrap & Font Awesome (atau ganti dengan asset('sego/css/style.css')) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #FBFBFB; }
        .sidebar { width: 250px; min-height: 100vh; background: #fff; border-right: 1px solid #F0F0F5; position: fixed; }
        .main-content { margin-left: 250px; width: calc(100% - 250px); }
        .brand-accent { color: #FF6D4D; }
        .btn-foodzy { background-color: #FF6D4D; color: #fff; border: none; }
        .btn-foodzy:hover { background-color: #e55b3c; color: #fff; }
        .nav-link-foodzy { color: #6c757d; padding: 12px 20px; border-radius: 10px; display: flex; align-items: center; gap: 12px; text-decoration: none; font-weight: 500; }
        .nav-link-foodzy:hover, .nav-link-foodzy.active { background-color: #fff0ec; color: #FF6D4D; font-weight: 600; }
        @media (max-width: 768px) {
            .sidebar { width: 70px; }
            .sidebar span { display: none; }
            .main-content { margin-left: 70px; width: calc(100% - 70px); }
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar p-3 d-flex flex-column">
        <a href="{{ route('foodzy.index') }}" class="d-flex align-items-center gap-2 text-decoration-none text-dark px-2 pb-3 mb-3 border-bottom">
            <i class="fas fa-utensils fs-4 brand-accent"></i>
            <span class="fs-4 fw-bold">Foodzy</span>
        </a>

        <ul class="nav flex-column gap-2">
            <li class="nav-item">
                <a href="{{ route('foodzy.index') }}" class="nav-link-foodzy {{ request()->routeIs('foodzy.index') ? 'active' : '' }}">
                    <i class="fas fa-th-large"></i>
                    <span>Daftar Menu</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('foodzy.orders') }}" class="nav-link-foodzy {{ request()->routeIs('foodzy.orders') ? 'active' : '' }}">
                    <i class="fas fa-receipt"></i>
                    <span>Riwayat Pesanan</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('menu.index') }}" class="nav-link-foodzy {{ request()->routeIs('menu.index') ? 'active' : '' }}">
                   <i class="fas fa-utensils"></i>
                   <span>Kelola Menu</span>
                </a>
           </li>
        </ul>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="main-content">
        <!-- Header / Topbar -->
        <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center sticky-top">
            <h5 class="mb-0 fw-bold">@yield('page_title', 'Dashboard')</h5>
            
            <form action="{{ route('foodzy.index') }}" method="GET" class="d-flex" style="width: 300px;">
                <input type="text" name="search" class="form-control form-control-sm me-2" placeholder="Cari makanan..." value="{{ request('search') }}">
                <button class="btn btn-sm btn-foodzy" type="submit"><i class="fas fa-search"></i></button>
            </form>
        </header>

        <!-- Area Konten Halaman -->
        <main class="p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>