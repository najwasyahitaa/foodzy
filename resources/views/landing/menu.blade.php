
@extends('landing.layouts.app')

@section('title', 'Menu Makanan | Foodzy')

@section('content')

{{-- BREADCRUMB --}}
<section class="breadcrumb-section position-relative fix bg-cover"
    style="background-image: url('{{ asset('assets/landing/img/hero/breadcrumb-banner.jpg') }}')">

    <div class="container">
        <div class="breadcrumb-content">
            <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                Menu Foodzy
            </h2>

            <ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
                <li>
                    <a href="{{ route('home') }}">Beranda</a>
                </li>
                <li>
                    <i class="fa-solid fa-angle-right"></i>
                </li>
                <li>Menu Makanan</li>
            </ul>
        </div>
    </div>

    <img class="bread-shape-start position-absolute"
        src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}"
        alt="">

    <img class="bread-shape-end position-absolute d-sm-block d-none"
        src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}"
        alt="">
</section>

{{-- DAFTAR MENU --}}
<section class="shop-section position-relative z-1 fix section-padding">
    <div class="container">

        <div class="row g-4">

            {{-- FILTER KATEGORI --}}
            <div class="col-lg-3">
                <div class="shop-category cmn-shadow-shop mb-3">

                    <h4 class="mb-3">Kategori Menu</h4>

                    <div class="d-flex flex-column gap-3">

                        <a href="{{ route('menu') }}"
                            class="d-flex justify-content-between border-bottom pb-3">
                            <span>Semua Menu</span>
                        </a>

                        @foreach ($categories as $item)
                            <a href="{{ route('menu', ['category' => $item]) }}"
                                class="d-flex justify-content-between border-bottom pb-3">
                                <span>{{ $item }}</span>
                            </a>
                        @endforeach

                    </div>
                </div>
            </div>

            {{-- DAFTAR PRODUK --}}
            <div class="col-lg-9">

                {{-- PENCARIAN MENU --}}
                <div class="shop-filter-area border rounded-2 py-3 px-3 mb-4">

                    <form action="{{ route('menu') }}" method="GET"
                        class="d-flex flex-wrap gap-2">

                        <input
                            type="search"
                            name="search"
                            class="form-control flex-grow-1"
                            placeholder="Cari makanan atau minuman..."
                            value="{{ request('search') }}">

                        @if (request('category'))
                            <input
                                type="hidden"
                                name="category"
                                value="{{ request('category') }}">
                        @endif

                        <button type="submit" class="theme-btn">
                            Cari Menu
                        </button>

                    </form>
                </div>

                {{-- INFORMASI JUMLAH MENU --}}
                <div class="d-flex justify-content-between align-items-center mb-4">

                    <h4 class="mb-0">Daftar Menu Foodzy</h4>

                    <span class="text-clr">
                        {{ $menus->total() }} menu tersedia
                    </span>

                </div>

                {{-- KARTU MENU --}}
                <div class="row g-4">

                    @forelse ($menus as $menu)

                        <div class="col-sm-6 col-xl-4">

                            <div class="restaurant-card position-relative border card-scale h-100 rounded-12">

                                {{-- GAMBAR MENU --}}
                                <div class="thumb rounded-top-3 d-block position-relative">

                                    @if ($menu->image)

                                        @if (\Illuminate\Support\Str::startsWith($menu->image, ['http://', 'https://']))

                                            <img
                                                src="{{ $menu->image }}"
                                                alt="{{ $menu->name }}"
                                                class="w-100">

                                        @else

                                            <img
                                                src="{{ asset('storage/' . $menu->image) }}"
                                                alt="{{ $menu->name }}"
                                                class="w-100">

                                        @endif

                                    @else

                                        <img
                                            src="{{ asset('assets/landing/img/inner/shop-grilled1.jpg') }}"
                                            alt="{{ $menu->name }}"
                                            class="w-100">

                                    @endif

                                </div>

                                {{-- INFORMASI MENU --}}
                                <div class="cont py-3 px-3">

                                    <span class="fs-14 text-clr">
                                        {{ $menu->category }}
                                    </span>

                                    <h5 class="mt-2 mb-2">
                                        {{ $menu->name }}
                                    </h5>

                                    <p class="text-clr fs-14 mb-3">
                                        {{ \Illuminate\Support\Str::limit($menu->description, 70) }}
                                    </p>

                                    <div class="d-flex justify-content-between align-items-center">

                                        <strong class="theme3-clr">
                                            Rp{{ number_format($menu->price, 0, ',', '.') }}
                                        </strong>

                                        <a href="{{ route('menu.detail', $menu->id) }}"
                                            class="theme-btn py-2 px-3">
                                            Detail
                                        </a>

                                    </div>

                                </div>
                            </div>

                        </div>

                    @empty

                        <div class="col-12 text-center py-5">

                            <h5>Menu belum tersedia</h5>

                            <p class="text-clr">
                                Coba kata pencarian atau kategori lainnya.
                            </p>

                        </div>

                    @endforelse

                </div>

                {{-- PAGINATION --}}
                @if ($menus->hasPages())
                    <div class="mt-4">
                        {{ $menus->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</section>

@endsection
