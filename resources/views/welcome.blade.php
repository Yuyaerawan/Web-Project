@extends('layouts.home-layout')

@section('title', 'Beranda')

@section('content')
<!-- Section Kategori -->
<section class="py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Kategori Produk</h2>
        <p class="text-muted">Pilih kategori bahan bangunan sesuai kebutuhan proyek Anda.</p>
    </div>

    <div class="row text-center">
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <img src="/images/semen.jpg" class="card-img-top" alt="Semen">
                <div class="card-body">
                    <h5 class="card-title fw-semibold">Semen</h5>
                    <p class="text-muted">Bangun pondasi yang kokoh dengan semen terbaik.</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <img src="/images/batu-bata.jpg" class="card-img-top" alt="Batu Bata">
                <div class="card-body">
                    <h5 class="card-title fw-semibold">Batu Bata</h5>
                    <p class="text-muted">Kuat, tahan lama, dan mudah dalam pemasangan.</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <img src="/images/cat.jpg" class="card-img-top" alt="Cat Dinding">
                <div class="card-body">
                    <h5 class="card-title fw-semibold">Cat Dinding</h5>
                    <p class="text-muted">Percantik tampilan rumah dengan warna favoritmu.</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <img src="/images/pipa.jpg" class="card-img-top" alt="Pipa & Sanitary">
                <div class="card-body">
                    <h5 class="card-title fw-semibold">Pipa & Sanitary</h5>
                    <p class="text-muted">Peralatan air berkualitas untuk rumah modern.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Produk Unggulan -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Produk Unggulan</h2>
            <p class="text-muted">Temukan produk populer dengan kualitas terbaik.</p>
        </div>

        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0">
                    <img src="/images/semen.jpg" class="card-img-top" alt="Semen Tiga Roda">
                    <div class="card-body">
                        <h5 class="card-title">Semen Tiga Roda</h5>
                        <p class="text-muted">Rp 65.000 / zak</p>
                        <button class="btn btn-warning btn-sm">Beli Sekarang</button>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0">
                    <img src="/images/cat.jpg" class="card-img-top" alt="Cat Avitex">
                    <div class="card-body">
                        <h5 class="card-title">Cat Tembok Avitex</h5>
                        <p class="text-muted">Rp 120.000 / galon</p>
                        <button class="btn btn-warning btn-sm">Beli Sekarang</button>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0">
                    <img src="/images/paku.jpg" class="card-img-top" alt="Paku Baja">
                    <div class="card-body">
                        <h5 class="card-title">Paku Baja Super</h5>
                        <p class="text-muted">Rp 25.000 / kg</p>
                        <button class="btn btn-warning btn-sm">Beli Sekarang</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Tentang -->
<section class="py-5">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Mengapa Memilih Kami?</h2>
        <p class="text-muted mb-5">Kami hadir untuk memberikan solusi bahan bangunan yang cepat, terpercaya, dan terjangkau.</p>

        <div class="row">
            <div class="col-md-4 mb-4">
                <i class="fa-solid fa-truck-fast fa-3x text-warning mb-3"></i>
                <h5 class="fw-semibold">Pengiriman Cepat</h5>
                <p class="text-muted">Pesanan dikirim langsung ke lokasi proyek Anda dengan cepat dan aman.</p>
            </div>
            <div class="col-md-4 mb-4">
                <i class="fa-solid fa-hand-holding-dollar fa-3x text-warning mb-3"></i>
                <h5 class="fw-semibold">Harga Kompetitif</h5>
                <p class="text-muted">Dapatkan harga terbaik untuk setiap pembelian tanpa mengurangi kualitas.</p>
            </div>
            <div class="col-md-4 mb-4">
                <i class="fa-solid fa-toolbox fa-3x text-warning mb-3"></i>
                <h5 class="fw-semibold">Kualitas Terjamin</h5>
                <p class="text-muted">Kami hanya menjual produk bahan bangunan dari merek terpercaya.</p>
            </div>
        </div>
    </div>
</section>
@endsection
