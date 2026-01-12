@extends('layouts.app')

@section('content')

<style>
    /* -- CSS KHUSUS HALAMAN HOME -- */
    
    /* 1. Hero Section */
    .hero-section {
        background: linear-gradient(to bottom, rgba(0,0,0,0.5), rgba(0,0,0,0.8)), 
                    url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?q=80&w=2070&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        background-attachment: fixed; /* Efek Parallax */
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-align: center;
        margin-top: -80px; /* Agar menyatu di belakang navbar transparan (opsional) */
        padding-top: 80px;
    }

    /* 2. Card Menu */
    .card-menu {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
        overflow: hidden;
    }
    .card-menu:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }
    .card-menu img {
        transition: transform 0.5s ease;
    }
    .card-menu:hover img {
        transform: scale(1.05);
    }
    .badge-price {
        background-color: #ffffff;
        color: #198754;
        font-weight: bold;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    /* 3. Section Titles */
    .section-title::after {
        content: "";
        display: block;
        width: 60px;
        height: 4px;
        background: #198754; /* Hijau Katering */
        margin: 15px auto;
        border-radius: 2px;
    }
</style>

{{-- === HERO SECTION === --}}
<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="fade-up" data-aos-duration="1000">
                <span class="text-uppercase fw-bold letter-spacing-2 text-warning mb-2 d-block">Premium Catering Service</span>
                <h1 class="display-3 fw-bolder mb-4">Rasakan Kelezatan di<br>Setiap Momen Spesial</h1>
                <p class="lead mb-5 text-white-50 fs-5">
                    Solusi katering terbaik untuk pernikahan, acara kantor, dan syukuran Anda. 
                    Higienis, Halal, dan Tepat Waktu.
                </p>
                <div class="d-flex gap-3 justify-content-center">
                    <a href="#menu" class="btn btn-success btn-lg px-5 py-3 rounded-pill fw-bold shadow">
                        <i class="fas fa-utensils me-2"></i> Pesan Sekarang
                    </a>
                    <a href="#about" class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill fw-bold">
                        Tentang Kami
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- === ABOUT SECTION === --}}
<section id="about" class="py-5 bg-white">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1556910103-1c02745a30bf?q=80&w=2070&auto=format&fit=crop" class="img-fluid rounded-4 shadow-lg" alt="Tentang Kami">
                    <div class="position-absolute bottom-0 start-0 bg-white p-4 rounded-top-right-4 shadow m-3 d-none d-md-block">
                        <h3 class="fw-bold text-success mb-0">10+</h3>
                        <small class="text-muted fw-bold">Tahun Pengalaman</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 ps-lg-5" data-aos="fade-left">
                <h6 class="text-success fw-bold text-uppercase ls-1">Tentang Catering Boys</h6>
                <h2 class="fw-bold mb-4 display-6">Mengapa Kami Berbeda?</h2>
                <p class="text-secondary lh-lg mb-4">
                    Kami tidak hanya sekadar memasak, tetapi menciptakan pengalaman kuliner. 
                    Menggunakan bahan-bahan segar pilihan langsung dari petani lokal dan diracik 
                    oleh koki berpengalaman untuk memastikan cita rasa otentik Nusantara.
                </p>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-check-circle text-success fa-2x me-3"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Bahan Segar</h6>
                                <small class="text-muted">Kualitas Terjamin</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-halal text-success fa-2x me-3"></i>
                            <div>
                                <h6 class="fw-bold mb-0">100% Halal</h6>
                                <small class="text-muted">Sertifikasi Resmi</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-clock text-success fa-2x me-3"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Tepat Waktu</h6>
                                <small class="text-muted">Pengiriman Cepat</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- === MENU SECTION === --}}
<section id="menu" class="py-5 bg-light">
    <div class="container py-5">
        <div class="text-center mb-5 section-title" data-aos="fade-up">
            <h6 class="text-success fw-bold text-uppercase">Menu Favorit</h6>
            <h2 class="fw-bold display-6">Pilihan Paket Spesial</h2>
        </div>

        <div class="row g-4">
            @forelse($menus as $menu)
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card card-menu h-100 rounded-4">
                    <div class="position-relative">
                        {{-- Gambar Menu --}}
                        <img src="{{ $menu->gambar ? asset('storage/'.$menu->gambar) : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?q=80&w=1000&auto=format&fit=crop' }}" 
                             class="card-img-top" 
                             alt="{{ $menu->nama_menu }}" 
                             style="height: 250px; object-fit: cover;">
                        
                        {{-- Badge Harga --}}
                        <span class="position-absolute top-0 end-0 badge-price px-3 py-2 m-3 rounded-pill">
                            Rp {{ number_format($menu->harga, 0, ',', '.') }}
                        </span>
                    </div>
                    
                    <div class="card-body text-center p-4 d-flex flex-column">
                        <h5 class="card-title fw-bold mb-2">{{ $menu->nama_menu }}</h5>
                        <p class="card-text text-muted small flex-grow-1">
                            {{ Str::limit($menu->deskripsi, 80) }}
                        </p>
                        
                        <hr class="text-muted opacity-25">

                        {{-- Logika Tombol: Beda Tampilan jika Login vs Belum Login --}}
                        @auth
                            {{-- Jika Sudah Login -> Tambah ke Keranjang (Logic Add Cart sederhana) --}}
                            <form action="{{ route('cart.add', $menu->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success w-100 rounded-pill fw-bold">
                                    <i class="fas fa-shopping-cart me-2"></i> Tambah Pesanan
                                </button>
                            </form>
                        @else
                            {{-- Jika Belum Login -> Arahkan ke Login --}}
                            <a href="{{ route('login') }}" class="btn btn-outline-dark w-100 rounded-pill fw-bold">
                                Login untuk Pesan
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <div class="d-inline-block p-5 rounded-circle bg-white shadow mb-3">
                    <i class="fas fa-utensils fa-4x text-muted opacity-50"></i>
                </div>
                <h4 class="fw-bold text-muted">Menu Belum Tersedia</h4>
                <p>Silakan hubungi admin untuk info lebih lanjut.</p>
            </div>
            @endforelse
        </div>
        
        <div class="text-center mt-5">
            <a href="{{ route('menu.index') }}" class="btn btn-outline-success px-5 py-2 rounded-pill fw-bold">
                Lihat Menu Lainnya <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

{{-- === CTA / FOOTER INFO === --}}
<section id="contact" class="py-5 bg-dark text-white text-center position-relative overflow-hidden">
    {{-- Background Decoration --}}
    <div class="position-absolute top-0 start-0 w-100 h-100" 
         style="background: url('https://www.transparenttextures.com/patterns/cubes.png'); opacity: 0.1;"></div>

    <div class="container py-4 position-relative" data-aos="zoom-in">
        <h2 class="mb-3 fw-bold display-5">Siap Membuat Acara Anda Berkesan?</h2>
        <p class="mb-4 text-white-50 fs-5">Konsultasikan kebutuhan catering Anda bersama tim profesional kami sekarang juga.</p>
        <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-success btn-lg rounded-pill px-5 shadow fw-bold">
            <i class="fab fa-whatsapp me-2"></i> Chat WhatsApp
        </a>
    </div>
</section>

@endsection