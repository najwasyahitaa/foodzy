@extends('landing.layouts.app')

@section('title', 'Pesanan Saya | Foodzy')

@section('content')
<section class="breadcrumb-section position-relative fix bg-cover"
    style="background-image: url('{{ asset('assets/landing/img/hero/breadcrumb-banner.jpg') }}')">
    <div class="container">
        <div class="breadcrumb-content">
            <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                Riwayat Pesanan
            </h2>
            <p class="fs-16 text-white text-center">
                Lihat status dan riwayat pesanan makananmu.
            </p>
        </div>
    </div>
    <img alt="img" class="bread-shape-start position-absolute"
        src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}"/>
    <img alt="img" class="bread-shape-end position-absolute d-sm-block d-none"
        src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}"/>
</section>

<section class="reservation-section fix section-padding position-relative">
    <div class="container">

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($orders->isEmpty())
            <div class="shadow-cus p-5 text-center">
                <h4 class="text-black mb-3">Belum Ada Pesanan</h4>
                <p class="text-clr mb-4">
                    Kamu belum memiliki riwayat pesanan.
                </p>
                <a href="{{ route('menu') }}" class="theme-btn">
                    Lihat Menu Makanan
                </a>
            </div>
        @else

            @foreach ($orders as $order)
                @php
                    $progress = [
                        'Menunggu Konfirmasi' => 10,
                        'Sedang Disiapkan' => 40,
                        'Dalam Perjalanan' => 75,
                        'Pesanan Diterima' => 100,
                        'Dibatalkan' => 0,
                    ];

                    $percentage = $progress[$order->status] ?? 0;
                @endphp

                <div class="shadow-cus p-lg-5 p-sm-4 p-3 mb-4">

                    <div class="d-flex justify-content-between flex-wrap gap-3 mb-4">
                        <div>
                            <h4 class="text-black mb-2">
                                {{ $order->order_code }}
                            </h4>
                            <span class="text-clr">
                                Tanggal:
                                {{ $order->created_at->format('d-m-Y H:i') }}
                            </span>
                        </div>

                        <div>
                            <span class="fw-semibold text-black">Status Pesanan</span>
                            <div class="mt-2">
                                <span class="badge bg-warning text-dark p-2">
                                    {{ $order->status }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="progress-area mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <strong class="text-black">Progres Pesanan</strong>
                            <strong class="text-black">{{ $percentage }}%</strong>
                        </div>
                        <div class="progress">
                            <div class="progress-bar"
                                role="progressbar"
                                style="width: {{ $percentage }}%"
                                aria-valuenow="{{ $percentage }}"
                                aria-valuemin="0"
                                aria-valuemax="100">
                            </div>
                        </div>
                    </div>

                    <h5 class="text-black mb-3">Detail Makanan</h5>

                    @foreach ($order->details as $detail)
                        <div class="d-flex justify-content-between gap-3 border-bottom py-3">
                            <div>
                                <strong class="text-black">
                                    {{ $detail->menu_name }}
                                </strong>
                                <div class="text-clr">
                                    {{ $detail->quantity }} x
                                    Rp {{ number_format($detail->price, 0, ',', '.') }}
                                </div>
                            </div>

                            <strong class="text-black">
                                Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                            </strong>
                        </div>
                    @endforeach

                    <div class="mt-4">
                        <h5 class="text-black mb-3">Informasi Pengiriman</h5>
                        <p class="text-clr mb-1">
                            Nama: {{ $order->customer_name }}
                        </p>
                        <p class="text-clr mb-1">
                            Nomor HP: {{ $order->customer_phone }}
                        </p>
                        <p class="text-clr mb-1">
                            Alamat: {{ $order->customer_address }}
                        </p>
                        <p class="text-clr mb-1">
                            Pembayaran: {{ $order->payment_method }}
                        </p>
                    </div>

                    <div class="border-top mt-4 pt-3">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <div>
                                <strong class="text-black">Total Pembayaran</strong>
                                <div class="theme-clr fw-semibold mt-1">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </div>
                            </div>

                            <a href="{{ route('orders.status', $order->id) }}"
                                class="theme-btn rounded-2">
                                <i class="fa-solid fa-truck-fast me-2"></i>
                                Lihat Status Pesanan
                            </a>
                        </div>
                    </div>

                </div>
            @endforeach

            <div class="mt-3">
                {{ $orders->links() }}
            </div>

        @endif

    </div>
</section>
@endsection
