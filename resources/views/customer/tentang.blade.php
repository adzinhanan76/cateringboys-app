@extends('layouts.app')

@section('content')

<style>
    /* Hero Header */
    .about-header {
        background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1556910103-1c02745a30bf?q=80&w=2070&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        padding: 100px 0;
        color: white;
        margin-top: -80px; /* Kompensasi navbar */
        text-align: center;
    }

    /* Icon Box */
    .feature-box {
        padding: 30px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        transition: transform 0.3s ease;
        height: 100%;
        text-align: center;
    }
    .feature-box:hover {
        transform: translateY(-5px);
    }
    .icon-circle {
        width: 70px;
        height: 70px;
        background: #e8f5e9; /* Light Green */
        color: #198754;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin: 0 auto 20px auto;
    }

    /* Section Divider */
    .section-title {
        position: relative;
        display: inline-block;
        margin-bottom: 50px;
    }
    .section-title::after {
        content: '';
        display: block;
        width: 60px;
        height: 3px;
        background: #198754;
        margin: 15px auto 0;
    }
</style>

{{-- === HERO SECTION === --}}
<div class="about-header">
    <div class="container">
        <h1 class="display-4 fw-bold">Tentang Kami</h1>
        <p class="lead text-white-50">Menyajikan Rasa, Mengukir Cerita di Setiap Hidangan.</p>
    </div>
</div>

{{-- === CERITA KAMI === --}}
<div class="container py-5">
    <div class="row align-items-center">
        <div class="col-md-6 mb-4 mb-md-0">
            <img src="https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?q=80&w=1000&auto=format&fit=crop" 
                 alt="Cooking" 
                 class="img-fluid rounded-4 shadow-lg">
        </div>
        <div class="col-md-6 ps-md-5">
            <h5 class="text-success fw-bold text-uppercase ls-1">Cerita Kami</h5>
            <h2 class="fw-bold mb-3">Lebih dari Sekadar Katering</h2>
            <p class="text-muted leading-relaxed">
                Berawal dari dapur kecil dengan impian besar, kami hadir untuk melengkapi momen spesial Anda. 
                Kami percaya bahwa makanan bukan hanya soal rasa, tetapi juga tentang kehangatan dan kebersamaan.
            </p>
            <p class="text-muted">
                Dengan bahan-bahan segar pilihan dan resep warisan yang telah disempurnakan, 
                setiap hidangan kami siapkan dengan penuh cinta dan standar kebersihan tertinggi.
            </p>
            <div class="mt-4">
                <a href="{{ route('menu.index') }}" class="btn btn-success rounded-pill px-4 py-2 fw-bold">
                    Lihat Menu Kami
                </a>
            </div>
        </div>
    </div>
</div>

{{-- === KEUNGGULAN (WHY CHOOSE US) === --}}
<div class="bg-light py-5">
    <div class="container">
        <div class="text-center">
            <h2 class="fw-bold section-title">Mengapa Memilih Kami?</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-box">
                    <div class="icon-circle">
                        <i class="fas fa-carrot"></i>
                    </div>
                    <h5 class="fw-bold">Bahan Segar & Alami</h5>
                    <p class="text-muted small">Kami hanya menggunakan bahan baku pilihan dari petani lokal terbaik untuk menjamin kesegaran.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <div class="icon-circle">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h5 class="fw-bold">100% Halal & Higienis</h5>
                    <p class="text-muted small">Seluruh proses pengolahan makanan terjamin kehalalannya dan mengikuti standar sanitasi ketat.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <div class="icon-circle">
                        <i class="fas fa-user-clock"></i>
                    </div>
                    <h5 class="fw-bold">Tepat Waktu</h5>
                    <p class="text-muted small">Profesionalisme adalah kunci. Kami menjamin pesanan Anda tiba tepat waktu sesuai jadwal.</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- === TEAM / CHEF SECTION === --}}
<div class="container py-5 text-center">
    <h5 class="text-success fw-bold text-uppercase">Tim Kami</h5>
    <h2 class="fw-bold mb-5">Dibalik Layar Dapur</h2>
    
    <div class="row justify-content-center">
        <div class="col-md-8">
            <blockquote class="blockquote">
                <p class="mb-4 fst-italic text-muted">"Kepuasan pelanggan adalah bumbu rahasia terbaik dalam setiap masakan kami."</p>
            </blockquote>
            <figcaption class="blockquote-footer mt-2">
                Chef Executive <cite title="Source Title">Dapur Katering</cite>
            </figcaption>
        </div>
    </div>
</div>

@endsection