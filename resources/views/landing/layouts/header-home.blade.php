<header class="header-1 white-variation" id="header-sticky">
    <div class="container">
        <div class="mega-menu-wrapper">
            <div class="header-main d-flex align-items-center justify-content-between position-relative">

                {{-- Kiri: Tombol Hamburger --}}
                <div class="d-flex align-items-center">

                    <button
                        class="destop-bars w-40px h-40px border-white rounded-circle d-center text-white fs-20"
                        data-bs-target="#offcanvasMenu_btn"
                        data-bs-toggle="offcanvas"
                        type="button">
                        <i class="fa-solid fa-bars"></i>
                    </button>

                </div>

                {{-- Tengah: Logo Foodzy --}}
                <div class="position-absolute top-50 start-50 translate-middle">

                    <a href="{{ route('home') }}" class="d-flex align-items-center">
                        <img
                            src="{{ asset('assets/landing/img/logo/logo.png') }}"
                            alt="Foodzy"
                            style="width: 190px; height: auto; max-height: 65px; object-fit: contain;">
                    </a>

                </div>

                {{-- Kanan: Keranjang dan Login --}}
                <div class="d-flex align-items-center gap-3">

                    {{-- Keranjang --}}
                    <a href="{{ route('cart.index') }}"
                        class="border-white rounded-circle d-center w-40px h-40px text-white fs-18"
                        title="Keranjang">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </a>

                    {{-- Login / Profil --}}
                    @if (Auth::check())

                        <a href="{{ route('profile.index') }}"
                            class="border-white tolly-icon-hover rounded-pill d-center gap-2 fw-bold text-white fs-14 h-40px px-4">
                            <i class="fa-regular fa-user"></i>
                            Profil Saya
                        </a>

                    @else

                        <a href="{{ route('login') }}"
                            class="border-white tolly-icon-hover rounded-pill d-center gap-2 fw-bold text-white fs-14 h-40px px-4">
                            <i class="fa-solid fa-right-to-bracket"></i>
                            Login
                        </a>

                    @endif

                </div>

            </div>
        </div>
    </div>
</header>


{{-- Sidebar Khusus Beranda --}}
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

            <li>
                <a href="{{ route('home') }}">Beranda</a>
            </li>

            <li>
                <a href="{{ route('menu') }}">Menu Makanan</a>
            </li>

            <li>
                <a href="{{ route('cart.index') }}">Keranjang</a>
            </li>

            <li>
                <a href="{{ route('orders.index') }}">Riwayat Pesanan</a>
            </li>

            <li>
                <a href="{{ route('orders.index') }}">Status Pesanan</a>
            </li>

            <li>
                <a href="{{ Auth::check() ? route('profile.index') : route('login') }}">
                    Profil Saya
                </a>
            </li>

        </ul>

    </div>
</div>
