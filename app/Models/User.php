<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable {
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password','no_hp',      // <--- TAMBAHKAN INI
        'alamat', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['email_verified_at' => 'datetime'];

    // Ganti 'pesanan' jadi 'orders' dan arahkan ke model Order
public function orders() 
{ 
    return $this->hasMany(Order::class); 
}
}