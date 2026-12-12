
@extends('landing.layouts.app')

@section('title', 'Ulasan | Foodzy')

@section('content')

{{-- BREADCRUMB --}}
<section class="breadcrumb-section position-relative fix bg-cover"
    style="background-image: url('{{ asset('assets/landing/img/hero/breadcrumb-banner.jpg') }}')">

    <div class="container">
        <div class="breadcrumb-content">
            <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                Ulasan Pelanggan
            </h2>

            <ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li><i class="fa-solid fa-angle-right"></i></li>
                <li><a href="{{ route('menu') }}">Menu Makanan</a></li>
                <li><i class="fa-solid fa-angle-right"></i></li>
                <li>Ulasan</li>
            </ul>
        </div>
    </div>

    <img alt="" class="bread-shape-start position-absolute"
        src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}">

    <img alt="" class="bread-shape-end position-absolute d-sm-block d-none"
        src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}">
</section>

{{-- INFORMASI DAN ULASAN --}}
<section class="shop-description-section fix section-padding">
    <div class="container">
        <div class="shop-description_inner">

            <ul class="nav d-flex flex-wrap align-items-center nav-tabs border-0 mb-4"
                id="myTab" role="tablist">

                <li class="nav-item" role="presentation">
                    <button
                        aria-controls="home"
                        aria-selected="true"
                        class="nav-link p-0 active"
                        data-bs-target="#home"
                        data-bs-toggle="tab"
                        id="home-tab"
                        role="tab"
                        type="button">
                        Deskripsi Menu
                    </button>
                </li>

                <li class="nav-item" role="presentation">
                    <button
                        aria-controls="profile"
                        aria-selected="false"
                        class="nav-link p-0"
                        data-bs-target="#profile"
                        data-bs-toggle="tab"
                        id="profile-tab"
                        role="tab"
                        type="button">
                        Informasi Menu
                    </button>
                </li>

                <li class="nav-item" role="presentation">
                    <button
                        aria-controls="profile01"
                        aria-selected="false"
                        class="nav-link p-0"
                        data-bs-target="#profile01"
                        data-bs-toggle="tab"
                        id="profile-tab01"
                        role="tab"
                        type="button">
                        Ulasan Pelanggan
                    </button>
                </li>

            </ul>

            <div class="tab-content" id="myTabContent">

                {{-- DESKRIPSI MENU --}}
                <div aria-labelledby="home-tab"
                    class="tab-pane fade show active"
                    id="home"
                    role="tabpanel">

                    <h4 class="mb-3 text-black">
                        Tentang Foodzy
                    </h4>

                    <p class="fs-16 heading-font mb-sm-3 mb-2">
                        Foodzy menyediakan berbagai pilihan makanan,
                        minuman, dan cemilan yang dapat dipesan dengan
                        mudah melalui sistem pemesanan online.
                    </p>

                    <p class="fs-16 heading-font mb-3">
                        Pelanggan dapat memilih menu favorit,
                        memasukkannya ke keranjang, dan melakukan
                        pemesanan tanpa harus datang langsung.
                    </p>

                    <h4 class="mb-1 text-black">Keunggulan Foodzy</h4>

                    <ul class="d-flex flex-column before-list">
                        <li class="position-relative fs-16 text-black d-flex align-items-center">
                            Pilihan makanan dan minuman beragam
                        </li>
                        <li class="position-relative fs-16 text-black d-flex align-items-center">
                            Proses pemesanan praktis
                        </li>
                        <li class="position-relative fs-16 text-black d-flex align-items-center">
                            Keranjang untuk mengelola pesanan
                        </li>
                        <li class="position-relative fs-16 text-black d-flex align-items-center">
                            Riwayat pemesanan pelanggan
                        </li>
                        <li class="position-relative fs-16 text-black d-flex align-items-center">
                            Informasi status pesanan
                        </li>
                    </ul>
                </div>

                {{-- INFORMASI MENU --}}
                <div aria-labelledby="profile-tab"
                    class="tab-pane fade"
                    id="profile"
                    role="tabpanel">

                    <h4 class="mb-3 text-black">
                        Informasi Pemesanan
                    </h4>

                    <p class="fs-16 heading-font mb-3">
                        Sebelum melakukan pemesanan, pelanggan dapat
                        melihat informasi menu dan harga yang tersedia
                        pada halaman Menu Makanan.
                    </p>

                    <ul class="d-flex flex-column before-list">
                        <li class="position-relative fs-16 text-black d-flex align-items-center">
                            Pilih menu yang diinginkan
                        </li>
                        <li class="position-relative fs-16 text-black d-flex align-items-center">
                            Tentukan jumlah pesanan
                        </li>
                        <li class="position-relative fs-16 text-black d-flex align-items-center">
                            Tambahkan menu ke keranjang
                        </li>
                        <li class="position-relative fs-16 text-black d-flex align-items-center">
                            Lanjutkan ke proses checkout
                        </li>
                    </ul>
                </div>

                {{-- ULASAN PELANGGAN --}}
                <div aria-labelledby="profile-tab01"
                    class="tab-pane fade"
                    id="profile01"
                    role="tabpanel">

                    <h4 class="mb-3 text-black">
                        Ulasan Pelanggan
                    </h4>

                    <p class="fs-16 heading-font mb-3">
                        Ulasan pelanggan menjadi masukan untuk
                        meningkatkan kualitas layanan Foodzy.
                    </p>

                    <div class="border rounded-3 p-4">
                        <h5 class="text-black mb-2">
                            Belum Ada Ulasan
                        </h5>

                        <p class="text-clr mb-0">
                            Belum ada ulasan pelanggan yang tersedia.
                            Jadilah pelanggan pertama yang memberikan
                            ulasan setelah melakukan pemesanan.
                        </p>
                    </div>

                </div>

            </div>
        </div>
    </div>
</section>

@endsection
