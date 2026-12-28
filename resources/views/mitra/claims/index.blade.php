@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="mb-3">{{ $pageTitle }}</h4>
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped" id="claimsTable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Klaim</th>
                        <th>Pengklaim</th>
                        <th>Menu</th>
                        <th>Porsi</th>
                        <th>Status</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script type="module">
    $(document).ready(function () {
        $('#claimsTable').DataTable({
            serverSide: true,
            processing: true,
            ajax: "{{ route('mitra.claims.data') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'claim_code', name: 'claim_code' },
                { data: 'pengklaim', name: 'claimer.name' },
                { data: 'menu', name: 'foodItem.name' },
                { data: 'quantity', name: 'quantity' },
                { data: 'status_badge', name: 'status', orderable: false, searchable: false },
            ],
        });
    });
</script>
@endpush
