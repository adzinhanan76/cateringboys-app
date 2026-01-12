<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('detail_pesanans', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel pesanan (Hapus detail jika pesanan dihapus)
            $table->foreignId('pesanan_id')->constrained('pesanans')->onDelete('cascade');
            
            // Relasi ke tabel menu (Agar tahu menu apa yang dipesan)
            $table->foreignId('menu_id')->constrained('menu')->onDelete('cascade');
            
            $table->integer('jumlah');
            $table->decimal('subtotal', 15, 2); // Harga x Jumlah
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('detail_pesanan');
    }
};