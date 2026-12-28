@extends('layouts.app')

@section('content')
<div class="container-sm my-5">
    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="row justify-content-center">
            <div class="p-5 bg-white rounded-3 border shadow-sm col-md-8 col-lg-5">
                <div class="mb-4 text-center">
                    <h4 class="fw-bold">Masuk ke SuroFood</h4>
                    <p class="text-muted small mb-0">Silakan login dengan akun Anda</p>
                </div>
                <hr>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input class="form-control @error('email') is-invalid @enderror"
                           type="email" name="email" id="email"
                           value="{{ old('email') }}" placeholder="contoh@surofood.id">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input class="form-control @error('password') is-invalid @enderror"
                           type="password" name="password" id="password" placeholder="Masukkan password">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>
                <hr>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-dark btn-lg">
                        <i class="bi-box-arrow-in-right me-2"></i>Login
                    </button>
                    <a href="{{ route('register') }}" class="btn btn-outline-secondary">
                        Belum punya akun? Daftar sekarang
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection