
@extends('landing.layouts.app')

@section('title', 'Profil Saya | Foodzy')

@section('content')

<section class="breadcrumb-section position-relative fix bg-cover">
    <div class="container">
        <div class="breadcrumb-content">
            <h2 class="white-clr text-center">Profil Saya</h2>
            <ul class="breadcrumb justify-content-center">
                <li>
                    <a href="{{ route('home') }}">Beranda</a>
                </li>
                <li>Profil Saya</li>
            </ul>
        </div>
    </div>
</section>

<section class="shop-section section-padding">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="border rounded-3 p-4">

                    <div class="text-center mb-4">
                        <i class="fa-regular fa-user fs-1"></i>
                        <h3 class="mt-3">Informasi Pelanggan</h3>
                        <p>Berikut informasi akun Foodzy kamu.</p>
                    </div>

                    <div class="mb-3">
                        <h6>Nama Lengkap</h6>
                        <p>{{ $user->name }}</p>
                    </div>

                    <div class="mb-3">
                        <h6>Email</h6>
                        <p>{{ $user->email }}</p>
                    </div>

                    <div class="mb-3">
                        <h6>Role Akun</h6>
                        <p>{{ ucfirst($user->role) }}</p>
                    </div>

                    <div class="mb-3">
                        <h6>Bergabung Sejak</h6>
                        <p>{{ $user->created_at->format('d F Y') }}</p>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <a href="{{ route('home') }}" class="theme-btn">
                            Kembali ke Beranda
                        </a>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="theme-btn">
                                Logout
                            </button>
                        </form>
                    </div>

                </div>

            </div>
        </div>

    </div>
</section>

@endsection
