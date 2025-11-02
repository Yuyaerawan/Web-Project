@extends('layouts.home-layout')
@section('title', 'Daftar Produk')

@section('content')
<div class="container mt-5">
    <h3 class="fw-bold text-secondary mb-4 text-center">
        <i class="fa-solid fa-store me-2 text-warning"></i> Daftar Produk
    </h3>

    {{-- Notifikasi sukses --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        @forelse($products as $product)
            <div class="col-md-3 mb-4">
                <div class="card shadow-sm border-0 rounded-4 h-100">
                    <div class="card-body text-center d-flex flex-column justify-content-between">
                        <div>
                            {{-- Tampilkan gambar produk jika sudah ada --}}
                            @if($product->gambar)
                                <img src="{{ asset('storage/'.$product->gambar) }}" 
                                     class="img-fluid rounded mb-2" 
                                     alt="{{ $product->nama_produk }}">
                            @endif

                            <h5 class="card-title fw-semibold text-dark">{{ $product->nama_produk }}</h5>
                            <p class="text-muted mb-1">{{ Str::limit($product->deskripsi, 60) }}</p>
                            <p class="fw-bold text-warning harga-produk" data-harga="{{ $product->harga }}">
                                Rp {{ number_format($product->harga, 0, ',', '.') }}
                            </p>
                            <p class="text-muted small">Stok: {{ $product->stok }}</p>
                        </div>

                        @auth
                            <form action="{{ route('transaksi.store') }}" method="POST" class="beli-form mt-2">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">

                                {{-- 🔹 Kolom jumlah barang --}}
                                <div class="mb-2">
                                    <label class="form-label small">Jumlah</label>
                                    <input 
                                        type="number" 
                                        name="quantity" 
                                        class="form-control text-center jumlah-input" 
                                        min="1" 
                                        max="{{ $product->stok }}" 
                                        value="1" 
                                        required
                                    >
                                </div>

                                {{-- 🔹 Total harga yang otomatis berubah --}}
                                <div class="mb-2">
                                    <label class="form-label small">Total Harga</label>
                                    <input 
                                        type="text" 
                                        class="form-control text-center total-harga" 
                                        readonly 
                                        value="Rp {{ number_format($product->harga, 0, ',', '.') }}"
                                    >
                                    {{-- 🔸 Ganti name dari total_harga → total_price agar sesuai DB --}}
                                    <input type="hidden" name="total_price" value="{{ $product->harga }}">
                                </div>

                                <button type="submit" class="btn btn-warning text-white w-100 mt-2">
                                    <i class="fa-solid fa-cart-shopping me-1"></i> Beli
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-warning w-100 mt-2">
                                <i class="fa-solid fa-right-to-bracket me-1"></i> Login untuk Beli
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center mt-5">
                <p class="text-muted">Belum ada produk yang tersedia.</p>
            </div>
        @endforelse
    </div>
</div>

{{-- Script untuk menghitung total harga otomatis --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.beli-form').forEach(form => {
        const jumlahInput = form.querySelector('.jumlah-input');
        const totalHargaInput = form.querySelector('.total-harga');
        const hiddenTotal = form.querySelector('input[name="total_price"]');
        const hargaProduk = parseInt(form.querySelector('.harga-produk').getAttribute('data-harga'));

        jumlahInput.addEventListener('input', function() {
            let jumlah = parseInt(this.value);
            if (isNaN(jumlah) || jumlah < 1) jumlah = 1;
            const total = hargaProduk * jumlah;
            totalHargaInput.value = 'Rp ' + total.toLocaleString('id-ID');
            hiddenTotal.value = total;
        });
    });
});
</script>
@endsection
