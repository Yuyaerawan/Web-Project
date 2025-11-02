@extends('layouts.home-layout')
@section('title', 'Kontak Kami')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold text-center mb-4">Hubungi Kami</h2>
    <p class="text-center text-muted mb-5">Kami siap membantu kebutuhan proyek Anda kapan saja.</p>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <form>
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" placeholder="Masukkan nama Anda">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" placeholder="Masukkan email Anda">
                </div>
                <div class="mb-3">
                    <label class="form-label">Pesan</label>
                    <textarea class="form-control" rows="4" placeholder="Tulis pesan Anda..."></textarea>
                </div>
                <button class="btn btn-warning text-dark w-100">Kirim Pesan</button>
            </form>
        </div>
    </div>

    <div class="text-center mt-5">
        <p><i class="fa-solid fa-phone"></i> 0812-3456-7890</p>
        <p><i class="fa-solid fa-envelope"></i> cs@tokobangun.id</p>
        <p><i class="fa-solid fa-location-dot"></i> Jl. Raya Konstruksi No.88, Denpasar</p>
    </div>
</div>
@endsection
