<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TokoBangun.id | @yield('title', 'Beranda')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f7f7f7;
            margin: 0;
            padding: 0;
        }

        .hero {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.5)),
                        url('/images/toko-bangunan.jpg') center/cover no-repeat;
            color: white;
            padding: 140px 0;
            text-align: center;
        }

        .hero h1 {
            font-weight: 700;
            font-size: 3rem;
        }

        .hero p {
            font-size: 1.2rem;
            margin-top: 10px;
        }

        .btn-hero {
            margin-top: 20px;
            background-color: #ff8c00;
            color: #fff;
            border: none;
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-hero:hover {
            background-color: #e07b00;
            transform: translateY(-2px);
        }

        footer {
            background-color: #1e1e1e;
            color: white;
            text-align: center;
            padding: 25px 0;
            margin-top: 50px;
        }

        /* Efek navbar transparan di atas hero */
        .navbar.scrolled {
            background-color: #ff8c00 !important;
            transition: background-color 0.3s ease-in-out;
        }
    </style>
</head>
<body>

    {{-- Navbar Home --}}
    @include('layouts.navigationhome')

    {{-- Hero Section --}}
    <section class="hero">
        <div class="container">
            <h1>Bangun Impianmu Bersama <span class="text-warning">TokoBangun.id</span></h1>
            <p>Temukan bahan bangunan berkualitas dengan harga terbaik untuk rumah dan proyek Anda.</p>
            <a href="{{ url('/produk') }}" class="btn btn-hero">Lihat Produk</a>
        </div>
    </section>

    {{-- Konten Halaman (bisa diisi dari @section) --}}
    <main class="container py-5">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer>
        <p>&copy; {{ date('Y') }} <strong>TokoBangun.id</strong> | Membangun Dengan Kualitas & Kepercayaan</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Efek Scroll untuk Navbar -->
    <script>
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>
