<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('order_items', function (Blueprint $table) {
        $table->id();
        
        // Relasi ke tabel orders (Aman, karena baru dibuat)
        $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');

        // === PERBAIKAN DI SINI ===
        // 1. Kita buat kolomnya dulu
        $table->unsignedBigInteger('menu_id');
        
        // 2. Kita sambungkan secara manual ke tabel 'menu' (bukan 'menus')
        $table->foreign('menu_id')->references('id')->on('menu')->onDelete('cascade');

        $table->integer('quantity');
        $table->decimal('price', 15, 2);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
