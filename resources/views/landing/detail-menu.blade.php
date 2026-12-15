@extends('landing.layouts.app')
@section('title', 'Detail Menu | Foodzy')
@section('content')

    {{-- Breadcrumb --}}
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url('{{ asset('assets/landing/img/hero/breadcrumb-banner.jpg') }}')">

        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Detail Menu
                </h2>

                <ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
                    <li>
                        <a href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li>
                        <i class="fa-solid fa-angle-right"></i>
                    </li>
                    <li>
                        <a href="{{ route('menu') }}">Menu Makanan</a>
                    </li>
                    <li>
                        <i class="fa-solid fa-angle-right"></i>
                    </li>
                    <li>{{ $menu->name }}</li>
                </ul>
            </div>
        </div>

        <img
            src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}"
            alt="img"
            class="bread-shape-start position-absolute">

        <img
            src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}"
            alt="img"
            class="bread-shape-end position-absolute d-sm-block d-none">

    </section>


    {{-- Detail Menu --}}
    <section class="shop-section position-relative z-1 fix section-padding pb-100">

        <div class="container">
            <div class="row g-4">

                {{-- Gambar Menu --}}
                <div class="col-lg-6">
                    <div class="shop-big-details me-lg-5 wow fadeInDown"
                        data-wow-delay="0.3s">

                        <div class="thumbSlide-big">

                            @if ($menu->image)

                                <img
                                    src="{{ \Illuminate\Support\Str::startsWith($menu->image, ['http://', 'https://']) ? $menu->image : asset('storage/' . $menu->image) }}"
                                    alt="{{ $menu->name }}"
                                    class="img-fluid w-100"
                                    style="width: 100%; height: 420px; object-fit: cover; object-position: center; border-radius: 8px;">

                            @else

                                <div class="text-center p-5">
                                    <i class="fa-solid fa-utensils fs-1"></i>
                                    <p class="mt-3 mb-0">
                                        Foto menu belum tersedia.
                                    </p>
                                </div>

                            @endif

                        </div>
                    </div>
                </div>


                {{-- Informasi Menu --}}
                <div class="col-lg-5">
                    <div class="shop-details-right">

                        <span class="fs-14 theme3-clr">
                            {{ $menu->category }}
                        </span>

                        <h4 class="text-black mb-3 mt-2">
                            {{ $menu->name }}
                        </h4>

                        <h5 class="theme3-clr mb-3">
                            Rp {{ number_format($menu->price, 0, ',', '.') }}
                        </h5>

                        <div class="d-flex align-items-center gap-1 mb-xl-3 mb-2 fs-16">
                            Ketersediaan:
                            <span class="theme3-clr">Tersedia</span>
                        </div>

                        <p class="text-clr mb-30 fs-16">
                            {{ $menu->description ?: 'Belum ada deskripsi untuk menu ini.' }}
                        </p>


                        {{-- Form Pemesanan --}}
                        @if (Auth::check())

                            <form action="{{ route('cart.add', $menu->id) }}" method="POST">
                                @csrf

                                <div class="mb-30">
                                    <label for="quantity" class="text-black mb-2 d-block">
                                        Jumlah Pesanan
                                    </label>

                                    <input
                                        type="number"
                                        name="quantity"
                                        id="quantity"
                                        value="1"
                                        min="1"
                                        max="99"
                                        required
                                        class="form-control"
                                        style="width: 100px;">
                                </div>

                                <button type="submit" class="theme-btn h-44px">
                                    <img
                                        src="{{ asset('assets/landing/img/icons/cart.png') }}"
                                        alt="Keranjang">
                                    Tambah ke Keranjang
                                </button>
                            </form>

                        @else

                            <p class="text-clr mb-3">
                                Login terlebih dahulu untuk memesan makanan.
                            </p>

                            <form action="{{ route('login') }}" method="GET">

                                <input
                                    type="hidden"
                                    name="menu_id"
                                    value="{{ $menu->id }}">

                                <div class="mb-30">
                                    <label for="quantity" class="text-black mb-2 d-block">
                                        Jumlah Pesanan
                                    </label>

                                    <input
                                        type="number"
                                        name="quantity"
                                        id="quantity"
                                        value="1"
                                        min="1"
                                        max="99"
                                        required
                                        class="form-control"
                                        style="width: 100px;">
                                </div>

                                <button type="submit" class="theme-btn h-44px">
                                    Login untuk Memesan
                                </button>

                            </form>

                        @endif

                    </div>
                </div>

            </div>
        </div>

    </section>


    {{-- Ulasan Pelanggan --}}
    <section class="shop-section section-padding">

        <div class="container">

            <div class="mb-4">
                <h3>Ulasan Pelanggan</h3>

                <p class="text-clr">
                    Pendapat pelanggan tentang {{ $menu->name }}.
                </p>
            </div>


            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <p class="mb-1">{{ $error }}</p>
                    @endforeach
                </div>
            @endif


            {{-- Daftar Ulasan --}}
            <div class="mb-4">

                @forelse ($menu->reviews as $review)

                    <div class="border rounded-3 p-3 mb-3">

                        <h6 class="mb-2">
                            {{ $review->user->name ?? 'Pelanggan Foodzy' }}
                        </h6>

                        <p class="theme3-clr mb-2">
                            @for ($i = 1; $i <= 5; $i++)
                                {{ $i <= $review->rating ? '★' : '☆' }}
                            @endfor
                        </p>

                        <p class="mb-2">
                            {{ $review->comment }}
                        </p>

                        <small class="text-clr">
                            {{ $review->created_at->format('d-m-Y') }}
                        </small>

                    </div>

                @empty

                    <p class="text-clr">
                        Belum ada ulasan untuk menu ini.
                    </p>

                @endforelse

            </div>


            {{-- Form Ulasan --}}
            @auth

                @if ($reviewOrders->isNotEmpty())

                    <div class="border rounded-3 p-4">

                        <h4 class="mb-3">Berikan Ulasan</h4>

                        <form action="{{ route('reviews.store', $menu->id) }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="order_id" class="form-label">
                                    Pilih Pesanan
                                </label>

                                <select
                                    name="order_id"
                                    id="order_id"
                                    class="form-control"
                                    required>

                                    @foreach ($reviewOrders as $order)
                                        <option value="{{ $order->id }}">
                                            {{ $order->order_code }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>


                            <div class="mb-3">
                                <label for="rating" class="form-label">
                                    Rating
                                </label>

                                <select
                                    name="rating"
                                    id="rating"
                                    class="form-control"
                                    required>

                                    <option value="">Pilih rating</option>
                                    <option value="5">5 - Sangat Puas</option>
                                    <option value="4">4 - Puas</option>
                                    <option value="3">3 - Cukup</option>
                                    <option value="2">2 - Kurang</option>
                                    <option value="1">1 - Tidak Puas</option>

                                </select>
                            </div>


                            <div class="mb-3">
                                <label for="comment" class="form-label">
                                    Komentar
                                </label>

                                <textarea
                                    name="comment"
                                    id="comment"
                                    class="form-control"
                                    rows="4"
                                    maxlength="1000"
                                    placeholder="Tuliskan pendapat kamu tentang menu ini..."
                                    required>{{ old('comment') }}</textarea>
                            </div>


                            <button type="submit" class="theme-btn">
                                Kirim Ulasan
                            </button>

                        </form>

                    </div>

                @else

                    <p class="text-clr">
                        @if ($menu->reviews->where('user_id', auth()->id())->isNotEmpty())
                            Kamu sudah memberikan ulasan untuk menu ini pada pesanan yang tersedia.
                        @else
                            Kamu bisa memberikan ulasan setelah memesan menu ini dan pesanan selesai.
                        @endif
                    </p>

                @endif

            @else

                <p class="text-clr">
                    Silakan
                    <a href="{{ route('login') }}">login</a>
                    untuk memberikan ulasan.
                </p>

            @endauth

        </div>

    </section>

@endsection
