@extends('layouts.app')

@section('content')
<div class="container-sm my-4">
    <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="row justify-content-center">
            <div class="p-4 p-md-5 bg-white rounded-3 border shadow-sm col-md-8 col-lg-6">
                <div class="mb-3 text-center">
                    <h4 class="fw-bold">Buat Akun SuroFood</h4>
                    <p class="text-muted small mb-0">Pilih peran Anda di Surabaya Food Rescue</p>
                </div>
                <hr>
                <div class="mb-3">
                    <label for="role" class="form-label">Daftar Sebagai</label>
                    <select name="role" id="role" class="form-select @error('role') is-invalid @enderror">
                        <option value="umum" {{ old('role') == 'umum' ? 'selected' : '' }}>Masyarakat Umum</option>
                        <option value="mitra" {{ old('role') == 'mitra' ? 'selected' : '' }}>Mitra Kuliner</option>
                        <option value="komunitas" {{ old('role') == 'komunitas' ? 'selected' : '' }}>Komunitas Sosial</option>
                    </select>
                    @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap / Usaha / Komunitas</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror" placeholder="Nama lengkap">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="district" class="form-label">Kecamatan (Surabaya)</label>
                        <input type="text" name="district" id="district" value="{{ old('district') }}"
                               class="form-control @error('district') is-invalid @enderror" placeholder="Contoh: Gubeng">
                        @error('district')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="whatsapp" class="form-label">No. WhatsApp</label>
                        <input type="text" name="whatsapp" id="whatsapp" value="{{ old('whatsapp') }}"
                               class="form-control @error('whatsapp') is-invalid @enderror" placeholder="6281234567890">
                        @error('whatsapp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror" placeholder="email@contoh.com">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label">Alamat Lengkap</label>
                    <textarea name="address" id="address" rows="2"
                              class="form-control @error('address') is-invalid @enderror"
                              placeholder="Jl. ... Surabaya">{{ old('address') }}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password"
                               class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 6 karakter">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                               class="form-control" placeholder="Ulangi password">
                    </div>
                </div>
                <hr>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-dark btn-lg">Daftar</button>
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary">Sudah punya akun? Login</a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection