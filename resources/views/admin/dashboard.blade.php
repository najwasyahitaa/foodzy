```php
@extends('admin.layouts.app')

@section('title', 'Dashboard | ' . config('app.name'))
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Selamat Datang Di Foodzy!')


@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/vendor/chartist/css/chartist.min.css') }}">

    <style>
        /* Khusus mengubah empat kotak dashboard */
        .grd-card {
            background: linear-gradient(
                120deg,
                #EA7A9A 0%,
                #D96C8D 100%
            ) !important;
        }

        /* Mempertahankan tulisan berwarna putih */
        .grd-card h2,
        .grd-card span {
            color: #FFFFFF !important;
        }

        /* Mempertahankan lingkaran putih */
        .grd-card .circle {
            background-color: #FFFFFF !important;
        }
    </style>
@endpush


@section('content')
<div class="container-fluid">
    <div class="row">

        {{-- TOTAL MENU --}}
        <div class="col-xl-3 col-xxl-6 col-sm-6">
            <div class="card grd-card">
                <div class="card-body">
                    <div class="media align-items-center">
                        <div class="media-body me-2">
                            <h2 class="text-white font-w600">
                                {{ number_format($totalMenus) }}
                            </h2>
                            <span class="text-white">Total Menu</span>
                        </div>
                        <div class="d-inline-block position-relative donut-chart-sale">
                            <span class="donut1"
                                data-peity='{ "fill": ["rgb(255,255,255)", "rgba(255,255,255,0)"], "innerRadius": 41, "radius": 10}'>6/8</span>
                            <span class="circle bg-white"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TOTAL PENDAPATAN --}}
        <div class="col-xl-3 col-xxl-6 col-sm-6">
            <div class="card grd-card">
                <div class="card-body">
                    <div class="media align-items-center">
                        <div class="media-body me-2">
                            <h2 class="text-white font-w600">
                                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                            </h2>
                            <span class="text-white">Total Pendapatan</span>
                        </div>
                        <div class="d-inline-block position-relative donut-chart-sale">
                            <span class="donut1"
                                data-peity='{ "fill": ["rgb(255,255,255)", "rgba(255,255,255,0)"], "innerRadius": 41, "radius": 10}'>3/8</span>
                            <span class="circle bg-white"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TOTAL PESANAN --}}
        <div class="col-xl-3 col-xxl-6 col-sm-6">
            <div class="card grd-card">
                <div class="card-body">
                    <div class="media align-items-center">
                        <div class="media-body me-2">
                            <h2 class="text-white font-w600">
                                {{ number_format($totalOrders) }}
                            </h2>
                            <span class="text-white">Total Pesanan</span>
                        </div>
                        <div class="d-inline-block position-relative donut-chart-sale">
                            <span class="donut1"
                                data-peity='{ "fill": ["rgb(255,255,255)", "rgba(255,255,255,0)"], "innerRadius": 41, "radius": 10}'>4/8</span>
                            <span class="circle bg-white"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TOTAL PELANGGAN --}}
        <div class="col-xl-3 col-xxl-6 col-sm-6">
            <div class="card grd-card">
                <div class="card-body">
                    <div class="media align-items-center">
                        <div class="media-body me-2">
                            <h2 class="text-white font-w600">
                                {{ number_format($totalCustomers) }}
                            </h2>
                            <span class="text-white">Total Pelanggan</span>
                        </div>
                        <div class="d-inline-block position-relative donut-chart-sale">
                            <span class="donut1"
                                data-peity='{ "fill": ["rgb(255,255,255)", "rgba(255,255,255,0)"], "innerRadius": 41, "radius": 10}'>7/8</span>
                            <span class="circle bg-white"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RINGKASAN PESANAN --}}
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header d-sm-flex flex-wrap d-block pb-0 border-0">
                    <div class="me-auto pe-3">
                        <h4 class="text-black fs-20">Ringkasan Pesanan</h4>
                        <p class="fs-13 mb-0 text-black">
                            Ringkasan pesanan berdasarkan periode waktu
                        </p>
                    </div>

                    <div class="card-action card-tabs mt-3 mt-sm-0 mb-sm-0 mb-3">
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="tab"
                                    href="#Monthly" role="tab">Bulanan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab"
                                    href="#Weekly" role="tab">Mingguan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab"
                                    href="#Today" role="tab">Hari Ini</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="card-body">
                    <div class="tab-content">
                        @foreach ([
                            'Monthly' => 'monthly',
                            'Weekly' => 'weekly',
                            'Today' => 'today'
                        ] as $tab => $periode)

                            @php
                                $data = $periodStats[$periode];
                                $jumlahPesanan = $data['total'];
                            @endphp

                            <div class="tab-pane fade {{ $periode === 'monthly' ? 'show active' : '' }}"
                                id="{{ $tab }}">

                                <div class="row align-items-center">
                                    <div class="col-sm-6">
                                        <div id="{{ $periode === 'monthly' ? 'radialBar' : ($periode === 'weekly' ? 'radialBar2' : 'radialBar3') }}"
                                            class="orderChart"></div>
                                    </div>

                                    <div class="col-sm-6 mb-sm-0 mb-3 text-center">
                                        <h3 class="fs-28 text-black font-w600">
                                            Rp {{ number_format($data['revenue'], 0, ',', '.') }}
                                        </h3>
                                        <span class="mb-3 d-block">
                                            Pendapatan periode ini
                                        </span>
                                        <p class="fs-14">
                                            Terdapat {{ number_format($jumlahPesanan) }}
                                            pesanan pada periode ini.
                                        </p>
                                        <a href="{{ url('/admin/pesanan') }}"
                                            class="btn btn-primary light btn-rounded">
                                            Lihat Pesanan
                                        </a>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-4 mb-md-0 mb-3">
                                        <div class="p-3 border rounded">
                                            <h3 class="fs-32 text-black font-w600 mb-1">
                                                {{ number_format($data['processing']) }}
                                            </h3>
                                            <span class="fs-18 text-primary">Diproses</span>
                                        </div>
                                    </div>

                                    <div class="col-sm-4 mb-md-0 mb-3">
                                        <div class="p-3 border rounded">
                                            <h3 class="fs-32 text-black font-w600 mb-1">
                                                {{ number_format($data['completed']) }}
                                            </h3>
                                            <span class="fs-18 text-primary">Selesai</span>
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div class="p-3 border rounded">
                                            <h3 class="fs-32 text-black font-w600 mb-1">
                                                {{ number_format($data['cancelled']) }}
                                            </h3>
                                            <span class="fs-18 text-primary">Dibatalkan</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- GRAFIK PENDAPATAN --}}
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header d-sm-flex d-block pb-0 border-0">
                    <div class="me-auto pe-3">
                        <h4 class="text-black fs-20">Pendapatan</h4>
                        <p class="fs-13 mb-0 text-black">
                            Grafik pendapatan dari pesanan Foodzy
                        </p>
                    </div>

                    <select class="form-control style-2 default-select mb-3">
                        <option>Bulanan</option>
                        <option>Mingguan</option>
                        <option>Harian</option>
                    </select>
                </div>

                <div class="card-body" id="user-activity">
                    <div class="d-flex flex-wrap mb-4">
                        <div class="me-auto mb-2 pe-3 d-flex align-items-center">
                            <svg width="25" height="26" viewBox="0 0 25 26"
                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect width="3.54545" height="26" rx="1.77273" fill="#EA7A9A"/>
                                <rect x="7.09088" y="7.09082" width="3.54545" height="18.9091" rx="1.77273" fill="#EA7A9A"/>
                                <rect x="14.1819" y="17.7271" width="3.54545" height="8.27273" rx="1.77273" fill="#EA7A9A"/>
                                <rect x="21.2727" y="3.54541" width="3.54545" height="22.4545" rx="1.77273" fill="#EA7A9A"/>
                            </svg>

                            <div class="ms-3">
                                <p class="fs-12 mb-1">Total Pendapatan</p>
                                <span class="fs-22 text-black font-w600">
                                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <div class="card-action revenue-tabs">
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab"
                                        href="#user" role="tab">Semua Menu</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab"
                                        href="#bounce" role="tab">Makanan</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab"
                                        href="#session-duration" role="tab">Minuman</a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" role="tabpanel">
                            <canvas id="activityLine" height="300"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- AKTIVITAS PESANAN --}}
        <div class="col-xl-9 col-xxl-8">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header d-sm-flex d-block pb-0 border-0">
                            <div class="me-auto pe-3">
                                <h4 class="text-black fs-20">Aktivitas Pesanan</h4>
                                <p class="fs-13 mb-0 text-black">
                                    Ringkasan aktivitas pesanan pelanggan
                                </p>
                            </div>

                            <div class="card-action card-tabs mt-3 mt-sm-0 mb-sm-0 mb-3">
                                <ul class="nav nav-tabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-bs-toggle="tab"
                                            href="#tab1" role="tab">Bulanan</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab"
                                            href="#tab2" role="tab">Mingguan</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab"
                                            href="#tab3" role="tab">Hari Ini</a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="card-body pb-0">
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="tab1">
                                    <div id="chartTimeline"></div>
                                </div>
                                <div class="tab-pane fade" id="tab2">
                                    <div id="chartTimeline2"></div>
                                </div>
                                <div class="tab-pane fade" id="tab3">
                                    <div id="chartTimeline3"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- RINGKASAN TRANSAKSI --}}
                <div class="col-xl-8 col-xxl-12 col-lg-8">
                    <div class="card">
                        <div class="card-header border-0 pb-0">
                            <h4 class="text-black fs-20 mb-0">
                                Ringkasan Transaksi
                            </h4>
                        </div>

                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-6 mb-sm-0 mb-3">
                                    <div class="media align-items-center">
                                        <div class="d-inline-block me-3 position-relative donut-chart-sale2">
                                            <span class="donut2"
                                                data-peity='{ "fill": ["rgb(84,205,81)", "rgba(255,255,255,1)"], "innerRadius": 27, "radius": 10}'>6/8</span>
                                            <small class="text-black">Selesai</small>
                                        </div>
                                        <div>
                                            <h4 class="fs-28 font-w600 text-black mb-0">
                                                {{ number_format($successfulOrders) }}
                                            </h4>
                                            <span>Pesanan Selesai</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="media align-items-center">
                                        <div class="d-inline-block me-3 position-relative donut-chart-sale2">
                                            <span class="donut2"
                                                data-peity='{ "fill": ["rgb(255,55,112)", "rgba(255,255,255,1)"], "innerRadius": 27, "radius": 10}'>3/8</span>
                                            <small class="text-black">Batal</small>
                                        </div>
                                        <div>
                                            <h4 class="fs-28 font-w600 text-black mb-0">
                                                {{ number_format($unsuccessfulOrders) }}
                                            </h4>
                                            <span>Pesanan Dibatalkan</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- RATA-RATA PESANAN --}}
                <div class="col-xl-4 col-xxl-12 col-lg-4">
                    <div class="card">
                        <div class="card-header border-0 pb-0">
                            <h4 class="text-black fs-20 mb-0">
                                Rata-Rata Pesanan
                            </h4>
                        </div>

                        <div class="card-body">
                            <div class="d-flex align-items-end">
                                <div>
                                    <h4 class="fs-28 font-w600 text-black mb-0">
                                        Rp {{ number_format(
                                            $totalOrders > 0 ? $totalRevenue / $totalOrders : 0,
                                            0,
                                            ',',
                                            '.'
                                        ) }}
                                    </h4>
                                    <span>Rata-rata nilai pesanan</span>
                                </div>
                                <canvas class="lineChart" id="chart_widget_2" height="85"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- MENU TERLARIS --}}
        <div class="col-xl-3 col-xxl-4">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card trending-menus">
                        <div class="card-header d-sm-flex d-block pb-0 border-0">
                            <div>
                                <h4 class="text-black fs-20">Menu Terlaris</h4>
                                <p class="fs-13 mb-0 text-black">
                                    Lima menu dengan penjualan terbanyak
                                </p>
                            </div>
                        </div>

                        <div class="card-body">
                            @forelse ($trendingMenus as $index => $menu)
                                <div class="d-flex pb-3 mb-3 border-bottom tr-row align-items-center">
                                    <span class="num">#{{ $index + 1 }}</span>

                                    <div class="me-auto pe-3">
                                        <h2 class="text-black fs-14">
                                            {{ $menu->name }}
                                        </h2>

                                        <span class="text-black font-w600 d-inline-block me-3">
                                            Rp {{ number_format($menu->price, 0, ',', '.') }}
                                        </span>

                                        <span class="fs-14">
                                            Terjual {{ number_format($menu->total_terjual) }} kali
                                        </span>
                                    </div>

                                    @if ($menu->image)
                                        <img src="{{ asset('storage/' . $menu->image) }}"
                                            alt="{{ $menu->name }}"
                                            width="60" height="60"
                                            class="rounded"
                                            style="object-fit: cover;">
                                    @else
                                        <img src="{{ asset('assets/admin/images/menus/9.png') }}"
                                            alt="{{ $menu->name }}"
                                            width="60" height="60"
                                            class="rounded">
                                    @endif
                                </div>
                            @empty
                                <p class="text-center text-muted mb-0">
                                    Belum ada data penjualan menu.
                                </p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/admin/vendor/chart.js/Chart.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendor/peity/jquery.peity.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendor/apexchart/apexchart.js') }}"></script>
    <script src="{{ asset('assets/admin/js/dashboard/dashboard-1.js') }}"></script>
@endpush
```