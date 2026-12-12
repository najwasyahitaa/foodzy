@extends('landing.layouts.app')
@section('title','Login | Foodzy')
@section('content')
<section class="breadcrumb-section position-relative fix bg-cover">
    <div class="container"><div class="breadcrumb-wrapper"><div class="page-heading"><h1>Login</h1><ul class="breadcrumb-list"><li><a href="{{ url('/') }}">Beranda</a></li><li>Login</li></ul></div></div></div>
</section>
<section class="contact-section section-padding"><div class="container"><div class="row justify-content-center"><div class="col-lg-6">
<div class="contact-box"><div class="section-title text-center"><h2>Masuk ke Akun</h2><p>Silakan masuk untuk melanjutkan pesanan.</p></div>
<form method="POST" action="{{ route('login.store') }}">
    @csrf

    <input type="hidden" name="menu_id" value="{{ session('pending_cart.menu_id') }}">
    <input type="hidden" name="quantity" value="{{ session('pending_cart.quantity') }}">
<div class="row g-3">
<div class="col-12"><label for="email">Email</label><input id="email" name="email" type="email" class="form-control" value="{{ old('email') }}" required autocomplete="email"></div>
<div class="col-12"><label for="password">Password</label><input id="password" name="password" type="password" class="form-control" required autocomplete="current-password"></div>
<div class="col-12"><button type="submit" class="theme-btn w-100">Login</button></div>
<div class="col-12 text-center"><p>Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p></div>
</div></form></div></div></div></div></section>
@endsection
