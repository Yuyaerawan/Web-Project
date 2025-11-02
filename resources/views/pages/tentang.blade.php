@extends('layouts.home-layout')
@section('title', 'Tentang Kami')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold text-center mb-4">Tentang TokoBangun.id</h2>
    <div class="row align-items-center">
        <div class="col-md-6 mb-4">
            <img src="/images/store.jpg" class="img-fluid rounded shadow-sm" alt="Toko Bangunan">
        </div>
        <div class="col-md-6">
            <p>
                <strong>TokoBangun.id</strong> adalah platform belanja bahan bangunan terpercaya sejak 2010.
                Kami menyediakan berbagai kebutuhan konstruksi — dari semen, besi, bata, hingga cat dan pipa.
            </p>
            <p>
                Kami berkomitmen memberikan pengalaman belanja terbaik dengan pelayanan cepat, harga bersaing, dan
                produk berkualitas tinggi.
            </p>
            <ul>
                <li>✅ Pengiriman cepat ke seluruh Indonesia</li>
                <li>✅ Stok lengkap & ready setiap saat</li>
                <li>✅ Layanan pelanggan responsif</li>
            </ul>
        </div>
    </div>
</div>
@endsection
