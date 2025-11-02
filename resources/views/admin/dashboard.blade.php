@extends('admin.layout')
@section('title', 'Dashboard')

@section('content')
<h2 class="fw-bold mb-4"><i class="fa-solid fa-gauge me-2"></i> Dashboard</h2>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <i class="fa-solid fa-cubes fa-2x text-warning mb-3"></i>
                <h5 class="fw-semibold">Produk</h5>
                <p class="text-muted mb-0">128 Barang</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <i class="fa-solid fa-tags fa-2x text-warning mb-3"></i>
                <h5 class="fw-semibold">Promo Aktif</h5>
                <p class="text-muted mb-0">6 Promo</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <i class="fa-solid fa-users fa-2x text-warning mb-3"></i>
                <h5 class="fw-semibold">Pengguna Terdaftar</h5>
                <p class="text-muted mb-0">52 Pengguna</p>
            </div>
        </div>
    </div>
</div>
@endsection
