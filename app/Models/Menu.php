<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'menu'; // Memastikan target tabel benar

    protected $fillable = [
        'nama_menu',
        'deskripsi',
        'harga',
        'gambar',
        'kategori_id',
    ];

    // TAMBAHKAN FUNGSI INI
    public function kategori()
    {
        // Menu "belongsTo" (milik) KategoriMenu
        return $this->belongsTo(KategoriMenu::class, 'kategori_id');
    }
}