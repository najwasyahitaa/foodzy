@extends('landing.layouts.app')
@section('title', 'Dashboard Kurir | Foodzy')
@section('content')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/landing/css/courier.css') }}">
@endpush

<section class="breadcrumb-section position-relative fix bg-cover" style="background-image: url('{{ asset('assets/landing/img/hero/breadcrumb-banner.jpg') }}')">

    <div class="container">
        <div class="breadcrumb-content">
            <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                Dashboard Kurir
            </h2>

            <ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
                <li>
                    <a href="{{ route('home') }}">Beranda</a>
                </li>
                <li>
                    <i class="fa-solid fa-angle-right"></i>
                </li>
                <li>Dashboard Kurir</li>
            </ul>
        </div>
    </div>

    <img class="bread-shape-start position-absolute" src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}" alt="">

    <img class="bread-shape-end position-absolute d-sm-block d-none" src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}" alt="">
</section>

<section class="courier-dashboard">
    <div class="container">

        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
        @endif

        <div class="courier-heading">
            <div>
                <h2>Halo, {{ Auth::user()->name }}!</h2>
                <p>Berikut daftar pesanan yang perlu kamu antarkan.</p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="theme-btn" type="submit">
                    Logout
                </button>
            </form>
        </div>

        <div class="row g-3 mb-4">

            <div class="col-6 col-lg-3">
                <div class="courier-stat">
                    <span class="stat-label">Total Tugas</span>
                    <strong>{{ $totalOrders }}</strong>
                    <span class="stat-description">Seluruh pesanan</span>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="courier-stat stat-orange">
                    <span class="stat-label">Perlu Diantar</span>
                    <strong>{{ $readyOrders }}</strong>
                    <span class="stat-description">Menunggu pengantaran</span>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="courier-stat">
                    <span class="stat-label">Dalam Perjalanan</span>
                    <strong>{{ $deliveryOrders }}</strong>
                    <span class="stat-description">Pesanan sedang dikirim</span>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="courier-stat">
                    <span class="stat-label">Selesai</span>
                    <strong>{{ $completedOrders }}</strong>
                    <span class="stat-description">Pesanan telah diterima</span>
                </div>
            </div>

        </div>

        <div class="courier-panel">

            <div class="courier-panel-header">
                <div>
                    <h4>Daftar Pesanan Saya</h4>
                    <p>Pesanan yang menjadi tanggung jawab pengantaran kamu.</p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table courier-table align-middle">

                    <thead>
                        <tr>
                            <th>Kode Pesanan</th>
                            <th>Penerima</th>
                            <th>Kontak</th>
                            <th>Alamat</th>
                            <th>Pesanan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orders as $order)
                        <tr>

                            <td>
                                <span class="courier-order-code">
                                    {{ $order->order_code }}
                                </span>
                                <br>
                                <small class="text-muted">
                                    {{ $order->created_at->format('d/m/Y H:i') }}
                                </small>
                            </td>

                            <td>
                                <strong>{{ $order->customer_name }}</strong>
                            </td>

                            <td>
                                <a href="tel:{{ $order->customer_phone }}">
                                    {{ $order->customer_phone }}
                                </a>
                            </td>

                            <td style="min-width:190px">
                                {{ $order->customer_address }}
                            </td>

                            <td style="min-width:160px">
                                {{ $order->items_summary }}
                            </td>

                            <td>
                                <span class="courier-status">
                                    {{ $order->status }}
                                </span>
                            </td>

                            <td style="min-width:150px">

                                @if(in_array($order->status, ['Diproses', 'Sedang Disiapkan'], true))

                                <form method="POST" action="{{ route('courier.orders.status', $order) }}">
                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="status" value="Dalam Perjalanan">

                                    <button class="courier-action-btn courier-btn-orange" type="submit">
                                        Mulai Antar
                                    </button>
                                </form>

                                @elseif($order->status === 'Dalam Perjalanan')

                                <form method="POST" action="{{ route('courier.orders.status', $order) }}">
                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="status" value="Pesanan Diterima">

                                    <button class="courier-action-btn courier-btn-green" type="submit" onclick="return confirm('Konfirmasi bahwa pesanan sudah diterima pelanggan?')">
                                        Tandai Diterima
                                    </button>
                                </form>

                                @elseif($order->status === 'Pesanan Diterima')

                                <span class="text-success fw-semibold">
                                    Pengantaran selesai
                                </span>

                                @else

                                <span class="text-muted">
                                    Menunggu diproses admin
                                </span>

                                @endif

                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="7" class="courier-empty">
                                <strong>Belum Ada Pesanan</strong>
                                Saat ini belum ada pesanan yang ditugaskan kepada kamu.
                            </td>
                        </tr>

                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="courier-pagination">
                {{ $orders->links() }}
            </div>

        </div>

    </div>
</section>

@endsection
