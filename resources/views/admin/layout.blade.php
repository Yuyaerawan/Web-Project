<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Admin - TokoBangun.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
        }
        .sidebar {
            width: 250px;
            background-color: #ff8c00;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            color: white;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            transition: background 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #e67e00;
        }
        .content {
            margin-left: 250px;
            padding: 30px;
        }
        .navbar {
            background: white;
            border-bottom: 1px solid #ddd;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h4 class="text-center py-3 fw-bold"><i class="fa-solid fa-toolbox me-2"></i>Admin Panel</h4>
        <a href="{{ url('/admin/dashboard') }}" class="{{ Request::is('admin/dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-gauge me-2"></i> Dashboard
        </a>
        <a href="{{ url('/admin/produk') }}" class="{{ Request::is('admin/produk') ? 'active' : '' }}">
            <i class="fa-solid fa-cubes me-2"></i> Produk
        </a>
        <a href="{{ url('/admin/promo') }}" class="{{ Request::is('admin/promo') ? 'active' : '' }}">
            <i class="fa-solid fa-tags me-2"></i> Promo
        </a>
        <a href="{{ url('/admin/user') }}" class="{{ Request::is('admin/user') ? 'active' : '' }}">
            <i class="fa-solid fa-users me-2"></i> Pengguna
        </a>
        <a href="{{ url('/') }}" class="mt-3 border-top"><i class="fa-solid fa-house me-2"></i> Kembali ke Website</a>
    </div>

    <!-- Navbar Top -->
    <nav class="navbar shadow-sm">
        <div class="container-fluid">
            <span class="fw-bold text-dark"><i class="fa-solid fa-user-shield me-2"></i>Administrator</span>
            <a href="{{ route('logout') }}" 
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
               class="btn btn-sm btn-outline-danger">
               <i class="fa-solid fa-right-from-bracket"></i> Keluar
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>
    </nav>

    <!-- Konten -->
    <div class="content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
