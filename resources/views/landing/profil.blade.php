
@extends('landing.layouts.app')

@section('title', 'Profil Saya | Foodzy')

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
       PROFILE PAGE
    ===================================== */

    .foodzy-profile-page {
        width: 100%;
        min-height: 580px;
        padding: 65px 15px 90px;
        background: #fff;
    }

    .foodzy-profile-card {
        width: 100%;
        max-width: 720px;
        margin: 0 auto;
        padding: 42px 45px;
        background: #fff;
        border: 1px solid #eeeeee;
        border-radius: 14px;
        box-shadow: 0 8px 35px rgba(0,0,0,.07);
    }

    /* PROFILE HEADING */

    .foodzy-profile-heading {
        text-align: center;
        margin-bottom: 35px;
    }

    .foodzy-profile-icon {
        width: 75px;
        height: 75px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 18px;
        border-radius: 50%;
        background: #fff0e8;
        color: #ff5e00;
        font-size: 30px;
    }

    .foodzy-profile-heading span {
        display: block;
        color: #ff5e00;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 2px;
        margin-bottom: 8px;
    }

    .foodzy-profile-heading h2 {
        color: #080808 !important;
        font-size: 30px !important;
        font-weight: 800 !important;
        margin: 0 0 9px !important;
    }

    .foodzy-profile-heading p {
        color: #777 !important;
        font-size: 14px;
        margin: 0;
    }

    /* PROFILE INFORMATION */

    .foodzy-profile-info {
        border: 1px solid #eeeeee;
        border-radius: 10px;
        overflow: hidden;
    }

    .foodzy-profile-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 19px 22px;
        border-bottom: 1px solid #eeeeee;
    }

    .foodzy-profile-item:last-child {
        border-bottom: none;
    }

    .foodzy-profile-label {
        color: #777;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .foodzy-profile-value {
        color: #222;
        font-size: 15px;
        font-weight: 700;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .foodzy-profile-item i {
        color: #ff5e00;
        font-size: 19px;
        min-width: 25px;
        text-align: center;
    }

    .foodzy-profile-item-content {
        flex: 1;
    }

    /* ROLE BADGE */

    .foodzy-profile-role {
        display: inline-block;
        padding: 5px 13px;
        background: #fff0e8;
        color: #ff5e00;
        font-size: 12px;
        font-weight: 700;
        border-radius: 20px;
    }

    /* BUTTONS */

    .foodzy-profile-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 30px;
    }

    .foodzy-profile-btn {
        flex: 1;
        min-width: 180px;
        height: 49px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        border: none;
        border-radius: 7px;
        background: #ff5e00;
        color: #fff !important;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none !important;
        cursor: pointer;
        transition: .3s;
    }

    .foodzy-profile-btn:hover {
        background: #e94f00;
        color: #fff !important;
    }

    .foodzy-profile-btn.logout {
        background: #fff;
        color: #dc3545 !important;
        border: 1px solid #dc3545;
    }

    .foodzy-profile-btn.logout:hover {
        background: #dc3545;
        color: #fff !important;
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

        .foodzy-profile-card {
            padding: 35px 25px;
        }
    }

    @media (max-width: 576px) {
        .foodzy-profile-page {
            min-height: auto;
            padding: 45px 15px 60px;
        }

        .foodzy-profile-card {
            padding: 28px 20px;
        }

        .foodzy-profile-heading h2 {
            font-size: 25px !important;
        }

        .foodzy-profile-item {
            padding: 16px 14px;
            gap: 12px;
        }

        .foodzy-profile-actions {
            flex-direction: column;
        }

        .foodzy-profile-btn {
            width: 100%;
            flex: auto;
        }
    }
</style>

{{-- BREADCRUMB --}}
<section class="breadcrumb-section position-relative fix bg-cover">
    <div class="container">
        <div class="breadcrumb-wrapper">
            <div class="page-heading">
            </div>
        </div>
    </div>
</section>

{{-- PROFILE PAGE --}}
<section class="foodzy-profile-page">
    <div class="container">

        <div class="foodzy-profile-card">

            {{-- HEADING --}}
            <div class="foodzy-profile-heading">

                <div class="foodzy-profile-icon">
                    <i class="fa-regular fa-user"></i>
                </div>

                <span>AKUN FOODZY</span>

                <h2>Informasi Pelanggan</h2>

                <p>Berikut informasi akun Foodzy kamu.</p>

            </div>

            {{-- PROFILE INFORMATION --}}
            <div class="foodzy-profile-info">

                <div class="foodzy-profile-item">
                    <i class="fa-regular fa-user"></i>

                    <div class="foodzy-profile-item-content">
                        <div class="foodzy-profile-label">
                            Nama Lengkap
                        </div>
                        <p class="foodzy-profile-value">
                            {{ $user->name }}
                        </p>
                    </div>
                </div>

                <div class="foodzy-profile-item">
                    <i class="fa-regular fa-envelope"></i>

                    <div class="foodzy-profile-item-content">
                        <div class="foodzy-profile-label">
                            Email
                        </div>
                        <p class="foodzy-profile-value">
                            {{ $user->email }}
                        </p>
                    </div>
                </div>

                <div class="foodzy-profile-item">
                    <i class="fa-solid fa-shield-halved"></i>

                    <div class="foodzy-profile-item-content">
                        <div class="foodzy-profile-label">
                            Role Akun
                        </div>
                        <p class="foodzy-profile-value">
                            <span class="foodzy-profile-role">
                                {{ ucfirst($user->role) }}
                            </span>
                        </p>
                    </div>
                </div>

                <div class="foodzy-profile-item">
                    <i class="fa-regular fa-calendar"></i>

                    <div class="foodzy-profile-item-content">
                        <div class="foodzy-profile-label">
                            Bergabung Sejak
                        </div>
                        <p class="foodzy-profile-value">
                            {{ $user->created_at->format('d F Y') }}
                        </p>
                    </div>
                </div>

            </div>

            {{-- ACTION BUTTONS --}}
            <div class="foodzy-profile-actions">

                <a href="{{ url('/') }}" class="foodzy-profile-btn">
                    <i class="fa-solid fa-house"></i>
                    Kembali ke Beranda
                </a>

                <form action="{{ route('logout') }}"
                      method="POST"
                      style="flex: 1; min-width: 180px;">
                    @csrf

                    <button type="submit"
                            class="foodzy-profile-btn logout">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        Logout
                    </button>
                </form>

            </div>

        </div>

    </div>
</section>

@endsection
