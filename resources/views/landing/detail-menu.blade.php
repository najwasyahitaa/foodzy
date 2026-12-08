@extends('landing.layouts.app')
@section('content')
<main><div class="breacrumb-section"><div class="container"><div class="breadcrumb-text"><a href="{{ route('foodzy.index') }}">Beranda</a><a href="{{ route('menu.index') }}">Menu</a><span>Detail Menu</span></div></div></div>
<section class="product-shop spad page-details"><div class="container"><div id="product-detail"></div></div></section></main>
@endsection



