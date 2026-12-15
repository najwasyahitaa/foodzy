@extends('landing.layouts.app')
@section('title', 'Profil Saya | Foodzy')
@section('content')
<section class="foodzy-profile-page">
    <div class="container">
        <div class="foodzy-profile-card">
            <div class="foodzy-profile-heading">
                <span>AKUN FOODZY</span>
                <h2>Profil Saya</h2>
                <p>Informasi akun pelanggan Foodzy.</p>
            </div>
            <div class="foodzy-profile-info">
                <div class="foodzy-profile-item">
                    <label>Nama Lengkap</label>
                    <p>{{ $user->name }}</p>
                </div>
                <div class="foodzy-profile-item">
                    <label>Email</label>
                    <p>{{ $user->email }}</p>
                </div>
                <div class="foodzy-profile-item">
                    <label>Role Akun</label>
                    <p>{{ ucfirst($user->role) }}</p>
                </div>
                <div class="foodzy-profile-item">
                    <label>Bergabung Sejak</label>
                    <p>{{ $user->created_at->format('d F Y') }}</p>
                </div>
            </div>
            <div class="foodzy-profile-actions">
                <a href="{{ route('home') }}" class="foodzy-profile-btn">
                    Kembali ke Beranda
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="foodzy-profile-btn logout">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
