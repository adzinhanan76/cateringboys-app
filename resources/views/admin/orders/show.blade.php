@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    {{-- HEADER & TOMBOL KEMBALI --}}
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('admin.orders.index') }}" class="btn btn-light rounded-circle me-3 shadow-sm text-secondary">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <h3 class="fw-bold text-dark m-0">Detail Pesanan #{{ $order->id }}</h3>
            <span class="text-muted small">Dibuat pada: {{ $order->created_at->format('d M Y, H:i') }}</span>
        </div>
    </div>

    {{-- ALERT NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4 rounded-3">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        </div>
    @endif

    <div class="row">
        {{-- ================= KOLOM KIRI: INFO DETAIL & MENU ================= --}}
        <div class="col-lg-8">
            
            {{-- 1. KARTU INFORMASI PENGIRIMAN --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="fw-bold m-0 text-primary"><i class="fas fa-map-marker-alt me-2"></i>Informasi Pengiriman</h5>
                </div>
                <div class="card-body border-top">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small d-block text-uppercase fw-bold">Metode Pengiriman</label>
                            {{-- PERBAIKAN: delivery_method --}}
                            @if($order->delivery_method == 'delivery')
                                <span class="badge bg-info text-dark rounded-pill px-3"><i class="fas fa-motorcycle me-1"></i> Diantar (Delivery)</span>
                            @else
                                <span class="badge bg-secondary rounded-pill px-3"><i class="fas fa-store me-1"></i> Ambil Sendiri (Pickup)</span>
                            @endif
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small d-block text-uppercase fw-bold">Nama Pemesan</label>
                            <span class="fw-bold fs-5">{{ $order->user->name ?? 'User Tidak Ditemukan' }}</span>
                            <br>
                            <span class="small text-muted"><i class="fab fa-whatsapp me-1"></i> {{ $order->phone ?? '-' }}</span>
                        </div>
                        <div class="col-12">
                            <label class="text-muted small d-block text-uppercase fw-bold">Alamat / Lokasi</label>
                            <div class="p-3 bg-light rounded-3 border">
                                {{-- PERBAIKAN: address --}}
                                {{ $order->address ?? 'Pelanggan memilih Ambil Sendiri di Toko.' }}
                            </div>
                        </div>
                        
                        {{-- PERBAIKAN: note --}}
                        @if($order->note)
                        <div class="col-12 mt-3">
                            <label class="text-muted small d-block text-uppercase fw-bold">Catatan Pesanan</label>
                            <div class="alert alert-warning border-0 mb-0 py-2">
                                <i class="fas fa-sticky-note me-1"></i> {{ $order->note }}
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- 2. KARTU DAFTAR MENU YANG DIPESAN --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="fw-bold m-0 text-primary"><i class="fas fa-utensils me-2"></i>Rincian Menu</h5>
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
                                {{-- PERBAIKAN: orderItems --}}
                                @forelse($order->orderItems as $item)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            {{-- PERBAIKAN: $item->menu->name --}}
                                            <span class="fw-bold text-dark">{{ $item->menu->name ?? 'Menu Terhapus' }}</span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark border px-3">{{ $item->quantity }}x</span>
                                    </td>
                                    <td class="text-end pe-4 fw-bold">
                                        {{-- PERBAIKAN: price --}}
                                        Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">Data item tidak ditemukan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-light">
                                <tr>
                                    <td colspan="2" class="text-end fw-bold py-3 text-uppercase small text-muted">Total Pembayaran</td>
                                    <td class="text-end pe-4 py-3 fw-bold text-success fs-4">
                                        {{-- PERBAIKAN: total_price --}}
                                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= KOLOM KANAN: AKSI ================= --}}
        <div class="col-lg-4">
            
            {{-- 3. FORM UBAH STATUS --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                <div class="card-header bg-dark text-white py-3 border-0">
                    <h6 class="fw-bold m-0 text-uppercase"><i class="fas fa-cog me-2"></i>Update Status</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                        @csrf 
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Status Pesanan Saat Ini</label>
                            <select name="status" class="form-select border-primary shadow-none fw-bold" style="cursor: pointer;">
                                <option value="unpaid" {{ $order->status == 'unpaid' ? 'selected' : '' }}>Unpaid (Belum Bayar)</option>
                                <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Paid (Sudah Dibayar)</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing (Sedang Dimasak)</option>
                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed (Selesai/Diantar)</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled (Dibatalkan)</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow-sm">
                            <i class="fas fa-save me-1"></i> Simpan Status
                        </button>
                    </form>
                </div>
            </div>

            {{-- 4. INFO PEMBAYARAN (MIDTRANS) --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-success text-white py-3 border-0">
                    <h6 class="fw-bold m-0 text-uppercase"><i class="fas fa-receipt me-2"></i>Status Pembayaran</h6>
                </div>
                <div class="card-body text-center py-4">
                    <div class="mb-3">
                        <i class="fas fa-wallet fa-3x text-success opacity-50"></i>
                    </div>
                    
                    <h5 class="fw-bold">Via Midtrans / QRIS</h5>
                    
                    <div class="mt-3">
                        @if($order->status == 'paid' || $order->status == 'processing' || $order->status == 'completed')
                            <span class="badge bg-success fs-6 px-4 py-2">LUNAS / PAID</span>
                        @elseif($order->status == 'unpaid')
                            <span class="badge bg-warning text-dark fs-6 px-4 py-2">BELUM DIBAYAR</span>
                        @else
                            <span class="badge bg-secondary fs-6 px-4 py-2">{{ strtoupper($order->status) }}</span>
                        @endif
                    </div>
                    
                    <p class="text-muted small mt-3">
                        Status pembayaran diperbarui otomatis oleh sistem Midtrans.
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection