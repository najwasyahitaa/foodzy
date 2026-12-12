@extends('landing.layouts.app')

@section('title', 'Status Pesanan | Foodzy')

@section('content')
<section class="breadcrumb-section position-relative fix bg-cover"
    style="background-image: url('{{ asset('assets/landing/img/hero/breadcrumb-banner.jpg') }}')">
    <div class="container">
        <div class="breadcrumb-content">
            <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                Status Pesanan
            </h2>
            <p class="fs-16 text-white text-center">
                Pantau perkembangan pesanan makananmu.
            </p>
        </div>
    </div>
    <img alt="img" class="bread-shape-start position-absolute"
        src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}"/>
    <img alt="img" class="bread-shape-end position-absolute d-sm-block d-none"
        src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}"/>
</section>

<section class="reservation-section fix section-padding">
    <div class="container">

        @if (!$order)
            <div class="shadow-cus p-5 text-center">
                <h4 class="text-black mb-3">Belum Ada Pesanan</h4>
                <p class="text-clr mb-4">
                    Kamu belum memiliki pesanan untuk dilacak.
                </p>
                <a href="{{ route('menu') }}" class="theme-btn">
                    Lihat Menu Makanan
                </a>
            </div>
        @else
            @php
                $statuses = [
                    'Menunggu Konfirmasi',
                    'Sedang Disiapkan',
                    'Dalam Perjalanan',
                    'Pesanan Diterima',
                ];

                $currentStep = array_search($order->status, $statuses);
            @endphp

            <div class="shadow-cus p-lg-5 p-sm-4 p-3">
                <div class="mb-4">
                    <h4 class="text-black mb-2">
                        Pesanan {{ $order->order_code }}
                    </h4>
                    <p class="text-clr mb-1">
                        Tanggal:
                        {{ $order->created_at->format('d-m-Y H:i') }}
                    </p>
                    <p class="text-clr mb-0">
                        Status saat ini:
                        <strong>{{ $order->status }}</strong>
                    </p>
                </div>

                @if ($order->status === 'Dibatalkan')
                    <div class="alert alert-danger">
                        Pesanan ini telah dibatalkan.
                    </div>
                @else
                    <h5 class="text-black mb-3">Progres Pesanan</h5>

                    <div class="progress mb-4">
                        <div class="progress-bar"
                            role="progressbar"
                            style="width: {{ $currentStep === false ? 0 : (($currentStep + 1) / 4) * 100 }}%">
                        </div>
                    </div>

                    <ul class="preparetion-traking">
                        @foreach ($statuses as $index => $status)
                            <li class="d-flex position-relative gap-3 mb-4 {{ $currentStep !== false && $index <= $currentStep ? 'active' : '' }}">
                                <i class="fa-solid fa-circle fs-20 text-clr"></i>
                                <div>
                                    <h5 class="fw-500 fs-20 text-black mb-2">
                                        {{ $status }}
                                    </h5>

                                    @if ($index === 0)
                                        <p class="fs-14 text-clr">
                                            Pesanan sudah diterima oleh sistem.
                                        </p>
                                    @elseif ($index === 1)
                                        <p class="fs-14 text-clr">
                                            Pesanan sedang disiapkan.
                                        </p>
                                    @elseif ($index === 2)
                                        <p class="fs-14 text-clr">
                                            Pesanan sedang diantarkan.
                                        </p>
                                    @else
                                        <p class="fs-14 text-clr">
                                            Pesanan telah diterima pelanggan.
                                        </p>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <hr>

                <h5 class="text-black mb-3">Ringkasan Pesanan</h5>

                @foreach ($order->details as $detail)
                    <div class="d-flex justify-content-between gap-3 border-bottom py-2">
                        <span class="text-black">
                            {{ $detail->menu_name }} x {{ $detail->quantity }}
                        </span>
                        <strong class="text-black">
                            Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                        </strong>
                    </div>
                @endforeach

                <div class="d-flex justify-content-between mt-3">
                    <strong class="text-black">Total Pembayaran</strong>
                    <strong class="theme-clr">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </strong>
                </div>

                <div class="mt-4">
                    <a href="{{ route('orders.status', $order->id) }}"
                        class="theme-btn rounded-2">
                        <i class="fa-solid fa-truck-fast me-2"></i>
                        Detail Status Pesanan
                    </a>
                </div>
            </div>
        @endif

    </div>
</section>
@endsection
