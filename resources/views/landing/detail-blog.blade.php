@extends('landing.layouts.app')
@section('content')
    <main>

        <!-- Blog Details Section Begin -->
        <section class="blog-details spad">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="blog-details-inner">
                            <div class="blog-detail-title">
                                <h2>Gratis Ongkir Setiap Akhir Pekan untuk Semua Menu</h2>
                                <p>promo <span>- 19 Mei 2026</span></p>
                            </div>
                            <div class="blog-large-pic">
                                <img src="{{ asset('assets/landing/img/blog/blog-detail.jpg') }}" alt="">
                            </div>
                            <div class="blog-detail-desc">
                                <p>Hari ini banyak orang memilih memesan makanan lewat aplikasi karena praktis dan hemat waktu. Dengan menu yang beragam, Anda bisa menikmati hidangan restoran favorit tanpa harus keluar rumah. Kami memastikan setiap pesanan dimasak segar dan diantar selagi hangat oleh kurir terbaik kami.
                                </p>
                            </div>
                            <div class="blog-quote">
                                <p>â€œ Makanan yang enak bukan sekadar mengenyangkan, tetapi juga membuat hari terasa lebih baik dan kebersamaan lebih hangat.â€  <span>- Tim Santap</span></p>
                            </div>
                            <div class="blog-more">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <img src="{{ asset('assets/landing/img/blog/blog-detail-1.jpg') }}" alt="">
                                    </div>
                                    <div class="col-sm-4">
                                        <img src="{{ asset('assets/landing/img/blog/blog-detail-2.jpg') }}" alt="">
                                    </div>
                                    <div class="col-sm-4">
                                        <img src="{{ asset('assets/landing/img/blog/blog-detail-3.jpg') }}" alt="">
                                    </div>
                                </div>
                            </div>
                            <p>Untuk Anda yang sedang sibuk bekerja atau belajar, layanan antar makanan kami siap membantu. Pilih menu, tentukan alamat, dan pesanan akan sampai dalam hitungan menit. Jangan lewatkan promo gratis ongkir setiap akhir pekan dan diskon menu pilihan sepanjang bulan ini.</p>
                            <div class="tag-share">
                                <div class="details-tag">
                                    <ul>
                                        <li><i class="fa fa-tags"></i></li>
                                        <li>Promo</li>
                                        <li>Menu Baru</li>
                                        <li>Tips</li>
                                    </ul>
                                </div>
                                <div class="blog-share">
                                    <span>Bagikan:</span>
                                    <div class="social-links">
                                        <a href="#"><i class="fa fa-facebook"></i></a>
                                        <a href="#"><i class="fa fa-twitter"></i></a>
                                        <a href="#"><i class="fa fa-google-plus"></i></a>
                                        <a href="#"><i class="fa fa-instagram"></i></a>
                                        <a href="#"><i class="fa fa-youtube-play"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="blog-post">
                                <div class="row">
                                    <div class="col-lg-5 col-md-6">
                                        <a href="#" class="prev-blog">
                                            <div class="pb-pic">
                                                <i class="ti-arrow-left"></i>
                                                <img src="{{ asset('assets/landing/img/blog/prev-blog.png') }}" alt="">
                                            </div>
                                            <div class="pb-text">
                                                <span>Artikel Sebelumnya:</span>
                                                <h5>Gratis Ongkir Setiap Akhir Pekan untuk Semua Menu</h5>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-lg-5 offset-lg-2 col-md-6">
                                        <a href="#" class="next-blog">
                                            <div class="nb-pic">
                                                <img src="{{ asset('assets/landing/img/blog/next-blog.png') }}" alt="">
                                                <i class="ti-arrow-right"></i>
                                            </div>
                                            <div class="nb-text">
                                                <span>Artikel Berikutnya:</span>
                                                <h5>Gratis Ongkir Setiap Akhir Pekan untuk Semua Menu</h5>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="posted-by">
                                <div class="pb-pic">
                                    <img src="{{ asset('assets/landing/img/blog/post-by.png') }}" alt="">
                                </div>
                                <div class="pb-text">
                                    <a href="#">
                                        <h5>Rina Wulandari</h5>
                                    </a>
                                    <p>Pesanannya sampai masih hangat dan rasanya enak sekali. Pengantarannya juga cepat, pasti pesan lagi minggu depan.</p>
                                </div>
                            </div>
                            <div class="leave-comment">
                                <h4>Tinggalkan Pesan</h4>
                                <form action="#" class="comment-form">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <input type="text" placeholder="Nama">
                                        </div>
                                        <div class="col-lg-6">
                                            <input type="text" placeholder="Email">
                                        </div>
                                        <div class="col-lg-12">
                                            <textarea placeholder="Pesan"></textarea>
                                            <button type="submit" class="site-btn">Kirim pesan</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Blog Details Section End -->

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



