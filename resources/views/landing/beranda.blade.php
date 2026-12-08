@extends('landing.layouts.app')
@section('content')
    <main>

        <!-- Hero Section Begin -->
        <section class="hero-section">
            <div class="hero-items owl-carousel">
                <div class="single-hero-items set-bg" data-setbg="{{ asset('assets/landing/img/hero-1.jpg') }}">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-5">
                                <span>Nasi Box, Ayam</span>
                                <h1>Promo Gajian</h1>
                                <p>Pesan makanan favoritmu, diantar hangat langsung ke depan pintu rumah.</p>
                                <a href="#" class="primary-btn">Pesan Sekarang</a>
                            </div>
                        </div>
                        <div class="off-card">
                            <h2>Promo <span>50%</span></h2>
                        </div>
                    </div>
                </div>
                <div class="single-hero-items set-bg" data-setbg="{{ asset('assets/landing/img/hero-2.jpg') }}">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-5">
                                <span>Nasi Box, Ayam</span>
                                <h1>Promo Gajian</h1>
                                <p>Pesan makanan favoritmu, diantar hangat langsung ke depan pintu rumah.</p>
                                <a href="#" class="primary-btn">Pesan Sekarang</a>
                            </div>
                        </div>
                        <div class="off-card">
                            <h2>Promo <span>50%</span></h2>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Hero Section End -->

        <!-- Banner Section Begin -->
        <div class="banner-section spad">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="single-banner">
                            <img src="{{ asset('assets/landing/img/banner-1.jpg') }}" alt="">
                            <div class="inner-text">
                                <h4>Makanan Berat</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="single-banner">
                            <img src="{{ asset('assets/landing/img/banner-2.jpg') }}" alt="">
                            <div class="inner-text">
                                <h4>Minuman</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="single-banner">
                            <img src="{{ asset('assets/landing/img/banner-3.jpg') }}" alt="">
                            <div class="inner-text">
                                <h4>Camilan</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Banner Section End -->

        <!-- Women Banner Section Begin -->
        <section class="women-banner spad">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-3">
                        <div class="product-large set-bg" data-setbg="{{ asset('assets/landing/img/products/women-large.jpg') }}">
                            <h2>Menu Favorit</h2>
                            <a href="#">Lihat Menu</a>
                        </div>
                    </div>
                    <div class="col-lg-8 offset-lg-1">
                        <div class="filter-control">
                            <ul>
                                <li class="active">Makanan Berat</li>
                                <li>Minuman</li>
                                <li>Mie</li>
                                <li>Camilan</li>
                            </ul>
                        </div>
                        <div class="product-slider owl-carousel">
                            <div class="product-item">
                                <div class="pi-pic">
                                    <img src="{{ asset('assets/landing/img/products/women-1.jpg') }}" alt="">
                                    <div class="sale">Promo</div>
                                    <div class="icon">
                                        <i class="icon_heart_alt"></i>
                                    </div>
                                    <ul>
                                        <li class="w-icon active"><a href="#"><i class="icon_bag_alt"></i></a></li>
                                        <li class="quick-view"><a href="#">+ Lihat Cepat</a></li>
                                        <li class="w-icon"><a href="#"><i class="fa fa-random"></i></a></li>
                                    </ul>
                                </div>
                                <div class="pi-text">
                                    <div class="catagory-name">Nasi</div>
                                    <a href="#">
                                        <h5>Nasi Goreng Spesial</h5>
                                    </a>
                                    <div class="product-price">
                                        Rp25.000
                                        <span>Rp35.000</span>
                                    </div>
                                </div>
                            </div>
                            <div class="product-item">
                                <div class="pi-pic">
                                    <img src="{{ asset('assets/landing/img/products/women-2.jpg') }}" alt="">
                                    <div class="icon">
                                        <i class="icon_heart_alt"></i>
                                    </div>
                                    <ul>
                                        <li class="w-icon active"><a href="#"><i class="icon_bag_alt"></i></a></li>
                                        <li class="quick-view"><a href="#">+ Lihat Cepat</a></li>
                                        <li class="w-icon"><a href="#"><i class="fa fa-random"></i></a></li>
                                    </ul>
                                </div>
                                <div class="pi-text">
                                    <div class="catagory-name">Mie</div>
                                    <a href="#">
                                        <h5>Mie Ayam Bakso</h5>
                                    </a>
                                    <div class="product-price">
                                        Rp22.000
                                    </div>
                                </div>
                            </div>
                            <div class="product-item">
                                <div class="pi-pic">
                                    <img src="{{ asset('assets/landing/img/products/women-3.jpg') }}" alt="">
                                    <div class="icon">
                                        <i class="icon_heart_alt"></i>
                                    </div>
                                    <ul>
                                        <li class="w-icon active"><a href="#"><i class="icon_bag_alt"></i></a></li>
                                        <li class="quick-view"><a href="#">+ Lihat Cepat</a></li>
                                        <li class="w-icon"><a href="#"><i class="fa fa-random"></i></a></li>
                                    </ul>
                                </div>
                                <div class="pi-text">
                                    <div class="catagory-name">Sate</div>
                                    <a href="#">
                                        <h5>Sate Ayam Madura</h5>
                                    </a>
                                    <div class="product-price">
                                        Rp28.000
                                    </div>
                                </div>
                            </div>
                            <div class="product-item">
                                <div class="pi-pic">
                                    <img src="{{ asset('assets/landing/img/products/women-4.jpg') }}" alt="">
                                    <div class="icon">
                                        <i class="icon_heart_alt"></i>
                                    </div>
                                    <ul>
                                        <li class="w-icon active"><a href="#"><i class="icon_bag_alt"></i></a></li>
                                        <li class="quick-view"><a href="#">+ Lihat Cepat</a></li>
                                        <li class="w-icon"><a href="#"><i class="fa fa-random"></i></a></li>
                                    </ul>
                                </div>
                                <div class="pi-text">
                                    <div class="catagory-name">Soto</div>
                                    <a href="#">
                                        <h5>Soto Ayam Lamongan</h5>
                                    </a>
                                    <div class="product-price">
                                        Rp24.000
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Women Banner Section End -->

        <!-- Deal Of The Week Section Begin-->
        <section class="deal-of-week set-bg spad" data-setbg="{{ asset('assets/landing/img/time-bg.jpg') }}">
            <div class="container">
                <div class="col-lg-6 text-center">
                    <div class="section-title">
                        <h2>Menu Spesial Minggu Ini</h2>
                        <p>Paket hemat spesial, hanya minggu ini saja.<br /> Nasi, lauk, dan minuman segar dalam satu paket lengkap </p>
                        <div class="product-price">
                            Rp35.000
                            <span>/ Paket</span>
                        </div>
                    </div>
                    <div class="countdown-timer" id="countdown">
                        <div class="cd-item">
                            <span>56</span>
                            <p>Hari</p>
                        </div>
                        <div class="cd-item">
                            <span>12</span>
                            <p>Jam</p>
                        </div>
                        <div class="cd-item">
                            <span>40</span>
                            <p>Menit</p>
                        </div>
                        <div class="cd-item">
                            <span>52</span>
                            <p>Detik</p>
                        </div>
                    </div>
                    <a href="#" class="primary-btn">Pesan Sekarang</a>
                </div>
            </div>
        </section>
        <!-- Deal Of The Week Section End -->

        <!-- Man Banner Section Begin -->
        <section class="man-banner spad">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="filter-control">
                            <ul>
                                <li class="active">Makanan Berat</li>
                                <li>Minuman</li>
                                <li>Mie</li>
                                <li>Camilan</li>
                            </ul>
                        </div>
                        <div class="product-slider owl-carousel">
                            <div class="product-item">
                                <div class="pi-pic">
                                    <img src="{{ asset('assets/landing/img/products/man-1.jpg') }}" alt="">
                                    <div class="sale">Promo</div>
                                    <div class="icon">
                                        <i class="icon_heart_alt"></i>
                                    </div>
                                    <ul>
                                        <li class="w-icon active"><a href="#"><i class="icon_bag_alt"></i></a></li>
                                        <li class="quick-view"><a href="#">+ Lihat Cepat</a></li>
                                        <li class="w-icon"><a href="#"><i class="fa fa-random"></i></a></li>
                                    </ul>
                                </div>
                                <div class="pi-text">
                                    <div class="catagory-name">Minuman</div>
                                    <a href="#">
                                        <h5>Es Teh Jumbo</h5>
                                    </a>
                                    <div class="product-price">
                                        Rp8.000
                                        <span>Rp12.000</span>
                                    </div>
                                </div>
                            </div>
                            <div class="product-item">
                                <div class="pi-pic">
                                    <img src="{{ asset('assets/landing/img/products/man-2.jpg') }}" alt="">
                                    <div class="icon">
                                        <i class="icon_heart_alt"></i>
                                    </div>
                                    <ul>
                                        <li class="w-icon active"><a href="#"><i class="icon_bag_alt"></i></a></li>
                                        <li class="quick-view"><a href="#">+ Lihat Cepat</a></li>
                                        <li class="w-icon"><a href="#"><i class="fa fa-random"></i></a></li>
                                    </ul>
                                </div>
                                <div class="pi-text">
                                    <div class="catagory-name">Nasi</div>
                                    <a href="#">
                                        <h5>Ayam Geprek Sambal Matah</h5>
                                    </a>
                                    <div class="product-price">
                                        Rp27.000
                                    </div>
                                </div>
                            </div>
                            <div class="product-item">
                                <div class="pi-pic">
                                    <img src="{{ asset('assets/landing/img/products/man-3.jpg') }}" alt="">
                                    <div class="icon">
                                        <i class="icon_heart_alt"></i>
                                    </div>
                                    <ul>
                                        <li class="w-icon active"><a href="#"><i class="icon_bag_alt"></i></a></li>
                                        <li class="quick-view"><a href="#">+ Lihat Cepat</a></li>
                                        <li class="w-icon"><a href="#"><i class="fa fa-random"></i></a></li>
                                    </ul>
                                </div>
                                <div class="pi-text">
                                    <div class="catagory-name">Bakso</div>
                                    <a href="#">
                                        <h5>Bakso Urat Jumbo</h5>
                                    </a>
                                    <div class="product-price">
                                        Rp26.000
                                    </div>
                                </div>
                            </div>
                            <div class="product-item">
                                <div class="pi-pic">
                                    <img src="{{ asset('assets/landing/img/products/man-4.jpg') }}" alt="">
                                    <div class="icon">
                                        <i class="icon_heart_alt"></i>
                                    </div>
                                    <ul>
                                        <li class="w-icon active"><a href="#"><i class="icon_bag_alt"></i></a></li>
                                        <li class="quick-view"><a href="#">+ Lihat Cepat</a></li>
                                        <li class="w-icon"><a href="#"><i class="fa fa-random"></i></a></li>
                                    </ul>
                                </div>
                                <div class="pi-text">
                                    <div class="catagory-name">Gorengan</div>
                                    <a href="#">
                                        <h5>Pisang Goreng Keju</h5>
                                    </a>
                                    <div class="product-price">
                                        Rp15.000
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 offset-lg-1">
                        <div class="product-large set-bg m-large" data-setbg="{{ asset('assets/landing/img/products/man-large.jpg') }}">
                            <h2>Menu Terlaris</h2>
                            <a href="#">Lihat Menu</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Man Banner Section End -->

        <!-- Instagram Section Begin -->
        <div class="instagram-photo">
            <div class="insta-item set-bg" data-setbg="{{ asset('assets/landing/img/insta-1.jpg') }}">
                <div class="inside-text">
                    <i class="ti-instagram"></i>
                    <h5><a href="#">santap_kuliner</a></h5>
                </div>
            </div>
            <div class="insta-item set-bg" data-setbg="{{ asset('assets/landing/img/insta-2.jpg') }}">
                <div class="inside-text">
                    <i class="ti-instagram"></i>
                    <h5><a href="#">santap_kuliner</a></h5>
                </div>
            </div>
            <div class="insta-item set-bg" data-setbg="{{ asset('assets/landing/img/insta-3.jpg') }}">
                <div class="inside-text">
                    <i class="ti-instagram"></i>
                    <h5><a href="#">santap_kuliner</a></h5>
                </div>
            </div>
            <div class="insta-item set-bg" data-setbg="{{ asset('assets/landing/img/insta-4.jpg') }}">
                <div class="inside-text">
                    <i class="ti-instagram"></i>
                    <h5><a href="#">santap_kuliner</a></h5>
                </div>
            </div>
            <div class="insta-item set-bg" data-setbg="{{ asset('assets/landing/img/insta-5.jpg') }}">
                <div class="inside-text">
                    <i class="ti-instagram"></i>
                    <h5><a href="#">santap_kuliner</a></h5>
                </div>
            </div>
            <div class="insta-item set-bg" data-setbg="{{ asset('assets/landing/img/insta-6.jpg') }}">
                <div class="inside-text">
                    <i class="ti-instagram"></i>
                    <h5><a href="#">santap_kuliner</a></h5>
                </div>
            </div>
        </div>
        <!-- Instagram Section End -->

        <!-- Latest Blog Section Begin -->
        <section class="latest-blog spad">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-title">
                            <h2>Kabar & Promo</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="single-latest-blog">
                            <img src="{{ asset('assets/landing/img/latest-1.jpg') }}" alt="">
                            <div class="latest-text">
                                <div class="tag-list">
                                    <div class="tag-item">
                                        <i class="fa fa-calendar-o"></i>
                                        4 Mei 2026
                                    </div>
                                    <div class="tag-item">
                                        <i class="fa fa-comment-o"></i>
                                        5
                                    </div>
                                </div>
                                <a href="#">
                                    <h4>Deretan Street Food Terenak yang Wajib Dicoba</h4>
                                </a>
                                <p>Simak promo gratis ongkir dan diskon menu favoritmu di sini. </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="single-latest-blog">
                            <img src="{{ asset('assets/landing/img/latest-2.jpg') }}" alt="">
                            <div class="latest-text">
                                <div class="tag-list">
                                    <div class="tag-item">
                                        <i class="fa fa-calendar-o"></i>
                                        4 Mei 2026
                                    </div>
                                    <div class="tag-item">
                                        <i class="fa fa-comment-o"></i>
                                        5
                                    </div>
                                </div>
                                <a href="#">
                                    <h4>Panduan Memilih Menu Hangat untuk Musim Hujan</h4>
                                </a>
                                <p>Simak promo gratis ongkir dan diskon menu favoritmu di sini. </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="single-latest-blog">
                            <img src="{{ asset('assets/landing/img/latest-3.jpg') }}" alt="">
                            <div class="latest-text">
                                <div class="tag-list">
                                    <div class="tag-item">
                                        <i class="fa fa-calendar-o"></i>
                                        4 Mei 2026
                                    </div>
                                    <div class="tag-item">
                                        <i class="fa fa-comment-o"></i>
                                        5
                                    </div>
                                </div>
                                <a href="#">
                                    <h4>Cara Menyegarkan Hidangan dengan Perasan Jeruk Nipis</h4>
                                </a>
                                <p>Simak promo gratis ongkir dan diskon menu favoritmu di sini. </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="benefit-items">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="single-benefit">
                                <div class="sb-icon">
                                    <img src="{{ asset('assets/landing/img/icon-1.png') }}" alt="">
                                </div>
                                <div class="sb-text">
                                    <h6>Gratis Ongkir</h6>
                                    <p>Untuk pesanan di atas Rp99.000</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="single-benefit">
                                <div class="sb-icon">
                                    <img src="{{ asset('assets/landing/img/icon-2.png') }}" alt="">
                                </div>
                                <div class="sb-text">
                                    <h6>Diantar Tepat Waktu</h6>
                                    <p>Telat? Kami ganti rugi</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="single-benefit">
                                <div class="sb-icon">
                                    <img src="{{ asset('assets/landing/img/icon-1.png') }}" alt="">
                                </div>
                                <div class="sb-text">
                                    <h6>Pembayaran Aman</h6>
                                    <p>100% pembayaran aman</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Latest Blog Section End -->

        <!-- Partner Logo Section Begin -->
        <div class="partner-logo">
            <div class="container">
                <div class="logo-carousel owl-carousel">
                    <div class="logo-item">
                        <div class="tablecell-inner">
                            <img src="{{ asset('assets/landing/img/logo-carousel/logo-1.png') }}" alt="">
                        </div>
                    </div>
                    <div class="logo-item">
                        <div class="tablecell-inner">
                            <img src="{{ asset('assets/landing/img/logo-carousel/logo-2.png') }}" alt="">
                        </div>
                    </div>
                    <div class="logo-item">
                        <div class="tablecell-inner">
                            <img src="{{ asset('assets/landing/img/logo-carousel/logo-3.png') }}" alt="">
                        </div>
                    </div>
                    <div class="logo-item">
                        <div class="tablecell-inner">
                            <img src="{{ asset('assets/landing/img/logo-carousel/logo-4.png') }}" alt="">
                        </div>
                    </div>
                    <div class="logo-item">
                        <div class="tablecell-inner">
                            <img src="{{ asset('assets/landing/img/logo-carousel/logo-5.png') }}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Partner Logo Section End -->


    </main>
@endsection



