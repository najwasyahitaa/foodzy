@extends('landing.layouts.app')

@section('title', 'Login | Foodzy')

@section('content')

<style>
    /* =====================================
       HEADER LOGIN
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
       BREADCRUMB LOGIN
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

    .breadcrumb-section .breadcrumb-wrapper {
        padding: 0 !important;
        margin: 0 !important;
    }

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
       LOGIN PAGE
    ===================================== */

    .foodzy-login-page {
        width: 100%;
        min-height: 580px;
        padding: 75px 15px 90px;
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .foodzy-login-card {
        width: 100%;
        max-width: 480px;
        margin: 0 auto;
        padding: 42px 40px;
        background: #fff;
        border: 1px solid #eeeeee;
        border-radius: 14px;
        box-shadow: 0 8px 35px rgba(0,0,0,.07);
    }

    .foodzy-login-heading {
        text-align: center;
        margin-bottom: 30px;
    }

    .foodzy-login-heading span {
        display: block;
        color: #ff5e00;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 2px;
        margin-bottom: 10px;
    }

    .foodzy-login-heading h2 {
        color: #080808 !important;
        font-size: 32px !important;
        font-weight: 800 !important;
        margin: 0 0 10px !important;
    }

    .foodzy-login-heading p {
        color: #777 !important;
        font-size: 14px;
        margin: 0;
    }

    .foodzy-login-form .form-group {
        display: block;
        width: 100%;
        margin-bottom: 20px;
    }

    .foodzy-login-form label {
        display: block !important;
        width: 100%;
        color: #333 !important;
        font-size: 14px !important;
        font-weight: 600;
        margin-bottom: 9px !important;
    }

    .foodzy-login-form input {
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

    .foodzy-login-form input:focus {
        border-color: #ff5e00 !important;
    }

    .foodzy-login-submit {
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

    .foodzy-login-submit:hover {
        background: #e94f00 !important;
    }

    .foodzy-login-register {
        margin-top: 24px !important;
        margin-bottom: 0 !important;
        text-align: center;
        color: #777 !important;
        font-size: 14px !important;
    }

    .foodzy-login-register a {
        color: #ff5e00 !important;
        font-weight: 700;
        text-decoration: none;
    }

    .foodzy-login-register a:hover {
        text-decoration: underline;
    }

    .foodzy-login-error {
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
    }

    @media (max-width: 576px) {
        .foodzy-login-page {
            min-height: auto;
            padding: 50px 15px 65px;
        }

        .foodzy-login-card {
            padding: 30px 22px;
        }

        .foodzy-login-heading h2 {
            font-size: 27px !important;
        }
    }
</style>

{{-- BREADCRUMB --}}
<section class="breadcrumb-section position-relative fix bg-cover">
    <div class="container">
        <div class="breadcrumb-wrapper">
            <div class="page-heading">
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- LOGIN FORM --}}
<section class="foodzy-login-page">
    <div class="foodzy-login-card">

        <div class="foodzy-login-heading">
            <span>SELAMAT DATANG KEMBALI</span>
            <h2>Masuk ke Akun</h2>
            <p>Silakan masuk untuk melanjutkan pesanan.</p>
        </div>

        <form class="foodzy-login-form"
              method="POST"
              action="{{ route('login.store') }}">

            @csrf

            <input type="hidden" name="menu_id"
                value="{{ session('pending_cart.menu_id') }}">

            <input type="hidden" name="quantity"
                value="{{ session('pending_cart.quantity') }}">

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
                    <div class="foodzy-login-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required>
            </div>

            <button type="submit" class="foodzy-login-submit">
                Login
            </button>

            <p class="foodzy-login-register">
                Belum punya akun?
                <a href="{{ url('/register') }}">Daftar sekarang</a>
            </p>

        </form>

    </div>
</section>

@endsection
