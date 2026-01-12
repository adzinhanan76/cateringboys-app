@extends('layouts.app')

@section('content')
<div class="container py-5">
    
    {{-- 1. TAMPILKAN ERROR JIKA ADA (PENTING BUAT DEBUG) --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('customer.checkout.store') }}" method="POST">
        @csrf

        <div class="row">
            {{-- KOLOM KIRI: INPUT DATA --}}
            <div class="col-md-7">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold"><i class="fas fa-truck me-2"></i>Informasi Pengiriman</h5>
                    </div>
                    <div class="card-body p-4">
                        
                        {{-- Nama (Readonly) --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Pemesan</label>
                            <input type="text" class="form-control" value="{{ Auth::user()->name }}" readonly>
                        </div>

                        {{-- No HP (Wajib ubah name jadi 'phone') --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">No. WhatsApp / HP Aktif <span class="text-danger">*</span></label>
                            <input type="number" name="phone" class="form-control" placeholder="08123xxxxx" required>
                        </div>

                        {{-- Metode Pengiriman (Wajib ubah name jadi 'delivery_method') --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">Metode Pengiriman <span class="text-danger">*</span></label>
                            <div class="d-flex gap-3">
                                {{-- Pilihan Ambil Sendiri --}}
                                <div class="form-check card p-3 flex-fill text-center hover-shadow" style="cursor: pointer;" onclick="pilihMetode('pickup')">
                                    <input class="form-check-input float-none mb-2" type="radio" name="delivery_method" id="pickup" value="pickup" checked>
                                    <label class="form-check-label d-block fw-bold" for="pickup">
                                        <i class="fas fa-store fa-lg mb-1 d-block text-primary"></i> Ambil Sendiri
                                    </label>
                                </div>
                                {{-- Pilihan Delivery --}}
                                <div class="form-check card p-3 flex-fill text-center hover-shadow" style="cursor: pointer;" onclick="pilihMetode('delivery')">
                                    <input class="form-check-input float-none mb-2" type="radio" name="delivery_method" id="delivery" value="delivery">
                                    <label class="form-check-label d-block fw-bold" for="delivery">
                                        <i class="fas fa-motorcycle fa-lg mb-1 d-block text-success"></i> Diantar (Delivery)
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- Alamat (Wajib ubah name jadi 'address') --}}
                        <div class="mb-3 d-none" id="formAlamat">
                            <label class="form-label fw-bold">Alamat Lengkap Pengiriman <span class="text-danger">*</span></label>
                            <textarea name="address" class="form-control" rows="3" placeholder="Nama Jalan, No. Rumah, RT/RW, Patokan..."></textarea>
                            <div class="alert alert-info mt-2 py-2 small">
                                <i class="fas fa-info-circle me-1"></i> Ongkir dihitung manual.
                            </div>
                        </div>

                        {{-- Catatan (Ubah name jadi 'note') --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold">Catatan Pesanan (Opsional)</label>
                            <textarea name="note" class="form-control" rows="2" placeholder="Contoh: Jangan terlalu pedas..."></textarea>
                        </div>

                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: RINGKASAN --}}
            <div class="col-md-5">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">Ringkasan Pesanan</h5>
                    </div>
                    <div class="card-body p-4">
                        <ul class="list-group list-group-flush mb-3">
                            {{-- Variable Total --}}
                            @php $total = 0; @endphp
                            
                            @foreach($carts as $cart)
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    {{-- Pastikan nama kolom DB sesuai: name atau nama_menu --}}
                                    <h6 class="mb-0">{{ $cart->menu->name ?? $cart->menu->nama_menu }}</h6> 
                                    <small class="text-muted">
                                        {{ $cart->quantity ?? $cart->jumlah }} x 
                                        Rp {{ number_format($cart->menu->price ?? $cart->menu->harga, 0, ',', '.') }}
                                    </small>
                                </div>
                                <span>
                                    Rp {{ number_format(($cart->quantity ?? $cart->jumlah) * ($cart->menu->price ?? $cart->menu->harga), 0, ',', '.') }}
                                </span>
                            </li>
                            {{-- Menjumlahkan Total --}}
                            @php 
                                $harga = $cart->menu->price ?? $cart->menu->harga;
                                $qty = $cart->quantity ?? $cart->jumlah;
                                $total += ($harga * $qty); 
                            @endphp
                            @endforeach
                        </ul>
                        
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="fw-bold h5">Total Pembayaran</span>
                            <span class="fw-bold h5 text-primary">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>

                        {{-- Tombol Submit --}}
                        <button type="submit" class="btn btn-success w-100 py-3 fw-bold rounded-pill shadow">
    <i class="fas fa-check-circle me-2"></i> Lanjut ke Pembayaran
</button>
                    </div>
                </div>
            </div>
        </div>
    </form> 
</div>

<script>
    function pilihMetode(metode) {
        // Aktifkan Radio Button
        document.getElementById(metode).checked = true;
        
        const formAlamat = document.getElementById('formAlamat');
        const inputAlamat = document.querySelector('textarea[name="address"]');

        if (metode === 'delivery') {
            formAlamat.classList.remove('d-none');
            inputAlamat.required = true; // Wajib diisi kalau delivery
        } else {
            formAlamat.classList.add('d-none');
            inputAlamat.required = false; // Tidak wajib kalau pickup
            inputAlamat.value = ''; // Kosongkan biar bersih
        }
    }
</script>

{{-- Tambahan CSS kecil untuk efek hover --}}
<style>
    .hover-shadow:hover {
        background-color: #f8f9fa;
        border-color: #198754 !important;
    }
</style>
@endsection