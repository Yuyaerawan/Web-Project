<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin | TokoBangun.id</title>

    {{-- Bootstrap & FontAwesome --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    {{-- Custom Styles --}}
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: #ff8c00;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            color: white;
            padding-top: 1rem;
            overflow-y: auto;
        }

        .sidebar h4 {
            font-weight: bold;
            text-align: center;
            margin-bottom: 1rem;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            margin: 5px 15px;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: white;
            color: #ff8c00;
            font-weight: 600;
        }

        /* Content Area */
        .content {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
        }

        /* Navbar */
        .navbar {
            background-color: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .navbar .navbar-brand {
            font-weight: 600;
            color: #ff8c00;
        }

        /* Footer */
        footer {
            text-align: center;
            color: #777;
            font-size: 14px;
            margin-top: 30px;
            padding: 15px 0;
            border-top: 1px solid #ddd;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column">
        <h4><i class="fa-solid fa-building me-2"></i>Admin Panel</h4>
        <hr style="border-color: rgba(255,255,255,0.3);">

        {{-- Menu Sidebar --}}
        <a href="{{ url('admin/dashboard') }}" class="{{ Request::is('admin/dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-gauge me-2"></i> Dashboard
        </a>

        <a href="{{ url('admin/produk') }}" class="{{ Request::is('admin/produk') ? 'active' : '' }}">
            <i class="fa-solid fa-boxes-stacked me-2"></i> Produk
        </a>

        <a href="{{ url('admin/promo') }}" class="{{ Request::is('admin/promo') ? 'active' : '' }}">
            <i class="fa-solid fa-tags me-2"></i> Promo
        </a>

        <a href="{{ url('admin/user') }}" class="{{ Request::is('admin/user') ? 'active' : '' }}">
            <i class="fa-solid fa-users me-2"></i> Pengguna
        </a>

        <a href="{{ url('admin/transaksi') }}" class="{{ Request::is('admin/transaksi') ? 'active' : '' }}">
            <i class="fa-solid fa-receipt me-2"></i> Transaksi
        </a>

        <a href="{{ url('admin/rekap') }}" class="{{ Request::is('admin/rekap') ? 'active' : '' }}">
    <i class="fa-solid fa-chart-line me-2"></i> Rekap Transaksi
</a>

        <hr style="border-color: rgba(255,255,255,0.3);">

        <a href="{{ url('/') }}">
            <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Website
        </a>
    </div>

    <!-- Main Content -->
    <div class="content">
        {{-- Navbar --}}
        <nav class="navbar navbar-expand-lg px-4 mb-4">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ url('admin/dashboard') }}">TokoBangun.id</a>

                <div class="dropdown ms-auto">
                    <a class="btn btn-light dropdown-toggle fw-semibold" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fa-solid fa-user-circle me-1"></i> Admin
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="#">
                                <i class="fa-solid fa-gear me-2"></i> Pengaturan
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            {{-- Logout menggunakan form POST --}}
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        {{-- Konten --}}
        <main>
            @yield('content')
        </main>

        {{-- Footer --}}
        <footer>
            &copy; {{ date('Y') }} <strong>TokoBangun.id</strong> — Admin Dashboard
        </footer>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
