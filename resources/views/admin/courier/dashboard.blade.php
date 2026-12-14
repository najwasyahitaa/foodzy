
@extends('landing.layouts.app')

@section('title', 'Dashboard Kurir | Foodzy')

@section('content')

<style>
    /* ==============================
       BREADCRUMB MOZzo
    ============================== */
    .courier-breadcrumb {
        position: relative;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        padding: 110px 0 100px;
        text-align: center;
    }

    .courier-breadcrumb .breadcrumb-content {
        position: relative;
        z-index: 2;
    }

    .courier-breadcrumb h2 {
        color: #fff;
        font-size: 38px;
        font-weight: 800;
        margin-bottom: 15px;
    }

    .courier-breadcrumb .breadcrumb {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        padding: 0;
        margin: 0;
        list-style: none;
        background: transparent;
    }

    .courier-breadcrumb .breadcrumb li {
        color: #fff;
        font-size: 14px;
    }

    .courier-breadcrumb .breadcrumb li a {
        color: #fff;
        text-decoration: none;
    }

    .courier-breadcrumb .breadcrumb li a:hover {
        color: #ff5e00;
    }

    /* ==============================
       DASHBOARD
    ============================== */
    .courier-dashboard {
        padding: 55px 0 80px;
        background: #f8f9fb;
    }

    .courier-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 30px;
    }

    .courier-heading h2 {
        color: #171717;
        font-weight: 800;
        font-size: 27px;
        margin-bottom: 7px;
    }

    .courier-heading p {
        color: #777;
        font-size: 15px;
    }

    .courier-heading .theme-btn {
        border: none;
        padding: 11px 25px;
        border-radius: 8px;
    }

    /* ==============================
       KARTU STATISTIK
    ============================== */
    .courier-stat {
        position: relative;
        background: #fff;
        border: 1px solid #eee;
        border-radius: 14px;
        padding: 23px;
        height: 100%;
        overflow: hidden;
        box-shadow: 0 4px 18px rgba(0,0,0,.035);
        transition: all .3s ease;
    }

    .courier-stat:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,.07);
        border-color: #ffb184;
    }

    .courier-stat::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: #ff5e00;
    }

    .courier-stat .stat-label {
        display: block;
        color: #777;
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 9px;
    }

    .courier-stat strong {
        display: block;
        font-size: 32px;
        line-height: 1.2;
        color: #171717;
        font-weight: 800;
    }

    .courier-stat .stat-description {
        display: block;
        color: #aaa;
        font-size: 12px;
        margin-top: 8px;
    }

    .courier-stat.stat-orange strong {
        color: #ff5e00;
    }

    /* ==============================
       PANEL PESANAN
    ============================== */
    .courier-panel {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 4px 20px rgba(0,0,0,.035);
    }

    .courier-panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 22px;
    }

    .courier-panel-header h4 {
        color: #171717;
        font-size: 20px;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .courier-panel-header p {
        color: #999;
        font-size: 13px;
        margin-bottom: 0;
    }

    /* ==============================
       TABEL PESANAN
    ============================== */
    .courier-table {
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .courier-table thead th {
        background: #fff7f2;
        color: #555;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 16px 13px;
        border-bottom: 1px solid #f1e5de;
        white-space: nowrap;
    }

    .courier-table thead th:first-child {
        border-radius: 8px 0 0 8px;
    }

    .courier-table thead th:last-child {
        border-radius: 0 8px 8px 0;
    }

    .courier-table tbody td {
        padding: 17px 13px;
        vertical-align: middle;
        color: #555;
        font-size: 13px;
        border-bottom: 1px solid #f1f1f1;
    }

    .courier-table tbody tr {
        transition: background .2s ease;
    }

    .courier-table tbody tr:hover {
        background: #fffaf7;
    }

    .courier-table tbody tr:last-child td {
        border-bottom: none;
    }

    .courier-order-code {
        color: #171717;
        font-weight: 800;
        font-size: 13px;
    }

    .courier-table small {
        display: inline-block;
        margin-top: 5px;
        font-size: 11px;
    }

    .courier-table a {
        color: #ff5e00;
        text-decoration: none;
    }

    .courier-table a:hover {
        text-decoration: underline;
    }

    /* ==============================
       STATUS PESANAN
    ============================== */
    .courier-status {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 30px;
        background: #fff1e8;
        color: #d94d00;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* ==============================
       TOMBOL AKSI
    ============================== */
    .courier-action-btn {
        border: none;
        border-radius: 7px;
        padding: 8px 13px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
        transition: all .2s ease;
    }

    .courier-action-btn:hover {
        transform: translateY(-2px);
    }

    .courier-btn-orange {
        background: #ff5e00;
        color: #fff;
    }

    .courier-btn-orange:hover {
        background: #e65300;
        color: #fff;
    }

    .courier-btn-green {
        background: #198754;
        color: #fff;
    }

    .courier-btn-green:hover {
        background: #146c43;
        color: #fff;
    }

    /* ==============================
       PESAN KOSONG
    ============================== */
    .courier-empty {
        padding: 45px 15px !important;
        text-align: center;
        color: #999 !important;
    }

    .courier-empty strong {
        display: block;
        color: #555;
        font-size: 15px;
        margin-bottom: 5px;
    }

    /* ==============================
       ALERT
    ============================== */
    .courier-dashboard .alert {
        border: none;
        border-radius: 9px;
        padding: 14px 18px;
        margin-bottom: 18px;
        font-size: 14px;
    }

    /* ==============================
       PAGINATION
    ============================== */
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
        border-radius: 6px;
        margin: 0 3px;
        font-size: 13px;
    }

    .courier-pagination .page-item.active .page-link {
        background: #ff5e00;
        border-color: #ff5e00;
        color: #fff;
    }

    /* ==============================
       RESPONSIVE
    ============================== */
    @media(max-width: 767px) {
        .courier-breadcrumb {
            padding: 75px 0;
        }

        .courier-breadcrumb h2 {
            font-size: 28px;
        }

        .courier-dashboard {
            padding: 35px 0 55px;
        }

        .courier-heading h2 {
            font-size: 23px;
        }

        .courier-stat {
            padding: 17px;
        }

        .courier-stat strong {
            font-size: 26px;
        }

        .courier-panel {
            padding: 17px;
        }

        .courier-panel-header h4 {
            font-size: 18px;
        }

        .courier-table thead th,
        .courier-table tbody td {
            padding: 13px 11px;
        }

        .courier-pagination .pagination {
            justify-content: center;
        }
    }
</style>


{{-- BREADCRUMB DASHBOARD KURIR --}}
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

<!-- ==============================
     KONTEN DASHBOARD
============================== -->
<section class="courier-dashboard">
    <div class="container">

        <!-- Notifikasi -->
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


        <!-- Heading -->
        <div class="courier-heading">
            <div>
                <h2>Halo, {{ Auth::user()->name }}!</h2>
                <p class="mb-0">
                    Selamat bekerja! Berikut daftar tugas pengantaran kamu.
                </p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="theme-btn" type="submit">
                    Logout
                </button>
            </form>
        </div>


        <!-- Statistik -->
        <div class="row g-3 mb-4">

            <div class="col-6 col-lg-3">
                <div class="courier-stat">
                    <span class="stat-label">Total Tugas</span>
                    <strong>{{ $totalOrders }}</strong>
                    <span class="stat-description">Seluruh pesanan ditugaskan</span>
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
                    <span class="stat-description">Sedang dikirim ke pelanggan</span>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="courier-stat">
                    <span class="stat-label">Selesai</span>
                    <strong>{{ $completedOrders }}</strong>
                    <span class="stat-description">Pengantaran berhasil</span>
                </div>
            </div>

        </div>


        <!-- Daftar Pesanan -->
        <div class="courier-panel">

            <div class="courier-panel-header">
                <div>
                    <h4>Daftar Pesanan Saya</h4>
                    <p>Kelola dan pantau tugas pengantaran pelanggan.</p>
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

                                        <span class="text-success fw-bold">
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

            <!-- Pagination -->
            <div class="courier-pagination">
                {{ $orders->links() }}
            </div>

        </div>

    </div>
</section>

@endsection
