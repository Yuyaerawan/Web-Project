@extends('layouts.home-layout')

@section('title', 'Dashboard Pengguna')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-secondary mb-0">
            Halo, {{ $user->name }} 👋
        </h3>

        <!-- 🔹 Tombol Logout -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger fw-semibold">
                <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
            </button>
        </form>
    </div>

    <p class="text-muted">Selamat datang di dashboard Anda! Berikut ini produk dan promo terbaru.</p>

    <hr class="my-4">

    <!-- 🔸 Produk Terbaru -->
    <h4 class="fw-semibold text-warning mb-3">
        <i class="fa-solid fa-box me-2"></i> Produk Terbaru
    </h4>
    <div class="row">
        @forelse($latestProducts as $product)
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm h-100 border-0">
                <div class="card-body">
                    <h5 class="card-title">{{ $product->nama_produk }}</h5>
                    <p class="text-muted">{{ Str::limit($product->deskripsi, 60) }}</p>
                    <p class="fw-bold text-success">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
        @empty
        <p class="text-muted">Belum ada produk yang tersedia.</p>
        @endforelse
    </div>

    <!-- 🔸 Promo Terbaru -->
    <h4 class="fw-semibold text-warning mt-5 mb-3">
        <i class="fa-solid fa-bullhorn me-2"></i> Promo Terbaru
    </h4>
    <div class="row">
        @forelse($latestPromos as $promo)
        <div class="col-md-4 mb-4">
            <div class="card bg-light border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">{{ $promo->judul }}</h5>
                    <p class="text-muted">{{ Str::limit($promo->deskripsi, 80) }}</p>
                </div>
            </div>
        </div>
        @empty
        <p class="text-muted">Belum ada promo aktif.</p>
        @endforelse
    </div>
</div>
@endsection
    