@extends('layouts.admin')

@section('title', 'Admin Catering Boys')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    /* --- CSS TEMA HIJAU MODERN --- */
    body {
        background-color: #f0fdf4; /* Hijau sangat muda */
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* Warna Utama Text */
    .text-theme { color: #065f46; }
    .text-theme-light { color: #34d399; }

    .card-dashboard {
        border: none;
        border-radius: 24px;
        box-shadow: 0 10px 25px -5px rgba(5, 150, 105, 0.15);
        transition: all 0.3s ease;
        color: white;
        overflow: hidden;
        position: relative;
    }

    .card-dashboard:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 30px -10px rgba(5, 150, 105, 0.3);
    }

    /* --- GRADIENT BACKGROUNDS --- */
    .bg-gradient-emerald { background: linear-gradient(135deg, #34d399 0%, #059669 100%); }
    .bg-gradient-forest { background: linear-gradient(135deg, #10b981 0%, #064e3b 100%); }
    .bg-gradient-lime { background: linear-gradient(135deg, #a3e635 0%, #65a30d 100%); }
    .bg-gradient-teal { background: linear-gradient(135deg, #2dd4bf 0%, #0f766e 100%); }

    /* Icon Background Overlay */
    .icon-bg {
        position: absolute;
        right: -10px;
        bottom: -10px;
        font-size: 5rem;
        opacity: 0.15;
        transform: rotate(-15deg);
        transition: 0.3s;
    }
    .card-dashboard:hover .icon-bg {
        transform: rotate(0deg) scale(1.1);
        opacity: 0.25;
    }

    /* Styling Tabel & Card Putih */
    .table-card, .white-card {
        background: white;
        border-radius: 24px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        border: 1px solid #e2e8f0;
    }

    .table thead th {
        background-color: #f0fdf4;
        color: #047857;
        font-weight: 700;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 2px solid #d1fae5;
        padding: 15px;
    }
    
    .table td {
        padding: 15px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .badge-status {
        padding: 6px 12px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.75rem;
    }
    
    .btn-custom-green {
        background-color: #059669;
        color: white;
        border: none;
        box-shadow: 0 4px 14px 0 rgba(5, 150, 105, 0.39);
    }
    .btn-custom-green:hover {
        background-color: #047857;
        color: white;
        transform: translateY(-2px);
    }
</style>

<div class="container-fluid py-4">
    
    {{-- Header Section --}}
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h4 class="fw-bold text-secondary text-uppercase ls-1 mb-1" style="font-size: 0.9rem; letter-spacing: 2px;">Dashboard</h4>
            <h1 class="fw-bold text-theme mb-0">Admin Catering Boys</h1>
            <p class="text-muted mt-2">Pantau performa bisnis katering Anda hari ini.</p>
        </div>
        <button class="btn btn-custom-green rounded-pill px-4 py-2">
            <i class="fas fa-file-export me-2"></i> Download Laporan
        </button>
    </div>

    {{-- Cards Row --}}
    <div class="row g-4">
        {{-- Card 1: Total Pesanan --}}
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card card-dashboard bg-gradient-emerald p-4 h-100">
                <div class="d-flex flex-column justify-content-between h-100 position-relative z-2">
                    <div>
                        <h6 class="text-white opacity-75 text-uppercase fw-bold mb-2" style="font-size: 0.8rem;">Total Pesanan</h6>
                        <h2 class="fw-bold mb-0 display-5">{{ $totalPesanan ?? 0 }}</h2>
                    </div>
                    <div class="mt-4">
                        <span class="badge bg-white bg-opacity-25 rounded-pill px-3 py-2">
                            <i class="fas fa-arrow-up me-1"></i> Data Masuk
                        </span>
                    </div>
                </div>
                <i class="fas fa-utensils icon-bg"></i>
            </div>
        </div>

        {{-- Card 2: Pesanan Selesai --}}
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card card-dashboard bg-gradient-teal p-4 h-100">
                <div class="d-flex flex-column justify-content-between h-100 position-relative z-2">
                    <div>
                        <h6 class="text-white opacity-75 text-uppercase fw-bold mb-2" style="font-size: 0.8rem;">Pesanan Selesai</h6>
                        <h2 class="fw-bold mb-0 display-5">{{ $pesananSelesai ?? 0 }}</h2>
                    </div>
                    <div class="mt-4">
                        <span class="badge bg-white bg-opacity-25 rounded-pill px-3 py-2">
                            <i class="fas fa-check-circle me-1"></i> Completed
                        </span>
                    </div>
                </div>
                <i class="fas fa-clipboard-check icon-bg"></i>
            </div>
        </div>

        {{-- Card 3: Perlu Konfirmasi --}}
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card card-dashboard bg-gradient-lime p-4 h-100">
                <div class="d-flex flex-column justify-content-between h-100 position-relative z-2">
                    <div>
                        <h6 class="text-white opacity-75 text-uppercase fw-bold mb-2" style="font-size: 0.8rem;">Perlu Konfirmasi</h6>
                        <h2 class="fw-bold mb-0 display-5">{{ $pesananBaru ?? 0 }}</h2>
                    </div>
                    <div class="mt-4">
                        <span class="badge bg-white text-success rounded-pill px-3 py-2 fw-bold">
                            <i class="fas fa-bell me-1"></i> Action Needed
                        </span>
                    </div>
                </div>
                <i class="fas fa-clock icon-bg"></i>
            </div>
        </div>

        {{-- Card 4: Total Pendapatan --}}
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card card-dashboard bg-gradient-forest p-4 h-100">
                <div class="d-flex flex-column justify-content-between h-100 position-relative z-2">
                    <div>
                        <h6 class="text-white opacity-75 text-uppercase fw-bold mb-2" style="font-size: 0.8rem;">Omset Masuk</h6>
                        {{-- FIX: Format angka penuh agar jelas --}}
                        <h3 class="fw-bold mb-0">Rp {{ number_format($pendapatan ?? 0, 0, ',', '.') }}</h3>
                    </div>
                    <div class="mt-4">
                        <small class="text-white opacity-75"><i class="fas fa-wallet me-1"></i> Total Revenue</small>
                    </div>
                </div>
                <i class="fas fa-money-bill-wave icon-bg"></i>
            </div>
        </div>
    </div>

    {{-- Section Statistik & Highlight --}}
    <div class="row mt-4 g-4">
        {{-- Big Card: Saldo Real --}}
        <div class="col-lg-8">
            <div class="card bg-gradient-forest text-white rounded-4 p-5 h-100 border-0 overflow-hidden position-relative">
                <div class="position-relative z-2">
                    <h5 class="opacity-75 text-uppercase ls-1" style="font-size: 0.9rem;">Saldo Pendapatan Real</h5>
                    {{-- FIX: Tampilkan variable pendapatan --}}
                    <h1 class="display-3 fw-bold mt-2">Rp {{ number_format($pendapatan ?? 0, 0, ',', '.') }}</h1>
                    <div class="d-flex align-items-center mt-4">
                        <div class="bg-white bg-opacity-20 rounded-circle p-2 me-3">
                            <i class="fas fa-chart-line text-white"></i>
                        </div>
                        <div>
                            <p class="mb-0 fw-bold text-white">Data Realtime</p>
                            <small class="opacity-75">Berdasarkan pesanan Paid & Completed</small>
                        </div>
                    </div>
                </div>
                {{-- Decorative Circles --}}
                <div style="position: absolute; width: 300px; height: 300px; background: rgba(255,255,255,0.05); border-radius: 50%; top: -100px; right: -50px;"></div>
                <div style="position: absolute; width: 200px; height: 200px; background: rgba(52, 211, 153, 0.2); border-radius: 50%; bottom: -50px; left: 10%;"></div>
            </div>
        </div>

        {{-- Small Card: Quick Stats --}}
        <div class="col-lg-4">
            <div class="white-card h-100 p-4">
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-success bg-opacity-10 p-3 rounded-3 text-success me-3">
                        <i class="fas fa-chart-pie fa-lg"></i>
                    </div>
                    <h5 class="text-theme fw-bold mb-0">Ringkasan Status</h5>
                </div>
                
                <div class="p-3 rounded-3 bg-light mb-3 d-flex justify-content-between align-items-center">
                    <div>
                        <span class="d-block text-muted text-xs">Pesanan Lunas/Proses</span>
                        <span class="fw-bold text-dark fs-5">{{ $pesananSelesai ?? 0 }}</span>
                    </div>
                    <i class="fas fa-check-circle text-success fs-4"></i>
                </div>

                <div class="p-3 rounded-3 bg-light mb-3 d-flex justify-content-between align-items-center">
                    <div>
                        <span class="d-block text-muted text-xs">Menunggu Bayar</span>
                        <span class="fw-bold text-dark fs-5">{{ $pesananBaru ?? 0 }}</span>
                    </div>
                    <i class="fas fa-hourglass-half text-warning fs-4"></i>
                </div>
             </div>
        </div>
    </div>

    {{-- Section Tabel --}}
    <div class="row mt-4">
        <div class="col-lg-12">
            <div class="table-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="fw-bold m-0 text-theme">Aktivitas Pesanan Terbaru</h5>
                        <p class="text-muted small m-0">Daftar pesanan yang baru masuk ke sistem.</p>
                    </div>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-success rounded-pill px-3">Lihat Semua</a>
                </div>
                
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>ID Order</th>
                                <th>Pelanggan</th>
                                <th>Tanggal Pesan</th>
                                <th>Total Tagihan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pesananTerbaru as $pesanan)
                            <tr>
                                <td class="fw-bold text-success">#{{ $pesanan->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center me-3 fw-bold" style="width: 40px; height: 40px;">
                                            {{ substr($pesanan->user->name ?? 'G', 0, 1) }}
                                        </div>
                                        <div>
                                            <span class="d-block fw-bold text-dark">{{ $pesanan->user->name ?? 'Guest' }}</span>
                                            <small class="text-muted">{{ $pesanan->user->role ?? 'Customer' }}</small>
                                        </div>
                                    </div>
                                </td>
                                
                                <td class="text-muted">{{ $pesanan->created_at->format('d M Y') }}</td>
                                
                                <td class="fw-bold text-dark">Rp {{ number_format($pesanan->total_price, 0, ',', '.') }}</td>
                                
                                <td>
                                    @php
                                        $status = strtolower($pesanan->status);
                                        $badgeClass = 'bg-secondary bg-opacity-25 text-secondary';
                                        $iconStatus = 'fa-minus';
                                        $label = $status;

                                        if ($status == 'completed') {
                                            $badgeClass = 'bg-success bg-opacity-25 text-success';
                                            $iconStatus = 'fa-check';
                                            $label = 'Selesai';
                                        } elseif ($status == 'processing') {
                                            $badgeClass = 'bg-primary bg-opacity-25 text-primary';
                                            $iconStatus = 'fa-spinner fa-spin';
                                            $label = 'Diproses';
                                        } elseif ($status == 'paid') {
                                            $badgeClass = 'bg-info bg-opacity-25 text-info';
                                            $iconStatus = 'fa-money-bill';
                                            $label = 'Sudah Bayar';
                                        } elseif ($status == 'unpaid') {
                                            $badgeClass = 'bg-warning bg-opacity-25 text-warning';
                                            $iconStatus = 'fa-clock';
                                            $label = 'Belum Bayar';
                                        } elseif ($status == 'cancelled') {
                                            $badgeClass = 'bg-danger bg-opacity-25 text-danger';
                                            $iconStatus = 'fa-times';
                                            $label = 'Batal';
                                        }
                                    @endphp
                                    
                                    <span class="badge badge-status {{ $badgeClass }}">
                                        <i class="fas {{ $iconStatus }} me-1"></i> {{ ucfirst($label) }}
                                    </span>
                                </td>
                                
                                <td>
                                    <a href="{{ route('admin.orders.show', $pesanan->id) }}" class="btn btn-sm btn-light border rounded-pill text-success hover-shadow">
                                        Detail <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center">
                                        <i class="fas fa-clipboard-list text-muted mb-3" style="font-size: 3rem;"></i>
                                        <h6 class="text-muted">Belum ada pesanan terbaru.</h6>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection