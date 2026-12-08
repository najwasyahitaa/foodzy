@extends('landing.layouts.app')
@section('content')
    <main>

        <!-- Breadcrumb Section Begin -->
        <div class="breacrumb-section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="breadcrumb-text">
                            <a href="{{ route('foodzy.index') }}"><i class="fa fa-home"></i> Beranda</a>
                            <span>Promo</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Breadcrumb Section Begin -->

        <!-- Blog Section Begin -->
        <section class="blog-section spad">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-md-6 col-sm-8 order-2 order-lg-1">
                        <div class="blog-sidebar">
                            <div class="search-form">
                                <h4>Cari</h4>
                                <form action="#">
                                    <input type="text" placeholder="Cari . . .  ">
                                    <button type="submit"><i class="fa fa-search"></i></button>
                                </form>
                            </div>
                            <div class="blog-catagory">
                                <h4>Kategori</h4>
                                <ul>
                                    <li><a href="#">Tips</a></li>
                                    <li><a href="#">Promo</a></li>
                                    <li><a href="#">Kuliner</a></li>
                                    <li><a href="#">Resep</a></li>
                                </ul>
                            </div>
                            <div class="recent-post">
                                <h4>Promo Terbaru</h4>
                                <div class="recent-blog">
                                    <a href="#" class="rb-item">
                                        <div class="rb-pic">
                                            <img src="{{ asset('assets/landing/img/blog/recent-1.jpg') }}" alt="">
                                        </div>
                                        <div class="rb-text">
                                            <h6>Gratis Ongkir Setiap Akhir Pekan...</h6>
                                            <p>Tips <span>- 19 Mei 2026</span></p>
                                        </div>
                                    </a>
                                    <a href="#" class="rb-item">
                                        <div class="rb-pic">
                                            <img src="{{ asset('assets/landing/img/blog/recent-2.jpg') }}" alt="">
                                        </div>
                                        <div class="rb-text">
                                            <h6>Gratis Ongkir Setiap Akhir Pekan...</h6>
                                            <p>Tips <span>- 19 Mei 2026</span></p>
                                        </div>
                                    </a>
                                    <a href="#" class="rb-item">
                                        <div class="rb-pic">
                                            <img src="{{ asset('assets/landing/img/blog/recent-3.jpg') }}" alt="">
                                        </div>
                                        <div class="rb-text">
                                            <h6>Gratis Ongkir Setiap Akhir Pekan...</h6>
                                            <p>Tips <span>- 19 Mei 2026</span></p>
                                        </div>
                                    </a>
                                    <a href="#" class="rb-item">
                                        <div class="rb-pic">
                                            <img src="{{ asset('assets/landing/img/blog/recent-4.jpg') }}" alt="">
                                        </div>
                                        <div class="rb-text">
                                            <h6>Gratis Ongkir Setiap Akhir Pekan...</h6>
                                            <p>Tips <span>- 19 Mei 2026</span></p>
                                        </div>
                                    </a>
                                </div>
                            </div>
                            <div class="blog-tags">
                                <h4>Tag Menu</h4>
                                <div class="tag-item">
                                    <a href="#">Nasi</a>
                                    <a href="#">Mie</a>
                                    <a href="#">Sate</a>
                                    <a href="#">Bakso</a>
                                    <a href="#">Soto</a>
                                    <a href="#">Gorengan</a>
                                    <a href="#">Minuman</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-9 order-1 order-lg-2">
                        <div class="row">
                            <div class="col-lg-6 col-sm-6">
                                <div class="blog-item">
                                    <div class="bi-pic">
                                        <img src="{{ asset('assets/landing/img/blog/blog-1.jpg') }}" alt="">
                                    </div>
                                    <div class="bi-text">
                                        <a href="{{ route('detail-blog.index') }}">
                                            <h4>Gratis Ongkir Setiap Akhir Pekan untuk Semua Menu</h4>
                                        </a>
                                        <p>promo <span>- 19 Mei 2026</span></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6">
                                <div class="blog-item">
                                    <div class="bi-pic">
                                        <img src="{{ asset('assets/landing/img/blog/blog-2.jpg') }}" alt="">
                                    </div>
                                    <div class="bi-text">
                                        <a href="{{ route('detail-blog.index') }}">
                                            <h4>Tips Memilih Menu Sarapan yang Praktis dan Mengenyangkan</h4>
                                        </a>
                                        <p>Tips <span>- 19 Mei 2026</span></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6">
                                <div class="blog-item">
                                    <div class="bi-pic">
                                        <img src="{{ asset('assets/landing/img/blog/blog-3.jpg') }}" alt="">
                                    </div>
                                    <div class="bi-text">
                                        <a href="{{ route('detail-blog.index') }}">
                                            <h4>Rekomendasi Menu Makan Siang Kantor yang Cepat Diantar</h4>
                                        </a>
                                        <p>promo <span>- 19 Mei 2026</span></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6">
                                <div class="blog-item">
                                    <div class="bi-pic">
                                        <img src="{{ asset('assets/landing/img/blog/blog-4.jpg') }}" alt="">
                                    </div>
                                    <div class="bi-text">
                                        <a href="{{ route('detail-blog.index') }}">
                                            <h4>Promo Akhir Tahun: Diskon Hingga 50% untuk Menu Pilihan</h4>
                                        </a>
                                        <p>Tips <span>- 19 Mei 2026</span></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6">
                                <div class="blog-item">
                                    <div class="bi-pic">
                                        <img src="{{ asset('assets/landing/img/blog/blog-5.jpg') }}" alt="">
                                    </div>
                                    <div class="bi-text">
                                        <a href="{{ route('detail-blog.index') }}">
                                            <h4>Menu Baru Bulan Ini: Geprek, Sambal Matah, dan Lainnyaâ€¦</h4>
                                        </a>
                                        <p>Resep <span>- 19 Mei 2026</span></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6">
                                <div class="blog-item">
                                    <div class="bi-pic">
                                        <img src="{{ asset('assets/landing/img/blog/blog-6.jpg') }}" alt="">
                                    </div>
                                    <div class="bi-text">
                                        <a href="{{ route('detail-blog.index') }}">
                                            <h4>Rahasia Sambal yang Bikin Nasi Tambah Terus</h4>
                                        </a>
                                        <p>Tips <span>- 19 Mei 2026</span></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="loading-more">
                                    <i class="icon_loading"></i>
                                    <a href="#">
                                        Muat Lebih Banyak
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Blog Section End -->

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



