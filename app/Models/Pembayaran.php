<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    // PENTING: Daftarkan semua kolom baru disini
    protected $fillable = [
    'pesanan_id',
    'jenis_pembayaran',
    'metode_pembayaran', // <--- Tambahkan ini karena ada di tabel Anda
    'jumlah_dibayar',
    'sisa_pembayaran',
    'bank_pengirim',
    'bank_tujuan',
    'bukti_pembayaran',
    'status_pembayaran',
];
}