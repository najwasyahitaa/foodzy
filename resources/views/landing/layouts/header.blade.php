<header class="header-1 white-variation" id="header-sticky">
<div class="container">
<div class="mega-menu-wrapper">
<div class="header-main">
<div class="d-flex align-items-center gap-3">
<button class="destop-bars w-40px h-40px border-white rounded-circle d-center text-white fs-20" data-bs-target="#offcanvasMenu_btn" data-bs-toggle="offcanvas" type="button">
<i class="fa-solid fa-bars"></i>
</button>
<a class="d-sm-flex d-none align-items-center gap-lg-2 gap-1 text-white" href="{{ url('/kontak') }}">
<i class="fa-solid fa-phone"></i>
<span class="">
<span class="fs-10 body-font lh-1 fw-semibold text-white d-block">Hotline Number:</span>
<span class="fs-15 body-font fw-semibold text-white d-block">+123 9888 0066</span>
</span>
</a>
</div>
<div class="header-left">
<a class="d-lg-none d-flex tolly-icon-hover tolly-icon position-relative w-40px h-40px border-white rounded-circle d-center" href="{{ url('/keranjang') }}">
<img alt="tolly-icon" src="{{ asset('assets/landing/img/icons/tolly.png') }}" width="20"/>
<span class="count-quan d-center">02</span>
</a>
<div class="logo">
<a class="header-logo" href="{{ url('/') }}">
<img alt="logo-img" src="{{ asset('assets/landing/img/logo/logo-white.png') }}"/>
</a>
</div>
</div>
<div class="d-lg-flex d-none align-items-center gap-3">
<button class="tolly-icon tolly-icon-hover position-relative w-40px h-40px border-white rounded-circle d-center" type="button">
<img alt="tolly-icon" src="{{ asset('assets/landing/img/icons/tolly.png') }}" width="20"/>
<span class="count-quan d-center">02</span>
</button>
<a class="border-white tolly-icon-hover rounded-pill d-center gap-2 fw-bold text-white fs-14 h-40px px-4" href="{{ route('login') }}">
<i class="fa-regular fa-user"></i>
                            Log In
                        </a>
</div>
</div>
</div>
</div>
</header>