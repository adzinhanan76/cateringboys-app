<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catering Boys - Taste the Authenticity</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #0f5132; /* Emerald Green */
            --secondary-color: #d4af37; /* Gold/Emas */
            --bg-light: #f8f9fa;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
            color: #333;
        }

        /* Navbar Styling */
        .navbar {
            background-color: white;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            padding: 15px 0;
        }
        
        /* Logo Styling */
        .brand-logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-color) !important;
            text-decoration: none;
            display: flex;
            align-items: center;
        }
        .brand-icon {
            background-color: var(--primary-color);
            color: white;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin-right: 10px;
            font-size: 1.2rem;
        }

        .nav-link {
            color: #555 !important;
            font-weight: 500;
            margin: 0 10px;
            transition: 0.3s;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--primary-color) !important;
        }

        /* Button Styling */
        .btn-primary-custom {
            background-color: var(--primary-color);
            border: 2px solid var(--primary-color);
            color: white;
            padding: 8px 25px;
            border-radius: 30px;
            transition: 0.3s;
        }
        .btn-primary-custom:hover {
            background-color: #0a3622;
            border-color: #0a3622;
            color: white;
        }

        /* Cart Badge */
        .cart-icon-wrapper {
            position: relative;
            margin-right: 15px;
        }
        .cart-badge {
            position: absolute;
            top: -5px;
            right: -8px;
            background-color: var(--secondary-color);
            color: white;
            font-size: 0.7rem;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="brand-logo" href="{{ url('/') }}">
                <div class="brand-icon"><i class="fas fa-utensils"></i></div>
                Catering Boys
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('menu.index') }}">Menu</a></li>
                    
                    {{-- [BARU] RIWAYAT PESANAN (Hanya muncul jika Login) --}}
                    @auth
                        @if(Auth::user()->role !== 'admin')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('dashboard') }}">Riwayat Pesanan</a>
                        </li>
                        @endif
                    @endauth

                    {{-- [BARU] KONTAK --}}
                    <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Kontak</a></li>

                    <li class="nav-item"><a class="nav-link" href="{{ route('tentang') }}">Tentang</a></li>
                    
                    {{-- KERANJANG BELANJA (UPDATED: BACA DATABASE) --}}
                    @auth
                    <li class="nav-item">
                        <a href="{{ route('cart.index') }}" class="nav-link cart-icon-wrapper">
                            <i class="fas fa-shopping-cart fa-lg"></i>
                            <span class="cart-badge">
                                {{ \App\Models\Cart::where('user_id', Auth::id())->sum('jumlah') }}
                            </span>
                        </a>
                    </li>
                    @endauth

                    {{-- USER DROPDOWN --}}
                    @auth
                        <li class="nav-item dropdown ms-2">
                            <a class="nav-link dropdown-toggle btn btn-light rounded-pill px-3" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-1"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                @if(Auth::user()->role === 'admin')
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Dashboard Admin</a></li>
                                @else
                                    <li><a class="dropdown-item" href="{{ route('dashboard') }}">Status Pesanan</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item ms-3">
                            <a href="{{ route('login') }}" class="btn btn-primary-custom">Masuk / Daftar</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div style="margin-top: 80px; min-height: 80vh;"> 
        @yield('content')
    </div>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <small>&copy; 2026 Catering Boys. All Rights Reserved.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script> AOS.init(); </script>
</body>
</html>