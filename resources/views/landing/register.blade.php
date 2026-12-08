@extends('landing.layouts.app')
@section('content')
<main><div class="breacrumb-section"><div class="container"><div class="breadcrumb-text"><a href="{{ route('foodzy.index') }}">Beranda</a><span>Daftar</span></div></div></div><div class="register-login-section spad"><div class="container"><div class="row"><div class="col-lg-6 offset-lg-3"><div class="register-form"><h2>Registrasi Pelanggan</h2><form id="register-form"><div class="group-input"><label>Nama Lengkap *</label><input name="name" required></div><div class="group-input"><label>Email *</label><input name="email" type="email" required></div><div class="group-input"><label>Kata Sandi *</label><input name="password" type="password" minlength="6" required></div><div class="group-input"><label>Konfirmasi Kata Sandi *</label><input name="confirm" type="password" required></div><button class="site-btn register-btn" type="submit">DAFTAR</button></form><p id="auth-message"></p><div class="switch-login"><a href="{{ route('login.index') }}" class="or-login">Sudah punya akun? Masuk</a></div></div></div></div></div></div></main>
@endsection



