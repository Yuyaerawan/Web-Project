@extends('layouts.home-layout')
@section('title', 'Daftar Akun')

@section('content')
<div class="container mt-5">
    <h3 class="fw-bold text-secondary mb-3 text-center">
        <i class="fa-solid fa-user-plus me-2 text-warning"></i> Daftar Akun Baru
    </h3>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm rounded-4 border-0">
                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
                            @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Masukkan email aktif" required>
                            @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan kata sandi" required>
                            @error('password') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi" required>
                        </div>

                        <button type="submit" class="btn btn-warning text-white w-100 fw-semibold">
                            <i class="fa-solid fa-user-plus me-1"></i> Daftar
                        </button>
                    </form>

                    <div class="text-center mt-3">
                        <p>Sudah punya akun? 
                            <a href="{{ route('login') }}" style="color:#ff8c00;" class="fw-semibold text-decoration-none">
                                Masuk Sekarang
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
