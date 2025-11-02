@extends('layouts.admin-layout')

@section('title', 'Kelola Produk')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold text-secondary"><i class="fa-solid fa-boxes-stacked me-2 text-warning"></i> Kelola Produk</h3>
        <button class="btn btn-warning text-white fw-semibold" data-bs-toggle="modal" data-bs-target="#tambahProduk">
            <i class="fa-solid fa-plus"></i> Tambah Produk
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped align-middle">
                <thead class="table-warning">
                    <tr>
                        <th>#</th>
                        <th>Nama Produk</th>
                        <th>Deskripsi</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $index => $product)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $product->nama_produk }}</td>
                            <td>{{ $product->deskripsi }}</td>
                            <td>Rp {{ number_format($product->harga,0,',','.') }}</td>
                            <td>{{ $product->stok }}</td>
                            <td>
                                <form action="{{ route('admin.produk.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    @if($products->isEmpty())
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada produk.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Produk -->
<div class="modal fade" id="tambahProduk" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.produk.store') }}" class="modal-content">
            @csrf
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title">Tambah Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label>Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"></textarea>
                </div>
                <div class="mb-2">
                    <label>Harga</label>
                    <input type="number" name="harga" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>Stok</label>
                    <input type="number" name="stok" class="form-control" required>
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
