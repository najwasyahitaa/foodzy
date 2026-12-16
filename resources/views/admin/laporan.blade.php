@extends('admin.layouts.app')

@section('title', 'Laporan Penjualan')
@section('page_title', 'Laporan Penjualan')
@section('page_subtitle', 'Ringkasan penjualan Foodzy')

@section('content')

<!-- row -->
<div class="container-fluid">
    <!-- Add Order -->
    <div class="modal fade" id="addOrderModalside">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Menu</h5>
                    <button class="btn-close" data-bs-dismiss="modal" type="button">
                    </button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="form-group mb-3">
                            <label class="form-label">Nama Makanan</label>
                            <input class="form-control" type="text" />
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">Tanggal Pesanan</label>
                            <input class="form-control" id="datepicker" type="text" />
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">Harga Makanan</label>
                            <input class="form-control" type="text" />
                        </div>
                        <div class="form-group">
                            <button class="btn btn-primary" type="button">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="d-sm-flex d-block">
        <p class="fs-18 me-auto mb-sm-4 mb-3">Berikut ringkasan restoran<br />Anda dalam tampilan grafik</p>
        <div class="dropdown custom-dropdown mb-sm-4 mb-3">
            <div aria-expanded="false" class="btn btn-sm btn-primary light d-flex align-items-center svg-btn" data-bs-toggle="dropdown" role="button">
                <svg fill="none" height="28" viewbox="0 0 28 28" width="28" xmlns="http://www.w3.org/2000/svg">
                    <g>
                        <path d="M22.4281 2.856H21.8681V1.428C21.8681 0.56 21.2801 0 20.4401 0C19.6001 0 19.0121 0.56 19.0121 1.428V2.856H9.71606V1.428C9.71606 0.56 9.15606 0 8.28806 0C7.42006 0 6.86006 0.56 6.86006 1.428V2.856H5.57206C2.85606 2.856 0.560059 5.152 0.560059 7.868V23.016C0.560059 25.732 2.85606 28.028 5.57206 28.028H22.4281C25.1441 28.028 27.4401 25.732 27.4401 23.016V7.868C27.4401 5.152 25.1441 2.856 22.4281 2.856ZM5.57206 5.712H22.4281C23.5761 5.712 24.5841 6.72 24.5841 7.868V9.856H3.41606V7.868C3.41606 6.72 4.42406 5.712 5.57206 5.712ZM22.4281 25.144H5.57206C4.42406 25.144 3.41606 24.136 3.41606 22.988V12.712H24.5561V22.988C24.5841 24.136 23.5761 25.144 22.4281 25.144Z" fill="#2F4CDD"></path>
                    </g>
                </svg>
                <div class="text-start ms-3">
                    <span class="d-block fs-16">Filter Periode</span>
                    <small class="d-block fs-13">{{ $periodLabel ?? now()->subDays(29)->translatedFormat('d F Y') . ' - ' . now()->translatedFormat('d F Y') }}</small>
                </div>
                <i class="fa fa-angle-down scale5 ms-3"></i>
            </div>
            <div class="dropdown-menu dropdown-menu-end">
                <span class="dropdown-item-text text-muted">Periode laporan</span>
                <span class="dropdown-item">30 hari terakhir: {{ now()->subDays(29)->translatedFormat('d M Y') }} - {{ now()->translatedFormat('d M Y') }}</span>
                <span class="dropdown-item">7 hari terakhir: {{ now()->subDays(6)->translatedFormat('d M Y') }} - {{ now()->translatedFormat('d M Y') }}</span>
                <span class="dropdown-item">Hari ini: {{ now()->translatedFormat('d F Y') }}</span>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-9 col-xxl-12">
            <div class="card">
                <div class="card-header border-0 pb-2 d-lg-flex flex-wrap d-block">
                    <div>
                        <h4 class="card-title mb-2">Menu Paling Favorit</h4>
                        <p class="fs-14 mb-0 text-black">Menu dengan jumlah penjualan terbanyak</p>
                    </div>
                    <div class="card-action card-tabs mt-3 mt-3 mt-lg-0">
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item">
                                <a aria-selected="true" class="nav-link active" data-bs-toggle="tab" href="#all-categories" role="tab">
                                    Semua Kategori
                                </a>
                            </li>
                            <li class="nav-item">
                                <a aria-selected="false" class="nav-link" data-bs-toggle="tab" href="#main-course" role="tab">
                                    Makanan
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#drink" role="tab">
                                    Minuman
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#dessert" role="tab">
                                    Cemilan/Dessert
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="card-body most-favourite-items pb-0">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="all-categories">
                            <div class="row">
                                @foreach ($fav['all'] as $item)
                                <div class="col-lg-6">
                                    <div class="media mb-4 align-items-center">
                                        <img alt="/" class="rounded me-3 food-img" src="{{ $item['img'] }}" style="width:130px!important;height:130px!important;object-fit:cover;" />
                                        <div class="media-body">
                                            <h5 class="mb-sm-4 mb-3"><a class="text-black" href="ecom-product-detail.html">{{ $item['name'] }}</a></h5>
                                            <div class="d-flex mb-2">
                                                <svg class="me-2" fill="none" height="15" viewbox="0 0 15 15" width="15" xmlns="http://www.w3.org/2000/svg">
                                                    <rect fill="#EA7A9A" height="15" rx="1.02273" width="2.04545" x="0.500488"></rect>
                                                    <rect fill="#EA7A9A" height="10.9091" rx="1.02273" width="2.04545" x="4.59131" y="4.09082"></rect>
                                                    <rect fill="#EA7A9A" height="4.77273" rx="1.02273" width="2.04545" x="8.68213" y="10.2271"></rect>
                                                    <rect fill="#EA7A9A" height="12.9545" rx="1.02273" width="2.04545" x="12.7729" y="2.04541"></rect>
                                                </svg>
                                                <span class="fs-14 text-black"><strong class="me-1">{{ number_format($item['total'], 0, ',', '.') }}</strong> Total Penjualan</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="tab-pane fade" id="main-course">
                            <div class="row">
                                @foreach ($fav['makanan'] as $item)
                                <div class="col-lg-6">
                                    <div class="media mb-4 align-items-center">
                                        <img alt="/" class="rounded me-3 food-img" src="{{ $item['img'] }}" style="width:130px!important;height:130px!important;object-fit:cover;" />
                                        <div class="media-body">
                                            <h5 class="mb-sm-4 mb-3"><a class="text-black" href="ecom-product-detail.html">{{ $item['name'] }}</a></h5>
                                            <div class="d-flex mb-2">
                                                <svg class="me-2" fill="none" height="15" viewbox="0 0 15 15" width="15" xmlns="http://www.w3.org/2000/svg">
                                                    <rect fill="#EA7A9A" height="15" rx="1.02273" width="2.04545" x="0.500488"></rect>
                                                    <rect fill="#EA7A9A" height="10.9091" rx="1.02273" width="2.04545" x="4.59131" y="4.09082"></rect>
                                                    <rect fill="#EA7A9A" height="4.77273" rx="1.02273" width="2.04545" x="8.68213" y="10.2271"></rect>
                                                    <rect fill="#EA7A9A" height="12.9545" rx="1.02273" width="2.04545" x="12.7729" y="2.04541"></rect>
                                                </svg>
                                                <span class="fs-14 text-black"><strong class="me-1">{{ number_format($item['total'], 0, ',', '.') }}</strong> Total Penjualan</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="tab-pane fade" id="drink">
                            <div class="row">
                                @foreach ($fav['minuman'] as $item)
                                <div class="col-lg-6">
                                    <div class="media mb-4 align-items-center">
                                        <img alt="/" class="rounded me-3 food-img" src="{{ $item['img'] }}" style="width:130px!important;height:130px!important;object-fit:cover;" />
                                        <div class="media-body">
                                            <h5 class="mb-sm-4 mb-3"><a class="text-black" href="ecom-product-detail.html">{{ $item['name'] }}</a></h5>
                                            <div class="d-flex mb-2">
                                                <svg class="me-2" fill="none" height="15" viewbox="0 0 15 15" width="15" xmlns="http://www.w3.org/2000/svg">
                                                    <rect fill="#EA7A9A" height="15" rx="1.02273" width="2.04545" x="0.500488"></rect>
                                                    <rect fill="#EA7A9A" height="10.9091" rx="1.02273" width="2.04545" x="4.59131" y="4.09082"></rect>
                                                    <rect fill="#EA7A9A" height="4.77273" rx="1.02273" width="2.04545" x="8.68213" y="10.2271"></rect>
                                                    <rect fill="#EA7A9A" height="12.9545" rx="1.02273" width="2.04545" x="12.7729" y="2.04541"></rect>
                                                </svg>
                                                <span class="fs-14 text-black"><strong class="me-1">{{ number_format($item['total'], 0, ',', '.') }}</strong> Total Penjualan</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="tab-pane fade" id="dessert">
                            <div class="row">
                                @foreach ($fav['dessert'] as $item)
                                <div class="col-lg-6">
                                    <div class="media mb-4 align-items-center">
                                        <img alt="/" class="rounded me-3 food-img" src="{{ $item['img'] }}" style="width:130px!important;height:130px!important;object-fit:cover;" />
                                        <div class="media-body">
                                            <h5 class="mb-sm-4 mb-3"><a class="text-black" href="ecom-product-detail.html">{{ $item['name'] }}</a></h5>
                                            <div class="d-flex mb-2">
                                                <svg class="me-2" fill="none" height="15" viewbox="0 0 15 15" width="15" xmlns="http://www.w3.org/2000/svg">
                                                    <rect fill="#EA7A9A" height="15" rx="1.02273" width="2.04545" x="0.500488"></rect>
                                                    <rect fill="#EA7A9A" height="10.9091" rx="1.02273" width="2.04545" x="4.59131" y="4.09082"></rect>
                                                    <rect fill="#EA7A9A" height="4.77273" rx="1.02273" width="2.04545" x="8.68213" y="10.2271"></rect>
                                                    <rect fill="#EA7A9A" height="12.9545" rx="1.02273" width="2.04545" x="12.7729" y="2.04541"></rect>
                                                </svg>
                                                <span class="fs-14 text-black"><strong class="me-1">{{ number_format($item['total'], 0, ',', '.') }}</strong> Total Penjualan</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer border-0" id="favPaginationFooter">
                    <nav>
                        <ul class="pagination style-1 mb-0" id="favPagination">
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-xxl-12">
            <div class="card trending-menus">
                <div class="card-header d-sm-flex d-block pb-0 border-0">
                    <div>
                        <h4 class="text-black fs-20">Menu Trending Harian</h4>
                        <p class="fs-14 mb-0 text-black">Berdasarkan jumlah pesanan hari ini</p>
                    </div>
                </div>
                <div class="card-body dz-scroll height500" id="dailyMenus" style="height:auto!important;max-height:500px;">
                    @foreach ($harian as $t)
                    <div class="d-flex {{ $loop->last ? '' : 'pb-3 mb-3 border-bottom ' }}tr-row align-items-center">
                        <span class="num">#{{ $loop->iteration }}</span>
                        <div class="me-auto pe-3">
                            <a href="post-details.html">
                                <h2 class="text-black fs-14">{{ $t['name'] }}</h2>
                            </a>
                            <span class="text-black font-w600 d-inline-block me-3">Rp{{ number_format($t['price'], 0, ',', '.') }} </span> <span class="fs-14">Pesanan {{ number_format($t['total'], 0, ',', '.') }}x</span>
                        </div>
                        <img alt="/" class="rounded" src="{{ $t['img'] }}" width="60" style="height:60px;object-fit:cover;" />
                    </div>
                    @endforeach
                </div>
                <div class="card-footer border-0 pt-0">
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header border-0 pb-0 d-sm-flex flex-wrap d-block">
                            <div>
                                <h4 class="card-title mb-1">Menu Terlaris</h4>
                                <small class="mb-0 text-black">Diurutkan berdasarkan jumlah pembelian pelanggan</small>
                            </div>
                            <div class="card-action card-tabs mt-3 mt-sm-0">
                                <ul class="nav nav-tabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-bs-toggle="tab" href="#monthly" role="tab">
                                            Bulanan
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#weekly" role="tab">
                                            Mingguan
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#today" role="tab">
                                            Hari Ini
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="card-body p-0 tab-content">
                            <div class="tab-pane fade show active" id="monthly">
                                <div class="height500 dz-scroll my-4 px-4 loadmore-content" id="sellingItemsContent" style="height:auto!important;max-height:500px;">
                                    @foreach ($terlaris['bulanan'] as $t)
                                    <div class="media p-3 mb-4 alert alert-dismissible items-list-2 border-0" style="background:#FFF1F5; border-radius:12px;">
                                        <a href="ecom-product-detail.html"><img alt="DexignZone" class="img-fluid rounded me-3" src="{{ $t['img'] }}" width="85" style="height:85px!important;object-fit:cover;" /></a>
                                        <div class="media-body px-0" style="flex:1 1 auto; min-width:0;">
                                            <h5 class="mt-0 mb-1"><a class="text-black" href="ecom-product-detail.html">{{ $t['name'] }}</a></h5>
                                            <small class="font-w500 mb-3"><a href="javascript:void(0);" style="color:#EA7A9A;">{{ $t['category'] }}</a></small>
                                            <span class="text-secondary me-2 fo"></span>
                                            <ul class="fs-14 list-inline">
                                                <li class="me-3">Terjual {{ number_format($t['total'], 0, ',', '.') }}x</li>
                                            </ul>
                                        </div>
                                        <div class="media-footer align-self-center ms-auto d-block align-items-center d-sm-flex">
                                            <h3 class="mb-0 font-w600" style="font-size:22px!important; color:#EA7A9A;">Rp{{ number_format($t['price'], 0, ',', '.') }}</h3>
                                            <div class="dropdown ms-3">
                                                <button class="btn sharp tp-btn-light" style="background:#FCE1E9; color:#EA7A9A;" data-bs-toggle="dropdown" type="button">
                                                    <svg height="24px" version="1.1" viewbox="0 0 24 24" width="24px">
                                                        <g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1">
                                                            <rect height="24" width="24" x="0" y="0"></rect>
                                                            <circle cx="5" cy="12" fill="#000000" r="2"></circle>
                                                            <circle cx="12" cy="12" fill="#000000" r="2"></circle>
                                                            <circle cx="19" cy="12" fill="#000000" r="2"></circle>
                                                        </g>
                                                    </svg>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-end">
                                                    <a class="dropdown-item" href="javascript:void(0);">Ubah</a>
                                                    <a aria-label="Close" class="dropdown-item" data-bs-dismiss="alert" href="javascript:void(0);">Hapus</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="tab-pane fade" id="weekly">
                                <div class="height500 dz-scroll my-4 px-4 loadmore-content" id="sellingItems2Content" style="height:auto!important;max-height:500px;">
                                    @foreach ($terlaris['mingguan'] as $t)
                                    <div class="media p-3 mb-4 alert alert-dismissible items-list-2 border-0" style="background:#FFF1F5; border-radius:12px;">
                                        <a href="ecom-product-detail.html"><img alt="DexignZone" class="img-fluid rounded me-3" src="{{ $t['img'] }}" width="85" style="height:85px!important;object-fit:cover;" /></a>
                                        <div class="media-body px-0" style="flex:1 1 auto; min-width:0;">
                                            <h5 class="mt-0 mb-1"><a class="text-black" href="ecom-product-detail.html">{{ $t['name'] }}</a></h5>
                                            <small class="font-w500 mb-3"><a href="javascript:void(0);" style="color:#EA7A9A;">{{ $t['category'] }}</a></small>
                                            <span class="text-secondary me-2 fo"></span>
                                            <ul class="fs-14 list-inline">
                                                <li class="me-3">Terjual {{ number_format($t['total'], 0, ',', '.') }}x</li>
                                            </ul>
                                        </div>
                                        <div class="media-footer align-self-center ms-auto d-block align-items-center d-sm-flex">
                                            <h3 class="mb-0 font-w600" style="font-size:22px!important; color:#EA7A9A;">Rp{{ number_format($t['price'], 0, ',', '.') }}</h3>
                                            <div class="dropdown ms-3">
                                                <button class="btn sharp tp-btn-light" style="background:#FCE1E9; color:#EA7A9A;" data-bs-toggle="dropdown" type="button">
                                                    <svg height="24px" version="1.1" viewbox="0 0 24 24" width="24px">
                                                        <g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1">
                                                            <rect height="24" width="24" x="0" y="0"></rect>
                                                            <circle cx="5" cy="12" fill="#000000" r="2"></circle>
                                                            <circle cx="12" cy="12" fill="#000000" r="2"></circle>
                                                            <circle cx="19" cy="12" fill="#000000" r="2"></circle>
                                                        </g>
                                                    </svg>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-end">
                                                    <a class="dropdown-item" href="javascript:void(0);">Ubah</a>
                                                    <a aria-label="Close" class="dropdown-item" data-bs-dismiss="alert" href="javascript:void(0);">Hapus</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="tab-pane fade" id="today">
                                <div class="height500 dz-scroll my-4 px-4 loadmore-content" id="sellingItems3Content" style="height:auto!important;max-height:500px;">
                                    @foreach ($terlaris['harian'] as $t)
                                    <div class="media p-3 mb-4 alert alert-dismissible items-list-2 border-0" style="background:#FFF1F5; border-radius:12px;">
                                        <a href="ecom-product-detail.html"><img alt="DexignZone" class="img-fluid rounded me-3" src="{{ $t['img'] }}" width="85" style="height:85px!important;object-fit:cover;" /></a>
                                        <div class="media-body px-0" style="flex:1 1 auto; min-width:0;">
                                            <h5 class="mt-0 mb-1"><a class="text-black" href="ecom-product-detail.html">{{ $t['name'] }}</a></h5>
                                            <small class="font-w500 mb-3"><a href="javascript:void(0);" style="color:#EA7A9A;">{{ $t['category'] }}</a></small>
                                            <span class="text-secondary me-2 fo"></span>
                                            <ul class="fs-14 list-inline">
                                                <li class="me-3">Terjual {{ number_format($t['total'], 0, ',', '.') }}x</li>
                                            </ul>
                                        </div>
                                        <div class="media-footer align-self-center ms-auto d-block align-items-center d-sm-flex">
                                            <h3 class="mb-0 font-w600" style="font-size:22px!important; color:#EA7A9A;">Rp{{ number_format($t['price'], 0, ',', '.') }}</h3>
                                            <div class="dropdown ms-3">
                                                <button class="btn sharp tp-btn-light" style="background:#FCE1E9; color:#EA7A9A;" data-bs-toggle="dropdown" type="button">
                                                    <svg height="24px" version="1.1" viewbox="0 0 24 24" width="24px">
                                                        <g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1">
                                                            <rect height="24" width="24" x="0" y="0"></rect>
                                                            <circle cx="5" cy="12" fill="#000000" r="2"></circle>
                                                            <circle cx="12" cy="12" fill="#000000" r="2"></circle>
                                                            <circle cx="19" cy="12" fill="#000000" r="2"></circle>
                                                        </g>
                                                    </svg>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-end">
                                                    <a class="dropdown-item" href="javascript:void(0);">Ubah</a>
                                                    <a aria-label="Close" class="dropdown-item" data-bs-dismiss="alert" href="javascript:void(0);">Hapus</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header border-0 pb-0 d-sm-flex d-block">
                            <div>
                                <h4 class="card-title mb-1">Grafik Pesanan</h4>
                                <small class="mb-0 text-black">Diurutkan berdasarkan jumlah menu yang dibeli pelanggan</small>
                            </div>
                            <select class="form-control style-2 default-select mb-3" id="reportChartPeriod">
                                <option value="bulanan" selected>Bulanan</option>
                                <option value="mingguan">Mingguan</option>
                                <option value="harian">Harian</option>
                            </select>
                        </div>
                        <div class="card-body revenue-chart px-3 pb-0">
                            <div class="d-flex align-items-end ps-3 flex-wrap">
                                <div class="me-4 mb-3">
                                    <h3 class="font-w600 mb-0">
                                        <img alt="/" class="me-2 mb-1" height="22" src="{{ asset('assets/admin/images/svg/ic_stat3.svg') }}" width="22" />
                                        <span id="reportChartTotal">{{ number_format($chart['bulanan']['total'], 0, ',', '.') }}</span>
                                    </h3>
                                    <small class="text-dark fs-14">Total Penjualan</small>
                                </div>
                                <div class="mb-3">
                                    <h3 class="font-w600 mb-0">
                                        <img alt="/" class="me-2 mb-1" height="22" src="{{ asset('assets/admin/images/svg/ic_stat3.svg') }}" width="22" />
                                        <span id="reportChartAverage">{{ number_format($chart['bulanan']['avg'], 1, ',', '.') }}</span>
                                    </h3>
                                    <small class="text-dark fs-14">Rata-rata Penjualan per Hari</small>
                                </div>
                            </div>
                            <div id="chartBar"></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header border-0 pb-0 d-sm-flex d-block">
                            <div>
                                <h4 class="card-title mb-1">Menu Trending</h4>
                                <small class="mb-0 text-black">Perkembangan jumlah pesanan pelanggan</small>
                            </div>

                            <select class="form-control style-2 default-select mb-3" id="trendingPeriod">
                                <option value="bulanan" selected>Bulanan</option>
                                <option value="mingguan">Mingguan</option>
                                <option value="harian">Harian</option>
                            </select>
                        </div>
                        <div class="card-body p-0 pt-3" id="trendingList">
                            @foreach ($trending['bulanan'] as $t)
                            <div class="media items-list-1">
                                <span class="number col-1 px-0 align-self-center">#{{ $loop->iteration }}</span>
                                <a href="ecom-product-detail.html"><img alt="DexignZone" class="img-fluid rounded me-3" src="{{ $t['img'] }}" width="85" style="height:85px!important;object-fit:cover;" /></a>
                                <div class="media-body col-sm-4 col-xxl-5 px-0">
                                    <h5 class="mt-0 mb-3"><a class="text-black" href="ecom-product-detail.html">{{ $t['name'] }}</a></h5>
                                    <small class="font-w500"><strong class="text-secondary me-2">Rp{{ number_format($t['price'], 0, ',', '.') }}</strong></small>
                                </div>
                                <div class="media-footer ms-auto col-sm-3 mt-sm-0 mt-3 px-0 d-flex align-self-center align-items-center">
                                    <div>
                                        <h3 class="mb-0 font-w600 text-black">{{ number_format($t['total'], 0, ',', '.') }}</h3>
                                        <span class="fs-14">Penjualan ({{ number_format($t['percent'], 1, ',', '.') }}%)</span>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<script>
    window.reportChartData = @json($chart);

</script>
<script src="{{ asset('assets/admin/vendor/chart.js/Chart.bundle.min.js') }}"></script>
<script src="{{ asset('assets/admin/vendor/waypoints/jquery.waypoints.min.js') }}"></script>
<script src="{{ asset('assets/admin/vendor/jquery.counterup/jquery.counterup.min.js') }}"></script>
<script src="{{ asset('assets/admin/vendor/peity/jquery.peity.min.js') }}"></script>
<script src="{{ asset('assets/admin/vendor/apexchart/apexchart.js') }}"></script>
<script>
    (function() {
        "use strict";

        function initReportChart() {
            const chartElement = document.querySelector("#chartBar");
            const periodSelect = document.querySelector("#reportChartPeriod");

            if (!chartElement || typeof ApexCharts === "undefined") return;

            const reportData = window.reportChartData || {};
            const totalElement = document.getElementById("reportChartTotal");
            const averageElement = document.getElementById("reportChartAverage");

            function formatNumber(value) {
                return Number(value || 0).toLocaleString("id-ID", {
                    maximumFractionDigits: 1
                });
            }

            function getSelectedData() {
                const period = periodSelect ? periodSelect.value : "bulanan";
                return reportData[period] || reportData.bulanan || {
                    labels: []
                    , data: []
                    , total: 0
                    , avg: 0
                };
            }

            function updateSummary(data) {
                if (totalElement) totalElement.textContent = formatNumber(data.total);
                if (averageElement) averageElement.textContent = formatNumber(data.avg);
            }

            function chartOptions(data) {
                return {
                    series: [{
                        name: "Jumlah Menu Terjual"
                        , data: data.data || []
                    }]
                    , chart: {
                        type: "area"
                        , height: 350
                        , toolbar: {
                            show: false
                        }
                    }
                    , colors: ["#EA7A9A"]
                    , dataLabels: {
                        enabled: false
                    }
                    , markers: {
                        size: 4
                        , shape: "circle"
                        , colors: ["#EA7A9A"]
                        , strokeColors: "#fff"
                        , strokeWidth: 2
                    }
                    , legend: {
                        show: false
                    }
                    , stroke: {
                        show: true
                        , width: 3
                        , curve: "smooth"
                        , colors: ["#EA7A9A"]
                    }
                    , grid: {
                        borderColor: "#eee"
                    }
                    , xaxis: {
                        categories: data.labels || []
                        , labels: {
                            style: {
                                colors: "#3e4954"
                                , fontSize: "13px"
                                , fontFamily: "Poppins"
                            }
                        }
                        , crosshairs: {
                            show: false
                        }
                    }
                    , yaxis: {
                        min: 0
                        , labels: {
                            style: {
                                colors: "#3e4954"
                                , fontSize: "13px"
                                , fontFamily: "Poppins"
                            }
                            , formatter: function(value) {
                                return formatNumber(value);
                            }
                        }
                    }
                    , fill: {
                        type: "gradient"
                        , gradient: {
                            shadeIntensity: 1
                            , opacityFrom: 0.35
                            , opacityTo: 0.05
                            , stops: [0, 90, 100]
                        }
                    }
                    , tooltip: {
                        y: {
                            formatter: function(value) {
                                return formatNumber(value) + " menu terjual";
                            }
                        }
                    }
                    , noData: {
                        text: "Belum ada data penjualan"
                    }
                };
            }

            const initialData = getSelectedData();
            const reportChart = new ApexCharts(chartElement, chartOptions(initialData));
            reportChart.render();
            updateSummary(initialData);

            if (periodSelect) {
                periodSelect.addEventListener("change", function() {
                    const selectedData = getSelectedData();

                    reportChart.updateOptions({
                        xaxis: {
                            categories: selectedData.labels || []
                        }
                    });
                    reportChart.updateSeries([{
                        name: "Jumlah Menu Terjual"
                        , data: selectedData.data || []
                    }]);
                    updateSummary(selectedData);
                });
            }

            if (window.jQuery && jQuery.fn.peity) {
                jQuery("span.donut").peity("donut", {
                    width: "70"
                    , height: "70"
                });
            }

            if (window.jQuery && jQuery.fn.counterUp) {
                jQuery(".counter").not("#reportChartTotal, #reportChartAverage")
                    .counterUp({
                        delay: 30
                        , time: 3000
                    });
            }
        }

        if (document.readyState === "complete") {
            setTimeout(initReportChart, 300);
        } else {
            window.addEventListener("load", function() {
                setTimeout(initReportChart, 300);
            });
        }
    })();

</script>

<script>
    (function() {
        "use strict";

        const trendingData = @json($trending);
        const periodSelect = document.getElementById("trendingPeriod");
        const trendingList = document.getElementById("trendingList");

        if (!periodSelect || !trendingList) return;

        function escapeHtml(value) {
            return String(value ? ? "").replace(/[&<>"']/g, function(char) {
                return {
                    "&": "&amp;"
                    , "<": "&lt;"
                    , ">": "&gt;"
                    , '"': "&quot;"
                    , "'": "&#039;"
                } [char];
            });
        }

        function formatNumber(value) {
            return Number(value || 0).toLocaleString("id-ID", {
                maximumFractionDigits: 1
            });
        }

        function renderTrending(period) {
            const items = trendingData[period] || [];

            if (items.length === 0) {
                trendingList.innerHTML =
                    '<p class="text-center py-4">Belum ada data penjualan.</p>';
                return;
            }

            trendingList.innerHTML = items.map(function(item, index) {
                return `
                    <div class="media items-list-1">
                        <span class="number col-1 px-0 align-self-center">#${index + 1}</span>
                        <a href="ecom-product-detail.html">
                            <img alt="${escapeHtml(item.name)}"
                                class="img-fluid rounded me-3"
                                src="${escapeHtml(item.img)}"
                                width="85"
                                style="height:85px!important;object-fit:cover;" />
                        </a>
                        <div class="media-body col-sm-4 col-xxl-5 px-0">
                            <h5 class="mt-0 mb-3">
                                <a class="text-black" href="ecom-product-detail.html">
                                    ${escapeHtml(item.name)}
                                </a>
                            </h5>
                            <small class="font-w500">
                                <strong class="text-secondary me-2">
                                    Rp${formatNumber(item.price)}
                                </strong>
                            </small>
                        </div>
                        <div class="media-footer ms-auto col-sm-3 mt-sm-0 mt-3 px-0 d-flex align-self-center align-items-center">
                            <div>
                                <h3 class="mb-0 font-w600 text-black">
                                    ${formatNumber(item.total)}
                                </h3>
                                <span class="fs-14">
                                    Penjualan (${formatNumber(item.percent)}%)
                                </span>
                            </div>
                        </div>
                    </div>
                `;
            }).join("");
        }

        periodSelect.addEventListener("change", function() {
            renderTrending(this.value);
        });

        renderTrending(periodSelect.value);
    })();

</script>

@endsection
