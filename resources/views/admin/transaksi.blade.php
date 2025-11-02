@extends('layouts.admin-layout')

@section('title', 'Data Transaksi')

@section('content')
<div class="container mt-4">
    <h3 class="fw-bold text-secondary mb-3">
        <i class="fa-solid fa-money-bill-wave text-warning me-2"></i> Daftar Transaksi User
    </h3>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped align-middle">
                <thead class="table-warning">
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $index => $trx)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $trx->user->name }}</td>
                            <td>{{ $trx->product->nama_produk }}</td>
                            <td>{{ $trx->quantity }}</td>
                            <td>Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge 
                                    {{ $trx->status == 'Success' ? 'bg-success' : ($trx->status == 'Pending' ? 'bg-warning' : 'bg-danger') }}">
                                    {{ $trx->status }}
                                </span>
                            </td>
                            <td>{{ $trx->created_at->format('d M Y') }}</td>
                            <td>
                                <form action="{{ route('admin.transaksi.updateStatus', $trx->id) }}" method="POST" class="d-flex">
                                    @csrf
                                    <select name="status" class="form-select form-select-sm me-2">
                                        <option {{ $trx->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                        <option {{ $trx->status == 'Success' ? 'selected' : '' }}>Success</option>
                                        <option {{ $trx->status == 'Failed' ? 'selected' : '' }}>Failed</option>
                                    </select>
                                    <button class="btn btn-sm btn-warning text-white">Ubah</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
