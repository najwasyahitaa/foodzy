@extends('landing.layouts.app')
@section('title', 'Checkout | Foodzy')
@section('content')
{{-- Breadcrumb --}}
<section class="breadcrumb-section position-relative fix bg-cover"
    style="background-image: url('{{ asset('assets/landing/img/hero/breadcrumb-banner.jpg') }}')">

    <div class="container">
        <div class="breadcrumb-content">
            <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                Checkout
            </h2>

            <ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
                <li>
                    <a href="{{ url('/') }}">Beranda</a>
                </li>
                <li>
                    <i class="fa-solid fa-angle-right"></i>
                </li>
                <li>
                    <a href="{{ route('cart.index') }}">Keranjang</a>
                </li>
                <li>
                    <i class="fa-solid fa-angle-right"></i>
                </li>
                <li>Checkout</li>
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


{{-- Form Checkout --}}
<section class="shop-section position-relative z-1 fix section-padding">

    <div class="container">

        {{-- Pesan Validasi --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data pesanan:</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('checkout.store') }}" method="POST" class="billing-form">
            @csrf

            <div class="row g-4">

                {{-- Informasi Pengiriman --}}
                <div class="col-lg-8">
                    <div class="checkout-billing-details h-100">

                        <h4 class="text-black mb-lg-4 mb-3">
                            Informasi Pengiriman
                        </h4>

                        <div class="row g-4">

                            <div class="col-12">
                                <div class="form-group m-0">
                                    <label class="mb-2">Nama Lengkap</label>

                                    <input
                                        type="text"
                                        name="customer_name"
                                        class="form-control"
                                        placeholder="Masukkan nama lengkap"
                                        value="{{ old('customer_name', Auth::user()->name) }}"
                                        required>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group m-0">
                                    <label class="mb-2">Nomor HP</label>

                                    <input
                                        type="text"
                                        name="customer_phone"
                                        class="form-control"
                                        placeholder="Masukkan nomor HP aktif"
                                        value="{{ old('customer_phone') }}"
                                        required>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group m-0">
                                    <label class="mb-2">Alamat Pengiriman</label>

                                    <textarea
                                        name="customer_address"
                                        class="form-control"
                                        rows="4"
                                        placeholder="Masukkan alamat lengkap pengiriman"
                                        required>{{ old('customer_address') }}</textarea>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group m-0">
                                    <label class="mb-2">Metode Pembayaran</label>

                                    <select name="payment_method" class="form-control" required>
                                        <option value="">Pilih metode pembayaran</option>

                                        <option value="COD" {{ old('payment_method') === 'COD' ? 'selected' : '' }}>
                                            COD (Bayar di Tempat)
                                        </option>

                                        <option value="Midtrans" {{ old('payment_method') === 'Midtrans' ? 'selected' : '' }}>
                                            Pembayaran Online (Midtrans - QRIS, Virtual Account, E-Wallet, dll.)
                                        </option>
                                    </select>

                                    <small class="text-muted d-block mt-2">
                                        Jika memilih Midtrans, kamu akan diarahkan ke halaman pembayaran Sandbox untuk melakukan simulasi.
                                    </small>
                                </div>
                            </div>

                        </div>

                        <div class="mt-4">
                            <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary">
                                Kembali ke Keranjang
                            </a>
                        </div>

                    </div>
                </div>


                {{-- Ringkasan Pesanan --}}
                <div class="col-lg-4">
                    <div class="shadow-cus d-flex flex-column justify-content-between coupon-group position-relative h-100 p-xl-4 p-3 rounded-3 bg-white">

                        <div>
                            <h5 class="border-bottom pb-2 mb-3">
                                Ringkasan Pesanan
                            </h5>

                            <div class="d-flex flex-column gap-3 align-items-center pb-4">

                                @foreach ($cart->details as $detail)
                                    @if ($detail->menu)

                                        <div class="order-summary d-flex justify-content-between w-100 gap-2">

                                            <div>
                                                <h5 class="text-black fs-14 fw-500 mb-1">
                                                    {{ $detail->menu->name }}
                                                </h5>

                                                <span class="fw-semibold theme-clr fs-12">
                                                    Rp {{ number_format($detail->menu->price, 0, ',', '.') }}
                                                </span>

                                                <div class="text-muted fs-12">
                                                    Jumlah: {{ $detail->quantity }}
                                                </div>
                                            </div>

                                            <div class="text-end">
                                                <span class="text-black fw-semibold">
                                                    Rp {{ number_format($detail->quantity * $detail->menu->price, 0, ',', '.') }}
                                                </span>
                                            </div>

                                        </div>

                                    @endif
                                @endforeach

                            </div>
                        </div>


                        {{-- Total dan Konfirmasi --}}
                        <div class="order-summary-footer">

                            <div class="d-flex align-items-center justify-content-between border-top pt-3 pb-2">
                                <span class="text-black fw-medium">
                                    Total Pembayaran
                                </span>

                                <span class="text-black fw-semibold">
                                    Rp {{ number_format($total, 0, ',', '.') }}
                                </span>
                            </div>

                            <button
                                type="submit"
                                class="theme-btn text-center justify-content-center w-100 mt-3">
                                Konfirmasi Pesanan
                            </button>

                        </div>

                    </div>
                </div>

            </div>
        </form>

    </div>

    <img
        src="{{ asset('assets/landing/img/inner-global-pasta.png') }}"
        alt="img"
        class="position-absolute bottom-0 end-0 float-bob-y mt-4 z-n1 d-sm-block d-none">
</section>
@endsection
