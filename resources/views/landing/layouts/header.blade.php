<header class="header-section">
        <div class="header-top">
            <div class="container">
                <div class="ht-left">
                    <div class="mail-service">
                        <i class=" fa fa-envelope"></i>
                        halo@foodzy.id
                    </div>
                    <div class="phone-service">
                        <i class=" fa fa-phone"></i>
                        +62 812-3456-7890
                    </div>
                </div>
                <div class="ht-right">
                    <a href="{{ route('login.index') }}" class="login-panel"><i class="fa fa-user"></i>Masuk / Daftar</a>
                    <div class="lan-selector">
                        <select class="language_drop" name="countries" id="countries" style="width:300px;">
                            <option value='yt' data-image="{{ asset('assets/landing/img/flag-1.jpg') }}" data-imagecss="flag yt"
                                data-title="Indonesia">Indonesia</option>
                            <option value='yu' data-image="{{ asset('assets/landing/img/flag-2.jpg') }}" data-imagecss="flag yu"
                                data-title="English">English </option>
                        </select>
                    </div>
                    <div class="top-social">
                        <a href="#"><i class="ti-facebook"></i></a>
                        <a href="#"><i class="ti-twitter-alt"></i></a>
                        <a href="#"><i class="ti-linkedin"></i></a>
                        <a href="#"><i class="ti-pinterest"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="inner-header">
                <div class="row">
                    <div class="col-lg-2 col-md-2">
                        <div class="logo">
                            <a href="{{ route('foodzy.index') }}">
                                <img src="{{ asset('assets/landing/img/logo.png') }}" alt="">
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-7 col-md-7">
                        <div class="advanced-search">
                            <button type="button" class="category-btn">Semua Kategori</button>
                            <div class="input-group">
                                <input id="global-search" type="text" placeholder="Mau makan apa hari ini?">
                                <button id="global-search-btn" type="button"><i class="ti-search"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 text-right col-md-3">
                        <ul class="nav-right">
                            <li class="cart-icon">
                                <a href="{{ route('keranjang.index') }}"><i class="icon_bag_alt"></i><span id="header-cart-count">0</span></a>
                            </li>
                            <li class="cart-price" id="header-cart-total">Rp0</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="nav-item">
            <div class="container">
                <div class="nav-depart">
                    <div class="depart-btn">
                        <i class="ti-menu"></i>
                        <span>Semua Menu</span>
                        <ul class="depart-hover">
                            <li class="active"><a href="#">Nasi & Lauk</a></li>
                            <li><a href="#">Mie & Pasta</a></li>
                            <li><a href="#">Sate & Bakar</a></li>
                            <li><a href="#">Camilan</a></li>
                            <li><a href="#">Minuman Dingin</a></li>
                            <li><a href="#">Kopi & Teh</a></li>
                            <li><a href="#">Dessert</a></li>
                            <li><a href="#">Paket Hemat</a></li>
                        </ul>
                    </div>
                </div>
                <nav class="nav-menu mobile-menu">
                    <ul>
                        <li class="{{ request()->routeIs('foodzy.index') ? 'active' : '' }}"><a href="{{ route('foodzy.index') }}">Beranda</a></li>
                        <li class="{{ request()->routeIs('menu.index') ? 'active' : '' }}"><a href="{{ route('menu.index') }}">Menu</a></li>
                        <li><a href="{{ route('menu.index') }}">Kategori</a>
                            <ul class="dropdown">
                                <li><a href="#">Makanan</a></li>
                                <li><a href="#">Minuman</a></li>
                                <li><a href="#">Camilan</a></li>
                            </ul>
                        </li>
                        <li class="{{ request()->routeIs('blog.index') ? 'active' : '' }}"><a href="{{ route('blog.index') }}">Promo</a></li>
                        <li class="{{ request()->routeIs('kontak.index') ? 'active' : '' }}"><a href="{{ route('kontak.index') }}">Kontak</a></li>
                        <li><a href="#">Halaman</a>
                            <ul class="dropdown">
                                <li><a href="{{ route('detail-blog.index') }}">Detail Promo</a></li>
                                <li><a href="{{ route('keranjang.index') }}">Keranjang</a></li>
                                <li><a href="{{ route('checkout.index') }}">Pemesanan</a></li>
                                <li><a href="{{ route('pesanan.index') }}">Riwayat Pesanan</a></li>
                                <li><a href="{{ route('faq.index') }}">FAQ</a></li>
                                <li><a href="{{ route('register.index') }}">Daftar</a></li>
                                <li><a href="{{ route('login.index') }}">Masuk</a></li>
                            </ul>
                        </li>
                    </ul>
                </nav>
                <div id="mobile-menu-wrap"></div>
            </div>
        </div>
    </header>


