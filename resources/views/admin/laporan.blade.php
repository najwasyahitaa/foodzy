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
                    <small class="d-block fs-13">4 Juni 2020 - 4 Juli 2020</small>
                </div>
                <i class="fa fa-angle-down scale5 ms-3"></i>
            </div>
            <div class="dropdown-menu dropdown-menu-end">
                <a class="dropdown-item" href="javascript:void(0);">4 Juni 2020 - 4 Juli 2020</a>
                <a class="dropdown-item" href="javascript:void(0);">5 Juli 2020 - 4 Agustus 2020</a>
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
                                        <div class="d-inline-block relative donut-chart-sale">
                                            <span class="donut" data-peity='{ "fill": ["rgb(234, 122, 154)", "rgba(236, 236, 236, 1)"],   "innerRadius": 24, "radius": 30}'>{{ $item['percent'] }}/100</span>
                                            <small>{{ number_format($item['percent'], 1, ',', '.') }}%</small>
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
                                        <div class="d-inline-block relative donut-chart-sale">
                                            <span class="donut" data-peity='{ "fill": ["rgb(234, 122, 154)", "rgba(236, 236, 236, 1)"],   "innerRadius": 24, "radius": 30}'>{{ $item['percent'] }}/100</span>
                                            <small>{{ number_format($item['percent'], 1, ',', '.') }}%</small>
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
                                        <div class="d-inline-block relative donut-chart-sale">
                                            <span class="donut" data-peity='{ "fill": ["rgb(234, 122, 154)", "rgba(236, 236, 236, 1)"],   "innerRadius": 24, "radius": 30}'>{{ $item['percent'] }}/100</span>
                                            <small>{{ number_format($item['percent'], 1, ',', '.') }}%</small>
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
                                        <div class="d-inline-block relative donut-chart-sale">
                                            <span class="donut" data-peity='{ "fill": ["rgb(234, 122, 154)", "rgba(236, 236, 236, 1)"],   "innerRadius": 24, "radius": 30}'>{{ $item['percent'] }}/100</span>
                                            <small>{{ number_format($item['percent'], 1, ',', '.') }}%</small>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer border-0">
                    <nav>
                        <ul class="pagination style-1 mb-0">
                            <li class="page-item page-indicator">
                                <a class="page-link" href="javascript:void(0)">
                                    <i class="la la-angle-left"></i>
                                </a>
                            </li>
                            <li>
                                <ul>
                                    <li class="page-item active"><a class="page-link" href="javascript:void(0)">1</a></li>
                                    <li class="page-item"><a class="page-link" href="javascript:void(0)">2</a></li>
                                    <li class="page-item"><a class="page-link" href="javascript:void(0)">3</a></li>
                                    <li class="page-item"><a class="page-link" href="javascript:void(0)">4</a></li>
                                </ul>
                            </li>
                            <li class="page-item page-indicator">
                                <a class="page-link" href="javascript:void(0)">
                                    <i class="la la-angle-right"></i>
                                </a>
                            </li>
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
                                    <div class="media p-0 mb-4 alert alert-dismissible items-list-2 border-0">
                                        <a href="ecom-product-detail.html"><img alt="DexignZone" class="img-fluid rounded me-3" src="{{ $t['img'] }}" width="85" style="height:85px!important;object-fit:cover;" /></a>
                                        <div class="media-body col-6 px-0">
                                            <h5 class="mt-0 mb-1"><a class="text-black" href="ecom-product-detail.html">{{ $t['name'] }}</a></h5>
                                            <small class="font-w500 mb-3"><a class="text-primary" href="javascript:void(0);">{{ $t['category'] }}</a></small>
                                            <span class="text-secondary me-2 fo"></span>
                                            <ul class="fs-14 list-inline">
                                                <li class="me-3">Terjual {{ number_format($t['total'], 0, ',', '.') }}x</li>
                                            </ul>
                                        </div>
                                        <div class="media-footer align-self-center ms-auto d-block align-items-center d-sm-flex">
                                            <h3 class="mb-0 font-w600 text-secondary" style="font-size:22px!important;">Rp{{ number_format($t['price'], 0, ',', '.') }}</h3>
                                            <div class="dropdown ms-3">
                                                <button class="btn btn-secondary sharp tp-btn-light" data-bs-toggle="dropdown" type="button">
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
                                <div class="text-center bg-white pt-3 pb-3">
                                    <a class="btn-link dz-load-more text-primary" href="javascript:void(0);" id="sellingItems" rel="ajax/selling-items.html">Lihat selengkapnya <i class="fa-solid fa-angle-down ms-2 scale-1 align-middle"></i></a>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="weekly">
                                <div class="height500 dz-scroll my-4 px-4 loadmore-content" id="sellingItems2Content" style="height:auto!important;max-height:500px;">
                                    @foreach ($terlaris['mingguan'] as $t)
                                    <div class="media p-0 mb-4 alert alert-dismissible items-list-2 border-0">
                                        <a href="ecom-product-detail.html"><img alt="DexignZone" class="img-fluid rounded me-3" src="{{ $t['img'] }}" width="85" style="height:85px!important;object-fit:cover;" /></a>
                                        <div class="media-body col-6 px-0">
                                            <h5 class="mt-0 mb-1"><a class="text-black" href="ecom-product-detail.html">{{ $t['name'] }}</a></h5>
                                            <small class="font-w500 mb-3"><a class="text-primary" href="javascript:void(0);">{{ $t['category'] }}</a></small>
                                            <span class="text-secondary me-2 fo"></span>
                                            <ul class="fs-14 list-inline">
                                                <li class="me-3">Terjual {{ number_format($t['total'], 0, ',', '.') }}x</li>
                                            </ul>
                                        </div>
                                        <div class="media-footer align-self-center ms-auto d-block align-items-center d-sm-flex">
                                            <h3 class="mb-0 font-w600 text-secondary" style="font-size:22px!important;">Rp{{ number_format($t['price'], 0, ',', '.') }}</h3>
                                            <div class="dropdown ms-3">
                                                <button class="btn btn-secondary sharp tp-btn-light" data-bs-toggle="dropdown" type="button">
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
                                <div class="text-center bg-white pt-3 pb-3">
                                    <a class="btn-link dz-load-more text-primary" href="javascript:void(0);" id="sellingItems2" rel="ajax/selling-items.html">Lihat selengkapnya <i class="fa-solid fa-angle-down ms-2 scale-1 align-middle"></i></a>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="today">
                                <div class="height500 dz-scroll my-4 px-4 loadmore-content" id="sellingItems3Content" style="height:auto!important;max-height:500px;">
                                    @foreach ($terlaris['harian'] as $t)
                                    <div class="media p-0 mb-4 alert alert-dismissible items-list-2 border-0">
                                        <a href="ecom-product-detail.html"><img alt="DexignZone" class="img-fluid rounded me-3" src="{{ $t['img'] }}" width="85" style="height:85px!important;object-fit:cover;" /></a>
                                        <div class="media-body col-6 px-0">
                                            <h5 class="mt-0 mb-1"><a class="text-black" href="ecom-product-detail.html">{{ $t['name'] }}</a></h5>
                                            <small class="font-w500 mb-3"><a class="text-primary" href="javascript:void(0);">{{ $t['category'] }}</a></small>
                                            <span class="text-secondary me-2 fo"></span>
                                            <ul class="fs-14 list-inline">
                                                <li class="me-3">Terjual {{ number_format($t['total'], 0, ',', '.') }}x</li>
                                            </ul>
                                        </div>
                                        <div class="media-footer align-self-center ms-auto d-block align-items-center d-sm-flex">
                                            <h3 class="mb-0 font-w600 text-secondary" style="font-size:22px!important;">Rp{{ number_format($t['price'], 0, ',', '.') }}</h3>
                                            <div class="dropdown ms-3">
                                                <button class="btn btn-secondary sharp tp-btn-light" data-bs-toggle="dropdown" type="button">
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
                                <div class="text-center bg-white pt-3 pb-3">
                                    <a class="btn-link dz-load-more text-primary" href="javascript:void(0);" id="sellingItems3" rel="ajax/selling-items.html">Lihat selengkapnya <i class="fa-solid fa-angle-down ms-2 scale-1 align-middle"></i></a>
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
                            <select class="form-control style-2 default-select mb-3">
                                <option>Bulanan</option>
                                <option>Mingguan</option>
                                <option>Harian</option>
                            </select>
                        </div>
                        <div class="card-body revenue-chart px-3 pb-0">
                            <div class="d-flex align-items-end ps-3">
                                <div class="me-4">
                                    <h3 class="font-w600 mb-0"><img alt="/" class="me-2 mb-1" height="22" src="{{ asset('assets/admin/images/svg/ic_stat3.svg') }}" width="22" />
                                        <span class="counter">{{ number_format($chart['bulanan']['total']) }}</span>
                                    </h3>
                                    <small class="text-dark fs-14">Total Penjualan</small>
                                </div>
                                <div>
                                    <h3 class="font-w600 mb-0"><img alt="/" class="me-2 mb-1" height="22" src="{{ asset('assets/admin/images/svg/ic_stat3.svg') }}" width="22" /><span class="counter">{{ number_format($chart['bulanan']['avg'], 1) }}</span></h3>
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
                            <select class="form-control style-2 default-select mb-3">
                                <option>Bulanan</option>
                                <option>Mingguan</option>
                                <option>Harian</option>
                            </select>
                        </div>
                        <div class="card-body p-0 pt-3">
                            @foreach ($trending['bulanan'] as $t)
                            <div class="media items-list-1">
                                <span class="number col-1 px-0 align-self-center">#{{ $loop->iteration }}</span>
                                <a href="ecom-product-detail.html"><img alt="DexignZone" class="img-fluid rounded me-3" src="{{ $t['img'] }}" width="85" style="height:85px!important;object-fit:cover;" /></a>
                                <div class="media-body col-sm-4 col-xxl-5 px-0">
                                    <h5 class="mt-0 mb-3"><a class="text-black" href="ecom-product-detail.html">{{ $t['name'] }}</a></h5>
                                    <small class="font-w500"><strong class="text-secondary me-2">Rp{{ number_format($t['price'], 0, ',', '.') }}</strong> <a class="text-primary" href="javascript:void(0);">{{ $t['category'] }}</a></small>
                                </div>
                                <div class="media-footer ms-auto col-sm-3 mt-sm-0 mt-3 px-0 d-flex align-self-center align-items-center">
                                    <div class="me-3">
                                        <span class="{{ $t['up'] ? 'peity-success' : 'peity-danger' }}" data-style="width:100%;" style="display: none;">{{ $t['spark'] }}</span><svg class="peity" height="30" width="47">
                                            <polygon fill="{{ $t['up'] ? 'rgba(48, 194, 89, .2)' : 'rgba(248, 79, 78, .2)' }}" points="0 28.5 {{ $t['spark_line'] }} 47 28.5"></polygon>
                                            <polyline fill="none" points="{{ $t['spark_line'] }}" stroke="{{ $t['up'] ? '#30c259' : '#f84f4e' }}" stroke-linecap="square" stroke-width="3"></polyline>
                                        </svg>
                                    </div>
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


<script src="{{ asset('assets/admin/vendor/chart.js/Chart.bundle.min.js') }}"></script>
<script src="{{ asset('assets/admin/vendor/waypoints/jquery.waypoints.min.js') }}"></script>
<script src="{{ asset('assets/admin/vendor/jquery.counterup/jquery.counterup.min.js') }}"></script>
<script src="{{ asset('assets/admin/vendor/peity/jquery.peity.min.js') }}"></script>
<script src="{{ asset('assets/admin/vendor/apexchart/apexchart.js') }}"></script>
<script src="{{ asset('assets/admin/js/dashboard/analytics.js') }}"></script>
@endsection