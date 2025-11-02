@extends('layouts.admin-layout')

@section('title', 'Kelola Promo')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold text-secondary"><i class="fa-solid fa-tags me-2 text-warning"></i> Kelola Promo</h3>
        <button class="btn btn-warning text-white fw-semibold" data-bs-toggle="modal" data-bs-target="#tambahPromo">
            <i class="fa-solid fa-plus"></i> Tambah Promo
        </button>
    </div>

    <!-- Alert -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped align-middle">
                <thead class="table-warning">
                    <tr>
                        <th>#</th>
                        <th>Nama Promo</th>
                        <th>Deskripsi</th>
                        <th>Diskon</th>
                        <th>Berlaku</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($promos as $index => $promo)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $promo->nama_promo }}</td>
                            <td>{{ $promo->deskripsi }}</td>
                            <td>{{ $promo->diskon }}%</td>
                            <td>{{ $promo->tanggal_mulai }} s/d {{ $promo->tanggal_selesai }}</td>
                            <td>
                                <form action="{{ route('admin.promo.destroy', $promo->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus promo ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    @if($promos->isEmpty())
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada promo.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Promo -->
<div class="modal fade" id="tambahPromo" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.promo.store') }}" class="modal-content">
            @csrf
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title">Tambah Promo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label>Nama Promo</label>
                    <input type="text" name="nama_promo" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"></textarea>
                </div>
                <div class="mb-2">
                    <label>Diskon (%)</label>
                    <input type="number" name="diskon" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-warning text-white">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
