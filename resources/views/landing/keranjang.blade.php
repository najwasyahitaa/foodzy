@extends('landing.layouts.app')

@section('title', 'Keranjang | Foodzy')

@section('content')

{{-- BREADCRUMB --}}
<section class="breadcrumb-section position-relative fix bg-cover"
    style="background-image: url('{{ asset('assets/landing/img/hero/breadcrumb-banner.jpg') }}')">

    <div class="container">
        <div class="breadcrumb-content">
            <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                Keranjang Saya
            </h2>

            <ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
                <li>
                    <a href="{{ route('home') }}">Beranda</a>
                </li>
                <li><i class="fa-solid fa-angle-right"></i></li>
                <li>
                    <a href="{{ route('menu') }}">Menu Makanan</a>
                </li>
                <li><i class="fa-solid fa-angle-right"></i></li>
                <li>Keranjang</li>
            </ul>
        </div>
    </div>

    <img alt="img"
        class="bread-shape-start position-absolute"
        src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}"/>

    <img alt="img"
        class="bread-shape-end position-absolute d-sm-block d-none"
        src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}"/>

</section>


{{-- ISI KERANJANG --}}
<section class="shop-section position-relative z-1 fix section-padding">
    <div class="container">

        {{-- PESAN BERHASIL / ERROR --}}
        @if(session('success'))
            <div class="alert alert-success mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger mb-4">
                {{ session('error') }}
            </div>
        @endif

        @if($cart->details->isEmpty())

            {{-- KERANJANG KOSONG --}}
            <div class="text-center py-5">
                <i class="fa-solid fa-cart-shopping fs-1 theme3-clr mb-3"></i>

                <h4 class="text-black mb-3">
                    Keranjang Masih Kosong
                </h4>

                <p class="text-clr mb-4">
                    Kamu belum menambahkan menu makanan ke keranjang.
                    Yuk, pilih menu favoritmu!
                </p>

                <a href="{{ route('menu') }}" class="theme-btn">
                    Lihat Menu Makanan
                </a>
            </div>

        @else

            <div class="row g-4">

                {{-- DAFTAR PRODUK --}}
                <div class="col-lg-8">

                    <div class="table-cart-inner p-xxl-4 p-xl-4 p-3">

                        <div class="table-responsive">
                            <table class="table m-0 align-middle">

                                <thead>
                                    <tr>
                                        <th class="pb-3">Menu</th>
                                        <th class="pb-3">Harga</th>
                                        <th class="pb-3">Jumlah</th>
                                        <th class="pb-3">Subtotal</th>
                                        <th class="pb-3 text-center">Hapus</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach($cart->details as $detail)

                                        @if($detail->menu)

                                            <tr class="border-bottom">

                                                {{-- INFORMASI MENU --}}
                                                <td class="p-3">
                                                    <div class="d-flex align-items-center gap-3">

                                                        @if($detail->menu->image)

                                                            @if(\Illuminate\Support\Str::startsWith($detail->menu->image, ['http://', 'https://']))
                                                                <img
                                                                    src="{{ $detail->menu->image }}"
                                                                    alt="{{ $detail->menu->name }}"
                                                                    class="border rounded-2"
                                                                    style="width:75px;height:75px;object-fit:cover;"
                                                                >
                                                            @else
                                                                <img
                                                                    src="{{ asset('storage/' . $detail->menu->image) }}"
                                                                    alt="{{ $detail->menu->name }}"
                                                                    class="border rounded-2"
                                                                    style="width:75px;height:75px;object-fit:cover;"
                                                                >
                                                            @endif

                                                        @else

                                                            <img
                                                                src="{{ asset('assets/landing/img/inner/shop-cart.jpg') }}"
                                                                alt="{{ $detail->menu->name }}"
                                                                class="border rounded-2"
                                                                style="width:75px;height:75px;object-fit:cover;"
                                                            >

                                                        @endif

                                                        <div>
                                                            <h6 class="text-black mb-1">
                                                                {{ $detail->menu->name }}
                                                            </h6>

                                                            <span class="text-clr fs-14">
                                                                {{ $detail->menu->category }}
                                                            </span>
                                                        </div>

                                                    </div>
                                                </td>

                                                {{-- HARGA --}}
                                                <td class="p-3">
                                                    <span class="theme3-clr fw-semibold">
                                                        Rp{{ number_format($detail->menu->price, 0, ',', '.') }}
                                                    </span>
                                                </td>

                                                {{-- UBAH JUMLAH --}}
                                                <td class="p-3">

                                                    <form
                                                        action="{{ route('cart.update', $detail->id) }}"
                                                        method="POST"
                                                        class="d-flex align-items-center gap-2"
                                                    >
                                                        @csrf

                                                        <input
                                                            type="number"
                                                            name="quantity"
                                                            value="{{ $detail->quantity }}"
                                                            min="1"
                                                            max="99"
                                                            required
                                                            class="form-control"
                                                            style="width:75px;"
                                                        >

                                                        <button
                                                            type="submit"
                                                            class="btn btn-sm border"
                                                            title="Perbarui jumlah"
                                                        >
                                                            <i class="fa-solid fa-rotate"></i>
                                                        </button>

                                                    </form>

                                                </td>

                                                {{-- SUBTOTAL --}}
                                                <td class="p-3">
                                                    <strong class="text-black">
                                                        Rp{{ number_format($detail->menu->price * $detail->quantity, 0, ',', '.') }}
                                                    </strong>
                                                </td>

                                                {{-- HAPUS MENU --}}
                                                <td class="p-3 text-center">

                                                    <form
                                                        action="{{ route('cart.remove', $detail->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Yakin ingin menghapus menu ini dari keranjang?')"
                                                    >
                                                        @csrf
                                                        @method('DELETE')

                                                        <button
                                                            type="submit"
                                                            class="btn p-0 border-0 text-danger"
                                                            title="Hapus menu"
                                                        >
                                                            <i class="fa-solid fa-trash"></i>
                                                        </button>

                                                    </form>

                                                </td>

                                            </tr>

                                        @endif

                                    @endforeach

                                </tbody>

                            </table>
                        </div>

                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mt-4">

                            <a href="{{ route('menu') }}" class="theme-btn">
                                Lanjut Belanja
                            </a>

                        </div>

                    </div>

                </div>


                {{-- RINGKASAN PESANAN --}}
                <div class="col-lg-4">

                    <div class="shadow-cus coupon-group p-xl-4 p-3 rounded-3 bg-white">

                        <h5 class="border-bottom pb-3 mb-3">
                            Ringkasan Keranjang
                        </h5>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-clr">Jumlah jenis menu</span>

                            <strong class="text-black">
                                {{ $cart->details->count() }} menu
                            </strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-clr">Total item</span>

                            <strong class="text-black">
                                {{ $cart->details->sum('quantity') }} item
                            </strong>
                        </div>

                        <div class="border-top pt-3 mt-3">

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="text-black mb-0">Total Harga</h5>

                                <h5 class="theme3-clr mb-0">
                                    Rp{{ number_format($total, 0, ',', '.') }}
                                </h5>
                            </div>

                            <a
                                href="{{ route('checkout.index') }}"
                                class="theme-btn text-center justify-content-center w-100"
                            >
                                Lanjut ke Checkout
                                <i class="fa-solid fa-arrow-right ms-2"></i>
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        @endif

    </div>
</section>

@endsection