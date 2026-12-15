<header class="header-1 white-variation" id="header-sticky">
    <div class="container">
        <div class="mega-menu-wrapper">
            <div class="header-main d-flex align-items-center justify-content-between">
                <div class="logo">
                    <a class="header-logo" href="{{ route('home') }}">
                        <img
                            alt="Foodzy"
                            src="{{ asset('assets/landing/img/logo/logo.png') }}"
                            style="width: 190px; height: auto; max-height: 65px; object-fit: contain; image-rendering: auto;">
                    </a>
                </div>
                <nav class="d-flex align-items-center gap-4">
                    <a href="{{ route('home') }}"
                        class="text-white fs-16 fw-semibold">
                        Beranda
                    </a>
                    <a href="{{ route('menu') }}"
                        class="text-white fs-16 fw-semibold">
                        Menu Makanan
                    </a>
                    <a href="{{ route('orders.index') }}"
                        class="text-white fs-16 fw-semibold">
                        Riwayat Pesanan
                    </a>
                    <a href="{{ route('orders.status.index') }}"
                        class="text-white fs-16 fw-semibold">
                        Status Pesanan
                    </a>
                </nav>
                <div class="d-flex align-items-center gap-3">
                    @if (Auth::check())
                        <a href="{{ route('profile.index') }}"
                            class="bg-white rounded-pill d-center gap-2 fw-bold fs-14 h-40px px-4"
                            style="color: #ff5700;">
                            <i class="fa-regular fa-user"></i>
                            Profil Saya
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="bg-white rounded-pill d-center gap-2 fw-bold fs-14 h-40px px-4"
                            style="color: #ff5700;">
                            <i class="fa-regular fa-user"></i>
                            Login
                        </a>
                    @endif
                    <a href="{{ route('cart.index') }}"
                        class="position-relative bg-white rounded-circle d-center w-40px h-40px"
                        title="Keranjang"
                        style="color: #ff5700;">
                        <i class="fa-solid fa-cart-shopping fs-18"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>
