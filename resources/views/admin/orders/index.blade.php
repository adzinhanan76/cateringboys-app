@extends('layouts.admin')

@section('content')
<div class="container py-5">
    <h3 class="fw-bold mb-4"><i class="fas fa-history me-2"></i>Riwayat Pesanan Masuk</h3>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            @if($orders->isEmpty())
                <div class="p-5 text-center">
                    <img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png" alt="Empty" style="width: 100px; opacity: 0.5;">
                    <p class="mt-3 text-muted">Belum ada pesanan masuk.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="p-3">No. Pesanan</th>
                                <th>Pemesan</th>
                                <th>Tanggal</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr>
                                <td class="p-3 fw-bold text-primary">
                                    ORD-{{ $order->id }}
                                </td>
                                <td>{{ $order->user->name ?? 'Guest' }}</td>
                                <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                                
                                {{-- PERBAIKAN: Menggunakan total_price --}}
                                <td class="fw-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                
                                <td>
                                    @if($order->status == 'unpaid')
                                        <span class="badge bg-warning text-dark">Belum Bayar</span>
                                    @elseif($order->status == 'paid')
                                        <span class="badge bg-info">Sudah Bayar</span>
                                    @elseif($order->status == 'processing')
                                        <span class="badge bg-primary">Sedang Dimasak</span>
                                    @elseif($order->status == 'completed')
                                        <span class="badge bg-success">Selesai</span>
                                    @elseif($order->status == 'cancelled')
                                        <span class="badge bg-danger">Dibatalkan</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($order->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    {{-- PERBAIKAN: Route diarahkan ke admin.orders.show --}}
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        Detail
                                    </a>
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
@endsection