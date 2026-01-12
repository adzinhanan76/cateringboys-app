<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    // Nama tabel di database (opsional jika nama tabel jamak bahasa inggris 'carts')
    protected $table = 'carts';

    // Kolom yang boleh diisi
    protected $fillable = [
        'user_id',
        'menu_id',
        'jumlah',
    ];

    /**
     * Relasi ke User
     * Satu keranjang milik satu user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Menu
     * Satu item keranjang berisi satu jenis menu
     */
    public function menu()
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }
}