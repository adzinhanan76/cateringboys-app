@extends('layouts.app')

@section('content')

<style>
    /* Hero Header (Senada dengan Halaman Tentang) */
    .contact-header {
        background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1424847651672-bf202175b6d4?q=80&w=2070&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        padding: 100px 0;
        color: white;
        margin-top: -80px; /* Kompensasi navbar */
        text-align: center;
    }

    /* Info Cards */
    .contact-card {
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        text-align: center;
        height: 100%;
        transition: transform 0.3s ease;
    }
    .contact-card:hover {
        transform: translateY(-5px);
    }
    .icon-box {
        width: 60px;
        height: 60px;
        background: #198754;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin: 0 auto 20px auto;
        box-shadow: 0 5px 15px rgba(25, 135, 84, 0.3);
    }

    /* Form Styling */
    .form-control {
        padding: 12px;
        border-radius: 10px;
        border: 1px solid #e0e0e0;
        background-color: #f8f9fa;
    }
    .form-control:focus {
        box-shadow: none;
        border-color: #198754;
        background-color: white;
    }
    
    /* Map Container */
    .map-container {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        height: 100%;
        min-height: 400px;
    }
</style>

{{-- === HEADER SECTION === --}}
<div class="contact-header">
    <div class="container">
        <h1 class="display-4 fw-bold">Hubungi Kami</h1>
        <p class="lead text-white-50">Kami Siap Melayani Kebutuhan Katering Spesial Anda</p>
    </div>
</div>

{{-- === INFO CONTACT CARDS === --}}
<div class="container py-5">
    <div class="row g-4 mb-5">
        {{-- Alamat --}}
        <div class="col-md-4">
            <div class="contact-card">
                <div class="icon-box">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h5 class="fw-bold">Lokasi Dapur</h5>
                <p class="text-muted small mb-0">Jl. Rasa Juara No. 123<br>Jakarta Selatan, Indonesia</p>
            </div>
        </div>
        {{-- Telepon / WA --}}
        <div class="col-md-4">
            <div class="contact-card">
                <div class="icon-box">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <h5 class="fw-bold">WhatsApp & Telepon</h5>
                <p class="text-muted small mb-0">+62 812-3456-7890<br>(Respon Cepat 08:00 - 17:00)</p>
            </div>
        </div>
        {{-- Email --}}
        <div class="col-md-4">
            <div class="contact-card">
                <div class="icon-box">
                    <i class="fas fa-envelope"></i>
                </div>
                <h5 class="fw-bold">Email Pesanan</h5>
                <p class="text-muted small mb-0">order@kateringlezat.com<br>info@kateringlezat.com</p>
            </div>
        </div>
    </div>

    {{-- === FORM & MAP SECTION === --}}
    <div class="row align-items-stretch g-4">
        {{-- Kolom Kiri: Form --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
                <h3 class="fw-bold mb-4 text-success">Kirim Pesan</h3>
                <form>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Nama Lengkap</label>
                            <input type="text" class="form-control" placeholder="Nama Anda">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Nomor WhatsApp</label>
                            <input type="text" class="form-control" placeholder="0812...">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Subjek</label>
                        <select class="form-select form-control">
                            <option>Tanya Menu</option>
                            <option>Pemesanan Besar (Prasmanan)</option>
                            <option>Komplain / Saran</option>
                            <option>Lainnya</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold">Pesan Anda</label>
                        <textarea class="form-control" rows="5" placeholder="Tuliskan detail kebutuhan Anda..."></textarea>
                    </div>

                    <button type="button" class="btn btn-success w-100 rounded-pill fw-bold py-2 shadow-sm">
                        <i class="fas fa-paper-plane me-2"></i> Kirim Pesan
                    </button>
                </form>
            </div>
        </div>

        {{-- Kolom Kanan: Google Map --}}
        <div class="col-lg-6">
            <div class="map-container">
                {{-- Embed Google Map (Contoh lokasi Monas, bisa diganti) --}}
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.666427009756!2d106.82496417499002!3d-6.175110293812328!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5d2e7645367%3A0x2fd82670791e9f19!2sMonas!5e0!3m2!1sen!2sid!4v1709600000000!5m2!1sen!2sid" 
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>
</div>

@endsection