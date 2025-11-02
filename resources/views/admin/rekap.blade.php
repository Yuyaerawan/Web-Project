@extends('layouts.admin-layout')

@section('title', 'Rekap Transaksi')

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-warning">
            📊 Rekap Transaksi per Member ({{ ucfirst($filter) }})
        </h4>

        <form action="{{ route('admin.transaksi.rekap') }}" method="GET" class="d-flex align-items-center">
            <select name="filter" class="form-select me-2" onchange="this.form.submit()">
                <option value="harian" {{ $filter == 'harian' ? 'selected' : '' }}>Harian</option>
                <option value="bulanan" {{ $filter == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
            </select>
        </form>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered align-middle">
                <thead class="table-warning">
                    <tr>
                        <th>No</th>
                        <th>Nama Member</th>
                        <th>{{ $filter == 'harian' ? 'Tanggal' : 'Periode (Bulan)' }}</th>
                        <th>Total Transaksi</th>
                        <th>Total Pembelian (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekap as $index => $r)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ optional($r->user)->name ?? 'Tidak Diketahui' }}</td>
                            <td>{{ $r->periode }}</td>
                            <td>{{ $r->total_transaksi }}</td>
                            <td>Rp {{ number_format($r->total_pembelian, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada data transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
