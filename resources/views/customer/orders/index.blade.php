@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h4 class="mb-0">Riwayat Pesanan Saya</h4>
                </div>
                <div class="card-body">
                    
                    @if($orders->isEmpty())
                        <div class="text-center py-5">
                            <h3 class="text-muted">Belum ada pesanan</h3>
                            <p>Yuk pesan katering favoritmu sekarang!</p>
                            <a href="{{ route('menu.index') }}" class="btn btn-primary mt-3">Lihat Menu</a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>No. Order</th>
                                        <th>Tanggal</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orders as $order)
                                    <tr>
                                        <td>#{{ $order->id }}</td>
                                        <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                                        <td class="fw-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                        <td>
                                            @if($order->status == 'unpaid')
                                                <span class="badge bg-danger">Belum Bayar</span>
                                            @elseif($order->status == 'paid')
                                                <span class="badge bg-success">Lunas</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($order->status) }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('customer.orders.show', $order->id) }}" class="btn btn-sm btn-info text-white">Detail</a>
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