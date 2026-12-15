@extends('landing.layouts.app')
@section('title', 'Detail Menu | Foodzy')
@section('content')

    {{-- Breadcrumb --}}
    <section class="breadcrumb-section position-relative fix bg-cover" style="background-image: url('{{ asset('assets/landing/img/hero/breadcrumb-banner.jpg') }}')">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2"> Detail Menu</h2>
                <ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
                    <li> <a href="{{ route('home') }}">Beranda</a></li>
                    <li><i class="fa-solid fa-angle-right"></i></li>
                    <li> <a href="{{ route('menu') }}">Menu Makanan</a></li>
                    <li><i class="fa-solid fa-angle-right"></i>
                    </li><li>{{ $menu->name }}</li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}" alt="img"class="bread-shape-start position-absolute">
        <img src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}" alt="img" class="bread-shape-end position-absolute d-sm-block d-none">
    </section>
   
    <section class="shop-section position-relative z-1 fix section-padding pb-100">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="shop-big-details me-lg-5 wow fadeInDown" data-wow-delay="0.3s">
                        <div class="thumbSlide-big">
                            @if ($menu->image)
                                <img src="{{ \Illuminate\Support\Str::startsWith($menu->image, ['http://', 'https://']) ? $menu->image : asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="img-fluid w-100" style="width: 100%; height: 420px; object-fit: cover; object-position: center; border-radius: 8px;">
                            @else
                                <div class="text-center p-5">
                                    <i class="fa-solid fa-utensils fs-1"></i>
                                    <p class="mt-3 mb-0">Foto menu belum tersedia.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="shop-details-right">
                        <span class="fs-14 theme3-clr"> {{ $menu->category }}</span>
                        <h4 class="text-black mb-3 mt-2"> {{ $menu->name }}</h4>
                        <h5 class="theme3-clr mb-3"> Rp {{ number_format($menu->price, 0, ',', '.') }} </h5>
                        <div class="d-flex align-items-center gap-1 mb-xl-3 mb-2 fs-16"> Ketersediaan:
                            <span class="theme3-clr">Tersedia</span>
                        </div>
                        <p class="text-clr mb-30 fs-16"> {{ $menu->description ?: 'Belum ada deskripsi untuk menu ini.' }} </p>

                        @if (Auth::check())

                            <form action="{{ route('cart.add', $menu->id) }}" method="POST">
                                @csrf
                                <div class="mb-30">
                                    <label for="quantity" class="text-black mb-2 d-block"> Jumlah Pesanan</label>
                                    <input
                                        type="number"
                                        name="quantity"
                                        id="quantity"
                                        value="1"
                                        min="1"
                                        max="99"
                                        required
                                        class="form-control"
                                        style="width: 100px;">
                                </div>
                                <button type="submit" class="theme-btn h-44px">
                                    <img src="{{ asset('assets/landing/img/icons/cart.png') }}" alt="Keranjang"> Tambah ke Keranjang
                                </button>
                            </form>
                        @else
                            <p class="text-clr mb-3"> Login terlebih dahulu untuk memesan makanan.</p>
                            <form action="{{ route('login') }}" method="GET">
                                <input
                                    type="hidden"
                                    name="menu_id"
                                    value="{{ $menu->id }}">
                                <div class="mb-30">
                                    <label for="quantity" class="text-black mb-2 d-block"> Jumlah Pesanan</label>
                                    <input
                                        type="number"
                                        name="quantity"
                                        id="quantity"
                                        value="1"
                                        min="1"
                                        max="99"
                                        required
                                        class="form-control"
                                        style="width: 100px;">
                                </div>
                                <button type="submit" class="theme-btn h-44px"> Login untuk Memesan</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
