@extends('layouts.home-layout')
@section('title', 'Login')

@section('content')
<div class="container py-5" style="margin-top: 80px;">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-4">
                    <h3 class="fw-bold text-center mb-3" style="color:#ff8c00;">
                        <i class="fa-solid fa-right-to-bracket me-2"></i> Masuk ke Akun
                    </h3>

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Masukkan email" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan kata sandi" required>
                        </div>

                        <button type="submit" class="btn w-100 text-white fw-semibold" style="background-color:#ff8c00;">
                            <i class="fa-solid fa-right-to-bracket me-1"></i> Masuk
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <p>Belum punya akun? 
                            <a href="{{ route('register') }}" class="fw-semibold text-decoration-none" style="color:#ff8c00;">
                                Daftar Sekarang
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
