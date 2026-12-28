@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1">{{ $pageTitle }}</h1>
        <p class="text-muted small mb-0">Riwayat seluruh klaim paket makanan dan donasi Anda.</p>
    </div>
    <a href="{{ Auth::user()?->role === 'komunitas' ? route('komunitas.index') : route('umum.index') }}" class="btn btn-success btn-sm">
        <i class="bi bi-plus-lg me-1"></i> {{ Auth::user()?->role === 'komunitas' ? 'Cari Donasi' : 'Jelajah Paket' }}
    </a>
</div>

@if ($claims->isEmpty())
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5">
            <i class="bi bi-receipt text-muted fs-1 d-block mb-2"></i>
            <h2 class="h6 fw-semibold mb-1">Belum ada riwayat klaim</h2>
            <p class="text-muted small mb-0">Silakan pilih paket makanan atau donasi yang tersedia untuk mulai mengklaim.</p>
        </div>
    </div>
@else
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Klaim</th>
                            <th>Menu</th>
                            <th>Mitra</th>
                            <th>Porsi</th>
                            <th>Total</th>
                            <th>Jadwal Ambil</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($claims as $claim)
                            @php
                                $badgeClass = match ($claim->status) {
                                    'selesai', 'picked_up' => 'text-bg-success',
                                    'cancelled' => 'text-bg-secondary',
                                    default => 'text-bg-warning',
                                };
                                $statusLabel = match ($claim->status) {
                                    'selesai', 'picked_up' => 'Selesai',
                                    'cancelled' => 'Dibatalkan',
                                    default => 'Menunggu',
                                };
                            @endphp
                            <tr>
                                <td class="fw-semibold font-monospace">{{ $claim->claim_code }}</td>
                                <td>{{ $claim->foodItem?->name ?? '-' }}</td>
                                <td>{{ $claim->foodItem?->mitra?->name ?? '-' }}</td>
                                <td>{{ $claim->quantity }}</td>
                                <td>
                                    @if ((int) $claim->total_price === 0)
                                        <span class="text-success fw-semibold">Gratis</span>
                                    @else
                                        Rp {{ number_format((int) $claim->total_price, 0, ',', '.') }}
                                    @endif
                                </td>
                                <td>{{ $claim->pickup_time?->format('d M Y H:i') ?? '-' }}</td>
                                <td><span class="badge {{ $badgeClass }}">{{ $statusLabel }}</span></td>
                                <td class="text-end">
                                    <a href="{{ route('claims.show', $claim) }}" class="btn btn-outline-primary btn-sm">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
@endsection
