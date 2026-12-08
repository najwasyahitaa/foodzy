@extends('landing.layouts.app')
@section('content')
<main><div class="breacrumb-section"><div class="container"><div class="breadcrumb-text"><a href="{{ route('foodzy.index') }}">Beranda</a><span>Masuk</span></div></div></div><div class="register-login-section spad"><div class="container"><div class="row"><div class="col-lg-6 offset-lg-3"><div class="login-form"><h2>Masuk Pelanggan</h2><form id="login-form"><div class="group-input"><label>Username / Email *</label><input name="identity" required></div><div class="group-input"><label>Kata Sandi *</label><input name="password" type="password" required></div><button class="site-btn login-btn" type="submit">Masuk</button></form><p id="auth-message"></p><div class="switch-login"><a href="{{ route('register.index') }}" class="or-login">Belum punya akun? Daftar</a></div></div></div></div></div></div></main>
@endsection



