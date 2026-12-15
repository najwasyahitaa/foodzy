@extends('landing.layouts.app')

@section('title', 'Status Pesanan | Foodzy')

@section('content')

{{-- BREADCRUMB --}}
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

{{-- DAFTAR STATUS PESANAN --}}
<section class="reservation-section fix section-padding">
    <div class="container">

        @if ($orders->isEmpty())

            <div class="shadow-cus p-5 text-center">
                <i class="fa-solid fa-truck-fast fs-1 theme-clr mb-3"></i>

                <h4 class="text-black mb-3">
                    Belum Ada Pesanan
                </h4>

                <p class="text-clr mb-4">
                    Kamu belum memiliki pesanan yang dapat dipantau.
                </p>

                <a href="{{ route('menu') }}" class="theme-btn">
                    Lihat Menu Makanan
                </a>
            </div>

        @else

            @foreach ($orders as $order)

                @php
                    $statuses = [
                        'Menunggu Konfirmasi',
                        'Sedang Disiapkan',
                        'Dalam Perjalanan',
                        'Pesanan Diterima',
                    ];

                    $currentStep = array_search($order->status, $statuses);

                    $progress = $currentStep === false
                        ? 0
                        : (($currentStep + 1) / count($statuses)) * 100;
                @endphp

                <div class="shadow-cus p-lg-5 p-sm-4 p-3 mb-4">

                    {{-- INFORMASI PESANAN --}}
                    <div class="d-flex justify-content-between flex-wrap gap-3 mb-4">

                        <div>
                            <h4 class="text-black mb-2">
                                {{ $order->order_code }}
                            </h4>

                            <p class="text-clr mb-0">
                                Tanggal:
                                {{ $order->created_at->format('d-m-Y H:i') }}
                            </p>
                        </div>

                        <div>
                            <span class="fw-semibold text-black">
                                Status Saat Ini
                            </span>

                            <div class="mt-2">
                                @if ($order->status === 'Dibatalkan')
                                    <span class="badge bg-danger p-2">
                                        {{ $order->status }}
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark p-2">
                                        {{ $order->status }}
                                    </span>
                                @endif
                            </div>
                        </div>

                    </div>

                    {{-- PROGRES PESANAN --}}
                    @if ($order->status === 'Dibatalkan')

                        <div class="alert alert-danger">
                            <i class="fa-solid fa-circle-xmark me-2"></i>
                            Pesanan ini telah dibatalkan.
                        </div>

                    @else

                        <h5 class="text-black mb-3">
                            Progres Pengantaran
                        </h5>

                        <div class="progress mb-3" style="height: 12px;">
                            <div class="progress-bar"
                                role="progressbar"
                                style="width: {{ $progress }}%">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between flex-wrap gap-2 mb-4">

                            @foreach ($statuses as $index => $status)
                                <div class="text-center">
                                    <i class="fa-solid fa-circle
                                        {{ $currentStep !== false && $index <= $currentStep
                                            ? 'theme-clr'
                                            : 'text-secondary' }}">
                                    </i>

                                    <p class="fs-12 text-clr mt-2 mb-0">
                                        {{ $status }}
                                    </p>
                                </div>
                            @endforeach

                        </div>

                    @endif

                    {{-- RINGKASAN --}}
                    <div class="border-top pt-3">

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                            <div>
                                <span class="text-clr">
                                    Total Pembayaran
                                </span>

                                <h5 class="theme-clr mt-1 mb-0">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </h5>
                            </div>

                            <a href="{{ route('orders.status', $order->id) }}"
                                class="theme-btn rounded-2">
                                <i class="fa-solid fa-eye me-2"></i>
                                Detail Status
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
