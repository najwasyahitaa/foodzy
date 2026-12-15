<header class="header-1 white-variation foodzy-header" id="header-sticky">
    <div class="container">
        <div class="mega-menu-wrapper">
            <div class="header-main d-flex align-items-center justify-content-between">
                <div class="logo">
                    <a class="header-logo" href="{{ route('home') }}">
                        <img
                            alt="Foodzy"
                            src="{{ asset('assets/landing/img/logo/logo.png') }}"
                            style="width: 190px; height: auto; max-height: 65px; object-fit: contain;">
                    </a>
                </div>
                <nav class="foodzy-header-nav d-flex align-items-center gap-4">
                    <a href="{{ route('home') }}">Beranda</a>
                    <a href="{{ route('menu') }}">Menu Makanan</a>
                    <a href="{{ route('orders.index') }}">Riwayat Pesanan</a>
                    <a href="{{ route('orders.status.index') }}">Status Pesanan</a>
                </nav>
                <div class="d-flex align-items-center gap-3">
                    @if (Auth::check())
                        <a href="{{ route('profile.index') }}"
                            class="foodzy-header-profile">
                            <i class="fa-regular fa-user"></i>
                            Profil Saya
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="foodzy-header-profile">
                            <i class="fa-regular fa-user"></i>
                            Login
                        </a>
                    @endif
                    <a href="{{ route('cart.index') }}"
                        class="foodzy-header-cart"
                        title="Keranjang">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>
