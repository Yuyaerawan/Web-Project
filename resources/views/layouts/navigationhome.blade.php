<nav class="navbar navbar-expand-lg shadow-sm fixed-top" style="background-color: #ff8c00;">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand fw-bold text-white" href="{{ url('/') }}">
            <i class="fa-solid fa-building me-2"></i> TokoBangun.id
        </a>

        <!-- Tombol toggle (untuk mobile) -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarHome">
            <span class="text-white"><i class="fa-solid fa-bars"></i></span>
        </button>

        <!-- Menu Navigasi -->
        <div class="collapse navbar-collapse" id="navbarHome">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link text-white {{ Request::is('/') ? 'fw-bold text-dark' : '' }}" href="{{ url('/') }}">
                        <i class="fa-solid fa-house"></i> Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white {{ Request::is('produk*') ? 'fw-bold text-dark' : '' }}" href="{{ url('/produk') }}">
                        <i class="fa-solid fa-screwdriver-wrench"></i> Produk
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white {{ Request::is('promo') ? 'fw-bold text-dark' : '' }}" href="{{ url('/promo') }}">
                        <i class="fa-solid fa-tags"></i> Promo
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white {{ Request::is('tentang') ? 'fw-bold text-dark' : '' }}" href="{{ url('/tentang') }}">
                        <i class="fa-solid fa-circle-info"></i> Tentang Kami
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white {{ Request::is('kontak') ? 'fw-bold text-dark' : '' }}" href="{{ url('/kontak') }}">
                        <i class="fa-solid fa-phone"></i> Kontak
                    </a>
                </li>
            </ul>

            <!-- Tombol Login & Daftar -->
            <ul class="navbar-nav ms-3">
                @auth
                    <li class="nav-item">
                        <a href="{{ url('/dashboard') }}" class="btn btn-light text-dark fw-semibold">
                            <i class="fa-solid fa-user-gear"></i> Dashboard
                        </a>
                    </li>
                @else
                    <li class="nav-item me-2">
                        <a href="{{ route('login') }}" class="btn btn-outline-light fw-semibold">
                            <i class="fa-solid fa-right-to-bracket"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('register') }}" class="btn btn-light fw-semibold text-dark">
                            <i class="fa-solid fa-user-plus"></i> Daftar
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
