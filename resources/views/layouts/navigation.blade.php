<nav class="navbar navbar-expand-lg shadow-sm sticky-top" style="background-color: #ff8c00;">
    <div class="container">
        <a class="navbar-brand fw-bold text-white" href="{{ url('/') }}">
            <i class="fa-solid fa-helmet-safety me-2"></i> TokoBangun.id
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="text-white"><i class="fa-solid fa-bars"></i></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Menu Kiri -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link text-white {{ Request::is('/') ? 'fw-bold text-dark' : '' }}" href="{{ url('/') }}">
                        <i class="fa-solid fa-house"></i> Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white {{ Request::is('produk*') ? 'fw-bold text-dark' : '' }}" href="{{ url('/produk') }}">
                        <i class="fa-solid fa-toolbox"></i> Produk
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

            <!-- Menu Kanan -->
            <ul class="navbar-nav ms-auto align-items-center">
                @auth
                    <li class="nav-item me-2">
                        <a class="nav-link text-white {{ Request::is('dashboard') ? 'fw-bold text-dark' : '' }}" href="{{ url('/dashboard') }}">
                            <i class="fa-solid fa-user-gear"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">
                                <i class="fa-solid fa-right-from-bracket"></i> Logout
                            </button>
                        </form>
                    </li>
                @else
                    <li class="nav-item me-2">
                        <a class="nav-link text-white" href="{{ route('login') }}">
                            <i class="fa-solid fa-right-to-bracket"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-light btn-sm text-dark fw-semibold" href="{{ route('register') }}">
                            <i class="fa-solid fa-user-plus"></i> Daftar
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
