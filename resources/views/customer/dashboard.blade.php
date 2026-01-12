@extends('layouts.app')

@section('title', 'Dashboard - Catering Boys')

@section('content')
<h1>Selamat Datang, {{ auth()->user()->nama }}!</h1>
<p>Ini adalah dashboard Anda. Kelola pesanan dan pembayaran di sini.</p>
<div class="row">
    <div class="col-md-6">
        <div class="card" data-aos="fade-right">
            <div class="card-body">
                <h5 class="card-title">Pesanan Saya</h5>
                <p class="card-text">Lihat dan kelola pesanan catering Anda.</p>
                <a href="/customer/pesanan" class="btn btn-primary">Lihat Pesanan</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card" data-aos="fade-left">
            <div class="card-body">
                <h5 class="card-title">Pembayaran</h5>
                <p class="card-text">Upload bukti pembayaran untuk pesanan Anda.</p>
                <a href="/customer/pesanan" class="btn btn-success">Kelola Pembayaran</a>
            </div>
        </div>
    </div>
</div>
@endsection