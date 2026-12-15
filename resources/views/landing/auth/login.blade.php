@extends('landing.layouts.app')
@section('title', 'Login | Foodzy')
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
                                <h4 class="text-center mb-4"> Masuk ke Akun Foodz</h4>
                                <form action="{{ route('login.store') }}" method="POST">
                                    @csrf
                                    @if ($errors->any())
                                        <div class="alert alert-danger">
                                            @foreach ($errors->all() as $error)
                                                <div>{{ $error }}</div>
                                            @endforeach
                                        </div>
                                    @endif
                                    <div class="form-group mb-3">
                                        <label class="form-label">Email</label>
                                        <input
                                            type="email"
                                            name="email"
                                            class="form-control"
                                            value="{{ old('email') }}"
                                            placeholder="Masukkan email"
                                            required
                                            autofocus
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
                                                required
                                            >

                                            <span class="show-pass eye" role="button">
                                                <i class="fa fa-eye-slash"></i>
                                                <i class="fa fa-eye"></i>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-wrap justify-content-between mt-4 mb-3 align-items-center">
                                        <div class="form-group me-3 py-1">
                                            <div class="form-check custom-checkbox mb-0">
                                                <input
                                                    type="checkbox"
                                                    class="form-check-input"
                                                    id="customCheckBox1"
                                                    name="remember"
                                                    value="1"
                                                >
                                                <label
                                                    class="form-check-label"
                                                    for="customCheckBox1"
                                                >
                                                    Ingat saya
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary btn-block"> Masuk </button>
                                    </div>
                                </form>
                                <div class="new-account mt-3">
                                    <p> Belum punya akun? <a href="{{ route('register') }}"> Daftar sekarang </a> </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.querySelectorAll('.show-pass').forEach(function (button) {
    button.addEventListener('click', function () {
        const input = this.parentElement.querySelector('input');

        if (!input) return;

        if (input.type === 'password') {
            input.type = 'text';
            this.classList.add('active');
        } else {
            input.type = 'password';
            this.classList.remove('active');
        }
    });
});
</script>
@endsection