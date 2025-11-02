@extends('layouts.home-layout')

@section('title', 'Toko Bangunan Modern')

@section('content')

<!-- HERO SECTION -->
<section class="py-5 bg-warning text-dark text-center">
    <div class="container py-5">
        <h1 class="display-5 fw-bold">Solusi Lengkap Bahan Bangunan untuk Proyek Anda</h1>
        <p class="lead mb-4">
            Dapatkan bahan bangunan terbaik dengan harga bersaing, pengiriman cepat, dan pelayanan profesional.
        </p>
        <a href="#produk" class="btn btn-dark btn-lg px-4 rounded-pill shadow-sm">Belanja Sekarang</a>
    </div>
</section>

<!-- KATEGORI PRODUK -->
<section id="kategori" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Kategori Produk</h2>
            <p class="text-muted">Temukan berbagai jenis bahan bangunan yang lengkap di satu tempat.</p>
        </div>

        <div class="row text-center">
            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <img src="/images/semen.jpg" class="card-img-top" alt="Semen">
                    <div class="card-body">
                        <h5 class="fw-semibold">Semen</h5>
                        <p class="text-muted">Untuk pondasi yang kokoh dan tahan lama.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <img src="/images/bata.jpg" class="card-img-top" alt="Bata">
                    <div class="card-body">
                        <h5 class="fw-semibold">Batu Bata</h5>
                        <p class="text-muted">Bangun dinding yang kuat dan presisi.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <img src="/images/cat.jpg" class="card-img-top" alt="Cat">
                    <div class="card-body">
                        <h5 class="fw-semibold">Cat Dinding</h5>
                        <p class="text-muted">Percantik rumah Anda dengan warna berkualitas.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <img src="/images/pipa.jpg" class="card-img-top" alt="Pipa">
                    <div class="card-body">
                        <h5 class="fw-semibold">Pipa & Sanitary</h5>
                        <p class="text-muted">Lengkapi kebutuhan instalasi air rumah Anda.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PRODUK UNGGULAN -->
<section id="produk" class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Produk Unggulan Kami</h2>
            <p class="text-muted">Produk terbaik dengan kualitas dan harga terbaik.</p>
        </div>

        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <img src="/images/semen.jpg" class="card-img-top" alt="Semen Tiga Roda">
                    <div class="card-body">
                        <h5 class="fw-semibold">Semen Tiga Roda</h5>
                        <p class="text-muted">Rp 65.000 / zak</p>
                        <button class="btn btn-warning text-dark btn-sm">Beli Sekarang</button>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <img src="/images/cat.jpg" class="card-img-top" alt="Cat Avitex">
                    <div class="card-body">
                        <h5 class="fw-semibold">Cat Avitex Premium</h5>
                        <p class="text-muted">Rp 125.000 / galon</p>
                        <button class="btn btn-warning text-dark btn-sm">Beli Sekarang</button>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <img src="/images/besi.jpg" class="card-img-top" alt="Besi Beton">
                    <div class="card-body">
                        <h5 class="fw-semibold">Besi Beton Ulir</h5>
                        <p class="text-muted">Rp 80.000 / batang</p>
                        <button class="btn btn-warning text-dark btn-sm">Beli Sekarang</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FITUR UNGGULAN -->
<section class="py-5">
    <div class="container text-center">
        <h2 class="fw-bold mb-4">Mengapa Belanja di Kami?</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <i class="fa-solid fa-truck-fast fa-3x text-warning mb-3"></i>
                <h5 class="fw-semibold">Pengiriman Cepat</h5>
                <p class="text-muted">Kami pastikan bahan bangunan Anda tiba tepat waktu.</p>
            </div>
            <div class="col-md-4 mb-4">
                <i class="fa-solid fa-hand-holding-dollar fa-3x text-warning mb-3"></i>
                <h5 class="fw-semibold">Harga Terjangkau</h5>
                <p class="text-muted">Harga bersahabat untuk semua jenis kebutuhan proyek.</p>
            </div>
            <div class="col-md-4 mb-4">
                <i class="fa-solid fa-medal fa-3x text-warning mb-3"></i>
                <h5 class="fw-semibold">Kualitas Terjamin</h5>
                <p class="text-muted">Kami hanya menjual produk dari merek terpercaya.</p>
            </div>
        </div>
    </div>
</section>

<!-- TESTIMONI -->
<section class="py-5 bg-light">
    <div class="container text-center">
        <h2 class="fw-bold mb-5">Testimoni Pelanggan</h2>
        <div class="row justify-content-center">
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm p-4">
                    <p>"Pelayanan cepat, barang sesuai, dan kualitasnya bagus banget. Bakal langganan terus!"</p>
                    <h6 class="fw-semibold mb-0">– Budi, Kontraktor</h6>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm p-4">
                    <p>"Suka banget belanja di sini. Harga murah tapi kualitas gak kalah sama toko besar."</p>
                    <h6 class="fw-semibold mb-0">– Sinta, Pemilik Rumah</h6>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA (Call to Action) -->
<section class="py-5 bg-warning text-center text-dark">
    <div class="container py-4">
        <h2 class="fw-bold mb-3">Siap Bangun Rumah Impian Anda?</h2>
        <p class="mb-4">Dapatkan semua bahan bangunan terbaik hanya di satu tempat.</p>
        <a href="/produk" class="btn btn-dark px-5 py-2 rounded-pill shadow-sm">Mulai Belanja</a>
    </div>
</section>

@endsection
