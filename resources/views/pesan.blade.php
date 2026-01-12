@extends('layouts.app')

@section('title', 'Pesan Catering - Catering Boys')

@section('content')
<div class="text-center" data-aos="zoom-in">
    <h1>Pesan Catering Sekarang</h1>
    <p>Silakan login terlebih dahulu untuk membuat pesanan.</p>
    @guest
        <a href="/login" class="btn btn-primary btn-lg">Login untuk Pesan</a>
    @else
        <a href="/customer/pesanan/create" class="btn btn-success btn-lg">Buat Pesanan</a>
    @endguest
</div>
@endsection