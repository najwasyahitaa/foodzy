<header class="header-1 white-variation" id="header-sticky">
    <div class="container">
        <div class="mega-menu-wrapper">
            <div class="header-main">

                <div class="d-flex align-items-center gap-3">
                    <button class="destop-bars w-40px h-40px border-white rounded-circle d-center text-white fs-20"
                        data-bs-target="#offcanvasMenu_btn"
                        data-bs-toggle="offcanvas"
                        type="button">
                        <i class="fa-solid fa-bars"></i>
                    </button>

                    <a class="d-sm-flex d-none align-items-center gap-lg-2 gap-1 text-white"
                        href="{{ url('/menu') }}">
                        <i class="fa-solid fa-utensils"></i>
                        <span>
                            <span class="fs-10 body-font lh-1 fw-semibold text-white d-block">
                                Foodzy
                            </span>
                            <span class="fs-15 body-font fw-semibold text-white d-block">
                                Pesan Makanan
                            </span>
                        </span>
                    </a>
                </div>

                <div class="header-left">
                    <a class="d-lg-none d-flex tolly-icon-hover tolly-icon position-relative w-40px h-40px border-white rounded-circle d-center"
                        href="{{ route('cart.index') }}">
                        <img alt="keranjang"
                            src="{{ asset('assets/landing/img/icons/tolly.png') }}"
                            width="20">
                    </a>

                    <div class="logo">
                        <a class="header-logo" href="{{ route('home') }}">
                            <img alt="Foodzy"
                                src="{{ asset('assets/landing/img/logo/logo-white.png') }}">
                        </a>
                    </div>
                </div>

                <div class="d-lg-flex d-none align-items-center gap-3">

                    <a href="{{ route('home') }}"
                        class="text-white fs-14 fw-semibold">
                        Beranda
                    </a>

                    <a href="{{ route('menu') }}"
                        class="text-white fs-14 fw-semibold">
                        Menu Makanan
                    </a>

                    <a href="{{ route('cart.index') }}"
                        class="text-white fs-14 fw-semibold">
                        Keranjang
                    </a>

                    <a href="{{ route('orders.index') }}" class="text-white fs-14 fw-semibold">
                        Riwayat Pesanan
                    </a>

                    <a href="{{ route('orders.index') }}" class="text-white fs-14 fw-semibold">
                        Status Pesanan
                    </a>

                    <a href="{{ Auth::check() ? route('profile.index') : route('login') }}"
                        class="border-white tolly-icon-hover rounded-pill d-center gap-2 fw-bold text-white fs-14 h-40px px-4">
                        <i class="fa-regular fa-user"></i>
                        Profil Saya
                    </a>

                </div>

            </div>
        </div>
    </div>
</header>

<!-- Menu Mobile -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasMenu_btn">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title">Foodzy</h5>

        <button type="button"
            class="w-32px h-32px rounded d-center theme-bg text-white"
            data-bs-dismiss="offcanvas">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <div class="offcanvas-body">
        <ul class="menu-style-offcanvas d-flex flex-column gap-3">
            <li><a href="{{ route('home') }}">Beranda</a></li>
            <li><a href="{{ route('menu') }}">Menu Makanan</a></li>
            <li><a href="{{ route('cart.index') }}">Keranjang</a></li>
            <li><a href="{{ route('orders.index') }}">Riwayat Pesanan</a></li>
            <li><a href="{{ route('orders.index') }}">Status Pesanan</a></li>
            <li>
                <a href="{{ Auth::check() ? route('profile.index') : route('login') }}">
                    Profil Saya
                </a>
            </li>
        </ul>
    </div>
</div>
