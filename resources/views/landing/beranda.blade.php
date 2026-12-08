@extends('landing.layouts.app')
@section('content')
    <main>

        <!-- Hero Section Begin -->
        <section class="hero-section">
            <div class="hero-items owl-carousel">
                <div class="single-hero-items set-bg" data-setbg="{{ asset('assets/landing/img/bg-atas1.jpg') }}">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-5">
                                <span>Beragam Pilihan Menu</span>
                                <h1>Makan Enak, Lebih Praktis!</h1>
                                <p>Temukan nasi, mie, dessert, pastry, dan minuman favoritmu. Pesan dengan mudah dan nikmati hidangan pilihanmu.</p>
                                <a href="#" class="primary-btn">Lihat Menu</a>
                            </div>
                        </div>
                        <div class="off-card">
                            <h2>Foodzy <span>Lezat!</span></h2>
                        </div>
                    </div>
                </div>
                <div class="single-hero-items set-bg" data-setbg="{{ asset('assets/landing/img/bg-atas2.jpg') }}">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-5">
                                <span>Beragam Pilihan Menu</span>
                                <h1>Makan Enak, Lebih Praktis!</h1>
                                <p>Temukan nasi, mie, dessert, pastry, dan minuman favoritmu. Pesan dengan mudah dan nikmati hidangan pilihanmu.</p>
                                <a href="#" class="primary-btn">Lihat Menu</a>
                            </div>
                        </div>
                        <div class="off-card">
                            <h2>Foodzy <span>Lezat!</span></h2>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Hero Section End -->

        <!-- Women Banner Section Begin -->
        <section class="women-banner spad">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-3">
                        <div class="product-large set-bg" data-setbg="{{ asset('assets/landing/img/products/risol.jpg') }}">
                            <h2>Menu Favorit</h2>
                            <a href="#">Lihat Menu</a>
                        </div>
                    </div>
                    <div class="col-lg-8 offset-lg-1">
                        <div class="filter-control">
                            <ul>
                                <li class="active">Nasi</li>
                                <li>Minuman</li>
                                <li>Dessert</li>
                                <li>Pastry</li>
                            </ul>
                        </div>
                        <div class="product-slider owl-carousel">
                            <div class="product-item">
                                <div class="pi-pic">
                                    <img class="foodzy-product-img" src="{{ asset('assets/landing/img/products/Nasgor-Seafood.jpg') }}" alt="">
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
                                        <h5>Nasi Goreng Seafood</h5>
                                    </a>
                                    <div class="product-price">
                                        Rp25.000
                                        <span>Rp35.000</span>
                                    </div>
                                </div>
                            </div>
                            <div class="product-item">
                                <div class="pi-pic">
                                    <img class="foodzy-product-img" src="{{ asset('assets/landing/img/products/Ramen.jpg') }}" alt="">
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
                                        <h5>Ramen</h5>
                                    </a>
                                    <div class="product-price">
                                        Rp22.000
                                    </div>
                                </div>
                            </div>
                            <div class="product-item">
                                <div class="pi-pic">
                                    <img src="{{ asset('assets/landing/img/products/cookies.jpg') }}" alt="">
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
                                    <div class="catagory-name">Dessert</div>
                                    <a href="#">
                                        <h5>Cookies</h5>
                                    </a>
                                    <div class="product-price">
                                        Rp28.000
                                    </div>
                                </div>
                            </div>
                            <div class="product-item">
                                <div class="pi-pic">
                                    <img class="foodzy-product-img" src="{{ asset('assets/landing/img/products/Cruffin.jpg') }}" alt="">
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
                                    <div class="catagory-name">Pastry</div>
                                    <a href="#">
                                        <h5>Cruffin</h5>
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
        <section class="deal-of-week set-bg spad" data-setbg="{{ asset('assets/landing/img/bg-bawah.jpg') }}">
            <div class="container">
                <div class="col-lg-6 text-center">
                    <div class="section-title">
                        <h2>Paket Makan Hemat</h2>
                        <p>Nikmati hidangan lezat dengan kombinasi nasi, lauk pilihan, dan minuman segar. Pilihan praktis untuk menemani waktu makanmu!</p>
                        <div class="product-price">
                            Rp35.000
                            <span>/ Paket Hemat</span>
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
                    <a href="#" class="primary-btn">Lihat Menu</a>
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
                                <li class="active">Nasi</li>
                                <li>Minuman</li>
                                <li>Dessert</li>
                                <li>Pastry</li>
                            </ul>
                        </div>
                        <div class="product-slider owl-carousel">
                            <div class="product-item">
                                <div class="pi-pic">
                                    <img class="foodzy-product-img" src="{{ asset('assets/landing/img/products/smoothies.jpg') }}" alt="">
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
                                        <h5>Smoothies</h5>
                                    </a>
                                    <div class="product-price">
                                        Rp25.000
                                        <span>Rp12.000</span>
                                    </div>
                                </div>
                            </div>
                            <div class="product-item">
                                <div class="pi-pic">
                                    <img class="foodzy-product-img" src="{{ asset('assets/landing/img/products/ayam-geprek.jpg') }}" alt="">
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
                                        <h5>Nasi Ayam Geprek</h5>
                                    </a>
                                    <div class="product-price">
                                        Rp10.000
                                    </div>
                                </div>
                            </div>
                            <div class="product-item">
                                <div class="pi-pic">
                                    <img src="{{ asset('assets/landing/img/products/mie-aceh.jpg') }}" alt="">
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
                                        <h5>Mie Aceh</h5>
                                    </a>
                                    <div class="product-price">
                                        Rp20.000
                                    </div>
                                </div>
                            </div>
                            <div class="product-item">
                                <div class="pi-pic">
                                    <img class="foodzy-product-img" src="{{ asset('assets/landing/img/products/croissant.jpg') }}" alt="">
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
                                    <div class="catagory-name">Pastry</div>
                                    <a href="#">
                                        <h5>Croissant</h5>
                                    </a>
                                    <div class="product-price">
                                        Rp15.000
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 offset-lg-1">
                        <div class="product-large set-bg m-large" data-setbg="{{ asset('assets/landing/img/products/macam-makanan.jpg') }}">
                            <h2>Pilihan Favorit</h2>
                            <a href="#">Lihat Menu</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Man Banner Section End -->

        <!-- Latest Blog Section Begin -->
        <section class="latest-blog spad">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-title">
                            <h2>Kenapa Memilih Foodzy?</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="single-latest-blog">
                            <img src="{{ asset('assets/landing/img/nasgor.jpg') }}" alt="">
                            <div class="latest-text">
                                <div class="tag-list">
                                    <div class="tag-item">
                                        <i class="fa fa-calendar-o"></i>
                                        Info Foodzy
                                    </div>
                                    <div class="tag-item">
                                        <i class="fa fa-comment-o"></i>
                                        5
                                    </div>
                                </div>
                                <a href="#">
                                    <h4>Pilihan Menu Beragam</h4>
                                </a>
                                <p>Nikmati berbagai pilihan makanan mulai dari nasi, mie, dessert, pastry, hingga minuman favoritmu.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="single-latest-blog">
                            <img src="{{ asset('assets/landing/img/foodzy.png') }}" alt="">
                            <div class="latest-text">
                                <div class="tag-list">
                                    <div class="tag-item">
                                        <i class="fa fa-calendar-o"></i>
                                        Info Foodzy
                                    </div>
                                    <div class="tag-item">
                                        <i class="fa fa-comment-o"></i>
                                        5
                                    </div>
                                </div>
                                <a href="#">
                                    <h4>Pesan Makanan dengan Mudah</h4>
                                </a>
                                <p>Pesan makanan favoritmu secara praktis dan mudah melalui website Foodzy.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="single-latest-blog">
                            <img src="{{ asset('assets/landing/img/cake.jpg') }}" alt="">
                            <div class="latest-text">
                                <div class="tag-list">
                                    <div class="tag-item">
                                        <i class="fa fa-calendar-o"></i>
                                        Info Foodzy
                                    </div>
                                    <div class="tag-item">
                                        <i class="fa fa-comment-o"></i>
                                        5
                                    </div>
                                </div>
                                <a href="#">
                                    <h4>Promo dan Penawaran Menarik</h4>
                                </a>
                                <p>Temukan berbagai penawaran menarik untuk menikmati makanan favorit dengan lebih hemat.</p>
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
                                    <h6>Pilihan Menu Beragam</h6>
                                    <p>Nikmati aneka makanan favorit</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="single-benefit">
                                <div class="sb-icon">
                                    <img src="{{ asset('assets/landing/img/icon-2.png') }}" alt="">
                                </div>
                                <div class="sb-text">
                                    <h6>Pemesanan Praktis</h6>
                                    <p>Pesan makanan dengan mudah</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="single-benefit">
                                <div class="sb-icon">
                                    <img src="{{ asset('assets/landing/img/icon-1.png') }}" alt="">
                                </div>
                                <div class="sb-text">
                                    <h6>Pilihan Pembayaran</h6>
                                    <p>Tersedia berbagai metode pembayaran</p>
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



