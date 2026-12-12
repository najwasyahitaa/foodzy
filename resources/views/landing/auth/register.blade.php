@extends('landing.layouts.app')

@section('title', 'Registrasi | Foodzy')

@section('content')

<style>
    /* =====================================
       HEADER
    ===================================== */

    body #header-sticky {
        background: #ff5e00 !important;
        background-color: #ff5e00 !important;
        box-shadow: 0 2px 12px rgba(0,0,0,.08) !important;
    }

    body #header-sticky a,
    body #header-sticky i {
        color: #fff !important;
    }

    /* =====================================
       BREADCRUMB
    ===================================== */

    .breadcrumb-section {
        width: 100%;
        min-height: auto !important;
        padding: 45px 0 30px !important;
        background: #fff !important;
        background-image: none !important;
    }

    .breadcrumb-section .container {
        max-width: 1100px;
    }

    .breadcrumb-section .breadcrumb-wrapper,
    .breadcrumb-section .page-heading {
        padding: 0 !important;
        margin: 0 !important;
    }

    .breadcrumb-section .page-heading h1 {
        color: #080808 !important;
        font-size: 54px !important;
        font-weight: 800 !important;
        line-height: 1.15 !important;
        margin: 0 0 8px !important;
    }

    .breadcrumb-section .breadcrumb-list {
        display: flex !important;
        align-items: center;
        gap: 10px;
        list-style: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    .breadcrumb-section .breadcrumb-list li {
        color: #777 !important;
        font-size: 14px !important;
        margin: 0 !important;
    }

    .breadcrumb-section .breadcrumb-list li a {
        color: #222 !important;
        text-decoration: none;
    }

    .breadcrumb-section .breadcrumb-list li a:hover {
        color: #ff5e00 !important;
    }

    /* =====================================
       REGISTER PAGE
    ===================================== */

    .foodzy-register-page {
        width: 100%;
        min-height: 650px;
        padding: 65px 15px 90px;
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .foodzy-register-card {
        width: 100%;
        max-width: 650px;
        margin: 0 auto;
        padding: 42px 45px;
        background: #fff;
        border: 1px solid #eeeeee;
        border-radius: 14px;
        box-shadow: 0 8px 35px rgba(0,0,0,.07);
    }

    .foodzy-register-heading {
        text-align: center;
        margin-bottom: 32px;
    }

    .foodzy-register-heading span {
        display: block;
        color: #ff5e00;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 2px;
        margin-bottom: 10px;
    }

    .foodzy-register-heading h2 {
        color: #080808 !important;
        font-size: 32px !important;
        font-weight: 800 !important;
        margin: 0 0 10px !important;
    }

    .foodzy-register-heading p {
        color: #777 !important;
        font-size: 14px;
        margin: 0;
    }

    /* FORM */

    .foodzy-register-form .form-group {
        display: block;
        width: 100%;
        margin-bottom: 20px;
    }

    .foodzy-register-form label {
        display: block !important;
        width: 100%;
        color: #333 !important;
        font-size: 14px !important;
        font-weight: 600;
        margin-bottom: 9px !important;
    }

    .foodzy-register-form input {
        display: block !important;
        width: 100% !important;
        height: 48px !important;
        padding: 0 15px !important;
        border: 1px solid #dddddd !important;
        border-radius: 7px !important;
        background: #fff !important;
        color: #333 !important;
        font-size: 14px !important;
        outline: none !important;
        box-shadow: none !important;
    }

    .foodzy-register-form input:focus {
        border-color: #ff5e00 !important;
    }

    /* BUTTON */

    .foodzy-register-submit {
        display: block !important;
        width: 100% !important;
        height: 49px !important;
        margin-top: 8px !important;
        border: none !important;
        border-radius: 7px !important;
        background: #ff5e00 !important;
        color: #fff !important;
        font-size: 15px !important;
        font-weight: 700 !important;
        cursor: pointer;
        transition: .3s;
    }

    .foodzy-register-submit:hover {
        background: #e94f00 !important;
    }

    /* LOGIN LINK */

    .foodzy-register-login {
        margin-top: 24px !important;
        margin-bottom: 0 !important;
        text-align: center;
        color: #777 !important;
        font-size: 14px !important;
    }

    .foodzy-register-login a {
        color: #ff5e00 !important;
        font-weight: 700;
        text-decoration: none;
    }

    .foodzy-register-login a:hover {
        text-decoration: underline;
    }

    /* ERROR */

    .foodzy-register-error {
        color: #dc3545;
        font-size: 13px;
        margin-top: 6px;
    }

    /* =====================================
       RESPONSIVE
    ===================================== */

    @media (max-width: 768px) {
        .breadcrumb-section {
            padding: 35px 0 25px !important;
        }

        .breadcrumb-section .page-heading h1 {
            font-size: 40px !important;
        }

        .foodzy-register-card {
            padding: 35px 25px;
        }
    }

    @media (max-width: 576px) {
        .foodzy-register-page {
            min-height: auto;
            padding: 45px 15px 60px;
        }

        .foodzy-register-card {
            padding: 30px 22px;
        }

        .foodzy-register-heading h2 {
            font-size: 27px !important;
        }
    }
</style>

{{-- BREADCRUMB --}}
<section class="breadcrumb-section position-relative fix bg-cover">
    <div class="container">
        <div class="breadcrumb-wrapper">
            <div class="page-heading">
                <h1>Registrasi</h1>

                <ul class="breadcrumb-list">
                    <li>
                        <a href="{{ url('/') }}">Beranda</a>
                    </li>
                    <li>Registrasi</li>
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- REGISTER FORM --}}
<section class="foodzy-register-page">
    <div class="foodzy-register-card">

        <div class="foodzy-register-heading">
            <span>SELAMAT DATANG DI FOODZY</span>
            <h2>Buat Akun Customer</h2>
            <p>Daftar untuk mulai memesan makanan favoritmu.</p>
        </div>

        <form class="foodzy-register-form"
              method="POST"
              action="{{ route('register') }}">

            @csrf

            <div class="row">

                {{-- NAMA LENGKAP --}}
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap"
                            autocomplete="name"
                            required>

                        @error('name')
                            <div class="foodzy-register-error">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                {{-- NOMOR TELEPON --}}
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="phone">Nomor Telepon</label>
                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="Masukkan nomor telepon"
                            autocomplete="tel">

                        @error('phone')
                            <div class="foodzy-register-error">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                {{-- EMAIL --}}
                <div class="col-12">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan alamat email"
                            autocomplete="email"
                            required>

                        @error('email')
                            <div class="foodzy-register-error">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                {{-- PASSWORD --}}
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="new-password"
                            required>

                        @error('password')
                            <div class="foodzy-register-error">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                {{-- KONFIRMASI PASSWORD --}}
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="password_confirmation">
                            Konfirmasi Password
                        </label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Ulangi password"
                            autocomplete="new-password"
                            required>
                    </div>
                </div>

                {{-- BUTTON --}}
                <div class="col-12">
                    <button type="submit" class="foodzy-register-submit">
                        Daftar Sekarang
                    </button>
                </div>

                {{-- LOGIN LINK --}}
                <div class="col-12">
                    <p class="foodzy-register-login">
                        Sudah punya akun?
                        <a href="{{ route('login') }}">Login sekarang</a>
                    </p>
                </div>

            </div>
        </form>

    </div>
</section>
@endsection
