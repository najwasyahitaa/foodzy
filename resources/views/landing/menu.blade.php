@extends('landing.layouts.app')
@section('content')
<main>
<div class="breacrumb-section"><div class="container"><div class="row"><div class="col-lg-12"><div class="breadcrumb-text"><a href="{{ route('foodzy.index') }}">Beranda</a><span>Menu Makanan</span></div></div></div></div></div>
<section class="product-shop spad"><div class="container"><div class="row">
<div class="col-lg-3 col-md-6 col-sm-8 order-2 order-lg-1">
 <div class="filter-widget"><h4 class="fw-title">Pilihan Kategori</h4><ul class="filter-catagories" id="category-filters">
 <li><a href="#" data-category="Semua">Semua Menu</a></li><li><a href="#" data-category="Nasi">Nasi</a></li><li><a href="#" data-category="Minuman">Minuman</a></li><li><a href="#" data-category="Mie">Mie</a></li><li><a href="#" data-category="Dessert">Dessert</a></li><li><a href="#" data-category="Pastry">Pastry</a></li></ul></div>
 <div class="filter-widget"><h4 class="fw-title">Cari Menu</h4><input id="menu-search" type="search" placeholder="Nama makanan..."></div>
</div>
<div class="col-lg-9 order-1 order-lg-2"><div class="product-show-option"><div class="row"><div class="col-lg-7"><h4>Daftar Menu</h4></div><div class="col-lg-5 text-right"><p id="menu-count">Memuat menu...</p></div></div></div>
<div class="product-list"><div class="row" id="menu-list"></div></div></div>
</div></div></section></main>
@endsection



