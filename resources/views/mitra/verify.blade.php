@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1">Verifikasi Kode Voucher</h1>
                <p class="text-muted small mb-0">Masukkan kode klaim dari pelanggan atau komunitas untuk menyelesaikan pengambilan.</p>
            </div>
            <a href="{{ route('mitra.foods.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form action="{{ route('mitra.verify.check') }}" method="POST">
                    @csrf
                    <label for="claim_code" class="form-label fw-semibold">Kode Klaim</label>
                    <div class="input-group">
                        <input
                            type="text"
                            name="claim_code"
                            id="claim_code"
                            class="form-control form-control-lg text-uppercase @error('claim_code') is-invalid @enderror"
                            value="{{ old('claim_code', isset($claim) ? $claim->claim_code : '') }}"
                            placeholder="Contoh: SF-XXXX"
                            required
                        >
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-search me-1"></i> Cek Kode
                        </button>
                        @error('claim_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </form>
            </div>
        </div>

        @isset($claim)
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <span class="fw-semibold">Detail Klaim</span>
                    <span class="badge {{ $claim->status === 'selesai' ? 'text-bg-success' : 'text-bg-warning' }} text-capitalize">
                        {{ $claim->status }}
                    </span>
                </div>
                <div class="card-body">
                    <dl class="row mb-3">
                        <dt class="col-sm-4 text-muted">Kode Voucher</dt>
                        <dd class="col-sm-8 fw-bold">{{ $claim->claim_code }}</dd>

                        <dt class="col-sm-4 text-muted">Makanan</dt>
                        <dd class="col-sm-8">{{ $claim->foodItem?->name ?? '-' }}</dd>

                        <dt class="col-sm-4 text-muted">Pengklaim</dt>
                        <dd class="col-sm-8">
                            {{ $claim->claimer?->name ?? '-' }}
                            @if ($claim->claimer?->email)
                                <div class="text-muted small">{{ $claim->claimer->email }}</div>
                            @endif
                        </dd>

                        <dt class="col-sm-4 text-muted">Jumlah</dt>
                        <dd class="col-sm-8">{{ $claim->quantity }} porsi</dd>

                        <dt class="col-sm-4 text-muted">Total Harga</dt>
                        <dd class="col-sm-8">
                            @if ((int) $claim->total_price === 0)
                                <span class="text-success fw-semibold">Gratis (Donasi)</span>
                            @else
                                Rp {{ number_format($claim->total_price, 0, ',', '.') }}
                            @endif
                        </dd>

                        <dt class="col-sm-4 text-muted">Waktu Pengambilan</dt>
                        <dd class="col-sm-8 mb-0">{{ $claim->pickup_time?->format('d M Y H:i') ?? '-' }}</dd>
                    </dl>

                    @if ($claim->status !== 'selesai')
                        <form action="{{ route('mitra.claims.complete', $claim) }}" method="POST" onsubmit="return confirm('Konfirmasi pengambilan sudah selesai?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-check-circle me-1"></i> Selesaikan Pengambilan
                            </button>
                        </form>
                    @else
                        <div class="alert alert-success mb-0 py-2">
                            <i class="bi bi-check2-all me-1"></i> Kode ini sudah selesai digunakan.
                        </div>
                    @endif
                </div>
            </div>
        @endisset
    </div>
</div>
@endsection
