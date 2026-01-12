@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h5 class="mb-0 fw-bold">Pembayaran Online</h5>
                </div>
                <div class="card-body p-4 text-center">

                    <h6 class="text-muted text-uppercase mb-3">Total Tagihan</h6>
                    <h1 class="text-primary fw-bold mb-3">Rp {{ number_format($order->total_price, 0, ',', '.') }}</h1>
                    
                    <div class="alert alert-light border shadow-sm text-start mb-4">
                        <small class="fw-bold">Detail Pesanan:</small>
                        <ul class="mb-0 ps-3 mt-1">
                            <li>ID Pesanan: <strong>#{{ $order->id }}</strong></li>
                            <li>Nama: {{ Auth::user()->name }}</li>
                            <li>Status: <span class="badge bg-warning text-dark">{{ $order->status }}</span></li>
                        </ul>
                    </div>

                    <button id="pay-button" class="btn btn-success btn-lg w-100 shadow fw-bold py-3">
                        <i class="bi bi-credit-card-2-front me-2"></i> Bayar Sekarang
                    </button>

                    <div class="mt-3 text-muted small">
                        Pembayaran aman diproses oleh Midtrans.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" 
        data-client-key="{{ config('midtrans.client_key') }}">
</script>

<script type="text/javascript">
    var payButton = document.getElementById('pay-button');
    
    payButton.addEventListener('click', function () {
        // Trigger snap popup
        window.snap.pay('{{ $order->snap_token }}', {
            onSuccess: function(result){
                /* Transaksi Sukses */
                // Redirect ke halaman sukses/riwayat
                window.location.href = "{{ route('customer.dashboard') }}";
                alert("Pembayaran Berhasil!");
            },
            onPending: function(result){
                /* Menunggu Pembayaran */
                alert("Menunggu pembayaran Anda!");
                window.location.href = "{{ route('customer.dashboard') }}";
            },
            onError: function(result){
                /* Pembayaran Gagal */
                alert("Pembayaran gagal!");
                location.reload();
            },
            onClose: function(){
                /* User tutup popup tanpa bayar */
                alert('Anda menutup popup tanpa menyelesaikan pembayaran');
            }
        });
    });
</script>
@endsection