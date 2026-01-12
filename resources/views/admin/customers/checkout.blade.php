@extends('layouts.app')

@section('content')
<div class="container py-5">
    
    <form action="{{ route('customer.checkout.store') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-7">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Informasi Pengiriman</h5>
                    </div>
                    <div class="card-body">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Pemesan</label>
                            <input type="text" class="form-control bg-light" value="{{ Auth::user()->name }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">No. WhatsApp / HP Aktif <span class="text-danger">*</span></label>
                            <input type="number" name="phone" class="form-control" placeholder="08123xxxxx" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Metode Pengiriman <span class="text-danger">*</span></label>
                            <div class="d-flex gap-3">
                                <div class="form-check border p-3 rounded w-50">
                                    <input class="form-check-input" type="radio" name="delivery_method" id="pickup" value="pickup" checked>
                                    <label class="form-check-label w-100 fw-bold" for="pickup">
                                        🏪 Ambil Sendiri
                                    </label>
                                </div>
                                <div class="form-check border p-3 rounded w-50">
                                    <input class="form-check-input" type="radio" name="delivery_method" id="delivery" value="delivery">
                                    <label class="form-check-label w-100 fw-bold" for="delivery">
                                        🛵 Diantar (Delivery)
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Alamat Lengkap (Jika Delivery)</label>
                            <textarea name="address" class="form-control" rows="2" placeholder="Jalan, Nomor Rumah..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Catatan (Opsional)</label>
                            <textarea name="note" class="form-control" rows="2"></textarea>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Ringkasan Pesanan</h5>
                    </div>
                    <div class="card-body">
                        @foreach($carts as $cart)
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ $cart->menu->name }} (x{{ $cart->quantity }})</span>
                            <span class="fw-bold">Rp {{ number_format($cart->menu->price * $cart->quantity, 0, ',', '.') }}</span>
                        </div>
                        @endforeach
                        <hr>
                        <div class="d-flex justify-content-between mt-3">
                            <h5 class="fw-bold">Total</h5>
                            <h5 class="fw-bold text-primary">Rp {{ number_format($total, 0, ',', '.') }}</h5>
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-3 mt-4 fw-bold shadow">
                            Buat Pesanan Sekarang
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection