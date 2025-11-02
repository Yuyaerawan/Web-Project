@extends('layouts.home-layout')
@section('title', 'Promo Menarik')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold text-center mb-4">Promo Spesial Bulan Ini</h2>
    <div class="row text-center">
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <img src="/images/semen.jpg" class="card-img-top" alt="Promo Semen">
                <div class="card-body">
                    <h5 class="fw-semibold">Semen Tiga Roda Diskon 10%</h5>
                    <p class="text-muted">Harga: <del>Rp 65.000</del> <span class="text-danger fw-bold">Rp 58.500</span></p>
                    <span class="badge bg-success">Promo!</span>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <img src="/images/cat.jpg" class="card-img-top" alt="Promo Cat">
                <div class="card-body">
                    <h5 class="fw-semibold">Cat Avitex Buy 2 Get 1</h5>
                    <p class="text-muted">Beli 2 galon, gratis 1 galon ukuran kecil!</p>
                    <span class="badge bg-success">Limited Offer</span>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <img src="/images/paku.jpg" class="card-img-top" alt="Paku Baja">
                <div class="card-body">
                    <h5 class="fw-semibold">Paku Baja Diskon 15%</h5>
                    <p class="text-muted">Harga: <del>Rp 25.000</del> <span class="text-danger fw-bold">Rp 21.250</span></p>
                    <span class="badge bg-success">Promo Minggu Ini</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
