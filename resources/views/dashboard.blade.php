@extends('layouts.app')

@section('content')

<style>
    /* Tombol Bayar (Emas ke Orange) */
    .btn-gradient-gold {
        background: linear-gradient(45deg, #FFD700, #FF8C00);
        color: white;
        border: none;
        box-shadow: 0 4px 15px rgba(255, 140, 0, 0.3);
        transition: transform 0.2s;
    }
    .btn-gradient-gold:hover {
        background: linear-gradient(45deg, #FF8C00, #FFD700);
        color: white;
        transform: translateY(-2px);
    }

    /* Tombol Detail (Biru Laut ke Cyan) */
    .btn-gradient-blue {
        background: linear-gradient(45deg, #0093E9, #80D0C7);
        color: white;
        border: none;
        box-shadow: 0 4px 15px rgba(0, 147, 233, 0.3);
        transition: transform 0.2s;
    }
    .btn-gradient-blue:hover {
        background: linear-gradient(45deg, #80D0C7, #0093E9);
        color: white;
        transform: translateY(-2px);
    }

    /* Tombol Cancel (Merah ke Pink) */
    .btn-gradient-red {
        background: linear-gradient(45deg, #FF416C, #FF4B2B);
        color: white;
        border: none;
    }
    .btn-gradient-red:hover {
        background: linear-gradient(45deg, #FF4B2B, #FF416C);
        color: white;
    }
    
    /* Card Styling */
    .card-dashboard {
        border-radius: 15px;
        border: none;
        background: #fff;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }
</style>

<div class="container py-5">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card card-dashboard text-center py-5 h-100">
                <div class="card-body">
                    <div class="mb-3 position-relative d-inline-block">
                        <div class="rounded-circle shadow-lg d-flex align-items-center justify-content-center mx-auto" 
                             style="width: 100px; height: 100px; background: linear-gradient(135deg, #11998e, #38ef7d); color: white; font-size: 2.5rem;">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                    <h4 class="fw-bold mb-0">{{ Auth::user()->name }}</h4>
                    <p class="text-muted">{{ Auth::user()->email }}</p>
                    <hr class="my-4 w-50 mx-auto">
                    
                    <div class="d-grid gap-2 px-3">
                        <a href="{{ route('home') }}" class="btn btn-outline-success rounded-pill">
                            <i class="fas fa-home me-2"></i> Kembali ke Beranda
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger rounded-pill w-100">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card card-dashboard h-100">
                <div class="card-header bg-white border-0 py-4 px-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="fw-bold m-0 text-success"><i class="fas fa-receipt me-2"></i> Riwayat Pesanan</h4>
                        <a href="{{ route('menu.index') }}" class="btn btn-success btn-sm rounded-pill px-3">
                            <i class="fas fa-plus me-1"></i> Pesan Lagi
                        </a>
                    </div>
                </div>
                
                <div class="card-body px-4">
                    @if($pesanans->isEmpty())
                        <div class="text-center py-5">
                            <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" alt="No Data" style="width: 120px; opacity: 0.6;">
                            <h5 class="mt-3 text-muted">Belum ada pesanan</h5>
                            <p class="text-muted small">Yuk, mulai pesan catering favoritmu sekarang!</p>
                            <a href="{{ route('menu.index') }}" class="btn btn-gradient-gold rounded-pill px-4 mt-2">Lihat Menu</a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle" style="border-collapse: separate; border-spacing: 0 10px;">
                                <thead class="bg-light text-muted small text-uppercase">
                                    <tr>
                                        <th class="border-0">ID & Tanggal</th>
                                        <th class="border-0">Total</th>
                                        <th class="border-0">Status</th>
                                        <th class="border-0 text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pesanans as $pesanan)
                                    <tr class="shadow-sm rounded bg-white">
                                        <td class="border-0 py-3 ps-3 rounded-start">
                                            <div class="d-flex flex-column">
                                                <span class="fw-bold text-dark">#ORD-{{ $pesanan->id }}</span>
                                                <span class="text-muted small">
                                                    <i class="far fa-calendar-alt me-1"></i> 
                                                    {{ \Carbon\Carbon::parse($pesanan->tanggal_acara)->translatedFormat('d M Y') }}
                                                </span>
                                            </div>
                                        </td>

                                        <td class="border-0 fw-bold text-dark">
                                            Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                                        </td>

                                        <td class="border-0">
                                            @if($pesanan->status_pesanan == 'menunggu_konfirmasi')
                                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Menunggu</span>
                                            @elseif($pesanan->status_pesanan == 'diproses')
                                                <span class="badge bg-info text-white px-3 py-2 rounded-pill">Diproses</span>
                                            @elseif($pesanan->status_pesanan == 'selesai')
                                                <span class="badge bg-success px-3 py-2 rounded-pill">Selesai</span>
                                            @else
                                                <span class="badge bg-secondary px-3 py-2 rounded-pill">{{ $pesanan->status_pesanan }}</span>
                                            @endif

                                            @php
                                                $bayar = \App\Models\Pembayaran::where('pesanan_id', $pesanan->id)->latest()->first();
                                                $isLunas = $bayar && $bayar->status_pembayaran == 'lunas';
                                            @endphp
                                            
                                            <div class="mt-1 small">
                                                @if($isLunas)
                                                    <span class="text-success fw-bold"><i class="fas fa-check-circle"></i> Lunas</span>
                                                @else
                                                    <span class="text-danger fw-bold"><i class="fas fa-exclamation-circle"></i> Belum Lunas</span>
                                                @endif
                                            </div>
                                        </td>

                                        <td class="border-0 text-end pe-3 rounded-end">
                                            <div class="d-flex justify-content-end gap-2">
                                                <a href="{{ route('pesanan.show', $pesanan->id) }}" 
                                                   class="btn btn-gradient-blue btn-sm rounded-pill px-3" 
                                                   title="Lihat Detail">
                                                    <i class="fas fa-eye"></i> Detail
                                                </a>

                                                @if(!$isLunas)
                                                <a href="{{ route('pembayaran.create', $pesanan->id) }}" 
                                                   class="btn btn-gradient-gold btn-sm rounded-pill px-3"
                                                   title="Bayar Sekarang">
                                                    <i class="fas fa-wallet"></i> Bayar
                                                </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection