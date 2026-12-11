@extends('landing.layouts.app')
@section('title','Registrasi | Foodzy')
@section('content')
<section class="breadcrumb-section position-relative fix bg-cover"><div class="container"><div class="breadcrumb-wrapper"><div class="page-heading"><h1>Registrasi</h1><ul class="breadcrumb-list"><li><a href="{{ url('/') }}">Beranda</a></li><li>Registrasi</li></ul></div></div></div></section>
<section class="contact-section section-padding"><div class="container"><div class="row justify-content-center"><div class="col-lg-7"><div class="contact-box">
<div class="section-title text-center"><h2>Buat Akun Customer</h2><p>Daftar untuk mulai memesan makanan favoritmu.</p></div>
<form method="POST" action="{{ route('register') }}">@csrf<div class="row g-3">
<div class="col-md-6"><label for="name">Nama Lengkap</label><input id="name" name="name" type="text" class="form-control" value="{{ old('name') }}" required autocomplete="name"></div>
<div class="col-md-6"><label for="phone">Nomor Telepon</label><input id="phone" name="phone" type="text" class="form-control" value="{{ old('phone') }}"></div>
<div class="col-12"><label for="email">Email</label><input id="email" name="email" type="email" class="form-control" value="{{ old('email') }}" required autocomplete="email"></div>
<div class="col-md-6"><label for="password">Password</label><input id="password" name="password" type="password" class="form-control" required autocomplete="new-password"></div>
<div class="col-md-6"><label for="password_confirmation">Konfirmasi Password</label><input id="password_confirmation" name="password_confirmation" type="password" class="form-control" required autocomplete="new-password"></div>
<div class="col-12"><button type="submit" class="theme-btn w-100">Daftar</button></div><div class="col-12 text-center"><p>Sudah punya akun? <a href="{{ route('login') }}">Login</a></p></div>
</div></form></div></div></div></div></section>
@endsection
