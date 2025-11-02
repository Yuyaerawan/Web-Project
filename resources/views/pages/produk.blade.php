@extends('layouts.home-layout')
@section('title', 'Produk')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold text-center mb-4">Daftar Produk TokoBangun.id</h2>
    <div class="row text-center">
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm border-0">
                <img src="/images/semen.jpg" class="card-img-top" alt="Semen">
                <div class="card-body">
                    <h5 class="fw-semibold">Semen Tiga Roda</h5>
                    <p class="text-muted">Rp 65.000 / zak</p>
                    <button class="btn btn-warning btn-sm text-dark">Tambah ke Keranjang</button>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card shadow-sm border-0">
                <img src="/images/besi.jpg" class="card-img-top" alt="Besi Beton">
                <div class="card-body">
                    <h5 class="fw-semibold">Besi Beton Ulir</h5>
                    <p class="text-muted">Rp 80.000 / batang</p>
                    <button class="btn btn-warning btn-sm text-dark">Tambah ke Keranjang</button>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card shadow-sm border-0">
                <img src="/images/cat.jpg" class="card-img-top" alt="Cat">
                <div class="card-body">
                    <h5 class="fw-semibold">Cat Avitex</h5>
                    <p class="text-muted">Rp 125.000 / galon</p>
                    <button class="btn btn-warning btn-sm text-dark">Tambah ke Keranjang</button>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card shadow-sm border-0">
                <img src="/images/pipa.jpg" class="card-img-top" alt="Pipa PVC">
                <div class="card-body">
                    <h5 class="fw-semibold">Pipa PVC</h5>
                    <p class="text-muted">Rp 45.000 / batang</p>
                    <button class="btn btn-warning btn-sm text-dark">Tambah ke Keranjang</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
