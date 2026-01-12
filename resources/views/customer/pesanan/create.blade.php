@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-success text-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-clipboard-check me-2"></i> Konfirmasi Pesanan</h5>
                </div>
                <div class="card-body p-4">
                    
                    {{-- Tampilkan Error Validasi (Penting untuk debugging) --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <h6 class="fw-bold mb-3">Ringkasan Menu:</h6>
                    <ul class="list-group mb-4 shadow-sm">
                        @php $total = 0; @endphp
                        @if(session('cart'))
                            @foreach(session('cart') as $id => $details)
                                @php $subtotal = $details['price'] * $details['quantity']; $total += $subtotal; @endphp
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="fw-bold">{{ $details['name'] }}</span>
                                        <small class="text-muted d-block">{{ $details['quantity'] }} porsi x Rp {{ number_format($details['price']) }}</small>
                                    </div>
                                    <span class="fw-bold">Rp {{ number_format($subtotal) }}</span>
                                </li>
                            @endforeach
                        @else
                            <li class="list-group-item text-center text-danger">Keranjang Kosong</li>
                        @endif

                        <li class="list-group-item bg-light d-flex justify-content-between">
                            <span class="fw-bold text-uppercase">Total Akhir</span>
                            <span class="fw-bold text-success fs-5">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </li>
                    </ul>

                    <form action="{{ route('customer.pesanan.store') }}" method="POST">
                        @csrf
                        
                        {{-- PERBAIKAN 1: Tambahkan Input Hidden Total Harga --}}
                        <input type="hidden" name="total_harga" value="{{ $total }}">

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Pemesan</label>
                            {{-- PERBAIKAN 2: Ubah 'name' jadi 'nama' (sesuai DB) dan tambahkan attribute name="nama_pemesan" --}}
                            <input type="text" name="nama_pemesan" class="form-control bg-light" value="{{ Auth::user()->nama }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="tanggal_acara" class="form-label fw-bold">Tanggal Acara <span class="text-danger">*</span></label>
                            {{-- Minimal tanggal hari ini + 1 hari --}}
                            <input type="date" name="tanggal_acara" class="form-control" required min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                            <small class="text-muted">Pemesanan minimal H-1 acara.</small>
                        </div>

                        <div class="mb-3">
                            <label for="alamat_pengiriman" class="form-label fw-bold">Alamat Lengkap Pengiriman <span class="text-danger">*</span></label>
                            <textarea name="alamat_pengiriman" class="form-control" rows="3" placeholder="Jalan, Nomor Rumah, Kelurahan, Kecamatan..." required></textarea>
                        </div>

                        <div class="mb-4">
                            <label for="catatan" class="form-label fw-bold">Catatan Tambahan (Opsional)</label>
                            <textarea name="catatan" class="form-control" rows="2" placeholder="Contoh: Jangan terlalu pedas, minta sendok plastik, dll."></textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg shadow rounded-pill">
                                <i class="fas fa-check-circle me-2"></i> Buat Pesanan Sekarang
                            </button>
                            <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary rounded-pill">Kembali ke Keranjang</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection