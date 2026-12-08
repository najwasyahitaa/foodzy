<footer class="footer-section">
    <div class="container">
        <div class="row">

            <!-- Logo dan informasi kontak -->
            <div class="col-lg-3">
                <div class="footer-left">
                    <div class="footer-logo">
                        <a href="{{ url('/') }}">
                            <img src="{{ asset('assets/landing/img/footer-logo.png') }}" alt="Fashi">
                        </a>
                    </div>

                    <ul>
                        <li>Alamat: Jl. Merdeka No. 10, Jakarta</li>
                        <li>Telp: +62 812-3456-7890</li>
                        <li>Email: halo@santap.id</li>
                    </ul>

                    <div class="footer-social">
                        <a href="#"><i class="fa fa-facebook"></i></a>
                        <a href="#"><i class="fa fa-instagram"></i></a>
                        <a href="#"><i class="fa fa-twitter"></i></a>
                        <a href="#"><i class="fa fa-pinterest"></i></a>
                    </div>
                </div>
            </div>

            <!-- Informasi -->
            <div class="col-lg-2 offset-lg-1">
                <div class="footer-widget">
                    <h5>Informasi</h5>
                    <ul>
                        <li><a href="#">Tentang Kami</a></li>
                        <li><a href="#">Pemesanan</a></li>
                        <li><a href="#">Kontak</a></li>
                        <li><a href="#">Layanan</a></li>
                    </ul>
                </div>
            </div>

            <!-- Akun -->
            <div class="col-lg-2">
                <div class="footer-widget">
                    <h5>Akun Saya</h5>
                    <ul>
                        <li><a href="#">Akun Saya</a></li>
                        <li><a href="#">Kontak</a></li>
                        <li><a href="#">Keranjang</a></li>
                        <li><a href="#">Menu</a></li>
                    </ul>
                </div>
            </div>

            <!-- Newsletter -->
            <div class="col-lg-4">
                <div class="newslatter-item">
                    <h5>Dapatkan Promo Terbaru</h5>
                    <p>
                        Dapatkan info menu baru dan promo spesial
                        lewat email.
                    </p>

                    <form action="#" class="subscribe-form">
                        <input type="email" placeholder="Masukkan Email Anda">
                        <button type="button">Berlangganan</button>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <!-- Copyright dan metode pembayaran -->
    <div class="copyright-reserved">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">

                    <div class="copyright-text">
                        Copyright &copy;
                        <script>
                            document.write(new Date().getFullYear());
                        </script>
                        All rights reserved |
                        This template is made with
                        <i class="fa fa-heart-o" aria-hidden="true"></i>
                        by
                        <a href="https://colorlib.com" target="_blank">
                            Colorlib
                        </a>
                    </div>

                    <div class="payment-pic">
                        <img
                            src="{{ asset('assets/landing/img/payment-method.png') }}"
                            alt="Metode Pembayaran">
                    </div>

                </div>
            </div>
        </div>
    </div>
</footer>
