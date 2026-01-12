@extends('layouts.app')

@section('content')

<style>
    /* Header Gradient Simpel */
    .history-header {
        background: linear-gradient(to right, #198754, #28a745); /* Hijau Segar */
        padding: 60px 0;
        color: white;
        margin-bottom: 40px;
        text-align: center;
    }

    /* Card Container Utama */
    .card-history {
        border: none;
        border-radius: 15px;
        box-shadow: 0 0 20px rgba(0,0,0,0.05);
        background: white;
        overflow: hidden;
    }

    /* Styling Tabel */
    .table-custom thead th {
        background-color: #f8f9fa;
        color: #6c757d;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        padding: 15px;
        border-bottom: 2px solid #e9ecef;
    }
    .table-custom tbody td {
        padding: 20px 15px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
    }
    .table-custom tr:last-child td {
        border-bottom: none;
    }
    .table-custom tr:hover {
        background-color: #fcfcfc;
    }

    /* Badges */
    .badge-status {
        font-size: 0.75rem;
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: 500;
        letter-spacing: 0.5px;
    }

    /* Tombol Aksi */
    .btn-action {
        width: 35px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.2s;
    }
    .btn-action:hover {
        transform: translateY(-2px);
    }
</style>

{{-- === HEADER SIMPEL === --}}
<div class="history-header">
    <div class="container">
        <h2 class="fw-bold mb-1">Riwayat Pesanan</h2>
        <p class="mb-0 opacity-75">Halo, <strong>{{ Auth::user()->name }}</strong>! Berikut daftar pesanan katering Anda.</p>
    </div>
</div>

<div class="container pb-5" style="margin-top: -60px;">
    
    <div class="card card-history">
        {{-- Toolbar Atas --}}
        <div class="card-header bg-white p-4 border-0 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h5 class="fw-bold text-success mb-0"><i class="fas fa-list-ul me-2"></i> Daftar Transaksi</h5>
            </div>
            <div>
                <a href="{{ route('menu.index') }}" class="btn btn-success rounded-pill px-4 shadow-sm fw-bold">
                    <i class="fas fa-plus me-2"></i> Buat Pesanan Baru
                </a>
            </div>
        </div>

        <div class="card-body p-0">
            @if($pesanans->isEmpty())
                {{-- Tampilan Kosong --}}
                <div class="text-center py-5 my-5">
                    <div class="mb-4">
                        <i class="fas fa-clipboard-list fa-4x text-light"></i>
                    </div>
                    <h4 class="text-muted fw-bold">Belum Ada Pesanan</h4>
                    <p class="text-muted text-center mx-auto" style="max-width: 400px;">
                        Anda belum memiliki riwayat pesanan. Yuk, pilih menu favorit Anda sekarang!
                    </p>
                    <a href="{{ route('menu.index') }}" class="btn btn-outline-success rounded-pill px-4 mt-3">
                        Lihat Menu
                    </a>
                </div>
            @else
                {{-- Tabel Data Full Width --}}
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">ID Pesanan</th>
                                <th>Tanggal Acara</th>
                                <th>Total Tagihan</th>
                                <th>Status Pembayaran</th>
                                <th>Status Pesanan</th>
                                <th class="text-end pe-4">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pesanans as $pesanan)
                            @php
                                $bayar = \App\Models\Pembayaran::where('pesanan_id', $pesanan->id)->latest()->first();
                                $isLunas = $bayar && $bayar->status_pembayaran == 'lunas';
                            @endphp
                            <tr>
                                {{-- ID --}}
                                <td class="ps-4 fw-bold text-dark">#{{ $pesanan->id }}</td>
                                
                                {{-- Tanggal --}}
                                <td class="text-secondary">
                                    <i class="far fa-calendar-alt me-1 text-muted"></i> 
                                    {{ \Carbon\Carbon::parse($pesanan->tanggal_acara)->translatedFormat('d M Y') }}
                                </td>

                                {{-- Total Harga --}}
                                <td class="fw-bold text-dark">
                                    Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                                </td>

                                {{-- Status Bayar --}}
                                <td>
                                    @if($isLunas)
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success badge-status">
                                            <i class="fas fa-check-circle me-1"></i> LUNAS
                                        </span>
                                    @else
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger badge-status">
                                            <i class="fas fa-clock me-1"></i> BELUM LUNAS
                                        </span>
                                    @endif
                                </td>

                                {{-- Status Pesanan --}}
                                <td>
                                    @if($pesanan->status_pesanan == 'menunggu_konfirmasi')
                                        <span class="badge bg-warning text-dark badge-status">Menunggu Konfirmasi</span>
                                    @elseif($pesanan->status_pesanan == 'diproses')
                                        <span class="badge bg-info text-white badge-status">Sedang Diproses</span>
                                    @elseif($pesanan->status_pesanan == 'selesai')
                                        <span class="badge bg-success badge-status">Selesai</span>
                                    @else
                                        <span class="badge bg-secondary badge-status">{{ ucfirst($pesanan->status_pesanan) }}</span>
                                    @endif
                                </td>

                                {{-- Tombol Aksi --}}
                                <td class="text-end pe-4">
                                    {{-- Tombol Detail --}}
                                    <a href="{{ route('pesanan.show', $pesanan->id) }}" 
                                       class="btn-action bg-light text-primary border me-1" 
                                       data-bs-toggle="tooltip" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    {{-- Tombol Bayar (Hanya jika belum lunas) --}}
                                    @if(!$isLunas)
                                        <a href="{{ route('pembayaran.create', $pesanan->id) }}" 
                                           class="btn btn-warning btn-sm rounded-pill fw-bold text-white px-3 py-1 shadow-sm" 
                                           style="font-size: 0.8rem;">
                                            <i class="fas fa-wallet me-1"></i> Bayar
                                        </a>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
        
        {{-- Footer Card (Opsional untuk Paging) --}}
        <div class="card-footer bg-white border-0 py-3">
             {{-- Jika ada pagination, letakkan di sini --}}
        </div>
    </div>
</div>

@endsection