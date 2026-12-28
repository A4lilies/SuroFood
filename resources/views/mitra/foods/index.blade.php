@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1">Daftar Unggahan Flash-Claim</h1>
        <p class="text-muted small mb-0">Kelola makanan diskon maupun donasi yang sedang Anda tawarkan.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('mitra.verify.form') }}" class="btn btn-outline-success">
            <i class="bi bi-qr-code-scan me-1"></i> Verifikasi Kode
        </a>
        <button class="btn btn-success" type="button" data-bs-toggle="collapse" data-bs-target="#formFlashClaim" aria-expanded="{{ $errors->any() || $foods->isEmpty() ? 'true' : 'false' }}" aria-controls="formFlashClaim">
            <i class="bi bi-plus-lg me-1"></i> Tambah Flash-Claim
        </button>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <div class="fw-semibold mb-1">Periksa kembali input Anda:</div>
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="collapse {{ $errors->any() || $foods->isEmpty() ? 'show' : '' }} mb-4" id="formFlashClaim">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold py-3">
            Terbitkan Flash-Claim Baru
        </div>
        <div class="card-body">
            <form action="{{ route('mitra.foods.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="offer_type" class="form-label">Jenis Penawaran <span class="text-danger">*</span></label>
                        <select name="offer_type" id="offer_type" class="form-select @error('offer_type') is-invalid @enderror" required>
                            <option value="discount" {{ old('offer_type', 'discount') === 'discount' ? 'selected' : '' }}>Diskon</option>
                            <option value="donation" {{ old('offer_type') === 'donation' ? 'selected' : '' }}>Donasi (Gratis)</option>
                        </select>
                        @error('offer_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-5">
                        <label for="name" class="form-label">Nama Makanan <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" maxlength="150" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Contoh: Paket Nasi Ayam Bakar" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="category" class="form-label">Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="category" id="category" maxlength="80" class="form-control @error('category') is-invalid @enderror" value="{{ old('category') }}" placeholder="Contoh: Makanan Berat" required>
                        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="normal_price" class="form-label">Harga Normal (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="normal_price" id="normal_price" class="form-control @error('normal_price') is-invalid @enderror" value="{{ old('normal_price', 0) }}" min="0" required>
                        @error('normal_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="discount_price" class="form-label">Harga Diskon (Rp)</label>
                        <input type="number" name="discount_price" id="discount_price" class="form-control @error('discount_price') is-invalid @enderror" value="{{ old('discount_price') }}" min="0" placeholder="Otomatis 0 jika donasi">
                        @error('discount_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="stock" class="form-label">Stok / Porsi <span class="text-danger">*</span></label>
                        <input type="number" name="stock" id="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', 1) }}" min="1" required>
                        @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="district" class="form-label">Kecamatan <span class="text-danger">*</span></label>
                        <input type="text" name="district" id="district" maxlength="100" class="form-control @error('district') is-invalid @enderror" value="{{ old('district') }}" placeholder="Contoh: Gubeng" required>
                        @error('district') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-8">
                        <label for="pickup_address" class="form-label">Alamat Pengambilan <span class="text-danger">*</span></label>
                        <input type="text" name="pickup_address" id="pickup_address" class="form-control @error('pickup_address') is-invalid @enderror" value="{{ old('pickup_address') }}" placeholder="Contoh: Jl. Sulawesi No. 12, Surabaya" required>
                        @error('pickup_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="pickup_window" class="form-label">Jam Pengambilan <span class="text-danger">*</span></label>
                        <input type="text" name="pickup_window" id="pickup_window" maxlength="100" class="form-control @error('pickup_window') is-invalid @enderror" value="{{ old('pickup_window') }}" placeholder="Contoh: 19:30 - 21:00 WIB" required>
                        @error('pickup_window') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="best_before" class="form-label">Baik Sebelum <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="best_before" id="best_before" class="form-control @error('best_before') is-invalid @enderror" value="{{ old('best_before') }}" required>
                        @error('best_before') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="image" class="form-label">Foto Makanan (maks. 2 MB)</label>
                        <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea name="description" id="description" rows="2" class="form-control @error('description') is-invalid @enderror" placeholder="Keterangan kondisi makanan, kemasan, atau catatan pengambilan...">{{ old('description') }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mt-3 d-flex justify-content-end">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-cloud-upload me-1"></i> Terbitkan Flash-Claim
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Makanan</th>
                        <th>Jenis</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Pengambilan</th>
                        <th>Baik Sebelum</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($foods as $food)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if ($food->image_path)
                                        <img src="{{ asset('storage/' . $food->image_path) }}" alt="{{ $food->name }}" class="rounded object-fit-cover" style="width: 56px; height: 56px;">
                                    @else
                                        <div class="rounded bg-secondary-subtle d-flex align-items-center justify-content-center text-secondary" style="width: 56px; height: 56px;">
                                            <i class="bi bi-image fs-5"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-semibold">{{ $food->name }}</div>
                                        <div class="text-muted small">{{ $food->category }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if ($food->offer_type === 'donation')
                                    <span class="badge text-bg-info">Donasi</span>
                                @else
                                    <span class="badge text-bg-warning">Diskon</span>
                                @endif
                            </td>
                            <td>
                                @if ($food->offer_type === 'donation')
                                    <span class="fw-semibold text-success">Gratis</span>
                                @else
                                    <div class="fw-semibold">Rp {{ number_format($food->discount_price, 0, ',', '.') }}</div>
                                    <div class="text-muted small text-decoration-line-through">Rp {{ number_format($food->normal_price, 0, ',', '.') }}</div>
                                @endif
                            </td>
                            <td>{{ $food->stock }}</td>
                            <td>
                                <div class="small fw-semibold">{{ $food->district }}</div>
                                <div class="text-muted small">{{ $food->pickup_window }}</div>
                            </td>
                            <td class="small">{{ $food->best_before?->format('d M Y H:i') ?? '-' }}</td>
                            <td>
                                <span class="badge text-bg-secondary text-capitalize">{{ $food->status ?? 'available' }}</span>
                            </td>
                            <td class="text-end">
                                <form action="{{ route('mitra.foods.destroy', $food) }}" method="POST" onsubmit="return confirm('Hapus unggahan {{ addslashes($food->name) }}?')" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Belum ada unggahan Flash-Claim. Silakan tambahkan lewat form di atas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const offerType = document.getElementById('offer_type');
        const discountPrice = document.getElementById('discount_price');
        if (!offerType || !discountPrice) return;

        const syncPrice = () => {
            if (offerType.value === 'donation') {
                discountPrice.value = 0;
                discountPrice.readOnly = true;
            } else {
                discountPrice.readOnly = false;
            }
        };

        offerType.addEventListener('change', syncPrice);
        syncPrice();
    });
</script>
@endpush
