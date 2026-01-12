@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Detail Pesanan #{{ $order->id }}</h4>
                    <a href="{{ route('customer.dashboard') }}" class="btn btn-sm btn-outline-secondary">&laquo; Kembali</a>
                </div>
                <div class="card-body">
                    
                    <div class="mb-4 border-bottom pb-3">
                        <h5 class="fw-bold">Informasi Pengiriman</h5>
                        <p class="mb-1"><strong>Nama:</strong> {{ $order->name }}</p>
                        <p class="mb-1"><strong>No HP:</strong> {{ $order->phone }}</p>
                        <p class="mb-1"><strong>Alamat:</strong> {{ $order->address ?? '-' }}</p>
                        <p class="mb-1"><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
                    </div>

                    <h5 class="fw-bold mb-3">Item Pesanan</h5>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Menu</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->orderItems as $item)
                            <tr>
                                <td>{{ $item->menu->name ?? 'Menu dihapus' }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="text-end fw-bold">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end fw-bold fs-5">Total Bayar:</td>
                                <td class="text-end fw-bold fs-5">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>

                    @if($order->status == 'unpaid')
                    <div class="mt-4 text-end">
                        <button class="btn btn-success btn-lg">
                            Bayar Sekarang
                        </button>
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>
@endsection