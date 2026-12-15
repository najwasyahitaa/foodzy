@extends('landing.layouts.app')
@section('title', 'Dashboard Kurir | Foodzy')
@section('content')

<style>
    .courier-dashboard {
        padding: 45px 0 70px;
        background: #fff;
    }

    .courier-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 28px;
    }

    .courier-heading h2 {
        font-size: 25px;
        font-weight: 700;
        color: #222;
        margin-bottom: 5px;
    }

    .courier-heading p {
        color: #888;
        font-size: 14px;
        margin: 0;
    }

    .courier-heading .theme-btn {
        border: none;
        padding: 10px 23px;
        border-radius: 5px;
    }

    /* Statistik */
    .courier-stat {
        background: #fff;
        border: 1px solid #eee;
        padding: 20px;
        height: 100%;
        border-radius: 8px;
        transition: .2s ease;
    }

    .courier-stat:hover {
        border-color: #ff5e00;
    }

    .courier-stat .stat-label {
        display: block;
        font-size: 14px;
        color: #777;
        margin-bottom: 10px;
    }

    .courier-stat strong {
        display: block;
        font-size: 29px;
        font-weight: 700;
        color: #222;
        line-height: 1.2;
    }

    .courier-stat .stat-description {
        display: block;
        font-size: 12px;
        color: #999;
        margin-top: 8px;
    }

    .courier-stat.stat-orange strong {
        color: #ff5e00;
    }

    .courier-panel {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 8px;
        padding: 23px;
    }

    .courier-panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .courier-panel-header h4 {
        font-size: 19px;
        font-weight: 700;
        color: #222;
        margin-bottom: 5px;
    }

    .courier-panel-header p {
        font-size: 13px;
        color: #999;
        margin: 0;
    }

    .courier-table {
        margin-bottom: 0;
    }

    .courier-table thead th {
        background: #fafafa;
        color: #555;
        font-size: 12px;
        font-weight: 600;
        padding: 14px 12px;
        border-bottom: 1px solid #eee;
        white-space: nowrap;
    }

    .courier-table tbody td {
        padding: 15px 12px;
        color: #666;
        font-size: 13px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f1f1;
    }

    .courier-table tbody tr:last-child td {
        border-bottom: none;
    }

    .courier-order-code {
        color: #222;
        font-weight: 600;
    }

    .courier-table small {
        font-size: 11px;
    }

    .courier-table a {
        color: #ff5e00;
        text-decoration: none;
    }

    .courier-table a:hover {
        text-decoration: underline;
    }

    .courier-status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 4px;
        background: #fff3eb;
        color: #e85b0b;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .courier-action-btn {
        border: none;
        padding: 8px 12px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 500;
        white-space: nowrap;
        cursor: pointer;
        transition: .2s;
    }

    .courier-btn-orange {
        background: #ff5e00;
        color: #fff;
    }

    .courier-btn-orange:hover {
        background: #e65300;
    }

    .courier-btn-green {
        background: #198754;
        color: #fff;
    }

    .courier-btn-green:hover {
        background: #146c43;
    }

    .courier-empty {
        padding: 40px 15px !important;
        text-align: center;
        color: #999 !important;
    }

    .courier-empty strong {
        display: block;
        color: #444;
        font-size: 15px;
        margin-bottom: 5px;
    }

    .courier-dashboard .alert {
        border-radius: 5px;
        font-size: 14px;
        margin-bottom: 18px;
    }

    .courier-pagination {
        margin-top: 22px;
    }

    .courier-pagination .pagination {
        justify-content: flex-end;
        margin-bottom: 0;
    }

    .courier-pagination .page-link {
        color: #ff5e00;
        border-color: #eee;
        font-size: 13px;
    }

    .courier-pagination .page-item.active .page-link {
        background: #ff5e00;
        border-color: #ff5e00;
        color: #fff;
    }

    @media(max-width: 767px) {
        .courier-dashboard {
            padding: 30px 0 50px;
        }

        .courier-heading h2 {
            font-size: 22px;
        }

        .courier-stat {
            padding: 16px;
        }

        .courier-stat strong {
            font-size: 25px;
        }

        .courier-panel {
            padding: 15px;
        }

        .courier-panel-header h4 {
            font-size: 17px;
        }

        .courier-table thead th,
        .courier-table tbody td {
            padding: 12px 10px;
        }

        .courier-pagination .pagination {
            justify-content: center;
        }
    }
</style>

<section class="breadcrumb-section position-relative fix bg-cover"
    style="background-image: url('{{ asset('assets/landing/img/hero/breadcrumb-banner.jpg') }}')">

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

    <img class="bread-shape-start position-absolute"
        src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}"
        alt="">

    <img class="bread-shape-end position-absolute d-sm-block d-none"
        src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}"
        alt="">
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

                                        <form method="POST"
                                            action="{{ route('courier.orders.status', $order) }}">
                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden"
                                                name="status"
                                                value="Dalam Perjalanan">

                                            <button class="courier-action-btn courier-btn-orange"
                                                type="submit">
                                                Mulai Antar
                                            </button>
                                        </form>

                                    @elseif($order->status === 'Dalam Perjalanan')

                                        <form method="POST"
                                            action="{{ route('courier.orders.status', $order) }}">
                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden"
                                                name="status"
                                                value="Pesanan Diterima">

                                            <button class="courier-action-btn courier-btn-green"
                                                type="submit"
                                                onclick="return confirm('Konfirmasi bahwa pesanan sudah diterima pelanggan?')">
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