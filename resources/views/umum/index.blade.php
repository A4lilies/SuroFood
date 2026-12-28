@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1">{{ $pageTitle }}</h1>
        <p class="text-muted small mb-0">Temukan makanan layak konsumsi dengan harga hemat dari mitra kuliner Surabaya.</p>
    </div>

    <form action="{{ route('umum.index') }}" method="GET" class="d-flex gap-2">
        <select name="district" class="form-select form-select-sm" style="min-width: 180px;">
            <option value="">Semua Kecamatan</option>
            @foreach ($districts as $district)
                <option value="{{ $district }}" {{ $selectedDistrict === $district ? 'selected' : '' }}>
                    {{ $district }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-dark btn-sm">Filter</button>
        @if ($selectedDistrict !== '')
            <a href="{{ route('umum.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        @endif
    </form>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if ($foods->isEmpty())
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5">
            <i class="bi bi-basket text-muted fs-1 d-block mb-2"></i>
            <h2 class="h6 fw-semibold mb-1">Belum ada paket diskon tersedia</h2>
            <p class="text-muted small mb-0">Coba ganti filter kecamatan atau cek kembali beberapa saat lagi.</p>
        </div>
    </div>
@else
    <div class="row g-4">
        @foreach ($foods as $food)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    @if ($food->image_path)
                        <img src="{{ asset('storage/' . $food->image_path) }}" alt="{{ $food->name }}" class="card-img-top" style="height: 190px; object-fit: cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height: 190px;">
                            <i class="bi bi-image fs-1"></i>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <span class="badge text-bg-danger">Diskon</span>
                            <span class="badge text-bg-light border">Stok: {{ $food->stock }}</span>
                        </div>

                        <h2 class="h6 fw-bold mb-1">{{ $food->name }}</h2>
                        <div class="text-muted small mb-2">
                            <i class="bi bi-shop me-1"></i>{{ $food->mitra?->name ?? 'Mitra Kuliner' }}
                            @if ($food->district)
                                &middot; {{ $food->district }}
                            @endif
                        </div>

                        @if ($food->description)
                            <p class="small text-secondary mb-3">{{ $food->description }}</p>
                        @endif

                        <div class="mb-3">
                            @if ((int) $food->normal_price > (int) $food->discount_price)
                                <div class="text-muted small text-decoration-line-through">
                                    Rp {{ number_format((int) $food->normal_price, 0, ',', '.') }}
                                </div>
                            @endif
                            <div class="fs-5 fw-bold text-success">
                                Rp {{ number_format((int) $food->discount_price, 0, ',', '.') }}
                            </div>
                        </div>

                        <ul class="list-unstyled small text-muted mb-3">
                            <li><i class="bi bi-clock me-1"></i>Ambil: {{ $food->pickup_window ?? '-' }}</li>
                            @if ($food->best_before)
                                <li><i class="bi bi-hourglass-split me-1"></i>Baik sebelum: {{ $food->best_before->format('d M Y H:i') }}</li>
                            @endif
                            @if ($food->pickup_address)
                                <li><i class="bi bi-geo-alt me-1"></i>{{ $food->pickup_address }}</li>
                            @endif
                        </ul>

                        <form action="{{ route('claims.store', $food) }}" method="POST" class="mt-auto">
                            @csrf
                            <div class="row g-2 mb-2">
                                <div class="col-5">
                                    <label for="qty-{{ $food->id }}" class="form-label small mb-1">Jumlah Porsi</label>
                                    <input
                                        type="number"
                                        id="qty-{{ $food->id }}"
                                        name="quantity"
                                        class="form-control form-control-sm"
                                        value="1"
                                        min="1"
                                        max="{{ $food->stock }}"
                                        required
                                    >
                                </div>
                                <div class="col-7">
                                    <label for="pickup-{{ $food->id }}" class="form-label small mb-1">Jadwal Ambil (opsional)</label>
                                    <input
                                        type="datetime-local"
                                        id="pickup-{{ $food->id }}"
                                        name="pickup_time"
                                        class="form-control form-control-sm"
                                    >
                                </div>
                            </div>
                            <button type="submit" class="btn btn-success btn-sm w-100">
                                <i class="bi bi-bag-check me-1"></i> Klaim Paket
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
