<footer class="footer-section fix black-bg">
    <div class="container">
        <div class="footer-widget-wrapper pt-md-0">
            <div class="row g-4">
                <div class="col-xl-3 col-lg-3 col-md-5 col-sm-6">
                    <div class="single-footer-widget pt-0 pb-0"
                        style="padding-top: 35px !important;">
                        <div class="widget-head">
                            <a href="{{ route('home') }}">
                                <img
                                    src="{{ asset('assets/landing/img/logo/logo-bawah.png') }}"
                                    alt="Foodzy"
                                    style="width: 160px; max-width: 100%; height: auto; object-fit: contain; display: block;"
                                >
                            </a>
                        </div>
                        <div class="footer-content">
                            <p class="fs-16 white-clr opacity-75 mb-xl-3 mb-2">
                                Foodzy merupakan sistem pemesanan dan pengantaran
                                makanan secara online.
                            </p>
                            <h5 class="text-white mb-lg-3 mb-2">
                                Layanan Foodzy
                            </h5>
                            <p class="fs-16 white-clr opacity-75">
                                foodzy@gmail.com
                            </p>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-sm-center col-xl-2 col-lg-2 col-md-5 col-sm-6">
                    <div class="single-footer-widget pt-0 pb-0"
                        style="padding-top: 35px !important;">
                        <h5 class="widget-head text-white text-uppercase fs-20 white-clr fw-semibold">
                            Menu Utama
                        </h5>
                        <ul class="important-link d-grid gap-sm-2 gap-1">
                            <li>
                                <a
                                    class="text-white opacity-75 fw-light link-effect"
                                    href="{{ route('home') }}"
                                >
                                    Beranda
                                </a>
                            </li>
                            <li>
                                <a
                                    class="text-white opacity-75 fw-light link-effect"
                                    href="{{ route('menu') }}"
                                >
                                    Menu Makanan
                                </a>
                            </li>
                            <li>
                                <a
                                    class="text-white opacity-75 fw-light link-effect"
                                    href="{{ route('cart.index') }}"
                                >
                                    Keranjang
                                </a>
                            </li>
                            <li>
                                <a
                                    class="text-white opacity-75 fw-light link-effect"
                                    href="{{ route('orders.index') }}"
                                >
                                    Riwayat Pesanan
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="d-flex justify-content-lg-center col-xl-3 col-lg-3 col-md-5 col-sm-6">
                    <div class="single-footer-widget pt-0 pb-0"
                        style="padding-top: 35px !important;">

                        <div class="widget-head text-white text-uppercase fs-20 white-clr fw-semibold">
                            Informasi
                        </div>

                        <ul class="important-link d-grid gap-sm-2 gap-1">
                            <li>
                                <a
                                    class="text-white opacity-75 fw-light link-effect"
                                    href="{{ route('login') }}"
                                >
                                    Login Pelanggan
                                </a>
                            </li>

                            <li>
                                <a
                                    class="text-white opacity-75 fw-light link-effect"
                                    href="{{ route('register') }}"
                                >
                                    Registrasi
                                </a>
                            </li>

                            <li>
                                <a
                                    class="text-white opacity-75 fw-light link-effect"
                                    href="{{ route('checkout.index') }}"
                                >
                                    Checkout
                                </a>
                            </li>
                        </ul>

                    </div>
                </div>
                <div class="d-flex justify-content-sm-center col-xl-4 col-lg-4 col-md-5 col-sm-6">
                    <div class="single-footer-widget pt-0 pb-0"
                        style="padding-top: 35px !important;">
                        <div class="widget-head text-white text-uppercase fs-20 white-clr fw-semibold">
                            Tentang Foodzy
                        </div>
                        <p class="mb-4 fs-16 white-clr opacity-75">
                            Nikmati berbagai pilihan makanan favoritmu.
                            Pesan dengan mudah dan tunggu makanan diantar
                            langsung ke alamat tujuan.
                        </p>
                        <a
                            href="{{ route('menu') }}"
                            class="theme-btn w-100 theme-border d-center"
                        >
                            Pesan Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom d-flex align-items-center justify-content-sm-between justify-content-center flex-wrap gap-2 fs-16 text-center">
            <p class="fs-16 text4-clr">
                Copyright © {{ date('Y') }}
                <a class="theme-clr" href="{{ route('home') }}">
                    Foodzy
                </a>
                All Rights Reserved.
            </p>
            <div class="d-flex align-items-center gap-4">
                <a href="javascript:void(0)">
                    <i class="fa-brands fa-facebook-f fs-18 text-white"></i>
                </a>
                <a href="javascript:void(0)">
                    <i class="fa-brands fa-twitter fs-18 text-white"></i>
                </a>
                <a href="javascript:void(0)">
                    <i class="fa-brands fa-instagram fs-18 text-white"></i>
                </a>
            </div>
        </div>
    </div>
</footer>
