@extends('layouts.app')

@section('content')

<style>
    /* Hero header khusus halaman menu */
    .menu-header {
        background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1555244162-803834f70033?q=80&w=2070&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        padding: 100px 0 60px 0;
        color: white;
        margin-top: -80px;
        text-align: center;
    }
    
    .card-menu {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
        overflow: hidden;
    }
    .card-menu:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.08);
    }
    .badge-price {
        background: #198754;
        color: white;
        font-weight: 600;
    }
</style>

{{-- === HEADER === --}}
<div class="menu-header">
    <div class="container mt-5">
        <h1 class="display-4 fw-bold">Daftar Menu Lengkap</h1>
        <p class="lead text-white-50">Pilih hidangan favorit Anda untuk acara spesial</p>
    </div>
</div>

{{-- === LIST MENU === --}}
<div class="container py-5">
    
    {{-- Pesan Sukses (Jika ada) --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-pill px-4" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        @forelse($menus as $menu)
        <div class="col-md-6 col-lg-4">
            <div class="card card-menu h-100 rounded-4">
                <div class="position-relative">
                    {{-- Gambar --}}
                    <img src="{{ $menu->gambar ? asset('storage/'.$menu->gambar) : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?q=80&w=1000&auto=format&fit=crop' }}" 
                         class="card-img-top" 
                         alt="{{ $menu->nama_menu }}" 
                         style="height: 250px; object-fit: cover;">
                    
                    {{-- Harga --}}
                    <span class="position-absolute top-0 end-0 badge-price px-3 py-2 m-3 rounded-pill shadow-sm">
                        Rp {{ number_format($menu->harga, 0, ',', '.') }}
                    </span>
                </div>

                <div class="card-body d-flex flex-column p-4">
                    <h5 class="card-title fw-bold mb-2">{{ $menu->nama_menu }}</h5>
                    
                    {{-- Kategori (Opsional, jika ada kolom kategori) --}}
                    <div class="mb-2">
                        <span class="badge bg-light text-secondary border">Menu Spesial</span>
                    </div>

                    <p class="card-text text-muted small flex-grow-1">
                        {{ $menu->deskripsi }}
                    </p>

                    <hr class="text-muted opacity-25">

                    {{-- PERBAIKAN LOGIKA TOMBOL & ROUTE DISINI --}}
                    @auth
                        {{-- Gunakan Route 'cart.add' (POST) --}}
                        <form action="{{ route('cart.add', $menu->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success w-100 rounded-pill fw-bold">
                                <i class="fas fa-plus me-2"></i> Tambah ke Keranjang
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-dark w-100 rounded-pill fw-bold">
                            Login untuk Pesan
                        </a>
                    @endauth

                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <div class="d-inline-block p-4 rounded-circle bg-light mb-3">
                <i class="fas fa-utensils fa-3x text-secondary"></i>
            </div>
            <h4>Menu Belum Tersedia</h4>
            <p class="text-muted">Mohon cek kembali nanti.</p>
        </div>
        @endforelse
    </div>
</div>

@endsection