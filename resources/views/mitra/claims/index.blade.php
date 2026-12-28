@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1">{{ $pageTitle }}</h1>
        <p class="text-muted small mb-0">Daftar klaim paket diskon dan donasi yang masuk untuk unggahan Anda.</p>
    </div>
    <div class="d-flex gap-2">
        @if (Route::has('mitra.verify.form'))
            <a href="{{ route('mitra.verify.form') }}" class="btn btn-outline-success btn-sm">
                <i class="bi bi-qr-code-scan me-1"></i> Verifikasi Kode
            </a>
        @endif
        @if (Route::has('mitra.foods.index'))
            <a href="{{ route('mitra.foods.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Daftar Unggahan
            </a>
        @endif
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div id="claimsTableError" class="alert alert-danger d-none" role="alert">
            Gagal memuat data klaim. Pastikan Anda masuk sebagai Mitra Kuliner dan muat ulang halaman.
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped align-middle w-100" id="claimsTable">
                <thead class="table-light">
                    <tr>
                        <th style="width: 56px;">No.</th>
                        <th>Kode Klaim</th>
                        <th>Pengklaim</th>
                        <th>Menu</th>
                        <th>Porsi</th>
                        <th>Total</th>
                        <th>Jadwal Ambil</th>
                        <th>Status</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            $('#claimsTable').DataTable({
                serverSide: true,
                processing: true,
                order: [],
                ajax: {
                    url: "{{ route('mitra.claims.data') }}",
                    error: function () {
                        document.getElementById('claimsTableError')?.classList.remove('d-none');
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'claim_code', name: 'claim_code' },
                    { data: 'pengklaim', name: 'claimer.name' },
                    { data: 'menu', name: 'foodItem.name' },
                    { data: 'quantity', name: 'quantity' },
                    { data: 'total_price_formatted', name: 'total_price', searchable: false },
                    { data: 'pickup_time_formatted', name: 'pickup_time', searchable: false },
                    { data: 'status_badge', name: 'status', orderable: false, searchable: false },
                ],
                language: {
                    processing: 'Memuat data...',
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ - _END_ dari _TOTAL_ klaim',
                    infoEmpty: 'Belum ada klaim masuk',
                    infoFiltered: '(difilter dari _MAX_ total klaim)',
                    zeroRecords: 'Tidak ada data klaim yang cocok',
                    emptyTable: 'Belum ada klaim masuk',
                    paginate: {
                        first: 'Awal',
                        last: 'Akhir',
                        next: 'Berikutnya',
                        previous: 'Sebelumnya'
                    }
                }
            });
        });
    </script>
@endpush
