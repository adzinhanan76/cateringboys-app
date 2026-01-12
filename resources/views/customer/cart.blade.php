@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">Keranjang Belanja</h2>

    {{-- UBAH LOGIKA: Cek apakah variabel $carts ada isinya --}}
    @if($carts && $carts->count() > 0)
        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 mb-3">
                    <div class="card-body p-0">
                        <table class="table align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Menu</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0; @endphp
                                
                                {{-- UBAH LOOP: Iterasi object Database --}}
                                @foreach($carts as $cart)
                                    @php 
                                        $subtotal = $cart->menu->harga * $cart->jumlah;
                                        $total += $subtotal; 
                                    @endphp
                                    <tr>
                                        {{-- NAMA MENU (Ambil dari relasi menu) --}}
                                        <td class="ps-4 fw-bold">
                                            {{ $cart->menu->nama_menu }}
                                        </td>
                                        
                                        {{-- HARGA SATUAN --}}
                                        <td>Rp {{ number_format($cart->menu->harga, 0, ',', '.') }}</td>
                                        
                                        {{-- INPUT JUMLAH --}}
                                        <td>
                                            <form action="{{ route('cart.update') }}" method="POST" class="d-flex align-items-center gap-2">
                                                @csrf 
                                                @method('PATCH')
                                                {{-- ID yang dikirim adalah ID Cart (bukan ID Menu) --}}
                                                <input type="hidden" name="id" value="{{ $cart->id }}">
                                                
                                                <input type="number" name="quantity" value="{{ $cart->jumlah }}" 
                                                       class="form-control form-control-sm text-center" style="width: 70px;" min="1">
                                                
                                                <button type="submit" class="btn btn-sm btn-light border" title="Update Jumlah">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        </td>
                                        
                                        {{-- SUBTOTAL PER ITEM --}}
                                        <td class="fw-bold">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                        
                                        {{-- TOMBOL HAPUS --}}
                                        <td>
                                            <form action="{{ route('cart.remove') }}" method="POST">
                                                @csrf 
                                                @method('DELETE')
                                                <input type="hidden" name="id" value="{{ $cart->id }}">
                                                <button class="btn text-danger" title="Hapus Item">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- RINGKASAN --}}
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 rounded-4 p-4">
                    <h5 class="fw-bold">Ringkasan</h5>
                    <h3 class="fw-bold text-success my-3">Rp {{ number_format($total, 0, ',', '.') }}</h3>
                    
                    {{-- TOMBOL LANJUT KE CHECKOUT (Pastikan Route Benar) --}}
                    <a href="{{ route('customer.checkout') }}" class="btn btn-success w-100 py-3 fw-bold rounded-pill">
                        Lanjut ke Checkout <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    @else
        {{-- TAMPILAN JIKA KERANJANG KOSONG --}}
        <div class="text-center py-5">
            <div class="mb-3">
                <i class="fas fa-shopping-basket fa-4x text-muted"></i>
            </div>
            <h3>Keranjang Kosong</h3>
            <p class="text-muted">Anda belum memilih menu apapun.</p>
            <a href="{{ route('menu.index') }}" class="btn btn-primary mt-3 px-4 rounded-pill">
                <i class="fas fa-utensils me-2"></i>Pesan Menu
            </a>
        </div>
    @endif
</div>
@endsection