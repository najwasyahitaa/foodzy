
@extends('landing.layouts.app')

@section('title', 'Beranda | Foodzy')

@section('content')

<style>
    /* ==============================
       HERO FOODZY
    ============================== */
    .foodzy-hero {
        position: relative;
        background-position: center;
        background-size: cover;
        background-repeat: no-repeat;
    }

    .foodzy-hero .hero-content1 {
        padding-top: 100px;
        padding-bottom: 90px;
    }

    .foodzy-search {
        max-width: 750px;
        width: 100%;
    }

    /* KATEGORI HERO */
    .foodzy-hero-categories {
        width: 100%;
        max-width: 650px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 30px;
        align-items: start;
        justify-content: center;
    }

    .foodzy-hero-category {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 12px;
    }

    .foodzy-category-icon {
        width: 110px;
        height: 110px;
        object-fit: cover;
        object-position: center;
        border-radius: 50%;
        padding: 7px;
        background: #fff;
        display: block;
    }

    .foodzy-hero-category h6 {
        width: 100%;
        min-height: 48px;
        margin: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        line-height: 1.4;
        font-size: 17px;
        font-weight: 600;
    }

    .foodzy-hero-category h6 a {
        color: #fff;
        text-decoration: none;
    }

    /* ==============================
       PILIHAN KATEGORI
    ============================== */
    .foodzy-category-card {
        position: relative;
        min-height: 300px;
        height: 100%;
        display: flex;
        align-items: center;
        overflow: hidden;
        border-radius: 18px;
        background-position: center;
        background-size: cover;
        background-repeat: no-repeat;
        transition: transform .3s ease;
    }

    .foodzy-category-card:hover {
        transform: translateY(-5px);
    }

    .foodzy-category-card::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(
            90deg,
            rgba(0, 0, 0, .78),
            rgba(0, 0, 0, .30)
        );
    }

    .foodzy-category-card .cont {
        position: relative;
        z-index: 1;
        width: 100%;
        padding: 15px !important;
    }

    .foodzy-category-card h3,
    .foodzy-category-card p,
    .foodzy-category-card span {
        color: #fff !important;
        text-shadow: 0 1px 3px rgba(0, 0, 0, .5);
    }

    .foodzy-category-card h3 {
        line-height: 1.2;
    }

    .foodzy-category-card p {
        font-size: 15px;
        line-height: 1.6;
    }

    /* ==============================
       MENU FOODZY
    ============================== */
    .foodzy-menu-card {
        height: 100%;
        overflow: hidden;
        border: 1px solid #eeeeee;
        border-radius: 14px;
        background: #ffffff;
        display: flex;
        flex-direction: column;
        transition: transform .3s ease, box-shadow .3s ease;
    }

    .foodzy-menu-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, .09);
    }

    .foodzy-menu-image-wrap {
        width: 100%;
        height: 190px;
        overflow: hidden;
        background: #f5f5f5;
        flex-shrink: 0;
    }

    .foodzy-menu-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
        transition: transform .4s ease;
    }

    .foodzy-menu-card:hover .foodzy-menu-image {
        transform: scale(1.05);
    }

    .foodzy-menu-content {
        display: flex;
        flex-direction: column;
        flex: 1;
        padding: 18px;
    }

    .foodzy-menu-description {
        min-height: 44px;
        line-height: 1.5;
    }

    .foodzy-price {
        color: #f58220;
    }

    /* ==============================
       KENAPA MEMILIH FOODZY
    ============================== */
    .foodzy-info-card {
        height: 100%;
        overflow: hidden;
        border-radius: 14px;
        background: #ffffff;
        border: 1px solid #eeeeee;
        display: flex;
        flex-direction: column;
    }

    .foodzy-info-image {
        width: 100%;
        height: 210px;
        object-fit: cover;
        object-position: center;
        display: block;
    }

    .foodzy-info-card .cont {
        flex: 1;
        padding: 22px;
    }

    .foodzy-info-card .cont h5 {
        color: #222;
        font-weight: 600;
        line-height: 1.4;
    }

    .foodzy-info-card .cont p {
        color: #777;
        font-size: 15px;
        line-height: 1.7;
        margin-bottom: 0;
    }

    /* ==============================
       RESPONSIVE
    ============================== */
    @media (max-width: 767px) {
        .foodzy-hero .hero-content1 {
            padding-top: 70px;
            padding-bottom: 65px;
        }

        .foodzy-hero-categories {
            gap: 12px;
        }

        .foodzy-category-icon {
            width: 82px;
            height: 82px;
        }

        .foodzy-hero-category h6 {
            font-size: 13px;
            min-height: 42px;
        }

        .foodzy-category-card {
            min-height: 260px;
        }

        .foodzy-menu-image-wrap {
            height: 170px;
        }

        .foodzy-info-image {
            height: 170px;
        }
    }
</style>


{{-- ==============================
     HERO SECTION
============================== --}}
<section class="hero-section fix hero-style1 bg-cover foodzy-hero"
    style="background-image: url('{{ asset('assets/landing/img/home-1/element/hero-bg1.jpg') }}');">

    <div class="container">
        <div class="hero-content1 z-1 text-center">

            <p class="fs-20 mb-lg-3 mb-2 text-white heading-font-bhalo">
                Selamat Datang di Foodzy
            </p>

            <h2 class="mb-sm-4 mb-3 text-white heading-font-bhalo">
                Pesan Makanan Favoritmu.
                <br>
                Cepat dan Mudah!
            </h2>

            {{-- PENCARIAN MENU --}}
            <div class="search-adjust1 bg-white rounded-pill d-flex align-items-center justify-content-between gap-2 foodzy-search mx-auto p-2 mb-md-5 mb-4">

                <form action="{{ route('menu') }}"
                    method="GET"
                    class="gap-2 d-flex align-items-center bg-white rounded-pill ps-3 flex-grow-1">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input
                        class="fs-14 w-100 py-2 px-2 border-0"
                        type="search"
                        name="search"
                        placeholder="Cari makanan atau minuman..."
                        value="{{ request('search') }}">

                    <button class="theme-btn py-2 px-3 fw-500 text-capitalize d-center gap-2 rounded-pill"
                        type="submit">
                        <i class="fa-solid fa-magnifying-glass fs-14"></i>
                        <span class="fs-16 fw-semibold text-white">Cari</span>
                    </button>

                </form>
            </div>

            {{-- KATEGORI FOODZY --}}
            <div class="foodzy-hero-categories pt-3">

                {{-- MAKANAN --}}
                <div class="foodzy-hero-category">
                    <a href="{{ route('menu') }}?category=Makanan">
                        <img
                            src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=300"
                            alt="Kategori Makanan"
                            class="foodzy-category-icon">
                    </a>

                    <h6>
                        <a href="{{ route('menu') }}?category=Makanan">
                            Makanan
                        </a>
                    </h6>
                </div>

                {{-- MINUMAN --}}
                <div class="foodzy-hero-category">
                    <a href="{{ route('menu') }}?category=Minuman">
                        <img
                            src="https://images.unsplash.com/photo-1544145945-f90425340c7e?w=300"
                            alt="Kategori Minuman"
                            class="foodzy-category-icon">
                    </a>

                    <h6>
                        <a href="{{ route('menu') }}?category=Minuman">
                            Minuman
                        </a>
                    </h6>
                </div>

                {{-- CEMILAN DAN DESSERT --}}
                <div class="foodzy-hero-category">
                    <a href="{{ route('menu') }}?category=Cemilan%20%26%20Dessert">
                        <img
                            src="https://images.unsplash.com/photo-1488477181946-6428a0291777?w=300"
                            alt="Kategori Cemilan dan Dessert"
                            class="foodzy-category-icon">
                    </a>

                    <h6>
                        <a href="{{ route('menu') }}?category=Cemilan%20%26%20Dessert">
                            Cemilan & Dessert
                        </a>
                    </h6>
                </div>

            </div>

        </div>
    </div>

    <img alt="Foodzy"
        class="hero1-shape-start position-absolute"
        src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}">

    <img alt="Foodzy"
        class="hero1-shape-end position-absolute d-sm-block d-none"
        src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}">

</section>
{{-- HERO SECTION END --}}


{{-- ==============================
     PILIHAN KATEGORI FOODZY
============================== --}}
<section class="offer-section position-relative pt-80 pb-80 fix">

    <div class="container">

        <div class="section-title-style1 mb-30">
            <div class="d-flex flex-column gap-2">
                <h3 class="text-black fs-30 lh-1 fw-semibold">
                    Pilihan Kategori Foodzy
                </h3>
                <span class="w-32px section-badge1"></span>
            </div>
        </div>

        <div class="row g-4">

            {{-- MAKANAN --}}
            <div class="col-sm-6 col-lg-4">
                <a href="{{ route('menu') }}?category=Makanan">
                    <div class="foodzy-category-card p-4"
                        style="background-image: url('https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=900')">

                        <div class="cont">
                            <p class="theme2-bg fs-15 d-inline-block text-center rounded-pill py-1 px-3 fw-semibold mb-3">
                                BANYAK PILIHAN MENU
                            </p>

                            <h3 class="text-uppercase fs-30 heading-font-bhalo fw-bold mb-2">
                                Makanan
                            </h3>

                            <span class="fw-semibold">
                                Lihat Menu →
                            </span>
                        </div>
                    </div>
                </a>
            </div>

            {{-- MINUMAN --}}
            <div class="col-sm-6 col-lg-4">
                <a href="{{ route('menu') }}?category=Minuman">
                    <div class="foodzy-category-card p-4"
                        style="background-image: url('https://images.unsplash.com/photo-1544145945-f90425340c7e?w=900')">

                        <div class="cont">
                            <p class="theme2-bg fs-15 d-inline-block text-center rounded-pill py-1 px-3 fw-semibold mb-3">
                                BANYAK PILIHAN MENU
                            </p>

                            <h3 class="text-uppercase fs-30 heading-font-bhalo fw-bold mb-2">
                                Minuman
                            </h3>

                            <span class="fw-semibold">
                                Lihat Menu →
                            </span>
                        </div>
                    </div>
                </a>
            </div>

            {{-- CEMILAN DAN DESSERT --}}
            <div class="col-sm-12 col-md-6 col-lg-4">
                <a href="{{ route('menu') }}?category=Cemilan%20%26%20Dessert">
                    <div class="foodzy-category-card p-4"
                        style="background-image: url('https://images.unsplash.com/photo-1488477181946-6428a0291777?w=900')">

                        <div class="cont">
                            <p class="theme2-bg fs-15 d-inline-block text-center rounded-pill py-1 px-3 fw-semibold mb-3">
                                BANYAK PILIHAN MENU
                            </p>

                            <h3 class="text-uppercase fs-30 heading-font-bhalo fw-bold mb-2">
                                Cemilan & Dessert
                            </h3>

                            <span class="fw-semibold">
                                Lihat Menu →
                            </span>
                        </div>
                    </div>
                </a>
            </div>

        </div>
    </div>

</section>
{{-- CATEGORY SECTION END --}}


{{-- ==============================
     MENU PILIHAN FOODZY
============================== --}}
<section class="restaurant-section position-relative pb-80 fix">

    <div class="container">

        <div class="d-flex align-items-end justify-content-between gap-3 flex-wrap mb-30 pb-xl-0 pb-2">

            <div class="section-title-style1">
                <div class="d-flex flex-column gap-2">
                    <h3 class="text-black fs-30 lh-1 fw-semibold">
                        Menu Pilihan Foodzy
                    </h3>
                    <span class="w-32px section-badge1"></span>
                </div>
            </div>

            <a class="theme-btn btn-outline-blak heading-font"
                href="{{ route('menu') }}">
                Lihat Semua Menu
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>

        <div class="row g-4">

            @forelse($menus as $menu)

                <div class="col-sm-6 col-lg-4 col-xl-3">

                    <div class="foodzy-menu-card">

                        {{-- GAMBAR MENU --}}
                        <div class="foodzy-menu-image-wrap">

                            @if($menu->image)

                                @if(\Illuminate\Support\Str::startsWith($menu->image, ['http://', 'https://']))
                                    <img
                                        alt="{{ $menu->name }}"
                                        class="foodzy-menu-image"
                                        src="{{ $menu->image }}"
                                        loading="lazy">
                                @else
                                    <img
                                        alt="{{ $menu->name }}"
                                        class="foodzy-menu-image"
                                        src="{{ asset('storage/' . $menu->image) }}"
                                        loading="lazy">
                                @endif

                            @else

                                <img
                                    alt="{{ $menu->name }}"
                                    class="foodzy-menu-image"
                                    src="{{ asset('assets/landing/img/home-1/restaurant-thumb1.jpg') }}"
                                    loading="lazy">

                            @endif

                        </div>

                        {{-- INFORMASI MENU --}}
                        <div class="foodzy-menu-content">

                            <span class="fs-14 text-clr mb-2">
                                {{ $menu->category }}
                            </span>

                            <h6 class="mb-2">
                                <a class="text-black link-effect"
                                    href="{{ route('menu') }}?search={{ urlencode($menu->name) }}">
                                    {{ $menu->name }}
                                </a>
                            </h6>

                            <p class="foodzy-menu-description text-clr fs-15 mb-3">
                                {{ \Illuminate\Support\Str::limit($menu->description, 65) }}
                            </p>

                            <div class="d-flex align-items-center justify-content-between gap-2 mt-auto">

                                <h6 class="foodzy-price fs-16 fw-bold mb-0">
                                    Rp{{ number_format($menu->price, 0, ',', '.') }}
                                </h6>

                                <a class="theme-btn py-2 px-3"
                                    href="{{ route('menu') }}?search={{ urlencode($menu->name) }}">
                                    Pilih
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12 text-center py-5">
                    <p>Belum ada menu yang tersedia.</p>
                </div>

            @endforelse

        </div>

    </div>

</section>
{{-- MENU SECTION END --}}


{{-- ==============================
     KENAPA MEMILIH FOODZY
============================== --}}
<section class="restaurant-near-section position-relative pt-80 pb-80 fix">

    <div class="container">

        <div class="section-title-style1 mb-30">
            <div class="d-flex flex-column gap-2">
                <h3 class="text-black fs-30 lh-1 fw-semibold">
                    Kenapa Memilih Foodzy?
                </h3>
                <span class="w-32px section-badge1"></span>
            </div>
        </div>

        <div class="row g-4">

            {{-- PILIHAN MENU --}}
            <div class="col-sm-6 col-lg-4">
                <div class="foodzy-info-card">

                    <div class="thumb">
                        <img
                            alt="Beragam pilihan makanan Foodzy"
                            class="foodzy-info-image"
                            src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=700"
                            loading="lazy">
                    </div>

                    <div class="cont">
                        <h5 class="mb-2">
                            Pilihan Menu Beragam
                        </h5>

                        <p>
                            Tersedia banyak pilihan makanan, minuman,
                            dan cemilan untuk menemani aktivitasmu.
                        </p>
                    </div>

                </div>
            </div>

            {{-- PEMESANAN PRAKTIS --}}
            <div class="col-sm-6 col-lg-4">
                <div class="foodzy-info-card">

                    <div class="thumb">
                        <img
                            alt="Pemesanan makanan melalui ponsel"
                            class="foodzy-info-image"
                            src="https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?auto=format&fit=crop&w=700&q=700"
                            loading="lazy">
                    </div>

                    <div class="cont">
                        <h5 class="mb-2">
                            Pemesanan Praktis
                        </h5>

                        <p>
                            Pilih menu, masukkan ke keranjang,
                            dan lakukan checkout dengan mudah.
                        </p>
                    </div>

                </div>
            </div>

            {{-- STATUS PESANAN --}}
            <div class="col-sm-6 col-lg-4">
                <div class="foodzy-info-card">

                    <div class="thumb">
                        <img
                            alt="Pengantaran pesanan Foodzy"
                            class="foodzy-info-image"
                            src="https://images.unsplash.com/photo-1526367790999-0150786686a2?w=700"
                            loading="lazy">
                    </div>

                    <div class="cont">
                        <h5 class="mb-2">
                            Status Pesanan
                        </h5>

                        <p>
                            Pantau pesanan mulai dari menunggu konfirmasi,
                            disiapkan, hingga diterima.
                        </p>
                    </div>

                </div>
            </div>

        </div>

    </div>

</section>
{{-- FOODZY INFORMATION SECTION END --}}

@endsection
