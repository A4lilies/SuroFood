@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1">{{ $pageTitle }}</h1>
                <p class="text-muted small mb-0">Tunjukkan kode klaim ini kepada mitra saat mengambil makanan.</p>
            </div>
            <a href="{{ Auth::user()?->role === 'mitra' ? route('mitra.claims.index') : route('claims.my') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body text-center py-4 border-bottom">
                <div class="text-muted small text-uppercase mb-1">Kode Klaim</div>
                <div class="display-6 fw-bold font-monospace mb-2">{{ $claim->claim_code }}</div>
                @php
                    $badgeClass = match ($claim->status) {
                        'selesai', 'picked_up' => 'text-bg-success',
                        'cancelled' => 'text-bg-secondary',
                        default => 'text-bg-warning',
                    };
                    $statusLabel = match ($claim->status) {
                        'selesai', 'picked_up' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                        default => 'Menunggu Pengambilan',
                    };
                @endphp
                <span class="badge {{ $badgeClass }}">{{ $statusLabel }}</span>
            </div>

            <div class="card-body">
                <dl class="row mb-4">
                    <dt class="col-sm-4 text-muted">Menu</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $claim->foodItem?->name ?? '-' }}</dd>

                    <dt class="col-sm-4 text-muted">Mitra Kuliner</dt>
                    <dd class="col-sm-8">{{ $claim->foodItem?->mitra?->name ?? '-' }}</dd>

                    <dt class="col-sm-4 text-muted">Alamat Ambil</dt>
                    <dd class="col-sm-8">{{ $claim->foodItem?->pickup_address ?? $claim->foodItem?->mitra?->address ?? '-' }}</dd>

                    <dt class="col-sm-4 text-muted">Jam Operasional</dt>
                    <dd class="col-sm-8">{{ $claim->foodItem?->pickup_window ?? '-' }}</dd>

                    <dt class="col-sm-4 text-muted">Jadwal Ambil</dt>
                    <dd class="col-sm-8">{{ $claim->pickup_time?->format('d M Y H:i') ?? '-' }}</dd>

                    <dt class="col-sm-4 text-muted">Jumlah Porsi</dt>
                    <dd class="col-sm-8">{{ $claim->quantity }} porsi</dd>

                    <dt class="col-sm-4 text-muted">Total Harga</dt>
                    <dd class="col-sm-8 mb-0">
                        @if ((int) $claim->total_price === 0)
                            <span class="text-success fw-semibold">Gratis (Donasi)</span>
                        @else
                            Rp {{ number_format((int) $claim->total_price, 0, ',', '.') }}
                        @endif
                    </dd>
                </dl>

                @if ($waUrl)
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-success w-100">
                        <i class="bi bi-whatsapp me-1"></i> Hubungi Mitra via WhatsApp
                    </a>
                @else
                    <div class="alert alert-light border small text-muted mb-0">
                        <i class="bi bi-info-circle me-1"></i> Nomor WhatsApp mitra belum tersedia.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
