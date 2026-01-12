<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Catering Boys')</title>
    
    {{-- Libraries --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-green: #059669;
            --dark-green: #064e3b;
            --light-green: #d1fae5;
            --bg-body: #f0fdf4;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            overflow-x: hidden;
        }

        /* --- SIDEBAR STYLE --- */
        .sidebar {
            min-width: 260px;
            max-width: 260px;
            background: #ffffff;
            min-height: 100vh;
            box-shadow: 4px 0 24px rgba(5, 150, 105, 0.05); /* Shadow halus hijau */
            position: fixed;
            transition: all 0.3s;
            z-index: 1000;
            border-right: 1px solid #e2e8f0;
        }

        .sidebar-brand {
            height: 80px;
            display: flex;
            align-items: center;
            padding: 0 25px;
            font-weight: 800;
            font-size: 1.4rem;
            color: var(--primary-green);
            border-bottom: 1px solid #f1f5f9;
            letter-spacing: -0.5px;
        }

        .sidebar-user {
            padding: 25px;
            display: flex;
            align-items: center;
            background: linear-gradient(to bottom, #ffffff, #f8fafc);
            border-bottom: 1px solid #f1f5f9;
        }

        .sidebar-user img {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            margin-right: 15px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .sidebar-menu {
            padding: 20px 15px;
        }

        .menu-header {
            font-size: 0.7rem;
            text-transform: uppercase;
            color: #94a3b8;
            margin-bottom: 12px;
            padding-left: 15px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #64748b;
            text-decoration: none;
            border-radius: 12px;
            margin-bottom: 8px;
            transition: all 0.3s ease;
            font-weight: 600;
            font-size: 0.95rem;
        }

        /* Hover & Active State Hijau */
        .menu-item:hover {
            background-color: #ecfdf5;
            color: var(--primary-green);
            transform: translateX(5px);
        }

        .menu-item.active {
            background: linear-gradient(135deg, #34d399 0%, #059669 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3);
        }

        .menu-item i {
            width: 25px;
            font-size: 1.1rem;
            margin-right: 10px;
            text-align: center;
        }

        /* --- MAIN CONTENT & TOP HEADER --- */
        .main-content {
            margin-left: 260px;
            padding: 0;
            transition: all 0.3s;
        }

        .top-header {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            height: 80px;
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 999;
            border-bottom: 1px solid #e2e8f0;
        }

        .search-bar {
            background: #ffffff;
            padding: 10px 20px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            width: 350px;
            border: 1px solid #e2e8f0;
            transition: 0.3s;
        }
        
        .search-bar:focus-within {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.1);
        }
        
        .search-bar input {
            border: none;
            background: transparent;
            outline: none;
            width: 100%;
            margin-left: 10px;
            color: #334155;
            font-size: 0.9rem;
        }

        .header-icons .btn-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border: 1px solid #e2e8f0;
            color: #64748b;
            margin-left: 12px;
            position: relative;
            text-decoration: none;
            transition: 0.3s;
        }

        .header-icons .btn-icon:hover {
            background: #ecfdf5;
            color: var(--primary-green);
            border-color: #d1fae5;
        }

        .badge-notif {
            position: absolute;
            top: -5px;
            right: -5px;
            width: 20px;
            height: 20px;
            background: #ef4444;
            color: white;
            font-size: 0.65rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid white;
            font-weight: bold;
        }

        .content-body {
            padding: 30px;
            min-height: calc(100vh - 80px);
        }

        /* Scrollbar Halus */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-utensils me-3"></i> Catering Boys
        </div>
        
        <div class="sidebar-user">
            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name ?? 'Admin' }}&background=059669&color=fff&size=128" alt="User">
            <div style="line-height: 1.2;">
                <h6 class="mb-0 text-dark fw-bold" style="font-size: 0.95rem;">{{ Str::limit(Auth::user()->name ?? 'Administrator', 15) }}</h6>
                <small class="text-muted" style="font-size: 0.75rem;">Super Admin</small>
            </div>
        </div>

        <div class="sidebar-menu">
            <div class="menu-header">Menu Utama</div>
            
            {{-- Dashboard Link --}}
            <a href="{{ route('admin.dashboard') }}" class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
            
            <div class="menu-header mt-4">Manajemen Data</div>

            {{-- FUNGSI CRUD 1: KELOLA MENU --}}
            <a href="{{ route('admin.menus.index') }}" class="menu-item {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
                <i class="fas fa-book-open"></i> Kelola Menu
            </a>

            {{-- FUNGSI CRUD 2: PESANAN --}}
            <a href="{{ route('admin.orders.index') }}" class="menu-item">
                <i class="fas fa-receipt"></i> Pesanan Masuk
                <span class="badge bg-success rounded-pill ms-auto" style="font-size: 0.6rem;">Baru</span>
            </a>

            {{-- FUNGSI CRUD 3: PELANGGAN --}}
            <a href="{{ route('admin.customers.index') }}" class="menu-item">
                <i class="fas fa-users"></i> Data Pelanggan
            </a>

            <div class="menu-header mt-4">System</div>
            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="menu-item w-100 text-start border-0 bg-transparent text-danger">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <div class="main-content">
        
        <div class="top-header">
            <div class="d-flex align-items-center">
                <i class="fas fa-bars fs-4 text-secondary cursor-pointer me-3 d-lg-none"></i>
                
                <div class="search-bar d-none d-md-flex">
                    <i class="fas fa-search text-muted"></i>
                    <input type="text" placeholder="Cari pesanan, menu, atau nama...">
                </div>
            </div>

            <div class="d-flex align-items-center header-icons">
                <a href="#" class="btn-icon">
                    <i class="fas fa-envelope"></i>
                    <span class="badge-notif">2</span>
                </a>
                <a href="#" class="btn-icon">
                    <i class="fas fa-bell"></i>
                    <span class="badge-notif" style="background: #f59e0b;">5</span>
                </a>
                
                <a href="#" class="btn btn-sm btn-success ms-3 rounded-pill px-4 py-2 d-flex align-items-center fw-bold shadow-sm" style="background-color: var(--primary-green); border:none;">
                    <i class="fas fa-download me-2"></i> Report
                </a>
            </div>
        </div>

        <div class="content-body">
            @yield('content')
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
</html>