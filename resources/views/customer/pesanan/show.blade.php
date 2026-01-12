@extends('layouts.app') {{-- Gunakan layout Customer/App --}}

@section('content')
<div class="container py-5">
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('customer.pesanan.index') }}" class="btn btn-light rounded-circle me-3 shadow-sm text-secondary">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h3 class="fw-bold text-dark m-0">Detail Pesanan #{{ $pesanan->id }}</h3>
    </div>

    <div class="row">
        {{-- Kolom Kiri: Info & Menu --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="fw-bold m-0 text-primary"><i class="fas fa-info-circle me-2"></i>Status Pesanan</h5>
                </div>
                <div class="card-body border-top">
                    <div class="alert alert-light border d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted d-block text-uppercase fw-bold">Status Saat Ini</small>
                            <span class="fs-5 fw-bold text-dark">{{ $pesanan->status }}</span> 
                            {{-- Sesuaikan nama kolom status di DB (status / status_pesanan) --}}
                        </div>
                        <div>
                             @if($pesanan->status == 'Menunggu Pembayaran')
                                <span class="badge bg-warning text-dark">Perlu Dibayar</span>
                            @elseif($pesanan->status == 'Selesai')
                                <span class="badge bg-success">Selesai</span>
                            @else
                                <span class="badge bg-info">{{ $pesanan->status }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="fw-bold m-0 text-primary"><i class="fas fa-utensils me-2"></i>Daftar Pesanan Menu</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="bg-light text-secondary">
                                <tr>
                                    <th class="ps-4">Menu</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-end pe-4">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pesanan->detailPesanan as $item)
                                <tr>
                                    <td class="ps-4">
                                        <span class="fw-bold text-dark">{{ $item->menu->nama_menu ?? 'Menu Terhapus' }}</span>
                                    </td>
                                    <td class="text-center">{{ $item->jumlah }}x</td>
                                    <td class="text-end pe-4 fw-bold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">Data item tidak ditemukan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-light">
                                <tr>
                                    <td colspan="2" class="text-end fw-bold py-3 text-uppercase">Total Pembayaran</td>
                                    <td class="text-end pe-4 py-3 fw-bold text-success fs-5">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Aksi Pembayaran (Khusus Customer) --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                <div class="card-header bg-dark text-white py-3 border-0">
                    <h5 class="fw-bold m-0 small text-uppercase">Pembayaran</h5>
                </div>
                <div class="card-body text-center">
                    @if($pesanan->status == 'Menunggu Pembayaran' && !$pesanan->bukti_bayar)
                        <p class="text-muted small mb-3">Silakan lakukan pembayaran dan upload bukti transfer agar pesanan diproses.</p>
                        <a href="{{ route('customer.pembayaran.create', $pesanan->id) }}" class="btn btn-primary w-100 rounded-pill fw-bold">
                            <i class="fas fa-upload me-1"></i> Upload Bukti Bayar
                        </a>
                    @elseif($pesanan->bukti_bayar)
                        <div class="alert alert-success border-0 small mb-0">
                            <i class="fas fa-check-circle me-1"></i> Bukti bayar telah dikirim. Menunggu konfirmasi Admin.
                        </div>
                    @else
                        <p class="text-muted small">Tidak ada tagihan aktif.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection