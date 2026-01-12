<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    // Menggunakan guarded kosong agar semua kolom (shipping_method, snap_token, dll) bisa diisi
    protected $guarded = []; 

    // Relasi ke Item Pesanan
    public function orderItems() {
        return $this->hasMany(OrderItem::class);
    }
    
    // Relasi ke User
    public function user() {
        return $this->belongsTo(User::class);
    }
}