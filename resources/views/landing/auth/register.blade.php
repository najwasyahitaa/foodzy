@extends('landing.layouts.app')
@section('title', 'Registrasi | Foodzy')
@section('content')
<div class="authincation">
    <div class="container h-100">
        <div class="row justify-content-center h-100 align-items-center">
            <div class="col-md-6">
                <div class="authincation-content">
                    <div class="row no-gutters">
                        <div class="col-xl-12">
                            <div class="auth-form">
                                <div class="text-center mb-3">
                                    <a href="{{ url('/') }}">
                                        <img src="{{ asset('assets/landing/img/logo/logo.png') }}" alt="Foodzy" width="150"></a>
                                </div>
                                <h4 class="text-center mb-4">Buat Akun Foodzy</h4>
                                <form action="{{ route('register') }}" method="POST">
                                    @csrf

                                    @if ($errors->any())
                                        <div class="alert alert-danger">
                                            @foreach ($errors->all() as $error)
                                                <div>{{ $error }}</div>
                                            @endforeach
                                        </div>
                                    @endif
                                    <div class="form-group mb-3">
                                        <label class="form-label">Username</label>
                                        <input
                                            type="text"
                                            name="name"
                                            class="form-control"
                                            value="{{ old('name') }}"
                                            placeholder="Masukkan username"
                                            autocomplete="name"
                                            required
                                        >
                                    </div>
                                    <div class="form-group mb-3">
                                        <label class="form-label">Email</label>
                                        <input
                                            type="email"
                                            name="email"
                                            class="form-control"
                                            value="{{ old('email') }}"
                                            placeholder="Masukkan alamat email"
                                            autocomplete="email"
                                            required
                                        >
                                    </div>
                                    <div class="form-group mb-3">
                                        <label class="form-label">Password</label>
                                        <div class="position-relative">
                                            <input
                                                type="password"
                                                name="password"
                                                id="dz-password"
                                                class="form-control"
                                                placeholder="Masukkan password"
                                                autocomplete="new-password"
                                                required
                                            >
                                            <span class="show-pass eye">
                                                <i class="fa fa-eye-slash"></i>
                                                <i class="fa fa-eye"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="text-center mt-4">
                                        <button type="submit" class="btn btn-primary btn-block"> Daftar Sekarang </button>
                                    </div>
                                </form>
                                <div class="new-account mt-3">
                                    <p> Sudah punya akun? <a href="{{ route('login') }}">Login sekarang </a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection